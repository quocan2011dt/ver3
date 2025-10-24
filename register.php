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
    <title>Đăng ký tài khoản - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body class="register-page" data-page="register">
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Tạo tài khoản mới</h1>
                <p class="register-subtitle">Điền thông tin để tạo tài khoản</p>
            </div>
            
            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
            
            <form class="register-form" id="registerForm">
                <div class="form-group">
                    <label for="fullname" class="form-label">Họ và tên *</label>
                    <input type="text" id="fullname" name="fullname" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập *</label>
                    <input type="text" id="username" name="username" class="form-input" required>
                    <div class="password-hint">Chỉ chứa chữ cái, số và dấu gạch dưới. Độ dài 3-20 ký tự.</div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="example@email.com">
                    <div class="password-hint">Email để nhận thông báo (không bắt buộc)</div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu *</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                    <div class="password-requirements">
                        <div class="requirement" id="lengthReq">
                            <span class="requirement-icon">✓</span>
                            <span>8-32 ký tự</span>
                        </div>
                        <div class="requirement" id="uppercaseReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 chữ hoa (A-Z)</span>
                        </div>
                        <div class="requirement" id="lowercaseReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 chữ thường (a-z)</span>
                        </div>
                        <div class="requirement" id="numberReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 số (0-9)</span>
                        </div>
                        <div class="requirement" id="specialReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 ký tự đặc biệt (!@#$%^&*)</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Xác nhận mật khẩu *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-register" id="registerBtn" disabled>Gửi yêu cầu</button>
                
                <div class="register-links">
                    <a href="login.php" class="link">Đã có tài khoản? Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const form = document.getElementById('registerForm');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const usernameInput = document.getElementById('username');
        const fullnameInput = document.getElementById('fullname');
        const registerBtn = document.getElementById('registerBtn');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');

        // Password requirements elements
        const lengthReq = document.getElementById('lengthReq');
        const uppercaseReq = document.getElementById('uppercaseReq');
        const lowercaseReq = document.getElementById('lowercaseReq');
        const numberReq = document.getElementById('numberReq');
        const specialReq = document.getElementById('specialReq');

        // Validate password requirements
        function validatePassword(password) {
            const requirements = {
                length: password.length >= 8 && password.length <= 32,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
            };

            // Update UI
            updateRequirement(lengthReq, requirements.length);
            updateRequirement(uppercaseReq, requirements.uppercase);
            updateRequirement(lowercaseReq, requirements.lowercase);
            updateRequirement(numberReq, requirements.number);
            updateRequirement(specialReq, requirements.special);

            return Object.values(requirements).every(req => req);
        }

        function updateRequirement(element, isValid) {
            if (isValid) {
                element.classList.add('valid');
            } else {
                element.classList.remove('valid');
            }
        }

        // Validate username
        function validateUsername(username) {
            const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
            return usernameRegex.test(username);
        }

        // Check if form is valid
        function checkFormValidity() {
            const fullname = fullnameInput.value.trim();
            const username = usernameInput.value.trim();
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            const isValid = fullname.length > 0 &&
                           validateUsername(username) &&
                           validatePassword(password) &&
                           password === confirmPassword;

            registerBtn.disabled = !isValid;
        }

        // Event listeners
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const isValid = validatePassword(password);
            
            if (password.length > 0) {
                this.classList.toggle('valid', isValid);
                this.classList.toggle('invalid', !isValid);
            } else {
                this.classList.remove('valid', 'invalid');
            }
            
            checkFormValidity();
        });

        confirmPasswordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                const isMatch = password === confirmPassword;
                this.classList.toggle('valid', isMatch);
                this.classList.toggle('invalid', !isMatch);
            } else {
                this.classList.remove('valid', 'invalid');
            }
            
            checkFormValidity();
        });

        usernameInput.addEventListener('input', function() {
            const username = this.value.trim();
            
            if (username.length > 0) {
                const isValid = validateUsername(username);
                this.classList.toggle('valid', isValid);
                this.classList.toggle('invalid', !isValid);
            } else {
                this.classList.remove('valid', 'invalid');
            }
            
            checkFormValidity();
        });

        fullnameInput.addEventListener('input', checkFormValidity);

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                fullname: fullnameInput.value.trim(),
                username: usernameInput.value.trim(),
                email: document.getElementById('email').value.trim(),
                password: passwordInput.value,
                confirm_password: confirmPasswordInput.value
            };

            // Hide previous messages
            errorMessage.style.display = 'none';
            successMessage.style.display = 'none';

            // Final validation
            if (!validateUsername(formData.username)) {
                showError('Tên đăng nhập không hợp lệ');
                return;
            }

            if (!validatePassword(formData.password)) {
                showError('Mật khẩu không đáp ứng yêu cầu');
                return;
            }

            if (formData.password !== formData.confirm_password) {
                showError('Mật khẩu xác nhận không khớp');
                return;
            }

            // Show loading state
            registerBtn.textContent = 'Đang gửi yêu cầu...';
            registerBtn.classList.add('btn-loading');
            registerBtn.disabled = true;

            <!-- insert SQL for account request -->
            // Simulate registration process (replace with actual SQL insert)
            setTimeout(() => {
                // Demo registration logic - replace with actual database insertion
                console.log('Registration data:', formData);
                
                // Simulate success
                showSuccess('Yêu cầu tạo tài khoản đã được gửi thành công! Vui lòng chờ admin phê duyệt.');
                
                // Reset form after success
                setTimeout(() => {
                    form.reset();
                    document.querySelectorAll('.form-input').forEach(input => {
                        input.classList.remove('valid', 'invalid');
                    });
                    document.querySelectorAll('.requirement').forEach(req => {
                        req.classList.remove('valid');
                    });
                    registerBtn.disabled = true;
                }, 2000);
                
                resetRegisterButton();
            }, 1500);
        });

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            resetRegisterButton();
        }

        function showSuccess(message) {
            successMessage.textContent = message;
            successMessage.style.display = 'block';
        }

        function resetRegisterButton() {
            registerBtn.textContent = 'Gửi yêu cầu';
            registerBtn.classList.remove('btn-loading');
            checkFormValidity();
        }
    </script>
	<script src="assets/js/main.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d6ec217f96034',t:'MTc1OTUwNDkyMi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
