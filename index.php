<?php
require_once __DIR__.'/includes/auth.php';
require_login();
$role=current_role();
$employeeId=current_employee_id();
$pageTitle='Dashboard';

$totalEmployees=$activeEmployees=$departments=$pendingLeaves=$reviews=$goals=0;
$presentToday=$absentToday=$halfDayToday=0;
if($role==='admin'){
    $totalEmployees=(int)$pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
    $activeEmployees=(int)$pdo->query("SELECT COUNT(*) FROM employees WHERE status='Active'")->fetchColumn();
    $departments=(int)$pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
    $pendingLeaves=(int)$pdo->query("SELECT COUNT(*) FROM leave_requests WHERE status='Pending'")->fetchColumn();
    $reviews=(int)$pdo->query("SELECT COUNT(*) FROM performance_reviews")->fetchColumn();
    $goals=(int)$pdo->query("SELECT COUNT(*) FROM goals")->fetchColumn();
    $d=date('Y-m-d');
    $s=$pdo->prepare("SELECT status,COUNT(*) c FROM attendance WHERE attendance_date=? GROUP BY status");$s->execute([$d]);
    foreach($s as $r){if($r['status']==='Present')$presentToday=(int)$r['c'];elseif($r['status']==='Absent')$absentToday=(int)$r['c'];elseif($r['status']==='Half Day')$halfDayToday=(int)$r['c'];}
}elseif($role==='manager'){
    $s=$pdo->prepare("SELECT COUNT(*) FROM employees WHERE manager_id=?");$s->execute([$employeeId]);$totalEmployees=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM employees WHERE manager_id=? AND status='Active'");$s->execute([$employeeId]);$activeEmployees=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM leave_requests lr JOIN employees e ON e.id=lr.employee_id WHERE e.manager_id=? AND lr.status='Pending'");$s->execute([$employeeId]);$pendingLeaves=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM performance_reviews pr JOIN employees e ON e.id=pr.employee_id WHERE e.manager_id=?");$s->execute([$employeeId]);$reviews=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM goals g JOIN employees e ON e.id=g.employee_id WHERE e.manager_id=?");$s->execute([$employeeId]);$goals=(int)$s->fetchColumn();
}else{
    $s=$pdo->prepare("SELECT COUNT(*) FROM goals WHERE employee_id=?");$s->execute([$employeeId]);$goals=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM performance_reviews WHERE employee_id=?");$s->execute([$employeeId]);$reviews=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM leave_requests WHERE employee_id=? AND status='Pending'");$s->execute([$employeeId]);$pendingLeaves=(int)$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM attendance WHERE employee_id=? AND attendance_date=? AND status='Present'");$s->execute([$employeeId,date('Y-m-d')]);$presentToday=(int)$s->fetchColumn();
}
require __DIR__.'/includes/header.php';
?>
<div class="page-head"><div><h1>Good to see you 👋</h1><p>Here is your <?= e($role) ?> workspace at a glance.</p></div></div>

<?php if($role==='admin'): ?>
<div class="grid grid-4">
<div class="card stat-card"><div class="stat-label">Total Employees</div><div class="stat-value"><?= $totalEmployees ?></div><div class="stat-meta"><?= $activeEmployees ?> active</div></div>
<div class="card stat-card"><div class="stat-label">Departments</div><div class="stat-value"><?= $departments ?></div><div class="stat-meta">Active organization units</div></div>
<div class="card stat-card"><div class="stat-label">Pending Leaves</div><div class="stat-value"><?= $pendingLeaves ?></div><div class="stat-meta">Need review</div></div>
<div class="card stat-card"><div class="stat-label">Performance Reviews</div><div class="stat-value"><?= $reviews ?></div><div class="stat-meta"><?= $goals ?> goals tracked</div></div>
</div>
<div class="grid grid-3" style="margin-top:16px">
<div class="card stat-card"><div class="stat-label">Present Today</div><div class="stat-value"><?= $presentToday ?></div></div>
<div class="card stat-card"><div class="stat-label">Absent Today</div><div class="stat-value"><?= $absentToday ?></div></div>
<div class="card stat-card"><div class="stat-label">Half Day Today</div><div class="stat-value"><?= $halfDayToday ?></div></div>
</div>
<div class="card" style="margin-top:16px"><h2 class="card-title">Quick actions</h2><div class="actions"><a class="btn btn-primary" href="/admin/employees.php">Add Employee</a><a class="btn btn-light" href="/admin/attendance.php">Mark Attendance</a><a class="btn btn-light" href="/admin/leaves.php">Review Leaves</a><a class="btn btn-light" href="/admin/performance.php">Create Review</a><a class="btn btn-light" href="/admin/goals.php">Assign Goal</a></div></div>
<?php elseif($role==='manager'): ?>
<div class="grid grid-4">
<div class="card stat-card"><div class="stat-label">My Team</div><div class="stat-value"><?= $totalEmployees ?></div><div class="stat-meta"><?= $activeEmployees ?> active</div></div>
<div class="card stat-card"><div class="stat-label">Pending Leaves</div><div class="stat-value"><?= $pendingLeaves ?></div></div>
<div class="card stat-card"><div class="stat-label">Reviews</div><div class="stat-value"><?= $reviews ?></div></div>
<div class="card stat-card"><div class="stat-label">Goals</div><div class="stat-value"><?= $goals ?></div></div>
</div>
<div class="card" style="margin-top:16px"><h2 class="card-title">Manager actions</h2><div class="actions"><a class="btn btn-primary" href="/manager/team.php">View Team</a><a class="btn btn-light" href="/manager/attendance.php">Team Attendance</a><a class="btn btn-light" href="/manager/leaves.php">Review Leaves</a><a class="btn btn-light" href="/manager/performance.php">Performance</a><a class="btn btn-light" href="/manager/goals.php">Goals</a></div></div>
<?php else: ?>
<div class="grid grid-3">
<div class="card stat-card"><div class="stat-label">My Goals</div><div class="stat-value"><?= $goals ?></div></div>
<div class="card stat-card"><div class="stat-label">Performance Reviews</div><div class="stat-value"><?= $reviews ?></div></div>
<div class="card stat-card"><div class="stat-label">Pending Leaves</div><div class="stat-value"><?= $pendingLeaves ?></div></div>
</div>
<div class="card" style="margin-top:16px"><h2 class="card-title">My workspace</h2><div class="actions"><a class="btn btn-primary" href="/employee/attendance.php">My Attendance</a><a class="btn btn-light" href="/employee/leaves.php">My Leaves</a><a class="btn btn-light" href="/employee/performance.php">My Performance</a><a class="btn btn-light" href="/employee/goals.php">My Goals</a></div></div>
<?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
