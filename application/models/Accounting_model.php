<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Accounting_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function isInstalled()
    {
        return $this->db->table_exists('account_ledgers')
            && $this->db->table_exists('account_vouchers')
            && $this->db->table_exists('account_voucher_lines');
    }

    public function getCurrentFinancialYear()
    {
        if (!$this->db->table_exists('account_financial_years')) {
            return array();
        }

        $row = $this->db->where('session_id', $this->current_session)
            ->where('is_current', 1)
            ->get('account_financial_years')
            ->row_array();

        if (!empty($row)) {
            return $row;
        }

        $start_year = date('n') >= 4 ? date('Y') : date('Y') - 1;
        $end_year   = $start_year + 1;
        $year_name  = $start_year . '-' . substr((string) $end_year, -2);
        $data = array(
            'session_id'  => $this->current_session,
            'year_name'   => $year_name,
            'start_date'  => $start_year . '-04-01',
            'end_date'    => $end_year . '-03-31',
            'is_current'  => 1,
            'status'      => 'open',
            'created_at'  => date('Y-m-d H:i:s'),
        );
        $this->db->insert('account_financial_years', $data);
        $data['id'] = $this->db->insert_id();

        return $data;
    }

    public function getGroups()
    {
        if (!$this->db->table_exists('account_groups')) {
            return array();
        }

        return $this->db->select('account_groups.*, parent.name as parent_name')
            ->from('account_groups')
            ->join('account_groups parent', 'parent.id = account_groups.parent_id', 'left')
            ->where_in('account_groups.session_id', array(0, (int) $this->current_session))
            ->order_by('account_groups.sequence', 'asc')
            ->order_by('account_groups.name', 'asc')
            ->get()
            ->result_array();
    }

    public function getLedgers($filters = array())
    {
        if (!$this->db->table_exists('account_ledgers')) {
            return array();
        }

        $this->db->select('account_ledgers.*, account_groups.name as group_name, account_groups.nature, account_groups.group_type');
        $this->db->from('account_ledgers');
        $this->db->join('account_groups', 'account_groups.id = account_ledgers.account_group_id');
        $this->db->where_in('account_ledgers.session_id', array(0, (int) $this->current_session));
        $this->db->where('account_ledgers.status', 'active');
        if (!empty($filters['ledger_type'])) {
            $this->db->where('account_ledgers.ledger_type', $filters['ledger_type']);
        }
        if (!empty($filters['nature'])) {
            $this->db->where('account_groups.nature', $filters['nature']);
        }
        $this->db->order_by('account_groups.sequence', 'asc');
        $this->db->order_by('account_ledgers.name', 'asc');

        return $this->db->get()->result_array();
    }

    public function addLedger($data)
    {
        $insert = array(
            'session_id'            => $this->current_session,
            'account_group_id'      => (int) $data['account_group_id'],
            'name'                  => trim($data['name']),
            'ledger_type'           => !empty($data['ledger_type']) ? $data['ledger_type'] : 'general',
            'opening_balance'       => isset($data['opening_balance']) ? (float) $data['opening_balance'] : 0,
            'opening_balance_type'  => !empty($data['opening_balance_type']) ? $data['opening_balance_type'] : 'dr',
            'bank_name'             => isset($data['bank_name']) ? trim($data['bank_name']) : '',
            'account_number'        => isset($data['account_number']) ? trim($data['account_number']) : '',
            'ifsc_code'             => isset($data['ifsc_code']) ? trim($data['ifsc_code']) : '',
            'contact_name'          => isset($data['contact_name']) ? trim($data['contact_name']) : '',
            'contact_phone'         => isset($data['contact_phone']) ? trim($data['contact_phone']) : '',
            'is_system'             => 0,
            'status'                => 'active',
            'created_at'            => date('Y-m-d H:i:s'),
        );

        $this->db->insert('account_ledgers', $insert);
        return $this->db->insert_id();
    }

    public function updateOpeningBalances($rows)
    {
        if (!$this->isInstalled() || empty($rows['ledger_id'])) {
            return 0;
        }

        $updated = 0;
        foreach ($rows['ledger_id'] as $key => $ledger_id) {
            $ledger_id = (int) $ledger_id;
            if (empty($ledger_id)) {
                continue;
            }

            $amount = isset($rows['opening_balance'][$key]) ? (float) $rows['opening_balance'][$key] : 0;
            $type   = isset($rows['opening_balance_type'][$key]) && $rows['opening_balance_type'][$key] == 'cr' ? 'cr' : 'dr';
            $this->db->where('id', $ledger_id)
                ->update('account_ledgers', array(
                    'opening_balance'      => $amount,
                    'opening_balance_type' => $type,
                ));
            $updated++;
        }

        return $updated;
    }

    public function getVendors()
    {
        if (!$this->db->table_exists('account_vendors')) {
            return array();
        }

        return $this->db->select('account_vendors.*, account_ledgers.name as ledger_name')
            ->from('account_vendors')
            ->join('account_ledgers', 'account_ledgers.id = account_vendors.ledger_id', 'left')
            ->where('account_vendors.session_id', $this->current_session)
            ->where('account_vendors.status', 'active')
            ->order_by('account_vendors.vendor_name', 'asc')
            ->get()
            ->result_array();
    }

    public function addVendor($data)
    {
        $vendor_name = trim($data['vendor_name']);
        if ($vendor_name == '') {
            return array('status' => false, 'message' => 'Vendor name is required.');
        }

        $existing = $this->db->where('session_id', $this->current_session)
            ->where('vendor_name', $vendor_name)
            ->get('account_vendors')
            ->row_array();
        if (!empty($existing)) {
            return array('status' => true, 'vendor_id' => $existing['id'], 'ledger_id' => $existing['ledger_id'], 'message' => 'Vendor already exists.');
        }

        $group_id = $this->getGroupIdByName('Sundry Creditors');
        if (empty($group_id)) {
            return array('status' => false, 'message' => 'Sundry Creditors group is missing.');
        }

        $ledger_id = $this->addLedger(array(
            'name'                 => $vendor_name,
            'account_group_id'     => $group_id,
            'ledger_type'          => 'vendor',
            'opening_balance'      => isset($data['opening_balance']) ? $data['opening_balance'] : 0,
            'opening_balance_type' => 'cr',
            'contact_name'         => $vendor_name,
            'contact_phone'        => isset($data['phone']) ? $data['phone'] : '',
        ));

        $insert = array(
            'session_id'   => $this->current_session,
            'ledger_id'    => $ledger_id,
            'vendor_name'  => $vendor_name,
            'phone'        => isset($data['phone']) ? trim($data['phone']) : '',
            'email'        => isset($data['email']) ? trim($data['email']) : '',
            'gst_no'       => isset($data['gst_no']) ? trim($data['gst_no']) : '',
            'address'      => isset($data['address']) ? trim($data['address']) : '',
            'status'       => 'active',
            'created_at'   => date('Y-m-d H:i:s'),
        );
        $this->db->insert('account_vendors', $insert);

        return array('status' => true, 'vendor_id' => $this->db->insert_id(), 'ledger_id' => $ledger_id);
    }

    public function addPurchaseBill($data, $items)
    {
        if (!$this->db->table_exists('account_purchase_bills')) {
            return array('status' => false, 'message' => 'Purchase tables are missing.');
        }

        $vendor = $this->db->where('id', (int) $data['vendor_id'])
            ->where('session_id', $this->current_session)
            ->get('account_vendors')
            ->row_array();
        if (empty($vendor) || empty($vendor['ledger_id'])) {
            return array('status' => false, 'message' => 'Please select a valid vendor.');
        }

        $expense_ledger_id = !empty($data['expense_ledger_id']) ? (int) $data['expense_ledger_id'] : $this->getDefaultLedgerId('purchase_expense');
        if (empty($expense_ledger_id)) {
            $expense_ledger_id = $this->getDefaultLedgerId('stationery_expense');
        }
        if (empty($expense_ledger_id)) {
            return array('status' => false, 'message' => 'Purchase expense ledger is missing.');
        }

        $prepared_items = $this->preparePurchaseItems($items);
        $subtotal = $prepared_items['subtotal'];
        $discount = isset($data['discount']) ? (float) $data['discount'] : 0;
        $tax      = isset($data['tax']) ? (float) $data['tax'] : 0;
        $total    = $subtotal - $discount + $tax;
        if ($total <= 0) {
            return array('status' => false, 'message' => 'Purchase bill total must be greater than zero.');
        }

        $bill_no = trim($data['bill_no']);
        if ($bill_no == '') {
            $bill_no = 'PBILL-' . date('YmdHis');
        }

        $existing = $this->db->where('session_id', $this->current_session)
            ->where('bill_no', $bill_no)
            ->get('account_purchase_bills')
            ->row_array();
        if (!empty($existing)) {
            return array('status' => false, 'message' => 'Purchase bill number already exists.');
        }

        $lines = array(
            'ledger_id' => array($expense_ledger_id, $vendor['ledger_id']),
            'dr_cr'     => array('dr', 'cr'),
            'amount'    => array($total, $total),
            'narration' => array('Purchase bill ' . $bill_no, 'Purchase bill ' . $bill_no),
        );
        $voucher_result = $this->addVoucher(array(
            'voucher_type' => 'purchase',
            'voucher_date' => $data['bill_date'],
            'reference_no' => $bill_no,
            'payment_mode' => 'Credit',
            'narration'    => !empty($data['narration']) ? $data['narration'] : 'Purchase bill from ' . $vendor['vendor_name'],
            'source_type'  => 'purchase_bill',
            'source_id'    => $bill_no,
            'source_sub_id'=> 'bill',
            'created_by'   => isset($data['created_by']) ? $data['created_by'] : null,
            'is_auto'      => 1,
        ), $lines);

        if (empty($voucher_result['status'])) {
            return $voucher_result;
        }

        $this->db->trans_start();
        $bill = array(
            'session_id'         => $this->current_session,
            'vendor_ledger_id'   => $vendor['ledger_id'],
            'expense_ledger_id'  => $expense_ledger_id,
            'bill_no'            => $bill_no,
            'bill_date'          => $data['bill_date'],
            'due_date'           => !empty($data['due_date']) ? $data['due_date'] : null,
            'subtotal'           => $subtotal,
            'discount'           => $discount,
            'tax'                => $tax,
            'total'              => $total,
            'narration'          => isset($data['narration']) ? trim($data['narration']) : '',
            'voucher_id'         => $voucher_result['voucher_id'],
            'status'             => 'posted',
            'created_at'         => date('Y-m-d H:i:s'),
        );
        $this->db->insert('account_purchase_bills', $bill);
        $bill_id = $this->db->insert_id();
        foreach ($prepared_items['items'] as $item) {
            $item['purchase_bill_id'] = $bill_id;
            $this->db->insert('account_purchase_items', $item);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            return array('status' => false, 'message' => 'Purchase bill could not be saved.');
        }

        return array('status' => true, 'bill_id' => $bill_id, 'voucher_id' => $voucher_result['voucher_id']);
    }

    public function payPurchaseBill($bill_id, $data)
    {
        $bill = $this->db->where('id', (int) $bill_id)
            ->where('session_id', $this->current_session)
            ->get('account_purchase_bills')
            ->row_array();
        if (empty($bill)) {
            return array('status' => false, 'message' => 'Purchase bill not found.');
        }
        if (!empty($bill['payment_voucher_id'])) {
            return array('status' => false, 'message' => 'This bill is already marked as paid.');
        }

        $pay_ledger_id = !empty($data['pay_ledger_id']) ? (int) $data['pay_ledger_id'] : $this->getDefaultLedgerId('cash');
        $amount = isset($data['amount']) ? (float) $data['amount'] : (float) $bill['total'];
        if ($amount <= 0 || empty($pay_ledger_id)) {
            return array('status' => false, 'message' => 'Payment ledger and amount are required.');
        }

        $result = $this->addVoucher(array(
            'voucher_type' => 'payment',
            'voucher_date' => !empty($data['payment_date']) ? $data['payment_date'] : date('Y-m-d'),
            'reference_no' => $bill['bill_no'],
            'payment_mode' => isset($data['payment_mode']) ? $data['payment_mode'] : '',
            'narration'    => 'Payment against purchase bill ' . $bill['bill_no'],
            'source_type'  => 'purchase_payment',
            'source_id'    => (string) $bill_id,
            'source_sub_id'=> 'payment',
            'created_by'   => isset($data['created_by']) ? $data['created_by'] : null,
            'is_auto'      => 1,
        ), array(
            'ledger_id' => array($bill['vendor_ledger_id'], $pay_ledger_id),
            'dr_cr'     => array('dr', 'cr'),
            'amount'    => array($amount, $amount),
            'narration' => array('Vendor payment', 'Purchase payment'),
        ));

        if (!empty($result['status'])) {
            $this->db->where('id', (int) $bill_id)->update('account_purchase_bills', array(
                'payment_voucher_id' => $result['voucher_id'],
                'status'             => 'paid',
            ));
        }

        return $result;
    }

    public function getPurchaseBills($filters = array())
    {
        if (!$this->db->table_exists('account_purchase_bills')) {
            return array();
        }

        $this->db->select('account_purchase_bills.*, vendor.name as vendor_name, expense.name as expense_name');
        $this->db->from('account_purchase_bills');
        $this->db->join('account_ledgers vendor', 'vendor.id = account_purchase_bills.vendor_ledger_id', 'left');
        $this->db->join('account_ledgers expense', 'expense.id = account_purchase_bills.expense_ledger_id', 'left');
        $this->db->where('account_purchase_bills.session_id', $this->current_session);
        if (!empty($filters['date_from'])) {
            $this->db->where('account_purchase_bills.bill_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('account_purchase_bills.bill_date <=', $filters['date_to']);
        }
        $this->db->order_by('account_purchase_bills.bill_date', 'desc');
        $this->db->order_by('account_purchase_bills.id', 'desc');

        return $this->db->get()->result_array();
    }

    private function preparePurchaseItems($items)
    {
        $prepared = array('items' => array(), 'subtotal' => 0);
        $names = isset($items['item_name']) ? $items['item_name'] : array();
        $qtys  = isset($items['quantity']) ? $items['quantity'] : array();
        $rates = isset($items['rate']) ? $items['rate'] : array();

        foreach ($names as $key => $name) {
            $name = trim($name);
            $qty = isset($qtys[$key]) ? (float) $qtys[$key] : 1;
            $rate = isset($rates[$key]) ? (float) $rates[$key] : 0;
            if ($name == '' || $qty <= 0 || $rate <= 0) {
                continue;
            }
            $amount = $qty * $rate;
            $prepared['items'][] = array(
                'item_name' => $name,
                'quantity'  => $qty,
                'rate'      => $rate,
                'amount'    => $amount,
            );
            $prepared['subtotal'] += $amount;
        }

        if (empty($prepared['items'])) {
            $amount = isset($items['direct_amount']) ? (float) $items['direct_amount'] : 0;
            if ($amount > 0) {
                $prepared['items'][] = array(
                    'item_name' => 'Purchase / Expense',
                    'quantity'  => 1,
                    'rate'      => $amount,
                    'amount'    => $amount,
                );
                $prepared['subtotal'] = $amount;
            }
        }

        return $prepared;
    }

    public function getVoucherTypes()
    {
        return array(
            'receipt'     => 'Receipt Voucher',
            'payment'     => 'Payment Voucher',
            'journal'     => 'Journal Voucher',
            'contra'      => 'Contra Voucher',
            'debit_note'  => 'Debit Note',
            'credit_note' => 'Credit Note',
            'purchase'    => 'Purchase Voucher',
        );
    }

    public function getPaymentModes()
    {
        return array(
            'Cash'          => 'Cash',
            'Cheque'        => 'Cheque',
            'OnlinePay'     => 'Online Payment',
            'Bank Transfer' => 'Bank Transfer',
            'UPI'           => 'UPI',
            'Card'          => 'Card',
        );
    }

    public function postBankTransaction($data)
    {
        $type = isset($data['transaction_type']) ? $data['transaction_type'] : '';
        $amount = isset($data['amount']) ? (float) $data['amount'] : 0;
        if ($amount <= 0) {
            return array('status' => false, 'message' => 'Amount must be greater than zero.');
        }

        $cash_id = $this->getDefaultLedgerId('cash');
        $date    = !empty($data['transaction_date']) ? $data['transaction_date'] : date('Y-m-d');
        $mode    = isset($data['payment_mode']) ? $data['payment_mode'] : 'Bank Transfer';
        $ref     = isset($data['reference_no']) ? $data['reference_no'] : '';
        $note    = isset($data['narration']) ? $data['narration'] : '';
        $created_by = isset($data['created_by']) ? $data['created_by'] : null;
        $source_id = trim($ref) . '-' . date('YmdHis') . '-' . mt_rand(1000, 9999);

        if ($type == 'deposit') {
            $bank_id = (int) $data['bank_ledger_id'];
            if (empty($bank_id) || empty($cash_id)) {
                return array('status' => false, 'message' => 'Cash and bank ledger are required.');
            }
            return $this->addVoucher(array(
                'voucher_type' => 'contra',
                'voucher_date' => $date,
                'reference_no' => $ref,
                'payment_mode' => $mode,
                'narration'    => !empty($note) ? $note : 'Cash deposited into bank',
                'source_type'  => 'bank_deposit',
                'source_id'    => $source_id,
                'source_sub_id'=> 'contra',
                'created_by'   => $created_by,
            ), array(
                'ledger_id' => array($bank_id, $cash_id),
                'dr_cr'     => array('dr', 'cr'),
                'amount'    => array($amount, $amount),
                'narration' => array('Bank deposit', 'Cash deposit'),
            ));
        }

        if ($type == 'withdrawal') {
            $bank_id = (int) $data['bank_ledger_id'];
            if (empty($bank_id) || empty($cash_id)) {
                return array('status' => false, 'message' => 'Cash and bank ledger are required.');
            }
            return $this->addVoucher(array(
                'voucher_type' => 'contra',
                'voucher_date' => $date,
                'reference_no' => $ref,
                'payment_mode' => $mode,
                'narration'    => !empty($note) ? $note : 'Cash withdrawn from bank',
                'source_type'  => 'bank_withdrawal',
                'source_id'    => $source_id,
                'source_sub_id'=> 'contra',
                'created_by'   => $created_by,
            ), array(
                'ledger_id' => array($cash_id, $bank_id),
                'dr_cr'     => array('dr', 'cr'),
                'amount'    => array($amount, $amount),
                'narration' => array('Bank withdrawal', 'Cash withdrawal'),
            ));
        }

        if ($type == 'transfer') {
            $from_bank = (int) $data['from_bank_ledger_id'];
            $to_bank   = (int) $data['to_bank_ledger_id'];
            if (empty($from_bank) || empty($to_bank) || $from_bank == $to_bank) {
                return array('status' => false, 'message' => 'Please select two different bank ledgers.');
            }
            return $this->addVoucher(array(
                'voucher_type' => 'contra',
                'voucher_date' => $date,
                'reference_no' => $ref,
                'payment_mode' => $mode,
                'narration'    => !empty($note) ? $note : 'Bank to bank transfer',
                'source_type'  => 'bank_transfer',
                'source_id'    => $source_id,
                'source_sub_id'=> 'contra',
                'created_by'   => $created_by,
            ), array(
                'ledger_id' => array($to_bank, $from_bank),
                'dr_cr'     => array('dr', 'cr'),
                'amount'    => array($amount, $amount),
                'narration' => array('Bank transfer in', 'Bank transfer out'),
            ));
        }

        return array('status' => false, 'message' => 'Invalid bank transaction type.');
    }

    public function addVoucher($data, $lines)
    {
        $prepared = $this->prepareLines($lines);
        if (count($prepared['lines']) < 2) {
            return array('status' => false, 'message' => 'Minimum two voucher lines are required.');
        }
        if (abs($prepared['debit'] - $prepared['credit']) > 0.01) {
            return array('status' => false, 'message' => 'Debit and Credit total must be equal.');
        }

        $fy = $this->getCurrentFinancialYear();
        $voucher_type = $data['voucher_type'];
        $voucher_no = !empty($data['voucher_no']) ? $data['voucher_no'] : $this->getNextVoucherNo($voucher_type);

        $voucher = array(
            'session_id'         => $this->current_session,
            'financial_year_id'  => !empty($fy['id']) ? $fy['id'] : null,
            'voucher_no'         => $voucher_no,
            'voucher_type'       => $voucher_type,
            'voucher_date'       => $data['voucher_date'],
            'reference_no'       => isset($data['reference_no']) ? trim($data['reference_no']) : '',
            'payment_mode'       => isset($data['payment_mode']) ? trim($data['payment_mode']) : '',
            'narration'          => isset($data['narration']) ? trim($data['narration']) : '',
            'source_type'        => isset($data['source_type']) ? $data['source_type'] : null,
            'source_id'          => isset($data['source_id']) ? $data['source_id'] : null,
            'source_sub_id'      => isset($data['source_sub_id']) ? $data['source_sub_id'] : null,
            'created_by'         => isset($data['created_by']) ? $data['created_by'] : null,
            'is_auto'            => !empty($data['is_auto']) ? 1 : 0,
            'status'             => 'posted',
            'created_at'         => date('Y-m-d H:i:s'),
        );

        $this->db->trans_start();
        $this->db->insert('account_vouchers', $voucher);
        $voucher_id = $this->db->insert_id();
        foreach ($prepared['lines'] as $line) {
            $line['voucher_id'] = $voucher_id;
            $line['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('account_voucher_lines', $line);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            return array('status' => false, 'message' => 'Voucher could not be saved.');
        }

        return array('status' => true, 'voucher_id' => $voucher_id, 'voucher_no' => $voucher_no);
    }

    private function prepareLines($lines)
    {
        $prepared = array('lines' => array(), 'debit' => 0, 'credit' => 0);
        $ledger_ids = isset($lines['ledger_id']) ? $lines['ledger_id'] : array();
        $dr_crs     = isset($lines['dr_cr']) ? $lines['dr_cr'] : array();
        $amounts    = isset($lines['amount']) ? $lines['amount'] : array();
        $narrations = isset($lines['narration']) ? $lines['narration'] : array();

        foreach ($ledger_ids as $key => $ledger_id) {
            $amount = isset($amounts[$key]) ? (float) $amounts[$key] : 0;
            $dr_cr  = isset($dr_crs[$key]) && $dr_crs[$key] == 'cr' ? 'cr' : 'dr';
            if (empty($ledger_id) || $amount <= 0) {
                continue;
            }

            $line = array(
                'ledger_id' => (int) $ledger_id,
                'dr_cr'     => $dr_cr,
                'amount'    => $amount,
                'narration' => isset($narrations[$key]) ? trim($narrations[$key]) : '',
            );
            $prepared['lines'][] = $line;
            if ($dr_cr == 'dr') {
                $prepared['debit'] += $amount;
            } else {
                $prepared['credit'] += $amount;
            }
        }

        return $prepared;
    }

    public function getNextVoucherNo($voucher_type)
    {
        $prefixes = array(
            'receipt'     => 'RV',
            'payment'     => 'PV',
            'journal'     => 'JV',
            'contra'      => 'CV',
            'debit_note'  => 'DN',
            'credit_note' => 'CN',
            'purchase'    => 'PB',
        );
        $prefix = isset($prefixes[$voucher_type]) ? $prefixes[$voucher_type] : 'AV';
        $like = $prefix . '-' . date('Ym') . '-';

        $row = $this->db->select('voucher_no')
            ->from('account_vouchers')
            ->where('session_id', $this->current_session)
            ->like('voucher_no', $like, 'after')
            ->order_by('id', 'desc')
            ->limit(1)
            ->get()
            ->row_array();

        $next = 1;
        if (!empty($row['voucher_no'])) {
            $parts = explode('-', $row['voucher_no']);
            $next = ((int) end($parts)) + 1;
        }

        return $like . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function getVouchers($filters = array())
    {
        if (!$this->isInstalled()) {
            return array();
        }

        $this->db->select('account_vouchers.*, SUM(CASE WHEN account_voucher_lines.dr_cr = "dr" THEN account_voucher_lines.amount ELSE 0 END) as debit, SUM(CASE WHEN account_voucher_lines.dr_cr = "cr" THEN account_voucher_lines.amount ELSE 0 END) as credit');
        $this->db->from('account_vouchers');
        $this->db->join('account_voucher_lines', 'account_voucher_lines.voucher_id = account_vouchers.id', 'left');
        $this->db->where('account_vouchers.session_id', $this->current_session);
        if (!empty($filters['date_from'])) {
            $this->db->where('account_vouchers.voucher_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('account_vouchers.voucher_date <=', $filters['date_to']);
        }
        if (!empty($filters['voucher_type'])) {
            $this->db->where('account_vouchers.voucher_type', $filters['voucher_type']);
        }
        $this->db->group_by('account_vouchers.id');
        $this->db->order_by('account_vouchers.voucher_date', 'desc');
        $this->db->order_by('account_vouchers.id', 'desc');

        return $this->db->get()->result_array();
    }

    public function getVoucherDetail($voucher_id)
    {
        if (!$this->isInstalled()) {
            return array();
        }

        $voucher = $this->db->where('id', (int) $voucher_id)
            ->where('session_id', $this->current_session)
            ->get('account_vouchers')
            ->row_array();
        if (empty($voucher)) {
            return array();
        }

        $lines = $this->db->select('account_voucher_lines.*, account_ledgers.name as ledger_name, account_ledgers.ledger_type, account_groups.name as group_name, account_groups.nature')
            ->from('account_voucher_lines')
            ->join('account_ledgers', 'account_ledgers.id = account_voucher_lines.ledger_id')
            ->join('account_groups', 'account_groups.id = account_ledgers.account_group_id')
            ->where('account_voucher_lines.voucher_id', (int) $voucher_id)
            ->order_by('account_voucher_lines.dr_cr', 'asc')
            ->order_by('account_voucher_lines.id', 'asc')
            ->get()
            ->result_array();

        $voucher['lines'] = $lines;
        $voucher['debit_total'] = 0;
        $voucher['credit_total'] = 0;
        $voucher['created_by_name'] = $this->getStaffDisplayName($voucher['created_by']);
        foreach ($lines as $line) {
            if ($line['dr_cr'] == 'dr') {
                $voucher['debit_total'] += (float) $line['amount'];
            } else {
                $voucher['credit_total'] += (float) $line['amount'];
            }
        }

        return $voucher;
    }

    public function getDayBook($filters = array())
    {
        if (!$this->isInstalled()) {
            return array();
        }

        $this->db->select('account_vouchers.voucher_date, account_vouchers.voucher_no, account_vouchers.voucher_type, account_vouchers.reference_no, account_vouchers.narration, account_ledgers.name as ledger_name, account_ledgers.ledger_type, account_voucher_lines.dr_cr, account_voucher_lines.amount');
        $this->db->from('account_voucher_lines');
        $this->db->join('account_vouchers', 'account_vouchers.id = account_voucher_lines.voucher_id');
        $this->db->join('account_ledgers', 'account_ledgers.id = account_voucher_lines.ledger_id');
        $this->db->where('account_vouchers.session_id', $this->current_session);
        if (!empty($filters['date_from'])) {
            $this->db->where('account_vouchers.voucher_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('account_vouchers.voucher_date <=', $filters['date_to']);
        }
        if (!empty($filters['book']) && $filters['book'] == 'cash') {
            $this->db->where('account_ledgers.ledger_type', 'cash');
        } elseif (!empty($filters['book']) && $filters['book'] == 'bank') {
            $this->db->where('account_ledgers.ledger_type', 'bank');
        }
        $this->db->order_by('account_vouchers.voucher_date', 'asc');
        $this->db->order_by('account_vouchers.id', 'asc');

        return $this->db->get()->result_array();
    }

    public function getLedgerStatement($ledger_id, $filters = array())
    {
        if (!$this->isInstalled() || empty($ledger_id)) {
            return array('opening' => 0, 'rows' => array(), 'closing' => 0);
        }

        $date_from = !empty($filters['date_from']) ? $filters['date_from'] : date('Y-m-01');
        $date_to   = !empty($filters['date_to']) ? $filters['date_to'] : date('Y-m-d');
        $opening   = $this->getLedgerOpeningBalance($ledger_id, $date_from);

        $this->db->select('account_vouchers.voucher_date, account_vouchers.voucher_no, account_vouchers.voucher_type, account_vouchers.narration, account_voucher_lines.dr_cr, account_voucher_lines.amount, account_voucher_lines.narration as line_narration');
        $this->db->from('account_voucher_lines');
        $this->db->join('account_vouchers', 'account_vouchers.id = account_voucher_lines.voucher_id');
        $this->db->where('account_voucher_lines.ledger_id', (int) $ledger_id);
        $this->db->where('account_vouchers.session_id', $this->current_session);
        $this->db->where('account_vouchers.voucher_date >=', $date_from);
        $this->db->where('account_vouchers.voucher_date <=', $date_to);
        $this->db->order_by('account_vouchers.voucher_date', 'asc');
        $this->db->order_by('account_vouchers.id', 'asc');
        $rows = $this->db->get()->result_array();

        $running = $opening;
        foreach ($rows as $key => $row) {
            $running += $row['dr_cr'] == 'dr' ? (float) $row['amount'] : -1 * (float) $row['amount'];
            $rows[$key]['running_balance'] = $running;
        }

        return array('opening' => $opening, 'rows' => $rows, 'closing' => $running);
    }

    private function getLedgerOpeningBalance($ledger_id, $date_from)
    {
        $ledger = $this->db->where('id', (int) $ledger_id)->get('account_ledgers')->row_array();
        $opening = 0;
        if (!empty($ledger)) {
            $opening = (float) $ledger['opening_balance'];
            if ($ledger['opening_balance_type'] == 'cr') {
                $opening = -1 * $opening;
            }
        }

        $this->db->select('SUM(CASE WHEN account_voucher_lines.dr_cr = "dr" THEN account_voucher_lines.amount ELSE -account_voucher_lines.amount END) as balance');
        $this->db->from('account_voucher_lines');
        $this->db->join('account_vouchers', 'account_vouchers.id = account_voucher_lines.voucher_id');
        $this->db->where('account_voucher_lines.ledger_id', (int) $ledger_id);
        $this->db->where('account_vouchers.session_id', $this->current_session);
        $this->db->where('account_vouchers.voucher_date <', $date_from);
        $row = $this->db->get()->row_array();

        return $opening + (!empty($row['balance']) ? (float) $row['balance'] : 0);
    }

    public function getTrialBalance($date_to)
    {
        $ledgers = $this->getLedgers();
        $rows = array();
        foreach ($ledgers as $ledger) {
            $balance = $this->getLedgerOpeningBalance($ledger['id'], date('Y-m-d', strtotime($date_to . ' +1 day')));
            $rows[] = array(
                'ledger_name' => $ledger['name'],
                'group_name'  => $ledger['group_name'],
                'nature'      => $ledger['nature'],
                'debit'       => $balance >= 0 ? $balance : 0,
                'credit'      => $balance < 0 ? abs($balance) : 0,
            );
        }

        return $rows;
    }

    public function getProfitLoss($date_from, $date_to)
    {
        $rows = array('income' => array(), 'expense' => array(), 'gross_income' => 0, 'gross_expense' => 0, 'net' => 0);
        $this->db->select('account_ledgers.name as ledger_name, account_groups.name as group_name, account_groups.nature, SUM(CASE WHEN account_voucher_lines.dr_cr = "dr" THEN account_voucher_lines.amount ELSE 0 END) as debit, SUM(CASE WHEN account_voucher_lines.dr_cr = "cr" THEN account_voucher_lines.amount ELSE 0 END) as credit');
        $this->db->from('account_voucher_lines');
        $this->db->join('account_vouchers', 'account_vouchers.id = account_voucher_lines.voucher_id');
        $this->db->join('account_ledgers', 'account_ledgers.id = account_voucher_lines.ledger_id');
        $this->db->join('account_groups', 'account_groups.id = account_ledgers.account_group_id');
        $this->db->where('account_vouchers.session_id', $this->current_session);
        $this->db->where_in('account_groups.nature', array('income', 'expense'));
        $this->db->where('account_vouchers.voucher_date >=', $date_from);
        $this->db->where('account_vouchers.voucher_date <=', $date_to);
        $this->db->group_by('account_ledgers.id');
        $query_rows = $this->db->get()->result_array();

        foreach ($query_rows as $row) {
            $balance = $row['nature'] == 'income'
                ? (float) $row['credit'] - (float) $row['debit']
                : (float) $row['debit'] - (float) $row['credit'];
            if (abs($balance) < 0.01) {
                continue;
            }

            $entry = array(
                'ledger_name' => $row['ledger_name'],
                'group_name'  => $row['group_name'],
                'amount'      => $balance,
            );
            if ($row['nature'] == 'income') {
                $rows['income'][] = $entry;
                $rows['gross_income'] += $balance;
            } else {
                $rows['expense'][] = $entry;
                $rows['gross_expense'] += $balance;
            }
        }
        $rows['net'] = $rows['gross_income'] - $rows['gross_expense'];

        return $rows;
    }

    public function getBalanceSheet($date_to)
    {
        $trial = $this->getTrialBalance($date_to);
        $profit_loss = $this->getProfitLoss(date('Y-m-01'), $date_to);
        $rows = array('assets' => array(), 'liabilities' => array(), 'asset_total' => 0, 'liability_total' => 0, 'net_profit' => $profit_loss['net']);

        foreach ($trial as $row) {
            if (!in_array($row['nature'], array('asset', 'liability'), true)) {
                continue;
            }

            $balance = (float) $row['debit'] - (float) $row['credit'];
            if ($row['nature'] == 'liability') {
                $balance = (float) $row['credit'] - (float) $row['debit'];
            }
            if (abs($balance) < 0.01) {
                continue;
            }

            $entry = array(
                'ledger_name' => $row['ledger_name'],
                'group_name'  => $row['group_name'],
                'amount'      => $balance,
            );
            if ($row['nature'] == 'asset') {
                $rows['assets'][] = $entry;
                $rows['asset_total'] += $balance;
            } else {
                $rows['liabilities'][] = $entry;
                $rows['liability_total'] += $balance;
            }
        }

        if ($profit_loss['net'] >= 0) {
            $rows['liabilities'][] = array('ledger_name' => 'Current Year Surplus', 'group_name' => 'Profit & Loss', 'amount' => $profit_loss['net']);
            $rows['liability_total'] += $profit_loss['net'];
        } else {
            $rows['assets'][] = array('ledger_name' => 'Current Year Deficit', 'group_name' => 'Profit & Loss', 'amount' => abs($profit_loss['net']));
            $rows['asset_total'] += abs($profit_loss['net']);
        }

        return $rows;
    }

    public function getReceiptPayment($filters = array())
    {
        $rows = $this->getDayBook($filters);
        $summary = array(
            'receipts' => array(),
            'payments' => array(),
            'receipt_total' => 0,
            'payment_total' => 0,
        );

        foreach ($rows as $row) {
            $amount = (float) $row['amount'];
            if ($row['dr_cr'] == 'dr' && in_array($row['voucher_type'], array('receipt', 'contra'), true)) {
                if (!isset($summary['receipts'][$row['ledger_name']])) {
                    $summary['receipts'][$row['ledger_name']] = 0;
                }
                $summary['receipts'][$row['ledger_name']] += $amount;
                $summary['receipt_total'] += $amount;
            }
            if ($row['dr_cr'] == 'cr' && in_array($row['voucher_type'], array('payment', 'contra'), true)) {
                if (!isset($summary['payments'][$row['ledger_name']])) {
                    $summary['payments'][$row['ledger_name']] = 0;
                }
                $summary['payments'][$row['ledger_name']] += $amount;
                $summary['payment_total'] += $amount;
            }
        }

        return $summary;
    }

    public function getBankReconciliation($ledger_id, $filters = array())
    {
        if (empty($ledger_id)) {
            return array();
        }

        $this->db->select('account_voucher_lines.id as line_id, account_vouchers.voucher_date, account_vouchers.voucher_no, account_vouchers.reference_no, account_vouchers.narration, account_voucher_lines.dr_cr, account_voucher_lines.amount, brs.bank_date, brs.cheque_no, brs.remarks, brs.is_cleared');
        $this->db->from('account_voucher_lines');
        $this->db->join('account_vouchers', 'account_vouchers.id = account_voucher_lines.voucher_id');
        $this->db->join('account_bank_reconciliations brs', 'brs.voucher_line_id = account_voucher_lines.id', 'left');
        $this->db->where('account_voucher_lines.ledger_id', (int) $ledger_id);
        $this->db->where('account_vouchers.session_id', $this->current_session);
        if (!empty($filters['date_from'])) {
            $this->db->where('account_vouchers.voucher_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('account_vouchers.voucher_date <=', $filters['date_to']);
        }
        $this->db->order_by('account_vouchers.voucher_date', 'asc');
        $this->db->order_by('account_vouchers.id', 'asc');

        return $this->db->get()->result_array();
    }

    public function reconcileBankLines($rows)
    {
        if (empty($rows['line_id'])) {
            return 0;
        }

        $updated = 0;
        foreach ($rows['line_id'] as $key => $line_id) {
            $line_id = (int) $line_id;
            if (empty($line_id)) {
                continue;
            }

            $is_cleared = !empty($rows['is_cleared'][$line_id]) ? 1 : 0;
            $ledger_id = isset($rows['ledger_id'][$key]) ? (int) $rows['ledger_id'][$key] : 0;
            $data = array(
                'ledger_id'        => $ledger_id,
                'voucher_line_id'  => $line_id,
                'bank_date'        => !empty($rows['bank_date'][$key]) ? $rows['bank_date'][$key] : null,
                'cheque_no'        => isset($rows['cheque_no'][$key]) ? trim($rows['cheque_no'][$key]) : '',
                'remarks'          => isset($rows['remarks'][$key]) ? trim($rows['remarks'][$key]) : '',
                'is_cleared'       => $is_cleared,
                'cleared_at'       => $is_cleared ? date('Y-m-d H:i:s') : null,
            );

            $existing = $this->db->where('voucher_line_id', $line_id)->get('account_bank_reconciliations')->row_array();
            if (!empty($existing)) {
                $this->db->where('id', $existing['id'])->update('account_bank_reconciliations', $data);
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('account_bank_reconciliations', $data);
            }
            $updated++;
        }

        return $updated;
    }

    public function getDashboard()
    {
        $today = date('Y-m-d');
        $month_from = date('Y-m-01');
        $month_to = date('Y-m-d');
        $day_rows = $this->getDayBook(array('date_from' => $today, 'date_to' => $today));
        $month_rows = $this->getDayBook(array('date_from' => $month_from, 'date_to' => $month_to));
        $trial = $this->getTrialBalance($today);

        $summary = array(
            'today_receipt' => 0,
            'today_payment' => 0,
            'month_receipt' => 0,
            'month_payment' => 0,
            'cash_balance'  => 0,
            'bank_balance'  => 0,
            'income'        => 0,
            'expense'       => 0,
        );

        foreach ($day_rows as $row) {
            if ($row['voucher_type'] == 'receipt' && $row['dr_cr'] == 'dr') {
                $summary['today_receipt'] += (float) $row['amount'];
            }
            if ($row['voucher_type'] == 'payment' && $row['dr_cr'] == 'cr') {
                $summary['today_payment'] += (float) $row['amount'];
            }
        }
        foreach ($month_rows as $row) {
            if ($row['voucher_type'] == 'receipt' && $row['dr_cr'] == 'dr') {
                $summary['month_receipt'] += (float) $row['amount'];
            }
            if ($row['voucher_type'] == 'payment' && $row['dr_cr'] == 'cr') {
                $summary['month_payment'] += (float) $row['amount'];
            }
        }
        foreach ($trial as $row) {
            $balance = (float) $row['debit'] - (float) $row['credit'];
            if ($row['nature'] == 'income') {
                $summary['income'] += (float) $row['credit'] - (float) $row['debit'];
            } elseif ($row['nature'] == 'expense') {
                $summary['expense'] += $balance;
            }
        }
        foreach ($this->getLedgers(array('ledger_type' => 'cash')) as $ledger) {
            $summary['cash_balance'] += $this->getLedgerOpeningBalance($ledger['id'], date('Y-m-d', strtotime($today . ' +1 day')));
        }
        foreach ($this->getLedgers(array('ledger_type' => 'bank')) as $ledger) {
            $summary['bank_balance'] += $this->getLedgerOpeningBalance($ledger['id'], date('Y-m-d', strtotime($today . ' +1 day')));
        }

        return $summary;
    }

    public function postFeeReceiptVoucher($invoice_id, $sub_invoice_id)
    {
        if (!$this->isInstalled()) {
            return false;
        }

        $existing = $this->db->where('source_type', 'student_fee')
            ->where('source_id', (string) $invoice_id)
            ->where('source_sub_id', (string) $sub_invoice_id)
            ->get('account_vouchers')
            ->row_array();
        if (!empty($existing)) {
            return $existing['id'];
        }

        $fee = $this->getFeeReceiptDetail($invoice_id, $sub_invoice_id);
        if (empty($fee) || empty($fee['detail'])) {
            return false;
        }

        $detail   = $fee['detail'];
        $amount   = isset($detail['amount']) ? (float) $detail['amount'] : 0;
        $discount = isset($detail['amount_discount']) ? (float) $detail['amount_discount'] : 0;
        $fine     = isset($detail['amount_fine']) ? (float) $detail['amount_fine'] : 0;
        $cash_received = $amount + $fine;
        $fee_income    = $amount + $discount;

        if ($cash_received <= 0 && $fee_income <= 0 && $discount <= 0 && $fine <= 0) {
            return false;
        }

        $cash_bank_id  = $this->resolveReceiptCashBankLedger($detail);
        $fee_income_id = $this->getDefaultLedgerId($this->isTransportFeeReceipt($fee) ? 'transport_fee_income' : 'tuition_fee_income');
        $fine_id       = $this->getDefaultLedgerId('fine_income');
        $discount_id   = $this->getDefaultLedgerId('fee_discount_allowed');

        if (empty($cash_bank_id) || empty($fee_income_id)) {
            return false;
        }

        $lines = array('ledger_id' => array(), 'dr_cr' => array(), 'amount' => array(), 'narration' => array());
        $student_name = trim($fee['firstname'] . ' ' . $fee['lastname']);
        $receipt_no = !empty($detail['receipt_number']) ? $detail['receipt_number'] : ($invoice_id . '/' . $sub_invoice_id);
        $line_note = 'Fee receipt ' . $receipt_no . ' - ' . $student_name;

        if ($cash_received > 0) {
            $lines['ledger_id'][] = $cash_bank_id;
            $lines['dr_cr'][]     = 'dr';
            $lines['amount'][]    = $cash_received;
            $lines['narration'][] = $line_note;
        }
        if ($discount > 0 && !empty($discount_id)) {
            $lines['ledger_id'][] = $discount_id;
            $lines['dr_cr'][]     = 'dr';
            $lines['amount'][]    = $discount;
            $lines['narration'][] = 'Fee discount allowed - ' . $student_name;
        }
        if ($fee_income > 0) {
            $lines['ledger_id'][] = $fee_income_id;
            $lines['dr_cr'][]     = 'cr';
            $lines['amount'][]    = $fee_income;
            $lines['narration'][] = $line_note;
        }
        if ($fine > 0 && !empty($fine_id)) {
            $lines['ledger_id'][] = $fine_id;
            $lines['dr_cr'][]     = 'cr';
            $lines['amount'][]    = $fine;
            $lines['narration'][] = 'Fine collected - ' . $student_name;
        }

        $result = $this->addVoucher(array(
            'voucher_type'  => 'receipt',
            'voucher_date'  => !empty($detail['date']) ? $detail['date'] : date('Y-m-d'),
            'reference_no'  => $receipt_no,
            'payment_mode'  => isset($detail['payment_mode']) ? $detail['payment_mode'] : '',
            'narration'     => 'Auto fee receipt voucher for ' . $student_name . ' (' . $fee['class'] . ' - ' . $fee['section'] . ')',
            'source_type'   => 'student_fee',
            'source_id'     => (string) $invoice_id,
            'source_sub_id' => (string) $sub_invoice_id,
            'created_by'    => isset($detail['received_by']) ? $detail['received_by'] : null,
            'is_auto'       => 1,
        ), $lines);

        return !empty($result['status']) ? $result['voucher_id'] : false;
    }

    public function postFeeReceiptVoucherBatch($receipt_number, $items)
    {
        if (!$this->isInstalled() || empty($receipt_number) || empty($items)) {
            return false;
        }

        $existing = $this->db->where('source_type', 'student_fee_receipt')
            ->where('source_id', (string) $receipt_number)
            ->where('source_sub_id', 'receipt')
            ->get('account_vouchers')
            ->row_array();
        if (!empty($existing)) {
            return $existing['id'];
        }

        $cash_debits    = array();
        $fee_credits    = array();
        $discount_total = 0;
        $fine_total     = 0;
        $voucher_date   = date('Y-m-d');
        $student_names  = array();
        $payment_mode   = '';
        $created_by     = null;

        foreach ($items as $item) {
            $fee = $this->getFeeReceiptDetail($item['invoice_id'], $item['sub_invoice_id']);
            if (empty($fee) || empty($fee['detail'])) {
                continue;
            }

            $detail        = $fee['detail'];
            $amount        = isset($detail['amount']) ? (float) $detail['amount'] : 0;
            $discount      = isset($detail['amount_discount']) ? (float) $detail['amount_discount'] : 0;
            $fine          = isset($detail['amount_fine']) ? (float) $detail['amount_fine'] : 0;
            $cash_received = $amount + $fine;
            $fee_income    = $amount + $discount;
            $mode          = isset($detail['payment_mode']) ? $detail['payment_mode'] : '';
            $cash_bank_id  = $this->resolveReceiptCashBankLedger($detail);
            $fee_income_id = $this->getDefaultLedgerId($this->isTransportFeeReceipt($fee) ? 'transport_fee_income' : 'tuition_fee_income');

            if ($cash_received > 0 && !empty($cash_bank_id)) {
                if (!isset($cash_debits[$cash_bank_id])) {
                    $cash_debits[$cash_bank_id] = 0;
                }
                $cash_debits[$cash_bank_id] += $cash_received;
            }
            if ($fee_income > 0 && !empty($fee_income_id)) {
                if (!isset($fee_credits[$fee_income_id])) {
                    $fee_credits[$fee_income_id] = 0;
                }
                $fee_credits[$fee_income_id] += $fee_income;
            }

            $discount_total += $discount;
            $fine_total     += $fine;
            if (!empty($detail['date'])) {
                $voucher_date = $detail['date'];
            }
            if (empty($payment_mode) && !empty($mode)) {
                $payment_mode = $mode;
            }
            if (empty($created_by) && !empty($detail['received_by'])) {
                $created_by = $detail['received_by'];
            }
            $student_names[] = trim($fee['firstname'] . ' ' . $fee['lastname']);
        }

        $discount_id = $this->getDefaultLedgerId('fee_discount_allowed');
        $fine_id     = $this->getDefaultLedgerId('fine_income');
        $lines       = array('ledger_id' => array(), 'dr_cr' => array(), 'amount' => array(), 'narration' => array());
        $unique_names = array_unique(array_filter($student_names));
        $student_label = implode(', ', array_slice($unique_names, 0, 3));
        if (count($unique_names) > 3) {
            $student_label .= ' and others';
        }
        $line_note = 'Fee receipt ' . $receipt_number . (!empty($student_label) ? ' - ' . $student_label : '');

        foreach ($cash_debits as $ledger_id => $amount) {
            $lines['ledger_id'][] = $ledger_id;
            $lines['dr_cr'][]     = 'dr';
            $lines['amount'][]    = $amount;
            $lines['narration'][] = $line_note;
        }
        if ($discount_total > 0 && !empty($discount_id)) {
            $lines['ledger_id'][] = $discount_id;
            $lines['dr_cr'][]     = 'dr';
            $lines['amount'][]    = $discount_total;
            $lines['narration'][] = 'Fee discount allowed - receipt ' . $receipt_number;
        }
        foreach ($fee_credits as $ledger_id => $amount) {
            $lines['ledger_id'][] = $ledger_id;
            $lines['dr_cr'][]     = 'cr';
            $lines['amount'][]    = $amount;
            $lines['narration'][] = $line_note;
        }
        if ($fine_total > 0 && !empty($fine_id)) {
            $lines['ledger_id'][] = $fine_id;
            $lines['dr_cr'][]     = 'cr';
            $lines['amount'][]    = $fine_total;
            $lines['narration'][] = 'Fine collected - receipt ' . $receipt_number;
        }

        $result = $this->addVoucher(array(
            'voucher_type'  => 'receipt',
            'voucher_date'  => $voucher_date,
            'reference_no'  => $receipt_number,
            'payment_mode'  => $payment_mode,
            'narration'     => 'Auto fee receipt voucher for receipt ' . $receipt_number,
            'source_type'   => 'student_fee_receipt',
            'source_id'     => (string) $receipt_number,
            'source_sub_id' => 'receipt',
            'created_by'    => $created_by,
            'is_auto'       => 1,
        ), $lines);

        return !empty($result['status']) ? $result['voucher_id'] : false;
    }

    public function syncExistingFeeVouchers($limit = 500)
    {
        if (!$this->isInstalled()) {
            return array('processed' => 0, 'created' => 0, 'skipped' => 0);
        }

        $limit = (int) $limit;
        if ($limit <= 0 || $limit > 5000) {
            $limit = 500;
        }

        $rows = $this->db->select('id, amount_detail')
            ->from('student_fees_deposite')
            ->where('is_active', 'yes')
            ->order_by('id', 'asc')
            ->limit($limit)
            ->get()
            ->result_array();

        $result = array('processed' => 0, 'created' => 0, 'skipped' => 0);
        foreach ($rows as $row) {
            $details = json_decode($row['amount_detail'], true);
            if (!is_array($details)) {
                $result['skipped']++;
                continue;
            }
            foreach ($details as $sub_invoice_id => $detail) {
                $result['processed']++;
                $voucher_id = $this->postFeeReceiptVoucher($row['id'], $sub_invoice_id);
                if ($voucher_id) {
                    $result['created']++;
                } else {
                    $result['skipped']++;
                }
            }
        }

        return $result;
    }

    public function postSalaryPaymentVoucher($payslip_id)
    {
        if (!$this->isInstalled() || !$this->db->table_exists('staff_payslip')) {
            return false;
        }

        $existing = $this->db->where('source_type', 'staff_salary')
            ->where('source_id', (string) $payslip_id)
            ->where('source_sub_id', 'payment')
            ->get('account_vouchers')
            ->row_array();
        if (!empty($existing)) {
            return $existing['id'];
        }

        $this->db->select('staff_payslip.*, staff.name, staff.surname, staff.employee_id');
        $this->db->from('staff_payslip');
        $this->db->join('staff', 'staff.id = staff_payslip.staff_id', 'left');
        $this->db->where('staff_payslip.id', (int) $payslip_id);
        $this->db->where('staff_payslip.status', 'paid');
        $payslip = $this->db->get()->row_array();
        if (empty($payslip)) {
            return false;
        }

        $amount = isset($payslip['net_salary']) ? (float) $payslip['net_salary'] : 0;
        if ($amount <= 0) {
            return false;
        }

        $pay_ledger_id = $this->resolvePaymentCashBankLedger(
            isset($payslip['payment_mode']) ? $payslip['payment_mode'] : '',
            isset($payslip['account_bank_ledger_id']) ? $payslip['account_bank_ledger_id'] : 0
        );
        $salary_expense_id = $this->getDefaultLedgerId('salary_expense');
        if (empty($pay_ledger_id) || empty($salary_expense_id)) {
            return false;
        }

        $staff_name = trim($payslip['name'] . ' ' . $payslip['surname']);
        if ($staff_name == '') {
            $staff_name = 'Staff';
        }
        $period = trim($payslip['month'] . ' ' . $payslip['year']);
        $reference = 'SAL-' . $payslip_id;
        $line_note = 'Salary payment ' . $period . ' - ' . $staff_name;

        $result = $this->addVoucher(array(
            'voucher_type'  => 'payment',
            'voucher_date'  => !empty($payslip['payment_date']) ? $payslip['payment_date'] : date('Y-m-d'),
            'reference_no'  => $reference,
            'payment_mode'  => isset($payslip['payment_mode']) ? $payslip['payment_mode'] : '',
            'narration'     => !empty($payslip['remark']) ? $payslip['remark'] : $line_note,
            'source_type'   => 'staff_salary',
            'source_id'     => (string) $payslip_id,
            'source_sub_id' => 'payment',
            'created_by'    => null,
            'is_auto'       => 1,
        ), array(
            'ledger_id' => array($salary_expense_id, $pay_ledger_id),
            'dr_cr'     => array('dr', 'cr'),
            'amount'    => array($amount, $amount),
            'narration' => array($line_note, $line_note),
        ));

        return !empty($result['status']) ? $result['voucher_id'] : false;
    }

    public function deleteSalaryPaymentVoucher($payslip_id)
    {
        if (!$this->isInstalled()) {
            return false;
        }

        $voucher = $this->db->select('id')
            ->from('account_vouchers')
            ->where('source_type', 'staff_salary')
            ->where('source_id', (string) $payslip_id)
            ->where('source_sub_id', 'payment')
            ->get()
            ->row_array();
        if (empty($voucher['id'])) {
            return false;
        }

        $this->db->trans_start();
        $this->db->where('voucher_id', (int) $voucher['id'])->delete('account_voucher_lines');
        $this->db->where('id', (int) $voucher['id'])->delete('account_vouchers');
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    private function getFeeReceiptDetail($invoice_id, $sub_invoice_id)
    {
        $this->db->select('student_fees_deposite.id, student_fees_deposite.amount_detail, students.firstname, students.lastname, students.admission_no, classes.class, sections.section, fee_groups.name as fee_group_name, feetype.type as fee_type, feetype.code as fee_code');
        $this->db->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id = student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_fees_deposite.id', (int) $invoice_id);
        $row = $this->db->get()->row_array();
        if (empty($row) || empty($row['amount_detail'])) {
            return array();
        }

        $details = json_decode($row['amount_detail'], true);
        if (!is_array($details) || !isset($details[$sub_invoice_id])) {
            return array();
        }

        $row['detail'] = $details[$sub_invoice_id];
        return $row;
    }

    private function getDefaultLedgerId($default_key)
    {
        $row = $this->db->select('id')
            ->from('account_ledgers')
            ->where('default_key', $default_key)
            ->where('status', 'active')
            ->get()
            ->row_array();

        return !empty($row['id']) ? (int) $row['id'] : 0;
    }

    private function resolveReceiptCashBankLedger($detail)
    {
        $payment_mode = isset($detail['payment_mode']) ? $detail['payment_mode'] : '';
        $selected_bank_id = isset($detail['account_bank_ledger_id']) ? (int) $detail['account_bank_ledger_id'] : 0;

        return $this->resolvePaymentCashBankLedger($payment_mode, $selected_bank_id);
    }

    private function resolvePaymentCashBankLedger($payment_mode, $selected_bank_id = 0)
    {
        if ($this->isCashMode($payment_mode)) {
            return $this->getDefaultLedgerId('cash');
        }

        $selected_bank_id = (int) $selected_bank_id;
        if ($selected_bank_id > 0 && $this->isActiveLedgerType($selected_bank_id, 'bank')) {
            return $selected_bank_id;
        }

        return $this->getDefaultLedgerId('bank');
    }

    private function isActiveLedgerType($ledger_id, $ledger_type)
    {
        if (empty($ledger_id) || !$this->db->table_exists('account_ledgers')) {
            return false;
        }

        $row = $this->db->select('id')
            ->from('account_ledgers')
            ->where('id', (int) $ledger_id)
            ->where('ledger_type', $ledger_type)
            ->where('status', 'active')
            ->where_in('session_id', array(0, (int) $this->current_session))
            ->limit(1)
            ->get()
            ->row_array();

        return !empty($row);
    }

    private function getGroupIdByName($name)
    {
        $row = $this->db->select('id')
            ->from('account_groups')
            ->where('name', $name)
            ->where_in('session_id', array(0, (int) $this->current_session))
            ->order_by('session_id', 'desc')
            ->limit(1)
            ->get()
            ->row_array();

        return !empty($row['id']) ? (int) $row['id'] : 0;
    }

    public function getStaffDisplayName($staff_id)
    {
        if (empty($staff_id) || !$this->db->table_exists('staff')) {
            return '';
        }

        $row = $this->db->select('name, surname, employee_id')
            ->from('staff')
            ->where('id', (int) $staff_id)
            ->get()
            ->row_array();
        if (empty($row)) {
            return '';
        }

        $name = trim($row['name'] . ' ' . $row['surname']);
        return $name . (!empty($row['employee_id']) ? ' (' . $row['employee_id'] . ')' : '');
    }

    private function isCashMode($payment_mode)
    {
        return strtolower(trim((string) $payment_mode)) == 'cash';
    }

    private function isTransportFeeReceipt($fee)
    {
        $value = strtolower(trim($fee['fee_group_name'] . ' ' . $fee['fee_type'] . ' ' . $fee['fee_code']));
        return strpos($value, 'transport') !== false;
    }
}
