-- Complete ExamModule workflow for Daisy (additive and rerunnable).
-- Existing ERP masters and exam transaction tables remain authoritative.

CREATE TABLE IF NOT EXISTS exam_cce_components (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL,
    display_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_component_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_groups (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_group (session_id, name),
    KEY idx_exam_cce_group_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_group_classes (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    group_id INT NOT NULL,
    class_id INT NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_group_class (session_id, class_id),
    KEY idx_exam_cce_group_classes_group (group_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_weightages (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    group_id INT NOT NULL,
    component_id INT NOT NULL,
    weightage DECIMAL(7,2) NOT NULL DEFAULT 0.00,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_weightage (session_id, group_id, component_id),
    KEY idx_exam_cce_weightage_scope (session_id, group_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_exam_maps (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_id INT NOT NULL,
    component_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_exam_map (session_id, exam_id),
    KEY idx_exam_cce_exam_map_component (session_id, component_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_component_results (
    id BIGINT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_group_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT NOT NULL,
    student_session_id INT NOT NULL,
    subject_id INT NOT NULL,
    component_id INT NOT NULL,
    raw_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    raw_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    weighted_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    weighted_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    is_absent TINYINT(1) NOT NULL DEFAULT 0,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_component_result (session_id, exam_group_id, class_id, section_id, student_session_id, subject_id, component_id),
    KEY idx_exam_cce_component_student (student_session_id, subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_subject_results (
    id BIGINT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_group_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT NOT NULL,
    student_session_id INT NOT NULL,
    subject_id INT NOT NULL,
    theory_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    theory_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    practical_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    practical_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    final_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    final_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    result_category VARCHAR(20) NOT NULL DEFAULT 'core',
    is_absent TINYINT(1) NOT NULL DEFAULT 0,
    is_failed TINYINT(1) NOT NULL DEFAULT 0,
    fail_reason VARCHAR(100) NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_subject_result (session_id, exam_group_id, class_id, section_id, student_session_id, subject_id),
    KEY idx_exam_cce_subject_scope (session_id, exam_group_id, class_id, section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_cce_student_results (
    id BIGINT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    exam_group_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT NOT NULL,
    student_session_id INT NOT NULL,
    core_obtained DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    core_maximum DECIMAL(12,4) NOT NULL DEFAULT 0.0000,
    percentage DECIMAL(8,4) NOT NULL DEFAULT 0.0000,
    result_status VARCHAR(20) NOT NULL,
    division_name VARCHAR(20) NULL,
    grade_name VARCHAR(10) NULL,
    supplementary_subjects TEXT NULL,
    promoted_to VARCHAR(50) NULL,
    source_hash CHAR(64) NOT NULL,
    generated_by INT NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_cce_student_result (session_id, exam_group_id, class_id, section_id, student_session_id),
    KEY idx_exam_cce_student_scope (session_id, exam_group_id, class_id, section_id),
    KEY idx_exam_cce_student_status (result_status, percentage)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS exam_school_report_headers (
    id INT NOT NULL AUTO_INCREMENT,
    session_id INT NOT NULL,
    school_code VARCHAR(100) NULL,
    dise_code VARCHAR(100) NULL,
    school_name VARCHAR(255) NOT NULL,
    school_level VARCHAR(100) NULL,
    school_address TEXT NULL,
    district_name VARCHAR(100) NULL,
    block_name VARCHAR(100) NULL,
    assembly_name VARCHAR(100) NULL,
    jan_shiksha_kendra VARCHAR(150) NULL,
    village_ward VARCHAR(150) NULL,
    phone VARCHAR(50) NULL,
    email VARCHAR(150) NULL,
    logo_path VARCHAR(255) NULL,
    session_label VARCHAR(60) NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exam_school_report_header (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO exam_cce_components (name, code, display_order)
SELECT 'Monthly / Periodic', 'periodic', 10
WHERE NOT EXISTS (SELECT 1 FROM exam_cce_components WHERE code = 'periodic');
INSERT INTO exam_cce_components (name, code, display_order)
SELECT 'Half Yearly', 'half_yearly', 20
WHERE NOT EXISTS (SELECT 1 FROM exam_cce_components WHERE code = 'half_yearly');
INSERT INTO exam_cce_components (name, code, display_order)
SELECT 'Annual / Yearly', 'annual', 30
WHERE NOT EXISTS (SELECT 1 FROM exam_cce_components WHERE code = 'annual');
INSERT INTO exam_cce_components (name, code, display_order)
SELECT 'Project', 'project', 40
WHERE NOT EXISTS (SELECT 1 FROM exam_cce_components WHERE code = 'project');

INSERT INTO permission_category (perm_group_id, name, short_code, enable_view, enable_add, enable_edit, enable_delete)
SELECT pg.id, p.name, p.short_code, p.enable_view, p.enable_add, p.enable_edit, p.enable_delete
FROM permission_group pg
JOIN (
    SELECT 'CCE Setup' name, 'exam_cce_setup' short_code, 1 enable_view, 1 enable_add, 1 enable_edit, 1 enable_delete
    UNION ALL SELECT 'Student Grade Entry', 'exam_grade_entry', 1, 1, 1, 0
    UNION ALL SELECT 'Generate Result', 'exam_result_generate', 1, 1, 1, 0
    UNION ALL SELECT 'Patrak', 'exam_patrak', 1, 0, 0, 0
    UNION ALL SELECT 'Class Result Summary', 'exam_result_summary', 1, 0, 0, 0
    UNION ALL SELECT 'School Report Header', 'exam_report_header', 1, 1, 1, 0
) p
WHERE pg.short_code = 'examination'
  AND NOT EXISTS (SELECT 1 FROM permission_category pc WHERE pc.short_code = p.short_code);

INSERT INTO roles_permissions (role_id, perm_cat_id, can_view, can_add, can_edit, can_delete)
SELECT r.id, pc.id, 1, pc.enable_add, pc.enable_edit, pc.enable_delete
FROM roles r
JOIN permission_category pc ON pc.short_code IN (
    'exam_cce_setup', 'exam_grade_entry', 'exam_result_generate',
    'exam_patrak', 'exam_result_summary', 'exam_report_header'
)
WHERE r.is_superadmin = 1
  AND NOT EXISTS (
      SELECT 1 FROM roles_permissions rp
      WHERE rp.role_id = r.id AND rp.perm_cat_id = pc.id
  );
