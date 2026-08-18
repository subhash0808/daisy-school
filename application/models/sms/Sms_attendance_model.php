<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sms_attendance_model extends CI_Model
{
    public function list_by_date($date)
    {
        return $this->db
            ->select('a.*, e.student_id, s.admission_no, s.first_name, s.last_name, c.name AS class_name, sec.name AS section_name')
            ->from('sms_attendance a')
            ->join('sms_enrollments e', 'e.id = a.enrollment_id')
            ->join('sms_students s', 's.id = e.student_id')
            ->join('sms_classes c', 'c.id = e.class_id')
            ->join('sms_sections sec', 'sec.id = e.section_id')
            ->where('a.att_date', $date)
            ->order_by('c.sort_order ASC, sec.name ASC, s.first_name ASC')
            ->get()
            ->result_array();
    }

    public function students_for_marking($academic_year)
    {
        return $this->db
            ->select('e.id AS enrollment_id, s.id AS student_id, s.admission_no, s.first_name, s.last_name, c.name AS class_name, sec.name AS section_name')
            ->from('sms_enrollments e')
            ->join('sms_students s', 's.id = e.student_id')
            ->join('sms_classes c', 'c.id = e.class_id')
            ->join('sms_sections sec', 'sec.id = e.section_id')
            ->where('e.academic_year', $academic_year)
            ->where('e.is_current', 1)
            ->where('s.is_active', 1)
            ->order_by('c.sort_order ASC, sec.name ASC, s.first_name ASC')
            ->get()
            ->result_array();
    }

    public function upsert_mark($enrollment_id, $date, $status, $remarks, $marked_by)
    {
        $existing = $this->db
            ->select('id')
            ->from('sms_attendance')
            ->where('enrollment_id', $enrollment_id)
            ->where('att_date', $date)
            ->limit(1)
            ->get()
            ->row_array();

        $payload = [
            'enrollment_id' => $enrollment_id,
            'att_date' => $date,
            'status' => $status,
            'remarks' => $remarks,
            'marked_by' => $marked_by,
        ];

        if ($existing) {
            $this->db->where('id', (int) $existing['id'])->update('sms_attendance', $payload);
        } else {
            $this->db->insert('sms_attendance', $payload);
        }
    }
}

