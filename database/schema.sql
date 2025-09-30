-- MySQL schema for Bug Tracker
CREATE DATABASE IF NOT EXISTS bug_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bug_tracker;

CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('Admin','Developer','Tester','Client') NOT NULL DEFAULT 'Client'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
  project_id INT AUTO_INCREMENT PRIMARY KEY,
  project_name VARCHAR(150) NOT NULL UNIQUE,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bugs (
  bug_id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  reported_by INT NOT NULL,
  assigned_to INT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  severity ENUM('Low','Medium','High','Critical') NOT NULL DEFAULT 'Low',
  status ENUM('Open','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open',
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT fk_bugs_project FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
  CONSTRAINT fk_bugs_reporter FOREIGN KEY (reported_by) REFERENCES users(user_id) ON DELETE RESTRICT,
  CONSTRAINT fk_bugs_assignee FOREIGN KEY (assigned_to) REFERENCES users(user_id) ON DELETE SET NULL,
  INDEX idx_bugs_project (project_id),
  INDEX idx_bugs_status (status),
  INDEX idx_bugs_severity (severity)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
  comment_id INT AUTO_INCREMENT PRIMARY KEY,
  bug_id INT NOT NULL,
  user_id INT NOT NULL,
  comment TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_comments_bug FOREIGN KEY (bug_id) REFERENCES bugs(bug_id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  INDEX idx_comments_bug (bug_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attachments (
  attachment_id INT AUTO_INCREMENT PRIMARY KEY,
  bug_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at DATETIME NOT NULL,
  CONSTRAINT fk_attachments_bug FOREIGN KEY (bug_id) REFERENCES bugs(bug_id) ON DELETE CASCADE,
  INDEX idx_attachments_bug (bug_id)
) ENGINE=InnoDB;

-- Seed roles/users
INSERT INTO users (name, email, password, role) VALUES
  ('Admin User', 'admin@example.com', CONCAT('$2y$10$', SUBSTRING(MD5(RAND()),1,22), 'hashplaceholder'), 'Admin')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- If bcrypt generation above is unsuitable in SQL, you may update password via PHP script.


