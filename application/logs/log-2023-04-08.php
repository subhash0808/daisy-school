<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-04-08 02:19:51 --> Could not find the language line "your"
ERROR - 2023-04-08 02:19:51 --> Could not find the language line "your"
ERROR - 2023-04-08 02:19:51 --> Could not find the language line "your"
ERROR - 2023-04-08 02:19:51 --> Could not find the language line "your"
ERROR - 2023-04-08 04:33:39 --> Could not find the language line "your"
ERROR - 2023-04-08 04:33:39 --> Could not find the language line "your"
ERROR - 2023-04-08 04:33:39 --> Could not find the language line "your"
ERROR - 2023-04-08 04:33:39 --> Could not find the language line "your"
ERROR - 2023-04-08 12:57:19 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-08 12:57:19 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-08 12:57:23 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-08 12:57:26 --> Could not find the language line "student_fee1"
ERROR - 2023-04-08 12:57:56 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='16' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-08 12:57:56 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-08 07:33:18 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:18 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:18 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:18 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:59 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:59 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:59 --> Could not find the language line "your"
ERROR - 2023-04-08 07:33:59 --> Could not find the language line "your"
ERROR - 2023-04-08 13:04:18 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-08 13:04:18 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-08 13:04:22 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-08 13:06:58 --> Could not find the language line "export"
ERROR - 2023-04-08 13:06:58 --> Could not find the language line "sample"
ERROR - 2023-04-08 14:11:50 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-08 14:11:50 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-08 14:11:55 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-08 14:14:00 --> Could not find the language line "export"
ERROR - 2023-04-08 14:14:00 --> Could not find the language line "sample"
ERROR - 2023-04-08 14:47:52 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-08 14:47:52 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-08 14:47:54 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-08 14:48:44 --> Could not find the language line "export"
ERROR - 2023-04-08 14:48:44 --> Could not find the language line "sample"
ERROR - 2023-04-08 14:48:58 --> Could not find the language line "export"
ERROR - 2023-04-08 14:48:58 --> Could not find the language line "sample"
ERROR - 2023-04-08 15:15:32 --> Could not find the language line "export"
ERROR - 2023-04-08 15:15:32 --> Could not find the language line "sample"
ERROR - 2023-04-08 15:15:45 --> Could not find the language line "student_fee1"
ERROR - 2023-04-08 15:16:08 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='1' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-08 15:16:08 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-08 15:16:54 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-08 15:16:54 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-08 15:16:54 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-08 15:16:54 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-08 15:17:20 --> Could not find the language line "export"
ERROR - 2023-04-08 15:17:20 --> Could not find the language line "sample"
ERROR - 2023-04-08 15:17:31 --> Could not find the language line "export"
ERROR - 2023-04-08 15:17:31 --> Could not find the language line "sample"
ERROR - 2023-04-08 15:18:21 --> Could not find the language line "export"
ERROR - 2023-04-08 15:18:21 --> Could not find the language line "sample"
