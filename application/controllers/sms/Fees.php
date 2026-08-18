<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Fees extends Sms_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sms/Sms_fee_model', 'fees');
        $this->load->model('sms/Sms_student_model', 'students');
    }

    public function index()
    {
        $this->require_login('admin');

        $this->render('sms/admin/fees/index', [
            'sms_title' => 'Fees - SMS v1',
            'invoices' => $this->fees->invoices(),
            'success' => $this->session->flashdata('sms_success'),
            'error' => $this->session->flashdata('sms_error'),
        ]);
    }

    public function create_invoice()
    {
        $this->require_login('admin');

        $students = $this->students->all();
        $heads = $this->fees->fee_heads();

        if ($this->input->method(true) === 'POST') {
            $this->form_validation->set_rules('student_id', 'Student', 'required|trim|integer');
            $this->form_validation->set_rules('academic_year', 'Academic Year', 'required|trim');
            $this->form_validation->set_rules('issue_date', 'Issue Date', 'required|trim');
            $this->form_validation->set_rules('due_date', 'Due Date', 'trim');

            if ($this->form_validation->run() !== false) {
                $student_id = (int) $this->input->post('student_id', true);
                $academic_year = (string) $this->input->post('academic_year', true);
                $issue_date = (string) $this->input->post('issue_date', true);
                $due_date = $this->input->post('due_date', true) ?: null;

                $item_heads = (array) $this->input->post('fee_head_id');
                $item_amounts = (array) $this->input->post('amount');

                $items = [];
                foreach ($item_heads as $idx => $hid) {
                    $amt = $item_amounts[$idx] ?? null;
                    if ($hid && $amt !== null && $amt !== '' && (float) $amt > 0) {
                        $items[] = ['fee_head_id' => (int) $hid, 'amount' => (float) $amt];
                    }
                }

                if (empty($items)) {
                    $this->session->set_flashdata('sms_error', 'Add at least one fee item.');
                    redirect('sms/fees/invoices/create');
                    return;
                }

                $invoice_no = 'INV-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));

                $invoice_id = $this->fees->create_invoice([
                    'student_id' => $student_id,
                    'academic_year' => $academic_year,
                    'invoice_no' => $invoice_no,
                    'issue_date' => $issue_date,
                    'due_date' => $due_date,
                    'status' => 'Unpaid',
                    'created_by' => (int) ($this->sms_user['id'] ?? 0),
                ], $items);

                $this->session->set_flashdata('sms_success', 'Invoice created.');
                redirect('sms/fees/invoices/view/' . $invoice_id);
                return;
            }
        }

        $this->render('sms/admin/fees/create_invoice', [
            'sms_title' => 'Create Invoice - SMS v1',
            'students' => $students,
            'heads' => $heads,
        ]);
    }

    public function view_invoice($invoice_id)
    {
        $this->require_login('admin');
        $invoice_id = (int) $invoice_id;
        $inv = $this->fees->invoice($invoice_id);
        if (!$inv) {
            show_404();
            return;
        }

        $this->render('sms/admin/fees/view_invoice', [
            'sms_title' => 'Invoice ' . $inv['invoice_no'] . ' - SMS v1',
            'invoice' => $inv,
            'success' => $this->session->flashdata('sms_success'),
            'error' => $this->session->flashdata('sms_error'),
        ]);
    }

    public function pay_invoice($invoice_id)
    {
        $this->require_login('admin');
        $invoice_id = (int) $invoice_id;
        $inv = $this->fees->invoice($invoice_id);
        if (!$inv) {
            show_404();
            return;
        }

        if ($this->input->method(true) !== 'POST') {
            redirect('sms/fees/invoices/view/' . $invoice_id);
            return;
        }

        $this->form_validation->set_rules('paid_on', 'Paid On', 'required|trim');
        $this->form_validation->set_rules('amount', 'Amount', 'required|trim|numeric|greater_than[0]');
        $this->form_validation->set_rules('method', 'Method', 'required|trim|in_list[Cash,Card,UPI,BankTransfer,Cheque]');
        $this->form_validation->set_rules('reference_no', 'Reference', 'trim');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('sms_error', validation_errors());
            redirect('sms/fees/invoices/view/' . $invoice_id);
            return;
        }

        $amount = (float) $this->input->post('amount', true);
        if ($amount > (float) ($inv['balance_amount'] ?? 0)) {
            $this->session->set_flashdata('sms_error', 'Payment cannot exceed balance.');
            redirect('sms/fees/invoices/view/' . $invoice_id);
            return;
        }

        $this->fees->add_payment($invoice_id, [
            'paid_on' => (string) $this->input->post('paid_on', true),
            'amount' => $amount,
            'method' => (string) $this->input->post('method', true),
            'reference_no' => (string) $this->input->post('reference_no', true),
            'received_by' => (int) ($this->sms_user['id'] ?? 0),
        ]);

        $this->session->set_flashdata('sms_success', 'Payment recorded.');
        redirect('sms/fees/invoices/view/' . $invoice_id);
    }
}

