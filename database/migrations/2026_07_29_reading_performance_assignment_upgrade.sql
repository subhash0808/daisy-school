-- Reading Performance assignment lifecycle upgrade
-- Target: Daisy database (MySQL 8+)

CREATE TABLE IF NOT EXISTS `student_reading_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `student_session_id` int NOT NULL,
  `class_id` int NOT NULL,
  `section_id` int NOT NULL,
  `staff_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `assigned_date` date NOT NULL,
  `ended_date` date DEFAULT NULL,
  `end_type` varchar(20) DEFAULT NULL,
  `assignment_remark` text,
  `end_remark` text,
  `transferred_to_staff_id` int DEFAULT NULL,
  `transferred_to_subject_id` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ended_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active_student_id` int GENERATED ALWAYS AS ((case when (`is_active` = 1) then `student_id` else NULL end)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reading_active_student` (`active_student_id`),
  KEY `idx_reading_assignment_teacher` (`staff_id`,`subject_id`,`is_active`),
  KEY `idx_reading_assignment_class` (`class_id`,`section_id`,`is_active`),
  KEY `idx_reading_assignment_student` (`student_id`,`assigned_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Teacher mapping is teacher + subject. Class/section are retained as legacy
-- columns with zero values so older installations remain compatible.
UPDATE `reading_teacher_mappings`
SET `class_id` = 0, `section_id` = 0;

DELETE newer
FROM `reading_teacher_mappings` newer
JOIN `reading_teacher_mappings` older
  ON older.staff_id = newer.staff_id
 AND older.subject_id = newer.subject_id
 AND older.id < newer.id;

ALTER TABLE `reading_teacher_mappings`
  DROP INDEX `uq_reading_mapping`,
  ADD UNIQUE KEY `uq_reading_teacher_subject` (`staff_id`,`subject_id`);

ALTER TABLE `student_reading_performance`
  ADD COLUMN `assignment_id` int DEFAULT NULL AFTER `staff_id`,
  ADD KEY `idx_reading_perf_assignment` (`assignment_id`);

ALTER TABLE `student_reading_promotions`
  MODIFY `to_staff_id` int DEFAULT NULL,
  MODIFY `to_subject_id` int DEFAULT NULL,
  ADD COLUMN `event_type` varchar(20) NOT NULL DEFAULT 'Transfer' AFTER `to_subject_id`,
  ADD COLUMN `from_assignment_id` int DEFAULT NULL AFTER `event_type`,
  ADD COLUMN `to_assignment_id` int DEFAULT NULL AFTER `from_assignment_id`;

-- Preserve the previous teacher period represented by existing transfer rows.
INSERT INTO `student_reading_assignments`
  (`student_id`, `student_session_id`, `class_id`, `section_id`, `staff_id`,
   `subject_id`, `assigned_date`, `ended_date`, `end_type`, `end_remark`,
   `transferred_to_staff_id`, `transferred_to_subject_id`, `is_active`,
   `created_by`, `created_at`, `ended_by`, `updated_at`)
SELECT
  p.student_id,
  p.student_session_id,
  p.class_id,
  p.section_id,
  p.from_staff_id,
  p.from_subject_id,
  COALESCE(
    (SELECT MIN(perf.test_date)
       FROM student_reading_performance perf
      WHERE perf.student_id = p.student_id
        AND perf.staff_id = p.from_staff_id
        AND perf.subject_id = p.from_subject_id),
    p.promotion_date
  ),
  p.promotion_date,
  'Transferred',
  p.promotion_remark,
  p.to_staff_id,
  p.to_subject_id,
  0,
  p.created_by,
  p.created_at,
  p.created_by,
  p.created_at
FROM `student_reading_promotions` p
LEFT JOIN `student_reading_assignments` existing
  ON existing.student_id = p.student_id
 AND existing.staff_id = p.from_staff_id
 AND existing.subject_id = p.from_subject_id
 AND existing.ended_date = p.promotion_date
WHERE existing.id IS NULL;

-- Latest transfer destination is the current assignment.
INSERT IGNORE INTO `student_reading_assignments`
  (`student_id`, `student_session_id`, `class_id`, `section_id`, `staff_id`,
   `subject_id`, `assigned_date`, `assignment_remark`, `is_active`,
   `created_by`, `created_at`)
SELECT
  p.student_id,
  p.student_session_id,
  p.class_id,
  p.section_id,
  p.to_staff_id,
  p.to_subject_id,
  p.promotion_date,
  p.promotion_remark,
  1,
  p.created_by,
  p.created_at
FROM `student_reading_promotions` p
LEFT JOIN `student_reading_promotions` later
  ON later.student_id = p.student_id
 AND (later.promotion_date > p.promotion_date
      OR (later.promotion_date = p.promotion_date AND later.id > p.id))
WHERE later.id IS NULL
  AND p.to_staff_id IS NOT NULL
  AND p.to_subject_id IS NOT NULL;

-- Students with performance but no transfer also receive a current assignment.
INSERT IGNORE INTO `student_reading_assignments`
  (`student_id`, `student_session_id`, `class_id`, `section_id`, `staff_id`,
   `subject_id`, `assigned_date`, `is_active`, `created_by`, `created_at`)
SELECT
  perf.student_id,
  perf.student_session_id,
  perf.class_id,
  perf.section_id,
  perf.staff_id,
  perf.subject_id,
  MIN(perf.test_date),
  1,
  MIN(perf.created_by),
  MIN(perf.created_at)
FROM `student_reading_performance` perf
LEFT JOIN `student_reading_assignments` active_assignment
  ON active_assignment.student_id = perf.student_id
 AND active_assignment.is_active = 1
WHERE active_assignment.id IS NULL
GROUP BY perf.student_id, perf.student_session_id, perf.class_id,
         perf.section_id, perf.staff_id, perf.subject_id;

UPDATE `student_reading_performance` perf
JOIN `student_reading_assignments` assignment
  ON assignment.student_id = perf.student_id
 AND assignment.staff_id = perf.staff_id
 AND assignment.subject_id = perf.subject_id
 AND perf.test_date >= assignment.assigned_date
 AND (assignment.ended_date IS NULL OR perf.test_date <= assignment.ended_date)
SET perf.assignment_id = assignment.id
WHERE perf.assignment_id IS NULL;

UPDATE `student_reading_promotions` event_row
JOIN `student_reading_assignments` from_assignment
  ON from_assignment.student_id = event_row.student_id
 AND from_assignment.staff_id = event_row.from_staff_id
 AND from_assignment.subject_id = event_row.from_subject_id
 AND from_assignment.ended_date = event_row.promotion_date
LEFT JOIN `student_reading_assignments` to_assignment
  ON to_assignment.student_id = event_row.student_id
 AND to_assignment.staff_id = event_row.to_staff_id
 AND to_assignment.subject_id = event_row.to_subject_id
 AND to_assignment.assigned_date = event_row.promotion_date
SET event_row.from_assignment_id = from_assignment.id,
    event_row.to_assignment_id = to_assignment.id,
    event_row.event_type = 'Transfer';
