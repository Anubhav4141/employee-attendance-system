<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$pageTitle='System Check';
$tables=['users','departments','employees','attendance','leave_requests','performance_criteria','performance_reviews','performance_review_items','goals'];
$results=[];
foreach($tables as $table){
    $exists=(bool)$pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name=". $pdo->quote($table))->fetchColumn();
    $results[$table]=$exists;
}
require __DIR__.'/includes/header.php';
?>
<div class="page-head"><div><h1>System Check</h1><p>Quick verification that the application database is ready.</p></div></div>
<div class="card">
<div class="table-wrap"><table class="table"><tr><th>Component</th><th>Status</th></tr>
<tr><td>PHP PDO SQLite</td><td><span class="badge badge-success">Available</span></td></tr>
<?php foreach($results as $table=>$ok): ?><tr><td><?=e($table)?></td><td><span class="badge <?=$ok?'badge-success':'badge-danger'?>"><?=$ok?'Ready':'Missing'?></span></td></tr><?php endforeach;?>
</table></div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
