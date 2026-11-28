-- Session-wise report template assignments for the Exam Workspace.
-- Additive and rerunnable. One database represents one school, so no school_id is required.

CREATE TABLE IF NOT EXISTS exam_report_template_assignments (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    cce_group_id INT NOT NULL,
    patrak_template_key VARCHAR(50) NOT NULL DEFAULT 'middle',
    marksheet_template_key VARCHAR(50) NOT NULL DEFAULT 'school_classic',
    accent_color VARCHAR(20) NULL,
    settings_json TEXT NULL,
    template_version INT NOT NULL DEFAULT 1,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_report_template_assignment (session_id, cce_group_id),
    KEY idx_exam_report_template_group (cce_group_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
