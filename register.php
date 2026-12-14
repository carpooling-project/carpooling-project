<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
if(user()) redirect(user()['role']==='Admin'?'admin/dashboard.php':'student/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['full_name']??''); $sid=trim($_POST['university_id']??'');
    $phone=trim($_POST['phone_number']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
    if(!$name||!$sid||!$phone||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<6) $error='Please complete all fields. Password must be at least 6 characters.';
    else {
        $q=$pdo->prepare("SELECT user_id FROM users WHERE university_id=? OR email=?"); $q->execute([$sid,$email]);
        if($q->fetch()) $error='University ID or email is already registered.';
        else {
            $q=$pdo->prepare("INSERT INTO users(full_name,university_id,phone_number,email,password,role,account_status) VALUES(?,?,?,?,?,'Student','active')");
            $q->execute([$name,$sid,$phone,$email,password_hash($pass,PASSWORD_DEFAULT)]);
            flash('Account created successfully. You can now log in.'); redirect('login.php');
        }
    }
}
page_header('Create account');
?>
<div class="auth-wrap"><div class="auth-side"><span class="eyebrow">WELCOME TO UNIRIDE</span><h1>Make your<br>commute <span>better.</span></h1><p>Join your university community and make every seat count.</p></div><div class="form-card"><h2>Create account</h2><p class="muted">Register as a university student.</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="form">
<label>Full name<input name="full_name" required value="<?=e($_POST['full_name']??'')?>"></label>
<label>University ID<input name="university_id" required value="<?=e($_POST['university_id']??'')?>"></label>
<label>Phone number<input name="phone_number" required value="<?=e($_POST['phone_number']??'')?>"></label>
<label>Email address<input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></label>
<label>Password<input type="password" name="password" minlength="6" required></label>
<button class="btn primary full">Create account</button></form><p class="form-foot">Already registered? <a href="login.php">Log in</a></p></div></div>
<?php page_footer(); ?>