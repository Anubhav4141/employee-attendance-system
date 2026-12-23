<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');$pageTitle='Reports';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
if(isset($_GET['export'])&&$_GET['export']==='attendance'){
 header('Content-Type:text/csv');header('Content-Disposition: attachment; filename="attendance-report.csv"');$out=fopen('php://output','w');fputcsv($out,['Employee Code','Employee','Department','Date','Status','Check In','Check Out','Remarks'],',','"','\\');$s=$pdo->prepare("SELECT e.employee_code,e.full_name,d.name department_name,a.attendance_date,a.status,a.check_in,a.check_out,a.remarks FROM attendance a JOIN employees e ON e.id=a.employee_id LEFT JOIN departments d ON d.id=e.department_id WHERE a.attendance_date BETWEEN ? AND ? ORDER BY a.attendance_date DESC,e.full_name");$s->execute([$from,$to]);foreach($s as $r)fputcsv($out,$r,',','"','\\');fclose($out);exit;}
$stats=$pdo->prepare("SELECT a.status,COUNT(*) total FROM attendance a WHERE a.attendance_date BETWEEN ? AND ? GROUP BY a.status");$stats->execute([$from,$to]);$att=['Present'=>0,'Absent'=>0,'Half Day'=>0,'Leave'=>0];foreach($stats as $r)$att[$r['status']]=(int)$r['total'];
$goalStats=$pdo->query("SELECT status,COUNT(*) total FROM goals GROUP BY status")->fetchAll();$gstat=[];foreach($goalStats as $r)$gstat[$r['status']]=$r['total'];
$leaveStats=$pdo->query("SELECT status,COUNT(*) total FROM leave_requests GROUP BY status")->fetchAll();$lstat=[];foreach($leaveStats as $r)$lstat[$r['status']]=$r['total'];
require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>Reports</h1><p>Quick operational summaries and CSV export.</p></div><a class="btn btn-primary" href="?from=<?=e($from)?>&to=<?=e($to)?>&export=attendance">Export Attendance CSV</a></div>
<div class="card"><form class="actions"><div class="field"><label>From</label><input type="date" name="from" value="<?=e($from)?>"></div><div class="field"><label>To</label><input type="date" name="to" value="<?=e($to)?>"></div><button class="btn btn-light" style="align-self:end">Apply</button></form></div>
<h2>Attendance</h2><div class="grid grid-4"><?php foreach($att as $k=>$v):?><div class="card stat-card"><div class="stat-label"><?=e($k)?></div><div class="stat-value"><?=$v?></div></div><?php endforeach;?></div>
<h2 style="margin-top:25px">Goals</h2><div class="grid grid-3"><?php foreach(['Not Started','In Progress','Completed'] as $k):?><div class="card stat-card"><div class="stat-label"><?=e($k)?></div><div class="stat-value"><?= (int)($gstat[$k]??0)?></div></div><?php endforeach;?></div>
<h2 style="margin-top:25px">Leaves</h2><div class="grid grid-3"><?php foreach(['Pending','Approved','Rejected'] as $k):?><div class="card stat-card"><div class="stat-label"><?=e($k)?></div><div class="stat-value"><?= (int)($lstat[$k]??0)?></div></div><?php endforeach;?></div>
<?php require __DIR__.'/../includes/footer.php';?>
