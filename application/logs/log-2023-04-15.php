<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-04-15 02:46:54 --> Could not find the language line "your"
ERROR - 2023-04-15 02:46:54 --> Could not find the language line "your"
ERROR - 2023-04-15 02:46:54 --> Could not find the language line "your"
ERROR - 2023-04-15 02:46:54 --> Could not find the language line "your"
ERROR - 2023-04-15 09:01:58 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 09:01:58 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 09:02:02 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 09:03:38 --> Could not find the language line "student_fee1"
ERROR - 2023-04-15 09:04:03 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='21' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-15 09:04:03 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-15 09:04:10 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 09:04:10 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 09:04:12 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 09:05:36 --> Could not find the language line "student_fee1"
ERROR - 2023-04-15 09:05:48 --> Could not find the language line "student_fee1"
ERROR - 2023-04-15 09:06:04 --> Could not find the language line "student_fee1"
ERROR - 2023-04-15 09:07:03 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-15 09:07:03 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-15 09:07:03 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-15 09:07:03 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-15 09:07:49 --> Could not find the language line "export"
ERROR - 2023-04-15 09:07:49 --> Could not find the language line "sample"
ERROR - 2023-04-15 09:10:06 --> Could not find the language line "export"
ERROR - 2023-04-15 09:10:06 --> Could not find the language line "sample"
ERROR - 2023-04-15 09:17:31 --> Could not find the language line "export"
ERROR - 2023-04-15 09:17:31 --> Could not find the language line "sample"
ERROR - 2023-04-15 09:18:02 --> Could not find the language line "export"
ERROR - 2023-04-15 09:18:02 --> Could not find the language line "sample"
ERROR - 2023-04-15 12:54:17 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 12:54:17 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 12:54:20 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 12:55:27 --> Could not find the language line "export"
ERROR - 2023-04-15 12:55:27 --> Could not find the language line "sample"
ERROR - 2023-04-15 12:59:26 --> Could not find the language line "export"
ERROR - 2023-04-15 12:59:26 --> Could not find the language line "sample"
ERROR - 2023-04-15 07:31:38 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:38 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:38 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:38 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:41 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:41 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:41 --> Could not find the language line "your"
ERROR - 2023-04-15 07:31:41 --> Could not find the language line "your"
ERROR - 2023-04-15 13:01:48 --> Could not find the language line "export"
ERROR - 2023-04-15 13:01:48 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:02:05 --> Could not find the language line "export"
ERROR - 2023-04-15 13:02:05 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:05:12 --> Could not find the language line "export"
ERROR - 2023-04-15 13:05:12 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:09:49 --> Could not find the language line "export"
ERROR - 2023-04-15 13:09:49 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:10:45 --> Could not find the language line "export"
ERROR - 2023-04-15 13:10:45 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:22:00 --> Could not find the language line "export"
ERROR - 2023-04-15 13:22:00 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:22:18 --> Could not find the language line "export"
ERROR - 2023-04-15 13:22:18 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:27:03 --> Could not find the language line "export"
ERROR - 2023-04-15 13:27:03 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:45:46 --> Could not find the language line "export"
ERROR - 2023-04-15 13:45:46 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:50:17 --> Could not find the language line "export"
ERROR - 2023-04-15 13:50:17 --> Could not find the language line "sample"
ERROR - 2023-04-15 13:58:42 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 13:58:42 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 13:58:53 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 14:00:10 --> Could not find the language line "export"
ERROR - 2023-04-15 14:00:10 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:00:41 --> Could not find the language line "export"
ERROR - 2023-04-15 14:00:41 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:01:18 --> Could not find the language line "export"
ERROR - 2023-04-15 14:01:18 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:01:48 --> Could not find the language line "export"
ERROR - 2023-04-15 14:01:48 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:08:03 --> Could not find the language line "export"
ERROR - 2023-04-15 14:08:03 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:15:19 --> Could not find the language line "export"
ERROR - 2023-04-15 14:15:19 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:22:03 --> Could not find the language line "export"
ERROR - 2023-04-15 14:22:03 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:22:23 --> Could not find the language line "export"
ERROR - 2023-04-15 14:22:23 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:22:50 --> Could not find the language line "export"
ERROR - 2023-04-15 14:22:50 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:23:11 --> Could not find the language line "export"
ERROR - 2023-04-15 14:23:11 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:23:58 --> Could not find the language line "export"
ERROR - 2023-04-15 14:23:58 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:24:53 --> Could not find the language line "export"
ERROR - 2023-04-15 14:24:53 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:28:49 --> Could not find the language line "export"
ERROR - 2023-04-15 14:28:49 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:29:24 --> Could not find the language line "export"
ERROR - 2023-04-15 14:29:24 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:30:06 --> Could not find the language line "export"
ERROR - 2023-04-15 14:30:06 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:34:43 --> Could not find the language line "export"
ERROR - 2023-04-15 14:34:43 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:35:27 --> Could not find the language line "export"
ERROR - 2023-04-15 14:35:27 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:35:48 --> Could not find the language line "export"
ERROR - 2023-04-15 14:35:48 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:41:48 --> Could not find the language line "export"
ERROR - 2023-04-15 14:41:48 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:44:29 --> Could not find the language line "export"
ERROR - 2023-04-15 14:44:29 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:46:28 --> Could not find the language line "export"
ERROR - 2023-04-15 14:46:28 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:48:52 --> Could not find the language line "export"
ERROR - 2023-04-15 14:48:52 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:49:09 --> Could not find the language line "export"
ERROR - 2023-04-15 14:49:09 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:51:48 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 14:51:48 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 14:51:52 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 14:52:07 --> Could not find the language line "export"
ERROR - 2023-04-15 14:52:07 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:52:49 --> Could not find the language line "export"
ERROR - 2023-04-15 14:52:49 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:54:10 --> Could not find the language line "export"
ERROR - 2023-04-15 14:54:10 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:54:45 --> Could not find the language line "export"
ERROR - 2023-04-15 14:54:45 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:55:08 --> Could not find the language line "export"
ERROR - 2023-04-15 14:55:08 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:55:22 --> Could not find the language line "export"
ERROR - 2023-04-15 14:55:22 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:55:40 --> Could not find the language line "export"
ERROR - 2023-04-15 14:55:40 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:55:58 --> Could not find the language line "export"
ERROR - 2023-04-15 14:55:58 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:56:15 --> Could not find the language line "export"
ERROR - 2023-04-15 14:56:15 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:56:30 --> Could not find the language line "export"
ERROR - 2023-04-15 14:56:30 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:56:56 --> Could not find the language line "export"
ERROR - 2023-04-15 14:56:56 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:57:34 --> Could not find the language line "export"
ERROR - 2023-04-15 14:57:34 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:57:45 --> Could not find the language line "export"
ERROR - 2023-04-15 14:57:45 --> Could not find the language line "sample"
ERROR - 2023-04-15 14:58:34 --> Could not find the language line "export"
ERROR - 2023-04-15 14:58:34 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:02:03 --> Could not find the language line "export"
ERROR - 2023-04-15 15:02:03 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:03:43 --> Could not find the language line "export"
ERROR - 2023-04-15 15:03:43 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:05:47 --> Could not find the language line "export"
ERROR - 2023-04-15 15:05:47 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:07:26 --> Could not find the language line "export"
ERROR - 2023-04-15 15:07:26 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:11:52 --> Could not find the language line "export"
ERROR - 2023-04-15 15:11:52 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:17:22 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 15:17:22 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 15:17:29 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 15:20:21 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-15 15:20:21 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-15 15:20:24 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-15 15:29:33 --> Could not find the language line "export"
ERROR - 2023-04-15 15:29:33 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:34:56 --> Could not find the language line "export"
ERROR - 2023-04-15 15:34:56 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:37:05 --> Could not find the language line "export"
ERROR - 2023-04-15 15:37:05 --> Could not find the language line "sample"
ERROR - 2023-04-15 15:54:14 --> Could not find the language line "export"
ERROR - 2023-04-15 15:54:14 --> Could not find the language line "sample"
ERROR - 2023-04-15 16:06:07 --> Could not find the language line "export"
ERROR - 2023-04-15 16:06:07 --> Could not find the language line "sample"
