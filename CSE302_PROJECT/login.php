<?php
require_once 'config.php';
if (!empty($_SESSION['user_id'])) { header('Location: '.($_SESSION['role']==='admin'?'admin_dashboard.php':'student_dashboard.php')); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=trim($_POST['email'] ?? ''); $password=$_POST['password'] ?? '';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || $password==='') $error='Enter a valid email and password.';
    else {
        $stmt=$conn->prepare('SELECT user_id,full_name,email,password_hash,role FROM users WHERE email=?');
        $stmt->bind_param('s',$email); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password,$user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']=(int)$user['user_id']; $_SESSION['full_name']=$user['full_name']; $_SESSION['role']=$user['role'];
            if ($user['role']==='student') { $profile=$conn->prepare('SELECT student_id FROM students WHERE user_id=?'); $profile->bind_param('i',$_SESSION['user_id']); $profile->execute(); $profileRow=$profile->get_result()->fetch_assoc(); if ($profileRow) $_SESSION['student_id']=(int)$profileRow['student_id']; }
            header('Location: '.($user['role']==='admin'?'admin_dashboard.php':'student_dashboard.php')); exit;
        } else $error='Incorrect email or password.';
    }
}
page_header('Login');
?>
<div class="auth-wrap"><section class="panel auth-panel"><p class="eyebrow">WELCOME BACK</p><h1>Sign in</h1><p class="muted">Access your advising workspace.</p>
<?php if($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
<label>Email address<input type="email" name="email" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn full" type="submit">Login</button></form>
<div class="demo-box"><b>Demo access</b><br>Admin: admin@ewubd.edu / Admin@123<br>Student: student@ewubd.edu / Student@123</div>
</section></div>
<?php page_footer(); ?>
