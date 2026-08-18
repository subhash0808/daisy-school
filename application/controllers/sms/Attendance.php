<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Attendance extends Sms_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sms/Sms_attendance_model', 'att');
    }

    public function index()
    {
        $this->require_login('admin');

        $date = (string) ($this->input->get('date', true) ?: date('Y-m-d'));
        $data = [
            'sms_title' => 'Attendance - SMS v1',
            'date' => $date,
            'list' => $this->att->list_by_date($date),
            'success' => $this->session->flashdata('sms_success'),
            'error' => $this->session->flashdata('sms_error'),
        ];

        $this->render('sms/admin/attendance/index', $data);
    }

    public function mark()
    {
        $this->require_login('admin');

        $academic_year = (string) ($this->input->get('year', true) ?: '2025-2026');
        $date = (string) ($this->input->get('date', true) ?: date('Y-m-d'));

        if ($this->input->method(true) === 'POST') {
            $enrollment_ids = (array) $this->input->post('enrollment_id');
            $statuses = (array) $this->input->post('status');
            $remarks = (array) $this->input->post('remarks');

            foreach ($enrollment_ids as $i => $eid) {
                $st = $statuses[$i] ?? 'Present';
                $rm = $remarks[$i] ?? null;
                if ($eid) {
                    $this->att->upsert_mark((int) $eid, $date, (string) $st, $rm ? (string) $rm : null, (int) ($this->sms_user['id'] ?? 0));
                }
            }

            $this->session->set_flashdata('sms_success', 'Attendance saved for ' . $date . '.');
            redirect('sms/attendance?date=' . urlencode($date));
            return;
        }

        $students = $this->att->students_for_marking($academic_year);

        // Prefill existing marks for date
        $existing = $this->db->select('enrollment_id,status,remarks')
            ->from('sms_attendance')
            ->where('att_date', $date)
            ->get()
            ->result_array();
        $map = [];
        foreach ($existing as $e) {
            $map[(int)$e['enrollment_id']] = $e;
        }

        $this->render('sms/admin/attendance/mark', [
            'sms_title' => 'Mark Attendance - SMS v1',
            'academic_year' => $academic_year,
            'date' => $date,
            'students' => $students,
            'existing_map' => $map,
        ]);
    }
}

