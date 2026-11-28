<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult extends Admin_Controller
{

    public $exam_type = array();
    private $sch_current_session = "";

    public function __construct()
    {
        parent::__construct();
        $this->exam_type       = $this->config->item('exam_type');
        $this->attendence_exam = $this->config->item('attendence_exam');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->load->library('exam_result_engine');
        $this->load->model('examroster_model');
    }

    public function printCard()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_time', 'Exam Time', 'trim|max_length[30]|xss_clean');
        $this->form_validation->set_rules('post_class_id', 'Class', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('post_section_id', 'Section', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('post_session_id', 'Session', 'required|integer|greater_than[0]');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template'                     => form_error('admitcard_template'),
                'post_exam_id'                           => form_error('post_exam_id'),
                'post_exam_group_id'                     => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
                'exam_time'                              => form_error('exam_time'),
                'scope'                                  => form_error('post_class_id') . form_error('post_section_id') . form_error('post_session_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $post_exam_id            = $this->input->post('post_exam_id');
            $post_exam_group_id      = $this->input->post('post_exam_group_id');
            $post_class_id           = $this->input->post('post_class_id');
            $post_section_id         = $this->input->post('post_section_id');
            $post_session_id         = $this->input->post('post_session_id');
            $students_array          = $this->input->post('exam_group_class_batch_exam_student_id');
            $card_order              = (string) $this->input->post('card_order');
            $card_order              = in_array($card_order, array('roll_no', 'student_name', 'admission_no'), true) ? $card_order : 'roll_no';
            $exam                    = $this->examgroup_model->getExamByID($post_exam_id);
            if (!$exam || (int) $exam->session_id !== (int) $post_session_id || (int) $exam->exam_group_id !== (int) $post_exam_group_id) {
                echo json_encode(array('status' => 0, 'error' => array('exam' => 'Select an exam from the selected session and exam group.')));
                return;
            }
            $eligible_student_ids = $this->examroster_model->getEligibleStudentIds($post_exam_id, $post_class_id, $post_section_id, $post_session_id);
            $students_array = array_values(array_intersect(array_map('intval', (array) $students_array), $eligible_student_ids));
            if (empty($students_array)) {
                echo json_encode(array('status' => 0, 'error' => array('students' => 'Select active student_session records from the current exam roster.')));
                return;
            }
            $data['exam']            = $exam;
            $exam_grades             = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades']     = $exam_grades;
            $data['admitcard']       = $this->admitcard_model->get($this->input->post('admitcard_template'));
            $school_settings        = $this->setting_model->get();
            $data['school_setting'] = !empty($school_settings[0]) ? $school_settings[0] : array();
            $this->load->model('examworkspace_model');
            $data['school_header']  = (array) $this->examworkspace_model->getSchoolHeader($post_session_id);
            $data['display_exam_time'] = trim((string) $this->input->post('exam_time', true));
            $layout = (string) $this->input->post('cards_per_page');
            $data['cards_per_page'] = in_array($layout, array('2', '4', '6'), true) ? (int) $layout : 4;
            $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($post_exam_id, $post_class_id, $post_section_id);
            $data['student_details'] = $this->student_model->getActiveAdmitCardStudents($post_class_id, $post_section_id, $post_session_id, $students_array, $card_order);
            if (empty($data['student_details'])) {
                echo json_encode(array('status' => 0, 'error' => array('students' => 'No active students were found in the selected session.')));
                return;
            }
            $data['exam_subjects_by_stream'] = array();
            foreach ($data['student_details'] as $student_detail) {
                $stream_id = isset($student_detail->StreamId) ? (int) $student_detail->StreamId : 0;
                if ($stream_id > 0 && !isset($data['exam_subjects_by_stream'][$stream_id])) {
                    $data['exam_subjects_by_stream'][$stream_id] = $this->batchsubject_model->getExamSubjects(
                        $post_exam_id,
                        $post_class_id,
                        $post_section_id,
                        $stream_id
                    );
                }
            }
           
            $student_admit_cards = $this->load->view('admin/admitcard/_printadmitcard', $data, true);
            $array               = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);
            echo json_encode($array);
        }
    }

    public function admitcard()
    {
        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $admitcard_result      = $this->admitcard_model->get();
        $data['admitcardlist'] = $admitcard_result;
        $class                 = $this->class_model->get();
        $data['title']         = 'Add Batch';
        $data['title_list']    = 'Recent Batch';
        $data['examType']      = $this->exam_type;
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('admitcard', $this->lang->line('admit') . " " . $this->lang->line('card') . " " . $this->lang->line('template'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id              = $this->input->post('exam_group_id');
            $exam_id                    = $this->input->post('exam_id');
            $session_id                 = $this->input->post('session_id');
            $class_id                   = $this->input->post('class_id');
            $section_id                 = $this->input->post('section_id');
            $template_selection        = explode(':', (string) $this->input->post('admitcard'), 2);
            $admitcard_template         = $template_selection[0];
            $layout                    = $template_selection[1] ?? '4';
            $data['cards_per_page']     = in_array($layout, array('2', '4', '6'), true) ? (int) $layout : 4;
            $data['admitcard_template'] = $admitcard_template;

            $eligible_student_ids = $this->examroster_model->getEligibleStudentIds($exam_id, $class_id, $section_id, $session_id);
            $data['studentList'] = $this->student_model->getActiveAdmitCardStudents($class_id, $section_id, $session_id, $eligible_student_ids);

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true, $session_id);

            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
            $data['session_id']    = $session_id;
            $data['class_id']      = $class_id;
            $data['section_id']    = $section_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/admitcard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class               = $this->class_model->get();
        $data['title']       = 'Add Batch';
        $data['title_list']  = 'Recent Batch';
        $data['examType']    = $this->exam_type;
        $data['classlist']   = $class;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['current_session'] = $this->sch_current_session;
        $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id       = $this->input->post('exam_id');
            $session_id    = $this->input->post('session_id');
            $class_id      = $this->input->post('class_id');
            $section_id    = $this->input->post('section_id');

            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudentsGroupId($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
#echo $this->db->last_query();die;
            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true, $session_id);

            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function printmarksheet()
    {
        $this->form_validation->set_error_delimiters('', '');
        //$this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'post_exam_id'                           => form_error('post_exam_id'),
                'post_exam_group_id'                     => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $data['template']   = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $data['sch_setting'] = $this->setting_model->getSetting();
            //$post_exam_id       = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $students_array     = $this->input->post('exam_group_class_batch_exam_student_id');
            $post_session_id = $this->input->post('post_session_id');
            $exam               = $this->examgroup_model->getExamByGroupID($post_exam_group_id, $post_session_id);
            $data['exam']       = $exam;                       
            
            $term               = $this->examgroup_model->getTermByGroupID($post_exam_group_id, $post_session_id);
            $data['term'] = $term;
            
            // print_r($data['term']);
            // die;
            $exam_id = 0;
            $studentList         = $this->examgroupstudent_model->searchExamStudentsGroupIdForMarksheet($post_exam_group_id,$students_array,$post_session_id);            
           #echo $this->db->last_query();die;
            $exam_id_sub = $exam[0]['id']??0; 
            $exam_subjects       = $this->batchsubject_model->getExamSubjects($exam_id_sub);
            //$data['subjectList'] = $exam_subjects;            
            $get_marks = [];
            $max_marks = [];
            $attendance = [];
            $data['subjectList'] = array();
            $data['result_summaries'] = array();
            $data['overall_result_summaries'] = array();
            #echo "<pre>";
            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $scope = $this->examresult_model->getStudentSessionScope($student_value->student_session_id);
                    $student_summaries = array();
                    foreach($exam as $e){
                        $result = $this->examresult_model->getStudentResultByExam2($e['id'], $student_value->student_id);
                        $studentList[$student_key]->subject_results[$e['term_id']."_".$e['exam']] = $result;
                        $exam_subjects = empty($scope) ? array() : $this->batchsubject_model->getExamSubjects($e['id'], $scope['class_id'], $scope['section_id']);
                        $settings = empty($scope) ? array() : $this->examresult_model->getResultSettings($scope['session_id'], $scope['class_id'], $scope['section_id']);
                        $engine_settings = array_merge((array) $settings, array(
                            'component_type' => isset($e['component_type']) ? $e['component_type'] : 'other',
                            'component_weight' => isset($e['component_weight']) ? $e['component_weight'] : 0,
                        ));
                        $summary = $this->exam_result_engine->calculate($exam_subjects, $result, $engine_settings);
                        $data['result_summaries'][$student_value->student_id][$e['id']] = $summary;
                        $student_summaries[] = $summary;

                        $result_by_subject = array();
                        foreach ($result as $result_row) {
                            $result_by_subject[$result_row->subject_id] = $result_row;
                        }
                        foreach ($exam_subjects as $exam_subject) {
                            $subject_name = $exam_subject->subject_name;
                            $data['subjectList'][] = $subject_name;
                            $max_marks[$student_value->student_id][$subject_name][$e['exam']] = round($exam_subject->max_marks, 2);
                            if (isset($result_by_subject[$exam_subject->subject_id])) {
                                $result_row = $result_by_subject[$exam_subject->subject_id];
                                $get_marks[$student_value->student_id][$subject_name][$e['exam']] = round((float) $result_row->get_marks, 2);
                                $attendance[$student_value->student_id][$subject_name][$e['exam']] = strtolower($result_row->attendence);
                            }
                        }
                    }
                    $data['overall_result_summaries'][$student_value->student_id] = $this->exam_result_engine->aggregate($student_summaries, isset($settings) ? $settings : array());
                }
            }
            $data['get_marks'] = $get_marks;
            $data['max_marks'] = $max_marks;
            $data['attendance'] = $attendance;

            $data['studentList'] = $studentList;
            $data['subjectList'] = array_unique($data['subjectList']);
            
            $data['grades']         = $this->student_model->get_grades();
            
            $data['exam']       = $exam;
            $data['exam_group_id'] = $post_exam_group_id??NULL;
            //$this->load->view('admin/examresult/_printmarksheet', $data);
            
            $student_exam_page   = $this->load->view('admin/examresult/_printmarksheet', $data, true);
            $array               = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }
    
    public function temp(){
            $exam_group_id = 8;
            $exam_id       = 29;
            $session_id    = 16;
            $class_id      = 10;
            $section_id    = 1;

            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            //$exam_details               = $this->examgroup_model->getExamByID($exam_id);
            $exam               = $this->examgroup_model->getExamByGroupID($exam_group_id);

            $data['exam']       = $exam;
            $term               = $this->examgroup_model->getTermByGroupID($exam_group_id);
            $data['term'] = $term;
            $studentList         = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
           #echo $this->db->last_query();die;
            $exam_subjects       = $this->batchsubject_model->getExamSubjects($exam_id, $class_id, $section_id);
            $data['subjectList'] = $exam_subjects;
            $get_marks = [];
            #echo "<pre>";
            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    foreach($exam as $e){
                        $studentList[$student_key]->subject_results[$e['term_id']."_".$e['exam']] = $result = $this->examresult_model->getStudentResultByExam($e['id'], $student_value->exam_group_class_batch_exam_student_id);
                        foreach($result as $re){
                            $get_marks[$student_value->student_id][$re->name][$e['exam']] = $re->get_marks;
                        }
                    }                    
                }
            }
            $data['get_marks'] = $get_marks;

            $data['studentList'] = $studentList;
            $data['grades']         = $this->student_model->get_grades();
            //$exam_grades           = $this->grade_model->getByExamType($exam_details->exam_group_type);
            //$data['exam_grades']   = $exam_grades;
            //$data['exam_details']  = $exam_details;
            $data['exam']       = $exam;
            $data['exam_group_id'] = $exam_group_id;
            $this->load->view('admin/examresult/_printmarksheet', $data);
            // echo "<pre>";
            // print_r($data);
            // die;
    }
    
    public function temp1(){
            $data['template']   = $this->marksheet_model->get(1);
            $post_exam_id       = 1;
            $post_exam_group_id = 1;
            $students_array     = [447];
            $exam               = $this->examgroup_model->getExamByGroupID($post_exam_group_id);
            
            $data['exam']       = $exam;

            $exam_grades         = $this->grade_model->getByExamType($exam->exam_group_type);
            
            $data['exam_grades'] = $exam_grades;
            $data['marksheet'] = [];
            $data['marks'] = [];
            $data['student_info'] = [];;
            if(!empty($data['exam'])){
                foreach($exam as $k=>$ex){
                $result   = $this->examresult_model->getExamResults($ex['id'], $post_exam_group_id, $students_array);
                    #echo $this->db->last_query();die;
                    $data['marksheet'][$ex['exam']] = $result;
                    if($k == 0){
                        $data['student_info'] = $result['students'][0];
                    }                
                    foreach($result['students'][0]['exam_result'] as $key=>$re){
                        $data['marks'][$re->name][$ex['exam']] = $re->get_marks;
                    }
                }
                
            }

            $student_session_id = $data['student_info']['student_session_id'];
            $data['resultlist']         = $this->student_model->get_studentsession_details($student_session_id);
            #echo $this->db->last_query();die;
            $data['grades']         = $this->student_model->get_grades();
            
            if($data['resultlist']['image']){
                $data['resultlist']['image'] = base_url('uploads/student_images/'.$data['resultlist']['image']);
            }else{
                $data['resultlist']['image'] = base_url('uploads/student_images/no_image.png');
            }
            
            $class             = $this->class_model->get();
            
            $data['classlist'] = $class;
            
            $this->load->view('admin/examresult/_printmarksheet', $data);
           
           // $student_exam_page   = $this->load->view('admin/examresult/_printmarksheet', $data, true);
           
    }


    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examresult');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class               = $this->class_model->get();
        $data['title']       = 'Add Batch';
        $data['title_list']  = 'Recent Batch';
        $data['examType']    = $this->exam_type;
        $data['classlist']   = $class;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['current_session'] = $this->sch_current_session;
        $data['sch_setting'] = $this->setting_model->getSetting();
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id       = $this->input->post('exam_id');
            $session_id    = $this->input->post('session_id');
            $class_id      = $this->input->post('class_id');
            $section_id    = $this->input->post('section_id');
            $data['selected_class']   = $this->class_model->get($class_id);
            $data['selected_section'] = $this->section_model->get($section_id);

            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details               = $this->examgroup_model->getExamByID($exam_id);

            $studentList         = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
           
            $exam_subjects       = $this->batchsubject_model->getExamSubjects($exam_id, $class_id, $section_id);
            $data['subjectList'] = $exam_subjects;
            $result_settings     = $this->examresult_model->getResultSettings($session_id, $class_id, $section_id);
            $data['result_settings'] = $result_settings;
            $class_summary = array('total' => 0, 'pass' => 0, 'supplementary' => 0, 'fail' => 0, 'pending' => 0);

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $studentList[$student_key]->result_summary = $this->exam_result_engine->calculate(
                        $exam_subjects,
                        $studentList[$student_key]->subject_results,
                        $result_settings
                    );
                    $class_summary['total']++;
                    $summary_key = strtolower($studentList[$student_key]->result_summary['status']);
                    if (isset($class_summary[$summary_key])) {
                        $class_summary[$summary_key]++;
                    }
                }
            }

            $data['studentList'] = $studentList;
            $data['class_summary'] = $class_summary;

            $exam_grades           = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades']   = $exam_grades;
            $data['exam_details']  = $exam_details;
            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
            $data['session_id']    = $session_id;
            $data['class_id']      = $class_id;
            $data['section_id']    = $section_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/index', $data);
        $this->load->view('layout/footer', $data);
    }

 
    public function generate()
    {
        if (!$this->rbac->hasPrivilege('exam_result_generate', 'can_add') && !$this->rbac->hasPrivilege('exam_result_generate', 'can_edit')) {
            access_denied();
        }

        $exam_group_id = (int) $this->input->post('exam_group_id');
        $exam_id       = (int) $this->input->post('exam_id');
        $session_id    = (int) $this->input->post('session_id');
        $class_id      = (int) $this->input->post('class_id');
        $section_id    = (int) $this->input->post('section_id');
        $exam           = $this->examgroup_model->getExamByID($exam_id);

        if (empty($exam) || (int) $exam->exam_group_id !== $exam_group_id || (int) $exam->session_id !== $session_id) {
            echo json_encode(array('status' => 0, 'message' => 'Exam and session selection is invalid.'));
            return;
        }

        $subjects = $this->batchsubject_model->getExamSubjects($exam_id, $class_id, $section_id);
        $students = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
        $settings = $this->examresult_model->getResultSettings($session_id, $class_id, $section_id);

        if (empty($subjects) || empty($students)) {
            echo json_encode(array('status' => 0, 'message' => 'Assign subjects and students before generating the result.'));
            return;
        }

        $exam_student_ids = array();
        foreach ($students as $student) {
            $exam_student_ids[] = (int) $student->exam_group_class_batch_exam_student_id;
        }
        $student_sessions = $this->examgroupstudent_model->getAllowedExamStudents($exam_student_ids, $exam_id, $session_id);
        if (count($student_sessions) !== count(array_unique($exam_student_ids))) {
            echo json_encode(array('status' => 0, 'message' => 'Student roster does not match the selected exam and session.'));
            return;
        }

        $snapshots = array();
        $pending   = array();
        foreach ($students as $student) {
            $exam_student_id = (int) $student->exam_group_class_batch_exam_student_id;
            $results = $this->examresult_model->getStudentResultByExam($exam_id, $exam_student_id);
            $summary = $this->exam_result_engine->calculate($subjects, $results, $settings);
            if (!$summary['is_complete']) {
                $pending[] = trim($student->firstname . ' ' . $student->lastname);
                continue;
            }

            $payload = json_encode($summary);
            $snapshots[] = array(
                'session_id'         => $session_id,
                'exam_group_id'      => $exam_group_id,
                'exam_id'            => $exam_id,
                'class_id'           => $class_id,
                'section_id'         => $section_id,
                'student_session_id' => $student_sessions[$exam_student_id],
                'result_status'      => $summary['status'],
                'failed_subjects'    => $summary['failed_subjects'],
                'obtained_marks'     => $summary['obtained_marks'],
                'maximum_marks'      => $summary['maximum_marks'],
                'percentage'         => $summary['percentage'],
                'division_name'      => $summary['division'],
                'result_payload'     => $payload,
                'source_hash'        => hash('sha256', $payload . json_encode($settings)),
                'generated_by'       => (int) $this->customlib->getStaffID(),
                'generated_at'       => date('Y-m-d H:i:s'),
            );
        }

        if (!empty($pending)) {
            $preview = array_slice($pending, 0, 5);
            echo json_encode(array(
                'status'  => 0,
                'message' => 'Result not generated. Marks are pending for: ' . implode(', ', $preview) . (count($pending) > 5 ? ' and others.' : '.'),
            ));
            return;
        }

        $saved = $this->examresult_model->saveResultSnapshots($snapshots, array(
            'user_id'    => (int) $this->customlib->getStaffID(),
            'ip_address' => $this->input->ip_address(),
        ));

        echo json_encode(array(
            'status'  => $saved ? 1 : 0,
            'message' => $saved ? count($snapshots) . ' result(s) generated successfully.' : 'Result generation failed. No partial result was saved.',
        ));
    }

    public function rules()
    {
        if (!$this->rbac->hasPrivilege('exam_result_rules', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/rules');

        $session_id = (int) $this->input->post_get('session_id');
        $class_id   = (int) $this->input->post_get('class_id');
        $section_id = (int) $this->input->post_get('section_id');
        if ($session_id === 0) {
            $session_id = (int) $this->sch_current_session;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->input->post('save_rules')) {
            if (!$this->rbac->hasPrivilege('exam_result_rules', 'can_add') && !$this->rbac->hasPrivilege('exam_result_rules', 'can_edit')) {
                access_denied();
            }

            $numeric_fields = array(
                'periodic_weight', 'notebook_weight', 'annual_weight', 'enrichment_weight',
                'pass_percentage', 'supplementary_max_subjects', 'division_first_min',
                'division_second_min', 'division_third_min',
            );
            foreach ($numeric_fields as $field) {
                $this->form_validation->set_rules($field, ucwords(str_replace('_', ' ', $field)), 'required|numeric');
            }
            $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|integer');

            if ($this->form_validation->run()) {
                $weights = array(
                    (float) $this->input->post('periodic_weight'),
                    (float) $this->input->post('notebook_weight'),
                    (float) $this->input->post('annual_weight'),
                    (float) $this->input->post('enrichment_weight'),
                );
                $pass  = (float) $this->input->post('pass_percentage');
                $first = (float) $this->input->post('division_first_min');
                $second= (float) $this->input->post('division_second_min');
                $third = (float) $this->input->post('division_third_min');

                if (abs(array_sum($weights) - 100) > 0.001) {
                    $data['rules_error'] = 'CCE component weights must total exactly 100.';
                } elseif (min($weights) < 0 || max($weights) > 100 || $pass <= 0 || $pass > 100) {
                    $data['rules_error'] = 'Weights and pass percentage must be within the valid range.';
                } elseif (!($first > $second && $second > $third && $third >= $pass)) {
                    $data['rules_error'] = 'Division limits must be descending and Third Division cannot be below the pass percentage.';
                } elseif ($section_id > 0 && $class_id === 0) {
                    $data['rules_error'] = 'Select a class before selecting a section.';
                } else {
                    $save = array(
                        'session_id'                 => $session_id,
                        'class_id'                   => $class_id,
                        'section_id'                 => $section_id,
                        'periodic_weight'            => $weights[0],
                        'notebook_weight'            => $weights[1],
                        'annual_weight'              => $weights[2],
                        'enrichment_weight'          => $weights[3],
                        'pass_percentage'            => $pass,
                        'supplementary_max_subjects' => max(0, (int) $this->input->post('supplementary_max_subjects')),
                        'division_first_min'         => $first,
                        'division_second_min'        => $second,
                        'division_third_min'         => $third,
                        'created_by'                 => (int) $this->customlib->getStaffID(),
                        'updated_by'                 => (int) $this->customlib->getStaffID(),
                    );
                    $this->examresult_model->saveResultSettings($save);
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Result rules saved successfully.</div>');
                    redirect('admin/examresult/rules?session_id=' . $session_id . '&class_id=' . $class_id . '&section_id=' . $section_id);
                    return;
                }
            }
        }

        $data['sessionlist']     = $this->session_model->get();
        $data['classlist']       = $this->class_model->get();
        $data['sectionlist']     = $class_id > 0 ? $this->section_model->getClassBySection($class_id) : array();
        $data['session_id']      = $session_id;
        $data['class_id']        = $class_id;
        $data['section_id']      = $section_id;
        $data['result_settings'] = $this->examresult_model->getResultSettings($session_id, $class_id, $section_id);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rules', $data);
        $this->load->view('layout/footer', $data);
    }

    public function schoolsummary()
    {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/schoolsummary');

        $data['examgrouplist']   = $this->examgroup_model->get();
        $data['sessionlist']     = $this->session_model->get();
        $data['current_session'] = $this->sch_current_session;
        $data['summary_rows']    = array();
        $data['searched']        = false;

        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|integer');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . ' ' . $this->lang->line('group'), 'trim|required|integer');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|integer');

        if ($this->form_validation->run()) {
            $data['searched'] = true;
            $session_id   = (int) $this->input->post('session_id');
            $exam_group_id= (int) $this->input->post('exam_group_id');
            $exam_id      = (int) $this->input->post('exam_id');
            $exam         = $this->examgroup_model->getExamByID($exam_id);

            if (empty($exam) || (int) $exam->session_id !== $session_id || (int) $exam->exam_group_id !== $exam_group_id) {
                $data['summary_error'] = 'Exam and session selection is invalid.';
            } else {
                $data['summary_rows'] = $this->examresult_model->getSchoolResultSummary($session_id, $exam_id);
                $data['selected_exam'] = $exam;
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/schoolsummary', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getStudentByClassBatch()
    {
        $class_id            = $this->input->post('class_id');
        $section_id          = $this->input->post('section_id');
        $session_id          = $this->input->post('session_id');
        $data['studentList'] = $this->examgroupstudent_model->searchStudentByClassSectionSession($class_id, $section_id, $session_id);
        echo json_encode($data);
    }
    public function getExamGroupByStudent()
    {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }

        $student_id = (int) $this->input->post('student_id');

        $data['examgrouplist'] = $this->examgroup_model->getExamGroupByStudent($student_id);
        echo json_encode($data);
    }

    public function studentresult()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_id', 'exam_group_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_id' => form_error('exam_group_id'),
                'student_id'    => form_error('student_id'),

            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $student_id         = $this->input->post('student_id');
            $exam_group_id      = $this->input->post('exam_group_id');
            $exam_group_exam_id = $this->input->post('exam_id');

            $examresult  = array();
            $exam_grades = array();
            if ($exam_group_exam_id != "") {
                $examresult = $this->examgroup_model->getExamResultDetailStudent($exam_group_exam_id, $exam_group_id, $student_id);

                $data['examresult']  = $examresult;
                $exam_grades         = $this->grade_model->getByExamType($examresult->exam_type);
                $data['exam_grades'] = $exam_grades;
                $examresult          = $this->load->view('admin/examresult/_getExam', $data, true);
            } else {
                $exam_group         = $this->examgroup_model->get($exam_group_id);
                $data['exam_group'] = $exam_group;

                $exam_grades         = $this->grade_model->getByExamType($exam_group->exam_type);
                $data['exam_grades'] = $exam_grades;

                $exam_result              = $this->examgroup_model->getExamGroupExamsResultByStudentID($exam_group_id, $student_id);
                $data['examresult']       = $exam_result;
                $exam_connections         = $this->examgroup_model->getExamGroupConnection($exam_group_id);
                $data['exam_connections'] = $exam_connections;
                $examresult               = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            }

            $data['exam_grades'] = $exam_grades;

            $array = array('status' => '1', 'result' => $examresult, 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getStudentCurrentResult()
    {
        $this->form_validation->set_rules('student_session_id', $this->lang->line('student') . " " . $this->lang->line('id'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_session_id' => form_error('student_session_id'),

            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            $student_session_id  = $this->input->post('student_session_id');
            $data['exam_grades'] = $this->grade_model->get();
            $exam_groups_attempt = $this->examgroup_model->getExamGroupByStudentSession($student_session_id);

            $data['exam_groups_attempt'] = $exam_groups_attempt;
            $examresult                  = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            $array                       = array('status' => 1, 'error' => '', 'result' => $examresult);
        }
        echo json_encode($array);

    }

    public function generatemarksheet()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }

        $this->form_validation->set_rules('exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('check[]', $this->lang->line('students'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'exam_id' => form_error('exam_id'),
                'check'   => form_error('check'),

            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            $exam_id         = (int) $this->input->post('exam_id');
            $students        = $this->input->post('check');
            $exam            = $this->examgroup_model->getExamByID($exam_id);
            $students_result = array();

            if (empty($exam)) {
                echo json_encode(array('status' => 0, 'error' => array('exam_id' => 'Invalid exam selected.')));
                return;
            }

            foreach ($students as $student_value) {
                $students_result[] = $this->examresult_model->getStudentResultByExam($exam_id, (int) $student_value);
            }
            $array = array('status' => 1, 'error' => '', 'result' => $students_result);
        }
        echo json_encode($array);

    }

    public function rankreport()
    {
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', 'Reports/examinations/rankreport');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class               = $this->class_model->get();
        $data['title']       = 'Add Batch';
        $data['title_list']  = 'Recent Batch';
        $data['examType']    = $this->exam_type;
        $data['classlist']   = $class;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id       = $this->input->post('exam_id');
            $session_id    = $this->input->post('session_id');
            $class_id      = $this->input->post('class_id');
            $section_id    = $this->input->post('section_id');

            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details               = $this->examgroup_model->getExamByID($exam_id);

            $studentList         = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $exam_subjects       = $this->batchsubject_model->getExamSubjects($exam_id, $class_id, $section_id);
            $data['subjectList'] = $exam_subjects;
            $result_settings     = $this->examresult_model->getResultSettings($session_id, $class_id, $section_id);

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $studentList[$student_key]->result_summary = $this->exam_result_engine->calculate($exam_subjects, $studentList[$student_key]->subject_results, $result_settings);
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades           = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades']   = $exam_grades;
            $data['exam_details']  = $exam_details;
            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rankreport', $data);
        $this->load->view('layout/footer', $data);
    }

}
