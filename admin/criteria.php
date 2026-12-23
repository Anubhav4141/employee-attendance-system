<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');$pageTitle='Performance Criteria';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/criteria.php');}
 try{$action=$_POST['action']??'';$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$status=$_POST['status']??'Active';
  if($name==='')throw new Exception('Criteria name is required.');
  if($action==='add'){$s=$pdo->prepare("INSERT INTO performance_criteria(name,description,status) VALUES(?,?,?)");$s->execute([$name,$desc,'Active']);flash('success','Criteria added.');}
  elseif($action==='update'){$id=(int)$_POST['id'];$s=$pdo->prepare("UPDATE performance_criteria SET name=?,description=?,status=? WHERE id=?");$s->execute([$name,$desc,$status,$id]);flash('success','Criteria updated.');}
 }catch(Throwable $e){flash('error',str_contains($e->getMessage(),'UNIQUE')?'Criteria already exists.':$e->getMessage());}redirect('/admin/criteria.php');
}
$rows=$pdo->query("SELECT * FROM performance_criteria ORDER BY id DESC")->fetchAll();require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>Performance Criteria</h1><p>Define the measures used during performance reviews.</p></div></div>
<div class="grid grid-2"><div class="card"><h2 class="card-title">Add criterion</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add"><div class="field"><label>Name</label><input name="name" required placeholder="Communication"></div><div class="field"><label>Description</label><textarea name="description"></textarea></div><button class="btn btn-primary">Add Criterion</button></form></div>
<div class="card"><h2 class="card-title">Criteria</h2><?php foreach($rows as $r):?><details class="review-item"><summary><strong><?=e($r['name'])?></strong> · <span class="badge"><?=$r['status']?></span></summary><form method="post" style="margin-top:12px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=$r['id']?>"><div class="field"><label>Name</label><input name="name" value="<?=e($r['name'])?>" required></div><div class="field"><label>Description</label><textarea name="description"><?=e($r['description'])?></textarea></div><div class="field"><label>Status</label><select name="status"><option <?=$r['status']==='Active'?'selected':''?>>Active</option><option <?=$r['status']==='Inactive'?'selected':''?>>Inactive</option></select></div><button class="btn btn-sm btn-light">Save</button></form></details><?php endforeach;?></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
