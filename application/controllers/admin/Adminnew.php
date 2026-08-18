<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Adminnew extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("classteacher_model");
        $this->load->model("Staff_model");
        $this->load->model("Hr_dashboard_model");
        $this->load->library('Enc_lib');
        $this->sch_setting_detail = $this->setting_model->getSetting();

    }

    public function unauthorized()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('unauthorized', $data);
        $this->load->view('layout/footer', $data);
    }
    // DAILY WORK
    public function front_office()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/front_office_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
        public function communicate()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/communicate_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
        public function download_center()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/download_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }


    // Important Links
        public function student_informations()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/student_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
    public function human_resources()
    {
        if (!$this->rbac->hasPrivilege('hr_dashboard', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/adminnew/human_resources');

        $attendance_date = $this->input->get('attendance_date', true);
        if (!$this->is_valid_date($attendance_date)) {
            $attendance_date = date('Y-m-d');
        }

        $months = array(
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        );
        $default_payroll_time = strtotime('first day of last month');
        $payroll_month = $this->input->get('payroll_month', true);
        if (!in_array($payroll_month, $months, true)) {
            $payroll_month = date('F', $default_payroll_time);
        }

        $payroll_year = (int) $this->input->get('payroll_year');
        if ($payroll_year < 2000 || $payroll_year > 2100) {
            $payroll_year = (int) date('Y', $default_payroll_time);
        }

        $data = $this->Hr_dashboard_model->get_dashboard_data(
            $attendance_date,
            $payroll_month,
            $payroll_year
        );
        $data['attendance_date'] = $attendance_date;
        $data['payroll_month'] = $payroll_month;
        $data['payroll_year'] = $payroll_year;
        $data['months'] = $months;
        $data['school'] = $this->sch_setting_detail;
        $data['title'] = 'HR Command Center';

        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/human_resource_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    private function is_valid_date($date)
    {
        if (!is_string($date) || $date === '') {
            return false;
        }

        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date;
    }
    // ACADEMICS
        public function examations()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/exmation_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
    public function online_examations()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/online_exmation_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
        public function academics()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/academic_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
            public function certificates()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/certificate_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
    // Other Services
        public function transport()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/transport_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

            public function hostel()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/hostel_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

                public function library()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/library_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
                public function inventory()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/inventory_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
    public function report()
    {
        $data = array();
        $this->load->view('layout/header', $data);
        $this->load->view('admin/custom_dashboard/report_dashboard', $data);
        $this->load->view('layout/footer', $data);
    }



}
