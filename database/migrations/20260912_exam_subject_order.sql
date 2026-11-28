-- Central subject display order for exam setup, entry, cards and reports.
-- Additive and rerunnable. Existing positive orders are preserved; legacy zero
-- orders are appended in their current record sequence.

DELIMITER $$

DROP PROCEDURE IF EXISTS normalize_exam_subject_order$$
CREATE PROCEDURE normalize_exam_subject_order()
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE BINARY TABLE_SCHEMA = BINARY DATABASE()
          AND BINARY TABLE_NAME = BINARY 'exam_group_class_batch_exam_subjects'
          AND BINARY COLUMN_NAME = BINARY 'subject_order'
    ) THEN
        ALTER TABLE exam_group_class_batch_exam_subjects
            ADD COLUMN subject_order INT NOT NULL DEFAULT 0 AFTER practical_min_marks;
    END IF;

    DROP TEMPORARY TABLE IF EXISTS tmp_exam_subject_order;
    CREATE TEMPORARY TABLE tmp_exam_subject_order (
        id INT NOT NULL PRIMARY KEY,
        new_order INT NOT NULL
    ) ENGINE=MEMORY;

    INSERT INTO tmp_exam_subject_order (id, new_order)
    SELECT current_row.id,
           COALESCE((
               SELECT MAX(positive_row.subject_order)
               FROM exam_group_class_batch_exam_subjects positive_row
               WHERE positive_row.exam_group_class_batch_exams_id = current_row.exam_group_class_batch_exams_id
                 AND positive_row.class_id = current_row.class_id
                 AND positive_row.section_id = current_row.section_id
                 AND positive_row.subject_order > 0
           ), 0) + (
               SELECT COUNT(*)
               FROM exam_group_class_batch_exam_subjects zero_row
               WHERE zero_row.exam_group_class_batch_exams_id = current_row.exam_group_class_batch_exams_id
                 AND zero_row.class_id = current_row.class_id
                 AND zero_row.section_id = current_row.section_id
                 AND zero_row.subject_order <= 0
                 AND zero_row.id <= current_row.id
           )
    FROM exam_group_class_batch_exam_subjects current_row
    WHERE current_row.subject_order <= 0;

    UPDATE exam_group_class_batch_exam_subjects subject_row
    INNER JOIN tmp_exam_subject_order normalized ON normalized.id = subject_row.id
    SET subject_row.subject_order = normalized.new_order;

    DROP TEMPORARY TABLE IF EXISTS tmp_exam_subject_order;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE BINARY TABLE_SCHEMA = BINARY DATABASE()
          AND BINARY TABLE_NAME = BINARY 'exam_group_class_batch_exam_subjects'
          AND BINARY INDEX_NAME = BINARY 'idx_exam_subject_scope_order'
    ) THEN
        ALTER TABLE exam_group_class_batch_exam_subjects
            ADD KEY idx_exam_subject_scope_order
                (exam_group_class_batch_exams_id, class_id, section_id, subject_order, id);
    END IF;
END$$

CALL normalize_exam_subject_order()$$
DROP PROCEDURE IF EXISTS normalize_exam_subject_order$$

DELIMITER ;
