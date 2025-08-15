<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-06-09 04:52:25 --> Could not find the language line "your"
ERROR - 2023-06-09 04:52:25 --> Could not find the language line "your"
ERROR - 2023-06-09 04:52:25 --> Could not find the language line "your"
ERROR - 2023-06-09 04:52:25 --> Could not find the language line "your"
ERROR - 2023-06-09 10:47:23 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-06-09 10:47:23 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-06-09 10:47:25 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-06-09 10:52:38 --> Could not find the language line "student1"
ERROR - 2023-06-09 10:52:38 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-09 10:52:51 --> Could not find the language line "student1"
ERROR - 2023-06-09 10:52:51 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-09 10:53:03 --> Could not find the language line "student1"
ERROR - 2023-06-09 10:53:03 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-09 10:53:03 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-06-09 10:53:09 --> Could not find the language line "student1"
ERROR - 2023-06-09 10:53:09 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-06-09 10:53:49 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1197
ERROR - 2023-06-09 10:53:50 --> Could not find the language line "student1"
ERROR - 2023-06-09 10:53:50 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-06-09 10:55:19 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-06-09 10:55:19 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-06-09 10:55:19 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-06-09 10:55:19 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-06-09 10:55:57 --> Could not find the language line "export"
ERROR - 2023-06-09 10:55:57 --> Could not find the language line "sample"
ERROR - 2023-06-09 10:58:55 --> Could not find the language line "export"
ERROR - 2023-06-09 10:58:55 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:00:12 --> Could not find the language line "export"
ERROR - 2023-06-09 11:00:12 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:00:51 --> Could not find the language line "export"
ERROR - 2023-06-09 11:00:51 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:01:25 --> Could not find the language line "export"
ERROR - 2023-06-09 11:01:25 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:01:41 --> Could not find the language line "export"
ERROR - 2023-06-09 11:01:41 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:02:05 --> Could not find the language line "export"
ERROR - 2023-06-09 11:02:05 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:02:46 --> Could not find the language line "export"
ERROR - 2023-06-09 11:02:46 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:03:07 --> Could not find the language line "export"
ERROR - 2023-06-09 11:03:07 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:03:34 --> Could not find the language line "export"
ERROR - 2023-06-09 11:03:34 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:03:50 --> Could not find the language line "export"
ERROR - 2023-06-09 11:03:50 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:04:07 --> Could not find the language line "export"
ERROR - 2023-06-09 11:04:07 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:04:47 --> Could not find the language line "export"
ERROR - 2023-06-09 11:04:47 --> Could not find the language line "sample"
ERROR - 2023-06-09 11:05:03 --> Could not find the language line "student_fee1"
ERROR - 2023-06-09 11:05:18 --> Could not find the language line "student_fee1"
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "HALFYEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "HALFYEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "YEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "YEARLY EXAM" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "PROJECT" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2023-06-09 11:05:26 --> Severity: Warning --> Undefined array key "PROJECT" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 10:40:04 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 12:40:34 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:28:07 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
ERROR - 2023-06-09 16:42:01 --> Could not find the language line "your"
