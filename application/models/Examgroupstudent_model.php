<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examgroupstudent_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function searchExamGroupStudentAttempted1($exam_group_id, $class_id, $batch_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,students.dob ,students.current_address,    students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`,   students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,students.batch_id,batch.name,student_session.* from student_session INNER join students on students.id=student_session.student_id JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` inner join batch on students.batch_id=batch.id INNER JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id WHERE student_session.class_id=" . $this->db->escape($class_id) . " and students.batch_id=" . $this->db->escape($batch_id) . " GROUP BY students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchExamGroupStudentAttempted($exam_group_id, $exam_id, $class_id, $section_id, $session_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.* from student_session INNER join students on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_ids=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }


    public function searchExamStudentsByExam($exam_id)
    {
        $sql   = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,student_session.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_email,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`students`.`app_key`,`students`.`parent_app_key` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND exam_group_class_batch_exam_students.is_active=1";
       
        $query = $this->db->query($sql);

        return $query->result();
    }

    public function searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id)
    {
        $sql   = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,student_session.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline  FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id  WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND exam_group_class_batch_exam_students.is_active=1 AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY CASE WHEN CAST(student_session.roll_no AS UNSIGNED) > 0 THEN 0 ELSE 1 END, CAST(student_session.roll_no AS UNSIGNED), students.firstname, students.lastname";
        $query = $this->db->query($sql);

        return $query->result();
    }
    
    public function searchExamStudentsGroupId($exam_group_id, $exam_id, $class_id, $section_id, $session_id)
    {
        $sql   = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,student_session.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.Medium,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id in (SELECT id FROM `exam_group_class_batch_exams` WHERE exam_group_id = $exam_group_id
) AND exam_group_class_batch_exam_students.is_active=1 AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id)." group by student_id" ;
       
        $query = $this->db->query($sql);

        return $query->result();
    }
    
    public function searchExamStudentsGroupIdForMarksheet($exam_group_id, $students,$post_session_id)
    {
        $sql   = "SELECT exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,student_session.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.Medium,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.roll_no as new_roll_no,students.mother_name,student_session.id as student_session_id,student_session.section_id,sections.section, student_session.total_lecture, student_session.total_attendant_lecture, student_session.attendance_percentage, student_session.work_education, student_session.art_education, student_session.health_physical_education, student_session.discipline FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN sections on sections.id=student_session.section_id WHERE exam_group_class_batch_exam_id in (SELECT id FROM `exam_group_class_batch_exams` WHERE exam_group_id = $exam_group_id
) AND exam_group_class_batch_exam_students.is_active=1 AND student_session.student_id in (".implode(",", $students).") and student_session.session_id=$post_session_id group by new_roll_no" ;
       //echo $sql;die;
        $query = $this->db->query($sql);

        return $query->result();
    }

    public function searchExamGroupStudents($exam_group_id, $class_id, $section_id, $session_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.* from student_session INNER join students on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function add($data_insert, $data_delete, $exam_group_id)
    {

        $this->db->trans_begin();

        if (!empty($data_insert)) {

            foreach ($data_insert as $student_key => $student_value) {
                $this->db->where('exam_group_id', $student_value['exam_group_id']);
                $this->db->where('student_id', $student_value['student_id']);
                $q = $this->db->get('exam_group_students');

                if ($q->num_rows() == 0) {

                    $this->db->insert('exam_group_students', $data_insert[$student_key]);
                }
            }
        }
        if (!empty($data_delete)) {

            $this->db->where('exam_group_id', $exam_group_id);
            $this->db->where_in('student_id', $data_delete);
            $this->db->delete('exam_group_students');
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

 public function examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id)
{
    $sql = "
    SELECT 
        IFNULL(exam_group_exam_results.id, 0) as exam_group_exam_result_id,
        IFNULL(exam_group_exam_results.attendence,'') as exam_group_exam_result_attendance,
        IFNULL(exam_group_exam_results.get_marks,'') as exam_group_exam_result_get_marks,
        IFNULL(exam_group_exam_results.note,'') as exam_group_exam_result_note,
        exam_group_class_batch_exam_students.id as exam_group_class_batch_exam_students_id,
        student_session.roll_no as exam_roll_no,
        exam_group_class_batch_exam_subjects.*,
        subjects.name,subjects.code,subjects.type,
        students.admission_no,
        students.id as student_id,
        student_session.roll_no,
        students.admission_date,
        students.firstname,
        students.lastname,
        students.image,
        students.mobileno,
        students.email,
        students.state,
        students.city,
        students.pincode,
        students.religion,
        students.dob,
        students.current_address,
        students.permanent_address,
        students.category_id,
        IFNULL(categories.category, '') as category,
        students.adhar_no,
        students.samagra_id,
        students.bank_account_no,
        students.bank_name,
        students.ifsc_code,
        students.guardian_name,
        students.guardian_relation,
        students.guardian_phone,
        students.guardian_address,
        students.is_active,
        students.father_name,
        students.gender
    FROM exam_group_class_batch_exam_subjects
    INNER JOIN exam_group_class_batch_exams 
        ON exam_group_class_batch_exams.id = exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id
    INNER JOIN subjects 
        ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
    INNER JOIN exam_group_class_batch_exam_students 
        ON exam_group_class_batch_exam_students.exam_group_class_batch_exam_id = exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id
    INNER JOIN student_session 
        ON student_session.id = exam_group_class_batch_exam_students.student_session_id
    LEFT JOIN exam_group_exam_results 
        ON exam_group_exam_results.exam_group_class_batch_exam_subject_id = exam_group_class_batch_exam_subjects.id 
        AND exam_group_exam_results.exam_group_class_batch_exam_student_id = exam_group_class_batch_exam_students.id
    INNER JOIN students 
        ON students.id = student_session.student_id
    LEFT JOIN categories 
        ON students.category_id = categories.id
    WHERE 
        exam_group_class_batch_exam_subjects.id = " . $this->db->escape($exam_subject_id) . "
        AND student_session.class_id = " . $this->db->escape($class_id) . "
        AND student_session.section_id = " . $this->db->escape($section_id) . "
        AND student_session.session_id = " . $this->db->escape($session_id) . "
        AND exam_group_class_batch_exam_students.is_active = 1
    ORDER BY students.firstname ASC, students.lastname ASC
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}


    public function add_result($insert_array)
    {
        $this->db->trans_begin();

        foreach ((array) $insert_array as $student_value) {
            $database_value = $this->stripMetadata($student_value);
            $this->db->where('exam_group_class_batch_exam_subject_id', $student_value['exam_group_class_batch_exam_subject_id']);
            $this->db->where('exam_group_class_batch_exam_student_id', $student_value['exam_group_class_batch_exam_student_id']);
            $existing = $this->db->get('exam_group_exam_results')->row_array();

            if (!empty($existing)) {
                $this->db->where('id', $existing['id'])->update('exam_group_exam_results', $database_value);
                $result_id = (int) $existing['id'];
                $action    = 'marks_updated';
            } else {
                $this->db->insert('exam_group_exam_results', $database_value);
                $result_id = (int) $this->db->insert_id();
                $action    = 'marks_created';
            }

            if ($this->db->table_exists('exam_result_audit_log')) {
                $this->db->insert('exam_result_audit_log', array(
                    'session_id'        => isset($student_value['_session_id']) ? $student_value['_session_id'] : $this->current_session,
                    'exam_id'           => isset($student_value['_exam_id']) ? $student_value['_exam_id'] : null,
                    'student_session_id'=> isset($student_value['_student_session_id']) ? $student_value['_student_session_id'] : null,
                    'action'            => $action,
                    'entity_type'       => 'exam_group_exam_results',
                    'entity_id'         => $result_id,
                    'old_values'        => empty($existing) ? null : json_encode($existing),
                    'new_values'        => json_encode($database_value),
                    'user_id'           => isset($student_value['entered_by']) ? $student_value['entered_by'] : null,
                    'ip_address'        => $this->input->ip_address(),
                ));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function getAllowedExamStudents($student_ids, $exam_id, $session_id)
    {
        if (empty($student_ids)) {
            return array();
        }

        $rows = $this->db
            ->select('exam_group_class_batch_exam_students.id, exam_group_class_batch_exam_students.student_session_id')
            ->from('exam_group_class_batch_exam_students')
            ->join('student_session', 'student_session.id = exam_group_class_batch_exam_students.student_session_id')
            ->where('exam_group_class_batch_exam_students.exam_group_class_batch_exam_id', (int) $exam_id)
            ->where('exam_group_class_batch_exam_students.is_active', 1)
            ->where('student_session.session_id', (int) $session_id)
            ->where_in('exam_group_class_batch_exam_students.id', array_map('intval', $student_ids))
            ->get()
            ->result_array();

        $allowed = array();
        foreach ($rows as $row) {
            $allowed[(int) $row['id']] = (int) $row['student_session_id'];
        }
        return $allowed;
    }

    private function stripMetadata($row)
    {
        foreach (array_keys($row) as $key) {
            if (strpos($key, '_') === 0) {
                unset($row[$key]);
            }
        }
        return $row;
    }

    public function searchStudentByClassSectionSession($class_id, $section_id, $session_id)
    {
        $sql = "SELECT students.admission_no , students.id as `student_id`, student_session.roll_no,students.admission_date,students.firstname, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender` FROM `students` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER join student_session on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " and student_session.is_active='yes' ORDER BY students.id asc";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchStudentExams($student_session_id, $is_active = false, $is_publish = false)
    {
        $inner_sql = "";
        if ($is_active) {
            $inner_sql = "and exam_group_class_batch_exams.is_active=1 ";
        }
        if ($is_publish) {
            $inner_sql .= "and exam_group_class_batch_exams.is_publish=1 ";
        }
        $sql = "SELECT exam_group_class_batch_exam_students.*,exam_group_class_batch_exams.exam_group_id,exam_group_class_batch_exams.exam,exam_group_class_batch_exams.date_from,exam_group_class_batch_exams.date_to,exam_group_class_batch_exams.description,exam_groups.name,exam_groups.exam_type FROM `exam_group_class_batch_exam_students` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exams.id=exam_group_class_batch_exam_students.exam_group_class_batch_exam_id  INNER JOIN exam_groups on exam_groups.id=exam_group_class_batch_exams.exam_group_id WHERE student_session_id=" . $this->db->escape($student_session_id) . $inner_sql . " ORDER BY id asc";

       
        $query        = $this->db->query($sql);
        $student_exam = $query->result();

        if (!empty($student_exam)) {
            foreach ($student_exam as $student_exam_key => $student_exam_value) {
                $student_exam_value->exam_result = $this->examresult_model->getStudentExamResults($student_exam_value->exam_group_class_batch_exam_id, $student_exam_value->exam_group_id, $student_exam_value->id, $student_exam_value->student_id);
            }
        }
        return $student_exam;
    }

    public function studentExams($student_session_id)
    {
        $sql = "SELECT exam_group_class_batch_exam_students.*,exam_group_class_batch_exams.id as `exam_group_class_batch_exam_id`,exam_group_class_batch_exams.exam FROM `exam_group_class_batch_exam_students` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exam_students.exam_group_class_batch_exam_id=exam_group_class_batch_exams.id WHERE student_session_id=" . $this->db->escape($student_session_id) . " and exam_group_class_batch_exams.is_active=1";

        $query        = $this->db->query($sql);
        $student_exam = $query->result();
        return $student_exam;
    }

}
