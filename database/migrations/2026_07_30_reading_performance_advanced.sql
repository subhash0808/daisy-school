-- Advanced reading assessment layer
-- Target: Daisy database
-- This migration is additive and keeps the existing status/remark workflow intact.

ALTER TABLE `student_reading_performance`
  ADD COLUMN `assessment_type` varchar(20) NOT NULL DEFAULT 'Routine' AFTER `test_date`,
  ADD COLUMN `reading_level` varchar(30) DEFAULT NULL AFTER `status`,
  ADD COLUMN `letter_score` decimal(5,2) DEFAULT NULL AFTER `reading_level`,
  ADD COLUMN `word_score` decimal(5,2) DEFAULT NULL AFTER `letter_score`,
  ADD COLUMN `sentence_score` decimal(5,2) DEFAULT NULL AFTER `word_score`,
  ADD COLUMN `paragraph_score` decimal(5,2) DEFAULT NULL AFTER `sentence_score`,
  ADD COLUMN `fluency_score` decimal(5,2) DEFAULT NULL AFTER `paragraph_score`,
  ADD COLUMN `comprehension_score` decimal(5,2) DEFAULT NULL AFTER `fluency_score`,
  ADD COLUMN `pronunciation_score` decimal(5,2) DEFAULT NULL AFTER `comprehension_score`,
  ADD COLUMN `confidence_score` decimal(5,2) DEFAULT NULL AFTER `pronunciation_score`,
  ADD COLUMN `words_per_minute` decimal(7,2) DEFAULT NULL AFTER `confidence_score`,
  ADD COLUMN `accuracy_percentage` decimal(5,2) DEFAULT NULL AFTER `words_per_minute`,
  ADD COLUMN `error_count` int DEFAULT NULL AFTER `accuracy_percentage`,
  ADD COLUMN `overall_score` decimal(5,2) DEFAULT NULL AFTER `error_count`,
  ADD COLUMN `intervention_required` tinyint(1) NOT NULL DEFAULT '0' AFTER `overall_score`,
  ADD COLUMN `next_review_date` date DEFAULT NULL AFTER `intervention_required`,
  ADD KEY `idx_reading_perf_review` (`intervention_required`, `next_review_date`);

CREATE TABLE IF NOT EXISTS `student_reading_goals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `assignment_id` int NOT NULL,
  `student_id` int NOT NULL,
  `baseline_level` varchar(30) DEFAULT NULL,
  `target_level` varchar(30) DEFAULT NULL,
  `baseline_wpm` decimal(7,2) DEFAULT NULL,
  `target_wpm` decimal(7,2) DEFAULT NULL,
  `baseline_accuracy` decimal(5,2) DEFAULT NULL,
  `target_accuracy` decimal(5,2) DEFAULT NULL,
  `start_date` date NOT NULL,
  `target_date` date DEFAULT NULL,
  `intervention_plan` text,
  `review_frequency` varchar(20) NOT NULL DEFAULT 'Weekly',
  `goal_status` varchar(20) NOT NULL DEFAULT 'Active',
  `notes` text,
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reading_goal_assignment` (`assignment_id`),
  KEY `idx_reading_goal_student` (`student_id`, `goal_status`),
  KEY `idx_reading_goal_target` (`target_date`, `goal_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `student_reading_evidence` (
  `id` int NOT NULL AUTO_INCREMENT,
  `performance_id` int NOT NULL,
  `assignment_id` int NOT NULL,
  `student_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_size` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reading_evidence_performance` (`performance_id`),
  KEY `idx_reading_evidence_assignment` (`assignment_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
