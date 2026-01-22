-- PVA VEŽBE — kompletna baza (minimalna)
CREATE DATABASE IF NOT EXISTS pva_skola DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pva_skola;

DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(80) NOT NULL,
  last_name  VARCHAR(80) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  language VARCHAR(60) NOT NULL,
  level ENUM('A1','A2','B1','B2','C1','C2') NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  status ENUM('na_cekanju','odobreno','odbijeno','zavrseno') NOT NULL DEFAULT 'na_cekanju',
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_user_course (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Test nalozi (admin123 / student123)
INSERT INTO users (first_name,last_name,email,password_hash,role) VALUES
('Admin','Admin','admin@pva.local','$2y$10$wYo6hD3e7kXK3eJf0m8Qieo2mWZ7j5KQ5e6Wbq9w6oXvKq3q6c3.G','admin'),
('Petar','Student','student@pva.local','$2y$10$7EaqYb9yK3oO9Cz3w9H9Xuy2Oe8k9Xx1d8sYg7L0Z2D6.9HcLxLUi','student');

-- Test kursevi
INSERT INTO courses (title,language,level,price,description) VALUES
('Engleski konverzacija','Engleski','B1',18000,'Praktična konverzacija i slušanje'),
('Nemački A1','Nemački','A1',16000,'Osnove gramatike i vokabulara'),
('Francuski B2','Francuski','B2',20000,'Priprema za DELF B2');
