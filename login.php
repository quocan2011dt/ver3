<?php
include("includes/config.php"); // file kết nối CSDL
session_start();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="login-page">
    <form method="POST" action="api/login.php">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Hệ thống Quản lý Điểm Hạnh kiểm</h1>
                <p class="login-subtitle">Đăng nhập để tiếp tục</p>
            </div>
            
            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
            
            <form class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text" id="username" name="username" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-login" id="loginBtn">Đăng nhập</button>
                
                <div class="login-links">
                    <a href="reset_password.php" class="link">Quên mật khẩu?</a>
                    <a href="register.php" class="link">Tạo tài khoản mới</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const loginBtn = document.getElementById('loginBtn');
            const errorMessage = document.getElementById('errorMessage');
            const successMessage = document.getElementById('successMessage');
            
            // Hide previous messages
            errorMessage.style.display = 'none';
            successMessage.style.display = 'none';
            
            // Validate inputs
            if (!username || !password) {
                showError('Vui lòng nhập đầy đủ thông tin');
                return;
            }
            
            // Show loading state
            loginBtn.textContent = 'Đang đăng nhập...';
            loginBtn.classList.add('btn-loading');
            loginBtn.disabled = true;
            
            <!-- check login SQL -->
            // Simulate login process (replace with actual SQL check)
            setTimeout(() => {
                
                } else {
                    showError('Tên đăng nhập hoặc mật khẩu không đúng');
                    resetLoginButton();
                }
            }, 1000);
            
            function showError(message) {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
            }
            
            function showSuccess(message) {
                successMessage.textContent = message;
                successMessage.style.display = 'block';
            }
            
            function resetLoginButton() {
                loginBtn.textContent = 'Đăng nhập';
                loginBtn.classList.remove('btn-loading');
                loginBtn.disabled = false;
            }
        });
        
        // Demo accounts info (remove in production)
        console.log('Demo accounts:');
        console.log('Admin: admin / admin123');
        console.log('Teacher: teacher / teacher123');
        console.log('Student: student / student123');
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d69fc67546034',t:'MTc1OTUwNDcyNi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
