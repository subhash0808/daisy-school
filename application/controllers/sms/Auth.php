<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Auth extends Sms_Controller
{
    public function login()
    {
        if ($this->session->userdata('sms_user')) {
            $u = $this->session->userdata('sms_user');
            $rc = is_array($u) && isset($u['role_code']) ? $u['role_code'] : null;
            redirect($rc === 'admin' ? 'sms/dashboard' : 'sms/home');
            return;
        }

        $data = [
            'sms_title' => 'Admin Login - SMS v1',
            'error' => $this->session->flashdata('sms_error'),
            'success' => $this->session->flashdata('sms_success'),
        ];

        if ($this->input->method(true) !== 'POST') {
            $this->render_auth('sms/auth/login', $data);
            return;
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() === false) {
            $data['error'] = validation_errors();
            $this->render_auth('sms/auth/login', $data);
            return;
        }

        $this->load->model('sms/Sms_user_model', 'sms_users');
        $user = $this->sms_users->find_by_username((string) $this->input->post('username', true));

        if (!$user || !(bool) ($user['is_active'] ?? 0) || !password_verify((string) $this->input->post('password', true), (string) $user['password_hash'])) {
            $this->session->set_flashdata('sms_error', 'Invalid credentials.');
            redirect('sms/login');
            return;
        }

        $this->sms_users->update_last_login((int) $user['id']);

        $this->session->set_userdata('sms_user', [
            'id' => (int) $user['id'],
            'role_code' => (string) $user['role_code'],
            'full_name' => (string) $user['full_name'],
            'username' => (string) $user['username'],
        ]);

        redirect($user['role_code'] === 'admin' ? 'sms/dashboard' : 'sms/home');
    }

    public function logout()
    {
        $this->session->unset_userdata('sms_user');
        $this->session->set_flashdata('sms_success', 'Logged out.');
        redirect('sms/login');
    }
}

