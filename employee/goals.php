<?php
require_once __DIR__.'/../includes/auth.php'; require_role('employee');$pageTitle='My Goals';$emp=current_employee_id();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/employee/goals.php');}
 $id=(int)$_POST['goal_id'];$progress=(int)$_POST['progress'];
 if($progress<0||$progress>100)flash('error','Progress must be between 0 and 100.');
 else{$status=$progress===0?'Not Started':($progress>=100?'Completed':'In Progress');$s=$pdo->prepare("UPDATE goals SET progress=?,status=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND employee_id=?");$s->execute([$progress,$status,$id,$emp]);flash($s->rowCount()?'success':'error',$s->rowCount()?'Goal progress updated.':'Goal not found.');}
 redirect('/employee/goals.php');
}
$s=$pdo->prepare("SELECT * FROM goals WHERE employee_id=? ORDER BY due_date ASC,id DESC");$s->execute([$emp]);$goals=$s->fetchAll();require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>My Goals</h1><p>Keep your assigned targets up to date.</p></div></div>
<div class="grid grid-2"><?php foreach($goals as $g):?><div class="card"><div style="display:flex;justify-content:space-between;gap:10px"><h2 class="card-title"><?=e($g['title'])?></h2><span class="badge <?=$g['status']==='Completed'?'badge-success':($g['status']==='In Progress'?'badge-info':'')?>"><?=e($g['status'])?></span></div><p class="muted"><?=nl2br(e($g['description']))?></p><p><strong>Target:</strong> <?=e($g['target'])?></p><p><strong>Due:</strong> <?=e($g['due_date'])?></p><div class="progress-row"><div class="progress"><span style="width:<?=min(100,(int)$g['progress'])?>%"></span></div><strong><?= (int)$g['progress']?>%</strong></div><form method="post" style="margin-top:15px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="goal_id" value="<?=$g['id']?>"><div class="field"><label>Update Progress</label><input type="number" name="progress" min="0" max="100" value="<?=$g['progress']?>" required></div><button class="btn btn-primary">Save Progress</button></form></div><?php endforeach;?><?php if(!$goals):?><div class="card empty">No goals have been assigned to you.</div><?php endif;?></div>
<?php require __DIR__.'/../includes/footer.php';?>
