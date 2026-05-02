-- SMS v1 (Standalone) Schema
-- Target: MySQL 8.x / MariaDB 10.4+
-- Charset: utf8mb4

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Create database if needed (optional)
-- CREATE DATABASE IF NOT EXISTS daisy_sms_v1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE daisy_sms_v1;

-- -------------------------------------------
-- Core: roles + users (Admin/Teacher/Student)
-- -------------------------------------------

CREATE TABLE IF NOT EXISTS sms_roles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(32) NOT NULL,
  name VARCHAR(64) NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_roles_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id INT UNSIGNED NOT NULL,
  username VARCHAR(64) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(128) NOT NULL,
  email VARCHAR(191) NULL,
  phone VARCHAR(32) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_users_username (username),
  UNIQUE KEY uq_sms_users_email (email),
  KEY idx_sms_users_role_id (role_id),
  CONSTRAINT fk_sms_users_role FOREIGN KEY (role_id) REFERENCES sms_roles(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- Academics: classes, sections, enrollments
-- -------------------------------------------

CREATE TABLE IF NOT EXISTS sms_classes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(32) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_classes_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_sections (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  class_id INT UNSIGNED NOT NULL,
  name VARCHAR(32) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_sections_class_name (class_id, name),
  KEY idx_sms_sections_class_id (class_id),
  CONSTRAINT fk_sms_sections_class FOREIGN KEY (class_id) REFERENCES sms_classes(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_students (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  admission_no VARCHAR(32) NOT NULL,
  roll_no VARCHAR(32) NULL,
  first_name VARCHAR(64) NOT NULL,
  last_name VARCHAR(64) NULL,
  gender ENUM('Male','Female','Other') NULL,
  dob DATE NULL,
  guardian_name VARCHAR(128) NULL,
  guardian_phone VARCHAR(32) NULL,
  address VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_students_admission_no (admission_no),
  KEY idx_sms_students_name (first_name, last_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: link a student to a login user (role=student)
CREATE TABLE IF NOT EXISTS sms_student_users (
  student_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id),
  UNIQUE KEY uq_sms_student_users_user (user_id),
  CONSTRAINT fk_sms_student_users_student FOREIGN KEY (student_id) REFERENCES sms_students(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sms_student_users_user FOREIGN KEY (user_id) REFERENCES sms_users(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_enrollments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id BIGINT UNSIGNED NOT NULL,
  class_id INT UNSIGNED NOT NULL,
  section_id INT UNSIGNED NOT NULL,
  academic_year VARCHAR(9) NOT NULL, -- e.g. 2025-2026
  is_current TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_enroll_unique (student_id, academic_year),
  KEY idx_sms_enroll_class_section (class_id, section_id),
  CONSTRAINT fk_sms_enroll_student FOREIGN KEY (student_id) REFERENCES sms_students(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sms_enroll_class FOREIGN KEY (class_id) REFERENCES sms_classes(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sms_enroll_section FOREIGN KEY (section_id) REFERENCES sms_sections(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- Fee management: fee heads, invoices, payments
-- -------------------------------------------

CREATE TABLE IF NOT EXISTS sms_fee_heads (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(64) NOT NULL, -- Tuition, Transport, Exam...
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_fee_heads_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_fee_structures (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  class_id INT UNSIGNED NOT NULL,
  academic_year VARCHAR(9) NOT NULL,
  fee_head_id INT UNSIGNED NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  due_day TINYINT UNSIGNED NULL, -- 1..28 (optional)
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_fee_struct_unique (class_id, academic_year, fee_head_id),
  KEY idx_sms_fee_struct_class_year (class_id, academic_year),
  CONSTRAINT fk_sms_fee_struct_class FOREIGN KEY (class_id) REFERENCES sms_classes(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sms_fee_struct_head FOREIGN KEY (fee_head_id) REFERENCES sms_fee_heads(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_fee_invoices (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id BIGINT UNSIGNED NOT NULL,
  academic_year VARCHAR(9) NOT NULL,
  invoice_no VARCHAR(32) NOT NULL,
  issue_date DATE NOT NULL,
  due_date DATE NULL,
  status ENUM('Unpaid','PartiallyPaid','Paid','Cancelled') NOT NULL DEFAULT 'Unpaid',
  notes VARCHAR(255) NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_fee_invoices_invoice_no (invoice_no),
  KEY idx_sms_fee_invoices_student (student_id, academic_year),
  CONSTRAINT fk_sms_fee_invoices_student FOREIGN KEY (student_id) REFERENCES sms_students(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sms_fee_invoices_created_by FOREIGN KEY (created_by) REFERENCES sms_users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_fee_invoice_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_id BIGINT UNSIGNED NOT NULL,
  fee_head_id INT UNSIGNED NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_fee_invoice_items_unique (invoice_id, fee_head_id),
  KEY idx_sms_fee_invoice_items_invoice (invoice_id),
  CONSTRAINT fk_sms_fee_invoice_items_invoice FOREIGN KEY (invoice_id) REFERENCES sms_fee_invoices(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sms_fee_invoice_items_head FOREIGN KEY (fee_head_id) REFERENCES sms_fee_heads(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_fee_payments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_id BIGINT UNSIGNED NOT NULL,
  paid_on DATE NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method ENUM('Cash','Card','UPI','BankTransfer','Cheque') NOT NULL DEFAULT 'Cash',
  reference_no VARCHAR(64) NULL,
  received_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sms_fee_payments_invoice (invoice_id),
  CONSTRAINT fk_sms_fee_payments_invoice FOREIGN KEY (invoice_id) REFERENCES sms_fee_invoices(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sms_fee_payments_received_by FOREIGN KEY (received_by) REFERENCES sms_users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- Attendance: daily attendance per enrollment
-- -------------------------------------------

CREATE TABLE IF NOT EXISTS sms_attendance (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  enrollment_id BIGINT UNSIGNED NOT NULL,
  att_date DATE NOT NULL,
  status ENUM('Present','Absent','Late','HalfDay') NOT NULL DEFAULT 'Present',
  remarks VARCHAR(255) NULL,
  marked_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sms_attendance_unique (enrollment_id, att_date),
  KEY idx_sms_attendance_date (att_date),
  CONSTRAINT fk_sms_attendance_enrollment FOREIGN KEY (enrollment_id) REFERENCES sms_enrollments(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sms_attendance_marked_by FOREIGN KEY (marked_by) REFERENCES sms_users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

