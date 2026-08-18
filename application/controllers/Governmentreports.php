<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Governmentreports extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('governmentreports_model');
        $this->load->model('class_model');
        $this->load->model('section_model');
        $this->load->model('category_model');
    }

    public function index()
    {
        $this->age_wise();
    }

    public function age_wise()
    {
        $this->renderReport('age_wise');
    }

    public function category_wise()
    {
        $this->renderReport('category_wise');
    }

    public function pen_apaar_missing()
    {
        $this->renderReport('pen_apaar_missing');
    }

    public function samagra_missing()
    {
        $this->renderReport('samagra_missing');
    }

    public function aadhaar_mismatch()
    {
        $this->renderReport('aadhaar_mismatch');
    }

    public function portal_export()
    {
        $this->renderReport('portal_export');
    }

    public function export($type = 'portal_export')
    {
        if (!$this->canViewReports()) {
            access_denied();
        }

        $type = $this->normalizeType($type);
        $rows = $this->governmentreports_model->getExportRows($type, $this->getFilters());
        $filename = 'government_' . $type . '_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        if (empty($rows)) {
            fputcsv($output, array('No data found'));
            fclose($output);
            exit;
        }

        fputcsv($output, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($output, array_values($row));
        }
        fclose($output);
        exit;
    }

    private function renderReport($type)
    {
        if (!$this->canViewReports()) {
            access_denied();
        }

        $type = $this->normalizeType($type);
        $filters = $this->getFilters();

        $this->session->set_userdata('top_menu', 'Advanced System');
        $this->session->set_userdata('sub_menu', 'governmentreports/index');

        $data['title']        = 'Government Reports';
        $data['active_type']  = $type;
        $data['report_types'] = $this->getReportTypes();
        $data['filters']      = $filters;
        $data['classlist']    = $this->class_model->get();
        $data['sectionlist']  = $this->section_model->get();
        $data['categorylist'] = $this->category_model->get();
        $data['sch_setting']  = $this->sch_setting_detail;
        $data['dashboard']    = $this->governmentreports_model->getDashboard($filters);
        $data['filter_query'] = $this->buildFilterQuery($filters);

        $this->load->view('layout/header', $data);
        $this->load->view('governmentreports/reports', $data);
        $this->load->view('layout/footer', $data);
    }

    private function getFilters()
    {
        $as_on = $this->input->get('as_on', true);
        if (empty($as_on) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $as_on)) {
            $as_on = date('Y-m-d');
        }

        return array(
            'class_id'    => $this->input->get('class_id', true),
            'section_id'  => $this->input->get('section_id', true),
            'category_id' => $this->input->get('category_id', true),
            'gender'      => $this->input->get('gender', true),
            'as_on'       => $as_on,
            'search_text' => trim((string) $this->input->get('search_text', true)),
        );
    }

    private function getReportTypes()
    {
        return array(
            'age_wise'          => array('label' => 'Age-wise Enrollment', 'url' => 'governmentreports/age_wise', 'icon' => 'fa-birthday-cake'),
            'category_wise'     => array('label' => 'Category-wise Enrollment', 'url' => 'governmentreports/category_wise', 'icon' => 'fa-users'),
            'pen_apaar_missing' => array('label' => 'PEN/APAAR Missing', 'url' => 'governmentreports/pen_apaar_missing', 'icon' => 'fa-id-card-o'),
            'samagra_missing'   => array('label' => 'Samagra Missing', 'url' => 'governmentreports/samagra_missing', 'icon' => 'fa-list-alt'),
            'aadhaar_mismatch'  => array('label' => 'Aadhaar Review', 'url' => 'governmentreports/aadhaar_mismatch', 'icon' => 'fa-exclamation-triangle'),
            'portal_export'     => array('label' => 'Portal Export Ready', 'url' => 'governmentreports/portal_export', 'icon' => 'fa-download'),
        );
    }

    private function normalizeType($type)
    {
        $types = array_keys($this->getReportTypes());
        return in_array($type, $types, true) ? $type : 'age_wise';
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

    private function canViewReports()
    {
        return $this->rbac->hasPrivilege('government_reports', 'can_view');
    }
}
