<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-07-28 00:09:39 --> Could not find the language line "export"
ERROR - 2026-07-28 00:09:39 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:09:44 --> Could not find the language line "export"
ERROR - 2026-07-28 00:09:44 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:09:49 --> Could not find the language line "export"
ERROR - 2026-07-28 00:09:49 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:22:22 --> Could not find the language line "export"
ERROR - 2026-07-28 00:22:22 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:23:36 --> Could not find the language line "export"
ERROR - 2026-07-28 00:23:36 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:25:45 --> Could not find the language line "export"
ERROR - 2026-07-28 00:25:45 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:26:43 --> Could not find the language line "export"
ERROR - 2026-07-28 00:26:43 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:26:47 --> Could not find the language line "export"
ERROR - 2026-07-28 00:26:47 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:26:53 --> Could not find the language line "export"
ERROR - 2026-07-28 00:26:53 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:28:38 --> Could not find the language line "export"
ERROR - 2026-07-28 00:28:38 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:35:36 --> Could not find the language line "export"
ERROR - 2026-07-28 00:35:36 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:35:40 --> Could not find the language line "export"
ERROR - 2026-07-28 00:35:40 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:36:36 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:36:48 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:37:58 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:38:12 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'daisy.exam_group_class_batch_exam_students.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,student_session.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.Medium,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id in (SELECT id FROM `exam_group_class_batch_exams` WHERE exam_group_id = 20
) AND students.is_active='yes' AND student_session.class_id='23' and student_session.section_id='1' and student_session.session_id='21' group by student_id
ERROR - 2026-07-28 00:38:27 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:38:31 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:38:34 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:38:36 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:44:00 --> Could not find the language line "export"
ERROR - 2026-07-28 00:44:00 --> Could not find the language line "sample"
ERROR - 2026-07-28 00:44:17 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 00:44:33 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 01:17:33 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 01:17:48 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 22:28:51 --> Could not find the language line "export"
ERROR - 2026-07-28 22:28:51 --> Could not find the language line "sample"
ERROR - 2026-07-28 22:30:03 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 22:30:15 --> Could not find the language line "student_fee1"
ERROR - 2026-07-28 19:46:05 --> Severity: Compile Error --> Cannot redeclare Student::studentreport() C:\Subhash\xampp\htdocs\Daisy\application\controllers\Student.php 188
ERROR - 2026-07-28 23:28:40 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentCreate.php 142
ERROR - 2026-07-28 23:29:18 --> Query error: Column 'roll_no' in where clause is ambiguous - Invalid query: SELECT *
FROM `students`
JOIN `student_session` ON `students`.`id` = `student_session`.`student_id`
WHERE `class_id` = '1'
AND `roll_no` = '123'
ERROR - 2026-07-28 23:49:14 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentCreate.php 142
