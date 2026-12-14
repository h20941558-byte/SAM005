
<?php
// TAGORE CS - Main Homepage
// Independent homepage UI. Modules will be connected separately.

$collegeName = "TAGORE COLLEGE OF ARTS & SCIENCE";
$department = "Department of Computer Science";

$universityNoticeUrl =
"https://www.unom.ac.in/index.php?route=administration/announcement";

$collegeUrl = "https://www.tcas.net.in/";
$departmentUrl =
"https://www.tcas.net.in/departments/computer-science/";

$universityResults =
"https://egovernance.unom.ac.in/results/";

$previousPapers =
"https://egovernance.unom.ac.in/qpregular/FrmStudDownloadQP.ASPX?IDE_REG=REG";

$universityTimetable =
"https://egovernance.unom.ac.in/internal/timetable/tt.html";

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TAGORE CS | Department of Computer Science</title>

<meta name="description"
content="Tagore College of Arts and Science - Department of Computer Science Student Portal and Academic Information.">

<style>
:root {
    --navy: #102c54;
    --blue: #285b91;
    --gold: #d9a441;
    --light: #f5f7fb;
    --white: #ffffff;
    --text: #253449;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: var(--light);
    color: var(--text);
    line-height: 1.6;
}

a {
    text-decoration: none;
    color: inherit;
}

.container {
    width: 92%;
    max-width: 1150px;
    margin: auto;
}

/* HEADER */

.top-header {
    background: var(--navy);
    color: white;
    padding: 23px 0;
    text-align: center;
    border-bottom: 4px solid var(--gold);
}

.top-header h1 {
    font-size: 23px;
    letter-spacing: .5px;
}

.top-header p {
    color: #f3d28b;
    font-size: 15px;
    margin-top: 5px;
}

/* NAVIGATION */

nav {
    background: #193e6b;
    color: white;
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 52px;
}

.nav-links {
    display: flex;
    gap: 22px;
    flex-wrap: wrap;
}

.nav-links a {
    font-size: 13px;
    padding: 15px 0;
}

.nav-links a:hover {
    color: #f3d28b;
}

.menu-btn {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 25px;
    padding: 8px;
}

/* HERO */

.hero {
    background: linear-gradient(120deg, #102c54, #285b91);
    color: white;
    padding: 65px 20px;
    text-align: center;
}

.hero h2 {
    font-size: 32px;
    margin-bottom: 12px;
}

.hero p {
    max-width: 700px;
    margin: auto;
    color: #e5edf7;
}

.hero-buttons {
    margin-top: 25px;
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 11px 19px;
    border-radius: 6px;
    background: var(--gold);
    color: #172c46;
    font-weight: bold;
    font-size: 13px;
}

.btn-outline {
    background: transparent;
    color: white;
    border: 1px solid white;
}

/* SECTION */

section {
    padding: 42px 0;
}

.section-title {
    text-align: center;
    color: var(--navy);
    font-size: 23px;
    margin-bottom: 7px;
}

.section-subtitle {
    text-align: center;
    color: #68778b;
    font-size: 13px;
    margin-bottom: 25px;
}

/* ANNOUNCEMENTS */

.announcement-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.announcement-box {
    background: white;
    border-radius: 10px;
    padding: 21px;
    border-top: 4px solid var(--gold);
    box-shadow: 0 3px 14px #102c5410;
}

.announcement-box h3 {
    color: var(--navy);
    font-size: 17px;
    margin-bottom: 9px;
}

.announcement-box p {
    color: #69788a;
    font-size: 13px;
    margin-bottom: 17px;
}

.text-link {
    color: var(--blue);
    font-size: 13px;
    font-weight: bold;
}

/* QUICK LINKS */

.quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.quick-card {
    display: block;
    background: white;
    padding: 22px 12px;
    border-radius: 10px;
    text-align: center;
    border: 1px solid #e5eaf1;
    transition: .2s;
}

.quick-card:hover {
    transform: translateY(-4px);
    border-color: var(--gold);
    box-shadow: 0 5px 15px #102c5412;
}

.quick-icon {
    font-size: 29px;
    margin-bottom: 8px;
}

.quick-card h3 {
    color: var(--navy);
    font-size: 15px;
}

.quick-card p {
    color: #758195;
    font-size: 12px;
    margin-top: 5px;
}

/* ABOUT */

.about-box {
    background: white;
    padding: 27px;
    border-radius: 10px;
    box-shadow: 0 3px 14px #102c5410;
}

.about-box h3 {
    color: var(--navy);
    margin-bottom: 10px;
}

.about-box p {
    font-size: 14px;
    color: #59687b;
    margin-bottom: 12px;
}

/* LOGIN */

.login-section {
    background: #eaf0f7;
}

.login-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}

.login-card {
    background: white;
    text-align: center;
    padding: 23px 10px;
    border-radius: 9px;
    border-bottom: 3px solid var(--gold);
}

.login-card h3 {
    color: var(--navy);
    font-size: 15px;
}

