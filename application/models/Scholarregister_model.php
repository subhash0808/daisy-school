<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Scholarregister_model extends CI_Model
{
    public function getStudentByScholarNo($scholar_no)
    {
        $this->db->select("students.*, categories.category, classes.class, sections.section, student_session.id as student_session_id, student_session.session_id, sessions.session");
        $this->db->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id', 'left');
        $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
        $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
        $this->db->join('sessions', 'sessions.id = student_session.session_id', 'left');
        $this->db->join('categories', 'categories.id = students.category_id', 'left');
        $this->db->where('students.admission_no', trim($scholar_no));
        $this->db->order_by('student_session.session_id', 'DESC');
        return $this->db->get()->row_array();
    }

    public function syncEntries($student_id)
    {
        $sessions = $this->getSessionHistory($student_id);

        $row_count = 0;
        foreach ($sessions as $row) {
            $is_first_session = ($row_count == 0);
            $row_count++;

            $exists = $this->db
                ->where('student_id', $student_id)
                ->where('student_session_id', $row['student_session_id'])
                ->get('student_scholar_register_entries')
                ->row_array();

            if (!empty($exists)) {
                continue;
            }

            $class_admission_date = null;
            if ($is_first_session && !empty($row['admission_date']) && $row['admission_date'] != '0000-00-00') {
                $class_admission_date = $row['admission_date'];
            }

            $this->db->insert('student_scholar_register_entries', array(
                'student_id'            => $student_id,
                'student_session_id'    => $row['student_session_id'],
                'session_id'            => $row['session_id'],
                'class_id'              => $row['class_id'],
                'section_id'            => $row['section_id'],
                'class_admission_date'  => $class_admission_date,
                'attendance_present_days' => $row['total_attendant_lecture'],
                'attendance_total_days' => $row['total_lecture'],
                'character_particulars' => $row['discipline'],
                'created_at'            => date('Y-m-d H:i:s'),
            ));
        }
    }

    public function getEntries($student_id)
    {
        $this->db->select("sr.*, classes.class, sections.section, sessions.session");
        $this->db->from('student_scholar_register_entries sr');
        $this->db->join('classes', 'classes.id = sr.class_id', 'left');
        $this->db->join('sections', 'sections.id = sr.section_id', 'left');
        $this->db->join('sessions', 'sessions.id = sr.session_id', 'left');
        $this->db->where('sr.student_id', $student_id);
        $this->db->order_by('sr.session_id', 'ASC');
        $this->db->order_by('sr.id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function saveEntries($student_id, $entries)
    {
        if (empty($entries) || !is_array($entries)) {
            return;
        }

        foreach ($entries as $id => $row) {
            $data = array(
                'class_admission_date'    => $this->cleanDate($row, 'class_admission_date'),
                'passing_date'            => $this->cleanDate($row, 'passing_date'),
                'result_status'           => $this->cleanText($row, 'result_status', 20),
                'attendance_present_days' => $this->cleanInt($row, 'attendance_present_days'),
                'attendance_total_days'   => $this->cleanInt($row, 'attendance_total_days'),
                'exam_serial_no'          => $this->cleanText($row, 'exam_serial_no', 60),
                'character_particulars'   => $this->cleanText($row, 'character_particulars', 255),
                'principal_signature'     => $this->cleanText($row, 'principal_signature', 120),
                'remarks'                 => isset($row['remarks']) ? trim($row['remarks']) : null,
                'updated_at'              => date('Y-m-d H:i:s'),
            );

            $this->db->where('id', (int) $id);
            $this->db->where('student_id', (int) $student_id);
            $this->db->update('student_scholar_register_entries', $data);
        }
    }

    public function getTcInfo($student_id)
    {
        $this->db->select('dateofissue, reason, lastresult, iffailed, workingdays, presentdays, generalconduct');
        $this->db->from('student_tc');
        $this->db->where('student_id', $student_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->row_array();
    }

    private function getSessionHistory($student_id)
    {
        $this->db->select("student_session.id as student_session_id, student_session.session_id, student_session.class_id, student_session.section_id, student_session.total_lecture, student_session.total_attendant_lecture, student_session.discipline, students.admission_date");
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_session.student_id', $student_id);
        $this->db->order_by('student_session.session_id', 'ASC');
        return $this->db->get()->result_array();
    }

    private function cleanDate($row, $key)
    {
        if (empty($row[$key])) {
            return null;
        }

        return date('Y-m-d', strtotime($row[$key]));
    }

    private function cleanInt($row, $key)
    {
        if (!isset($row[$key]) || $row[$key] === '') {
            return null;
        }

        return (int) $row[$key];
    }

    private function cleanText($row, $key, $length)
    {
        if (!isset($row[$key])) {
            return null;
        }

        return substr(trim($row[$key]), 0, $length);
    }
}
