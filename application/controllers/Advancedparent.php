<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedparent extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('advancedparentsummary_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('ai_parent_summary', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Advanced System');
        $this->session->set_userdata('sub_menu', 'advancedparent/index');

        $filters = $this->getFilters();
        $summary = array();
        if (!empty($filters['student_session_id'])) {
            $summary = $this->advancedparentsummary_model->getSummary((int) $filters['student_session_id']);
        }

        $data['title']           = 'AI Parent Summary';
        $data['classlist']       = $this->class_model->get();
        $data['filters']         = $filters;
        $data['students']        = $this->advancedparentsummary_model->searchStudents($filters);
        $data['summary']         = $summary;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['filter_query']    = $this->buildFilterQuery($filters);

        $this->load->view('layout/header', $data);
        $this->load->view('advancedparent/summary', $data);
        $this->load->view('layout/footer', $data);
    }

    private function getFilters()
    {
        return array(
            'class_id'           => $this->input->get('class_id', true),
            'section_id'         => $this->input->get('section_id', true),
            'search_text'        => trim((string) $this->input->get('search_text', true)),
            'student_session_id' => $this->input->get('student_session_id', true),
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
