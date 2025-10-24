<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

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
  <title>Tài khoản - Hệ thống Quản lý Hạnh kiểm</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<!-- ⚙️ Gắn data-page để JS biết đây là trang tài khoản -->
<body data-page="account">

  <!-- 🧭 Thanh bên -->
  <div class="sidebar">
    <h2>Tài khoản</h2>
	<a href="<?php echo $dashboard_link; ?>">Dashboard</a>
    <a href="account.php" class="active">Tài khoản</a>
  </div>

  <!-- 📄 Nội dung chính -->
  <div class="main">
    <div class="card">
      <h2>Thông tin cá nhân</h2>

      <!-- 🧩 Các phần dữ liệu này sẽ được JS tự động điền bằng dữ liệu từ PHP hoặc API -->
      <p><strong>Họ tên:</strong> <span id="fullname"><!-- SQL fullname --></span></p>
      <p><strong>Tên đăng nhập:</strong> <span id="username"><!-- SQL username --></span></p>
      <p><strong>Email:</strong> <span id="email"><!-- SQL email --></span></p>
      <p><strong>Vai trò:</strong> <span id="role"><!-- SQL role --></span></p>

      <button id="changePasswordBtn">Đổi mật khẩu</button>
    </div>
  </div>

  <!-- 🧠 Liên kết JS -->
  <script src="assets/js/main.js"></script>

</body>
</html>
