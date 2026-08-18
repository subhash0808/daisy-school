<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-07-26 09:27:17 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\studentfee\studentSearchFee.php 78
ERROR - 2026-07-26 09:29:41 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentCreate.php 142
ERROR - 2026-07-26 09:29:59 --> Could not find the language line "student1"
ERROR - 2026-07-26 09:29:59 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentSearch.php 45
ERROR - 2026-07-26 09:30:07 --> Could not find the language line "student1"
ERROR - 2026-07-26 09:30:07 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentSearch.php 45
ERROR - 2026-07-26 09:30:18 --> Severity: Warning --> Undefined array key "category" C:\Subhash\xampp\htdocs\Daisy\application\views\student\admission_form_print.php 223
ERROR - 2026-07-26 09:32:44 --> Could not find the language line "student1"
ERROR - 2026-07-26 09:32:44 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentSearch.php 45
ERROR - 2026-07-26 09:34:53 --> Could not find the language line "student1"
ERROR - 2026-07-26 09:34:53 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentSearch.php 45
ERROR - 2026-07-26 09:35:08 --> Query error: Table 'daisy.help_categories' doesn't exist - Invalid query: SELECT `help_categories`.*, COUNT(help_articles.id) AS article_count
FROM `help_categories`
LEFT JOIN `help_articles` ON `help_articles`.`category_id` = `help_categories`.`id` AND `help_articles`.`is_active` = 1
WHERE `help_categories`.`is_active` = 1
GROUP BY `help_categories`.`id`
ORDER BY `help_categories`.`sort_order` ASC, `help_categories`.`name` ASC
ERROR - 2026-07-26 09:35:17 --> Could not find the language line "student1"
ERROR - 2026-07-26 09:35:17 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\studentSearch.php 45
ERROR - 2026-07-26 09:35:24 --> Query error: Table 'daisy.help_categories' doesn't exist - Invalid query: SELECT `help_categories`.*, COUNT(help_articles.id) AS article_count
FROM `help_categories`
LEFT JOIN `help_articles` ON `help_articles`.`category_id` = `help_categories`.`id` AND `help_articles`.`is_active` = 1
WHERE `help_categories`.`is_active` = 1
GROUP BY `help_categories`.`id`
ORDER BY `help_categories`.`sort_order` ASC, `help_categories`.`name` ASC
ERROR - 2026-07-26 09:38:36 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\admin\users\admissionReport.php 108
ERROR - 2026-07-26 09:39:09 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\reports\sibling_report.php 109
ERROR - 2026-07-26 09:39:17 --> Query error: Expression #1 of ORDER BY clause is not in GROUP BY clause and contains nonaggregated column 'daisy.students.father_name' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT `students`.`parent_id`
FROM `students`
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 1
LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 2
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
WHERE `student_session`.`session_id` = '21'
AND `students`.`is_active` = 'yes'
AND `classes`.`id` = '23'
AND `sections`.`id` = '1'
GROUP BY `students`.`parent_id`, `students`.`admission_no`
ORDER BY `students`.`father_name`
ERROR - 2026-07-26 09:39:31 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\reports\sibling_report.php 109
ERROR - 2026-07-26 09:39:36 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\admin\users\admissionReport.php 108
ERROR - 2026-07-26 09:39:42 --> Query error: Expression #12 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'daisy.sessions.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT `students`.`firstname`, `students`.`lastname`, `students`.`is_active`, `students`.`mobileno`, `students`.`id` as `sid`, `students`.`admission_no`, `students`.`admission_date`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `classes`.`class`, `sessions`.`id`, `sections`.`section`
FROM `students`
JOIN `student_session` ON `students`.`id` = `student_session`.`student_id`
JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
JOIN `sections` ON `student_session`.`section_id` = `sections`.`id`
JOIN `sessions` ON `student_session`.`session_id` = `sessions`.`id`
WHERE `student_session`.`class_id` = '23'
GROUP BY `students`.`id`
ERROR - 2026-07-26 09:39:46 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\admin\users\admissionReport.php 108
ERROR - 2026-07-26 10:19:32 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\Daisy\application\views\student\guardianReport.php 108
