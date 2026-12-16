<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

require_admin();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$sections = [
    'Dashboard' => [
        ['Dashboard Overview', 'dashboard_overview.php'],
        ['Security & Final Testing', 'security_check.php'],
    ],
    'Shipments & Transport' => [
        ['Shipments', 'shipments.php'],
        ['Shipment Status Update', 'shipment_status.php'],
        ['Shipment Tracking', 'tracking.php'],
        ['Trips', 'trips.php'],
        ['Trip Status Update', 'trip_status.php'],
        ['Delivery Proof', 'delivery_proof.php'],
        ['Routes', 'routes.php'],
        ['Vehicle Assignment', 'vehicle_assignment.php'],
    ],
    'Fleet Management' => [
        ['Drivers', 'drivers.php'],
        ['Vehicles', 'vehicles.php'],
        ['Maintenance', 'maintenance.php'],
        ['Fuel Management', 'fuel.php'],
    ],
    'Customers & Partners' => [
        ['Customers', 'customers.php'],
        ['Vendors', 'vendors.php'],
        ['Suppliers', 'suppliers.php'],
        ['Customer Support', 'support.php'],
        ['Returns & Claims', 'returns.php'],
    ],
    'Warehouse & Inventory' => [
        ['Warehouses', 'warehouses.php'],
        ['Inventory', 'inventory.php'],
        ['Stock Transfer', 'stock_transfer.php'],
        ['Purchase Orders', 'purchase_orders.php'],
    ],
    'Finance' => [
        ['Invoices', 'invoices.php'],
        ['Payments', 'payments.php'],
        ['Expenses', 'expenses.php'],
        ['Reports & Analytics', 'reports.php'],
    ],
    'Employees' => [
        ['User Management', 'users.php'],
        ['Roles & Permissions', 'roles.php'],
        ['Attendance', 'attendance.php'],
        ['Payroll', 'payroll.php'],
        ['Salary Slips', 'salary_slip.php'],
        ['Leave Management', 'leave.php'],
        ['Performance', 'performance.php'],
        ['Employee Documents', 'documents.php'],
    ],
    'System' => [
        ['Notifications', 'notifications.php'],
        ['Database Backup', 'backup.php'],
    ],
];

$available = [];
$missing = [];

foreach ($sections as $section => $links) {
    foreach ($links as $link) {
        $file = basename($link[1]);
        if (is_file(__DIR__ . '/' . $file)) {
            $available[$section][] = $link;
        } else {
            $missing[$section][] = $link;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Logistics Main Dashboard</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:16px;background:#f1f5f9;color:#1e293b;font-family:Arial,sans-serif}
.wrap{max-width:1100px;margin:auto}
header{background:#1e3a8a;color:#fff;padding:22px;border-radius:12px;margin-bottom:18px}
header h1{margin:0 0 8px;font-size:24px}
header p{margin:0;color:#dbeafe}
.section{background:#fff;padding:17px;border-radius:10px;margin-bottom:16px}
.section h2{font-size:18px;margin:0 0 13px;color:#1e3a8a}
.links{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px}
.links a{display:block;text-decoration:none;color:#1d4ed8;background:#eff6ff;border:1px solid #dbeafe;padding:13px;border-radius:8px}
.links a:hover{background:#dbeafe}
.notice{background:#fff7ed;border:1px solid #fed7aa;padding:13px;border-radius:9px;margin-bottom:16px}
.small{font-size:13px;color:#64748b}
@media(max-width:500px){body{padding:9px}header{padding:17px}.links{grid-template-columns:1fr 1fr}.links a{font-size:14px;padding:11px}}
</style>
</head>
<body>
<div class="wrap">
<header>
<h1>Logistics Management System</h1>
<p>Main Navigation Dashboard</p>
</header>

<div class="notice">
<strong>Note:</strong> This page only provides navigation links. It does not create missing modules or change permissions.
</div>

<?php foreach ($available as $section => $links): ?>
<section class="section">
<h2><?= h($section) ?></h2>
<div class="links">
<?php foreach ($links as $link): ?>
<a href="<?= h($link[1]) ?>"><?= h($link[0]) ?> →</a>
<?php endforeach; ?>
</div>
</section>
<?php endforeach; ?>

<?php if (!empty($missing)): ?>
<section class="section">
<h2>Files Not Found</h2>
<p class="small">These links are hidden because the matching PHP file was not found in htdocs:</p>
<?php foreach ($missing as $section => $links): ?>
<p><strong><?= h($section) ?>:</strong>
<?= h(implode(', ', array_map(function($item) { return $item[1]; }, $links))) ?></p>
<?php endforeach; ?>
</section>
<?php endif; ?>

<p class="small">Admin-only navigation. Keep your application files and database configuration private.</p>
</div>
</body>
</html>
