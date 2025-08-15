<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-09-13 00:03:18 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 00:12:25 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 00:53:12 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 00:53:34 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 07:28:20 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-09-13 07:28:20 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-09-13 07:28:22 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-09-13 07:30:29 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-09-13 07:30:29 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 353
ERROR - 2023-09-13 07:30:29 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-09-13 07:30:29 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 370
ERROR - 2023-09-13 07:32:35 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 07:32:56 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 07:38:23 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-09-13 07:38:23 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:31 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 200
ERROR - 2023-09-13 07:38:43 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 07:39:03 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 07:44:58 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-09-13 07:44:58 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-09-13 08:43:28 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 865
ERROR - 2023-09-13 08:43:28 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/public_html/ppschool/application/views/admin/dashboard.php 866
ERROR - 2023-09-13 08:43:30 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Calendar.php 269
ERROR - 2023-09-13 08:47:07 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:47:29 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:49:09 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:49:28 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:50:01 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:51:55 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:52:13 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 08:53:43 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/feesforward/index.php 42
ERROR - 2023-09-13 08:53:50 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Feesforward.php 44
ERROR - 2023-09-13 08:53:50 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Feesforward.php 44
ERROR - 2023-09-13 08:53:50 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/feesforward/index.php 42
ERROR - 2023-09-13 08:54:25 --> Could not find the language line "student_fee"
ERROR - 2023-09-13 08:54:25 --> Could not find the language line "back"
ERROR - 2023-09-13 03:24:26 --> Could not find the language line "your"
ERROR - 2023-09-13 03:24:26 --> Could not find the language line "your"
ERROR - 2023-09-13 03:24:26 --> Could not find the language line "your"
ERROR - 2023-09-13 03:24:26 --> Could not find the language line "your"
ERROR - 2023-09-13 08:54:38 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/feemaster/feemasterList.php 54
ERROR - 2023-09-13 08:55:13 --> Could not find the language line "student_fee"
ERROR - 2023-09-13 08:55:13 --> Could not find the language line "back"
ERROR - 2023-09-13 03:25:14 --> Could not find the language line "your"
ERROR - 2023-09-13 03:25:14 --> Could not find the language line "your"
ERROR - 2023-09-13 03:25:14 --> Could not find the language line "your"
ERROR - 2023-09-13 03:25:14 --> Could not find the language line "your"
ERROR - 2023-09-13 08:55:32 --> Severity: error --> Exception: Undefined constant "php" /home3/jsprsz1x/public_html/ppschool/application/views/studentfee/getcollectfee.php 87
ERROR - 2023-09-13 08:56:13 --> Could not find the language line "not_generated"
ERROR - 2023-09-13 08:56:17 --> Could not find the language line "not_generated"
ERROR - 2023-09-13 11:29:16 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 11:30:46 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:12:15 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:12:42 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:24:12 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:24:29 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:34:23 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:34:40 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:45:21 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:49:03 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 12:49:21 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:24:35 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:24:59 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:33:10 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:33:28 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:57:31 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 13:57:47 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:24:02 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:24:22 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:25:38 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:25:55 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:26:44 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:27:04 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:35:35 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:35:53 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:41:23 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:41:39 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:46:45 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:47:16 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:48:49 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:51:32 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 14:59:44 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:00:08 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:02:45 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:10:14 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:10:34 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:12:41 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:13:10 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:26:18 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:33:46 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:34:22 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:36:31 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:41:36 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:41:59 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:47:36 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:51:55 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:52:12 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:53:05 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:54:53 --> Could not find the language line "student_fee1"
ERROR - 2023-09-13 15:55:12 --> Could not find the language line "student_fee1"
