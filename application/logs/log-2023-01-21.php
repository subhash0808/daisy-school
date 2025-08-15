<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-01-21 02:13:58 --> Could not find the language line "your"
ERROR - 2023-01-21 02:13:58 --> Could not find the language line "your"
ERROR - 2023-01-21 02:13:58 --> Could not find the language line "your"
ERROR - 2023-01-21 02:13:58 --> Could not find the language line "your"
ERROR - 2023-01-21 09:50:09 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 09:50:09 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 09:50:12 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 09:50:12 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 09:54:06 --> Query error: MySQL server has gone away - Invalid query: SELECT `roles_permissions`.*, `permission_category`.`id` as `permission_category_id`, `permission_category`.`name` as `permission_category_name`, `permission_category`.`short_code` as `permission_category_code`
FROM `roles_permissions`
JOIN `permission_category` ON `permission_category`.`id`=`roles_permissions`.`perm_cat_id`
WHERE `roles_permissions`.`role_id` = '1'
ERROR - 2023-01-21 09:54:06 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Rolepermission_model.php 25
ERROR - 2023-01-21 04:24:06 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-21 04:24:06 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-21 04:24:08 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2023-01-21 04:24:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/ebenezerssschool.com/application/models/Setting_model.php 45
ERROR - 2023-01-21 09:54:11 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 09:54:11 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 09:54:15 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 09:54:15 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 09:54:50 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 09:54:50 --> Could not find the language line "back"
ERROR - 2023-01-21 10:00:09 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 10:00:11 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 10:00:11 --> Could not find the language line "back"
ERROR - 2023-01-21 10:00:38 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 10:00:40 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 10:00:40 --> Could not find the language line "back"
ERROR - 2023-01-21 10:10:29 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 10:10:29 --> Could not find the language line "back"
ERROR - 2023-01-21 10:17:58 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 10:17:58 --> Could not find the language line "back"
ERROR - 2023-01-21 04:49:13 --> Could not find the language line "your"
ERROR - 2023-01-21 04:49:13 --> Could not find the language line "your"
ERROR - 2023-01-21 04:49:13 --> Could not find the language line "your"
ERROR - 2023-01-21 04:49:13 --> Could not find the language line "your"
ERROR - 2023-01-21 12:06:14 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 12:06:14 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 12:06:17 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 12:06:17 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 12:14:35 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 12:14:35 --> Could not find the language line "back"
ERROR - 2023-01-21 12:14:54 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 12:15:01 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 12:15:01 --> Could not find the language line "back"
ERROR - 2023-01-21 12:16:49 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 12:16:49 --> Could not find the language line "back"
ERROR - 2023-01-21 12:22:07 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 12:22:12 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 12:22:47 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 12:22:50 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 12:22:50 --> Could not find the language line "back"
ERROR - 2023-01-21 13:24:45 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:24:45 --> Could not find the language line "back"
ERROR - 2023-01-21 07:54:49 --> Could not find the language line "your"
ERROR - 2023-01-21 07:54:49 --> Could not find the language line "your"
ERROR - 2023-01-21 07:54:49 --> Could not find the language line "your"
ERROR - 2023-01-21 07:54:49 --> Could not find the language line "your"
ERROR - 2023-01-21 13:25:28 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:25:30 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:25:30 --> Could not find the language line "back"
ERROR - 2023-01-21 07:55:38 --> Could not find the language line "your"
ERROR - 2023-01-21 07:55:38 --> Could not find the language line "your"
ERROR - 2023-01-21 07:55:38 --> Could not find the language line "your"
ERROR - 2023-01-21 07:55:38 --> Could not find the language line "your"
ERROR - 2023-01-21 13:25:58 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:26:00 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:26:00 --> Could not find the language line "back"
ERROR - 2023-01-21 07:56:05 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:05 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:05 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:05 --> Could not find the language line "your"
ERROR - 2023-01-21 13:26:25 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:26:25 --> Could not find the language line "back"
ERROR - 2023-01-21 07:56:25 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:25 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:25 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:25 --> Could not find the language line "your"
ERROR - 2023-01-21 13:26:52 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:26:52 --> Could not find the language line "back"
ERROR - 2023-01-21 07:56:53 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:53 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:53 --> Could not find the language line "your"
ERROR - 2023-01-21 07:56:53 --> Could not find the language line "your"
ERROR - 2023-01-21 13:27:08 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:27:11 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:27:11 --> Could not find the language line "back"
ERROR - 2023-01-21 07:57:16 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:16 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:16 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:16 --> Could not find the language line "your"
ERROR - 2023-01-21 13:27:29 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:27:32 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:27:32 --> Could not find the language line "back"
ERROR - 2023-01-21 07:57:37 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:37 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:37 --> Could not find the language line "your"
ERROR - 2023-01-21 07:57:37 --> Could not find the language line "your"
ERROR - 2023-01-21 13:28:58 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:28:58 --> Could not find the language line "back"
ERROR - 2023-01-21 13:29:13 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:29:15 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:29:15 --> Could not find the language line "back"
ERROR - 2023-01-21 13:30:38 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:30:38 --> Could not find the language line "back"
ERROR - 2023-01-21 13:31:59 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:32:02 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:32:02 --> Could not find the language line "back"
ERROR - 2023-01-21 13:32:19 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:32:21 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:32:21 --> Could not find the language line "back"
ERROR - 2023-01-21 13:38:55 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:38:55 --> Could not find the language line "back"
ERROR - 2023-01-21 08:08:56 --> Could not find the language line "your"
ERROR - 2023-01-21 08:08:56 --> Could not find the language line "your"
ERROR - 2023-01-21 08:08:56 --> Could not find the language line "your"
ERROR - 2023-01-21 08:08:56 --> Could not find the language line "your"
ERROR - 2023-01-21 13:41:57 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:41:59 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:41:59 --> Could not find the language line "back"
ERROR - 2023-01-21 08:12:05 --> Could not find the language line "your"
ERROR - 2023-01-21 08:12:05 --> Could not find the language line "your"
ERROR - 2023-01-21 08:12:05 --> Could not find the language line "your"
ERROR - 2023-01-21 08:12:05 --> Could not find the language line "your"
ERROR - 2023-01-21 13:44:25 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:44:25 --> Could not find the language line "back"
ERROR - 2023-01-21 08:14:26 --> Could not find the language line "your"
ERROR - 2023-01-21 08:14:26 --> Could not find the language line "your"
ERROR - 2023-01-21 08:14:26 --> Could not find the language line "your"
ERROR - 2023-01-21 08:14:26 --> Could not find the language line "your"
ERROR - 2023-01-21 13:45:23 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:45:25 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:45:25 --> Could not find the language line "back"
ERROR - 2023-01-21 08:15:31 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:31 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:31 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:31 --> Could not find the language line "your"
ERROR - 2023-01-21 13:45:51 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 13:45:53 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 13:45:53 --> Could not find the language line "back"
ERROR - 2023-01-21 08:15:58 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:58 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:58 --> Could not find the language line "your"
ERROR - 2023-01-21 08:15:58 --> Could not find the language line "your"
ERROR - 2023-01-21 14:04:12 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:04:12 --> Could not find the language line "back"
ERROR - 2023-01-21 14:04:14 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:04:14 --> Could not find the language line "back"
ERROR - 2023-01-21 14:07:48 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 14:07:48 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 14:08:45 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 14:08:45 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 14:08:48 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 14:08:48 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 14:09:57 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:09:57 --> Could not find the language line "back"
ERROR - 2023-01-21 14:10:30 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 14:10:30 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 14:10:49 --> Could not find the language line "student1"
ERROR - 2023-01-21 14:10:49 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 14:10:59 --> Could not find the language line "student1"
ERROR - 2023-01-21 14:10:59 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 14:10:59 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 14:16:15 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:16:17 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:16:17 --> Could not find the language line "back"
ERROR - 2023-01-21 14:17:15 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:17:17 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:17:17 --> Could not find the language line "back"
ERROR - 2023-01-21 14:17:48 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:17:51 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:17:51 --> Could not find the language line "back"
ERROR - 2023-01-21 14:19:11 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:19:11 --> Could not find the language line "back"
ERROR - 2023-01-21 08:49:17 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:17 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:17 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:17 --> Could not find the language line "your"
ERROR - 2023-01-21 14:19:36 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:19:38 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:19:38 --> Could not find the language line "back"
ERROR - 2023-01-21 08:49:43 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:43 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:43 --> Could not find the language line "your"
ERROR - 2023-01-21 08:49:43 --> Could not find the language line "your"
ERROR - 2023-01-21 14:20:38 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:25:39 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:25:39 --> Could not find the language line "back"
ERROR - 2023-01-21 14:25:44 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:26:02 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 14:26:02 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 14:26:06 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 14:26:06 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 14:26:24 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:26:24 --> Could not find the language line "back"
ERROR - 2023-01-21 08:56:30 --> Could not find the language line "your"
ERROR - 2023-01-21 08:56:30 --> Could not find the language line "your"
ERROR - 2023-01-21 08:56:30 --> Could not find the language line "your"
ERROR - 2023-01-21 08:56:30 --> Could not find the language line "your"
ERROR - 2023-01-21 14:27:57 --> Could not find the language line "student1"
ERROR - 2023-01-21 14:27:57 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 14:27:57 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 14:29:40 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:29:40 --> Could not find the language line "back"
ERROR - 2023-01-21 08:59:40 --> Could not find the language line "your"
ERROR - 2023-01-21 08:59:40 --> Could not find the language line "your"
ERROR - 2023-01-21 08:59:40 --> Could not find the language line "your"
ERROR - 2023-01-21 08:59:40 --> Could not find the language line "your"
ERROR - 2023-01-21 14:30:29 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:30:31 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:30:31 --> Could not find the language line "back"
ERROR - 2023-01-21 09:00:37 --> Could not find the language line "your"
ERROR - 2023-01-21 09:00:37 --> Could not find the language line "your"
ERROR - 2023-01-21 09:00:37 --> Could not find the language line "your"
ERROR - 2023-01-21 09:00:37 --> Could not find the language line "your"
ERROR - 2023-01-21 14:31:01 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:31:04 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:31:04 --> Could not find the language line "back"
ERROR - 2023-01-21 09:01:08 --> Could not find the language line "your"
ERROR - 2023-01-21 09:01:08 --> Could not find the language line "your"
ERROR - 2023-01-21 09:01:08 --> Could not find the language line "your"
ERROR - 2023-01-21 09:01:08 --> Could not find the language line "your"
ERROR - 2023-01-21 14:31:54 --> Could not find the language line "student1"
ERROR - 2023-01-21 14:31:54 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 14:31:54 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 14:32:05 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:32:05 --> Could not find the language line "back"
ERROR - 2023-01-21 09:02:10 --> Could not find the language line "your"
ERROR - 2023-01-21 09:02:10 --> Could not find the language line "your"
ERROR - 2023-01-21 09:02:10 --> Could not find the language line "your"
ERROR - 2023-01-21 09:02:10 --> Could not find the language line "your"
ERROR - 2023-01-21 14:32:33 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:36:18 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:36:18 --> Could not find the language line "back"
ERROR - 2023-01-21 09:06:23 --> Could not find the language line "your"
ERROR - 2023-01-21 09:06:23 --> Could not find the language line "your"
ERROR - 2023-01-21 09:06:23 --> Could not find the language line "your"
ERROR - 2023-01-21 09:06:23 --> Could not find the language line "your"
ERROR - 2023-01-21 14:46:20 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/collection_report.php 254
ERROR - 2023-01-21 14:56:13 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:56:13 --> Could not find the language line "back"
ERROR - 2023-01-21 09:26:16 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:16 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:16 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:16 --> Could not find the language line "your"
ERROR - 2023-01-21 14:56:29 --> Could not find the language line "payment_mode"
ERROR - 2023-01-21 14:56:31 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:56:31 --> Could not find the language line "back"
ERROR - 2023-01-21 09:26:36 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:36 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:36 --> Could not find the language line "your"
ERROR - 2023-01-21 09:26:36 --> Could not find the language line "your"
ERROR - 2023-01-21 14:57:46 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 14:57:46 --> Could not find the language line "back"
ERROR - 2023-01-21 09:27:52 --> Could not find the language line "your"
ERROR - 2023-01-21 09:27:52 --> Could not find the language line "your"
ERROR - 2023-01-21 09:27:52 --> Could not find the language line "your"
ERROR - 2023-01-21 09:27:52 --> Could not find the language line "your"
ERROR - 2023-01-21 14:58:08 --> Could not find the language line "student1"
ERROR - 2023-01-21 14:58:08 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 14:58:08 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 15:01:16 --> Could not find the language line "student_fee"
ERROR - 2023-01-21 15:01:16 --> Could not find the language line "back"
ERROR - 2023-01-21 15:02:12 --> Could not find the language line "student1"
ERROR - 2023-01-21 15:02:12 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 15:02:12 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 15:05:11 --> Could not find the language line "student1"
ERROR - 2023-01-21 15:05:11 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-01-21 15:05:11 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-01-21 15:17:56 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/collection_report.php 254
ERROR - 2023-01-21 15:32:53 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/collection_report.php 254
ERROR - 2023-01-21 15:35:41 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 15:35:41 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 15:35:44 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 15:39:14 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 15:39:14 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 15:39:17 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 15:39:17 --> Severity: Warning --> Undefined variable $eventdata /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 284
ERROR - 2023-01-21 15:39:40 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:39:40 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:39:57 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:39:57 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:39:57 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 15:41:27 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:41:27 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:41:27 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 15:42:05 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:42:05 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:42:05 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 15:44:00 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:44:00 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:44:16 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 15:44:16 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 15:44:16 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 15:52:11 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-01-21 15:52:11 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-01-21 15:52:15 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/ebenezerssschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-01-21 16:02:52 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/studentSearchFee.php 78
ERROR - 2023-01-21 16:03:32 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:03:32 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:04:00 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:04:00 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:04:00 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:11:12 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/studentfee/collection_report.php 254
ERROR - 2023-01-21 16:11:57 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:11:57 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:12:15 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:12:15 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:12:15 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:12:29 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:12:29 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:15:25 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:15:25 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:15:25 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:33:48 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:33:48 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:33:48 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:34:17 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:34:17 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:34:17 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:34:42 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:34:42 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:34:42 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:35:12 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:35:12 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:35:12 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:35:37 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:35:37 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:35:37 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:36:01 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:36:01 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:36:01 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:36:21 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:36:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:36:21 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:36:42 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:36:42 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:36:42 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:37:06 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:37:06 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:37:06 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:37:27 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:37:27 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:37:27 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:37:56 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:37:56 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:37:56 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:38:20 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:38:20 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:38:20 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:38:43 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:38:43 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:38:43 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 16:39:05 --> Could not find the language line "filter_by_name1"
ERROR - 2023-01-21 16:39:05 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 117
ERROR - 2023-01-21 16:39:05 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/ebenezerssschool.com/application/views/admin/transaction/studentAcademicReport.php 234
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:26 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:31 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:31 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:31 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:31 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:38 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:38 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:38 --> Could not find the language line "your"
ERROR - 2023-01-21 11:17:38 --> Could not find the language line "your"
