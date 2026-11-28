-- CCE class groups are reusable masters. Weightage is saved separately for
-- each class group and exam group so one school's setup never affects another.
CREATE TABLE IF NOT EXISTS `exam_cce_group_exam_weights` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` INT NOT NULL,
  `group_id` INT NOT NULL,
  `exam_group_id` INT NOT NULL,
  `exam_id` INT NOT NULL,
  `weightage` DECIMAL(7,2) NOT NULL DEFAULT 0.00,
  `calculation_mode` ENUM('percentage','marks') NOT NULL DEFAULT 'percentage',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cce_group_exam_weight` (`session_id`,`group_id`,`exam_group_id`,`exam_id`),
  KEY `idx_cce_group_exam_weight_scope` (`session_id`,`group_id`,`exam_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Carry forward any early CCE setup. The old map was shared by session; this
-- copies it to every existing class group without changing live marks/results.
INSERT IGNORE INTO `exam_cce_group_exam_weights` (`session_id`,`group_id`,`exam_group_id`,`exam_id`,`weightage`)
SELECT w.`session_id`, w.`group_id`, e.`exam_group_id`, e.`id`, w.`weightage`
FROM `exam_cce_weightages` w
JOIN `exam_cce_exam_maps` m ON m.`session_id` = w.`session_id` AND m.`component_id` = w.`component_id`
JOIN `exam_group_class_batch_exams` e ON e.`id` = m.`exam_id` AND e.`session_id` = m.`session_id`
WHERE w.`weightage` > 0 AND e.`is_deleted` = 0;
