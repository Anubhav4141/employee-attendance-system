<?php
require_once __DIR__.'/../includes/auth.php'; require_role('manager');$pageTitle='My Team';$emp=current_employee_id();
$s=$pdo->prepare("SELECT e.*,d.name department_name FROM employees e LEFT JOIN departments d ON d.id=e.department_id WHERE e.manager_id=? ORDER BY e.full_name");$s->execute([$emp]);$team=$s->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>My Team</h1><p>Employees reporting to you.</p></div></div>
<div class="card"><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Department</th><th>Designation</th><th>Joining Date</th><th>Status</th></tr><?php foreach($team as $e):?><tr><td><strong><?=e($e['employee_code'].' · '.$e['full_name'])?></strong><br><small class="muted"><?=e($e['email'])?></small></td><td><?=e($e['department_name']??'-')?></td><td><?=e($e['designation']??'-')?></td><td><?=e($e['joining_date']??'-')?></td><td><span class="badge <?=$e['status']==='Active'?'badge-success':'badge-danger'?>"><?=e($e['status'])?></span></td></tr><?php endforeach;?><?php if(!$team):?><tr><td colspan="5" class="empty">No employees are assigned to you.</td></tr><?php endif;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
