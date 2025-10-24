<?php
include("includes/config.php"); // file kết nối CSDL
require_once "api/db_connect.php";
require_once __DIR__ . '/includes/auth_check.php';

if ($_SESSION['role'] !== 'group_leader') {
    header('Location: no_permission.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tổ trưởng - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dash.css">
	<link rel="stylesheet" href="assets/css/dashboard_groupleader.css">
</head>
<body class="dashboard-page" data-page="dashboard-groupleader">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Tổ trưởng</h2>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_groupleader.php" class="nav-link active">
                            <span class="nav-text">Quản lý điểm tổ</span>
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
                    <h1 class="page-title">Quản lý điểm tổ</h1>
                </div>
                <div class="user-info">
                    <span class="user-name">Tổ trưởng</span>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="week-selector">
                    <label for="weekSelect" class="selector-label">Chọn tuần:</label>
                    <select id="weekSelect" class="week-select">
                        <option value="">-- Chọn tuần --</option>
                        <option value="week1">Tuần 1 (01/01 - 07/01)</option>
                        <option value="week2">Tuần 2 (08/01 - 14/01)</option>
                        <option value="week3">Tuần 3 (15/01 - 21/01)</option>
                        <option value="week4">Tuần 4 (22/01 - 28/01)</option>
                    </select>
                    <div class="group-info">
                        <span>Tổ: <strong>Tổ 1</strong> | Lớp: <strong>10A1</strong></span>
                    </div>
                </div>
                
                <div class="members-section">
                    <div class="section-header">
                        <h3 class="section-title">Danh sách tổ viên</h3>
                        <button class="btn btn-primary" onclick="saveAllScores()">Lưu tất cả</button>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table">
                            <thead class="table-header">
                                <tr>
                                    <th>Họ tên</th>
                                    <th>Lớp</th>
                                    <th>Điểm tuần</th>
                                    <th>Ghi chú</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="membersTableBody" class="table-body">
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">👥</div>
                                            <p class="empty-state-text">Vui lòng chọn tuần để xem danh sách tổ viên</p>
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

        // Week selection handler
        const weekSelect = document.getElementById('weekSelect');
        const membersTableBody = document.getElementById('membersTableBody');

        weekSelect.addEventListener('change', function() {
            const selectedWeek = this.value;
            if (selectedWeek) {
                loadGroupMembers(selectedWeek);
            } else {
                showEmptyState();
            }
        });

        // Load group members by week
        function loadGroupMembers(week) {
            <!-- SQL load group members -->
            // This is where you would load group members from database based on selected week
            // For now, showing empty table as requested (no sample data)
            
            membersTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">👥</div>
                            <p class="empty-state-text">Không có dữ liệu tổ viên cho ${week}</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        function showEmptyState() {
            membersTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">👥</div>
                            <p class="empty-state-text">Vui lòng chọn tuần để xem danh sách tổ viên</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Score editing functions
        function editMember(memberId, currentScore, currentNotes) {
            const scoreCell = document.getElementById(`score-${memberId}`);
            const notesCell = document.getElementById(`notes-${memberId}`);
            const actionCell = document.getElementById(`action-${memberId}`);
            
            scoreCell.innerHTML = `<input type="number" class="score-input" id="score-input-${memberId}" value="${currentScore || ''}" min="0" max="10" step="0.1" placeholder="0-10">`;
            notesCell.innerHTML = `<textarea class="notes-input" id="notes-input-${memberId}" placeholder="Ghi chú...">${currentNotes || ''}</textarea>`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-success btn-sm" onclick="saveMember(${memberId})">Lưu</button>
                    <button class="btn btn-secondary btn-sm" onclick="cancelEdit(${memberId}, '${currentScore || ''}', '${currentNotes || ''}')">Hủy</button>
                </div>
            `;
            
            document.getElementById(`score-input-${memberId}`).focus();
        }

        function saveMember(memberId) {
            const scoreInput = document.getElementById(`score-input-${memberId}`);
            const notesInput = document.getElementById(`notes-input-${memberId}`);
            const newScore = parseFloat(scoreInput.value);
            const newNotes = notesInput.value.trim();
            
            if (scoreInput.value && (isNaN(newScore) || newScore < 0 || newScore > 10)) {
                scoreInput.classList.add('invalid');
                alert('Điểm phải từ 0 đến 10');
                return;
            }
            
            // Here you would save to database
            console.log(`Saving member ${memberId}: score=${newScore || 'null'}, notes=${newNotes}`);
            
            const scoreCell = document.getElementById(`score-${memberId}`);
            const notesCell = document.getElementById(`notes-${memberId}`);
            const actionCell = document.getElementById(`action-${memberId}`);
            
            scoreCell.innerHTML = `<span class="score-display">${scoreInput.value || '--'}</span>`;
            notesCell.innerHTML = `<span class="notes-display">${newNotes || '--'}</span>`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editMember(${memberId}, '${scoreInput.value}', '${newNotes}')">Sửa</button>
                </div>
            `;
        }

        function cancelEdit(memberId, originalScore, originalNotes) {
            const scoreCell = document.getElementById(`score-${memberId}`);
            const notesCell = document.getElementById(`notes-${memberId}`);
            const actionCell = document.getElementById(`action-${memberId}`);
            
            scoreCell.innerHTML = `<span class="score-display">${originalScore || '--'}</span>`;
            notesCell.innerHTML = `<span class="notes-display">${originalNotes || '--'}</span>`;
            actionCell.innerHTML = `
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editMember(${memberId}, '${originalScore}', '${originalNotes}')">Sửa</button>
                </div>
            `;
        }

        function saveAllScores() {
            const selectedWeek = weekSelect.value;
            if (!selectedWeek) {
                alert('Vui lòng chọn tuần trước khi lưu');
                return;
            }
            
            // Here you would save all scores to database
            console.log('Saving all scores for week:', selectedWeek);
            alert('Đã lưu tất cả điểm thành công!');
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
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d8703669d6034',t:'MTc1OTUwNTkxNS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
