<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
} 

class Student extends Admin_Controller
{

    public $sch_setting_detail = array();

    public function __construct()
    {
        parent::__construct();
        $this->config->load('app-config');
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('encoding_lib');
        $this->load->model("classteacher_model");
        $this->load->model("timeline_model");
        $this->load->model('Houselist_model');
        $this->load->model('Scholarregister_model');
        $this->load->model('Examstream_model');
        $this->blood_group        = $this->config->item('bloodgroup');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->role;
    }

    private function getTransportDetails($route_id, $vehroute_id)
    {
        $transport_details = array(
            'route_id'        => 0,
            'vehroute_id'     => 0,
            'transport_fees'  => 0,
        );

        if (!empty($vehroute_id)) {
            $vehroute = $this->vehroute_model->getVechileDetailByVecRouteID($vehroute_id);
            if (!empty($vehroute)) {
                $transport_details['route_id']       = (int) $vehroute->route_id;
                $transport_details['vehroute_id']    = (int) $vehroute->vec_route_id;
                $transport_details['transport_fees'] = (float) $vehroute->fare;

                return $transport_details;
            }
        }

        if (!empty($route_id)) {
            $route = $this->db->select('id,fare')->where('id', $route_id)->get('transport_route')->row();
            if (!empty($route)) {
                $transport_details['route_id']       = (int) $route->id;
                $transport_details['transport_fees'] = (float) $route->fare;
            }
        }

        return $transport_details;
    }

    public function valid_stream($stream_id)
    {
        $session_id = (int) $this->setting_model->getCurrentSession();
        $class_id   = (int) $this->input->post('class_id');
        $section_id = (int) $this->input->post('section_id');

        $requires_stream = $this->examstream_model->classRequiresStream($session_id, $class_id, $section_id);
        $target_stream_id = $requires_stream ? (int) $stream_id : 0;
        if ($requires_stream && !$this->examstream_model->isValidClassStream($session_id, $class_id, $target_stream_id, $section_id)) {
            $this->form_validation->set_message('valid_stream', 'Please select a valid stream for this class and section.');
            return false;
        }

        $student_id = (int) $this->input->post('student_id');
        if ($student_id > 0) {
            $student_session = $this->db->select('id')->where('student_id', $student_id)
                ->where('session_id', $session_id)->get('student_session')->row_array();
            if (!empty($student_session)) {
                $change_error = $this->examstream_model->studentStreamChangeError($student_session['id'], $target_stream_id);
                if ($change_error !== '') {
                    $this->form_validation->set_message('valid_stream', $change_error);
                    return false;
                }
            }
        }

        return true;
    }

    private function postedStreamId($session_id, $class_id, $section_id)
    {
        $stream_id = (int) $this->input->post('stream_id');
        return $this->examstream_model->isValidClassStream($session_id, $class_id, $stream_id, $section_id) ? $stream_id : 0;
    }

    private function storeSecureUpload($field, $relative_directory, array $allowed_extensions, array $allowed_mime_types, $prefix = '', $max_bytes = 10485760)
    {
        if (empty($_FILES[$field]['name'])) {
            return null;
        }

        $upload = $_FILES[$field];
        if ((int) $upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
            log_message('error', 'Rejected invalid upload for field: ' . $field);
            return false;
        }

        $extension = strtolower(pathinfo(basename($upload['name']), PATHINFO_EXTENSION));
        $extensions = array_map('strtolower', $allowed_extensions);
        if ($extension === '' || !in_array($extension, $extensions, true)) {
            log_message('error', 'Rejected upload extension for field: ' . $field);
            return false;
        }

        $size = isset($upload['size']) ? (int) $upload['size'] : 0;
        if ($size <= 0 || $size > (int) $max_bytes) {
            log_message('error', 'Rejected upload size for field: ' . $field);
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $upload['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$mime || !in_array($mime, $allowed_mime_types, true)) {
            log_message('error', 'Rejected upload MIME type for field: ' . $field);
            return false;
        }

        if (strpos($mime, 'image/') === 0 && @getimagesize($upload['tmp_name']) === false) {
            log_message('error', 'Rejected malformed image for field: ' . $field);
            return false;
        }

        $directory = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . trim($relative_directory, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            log_message('error', 'Unable to create secure upload directory: ' . $directory);
            return false;
        }

        try {
            $random_name = bin2hex(random_bytes(16));
        } catch (Exception $exception) {
            $random_name = sha1(uniqid((string) mt_rand(), true));
        }

        $safe_prefix = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $prefix);
        $file_name   = $safe_prefix . $random_name . '.' . $extension;
        $destination = $directory . $file_name;

        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            log_message('error', 'Unable to store secure upload for field: ' . $field);
            return false;
        }

