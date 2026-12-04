CREATE DATABASE IF NOT EXISTS student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 student_id VARCHAR(40) NULL UNIQUE,
 email VARCHAR(120) NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','student') NOT NULL DEFAULT 'student',
 qr_token CHAR(64) NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE attendance (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 student_user_id INT NOT NULL,
 attendance_date DATE NOT NULL,
 time_in DATETIME NULL,
 status ENUM('Present','Late','Absent') NOT NULL,
 scanned_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_student_day (student_user_id, attendance_date),
 CONSTRAINT fk_att_user FOREIGN KEY (student_user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_att_scanner FOREIGN KEY (scanned_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE settings (
 setting_key VARCHAR(60) PRIMARY KEY,
 setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO settings(setting_key,setting_value) VALUES
('late_time','08:00'),
('timezone','Asia/Manila')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
