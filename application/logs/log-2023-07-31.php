<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-07-31 17:22:50 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 17:22:50 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 17:22:55 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 17:23:33 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:24:00 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:24:00 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 17:24:10 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '17'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-07-31 17:24:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Student_model.php 312
ERROR - 2023-07-31 17:24:17 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:24:27 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:24:27 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 17:24:45 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '17'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '1'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-07-31 17:24:45 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Student_model.php 312
ERROR - 2023-07-31 17:24:52 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:24:58 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:25:03 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 17:25:14 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:25:36 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:25:40 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 17:25:43 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:26:25 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '17'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '1'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-07-31 17:26:25 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Student_model.php 312
ERROR - 2023-07-31 17:28:29 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:28:34 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 17:28:58 --> Could not find the language line "not_generated"
ERROR - 2023-07-31 17:29:08 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentCreate.php 142
ERROR - 2023-07-31 17:29:09 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 17:29:09 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 17:29:10 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 17:29:36 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 17:29:36 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 17:29:37 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 17:39:22 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:39:26 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 17:39:29 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 17:39:29 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 17:39:30 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 17:39:32 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:39:32 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 17:39:42 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '17'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '3'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-07-31 17:39:42 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Student_model.php 312
ERROR - 2023-07-31 17:39:44 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 17:39:44 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 17:39:46 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 17:45:00 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-07-31 17:45:00 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-07-31 17:45:31 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:45:31 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 17:46:22 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:46:22 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 17:46:22 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 151
ERROR - 2023-07-31 17:47:04 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:47:14 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 17:47:18 --> Could not find the language line "student1"
ERROR - 2023-07-31 17:47:18 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearch.php 45
ERROR - 2023-07-31 18:04:03 --> Could not find the language line "student1"
ERROR - 2023-07-31 18:06:44 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionall() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1708
ERROR - 2023-07-31 23:25:37 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 23:25:37 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 23:25:48 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 23:25:57 --> Could not find the language line "student1"
ERROR - 2023-07-31 23:25:57 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-07-31 23:26:03 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionFeesNotAssigne() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1775
ERROR - 2023-07-31 23:26:06 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionFeesNotAssigne() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1775
ERROR - 2023-07-31 23:52:40 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 23:52:40 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 23:52:50 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 23:53:24 --> Could not find the language line "student1"
ERROR - 2023-07-31 23:53:24 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-07-31 23:53:32 --> Severity: error --> Exception: Call to undefined method Student_model::searchByClassSectionFeesNotAssigne() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 1775
ERROR - 2023-07-31 23:56:43 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-07-31 23:56:43 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-07-31 23:56:45 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-07-31 23:58:53 --> Could not find the language line "student1"
ERROR - 2023-07-31 23:58:53 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-07-31 23:58:53 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/public_html/ppschool/application/views/student/studentSearchFeesNotAssigne.php 151
