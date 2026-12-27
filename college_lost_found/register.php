<?php
require_once 'config/connect.php'; require_once 'config/functions.php';
$page_title='สมัครสมาชิก'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['full_name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) $error='กรุณากรอกข้อมูลให้ครบ และรหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
 else {
  $stmt=$conn->prepare("SELECT id FROM users WHERE email=?"); $stmt->bind_param("s",$email); $stmt->execute();
  if ($stmt->get_result()->num_rows) $error='อีเมลนี้ถูกใช้งานแล้ว';
  else { $hash=password_hash($password,PASSWORD_DEFAULT); $stmt=$conn->prepare("INSERT INTO users(full_name,email,phone,password) VALUES(?,?,?,?)"); $stmt->bind_param("ssss",$name,$email,$phone,$hash); $stmt->execute(); header('Location: login.php?registered=1'); exit; }
 }
}
include 'includes/header.php';
?>
<div class="auth-wrap"><section class="auth-card"><span class="eyebrow">CREATE ACCOUNT</span><h1>สมัครสมาชิก</h1><p class="muted">สร้างบัญชีเพื่อแจ้งและจัดการรายการสิ่งของ</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>ชื่อ-นามสกุล<input name="full_name" required maxlength="120" value="<?= e($_POST['full_name']??'') ?>"></label>
<label>อีเมล<input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></label>
<label>เบอร์โทรศัพท์<input name="phone" maxlength="30" value="<?= e($_POST['phone']??'') ?>"></label>
<label>รหัสผ่าน<input type="password" name="password" minlength="8" required></label>
<button class="btn btn-primary full">สมัครสมาชิก</button></form><p class="auth-foot">มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p></section></div>
<?php include 'includes/footer.php'; ?>
