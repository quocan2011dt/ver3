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
  <title>Khiếu nại</title>
  </head>
   <link rel="stylesheet" href="assets/css/style.css">
   <body data-page="complaints">

  <div class="sidebar">
	<a href="<?php echo $dashboard_link; ?>">Dashboard</a>
    <a href="complaints.php" class="active">Khiếu nại</a>
    <a href="notifications.php">Thông báo</a>
    <a href="account.php">Tài khoản</a>
  </div>

  <div class="main">
    <div class="card">
      <h2>Gửi khiếu nại</h2>
      <form>
        <label for="period">Tuần/Tháng</label>
        <input type="text" id="period" placeholder="Ví dụ: Tuần 3">
        <label for="content">Nội dung khiếu nại</label>
        <textarea id="content" rows="4"></textarea>
        <label for="image">Ảnh minh chứng</label>
        <input type="file" id="image">
        <button type="submit">Gửi khiếu nại</button>
      </form>
    </div>
    <div class="card">
      <h2>Khiếu nại đã gửi</h2>
      <table>
        <thead><tr><th>Thời gian</th><th>Nội dung</th><th>Trạng thái</th></tr></thead>
        <tbody id="complaintsTable"><!-- SQL load --></tbody>
      </table>
    </div>
  </div>
  <script src="assets/js/main.js"></script>
</body>
</html>
