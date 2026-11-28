-- Stream-aware examination scope. Additive and safe to rerun.
-- Existing classes without rows in exam_class_streams keep their current behaviour.

DELIMITER $$

DROP PROCEDURE IF EXISTS exam_stream_add_column$$
CREATE PROCEDURE exam_stream_add_column(IN table_name_in VARCHAR(64), IN column_name_in VARCHAR(64), IN definition_in TEXT)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE BINARY TABLE_SCHEMA = BINARY DATABASE()
          AND BINARY TABLE_NAME = BINARY table_name_in
          AND BINARY COLUMN_NAME = BINARY column_name_in
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE `', table_name_in, '` ADD COLUMN `', column_name_in, '` ', definition_in);
        PREPARE stmt FROM @ddl; EXECUTE stmt; DEALLOCATE PREPARE stmt;
    END IF;
END$$

-- Older school databases may not contain the legacy stream master or the
-- student-session link. Keep their original schema so shared application code
-- can use the same names everywhere. Existing tables/data are never replaced.
CREATE TABLE IF NOT EXISTS `streams` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `stream` VARCHAR(60) NULL,
  `is_active` VARCHAR(255) NULL DEFAULT 'no',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CALL exam_stream_add_column('student_session', 'StreamId', 'INT NULL DEFAULT 0')$$

CREATE TABLE IF NOT EXISTS `exam_class_streams` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `stream_id` INT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_class_stream` (`session_id`,`class_id`,`stream_id`),
  KEY `idx_exam_class_stream_scope` (`session_id`,`class_id`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `academic_stream_class_sections` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` INT NOT NULL,
  `stream_id` INT NOT NULL,
  `class_section_id` INT NOT NULL,
  `created_by` INT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_academic_stream_scope` (`session_id`,`stream_id`,`class_section_id`),
  KEY `idx_academic_stream_scope_section` (`session_id`,`class_section_id`,`stream_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

DELETE older_scope
FROM `academic_stream_class_sections` older_scope
INNER JOIN `academic_stream_class_sections` keeper_scope
  ON keeper_scope.stream_id = older_scope.stream_id
 AND keeper_scope.class_section_id = older_scope.class_section_id
 AND keeper_scope.id < older_scope.id$$

UPDATE `academic_stream_class_sections` SET `session_id` = 0 WHERE `session_id` <> 0$$

INSERT IGNORE INTO `academic_stream_class_sections`
  (`session_id`,`stream_id`,`class_section_id`,`created_by`,`created_at`)
SELECT 0, ecs.stream_id, cs.id, ecs.created_by, ecs.created_at
FROM `exam_class_streams` ecs
INNER JOIN `class_sections` cs ON cs.class_id = ecs.class_id
WHERE ecs.is_active = 1$$

CREATE TABLE IF NOT EXISTS `exam_subject_group_streams` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `subject_group_class_section_id` INT NOT NULL,
  `stream_id` INT NOT NULL,
  `created_by` INT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_subject_group_stream` (`subject_group_class_section_id`,`stream_id`),
  KEY `idx_exam_subject_group_stream` (`stream_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `exam_subject_streams` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_subject_id` INT NOT NULL,
  `stream_id` INT NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_subject_stream` (`exam_subject_id`,`stream_id`),
  KEY `idx_exam_subject_stream` (`stream_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `exam_student_stream_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_session_id` INT NOT NULL,
  `session_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `section_id` INT NOT NULL,
  `old_stream_id` INT NULL,
  `new_stream_id` INT NULL,
  `changed_by` INT NULL,
  `change_source` VARCHAR(30) NOT NULL,
  `changed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_exam_student_stream_history` (`student_session_id`,`changed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CALL exam_stream_add_column('exam_group_class_batch_exam_students', 'stream_id', 'INT NOT NULL DEFAULT 0 AFTER `student_session_id`')$$
CALL exam_stream_add_column('exam_cce_component_results', 'stream_id', 'INT NOT NULL DEFAULT 0 AFTER `section_id`')$$
CALL exam_stream_add_column('exam_cce_subject_results', 'stream_id', 'INT NOT NULL DEFAULT 0 AFTER `section_id`')$$
CALL exam_stream_add_column('exam_cce_student_results', 'stream_id', 'INT NOT NULL DEFAULT 0 AFTER `section_id`')$$

UPDATE `exam_group_class_batch_exam_students` est
INNER JOIN `student_session` ss ON ss.id = est.student_session_id
SET est.stream_id = COALESCE(ss.StreamId, 0)
WHERE est.stream_id = 0 AND COALESCE(ss.StreamId, 0) > 0$$

UPDATE `exam_cce_component_results` r INNER JOIN `student_session` ss ON ss.id = r.student_session_id
SET r.stream_id = COALESCE(ss.StreamId, 0) WHERE r.stream_id = 0 AND COALESCE(ss.StreamId, 0) > 0$$
UPDATE `exam_cce_subject_results` r INNER JOIN `student_session` ss ON ss.id = r.student_session_id
SET r.stream_id = COALESCE(ss.StreamId, 0) WHERE r.stream_id = 0 AND COALESCE(ss.StreamId, 0) > 0$$
UPDATE `exam_cce_student_results` r INNER JOIN `student_session` ss ON ss.id = r.student_session_id
SET r.stream_id = COALESCE(ss.StreamId, 0) WHERE r.stream_id = 0 AND COALESCE(ss.StreamId, 0) > 0$$

DROP PROCEDURE IF EXISTS exam_stream_add_column$$

DELIMITER ;
