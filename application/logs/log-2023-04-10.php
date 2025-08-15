<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-04-10 09:36:09 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 09:36:09 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-10 09:36:09 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 09:36:09 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-10 09:42:21 --> Could not find the language line "student_fee1"
ERROR - 2023-04-10 09:42:46 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='7' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-10 09:42:46 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2023-04-10 09:44:11 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2023-04-10 09:44:26 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `student_session`.`roll_no`, `student_session`.`total_lecture`, `student_session`.`total_attendant_lecture`, `student_session`.`attendance_percentage`, `student_session`.`work_education`, `student_session`.`art_education`, `student_session`.`health_physical_education`, `student_session`.`discipline`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no` as `old_roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '7'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`firstname`
ERROR - 2023-04-10 09:44:26 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 1524
ERROR - 2023-04-10 09:44:38 --> Could not find the language line "student_fee1"
ERROR - 2023-04-10 09:45:08 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='1' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-10 09:45:08 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-10 09:46:07 --> Could not find the language line "export"
ERROR - 2023-04-10 09:46:07 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:47:03 --> Could not find the language line "export"
ERROR - 2023-04-10 09:47:03 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:47:48 --> Could not find the language line "export"
ERROR - 2023-04-10 09:47:48 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:50:39 --> Could not find the language line "export"
ERROR - 2023-04-10 09:50:39 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:53:01 --> Could not find the language line "export"
ERROR - 2023-04-10 09:53:01 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:54:30 --> Could not find the language line "export"
ERROR - 2023-04-10 09:54:30 --> Could not find the language line "sample"
ERROR - 2023-04-10 09:59:42 --> Could not find the language line "export"
ERROR - 2023-04-10 09:59:42 --> Could not find the language line "sample"
ERROR - 2023-04-10 04:53:13 --> Could not find the language line "your"
ERROR - 2023-04-10 04:53:13 --> Could not find the language line "your"
ERROR - 2023-04-10 04:53:13 --> Could not find the language line "your"
ERROR - 2023-04-10 04:53:13 --> Could not find the language line "your"
ERROR - 2023-04-10 12:35:01 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-10 12:35:01 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-10 12:35:03 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-10 12:35:45 --> Could not find the language line "student_fee1"
ERROR - 2023-04-10 12:36:09 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='8' AND students.is_active='yes' AND student_session.class_id='3' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-04-10 12:36:09 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-04-10 12:53:28 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 12:53:28 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-10 12:53:28 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 12:53:28 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-10 12:54:07 --> Could not find the language line "export"
ERROR - 2023-04-10 12:54:07 --> Could not find the language line "sample"
ERROR - 2023-04-10 12:57:07 --> Could not find the language line "export"
ERROR - 2023-04-10 12:57:07 --> Could not find the language line "sample"
ERROR - 2023-04-10 12:59:34 --> Could not find the language line "export"
ERROR - 2023-04-10 12:59:34 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:00:57 --> Could not find the language line "export"
ERROR - 2023-04-10 13:00:57 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:03:27 --> Could not find the language line "export"
ERROR - 2023-04-10 13:03:27 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:05:07 --> Could not find the language line "export"
ERROR - 2023-04-10 13:05:07 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:06:27 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 13:06:27 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-10 13:06:27 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-10 13:06:27 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-10 13:06:50 --> Could not find the language line "export"
ERROR - 2023-04-10 13:06:50 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:09:56 --> Could not find the language line "export"
ERROR - 2023-04-10 13:09:56 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:15:27 --> Could not find the language line "export"
ERROR - 2023-04-10 13:15:27 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:21:58 --> Could not find the language line "export"
ERROR - 2023-04-10 13:21:58 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:27:17 --> Could not find the language line "export"
ERROR - 2023-04-10 13:27:17 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:30:50 --> Could not find the language line "export"
ERROR - 2023-04-10 13:30:50 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:35:15 --> Could not find the language line "export"
ERROR - 2023-04-10 13:35:15 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:41:00 --> Could not find the language line "export"
ERROR - 2023-04-10 13:41:00 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:49:30 --> Could not find the language line "export"
ERROR - 2023-04-10 13:49:30 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:52:41 --> Could not find the language line "export"
ERROR - 2023-04-10 13:52:41 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:55:52 --> Could not find the language line "export"
ERROR - 2023-04-10 13:55:52 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:58:02 --> Could not find the language line "export"
ERROR - 2023-04-10 13:58:02 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:58:37 --> Could not find the language line "export"
ERROR - 2023-04-10 13:58:37 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:59:19 --> Could not find the language line "export"
ERROR - 2023-04-10 13:59:19 --> Could not find the language line "sample"
ERROR - 2023-04-10 13:59:33 --> Could not find the language line "export"
ERROR - 2023-04-10 13:59:33 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:01:16 --> Could not find the language line "export"
ERROR - 2023-04-10 14:01:16 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:03:21 --> Could not find the language line "export"
ERROR - 2023-04-10 14:03:21 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:05:49 --> Could not find the language line "export"
ERROR - 2023-04-10 14:05:49 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:07:44 --> Could not find the language line "export"
ERROR - 2023-04-10 14:07:44 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:08:14 --> Could not find the language line "export"
ERROR - 2023-04-10 14:08:14 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:08:42 --> Could not find the language line "export"
ERROR - 2023-04-10 14:08:42 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:08:57 --> Could not find the language line "export"
ERROR - 2023-04-10 14:08:57 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:09:33 --> Could not find the language line "export"
ERROR - 2023-04-10 14:09:33 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:09:52 --> Could not find the language line "export"
ERROR - 2023-04-10 14:09:52 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:10:15 --> Could not find the language line "export"
ERROR - 2023-04-10 14:10:15 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:10:48 --> Could not find the language line "export"
ERROR - 2023-04-10 14:10:48 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:18:39 --> Could not find the language line "export"
ERROR - 2023-04-10 14:18:39 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:22:53 --> Could not find the language line "export"
ERROR - 2023-04-10 14:22:53 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:27:29 --> Could not find the language line "export"
ERROR - 2023-04-10 14:27:29 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:27:48 --> Could not find the language line "export"
ERROR - 2023-04-10 14:27:48 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:30:02 --> Could not find the language line "export"
ERROR - 2023-04-10 14:30:02 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:31:32 --> Could not find the language line "export"
ERROR - 2023-04-10 14:31:32 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:32:39 --> Could not find the language line "export"
ERROR - 2023-04-10 14:32:39 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:33:50 --> Could not find the language line "export"
ERROR - 2023-04-10 14:33:50 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:35:10 --> Could not find the language line "export"
ERROR - 2023-04-10 14:35:10 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:38:16 --> Could not find the language line "export"
ERROR - 2023-04-10 14:38:16 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:47:14 --> Could not find the language line "export"
ERROR - 2023-04-10 14:47:14 --> Could not find the language line "sample"
ERROR - 2023-04-10 14:49:41 --> Could not find the language line "export"
ERROR - 2023-04-10 14:49:41 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:03:11 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-10 15:03:11 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-10 15:03:13 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-10 15:04:05 --> Could not find the language line "export"
ERROR - 2023-04-10 15:04:05 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:05:40 --> Could not find the language line "export"
ERROR - 2023-04-10 15:05:40 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:05:50 --> Could not find the language line "export"
ERROR - 2023-04-10 15:05:50 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:06:13 --> Could not find the language line "export"
ERROR - 2023-04-10 15:06:13 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:08:56 --> Could not find the language line "export"
ERROR - 2023-04-10 15:08:56 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:10:58 --> Could not find the language line "export"
ERROR - 2023-04-10 15:10:58 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:13:03 --> Could not find the language line "export"
ERROR - 2023-04-10 15:13:03 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:13:13 --> Could not find the language line "export"
ERROR - 2023-04-10 15:13:13 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:13:23 --> Could not find the language line "export"
ERROR - 2023-04-10 15:13:23 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:13:44 --> Could not find the language line "export"
ERROR - 2023-04-10 15:13:44 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:13:54 --> Could not find the language line "export"
ERROR - 2023-04-10 15:13:54 --> Could not find the language line "sample"
ERROR - 2023-04-10 15:14:06 --> Could not find the language line "export"
ERROR - 2023-04-10 15:14:06 --> Could not find the language line "sample"
