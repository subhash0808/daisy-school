<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    /**
     * This funtion takes id as a parameter and will fetch the record.
     * If id is not provided, then it will fetch all the records form the table.
     * @param int $id
     * @return mixed
     */
    public function get($id = null) {
        $this->db->select()->from('exam_results');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('exam_results');
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('exam_results', $data);
        } else {
            $this->db->insert('exam_results', $data);
            return $this->db->insert_id();
        }
    }

    public function add_exam_result($data) {
        $this->db->where('exam_schedule_id', $data['exam_schedule_id']);
        $this->db->where('student_id', $data['student_id']);
        $q = $this->db->get('exam_results');
        $result = $q->row();
        if ($q->num_rows() > 0) {
            $this->db->where('id', $result->id);
            $this->db->update('exam_results', $data);
            if ($result->get_marks != $data['get_marks']) {
                return $result->id;
            }
        } else {
            $this->db->insert('exam_results', $data);
            $insert_id = $this->db->insert_id();
            return $insert_id;
        }
        return false;
    }

    public function get_exam_result($exam_schedule_id = null, $student_id = null) {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            $obj = new stdClass();
            $obj->attendence = 'pre';
            $obj->get_marks = "0.00";
            return $obj;
        }
    }

    public function get_result($exam_schedule_id = null, $student_id = null) {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            
        }
    }

    public function checkexamresultpreparebyexam($exam_id, $class_id, $section_id) {
        $query = $this->db->query("SELECT count(*) `counter` FROM `exam_results`,exam_schedules,student_session WHERE exam_results.exam_schedule_id=exam_schedules.id and student_session.student_id=exam_results.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id=" . $this->db->escape($exam_id));
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
        return $query->result_array();
    }

    public function getStudentExamResultByStudent($exam_id, $student_id, $exam_schedule) {
        $sql = "SELECT exam_schedules.id as `exam_schedules_id`,exam_results.id as `exam_results_id`,exam_schedules.exam_id,exam_schedules.date_of_exam,exam_schedules.full_marks,exam_schedules.passing_marks,exam_results.student_id,exam_results.get_marks,students.firstname,students.lastname,students.guardian_phone,students.email ,exams.name as `exam_name` FROM `exam_schedules` INNER JOIN exams on exams.id=exam_schedules.exam_id INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN students on students.id=exam_results.student_id WHERE exam_schedules.session_id =" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id =" . $this->db->escape($exam_id) . " and exam_results.student_id =" . $this->db->escape($student_id) . " and exam_schedules.id in (" . $exam_schedule . ") ORDER BY `exam_results`.`id` ASC";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getExamResults($exam_id, $post_exam_group_id, $students) {

        $result = array('exam_connection' => 0, 'students' => array(), 'exams' => array(), 'exam_connection_list' => array());
        $exam_connection = false;
        $exam_connections = $this->examgroup_model->getExamGroupConnectionList($post_exam_group_id);
        if (!empty($exam_connections)) {
            $lastkey = key(array_slice($exam_connections, -1, 1, true));
            if ($exam_connections[$lastkey]->exam_group_class_batch_exams_id == $exam_id) {
                $exam_connection = true;
                $result['exam_connection'] = 1;
            }
        }
        $result['exam_connection_list'] = $exam_connections;

        foreach ($students as $student_key => $student_value) {
            // print_r($students);
            $student = $this->examstudent_model->getStudentdetailByExam($student_value,$exam_id);
            $student['exam_result'] = array();
            if ($exam_connection) {
                foreach ($exam_connections as $exam_connection_key => $exam_connection_value) {
                    $exam_group_class_batch_exam_student = $this->examstudent_model->getStudentByExamAndStudentID($student_value, $exam_connection_value->exam_group_class_batch_exams_id);

                    $exam = $this->examgroup_model->getExamByID($exam_connection_value->exam_group_class_batch_exams_id);

                     $student['exam_result']['exam_roll_no_' . $exam_connection_value->exam_group_class_batch_exams_id]=$exam_group_class_batch_exam_student->roll_no;


                    $student['exam_result']['exam_result_' . $exam_connection_value->exam_group_class_batch_exams_id] = $this->getStudentResultByExam($exam_connection_value->exam_group_class_batch_exams_id, $exam_group_class_batch_exam_student->id);


                    $result['exams']['exam_' . $exam_connection_value->exam_group_class_batch_exams_id] = $exam;
                }
                $result['students'][] = $student;
            } else {
                $exam_group_class_batch_exam_student = $this->examstudent_model->getStudentByExamAndStudentID($student_value, $exam_id);
                $student['exam_roll_no'] = $exam_group_class_batch_exam_student->roll_no;
                $student['exam_result'] = $this->getStudentResultByExam($exam_id, $exam_group_class_batch_exam_student->id);
                $result['students'][] = $student;
            }
        }

        return $result;
    }

    public function getStudentResultByExam($exam_id, $student_id) {
        return $this->db
            ->select('exam_group_class_batch_exam_subjects.*, exam_group_exam_results.id AS exam_group_exam_results_id, exam_group_exam_results.exam_group_class_batch_exam_subject_id, exam_group_exam_results.attendence, exam_group_exam_results.get_marks, exam_group_exam_results.theory_marks, exam_group_exam_results.practical_marks, exam_group_exam_results.grade_value, exam_group_exam_results.note, subjects.name, subjects.code, subjects.type AS subject_type, subjects.result_category')
            ->from('exam_group_class_batch_exam_subjects')
            ->join('exam_group_exam_results', 'exam_group_exam_results.exam_group_class_batch_exam_subject_id = exam_group_class_batch_exam_subjects.id')
            ->join('exam_group_class_batch_exam_students', 'exam_group_exam_results.exam_group_class_batch_exam_student_id = exam_group_class_batch_exam_students.id')
            ->join('subjects', 'subjects.id = exam_group_class_batch_exam_subjects.subject_id')
            ->where('exam_group_class_batch_exam_students.id', (int) $student_id)
            ->where('exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id', (int) $exam_id)
            ->order_by('CASE WHEN exam_group_class_batch_exam_subjects.subject_order > 0 THEN exam_group_class_batch_exam_subjects.subject_order ELSE 2147483647 END', '', false)
            ->order_by('exam_group_class_batch_exam_subjects.id', 'ASC')
            ->get()
            ->result();
    }
    
     public function getStudentResultByExam2($exam_id, $student_id) {
        return $this->db
            ->select('exam_group_class_batch_exam_students.id AS exam_student_id, exam_group_class_batch_exam_subjects.*, exam_group_exam_results.id AS exam_group_exam_results_id, exam_group_exam_results.exam_group_class_batch_exam_subject_id, exam_group_exam_results.attendence, exam_group_exam_results.get_marks, exam_group_exam_results.theory_marks, exam_group_exam_results.practical_marks, exam_group_exam_results.grade_value, exam_group_exam_results.note, subjects.name, subjects.code, subjects.type AS subject_type, subjects.result_category')
            ->from('exam_group_class_batch_exam_subjects')
            ->join('exam_group_exam_results', 'exam_group_exam_results.exam_group_class_batch_exam_subject_id = exam_group_class_batch_exam_subjects.id')
            ->join('exam_group_class_batch_exam_students', 'exam_group_exam_results.exam_group_class_batch_exam_student_id = exam_group_class_batch_exam_students.id')
            ->join('student_session', 'student_session.id = exam_group_class_batch_exam_students.student_session_id')
            ->join('subjects', 'subjects.id = exam_group_class_batch_exam_subjects.subject_id')
            ->where('exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id', (int) $exam_id)
            ->where('student_session.student_id', (int) $student_id)
            ->order_by('CASE WHEN exam_group_class_batch_exam_subjects.subject_order > 0 THEN exam_group_class_batch_exam_subjects.subject_order ELSE 2147483647 END', '', false)
            ->order_by('exam_group_class_batch_exam_subjects.id', 'ASC')
            ->get()
            ->result();
    }

    public function getResultSettings($session_id, $class_id = 0, $section_id = 0)
    {
        if (!$this->db->table_exists('exam_result_settings')) {
            return array();
        }

        $sql = "SELECT * FROM exam_result_settings
                WHERE session_id = ?
                  AND (class_id = ? OR class_id = 0)
                  AND (section_id = ? OR section_id = 0)
                ORDER BY (class_id = ?) DESC, (section_id = ?) DESC, id DESC
                LIMIT 1";
        $row = $this->db->query($sql, array((int) $session_id, (int) $class_id, (int) $section_id, (int) $class_id, (int) $section_id))->row_array();
        return empty($row) ? array() : $row;
    }

    public function saveResultSettings($data)
    {
        $this->db->where('session_id', $data['session_id']);
        $this->db->where('class_id', $data['class_id']);
        $this->db->where('section_id', $data['section_id']);
        $existing = $this->db->get('exam_result_settings')->row_array();

        if (!empty($existing)) {
            unset($data['created_by']);
            $this->db->where('id', $existing['id'])->update('exam_result_settings', $data);
            return (int) $existing['id'];
        }

        $this->db->insert('exam_result_settings', $data);
        return (int) $this->db->insert_id();
    }

    public function saveResultSnapshots($snapshots, $audit_context)
    {
        $this->db->trans_begin();

        foreach ($snapshots as $snapshot) {
            $this->db->where('session_id', $snapshot['session_id']);
            $this->db->where('exam_id', $snapshot['exam_id']);
            $this->db->where('class_id', $snapshot['class_id']);
            $this->db->where('section_id', $snapshot['section_id']);
            $this->db->where('student_session_id', $snapshot['student_session_id']);
            $existing = $this->db->get('exam_result_snapshots')->row_array();

            if (!empty($existing)) {
                $snapshot['generation_count'] = ((int) $existing['generation_count']) + 1;
                $this->db->where('id', $existing['id'])->update('exam_result_snapshots', $snapshot);
                $snapshot_id = (int) $existing['id'];
            } else {
                $this->db->insert('exam_result_snapshots', $snapshot);
                $snapshot_id = (int) $this->db->insert_id();
            }

            $this->db->insert('exam_result_audit_log', array(
                'session_id'         => $snapshot['session_id'],
                'exam_id'            => $snapshot['exam_id'],
                'student_session_id' => $snapshot['student_session_id'],
                'action'             => 'result_generated',
                'entity_type'        => 'exam_result_snapshots',
                'entity_id'          => $snapshot_id,
                'old_values'         => empty($existing) ? null : json_encode($existing),
                'new_values'         => json_encode($snapshot),
                'user_id'            => isset($audit_context['user_id']) ? $audit_context['user_id'] : null,
                'ip_address'         => isset($audit_context['ip_address']) ? $audit_context['ip_address'] : null,
            ));
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function getStudentSessionScope($student_session_id)
    {
        return $this->db
            ->select('id, student_id, session_id, class_id, section_id')
            ->where('id', (int) $student_session_id)
            ->get('student_session')
            ->row_array();
    }

    public function getSchoolResultSummary($session_id, $exam_id)
    {
        if (!$this->db->table_exists('exam_result_snapshots')) {
            return array();
        }

        return $this->db
            ->select('exam_result_snapshots.class_id, exam_result_snapshots.section_id, classes.class AS class_name, sections.section AS section_name')
            ->select('COUNT(exam_result_snapshots.id) AS total_students', false)
            ->select("SUM(CASE WHEN LOWER(exam_result_snapshots.result_status) = 'pass' THEN 1 ELSE 0 END) AS pass_count", false)
            ->select("SUM(CASE WHEN LOWER(exam_result_snapshots.result_status) = 'supplementary' THEN 1 ELSE 0 END) AS supplementary_count", false)
            ->select("SUM(CASE WHEN LOWER(exam_result_snapshots.result_status) = 'fail' THEN 1 ELSE 0 END) AS fail_count", false)
            ->select("SUM(CASE WHEN LOWER(exam_result_snapshots.result_status) = 'pending' THEN 1 ELSE 0 END) AS pending_count", false)
            ->select('ROUND(AVG(exam_result_snapshots.percentage), 2) AS average_percentage', false)
            ->from('exam_result_snapshots')
            ->join('classes', 'classes.id = exam_result_snapshots.class_id')
            ->join('sections', 'sections.id = exam_result_snapshots.section_id')
            ->where('exam_result_snapshots.session_id', (int) $session_id)
            ->where('exam_result_snapshots.exam_id', (int) $exam_id)
            ->group_by(array(
                'exam_result_snapshots.class_id',
                'exam_result_snapshots.section_id',
                'classes.class',
                'sections.section',
            ))
            ->order_by('class_name', 'ASC')
            ->order_by('section_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function getStudentExamResults($exam_id, $post_exam_group_id, $exam_group_class_batch_exam_student_id, $student_id) {

        $result = array('exam_connection' => 0, 'result' => array(), 'exams' => array(), 'exam_connection_list' => array());
        $exam_connection = false;
        $exam_connections = $this->examgroup_model->getExamGroupConnectionList($post_exam_group_id);
        if (!empty($exam_connections)) {
            $lastkey = key(array_slice($exam_connections, -1, 1, true));
            if ($exam_connections[$lastkey]->exam_group_class_batch_exams_id == $exam_id) {
                $exam_connection = true;
                $result['exam_connection'] = 1;
            }
        }
        $result['exam_connection_list'] = $exam_connections;
        if ($exam_connection) {
            $new_array = array();
            foreach ($exam_connections as $exam_connection_key => $exam_connection_value) {

                $exam_group_class_batch_exam_student = $this->examstudent_model->getStudentByExamAndStudentID($student_id, $exam_connection_value->exam_group_class_batch_exams_id);
                $exam = $this->examgroup_model->getExamByID($exam_connection_value->exam_group_class_batch_exams_id);
                $result['exam_result']['exam_result_' . $exam_connection_value->exam_group_class_batch_exams_id] = $this->getStudentResultByExam($exam_connection_value->exam_group_class_batch_exams_id, $exam_group_class_batch_exam_student->id);
                $result['exams']['exam_' . $exam_connection_value->exam_group_class_batch_exams_id] = $exam;
            }
//            $result['result'] = $new_array;
        } else {

            $result['exam_connection_list'] = $exam_connections;

            $result['result'] = $this->getStudentResultByExam($exam_id, $exam_group_class_batch_exam_student_id);
        }

        return $result;
    }

}
