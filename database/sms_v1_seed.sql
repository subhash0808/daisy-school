-- SMS v1 (Standalone) Sample Data
-- Note: Password hashes are placeholders. In the app we will create users via a seed helper
-- or you can insert bcrypt hashes generated in PHP (password_hash).

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Roles
INSERT INTO sms_roles (code, name) VALUES
('admin', 'Admin'),
('teacher', 'Teacher'),
('student', 'Student')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Classes
INSERT INTO sms_classes (name, sort_order) VALUES
('1st', 1),
('2nd', 2),
('3rd', 3)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order);

-- Sections
INSERT INTO sms_sections (class_id, name)
SELECT c.id, s.section_name
FROM sms_classes c
JOIN (
  SELECT '1st' AS class_name, 'A' AS section_name
  UNION ALL SELECT '1st', 'B'
  UNION ALL SELECT '2nd', 'A'
  UNION ALL SELECT '3rd', 'A'
) s ON s.class_name = c.name
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Fee heads
INSERT INTO sms_fee_heads (name) VALUES
('Tuition'),
('Transport'),
('Exam')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Fee structures (for academic year 2025-2026)
INSERT INTO sms_fee_structures (class_id, academic_year, fee_head_id, amount, due_day)
SELECT c.id, '2025-2026', fh.id,
  CASE
    WHEN fh.name = 'Tuition' THEN CASE WHEN c.name='1st' THEN 1200 WHEN c.name='2nd' THEN 1500 ELSE 1800 END
    WHEN fh.name = 'Transport' THEN 400
    WHEN fh.name = 'Exam' THEN 300
  END AS amount,
  10 AS due_day
FROM sms_classes c
JOIN sms_fee_heads fh ON fh.name IN ('Tuition','Transport','Exam')
ON DUPLICATE KEY UPDATE amount = VALUES(amount), due_day = VALUES(due_day);

-- Students
INSERT INTO sms_students (admission_no, roll_no, first_name, last_name, gender, dob, guardian_name, guardian_phone, address)
VALUES
('ADM-0001', '01', 'Aarav', 'Sharma', 'Male', '2015-03-12', 'Raj Sharma', '9999999991', 'City Center'),
('ADM-0002', '02', 'Anaya', 'Verma', 'Female', '2015-07-05', 'Kiran Verma', '9999999992', 'Green Colony'),
('ADM-0003', '01', 'Ishaan', 'Patel', 'Male', '2014-11-22', 'Mehul Patel', '9999999993', 'Lake Road')
ON DUPLICATE KEY UPDATE
  first_name = VALUES(first_name),
  last_name = VALUES(last_name),
  guardian_phone = VALUES(guardian_phone);

-- Enrollments (set current)
INSERT INTO sms_enrollments (student_id, class_id, section_id, academic_year, is_current)
SELECT st.id, c.id, sec.id, '2025-2026', 1
FROM sms_students st
JOIN (
  SELECT 'ADM-0001' AS admission_no, '1st' AS class_name, 'A' AS section_name
  UNION ALL SELECT 'ADM-0002', '1st', 'B'
  UNION ALL SELECT 'ADM-0003', '2nd', 'A'
) map ON map.admission_no = st.admission_no
JOIN sms_classes c ON c.name = map.class_name
JOIN sms_sections sec ON sec.class_id = c.id AND sec.name = map.section_name
ON DUPLICATE KEY UPDATE class_id = VALUES(class_id), section_id = VALUES(section_id), is_current = VALUES(is_current);

