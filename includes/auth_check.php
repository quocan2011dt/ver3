<?php
// includes/auth_check.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /ver3/login.php?error=unauth"); // chỉnh đường dẫn base nếu cần
    exit();
}
