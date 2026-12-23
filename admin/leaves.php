<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');$pageTitle='Leave Requests';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/leaves.php');}
 $id=(int)$_POST['id'];$status=$_POST['status']??'';
 if(in_array($status,['Approved','Rejected'],true)){
  $s=$pdo->prepare("UPDATE leave_requests SET status=?,reviewed_by=?,reviewed_at=CURRENT_TIMESTAMP WHERE id=? AND status='Pending'");$s->execute([$status,current_user_id(),$id]);
  flash($s->rowCount()?'success':'warning',$s->rowCount()?'Leave request '.$status.'.':'This request was already reviewed.');
 }
 redirect('/admin/leaves.php');
}
$filter=$_GET['status']??'All';$where='';$params=[];if(in_array($filter,['Pending','Approved','Rejected'],true)){$where='WHERE lr.status=?';$params[]=$filter;}
$s=$pdo->prepare("SELECT lr.*,e.employee_code,e.full_name,d.name department_name,u.username reviewer FROM leave_requests lr JOIN employees e ON e.id=lr.employee_id LEFT JOIN departments d ON d.id=e.department_id LEFT JOIN users u ON u.id=lr.reviewed_by $where ORDER BY lr.created_at DESC");$s->execute($params);$rows=$s->fetchAll();
require __DIR__.'/../includes/header.php'; ?>
<div class="page-head"><div><h1>Leave Requests</h1><p>Review employee leave applications.</p></div><div class="actions"><?php foreach(['All','Pending','Approved','Rejected'] as $f):?><a class="btn <?=$filter===$f?'btn-primary':'btn-light'?>" href="?status=<?=urlencode($f)?>"><?=$f?></a><?php endforeach;?></div></div>
<div class="card"><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Period</th><th>Reason</th><th>Status</th><th>Reviewed</th><th>Action</th></tr>
<?php foreach($rows as $r):?><tr><td><strong><?=e($r['employee_code'].' · '.$r['full_name'])?></strong><br><small class="muted"><?=e($r['department_name']??'-')?></small></td><td><?=e($r['start_date'])?> → <?=e($r['end_date'])?></td><td><?=nl2br(e($r['reason']))?></td><td><span class="badge <?=$r['status']==='Approved'?'badge-success':($r['status']==='Rejected'?'badge-danger':'badge-warning')?>"><?=e($r['status'])?></span></td><td><?=e($r['reviewer']??'-')?></td><td><?php if($r['status']==='Pending'):?><form method="post" class="actions"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-success" name="status" value="Approved">Approve</button><button class="btn btn-sm btn-danger" name="status" value="Rejected">Reject</button></form><?php else:?>—<?php endif;?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="6" class="empty">No leave requests found.</td></tr><?php endif;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
