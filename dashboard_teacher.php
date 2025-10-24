<?php
require_once "includes/auth_check.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Giáo viên - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/dash.css">
  <link rel="stylesheet" href="assets/css/dashboard_teacher.css">
</head>
<body class="dashboard-page" data-page="dashboard-teacher">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Giáo viên</h2>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_teacher.php" class="nav-link active">
                            <span class="nav-text">Lớp</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="points_manage.php" class="nav-link">
                            <span class="nav-text">Quản lý điểm</span>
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
                    <h1 class="page-title">Quản lý lớp học</h1>
                </div>
                <div class="user-info">
                    <span class="user-name">Giáo viên</span>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="class-selector">
                    <label for="classSelect" class="selector-label">Chọn lớp:</label>
                    <select id="classSelect" class="class-select">
                        <option value="">-- Chọn lớp --</option>
                        <option value="10A1">10A1</option>
                        <option value="10A2">10A2</option>
                        <option value="10A3">10A3</option>
                        <option value="11A1">11A1</option>
                        <option value="11A2">11A2</option>
                        <option value="12A1">12A1</option>
                    </select>
                </div>
                
                <div class="students-section">
                    <div class="section-header">
                        <h3 class="section-title">Danh sách học sinh</h3>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table">
                            <thead class="table-header">
                                <tr>
                                    <th>Họ tên</th>
                                    <th>Lớp</th>
                                    <th>Điểm hiện tại</th>
                                    <th>Nhập/Sửa điểm</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody" class="table-body">
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">📚</div>
                                            <p class="empty-state-text">Vui lòng chọn lớp để xem danh sách học sinh</p>
                                        </div>
                                    </td>
                                </tr>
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

        // Class selection handler
        const classSelect = document.getElementById('classSelect');
        const studentsTableBody = document.getElementById('studentsTableBody');

        classSelect.addEventListener('change', function() {
            const selectedClass = this.value;
            if (selectedClass) {
                loadStudentsByClass(selectedClass);
            } else {
                showEmptyState();
            }
        });

        // Load students by class
        function loadStudentsByClass(className) {
            <!-- SQL load students by class -->
            // This is where you would load students from database based on selected class
            // For now, showing empty table as requested (no sample data)
            
            studentsTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">👥</div>
                            <p class="empty-state-text">Không có dữ liệu học sinh cho lớp ${className}</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        function showEmptyState() {
            studentsTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">📚</div>
                            <p class="empty-state-text">Vui lòng chọn lớp để xem danh sách học sinh</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Score editing functions
        function editScore(studentId, currentScore) {
            const scoreCell = document.getElementById(`score-${studentId}`);
            const actionCell = document.getElementById(`action-${studentId}`);
            
            scoreCell.innerHTML = `<input type="number" class="score-input" id="input-${studentId}" value="${currentScore}" min="0" max="10" step="0.1">`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-success btn-sm" onclick="saveScore(${studentId})">Lưu</button>
                    <button class="btn btn-secondary btn-sm" onclick="cancelEdit(${studentId}, ${currentScore})">Hủy</button>
                </div>
            `;
            
            document.getElementById(`input-${studentId}`).focus();
        }

        function saveScore(studentId) {
            const input = document.getElementById(`input-${studentId}`);
            const newScore = parseFloat(input.value);
            
            if (isNaN(newScore) || newScore < 0 || newScore > 10) {
                input.classList.add('invalid');
                alert('Điểm phải từ 0 đến 10');
                return;
            }
            
            // Here you would save to database
            console.log(`Saving score ${newScore} for student ${studentId}`);
            
            const scoreCell = document.getElementById(`score-${studentId}`);
            const actionCell = document.getElementById(`action-${studentId}`);
            
            scoreCell.innerHTML = `<span class="score-display">${newScore}</span>`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editScore(${studentId}, ${newScore})">Sửa</button>
                </div>
            `;
        }

        function cancelEdit(studentId, originalScore) {
            const scoreCell = document.getElementById(`score-${studentId}`);
            const actionCell = document.getElementById(`action-${studentId}`);
            
            scoreCell.innerHTML = `<span class="score-display">${originalScore}</span>`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editScore(${studentId}, ${originalScore})">Sửa</button>
                </div>
            `;
        }

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            }
        });
    </script>
	<script src="assets/js/main.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d7c1ac78f6034',t:'MTc1OTUwNTQ2OS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
