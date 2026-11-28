<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Deploymenthealth extends Admin_Controller
{
    public function index()
    {
        if (!$this->rbac->hasPrivilege('superadmin')) {
            access_denied();
        }
        if ($this->input->get('database') !== null) {
            redirect('admin/deploymenthealth');
        }
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'admin/deploymenthealth/index');
        $this->load->library('Exam_deployment_health');
        $data = array('title' => 'Deployment Health', 'report' => null, 'page_error' => '');
        $oldDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        try {
            $identity = $this->db->query('SELECT DATABASE() AS name');
            if ($identity === false || $identity->row('name') !== (string) $this->db->database) {
                throw new RuntimeException('Connected database differs from the school configuration.');
            }
            $data['report'] = $this->exam_deployment_health->inspect($this->db, FCPATH);
        } catch (Throwable $error) {
            log_message('error', 'Exam deployment health check failed: ' . $error->getMessage());
            $data['page_error'] = 'The health check could not complete. Review this school database connection and the application error log.';
        }
        $this->db->db_debug = $oldDebug;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/deploymenthealth/index', $data);
        $this->load->view('layout/footer', $data);
    }
}
