<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Students extends Sms_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sms/Sms_student_model', 'students');
    }

    public function index()
    {
        $this->require_login('admin');

        $data = [
            'sms_title' => 'Students - SMS v1',
            'list' => $this->students->all(),
            'success' => $this->session->flashdata('sms_success'),
            'error' => $this->session->flashdata('sms_error'),
        ];

        $this->render('sms/admin/students/index', $data);
    }

    public function create()
    {
        $this->require_login('admin');

        if ($this->input->method(true) === 'POST') {
            $this->_student_rules();
            if ($this->form_validation->run() !== false) {
                $this->students->create($this->_student_payload(true));
                $this->session->set_flashdata('sms_success', 'Student added.');
                redirect('sms/students');
                return;
            }
        }

        $this->render('sms/admin/students/form', [
            'sms_title' => 'Add Student - SMS v1',
            'mode' => 'create',
        ]);
    }

    public function edit($id)
    {
        $this->require_login('admin');
        $id = (int) $id;
        $student = $this->students->find($id);
        if (!$student) {
            show_404();
            return;
        }

        if ($this->input->method(true) === 'POST') {
            $this->_student_rules(false, $id);
            if ($this->form_validation->run() !== false) {
                $this->students->update($id, $this->_student_payload(false));
                $this->session->set_flashdata('sms_success', 'Student updated.');
                redirect('sms/students');
                return;
            }
        }

        $this->render('sms/admin/students/form', [
            'sms_title' => 'Edit Student - SMS v1',
            'mode' => 'edit',
            'student' => $student,
        ]);
    }

    public function delete($id)
    {
        $this->require_login('admin');
        $id = (int) $id;

        $student = $this->students->find($id);
        if (!$student) {
            show_404();
            return;
        }

        $this->students->delete($id);
        $this->session->set_flashdata('sms_success', 'Student deleted.');
        redirect('sms/students');
    }

    private function _student_rules(bool $is_create = true, int $id = 0): void
    {
        $unique_adm = $is_create
            ? 'is_unique[sms_students.admission_no]'
            : 'is_unique[sms_students.admission_no.id.' . $id . ']';

        $this->form_validation->set_rules('admission_no', 'Admission No', 'required|trim|' . $unique_adm);
        $this->form_validation->set_rules('roll_no', 'Roll No', 'trim');
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|in_list[Male,Female,Other]');
        $this->form_validation->set_rules('dob', 'DOB', 'trim');
        $this->form_validation->set_rules('guardian_name', 'Guardian Name', 'trim');
        $this->form_validation->set_rules('guardian_phone', 'Guardian Phone', 'trim');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('is_active', 'Active', 'required|trim|in_list[0,1]');
    }

    private function _student_payload(bool $is_create): array
    {
        return [
            'admission_no' => (string) $this->input->post('admission_no', true),
            'roll_no' => (string) $this->input->post('roll_no', true),
            'first_name' => (string) $this->input->post('first_name', true),
            'last_name' => (string) $this->input->post('last_name', true),
            'gender' => $this->input->post('gender', true) ?: null,
            'dob' => $this->input->post('dob', true) ?: null,
            'guardian_name' => (string) $this->input->post('guardian_name', true),
            'guardian_phone' => (string) $this->input->post('guardian_phone', true),
            'address' => (string) $this->input->post('address', true),
            'is_active' => (int) $this->input->post('is_active', true),
        ];
    }
}

