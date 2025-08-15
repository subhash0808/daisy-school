<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-06-20 02:37:53 --> Could not find the language line "your"
ERROR - 2023-06-20 02:37:53 --> Could not find the language line "your"
ERROR - 2023-06-20 02:37:53 --> Could not find the language line "your"
ERROR - 2023-06-20 02:37:53 --> Could not find the language line "your"
ERROR - 2023-06-20 11:11:16 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-06-20 11:11:16 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-06-20 11:11:18 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-06-20 11:11:43 --> Could not find the language line "class1"
ERROR - 2023-06-20 11:11:53 --> Could not find the language line "class1"
ERROR - 2023-06-20 11:12:29 --> Could not find the language line "student1"
ERROR - 2023-06-20 11:12:29 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-20 11:12:38 --> Could not find the language line "student1"
ERROR - 2023-06-20 11:12:38 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-20 11:12:38 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-06-20 11:13:21 --> Could not find the language line "student1"
ERROR - 2023-06-20 11:13:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-20 11:13:21 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-06-20 11:13:48 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-06-20 11:13:48 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-06-20 11:13:51 --> Could not find the language line "student1"
ERROR - 2023-06-20 11:13:51 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-20 11:14:03 --> Could not find the language line "student1"
ERROR - 2023-06-20 11:14:03 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-20 11:14:10 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '1'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-06-20 11:14:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-06-20 11:14:14 --> Could not find the language line "class1"
ERROR - 2023-06-20 07:46:17 --> Could not find the language line "your"
ERROR - 2023-06-20 07:46:17 --> Could not find the language line "your"
ERROR - 2023-06-20 07:46:17 --> Could not find the language line "your"
ERROR - 2023-06-20 07:46:17 --> Could not find the language line "your"
