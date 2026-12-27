<?php
require_once 'config/connect.php'; require_once 'config/functions.php';
$id=(int)($_GET['id']??0); $stmt=$conn->prepare("SELECT i.*,u.full_name FROM items i JOIN users u ON i.user_id=u.id WHERE i.id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $item=$stmt->get_result()->fetch_assoc();
if (!$item) { http_response_code(404); exit('ไม่พบรายการสิ่งของ'); }
$page_title=$item['item_name']; include 'includes/header.php';
?>
<section class="page-heading"><a class="text-link" href="index.php">← กลับหน้าแรก</a><span class="eyebrow">ITEM DETAILS</span><h1><?= e($item['item_name']) ?></h1></section>
<div class="detail-layout"><div class="detail-photo"><?php if($item['image']): ?><img src="uploads/<?= e($item['image']) ?>" alt="<?= e($item['item_name']) ?>"><?php else: ?><span class="placeholder-icon">▧</span><?php endif; ?></div>
<div class="detail-info"><div class="item-meta"><span class="type-tag"><?= $item['report_type']==='lost'?'แจ้งของหาย':'แจ้งพบของ' ?></span><span class="status <?= status_class($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></div>
<h2>รายละเอียดสิ่งของ</h2><p><?= nl2br(e($item['description'] ?: 'ไม่มีรายละเอียดเพิ่มเติม')) ?></p>
<dl class="detail-list"><dt>หมวดหมู่</dt><dd><?= e($item['category']) ?></dd><dt>สถานที่</dt><dd><?= e($item['location']) ?></dd><dt>วันที่</dt><dd><?= e($item['item_date']) ?></dd><dt>ผู้แจ้ง</dt><dd><?= e($item['full_name']) ?></dd><dt>ช่องทางติดต่อ</dt><dd><?= e($item['contact']) ?></dd><dt>รหัสติดตาม</dt><dd><strong><?= e($item['tracking_code']) ?></strong></dd></dl>
<a class="btn btn-primary" href="track.php">ติดตามสถานะ</a></div></div>
<?php include 'includes/footer.php'; ?>
