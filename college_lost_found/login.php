<?php
require_once 'config/connect.php'; require_once 'config/functions.php';
$page_title='เข้าสู่ระบบ'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $stmt=$conn->prepare("SELECT id,full_name,email,password,role FROM users WHERE email=?"); $stmt->bind_param("s",$email); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
 if ($user && password_verify($password,$user['password'])) {
  session_regenerate_id(true); $_SESSION['user_id']=$user['id']; $_SESSION['full_name']=$user['full_name']; $_SESSION['role']=$user['role'];
  header('Location: dashboard.php'); exit;
 } else $error='อีเมลหรือรหัสผ่านไม่ถูกต้อง';
}
include 'includes/header.php';
?>
<div class="auth-wrap"><section class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>เข้าสู่ระบบ</h1><p class="muted">เข้าสู่ระบบเพื่อแจ้งและติดตามสิ่งของ</p>
<?php if(isset($_GET['registered'])): ?><div class="alert success">สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ</div><?php endif; ?>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>อีเมล<input type="email" name="email" required></label><label>รหัสผ่าน<input type="password" name="password" required></label>
<button class="btn btn-primary full">เข้าสู่ระบบ</button></form><p class="auth-foot">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p></section></div>
<?php include 'includes/footer.php'; ?>
