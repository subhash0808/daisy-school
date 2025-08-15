<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-02-24 12:16:26 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/feemaster/feemasterList.php 54
ERROR - 2024-02-24 12:17:11 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:17:32 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:17:36 --> Severity: Warning --> Undefined variable $max_marks /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 209
ERROR - 2024-02-24 12:17:36 --> Severity: Warning --> Undefined array key "subjectList" /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:17:36 --> Severity: error --> Exception: array_unique(): Argument #1 ($array) must be of type array, null given /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:18:07 --> Severity: Warning --> Undefined variable $max_marks /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 209
ERROR - 2024-02-24 12:18:07 --> Severity: Warning --> Undefined array key "subjectList" /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:18:07 --> Severity: error --> Exception: array_unique(): Argument #1 ($array) must be of type array, null given /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:18:14 --> Severity: Warning --> Undefined variable $max_marks /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 209
ERROR - 2024-02-24 12:18:14 --> Severity: Warning --> Undefined array key "subjectList" /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:18:14 --> Severity: error --> Exception: array_unique(): Argument #1 ($array) must be of type array, null given /home3/jsprsz1x/public_html/ppschool/application/controllers/admin/Examresult.php 212
ERROR - 2024-02-24 12:19:27 --> Could not find the language line "export"
ERROR - 2024-02-24 12:19:27 --> Could not find the language line "sample"
ERROR - 2024-02-24 12:20:42 --> Could not find the language line "export"
ERROR - 2024-02-24 12:20:42 --> Could not find the language line "sample"
ERROR - 2024-02-24 12:21:56 --> Could not find the language line "export"
ERROR - 2024-02-24 12:21:56 --> Could not find the language line "sample"
ERROR - 2024-02-24 12:23:28 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2024-02-24 12:23:28 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 370
ERROR - 2024-02-24 12:23:28 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2024-02-24 12:23:28 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 353
ERROR - 2024-02-24 12:37:57 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:38:09 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:38:24 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:38:36 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 12:38:40 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:23 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:22:41 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:22:47 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:23:39 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `classes`.`id` IS NULL
GROUP BY `class_batches`.`class_section_id`
ORDER BY `class_batches`.`id`
ERROR - 2024-02-24 13:23:39 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 353
ERROR - 2024-02-24 13:23:39 --> Query error: Table 'jsprsz1x_ppschool.class_batches' doesn't exist - Invalid query: SELECT `class_batches`.*, `classes`.`id` as `class_id`, `class_sections`.`id` as `class_section_id`, `classes`.`class`, `sections`.`section`, `batch`.`name` as `batch_name`
FROM `class_batches`
JOIN `class_sections` ON `class_batches`.`class_section_id` = `class_sections`.`id`
JOIN `batch` ON `batch`.`id` = `class_batches`.`batch_id`
JOIN `classes` ON `classes`.`id` = `class_sections`.`class_id`
JOIN `sections` ON `sections`.`id` = `class_sections`.`section_id`
WHERE `class_batches`.`class_section_id` IS NULL
ORDER BY `class_batches`.`id`
ERROR - 2024-02-24 13:23:39 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/public_html/ppschool/application/models/Batchsubject_model.php 370
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:24:45 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:30:57 --> Could not find the language line "export"
ERROR - 2024-02-24 13:30:57 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:31:43 --> Could not find the language line "export"
ERROR - 2024-02-24 13:31:43 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:32:17 --> Could not find the language line "export"
ERROR - 2024-02-24 13:32:17 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:32:55 --> Could not find the language line "export"
ERROR - 2024-02-24 13:32:55 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:33:06 --> Could not find the language line "export"
ERROR - 2024-02-24 13:33:06 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:34:10 --> Could not find the language line "export"
ERROR - 2024-02-24 13:34:10 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:34:55 --> Could not find the language line "export"
ERROR - 2024-02-24 13:34:55 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:36:23 --> Could not find the language line "export"
ERROR - 2024-02-24 13:36:23 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:36:38 --> Could not find the language line "export"
ERROR - 2024-02-24 13:36:38 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:36:55 --> Could not find the language line "export"
ERROR - 2024-02-24 13:36:55 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:37:11 --> Could not find the language line "export"
ERROR - 2024-02-24 13:37:11 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:37:26 --> Could not find the language line "export"
ERROR - 2024-02-24 13:37:26 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:37:41 --> Could not find the language line "export"
ERROR - 2024-02-24 13:37:41 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:37:51 --> Could not find the language line "export"
ERROR - 2024-02-24 13:37:51 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:38:18 --> Could not find the language line "export"
ERROR - 2024-02-24 13:38:18 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:38:34 --> Could not find the language line "export"
ERROR - 2024-02-24 13:38:34 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:38:46 --> Could not find the language line "export"
ERROR - 2024-02-24 13:38:46 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:39:02 --> Could not find the language line "export"
ERROR - 2024-02-24 13:39:02 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:39:18 --> Could not find the language line "export"
ERROR - 2024-02-24 13:39:18 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:39:46 --> Could not find the language line "export"
ERROR - 2024-02-24 13:39:46 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:39:57 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:40:08 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:12 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:40:59 --> Could not find the language line "export"
ERROR - 2024-02-24 13:40:59 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:41:11 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:41:23 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:41:27 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:44:51 --> Could not find the language line "export"
ERROR - 2024-02-24 13:44:51 --> Could not find the language line "sample"
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:45:01 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:46:47 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:46:53 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined variable $date /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 162
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8317_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7511_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7504_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8049_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8132_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7514_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7503_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7505_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7510_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7509_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8269_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7515_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8102_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8179_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7502_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8272_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8270_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7507_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7500_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7499_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7512_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7506_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "7508_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:46:59 --> Severity: Warning --> Undefined array key "8103_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:07 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:08 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:12 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:12 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:13 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:13 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:14 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:15 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:15 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:16 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:17 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:18 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:18 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:19 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:20 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:21 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:21 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:27 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:28 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "QUARTERLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "HALF YEARLY EXAM" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 224
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "ANNUAL EXAMINATION" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 228
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 360
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:35 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/examresult/_printmarksheet.php 393
ERROR - 2024-02-24 13:47:46 --> Could not find the language line "student_fee1"
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:47:50 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined variable $date /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 162
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8317_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7511_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7504_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8049_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8132_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7514_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7503_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7505_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7510_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7509_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8269_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7515_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8102_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8179_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7502_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8272_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8270_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7507_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7500_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7499_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7512_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7506_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "7508_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:47:55 --> Severity: Warning --> Undefined array key "8103_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:08 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:08 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:22 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:23 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:24 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:24 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:25 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:25 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:25 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:26 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:26 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:26 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:27 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:27 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:27 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:27 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:28 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:28 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:29 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:30 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:33 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:34 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:35 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:38 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:41 --> Severity: error --> Exception: Call to undefined method Student_model::isExistActivity() /home3/jsprsz1x/public_html/ppschool/application/controllers/Student.php 2238
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 109
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $section_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 239
ERROR - 2024-02-24 13:48:47 --> Severity: Warning --> Undefined variable $class_id /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 240
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 114
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined variable $date /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 162
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8317_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7511_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7504_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8131_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8049_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8132_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7514_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7503_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7505_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7510_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7509_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8269_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7515_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8102_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8179_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7502_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8272_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8270_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7507_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7500_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7499_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7512_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7506_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "7508_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "attendence_id" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 196
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_literary" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_culture" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_scientific" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_creative" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_sport_yoga_scout_red_cross" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_regularity" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_punctuality" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_cleanliness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_discipline" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_sensivity_for_Environment" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_capablities_of_leadership" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_truthfulness" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_honesty" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_attitude" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
ERROR - 2024-02-24 13:48:54 --> Severity: Warning --> Undefined array key "8103_computer" /home3/jsprsz1x/public_html/ppschool/application/views/admin/stuattendence/scholastic.php 208
