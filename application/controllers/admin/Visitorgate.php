<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Visitorgate extends Admin_Controller
{
    private $storage_root;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Visitor_gate_model');
        $this->storage_root = APPPATH . 'storage/visitor_gate/';
    }

    public function index()
    {
        $this->require_privilege('can_view');
        $this->session->set_userdata('top_menu', 'front_office');
        $this->session->set_userdata('sub_menu', 'admin/visitorgate');

        $token = $this->Visitor_gate_model->ensure_public_token();
        $filters = $this->filters();
        $data = array(
            'settings' => $this->Visitor_gate_model->get_settings(),
            'gate_url' => site_url('visitor/gate/' . $token),
            'filters' => $filters,
            'passes' => $this->Visitor_gate_model->get_report($filters),
            'summary' => $this->Visitor_gate_model->get_summary($filters),
            'can_edit' => $this->rbac->hasPrivilege('visitor_gate_pass', 'can_edit'),
        );

        $this->load->view('layout/header');
        $this->load->view('admin/frontoffice/visitor_gate_index', $data);
        $this->load->view('layout/footer');
    }

    public function settings()
    {
        $this->require_privilege('can_edit');
        if (strtoupper($this->input->method()) !== 'POST') show_404();

        $data = array(
            'is_enabled' => $this->input->post('is_enabled') ? 1 : 0,
            'require_approval' => $this->input->post('require_approval') ? 1 : 0,
            'allow_id_proof_upload' => $this->input->post('allow_id_proof_upload') ? 1 : 0,
        );
        if ($this->input->post('regenerate_token')) {
            $data['public_token'] = bin2hex(random_bytes(32));
        }
        $this->Visitor_gate_model->save_settings($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Visitor gate settings updated.</div>');
        redirect('admin/visitorgate');
    }

    public function transition($id)
    {
        $this->require_privilege('can_edit');
        if (strtoupper($this->input->method()) !== 'POST') show_404();

        $admin = $this->session->userdata('admin');
        $ok = $this->Visitor_gate_model->transition(
            (int) $id,
            (string) $this->input->post('action', true),
            isset($admin['id']) ? (int) $admin['id'] : 0,
            (string) $this->input->post('reason', true)
        );
        $this->session->set_flashdata('msg', $ok
            ? '<div class="alert alert-success">Gate pass status updated.</div>'
            : '<div class="alert alert-warning">This action is not valid for the current status.</div>');
        redirect('admin/visitorgate');
    }

    public function pass($id)
    {
        $this->require_privilege('can_view');
        $pass = $this->Visitor_gate_model->get_by_id((int) $id);
        if (!$pass) show_404();
        $this->load->view('admin/frontoffice/visitor_gate_pass_print', array(
            'pass' => $pass,
            'school' => $this->setting_model->getSetting(),
        ));
    }

    public function report()
    {
        $this->require_privilege('can_view');
        $filters = $this->filters();
        $this->load->view('admin/frontoffice/visitor_gate_report_print', array(
            'passes' => $this->Visitor_gate_model->get_report($filters),
            'summary' => $this->Visitor_gate_model->get_summary($filters),
            'filters' => $filters,
            'school' => $this->setting_model->getSetting(),
        ));
    }

    public function qr()
    {
        $this->require_privilege('can_view');
        $token = $this->Visitor_gate_model->ensure_public_token();
        $this->load->view('admin/frontoffice/visitor_gate_qr_print', array(
            'gate_url' => site_url('visitor/gate/' . $token),
            'school' => $this->setting_model->getSetting(),
        ));
    }

    public function document($id, $type)
    {
        $this->require_privilege('can_view');
        if (!in_array($type, array('signature', 'idproof'), true)) show_404();
        $pass = $this->Visitor_gate_model->get_by_id((int) $id);
        $field = $type === 'signature' ? 'signature_file' : 'id_proof_file';
        if (!$pass || empty($pass[$field])) show_404();

        $root = realpath($this->storage_root);
        $file = realpath($this->storage_root . str_replace(array('../', '..\\'), '', $pass[$field]));
        if (!$root || !$file || strpos($file, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) show_404();

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);
        $this->output
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_header('Content-Disposition: inline; filename="' . basename($file) . '"')
            ->set_content_type($mime)
            ->set_output(file_get_contents($file));
    }

    private function filters()
    {
        $from = $this->valid_date($this->input->get('from_date'));
        $to = $this->valid_date($this->input->get('to_date'));
        $preset = (string) $this->input->get('preset', true);
        if (!$from && !$to && $preset) {
            if ($preset === 'today') { $from = $to = date('Y-m-d'); }
            if ($preset === 'month') { $from = date('Y-m-01'); $to = date('Y-m-t'); }
            if ($preset === 'year') { $from = date('Y-01-01'); $to = date('Y-12-31'); }
        }
        $status = (string) $this->input->get('status', true);
        if (!in_array($status, array('pending','approved','inside','checked_out','rejected'), true)) $status = '';
        return array(
            'from_date' => $from,
            'to_date' => $to,
            'status' => $status,
            'keyword' => substr(trim((string) $this->input->get('keyword', true)), 0, 100),
            'preset' => $preset,
        );
    }

    private function valid_date($date)
    {
        $date = (string) $date;
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date ? $date : '';
    }

    private function require_privilege($permission)
    {
        if (!$this->rbac->hasPrivilege('visitor_gate_pass', $permission)) access_denied();
    }
}
