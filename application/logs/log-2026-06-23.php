<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-06-23 10:22:05 --> Severity: Warning --> Undefined variable $bar_chart C:\Subhash\xampp\htdocs\ecoal\application\views\admin\dashboard.php 865
ERROR - 2026-06-23 10:22:05 --> Severity: Warning --> Undefined variable $line_chart C:\Subhash\xampp\htdocs\ecoal\application\views\admin\dashboard.php 866
ERROR - 2026-06-23 10:22:06 --> Severity: Warning --> Undefined variable $event_for C:\Subhash\xampp\htdocs\ecoal\application\controllers\admin\Calendar.php 269
ERROR - 2026-06-23 21:01:27 --> Severity: Warning --> Undefined variable $bar_chart C:\Subhash\xampp\htdocs\ecoal\application\views\admin\dashboard.php 865
ERROR - 2026-06-23 21:01:27 --> Severity: Warning --> Undefined variable $line_chart C:\Subhash\xampp\htdocs\ecoal\application\views\admin\dashboard.php 866
ERROR - 2026-06-23 21:01:28 --> Severity: Warning --> Undefined variable $event_for C:\Subhash\xampp\htdocs\ecoal\application\controllers\admin\Calendar.php 269
ERROR - 2026-06-23 21:01:48 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:01:52 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:01:52 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentSearch.php 45
ERROR - 2026-06-23 21:01:59 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:01:59 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentSearch.php 45
ERROR - 2026-06-23 21:02:13 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:02:13 --> Could not find the language line "detail"
ERROR - 2026-06-23 21:02:13 --> Could not find the language line "file"
ERROR - 2026-06-23 21:02:13 --> Could not find the language line "upload_documents1"
ERROR - 2026-06-23 15:33:55 --> Severity: Warning --> Undefined variable $image C:\Subhash\xampp\htdocs\ecoal\application\controllers\Site.php 418
ERROR - 2026-06-23 21:03:57 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:06:00 --> Could not find the language line "student_fees1"
ERROR - 2026-06-23 21:06:10 --> Could not find the language line "student_fees1"
ERROR - 2026-06-23 21:06:19 --> Could not find the language line "student_fees1"
ERROR - 2026-06-23 21:06:54 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'ecoal.exam_schedules.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections` 
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id ='1' and class_sections.section_id='25' and teacher_subjects.session_id='21') as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id
ERROR - 2026-06-23 21:06:54 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\ecoal\application\models\Examschedule_model.php 36
ERROR - 2026-06-23 21:06:59 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'ecoal.exam_schedules.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections` 
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id ='1' and class_sections.section_id='25' and teacher_subjects.session_id='21') as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id
ERROR - 2026-06-23 21:06:59 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\ecoal\application\models\Examschedule_model.php 36
ERROR - 2026-06-23 21:07:05 --> Could not find the language line "student_fee"
ERROR - 2026-06-23 21:07:05 --> Could not find the language line "back"
ERROR - 2026-06-23 17:37:05 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:05 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:05 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:05 --> Could not find the language line "your"
ERROR - 2026-06-23 21:07:11 --> Could not find the language line "student1"
ERROR - 2026-06-23 17:37:11 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:11 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:11 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:11 --> Could not find the language line "your"
ERROR - 2026-06-23 21:07:22 --> Could not find the language line "student1"
ERROR - 2026-06-23 17:37:22 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:22 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:22 --> Could not find the language line "your"
ERROR - 2026-06-23 17:37:22 --> Could not find the language line "your"
ERROR - 2026-06-23 21:07:48 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:07:48 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentEdit.php 66
ERROR - 2026-06-23 21:08:03 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:08:03 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentSearch.php 45
ERROR - 2026-06-23 21:08:31 --> Could not find the language line "by_date1"
ERROR - 2026-06-23 21:08:31 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\admin\stuattendence\attendenceList.php 125
ERROR - 2026-06-23 21:08:38 --> Could not find the language line "by_date1"
ERROR - 2026-06-23 21:08:38 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\admin\stuattendence\attendenceList.php 125
ERROR - 2026-06-23 21:08:46 --> Could not find the language line "by_date1"
ERROR - 2026-06-23 21:08:46 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\admin\stuattendence\attendenceList.php 125
ERROR - 2026-06-23 21:08:50 --> Could not find the language line "student1"
ERROR - 2026-06-23 17:38:50 --> Could not find the language line "your"
ERROR - 2026-06-23 17:38:50 --> Could not find the language line "your"
ERROR - 2026-06-23 17:38:50 --> Could not find the language line "your"
ERROR - 2026-06-23 17:38:50 --> Could not find the language line "your"
ERROR - 2026-06-23 21:09:27 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'ecoal.exam_schedules.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections` 
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id ='1' and class_sections.section_id='25' and teacher_subjects.session_id='21') as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id
ERROR - 2026-06-23 21:09:27 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\ecoal\application\models\Examschedule_model.php 36
ERROR - 2026-06-23 21:12:41 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'ecoal.exam_schedules.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections` 
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id ='1' and class_sections.section_id='25' and teacher_subjects.session_id='21') as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id
ERROR - 2026-06-23 21:12:41 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\ecoal\application\models\Examschedule_model.php 36
ERROR - 2026-06-23 21:13:35 --> Query error: Expression #1 of SELECT list is not in GROUP BY clause and contains nonaggregated column 'ecoal.exam_schedules.id' which is not functionally dependent on columns in GROUP BY clause; this is incompatible with sql_mode=only_full_group_by - Invalid query: SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections` 
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id ='1' and class_sections.section_id='25' and teacher_subjects.session_id='21') as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id
ERROR - 2026-06-23 21:13:35 --> Severity: error --> Exception: Call to a member function result_array() on bool C:\Subhash\xampp\htdocs\ecoal\application\models\Examschedule_model.php 36
ERROR - 2026-06-23 21:22:12 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:22:12 --> Could not find the language line "detail"
ERROR - 2026-06-23 21:22:12 --> Severity: Warning --> Undefined variable $student_doc_id C:\Subhash\xampp\htdocs\ecoal\application\views\parent\student\getstudent.php 1481
ERROR - 2026-06-23 21:22:12 --> Could not find the language line "upload_documents1"
ERROR - 2026-06-23 21:22:12 --> Could not find the language line "Documents"
ERROR - 2026-06-23 21:22:33 --> Could not find the language line "student1"
ERROR - 2026-06-23 17:52:33 --> Could not find the language line "your"
ERROR - 2026-06-23 17:52:33 --> Could not find the language line "your"
ERROR - 2026-06-23 17:52:33 --> Could not find the language line "your"
ERROR - 2026-06-23 17:52:33 --> Could not find the language line "your"
ERROR - 2026-06-23 21:24:10 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:24:10 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentEdit.php 66
ERROR - 2026-06-23 21:26:50 --> Could not find the language line "student_fee"
ERROR - 2026-06-23 21:26:50 --> Could not find the language line "back"
ERROR - 2026-06-23 17:56:51 --> Could not find the language line "your"
ERROR - 2026-06-23 17:56:51 --> Could not find the language line "your"
ERROR - 2026-06-23 17:56:51 --> Could not find the language line "your"
ERROR - 2026-06-23 17:56:51 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:28 --> Could not find the language line "student_fee"
ERROR - 2026-06-23 21:47:28 --> Could not find the language line "back"
ERROR - 2026-06-23 18:17:29 --> Could not find the language line "your"
ERROR - 2026-06-23 18:17:29 --> Could not find the language line "your"
ERROR - 2026-06-23 18:17:29 --> Could not find the language line "your"
ERROR - 2026-06-23 18:17:29 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:55 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:47:55 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentEdit.php 66
ERROR - 2026-06-23 21:48:09 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:48:09 --> Severity: Warning --> Undefined variable $count C:\Subhash\xampp\htdocs\ecoal\application\views\student\studentSearch.php 45
ERROR - 2026-06-23 21:50:20 --> Could not find the language line "student_fee"
ERROR - 2026-06-23 21:50:20 --> Could not find the language line "back"
ERROR - 2026-06-23 18:20:20 --> Could not find the language line "your"
ERROR - 2026-06-23 18:20:20 --> Could not find the language line "your"
ERROR - 2026-06-23 18:20:20 --> Could not find the language line "your"
ERROR - 2026-06-23 18:20:20 --> Could not find the language line "your"
ERROR - 2026-06-23 21:51:54 --> Could not find the language line "student_fee"
ERROR - 2026-06-23 21:51:54 --> Could not find the language line "back"
ERROR - 2026-06-23 18:21:54 --> Could not find the language line "your"
ERROR - 2026-06-23 18:21:54 --> Could not find the language line "your"
ERROR - 2026-06-23 18:21:54 --> Could not find the language line "your"
ERROR - 2026-06-23 18:21:54 --> Could not find the language line "your"
ERROR - 2026-06-23 21:58:28 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:58:33 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:58:36 --> Could not find the language line "student1"
ERROR - 2026-06-23 21:58:36 --> Could not find the language line "detail"
ERROR - 2026-06-23 21:58:36 --> Severity: Warning --> Undefined variable $student_doc_id C:\Subhash\xampp\htdocs\ecoal\application\views\parent\student\getstudent.php 1481
ERROR - 2026-06-23 21:58:36 --> Could not find the language line "upload_documents1"
ERROR - 2026-06-23 21:58:36 --> Could not find the language line "Documents"
ERROR - 2026-06-23 19:37:50 --> Could not find the language line "your"
ERROR - 2026-06-23 19:37:50 --> Could not find the language line "your"
ERROR - 2026-06-23 19:37:50 --> Could not find the language line "your"
ERROR - 2026-06-23 19:37:50 --> Could not find the language line "your"
ERROR - 2026-06-23 23:12:31 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 23:12:31 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 23:12:38 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 23:12:46 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 23:12:52 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 23:12:53 --> Could not find the language line "not_generated"
ERROR - 2026-06-23 21:03:17 --> Could not find the language line "your"
ERROR - 2026-06-23 21:03:17 --> Could not find the language line "your"
ERROR - 2026-06-23 21:03:17 --> Could not find the language line "your"
ERROR - 2026-06-23 21:03:17 --> Could not find the language line "your"
ERROR - 2026-06-23 21:04:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:04:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:04:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:04:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:28:53 --> Could not find the language line "your"
ERROR - 2026-06-23 21:28:53 --> Could not find the language line "your"
ERROR - 2026-06-23 21:28:53 --> Could not find the language line "your"
ERROR - 2026-06-23 21:28:53 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:34:38 --> Could not find the language line "your"
ERROR - 2026-06-23 21:38:18 --> Could not find the language line "your"
ERROR - 2026-06-23 21:38:18 --> Could not find the language line "your"
ERROR - 2026-06-23 21:38:18 --> Could not find the language line "your"
ERROR - 2026-06-23 21:38:18 --> Could not find the language line "your"
ERROR - 2026-06-23 21:40:35 --> Could not find the language line "your"
ERROR - 2026-06-23 21:40:35 --> Could not find the language line "your"
ERROR - 2026-06-23 21:40:35 --> Could not find the language line "your"
ERROR - 2026-06-23 21:40:35 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:37 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:37 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:37 --> Could not find the language line "your"
ERROR - 2026-06-23 21:47:37 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:21 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:46 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:46 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:46 --> Could not find the language line "your"
ERROR - 2026-06-23 21:53:46 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:05:23 --> Could not find the language line "your"
ERROR - 2026-06-23 22:07:54 --> Severity: Warning --> Undefined array key "HTTP_HOST" C:\Subhash\xampp\htdocs\ecoal\application\config\config.php 31
ERROR - 2026-06-23 22:08:30 --> Could not find the language line "your"
ERROR - 2026-06-23 22:08:30 --> Could not find the language line "your"
ERROR - 2026-06-23 22:08:30 --> Could not find the language line "your"
ERROR - 2026-06-23 22:08:30 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:09:06 --> Could not find the language line "your"
ERROR - 2026-06-23 22:12:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:12:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:12:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:12:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:23:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:23:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:23:04 --> Could not find the language line "your"
ERROR - 2026-06-23 22:23:04 --> Could not find the language line "your"