        @chmod($destination, 0644);
        return $file_name;
    }

    private function storeStudentImage($field, $student_id, $label = '')
    {
        $validation = $this->config->item('image_validate');
        return $this->storeSecureUpload(
            $field,
            'uploads/student_images',
            array('jpg', 'jpeg', 'png'),
            array('image/jpeg', 'image/png'),
            $student_id . $label . '_',
            (int) $validation['upload_size']
        );
    }

    private function storeStudentDocument($field, $student_id)
    {
        $validation = $this->config->item('file_validate');
        return $this->storeSecureUpload(
            $field,
            'uploads/student_documents/' . (int) $student_id,
            array('pdf', 'doc', 'xls', 'docx', 'xlsx', 'jpg', 'jpeg', 'png'),
            $validation['allowed_mime_type'],
            '',
            (int) $validation['upload_size']
        );
    }

    private function getBulkEditIdentityFields()
    {
        $fields = $this->customfield_model->getByBelong('students');
        $result = array(
            'pen'   => null,
            'apaar' => null,
        );

        foreach ($fields as $field) {
            $normalized = preg_replace('/[^a-z0-9]/', '', strtolower($field['name']));

            if ($result['pen'] === null && strpos($normalized, 'pen') !== false) {
                $result['pen'] = $field;
            }

            if ($result['apaar'] === null && (strpos($normalized, 'apaar') !== false || strpos($normalized, 'apar') !== false)) {
                $result['apaar'] = $field;
            }
        }

        return $result;
    }

    private function applyStudentIdentityColumns($data, $custom_field_post, $identity_fields = null)
    {
        if (!is_array($custom_field_post)) {
            return $data;
        }

        if ($identity_fields === null) {
            $identity_fields = $this->getBulkEditIdentityFields();
        }

        $column_map = array(
            'pen'   => 'pen_no',
            'apaar' => 'apaar_id',
        );

        foreach ($column_map as $identity_key => $column_name) {
            if (empty($identity_fields[$identity_key]['id']) || !$this->db->field_exists($column_name, 'students')) {
                continue;
            }

            $field_id = $identity_fields[$identity_key]['id'];
            if (!array_key_exists($field_id, $custom_field_post)) {
                continue;
            }

            $value = $custom_field_post[$field_id];
            $data[$column_name] = is_array($value) ? implode(',', $value) : trim((string) $value);
        }

        return $data;
    }

    public function index()
    {

        $data['title']       = 'Student List';
        $student_result      = $this->student_model->get();
        $data['studentlist'] = $student_result;
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function multiclass()
    {
        if (!$this->rbac->hasPrivilege('multi_class_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/multiclass');
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;

        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $class                   = $this->class_model->get();
            $data['classlist']       = $class;
            $data['student_due_fee'] = array();
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $classes                 = $this->classsection_model->allClassSections();

            $data['classes'] = $classes;

            $students         = $this->studentsession_model->searchMultiStudentByClassSection($class_id, $section_id);
            $data['students'] = $students;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/multiclass', $data);
        $this->load->view('layout/footer', $data);
    }

    public function studentreport()
    {
        if (!$this->rbac->hasPrivilege('student_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_report');

        $data['title']           = 'student fee';
        $data['title']           = 'student fee';
        $genderList              = $this->customlib->getGender();
        $data['genderList']      = $genderList;
        $RTEstatusList           = $this->customlib->getRteStatus();
        $data['RTEstatusList']   = $RTEstatusList;
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['student_custom_fields'] = $this->customfield_model->get_custom_fields('students', 1);
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $category             = $this->category_model->get();
        $data['categorylist'] = $category;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentReport', $data);
            $this->load->view('layout/footer', $data);
        } else {
                $class       = $this->input->post('class_id');
                $section     = $this->input->post('section_id');
                $category_id = $this->input->post('category_id');
                $gender      = $this->input->post('gender');
                $rte         = $this->input->post('rte');
                $search      = $this->input->post('search');
                if (isset($search)) {
                    if ($search == 'search_filter') {
                        $resultlist         = $this->student_model->searchByClassSectionCategoryGenderRte($class, $section, $category_id, $gender, $rte);
                        $data['resultlist'] = $resultlist;
                    }
                    $data['class_id']    = $class;
                    $data['section_id']  = $section;
                    $data['category_id'] = $category_id;
                    $data['gender']      = $gender;
                    $data['rte_status']  = $rte;
                    $this->load->view('layout/header', $data);
                    $this->load->view('student/studentReport', $data);
                    $this->load->view('layout/footer', $data);
                }
        }
    }

    public function download($student_id, $doc)
    {
        $this->load->helper('download');
        $filepath = "./uploads/student_documents/$student_id/" . $this->uri->segment(4);
        $data     = file_get_contents($filepath);
        $name     = $this->uri->segment(6);
        force_download($name, $data);
    }

    public function view($id)
    {

        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Student Details';
        $student               = $this->student_model->get($id);
        $gradeList             = $this->grade_model->get();
        $studentSession        = $this->student_model->getStudentSession($id);
        $timeline              = $this->timeline_model->getStudentTimeline($id, $status = '');
        $data["timeline_list"] = $timeline;

        $student_session_id = $studentSession["student_session_id"];

        $student_session         = $studentSession["session"];
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $current_student_session = $this->student_model->get_studentsession($student['student_session_id']);

        $data["session"]              = $current_student_session["session"];
        $student_due_fee              = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
        $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $siblings                     = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        $student_doc            = $this->student_model->getstudentdoc($id);

        $data['student_doc']    = $student_doc;
        $data['student_doc_id'] = $id;
        $category_list          = $this->category_model->get();
        $data['category_list']  = $category_list;
        $data['gradeList']      = $gradeList;
        $data['student']        = $student;
        $data['siblings']       = $siblings;
        $class_section          = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]  = $class_section;
        $session                = $this->setting_model->getCurrentSession();

        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;

        $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        $data['reason'] = $this->disable_reason_model->get();
        if ($student['is_active'] == 'no') {
            $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        }

        

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function admissionform($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $student = $this->student_model->get($id);
        if (empty($student)) {
            show_404();
        }

        $data['title']          = 'Admission Form';
        $data['student']        = $student;
        $data['sch_setting']    = $this->sch_setting_detail;
        $data['session_name']   = $this->setting_model->getCurrentSessionName();
        $data['student_doc']    = $this->student_model->getstudentdoc($id);
        $data['custom_values']  = $this->getAdmissionFormCustomValues($id);
        $data['auto_print']     = $this->input->get('auto') == '1';

        $this->load->view('layout/header', $data);
        $this->load->view('student/admission_form_print', $data);
        $this->load->view('layout/footer', $data);
    }

    private function getAdmissionFormCustomValues($student_id)
    {
        $values = array(
            'pen'          => '',
            'apaar'        => '',
            'father_aadhaar' => '',
            'mother_aadhaar' => '',
        );

        $this->db->select('custom_fields.name,custom_field_values.field_value');
        $this->db->from('custom_field_values');
        $this->db->join('custom_fields', 'custom_fields.id = custom_field_values.custom_field_id');
        $this->db->where('custom_fields.belong_to', 'students');
        $this->db->where('custom_field_values.belong_table_id', $student_id);
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $name = preg_replace('/[^a-z0-9]/', '', strtolower($row['name']));
            if ($values['pen'] === '' && strpos($name, 'pen') !== false) {
                $values['pen'] = $row['field_value'];
            }
            if ($values['apaar'] === '' && (strpos($name, 'apaar') !== false || strpos($name, 'apar') !== false)) {
                $values['apaar'] = $row['field_value'];
            }
            if ($values['father_aadhaar'] === '' && strpos($name, 'father') !== false && (strpos($name, 'aadhaar') !== false || strpos($name, 'adhar') !== false)) {
                $values['father_aadhaar'] = $row['field_value'];
            }
            if ($values['mother_aadhaar'] === '' && strpos($name, 'mother') !== false && (strpos($name, 'aadhaar') !== false || strpos($name, 'adhar') !== false)) {
                $values['mother_aadhaar'] = $row['field_value'];
            }
        }

        if ($values['pen'] === '' && $this->db->field_exists('pen_no', 'students')) {
            $row = $this->db->select('pen_no')->where('id', $student_id)->get('students')->row_array();
            $values['pen'] = isset($row['pen_no']) ? $row['pen_no'] : '';
        }
        if ($values['apaar'] === '' && $this->db->field_exists('apaar_id', 'students')) {
            $row = $this->db->select('apaar_id')->where('id', $student_id)->get('students')->row_array();
            $values['apaar'] = isset($row['apaar_id']) ? $row['apaar_id'] : '';
        }

        return $values;
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_student_sample_file.csv";
        $data     = file_get_contents($filepath);
        $name     = 'import_student_sample_file.csv';

        force_download($name, $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_delete')) {
            access_denied();
        }
        $this->student_model->remove($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/search');
    }

    public function doc_delete($id, $student_id)
    {
        $this->student_model->doc_delete($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/view/' . $student_id);
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('student', 'can_add')) {
            access_denied();
        }
       
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/create');
        $genderList                 = $this->customlib->getGender();
        $data['genderList']         = $genderList;
        $data['sch_setting']        = $this->sch_setting_detail;
        $data['title']              = 'Add Student';
        $data['title_list']         = 'Recently Added Student';
        $data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
        $data["student_categorize"] = 'class';
        $session                    = $this->setting_model->getCurrentSession();
        $student_result             = $this->student_model->getRecentRecord();
        $data['studentlist']        = $student_result;
        $class                      = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist']          = $class;
        $data['stream_map']         = $this->examstream_model->getClassStreamMap($session);
        $userdata                   = $this->customlib->getUserData();
        $category                   = $this->category_model->get();
        $data['categorylist']       = $category;
        $houses                     = $this->student_model->gethouselist();
        $data['houses']             = $houses;
        $data["bloodgroup"]         = $this->blood_group;
        $hostelList                 = $this->hostel_model->get();
        $data['hostelList']         = $hostelList;
        $vehroute_result            = $this->vehroute_model->get();
        $data['vehroutelist']       = $vehroute_result;
        $custom_fields              = $this->customfield_model->getByBelong('students');

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id   = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }
 
        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('stream_id', 'Stream', 'trim|xss_clean|callback_valid_stream');

        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');

        if (!$this->sch_setting_detail->adm_auto_insert) {

            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
        }
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        $this->form_validation->set_rules(
            'roll_no', $this->lang->line('roll_no'), array('trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );

        if ($this->form_validation->run() == false) {

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $custom_field_post  = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            if (!empty($custom_field_post)) {

                foreach ($custom_field_post as $key => $value) {
                    $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                    $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                    $array_custom     = array(
                        'belong_table_id' => 0,
                        'custom_field_id' => $key,
                        'field_value'     => $field_value,
                    );
                    $custom_value_array[] = $array_custom;
                }
            }

            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $stream_id  = $this->postedStreamId($session, $class_id, $section_id);

            $fees_discount = $this->input->post('fees_discount');

            $vehroute_id       = $this->input->post('vehroute_id');
            $transport_details = $this->getTransportDetails($this->input->post('route_id'), $vehroute_id);
            $vehroute_id       = $transport_details['vehroute_id'];
            $hostel_room_id    = $this->input->post('hostel_room_id');
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

            $data_insert = array(
                'firstname'           => $this->input->post('firstname'),
                'rte'                 => $this->input->post('rte'),
                'state'               => $this->input->post('state'),
                'city'                => $this->input->post('city'),
                'guardian_is'         => $this->input->post('guardian_is'),
                'pincode'             => $this->input->post('pincode'),
                'cast'                => $this->input->post('cast'),
                'previous_school'     => $this->input->post('previous_school'),
                'dob'                 => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'current_address'     => $this->input->post('current_address'),
                'permanent_address'   => $this->input->post('permanent_address'),
                'image'               => 'uploads/student_images/no_image.png',
                'adhar_no'            => $this->input->post('adhar_no'),
                'samagra_id'          => $this->input->post('samagra_id'),
                'bank_account_no'     => $this->input->post('bank_account_no'),
                'bank_name'           => $this->input->post('bank_name'),
                'ifsc_code'           => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email'      => $this->input->post('guardian_email'),
                'gender'              => $this->input->post('gender'),
                'guardian_name'       => $this->input->post('guardian_name'),
                'guardian_relation'   => $this->input->post('guardian_relation'),
                'guardian_phone'      => $this->input->post('guardian_phone'),
                'guardian_address'    => $this->input->post('guardian_address'),
                'vehroute_id'         => $vehroute_id,
                'hostel_room_id'      => $hostel_room_id,
                'note'                => $this->input->post('note'),
                'is_active'           => 'yes',
            );
            $data_insert = $this->applyStudentIdentityColumns($data_insert, $custom_field_post);
            $house            = $this->input->post('house');
            $blood_group      = $this->input->post('blood_group');
            $measurement_date = $this->input->post('measure_date');

            $roll_no           = $this->input->post('roll_no');
            $lastname          = $this->input->post('lastname');
            $category_id       = $this->input->post('category_id');
            $religion          = $this->input->post('religion');
            $mobileno          = $this->input->post('mobileno');
            $email             = $this->input->post('email');
            $admission_date    = $this->input->post('admission_date');
            $height            = $this->input->post('height');
            $weight            = $this->input->post('weight');
            $father_name       = $this->input->post('father_name');
            $father_phone      = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name       = $this->input->post('mother_name');
            $mother_phone      = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');

            if (isset($measurement_date)) {
                $data_insert['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if (isset($house)) {
                $data_insert['school_house_id'] = $this->input->post('house');
            }
            if (isset($blood_group)) {

                $data_insert['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data_insert['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data_insert['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data_insert['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data_insert['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data_insert['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data_insert['email'] = $this->input->post('email');
            }

            if (isset($admission_date)) {

                $data_insert['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            }

            if (isset($height)) {

                $data_insert['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data_insert['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data_insert['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data_insert['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data_insert['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data_insert['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data_insert['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
            }

            $insert                            = true;
            $data_setting                      = array();
            $data_setting['id']                = $this->sch_setting_detail->id;
            $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
            $admission_no                      = 0;

            if ($this->sch_setting_detail->adm_auto_insert) {
                if ($this->sch_setting_detail->adm_update_status) {

                    $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;

                    $last_student         = $this->student_model->lastRecord();
                    $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);

                    $admission_no         = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
                    $data_insert['admission_no'] = $admission_no;
                } else {
                    $admission_no         = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
                    $data_insert['admission_no'] = $admission_no;
                }

                $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
                if ($admission_no_exists) {
                    $insert = false;
                }
            } else {
                $data_insert['admission_no'] = $this->input->post('admission_no');
            }
            if ($insert) {
                $insert_id = $this->student_model->add($data_insert, $data_setting);
                if (!empty($custom_value_array)) {
                    $this->customfield_model->insertRecord($custom_value_array, $insert_id);
                }
                $data_new = array(
                    'student_id'      => $insert_id,
                    'class_id'        => $class_id,
                    'section_id'      => $section_id,
                    'session_id'      => $session,
                    'StreamId'        => $stream_id,
                    'route_id'        => $transport_details['route_id'],
                    'vehroute_id'     => $transport_details['vehroute_id'],
                    'transport_fees'  => $transport_details['transport_fees'],
                    'fees_discount'   => $fees_discount,
                    'is_active'       => 'yes',
                );
                $student_session_id = $this->student_model->add_student_session($data_new);
                $this->examstream_model->recordStudentStreamAssignment($student_session_id, $session, $class_id, $section_id, 0, $stream_id, (int) $this->customlib->getStaffID(), 'student_create');
                $this->studentfeemaster_model->syncTransportFee($student_session_id, $transport_details['transport_fees']);
                $user_password      = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                $sibling_id         = $this->input->post('sibling_id');
                $data_student_login = array(
                    'username' => $this->student_login_prefix . $insert_id,
                    'password' => $user_password,
                    'user_id'  => $insert_id,
                    'role'     => 'student',
                );

                $this->user_model->add($data_student_login);

                if ($sibling_id > 0) {
                    $student_sibling = $this->student_model->get($sibling_id);
                    $update_student  = array(
                        'id'        => $insert_id,
                        'parent_id' => $student_sibling['parent_id'],
                    );
                    $student_sibling = $this->student_model->add($update_student);
                } else {
                    $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                    $temp              = $insert_id;
                    $data_parent_login = array(
                        'username' => $this->parent_login_prefix . $insert_id,
                        'password' => $parent_password,
                        'user_id'  => 0,
                        'role'     => 'parent',
                        'childs'   => $temp,
                    );
                    $ins_parent_id  = $this->user_model->add($data_parent_login);
                    $update_student = array(
                        'id'        => $insert_id,
                        'parent_id' => $ins_parent_id,
                    );
                    $this->student_model->add($update_student);
                }

                if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                    $img_name = $this->storeStudentImage('file', $insert_id);
                    if ($img_name !== false) {
                        $this->student_model->add(array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name));
                    }
                }

                if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                    $img_name = $this->storeStudentImage('father_pic', $insert_id, 'father');
                    if ($img_name !== false) {
                        $this->student_model->add(array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name));
                    }
                }
                if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                    $img_name = $this->storeStudentImage('mother_pic', $insert_id, 'mother');
                    if ($img_name !== false) {
                        $this->student_model->add(array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name));
                    }
                }

                if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                    $img_name = $this->storeStudentImage('guardian_pic', $insert_id, 'guardian');
                    if ($img_name !== false) {
                        $this->student_model->add(array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name));
                    }
                }

                if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                    $first_title = $this->input->post('first_title');
                    $doc_name    = $this->storeStudentDocument('first_doc', $insert_id);
                    if ($doc_name !== false) {
                        $this->student_model->adddoc(array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $doc_name));
                    }
                }
                if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
                    $second_title = $this->input->post('second_title');
                    $doc_name     = $this->storeStudentDocument('second_doc', $insert_id);
                    if ($doc_name !== false) {
                        $this->student_model->adddoc(array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $doc_name));
                    }
                }

                if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
                    $fourth_title = $this->input->post('fourth_title');
                    $doc_name     = $this->storeStudentDocument('fourth_doc', $insert_id);
                    if ($doc_name !== false) {
                        $this->student_model->adddoc(array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $doc_name));
                    }
                }
                if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
                    $fifth_title = $this->input->post('fifth_title');
                    $doc_name    = $this->storeStudentDocument('fifth_doc', $insert_id);
                    if ($doc_name !== false) {
                        $this->student_model->adddoc(array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $doc_name));
                    }
                }
                $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                $this->mailsmsconf->mailsms('student_admission', $sender_details);

                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
                $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                if ($sibling_id > 0) {

                } else {
                    $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                    $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                redirect('student/admissionform/' . $insert_id . '?auto=1');
            } else {

                $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
                $this->load->view('layout/header', $data);
                $this->load->view('student/studentCreate', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }
  
    public function create_doc()
    {

        $this->form_validation->set_rules('first_title', $this->lang->line('title'), 'trim|required|xss_clean');
          $this->form_validation->set_rules('first_doc', $this->lang->line('document'), 'callback_handle_uploadcreate_doc');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'first_title'              => form_error('first_title'),
                'first_doc'              => form_error('first_doc')              
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $student_id = $this->input->post('student_id');
            if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                $first_title = $this->input->post('first_title');
                $doc_name    = $this->storeStudentDocument('first_doc', $student_id);
                if ($doc_name === false) {
                    echo json_encode(array('status' => 'fail', 'error' => array('first_doc' => 'Invalid document upload.'), 'message' => ''));
                    return;
                }

                $this->student_model->adddoc(array('student_id' => $student_id, 'title' => $first_title, 'doc' => $doc_name));
            }

       $msg   = $this->lang->line('success_message');
            $array = array('status' => 'success', 'error' => '', 'message' => $msg);
        
        }
        echo json_encode($array);


       
    }

