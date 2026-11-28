-- Run on the target school's database (for Ecoal: jsprsjfx_ecoal).
-- Structure from the existing Daisy table; no student/register data is copied.
-- Rerunnable: an existing table and its records are left unchanged.
CREATE TABLE IF NOT EXISTS `student_scholar_register_entries` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `student_id` INT NOT NULL,
    `student_session_id` INT NOT NULL,
    `session_id` INT DEFAULT NULL,
    `class_id` INT DEFAULT NULL,
    `section_id` INT DEFAULT NULL,
    `class_admission_date` DATE DEFAULT NULL,
    `passing_date` DATE DEFAULT NULL,
    `result_status` VARCHAR(20) DEFAULT NULL,
    `attendance_present_days` INT DEFAULT NULL,
    `attendance_total_days` INT DEFAULT NULL,
    `exam_serial_no` VARCHAR(60) DEFAULT NULL,
    `character_particulars` VARCHAR(255) DEFAULT NULL,
    `principal_signature` VARCHAR(120) DEFAULT NULL,
    `remarks` TEXT,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_scholar_student_session` (`student_id`, `student_session_id`),
    KEY `idx_scholar_student` (`student_id`),
    KEY `idx_scholar_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
