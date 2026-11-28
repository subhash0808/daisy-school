<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stdtransfer extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
        $this->load->model("Examstream_model");
    }

    function index() {
        if (!$this->rbac->hasPrivilege('promote_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'stdtransfer/index');
        $data['title'] = 'Exam Schedule';
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();       

        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/stdtransfer', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $session_result = $this->session_model->get();
            $data['sessionlist'] = $session_result;
            $data['class_post'] = $class;
            $data['section_post'] = $section;
            $resultlist = $this->student_model->searchByClassSection($class, $section);
            $data['resultlist'] = $resultlist;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stdtransfer/stdtransfer', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function promote() {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('class_promote_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_promote_id', $this->lang->line('section'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $errors = array(
                'session_id' => form_error('session_id'),
                'class_promote_id' => form_error('class_promote_id'),
                'section_promote_id' => form_error('section_promote_id')
            );
            echo json_encode(array('status' => 'fail', 'msg' => $errors));
        } else {
            $student_list     = (array) $this->input->post('student_list');
            $promoted_session = (int) $this->input->post('session_id');
            $promoted_class   = (int) $this->input->post('class_promote_id');
            $promoted_section = (int) $this->input->post('section_promote_id');
            $class_post       = (int) $this->input->post('class_post');
            $section_post     = (int) $this->input->post('section_post');
            $selected_stream  = (int) $this->input->post('stream_promote_id');

            $current_students = $this->student_model->searchByClassSection($class_post, $section_post);
            $current_streams  = array();
            foreach ($current_students as $current_student) {
                $current_streams[(int) $current_student['id']] = isset($current_student['StreamId']) ? (int) $current_student['StreamId'] : 0;
            }

            $promotion_rows = array();
            foreach ($student_list as $student_id) {
                $student_id     = (int) $student_id;
                $result         = $this->input->post('result_' . $student_id);
                $session_status = $this->input->post('next_working_' . $student_id);
                if ($session_status !== 'countinue') {
                    continue;
                }

                $target_class   = $result === 'pass' ? $promoted_class : $class_post;
                $target_section = $result === 'pass' ? $promoted_section : $section_post;
                $current_stream = isset($current_streams[$student_id]) ? $current_streams[$student_id] : 0;
                $stream_id      = 0;

                if ($this->examstream_model->classRequiresStream($promoted_session, $target_class, $target_section)) {
                    if ($result === 'pass' && $this->examstream_model->isValidClassStream($promoted_session, $target_class, $selected_stream, $target_section)) {
                        $stream_id = $selected_stream;
                    } elseif ($this->examstream_model->isValidClassStream($promoted_session, $target_class, $current_stream, $target_section)) {
                        $stream_id = $current_stream;
                    } else {
                        echo json_encode(array('status' => 'fail', 'msg' => array(
                            'stream_promote_id' => 'Select a valid stream. Students without a current stream cannot be promoted to this class.',
                        )));
                        return;
                    }
                }

                $promotion_rows[] = array(
                    'student_id' => $student_id,
                    'class_id' => $target_class,
                    'section_id' => $target_section,
                    'session_id' => $promoted_session,
                    'StreamId' => $stream_id,
                    'transport_fees' => 0,
                    'fees_discount' => 0,
                );
            }

            $this->db->trans_begin();
            foreach ($promotion_rows as $data_new) {
                $student_session_id = $this->student_model->add_student_session($data_new);
                $this->examstream_model->recordStudentStreamAssignment(
                    $student_session_id, $data_new['session_id'], $data_new['class_id'], $data_new['section_id'],
                    0, $data_new['StreamId'], (int) $this->customlib->getStaffID(), 'student_promotion'
                );
            }
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                echo json_encode(array('status' => 'fail', 'msg' => array('stream_promote_id' => 'Students could not be promoted.')));
                return;
            }
            $this->db->trans_commit();
            echo json_encode(array('status' => 'success', 'msg' => ""));
        }
    }

    public function classstreams()
    {
        if (!$this->rbac->hasPrivilege('promote_student', 'can_view')) {
            access_denied();
        }
        $session_id = (int) $this->input->get('session_id');
        $class_id   = (int) $this->input->get('class_id');
        $section_id = (int) $this->input->get('section_id');
        echo json_encode($this->examstream_model->getClassStreams($session_id, $class_id, $section_id));
    }

}

?>
