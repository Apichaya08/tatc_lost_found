<?php
require_once 'config/connect.php'; require_once 'config/functions.php'; require_login();
$page_title='แจ้งสิ่งของ'; $error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $type=$_POST['report_type']??''; $name=trim($_POST['item_name']??''); $category=trim($_POST['category']??''); $location=trim($_POST['location']??''); $description=trim($_POST['description']??''); $contact=trim($_POST['contact']??''); $date=$_POST['item_date']??date('Y-m-d');
 if (!in_array($type,['lost','found'],true) || $name==='' || $category==='' || $location==='' || $contact==='') $error='กรุณากรอกข้อมูลที่จำเป็นให้ครบ';
 else {
  $image=null;
  if (!empty($_FILES['image']['name'])) {
   $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
   if (!isset($allowed[$mime]) || $_FILES['image']['size']>3*1024*1024) $error='รูปภาพต้องเป็น JPG, PNG หรือ WEBP และมีขนาดไม่เกิน 3 MB';
   else { if(!is_dir('uploads')) mkdir('uploads',0755,true); $image=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; if(!move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'.$image)) {$error='อัปโหลดรูปภาพไม่สำเร็จ';$image=null;} }
  }
  if (!$error) {
   $code=tracking_code(); $status=$type==='lost'?'searching':'found'; $uid=(int)$_SESSION['user_id'];
   $stmt=$conn->prepare("INSERT INTO items(user_id,tracking_code,report_type,item_name,category,location,description,contact,item_date,image,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
   $stmt->bind_param("issssssssss",$uid,$code,$type,$name,$category,$location,$description,$contact,$date,$image,$status); $stmt->execute();
   header('Location: detail.php?id='.$stmt->insert_id.'&created=1'); exit;
  }
 }
}
include 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">NEW REPORT</span><h1>แจ้งของหาย / แจ้งพบของ</h1><p>กรอกรายละเอียดให้ชัดเจน เพื่อช่วยให้เจ้าของสามารถติดตามสิ่งของได้ง่ายขึ้น</p></section>
<div class="form-panel"><div class="notice">หลังบันทึก ระบบจะสร้างรหัสรายการสำหรับใช้ติดตามสถานะ กรุณาเก็บรหัสนี้ไว้</div>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="form two-col"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>ประเภทการแจ้ง<select name="report_type" required><option value="lost">แจ้งของหาย</option><option value="found">แจ้งพบของ</option></select></label>
<label>ชื่อสิ่งของ<input name="item_name" required maxlength="150" placeholder="เช่น กระเป๋าสตางค์สีดำ"></label>
<label>หมวดหมู่<select name="category" required><option value="">เลือกหมวดหมู่</option><option>อุปกรณ์ไอที</option><option>บัตร / เอกสาร</option><option>กุญแจ / กระเป๋าสตางค์</option><option>เครื่องเขียน</option><option>เสื้อผ้า / เครื่องแต่งกาย</option><option>อื่น ๆ</option></select></label>
<label>สถานที่หาย / พบ<input name="location" required maxlength="180" placeholder="เช่น อาคาร 2 ห้อง วิทยาการคอมพิวเตอร์"></label>
<label>วันที่หาย / พบ<input type="date" name="item_date" value="<?= date('Y-m-d') ?>" required></label>
<label>ช่องทางติดต่อ<input name="contact" required maxlength="150" placeholder="เบอร์โทรศัพท์ / LINE / อีเมล"></label>
<label class="span-2">รายละเอียดเพิ่มเติม<textarea name="description" rows="4" placeholder="สี ลักษณะ จุดสังเกต หรือรายละเอียดอื่น ๆ"></textarea></label>
<label class="span-2">รูปภาพสิ่งของ <small>ไม่บังคับ · JPG, PNG, WEBP ไม่เกิน 3 MB</small><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<div class="span-2"><button class="btn btn-primary">บันทึกรายการ</button></div></form></div>
<?php include 'includes/footer.php'; ?>
