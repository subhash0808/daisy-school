<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedfee extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('smart_fee_transport', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Advanced System');
        $this->session->set_userdata('sub_menu', 'advancedfee/index');

        $filters = $this->getFilters();
        $data['title']          = 'Smart Fee + Transport Due';
        $data['classlist']      = $this->class_model->get();
        $data['filters']        = $filters;
        $data['status_options'] = $this->getStatusOptions();
        $data['sch_setting']    = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['dashboard']      = $this->studentfeemaster_model->getSmartFeeTransportDue($filters);
        $data['filter_query']   = $this->buildFilterQuery($filters);

        $this->load->view('layout/header', $data);
        $this->load->view('advancedfee/smart_due', $data);
        $this->load->view('layout/footer', $data);
    }

    public function sync_transport()
    {
        if (!$this->rbac->hasPrivilege('smart_fee_transport', 'can_add')) {
            access_denied();
        }

        $filters = array(
            'class_id'   => $this->input->post('class_id', true),
            'section_id' => $this->input->post('section_id', true),
        );

        $synced = $this->studentfeemaster_model->syncTransportFeesByFilter($filters);
        $this->session->set_flashdata('advancedfee_msg', '<div class="alert alert-success text-left">Transport fee sync completed for ' . $synced . ' student session(s).</div>');

        $query = array();
        if (!empty($filters['class_id'])) {
            $query['class_id'] = $filters['class_id'];
        }
        if (!empty($filters['section_id'])) {
            $query['section_id'] = $filters['section_id'];
        }
        $query['status'] = 'transport_due';

        redirect('advancedfee?' . http_build_query($query));
    }

    public function print_due()
    {
        if (!$this->rbac->hasPrivilege('smart_fee_transport', 'can_view')) {
            access_denied();
        }

        $filters = $this->getFilters();
        $data['title']           = 'Smart Fee + Transport Due';
        $data['filters']         = $filters;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['dashboard']       = $this->studentfeemaster_model->getSmartFeeTransportDue($filters);
        $data['generated_on']    = date('d-m-Y h:i A');

        $this->load->view('advancedfee/smart_due_print', $data);
    }

    public function export()
    {
        if (!$this->rbac->hasPrivilege('smart_fee_transport', 'can_view')) {
            access_denied();
        }

        $filters   = $this->getFilters();
        $dashboard = $this->studentfeemaster_model->getSmartFeeTransportDue($filters);
        $filename  = 'smart_fee_transport_due_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fputcsv($output, array('Admission No', 'Student', 'Class', 'Section', 'Parent Phone', 'Route', 'Bus', 'Fee Due', 'Transport Due', 'Total Due', 'Aging', 'Last Reminder', 'Reminder Count'));

        foreach ($dashboard['students'] as $student) {
            $last_reminder = !empty($student['last_reminder']) ? date('d-m-Y h:i A', strtotime($student['last_reminder']['created_at'])) : '';
            fputcsv($output, array(
                $student['admission_no'],
                trim($student['firstname'] . ' ' . $student['lastname']),
                $student['class'],
                $student['section'],
                !empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone'],
                $student['route_title'],
                $student['vehicle_no'],
                number_format((float) $student['fee_due'], 2, '.', ''),
                number_format((float) $student['transport_due'], 2, '.', ''),
                number_format((float) $student['total_due'], 2, '.', ''),
                $student['aging_label'],
                $last_reminder,
                $student['reminder_count'],
            ));
        }
        fclose($output);
        exit;
    }

    public function whatsapp_draft()
    {
        if (!$this->rbac->hasPrivilege('smart_fee_transport', 'can_view')) {
            access_denied();
        }

        $student_session_id = (int) $this->input->post('student_session_id');
        $student            = $this->studentfeemaster_model->getSmartFeeStudentDue($student_session_id);
        if (empty($student)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Student due record not found.</div>');
            redirect('advancedfee');
        }

        $phone = $this->smartFeePhone($student);
        if (empty($phone)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">Parent phone number is not available for this student.</div>');
            redirect('advancedfee');
        }

        $message    = $this->smartFeeReminderMessage($student);
        $created_by = $this->customlib->getStaffID();
        $this->studentfeemaster_model->addSmartFeeReminderLog($student_session_id, 'whatsapp_draft', 'drafted', $message, $created_by);

        redirect('https://wa.me/' . $phone . '?text=' . rawurlencode($message));
    }

    private function getFilters()
    {
        return array(
            'class_id'    => $this->input->get('class_id', true),
            'section_id'  => $this->input->get('section_id', true),
            'status'      => $this->input->get('status', true) ? $this->input->get('status', true) : 'all',
            'search_text' => trim((string) $this->input->get('search_text', true)),
        );
    }

    private function getStatusOptions()
    {
        return array(
            'all'               => 'All Students',
            'due'               => 'Any Due',
            'transport_due'     => 'Transport Due',
            'missing_transport' => 'Missing Route / Bus',
            'unsynced_transport'=> 'Transport Not Synced',
            'overdue_30'        => '31+ Days Overdue',
            'reminded_today'    => 'Reminded Today',
            'not_reminded'      => 'Due But Not Reminded',
            'paid'              => 'No Due',
        );
    }

    private function buildFilterQuery($filters)
    {
        $query = array();
        foreach ($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $query[$key] = $value;
            }
        }

        return http_build_query($query);
    }

    private function smartFeePhone($student)
    {
        $phone = !empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone'];
        $phone = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($phone) == 10) {
            $phone = '91' . $phone;
        }

        return $phone;
    }

    private function smartFeeReminderMessage($student)
    {
        $student_name    = trim($student['firstname'] . ' ' . $student['lastname']);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $total_due       = $currency_symbol . ' ' . number_format((float) $student['total_due'], 2, '.', '');
        $transport_due   = $currency_symbol . ' ' . number_format((float) $student['transport_due'], 2, '.', '');

        return 'Dear Parent, fee due for ' . $student_name . ' is ' . $total_due . '. Transport due: ' . $transport_due . '. Please clear the dues at the earliest.';
    }
}
