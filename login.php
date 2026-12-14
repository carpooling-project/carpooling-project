<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
if(user()) redirect(user()['role']==='Admin'?'admin/dashboard.php':'student/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $q=$pdo->prepare("SELECT * FROM users WHERE email=?"); $q->execute([trim($_POST['email']??'')]); $u=$q->fetch();
    if($u && password_verify($_POST['password']??'',$u['password']) && $u['account_status']==='active'){
        session_regenerate_id(true); $_SESSION['user']=['user_id'=>$u['user_id'],'full_name'=>$u['full_name'],'email'=>$u['email'],'role'=>$u['role'],'account_status'=>$u['account_status']];
        redirect($u['role']==='Admin'?'admin/dashboard.php':'student/dashboard.php');
    } else $error='Invalid login details or your account is disabled.';
}
page_header('Login');
?>
<div class="auth-wrap"><div class="auth-side"><span class="eyebrow">YOUR CAMPUS. YOUR COMMUNITY.</span><h1>Good rides<br>start <span>here.</span></h1><p>Log in to find a ride or share your available seats.</p></div><div class="form-card"><h2>Welcome back</h2><p class="muted">Enter your account details to continue.</p><?php if(isset($_GET['disabled'])): ?><div class="alert error">Your account is disabled. Contact the administrator.</div><?php endif; ?><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="form"><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn primary full">Log in</button></form><p class="form-foot">New to UniRide? <a href="register.php">Create an account</a></p></div></div>
<?php page_footer(); ?>