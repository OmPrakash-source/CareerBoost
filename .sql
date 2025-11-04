-- ========================================
-- CAREERBOOST DATABASE - FULL SETUP
-- ========================================
-- Database: career_platform
-- Features: Users, Files, Likes, Feedback
-- Includes: Sample data + Admin account
-- ========================================

CREATE DATABASE IF NOT EXISTS career_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE career_platform;

-- ------------------------------------------------
-- 1. USERS TABLE
-- ------------------------------------------------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------
-- 2. FILES TABLE (Resumes, Guides, etc.)
-- ------------------------------------------------
DROP TABLE IF EXISTS files;
CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    filename VARCHAR(500) NOT NULL,
    cover_image VARCHAR(500) DEFAULT NULL,
    category VARCHAR(100) NOT NULL,
    likes INT DEFAULT 0,
    downloads INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_category (category),
    INDEX idx_likes (likes),
    INDEX idx_downloads (downloads),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ------------------------------------------------
-- 3. LIKES TABLE (One user = one like per file)
-- ------------------------------------------------
DROP TABLE IF EXISTS likes;
CREATE TABLE likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (user_id, file_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------
-- 4. FEEDBACK TABLE (Comments + Rating)
-- ------------------------------------------------
DROP TABLE IF EXISTS feedback;
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_id INT NOT NULL,
    comment TEXT NOT NULL,
    rating TINYINT CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE,
    INDEX idx_file_rating (file_id, rating)
) ENGINE=InnoDB;

-- ========================================
-- SAMPLE DATA
-- ========================================

-- Admin User (Login: admin@careerboost.com / password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@careerboost.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: admin123
('Rahul Sharma', 'rahul@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Priya Singh', 'priya@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Aman Verma', 'aman@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Neha Gupta', 'neha@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Sample Files (Resumes, Guides)
INSERT INTO files (user_id, title, filename, cover_image, category, likes, downloads) VALUES
(2, 'My Resume That Got Me Google SDE Intern', 'uploads/pdf/1700000001_resume_google.pdf', 'uploads/covers/1700000001_google.jpg', 'Resume Building', 145, 680),
(3, 'Amazon SDE Interview Questions 2024', 'uploads/pdf/1700000002_amazon_questions.pdf', 'uploads/covers/1700000002_amazon.jpg', 'Interview Prep', 98, 420),
(2, 'How I Got 18 LPA From Tier-3 College', 'uploads/pdf/1700000003_18lpa_guide.pdf', 'uploads/covers/1700000003_success.jpg', 'Skill Guides', 87, 320),
(4, 'Top 10 Python Projects for Resume', 'uploads/pdf/1700000004_python_projects.pdf', 'uploads/covers/1700000004_python.jpg', 'Resume Building', 76, 290),
(5, 'TCS NQT Full Prep Guide + Answers', 'uploads/pdf/1700000005_tcs_nqt.pdf', 'uploads/covers/1700000005_tcs.jpg', 'Interview Prep', 65, 380),
(3, 'DSA Cheat Sheet - Must Know 50 Questions', 'uploads/pdf/1700000006_dsa_sheet.pdf', 'uploads/covers/1700000006_dsa.jpg', 'Interview Prep', 110, 510),
(2, 'Resume Template for Freshers (ATS Friendly)', 'uploads/pdf/1700000007_fresher_resume.pdf', 'uploads/covers/1700000007_template.jpg', 'Resume Building', 92, 450),
(4, 'How to Crack Off-Campus in 30 Days', 'uploads/pdf/1700000008_offcampus.pdf', 'uploads/covers/1700000008_offcampus.jpg', 'Skill Guides', 58, 280),
(5, 'SQL Interview Questions - 100+ with Answers', 'uploads/pdf/1700000009_sql.pdf', 'uploads/covers/1700000009_sql.jpg', 'Interview Prep', 70, 330),
(3, 'My Zoho Placement Journey (Full Story)', 'uploads/pdf/1700000010_zoho.pdf', 'uploads/covers/1700000010_zoho.jpg', 'Skill Guides', 45, 190);

-- Sample Likes
INSERT INTO likes (user_id, file_id) VALUES
(3, 1), (4, 1), (5, 1), (2, 2), (4, 2), (5, 2),
(2, 3), (3, 3), (5, 3), (2, 4), (3, 4), (5, 4),
(2, 6), (3, 6), (4, 6), (5, 6);

-- Sample Feedback
INSERT INTO feedback (user_id, file_id, comment, rating) VALUES
(3, 1, 'This resume got me 3 calls! Thank you!', 5),
(4, 1, 'Clean format, used it for Microsoft', 5),
(5, 2, 'Saved my interview prep. Accurate questions.', 5),
(2, 6, 'Best DSA sheet ever. Bookmarked!', 5),
(5, 7, 'ATS passed in first try!', 4);