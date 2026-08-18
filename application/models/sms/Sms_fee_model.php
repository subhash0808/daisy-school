<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sms_fee_model extends CI_Model
{
    public function invoices()
    {
        return $this->db
            ->select('i.*, s.admission_no, s.first_name, s.last_name')
            ->from('sms_fee_invoices i')
            ->join('sms_students s', 's.id = i.student_id')
            ->order_by('i.id', 'DESC')
            ->get()
            ->result_array();
    }

    public function invoice($invoice_id)
    {
        $inv = $this->db
            ->select('i.*, s.admission_no, s.first_name, s.last_name')
            ->from('sms_fee_invoices i')
            ->join('sms_students s', 's.id = i.student_id')
            ->where('i.id', $invoice_id)
            ->limit(1)
            ->get()
            ->row_array();

        if (!$inv) {
            return null;
        }

        $inv['items'] = $this->db
            ->select('it.*, h.name AS fee_head_name')
            ->from('sms_fee_invoice_items it')
            ->join('sms_fee_heads h', 'h.id = it.fee_head_id')
            ->where('it.invoice_id', $invoice_id)
            ->order_by('it.id', 'ASC')
            ->get()
            ->result_array();

        $inv['payments'] = $this->db
            ->select('p.*')
            ->from('sms_fee_payments p')
            ->where('p.invoice_id', $invoice_id)
            ->order_by('p.id', 'DESC')
            ->get()
            ->result_array();

        $inv['total_amount'] = (float) $this->db
            ->select('IFNULL(SUM(amount),0) AS t', false)
            ->from('sms_fee_invoice_items')
            ->where('invoice_id', $invoice_id)
            ->get()
            ->row()
            ->t;

        $inv['paid_amount'] = (float) $this->db
            ->select('IFNULL(SUM(amount),0) AS t', false)
            ->from('sms_fee_payments')
            ->where('invoice_id', $invoice_id)
            ->get()
            ->row()
            ->t;

        $inv['balance_amount'] = max(0, $inv['total_amount'] - $inv['paid_amount']);

        return $inv;
    }

    public function fee_heads()
    {
        return $this->db->from('sms_fee_heads')->where('is_active', 1)->order_by('name', 'ASC')->get()->result_array();
    }

    public function create_invoice($invoice, $items)
    {
        $this->db->trans_start();

        $this->db->insert('sms_fee_invoices', $invoice);
        $invoice_id = (int) $this->db->insert_id();

        foreach ($items as $it) {
            $this->db->insert('sms_fee_invoice_items', [
                'invoice_id' => $invoice_id,
                'fee_head_id' => (int) $it['fee_head_id'],
                'amount' => (float) $it['amount'],
            ]);
        }

        $this->db->trans_complete();
        return $invoice_id;
    }

    public function add_payment($invoice_id, $payment)
    {
        $this->db->trans_start();

        $payment['invoice_id'] = $invoice_id;
        $this->db->insert('sms_fee_payments', $payment);

        $inv = $this->invoice($invoice_id);
        if ($inv) {
            $status = 'Unpaid';
            if ($inv['paid_amount'] >= $inv['total_amount']) {
                $status = 'Paid';
            } elseif ($inv['paid_amount'] > 0) {
                $status = 'PartiallyPaid';
            }
            $this->db->where('id', $invoice_id)->update('sms_fee_invoices', ['status' => $status]);
        }

        $this->db->trans_complete();
    }
}

