<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}
function require_admin() {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit("คุณไม่มีสิทธิ์เข้าถึงหน้านี้");
    }
}
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit("คำขอไม่ถูกต้อง กรุณาย้อนกลับและลองใหม่");
        }
    }
}
function tracking_code() {
    return 'TATC-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}
function status_label($status) {
    $labels = [
        'searching' => 'กำลังตามหา',
        'found' => 'พบสิ่งของแล้ว',
        'contacted' => 'ติดต่อเจ้าของแล้ว',
        'returned' => 'ส่งคืนเจ้าของแล้ว'
    ];
    return $labels[$status] ?? $status;
}
function status_class($status) {
    return [
        'searching' => 'warning',
        'found' => 'info',
        'contacted' => 'purple',
        'returned' => 'success'
    ][$status] ?? 'secondary';
}
