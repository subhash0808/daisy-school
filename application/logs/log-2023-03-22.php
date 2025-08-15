<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-03-22 02:41:11 --> Could not find the language line "your"
ERROR - 2023-03-22 02:41:11 --> Could not find the language line "your"
ERROR - 2023-03-22 02:41:11 --> Could not find the language line "your"
ERROR - 2023-03-22 02:41:11 --> Could not find the language line "your"
ERROR - 2023-03-22 14:44:50 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-22 14:44:50 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-22 14:46:45 --> Could not find the language line "student_fee1"
ERROR - 2023-03-22 14:47:33 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='9' AND students.is_active='yes' AND student_session.class_id='1' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-03-22 14:47:33 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-03-22 14:47:49 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-22 14:47:49 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-22 14:47:51 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-22 14:48:07 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-22 14:48:07 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-22 14:48:08 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-22 14:48:57 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-22 14:48:57 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-22 14:48:58 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-22 14:50:27 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-22 14:50:27 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-22 14:50:29 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "academic"
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "auto"
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:50:55 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:53:32 --> Could not find the language line "fees_due_days"
ERROR - 2023-03-22 14:53:32 --> Could not find the language line "start_month"
ERROR - 2023-03-22 14:53:32 --> Could not find the language line "currency_place"
ERROR - 2023-03-22 14:53:32 --> Could not find the language line "theme"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "academic"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "auto"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:53:33 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "academic"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "auto"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:54:51 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "academic"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "auto"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:55:05 --> Could not find the language line "drag"
ERROR - 2023-03-22 14:55:40 --> Could not find the language line "student_fee1"
ERROR - 2023-03-22 14:55:53 --> Could not find the language line "student_fee1"
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2023-03-22 14:56:21 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2023-03-22 14:56:38 --> Could not find the language line "not_generated"
ERROR - 2023-03-22 14:56:38 --> Could not find the language line "detail"
ERROR - 2023-03-22 14:56:38 --> Severity: Warning --> Undefined array key "Present" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/staff/staffprofile.php 802
ERROR - 2023-03-22 14:56:38 --> Severity: error --> Exception: count(): Argument #1 ($value) must be of type Countable|array, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/staff/staffprofile.php 802
ERROR - 2023-03-22 14:57:16 --> Could not find the language line "not_generated"
ERROR - 2023-03-22 14:57:16 --> Could not find the language line "detail"
ERROR - 2023-03-22 14:57:16 --> Severity: Warning --> Undefined array key "Present" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/staff/staffprofile.php 802
ERROR - 2023-03-22 14:57:16 --> Severity: error --> Exception: count(): Argument #1 ($value) must be of type Countable|array, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/staff/staffprofile.php 802
