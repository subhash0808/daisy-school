-- Central examination roster. Run once per school database before deploying the roster UI.
CREATE TABLE IF NOT EXISTS `exam_roster_scopes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` INT NOT NULL,
  `exam_group_id` INT NOT NULL,
  `exam_group_class_batch_exam_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `section_id` INT NOT NULL,
  `roster_status` ENUM('draft','schedule_ready','marks_entry_open','locked','published') NOT NULL DEFAULT 'draft',
  `snapshot_at` DATETIME NULL,
  `snapshot_by` INT NULL,
  `created_by` INT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_roster_scope` (`exam_group_class_batch_exam_id`,`class_id`,`section_id`),
  KEY `idx_exam_roster_scope_group` (`session_id`,`exam_group_id`,`class_id`,`section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `exam_roster_exclusions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` INT NOT NULL,
  `exam_group_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `section_id` INT NOT NULL,
  `student_session_id` INT NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `excluded_by` INT NULL,
  `excluded_at` DATETIME NULL,
  `restored_by` INT NULL,
  `restored_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_roster_exclusion` (`exam_group_id`,`class_id`,`section_id`,`student_session_id`),
  KEY `idx_exam_roster_exclusion_scope` (`session_id`,`exam_group_id`,`class_id`,`section_id`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Old manual rows remain available. Central roster treats the session row as authoritative.
UPDATE `exam_group_class_batch_exam_students`
SET `is_active` = 1
WHERE `is_active` IS NULL;
