-- Daisy Examination enterprise foundation (additive and rerunnable).
-- Existing subjects/exam/marks tables remain the source of truth.

DELIMITER $$

DROP PROCEDURE IF EXISTS add_column_if_missing$$
CREATE PROCEDURE add_column_if_missing(IN table_name_in VARCHAR(64), IN column_name_in VARCHAR(64), IN definition_in TEXT)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        -- information_schema metadata and this database may use different collations.
        -- Identifier names are ASCII here, so binary comparison is deterministic and
        -- avoids "Illegal mix of collations" on older/mixed school databases.
        WHERE BINARY TABLE_SCHEMA = BINARY DATABASE()
          AND BINARY TABLE_NAME = BINARY table_name_in
          AND BINARY COLUMN_NAME = BINARY column_name_in
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE `', table_name_in, '` ADD COLUMN `', column_name_in, '` ', definition_in);
        PREPARE stmt FROM @ddl; EXECUTE stmt; DEALLOCATE PREPARE stmt;
    END IF;
END$$

DROP PROCEDURE IF EXISTS add_unique_if_clean$$
CREATE PROCEDURE add_unique_if_clean(IN table_name_in VARCHAR(64), IN index_name_in VARCHAR(64), IN columns_in TEXT, IN duplicate_query_in TEXT)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE BINARY TABLE_SCHEMA = BINARY DATABASE()
          AND BINARY TABLE_NAME = BINARY table_name_in
          AND BINARY INDEX_NAME = BINARY index_name_in
    ) THEN
        SET @duplicates = 0;
        SET @dup_sql = CONCAT('SELECT COUNT(*) INTO @duplicates FROM (', duplicate_query_in, ') duplicate_rows');
        PREPARE dup_stmt FROM @dup_sql; EXECUTE dup_stmt; DEALLOCATE PREPARE dup_stmt;
        IF @duplicates = 0 THEN
            SET @idx_sql = CONCAT('ALTER TABLE `', table_name_in, '` ADD UNIQUE KEY `', index_name_in, '` (', columns_in, ')');
            PREPARE idx_stmt FROM @idx_sql; EXECUTE idx_stmt; DEALLOCATE PREPARE idx_stmt;
        END IF;
    END IF;
END$$

CALL add_column_if_missing('subjects', 'result_category', "VARCHAR(20) NOT NULL DEFAULT 'core' AFTER `type`")$$

CALL add_column_if_missing('exam_groups', 'display_order', 'INT NOT NULL DEFAULT 0')$$
CALL add_column_if_missing('exam_groups', 'is_deleted', 'TINYINT(1) NOT NULL DEFAULT 0')$$

CALL add_column_if_missing('exam_group_class_batch_exams', 'component_type', "VARCHAR(30) NOT NULL DEFAULT 'other'")$$
CALL add_column_if_missing('exam_group_class_batch_exams', 'component_weight', 'DECIMAL(5,2) NOT NULL DEFAULT 0.00')$$
CALL add_column_if_missing('exam_group_class_batch_exams', 'display_order', 'INT NOT NULL DEFAULT 0')$$
CALL add_column_if_missing('exam_group_class_batch_exams', 'is_deleted', 'TINYINT(1) NOT NULL DEFAULT 0')$$

CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'theory_max_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'theory_min_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'practical_max_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'practical_min_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'subject_order', 'INT NOT NULL DEFAULT 0')$$
CALL add_column_if_missing('exam_group_class_batch_exam_subjects', 'is_grade_only', 'TINYINT(1) NOT NULL DEFAULT 0')$$

CALL add_column_if_missing('exam_group_exam_results', 'theory_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_exam_results', 'practical_marks', 'DECIMAL(10,2) NULL')$$
CALL add_column_if_missing('exam_group_exam_results', 'grade_value', 'VARCHAR(20) NULL')$$
CALL add_column_if_missing('exam_group_exam_results', 'entered_by', 'INT NULL')$$
CALL add_column_if_missing('exam_group_exam_results', 'marks_updated_at', 'DATETIME NULL')$$

