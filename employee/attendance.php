<?php
require_once __DIR__.'/../includes/auth.php'; require_role('employee');$pageTitle='My Attendance';$emp=current_employee_id();$month=$_GET['month']??date('Y-m');
if(!preg_match('/^\d{4}-\d{2}$/',$month))$month=date('Y-m');
$start=$month.'-01';$end=date('Y-m-t',strtotime($start));
$s=$pdo->prepare("SELECT * FROM attendance WHERE employee_id=? AND attendance_date BETWEEN ? AND ? ORDER BY attendance_date DESC");$s->execute([$emp,$start,$end]);$rows=$s->fetchAll();
$count=['Present'=>0,'Absent'=>0,'Half Day'=>0,'Leave'=>0];foreach($rows as $r)if(isset($count[$r['status']]))$count[$r['status']]++;
$working=$count['Present']+$count['Absent']+$count['Half Day'];$rate=$working?round($count['Present']/$working*100,1):0;
require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>My Attendance</h1><p>Attendance history and monthly summary.</p></div><form class="actions"><input type="month" name="month" value="<?=e($month)?>"><button class="btn btn-light">Load</button></form></div>
<div class="grid grid-4"><?php foreach($count as $k=>$v):?><div class="card stat-card"><div class="stat-label"><?=e($k)?></div><div class="stat-value"><?=$v?></div></div><?php endforeach;?></div>
<div class="card" style="margin-top:16px"><div style="display:flex;justify-content:space-between"><h2 class="card-title">Attendance rate</h2><strong><?= $rate ?>%</strong></div><div class="progress"><span style="width:<?=$rate?>%"></span></div></div>
<div class="card" style="margin-top:16px"><div class="table-wrap"><table class="table"><tr><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Remarks</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['attendance_date'])?></td><td><span class="badge <?=$r['status']==='Present'?'badge-success':($r['status']==='Absent'?'badge-danger':'badge-warning')?>"><?=e($r['status'])?></span></td><td><?=e($r['check_in']??'-')?></td><td><?=e($r['check_out']??'-')?></td><td><?=e($r['remarks']??'-')?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="5" class="empty">No attendance records for this month.</td></tr><?php endif;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
