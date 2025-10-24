<?php
include("includes/config.php"); // file kết nối CSDL
require_once "includes/auth_check.php";
require_once "api/db_connect.php";
$role = $_SESSION['role'];
$dashboard_link = match ($role) {
    'admin' => 'dashboard_admin.php',
    'teacher' => 'dashboard_teacher.php',
    'class_monitor' => 'dashboard_classmonitor.php',
    'group_leader' => 'dashboard_groupleader.php',
    default => 'dashboard_student.php'
};
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông báo</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/notifications.css">
</head>
<body data-page="notifications">
  <div class="sidebar">
    <h2>Thông báo</h2>
	<a href="<?php echo $dashboard_link; ?>">Dashboard</a>
    <a href="notifications.php" class="active">Thông báo</a>
    <a href="account.php">Tài khoản</a>
  </div>
  <div class="main">
    <div class="card">
      <h2>Danh sách thông báo</h2>
      <table>
        <thead><tr><th>Tiêu đề</th><th>Nội dung</th><th>Ngày</th></tr></thead>
        <tbody id="notificationsTable"><!-- SQL load --></tbody>
      </table>
    </div>
  </div>
  <script src="assets/js/main.js"></script>
</body>
</html>
