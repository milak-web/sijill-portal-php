-- استورد هذا الملف مرة واحدة من phpMyAdmin أو MySQL CLI.
-- لا يحذف البيانات الموجودة عند إعادة الاستيراد.
CREATE DATABASE IF NOT EXISTS sijill_class
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sijill_class;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- اسم الجدول والحقول الأساسية مأخوذ من مثال المحاضرة.
CREATE TABLE IF NOT EXISTS stel (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    username VARCHAR(100) NOT NULL,
    tel VARCHAR(25) NOT NULL,
    email VARCHAR(254) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_stel_user_id_id (user_id, id),
    CONSTRAINT fk_stel_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
