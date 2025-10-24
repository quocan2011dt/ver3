
-- ===============================
-- 📘 HỆ THỐNG QUẢN LÝ ĐIỂM HẠNH KIỂM
-- Tạo cấu trúc cơ sở dữ liệu và dữ liệu mẫu
-- ===============================

DROP DATABASE IF EXISTS hanhkiem_db;
CREATE DATABASE hanhkiem_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hanhkiem_db;

-- ===============================
-- 🧑‍💻 BẢNG NGƯỜI DÙNG (USERS)
-- ===============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'teacher', 'class_monitor', 'group_leader', 'student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===============================
-- 🏫 BẢNG LỚP HỌC (CLASSES)
-- ===============================
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    class_monitor_id INT,
    FOREIGN KEY (class_monitor_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ===============================
-- 👨‍🎓 BẢNG HỌC SINH (STUDENTS)
-- ===============================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    class_id INT,
    student_code VARCHAR(20) UNIQUE NOT NULL,
    gender ENUM('Nam', 'Nữ') NOT NULL,
    birth_year YEAR,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- ===============================
-- 📊 BẢNG ĐIỂM HẠNH KIỂM (SCORES)
-- ===============================
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    month VARCHAR(10),
    conduct_score INT CHECK (conduct_score BETWEEN 0 AND 100),
    comment TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- ===============================
-- 🧾 BẢNG KHIẾU NẠI (COMPLAINTS)
-- ===============================
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- ===============================
-- 📢 BẢNG THÔNG BÁO (NOTIFICATIONS)
-- ===============================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    target_role ENUM('all', 'student', 'teacher', 'class_monitor', 'group_leader') DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===============================
-- 🔐 DỮ LIỆU MẪU
-- ===============================
INSERT INTO users (username, password, fullname, email, role) VALUES
('admin', '123456', 'Quản trị viên', 'admin@school.vn', 'admin'),
('gvthanh', '123456', 'Thầy Thanh', 'thanh@school.vn', 'teacher'),
('ltduong', '123456', 'Lớp trưởng Dương', 'duong@school.vn', 'class_monitor'),
('nlphuc', '123456', 'Nhóm trưởng Phúc', 'phuc@school.vn', 'group_leader'),
('hsan', '123456', 'Nguyễn An', 'an@school.vn', 'student');

INSERT INTO classes (class_name, class_monitor_id) VALUES
('10A1', 3),
('10A2', NULL);

INSERT INTO students (user_id, class_id, student_code, gender, birth_year, status) VALUES
(5, 1, 'HS001', 'Nam', 2008, 'active');

INSERT INTO scores (student_id, month, conduct_score, comment) VALUES
(1, 'Tháng 9', 85, 'Hạnh kiểm tốt');

INSERT INTO notifications (title, message, target_role) VALUES
('Chào mừng đến hệ thống', 'Đây là thông báo đầu tiên cho toàn trường.', 'all');
