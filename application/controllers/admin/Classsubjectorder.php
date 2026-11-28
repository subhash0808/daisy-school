<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Classsubjectorder extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Classsubjectorder_model');
        $this->load->model('Classsection_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('subject_group', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'classsubjectorder/index');
        $session_id = (int) $this->setting_model->getCurrentSession();
        $class_id = (int) $this->input->get_post('class_id');
        $section_id = (int) $this->input->get_post('section_id');
        $page_error = '';

        if ($this->input->post('save_order')) {
            if (!$this->rbac->hasPrivilege('subject_group', 'can_edit')) {
                access_denied();
            }
            $result = $this->Classsubjectorder_model->saveOrder(
                $session_id,
                $class_id,
                $section_id,
                (array) $this->input->post('orders'),
                (int) $this->customlib->getStaffID()
            );
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . html_escape($result['message']) . '</div>');
                redirect('admin/classsubjectorder?class_id=' . $class_id . '&section_id=' . $section_id);
            }
            $page_error = $result['message'];
        }

        $data = array(
            'title' => 'Class Subject Order',
            'classlist' => $this->class_model->get(),
            'sectionlist' => $class_id > 0 ? $this->Classsection_model->get($class_id) : array(),
            'class_id' => $class_id,
            'section_id' => $section_id,
            'subjects' => ($class_id > 0 && $section_id > 0)
                ? $this->Classsubjectorder_model->getSubjects($session_id, $class_id, $section_id) : array(),
            'order_ready' => $this->Classsubjectorder_model->isReady(),
            'page_error' => $page_error,
        );
        $this->load->view('layout/header', $data);
        $this->load->view('admin/classsubjectorder/index', $data);
        $this->load->view('layout/footer', $data);
    }
}
