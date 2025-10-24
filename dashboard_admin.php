<?php
require_once __DIR__ . '/includes/auth_check.php';
// optionally: check role
if ($_SESSION['role'] !== 'admin') {
    header("Location: /ver3/no_permission.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Hệ thống Quản lý Điểm Hạnh kiểm</title>
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/dashboard_admin.css">
<link rel="stylesheet" href="assets/css/dash.css">


</head>
<body class="dashboard-page" data-page="dashboard-admin">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_admin.php" class="nav-link active">
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="account.php" class="nav-link">
                            <span class="nav-text">Quản lý tài khoản</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <span class="nav-text">Quản lý lớp</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="points_manage.php" class="nav-link">
                            <span class="nav-text">Quản lý điểm</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="complaints.php" class="nav-link">
                            <span class="nav-text">Khiếu nại</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="monthly_summary.php" class="nav-link">
                            <span class="nav-text">Báo cáo</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <span class="nav-text">Thông báo</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="login.php" class="logout-btn">Đăng xuất</a>
            </div>
        </aside>
        
        <main class="main-content" id="mainContent">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">☰</button>
                    <h1 class="page-title">Dashboard Admin</h1>
                </div>
                <div class="user-info">
                    <span class="user-name">Admin</span>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-value" id="totalStudents">--</span>
                            <span class="stat-label">Tổng học sinh</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="activeStudents">--</span>
                            <span class="stat-label">Đang học</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="averageScore">--</span>
                            <span class="stat-label">Điểm TB</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="totalClasses">--</span>
                            <span class="stat-label">Tổng lớp</span>
                        </div>
                    </div>
                </div>
                
                <div class="students-section">
                    <div class="section-header">
                        <h3 class="section-title">Danh sách học sinh</h3>
                        <button class="btn btn-success" id="addStudentBtn">+ Thêm học sinh</button>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table">
                            <thead class="table-header">
                                <tr>
                                    <th>Họ tên</th>
                                    <th>Lớp</th>
                                    <th>Điểm</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody" class="table-body">
                                <script src="js/main.js"></script>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mainContent = document.getElementById('mainContent');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });

        // Close sidebar when clicking nav links on mobile
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            });
        });

        // Load dashboard data
        function loadAdminDashboard() {
  fetch("api/get_admin_dashboard.php")
    .then(res => res.json())
    .then(data => {
      document.getElementById("totalStudents").textContent = data.total_students;
      document.getElementById("activeStudents").textContent = data.active_students;
      document.getElementById("averageScore").textContent = data.average_score;
      document.getElementById("totalClasses").textContent = data.total_classes;

      const tbody = document.getElementById("studentsTableBody");
      tbody.innerHTML = data.students.map(s => `
        <tr>
          <td>${s.name}</td>
          <td>${s.class}</td>
          <td>${s.score}</td>
          <td>
            <span class="status-badge ${s.status === 'active' ? 'status-active' : 'status-inactive'}">
              ${s.status === 'active' ? 'Đang học' : 'Tạm nghỉ'}
            </span>
          </td>
          <td>
            <button class="btn btn-primary btn-sm" onclick="viewStudent(${s.id})">Xem</button>
          </td>
        </tr>
      `).join('');
    })
    .catch(err => console.error("Lỗi load admin dashboard:", err));
}


            // Update statistics
            document.getElementById('totalStudents').textContent = students.length;
            document.getElementById('activeStudents').textContent = students.filter(s => s.status === 'active').length;
            document.getElementById('averageScore').textContent = (students.reduce((sum, s) => sum + s.score, 0) / students.length).toFixed(1);
            document.getElementById('totalClasses').textContent = [...new Set(students.map(s => s.class))].length;

            // Populate students table
            const{ tableBody = document.getElementById('studentsTableBody');
            tableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${student.name}</td>
                    <td>${student.class}</td>
                    <td>${student.score}</td>
                    <td>
                        <span class="status-badge ${student.status === 'active' ? 'status-active' : 'status-inactive'}">
                            ${student.status === 'active' ? 'Đang học' : 'Tạm nghỉ'}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-primary btn-sm" onclick="viewStudent(${student.id})">Xem</button>
                            <button class="btn btn-secondary btn-sm" onclick="editStudent(${student.id})">Sửa</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id})">Xóa</button>
                        </div>
                    </td>
                </tr>
            `).join('');
		}

        // Student action functions
        function viewStudent(id) {
            alert(`Xem chi tiết học sinh ID: ${id}`);
        }

        function editStudent(id) {
            alert(`Chỉnh sửa học sinh ID: ${id}`);
        }

        function deleteStudent(id) {
            if (confirm('Bạn có chắc chắn muốn xóa học sinh này?')) {
                alert(`Đã xóa học sinh ID: ${id}`);
                loadDashboardData(); // Reload data
            }
        }

        // Add student button
        document.getElementById('addStudentBtn').addEventListener('click', function() {
            alert('Mở form thêm học sinh mới');
        });

        // Load data when page loads
        window.addEventListener('load', function() {
            loadDashboardData();
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            }
        });
    </script>
	<script src="assets/js/main.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'98a48e06c01d9daa',t:'MTc1OTc0NzM3NS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
