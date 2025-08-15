<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-08-01 00:00:27 --> Could not find the language line "student_fees1"
ERROR - 2023-08-01 00:00:27 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stdtransfer/stdtransfer.php 33
ERROR - 2023-08-01 00:00:27 --> Could not find the language line "array_search(needle, haystack)"
ERROR - 2023-08-01 00:00:37 --> Query error: Unknown column 'students.tc_status' in 'field list' - Invalid query: SELECT `students`.`tc_status`, `students`.`tc_sno`, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`app_key`, `students`.`parent_app_key`, `students`.`rte`, `students`.`gender`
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
ERROR - 2023-08-01 00:00:37 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Student_model.php 312
ERROR - 2023-08-01 00:03:51 --> Could not find the language line "student_fees1"
ERROR - 2023-08-01 00:03:51 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stdtransfer/stdtransfer.php 33
ERROR - 2023-08-01 00:03:51 --> Could not find the language line "array_search(needle, haystack)"
