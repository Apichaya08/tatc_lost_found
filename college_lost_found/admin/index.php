<?php
require_once '../config/connect.php'; require_once '../config/functions.php'; require_admin();
$page_title='จัดการระบบ';
$counts=$conn->query("SELECT COUNT(*) total, SUM(status='searching') searching, SUM(status='found') found, SUM(status='returned') returned FROM items")->fetch_assoc();
$users=(int)$conn->query("SELECT COUNT(*) n FROM users")->fetch_assoc()['n'];
$items=$conn->query("SELECT i.*,u.full_name FROM items i JOIN users u ON i.user_id=u.id ORDER BY i.created_at DESC");
include '../includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">ADMIN CONTROL PANEL</span><h1>จัดการระบบ</h1><p>ภาพรวมรายการแจ้งสิ่งของและจัดการสถานะ</p></section>
<div class="stats-grid">
<div class="stat-card"><span class="stat-icon blue">▣</span><div><strong><?= (int)$counts['total'] ?></strong><small>รายการทั้งหมด</small></div></div>
<div class="stat-card"><span class="stat-icon orange">⌕</span><div><strong><?= (int)$counts['searching'] ?></strong><small>กำลังตามหา</small></div></div>
<div class="stat-card"><span class="stat-icon green">✓</span><div><strong><?= (int)$counts['returned'] ?></strong><small>ส่งคืนแล้ว</small></div></div>
<div class="stat-card"><span class="stat-icon purple">♙</span><div><strong><?= $users ?></strong><small>สมาชิก</small></div></div>
</div>
<div class="section-head"><div><h2>จัดการรายการสิ่งของ</h2><p>เปลี่ยนสถานะรายการตามความคืบหน้า</p></div></div>
<div class="table-wrap"><table><thead><tr><th>รหัส</th><th>สิ่งของ</th><th>ผู้แจ้ง</th><th>ประเภท</th><th>สถานะ</th><th>บันทึก</th></tr></thead><tbody>
<?php while($it=$items->fetch_assoc()): ?><tr><td><?= e($it['tracking_code']) ?></td><td><?= e($it['item_name']) ?></td><td><?= e($it['full_name']) ?></td><td><?= $it['report_type']==='lost'?'ของหาย':'พบของ' ?></td><td><span class="status <?= status_class($it['status']) ?>"><?= e(status_label($it['status'])) ?></span></td><td><form class="inline-form" method="post" action="update_status.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$it['id'] ?>"><select name="status"><option value="searching" <?= $it['status']==='searching'?'selected':'' ?>>กำลังตามหา</option><option value="found" <?= $it['status']==='found'?'selected':'' ?>>พบสิ่งของแล้ว</option><option value="contacted" <?= $it['status']==='contacted'?'selected':'' ?>>ติดต่อเจ้าของแล้ว</option><option value="returned" <?= $it['status']==='returned'?'selected':'' ?>>ส่งคืนเจ้าของแล้ว</option></select><button class="btn btn-small btn-primary">บันทึก</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php include '../includes/footer.php'; ?>
