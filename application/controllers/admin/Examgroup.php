<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examgroup extends Admin_Controller
{

    public $exam_type            = array();
    private $sch_current_session = "";

    public function __construct()
    {
        parent::__construct();
        $this->load->library('encoding_lib');
        $this->load->library('mailsmsconf');
        $this->exam_type           = $this->config->item('exam_type');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->attendence_exam     = $this->config->item('attendence_exam');
        $this->sch_setting_detail  = $this->setting_model->getSetting();
        $this->load->model('examroster_model');
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_marks_sample_file.csv";
        $data     = file_get_contents($filepath);
        $name     = 'import_marks_sample_file.csv';

        force_download($name, $data);
    }

    public function uploadfile()
    {

        $this->form_validation->set_error_delimiters('', '');

        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');

        if ($this->form_validation->run() == false) {
            $data = array(
                'file' => form_error('file'),

            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $return_array = array();
//====================
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

                $fileName = $_FILES["file"]["tmp_name"];
                if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {

                    $file = fopen($fileName, "r");

                    $flag = true;
                    while (($column = fgetcsv($file, 10000, ",")) !== false) {
                        if ($flag) {
                            $flag = false;
                            continue;}
                        if (trim($column['0']) != "" && trim($column['1']) != "" && trim($column['2']) != "") {
                            $return_array[] = json_encode(
                                array(
                                    'adm_no'     => $column['0'],
                                    'attendence' => $column['1'],
                                    'marks'      => number_format($column['2'], 2, '.', ''),
                                    'note'       => $this->encoding_lib->toUTF8($column['3']),
                                )
                            );
                        }
                    }

                }

                $array = array('status' => '1', 'error' => '', 'student_marks' => $return_array);
                echo json_encode($array);
            }
            //=============

        }

    }

    public function handle_upload()
    {

        $image_validate = $this->config->item('csv_validate');

        if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {

            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);

            $allowed_mime_type = $image_validate['allowed_mime_type'];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES['file']['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', 'File Type Not Allowed');
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', 'Extension Not Allowed');
                return false;
            }
            if ($file_size > $image_validate['upload_size']) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_upload', 'Please choose a file to upload.');
            return false;
        }

    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $data['title']      = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType']   = $this->exam_type;

        $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_type', $this->lang->line('exam') . " " . $this->lang->line('type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $is_active = 0;

            if ($this->examgroup_model->groupNameExists($this->input->post('name'), $this->input->post('exam_type'))) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">An exam group with this name and type already exists.</div>');
                redirect('admin/examgroup/index');
            }

            $data = array(
                'name'        => $this->input->post('name'),
                'exam_type'   => $this->input->post('exam_type'),
                'is_active'   => $is_active,
                'description' => $this->input->post('description'),
            );

            $insert_id = $this->examgroup_model->add($data);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/examgroup/index');
        }
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examgroupList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getExamByExamgroup()
    {
        $exam_group_id = $this->input->post('exam_group_id');
        $session_id    = $this->input->post('session_id');
        $data          = $this->examgroup_model->getExamByExamGroup($exam_group_id, true, $session_id);
        echo json_encode($data);
    }

    public function deleteExam()
    {
        if (!$this->rbac->hasPrivilege('exam', 'can_delete')) {
            access_denied();
        }

        $data['title'] = 'deleteExam';
        $id            = $this->input->post('id');
        if (!$this->examgroup_model->delete_exam($id)) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('something_wrong')));
        } else {
            echo json_encode(array('status' => 1, 'message' => 'Record deleted successfully'));
        }
    }

    public function exam($id)
    {
        $data                    = array();
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);
        $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($id);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $session                 = $this->session_model->get();
        $data['sessionlist']     = $session;
        $data['current_session'] = $this->sch_current_session;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/exam', $data);
        $this->load->view('layout/footer', $data);
    }

    public function examresult($id)
    {
        $data = array();

        $data['id']        = $id;
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $exam_subject_id                                = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id                                       = $this->input->post('class_id');
            $batch_id                                       = $this->input->post('batch_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['batch_id']                               = $this->input->post('batch_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');

            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
            $resultlist            = $this->batchsubject_model->examGroupExamResult($class_id, $batch_id, $id);

            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examresult', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addmark($id)
    {
        $data = array();

        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
        $data['id']            = $id;
        $class                 = $this->class_model->get();
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $exam_subject_id                                = $this->input->post('exam_group_class_batch_exam_subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id                                       = $this->input->post('class_id');
            $section_id                                     = $this->input->post('section_id');
            $session_id                                     = $this->input->post('session_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['section_id']                             = $this->input->post('section_id');
            $data['session_id']                             = $this->input->post('session_id');

            $resultlist     = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);
            $subject_detail = $this->batchsubject_model->getExamSubject($exam_subject_id);

            $data['subject_detail']  = $subject_detail;
            $data['attendence_exam'] = $this->attendence_exam;
            $data['resultlist']      = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addmark', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Delete Batch';
        if (!$this->examgroup_model->remove($id)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">This exam group is in use and cannot be deleted.</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Record deleted successfully.</div>');
        }
        redirect('admin/examgroup');
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('exam', 'can_edit')) {
            access_denied();
        }

        $data['id']            = $id;
        $examgroup             = $this->examgroup_model->get($id);
        $data['examgroup']     = $examgroup;
        $data['examType']      = $this->exam_type;
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/examgroup/examgroupEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $is_active = 0;

            if ($this->examgroup_model->groupNameExists($this->input->post('name'), $this->input->post('exam_type'), $this->input->post('id'))) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">An exam group with this name and type already exists.</div>');
                redirect('admin/examgroup/edit/' . $id);
            }

            $data = array(
                'id'          => $this->input->post('id'),
                'name'        => $this->input->post('name'),
                'exam_type'   => $this->input->post('exam_type'),
                'is_active'   => $is_active,
                'description' => $this->input->post('description'),
            );
            $insert_id = $this->examgroup_model->add($data);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/examgroup/index');
        }
    }

    public function getByClassSection()
    {
        $section_id = $this->input->post('section_id');
        $data       = $this->examgroup_model->getStudentBatch($section_id);
        echo json_encode($data);
    }

    public function addexam($id)
    {

        if (!$this->rbac->hasPrivilege('exam', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $data['title']      = 'Add Batch';
        $data['title_list'] = 'Recent Batch';

        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['examType']    = $this->exam_type;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;
        $subjectlist         = $this->subject_model->get();
        $data['subjectlist'] = $subjectlist;

        $data['current_session'] = $this->sch_current_session;

        $data['examgroup'] = $this->examgroup_model->get($id);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addexam', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function subjectstudent()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
                'session_id' => form_error('session_id'),
                'subject_id' => form_error('subject_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $exam_subject_id                                = $this->input->post('subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $exam_subject_id;
            $class_id                                       = $this->input->post('class_id');
            $section_id                                     = $this->input->post('section_id');
            $session_id                                     = $this->input->post('session_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['section_id']                             = $this->input->post('section_id');
            $data['session_id']                             = $this->input->post('session_id');
            $subject_detail = $this->batchsubject_model->getExamSubject($exam_subject_id);
            $exam_detail    = !empty($subject_detail) ? $this->examgroup_model->getExamByID($subject_detail->exam_group_class_batch_exams_id) : null;

            if (empty($subject_detail)
                || (int) $subject_detail->class_id !== (int) $class_id
                || (int) $subject_detail->section_id !== (int) $section_id
                || empty($exam_detail)
                || (int) $exam_detail->session_id !== (int) $session_id) {
                echo json_encode(array(
                    'status' => 0,
                    'error'  => array('subject_id' => 'The selected subject does not belong to this class, section and session.'),
                ));
                return;
            }

            $roster = $this->examroster_model->openMarksEntry(
                $exam_detail->id,
                $class_id,
                $section_id,
                (int) $this->customlib->getStaffID()
            );
            if (empty($roster['status'])) {
                echo json_encode(array('status' => 0, 'error' => array('roster' => $roster['message'])));
                return;
            }

            $resultlist = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);

            $data['subject_detail']  = $subject_detail;
            $data['attendence_exam'] = $this->attendence_exam;
            $data['resultlist']      = $resultlist;

            $student_exam_page = $this->load->view('admin/examgroup/_partialstudentmarkEntry', $data, true);

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function examstudent()
    {
        if (!$this->rbac->hasPrivilege('exam_assign_view_student', 'can_view')) {
            access_denied();
        }
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->form_validation->run() == false) {
            $msg = array(
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
                'exam_id'    => form_error('exam_id'),
            );
            $array = array('status' => 0, 'error' => $msg);
            echo json_encode($array);
        } else {

            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $data['class_id']   = (int) $this->input->post('class_id');
            $data['section_id'] = (int) $this->input->post('section_id');
            $data['exam_id']    = (int) $this->input->post('exam_id');
            $sync = $this->examroster_model->sync($data['exam_id'], $data['class_id'], $data['section_id'], (int) $this->customlib->getStaffID());
            if (empty($sync['status'])) {
                echo json_encode(array('status' => 0, 'error' => array('roster' => $sync['message'])));
                return;
            }
            $data['roster'] = $this->examroster_model->getRoster($data['exam_id'], $data['class_id'], $data['section_id']);
            $student_exam_page = $this->load->view('admin/examgroup/_partialexamRoster', $data, true);
            $array              = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function saverosterexclusions()
    {
        if (!$this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) {
            access_denied();
        }
        $exam_id = (int) $this->input->post('exam_id');
        $class_id = (int) $this->input->post('class_id');
        $section_id = (int) $this->input->post('section_id');
        if ($exam_id < 1 || $class_id < 1 || $section_id < 1) {
            echo json_encode(array('status' => 0, 'error' => array('roster' => 'Select an exam, class and section.')));
            return;
        }
        $result = $this->examroster_model->saveExclusions(
            $exam_id,
            $class_id,
            $section_id,
            (array) $this->input->post('excluded_student_session_id'),
            (array) $this->input->post('exclusion_reason'),
            (int) $this->customlib->getStaffID()
        );
        if (empty($result['status'])) {
            echo json_encode(array('status' => 0, 'error' => array('roster' => $result['message'])));
            return;
        }
        $data = array(
            'class_id' => $class_id,
            'section_id' => $section_id,
            'exam_id' => $exam_id,
            'roster' => $this->examroster_model->getRoster($exam_id, $class_id, $section_id),
        );
        echo json_encode(array(
            'status' => 1,
            'message' => 'Roster exclusions saved.',
            'page' => $this->load->view('admin/examgroup/_partialexamRoster', $data, true),
        ));
    }

    public function syncroster()
    {
        if (!$this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) {
            access_denied();
        }
        $exam_id = (int) $this->input->post('exam_id');
        $class_id = (int) $this->input->post('class_id');
        $section_id = (int) $this->input->post('section_id');
        $result = $this->examroster_model->sync($exam_id, $class_id, $section_id, (int) $this->customlib->getStaffID());
        if (empty($result['status'])) {
            echo json_encode(array('status' => 0, 'error' => array('roster' => $result['message'])));
            return;
        }
        $data = array('class_id' => $class_id, 'section_id' => $section_id, 'exam_id' => $exam_id,
            'roster' => $this->examroster_model->getRoster($exam_id, $class_id, $section_id));
        echo json_encode(array('status' => 1, 'message' => 'New active students have been synced.',
            'page' => $this->load->view('admin/examgroup/_partialexamRoster', $data, true)));
    }

    public function updaterosterstate()
    {
        if (!$this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) {
            access_denied();
        }
        $exam_id = (int) $this->input->post('exam_id');
        $class_id = (int) $this->input->post('class_id');
        $section_id = (int) $this->input->post('section_id');
        $result = $this->examroster_model->changeLifecycleState(
            $exam_id, $class_id, $section_id, (string) $this->input->post('target_status'), (int) $this->customlib->getStaffID()
        );
        if (empty($result['status'])) {
            echo json_encode(array('status' => 0, 'error' => array('roster' => $result['message'])));
            return;
        }
        $data = array('class_id' => $class_id, 'section_id' => $section_id, 'exam_id' => $exam_id,
            'roster' => $this->examroster_model->getRoster($exam_id, $class_id, $section_id));
        echo json_encode(array('status' => 1, 'message' => $result['message'],
            'page' => $this->load->view('admin/examgroup/_partialexamRoster', $data, true)));
    }
 
    public function ajaxaddexam()
    {
        $requested_exam_id = (int) $this->input->post('exam_id');
        $required_action = $requested_exam_id > 0 ? 'can_edit' : 'can_add';
        if (!$this->rbac->hasPrivilege('exam', $required_action)) {
            access_denied();
        }

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('display_order', 'Display Order', 'required|integer|greater_than_equal_to[0]');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam'       => form_error('exam'),
                'session_id' => form_error('session_id'),
                'display_order' => form_error('display_order'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $exam_id    = $this->input->post('exam_id');
            $is_active  = $this->input->post('is_active');
            $is_publish = $this->input->post('is_publish');

            if (isset($is_active)) {
                $is_active = 1;
            } else {
                $is_active = 0;
            }

            if (isset($is_publish)) {
                $is_publish = 1;
            } else {
                $is_publish = 0;
            }

            $postarray = array(
                'exam'          => $this->input->post('exam'),
                'exam_group_id' => $this->input->post('exam_group_id'),
                'session_id'    => $this->input->post('session_id'),
                'is_active'     => $is_active,
                'is_publish'    => $is_publish,
                'description'   => $this->input->post('description'),
                'display_order' => (int) $this->input->post('display_order'),
            );

            if ($this->examgroup_model->examNameExists(
                $this->input->post('exam_group_id'),
                $this->input->post('session_id'),
                $this->input->post('exam'),
                $exam_id
            )) {
                echo json_encode(array('status' => 0, 'error' => array('exam' => 'An exam with this name already exists in the selected group and session.')));
                return;
            }

            if ($exam_id != 0) {
                $postarray['id'] = $exam_id;
            }

            $inserted_id = $this->examgroup_model->add_exam($postarray);
            if ($inserted_id === false) {
                echo json_encode(array('status' => 0, 'error' => array('save' => 'Exam could not be saved. Please try again.')));
                return;
            }
            $saved_exam_id = (int) $inserted_id;
            $exam_data     = $this->examgroup_model->getExamByID($saved_exam_id);

            $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($saved_exam_id);
            $student_exams = array('exam' => $exam_data, 'exam_result' => $exam_students);
            $s=$this->mailsmsconf->mailsms('exam_result', $student_exams);
         
           if ($exam_id != 0) {
               $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('update_message'));
            }else{
                 $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            }
           
            echo json_encode($array);
        }
    }

    public function getExamsByExamGroup()
    {
        $exam_group_id = $this->input->post('exam_group_id');
        $exams         = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);

        $array = array('status' => '1', 'error' => '', 'result' => $exams);
        echo json_encode($array);
    }

    public function entrymarks()
    {
        if (!$this->rbac->hasPrivilege('exam_marks', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_class_batch_exam_subject_id', 'Subject', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_class_batch_exam_subject_id' => form_error('exam_group_class_batch_exam_subject_id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $subject_id    = (int) $this->input->post('exam_group_class_batch_exam_subject_id');
            $subject       = $this->batchsubject_model->getExamSubject($subject_id);
            $student_ids   = array_values(array_unique(array_map('intval', (array) $this->input->post('exam_group_student_id'))));

            if (empty($subject)) {
                echo json_encode(array('status' => 'fail', 'error' => array('subject' => 'The selected exam subject does not exist.')));
                return;
            }

            $exam = $this->examgroup_model->getExamByID($subject->exam_group_class_batch_exams_id);
            if (empty($exam)) {
                echo json_encode(array('status' => 'fail', 'error' => array('exam' => 'The selected exam does not exist.')));
                return;
            }
            $roster_status = $this->examroster_model->getScopeStatus($exam->id, $subject->class_id, $subject->section_id);
            if (in_array($roster_status, array('locked', 'published'), true)) {
                echo json_encode(array('status' => 'fail', 'error' => array('roster' => 'This exam roster is ' . str_replace('_', ' ', $roster_status) . '.')));
                return;
            }

            $allowed_students = $this->examgroupstudent_model->getAllowedExamStudents($student_ids, $exam->id, $exam->session_id);
            if (count($allowed_students) !== count($student_ids)) {
                echo json_encode(array('status' => 'fail', 'error' => array('students' => 'One or more students do not belong to the selected exam session.')));
                return;
            }

            $insert_array = array();
            $errors       = array();
            $max_marks    = (float) $subject->max_marks;
            $valid_attendance = array('present', 'absent');

            foreach ($student_ids as $student_id) {
                $attendance = strtolower(trim((string) $this->input->post('exam_group_student_attendance_' . $student_id)));
                $attendance = $attendance === '' ? 'present' : $attendance;
                if (!in_array($attendance, $valid_attendance, true)) {
                    $errors[] = 'Invalid attendance value for student row ' . $student_id . '.';
                    continue;
                }

                $posted_marks = trim((string) $this->input->post('exam_group_student_mark_' . $student_id));
                if ($attendance === 'absent') {
                    $marks = null;
                } elseif ($posted_marks === '' || !is_numeric($posted_marks)) {
                    $errors[] = 'Marks are required for every present student.';
                    continue;
                } else {
                    $marks = (float) $posted_marks;
                    if ($marks < 0 || $marks > $max_marks) {
                        $errors[] = 'Marks must be between 0 and ' . number_format($max_marks, 2) . '.';
                        continue;
                    }
                }

                $insert_array[] = array(
                    'exam_group_class_batch_exam_subject_id' => $subject_id,
                    'exam_group_class_batch_exam_student_id' => $student_id,
                    'attendence'                             => $attendance,
                    'get_marks'                              => $marks,
                    'theory_marks'                           => strtolower($subject->subject_type) === 'practical' ? null : $marks,
                    'practical_marks'                        => strtolower($subject->subject_type) === 'practical' ? $marks : null,
                    'grade_value'                            => null,
                    'note'                                   => trim((string) $this->input->post('exam_group_student_note_' . $student_id)),
                    'entered_by'                             => (int) $this->customlib->getStaffID(),
                    'marks_updated_at'                       => date('Y-m-d H:i:s'),
                    '_session_id'                            => (int) $exam->session_id,
                    '_exam_id'                               => (int) $exam->id,
                    '_student_session_id'                    => $allowed_students[$student_id],
                );
            }

            if (!empty($errors)) {
                echo json_encode(array('status' => 'fail', 'error' => array('marks' => implode('<br>', array_unique($errors)))));
                return;
            }

            if (!$this->examgroupstudent_model->add_result($insert_array)) {
                echo json_encode(array('status' => 'fail', 'error' => array('save' => 'Marks could not be saved. Please try again.')));
                return;
            }

            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getexam()
    {
        $examgroup_id     = $this->input->post('examgroup_id');
        $data['examList'] = $this->examgroup_model->getExamByExamGroup($examgroup_id);

        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamList', $data, true);

        echo json_encode($data);
    }

    public function connectexams()
    {
        $examgroup_id         = $this->input->post('examgroup_id');
        $data['examList']     = $this->examgroup_model->getExamByExamGroupConnection($examgroup_id);
        $data['examgroup_id'] = $examgroup_id;

        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamListConnection', $data, true);
        echo json_encode($data);
    }

    public function getExamByID()
    {
        $exam_id = $this->input->post('exam_id');
        $result  = $this->examgroup_model->getExamByID($exam_id);
        if (!empty($result)) {
            $result->date_from = $this->customlib->dateformat($result->date_from);
            $result->date_to   = $this->customlib->dateformat($result->date_to);
        }
        $data['exam'] = $result;
        echo json_encode($data);
    }

    public function getexamSubjects()
    {
        $exam_id                        = $this->input->post('exam_id');
        $class_batch_id                 = $this->input->post('class_batch_id');
        $exam_group_ids                 = $this->input->post('exam_group_id');
        $class_id                       = $this->input->post('class_id');
        $section_id                     = $this->input->post('section_id');
        $data['examgroupDetail']        = $this->examgroup_model->getExamByID($exam_id);
        $all_sections = (string) $section_id === 'all';
        $data['all_sections_mode'] = $all_sections;
        $data['section_summary'] = '';
        $data['section_conflicts'] = array();
        $selected_section_ids = array_values(array_unique(array_filter(array_map('intval', (array) $this->input->post('section_ids')))));
        if ($all_sections && !empty($class_id) && !empty($data['examgroupDetail'])) {
            $scopes = $this->getClassScheduleScopes($class_id, $data['examgroupDetail']->session_id, $selected_section_ids);
            $data['batch_subjects'] = $scopes['subjects'];
            $data['section_summary'] = implode(', ', $scopes['section_names']);
            $selected_subjects = array();
            $subject_profiles = array();
            $different_subjects = array();
            foreach ($scopes['sections'] as $scope_section_id => $allowed) {
                foreach ($this->batchsubject_model->getExamSubjects($exam_id, $class_id, $scope_section_id) as $exam_subject) {
                    $subject_id = (int) $exam_subject->subject_id;
                    if (!isset($allowed[$subject_id])) {
                        continue;
                    }
                    $profile = array(
                        $exam_subject->date_from, $exam_subject->time_from, $exam_subject->duration,
                        $exam_subject->credit_hours, $exam_subject->max_marks, $exam_subject->min_marks,
                        $exam_subject->theory_max_marks, $exam_subject->theory_min_marks,
                        $exam_subject->practical_max_marks, $exam_subject->practical_min_marks,
                        $exam_subject->is_grade_only,
                    );
                    if (isset($subject_profiles[$subject_id]) && $subject_profiles[$subject_id] != $profile) {
                        $different_subjects[$subject_id] = true;
                    }
                    if (!isset($subject_profiles[$subject_id])) {
                        $subject_profiles[$subject_id] = $profile;
                        $selected_subjects[$subject_id] = $exam_subject;
                    }
                }
            }
            $data['exam_subjects'] = array();
            foreach ($data['batch_subjects'] as $subject) {
                if (isset($selected_subjects[(int) $subject['id']])) {
                    $data['exam_subjects'][] = $selected_subjects[(int) $subject['id']];
                }
                if (isset($different_subjects[(int) $subject['id']])) {
                    $data['section_conflicts'][] = $subject['name'];
                }
            }
        } else {
            $data['exam_subjects'] = (!empty($class_id) && !empty($section_id)) ? $this->batchsubject_model->getExamSubjects($exam_id, $class_id, $section_id) : array();
            $data['batch_subjects'] = (!empty($class_id) && !empty($section_id) && !empty($data['examgroupDetail'])) ? $this->batchsubject_model->getClassSectionSubjects($class_id, $section_id, $data['examgroupDetail']->session_id) : array();
        }
        $class_subject_orders = array();
        foreach ($data['batch_subjects'] as $class_subject) {
            $class_subject_orders[(int) $class_subject['id']] = (int) $class_subject['display_order'];
        }
        foreach ($data['exam_subjects'] as $exam_subject) {
            if (isset($class_subject_orders[(int) $exam_subject->subject_id])) {
                $exam_subject->subject_order = $class_subject_orders[(int) $exam_subject->subject_id];
            }
        }
        $data['classlist']              = $this->class_model->get();
        $data['selected_class_id']      = $class_id;
        $data['selected_section_id']    = $section_id;
        $data['selected_section_ids']   = $selected_section_ids;
        
        $data['exam_id']                = $exam_id;
        $data['exam_subjects_count']    = count($data['exam_subjects']);

        $data['batch_subject_dropdown'] = $this->load->view('admin/examgroup/_partialexamSubjectDropdown', $data, true);

        $data['subject_page']           = $this->load->view('admin/examgroup/_partialexamSubjects', $data, true);

        echo json_encode($data);
    }

    private function getClassScheduleScopes($class_id, $session_id, $selected_section_ids = array())
    {
        $sections = array();
        $section_names = array();
        $subjects = array();
        foreach ($this->section_model->getClassBySection($class_id) as $section) {
            $section_id = (int) $section['section_id'];
            if (!empty($selected_section_ids) && !in_array($section_id, $selected_section_ids, true)) {
                continue;
            }
            $assigned = $this->batchsubject_model->getClassSectionSubjects($class_id, $section_id, $session_id);
            if (empty($assigned)) {
                continue;
            }
            $sections[$section_id] = array();
            $section_names[] = $section['section'];
            foreach ($assigned as $subject) {
                $subject_id = (int) $subject['id'];
                $sections[$section_id][$subject_id] = (int) $subject['display_order'];
                if (!isset($subjects[$subject_id]) || (int) $subject['display_order'] < (int) $subjects[$subject_id]['display_order']) {
                    $subjects[$subject_id] = $subject;
                }
            }
        }
        $subjects = array_values($subjects);
        usort($subjects, function ($left, $right) {
            $order = (int) $left['display_order'] - (int) $right['display_order'];
            return $order !== 0 ? $order : strcmp($left['name'], $right['name']);
        });
        return array('sections' => $sections, 'section_names' => $section_names, 'subjects' => $subjects);
    }

    public function getSubjectByExam()
    {
        $data                     = array();
        $id                       = (int) $this->input->post('recordid');
        $class_id                 = (int) $this->input->post('class_id');
        $section_id               = (int) $this->input->post('section_id');
        $data['examgroupDetail']  = $this->examgroup_model->getExamByID($id);
        $data['selected_class_id']   = $class_id;
        $data['selected_section_id'] = $section_id;
        $data['classlist']           = $this->class_model->get();
        $data['sectionlist']         = !empty($class_id) ? $this->section_model->getClassBySection($class_id) : array();
        $data['current_session']     = $this->sch_current_session;
        $data['filter_applied']      = !empty($class_id) && !empty($section_id);
        $data['exam_subjects']       = $data['filter_applied']
            ? $this->batchsubject_model->getExamSubjects($id, $class_id, $section_id)
            : array();

        if (empty($data['examgroupDetail'])) {
            echo json_encode(array('status' => 0, 'message' => 'Exam not found.'));
            return;
        }

        $data['subject_page'] = $this->load->view('admin/examgroup/_getSubjectByExam', $data, true);
        echo json_encode(array('status' => 1, 'subject_page' => $data['subject_page']));
    }

    public function addexamsubject()
    {
        if (!$this->rbac->hasPrivilege('exam_subject', 'can_add') && !$this->rbac->hasPrivilege('exam_subject', 'can_edit')) {
            access_denied();
        }

        $student_id = '';
        $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'examgroup_id'                   => form_error('examgroup_id'),
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
                'class_id'                       => form_error('class_id'),
                'section_id'                     => form_error('section_id'),
            );

            $array = array('status' => '0', 'error' => $msg, 'message' => '');
        } else {
            $insert_array  = array();
            $update_array  = array();
            $subject_array = array();

            $not_be_del = array();

            $exam_id = (int) $this->input->post('exam_group_class_batch_exam_id');
            $class_id = (int) $this->input->post('class_id');
            $all_sections = (string) $this->input->post('section_id') === 'all';
            $section_id = $all_sections ? 0 : (int) $this->input->post('section_id');
            $exam_detail = $this->examgroup_model->getExamByID($exam_id);
            if (empty($exam_detail) || (int) $exam_detail->exam_group_id !== (int) $this->input->post('examgroup_id')) {
                echo json_encode(array('status' => '0', 'error' => array('exam' => 'The selected exam is invalid.'), 'message' => ''));
                return;
            }

            $selected_section_ids = array_values(array_unique(array_filter(array_map('intval', (array) $this->input->post('section_ids')))));
            if ($all_sections && empty($selected_section_ids)) {
                echo json_encode(array('status' => '0', 'error' => array('section' => 'Select at least one section.'), 'message' => ''));
                return;
            }
            $scope_data = $all_sections ? $this->getClassScheduleScopes($class_id, $exam_detail->session_id, $selected_section_ids) : null;
            if ($all_sections && count($scope_data['sections']) !== count($selected_section_ids)) {
                echo json_encode(array('status' => '0', 'error' => array('section' => 'Every selected section needs an assigned subject group for this session.'), 'message' => ''));
                return;
            }
            if ($all_sections && empty($scope_data['sections'])) {
                echo json_encode(array('status' => '0', 'error' => array('section' => 'No section has assigned subjects for this class and session.'), 'message' => ''));
                return;
            }
            $allowed_subject_rows = $all_sections ? $scope_data['subjects'] : $this->batchsubject_model->getClassSectionSubjects($class_id, $section_id, $exam_detail->session_id);
            $allowed_subjects = array();
            foreach ($allowed_subject_rows as $allowed_subject) {
                $allowed_subjects[(int) $allowed_subject['id']] = array(
                    'type' => strtolower($allowed_subject['type']),
                    'display_order' => (int) $allowed_subject['display_order'],
                );
            }

            $rows = (array) $this->input->post('rows');
            $seen_subjects = array();
            foreach ($rows as $row_key => $row_value) {
                $posted_subject_id = trim((string) $this->input->post('subject_' . $row_value));
                if ($posted_subject_id !== '') {
                    if (!isset($allowed_subjects[(int) $posted_subject_id])) {
                        echo json_encode(array('status' => '0', 'error' => array('subject' => 'A subject is not assigned to this class, section and session.'), 'message' => ''));
                        return;
                    }
                    if (isset($seen_subjects[$posted_subject_id])) {
                        $array = array(
                            'status'  => '0',
                            'error'   => array('subject' => 'A subject can be added only once for the selected class and section.'),
                            'message' => '',
                        );
                        echo json_encode($array);
                        return;
                    }
                    $seen_subjects[$posted_subject_id] = true;
                }
                if ($posted_subject_id === '') {
                    continue;
                }

                $subject_order = (int) $allowed_subjects[(int) $posted_subject_id]['display_order'];

                $theory_max = trim((string) $this->input->post('theory_max_marks_' . $row_value));
                $theory_min = trim((string) $this->input->post('theory_min_marks_' . $row_value));
                $practical_enabled = (int) $this->input->post('practical_enabled_' . $row_value) === 1;
                $practical_max = $practical_enabled ? trim((string) $this->input->post('practical_max_marks_' . $row_value)) : '0';
                $practical_min = $practical_enabled ? trim((string) $this->input->post('practical_min_marks_' . $row_value)) : '0';
                $is_grade_only = (int) $this->input->post('is_grade_only_' . $row_value) === 1;
                if (!$is_grade_only && (!is_numeric($theory_max) || !is_numeric($theory_min) || (float) $theory_max <= 0 || (float) $theory_min < 0 || (float) $theory_min > (float) $theory_max)) {
                    echo json_encode(array('status' => '0', 'error' => array('marks' => 'Theory maximum must be greater than zero and theory minimum must be within the maximum.'), 'message' => ''));
                    return;
                }
                if ($practical_enabled && !$is_grade_only && (!is_numeric($practical_max) || !is_numeric($practical_min) || (float) $practical_max <= 0 || (float) $practical_min < 0 || (float) $practical_min > (float) $practical_max)) {
                    echo json_encode(array('status' => '0', 'error' => array('marks' => 'Practical maximum must be greater than zero and practical minimum must be within the maximum.'), 'message' => ''));
                    return;
                }
                $max_marks = $is_grade_only ? 0 : ((float) $theory_max + (float) $practical_max);
                $min_marks = $is_grade_only ? 0 : ((float) $theory_min + (float) $practical_min);

                $update_id = $all_sections ? 0 : (int) $this->input->post('prev_row[' . $row_value . ']');
                if ($update_id == 0) {
                    $date_from = trim((string) $this->input->post('date_from_' . $row_value));
                    $time_from = trim((string) $this->input->post('time_from' . $row_value));
                    $duration = trim((string) $this->input->post('duration' . $row_value));
                    if ($date_from === '' || $time_from === '' || $duration === '') {
                        echo json_encode(array(
                            'status' => '0',
                            'error' => array('subject' => 'Date, time and duration are required for every selected subject.'),
                            'message' => '',
                        ));
                        return;
                    }

                    $insert_array[] = array(

                            'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                            'class_id'                        => $this->input->post('class_id'),
                            'section_id'                      => $this->input->post('section_id'),
                            'subject_id'                      => $this->input->post('subject_' . $row_value),
                            'credit_hours'                    => $this->input->post('credit_hours_' . $row_value),
                            'date_from'                       => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                            'time_from'                       => $this->input->post('time_from' . $row_value),
                            'duration'                        => $this->input->post('duration' . $row_value),
                            'room_no'                         => $this->input->post('room_no_' . $row_value),
                            'max_marks'                       => $max_marks,
                            'min_marks'                       => $min_marks,
                            'theory_max_marks'                => $is_grade_only ? null : (float) $theory_max,
                            'theory_min_marks'                => $is_grade_only ? null : (float) $theory_min,
                            'practical_max_marks'             => $practical_enabled && !$is_grade_only ? (float) $practical_max : null,
                            'practical_min_marks'             => $practical_enabled && !$is_grade_only ? (float) $practical_min : null,
                            'subject_order'                   => $subject_order,
                            'is_grade_only'                   => $is_grade_only ? 1 : 0,
                    );

                } else {
                    $not_be_del[]   = $update_id;
                    $update_array[] = array(
                        'id'                              => $update_id,
                        'credit_hours'                    => $this->input->post('credit_hours_' . $row_value),
                        'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                        'class_id'                        => $this->input->post('class_id'),
                        'section_id'                      => $this->input->post('section_id'),
                        'subject_id'                      => $this->input->post('subject_' . $row_value),
                        'date_from'                       => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                        'time_from'                       => $this->input->post('time_from' . $row_value),
                        'duration'                        => $this->input->post('duration' . $row_value),
                        'room_no'                         => $this->input->post('room_no_' . $row_value),
                        'max_marks'                       => $max_marks,
                        'min_marks'                       => $min_marks,
                        'theory_max_marks'                => $is_grade_only ? null : (float) $theory_max,
                        'theory_min_marks'                => $is_grade_only ? null : (float) $theory_min,
                        'practical_max_marks'             => $practical_enabled && !$is_grade_only ? (float) $practical_max : null,
                        'practical_min_marks'             => $practical_enabled && !$is_grade_only ? (float) $practical_min : null,
                        'subject_order'                   => $subject_order,
                        'is_grade_only'                   => $is_grade_only ? 1 : 0,
                    );
                }
            }

            if (empty($insert_array) && empty($update_array)) {
                echo json_encode(array('status' => '0', 'error' => array('subject' => 'No subjects were submitted. Existing subjects have not been changed.'), 'message' => ''));
                return;
            }
            if ($all_sections) {
                $managed_subject_ids = array();
                foreach (array_keys($scope_data['sections']) as $scope_section_id) {
                    $scope_status = $this->examroster_model->getScopeStatus($exam_id, $class_id, $scope_section_id);
                    if (!in_array($scope_status, array('draft', 'schedule_ready'), true)) {
                        echo json_encode(array('status' => '0', 'error' => array('roster' => 'A section has marks entry open or is locked/published. Use the section-specific editor for that section.'), 'message' => ''));
                        return;
                    }
                    foreach ($this->batchsubject_model->getExamSubjects($exam_id, $class_id, $scope_section_id) as $scheduled_subject) {
                        if (isset($scope_data['sections'][$scope_section_id][(int) $scheduled_subject->subject_id])) {
                            $managed_subject_ids[(int) $scheduled_subject->subject_id] = true;
                        }
                    }
                }
                if ($this->db->trans_begin() === false) {
                    echo json_encode(array('status' => '0', 'error' => array('subject' => 'Class schedule transaction could not start.'), 'message' => ''));
                    return;
                }
                try {
                    $save_result = $this->examsubject_model->saveClassSchedule($insert_array, $exam_id, $class_id, $scope_data['sections'], array_keys($managed_subject_ids));
                    if (empty($save_result['status'])) {
                        throw new RuntimeException($save_result['message']);
                    }
                    $this->load->model('examstream_model');
                    foreach (array_keys($scope_data['sections']) as $scope_section_id) {
                        $this->examstream_model->syncExamSubjectStreams($exam_id, $class_id, $scope_section_id);
                        $roster = $this->examroster_model->markScheduleReady($exam_id, $class_id, $scope_section_id, (int) $this->customlib->getStaffID());
                        if (empty($roster['status'])) {
                            throw new RuntimeException($roster['message']);
                        }
                    }
                    if ($this->db->trans_status() === false || $this->db->trans_commit() === false) {
                        throw new RuntimeException('Class schedule and rosters could not be committed.');
                    }
                } catch (Throwable $error) {
                    $this->db->trans_rollback();
                    echo json_encode(array('status' => '0', 'error' => array('subject' => $error->getMessage()), 'message' => ''));
                    return;
                }
                echo json_encode(array('status' => '1', 'error' => '', 'message' => 'Class schedule saved for ' . count($scope_data['sections']) . ' sections.'));
                return;
            }
            $save_result = $this->examsubject_model->add($insert_array, $update_array, $not_be_del, $exam_id, $class_id, $section_id);
            if (empty($save_result['status'])) {
                echo json_encode(array('status' => '0', 'error' => array('subject' => $save_result['message']), 'message' => ''));
                return;
            }
            $this->load->model('examstream_model');
            $this->examstream_model->syncExamSubjectStreams($exam_id, $class_id, $section_id);

            $roster = $this->examroster_model->sync($exam_id, $class_id, $section_id, (int) $this->customlib->getStaffID());
            if (empty($roster['status'])) {
                echo json_encode(array('status' => '0', 'error' => array('roster' => $roster['message']), 'message' => ''));
                return;
            }
            $this->examroster_model->markScheduleReady($exam_id, $class_id, $section_id, (int) $this->customlib->getStaffID());

            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    public function assign($id)
    {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Batch');
        $this->session->set_userdata('sub_menu', 'examgroup/index');
        $data['id']        = $id;
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $examgroup         = $this->examgroup_model->getExamGroupDetailByID($id);

        $data['examgroup']   = $examgroup;
        $session_result      = $this->session_model->get();
        $data['sessionlist'] = $session_result;

        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['class_id']     = $this->input->post('class_id');
            $data['section_id']   = $this->input->post('section_id');
            $data['session_id']   = $this->input->post('session_id');
            $data['examgroup_id'] = $this->input->post('examgroup_id');

            $resultlist = $this->examgroupstudent_model->searchExamGroupStudents($data['examgroup_id'], $data['class_id'], $data['section_id'], $data['session_id']);

            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/assign', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addstudent()
    {
        $this->form_validation->set_rules('exam_group', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group' => form_error('exam_group'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $array_insert = array();
            $array_delete = array();
            $exam_group   = $this->input->post('exam_group');

            $students_id  = $this->input->post('students_id');
            $all_students = $this->input->post('all_students');
            $students     = array();
            if (!isset($students_id)) {
                $students_id = array();
            }
            if (!empty($all_students)) {
                foreach ($all_students as $all_students_key => $all_students_value) {
                    if (in_array($all_students_value, $students_id)) {

                        $array_insert[] = array(
                            'exam_group_id'      => $exam_group,
                            'student_id'         => $all_students_value,
                            'student_session_id' => $all_students_value,
                        );
                    } else {
                        $array_delete[] = $all_students_value;
                    }
                }
            }

            $this->examgroupstudent_model->add($array_insert, $array_delete, $exam_group);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function ajaxConnectForm()
    {
        if (isset($_POST['action'])) {
            if ($this->input->post('action') == "reset") {
                $exam_group_id = $this->input->post('examgroup_id');
                $this->examgroup_model->deleteExamGroupConnection($exam_group_id);
                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('update_message'));
                echo json_encode($array);

            } elseif ($this->input->post('action') == "save") {

                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');

                if ($this->form_validation->run() == false) {
                    $data = array(
                        'examgroup_id' => form_error('examgroup_id'),
                    );
                    $array = array('status' => 0, 'error' => $data);
                    echo json_encode($array);
                } else {
                    $array      = array();
                    $exam_array = $this->input->post('exam[]');
                    if (!empty($exam_array)) {
                        if (count($exam_array) <= 1) {
                            $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_select_atleast_two_or_more_exams'));
                        } else {

                            $exam_group = $this->examgroup_model->verifyExamConnection($exam_array);

                            if ($exam_group['no_record']) {
                                if (count($exam_group['exam_subject_array']) != count($exam_array)) {
                                    $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                    $insert_success = 0;

                                } else {

                                    reset($exam_group['exam_subject_array']);
                                    $result = key($exam_group['exam_subject_array']);

                                    $insert_success = 1;
                                    foreach ($exam_group['exam_subject_array'] as $exam_subject_key => $exam_subject_value) {

                                        $compair_result = $this->compare_multi_Arrays($exam_group['exam_subject_array'][$result], $exam_group['exam_subject_array'][$exam_subject_key]);

                                        if ($compair_result) {

                                            if (!empty($compair_result['more']) || !empty($compair_result['less']) || !empty($compair_result['diff'])) {
                                                $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                                $insert_success = 0;
                                                break;
                                            }
                                        } else {
                                            $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                            $insert_success = 0;
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('exams_subject_may_be_empty_please_check_exam_subjects'));
                                $insert_success = 0;
                            }

                            if ($insert_success) {
                                $insert_array  = array();
                                $exam_group_id = $this->input->post('examgroup_id');
                                if (!empty($exam_array)) {
                                    foreach ($exam_array as $exam_key => $exam_value) {

                                        $insert_array[] = array(
                                            'exam_group_id'                   => $exam_group_id,
                                            'exam_group_class_batch_exams_id' => $exam_value,
                                            'exam_weightage'                  => $this->input->post('exam_' . $exam_value),
                                        );
                                    }
                                }

                                $this->examgroup_model->connectExam($insert_array, $exam_group_id);
                                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('exam_connected_successfully'));
                            }
                        }
                    } else {
                        $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('no_exams_selected'));
                    }

                    echo json_encode($array);
                }
            }
        }

    }

    public function compare_multi_Arrays($array1, $array2)
    {
        if (!empty($array1) && !empty($array2)) {
            $result = array("more" => array(), "less" => array(), "diff" => array());
            foreach ($array1 as $k => $v) {
                if (is_array($v) && isset($array2[$k]) && is_array($array2[$k])) {
                    $sub_result = compare_multi_Arrays($v, $array2[$k]);

                    foreach (array_keys($sub_result) as $key) {
                        if (!empty($sub_result[$key])) {
                            $result[$key] = array_merge_recursive($result[$key], array($k => $sub_result[$key]));
                        }
                    }
                } else {
                    if (isset($array2[$k])) {
                        if ($v !== $array2[$k]) {
                            $result["diff"][$k] = array("from" => $v, "to" => $array2[$k]);
                        }
                    } else {
                        $result["more"][$k] = $v;
                    }
                }
            }
            foreach ($array2 as $k => $v) {
                if (!isset($array1[$k])) {
                    $result["less"][$k] = $v;
                }
            }
            return $result;
        }
        return false;
    }

    public function getExamGroupByClassSection()
    {
        $exam_group = array();
        $class_id   = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $exam_group = $this->examgroup_model->getExamGroupByClassSection($class_id, $section_id, $session_id);
        echo json_encode(array('status' => 1, 'exam_group' => $exam_group));
    }

    public function entrystudents()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {

            $data = array(
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
            );

            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $check_alreay_inserted_students = array();
            $state                          = 1;
            $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
            $student_session                = $this->input->post('student_session_id');
            $all_students                   = $this->input->post('all_students');
            $insert_array                   = array();
            if (isset($student_session) && !empty($student_session)) {
                foreach ($student_session as $student_key => $student_value) {
                    $check_alreay_inserted_students[] = $this->input->post('student_' . $student_value);
                    $insert_array[]                   = array(
                        'exam_group_class_batch_exam_id' => $exam_group_class_batch_exam_id,
                        'student_id'                     => $this->input->post('student_' . $student_value),
                        'student_session_id'             => $student_value,
                    );
                }
            }

            // if (!empty($check_alreay_inserted_students)) {

            //     $student_exists = $this->examstudent_model->checkStudentExists($check_alreay_inserted_students, $exam_group_class_batch_exam_id);
            //     if (!empty($student_exists)) {
            //         $state = 0;
            //     }
            // }

            // if ($state) {
            $this->examstudent_model->add_student($insert_array, $exam_group_class_batch_exam_id, $all_students);
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            // } else {

            //     $array = array('status' => '0', 'error' => '', 'message' => $this->lang->line('some_students_are_already_added_in_other_session'));
            // }

            echo json_encode($array);
        }
    }

}
