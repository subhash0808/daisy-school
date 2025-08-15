<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-05-22 01:55:58 --> Could not find the language line "student1"
ERROR - 2023-05-22 01:55:58 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 01:55:58 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 01:56:07 --> Could not find the language line "student1"
ERROR - 2023-05-22 01:56:07 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 01:56:07 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 02:06:02 --> Could not find the language line "student1"
ERROR - 2023-05-22 02:06:02 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 02:08:52 --> Could not find the language line "student1"
ERROR - 2023-05-22 02:08:52 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 02:08:52 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 02:08:59 --> Could not find the language line "student1"
ERROR - 2023-05-22 02:08:59 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 02:08:59 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 02:13:32 --> Could not find the language line "student1"
ERROR - 2023-05-22 02:13:32 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 02:48:01 --> Could not find the language line "student1"
ERROR - 2023-05-22 02:48:01 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 09:14:56 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-05-22 09:14:56 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-05-22 09:14:59 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-05-22 09:19:00 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '20'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 09:19:00 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 09:19:17 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '19'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 09:19:17 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 09:30:36 --> Could not find the language line "student1"
ERROR - 2023-05-22 09:30:36 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 09:30:49 --> Could not find the language line "student1"
ERROR - 2023-05-22 09:30:49 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 09:30:49 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-05-22 09:30:53 --> Could not find the language line "student1"
ERROR - 2023-05-22 09:30:53 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-05-22 09:31:39 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1197
ERROR - 2023-05-22 09:31:40 --> Could not find the language line "student1"
ERROR - 2023-05-22 09:31:40 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 09:31:56 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 09:32:15 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 09:32:33 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "HALFYEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "HALFYEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "YEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "YEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "PROJECT" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-05-22 09:32:45 --> Severity: Warning --> Undefined array key "PROJECT" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-05-22 11:16:11 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 11:17:00 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:17:12 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:17:12 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 11:17:51 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:17:51 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 11:17:58 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:17:58 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 11:17:58 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 11:19:22 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:19:22 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 11:19:40 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:19:40 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-05-22 11:19:59 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:19:59 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-05-22 11:19:59 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 151
ERROR - 2023-05-22 11:20:06 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:20:06 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-05-22 11:20:06 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 151
ERROR - 2023-05-22 11:20:56 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:20:56 --> Could not find the language line "detail"
ERROR - 2023-05-22 11:20:56 --> Could not find the language line "file"
ERROR - 2023-05-22 11:20:56 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 11:23:22 --> Could not find the language line "student1"
ERROR - 2023-05-22 11:23:22 --> Could not find the language line "detail"
ERROR - 2023-05-22 11:23:22 --> Could not find the language line "file"
ERROR - 2023-05-22 11:23:22 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:11:32 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '3'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 12:11:32 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 12:14:07 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '4'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 12:14:07 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 12:14:13 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:14:13 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:14:13 --> Could not find the language line "file"
ERROR - 2023-05-22 12:14:13 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:15:03 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:15:03 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:15:40 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:15:40 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:15:54 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:15:54 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:15:54 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-05-22 12:16:14 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:16:14 --> Could not find the language line ""
ERROR - 2023-05-22 12:16:14 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:16:14 --> Could not find the language line "file"
ERROR - 2023-05-22 12:16:14 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:16:48 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:16:48 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:16:48 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-05-22 12:17:05 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '20'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 12:17:05 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 12:17:08 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:08 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:17:19 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '20'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 12:17:19 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 12:17:23 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:23 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:17:23 --> Could not find the language line "file"
ERROR - 2023-05-22 12:17:23 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:17:33 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:33 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-05-22 12:17:35 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:35 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 12:17:35 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 12:17:35 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:35 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:17:36 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:36 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:36 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:17:36 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:44 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:17:44 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:17:57 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
FROM `students`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '16'
AND `students`.`is_active` = 'yes'
AND `student_session`.`class_id` = '20'
AND `student_session`.`section_id` = '1'
ORDER BY `students`.`admission_no` ASC
ERROR - 2023-05-22 12:17:57 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Student_model.php 312
ERROR - 2023-05-22 12:17:59 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:06 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 12:18:13 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:13 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:18:23 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:23 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 12:18:23 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-05-22 12:18:32 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:32 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:18:32 --> Could not find the language line "file"
ERROR - 2023-05-22 12:18:32 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:18:47 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:47 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:18:47 --> Could not find the language line "file"
ERROR - 2023-05-22 12:18:47 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:18:56 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:18:56 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 12:18:56 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 12:19:21 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:19:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 12:19:21 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 12:19:29 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:19:29 --> Could not find the language line "detail"
ERROR - 2023-05-22 12:19:29 --> Could not find the language line "file"
ERROR - 2023-05-22 12:19:29 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 12:19:43 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:19:43 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 12:19:43 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 12:19:51 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:19:51 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 12:19:51 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Undefined array key 0 /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1473
ERROR - 2023-05-22 12:19:56 --> Could not find the language line "student1"
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 283
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 292
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 300
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 308
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 316
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 324
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 332
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 340
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 348
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 356
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 366
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 375
ERROR - 2023-05-22 12:19:56 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 385
ERROR - 2023-05-22 20:57:55 --> Could not find the language line "student_fee1"
ERROR - 2023-05-22 20:58:34 --> Could not find the language line "student1"
ERROR - 2023-05-22 20:58:34 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-05-22 20:59:55 --> Could not find the language line "student1"
ERROR - 2023-05-22 20:59:55 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-05-22 21:00:26 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1197
ERROR - 2023-05-22 21:00:27 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:00:27 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-05-22 21:00:45 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:00:45 --> Could not find the language line "detail"
ERROR - 2023-05-22 21:00:45 --> Could not find the language line "file"
ERROR - 2023-05-22 21:00:45 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 21:01:01 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:01:01 --> Could not find the language line "detail"
ERROR - 2023-05-22 21:01:01 --> Could not find the language line "file"
ERROR - 2023-05-22 21:01:01 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 21:01:05 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:01:05 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:01:05 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 21:01:09 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:01:09 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:01:09 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:01:09 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:01:09 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:01:24 --> Severity: error --> Exception: Cannot access offset of type string on string /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/downloadtc.php 84
ERROR - 2023-05-22 21:01:29 --> Severity: error --> Exception: Cannot access offset of type string on string /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/downloadtc.php 84
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Undefined array key 0 /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1473
ERROR - 2023-05-22 21:01:33 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 283
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 292
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 300
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 308
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 316
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 324
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 332
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 340
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 348
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 356
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 366
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 375
ERROR - 2023-05-22 21:01:33 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 385
ERROR - 2023-05-22 21:02:23 --> Severity: Warning --> Undefined array key 0 /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1473
ERROR - 2023-05-22 21:02:23 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1545
ERROR - 2023-05-22 21:02:23 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:02:23 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentDesableEdit.php 64
ERROR - 2023-05-22 21:02:31 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:02:31 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:02:31 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 21:02:34 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:02:34 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:02:34 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:02:34 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:02:34 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:03:54 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:03:54 --> Could not find the language line "detail"
ERROR - 2023-05-22 21:03:54 --> Could not find the language line "file"
ERROR - 2023-05-22 21:03:54 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 21:04:12 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:04:12 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:04:12 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 94
ERROR - 2023-05-22 21:04:15 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:04:15 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/disablestudents.php 38
ERROR - 2023-05-22 21:04:15 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:04:15 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:04:15 --> Could not find the language line "Download Tc"
ERROR - 2023-05-22 21:04:19 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:04:19 --> Could not find the language line "detail"
ERROR - 2023-05-22 21:04:19 --> Could not find the language line "file"
ERROR - 2023-05-22 21:04:19 --> Could not find the language line "upload_documents1"
ERROR - 2023-05-22 21:04:32 --> Could not find the language line "student1"
ERROR - 2023-05-22 21:04:32 --> Could not find the language line "detail"
ERROR - 2023-05-22 21:04:32 --> Could not find the language line "file"
ERROR - 2023-05-22 21:04:32 --> Could not find the language line "upload_documents1"
