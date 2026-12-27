<?php
require_once '../config/connect.php'; require_once '../config/functions.php'; require_admin(); verify_csrf();
$id=(int)($_POST['id']??0); $status=$_POST['status']??'';
$allowed=['searching','found','contacted','returned'];
if ($id>0 && in_array($status,$allowed,true)) { $stmt=$conn->prepare("UPDATE items SET status=? WHERE id=?"); $stmt->bind_param("si",$status,$id); $stmt->execute(); }
header('Location: index.php'); exit;
