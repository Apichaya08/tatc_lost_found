
<?php
require_once 'config/connect.php';
require_once 'config/functions.php';
$page_title = 'หน้าแรก';
$stats = ['all'=>0,'searching'=>0,'returned'=>0];
$res = $conn->query("SELECT COUNT(*) total, SUM(status='searching') searching, SUM(status='returned') returned FROM items");
$row = $res->fetch_assoc();
$stats = ['all'=>(int)$row['total'], 'searching'=>(int)$row['searching'], 'returned'=>(int)$row['returned']];
$items = $conn->query("SELECT i.*, u.full_name FROM items i JOIN users u ON i.user_id=u.id ORDER BY i.created_at DESC LIMIT 8");
include 'includes/header.php';
?>
<section class="hero">
 <div class="hero-copy"><span class="eyebrow">TATC LOST & FOUND</span><h1>ของหายไม่ต้องกังวล<br><em>เราช่วยตามหาให้</em></h1>
 <p>พื้นที่กลางสำหรับแจ้งสิ่งของสูญหาย แจ้งพบสิ่งของ และติดตามสถานะภายในวิทยาลัยได้ง่าย ๆ</p>
 <div class="hero-actions"><a class="btn btn-primary" href="<?= is_logged_in() ? 'report.php' : 'login.php' ?>">＋ แจ้งสิ่งของ</a><a class="btn btn-outline" href="track.php">ติดตามด้วยรหัสรายการ</a></div></div>
 <div class="hero-art"><div class="art-circle">⌕</div><div class="floating-card"><span>✦</span><div><b>Lost something?</b><small>Let's find it together.</small></div></div></div>
</section>
<section class="stats-grid">
 <div class="stat-card"><span class="stat-icon blue">▣</span><div><strong><?= number_format($stats['all']) ?></strong><small>รายการทั้งหมด</small></div></div>
 <div class="stat-card"><span class="stat-icon orange">⌕</span><div><strong><?= number_format($stats['searching']) ?></strong><small>กำลังตามหา</small></div></div>
 <div class="stat-card"><span class="stat-icon green">✓</span><div><strong><?= number_format($stats['returned']) ?></strong><small>ส่งคืนแล้ว</small></div></div>
</section>
<section class="section-head"><div><span class="eyebrow">RECENT REPORTS</span><h2>รายการล่าสุด</h2><p>รายการแจ้งของหายและของที่พบภายในวิทยาลัย</p></div><a class="text-link" href="track.php">ติดตามรายการ →</a></section>
<div class="item-grid">
<?php if ($items->num_rows): while($item=$items->fetch_assoc()): ?>
 <article class="item-card">
  <a class="item-image" href="detail.php?id=<?= (int)$item['id'] ?>">
   <?php if ($item['image']): ?><img src="uploads/<?= e($item['image']) ?>" alt="<?= e($item['item_name']) ?>"><?php else: ?><span class="placeholder-icon">▧</span><?php endif; ?>
   <span class="type-tag"><?= $item['report_type']==='lost'?'ของหาย':'พบของ' ?></span>
  </a>
  <div class="item-content"><div class="item-meta"><span><?= e($item['category']) ?></span><span class="status <?= status_class($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></div>
  <h3><a href="detail.php?id=<?= (int)$item['id'] ?>"><?= e($item['item_name']) ?></a></h3><p>⌖ <?= e($item['location']) ?></p><small>รหัส <?= e($item['tracking_code']) ?></small></div>
 </article>
<?php endwhile; else: ?><div class="empty-state">ยังไม่มีรายการสิ่งของ เริ่มแจ้งรายการแรกได้เลย</div><?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
