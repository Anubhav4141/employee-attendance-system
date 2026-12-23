<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');
$pageTitle='Employees';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/employees.php');}
 try{
  $action=$_POST['action']??'';
  $id=(int)($_POST['id']??0);$code=trim($_POST['employee_code']??'');$name=trim($_POST['full_name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$dept=(int)($_POST['department_id']??0);$manager=(int)($_POST['manager_id']??0);$designation=trim($_POST['designation']??'');$joining=trim($_POST['joining_date']??'');$status=$_POST['status']??'Active';
  if($code===''||$name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new Exception('Employee code, name and valid email are required.');
  if($manager===$id && $id>0)throw new Exception('Employee cannot be their own manager.');
  if($action==='add'){
   $s=$pdo->prepare("INSERT INTO employees(employee_code,full_name,email,phone,department_id,manager_id,designation,joining_date,status) VALUES(?,?,?,?,?,?,?,?,?)");$s->execute([$code,$name,$email,$phone,$dept?:null,$manager?:null,$designation,$joining,$status]);flash('success','Employee added successfully.');
  }elseif($action==='update'){
   $s=$pdo->prepare("UPDATE employees SET employee_code=?,full_name=?,email=?,phone=?,department_id=?,manager_id=?,designation=?,joining_date=?,status=?,updated_at=CURRENT_TIMESTAMP WHERE id=?");$s->execute([$code,$name,$email,$phone,$dept?:null,$manager?:null,$designation,$joining,$status,$id]);flash('success','Employee updated successfully.');
  }
 }catch(Throwable $e){flash('error',str_contains($e->getMessage(),'UNIQUE')?'Employee code or email already exists.':$e->getMessage());}
 redirect('/admin/employees.php');
}
$deps=$pdo->query("SELECT id,name FROM departments WHERE status='Active' ORDER BY name")->fetchAll();
$people=$pdo->query("SELECT id,employee_code,full_name FROM employees WHERE status='Active' ORDER BY full_name")->fetchAll();
$employees=$pdo->query("SELECT e.*,d.name department_name,m.full_name manager_name FROM employees e LEFT JOIN departments d ON d.id=e.department_id LEFT JOIN employees m ON m.id=e.manager_id ORDER BY e.id DESC")->fetchAll();
require __DIR__.'/../includes/header.php'; ?>
<div class="page-head"><div><h1>Employees</h1><p>Create and maintain employee records.</p></div></div>
<div class="card"><h2 class="card-title">Add employee</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add"><div class="form-grid">
<div class="field"><label>Employee Code</label><input name="employee_code" placeholder="EMP004" required></div><div class="field"><label>Full Name</label><input name="full_name" required></div>
<div class="field"><label>Email</label><input name="email" type="email" required></div><div class="field"><label>Phone</label><input name="phone"></div>
<div class="field"><label>Department</label><select name="department_id"><option value="">Select</option><?php foreach($deps as $d):?><option value="<?=$d['id']?>"><?=e($d['name'])?></option><?php endforeach;?></select></div>
<div class="field"><label>Manager</label><select name="manager_id"><option value="">None</option><?php foreach($people as $p):?><option value="<?=$p['id']?>"><?=e($p['employee_code'].' - '.$p['full_name'])?></option><?php endforeach;?></select></div>
<div class="field"><label>Designation</label><input name="designation" placeholder="Software Developer"></div><div class="field"><label>Joining Date</label><input name="joining_date" type="date"></div>
</div><button class="btn btn-primary">Add Employee</button></form></div>
<div class="card"><h2 class="card-title">Employee directory</h2><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Department</th><th>Manager</th><th>Designation</th><th>Status</th><th>Update</th></tr>
<?php foreach($employees as $e1): ?><tr><td><strong><?=e($e1['employee_code'])?> · <?=e($e1['full_name'])?></strong><br><small class="muted"><?=e($e1['email'])?> · <?=e($e1['phone'])?></small></td><td><?=e($e1['department_name']??'-')?></td><td><?=e($e1['manager_name']??'-')?></td><td><?=e($e1['designation']??'-')?></td><td><span class="badge <?=$e1['status']==='Active'?'badge-success':'badge-danger'?>"><?=e($e1['status'])?></span></td><td><details><summary class="btn btn-sm btn-light">Edit</summary><form method="post" style="min-width:280px;margin-top:10px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=$e1['id']?>"><input name="employee_code" value="<?=e($e1['employee_code'])?>" required><input name="full_name" value="<?=e($e1['full_name'])?>" required><input name="email" type="email" value="<?=e($e1['email'])?>" required><input name="phone" value="<?=e($e1['phone'])?>"><select name="department_id"><option value="">None</option><?php foreach($deps as $d):?><option value="<?=$d['id']?>" <?=$e1['department_id']==$d['id']?'selected':''?>><?=e($d['name'])?></option><?php endforeach;?></select><select name="manager_id"><option value="">None</option><?php foreach($people as $p):?><option value="<?=$p['id']?>" <?=$e1['manager_id']==$p['id']?'selected':''?>><?=e($p['employee_code'].' - '.$p['full_name'])?></option><?php endforeach;?></select><input name="designation" value="<?=e($e1['designation'])?>"><input name="joining_date" type="date" value="<?=e($e1['joining_date'])?>"><select name="status"><option <?=$e1['status']==='Active'?'selected':''?>>Active</option><option <?=$e1['status']==='Inactive'?'selected':''?>>Inactive</option></select><button class="btn btn-sm btn-primary">Save</button></form></details></td></tr><?php endforeach;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
