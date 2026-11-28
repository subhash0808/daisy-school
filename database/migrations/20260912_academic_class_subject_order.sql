-- One class-section subject order shared by every exam and report.
-- Additive and rerunnable; current exam subject order seeds the initial master.

CREATE TABLE IF NOT EXISTS academic_class_subject_orders (
    id INT NOT NULL AUTO_INCREMENT,
    class_section_id INT NOT NULL,
    subject_id INT NOT NULL,
    display_order INT NOT NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_academic_class_subject (class_section_id, subject_id),
    KEY idx_academic_class_subject_order (class_section_id, display_order, subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TEMPORARY TABLE IF EXISTS tmp_class_subject_candidates;
CREATE TEMPORARY TABLE tmp_class_subject_candidates (
    class_section_id INT NOT NULL,
    subject_id INT NOT NULL,
    preferred_order INT NOT NULL,
    PRIMARY KEY (class_section_id, subject_id)
) ENGINE=MEMORY;

INSERT INTO tmp_class_subject_candidates (class_section_id, subject_id, preferred_order)
SELECT cs.id, es.subject_id,
       MIN(CASE WHEN es.subject_order > 0 THEN es.subject_order ELSE 2147483647 END)
FROM exam_group_class_batch_exam_subjects es
INNER JOIN class_sections cs ON cs.class_id = es.class_id AND cs.section_id = es.section_id
WHERE es.class_id > 0 AND es.section_id > 0
GROUP BY cs.id, es.subject_id;

SET @class_section_scope = 0;
SET @class_subject_order = 0;
INSERT INTO academic_class_subject_orders (class_section_id, subject_id, display_order)
SELECT ranked.class_section_id, ranked.subject_id, ranked.display_order
FROM (
    SELECT ordered.class_section_id, ordered.subject_id,
           @class_subject_order := IF(@class_section_scope = ordered.class_section_id, @class_subject_order + 1, 1) AS display_order,
           @class_section_scope := ordered.class_section_id AS scope_marker
    FROM (
        SELECT class_section_id, subject_id, preferred_order
        FROM tmp_class_subject_candidates
        ORDER BY class_section_id, preferred_order, subject_id
    ) ordered
) ranked
ON DUPLICATE KEY UPDATE display_order = academic_class_subject_orders.display_order;

UPDATE exam_group_class_batch_exam_subjects es
INNER JOIN class_sections cs ON cs.class_id = es.class_id AND cs.section_id = es.section_id
INNER JOIN academic_class_subject_orders acso
    ON acso.class_section_id = cs.id AND acso.subject_id = es.subject_id
SET es.subject_order = acso.display_order;

DROP TEMPORARY TABLE IF EXISTS tmp_class_subject_candidates;
