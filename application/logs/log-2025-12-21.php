<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-21 11:56:12 --> Severity: Warning --> mysqli::real_connect(): (HY000/1049): Unknown database 'daisy' C:\Subhash\xampp\htdocs\Daisy\system\database\drivers\mysqli\mysqli_driver.php 201
ERROR - 2025-12-21 11:56:12 --> Unable to connect to the database
ERROR - 2025-12-21 11:56:13 --> Severity: Warning --> mysqli::real_connect(): (HY000/1049): Unknown database 'daisy' C:\Subhash\xampp\htdocs\Daisy\system\database\drivers\mysqli\mysqli_driver.php 201
ERROR - 2025-12-21 11:56:13 --> Unable to connect to the database
ERROR - 2025-12-21 11:56:14 --> Query error: Unknown database 'daisy' - Invalid query: SELECT `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`is_rtl`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_symbol`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
ORDER BY `sch_settings`.`id`
ERROR - 2025-12-21 11:56:14 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\Daisy\application\models\Setting_model.php 45
