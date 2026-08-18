<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedrisk extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('advancedrisk_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_attendance_risk', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Advanced System');
        $this->session->set_userdata('sub_menu', 'advancedrisk/index');

        $filters = $this->getFilters();
        $data['title']           = 'Exam/Attendance Risk Dashboard';
        $data['classlist']       = $this->class_model->get();
        $data['filters']         = $filters;
        $data['risk_options']    = $this->getRiskOptions();
        $data['dashboard']       = $this->advancedrisk_model->getDashboard($filters);
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['filter_query']    = $this->buildFilterQuery($filters);

        $this->load->view('layout/header', $data);
        $this->load->view('advancedrisk/dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    private function getFilters()
    {
        return array(
            'class_id'    => $this->input->get('class_id', true),
            'section_id'  => $this->input->get('section_id', true),
            'risk'        => $this->input->get('risk', true) ? $this->input->get('risk', true) : 'all',
            'search_text' => trim((string) $this->input->get('search_text', true)),
        );
    }

    private function getRiskOptions()
    {
        return array(
            'all'              => 'All Students',
            'high'             => 'High Attention',
            'followup'         => 'Needs Follow-up',
            'low_attendance'   => 'Low Attendance',
            'exam_weak'        => 'Exam Weak',
            'homework_pending' => 'Homework Pending',
            'fee_due'          => 'Fee Due',
            'missing_data'     => 'Missing Data',
            'stable'           => 'Stable',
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
}
