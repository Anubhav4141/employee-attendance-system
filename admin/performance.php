<?php
require_once __DIR__.'/../includes/auth.php'; require_role('admin');$pageTitle='Performance Reviews';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){flash('error','Invalid request.');redirect('/admin/performance.php');}
 try{
  $employee=(int)$_POST['employee_id'];$period=trim($_POST['evaluation_period']??'');$date=trim($_POST['review_date']??'');$comments=trim($_POST['comments']??'');$ratings=$_POST['rating']??[];$itemComments=$_POST['criterion_comment']??[];
  $criteria=$pdo->query("SELECT id FROM performance_criteria WHERE status='Active' ORDER BY id")->fetchAll();
  if(!$employee||$period===''||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date))throw new Exception('Employee, evaluation period and valid review date are required.');
  if(!$criteria)throw new Exception('Add at least one active performance criterion.');
  $total=0;
  foreach($criteria as $c){$cid=(int)$c['id'];if(!isset($ratings[$cid])||!in_array((int)$ratings[$cid],[1,2,3,4,5],true))throw new Exception('Every criterion needs a rating from 1 to 5.');$total+=(int)$ratings[$cid];}
  $score=round($total/count($criteria),2);
  $pdo->beginTransaction();
  $s=$pdo->prepare("INSERT INTO performance_reviews(employee_id,evaluator_id,evaluation_period,review_date,overall_score,comments,status) VALUES(?,?,?,?,?,?,?)");$s->execute([$employee,current_user_id(),$period,$date,$score,$comments,'Finalized']);$rid=(int)$pdo->lastInsertId();
  $s=$pdo->prepare("INSERT INTO performance_review_items(review_id,criterion_id,rating,comment) VALUES(?,?,?,?)");
  foreach($criteria as $c){$cid=(int)$c['id'];$s->execute([$rid,$cid,(int)$ratings[$cid],trim($itemComments[$cid]??'')]);}
  $pdo->commit();flash('success','Performance review created successfully.');
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error',$e->getMessage());}redirect('/admin/performance.php');
}
$employees=$pdo->query("SELECT e.id,e.employee_code,e.full_name,e.designation FROM employees e WHERE e.status='Active' ORDER BY e.full_name")->fetchAll();
$criteria=$pdo->query("SELECT * FROM performance_criteria WHERE status='Active' ORDER BY id")->fetchAll();
$reviews=$pdo->query("SELECT pr.*,e.employee_code,e.full_name,u.username evaluator FROM performance_reviews pr JOIN employees e ON e.id=pr.employee_id LEFT JOIN users u ON u.id=pr.evaluator_id ORDER BY pr.review_date DESC,pr.id DESC")->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="page-head"><div><h1>Performance Reviews</h1><p>Create structured employee evaluations with 1–5 ratings.</p></div></div>
<div class="card"><h2 class="card-title">Create review</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="form-grid"><div class="field"><label>Employee</label><select name="employee_id" required><option value="">Select employee</option><?php foreach($employees as $emp):?><option value="<?=$emp['id']?>"><?=e($emp['employee_code'].' · '.$emp['full_name'].' · '.$emp['designation'])?></option><?php endforeach;?></select></div><div class="field"><label>Evaluation Period</label><input name="evaluation_period" placeholder="Q3 2026" required></div><div class="field"><label>Review Date</label><input type="date" name="review_date" value="<?=date('Y-m-d')?>" required></div></div>
<div class="grid grid-2" style="margin-top:14px"><?php foreach($criteria as $c):?><div class="review-item"><strong><?=e($c['name'])?></strong><p class="muted"><?=e($c['description'])?></p><div class="field"><label>Rating</label><select name="rating[<?=$c['id']?>]" required><option value="">Select</option><?php for($i=1;$i<=5;$i++):?><option value="<?=$i?>"><?=$i?> / 5 — <?=['','Poor','Needs Improvement','Satisfactory','Good','Excellent'][$i]?></option><?php endfor;?></select></div><div class="field"><label>Comment</label><textarea name="criterion_comment[<?=$c['id']?>]" placeholder="Optional"></textarea></div></div><?php endforeach;?></div>
<div class="field" style="margin-top:14px"><label>Overall Comments</label><textarea name="comments"></textarea></div><button class="btn btn-primary">Finalize Review</button></form></div>
<div class="card" style="margin-top:16px"><h2 class="card-title">Review history</h2><div class="table-wrap"><table class="table"><tr><th>Employee</th><th>Period</th><th>Date</th><th>Score</th><th>Status</th><th>Evaluator</th><th>Comments</th></tr><?php foreach($reviews as $r):?><tr><td><strong><?=e($r['employee_code'].' · '.$r['full_name'])?></strong></td><td><?=e($r['evaluation_period'])?></td><td><?=e($r['review_date'])?></td><td><span class="rating-stars"><?=number_format($r['overall_score'],2)?> / 5</span></td><td><span class="badge badge-success"><?=e($r['status'])?></span></td><td><?=e($r['evaluator']??'-')?></td><td><?=e($r['comments']??'-')?></td></tr><?php endforeach;?></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