.login-card p {
    color: #718096;
    font-size: 12px;
    margin: 5px 0 12px;
}

.login-card a {
    display: inline-block;
    background: var(--navy);
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    font-size: 12px;
}

/* EVENTS / FACULTY */

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.info-card {
    background: white;
    padding: 23px;
    border-radius: 9px;
    border-left: 4px solid var(--gold);
}

.info-card h3 {
    color: var(--navy);
    margin-bottom: 8px;
}

.info-card p {
    color: #68778b;
    font-size: 13px;
}

/* FOOTER */

footer {
    background: var(--navy);
    color: white;
    padding: 30px 0 15px;
    text-align: center;
}

footer h3 {
    color: #f3d28b;
    margin-bottom: 8px;
}

footer p {
    font-size: 13px;
    color: #dce5f0;
    margin: 5px 0;
}

.footer-bottom {
    margin-top: 22px;
    padding-top: 13px;
    border-top: 1px solid #ffffff25;
    font-size: 11px;
    color: #c5d2e2;
}

@media(max-width:700px) {
    .top-header h1 {
        font-size: 18px;
    }

    .hero {
        padding: 45px 15px;
    }

    .hero h2 {
        font-size: 25px;
    }

    .menu-btn {
        display: block;
    }

    .nav-content {
        flex-wrap: wrap;
    }

    .nav-links {
        display: none;
        flex-direction: column;
        width: 100%;
        gap: 0;
        padding: 8px 0;
    }

    .nav-links.show {
        display: flex;
    }

    .nav-links a {
        padding: 9px 5px;
        border-top: 1px solid #ffffff20;
    }

    .announcement-grid {
        grid-template-columns: 1fr;
    }

    .quick-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 11px;
    }

    .login-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    section {
        padding: 32px 0;
    }
}
</style>
</head>

<body>

<!-- HEADER -->

<header class="top-header">
    <div class="container">
        <h1><?= e($collegeName) ?></h1>
        <p><?= e($department) ?></p>
        <p>Affiliated to the University of Madras</p>
    </div>
</header>

<!-- NAVIGATION -->

<nav>
    <div class="container nav-content">

        <button class="menu-btn"
        onclick="document.getElementById('navLinks').classList.toggle('show')">
            ☰
        </button>

        <div class="nav-links" id="navLinks">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#announcements">Announcements</a>
            <a href="#quicklinks">Quick Links</a>
            <a href="#faculty">Faculty</a>
            <a href="#events">Events</a>
            <a href="#contact">Contact</a>
        </div>

    </div>
</nav>

<!-- HERO -->

<div class="hero">
    <div class="container">
        <h2>Welcome to Computer Science Department</h2>

        <p>
            Learn, Innovate and Build Your Future with
            Computer Science. Explore academic information,
            university updates and department activities.
        </p>

        <div class="hero-buttons">
            <a href="#quicklinks" class="btn">Student Quick Links</a>
            <a href="#login" class="btn btn-outline">Portal Login</a>
        </div>
    </div>
</div>

<!-- ANNOUNCEMENTS -->

<section id="announcements">
    <div class="container">

        <h2 class="section-title">Latest Announcements</h2>
        <p class="section-subtitle">
            University, College and Department Updates
        </p>

        <div class="announcement-grid">

            <div class="announcement-box">
                <h3>🏛 University Announcements</h3>
                <p>
                    View University of Madras examination
                    notifications, circulars and official updates.
                </p>
                <a class="text-link"
                href="<?= e($universityNoticeUrl) ?>"
                target="_blank" rel="noopener">
                    View University Notices →
                </a>
                <br><br>
                <a class="text-link"
                href="announcements/index.php?type=university">
                    Department Portal Notices →
                </a>
            </div>

            <div class="announcement-box">
                <h3>🏫 College Announcements</h3>
                <p>
                    College circulars, important notices,
                    holidays and general information.
                </p>
                <a class="text-link"
                href="announcements/index.php?type=college">
                    View College Notices →
                </a>
            </div>

            <div class="announcement-box">
                <h3>💻 Department Announcements</h3>
                <p>
                    Computer Science department notices,
                    academic updates and student information.
                </p>
                <a class="text-link"
                href="announcements/index.php?type=department">
                    View Department Notices →
                </a>
            </div>

        </div>
    </div>
</section>

<!-- STUDENT QUICK LINKS -->

