<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');
$pageTitle='Departments';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/departments.php');}
 $action=$_POST['action']??'';
 try{
  if($action==='add'){
   $name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');
   if($name==='') throw new Exception('Department name is required.');
   $s=$pdo->prepare("INSERT INTO departments(name,description,status) VALUES(?,?,?)");$s->execute([$name,$desc,'Active']);flash('success','Department added.');
  }elseif($action==='update'){
   $id=(int)$_POST['id'];$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$status=$_POST['status']??'Active';
   if(!$id||$name==='')throw new Exception('Invalid department details.');
   $s=$pdo->prepare("UPDATE departments SET name=?,description=?,status=? WHERE id=?");$s->execute([$name,$desc,$status,$id]);flash('success','Department updated.');
  }
 }catch(Throwable $e){flash('error',str_contains($e->getMessage(),'UNIQUE')?'Department name already exists.':$e->getMessage());}
 redirect('/admin/departments.php');
}
$rows=$pdo->query("SELECT d.*,COUNT(e.id) employee_count FROM departments d LEFT JOIN employees e ON e.department_id=d.id GROUP BY d.id ORDER BY d.name")->fetchAll();
require __DIR__.'/../includes/header.php'; ?>
<div class="page-head"><div><h1>Departments</h1><p>Manage organization departments and their status.</p></div></div>
<div class="grid grid-2">
<div class="card"><h2 class="card-title">Add department</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add"><div class="field"><label>Name</label><input name="name" required></div><div class="field"><label>Description</label><textarea name="description"></textarea></div><button class="btn btn-primary">Add Department</button></form></div>
<div class="card"><h2 class="card-title">Department list</h2><div class="table-wrap"><table class="table"><tr><th>Name</th><th>Employees</th><th>Status</th><th>Update</th></tr><?php foreach($rows as $r): ?><tr><td><strong><?=e($r['name'])?></strong><br><small class="muted"><?=e($r['description'])?></small></td><td><?= (int)$r['employee_count']?></td><td><span class="badge <?=$r['status']==='Active'?'badge-success':'badge-danger'?>"><?=e($r['status'])?></span></td><td><form method="post" class="actions"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=$r['id']?>"><input name="name" value="<?=e($r['name'])?>" required style="max-width:150px"><select name="status" style="max-width:110px"><option <?=$r['status']==='Active'?'selected':''?>>Active</option><option <?=$r['status']==='Inactive'?'selected':''?>>Inactive</option></select><input type="hidden" name="description" value="<?=e($r['description'])?>"><button class="btn btn-sm btn-light">Save</button></form></td></tr><?php endforeach;?></table></div></div>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
