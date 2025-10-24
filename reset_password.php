<?php
include("includes/config.php"); // file kết nối CSDL
require_once "api/db_connect.php";
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/reset_password.css">
</head>
<body class="reset-page" data-page="reset-password">
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <h1 class="reset-title">Đặt lại mật khẩu</h1>
                <p class="reset-subtitle">Nhập thông tin để yêu cầu đổi mật khẩu</p>
            </div>
            
            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
            
            <form class="reset-form" id="resetForm">
                <div class="form-group">
                    <label for="username_email" class="form-label">Tên đăng nhập hoặc Email</label>
                    <input type="text" id="username_email" name="username_email" class="form-input" 
                           placeholder="Nhập tên đăng nhập hoặc email của bạn" required>
                </div>
                
                <div class="notice">
                    <p class="notice-text">
                        <span class="info-icon">i</span>
                        Yêu cầu sẽ được gửi đến admin xét duyệt. Bạn sẽ nhận được thông báo khi yêu cầu được xử lý.
                    </p>
                </div>
                
                <button type="submit" class="btn btn-primary btn-reset" id="resetBtn">Gửi yêu cầu</button>
                
                <div class="reset-links">
                    <a href="login.php" class="link">← Quay lại đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const form = document.getElementById('resetForm');
        const usernameEmailInput = document.getElementById('username_email');
        const resetBtn = document.getElementById('resetBtn');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');

        // Validate input (username or email)
        function validateInput(input) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
            
            return emailRegex.test(input) || usernameRegex.test(input);
        }

        // Real-time validation
        usernameEmailInput.addEventListener('input', function() {
            const value = this.value.trim();
            
            if (value.length > 0) {
                const isValid = validateInput(value);
                this.classList.toggle('valid', isValid);
            } else {
                this.classList.remove('valid');
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const usernameOrEmail = usernameEmailInput.value.trim();
            
            // Hide previous messages
            errorMessage.style.display = 'none';
            successMessage.style.display = 'none';
            
            // Validate input
            if (!usernameOrEmail) {
                showError('Vui lòng nhập tên đăng nhập hoặc email');
                return;
            }
            
            if (!validateInput(usernameOrEmail)) {
                showError('Tên đăng nhập hoặc email không hợp lệ');
                return;
            }
            
            // Show loading state
            resetBtn.textContent = 'Đang gửi yêu cầu...';
            resetBtn.classList.add('btn-loading');
            resetBtn.disabled = true;
            
            <!-- SQL request reset password -->
            // Simulate password reset request (replace with actual SQL insert)
            setTimeout(() => {
                // Demo reset logic - replace with actual database insertion
                console.log('Password reset request for:', usernameOrEmail);
                
                // Simulate success
                showSuccess('Yêu cầu đặt lại mật khẩu đã được gửi thành công! Admin sẽ xem xét và liên hệ với bạn sớm nhất có thể.');
                
                // Clear form after success
                setTimeout(() => {
                    form.reset();
                    usernameEmailInput.classList.remove('valid');
                }, 2000);
                
                resetResetButton();
            }, 1500);
        });

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            resetResetButton();
        }

        function showSuccess(message) {
            successMessage.textContent = message;
            successMessage.style.display = 'block';
        }

        function resetResetButton() {
            resetBtn.textContent = 'Gửi yêu cầu';
            resetBtn.classList.remove('btn-loading');
            resetBtn.disabled = false;
        }

        // Auto-focus on input
        window.addEventListener('load', function() {
            usernameEmailInput.focus();
        });
    </script>
	<script src="assets/js/main.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d70ff30266034',t:'MTc1OTUwNTAxMy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
