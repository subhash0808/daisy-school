<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-07-30 00:02:43 --> Query error: Not unique table/alias: 'staff' - Invalid query: SELECT `assignment`.*, `students`.`admission_no`, `students`.`firstname`, `students`.`lastname`, `students`.`father_name`, `classes`.`class`, `sections`.`section`, `subjects`.`name` as `subject_name`, `staff`.`name` as `staff_name`, `staff`.`surname` as `staff_surname`, `destination_staff`.`name` as `destination_staff_name`, `destination_staff`.`surname` as `destination_staff_surname`, `destination_subject`.`name` as `destination_subject_name`, `latest_perf`.`test_date` as `latest_test_date`, `latest_perf`.`status` as `latest_status`, `latest_perf`.`remark` as `latest_remark`, `name`, `surname`
FROM (`student_reading_assignments` `assignment`, `staff`)
JOIN `students` ON `students`.`id` = `assignment`.`student_id`
JOIN `classes` ON `classes`.`id` = `assignment`.`class_id`
JOIN `sections` ON `sections`.`id` = `assignment`.`section_id`
JOIN `subjects` ON `subjects`.`id` = `assignment`.`subject_id`
JOIN `staff` ON `staff`.`id` = `assignment`.`staff_id`
LEFT JOIN `staff` `destination_staff` ON `destination_staff`.`id` = `assignment`.`transferred_to_staff_id`
LEFT JOIN `subjects` `destination_subject` ON `destination_subject`.`id` = `assignment`.`transferred_to_subject_id`
LEFT JOIN student_reading_performance latest_perf ON latest_perf.id = (SELECT perf_lookup.id FROM student_reading_performance perf_lookup WHERE perf_lookup.assignment_id = assignment.id ORDER BY perf_lookup.test_date DESC, perf_lookup.id DESC LIMIT 1)
WHERE `assignment`.`is_active` = 1
AND `id` = 5
ERROR - 2026-07-30 00:03:02 --> Query error: Not unique table/alias: 'staff' - Invalid query: SELECT `assignment`.*, `students`.`admission_no`, `students`.`firstname`, `students`.`lastname`, `students`.`father_name`, `classes`.`class`, `sections`.`section`, `subjects`.`name` as `subject_name`, `staff`.`name` as `staff_name`, `staff`.`surname` as `staff_surname`, `destination_staff`.`name` as `destination_staff_name`, `destination_staff`.`surname` as `destination_staff_surname`, `destination_subject`.`name` as `destination_subject_name`, `latest_perf`.`test_date` as `latest_test_date`, `latest_perf`.`status` as `latest_status`, `latest_perf`.`remark` as `latest_remark`, `name`, `surname`
FROM (`student_reading_assignments` `assignment`, `staff`)
JOIN `students` ON `students`.`id` = `assignment`.`student_id`
JOIN `classes` ON `classes`.`id` = `assignment`.`class_id`
JOIN `sections` ON `sections`.`id` = `assignment`.`section_id`
JOIN `subjects` ON `subjects`.`id` = `assignment`.`subject_id`
JOIN `staff` ON `staff`.`id` = `assignment`.`staff_id`
LEFT JOIN `staff` `destination_staff` ON `destination_staff`.`id` = `assignment`.`transferred_to_staff_id`
LEFT JOIN `subjects` `destination_subject` ON `destination_subject`.`id` = `assignment`.`transferred_to_subject_id`
LEFT JOIN student_reading_performance latest_perf ON latest_perf.id = (SELECT perf_lookup.id FROM student_reading_performance perf_lookup WHERE perf_lookup.assignment_id = assignment.id ORDER BY perf_lookup.test_date DESC, perf_lookup.id DESC LIMIT 1)
WHERE `assignment`.`is_active` = 1
AND `id` = 5
ERROR - 2026-07-30 00:03:04 --> Query error: Not unique table/alias: 'staff' - Invalid query: SELECT `assignment`.*, `students`.`admission_no`, `students`.`firstname`, `students`.`lastname`, `students`.`father_name`, `classes`.`class`, `sections`.`section`, `subjects`.`name` as `subject_name`, `staff`.`name` as `staff_name`, `staff`.`surname` as `staff_surname`, `destination_staff`.`name` as `destination_staff_name`, `destination_staff`.`surname` as `destination_staff_surname`, `destination_subject`.`name` as `destination_subject_name`, `latest_perf`.`test_date` as `latest_test_date`, `latest_perf`.`status` as `latest_status`, `latest_perf`.`remark` as `latest_remark`, `name`, `surname`
FROM (`student_reading_assignments` `assignment`, `staff`)
JOIN `students` ON `students`.`id` = `assignment`.`student_id`
JOIN `classes` ON `classes`.`id` = `assignment`.`class_id`
JOIN `sections` ON `sections`.`id` = `assignment`.`section_id`
JOIN `subjects` ON `subjects`.`id` = `assignment`.`subject_id`
JOIN `staff` ON `staff`.`id` = `assignment`.`staff_id`
LEFT JOIN `staff` `destination_staff` ON `destination_staff`.`id` = `assignment`.`transferred_to_staff_id`
LEFT JOIN `subjects` `destination_subject` ON `destination_subject`.`id` = `assignment`.`transferred_to_subject_id`
LEFT JOIN student_reading_performance latest_perf ON latest_perf.id = (SELECT perf_lookup.id FROM student_reading_performance perf_lookup WHERE perf_lookup.assignment_id = assignment.id ORDER BY perf_lookup.test_date DESC, perf_lookup.id DESC LIMIT 1)
WHERE `assignment`.`is_active` = 1
AND `id` = 5
ERROR - 2026-07-30 00:03:16 --> Query error: Not unique table/alias: 'staff' - Invalid query: SELECT `assignment`.*, `students`.`admission_no`, `students`.`firstname`, `students`.`lastname`, `students`.`father_name`, `classes`.`class`, `sections`.`section`, `subjects`.`name` as `subject_name`, `staff`.`name` as `staff_name`, `staff`.`surname` as `staff_surname`, `destination_staff`.`name` as `destination_staff_name`, `destination_staff`.`surname` as `destination_staff_surname`, `destination_subject`.`name` as `destination_subject_name`, `latest_perf`.`test_date` as `latest_test_date`, `latest_perf`.`status` as `latest_status`, `latest_perf`.`remark` as `latest_remark`, `name`, `surname`
FROM (`student_reading_assignments` `assignment`, `staff`)
JOIN `students` ON `students`.`id` = `assignment`.`student_id`
JOIN `classes` ON `classes`.`id` = `assignment`.`class_id`
JOIN `sections` ON `sections`.`id` = `assignment`.`section_id`
JOIN `subjects` ON `subjects`.`id` = `assignment`.`subject_id`
JOIN `staff` ON `staff`.`id` = `assignment`.`staff_id`
LEFT JOIN `staff` `destination_staff` ON `destination_staff`.`id` = `assignment`.`transferred_to_staff_id`
LEFT JOIN `subjects` `destination_subject` ON `destination_subject`.`id` = `assignment`.`transferred_to_subject_id`
LEFT JOIN student_reading_performance latest_perf ON latest_perf.id = (SELECT perf_lookup.id FROM student_reading_performance perf_lookup WHERE perf_lookup.assignment_id = assignment.id ORDER BY perf_lookup.test_date DESC, perf_lookup.id DESC LIMIT 1)
WHERE `assignment`.`is_active` = 1
AND `id` = 5
ERROR - 2026-07-30 00:33:28 --> Query error: Table 'daisy.help_articles' doesn't exist - Invalid query: SELECT `help_articles`.*, `help_categories`.`name` AS `category_name`, `help_categories`.`slug` AS `category_slug`, `help_categories`.`icon` AS `category_icon`, `help_categories`.`color` AS `category_color`
FROM `help_articles`
JOIN `help_categories` ON `help_categories`.`id` = `help_articles`.`category_id`
WHERE `help_articles`.`is_active` = 1
AND `help_categories`.`is_active` = 1
AND (help_articles.roles = 'all' OR FIND_IN_SET('super_admin', help_articles.roles) > 0)
ORDER BY `help_articles`.`is_featured` DESC, `help_categories`.`sort_order` ASC, `help_articles`.`sort_order` ASC, `help_articles`.`title` ASC
ERROR - 2026-07-30 00:33:40 --> Query error: Table 'daisy.help_categories' doesn't exist - Invalid query: SELECT `help_categories`.*, COUNT(help_articles.id) AS article_count
FROM `help_categories`
LEFT JOIN `help_articles` ON `help_articles`.`category_id` = `help_categories`.`id` AND `help_articles`.`is_active` = 1
WHERE `help_categories`.`is_active` = 1
GROUP BY `help_categories`.`id`
ORDER BY `help_categories`.`sort_order` ASC, `help_categories`.`name` ASC
ERROR - 2026-07-30 00:33:53 --> Query error: Table 'daisy.help_categories' doesn't exist - Invalid query: SELECT `help_categories`.*, COUNT(help_articles.id) AS article_count
FROM `help_categories`
LEFT JOIN `help_articles` ON `help_articles`.`category_id` = `help_categories`.`id` AND `help_articles`.`is_active` = 1
WHERE `help_categories`.`is_active` = 1
GROUP BY `help_categories`.`id`
ORDER BY `help_categories`.`sort_order` ASC, `help_categories`.`name` ASC
