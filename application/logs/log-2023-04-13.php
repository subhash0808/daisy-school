<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-04-13 09:21:41 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-13 09:21:41 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-13 09:21:44 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-13 09:41:32 --> Could not find the language line "export"
ERROR - 2023-04-13 09:41:32 --> Could not find the language line "sample"
ERROR - 2023-04-13 09:41:55 --> Could not find the language line "export"
ERROR - 2023-04-13 09:41:55 --> Could not find the language line "sample"
ERROR - 2023-04-13 09:44:23 --> Could not find the language line "export"
ERROR - 2023-04-13 09:44:23 --> Could not find the language line "sample"
ERROR - 2023-04-13 09:52:02 --> Could not find the language line "export"
ERROR - 2023-04-13 09:52:02 --> Could not find the language line "sample"
ERROR - 2023-04-13 09:54:12 --> Could not find the language line "export"
ERROR - 2023-04-13 09:54:12 --> Could not find the language line "sample"
ERROR - 2023-04-13 09:56:30 --> Could not find the language line "export"
ERROR - 2023-04-13 09:56:30 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:01:17 --> Could not find the language line "export"
ERROR - 2023-04-13 10:01:17 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:07:56 --> Could not find the language line "export"
ERROR - 2023-04-13 10:07:56 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:11:51 --> Could not find the language line "export"
ERROR - 2023-04-13 10:11:51 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:14:48 --> Could not find the language line "export"
ERROR - 2023-04-13 10:14:48 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:18:30 --> Could not find the language line "export"
ERROR - 2023-04-13 10:18:30 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:23:02 --> Could not find the language line "export"
ERROR - 2023-04-13 10:23:02 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:24:46 --> Could not find the language line "export"
ERROR - 2023-04-13 10:24:46 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:26:16 --> Could not find the language line "export"
ERROR - 2023-04-13 10:26:16 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:28:48 --> Could not find the language line "export"
ERROR - 2023-04-13 10:28:48 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:29:03 --> Could not find the language line "export"
ERROR - 2023-04-13 10:29:03 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:29:55 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2023-04-13 10:29:55 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 353
ERROR - 2023-04-13 10:29:55 --> Query error: Table 'jsprsz1x_erpAbhinav.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2023-04-13 10:29:55 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Batchsubject_model.php 370
ERROR - 2023-04-13 10:32:40 --> Could not find the language line "export"
ERROR - 2023-04-13 10:32:40 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:36:48 --> Could not find the language line "export"
ERROR - 2023-04-13 10:36:48 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:38:17 --> Could not find the language line "export"
ERROR - 2023-04-13 10:38:17 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:39:09 --> Could not find the language line "export"
ERROR - 2023-04-13 10:39:09 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:40:07 --> Could not find the language line "export"
ERROR - 2023-04-13 10:40:07 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:41:00 --> Could not find the language line "export"
ERROR - 2023-04-13 10:41:00 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:41:57 --> Could not find the language line "export"
ERROR - 2023-04-13 10:41:57 --> Could not find the language line "sample"
ERROR - 2023-04-13 10:47:50 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-13 10:48:06 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-13 12:37:07 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-13 12:37:07 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-13 12:37:10 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-13 12:37:54 --> Could not find the language line "export"
ERROR - 2023-04-13 12:37:54 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:38:17 --> Could not find the language line "export"
ERROR - 2023-04-13 12:38:17 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:40:39 --> Could not find the language line "export"
ERROR - 2023-04-13 12:40:39 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:44:58 --> Could not find the language line "export"
ERROR - 2023-04-13 12:44:58 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:47:16 --> Could not find the language line "export"
ERROR - 2023-04-13 12:47:16 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:49:38 --> Could not find the language line "export"
ERROR - 2023-04-13 12:49:38 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:50:50 --> Could not find the language line "export"
ERROR - 2023-04-13 12:50:50 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:51:02 --> Could not find the language line "export"
ERROR - 2023-04-13 12:51:02 --> Could not find the language line "sample"
ERROR - 2023-04-13 12:52:13 --> Could not find the language line "export"
ERROR - 2023-04-13 12:52:13 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:00:32 --> Could not find the language line "export"
ERROR - 2023-04-13 13:00:32 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:00:56 --> Could not find the language line "export"
ERROR - 2023-04-13 13:00:56 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:05:54 --> Could not find the language line "export"
ERROR - 2023-04-13 13:05:54 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:14:21 --> Could not find the language line "export"
ERROR - 2023-04-13 13:14:21 --> Could not find the language line "sample"
ERROR - 2023-04-13 07:47:19 --> Could not find the language line "your"
ERROR - 2023-04-13 07:47:19 --> Could not find the language line "your"
ERROR - 2023-04-13 07:47:19 --> Could not find the language line "your"
ERROR - 2023-04-13 07:47:19 --> Could not find the language line "your"
ERROR - 2023-04-13 13:21:08 --> Could not find the language line "export"
ERROR - 2023-04-13 13:21:08 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:25:42 --> Could not find the language line "export"
ERROR - 2023-04-13 13:25:42 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:28:59 --> Could not find the language line "export"
ERROR - 2023-04-13 13:28:59 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:31:42 --> Could not find the language line "export"
ERROR - 2023-04-13 13:31:42 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:38:15 --> Could not find the language line "export"
ERROR - 2023-04-13 13:38:15 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:44:01 --> Could not find the language line "export"
ERROR - 2023-04-13 13:44:01 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:47:33 --> Could not find the language line "export"
ERROR - 2023-04-13 13:47:33 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:51:22 --> Could not find the language line "export"
ERROR - 2023-04-13 13:51:22 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:55:39 --> Could not find the language line "export"
ERROR - 2023-04-13 13:55:39 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:56:01 --> Could not find the language line "export"
ERROR - 2023-04-13 13:56:01 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:56:39 --> Could not find the language line "export"
ERROR - 2023-04-13 13:56:39 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:56:56 --> Could not find the language line "export"
ERROR - 2023-04-13 13:56:56 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:57:25 --> Could not find the language line "export"
ERROR - 2023-04-13 13:57:25 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:57:52 --> Could not find the language line "export"
ERROR - 2023-04-13 13:57:52 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:58:26 --> Could not find the language line "export"
ERROR - 2023-04-13 13:58:26 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:59:13 --> Could not find the language line "export"
ERROR - 2023-04-13 13:59:13 --> Could not find the language line "sample"
ERROR - 2023-04-13 13:59:27 --> Could not find the language line "export"
ERROR - 2023-04-13 13:59:27 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:16:05 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-04-13 14:16:05 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-04-13 14:16:08 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-04-13 14:16:58 --> Could not find the language line "export"
ERROR - 2023-04-13 14:16:58 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:19:46 --> Could not find the language line "export"
ERROR - 2023-04-13 14:19:46 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:20:50 --> Could not find the language line "export"
ERROR - 2023-04-13 14:20:50 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:22:30 --> Could not find the language line "export"
ERROR - 2023-04-13 14:22:30 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:24:03 --> Could not find the language line "export"
ERROR - 2023-04-13 14:24:03 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:25:24 --> Could not find the language line "export"
ERROR - 2023-04-13 14:25:24 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:26:50 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:26:50 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-04-13 14:27:02 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:27:02 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchFeesNotAssigne.php 45
ERROR - 2023-04-13 14:27:17 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:27:17 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-04-13 14:28:09 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:28:09 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-04-13 14:28:12 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-04-13 14:30:11 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:30:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:30:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:30:15 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:30:15 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchall.php 113
ERROR - 2023-04-13 14:30:49 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-04-13 14:33:13 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-04-13 14:33:21 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-04-13 14:33:44 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentCreate.php 142
ERROR - 2023-04-13 14:34:36 --> Could not find the language line "export"
ERROR - 2023-04-13 14:34:36 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:35:17 --> Could not find the language line "export"
ERROR - 2023-04-13 14:35:17 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:35:32 --> Could not find the language line "export"
ERROR - 2023-04-13 14:35:32 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:36:21 --> Could not find the language line "export"
ERROR - 2023-04-13 14:36:21 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:36:44 --> Could not find the language line "export"
ERROR - 2023-04-13 14:36:44 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:36:59 --> Could not find the language line "export"
ERROR - 2023-04-13 14:36:59 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:37:51 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:37:54 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:37:54 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:37:54 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:37:54 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchall.php 113
ERROR - 2023-04-13 14:39:10 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:10 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-04-13 14:39:20 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:20 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-04-13 14:39:25 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:25 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-04-13 14:39:44 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:44 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentEdit.php 66
ERROR - 2023-04-13 14:39:50 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:39:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:39:52 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:39:52 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchall.php 113
ERROR - 2023-04-13 14:40:36 --> Could not find the language line "export"
ERROR - 2023-04-13 14:40:36 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:41:30 --> Could not find the language line "export"
ERROR - 2023-04-13 14:41:30 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:41:53 --> Could not find the language line "export"
ERROR - 2023-04-13 14:41:53 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:42:08 --> Could not find the language line "export"
ERROR - 2023-04-13 14:42:08 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:42:21 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:42:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:42:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-04-13 14:42:23 --> Could not find the language line "student1"
ERROR - 2023-04-13 14:42:23 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchall.php 113
ERROR - 2023-04-13 14:46:46 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-04-13 14:46:46 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/stuattendence/attendenceListStudent.php 114
ERROR - 2023-04-13 14:52:15 --> Could not find the language line "export"
ERROR - 2023-04-13 14:52:15 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:54:47 --> Could not find the language line "export"
ERROR - 2023-04-13 14:54:47 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:57:16 --> Could not find the language line "export"
ERROR - 2023-04-13 14:57:16 --> Could not find the language line "sample"
ERROR - 2023-04-13 14:58:11 --> Could not find the language line "export"
ERROR - 2023-04-13 14:58:11 --> Could not find the language line "sample"
ERROR - 2023-04-13 15:01:10 --> Could not find the language line "export"
ERROR - 2023-04-13 15:01:10 --> Could not find the language line "sample"
ERROR - 2023-04-13 15:05:32 --> Could not find the language line "export"
ERROR - 2023-04-13 15:05:32 --> Could not find the language line "sample"
ERROR - 2023-04-13 15:09:08 --> Could not find the language line "export"
ERROR - 2023-04-13 15:09:08 --> Could not find the language line "sample"
ERROR - 2023-04-13 15:10:06 --> Could not find the language line "student_fee1"
ERROR - 2023-04-13 15:11:39 --> Could not find the language line "student_fee1"
ERROR - 2023-04-13 15:12:05 --> Could not find the language line "export"
ERROR - 2023-04-13 15:12:05 --> Could not find the language line "sample"
ERROR - 2023-04-13 15:12:05 --> Could not find the language line "student_fee1"
ERROR - 2023-04-13 15:12:23 --> Could not find the language line "student_fee1"
ERROR - 2023-04-13 13:33:49 --> Could not find the language line "your"
ERROR - 2023-04-13 13:33:49 --> Could not find the language line "your"
ERROR - 2023-04-13 13:33:49 --> Could not find the language line "your"
ERROR - 2023-04-13 13:33:49 --> Could not find the language line "your"
ERROR - 2023-04-13 18:46:45 --> Could not find the language line "your"
ERROR - 2023-04-13 18:46:45 --> Could not find the language line "your"
ERROR - 2023-04-13 18:46:45 --> Could not find the language line "your"
ERROR - 2023-04-13 18:46:45 --> Could not find the language line "your"
