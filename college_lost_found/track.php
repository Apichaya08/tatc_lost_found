<?php
require_once 'config/connect.php'; require_once 'config/functions.php';
$page_title='ติดตามสิ่งของ'; $item=null; $searched=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $searched=true; $code=trim($_POST['tracking_code']??'');
 if ($code!=='') { $stmt=$conn->prepare("SELECT i.*,u.full_name FROM items i JOIN users u ON i.user_id=u.id WHERE i.tracking_code=?"); $stmt->bind_param("s",$code); $stmt->execute(); $item=$stmt->get_result()->fetch_assoc(); }
}
include 'includes/header.php';
?>
<section class="page-heading centered"><span class="eyebrow">TRACK YOUR ITEM</span><h1>ติดตามสิ่งของของคุณ</h1><p>กรอกรหัสรายการที่ได้รับหลังจากแจ้งของหายหรือแจ้งพบของ</p></section>
<div class="track-box"><form method="post" class="track-form"><input name="tracking_code" required placeholder="ตัวอย่าง TATC-261124-A1B2C3" value="<?= e($_POST['tracking_code']??'') ?>"><button class="btn btn-primary">ค้นหารายการ</button></form>
<?php if($searched && !$item): ?><div class="alert error">ไม่พบรหัสรายการนี้ กรุณาตรวจสอบรหัสแล้วลองอีกครั้ง</div><?php endif; ?>
<?php if($item): ?><div class="track-result"><div class="result-head"><div><small>รหัสรายการ</small><h2><?= e($item['tracking_code']) ?></h2></div><span class="status <?= status_class($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></div>
<div class="progress-track"><div class="progress-step <?= $item['status']!=='searching'?'done':'' ?>"><i>1</i><span>รับแจ้งรายการ</span></div><div class="progress-step <?= in_array($item['status'],['found','contacted','returned'])?'done':'' ?>"><i>2</i><span>พบสิ่งของ</span></div><div class="progress-step <?= in_array($item['status'],['contacted','returned'])?'done':'' ?>"><i>3</i><span>ติดต่อเจ้าของ</span></div><div class="progress-step <?= $item['status']==='returned'?'done':'' ?>"><i>4</i><span>ส่งคืนแล้ว</span></div></div>
<h3><?= e($item['item_name']) ?></h3><p><?= e($item['description']) ?></p><p>สถานที่: <?= e($item['location']) ?> · วันที่: <?= e($item['item_date']) ?></p><p>ช่องทางติดต่อ: <strong><?= e($item['contact']) ?></strong></p><a class="text-link" href="detail.php?id=<?= (int)$item['id'] ?>">ดูรายละเอียดรายการ →</a></div><?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
