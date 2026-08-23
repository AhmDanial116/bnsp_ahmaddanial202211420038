CREATE DATABASE IF NOT EXISTS skenario3_bnsp
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE skenario3_bnsp;

DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Password: admin123
INSERT INTO users (username, password) VALUES
('admin', '$2y$12$TgAiJos7cNIfjCJHYxDlRud5Ko8NHVQpBuCGW5BOtbR6PajD/U9Xa');

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL
);

INSERT INTO mahasiswa (nim, nama, jurusan) VALUES
('202211420001', 'Ahmad Danial Asadullah', 'Teknik Informatika'),
('202211420002', 'Rizky Ridho', 'Teknik Informatika');
