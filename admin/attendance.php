<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');
$pageTitle='Attendance';$date=$_GET['date']??date('Y-m-d');
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/attendance.php?date='.urlencode($date));}
 try{
  $employee=(int)$_POST['employee_id'];$d=$_POST['attendance_date'];$status=$_POST['status'];$in=trim($_POST['check_in']??'');$out=trim($_POST['check_out']??'');$remarks=trim($_POST['remarks']??'');
  if(!in_array($status,['Present','Absent','Half Day','Leave'],true))throw new Exception('Invalid attendance status.');
  if(in_array($status,['Absent','Leave'],true)){$in='';$out='';}
  $s=$pdo->prepare("INSERT INTO attendance(employee_id,attendance_date,status,check_in,check_out,remarks) VALUES(?,?,?,?,?,?) ON CONFLICT(employee_id,attendance_date) DO UPDATE SET status=excluded.status,check_in=excluded.check_in,check_out=excluded.check_out,remarks=excluded.remarks,updated_at=CURRENT_TIMESTAMP");
  $s->execute([$employee,$d,$status,$in?:null,$out?:null,$remarks]);flash('success','Attendance saved.');
 }catch(Throwable $e){flash('error',$e->getMessage());}
 redirect('/admin/attendance.php?date='.urlencode($date));
}
$employees=$pdo->query("SELECT e.id,e.employee_code,e.full_name,d.name department_name FROM employees e LEFT JOIN departments d ON d.id=e.department_id WHERE e.status='Active' ORDER BY e.full_name")->fetchAll();
$s=$pdo->prepare("SELECT a.* FROM attendance a WHERE a.attendance_date=?");$s->execute([$date]);$marked=[];foreach($s as $r)$marked[$r['employee_id']]=$r;
$summary=['Present'=>0,'Absent'=>0,'Half Day'=>0,'Leave'=>0,'Not Marked'=>0];foreach($employees as $emp){$st=$marked[$emp['id']]['status']??'Not Marked';$summary[$st]++;}
require __DIR__.'/../includes/header.php'; ?>
<div class="page-head"><div><h1>Attendance</h1><p>Mark and update daily attendance for <?=e($date)?>.</p></div><form class="actions"><input type="date" name="date" value="<?=e($date)?>"><button class="btn btn-light">Load</button></form></div>
<div class="grid grid-4"><?php foreach($summary as $k=>$v):?><div class="card stat-card"><div class="stat-label"><?=e($k)?></div><div class="stat-value"><?=$v?></div></div><?php endforeach;?></div>
<div class="card" style="margin-top:16px"><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Status</th><th>Check in</th><th>Check out</th><th>Remarks</th><th>Save</th></tr>
<?php foreach($employees as $emp):$r=$marked[$emp['id']]??[];?>
<tr><form method="post"><td><strong><?=e($emp['employee_code'].' · '.$emp['full_name'])?></strong><br><small class="muted"><?=e($emp['department_name']??'-')?></small><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="employee_id" value="<?=$emp['id']?>"><input type="hidden" name="attendance_date" value="<?=e($date)?>"></td>
<td><select name="status"><?php foreach(['Present','Absent','Half Day','Leave'] as $st):?><option value="<?=e($st)?>" <?=((($r['status'] ?? '') === $st) ? 'selected' : '')?>><?=e($st)?></option><?php endforeach;?></select></td>
<td><input type="time" name="check_in" value="<?=e($r['check_in']??'')?>"></td><td><input type="time" name="check_out" value="<?=e($r['check_out']??'')?>"></td><td><input name="remarks" value="<?=e($r['remarks']??'')?>"></td><td><button class="btn btn-sm btn-primary">Save</button></td></form></tr>
<?php endforeach;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
