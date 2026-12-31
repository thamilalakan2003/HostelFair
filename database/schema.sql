-- Select your database in phpMyAdmin first, then import this file.
CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  reg_no VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  gender ENUM('male','female') NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','warden') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE hostels(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  gender_type ENUM('male','female') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE rooms(
  id INT AUTO_INCREMENT PRIMARY KEY,
  hostel_id INT NOT NULL,
  room_no VARCHAR(20) NOT NULL,
  capacity TINYINT NOT NULL DEFAULT 2,
  UNIQUE(hostel_id, room_no),
  FOREIGN KEY(hostel_id) REFERENCES hostels(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE applications(
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  distance_km INT NOT NULL,
  academic_year TINYINT NOT NULL,
  bursary TINYINT(1) NOT NULL DEFAULT 0,
  special_needs TINYINT(1) NOT NULL DEFAULT 0,
  score INT NOT NULL,
  breakdown VARCHAR(255) NOT NULL,
  status ENUM('pending','allocated','rejected') DEFAULT 'pending',
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE allocations(
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  room_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE tickets(
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  room_id INT NOT NULL,
  category ENUM('electrical','plumbing','furniture','other') NOT NULL,
  description TEXT NOT NULL,
  photo VARCHAR(120) NULL,
  status ENUM('open','in_progress','resolved') DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  resolved_at DATETIME NULL,
  FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE swap_requests(
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  to_room_id INT NOT NULL,
  reason VARCHAR(255) NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  decided_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(to_room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE audit_log(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO hostels(name,gender_type) VALUES('Block A (Boys)','male'),('Block B (Girls)','female');
INSERT INTO rooms(hostel_id,room_no,capacity) VALUES
(1,'A101',2),(1,'A102',2),(1,'A103',3),(2,'B101',2),(2,'B102',2),(2,'B103',3);
