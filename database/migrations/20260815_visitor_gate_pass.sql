-- QR Visitor Gate Pass module
-- Apply once to each school database before deploying the module files.

CREATE TABLE IF NOT EXISTS `visitor_gate_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `public_token` char(64) DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `require_approval` tinyint(1) NOT NULL DEFAULT 1,
  `allow_id_proof_upload` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_visitor_gate_public_token` (`public_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `visitor_gate_settings`
  (`id`, `public_token`, `is_enabled`, `require_approval`, `allow_id_proof_upload`, `created_at`, `updated_at`)
SELECT 1, NULL, 1, 1, 1, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `visitor_gate_settings` WHERE `id` = 1);

CREATE TABLE IF NOT EXISTS `visitor_gate_passes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pass_no` varchar(32) NOT NULL,
  `public_token` char(64) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_session_id` int(11) NOT NULL,
  `admission_no` varchar(100) NOT NULL,
  `student_name` varchar(200) NOT NULL,
  `class_section` varchar(150) NOT NULL,
  `visitor_name` varchar(150) NOT NULL,
  `relation` varchar(80) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `id_proof_type` varchar(50) NOT NULL,
  `id_proof_number` varchar(100) NOT NULL,
  `id_proof_file` varchar(255) DEFAULT NULL,
  `visit_reason` varchar(500) NOT NULL,
  `number_of_persons` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `visit_datetime` datetime NOT NULL,
  `signature_file` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `checked_in_by` int(11) DEFAULT NULL,
  `checked_in_at` datetime DEFAULT NULL,
  `checked_out_by` int(11) DEFAULT NULL,
  `checked_out_at` datetime DEFAULT NULL,
  `rejected_by` int(11) DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL,
  `created_ip_hash` char(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_visitor_gate_pass_no` (`pass_no`),
  UNIQUE KEY `uq_visitor_gate_pass_token` (`public_token`),
  KEY `idx_visitor_gate_visit_datetime` (`visit_datetime`),
  KEY `idx_visitor_gate_status` (`status`),
  KEY `idx_visitor_gate_student` (`student_id`),
  KEY `idx_visitor_gate_admission` (`admission_no`),
  KEY `idx_visitor_gate_contact` (`contact_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `visitor_gate_rate_limits` (
  `ip_hash` char(64) NOT NULL,
  `action_name` varchar(40) NOT NULL,
  `window_started_at` datetime NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`ip_hash`, `action_name`),
  KEY `idx_visitor_gate_rate_updated` (`updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
