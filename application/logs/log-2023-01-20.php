<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-01-20 02:52:43 --> Could not find the language line "your"
ERROR - 2023-01-20 02:52:43 --> Could not find the language line "your"
ERROR - 2023-01-20 02:52:43 --> Could not find the language line "your"
ERROR - 2023-01-20 02:52:43 --> Could not find the language line "your"
ERROR - 2023-01-20 09:50:37 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 09:50:37 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 09:50:40 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 09:50:40 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 09:50:56 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:50:56 --> Could not find the language line "back"
ERROR - 2023-01-20 09:51:23 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:51:23 --> Could not find the language line "back"
ERROR - 2023-01-20 04:21:32 --> Could not find the language line "your"
ERROR - 2023-01-20 04:21:32 --> Could not find the language line "your"
ERROR - 2023-01-20 04:21:32 --> Could not find the language line "your"
ERROR - 2023-01-20 04:21:32 --> Could not find the language line "your"
ERROR - 2023-01-20 09:53:30 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 09:53:33 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:53:33 --> Could not find the language line "back"
ERROR - 2023-01-20 04:23:44 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:44 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:44 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:44 --> Could not find the language line "your"
ERROR - 2023-01-20 09:53:50 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 09:53:52 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:53:52 --> Could not find the language line "back"
ERROR - 2023-01-20 04:23:57 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:57 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:57 --> Could not find the language line "your"
ERROR - 2023-01-20 04:23:57 --> Could not find the language line "your"
ERROR - 2023-01-20 09:54:50 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:54:50 --> Could not find the language line "back"
ERROR - 2023-01-20 09:55:05 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 09:55:07 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 09:55:07 --> Could not find the language line "back"
ERROR - 2023-01-20 04:26:55 --> Could not find the language line "your"
ERROR - 2023-01-20 04:26:55 --> Could not find the language line "your"
ERROR - 2023-01-20 04:26:55 --> Could not find the language line "your"
ERROR - 2023-01-20 04:26:55 --> Could not find the language line "your"
ERROR - 2023-01-20 10:00:08 --> Query error: MySQL server has gone away - Invalid query: SELECT `roles_permissions`.*, `permission_category`.`id` as `permission_category_id`, `permission_category`.`name` as `permission_category_name`, `permission_category`.`short_code` as `permission_category_code`
FROM `roles_permissions`
JOIN `permission_category` ON `permission_category`.`id`=`roles_permissions`.`perm_cat_id`
WHERE `roles_permissions`.`role_id` = '1'
ERROR - 2023-01-20 10:00:08 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Rolepermission_model.php 25
ERROR - 2023-01-20 04:30:08 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:08 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:08 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:10 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:10 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:10 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:10 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 04:30:10 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-20 04:30:10 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-20 10:01:10 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 10:01:10 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 10:01:13 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 10:01:13 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 10:01:37 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:01:37 --> Could not find the language line "back"
ERROR - 2023-01-20 10:01:49 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 10:01:51 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:01:51 --> Could not find the language line "back"
ERROR - 2023-01-20 10:11:15 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:11:15 --> Could not find the language line "back"
ERROR - 2023-01-20 10:32:05 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:32:05 --> Could not find the language line "back"
ERROR - 2023-01-20 10:32:07 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:32:07 --> Could not find the language line "back"
ERROR - 2023-01-20 05:02:11 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:11 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:11 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:11 --> Could not find the language line "your"
ERROR - 2023-01-20 10:32:32 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 10:32:34 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:32:34 --> Could not find the language line "back"
ERROR - 2023-01-20 05:02:39 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:39 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:39 --> Could not find the language line "your"
ERROR - 2023-01-20 05:02:39 --> Could not find the language line "your"
ERROR - 2023-01-20 10:44:18 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:44:18 --> Could not find the language line "back"
ERROR - 2023-01-20 10:49:14 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:49:14 --> Could not find the language line "back"
ERROR - 2023-01-20 10:52:00 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 10:52:00 --> Could not find the language line "back"
ERROR - 2023-01-20 11:14:50 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:14:50 --> Could not find the language line "back"
ERROR - 2023-01-20 11:14:52 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:14:52 --> Could not find the language line "back"
ERROR - 2023-01-20 11:16:35 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:16:35 --> Could not find the language line "back"
ERROR - 2023-01-20 11:29:04 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:29:04 --> Could not find the language line "back"
ERROR - 2023-01-20 05:59:05 --> Could not find the language line "your"
ERROR - 2023-01-20 05:59:05 --> Could not find the language line "your"
ERROR - 2023-01-20 05:59:05 --> Could not find the language line "your"
ERROR - 2023-01-20 05:59:05 --> Could not find the language line "your"
ERROR - 2023-01-20 11:39:07 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:39:07 --> Could not find the language line "back"
ERROR - 2023-01-20 06:09:08 --> Could not find the language line "your"
ERROR - 2023-01-20 06:09:08 --> Could not find the language line "your"
ERROR - 2023-01-20 06:09:08 --> Could not find the language line "your"
ERROR - 2023-01-20 06:09:08 --> Could not find the language line "your"
ERROR - 2023-01-20 11:42:36 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:42:36 --> Could not find the language line "back"
ERROR - 2023-01-20 06:12:37 --> Could not find the language line "your"
ERROR - 2023-01-20 06:12:37 --> Could not find the language line "your"
ERROR - 2023-01-20 06:12:37 --> Could not find the language line "your"
ERROR - 2023-01-20 06:12:37 --> Could not find the language line "your"
ERROR - 2023-01-20 11:46:39 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:46:39 --> Could not find the language line "back"
ERROR - 2023-01-20 06:16:40 --> Could not find the language line "your"
ERROR - 2023-01-20 06:16:40 --> Could not find the language line "your"
ERROR - 2023-01-20 06:16:40 --> Could not find the language line "your"
ERROR - 2023-01-20 06:16:40 --> Could not find the language line "your"
ERROR - 2023-01-20 11:52:55 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 11:52:55 --> Could not find the language line "back"
ERROR - 2023-01-20 06:22:56 --> Could not find the language line "your"
ERROR - 2023-01-20 06:22:56 --> Could not find the language line "your"
ERROR - 2023-01-20 06:22:56 --> Could not find the language line "your"
ERROR - 2023-01-20 06:22:56 --> Could not find the language line "your"
ERROR - 2023-01-20 12:01:29 --> Could not find the language line "student1"
ERROR - 2023-01-20 12:01:29 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-20 12:01:39 --> Could not find the language line "student1"
ERROR - 2023-01-20 12:01:39 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-20 12:01:39 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-20 12:01:46 --> Could not find the language line "student1"
ERROR - 2023-01-20 12:01:46 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-01-20 12:02:40 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 12:02:40 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 12:02:43 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 12:02:43 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 12:18:33 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:18:33 --> Could not find the language line "back"
ERROR - 2023-01-20 12:20:11 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 12:20:13 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:20:13 --> Could not find the language line "back"
ERROR - 2023-01-20 12:22:04 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:22:04 --> Could not find the language line "back"
ERROR - 2023-01-20 12:22:06 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:22:06 --> Could not find the language line "back"
ERROR - 2023-01-20 12:22:11 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 12:22:11 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 12:22:34 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 12:22:34 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 12:22:37 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 12:22:37 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 12:22:56 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:22:56 --> Could not find the language line "back"
ERROR - 2023-01-20 12:23:14 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 12:23:16 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 12:23:18 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:23:18 --> Could not find the language line "back"
ERROR - 2023-01-20 12:23:33 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 12:23:33 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 12:23:35 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 12:23:37 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 12:23:37 --> Could not find the language line "back"
ERROR - 2023-01-20 12:24:02 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:24:04 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:24:06 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:24:14 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:24:16 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:24:17 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:26:11 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:26:13 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:26:14 --> Could not find the language line "student_fees1"
ERROR - 2023-01-20 12:54:39 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 12:54:39 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 12:54:48 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 12:54:48 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 13:09:00 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 13:09:00 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 13:09:05 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 13:09:05 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 13:09:09 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 13:09:09 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 13:09:23 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 13:09:23 --> Could not find the language line "back"
ERROR - 2023-01-20 07:39:28 --> Could not find the language line "your"
ERROR - 2023-01-20 07:39:28 --> Could not find the language line "your"
ERROR - 2023-01-20 07:39:28 --> Could not find the language line "your"
ERROR - 2023-01-20 07:39:28 --> Could not find the language line "your"
ERROR - 2023-01-20 13:14:35 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 13:14:35 --> Could not find the language line "back"
ERROR - 2023-01-20 07:44:36 --> Could not find the language line "your"
ERROR - 2023-01-20 07:44:36 --> Could not find the language line "your"
ERROR - 2023-01-20 07:44:36 --> Could not find the language line "your"
ERROR - 2023-01-20 07:44:36 --> Could not find the language line "your"
ERROR - 2023-01-20 14:07:09 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:07:09 --> Could not find the language line "back"
ERROR - 2023-01-20 08:37:11 --> Could not find the language line "your"
ERROR - 2023-01-20 08:37:11 --> Could not find the language line "your"
ERROR - 2023-01-20 08:37:11 --> Could not find the language line "your"
ERROR - 2023-01-20 08:37:11 --> Could not find the language line "your"
ERROR - 2023-01-20 14:07:58 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:08:00 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:08:00 --> Could not find the language line "back"
ERROR - 2023-01-20 08:38:05 --> Could not find the language line "your"
ERROR - 2023-01-20 08:38:05 --> Could not find the language line "your"
ERROR - 2023-01-20 08:38:05 --> Could not find the language line "your"
ERROR - 2023-01-20 08:38:05 --> Could not find the language line "your"
ERROR - 2023-01-20 14:09:10 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:09:13 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:09:13 --> Could not find the language line "back"
ERROR - 2023-01-20 08:39:19 --> Could not find the language line "your"
ERROR - 2023-01-20 08:39:19 --> Could not find the language line "your"
ERROR - 2023-01-20 08:39:19 --> Could not find the language line "your"
ERROR - 2023-01-20 08:39:19 --> Could not find the language line "your"
ERROR - 2023-01-20 14:10:42 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:10:42 --> Could not find the language line "back"
ERROR - 2023-01-20 14:11:26 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:11:29 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:11:29 --> Could not find the language line "back"
ERROR - 2023-01-20 14:17:40 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:17:40 --> Could not find the language line "back"
ERROR - 2023-01-20 08:47:41 --> Could not find the language line "your"
ERROR - 2023-01-20 08:47:41 --> Could not find the language line "your"
ERROR - 2023-01-20 08:47:41 --> Could not find the language line "your"
ERROR - 2023-01-20 08:47:41 --> Could not find the language line "your"
ERROR - 2023-01-20 14:32:34 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:32:34 --> Could not find the language line "back"
ERROR - 2023-01-20 14:33:48 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:33:51 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:33:51 --> Could not find the language line "back"
ERROR - 2023-01-20 14:52:25 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 14:52:25 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 14:52:35 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 14:52:35 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 14:52:39 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 14:52:39 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 14:53:08 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:53:08 --> Could not find the language line "back"
ERROR - 2023-01-20 14:55:22 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:55:24 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:55:24 --> Could not find the language line "back"
ERROR - 2023-01-20 14:55:49 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 14:55:51 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:55:51 --> Could not find the language line "back"
ERROR - 2023-01-20 14:59:48 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 14:59:48 --> Could not find the language line "back"
ERROR - 2023-01-20 09:29:50 --> Could not find the language line "your"
ERROR - 2023-01-20 09:29:50 --> Could not find the language line "your"
ERROR - 2023-01-20 09:29:50 --> Could not find the language line "your"
ERROR - 2023-01-20 09:29:50 --> Could not find the language line "your"
ERROR - 2023-01-20 15:05:36 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:05:45 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 15:05:45 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 15:05:48 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-20 15:05:48 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-20 15:06:14 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:06:14 --> Could not find the language line "back"
ERROR - 2023-01-20 09:36:17 --> Could not find the language line "your"
ERROR - 2023-01-20 09:36:17 --> Could not find the language line "your"
ERROR - 2023-01-20 09:36:17 --> Could not find the language line "your"
ERROR - 2023-01-20 09:36:17 --> Could not find the language line "your"
ERROR - 2023-01-20 15:07:18 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:07:18 --> Could not find the language line "back"
ERROR - 2023-01-20 15:12:24 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:12:26 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:12:26 --> Could not find the language line "back"
ERROR - 2023-01-20 15:22:29 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:22:29 --> Could not find the language line "back"
ERROR - 2023-01-20 09:52:34 --> Could not find the language line "your"
ERROR - 2023-01-20 09:52:34 --> Could not find the language line "your"
ERROR - 2023-01-20 09:52:34 --> Could not find the language line "your"
ERROR - 2023-01-20 09:52:34 --> Could not find the language line "your"
ERROR - 2023-01-20 15:23:47 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:23:51 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:23:51 --> Could not find the language line "back"
ERROR - 2023-01-20 09:53:56 --> Could not find the language line "your"
ERROR - 2023-01-20 09:53:56 --> Could not find the language line "your"
ERROR - 2023-01-20 09:53:56 --> Could not find the language line "your"
ERROR - 2023-01-20 09:53:56 --> Could not find the language line "your"
ERROR - 2023-01-20 15:25:12 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-20 15:25:12 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-20 15:25:43 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:25:43 --> Could not find the language line "back"
ERROR - 2023-01-20 09:55:45 --> Could not find the language line "your"
ERROR - 2023-01-20 09:55:45 --> Could not find the language line "your"
ERROR - 2023-01-20 09:55:45 --> Could not find the language line "your"
ERROR - 2023-01-20 09:55:45 --> Could not find the language line "your"
ERROR - 2023-01-20 15:25:55 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:25:57 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:25:57 --> Could not find the language line "back"
ERROR - 2023-01-20 09:56:03 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:03 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:03 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:03 --> Could not find the language line "your"
ERROR - 2023-01-20 15:26:13 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:26:15 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:26:15 --> Could not find the language line "back"
ERROR - 2023-01-20 09:56:22 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:22 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:22 --> Could not find the language line "your"
ERROR - 2023-01-20 09:56:22 --> Could not find the language line "your"
ERROR - 2023-01-20 15:27:13 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:27:13 --> Could not find the language line "back"
ERROR - 2023-01-20 09:57:19 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:19 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:19 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:19 --> Could not find the language line "your"
ERROR - 2023-01-20 15:27:28 --> Could not find the language line "payment_mode"
ERROR - 2023-01-20 15:27:31 --> Could not find the language line "student_fee"
ERROR - 2023-01-20 15:27:31 --> Could not find the language line "back"
ERROR - 2023-01-20 09:57:40 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:40 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:40 --> Could not find the language line "your"
ERROR - 2023-01-20 09:57:40 --> Could not find the language line "your"
ERROR - 2023-01-20 15:31:11 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/collection_report.php 254
ERROR - 2023-01-20 10:54:02 --> Could not find the language line "your"
ERROR - 2023-01-20 10:54:02 --> Could not find the language line "your"
ERROR - 2023-01-20 10:54:02 --> Could not find the language line "your"
ERROR - 2023-01-20 10:54:02 --> Could not find the language line "your"
ERROR - 2023-01-20 12:47:58 --> Could not find the language line "your"
ERROR - 2023-01-20 12:47:58 --> Could not find the language line "your"
ERROR - 2023-01-20 12:47:58 --> Could not find the language line "your"
ERROR - 2023-01-20 12:47:58 --> Could not find the language line "your"
ERROR - 2023-01-20 14:06:56 --> Could not find the language line "your"
ERROR - 2023-01-20 14:06:56 --> Could not find the language line "your"
ERROR - 2023-01-20 14:06:56 --> Could not find the language line "your"
ERROR - 2023-01-20 14:06:56 --> Could not find the language line "your"
ERROR - 2023-01-20 20:20:58 --> Could not find the language line "your"
ERROR - 2023-01-20 20:20:58 --> Could not find the language line "your"
ERROR - 2023-01-20 20:20:58 --> Could not find the language line "your"
ERROR - 2023-01-20 20:20:58 --> Could not find the language line "your"
ERROR - 2023-01-20 20:24:28 --> Could not find the language line "your"
ERROR - 2023-01-20 20:24:28 --> Could not find the language line "your"
ERROR - 2023-01-20 20:24:28 --> Could not find the language line "your"
ERROR - 2023-01-20 20:24:28 --> Could not find the language line "your"
ERROR - 2023-01-20 23:44:22 --> Could not find the language line "your"
ERROR - 2023-01-20 23:44:22 --> Could not find the language line "your"
ERROR - 2023-01-20 23:44:22 --> Could not find the language line "your"
ERROR - 2023-01-20 23:44:22 --> Could not find the language line "your"
