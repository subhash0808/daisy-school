<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * 
 */
class Generateidcard extends Admin_Controller {

    function __construct() {
        parent::__construct();

        $this->load->library('Customlib');
		$this->load->library('Student_photo');
		 $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index() {

        if (!$this->rbac->hasPrivilege('generate_id_card', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generateidcard');
        
        $idcardlist = $this->Generateidcard_model->getstudentidcard();
        $data['idcardlist'] = $idcardlist;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/certificate/generateidcard', $data);
        $this->load->view('layout/footer', $data);
    }

    function search() {
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generateidcard');
        
        $class = $this->class_model->get();
        $data['classlist'] = $class;
		$data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
		$data['sch_setting']        = $this->sch_setting_detail;
        $idcardlist = $this->Generateidcard_model->getstudentidcard();
        $data['idcardlist'] = $idcardlist;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/Generateidcard', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $id_card = $this->input->post('id_card');
            $data['orientation'] = $this->input->post('orientation') ? $this->input->post('orientation') : 'landscape';
            $data['card_design'] = $this->input->post('card_design') ? $this->input->post('card_design') : 'design-1';
            if ($data['card_design'] === 'design-5') {
                $data['orientation'] = 'portrait';
            }
            if (isset($search)) {
                $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

                if ($this->form_validation->run() == FALSE) {
                    
                } else {
                    $data['searchby'] = "filter";
                    $data['class_id'] = $this->input->post('class_id');
                    $data['section_id'] = $this->input->post('section_id');
                    $id_card = $this->input->post('id_card');
                    $data['idcardResult'] = !empty($id_card) ? $this->Generateidcard_model->getidcardbyid($id_card) : array();
                    $resultlist = $this->student_model->searchByClassSection($class, $section);
                    $data['resultlist'] = $resultlist;
                    $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                    $data['title'] = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                }
            }
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generateidcard', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function generate($student, $class, $idcard) {
       
        $idcardlist = $this->Generateidcard_model->getidcardbyid($idcard);
        $data['idcardlist'] = $idcardlist;
        $resultlist = $this->student_model->searchByClassStudent($class, $student);
        $data['resultlist'] = $resultlist;
        
        $this->load->view('admin/certificate/studentidcard', $data);
        
    }

    public function generatemultiple() {
       
        $studentid = $this->input->post('data');
        $student_array = json_decode($studentid);
        $idcard = $this->input->post('id_card');
        $class = $this->input->post('class_id');
        $orientation = $this->input->post('orientation');
        $card_design = $this->input->post('card_design');
        $data = array();
        $results = array();
        $std_arr = array();
        $data['sch_setting'] = $this->setting_model->get();
        $data['id_card'] = !empty($idcard) ? $this->Generateidcard_model->getidcardbyid($idcard) : array();
        $data['orientation'] = in_array($orientation, array('portrait', 'landscape')) ? $orientation : 'landscape';
        $data['card_design'] = in_array($card_design, array('design-1', 'design-2', 'design-3', 'design-4', 'design-5')) ? $card_design : 'design-1';
        if ($data['card_design'] === 'design-5') {
            $data['orientation'] = 'portrait';
        }

        foreach ($student_array as $key => $value) {
            $std_arr[] = $value->student_id;
        }


        $data['students'] = $this->student_model->getStudentsByArray($std_arr);


        $id_cards = $this->load->view('admin/certificate/generatemultiple', $data, true);
        echo $id_cards;
        
    }

}

?>
