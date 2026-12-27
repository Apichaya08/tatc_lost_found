<?php
require_once 'config/connect.php'; require_once 'config/functions.php'; require_login();
$page_title='บัญชีของฉัน'; $uid=(int)$_SESSION['user_id'];
$stmt=$conn->prepare("SELECT * FROM items WHERE user_id=? ORDER BY created_at DESC"); $stmt->bind_param("i",$uid); $stmt->execute(); $items=$stmt->get_result();
include 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">MY ACCOUNT</span><h1>สวัสดี <?= e($_SESSION['full_name']) ?></h1><p>จัดการรายการที่คุณแจ้งไว้และตรวจสอบรหัสติดตาม</p></section>
<div class="section-head"><div><h2>รายการของฉัน</h2><p>รายการที่คุณเป็นผู้แจ้ง</p></div><a class="btn btn-primary" href="report.php">＋ แจ้งสิ่งของ</a></div>
<div class="table-wrap"><table><thead><tr><th>รหัสรายการ</th><th>สิ่งของ</th><th>ประเภท</th><th>สถานะ</th><th>วันที่แจ้ง</th><th></th></tr></thead><tbody>
<?php if($items->num_rows): while($it=$items->fetch_assoc()): ?><tr><td><?= e($it['tracking_code']) ?></td><td><?= e($it['item_name']) ?></td><td><?= $it['report_type']==='lost'?'ของหาย':'พบของ' ?></td><td><span class="status <?= status_class($it['status']) ?>"><?= e(status_label($it['status'])) ?></span></td><td><?= e($it['created_at']) ?></td><td><a href="detail.php?id=<?= (int)$it['id'] ?>">ดู</a></td></tr><?php endwhile; else: ?><tr><td colspan="6" class="empty-cell">คุณยังไม่มีรายการสิ่งของ</td></tr><?php endif; ?>
</tbody></table></div>
<?php include 'includes/footer.php'; ?>
