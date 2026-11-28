<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Visitorpass extends Public_Controller
{
    private $storage_root;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Visitor_gate_model');
        $this->load->library('form_validation');
        $this->storage_root = APPPATH . 'storage/visitor_gate/';
    }

    public function gate($token = '')
    {
        $settings = $this->valid_gate($token);
        if (!$settings) {
            return $this->render_unavailable();
        }

        $data = array(
            'gate_token' => $token,
            'school' => $this->setting_model->getSetting(),
            'classes' => $this->Visitor_gate_model->get_current_classes(),
            'allow_id_proof_upload' => (bool) $settings['allow_id_proof_upload'],
            'error' => '',
        );
        $this->load->view('visitor_gate/form', $data);
    }

    public function lookup($token = '')
    {
        if (!$this->input->is_ajax_request() || !$this->valid_gate($token)) {
            return $this->json(array('success' => false, 'message' => 'Invalid request.'), 404);
        }

        if (!$this->rate_limit('lookup', 30, 300)) {
            return $this->json(array('success' => false, 'message' => 'Too many attempts. Please wait a few minutes.'), 429);
        }

        $admission_no = trim((string) $this->input->post('admission_no', true));
        if ($admission_no === '' || strlen($admission_no) > 100) {
            return $this->json(array('success' => false, 'message' => 'Enter a valid admission number.'), 422);
        }

        $student = $this->Visitor_gate_model->find_current_student($admission_no);
        if (!$student) {
            return $this->json(array('success' => false, 'message' => 'No active student found in the current session.'), 404);
        }

        return $this->json(array(
            'success' => true,
            'student' => array(
                'admission_no' => $student['admission_no'],
                'student_name' => $student['student_name'],
                'class_section' => trim($student['class'] . ' - ' . $student['section'], ' -'),
            ),
        ));
    }

    public function search_students($token = '')
    {
        if (!$this->input->is_ajax_request() || !$this->valid_gate($token)) {
            return $this->json(array('success' => false, 'message' => 'Invalid request.'), 404);
        }

        if (!$this->rate_limit('student_search', 30, 300)) {
            return $this->json(array('success' => false, 'message' => 'Too many searches. Please wait a few minutes.'), 429);
        }

        $class_id = (int) $this->input->post('class_id');
        $student_name = trim((string) $this->input->post('student_name', true));
        if ($class_id < 1 || strlen($student_name) < 2 || strlen($student_name) > 100) {
            return $this->json(array('success' => false, 'message' => 'Select a class and enter at least 2 letters of the student name.'), 422);
        }

        $rows = $this->Visitor_gate_model->search_current_students($class_id, $student_name, 20);
        $students = array();
        foreach ($rows as $row) {
            $students[] = array(
                'admission_no' => $row['admission_no'],
                'student_name' => $row['student_name'],
                'class_section' => trim($row['class'] . ' - ' . $row['section'], ' -'),
            );
        }

        return $this->json(array(
            'success' => true,
            'students' => $students,
            'message' => empty($students) ? 'No matching active student found in this class.' : '',
        ));
    }

    public function submit($token = '')
    {
        $settings = $this->valid_gate($token);
        if (!$settings || strtoupper($this->input->method()) !== 'POST') {
            return $this->render_unavailable();
        }

        if (!$this->rate_limit('submit', 8, 3600)) {
            return $this->render_form_error($token, $settings, 'Submission limit reached. Please contact the school gate.');
        }

        $this->form_validation->set_rules('admission_no', 'Student', 'trim|max_length[100]');
        $this->form_validation->set_rules('visitor_name', 'Visitor Name', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('relation', 'Relation', 'trim|required|max_length[80]');
        $this->form_validation->set_rules('contact_no', 'Contact No', 'trim|required|regex_match[/^[0-9]{10,15}$/]');
        $this->form_validation->set_rules('id_proof_type', 'ID Proof', 'trim|max_length[50]');
        $this->form_validation->set_rules('id_proof_number', 'ID Proof Number', 'trim|max_length[100]');
        $this->form_validation->set_rules('visit_reason', 'Visit Reason', 'trim|required|max_length[500]');
        $this->form_validation->set_rules('number_of_persons', 'Number of Persons', 'trim|required|integer|greater_than_equal_to[1]|less_than_equal_to[10]');
        $this->form_validation->set_rules('consent', 'Declaration', 'required');

        if (!$this->form_validation->run()) {
            return $this->render_form_error($token, $settings, strip_tags(validation_errors(' ', ' ')));
        }

        $id_proof_type = trim((string) $this->input->post('id_proof_type', true));
        $allowed_id_proofs = array('', 'Aadhaar', 'Driving Licence', 'Voter ID', 'PAN Card', 'Passport', 'Other');
        if (!in_array($id_proof_type, $allowed_id_proofs, true)) {
            return $this->render_form_error($token, $settings, 'Select a valid ID proof type or leave it blank.');
        }

        $student = $this->Visitor_gate_model->find_current_student($this->input->post('admission_no', true));
        if (!$student) {
            return $this->render_form_error($token, $settings, 'Verify the student using admission number or select the student by class and name.');
        }

        $signature = $this->save_signature((string) $this->input->post('signature_data'));
        if (!$signature) {
            return $this->render_form_error($token, $settings, 'Please provide a clear signature.');
        }

        $id_file = null;
        if (!empty($settings['allow_id_proof_upload']) && !empty($_FILES['id_proof_file']['name'])) {
            $id_file = $this->save_id_proof($_FILES['id_proof_file']);
            if (!$id_file) {
                @unlink($this->absolute_storage_path($signature));
                return $this->render_form_error($token, $settings, 'ID proof file must be JPG, PNG or PDF and not larger than 2 MB.');
            }
        }

        $data = array(
            'student_id' => (int) $student['student_id'],
            'student_session_id' => (int) $student['student_session_id'],
            'admission_no' => $student['admission_no'],
            'student_name' => $student['student_name'],
            'class_section' => trim($student['class'] . ' - ' . $student['section'], ' -'),
            'visitor_name' => $this->input->post('visitor_name', true),
            'relation' => $this->input->post('relation', true),
            'contact_no' => $this->input->post('contact_no', true),
            'id_proof_type' => $id_proof_type,
            'id_proof_number' => $this->input->post('id_proof_number', true),
            'id_proof_file' => $id_file,
            'visit_reason' => $this->input->post('visit_reason', true),
            'number_of_persons' => (int) $this->input->post('number_of_persons'),
            'visit_datetime' => date('Y-m-d H:i:s'),
            'signature_file' => $signature,
            'status' => !empty($settings['require_approval']) ? 'pending' : 'approved',
            'created_ip_hash' => hash('sha256', $this->input->ip_address()),
            'user_agent' => substr((string) $this->input->user_agent(), 0, 255),
        );

        $pass = $this->Visitor_gate_model->create_pass($data);
        if (!$pass) {
            @unlink($this->absolute_storage_path($signature));
            if ($id_file) {
                @unlink($this->absolute_storage_path($id_file));
            }
            return $this->render_form_error($token, $settings, 'The gate pass could not be created. Please contact reception.');
        }

        redirect('visitor/pass/' . $pass['public_token']);
    }

    public function status($token = '')
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return $this->render_unavailable();
        }
        $pass = $this->Visitor_gate_model->get_by_public_token($token);
        if (!$pass) {
            return $this->render_unavailable();
        }
        $this->load->view('visitor_gate/status', array(
            'pass' => $pass,
            'school' => $this->setting_model->getSetting(),
        ));
    }

    private function valid_gate($token)
    {
        if (!preg_match('/^[a-f0-9]{64}$/', (string) $token)) {
            return false;
        }
        return $this->Visitor_gate_model->public_settings($token);
    }

    private function rate_limit($action, $limit, $seconds)
    {
        return $this->Visitor_gate_model->allow_request(
            hash('sha256', $this->input->ip_address()),
            $action,
            $limit,
            $seconds
        );
    }

    private function save_signature($data_url)
    {
        if (!preg_match('#^data:image/png;base64,([A-Za-z0-9+/=]+)$#', $data_url, $matches)) {
            return false;
        }
        $binary = base64_decode($matches[1], true);
        if ($binary === false || strlen($binary) < 200 || strlen($binary) > 500000 || substr($binary, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return false;
        }
        return $this->store_binary($binary, 'signature', 'png');
    }

    private function save_id_proof(array $file)
    {
        if ((int) $file['error'] !== UPLOAD_ERR_OK || (int) $file['size'] < 1 || (int) $file['size'] > 2097152 || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowed = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf');
        if (!isset($allowed[$mime])) {
            return false;
        }
        return $this->store_binary(file_get_contents($file['tmp_name']), 'idproof', $allowed[$mime]);
    }

    private function store_binary($binary, $prefix, $extension)
    {
        $relative_dir = date('Y/m/');
        $directory = $this->storage_root . $relative_dir;
        if (!is_dir($directory) && !mkdir($directory, 0750, true)) {
            return false;
        }
        $deny_file = $this->storage_root . '.htaccess';
        if (!is_file($deny_file)) {
            @file_put_contents($deny_file, "Require all denied\nDeny from all\n");
        }
        $name = $prefix . '_' . bin2hex(random_bytes(16)) . '.' . $extension;
        if (file_put_contents($directory . $name, $binary, LOCK_EX) === false) {
            return false;
        }
        return $relative_dir . $name;
    }

    private function absolute_storage_path($relative)
    {
        return $this->storage_root . str_replace(array('../', '..\\'), '', (string) $relative);
    }

    private function render_form_error($token, array $settings, $message)
    {
        $this->output->set_status_header(422);
        $this->load->view('visitor_gate/form', array(
            'gate_token' => $token,
            'school' => $this->setting_model->getSetting(),
            'classes' => $this->Visitor_gate_model->get_current_classes(),
            'allow_id_proof_upload' => (bool) $settings['allow_id_proof_upload'],
            'error' => trim($message),
        ));
    }

    private function render_unavailable()
    {
        $this->output->set_status_header(404);
        $this->load->view('visitor_gate/unavailable', array('school' => $this->setting_model->getSetting()));
    }

    private function json(array $data, $status = 200)
    {
        $data['_csrf'] = array(
            'name' => $this->security->get_csrf_token_name(),
            'hash' => $this->security->get_csrf_hash(),
        );

        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
