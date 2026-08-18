<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Home extends Sms_Controller
{
    public function index()
    {
        $this->require_login(null); // any logged-in role

        $role = (string) ($this->sms_user['role_code'] ?? '');

        if ($role === 'admin') {
            redirect('sms/dashboard');
            return;
        }

        $data = [
            'sms_title' => ucfirst($role) . ' Home - SMS v1',
        ];

        if ($role === 'teacher') {
            $this->render('sms/teacher/home', $data);
            return;
        }

        if ($role === 'student') {
            $this->render('sms/student/home', $data);
            return;
        }

        // Unknown role: block by default.
        show_error('Unauthorized', 403);
    }
}

