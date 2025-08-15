<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-03-06 14:05:47 --> Severity: Warning --> Undefined variable $bar_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 865
ERROR - 2023-03-06 14:05:47 --> Severity: Warning --> Undefined variable $line_chart /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/dashboard.php 866
ERROR - 2023-03-06 14:05:50 --> Severity: Warning --> Undefined variable $event_for /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Calendar.php 269
ERROR - 2023-03-06 14:06:05 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:06:05 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-03-06 14:06:14 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:06:14 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-03-06 14:06:14 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-03-06 14:06:26 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:06:26 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 45
ERROR - 2023-03-06 14:06:26 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearch.php 151
ERROR - 2023-03-06 14:06:38 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:06:38 --> Could not find the language line ""
ERROR - 2023-03-06 14:06:38 --> Could not find the language line "detail"
ERROR - 2023-03-06 14:06:38 --> Could not find the language line "file"
ERROR - 2023-03-06 14:06:38 --> Could not find the language line "upload_documents1"
ERROR - 2023-03-06 14:07:33 --> Severity: Warning --> Undefined variable $search_type /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/reports/inventorystock.php 160
ERROR - 2023-03-06 14:07:51 --> Could not find the language line "student_fee1"
ERROR - 2023-03-06 14:08:09 --> Query error: Unknown column 'student_session.roll_no' in 'field list' - Invalid query: SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id='9' AND students.is_active='yes' AND student_session.class_id='3' and student_session.section_id='1' and student_session.session_id='16'
ERROR - 2023-03-06 14:08:09 --> Severity: error --> Exception: Call to a member function result() on bool /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/models/Examgroupstudent_model.php 45
ERROR - 2023-03-06 14:11:39 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/feesforward/index.php 42
ERROR - 2023-03-06 14:11:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Feesforward.php 44
ERROR - 2023-03-06 14:11:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/admin/Feesforward.php 44
ERROR - 2023-03-06 14:11:46 --> Severity: Warning --> Undefined variable $count /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/admin/feesforward/index.php 42
ERROR - 2023-03-06 14:11:54 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:12:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-03-06 14:12:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/controllers/Student.php 1676
ERROR - 2023-03-06 14:12:03 --> Could not find the language line "student1"
ERROR - 2023-03-06 14:12:03 --> Severity: Warning --> Undefined variable $counter /home3/jsprsz1x/scl.abhinavgarimaschool.com/application/views/student/studentSearchall.php 113
