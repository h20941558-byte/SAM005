-- =====================================================
--  CS DEPARTMENT WEBSITE - SUPABASE SETUP
--  Run this ONCE in Supabase -> SQL Editor -> New query
-- =====================================================

-- ---------- 1. Tables ----------
create table public.profiles (
  id uuid primary key references auth.users(id) on delete cascade,
  role text not null check (role in ('student','staff','hod','admin')),
  login_id text not null,
  name text not null,
  email text,
  phone text,
  created_at timestamptz default now(),
  unique (role, login_id)
);

-- Helper functions used by the security rules
create function public.my_role() returns text
  language sql stable security definer set search_path = public
  as $$ select role from public.profiles where id = auth.uid() $$;

create function public.my_login_id() returns text
  language sql stable security definer set search_path = public
  as $$ select login_id from public.profiles where id = auth.uid() $$;

create table public.circulars (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  body text not null,
  status text not null default 'pending' check (status in ('pending','approved')),
  by_name text,
  owner uuid default auth.uid(),
  created_at timestamptz default now()
);

create table public.announcements (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  body text not null,
  audience text,
  by_name text,
  by_role text,
  owner uuid default auth.uid(),
  created_at timestamptz default now()
);

create table public.materials (
  id uuid primary key default gen_random_uuid(),
  kind text not null check (kind in ('notes','pyq','assignment')),
  title text not null,
  subject text not null,
  due date,
  file_name text not null,
  file_path text not null,
  by_name text,
  by_role text,
  owner uuid default auth.uid(),
  created_at timestamptz default now()
);

create table public.events (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  date date not null,
  venue text,
  created_at timestamptz default now()
);

create table public.timetable (
  id uuid primary key default gen_random_uuid(),
  day text not null,
  slot text not null,
  subject text not null,
  staff text,
  cls text,
  created_at timestamptz default now()
);

create table public.calendar (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  date date not null,
  created_at timestamptz default now()
);

create table public.results (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  url text not null,
  created_at timestamptz default now()
);

create table public.academics (
  id uuid primary key default gen_random_uuid(),
  roll text not null,
  name text,
  semester text not null,
  subject text not null,
  marks int not null check (marks between 0 and 100),
  by_name text,
  owner uuid default auth.uid(),
  created_at timestamptz default now()
);

create table public.site_content (
  key text primary key,
  value text
);

-- ---------- 2. Security rules (Row Level Security) ----------
alter table public.profiles       enable row level security;
alter table public.circulars      enable row level security;
alter table public.announcements  enable row level security;
alter table public.materials      enable row level security;
alter table public.events         enable row level security;
alter table public.timetable      enable row level security;
alter table public.calendar       enable row level security;
alter table public.results        enable row level security;
alter table public.academics      enable row level security;
alter table public.site_content   enable row level security;

-- profiles
create policy profiles_read on public.profiles for select to authenticated
  using (id = auth.uid() or public.my_role() in ('admin','hod','staff'));
create policy profiles_self_insert on public.profiles for insert to authenticated
  with check (id = auth.uid() and role in ('student','staff','hod'));
create policy profiles_self_update on public.profiles for update to authenticated
  using (id = auth.uid()) with check (id = auth.uid() and role = public.my_role());
create policy profiles_admin_all on public.profiles for all to authenticated
  using (public.my_role() = 'admin') with check (public.my_role() = 'admin');
create policy profiles_hod_staff on public.profiles for all to authenticated
  using (public.my_role() = 'hod' and role = 'staff')
  with check (public.my_role() = 'hod' and role = 'staff');

-- circulars: admin creates, HOD approves, students/staff see approved only
create policy circulars_read on public.circulars for select to authenticated
  using (status = 'approved' or public.my_role() in ('admin','hod'));
create policy circulars_insert on public.circulars for insert to authenticated
  with check (public.my_role() = 'admin');
create policy circulars_approve on public.circulars for update to authenticated
  using (public.my_role() = 'hod') with check (public.my_role() = 'hod');
create policy circulars_delete on public.circulars for delete to authenticated
  using (public.my_role() = 'admin' or (public.my_role() = 'hod' and status = 'pending'));

-- announcements
create policy announcements_read on public.announcements for select to authenticated using (true);
create policy announcements_insert on public.announcements for insert to authenticated
  with check (public.my_role() in ('admin','hod','staff'));
create policy announcements_delete on public.announcements for delete to authenticated
  using (public.my_role() in ('admin','hod') or owner = auth.uid());

-- materials (notes, previous year questions, assignments)
create policy materials_read on public.materials for select to authenticated using (true);
create policy materials_insert on public.materials for insert to authenticated
  with check (public.my_role() in ('admin','staff'));
create policy materials_delete on public.materials for delete to authenticated
  using (public.my_role() = 'admin' or owner = auth.uid());

-- events (HOD / admin)
create policy events_read on public.events for select to authenticated using (true);
create policy events_write on public.events for all to authenticated
  using (public.my_role() in ('hod','admin')) with check (public.my_role() in ('hod','admin'));

-- timetable, calendar, results (admin)
create policy timetable_read on public.timetable for select to authenticated using (true);
create policy timetable_write on public.timetable for all to authenticated
  using (public.my_role() = 'admin') with check (public.my_role() = 'admin');

create policy calendar_read on public.calendar for select to authenticated using (true);
create policy calendar_write on public.calendar for all to authenticated
  using (public.my_role() = 'admin') with check (public.my_role() = 'admin');

create policy results_read on public.results for select to authenticated using (true);
create policy results_write on public.results for all to authenticated
  using (public.my_role() = 'admin') with check (public.my_role() = 'admin');

-- academics: staff enter marks, a student sees only their own, HOD/admin see all
create policy academics_read on public.academics for select to authenticated
  using (public.my_role() in ('admin','hod','staff') or roll = public.my_login_id());
create policy academics_write on public.academics for all to authenticated
  using (public.my_role() in ('staff','admin')) with check (public.my_role() in ('staff','admin'));

-- website content (About text): public read, admin write
create policy site_content_read on public.site_content for select to anon, authenticated using (true);
create policy site_content_write on public.site_content for all to authenticated
  using (public.my_role() = 'admin') with check (public.my_role() = 'admin');

-- ---------- 3. File storage (private bucket) ----------
insert into storage.buckets (id, name, public)
values ('materials', 'materials', false)
on conflict (id) do nothing;

create policy materials_files_read on storage.objects for select to authenticated
  using (bucket_id = 'materials');
create policy materials_files_upload on storage.objects for insert to authenticated
  with check (bucket_id = 'materials' and public.my_role() in ('admin','staff'));
create policy materials_files_delete on storage.objects for delete to authenticated
  using (bucket_id = 'materials' and (public.my_role() = 'admin' or owner = auth.uid()));


-- =====================================================
--  ADMIN ACCOUNT  (run AFTER the part above succeeds)
--
--  1. Supabase -> Authentication -> Users -> Add user -> Create new user
--       Email:    admin@tagore-cs.in      (must match EMAIL_DOMAIN in the website code)
--       Password: admin123                (change it to something stronger)
--       Tick "Auto Confirm User"
--  2. Then run the query below in a NEW query.
-- =====================================================

-- insert into public.profiles (id, role, login_id, name)
-- select id, 'admin', 'ADMIN', 'Admin' from auth.users
-- where email = 'admin@tagore-cs.in'
-- on conflict do nothing;