<section id="quicklinks">
    <div class="container">

        <h2 class="section-title">Student Quick Links</h2>
        <p class="section-subtitle">
            Important Academic Resources
        </p>

        <div class="quick-grid">

            <a class="quick-card"
            href="<?= e($previousPapers) ?>"
            target="_blank" rel="noopener">
                <div class="quick-icon">📚</div>
                <h3>Previous Year Questions</h3>
                <p>Download Question Papers</p>
            </a>

            <a class="quick-card"
            href="<?= e($universityResults) ?>"
            target="_blank" rel="noopener">
                <div class="quick-icon">🎓</div>
                <h3>University Results</h3>
                <p>Check Examination Results</p>
            </a>

            <a class="quick-card"
            href="academics/timetable.php">
                <div class="quick-icon">📅</div>
                <h3>Exam Timetable</h3>
                <p>University & College Timetable</p>
            </a>

            <a class="quick-card"
            href="https://www.unom.ac.in/"
            target="_blank" rel="noopener">
                <div class="quick-icon">🏛</div>
                <h3>About University</h3>
                <p>University of Madras</p>
            </a>

            <a class="quick-card"
            href="<?= e($collegeUrl) ?>"
            target="_blank" rel="noopener">
                <div class="quick-icon">🏫</div>
                <h3>About College</h3>
                <p>College Official Website</p>
            </a>

            <a class="quick-card"
            href="library/index.php">
                <div class="quick-icon">📖</div>
                <h3>Study Materials</h3>
                <p>Notes and Learning Resources</p>
            </a>

        </div>
    </div>
</section>

<!-- ABOUT DEPARTMENT -->

<section id="about">
    <div class="container">

        <h2 class="section-title">About Our Department</h2>
        <p class="section-subtitle">
            Department of Computer Science
        </p>

        <div class="about-box">
            <h3>Department Overview</h3>

            <p>
                The Department of Computer Science at
                Tagore College of Arts & Science was started
                in 1998 and is affiliated to the University
                of Madras.
            </p>

            <p>
                The department offers B.Sc. Computer Science
                and focuses on developing programming,
                analytical, technical and problem-solving skills.
            </p>

            <a class="text-link"
            href="<?= e($departmentUrl) ?>"
            target="_blank" rel="noopener">
                Read More About Department →
            </a>
        </div>

    </div>
</section>

<!-- FACULTY -->

<section id="faculty">
    <div class="container">

        <h2 class="section-title">Faculty & Department</h2>
        <p class="section-subtitle">
            Teaching, Learning and Academic Guidance
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h3>Head of the Department</h3>
                <p>
                    HOD information, department leadership
                    and academic guidance.
                </p>
                <a class="text-link"
                href="<?= e($departmentUrl) ?>"
                target="_blank" rel="noopener">
                    Department Details →
                </a>
            </div>

            <div class="info-card">
                <h3>Faculty Members</h3>
                <p>
                    Faculty profiles, qualifications,
                    teaching subjects and contact details.
                </p>
                <a class="text-link"
                href="<?= e($departmentUrl) ?>"
                target="_blank" rel="noopener">
                    View Faculty Information →
                </a>
            </div>

        </div>
    </div>
</section>

<!-- EVENTS -->

<section id="events">
    <div class="container">

        <h2 class="section-title">Events & Activities</h2>
        <p class="section-subtitle">
            Department Activities and Student Achievements
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h3>🎯 Events & Workshops</h3>
                <p>
                    Seminars, symposiums, workshops,
                    technical events and competitions.
                </p>
                <a class="text-link" href="events/index.php">
                    View Events →
                </a>
            </div>

            <div class="info-card">
                <h3>🏆 Student Achievements</h3>
                <p>
                    Academic achievements, student projects,
                    awards and certificates.
                </p>
                <a class="text-link" href="events/achievements.php">
                    View Achievements →
                </a>
            </div>

        </div>
    </div>
</section>

<!-- LOGIN -->

<section class="login-section" id="login">
    <div class="container">

        <h2 class="section-title">Portal Login</h2>
        <p class="section-subtitle">
            Secure Login for Students and Department Administration
        </p>

        <div class="login-grid">

            <div class="login-card">
                <div class="quick-icon">👨‍🎓</div>
                <h3>Student Login</h3>
                <p>Student Portal</p>
                <a href="student/login.php">Login</a>
            </div>

            <div class="login-card">
                <div class="quick-icon">👨‍🏫</div>
                <h3>Staff Login</h3>
                <p>Staff Portal</p>
                <a href="staff/login.php">Login</a>
            </div>

            <div class="login-card">
                <div class="quick-icon">🛡️</div>
                <h3>HOD Login</h3>
                <p>HOD Portal</p>
                <a href="staff/login.php">Login</a>
            </div>

            <div class="login-card">
                <div class="quick-icon">⚙️</div>
                <h3>Admin Login</h3>
                <p>Admin Portal</p>
                <a href="admin/login.php">Login</a>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT -->

<footer id="contact">
    <div class="container">

        <h3>TAGORE COLLEGE OF ARTS & SCIENCE</h3>
        <p>Department of Computer Science</p>
        <p>Chromepet, Chennai - 600 044</p>
        <p>Phone: 044 22418061 / 22411552</p>
        <p>Email: tagore.arts@gmail.com</p>

        <p>
            <a href="<?= e($collegeUrl) ?>"
            target="_blank" rel="noopener">
                Official College Website
            </a>
        </p>

        <div class="footer-bottom">
            © <?= date("Y") ?> TAGORE CS |
            Department of Computer Science
        </div>

    </div>
</footer>

</body>
</html>
