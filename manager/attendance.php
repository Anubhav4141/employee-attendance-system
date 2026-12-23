<?php
require_once __DIR__.'/../includes/auth.php'; require_role('manager');$pageTitle='Team Attendance';$manager=current_employee_id();$date=$_GET['date']??date('Y-m-d');
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/manager/attendance.php');}
 $employee=(int)$_POST['employee_id'];$status=$_POST['status'];$in=trim($_POST['check_in']??'');$out=trim($_POST['check_out']??'');$remarks=trim($_POST['remarks']??'');
 $s=$pdo->prepare("SELECT id FROM employees WHERE id=? AND manager_id=? AND status='Active'");$s->execute([$employee,$manager]);
 if(!$s->fetchColumn())flash('error','Employee is not in your team.');
 elseif(!in_array($status,['Present','Absent','Half Day','Leave'],true))flash('error','Invalid status.');
 else{$in=in_array($status,['Absent','Leave'])?'':$in;$out=in_array($status,['Absent','Leave'])?'':$out;$s=$pdo->prepare("INSERT INTO attendance(employee_id,attendance_date,status,check_in,check_out,remarks) VALUES(?,?,?,?,?,?) ON CONFLICT(employee_id,attendance_date) DO UPDATE SET status=excluded.status,check_in=excluded.check_in,check_out=excluded.check_out,remarks=excluded.remarks,updated_at=CURRENT_TIMESTAMP");$s->execute([$employee,$date,$status,$in?:null,$out?:null,$remarks]);flash('success','Attendance saved.');}
 redirect('/manager/attendance.php?date='.urlencode($date));
}
$s=$pdo->prepare("SELECT e.id,e.employee_code,e.full_name,a.status,a.check_in,a.check_out,a.remarks FROM employees e LEFT JOIN attendance a ON a.employee_id=e.id AND a.attendance_date=? WHERE e.manager_id=? AND e.status='Active' ORDER BY e.full_name");$s->execute([$date,$manager]);$team=$s->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>Team Attendance</h1><p>Mark attendance for your direct reports.</p></div><form class="actions"><input type="date" name="date" value="<?=e($date)?>"><button class="btn btn-light">Load</button></form></div>
<div class="card"><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Remarks</th><th>Save</th></tr><?php foreach($team as $e):?><tr><form method="post"><td><?=e($e['employee_code'].' · '.$e['full_name'])?><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="employee_id" value="<?=$e['id']?>"></td><td><select name="status"><option value="Present" <?=$e['status']==='Present'?'selected':''?>>Present</option><option value="Absent" <?=$e['status']==='Absent'?'selected':''?>>Absent</option><option value="Half Day" <?=$e['status']==='Half Day'?'selected':''?>>Half Day</option><option value="Leave" <?=$e['status']==='Leave'?'selected':''?>>Leave</option></select></td><td><input type="time" name="check_in" value="<?=e($e['check_in']??'')?>"></td><td><input type="time" name="check_out" value="<?=e($e['check_out']??'')?>"></td><td><input name="remarks" value="<?=e($e['remarks']??'')?>"></td><td><button class="btn btn-sm btn-primary">Save</button></td></form></tr><?php endforeach;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
