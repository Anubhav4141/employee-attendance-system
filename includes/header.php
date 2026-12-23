<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'PeoplePulse';
$role = current_role();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$flashMessages = flashes();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> · PeoplePulse</title>
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-mark">P</div>
        <div><strong>PeoplePulse</strong><small>Employee Management</small></div>
    </div>
    <nav class="nav">
        <div class="nav-label">Workspace</div>
        <a class="<?= $path === '/index.php' ? 'active' : '' ?>" href="/index.php"><span>⌂</span> Dashboard</a>

        <?php if ($role === 'admin'): ?>
        <div class="nav-label">Administration</div>
        <a class="<?= str_contains($path,'/admin/employees.php') ? 'active' : '' ?>" href="/admin/employees.php"><span>♙</span> Employees</a>
        <a class="<?= str_contains($path,'/admin/departments.php') ? 'active' : '' ?>" href="/admin/departments.php"><span>▦</span> Departments</a>
        <a class="<?= str_contains($path,'/admin/attendance.php') ? 'active' : '' ?>" href="/admin/attendance.php"><span>✓</span> Attendance</a>
        <a class="<?= str_contains($path,'/admin/leaves.php') ? 'active' : '' ?>" href="/admin/leaves.php"><span>◷</span> Leave Requests</a>
        <a class="<?= str_contains($path,'/admin/criteria.php') ? 'active' : '' ?>" href="/admin/criteria.php"><span>★</span> Performance Criteria</a>
        <a class="<?= str_contains($path,'/admin/performance.php') ? 'active' : '' ?>" href="/admin/performance.php"><span>↗</span> Performance Reviews</a>
        <a class="<?= str_contains($path,'/admin/goals.php') ? 'active' : '' ?>" href="/admin/goals.php"><span>◎</span> Goals</a>
        <a class="<?= str_contains($path,'/admin/reports.php') ? 'active' : '' ?>" href="/admin/reports.php"><span>▤</span> Reports</a>
        <a class="<?= $path === '/health.php' ? 'active' : '' ?>" href="/health.php"><span>●</span> System Check</a>
        <?php elseif ($role === 'manager'): ?>
        <div class="nav-label">Manager</div>
        <a class="<?= str_contains($path,'/manager/team.php') ? 'active' : '' ?>" href="/manager/team.php"><span>♙</span> My Team</a>
        <a class="<?= str_contains($path,'/manager/attendance.php') ? 'active' : '' ?>" href="/manager/attendance.php"><span>✓</span> Attendance</a>
        <a class="<?= str_contains($path,'/manager/leaves.php') ? 'active' : '' ?>" href="/manager/leaves.php"><span>◷</span> Leave Requests</a>
        <a class="<?= str_contains($path,'/manager/performance.php') ? 'active' : '' ?>" href="/manager/performance.php"><span>↗</span> Performance</a>
        <a class="<?= str_contains($path,'/manager/goals.php') ? 'active' : '' ?>" href="/manager/goals.php"><span>◎</span> Goals</a>
        <?php else: ?>
        <div class="nav-label">My Workspace</div>
        <a class="<?= str_contains($path,'/employee/attendance.php') ? 'active' : '' ?>" href="/employee/attendance.php"><span>✓</span> My Attendance</a>
        <a class="<?= str_contains($path,'/employee/leaves.php') ? 'active' : '' ?>" href="/employee/leaves.php"><span>◷</span> My Leaves</a>
        <a class="<?= str_contains($path,'/employee/performance.php') ? 'active' : '' ?>" href="/employee/performance.php"><span>↗</span> My Performance</a>
        <a class="<?= str_contains($path,'/employee/goals.php') ? 'active' : '' ?>" href="/employee/goals.php"><span>◎</span> My Goals</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-bottom">
        <a href="/logout.php" class="signout-link"><span>↪</span> Sign out</a>
    </div>
</aside>

<div class="main">
<header class="topbar">
    <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
    <div>
        <div class="topbar-title"><?= e($pageTitle) ?></div>
        <div class="topbar-sub">PeoplePulse · <?= e(role_label($role)) ?> workspace</div>
    </div>
    <div class="user-pill">
        <div class="avatar"><?= e(strtoupper(substr($_SESSION['username'] ?? 'U',0,1))) ?></div>
        <div><strong><?= e($_SESSION['username'] ?? '') ?></strong><small><?= e(role_label($role)) ?></small></div>
    </div>
</header>
<main class="content">
<?php foreach ($flashMessages as [$type,$msg]): ?>
<div class="alert <?= e($type) ?>"><?= e($msg) ?></div>
<?php endforeach; ?>
