-- MySQL schema for UBE DBMS (PHP version)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  role ENUM('admin','monitoring_officer','secretary') NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS schools (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  address VARCHAR(255) NOT NULL,
  state VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  surname VARCHAR(120) NOT NULL,
  other_name VARCHAR(120) NOT NULL,
  qualification VARCHAR(160) NOT NULL,
  email VARCHAR(160),
  phone VARCHAR(40),
  school_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pupils (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reg_no VARCHAR(60) NOT NULL UNIQUE,
  surname VARCHAR(120) NOT NULL,
  other_name VARCHAR(120) NOT NULL,
  dob DATE,
  email VARCHAR(160),
  phone VARCHAR(40),
  contact_address VARCHAR(255),
  state VARCHAR(80),
  session_enrolled VARCHAR(60),
  class VARCHAR(60),
  school_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS monitoring_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  school_id INT NOT NULL,
  officer_id INT NOT NULL,
  observation_findings TEXT NOT NULL,
  action_taken TEXT,
  recommendation TEXT,
  date_visited DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
  FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE CASCADE
);
