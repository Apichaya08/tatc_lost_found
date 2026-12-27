<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$db_user = "root";
$db_pass = "12345678";
$db_name = "college_lost_found";

try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    exit("ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบ connect.php และนำเข้าไฟล์ database.sql");
}

?>