<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) redirect('/index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']=(int)$user['id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['role']=$user['role'];
        $_SESSION['employee_id']=(int)($user['employee_id'] ?? 0);
        redirect('/index.php');
    }
    $error='Invalid username or password.';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Login · PeoplePulse</title><link rel="stylesheet" href="/assets/css/app.css"></head>
<body>
<div class="login-page">
<section class="login-hero">
<div>
<div class="brand" style="padding:0;border:0"><div class="brand-mark">P</div><div><strong>PeoplePulse</strong><small>Employee Management</small></div></div>
<h1>Manage people.<br>Measure performance.</h1>
<p>A simple employee attendance, leave, goals and performance management system built for growing teams.</p>
<div class="login-features"><div class="login-feature"><strong>Attendance</strong><br><small>Daily workforce tracking</small></div><div class="login-feature"><strong>Performance</strong><br><small>Reviews & ratings</small></div><div class="login-feature"><strong>Goals</strong><br><small>Progress tracking</small></div><div class="login-feature"><strong>Leaves</strong><br><small>Approval workflow</small></div></div>
</div>
</section>
<section class="login-box"><div class="login-form">
<h2>Welcome back</h2><div class="sub">Sign in to your PeoplePulse workspace.</div>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<div class="field"><label>Username</label><input name="username" type="email" autocomplete="username" required placeholder="you@example.com"></div>
<div class="field"><label>Password</label><input name="password" type="password" autocomplete="current-password" required placeholder="••••••••"></div>
<button class="btn btn-primary" style="width:100%;margin-top:5px">Sign in</button>
</form>
<div class="login-demo"><strong>Demo accounts</strong><br>Admin: admin@peoplepulse.local / Admin@123<br>Manager: manager@peoplepulse.local / Manager@123<br>Employee: employee@peoplepulse.local / Employee@123</div>
</div></section>
</div></body></html>
