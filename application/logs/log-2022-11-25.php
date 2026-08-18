<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-11-25 09:14:12 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 09:14:12 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 09:14:14 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 09:40:34 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 09:40:34 --> Could not find the language line "back"
ERROR - 2022-11-25 04:10:35 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:35 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:35 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:35 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:36 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:36 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:36 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:36 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:38 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:38 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:38 --> Could not find the language line "your"
ERROR - 2022-11-25 04:10:38 --> Could not find the language line "your"
ERROR - 2022-11-25 09:50:18 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 09:50:18 --> Could not find the language line "back"
ERROR - 2022-11-25 04:20:19 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:19 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:19 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:19 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:20 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:20 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:20 --> Could not find the language line "your"
ERROR - 2022-11-25 04:20:20 --> Could not find the language line "your"
ERROR - 2022-11-25 09:52:33 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 09:52:33 --> Could not find the language line "back"
ERROR - 2022-11-25 04:22:34 --> Could not find the language line "your"
ERROR - 2022-11-25 04:22:34 --> Could not find the language line "your"
ERROR - 2022-11-25 04:22:34 --> Could not find the language line "your"
ERROR - 2022-11-25 04:22:34 --> Could not find the language line "your"
ERROR - 2022-11-25 04:23:09 --> Could not find the language line "your"
ERROR - 2022-11-25 04:23:09 --> Could not find the language line "your"
ERROR - 2022-11-25 04:23:09 --> Could not find the language line "your"
ERROR - 2022-11-25 04:23:09 --> Could not find the language line "your"
ERROR - 2022-11-25 04:28:51 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:28:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:28:51 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:28:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:28:51 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:28:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:28:51 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:28:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 04:34:58 --> Query error: MySQL server has gone away - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2022-11-25 04:34:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/models/Setting_model.php 45
ERROR - 2022-11-25 10:16:26 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:16:26 --> Could not find the language line "detail"
ERROR - 2022-11-25 10:16:26 --> Could not find the language line "file"
ERROR - 2022-11-25 10:16:26 --> Could not find the language line "upload_documents1"
ERROR - 2022-11-25 10:16:56 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 10:16:56 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 10:16:58 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 10:17:05 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:17:05 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:17:05 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 94
ERROR - 2022-11-25 10:17:11 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/Student.php 1707
ERROR - 2022-11-25 10:17:11 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/Student.php 1707
ERROR - 2022-11-25 10:17:11 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:17:11 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:17:26 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:17:26 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:17:31 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:17:31 --> Could not find the language line "detail"
ERROR - 2022-11-25 10:17:31 --> Could not find the language line "file"
ERROR - 2022-11-25 10:17:31 --> Could not find the language line "upload_documents1"
ERROR - 2022-11-25 10:21:13 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:21:13 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:21:13 --> Severity: Warning --> Undefined variable $title /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 94
ERROR - 2022-11-25 10:21:18 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:21:18 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:21:28 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:21:28 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/disablestudents.php 38
ERROR - 2022-11-25 10:45:26 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 10:45:26 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 10:45:28 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 10:45:34 --> Could not find the language line "student1"
ERROR - 2022-11-25 10:45:34 --> Could not find the language line "detail"
ERROR - 2022-11-25 10:45:34 --> Could not find the language line "file"
ERROR - 2022-11-25 10:45:34 --> Could not find the language line "upload_documents1"
ERROR - 2022-11-25 05:49:57 --> Could not find the language line "your"
ERROR - 2022-11-25 05:49:57 --> Could not find the language line "your"
ERROR - 2022-11-25 05:49:57 --> Could not find the language line "your"
ERROR - 2022-11-25 05:49:57 --> Could not find the language line "your"
ERROR - 2022-11-25 11:33:44 --> Could not find the language line "student1"
ERROR - 2022-11-25 11:33:44 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/studentEdit.php 66
ERROR - 2022-11-25 11:33:53 --> Could not find the language line "student1"
ERROR - 2022-11-25 11:33:53 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/studentSearch.php 45
ERROR - 2022-11-25 11:34:23 --> Could not find the language line "student1"
ERROR - 2022-11-25 11:34:23 --> Could not find the language line "detail"
ERROR - 2022-11-25 11:34:23 --> Could not find the language line "file"
ERROR - 2022-11-25 11:34:23 --> Could not find the language line "upload_documents1"
ERROR - 2022-11-25 12:01:29 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 12:01:29 --> Could not find the language line "back"
ERROR - 2022-11-25 06:31:30 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:30 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:30 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:30 --> Could not find the language line "your"
ERROR - 2022-11-25 12:01:53 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 12:01:53 --> Could not find the language line "back"
ERROR - 2022-11-25 06:31:55 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:55 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:55 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:55 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:56 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:56 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:56 --> Could not find the language line "your"
ERROR - 2022-11-25 06:31:56 --> Could not find the language line "your"
ERROR - 2022-11-25 12:01:59 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 12:01:59 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 12:02:01 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 12:06:23 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 12:06:23 --> Could not find the language line "back"
ERROR - 2022-11-25 06:36:23 --> Could not find the language line "your"
ERROR - 2022-11-25 06:36:23 --> Could not find the language line "your"
ERROR - 2022-11-25 06:36:23 --> Could not find the language line "your"
ERROR - 2022-11-25 06:36:23 --> Could not find the language line "your"
ERROR - 2022-11-25 12:07:29 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 12:07:29 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 12:07:32 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 12:18:32 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 12:18:32 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 12:18:35 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 12:35:18 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 12:35:18 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 12:35:20 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 14:21:08 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 865
ERROR - 2022-11-25 14:21:08 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/admin/dashboard.php 866
ERROR - 2022-11-25 14:21:10 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/controllers/admin/Calendar.php 269
ERROR - 2022-11-25 14:29:48 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/studentCreate.php 142
ERROR - 2022-11-25 14:34:25 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/narbadaeducationvalleyschoolbareli.com/erp/application/views/student/studentCreate.php 142
ERROR - 2022-11-25 14:37:33 --> Could not find the language line "student_fee"
ERROR - 2022-11-25 14:37:33 --> Could not find the language line "back"
ERROR - 2022-11-25 09:07:34 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:34 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:34 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:34 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:36 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:36 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:36 --> Could not find the language line "your"
ERROR - 2022-11-25 09:07:36 --> Could not find the language line "your"
ERROR - 2022-11-25 23:02:18 --> Could not find the language line "your"
ERROR - 2022-11-25 23:02:18 --> Could not find the language line "your"
ERROR - 2022-11-25 23:02:18 --> Could not find the language line "your"
ERROR - 2022-11-25 23:02:18 --> Could not find the language line "your"
