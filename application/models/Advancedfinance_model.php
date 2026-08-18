<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedfinance_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->model('studentfeemaster_model');
    }

    public function getDashboard($filters = array())
    {
        $filters = $this->normalizeFilters($filters);

        $fee_collection = $this->getFeeCollectionSummary($filters['date_from'], $filters['date_to'], $filters);
        $today_fee      = $this->getFeeCollectionSummary(date('Y-m-d'), date('Y-m-d'), $filters);
        $income         = $this->getIncomeSummary($filters['date_from'], $filters['date_to']);
        $expense        = $this->getExpenseSummary($filters['date_from'], $filters['date_to']);
        $salary         = $this->getSalarySummary($filters['date_from'], $filters['date_to']);
        $due            = $this->studentfeemaster_model->getSmartFeeTransportDue(array(
            'class_id'    => $filters['class_id'],
            'section_id'  => $filters['section_id'],
            'status'      => 'all',
            'search_text' => '',
        ));

        $summary = $this->buildSummary($filters, $fee_collection, $today_fee, $income, $expense, $salary, $due);
        $trend   = $this->getMonthlyTrend($filters);

        $transactions = array_merge(
            $fee_collection['transactions'],
            $income['transactions'],
            $expense['transactions'],
            $salary['transactions']
        );
        usort($transactions, array($this, 'sortTransactions'));

        return array(
            'filters'         => $filters,
            'summary'         => $summary,
            'fee_collection'  => $fee_collection,
            'income'          => $income,
            'expense'         => $expense,
            'salary'          => $salary,
            'due'             => isset($due['summary']) ? $due['summary'] : array(),
            'monthly_trend'   => $trend,
            'transactions'    => array_slice($transactions, 0, 20),
            'ai_insights'     => $this->buildInsights($summary, $fee_collection, $income, $expense, $salary, $trend),
        );
    }

    private function normalizeFilters($filters)
    {
        $date_from = !empty($filters['date_from']) ? $filters['date_from'] : date('Y-m-01');
        $date_to   = !empty($filters['date_to']) ? $filters['date_to'] : date('Y-m-d');

        if (!$this->isValidDate($date_from)) {
            $date_from = date('Y-m-01');
        }
        if (!$this->isValidDate($date_to)) {
            $date_to = date('Y-m-d');
        }
        if (strtotime($date_from) > strtotime($date_to)) {
            $swap      = $date_from;
            $date_from = $date_to;
            $date_to   = $swap;
        }

        return array(
            'date_from'  => $date_from,
            'date_to'    => $date_to,
            'class_id'   => isset($filters['class_id']) ? $filters['class_id'] : '',
            'section_id' => isset($filters['section_id']) ? $filters['section_id'] : '',
        );
    }

    private function isValidDate($date)
    {
        $parts = explode('-', (string) $date);
        return count($parts) == 3 && checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
    }

    private function emptyMoneySummary()
    {
        return array(
            'total'        => 0,
            'amount'       => 0,
            'fine'         => 0,
            'discount'     => 0,
            'count'        => 0,
            'cash'         => 0,
            'bank'         => 0,
            'online'       => 0,
            'cheque'       => 0,
            'other'        => 0,
            'transport'    => 0,
            'regular_fee'  => 0,
            'modes'        => array(),
            'heads'        => array(),
            'transactions' => array(),
        );
    }

    private function getFeeCollectionSummary($date_from, $date_to, $filters)
    {
        $summary = $this->emptyMoneySummary();

        if (!$this->db->table_exists('student_fees_deposite')) {
            return $summary;
        }

        $this->db->select('student_fees_deposite.id, student_fees_deposite.amount_detail, fee_groups.name as fee_group_name, feetype.type as fee_type, feetype.code as fee_code, students.admission_no, students.firstname, students.lastname, classes.class, sections.section');
        $this->db->from('student_fees_deposite');
        $this->db->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id = student_fees_master.student_session_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('student_fees_deposite.amount_detail IS NOT NULL', null, false);
        $this->db->where('student_fees_deposite.amount_detail !=', '');
        $this->db->where('student_fees_deposite.amount_detail !=', '0');

        if (!empty($filters['class_id'])) {
            $this->db->where('student_session.class_id', $filters['class_id']);
        }
        if (!empty($filters['section_id'])) {
            $this->db->where('student_session.section_id', $filters['section_id']);
        }

        $rows = $this->db->get()->result_array();
        foreach ($rows as $row) {
            $details = json_decode($row['amount_detail']);
            if (!is_object($details) && !is_array($details)) {
                continue;
            }

            foreach ($details as $detail) {
                if (empty($detail->date) || $detail->date < $date_from || $detail->date > $date_to) {
                    continue;
                }

                $amount       = isset($detail->amount) ? (float) $detail->amount : 0;
                $fine         = isset($detail->amount_fine) ? (float) $detail->amount_fine : 0;
                $discount     = isset($detail->amount_discount) ? (float) $detail->amount_discount : 0;
                $paid_total   = $amount + $fine;
                $payment_mode = isset($detail->payment_mode) ? $detail->payment_mode : 'Other';
                $mode_key     = $this->normalizePaymentMode($payment_mode);
                $is_transport = $this->isTransportFee($row['fee_group_name'], $row['fee_type'], $row['fee_code']);
                $head         = $is_transport ? 'Transport Fees' : trim($row['fee_group_name'] . ' - ' . $row['fee_type']);
                $student_name = trim($row['firstname'] . ' ' . $row['lastname']);

                $summary['total']    += $paid_total;
                $summary['amount']   += $amount;
                $summary['fine']     += $fine;
                $summary['discount'] += $discount;
                $summary['count']++;
                $summary[$mode_key] += $paid_total;
                if (!isset($summary['modes'][$mode_key])) {
                    $summary['modes'][$mode_key] = 0;
                }
                if (!isset($summary['heads'][$head])) {
                    $summary['heads'][$head] = 0;
                }
                $summary['modes'][$mode_key] += $paid_total;
                $summary['heads'][$head]     += $paid_total;

                if ($is_transport) {
                    $summary['transport'] += $paid_total;
                } else {
                    $summary['regular_fee'] += $paid_total;
                }

                $summary['transactions'][] = array(
                    'date'          => $detail->date,
                    'type'          => 'Fee Collection',
                    'source'        => $is_transport ? 'Transport' : 'Student Fee',
                    'name'          => $student_name,
                    'class_section' => $row['class'] . ' - ' . $row['section'],
                    'head'          => $head,
                    'mode'          => $payment_mode,
                    'receipt'       => isset($detail->receipt_number) ? $detail->receipt_number : '',
                    'amount'        => $paid_total,
                    'direction'     => 'in',
                );
            }
        }

        arsort($summary['heads']);
        arsort($summary['modes']);

        return $summary;
    }

    private function isTransportFee($group, $type, $code)
    {
        $values = strtolower(trim($group . ' ' . $type . ' ' . $code));
        return strpos($values, 'transport') !== false;
    }

    private function normalizePaymentMode($payment_mode)
    {
        $mode = strtolower(trim((string) $payment_mode));
        if ($mode == 'cash') {
            return 'cash';
        }
        if (strpos($mode, 'cheque') !== false || strpos($mode, 'check') !== false || $mode == 'dd') {
            return 'cheque';
        }
        if (strpos($mode, 'online') !== false || strpos($mode, 'upi') !== false || strpos($mode, 'card') !== false || strpos($mode, 'net') !== false) {
            return 'online';
        }
        if (strpos($mode, 'bank') !== false || strpos($mode, 'transfer') !== false) {
            return 'bank';
        }

        return 'other';
    }

    private function getIncomeSummary($date_from, $date_to)
    {
        $summary = $this->emptyMoneySummary();
        if (!$this->db->table_exists('income')) {
            return $summary;
        }

        $this->db->select('income.id, income.date, income.name, income.invoice_no, income.amount, income_head.income_category');
        $this->db->from('income');
        $this->db->join('income_head', 'income.inc_head_id = income_head.id', 'left');
        $this->db->where('income.date >=', $date_from);
        $this->db->where('income.date <=', $date_to);
        $this->db->order_by('income.date', 'desc');
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $amount = (float) $row['amount'];
            $head   = !empty($row['income_category']) ? $row['income_category'] : 'Other Income';

            $summary['total'] += $amount;
            $summary['amount'] += $amount;
            $summary['count']++;
            if (!isset($summary['heads'][$head])) {
                $summary['heads'][$head] = 0;
            }
            $summary['heads'][$head] += $amount;
            $summary['transactions'][] = array(
                'date'          => $row['date'],
                'type'          => 'Other Income',
                'source'        => 'Income',
                'name'          => $row['name'],
                'class_section' => '',
                'head'          => $head,
                'mode'          => 'Unclassified',
                'receipt'       => $row['invoice_no'],
                'amount'        => $amount,
                'direction'     => 'in',
            );
        }

        arsort($summary['heads']);
        return $summary;
    }

    private function getExpenseSummary($date_from, $date_to)
    {
        $summary = $this->emptyMoneySummary();
        if (!$this->db->table_exists('expenses')) {
            return $summary;
        }

        $this->db->select('expenses.id, expenses.date, expenses.name, expenses.invoice_no, expenses.amount, expense_head.exp_category');
        $this->db->from('expenses');
        $this->db->join('expense_head', 'expenses.exp_head_id = expense_head.id', 'left');
        $this->db->where('expenses.date >=', $date_from);
        $this->db->where('expenses.date <=', $date_to);
        $this->db->order_by('expenses.date', 'desc');
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $amount = (float) $row['amount'];
            $head   = !empty($row['exp_category']) ? $row['exp_category'] : 'Other Expense';

            $summary['total'] += $amount;
            $summary['amount'] += $amount;
            $summary['count']++;
            if (!isset($summary['heads'][$head])) {
                $summary['heads'][$head] = 0;
            }
            $summary['heads'][$head] += $amount;
            $summary['transactions'][] = array(
                'date'          => $row['date'],
                'type'          => 'Expense',
                'source'        => 'Expense',
                'name'          => $row['name'],
                'class_section' => '',
                'head'          => $head,
                'mode'          => 'Unclassified',
                'receipt'       => $row['invoice_no'],
                'amount'        => $amount,
                'direction'     => 'out',
            );
        }

        arsort($summary['heads']);
        return $summary;
    }

    private function getSalarySummary($date_from, $date_to)
    {
        $summary = $this->emptyMoneySummary();
        if (!$this->db->table_exists('staff_payslip')) {
            return $summary;
        }

        $this->db->select('staff_payslip.id, staff_payslip.payment_date, staff_payslip.net_salary, staff_payslip.payment_mode, staff_payslip.month, staff_payslip.year, staff.name, staff.surname, staff.employee_id');
        $this->db->from('staff_payslip');
        $this->db->join('staff', 'staff.id = staff_payslip.staff_id', 'left');
        $this->db->where('staff_payslip.status', 'paid');
        $this->db->where('staff_payslip.payment_date >=', $date_from);
        $this->db->where('staff_payslip.payment_date <=', $date_to);
        $this->db->order_by('staff_payslip.payment_date', 'desc');
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $amount = (float) $row['net_salary'];
            $mode   = !empty($row['payment_mode']) ? $row['payment_mode'] : 'Unclassified';
            $key    = $this->normalizePaymentMode($mode);
            $name   = trim($row['name'] . ' ' . $row['surname']);

            $summary['total'] += $amount;
            $summary['amount'] += $amount;
            $summary['count']++;
            $summary[$key] += $amount;
            if (!isset($summary['modes'][$key])) {
                $summary['modes'][$key] = 0;
            }
            if (!isset($summary['heads']['Salary'])) {
                $summary['heads']['Salary'] = 0;
            }
            $summary['modes'][$key] += $amount;
            $summary['heads']['Salary'] += $amount;
            $summary['transactions'][] = array(
                'date'          => $row['payment_date'],
                'type'          => 'Salary Payment',
                'source'        => 'Payroll',
                'name'          => $name,
                'class_section' => !empty($row['employee_id']) ? 'Emp: ' . $row['employee_id'] : '',
                'head'          => $row['month'] . ' ' . $row['year'],
                'mode'          => $mode,
                'receipt'       => '',
                'amount'        => $amount,
                'direction'     => 'out',
            );
        }

        arsort($summary['heads']);
        arsort($summary['modes']);
        return $summary;
    }

    private function buildSummary($filters, $fee_collection, $today_fee, $income, $expense, $salary, $due)
    {
        $due_summary       = isset($due['summary']) ? $due['summary'] : array();
        $operating_expense = $expense['total'] + $salary['total'];
        $total_inflow      = $fee_collection['total'] + $income['total'];
        $net_cashflow      = $total_inflow - $operating_expense;
        $cash_in           = $fee_collection['cash'] + $income['total'];
        $cash_out          = $expense['total'] + $salary['cash'];
        $non_cash_in       = $fee_collection['bank'] + $fee_collection['online'] + $fee_collection['cheque'] + $fee_collection['other'];
        $non_cash_out      = $salary['bank'] + $salary['online'] + $salary['cheque'] + $salary['other'];

        return array(
            'date_from'              => $filters['date_from'],
            'date_to'                => $filters['date_to'],
            'today_collection'       => $today_fee['total'],
            'fee_collection'         => $fee_collection['total'],
            'fee_regular_collection' => $fee_collection['regular_fee'],
            'transport_collection'   => $fee_collection['transport'],
            'fee_discount'           => $fee_collection['discount'],
            'fee_fine'               => $fee_collection['fine'],
            'other_income'           => $income['total'],
            'expense'                => $expense['total'],
            'salary_paid'            => $salary['total'],
            'operating_expense'      => $operating_expense,
            'total_inflow'           => $total_inflow,
            'net_cashflow'           => $net_cashflow,
            'outstanding_fee'        => isset($due_summary['total_due']) ? $due_summary['total_due'] : 0,
            'transport_due'          => isset($due_summary['transport_due']) ? $due_summary['transport_due'] : 0,
            'fee_due'                => isset($due_summary['fee_due']) ? $due_summary['fee_due'] : 0,
            'due_students'           => isset($due_summary['due_students']) ? $due_summary['due_students'] : 0,
            'overdue_students'       => isset($due_summary['overdue_students']) ? $due_summary['overdue_students'] : 0,
            'cash_position'          => $cash_in - $cash_out,
            'non_cash_position'      => $non_cash_in - $non_cash_out,
            'collection_count'       => $fee_collection['count'],
        );
    }

    private function getMonthlyTrend($filters)
    {
        $months = array();
        for ($i = 5; $i >= 0; $i--) {
            $start = date('Y-m-01', strtotime('-' . $i . ' month'));
            $end   = date('Y-m-t', strtotime($start));
            if ($end > date('Y-m-d')) {
                $end = date('Y-m-d');
            }

            $month_filters = $filters;
            $fee           = $this->getFeeCollectionSummary($start, $end, $month_filters);
            $income        = $this->getIncomeSummary($start, $end);
            $expense       = $this->getExpenseSummary($start, $end);
            $salary        = $this->getSalarySummary($start, $end);
            $inflow        = $fee['total'] + $income['total'];
            $outflow       = $expense['total'] + $salary['total'];

            $months[] = array(
                'label'      => date('M Y', strtotime($start)),
                'date_from'  => $start,
                'date_to'    => $end,
                'inflow'     => $inflow,
                'outflow'    => $outflow,
                'fee'        => $fee['total'],
                'income'     => $income['total'],
                'expense'    => $expense['total'],
                'salary'     => $salary['total'],
                'net'        => $inflow - $outflow,
            );
        }

        return $months;
    }

    private function buildInsights($summary, $fee_collection, $income, $expense, $salary, $trend)
    {
        $insights = array();

        if ($summary['net_cashflow'] < 0) {
            $insights[] = array(
                'level' => 'danger',
                'icon'  => 'fa-exclamation-triangle',
                'title' => 'Negative Cashflow',
                'text'  => 'Selected period me expenses aur salary income se zyada hain. Expense approval aur due collection ko priority do.',
            );
        } else {
            $insights[] = array(
                'level' => 'success',
                'icon'  => 'fa-line-chart',
                'title' => 'Positive Cashflow',
                'text'  => 'Selected period ka inflow outflow se upar hai. Is trend ko monthly basis par monitor karte raho.',
            );
        }

        if ($summary['outstanding_fee'] > max(1, $summary['fee_collection'])) {
            $insights[] = array(
                'level' => 'warning',
                'icon'  => 'fa-bell',
                'title' => 'Outstanding Fee High',
                'text'  => 'Pending fee current collection se zyada hai. Smart Fee Due screen se overdue parents ko follow-up queue me rakho.',
            );
        }

        if ($summary['transport_due'] > 0) {
            $insights[] = array(
                'level' => 'info',
                'icon'  => 'fa-bus',
                'title' => 'Transport Due Visible',
                'text'  => 'Transport due alag track ho raha hai, isliye bus-wise recovery aur reminders easy rahenge.',
            );
        }

        if ($summary['total_inflow'] > 0 && $summary['salary_paid'] > ($summary['total_inflow'] * 0.5)) {
            $insights[] = array(
                'level' => 'warning',
                'icon'  => 'fa-users',
                'title' => 'Salary Load Check',
                'text'  => 'Salary paid selected inflow ke 50% se upar hai. Payroll payment dates aur fee collection calendar align karo.',
            );
        }

        if ($fee_collection['total'] > 0 && $fee_collection['cash'] > ($fee_collection['total'] * 0.75)) {
            $insights[] = array(
                'level' => 'info',
                'icon'  => 'fa-money',
                'title' => 'Cash Heavy Collection',
                'text'  => 'Fee collection ka major part cash me hai. Bank deposit tracking next accounting phase me useful rahega.',
            );
        }

        if ($income['count'] == 0 && $expense['count'] == 0) {
            $insights[] = array(
                'level' => 'default',
                'icon'  => 'fa-info-circle',
                'title' => 'Income/Expense Data Low',
                'text'  => 'Fee data available hai, lekin manual income/expense entries kam hain. Better accounting reports ke liye daily expenses enter karna zaruri hai.',
            );
        }

        $last = end($trend);
        if (!empty($last) && $last['inflow'] > 0) {
            $insights[] = array(
                'level' => $last['net'] >= 0 ? 'success' : 'danger',
                'icon'  => 'fa-calendar',
                'title' => 'Current Month Pulse',
                'text'  => 'Current month net ' . ($last['net'] >= 0 ? 'positive' : 'negative') . ' chal raha hai. Month close se pehle due recovery check karo.',
            );
        }

        return array_slice($insights, 0, 6);
    }

    private function sortTransactions($a, $b)
    {
        $time_a = strtotime($a['date']);
        $time_b = strtotime($b['date']);
        if ($time_a == $time_b) {
            return $b['amount'] <=> $a['amount'];
        }

        return $time_b <=> $time_a;
    }
}
