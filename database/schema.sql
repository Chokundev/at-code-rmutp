CREATE TABLE faculties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Pass criteria differ by education level; one row per level.
CREATE TABLE education_levels (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE,
  uni_min_activities SMALLINT UNSIGNED NOT NULL,
  uni_min_hours SMALLINT UNSIGNED NOT NULL,
  grad_min_activities SMALLINT UNSIGNED NOT NULL,
  grad_min_hours SMALLINT UNSIGNED NOT NULL,
  grad_min_areas TINYINT UNSIGNED NOT NULL,
  total_min_activities SMALLINT UNSIGNED NOT NULL,
  total_min_hours SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE core_items (
  level_id INT UNSIGNED NOT NULL,
  no TINYINT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  min_activities TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (level_id, no),
  FOREIGN KEY (level_id) REFERENCES education_levels (id)
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_code CHAR(14) NOT NULL UNIQUE COMMENT '12 digits, dash, check digit',
  citizen_id_hash VARCHAR(255) NOT NULL COMMENT 'password_hash() of the 13-digit citizen ID',
  title VARCHAR(30) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  faculty_id INT UNSIGNED NOT NULL,
  major VARCHAR(150) NOT NULL,
  level_id INT UNSIGNED NOT NULL,
  FOREIGN KEY (faculty_id) REFERENCES faculties (id),
  FOREIGN KEY (level_id) REFERENCES education_levels (id)
) ENGINE=InnoDB;

CREATE TABLE activities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code CHAR(9) NOT NULL UNIQUE COMMENT 'year+term (3), unit (3), sequence (3)',
  academic_year SMALLINT UNSIGNED NOT NULL COMMENT 'Buddhist era',
  name VARCHAR(500) NOT NULL,
  organizer VARCHAR(150) NOT NULL,
  type ENUM('university','graduate') NOT NULL,
  core_no TINYINT UNSIGNED NULL COMMENT 'core_items.no, university activities only',
  area_no TINYINT UNSIGNED NULL COMMENT '1-5, graduate activities only',
  hours SMALLINT UNSIGNED NOT NULL,
  CHECK ((type = 'university' AND core_no IS NOT NULL AND area_no IS NULL)
      OR (type = 'graduate' AND core_no IS NULL AND area_no BETWEEN 1 AND 5))
) ENGINE=InnoDB;

-- One row per printed slip. The last day a slip can be used is expire_date (24.00).
CREATE TABLE at_codes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code CHAR(16) NOT NULL UNIQUE COMMENT 'activity code (9) + random (7)',
  activity_id INT UNSIGNED NOT NULL,
  serial_no INT UNSIGNED NOT NULL,
  expire_date DATE NOT NULL,
  UNIQUE (activity_id, serial_no),
  FOREIGN KEY (activity_id) REFERENCES activities (id)
) ENGINE=InnoDB;

-- The two unique keys are what stop a slip being used twice and a student
-- claiming one activity twice, even when requests arrive together.
CREATE TABLE registrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  activity_id INT UNSIGNED NOT NULL,
  at_code_id INT UNSIGNED NULL COMMENT 'NULL when staff entered the hours directly',
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_registration_code (at_code_id),
  UNIQUE KEY uq_registration_student_activity (student_id, activity_id),
  FOREIGN KEY (student_id) REFERENCES students (id),
  FOREIGN KEY (activity_id) REFERENCES activities (id),
  FOREIGN KEY (at_code_id) REFERENCES at_codes (id)
) ENGINE=InnoDB;

CREATE TABLE attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  throttle_key VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL,
  KEY (throttle_key, created_at),
  KEY (created_at)
) ENGINE=InnoDB;

INSERT INTO education_levels VALUES (1, 'ปริญญาตรี 4 ปี ภาคปกติ', 10, 30, 10, 30, 5, 20, 60);
INSERT INTO core_items VALUES
  (1, 1, 'ปฐมนิเทศนักศึกษาใหม่ของมหาวิทยาลัย', 1),
  (1, 2, 'ปฐมนิเทศนักศึกษาใหม่ของคณะที่สังกัด', 1),
  (1, 3, 'บายศรีสู่ขวัญของมหาวิทยาลัย', 1),
  (1, 4, 'บายศรีสู่ขวัญของคณะที่สังกัด', 1),
  (1, 5, 'ไหว้ครูของมหาวิทยาลัย', 1),
  (1, 6, 'ไหว้ครูของคณะที่สังกัด', 1),
  (1, 7, 'ปัจฉิมนิเทศของคณะที่สังกัด', 1),
  (1, 8, 'กิจกรรมเลือกเสรี', 3);
