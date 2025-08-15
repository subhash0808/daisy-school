<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-02-23 09:47:04 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/feemaster/feemasterList.php 54
ERROR - 2024-02-23 09:56:38 --> Could not find the language line "student_fees1"
ERROR - 2024-02-23 10:00:08 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2024-02-23 10:00:08 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 353
ERROR - 2024-02-23 10:00:08 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2024-02-23 10:00:08 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 370
ERROR - 2024-02-23 10:00:43 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:01:05 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:03:12 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:17:37 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:17:59 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:58:41 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 10:59:06 --> Could not find the language line "student_fee1"
ERROR - 2024-02-23 13:35:48 --> Could not find the language line "filter_by_name1"
ERROR - 2024-02-23 13:35:48 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 33
ERROR - 2024-02-23 13:38:56 --> Could not find the language line "filter_by_name1"
ERROR - 2024-02-23 13:38:56 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 33
ERROR - 2024-02-23 13:38:56 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 157
ERROR - 2024-02-23 13:41:58 --> Could not find the language line "filter_by_name1"
ERROR - 2024-02-23 13:41:58 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 33
ERROR - 2024-02-23 13:41:58 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 157
ERROR - 2024-02-23 13:43:04 --> Could not find the language line "filter_by_name1"
ERROR - 2024-02-23 13:43:04 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 33
ERROR - 2024-02-23 13:43:04 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/public_html/ppschool/application/views/student/studentReport.php 157
