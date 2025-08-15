<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-05-09 09:02:21 --> Could not find the language line "school"
ERROR - 2022-05-09 09:03:58 --> Could not find the language line "id_card_title"
ERROR - 2022-05-09 09:13:02 --> Could not find the language line "id_card_title"
ERROR - 2022-05-09 09:13:48 --> Could not find the language line "id_card_title"
ERROR - 2022-05-09 09:14:10 --> Could not find the language line "id_card_title"
ERROR - 2022-05-09 09:15:02 --> Could not find the language line "id_card"
ERROR - 2022-05-09 09:15:09 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_' at line 1 - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`blood_group`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`cast`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`mother_name`, `students`.`updated_at`, `students`.`father_name`, `students`.`mother_name`, `students`.`rte`, `students`.`gender`, `users`.`id` as `user_tbl_id`, `users`.`username`, `users`.`password` as `user_tbl_password`, `users`.`is_active` as `user_tbl_active`, table_custom_1.field_value as TRANSFER CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_custom_3`.`field_value` as `OTHER MOBILE NO`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 2
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 4
LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 5
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
LEFT JOIN `users` ON `users`.`user_id` = `students`.`id`
WHERE `student_session`.`session_id` = '16'
AND `users`.`role` = 'student'
AND `students`.`id` IN(4846, 4836, 4832, 4831, 4828, 4861)
ORDER BY `students`.`id`
ERROR - 2022-05-09 09:15:09 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Student_model.php 1162
ERROR - 2022-05-09 09:15:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_' at line 1 - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`blood_group`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`cast`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`mother_name`, `students`.`updated_at`, `students`.`father_name`, `students`.`mother_name`, `students`.`rte`, `students`.`gender`, `users`.`id` as `user_tbl_id`, `users`.`username`, `users`.`password` as `user_tbl_password`, `users`.`is_active` as `user_tbl_active`, table_custom_1.field_value as TRANSFER CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_custom_3`.`field_value` as `OTHER MOBILE NO`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 2
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 4
LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 5
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
LEFT JOIN `users` ON `users`.`user_id` = `students`.`id`
WHERE `student_session`.`session_id` = '16'
AND `users`.`role` = 'student'
AND `students`.`id` IN(4846, 4836, 4832, 4831, 4828, 4861)
ORDER BY `students`.`id`
ERROR - 2022-05-09 09:15:18 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Student_model.php 1162
ERROR - 2022-05-09 09:15:46 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_' at line 1 - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`blood_group`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`cast`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`mother_name`, `students`.`updated_at`, `students`.`father_name`, `students`.`mother_name`, `students`.`rte`, `students`.`gender`, `users`.`id` as `user_tbl_id`, `users`.`username`, `users`.`password` as `user_tbl_password`, `users`.`is_active` as `user_tbl_active`, table_custom_1.field_value as TRANSFER CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_custom_3`.`field_value` as `OTHER MOBILE NO`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 2
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 4
LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 5
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
LEFT JOIN `users` ON `users`.`user_id` = `students`.`id`
WHERE `student_session`.`session_id` = '16'
AND `users`.`role` = 'student'
AND `students`.`id` IN(4846, 4836, 4832, 4831, 4828, 4861)
ORDER BY `students`.`id`
ERROR - 2022-05-09 09:15:46 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Student_model.php 1162
ERROR - 2022-05-09 09:16:00 --> Could not find the language line "id_card"
ERROR - 2022-05-09 09:16:11 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_' at line 1 - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`blood_group`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`cast`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`mother_name`, `students`.`updated_at`, `students`.`father_name`, `students`.`mother_name`, `students`.`rte`, `students`.`gender`, `users`.`id` as `user_tbl_id`, `users`.`username`, `users`.`password` as `user_tbl_password`, `users`.`is_active` as `user_tbl_active`, table_custom_1.field_value as TRANSFER CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_custom_3`.`field_value` as `OTHER MOBILE NO`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 2
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 4
LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 5
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
LEFT JOIN `users` ON `users`.`user_id` = `students`.`id`
WHERE `student_session`.`session_id` = '16'
AND `users`.`role` = 'student'
AND `students`.`id` IN(4156, 4012, 4020, 4015, 4016, 4011, 4022, 4008, 4010, 4019, 4014, 4009, 4021, 4013, 4017, 4018, 4847, 4845, 4841, 4840, 4837, 4833, 4830, 4827, 4826, 4862)
ORDER BY `students`.`id`
ERROR - 2022-05-09 09:16:11 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Student_model.php 1162
ERROR - 2022-05-09 09:16:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_' at line 1 - Invalid query: SELECT `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`blood_group`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, "") as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`cast`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`mother_name`, `students`.`updated_at`, `students`.`father_name`, `students`.`mother_name`, `students`.`rte`, `students`.`gender`, `users`.`id` as `user_tbl_id`, `users`.`username`, `users`.`password` as `user_tbl_password`, `users`.`is_active` as `user_tbl_active`, table_custom_1.field_value as TRANSFER CERTIFICATE (TC), `table_custom_2`.`field_value` as `WHATAPP MOBILE NO`, `table_custom_3`.`field_value` as `OTHER MOBILE NO`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 2
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 4
LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 5
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
LEFT JOIN `users` ON `users`.`user_id` = `students`.`id`
WHERE `student_session`.`session_id` = '16'
AND `users`.`role` = 'student'
AND `students`.`id` IN(4156, 4012, 4020, 4015, 4016, 4011, 4022, 4008, 4010, 4019, 4014, 4009, 4021, 4013, 4017, 4018, 4847, 4845, 4841, 4840, 4837, 4833, 4830, 4827, 4826, 4862)
ORDER BY `students`.`id`
ERROR - 2022-05-09 09:16:18 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Student_model.php 1162
ERROR - 2022-05-09 09:17:18 --> Could not find the language line "edit "
ERROR - 2022-05-09 09:17:24 --> Could not find the language line "edit "
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:19:08 --> Could not find the language line "your"
ERROR - 2022-05-09 06:25:15 --> Could not find the language line "your"
ERROR - 2022-05-09 06:25:15 --> Could not find the language line "your"
ERROR - 2022-05-09 06:25:15 --> Could not find the language line "your"
ERROR - 2022-05-09 06:25:15 --> Could not find the language line "your"
ERROR - 2022-05-09 11:59:07 --> Could not find the language line "student_id"
ERROR - 2022-05-09 11:59:43 --> Could not find the language line "student1"
ERROR - 2022-05-09 11:59:52 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:01:58 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:02:39 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:02:52 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:03:06 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:03:19 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:49:52 --> Could not find the language line "student1"
ERROR - 2022-05-09 12:50:02 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:03:11 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:03:45 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:10:39 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:11:43 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:11:59 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:12:20 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:12:37 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:12:52 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:13:14 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:13:32 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:13:48 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:14:53 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:15:07 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:15:22 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:15:38 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:15:53 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:16:08 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:18:28 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:18:35 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:41:45 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:41:50 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:42:06 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:42:35 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:42:44 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:11 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:11 --> Could not find the language line "detail"
ERROR - 2022-05-09 13:43:11 --> Could not find the language line "file"
ERROR - 2022-05-09 13:43:11 --> Could not find the language line "upload_documents1"
ERROR - 2022-05-09 13:43:17 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:25 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:30 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:56 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:43:56 --> Could not find the language line "detail"
ERROR - 2022-05-09 13:43:56 --> Could not find the language line "file"
ERROR - 2022-05-09 13:43:56 --> Could not find the language line "upload_documents1"
ERROR - 2022-05-09 13:43:59 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:44:08 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:50:18 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:50:54 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:51:33 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:52:54 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:54:09 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:54:52 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:55:43 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:57:56 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:59:15 --> Could not find the language line "student1"
ERROR - 2022-05-09 13:59:15 --> Could not find the language line "detail"
ERROR - 2022-05-09 13:59:15 --> Could not find the language line "file"
ERROR - 2022-05-09 13:59:15 --> Could not find the language line "upload_documents1"
ERROR - 2022-05-09 10:48:30 --> Could not find the language line "your"
ERROR - 2022-05-09 10:48:30 --> Could not find the language line "your"
ERROR - 2022-05-09 10:48:30 --> Could not find the language line "your"
ERROR - 2022-05-09 10:48:30 --> Could not find the language line "your"
ERROR - 2022-05-09 12:14:28 --> Could not find the language line "your"
ERROR - 2022-05-09 12:14:28 --> Could not find the language line "your"
ERROR - 2022-05-09 12:14:28 --> Could not find the language line "your"
ERROR - 2022-05-09 12:14:28 --> Could not find the language line "your"
ERROR - 2022-05-09 12:32:38 --> Could not find the language line "your"
ERROR - 2022-05-09 12:32:38 --> Could not find the language line "your"
ERROR - 2022-05-09 12:32:38 --> Could not find the language line "your"
ERROR - 2022-05-09 12:32:38 --> Could not find the language line "your"
ERROR - 2022-05-09 12:37:25 --> Could not find the language line "your"
ERROR - 2022-05-09 12:37:25 --> Could not find the language line "your"
ERROR - 2022-05-09 12:37:25 --> Could not find the language line "your"
ERROR - 2022-05-09 12:37:25 --> Could not find the language line "your"
ERROR - 2022-05-09 12:53:17 --> Could not find the language line "your"
ERROR - 2022-05-09 12:53:17 --> Could not find the language line "your"
ERROR - 2022-05-09 12:53:17 --> Could not find the language line "your"
ERROR - 2022-05-09 12:53:17 --> Could not find the language line "your"
ERROR - 2022-05-09 19:08:06 --> Could not find the language line "your"
ERROR - 2022-05-09 19:08:06 --> Could not find the language line "your"
ERROR - 2022-05-09 19:08:06 --> Could not find the language line "your"
ERROR - 2022-05-09 19:08:06 --> Could not find the language line "your"
ERROR - 2022-05-09 19:08:06 --> Could not find the language line ""
ERROR - 2022-05-09 20:11:37 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:37 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:37 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:37 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:38 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:38 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:38 --> Could not find the language line "your"
ERROR - 2022-05-09 20:11:38 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 20:54:28 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:15:57 --> Could not find the language line "your"
ERROR - 2022-05-09 22:34:06 --> Could not find the language line "your"
ERROR - 2022-05-09 22:34:06 --> Could not find the language line "your"
ERROR - 2022-05-09 22:34:06 --> Could not find the language line "your"
ERROR - 2022-05-09 22:34:06 --> Could not find the language line "your"
ERROR - 2022-05-09 22:34:06 --> Could not find the language line ""
ERROR - 2022-05-09 23:15:54 --> Could not find the language line "your"
ERROR - 2022-05-09 23:15:54 --> Could not find the language line "your"
ERROR - 2022-05-09 23:15:54 --> Could not find the language line "your"
ERROR - 2022-05-09 23:15:54 --> Could not find the language line "your"
ERROR - 2022-05-09 23:15:54 --> Could not find the language line ""
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
ERROR - 2022-05-09 23:32:03 --> Could not find the language line "your"
