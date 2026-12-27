<?php
require_once __DIR__ . '/../config/functions.php';
$page_title = $page_title ?? 'ของหายได้คืน';
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | ของหายได้คืน</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-icon">⌕</span><span>ของหาย<span class="brand-accent">ได้คืน</span><small>TATC LOST & FOUND</small></span></a>
  <button class="menu-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
  <nav class="nav-links">
    <a href="index.php">หน้าแรก</a>
    <a href="track.php">ติดตามสิ่งของ</a>
    <?php if (is_logged_in()): ?>
      <a href="report.php">แจ้งสิ่งของ</a>
      <a href="dashboard.php">บัญชีของฉัน</a>
      <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a href="admin/index.php">จัดการระบบ</a><?php endif; ?>
      <a class="nav-cta" href="logout.php">ออกจากระบบ</a>
    <?php else: ?>
      <a href="login.php">เข้าสู่ระบบ</a><a class="nav-cta" href="register.php">สมัครสมาชิก</a>
    <?php endif; ?>
    <button class="theme-toggle" type="button" aria-label="เปลี่ยนโหมด" onclick="toggleTheme()">◐</button>
  </nav>
</header>
<main class="container">
