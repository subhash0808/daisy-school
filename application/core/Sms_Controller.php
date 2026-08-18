<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sms_Controller extends CI_Controller
{
    protected $sms_user = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'security']);
        $this->load->library(['session', 'form_validation']);
        $this->load->database();
    }

    /**
     * @param string|array|null $required_role_code
     *   - string: required single role code (e.g. 'admin')
     *   - array: allowed role codes (e.g. ['admin','teacher'])
     *   - null/empty: any logged-in user is allowed
     */
    protected function require_login($required_role_code = 'admin')
    {
        $user = $this->session->userdata('sms_user');

        if (empty($user) || empty($user['id'])) {
            $this->session->set_flashdata('sms_error', 'Please login.');
            redirect('sms/login');
            return;
        }

        $role_code = isset($user['role_code']) ? $user['role_code'] : null;
        if (!empty($required_role_code)) {
            if (is_array($required_role_code)) {
                if (!in_array($role_code, $required_role_code, true)) {
                    show_error('Unauthorized', 403);
                    return;
                }
            } else {
                if ($role_code !== $required_role_code) {
                    show_error('Unauthorized', 403);
                    return;
                }
            }
        }

        $this->sms_user = $user;
    }

    protected function render($view, $data = array())
    {
        $data['sms_user'] = $this->session->userdata('sms_user');
        $data['sms_title'] = isset($data['sms_title']) ? $data['sms_title'] : 'School Management (SMS v1)';

        $this->load->view('sms/layout/header', $data);
        $this->load->view('sms/layout/nav', $data);
        $this->load->view($view, $data);
        $this->load->view('sms/layout/footer', $data);
    }

    protected function render_auth($view, $data = array())
    {
        $data['sms_title'] = isset($data['sms_title']) ? $data['sms_title'] : 'Login - SMS v1';
        $this->load->view('sms/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('sms/layout/footer', $data);
    }
}

