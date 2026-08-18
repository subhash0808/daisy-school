<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Setup extends Sms_Controller
{
    public function index()
    {
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
            show_404();
            return;
        }

        $this->load->model('sms/Sms_user_model', 'sms_users');

        $this->sms_users->ensure_user('admin', 'admin', 'admin123', 'Admin User');
        $this->sms_users->ensure_user('teacher', 'teacher', 'teacher123', 'Teacher User');
        $this->sms_users->ensure_user('student', 'student', 'student123', 'Student User');

        echo "Setup Success ✅";
    }
}