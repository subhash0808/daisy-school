<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Students extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        $rows = $this->db->from('sms_students')->order_by('id', 'DESC')->get()->result_array();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'ok', 'data' => $rows]));
    }

    public function show($id)
    {
        $id = (int) $id;
        $row = $this->db->from('sms_students')->where('id', $id)->limit(1)->get()->row_array();
        if (!$row) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Not found']));
            return;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'ok', 'data' => $row]));
    }
}

