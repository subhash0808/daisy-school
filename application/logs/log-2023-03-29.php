<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-03-29 08:48:25 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-29 08:48:25 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-29 08:48:32 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-29 08:50:23 --> Could not find the language line "student1"
ERROR - 2023-03-29 08:50:23 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-03-29 08:50:33 --> Could not find the language line "student1"
ERROR - 2023-03-29 08:50:33 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-03-29 08:50:33 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-03-29 08:52:25 --> Could not find the language line "student_fee1"
ERROR - 2023-03-29 08:52:25 --> Severity: Warning --> Undefined array key "visible_teacher" /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/notification/notificationList.php 93
ERROR - 2023-03-29 09:00:28 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-29 09:00:28 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-29 09:00:36 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-29 09:05:06 --> Could not find the language line "export"
ERROR - 2023-03-29 09:05:06 --> Could not find the language line "sample"
ERROR - 2023-03-29 09:07:03 --> Could not find the language line "student_fee1"
ERROR - 2023-03-29 09:07:18 --> Could not find the language line "not_generated"
ERROR - 2023-03-29 09:07:19 --> Could not find the language line "student_fee1"
ERROR - 2023-03-29 09:07:25 --> Query error: Unknown column 'term_id' in 'order clause' - Invalid query: SELECT exam_groups.name as `exam_group_name`,exam_groups.exam_type as `exam_group_type`,exam_groups.id as `exam_group_id`,exam_group_class_batch_exams.*,sessions.session FROM `exam_group_class_batch_exams` INNER JOIN exam_groups on exam_groups.id= exam_group_class_batch_exams.exam_group_id INNER JOIN sessions on sessions.id = exam_group_class_batch_exams.session_id WHERE exam_group_class_batch_exams.exam_group_id='8' and is_publish = 1  order by term_id asc
ERROR - 2023-03-29 09:07:25 --> Severity: error --> Exception: Call to a member function result_array() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroup_model.php 55
ERROR - 2023-03-29 09:07:31 --> Could not find the language line "not_generated"
ERROR - 2023-03-29 09:08:25 --> Could not find the language line "student_fee1"
ERROR - 2023-03-29 09:08:33 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-29 09:08:33 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-29 09:08:34 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-29 09:09:04 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-29 09:09:04 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-29 09:09:05 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-29 09:13:25 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-03-29 09:13:25 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-03-29 09:13:25 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-03-29 09:13:25 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-03-29 09:13:44 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-03-29 09:14:50 --> Could not find the language line "export"
ERROR - 2023-03-29 09:14:50 --> Could not find the language line "sample"
ERROR - 2023-03-29 09:22:32 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-03-29 09:22:32 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-03-29 09:22:32 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-03-29 09:22:32 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-03-29 09:23:17 --> Could not find the language line "export"
ERROR - 2023-03-29 09:23:17 --> Could not find the language line "sample"
ERROR - 2023-03-29 09:27:48 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-03-29 09:28:03 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-03-29 09:30:16 --> Could not find the language line "export"
ERROR - 2023-03-29 09:30:16 --> Could not find the language line "sample"
ERROR - 2023-03-29 09:51:10 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-29 09:51:10 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-29 09:51:12 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-29 09:59:38 --> Could not find the language line "export"
ERROR - 2023-03-29 09:59:38 --> Could not find the language line "sample"
ERROR - 2023-03-29 05:45:51 --> Could not find the language line "your"
ERROR - 2023-03-29 05:45:51 --> Could not find the language line "your"
ERROR - 2023-03-29 05:45:51 --> Could not find the language line "your"
ERROR - 2023-03-29 05:45:51 --> Could not find the language line "your"
