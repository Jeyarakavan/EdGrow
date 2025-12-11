-- EdGrow SQL schema and sample data
CREATE DATABASE IF NOT EXISTS edgrow DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edgrow;

-- admins
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- programs
CREATE TABLE IF NOT EXISTS programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- testimonials
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  message TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- team
CREATE TABLE IF NOT EXISTS team (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  bio TEXT,
  image VARCHAR(255)
) ENGINE=InnoDB;

-- posts
CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  content TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- contacts
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255),
  message TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- subscribers
CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- seed admin
INSERT IGNORE INTO admins (username,password) VALUES ('admin','admin');

-- sample programs
INSERT INTO programs (title,description) VALUES
('Scholarship Program','Support for meritorious students to access education'),
('Preschool Initiative','Early childhood education for underprivileged children'),
('Skill Development','Vocational training and life skills workshops');

-- sample testimonials
INSERT INTO testimonials (name,message) VALUES
('Asha','EdGrow transformed my community — they helped my daughter join school'),
('Kamal','Thank you for the scholarship program that allowed me to finish studies');

-- sample team
INSERT INTO team (name,bio) VALUES
('Founder','Visionary founder with a background in education'),
('Program Manager','Oversees programs and community outreach');

-- sample posts
INSERT INTO posts (title,content) VALUES
('EdGrow Launches New Preschool','We are excited to open...'),
('Volunteer Spotlight','Meet our volunteers...');
