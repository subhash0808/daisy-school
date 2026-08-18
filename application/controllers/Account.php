<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Account extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('accounting_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('account_dashboard', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/dashboard');
        $data['title']           = 'Accounting Dashboard';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['summary']         = $data['installed'] ? $this->accounting_model->getDashboard() : array();

        $this->load->view('layout/header', $data);
        $this->load->view('account/dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function masters()
    {
        if (!$this->rbac->hasPrivilege('account_master_setup', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/masters');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_master_setup', 'can_add')) {
                access_denied();
            }

            $this->form_validation->set_rules('name', 'Ledger Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('account_group_id', 'Account Group', 'trim|required|xss_clean');
            if ($this->form_validation->run() == true) {
                $this->accounting_model->addLedger(array(
                    'name'                 => $this->input->post('name', true),
                    'account_group_id'     => $this->input->post('account_group_id', true),
                    'ledger_type'          => $this->input->post('ledger_type', true),
                    'opening_balance'      => $this->input->post('opening_balance', true),
                    'opening_balance_type' => $this->input->post('opening_balance_type', true),
                    'bank_name'            => $this->input->post('bank_name', true),
                    'account_number'       => $this->input->post('account_number', true),
                    'ifsc_code'            => $this->input->post('ifsc_code', true),
                    'contact_name'         => $this->input->post('contact_name', true),
                    'contact_phone'        => $this->input->post('contact_phone', true),
                ));
                $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Ledger saved successfully.</div>');
                redirect('account/masters');
            }
        }

        $data['title']           = 'Account Master Setup';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['financial_year']  = $data['installed'] ? $this->accounting_model->getCurrentFinancialYear() : array();
        $data['groups']          = $data['installed'] ? $this->accounting_model->getGroups() : array();
        $data['ledgers']         = $data['installed'] ? $this->accounting_model->getLedgers() : array();

        $this->load->view('layout/header', $data);
        $this->load->view('account/masters', $data);
        $this->load->view('layout/footer', $data);
    }

    public function vouchers()
    {
        if (!$this->rbac->hasPrivilege('account_vouchers', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/vouchers');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_vouchers', 'can_add')) {
                access_denied();
            }

            $this->form_validation->set_rules('voucher_date', 'Voucher Date', 'trim|required|xss_clean');
            $this->form_validation->set_rules('voucher_type', 'Voucher Type', 'trim|required|xss_clean');
            if ($this->form_validation->run() == true) {
                $result = $this->accounting_model->addVoucher(array(
                    'voucher_date' => $this->input->post('voucher_date', true),
                    'voucher_type' => $this->input->post('voucher_type', true),
                    'reference_no' => $this->input->post('reference_no', true),
                    'payment_mode' => $this->input->post('payment_mode', true),
                    'narration'    => $this->input->post('narration', true),
                    'created_by'   => $this->customlib->getStaffID(),
                ), array(
                    'ledger_id' => $this->input->post('ledger_id'),
                    'dr_cr'     => $this->input->post('dr_cr'),
                    'amount'    => $this->input->post('amount'),
                    'narration' => $this->input->post('line_narration'),
                ));

                if ($result['status']) {
                    $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Voucher ' . $result['voucher_no'] . ' posted successfully.</div>');
                    redirect('account/vouchers');
                }
                $data['error_message'] = $result['message'];
            }
        }

        $filters = $this->getDateFilters();
        $data['title']           = 'Voucher Entry';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['ledgers']         = $data['installed'] ? $this->accounting_model->getLedgers() : array();
        $data['voucher_types']   = $this->accounting_model->getVoucherTypes();
        $data['payment_modes']   = $this->accounting_model->getPaymentModes();
        $data['filters']         = $filters;
        $data['vouchers']        = $data['installed'] ? $this->accounting_model->getVouchers($filters) : array();

        $this->load->view('layout/header', $data);
        $this->load->view('account/vouchers', $data);
        $this->load->view('layout/footer', $data);
    }

    public function reports($type = 'day_book')
    {
        if (!$this->rbac->hasPrivilege($this->reportPermission($type), 'can_view')) {
            access_denied();
        }

        $menu_map = array(
            'cash_book'     => 'account/cash_book',
            'bank_book'     => 'account/bank_book',
            'ledger'        => 'account/ledger',
            'trial_balance' => 'account/trial_balance',
            'profit_loss'   => 'account/profit_loss',
            'balance_sheet' => 'account/balance_sheet',
            'receipt_payment' => 'account/receipt_payment',
        );
        $this->setAccountMenu(isset($menu_map[$type]) ? $menu_map[$type] : 'account/reports');
        $filters = $this->getDateFilters();
        $filters['ledger_id'] = $this->input->get('ledger_id', true);
        $data['title']           = 'Accounting Reports';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['type']            = $type;
        $data['filters']         = $filters;
        $data['ledgers']         = $data['installed'] ? $this->accounting_model->getLedgers() : array();
        $data['rows']            = array();
        $data['ledger_report']   = array();
        $data['statement']       = array();

        if ($data['installed']) {
            if ($type == 'ledger') {
                $data['ledger_report'] = $this->accounting_model->getLedgerStatement($filters['ledger_id'], $filters);
            } elseif ($type == 'trial_balance') {
                $data['rows'] = $this->accounting_model->getTrialBalance($filters['date_to']);
            } elseif ($type == 'profit_loss') {
                $data['statement'] = $this->accounting_model->getProfitLoss($filters['date_from'], $filters['date_to']);
            } elseif ($type == 'balance_sheet') {
                $data['statement'] = $this->accounting_model->getBalanceSheet($filters['date_to']);
            } elseif ($type == 'receipt_payment') {
                $data['statement'] = $this->accounting_model->getReceiptPayment($filters);
            } elseif ($type == 'cash_book') {
                $filters['book'] = 'cash';
                $data['rows'] = $this->accounting_model->getDayBook($filters);
            } elseif ($type == 'bank_book') {
                $filters['book'] = 'bank';
                $data['rows'] = $this->accounting_model->getDayBook($filters);
            } else {
                $data['rows'] = $this->accounting_model->getDayBook($filters);
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('account/reports', $data);
        $this->load->view('layout/footer', $data);
    }

    public function bank()
    {
        if (!$this->rbac->hasPrivilege('account_bank', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/bank');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_bank', 'can_add')) {
                access_denied();
            }

            $action = $this->input->post('action_type', true);
            if ($action == 'brs') {
                $updated = $this->accounting_model->reconcileBankLines(array(
                    'line_id'    => $this->input->post('line_id'),
                    'ledger_id'  => $this->input->post('ledger_id'),
                    'bank_date'  => $this->input->post('bank_date'),
                    'cheque_no'  => $this->input->post('cheque_no'),
                    'remarks'    => $this->input->post('remarks'),
                    'is_cleared' => $this->input->post('is_cleared'),
                ));
                $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Bank reconciliation updated for ' . $updated . ' line(s).</div>');
                redirect('account/bank?ledger_id=' . (int) $this->input->post('brs_ledger_id'));
            }

            $result = $this->accounting_model->postBankTransaction(array(
                'transaction_type'   => $this->input->post('transaction_type', true),
                'transaction_date'   => $this->input->post('transaction_date', true),
                'bank_ledger_id'     => $this->input->post('bank_ledger_id', true),
                'from_bank_ledger_id'=> $this->input->post('from_bank_ledger_id', true),
                'to_bank_ledger_id'  => $this->input->post('to_bank_ledger_id', true),
                'amount'             => $this->input->post('amount', true),
                'payment_mode'       => $this->input->post('payment_mode', true),
                'reference_no'       => $this->input->post('reference_no', true),
                'narration'          => $this->input->post('narration', true),
                'created_by'         => $this->customlib->getStaffID(),
            ));
            if (!empty($result['status'])) {
                $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Bank voucher posted successfully.</div>');
                redirect('account/bank');
            }
            $data['error_message'] = $result['message'];
        }

        $filters = $this->getDateFilters();
        $filters['ledger_id'] = $this->input->get('ledger_id', true);
        $data['title']           = 'Bank Module';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['bank_ledgers']    = $data['installed'] ? $this->accounting_model->getLedgers(array('ledger_type' => 'bank')) : array();
        $data['cash_ledgers']    = $data['installed'] ? $this->accounting_model->getLedgers(array('ledger_type' => 'cash')) : array();
        $data['filters']         = $filters;
        $data['brs_rows']        = (!empty($filters['ledger_id']) && $data['installed']) ? $this->accounting_model->getBankReconciliation($filters['ledger_id'], $filters) : array();

        $this->load->view('layout/header', $data);
        $this->load->view('account/bank', $data);
        $this->load->view('layout/footer', $data);
    }

    public function purchase()
    {
        if (!$this->rbac->hasPrivilege('account_purchase', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/purchase');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_purchase', 'can_add')) {
                access_denied();
            }

            $action = $this->input->post('action_type', true);
            if ($action == 'vendor') {
                $result = $this->accounting_model->addVendor(array(
                    'vendor_name' => $this->input->post('vendor_name', true),
                    'phone'       => $this->input->post('phone', true),
                    'email'       => $this->input->post('email', true),
                    'gst_no'      => $this->input->post('gst_no', true),
                    'address'     => $this->input->post('address', true),
                ));
                $this->session->set_flashdata('account_msg', '<div class="alert alert-' . (!empty($result['status']) ? 'success' : 'danger') . ' text-left">' . html_escape($result['message'] ?? 'Vendor saved.') . '</div>');
                redirect('account/purchase');
            }

            if ($action == 'payment') {
                $result = $this->accounting_model->payPurchaseBill($this->input->post('bill_id', true), array(
                    'payment_date'  => $this->input->post('payment_date', true),
                    'pay_ledger_id' => $this->input->post('pay_ledger_id', true),
                    'amount'        => $this->input->post('amount', true),
                    'payment_mode'  => $this->input->post('payment_mode', true),
                    'created_by'    => $this->customlib->getStaffID(),
                ));
                $this->session->set_flashdata('account_msg', '<div class="alert alert-' . (!empty($result['status']) ? 'success' : 'danger') . ' text-left">' . html_escape(!empty($result['status']) ? 'Purchase payment posted.' : $result['message']) . '</div>');
                redirect('account/purchase');
            }

            $result = $this->accounting_model->addPurchaseBill(array(
                'vendor_id'         => $this->input->post('vendor_id', true),
                'expense_ledger_id' => $this->input->post('expense_ledger_id', true),
                'bill_no'           => $this->input->post('bill_no', true),
                'bill_date'         => $this->input->post('bill_date', true),
                'due_date'          => $this->input->post('due_date', true),
                'discount'          => $this->input->post('discount', true),
                'tax'               => $this->input->post('tax', true),
                'narration'         => $this->input->post('narration', true),
                'created_by'        => $this->customlib->getStaffID(),
            ), array(
                'item_name'     => $this->input->post('item_name'),
                'quantity'      => $this->input->post('quantity'),
                'rate'          => $this->input->post('rate'),
                'direct_amount' => $this->input->post('direct_amount', true),
            ));
            $this->session->set_flashdata('account_msg', '<div class="alert alert-' . (!empty($result['status']) ? 'success' : 'danger') . ' text-left">' . html_escape(!empty($result['status']) ? 'Purchase bill posted.' : $result['message']) . '</div>');
            redirect('account/purchase');
        }

        $filters = $this->getDateFilters();
        $data['title']           = 'Purchase & Vendor';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['vendors']         = $data['installed'] ? $this->accounting_model->getVendors() : array();
        $data['expense_ledgers'] = $data['installed'] ? $this->accounting_model->getLedgers(array('nature' => 'expense')) : array();
        $data['pay_ledgers']     = $data['installed'] ? array_merge($this->accounting_model->getLedgers(array('ledger_type' => 'cash')), $this->accounting_model->getLedgers(array('ledger_type' => 'bank'))) : array();
        $data['purchase_bills']  = $data['installed'] ? $this->accounting_model->getPurchaseBills($filters) : array();
        $data['filters']         = $filters;
        $data['payment_modes']   = $this->accounting_model->getPaymentModes();

        $this->load->view('layout/header', $data);
        $this->load->view('account/purchase', $data);
        $this->load->view('layout/footer', $data);
    }

    public function opening_balances()
    {
        if (!$this->rbac->hasPrivilege('account_opening_balances', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/opening_balances');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_opening_balances', 'can_add')) {
                access_denied();
            }
            $updated = $this->accounting_model->updateOpeningBalances(array(
                'ledger_id'             => $this->input->post('ledger_id'),
                'opening_balance'       => $this->input->post('opening_balance'),
                'opening_balance_type'  => $this->input->post('opening_balance_type'),
            ));
            $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Opening balance updated for ' . $updated . ' ledger(s).</div>');
            redirect('account/opening_balances');
        }

        $data['title']           = 'Opening Balances';
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['installed']       = $this->accounting_model->isInstalled();
        $data['ledgers']         = $data['installed'] ? $this->accounting_model->getLedgers() : array();

        $this->load->view('layout/header', $data);
        $this->load->view('account/opening_balances', $data);
        $this->load->view('layout/footer', $data);
    }

    public function fee_sync()
    {
        if (!$this->rbac->hasPrivilege('account_fee_sync', 'can_view')) {
            access_denied();
        }

        $this->setAccountMenu('account/fee_sync');
        $data['sync_result'] = array();
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('account_fee_sync', 'can_add')) {
                access_denied();
            }
            $data['sync_result'] = $this->accounting_model->syncExistingFeeVouchers($this->input->post('limit', true));
            $this->session->set_flashdata('account_msg', '<div class="alert alert-success text-left">Fee sync completed. Processed: ' . $data['sync_result']['processed'] . ', posted/skipped safely.</div>');
            redirect('account/fee_sync');
        }

        $data['title']     = 'Fee Accounting Sync';
        $data['installed'] = $this->accounting_model->isInstalled();

        $this->load->view('layout/header', $data);
        $this->load->view('account/fee_sync', $data);
        $this->load->view('layout/footer', $data);
    }

    public function export_report($type = 'day_book')
    {
        if (!$this->rbac->hasPrivilege($this->reportPermission($type), 'can_view')) {
            access_denied();
        }

        $filters = $this->getDateFilters();
        $filters['ledger_id'] = $this->input->get('ledger_id', true);
        $rows = array();
        if ($type == 'trial_balance') {
            $rows = $this->accounting_model->getTrialBalance($filters['date_to']);
        } elseif ($type == 'ledger') {
            $ledger = $this->accounting_model->getLedgerStatement($filters['ledger_id'], $filters);
            $rows = $ledger['rows'];
        } elseif ($type == 'profit_loss') {
            $statement = $this->accounting_model->getProfitLoss($filters['date_from'], $filters['date_to']);
            foreach ($statement['income'] as $row) {
                $rows[] = array('section' => 'Income', 'ledger' => $row['ledger_name'], 'group' => $row['group_name'], 'amount' => $row['amount']);
            }
            foreach ($statement['expense'] as $row) {
                $rows[] = array('section' => 'Expense', 'ledger' => $row['ledger_name'], 'group' => $row['group_name'], 'amount' => $row['amount']);
            }
            $rows[] = array('section' => 'Net', 'ledger' => 'Surplus / Deficit', 'group' => '', 'amount' => $statement['net']);
        } elseif ($type == 'balance_sheet') {
            $statement = $this->accounting_model->getBalanceSheet($filters['date_to']);
            foreach ($statement['liabilities'] as $row) {
                $rows[] = array('section' => 'Liability', 'ledger' => $row['ledger_name'], 'group' => $row['group_name'], 'amount' => $row['amount']);
            }
            foreach ($statement['assets'] as $row) {
                $rows[] = array('section' => 'Asset', 'ledger' => $row['ledger_name'], 'group' => $row['group_name'], 'amount' => $row['amount']);
            }
        } elseif ($type == 'receipt_payment') {
            $statement = $this->accounting_model->getReceiptPayment($filters);
            foreach ($statement['receipts'] as $ledger => $amount) {
                $rows[] = array('section' => 'Receipt', 'ledger' => $ledger, 'amount' => $amount);
            }
            foreach ($statement['payments'] as $ledger => $amount) {
                $rows[] = array('section' => 'Payment', 'ledger' => $ledger, 'amount' => $amount);
            }
        } else {
            if ($type == 'cash_book') {
                $filters['book'] = 'cash';
            } elseif ($type == 'bank_book') {
                $filters['book'] = 'bank';
            }
            $rows = $this->accounting_model->getDayBook($filters);
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="account_' . $type . '_' . date('Ymd_His') . '.csv"');
        $output = fopen('php://output', 'w');
        if (empty($rows)) {
            fputcsv($output, array('No data found'));
            fclose($output);
            exit;
        }
        fputcsv($output, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($output, array_values($row));
        }
        fclose($output);
        exit;
    }

    public function print_voucher($id)
    {
        if (!$this->rbac->hasPrivilege('account_vouchers', 'can_view')) {
            access_denied();
        }

        $voucher = $this->accounting_model->getVoucherDetail($id);
        if (empty($voucher)) {
            show_404();
        }

        $data['title']           = 'Voucher Print';
        $data['voucher']         = $voucher;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['currency_symbol'] = $this->customlib->getSchoolCurrencyFormat();
        $data['generated_on']    = date('d-m-Y h:i A');

        $this->load->view('account/print_voucher', $data);
    }

    private function setAccountMenu($sub_menu)
    {
        $this->session->set_userdata('top_menu', 'Account');
        $this->session->set_userdata('sub_menu', $sub_menu);
    }

    private function getDateFilters()
    {
        return array(
            'date_from'    => $this->input->get('date_from', true) ? $this->input->get('date_from', true) : date('Y-m-01'),
            'date_to'      => $this->input->get('date_to', true) ? $this->input->get('date_to', true) : date('Y-m-d'),
            'voucher_type' => $this->input->get('voucher_type', true),
        );
    }

    private function reportPermission($type)
    {
        $permissions = array(
            'day_book'        => 'account_day_book',
            'cash_book'       => 'account_cash_book',
            'bank_book'       => 'account_bank_book',
            'ledger'          => 'account_ledger',
            'trial_balance'   => 'account_trial_balance',
            'profit_loss'     => 'account_profit_loss',
            'balance_sheet'   => 'account_balance_sheet',
            'receipt_payment' => 'account_receipt_payment',
        );

        return isset($permissions[$type]) ? $permissions[$type] : 'account_day_book';
    }
}
