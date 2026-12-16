CREATE DATABASE IF NOT EXISTS university_carpooling CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_carpooling;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  university_id VARCHAR(40) NOT NULL UNIQUE,
  phone_number VARCHAR(25) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('Student','Admin') NOT NULL DEFAULT 'Student',
  account_status ENUM('active','disabled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE trips (
  trip_id INT AUTO_INCREMENT PRIMARY KEY,
  driver_id INT NOT NULL,
  start_location VARCHAR(150) NOT NULL,
  destination VARCHAR(150) NOT NULL,
  trip_date DATE NOT NULL,
  departure_time TIME NOT NULL,
  total_seats TINYINT UNSIGNED NOT NULL,
  status ENUM('Open','Cancelled','Completed') NOT NULL DEFAULT 'Open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trip_driver FOREIGN KEY (driver_id) REFERENCES users(user_id),
  CONSTRAINT chk_trip_seats CHECK (total_seats BETWEEN 1 AND 7)
) ENGINE=InnoDB;

CREATE TABLE join_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  student_id INT NOT NULL,
  status ENUM('Pending','Accepted','Rejected','Withdrawn') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_request_trip FOREIGN KEY (trip_id) REFERENCES trips(trip_id) ON DELETE CASCADE,
  CONSTRAINT fk_request_student FOREIGN KEY (student_id) REFERENCES users(user_id),
  CONSTRAINT uq_trip_student UNIQUE (trip_id, student_id)
) ENGINE=InnoDB;

CREATE TABLE ratings (
  rating_id INT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  rated_by INT NOT NULL,
  rated_user INT NOT NULL,
  score TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rating_trip FOREIGN KEY (trip_id) REFERENCES trips(trip_id) ON DELETE CASCADE,
  CONSTRAINT fk_rating_by FOREIGN KEY (rated_by) REFERENCES users(user_id),
  CONSTRAINT fk_rating_user FOREIGN KEY (rated_user) REFERENCES users(user_id),
  CONSTRAINT uq_rating_once UNIQUE (trip_id, rated_by, rated_user),
  CONSTRAINT chk_rating_score CHECK (score BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- Create an administrator after registering a normal account:
-- UPDATE users SET role='Admin' WHERE email='admin@example.com';
