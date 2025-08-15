<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-04-12 01:43:46 --> Could not find the language line "your"
ERROR - 2023-04-12 01:43:46 --> Could not find the language line "your"
ERROR - 2023-04-12 01:43:46 --> Could not find the language line "your"
ERROR - 2023-04-12 01:43:46 --> Could not find the language line "your"
ERROR - 2023-04-12 01:46:43 --> Could not find the language line "your"
ERROR - 2023-04-12 01:46:43 --> Could not find the language line "your"
ERROR - 2023-04-12 01:46:43 --> Could not find the language line "your"
ERROR - 2023-04-12 01:46:43 --> Could not find the language line "your"
ERROR - 2023-04-12 02:27:03 --> Could not find the language line "your"
ERROR - 2023-04-12 02:27:03 --> Could not find the language line "your"
ERROR - 2023-04-12 02:27:03 --> Could not find the language line "your"
ERROR - 2023-04-12 02:27:03 --> Could not find the language line "your"
ERROR - 2023-04-12 13:23:26 --> Could not find the language line "export"
ERROR - 2023-04-12 13:23:26 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:30:41 --> Could not find the language line "export"
ERROR - 2023-04-12 13:30:41 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:35:10 --> Could not find the language line "export"
ERROR - 2023-04-12 13:35:10 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:40:36 --> Could not find the language line "export"
ERROR - 2023-04-12 13:40:36 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:41:57 --> Could not find the language line "export"
ERROR - 2023-04-12 13:41:57 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:45:58 --> Could not find the language line "export"
ERROR - 2023-04-12 13:45:58 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:49:07 --> Could not find the language line "export"
ERROR - 2023-04-12 13:49:07 --> Could not find the language line "sample"
ERROR - 2023-04-12 13:52:53 --> Could not find the language line "student_fee1"
ERROR - 2023-04-12 13:53:14 --> Could not find the language line "student_fee1"
ERROR - 2023-04-12 13:53:18 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='35' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-12 13:53:18 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-12 13:53:32 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='35' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-12 13:53:32 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-12 13:53:40 --> Could not find the language line "student_fee1"
ERROR - 2023-04-12 13:57:23 --> Could not find the language line "export"
ERROR - 2023-04-12 13:57:23 --> Could not find the language line "sample"
ERROR - 2023-04-12 08:27:48 --> Could not find the language line "your"
ERROR - 2023-04-12 08:27:48 --> Could not find the language line "your"
ERROR - 2023-04-12 08:27:48 --> Could not find the language line "your"
ERROR - 2023-04-12 08:27:48 --> Could not find the language line "your"
ERROR - 2023-04-12 14:00:00 --> Could not find the language line "export"
ERROR - 2023-04-12 14:00:00 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:02:07 --> Could not find the language line "export"
ERROR - 2023-04-12 14:02:07 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:05:24 --> Could not find the language line "export"
ERROR - 2023-04-12 14:05:24 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:06:43 --> Could not find the language line "export"
ERROR - 2023-04-12 14:06:43 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:09:12 --> Could not find the language line "export"
ERROR - 2023-04-12 14:09:12 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:11:08 --> Could not find the language line "export"
ERROR - 2023-04-12 14:11:08 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:13:37 --> Could not find the language line "export"
ERROR - 2023-04-12 14:13:37 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:15:11 --> Could not find the language line "export"
ERROR - 2023-04-12 14:15:11 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:18:21 --> Could not find the language line "export"
ERROR - 2023-04-12 14:18:21 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:23:48 --> Could not find the language line "export"
ERROR - 2023-04-12 14:23:48 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:25:50 --> Could not find the language line "export"
ERROR - 2023-04-12 14:25:50 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:32:45 --> Could not find the language line "export"
ERROR - 2023-04-12 14:32:45 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:33:38 --> Could not find the language line "export"
ERROR - 2023-04-12 14:33:38 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:40:16 --> Could not find the language line "export"
ERROR - 2023-04-12 14:40:16 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:45:57 --> Could not find the language line "export"
ERROR - 2023-04-12 14:45:57 --> Could not find the language line "sample"
ERROR - 2023-04-12 14:50:57 --> Could not find the language line "export"
ERROR - 2023-04-12 14:50:57 --> Could not find the language line "sample"
ERROR - 2023-04-12 15:06:45 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-12 15:06:45 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-12 15:06:45 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-12 15:06:45 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-12 15:07:41 --> Could not find the language line "export"
ERROR - 2023-04-12 15:07:41 --> Could not find the language line "sample"
ERROR - 2023-04-12 15:11:15 --> Could not find the language line "export"
ERROR - 2023-04-12 15:11:15 --> Could not find the language line "sample"
ERROR - 2023-04-12 15:13:49 --> Could not find the language line "export"
ERROR - 2023-04-12 15:13:49 --> Could not find the language line "sample"
ERROR - 2023-04-12 15:19:03 --> Could not find the language line "export"
ERROR - 2023-04-12 15:19:03 --> Could not find the language line "sample"
ERROR - 2023-04-12 10:57:10 --> Could not find the language line "your"
ERROR - 2023-04-12 10:57:10 --> Could not find the language line "your"
ERROR - 2023-04-12 10:57:10 --> Could not find the language line "your"
ERROR - 2023-04-12 10:57:10 --> Could not find the language line "your"
