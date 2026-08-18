<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedfinance extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('advancedfinance_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('ai_finance_dashboard', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Account');
        $this->session->set_userdata('sub_menu', 'account/ai_dashboard');

        $filters = $this->getFilters();
        $dashboard = $this->advancedfinance_model->getDashboard($filters);

        $data['title']           = 'AI Finance Dashboard';
        $data['classlist']       = $this->class_model->get();
        $data['filters']         = $dashboard['filters'];
        $data['dashboard']       = $dashboard;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['filter_query']    = $this->buildFilterQuery($dashboard['filters']);

        $this->load->view('layout/header', $data);
        $this->load->view('advancedfinance/dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    private function getFilters()
    {
        return array(
            'date_from'  => $this->input->get('date_from', true) ? $this->input->get('date_from', true) : date('Y-m-01'),
            'date_to'    => $this->input->get('date_to', true) ? $this->input->get('date_to', true) : date('Y-m-d'),
            'class_id'   => $this->input->get('class_id', true),
            'section_id' => $this->input->get('section_id', true),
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