CREATE TABLE IF NOT EXISTS exam_result_settings (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    class_id INT NOT NULL DEFAULT 0,
    section_id INT NOT NULL DEFAULT 0,
    periodic_weight DECIMAL(5,2) NOT NULL DEFAULT 10.00,
    notebook_weight DECIMAL(5,2) NOT NULL DEFAULT 20.00,
    annual_weight DECIMAL(5,2) NOT NULL DEFAULT 60.00,
    enrichment_weight DECIMAL(5,2) NOT NULL DEFAULT 10.00,
    pass_percentage DECIMAL(5,2) NOT NULL DEFAULT 33.00,
    supplementary_max_subjects INT NOT NULL DEFAULT 2,
    division_first_min DECIMAL(5,2) NOT NULL DEFAULT 60.00,
    division_second_min DECIMAL(5,2) NOT NULL DEFAULT 45.00,
    division_third_min DECIMAL(5,2) NOT NULL DEFAULT 33.00,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_result_settings_scope (session_id, class_id, section_id),
    KEY idx_exam_result_settings_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8$$

CREATE TABLE IF NOT EXISTS exam_result_snapshots (
    id BIGINT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_group_id INT NOT NULL,
    exam_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT NOT NULL,
    student_session_id INT NOT NULL,
    result_status VARCHAR(20) NOT NULL,
    failed_subjects INT NOT NULL DEFAULT 0,
    obtained_marks DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    maximum_marks DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    percentage DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    division_name VARCHAR(20) NULL,
    result_payload LONGTEXT NOT NULL,
    source_hash CHAR(64) NOT NULL,
    generation_count INT NOT NULL DEFAULT 1,
    generated_by INT NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_result_snapshot (session_id, exam_id, class_id, section_id, student_session_id),
    KEY idx_exam_result_snapshot_group (session_id, exam_group_id, class_id, section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8$$

CREATE TABLE IF NOT EXISTS exam_result_audit_log (
    id BIGINT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_id INT NULL,
    student_session_id INT NULL,
    action VARCHAR(50) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id BIGINT NULL,
    old_values LONGTEXT NULL,
    new_values LONGTEXT NULL,
    user_id INT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_exam_audit_scope (session_id, exam_id, student_session_id),
    KEY idx_exam_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8$$

CALL add_unique_if_clean(
    'exam_group_class_batch_exam_subjects',
    'uq_exam_class_section_subject',
    '`exam_group_class_batch_exams_id`,`class_id`,`section_id`,`subject_id`',
    'SELECT exam_group_class_batch_exams_id,class_id,section_id,subject_id FROM exam_group_class_batch_exam_subjects GROUP BY exam_group_class_batch_exams_id,class_id,section_id,subject_id HAVING COUNT(*) > 1'
)$$

CALL add_unique_if_clean(
    'exam_group_class_batch_exam_students',
    'uq_exam_student_session',
    '`exam_group_class_batch_exam_id`,`student_session_id`',
    'SELECT exam_group_class_batch_exam_id,student_session_id FROM exam_group_class_batch_exam_students GROUP BY exam_group_class_batch_exam_id,student_session_id HAVING COUNT(*) > 1'
)$$

CALL add_unique_if_clean(
    'exam_group_exam_results',
    'uq_exam_subject_student_result',
    '`exam_group_class_batch_exam_subject_id`,`exam_group_class_batch_exam_student_id`',
    'SELECT exam_group_class_batch_exam_subject_id,exam_group_class_batch_exam_student_id FROM exam_group_exam_results GROUP BY exam_group_class_batch_exam_subject_id,exam_group_class_batch_exam_student_id HAVING COUNT(*) > 1'
)$$

INSERT INTO exam_result_settings (session_id)
SELECT s.id FROM sessions s
WHERE NOT EXISTS (SELECT 1 FROM exam_result_settings ers WHERE ers.session_id = s.id AND ers.class_id = 0 AND ers.section_id = 0)$$

INSERT INTO permission_category (perm_group_id, name, short_code, enable_view, enable_add, enable_edit, enable_delete)
SELECT pg.id, 'Result Rules', 'exam_result_rules', 1, 1, 1, 0
FROM permission_group pg
WHERE pg.short_code = 'examination'
  AND NOT EXISTS (SELECT 1 FROM permission_category pc WHERE pc.short_code = 'exam_result_rules')$$

INSERT INTO permission_category (perm_group_id, name, short_code, enable_view, enable_add, enable_edit, enable_delete)
SELECT pg.id, 'Generate Result', 'exam_result_generate', 1, 1, 1, 0
FROM permission_group pg
WHERE pg.short_code = 'examination'
  AND NOT EXISTS (SELECT 1 FROM permission_category pc WHERE pc.short_code = 'exam_result_generate')$$

INSERT INTO roles_permissions (role_id, perm_cat_id, can_view, can_add, can_edit, can_delete)
SELECT r.id, pc.id, 1, pc.enable_add, pc.enable_edit, pc.enable_delete
FROM roles r
JOIN permission_category pc ON pc.short_code IN ('exam_result_rules', 'exam_result_generate')
WHERE r.is_superadmin = 1
  AND NOT EXISTS (
      SELECT 1 FROM roles_permissions rp WHERE rp.role_id = r.id AND rp.perm_cat_id = pc.id
  )$$

DROP PROCEDURE IF EXISTS add_unique_if_clean$$
DROP PROCEDURE IF EXISTS add_column_if_missing$$

DELIMITER ;
