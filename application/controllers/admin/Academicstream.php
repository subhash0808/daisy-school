<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Academicstream extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Examstream_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('subject_group', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'academicstream/index');
        $stream_id = (int) $this->input->get_post('stream_id');
        $current_session = (int) $this->setting_model->getCurrentSession();
        $page_error = '';

        if ($this->input->post('save_stream')) {
            $permission = $stream_id > 0 ? 'can_edit' : 'can_add';
            if (!$this->rbac->hasPrivilege('subject_group', $permission)) {
                access_denied();
            }
            $result = $this->Examstream_model->saveStreamMaster(
                $stream_id,
                $this->input->post('stream_name'),
                (array) $this->input->post('class_section_ids'),
                (int) $this->customlib->getStaffID(),
                $current_session
            );
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Stream and class-section mapping saved successfully.</div>');
                redirect('admin/academicstream?stream_id=' . (int) $result['stream_id']);
            }
            $page_error = $result['message'];
        }

        $stream = array();
        foreach ($this->Examstream_model->getStreams() as $row) {
            if ((int) $row['id'] === $stream_id) {
                $stream = $row;
                break;
            }
        }
        $class_sections = $this->Examstream_model->getAcademicClassSections();
        $matrix = array();
        foreach ($class_sections as $row) {
            $class_id = (int) $row['class_id'];
            if (!isset($matrix[$class_id])) {
                $matrix[$class_id] = array('class' => $row['class'], 'sections' => array());
            }
            $matrix[$class_id]['sections'][] = $row;
        }

        $data = array(
            'title' => 'Stream Master',
            'stream_id' => $stream_id,
            'stream' => $stream,
            'class_section_matrix' => $matrix,
            'selected_class_section_ids' => $this->Examstream_model->getStreamClassSectionIds($stream_id),
            'stream_list' => $this->Examstream_model->getStreamMasterList(),
            'stream_ready' => $this->Examstream_model->isReady() && $this->db->table_exists('academic_stream_class_sections'),
            'page_error' => $page_error,
        );
        $this->load->view('layout/header', $data);
        $this->load->view('admin/academicstream/index', $data);
        $this->load->view('layout/footer', $data);
    }
}