public function handle_uploadcreate_doc()
    {

        $image_validate = $this->config->item('file_validate');
      
        if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {

            $file_type         = $_FILES["first_doc"]['type'];
            $file_size         = $_FILES["first_doc"]["size"];
            $file_name         = $_FILES["first_doc"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES['first_doc']['tmp_name']);
            finfo_close($finfo);


                if (!in_array($mtype, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
     

            return true;
        }else{
            $this->form_validation->set_message('handle_uploadcreate_doc', "The File Field is required");
                return false;
        }
        return true;
    }

    public function handle_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['file']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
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
            } else {
                $this->form_validation->set_message('handle_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_father_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {

            $file_type         = $_FILES["father_pic"]['type'];
            $file_size         = $_FILES["father_pic"]["size"];
            $file_name         = $_FILES["father_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['father_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_father_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_mother_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {

            $file_type         = $_FILES["mother_pic"]['type'];
            $file_size         = $_FILES["mother_pic"]["size"];
            $file_name         = $_FILES["mother_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['mother_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_mother_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_guardian_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

            $file_type         = $_FILES["guardian_pic"]['type'];
            $file_size         = $_FILES["guardian_pic"]["size"];
            $file_name         = $_FILES["guardian_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['guardian_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_guardian_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function sendpassword()
    {

        $student_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        $msg = $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
    }

    public function send_parent_password()
    {
        $parent_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'parent', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        $msg = $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
    }

    public function import()
    {
        if (!$this->rbac->hasPrivilege('import_student', 'can_view')) {
            access_denied();
        }
        $data['title']      = 'Import Student';
        $data['title_list'] = 'Recently Added Student';
        $session            = $this->setting_model->getCurrentSession();
        $class              = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist']  = $class;
        $data['stream_map'] = $this->examstream_model->getClassStreamMap($session);
        $userdata           = $this->customlib->getUserData();

        $category = $this->category_model->get();

        $fields = array('admission_no', 'roll_no', 'firstname', 'lastname', 'gender', 'dob', 'category_id', 'religion', 'cast', 'mobileno', 'email', 'admission_date', 'blood_group', 'school_house_id', 'height', 'weight', 'measurement_date', 'father_name', 'father_phone', 'father_occupation', 'mother_name', 'mother_phone', 'mother_occupation', 'guardian_is', 'guardian_name', 'guardian_relation', 'guardian_email', 'guardian_phone', 'guardian_occupation', 'guardian_address', 'current_address', 'permanent_address', 'bank_account_no', 'bank_name', 'ifsc_code', 'adhar_no', 'samagra_id', 'rte', 'previous_school', 'note');

        $data["fields"]       = $fields;
        $data['categorylist'] = $category;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('stream_id', 'Stream', 'trim|xss_clean|callback_valid_stream');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_csv_upload');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/import', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $student_categorize = 'class';
            if ($student_categorize == 'class') {
                $section = 0;
            } else if ($student_categorize == 'section') {

                $section = $this->input->post('section_id');
            }
            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $session    = $this->setting_model->getCurrentSession();
            $stream_id  = $this->postedStreamId($session, $class_id, $section_id);

            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                if ($ext == 'csv') {
                    $file = $_FILES['file']['tmp_name'];
                    $this->load->library('CSVReader');
                    $result = $this->csvreader->parse_file($file);

                    //echo "<pre>";print_r($result);echo "<pre>";die;
                    if (!empty($result)) {
                        $rowcount = 0;
                        for ($i = 1; $i <= count($result); $i++) {

                            $student_data[$i] = array();
                            $n                = 0;
                            foreach ($result[$i] as $key => $value) {

                                $student_data[$i][$fields[$n]] = $this->encoding_lib->toUTF8($result[$i][$key]);

                                $student_data[$i]['is_active'] = 'yes';
                                $n++;
                            }

                            $roll_no                           = $student_data[$i]["roll_no"];
                            $adm_no                            = $student_data[$i]["admission_no"];
                            $mobile_no                         = $student_data[$i]["mobileno"];
                            $email                             = $student_data[$i]["email"];
                            $guardian_phone                    = $student_data[$i]["guardian_phone"];
                            $guardian_email                    = $student_data[$i]["guardian_email"];
                            $data_setting                      = array();
                            $data_setting['id']                = $this->sch_setting_detail->id;
                            $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
                            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
                            if ($this->form_validation->is_unique($adm_no, 'students.admission_no')) {

                                if (!empty($roll_no)) {

                                    if ($this->student_model->check_rollno_exists($roll_no, 0, $class_id, $section)) {

                                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');

                                        $insert_id = "";
                                    } else {

                                        $insert_id = $this->student_model->add($student_data[$i], $data_setting);

                                    }
                                } else {

                                    $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                }

                            } else {

                                $insert_id = "";
                            }

                            if (!empty($insert_id)) {
                                $data_new = array(
                                    'student_id' => $insert_id,
                                    'class_id'   => $class_id,
                                    'section_id' => $section_id,
                                    'session_id' => $session,
                                    'StreamId'   => $stream_id,
                                    'is_active'  => 'yes',
                                );

                                $student_session_id = $this->student_model->add_student_session($data_new);
                                $this->examstream_model->recordStudentStreamAssignment($student_session_id, $session, $class_id, $section_id, 0, $stream_id, (int) $this->customlib->getStaffID(), 'student_import');
                                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                                $sibling_id    = $this->input->post('sibling_id');

                                $data_student_login = array(
                                    'username' => $this->student_login_prefix . $insert_id,
                                    'password' => $user_password,
                                    'user_id'  => $insert_id,
                                    'role'     => 'student',
                                );

                                $this->user_model->add($data_student_login);
                                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                                $temp              = $insert_id;
                                $data_parent_login = array(
                                    'username' => $this->parent_login_prefix . $insert_id,
                                    'password' => $parent_password,
                                    'user_id'  => $insert_id,
                                    'role'     => 'parent',
                                    'childs'   => $temp,
                                );

                                $ins_id         = $this->user_model->add($data_parent_login);
                                $update_student = array(
                                    'id'        => $insert_id,
                                    'parent_id' => $ins_id,
                                );

                                $this->student_model->add($update_student);
                                $sender_details = array('student_id' => $insert_id, 'contact_no' => $guardian_phone, 'email' => $guardian_email);
                                $this->mailsmsconf->mailsms('student_admission', $sender_details);

                                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $mobile_no, 'email' => $email);
                                $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                                $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $guardian_phone, 'email' => $guardian_email);

                                $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);

                                $data['csvData'] = $result;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('students_imported_successfully') . '</div>');

                                $rowcount++;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">Total ' . count($result) . " records found in CSV file. Total " . $rowcount . ' records imported successfully.</div>');

                            } else {

                                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');
                            }
                        }
                    } else {

                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('no_record_found') . '</div>');
                    }
                } else {

                    $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('please_upload_CSV_file_only') . '</div>');
                }
            }

            redirect('student/import');
        }
    }

    public function handle_csv_upload()
    {
        $error = "";
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            $allowedExts = array('csv');
            $mimes       = array('text/csv',
                'text/plain',
                'application/csv',
                'text/comma-separated-values',
                'application/excel',
                'application/vnd.ms-excel',
                'application/vnd.msexcel',
                'text/anytext',
                'application/octet-stream',
                'application/txt');
            $temp      = explode(".", $_FILES["file"]["name"]);
            $extension = end($temp);
            if ($_FILES["file"]["error"] > 0) {
                $error .= "Error opening the file<br />";
            }
            if (!in_array($_FILES['file']['type'], $mimes)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($extension, $allowedExts)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($error == "") {
                return true;
            }
        } else {
            $this->form_validation->set_message('handle_csv_upload', $this->lang->line('please_select_file'));
            return false;
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_edit')) {
            access_denied();
        }
        $data['title']   = 'Edit Student';
        $data['id']      = $id;
        $student         = $this->student_model->get($id);
        $genderList      = $this->customlib->getGender();
        $data['student'] = $student;

        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['genderList']      = $genderList;
        $session                 = $this->setting_model->getCurrentSession();
        $vehroute_result         = $this->vehroute_model->get();
        $data['vehroutelist']    = $vehroute_result;
        $class                   = $this->class_model->get();
        $setting_result          = $this->setting_model->get();

        $data["student_categorize"] = 'class';
        $data['classlist']          = $class;
        $data['stream_map']         = $this->examstream_model->getClassStreamMap($session);
        $category                   = $this->category_model->get();
        $data['categorylist']       = $category;
        $hostelList                 = $this->hostel_model->get();
        $data['hostelList']         = $hostelList;
        $houses                     = $this->student_model->gethouselist();
        $data['houses']             = $houses;
        $data["bloodgroup"]         = $this->blood_group;
        $siblings                   = $this->student_model->getMySiblings($student['parent_id'], $student['id']);
        $data['siblings']           = $siblings;
        $data['siblings_counts']    = count($siblings);
        $custom_fields              = $this->customfield_model->getByBelong('students');
        $data['sch_setting']        = $this->sch_setting_detail;

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id   = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('stream_id', 'Stream', 'trim|xss_clean|callback_valid_stream');

        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules(
            'roll_no', $this->lang->line('roll_no'), array('trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );

        if(!$this->sch_setting_detail->adm_auto_insert) {
           
            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), array('required', array('check_admission_no_exists', array($this->student_model, 'valid_student_admission_no'))));
        }

        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        $this->form_validation->set_rules('father_pic', $this->lang->line('image'), 'callback_handle_father_upload');
        $this->form_validation->set_rules('mother_pic', $this->lang->line('image'), 'callback_handle_mother_upload');
        $this->form_validation->set_rules('guardian_pic', $this->lang->line('image'), 'callback_handle_guardian_upload');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $custom_field_post  = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            foreach ($custom_field_post as $key => $value) {
                $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                $array_custom     = array(
                    'belong_table_id' => $id,
                    'custom_field_id' => $key,
                    'field_value'     => $field_value,
                );
                $custom_value_array[] = $array_custom;
            }
            $this->customfield_model->updateRecord($custom_value_array, $id, 'students');

            $student_id      = $this->input->post('student_id');
            $student         = $this->student_model->get($student_id);
            $old_stream_id   = isset($student['StreamId']) ? (int) $student['StreamId'] : 0;
            $sibling_id      = $this->input->post('sibling_id');
            $siblings_counts = $this->input->post('siblings_counts');
            $siblings        = $this->student_model->getMySiblings($student['parent_id'], $student_id);
            $total_siblings  = count($siblings);

            $class_id       = $this->input->post('class_id');
            $section_id     = $this->input->post('section_id');
            $stream_id      = $this->postedStreamId($session, $class_id, $section_id);
            $hostel_room_id    = $this->input->post('hostel_room_id');
            $fees_discount     = $this->input->post('fees_discount');
            $vehroute_id       = $this->input->post('vehroute_id');
            $transport_details = $this->getTransportDetails($this->input->post('route_id'), $vehroute_id);
            $vehroute_id       = $transport_details['vehroute_id'];
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

            $data = array(
                'id'                  => $id,
                'firstname'           => $this->input->post('firstname'),
                'rte'                 => $this->input->post('rte'),
                'state'               => $this->input->post('state'),
                'city'                => $this->input->post('city'),
                'guardian_is'         => $this->input->post('guardian_is'),
                'pincode'             => $this->input->post('pincode'),
                'cast'                => $this->input->post('cast'),
                'previous_school'     => $this->input->post('previous_school'),
                'dob'                 => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'current_address'     => $this->input->post('current_address'),
                'permanent_address'   => $this->input->post('permanent_address'),
                //'image'               => 'uploads/student_images/no_image.png',
                'adhar_no'            => $this->input->post('adhar_no'),
                'samagra_id'          => $this->input->post('samagra_id'),
                'bank_account_no'     => $this->input->post('bank_account_no'),
                'bank_name'           => $this->input->post('bank_name'),
                'ifsc_code'           => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email'      => $this->input->post('guardian_email'),
                'gender'              => $this->input->post('gender'),
                'guardian_name'       => $this->input->post('guardian_name'),
                'guardian_relation'   => $this->input->post('guardian_relation'),
                'guardian_phone'      => $this->input->post('guardian_phone'),
                'guardian_address'    => $this->input->post('guardian_address'),
                'vehroute_id'         => $vehroute_id,
                'hostel_room_id'      => $hostel_room_id,
                'note'                => $this->input->post('note'),
                'is_active'           => 'yes',
            );

            $house             = $this->input->post('house');
            $blood_group       = $this->input->post('blood_group');
            $measurement_date  = $this->input->post('measure_date');
            $roll_no           = $this->input->post('roll_no');
            $lastname          = $this->input->post('lastname');
            $category_id       = $this->input->post('category_id');
            $religion          = $this->input->post('religion');
            $mobileno          = $this->input->post('mobileno');
            $email             = $this->input->post('email');
            $admission_date    = $this->input->post('admission_date');
            $height            = $this->input->post('height');
            $weight            = $this->input->post('weight');
            $father_name       = $this->input->post('father_name');
            $father_phone      = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name       = $this->input->post('mother_name');
            $mother_phone      = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');

            if (isset($measurement_date)) {
                $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if (isset($house)) {
                $data['school_house_id'] = $this->input->post('house');
            }
            if (isset($blood_group)) {

                $data['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data['email'] = $this->input->post('email');
            }

            if (isset($admission_date)) {

                $data['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            }

            if (isset($height)) {

                $data['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data['mother_occupation'] = $this->input->post('mother_occupation');
            }

            if (!$this->sch_setting_detail->adm_auto_insert) {

                $data['admission_no'] = $this->input->post('admission_no');
            }
            $data = $this->applyStudentIdentityColumns($data, $custom_field_post);
            $this->student_model->add($data);
            $data_new = array(
                'student_id'      => $id,
                'class_id'        => $class_id,
                'section_id'      => $section_id,
                'session_id'      => $session,
                'StreamId'        => $stream_id,
                'route_id'        => $transport_details['route_id'],
                'vehroute_id'     => $transport_details['vehroute_id'],
                'transport_fees'  => $transport_details['transport_fees'],
                'fees_discount'   => $fees_discount,
            );
            $insert_id = $this->student_model->add_student_session($data_new);
            $this->examstream_model->recordStudentStreamAssignment($insert_id, $session, $class_id, $section_id, $old_stream_id, $stream_id, (int) $this->customlib->getStaffID(), 'student_edit');
            $this->studentfeemaster_model->syncTransportFee($insert_id, $transport_details['transport_fees']);
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $img_name = $this->storeStudentImage('file', $id);
                if ($img_name !== false) {
                    $this->student_model->add(array('id' => $id, 'image' => 'uploads/student_images/' . $img_name));
                }
            }

            if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                $img_name = $this->storeStudentImage('father_pic', $id, 'father');
                if ($img_name !== false) {
                    $this->student_model->add(array('id' => $id, 'father_pic' => 'uploads/student_images/' . $img_name));
                }
            }

            if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                $img_name = $this->storeStudentImage('mother_pic', $id, 'mother');
                if ($img_name !== false) {
                    $this->student_model->add(array('id' => $id, 'mother_pic' => 'uploads/student_images/' . $img_name));
                }
            }

            if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                $img_name = $this->storeStudentImage('guardian_pic', $id, 'guardian');
                if ($img_name !== false) {
                    $this->student_model->add(array('id' => $id, 'guardian_pic' => 'uploads/student_images/' . $img_name));
                }
            }

            if (isset($siblings_counts) && ($total_siblings == $siblings_counts)) {
                //if there is no change in sibling
            } else if (!isset($siblings_counts) && $sibling_id == 0 && $total_siblings > 0) {
                // add for new parent
                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                $data_parent_login = array(
                    'username' => $this->parent_login_prefix . $student_id . "_1",
                    'password' => $parent_password,
                    'user_id'  => "",
                    'role'     => 'parent',
                );

                $update_student = array(
                    'id'        => $student_id,
                    'parent_id' => 0,
                );
                $ins_id = $this->user_model->addNewParent($data_parent_login, $update_student);
            } else if ($sibling_id != 0) {
                //join to student with new parent
                $student_sibling = $this->student_model->get($sibling_id);
                $update_student  = array(
                    'id'        => $student_id,
                    'parent_id' => $student_sibling['parent_id'],
                );
                $student_sibling = $this->student_model->add($update_student);
            } else {

            }

            $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/search');
        }
    }
    
    public function editdisable($id)
    {
        if (!$this->rbac->hasPrivilege('student_tc', 'can_edit')) {
            access_denied();
        }
        $data['title']   = 'Edit Student';
        $data['id']      = $id;
        $student         = $this->student_model->get($id);
        $genderList      = $this->customlib->getGender();
        $data['student'] = $student;

        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['genderList']      = $genderList;
        $session                 = $this->setting_model->getCurrentSession();
        $vehroute_result         = $this->vehroute_model->get();
        $data['vehroutelist']    = $vehroute_result;
        $class                   = $this->class_model->get();
        $setting_result          = $this->setting_model->get();

        $data["student_categorize"] = 'class';
        $data['classlist']          = $class;
        $category                   = $this->category_model->get();
        $data['categorylist']       = $category;
        $custom_fields              = $this->customfield_model->getByBelong('students');
        $data['sch_setting']        = $this->sch_setting_detail;
        
        $data['tc_details']                 = $this->student_model->getTcDetails($id);        
        $data['tc_details'] = $data['tc_details'][0];

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id   = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

/*
        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules(
            'roll_no', $this->lang->line('roll_no'), array('trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );
*/
        if(!$this->sch_setting_detail->adm_auto_insert) {
           
            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), array('required', array('check_admission_no_exists', array($this->student_model, 'valid_student_admission_no'))));
        }

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentDesableEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            
            $inputArr['student_id'] = $this->input->post("student_id");
            $inputArr['studentsession_id'] = $student['student_session_id'];
            $inputArr['session_id'] = $this->setting_model->getCurrentSession();
            $inputArr['nationality'] = $this->input->post("nationality");
            $inputArr['book_no'] = $this->input->post("book_no");
            $inputArr['searial_no'] = $this->input->post("searial_no");
            $inputArr['lastresult'] = $this->input->post("last_result");            
            $inputArr['iffailed'] = $this->input->post("iffailed");
            $inputArr['promotionclass'] = $this->input->post("promotion");
            $inputArr['monthpaid'] = $this->input->post("paid_month");
            $inputArr['conession'] = $this->input->post("concession");
            $inputArr['workingdays'] = $this->input->post("working_day");
            $inputArr['presentdays'] = $this->input->post("present_day");
            $inputArr['activities'] = $this->input->post("activities");
            $inputArr['game'] = $this->input->post("game");
            $inputArr['generalconduct'] = $this->input->post("generalconduct");
            $inputArr['dateofapplication'] = $this->input->post("dateofapplication");
            $inputArr['dateofissue'] = $this->input->post("dateofissue");
            $inputArr['reason'] = $this->input->post("reason");
            $inputArr['subject'] = $this->input->post("subject");
            $inputArr['remark'] = $this->input->post("remark");


            $res = $this->student_model->isExistTc($inputArr);
            if(!empty($res)){                
                $where = array('student_id'=>$inputArr['student_id'],'studentsession_id'=>$inputArr['studentsession_id'],'session_id'=>$inputArr['session_id']);
                $data = $inputArr;
                $this->student_model->updateStudentTc($where,$data);
            }elseif(!empty($inputArr)){                
                $this->student_model->insertStudentTc($inputArr);                
            }
            $custom_field_post  = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            foreach ($custom_field_post as $key => $value) {
                $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                $array_custom     = array(
                    'belong_table_id' => $id,
                    'custom_field_id' => $key,
                    'field_value'     => $field_value,
                );
                $custom_value_array[] = $array_custom;
            }
            $this->customfield_model->updateRecord($custom_value_array, $id, 'students');

            $student_id      = $this->input->post('student_id');
            $student         = $this->student_model->get($student_id);

            $class_id       = $this->input->post('class_id');
            $section_id     = $this->input->post('section_id');
            


            $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/editdisable/'.$id);
        }
    }

    public function bulkdelete()
    {

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'bulkdelete');
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $class   = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search  = $this->input->post('search');

            $data['searchby']    = "filter";
            $data['class_id']    = $this->input->post('class_id');
            $data['section_id']  = $this->input->post('section_id');
            $data['search_text'] = $this->input->post('search_text');
            $resultlist          = $this->student_model->searchByClassSection($class, $section);
            $data['resultlist']  = $resultlist;
            $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
            $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/bulkdelete', $data);
        $this->load->view('layout/footer', $data);
    }

    public function bulkedit()
    {
        if (!$this->rbac->hasPrivilege('student_bulk_edit', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/bulkedit');

        $class_id   = $this->input->post('class_id') ? $this->input->post('class_id') : $this->input->get('class_id');
        $section_id = $this->input->post('section_id') ? $this->input->post('section_id') : $this->input->get('section_id');
        $searched   = ($this->input->server('REQUEST_METHOD') == 'POST' || $this->input->get('class_id') !== null || $this->input->get('section_id') !== null);

        $identity_fields         = $this->getBulkEditIdentityFields();
        $data['title']           = 'Student Bulk Edit';
        $data['classlist']       = $this->class_model->get();
        $data['class_id']        = $class_id;
        $data['section_id']      = $section_id;
        $data['searched']        = $searched;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['pen_field']       = $identity_fields['pen'];
        $data['apaar_field']     = $identity_fields['apaar'];
        $data['resultlist']      = array();
        $data['stream_options']  = array();
        $data['stream_schema_ready'] = $this->examstream_model->isReady();

        if ($searched) {
            if (!empty($class_id) && !empty($section_id) && $data['stream_schema_ready']) {
                $data['stream_options'] = $this->examstream_model->getClassStreams(
                    (int) $this->setting_model->getCurrentSession(),
                    (int) $class_id,
                    (int) $section_id
                );
            }
            $students = $this->student_model->getBulkEditStudents($class_id, $section_id);

            if (!empty($students)) {
                $student_ids      = array_column($students, 'id');
                $custom_field_ids = array();

                if (!empty($identity_fields['pen']['id'])) {
                    $custom_field_ids[] = $identity_fields['pen']['id'];
                }

                if (!empty($identity_fields['apaar']['id'])) {
                    $custom_field_ids[] = $identity_fields['apaar']['id'];
                }

                $custom_values = $this->student_model->getBulkEditCustomValues($student_ids, $custom_field_ids);

                foreach ($students as $key => $student) {
                    $pen_value   = '';
                    $apaar_value = '';

                    if (!empty($identity_fields['pen']['id']) && isset($custom_values[$student['id']][$identity_fields['pen']['id']])) {
                        $pen_value = $custom_values[$student['id']][$identity_fields['pen']['id']];
                    }
                    if ($pen_value === '' && isset($student['bulk_pen_custom'])) {
                        $pen_value = $student['bulk_pen_custom'];
                    }
                    if ($pen_value === '' && isset($student['pen_no'])) {
                        $pen_value = $student['pen_no'];
                    }

                    if (!empty($identity_fields['apaar']['id']) && isset($custom_values[$student['id']][$identity_fields['apaar']['id']])) {
                        $apaar_value = $custom_values[$student['id']][$identity_fields['apaar']['id']];
                    }
                    if ($apaar_value === '' && isset($student['bulk_apaar_custom'])) {
                        $apaar_value = $student['bulk_apaar_custom'];
                    }
                    if ($apaar_value === '' && isset($student['apaar_id'])) {
                        $apaar_value = $student['apaar_id'];
                    }

                    $students[$key]['pen_value']   = $pen_value;
                    $students[$key]['apaar_value'] = $apaar_value;
                }
            }

            $data['resultlist'] = $students;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('student/bulk_edit', $data);
        $this->load->view('layout/footer', $data);
    }

    public function bulkeditsave()
    {
        if (!$this->rbac->hasPrivilege('student_bulk_edit', 'can_edit')) {
            access_denied();
        }

        $rows       = $this->input->post('students');
        $stream_rows = (array) $this->input->post('student_streams');
        $class_id   = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');

        if (empty($rows) || !is_array($rows)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">No student data found for update.</div>');
            redirect('student/bulkedit');
        }

        foreach ($rows as $student_id => $row) {
            $dob = isset($row['dob']) ? trim($row['dob']) : '';
            if ($dob !== '') {
                $rows[$student_id]['dob'] = $this->customlib->dateFormatToYYYYMMDD($dob);
            }
        }

        $stream_rows = array_filter($stream_rows, function ($stream_id) {
            return (string) $stream_id !== '';
        });
        if (!empty($stream_rows) && (empty($class_id) || empty($section_id))) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Select one class and section before changing streams in bulk.</div>');
            redirect('student/bulkedit');
        }

        $identity_fields = $this->getBulkEditIdentityFields();
        $this->db->trans_begin();
        $updated = $this->student_model->saveBulkEditStudents(
            $rows,
            !empty($identity_fields['pen']['id']) ? $identity_fields['pen']['id'] : null,
            !empty($identity_fields['apaar']['id']) ? $identity_fields['apaar']['id'] : null
        );

        if ($updated === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Bulk edit update failed. Please try again.</div>');
        } else {
            $stream_result = array('status' => true, 'message' => '', 'updated_count' => 0);
            if (!empty($stream_rows)) {
                $stream_result = $this->examstream_model->saveStudentStreams(
                    (int) $this->setting_model->getCurrentSession(),
                    (int) $class_id,
                    (int) $section_id,
                    $stream_rows,
                    (int) $this->customlib->getStaffID(),
                    'student_bulk_edit'
                );
            }
            if (empty($stream_result['status']) || $this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $message = !empty($stream_result['message']) ? $stream_result['message'] : 'Bulk edit update failed. Please try again.';
                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">' . html_escape($message) . '</div>');
            } else {
                $this->db->trans_commit();
                $stream_count = isset($stream_result['updated_count']) ? (int) $stream_result['updated_count'] : 0;
                $message = 'Bulk edit updated successfully for ' . $updated . ' student(s).';
                if ($stream_count > 0) {
                    $message .= ' Stream updated for ' . $stream_count . ' student(s).';
                }
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $message . '</div>');
            }
        }

        $query = array();
        if (!empty($class_id)) {
            $query['class_id'] = $class_id;
        }
        if (!empty($section_id)) {
            $query['section_id'] = $section_id;
        }

        redirect('student/bulkedit' . (!empty($query) ? '?' . http_build_query($query) : '?class_id='));
    }

    public function scholarregister()
    {
        if (!$this->rbac->hasPrivilege('scholar_register', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/scholarregister');

        $scholar_no             = trim($this->input->get('scholar_no'));
        $data['title']          = 'Scholar Register';
        $data['sch_setting']    = $this->sch_setting_detail;
        $data['scholar_no']     = $scholar_no;
        $data['student']        = array();
        $data['entries']        = array();
        $data['tc_info']        = array();

        if ($scholar_no !== '') {
            $student = $this->Scholarregister_model->getStudentByScholarNo($scholar_no);

            if (!empty($student)) {
                $this->Scholarregister_model->syncEntries($student['id']);
                $data['student'] = $student;
                $data['entries'] = $this->Scholarregister_model->getEntries($student['id']);
                $data['tc_info'] = $this->Scholarregister_model->getTcInfo($student['id']);
            } else {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Scholar No / Admission No not found.</div>');
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('student/scholar_register', $data);
        $this->load->view('layout/footer', $data);
    }

    public function scholarregister_save()
    {
        if (!$this->rbac->hasPrivilege('scholar_register', 'can_edit')) {
            access_denied();
        }

        $student_id = (int) $this->input->post('student_id');
        $scholar_no = trim($this->input->post('scholar_no'));

        if ($student_id <= 0 || $scholar_no === '') {
            redirect('student/scholarregister');
        }

        $this->Scholarregister_model->saveEntries($student_id, $this->input->post('entries'));
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Scholar register updated successfully.</div>');
        redirect('student/scholarregister?scholar_no=' . urlencode($scholar_no));
    }

    public function search()
    {
        // echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/search');
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        
        $data['houselist'] = $this->Houselist_model->get(); // ✅ Fetch house list from DB
           

        $userdata = $this->customlib->getUserData();
        $carray   = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        //echo "<pre>";  print_r($carray); echo "<pre>";die;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
            
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $house_id    = $this->input->post('house_id');

            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');

          
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $data['searchby']    = "filter";
                        $data['class_id']    = $this->input->post('class_id');
                        $data['section_id']  = $this->input->post('section_id');
                        $data['house_id']  = $this->input->post('house_id');
                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->searchByClassSection($class, $section, null, $house_id);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";
                    $house_id    = $this->input->post('house_id'); 
                    $data['search_text'] = trim($this->input->post('search_text'));
                    $data['house_id']     = $house_id;
                    $resultlist          = $this->student_model->searchFullText($search_text, $carray,$house_id);
                    $data['resultlist']  = $resultlist;
                    $data['title']       = 'Search Details: ' . $data['search_text'];
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        }
    }
    
     public function searchall()
    {
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/searchall');
        $data['title']           = 'All Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;

        $userdata = $this->customlib->getUserData();
        $carray   = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        //echo "<pre>";  print_r($carray); echo "<pre>";die;
        $button = $this->input->post('searchall');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearchall', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                   
                        $data['searchby']    = "filter";
                        $data['class_id']    = $this->input->post('class_id');
                        $data['section_id']  = $this->input->post('section_id');
                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->searchByClassSectionall($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist          = $this->student_model->searchFullText($search_text, $carray);
                    $data['resultlist']  = $resultlist;
                    $data['title']       = 'Search Details: ' . $data['search_text'];
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearchall', $data);
            $this->load->view('layout/footer', $data);
        }
    }
    
     public function searchFeesNotAssigne()
    {
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/searchFeesNotAssigne');
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;

        $userdata = $this->customlib->getUserData();
        $carray   = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        //echo "<pre>";  print_r($carray); echo "<pre>";die;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearchFeesNotAssigne', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $data['searchby']    = "filter";
                        $data['class_id']    = $this->input->post('class_id');
                        $data['section_id']  = $this->input->post('section_id');
                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->searchByClassSectionFeesNotAssigne($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist          = $this->student_model->searchFullText($search_text, $carray);
                    $data['resultlist']  = $resultlist;
                    $data['title']       = 'Search Details: ' . $data['search_text'];
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearchFeesNotAssigne', $data);
            $this->load->view('layout/footer', $data);
        }
    }
 
    public function getByClassAndSection()
    {
        $class      = $this->input->get('class_id');
        $section    = $this->input->get('section_id');
        $resultlist = $this->student_model->searchByClassSection($class, $section);
        echo json_encode($resultlist);
    }

    public function getByClassAndSectionExcludeMe()
    {
        $class      = $this->input->get('class_id');
        $section    = $this->input->get('section_id');
        $student_id = $this->input->get('current_student_id');
        $resultlist = $this->student_model->searchByClassSectionWithoutCurrent($class, $section, $student_id);
        echo json_encode($resultlist);
    }

    public function getStudentRecordByID()
    {
        $student_id = $this->input->get('student_id');
        $resultlist = $this->student_model->get($student_id);
        echo json_encode($resultlist);
    }

    public function uploadimage($id)
    {
        $data['title'] = 'Add Image';
        $data['id']    = $id;
        $this->load->view('layout/header', $data);
        $this->load->view('student/uploadimage', $data);
        $this->load->view('layout/footer', $data);
    }

    public function doupload($id)
    {
        $config = array(
            'upload_path'   => "./uploads/student_images/",
            'allowed_types' => "gif|jpg|png|jpeg|df",
            'overwrite'     => true,
        );
        $config['file_name'] = $id . ".jpg";
        $this->upload->initialize($config);
        $this->load->library('upload', $config);
        if ($this->upload->do_upload()) {
            $data        = array('upload_data' => $this->upload->data());
            $upload_data = $this->upload->data();
            $data_record = array('id' => $id, 'image' => $upload_data['file_name']);
            $this->setting_model->add($data_record);

            $this->load->view('upload_success', $data);
        } else {
            $error = array('error' => $this->upload->display_errors());

            $this->load->view('file_view', $error);
        }
    }

    public function getlogindetail()
    {
        if (!$this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
            access_denied();
        }
        $student_id   = $this->input->post('student_id');
        $examSchedule = $this->user_model->getStudentLoginDetails($student_id);
        echo json_encode($examSchedule);
    }

    public function getUserLoginDetails()
    {
        $studentid = $this->input->post("student_id");
        $result    = $this->user_model->getUserLoginDetails($studentid);
        echo json_encode($result);
    }

    public function guardianreport()
    {

        if (!$this->rbac->hasPrivilege('guardian_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/guardian_report');
        $data['title']           = 'Student Guardian Report';
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $class_id   = $this->input->post("class_id");
        $section_id = $this->input->post("section_id");

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $resultlist         = $this->student_model->studentGuardianDetails($carray);
            $data["resultlist"] = "";
        } else {

            $resultlist         = $this->student_model->searchGuardianDetails($class_id, $section_id);
            $data["resultlist"] = $resultlist;
        }

        $this->load->view("layout/header", $data);
        $this->load->view("student/guardianReport", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudentslist()
    {
        if (!$this->rbac->hasPrivilege('disable_student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/disablestudentslist');
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $result                  = $this->student_model->getdisableStudent();
        $data["resultlist"]      = array();
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();
        $reason_list             = array();
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {

        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $data['searchby']   = "filter";
                        $data['class_id']   = $this->input->post('class_id');
                        $data['section_id'] = $this->input->post('section_id');

                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->disablestudentByClassSection($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist          = $this->student_model->disablestudentFullText($search_text);

                    $data['resultlist'] = $resultlist;
                    $data['title']      = 'Search Details: ' . $data['search_text'];
                }
            }
        }

        $disable_reason = $this->disable_reason_model->get();

        foreach ($disable_reason as $key => $value) {
            $id               = $value['id'];
            $reason_list[$id] = $value;
        }

        $data['disable_reason'] = $reason_list;

        $this->load->view("layout/header", $data);
        $this->load->view("student/disablestudents", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudent($id)
    {
        $this->studentsession_model->setStudentSessionStatus($id, 'no');
        $this->student_model->disableStudent($id, array('is_active' => 'no', 'disable_at' => date('Y-m-d')));
        redirect("student/view/" . $id);
    }

    public function enablestudent($id)
    {
        $this->studentsession_model->setStudentSessionStatus($id, 'yes');
        $this->student_model->disableStudent($id, array('is_active' => 'yes', 'disable_at' => null));
        echo "0";
        //redirect("student/view/" . $id);
    }

    public function savemulticlass()
    {

        $student_id       = '';
        $message          = "";
        $duplicate_record = 0;
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student_id', $this->lang->line('student_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('row_count[]', 'row_count[]', 'trim|required|xss_clean');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $total_rows = $this->input->post('row_count[]');
            foreach ($total_rows as $key_rowcount => $row_count) {

                $this->form_validation->set_rules('class_id_' . $row_count, $this->lang->line('class'), 'trim|required|xss_clean');

                $this->form_validation->set_rules('section_id_' . $row_count, $this->lang->line('section'), 'trim|required|xss_clean');
            }
        }

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_id'  => form_error('student_id'),
                'row_count[]' => form_error('row_count[]'),
            );

            if ($this->input->server('REQUEST_METHOD') == 'POST') {
                $total_rows = $this->input->post('row_count[]');
                foreach ($total_rows as $key_rowcount => $row_count) {

                    $msg['class_id_' . $row_count]   = form_error('class_id_' . $row_count);
                    $msg['section_id_' . $row_count] = form_error('section_id_' . $row_count);
                }
            }
            if (!empty($msg)) {
                $message = "Something went wrong";
            }

            $array = array('status' => '0', 'error' => $msg, 'message' => $message);
        } else {

            $rowcount            = $this->input->post('row_count[]');
            $class_section_array = array();
            $duplicate_array     = array();
            foreach ($rowcount as $key_rowcount => $value_rowcount) {

                $array = array(
                    'class_id'   => $this->input->post('class_id_' . $value_rowcount),
                    'session_id' => $this->setting_model->getCurrentSession(),
                    'student_id' => $this->input->post('student_id'),
                    'section_id' => $this->input->post('section_id_' . $value_rowcount),
                );

                $class_section_array[] = $array;
                $duplicate_array[]     = $this->input->post('class_id_' . $value_rowcount) . "-" . $this->input->post('section_id_' . $value_rowcount);
            }

            foreach (array_count_values($duplicate_array) as $val => $c) {

                if ($c > 1) {
                    $duplicate_record = 1;
                    break;
                }
            }
            if ($duplicate_record) {

                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('duplicate_entry'));
            } else {
                $this->studentsession_model->add($class_section_array, $this->input->post('student_id'));

                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));
            }
        }
        echo json_encode($array);
    }

    public function disable_reason()
    {

        $student_id = '';
        $this->form_validation->set_rules('reason', $this->lang->line('reason'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('note', $this->lang->line('note'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'reason' => form_error('reason'),
                // 'note'   => form_error('note'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $student_id = $this->input->post('student_id');
            $reason_id  = $this->input->post('reason');
            $note       = $this->input->post('note');

            $this->studentsession_model->setStudentSessionStatus($student_id, 'no', $reason_id, $note);

            $data = array(
                'dis_reason' => $reason_id,
                'dis_note'   => $note,
                'disable_at' => date('Y-m-d'),
                'id'         => $student_id,
                'is_active'  => 'no',
            );

            $this->student_model->add($data);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function ajax_delete()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student[]' => form_error('student[]'),
            );
            $array = array('status' => 0, 'error' => $msg, 'message' => '');
        } else {
            $students = $this->input->post('student');

            foreach ($students as $student_key => $student_value) {

            }

            $this->student_model->bulkdelete($students);

            $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('delete_message'));
        }
        echo json_encode($array);
    }
    
    public function attendance(){
        if (!$this->rbac->hasPrivilege('student_attendance', 'can_view')) {
            access_denied();
        }

        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $data['session_result'] = $this->session_model->getAllSession();
        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
        $data['resultlist'] = [];
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendenceListStudent', $data);
            $this->load->view('layout/footer', $data);

        } else {
            $data['class_id'] = $_POST['class_id'];
            $data['section_id'] = $_POST['section_id'];
            $data['resultlist']         = $this->student_model->newSearchByClassSectionWithSession($data['class_id'], $data['section_id'],'');
        }
        if(!empty($_POST['class_id'])){
            
            #echo $this->db->last_query();die;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/stuattendence/attendenceListStudent', $data);
        $this->load->view('layout/footer', $data);
    }

    public function scholastic(){
        if (!$this->rbac->hasPrivilege('student_attendance', 'can_view')) {
            access_denied();
        }
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $data['session_result'] = $this->session_model->getAllSession();
        $data['resultlist'] = [];
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/scholastic', $data);
            $this->load->view('layout/footer', $data);

        } else {
            if(!empty($_POST['class_id'])){
                $data['class_id'] = $_POST['class_id'];
                $data['section_id'] = $_POST['section_id'];                
                $data['resultlist']         = $this->student_model->newSearchByClassSectionWithSession($data['class_id'], $data['section_id'],'');
            }
        }
                
        $this->load->view('layout/header', $data);
        $this->load->view('admin/stuattendence/scholastic', $data);
        $this->load->view('layout/footer', $data);
    }

    public function setStudentRollno(){
        if(!empty($_POST['student_session_id']) && !empty($_POST['student_roll_no'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('roll_no'=>$_POST['student_roll_no']));
        }
    }

    public function setAttendance(){
        if(!empty($_POST['student_session_id']) && !empty($_POST['no_of_lecture'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('total_lecture'=>$_POST['no_of_lecture']));
        }
    }
    
    public function studentPercentage(){
        if(!empty($_POST['student_session_id']) && !empty($_POST['persentDay']) && !empty($_POST['percentage'])){
            $percentage = ($_POST['persentDay']/$_POST['total_days'])*100;
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('attendance_percentage'=>$percentage,'total_attendant_lecture'=>$_POST['persentDay']));
        }
    }

    public function setStudentWorkEducation(){
        if(!empty($_POST['student_session_id']) && !empty($_POST['work_education'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('work_education'=>$_POST['work_education']));
        }else if(!empty($_POST['student_session_id']) && !empty($_POST['art_education'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('art_education'=>$_POST['art_education']));
        }else if(!empty($_POST['student_session_id']) && !empty($_POST['health_physical_education'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('health_physical_education'=>$_POST['health_physical_education']));
        }else if(!empty($_POST['student_session_id']) && !empty($_POST['discipline'])){
            $this->student_model->updateStudentRollNo($_POST['student_session_id'],array('discipline'=>$_POST['discipline']));
        }
        
    }

    public function saveStudentActivityResult(){
        $res = $this->student_model->isExistActivity($_POST['student_session_id'],$_POST['config_key']);
        if(!empty($res) && !empty($_POST['config_value'])){
            $where = array('student_session_id'=>$_POST['student_session_id'],'config_key'=>$_POST['config_key']);
            $data = array('config_value'=>$_POST['config_value']);
            $this->student_model->updateStudentMisc($where,$data);
        }elseif(!empty($_POST['config_value'])){
            $this->student_model->insertStudentMisc($_POST);
        }
    }
    
    public function downloadtc($student_id){
        $data['student_details'] = $this->student_model->getTcDetails($student_id);
        $data['student_details'] = !empty($data['student_details'])?$data['student_details'][0]:"";
        $data['session_name']     = $this->setting_model->getCurrentSessionName();
        $page              = $this->load->view('student/downloadtc', $data,true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }
    
    public function downloadCC($student_id){
        $data['student_details'] = $this->student_model->getTcDetails($student_id);
        $data['student_details'] = !empty($data['student_details'])?$data['student_details'][0]:"";
        $page              = $this->load->view('student/downloadCC', $data,true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }


}
