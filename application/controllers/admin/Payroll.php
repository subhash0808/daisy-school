<?php

/**
 * 
 */ 
class Payroll extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper('file');
        $this->config->load("mailsms");
        $this->config->load("payroll");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->staff_attendance = $this->config->item('staffattendance');
        $this->payment_mode = $this->config->item('payment_mode');
        $this->load->model("payroll_model");
        $this->load->model("staff_model");
        $this->load->model('staffattendancemodel');
        $this->payroll_status = $this->config->item('payroll_status');
		$this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function index() {

        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/payroll');
        $data["staff_id"] = "";
        $data["name"] = "";
        $data["month"] = date("F", strtotime("-1 month"));
        $data["year"] = date("Y");
        $data["present"] = 0;
        $data["absent"] = 0;
        $data["late"] = 0;
        $data["half_day"] = 0;
        $data["holiday"] = 0;
        $data["leave_count"] = 0;
        $data["alloted_leave"] = 0;
        $data["basic"] = 0;
        $data["payment_mode"] = $this->payment_mode;
        $data["account_bank_ledgers"] = $this->getAccountBankLedgers();
        $user_type = $this->staff_model->getStaffRole();
        $data['classlist'] = $user_type;
        $data['monthlist'] = $this->customlib->getMonthDropdown();
		$data['sch_setting']        = $this->sch_setting_detail;
		$data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
        $submit = $this->input->post("search");
        if (isset($submit) && $submit == "search") {

            $month = $this->input->post("month");
            $year = $this->input->post("year");
            $emp_name = $this->input->post("name");
            $role = $this->input->post("role");

            $searchEmployee = $this->payroll_model->searchEmployee($month, $year, $emp_name, $role);

            $data["resultlist"] = $searchEmployee;
            $data["name"] = $emp_name;
            $data["month"] = $month;
            $data["year"] = $year;
        }
        
        $data["payroll_status"] = $this->payroll_status;
        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/stafflist", $data);
        $this->load->view("layout/footer", $data);
    }

    function create($month, $year, $id) {

        $data["staff_id"] = "";
        $data["basic"] = "";
        $data["name"] = "";
        $data["month"] = "";
        $data["year"] = "";
        $data["present"] = 0;
        $data["absent"] = 0;
        $data["late"] = 0;
        $data["half_day"] = 0;
        $data["holiday"] = 0;
        $data["leave_count"] = 0;
        $data["alloted_leave"] = 0;
		$data['sch_setting']        = $this->sch_setting_detail;
		$data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
        $user_type = $this->staff_model->getStaffRole();
        $data['classlist'] = $user_type;

        $date = $year . "-" . $month;


        $searchEmployee = $this->payroll_model->searchEmployeeById($id);

        $data['result'] = $searchEmployee;
        $data["month"] = $month;
        $data["year"] = $year;



        $alloted_leave = $this->staff_model->alloted_leave($id);

        $newdate = date('Y-m-d', strtotime($date . " +1 month"));

        $data['monthAttendance'] = $this->monthAttendance($newdate, 3, $id);
        $data['monthLeaves'] = $this->monthLeaves($newdate, 3, $id);
        $data['attendancePayroll'] = $this->getAttendancePayrollAdjustment(
            $id,
            $month,
            $year,
            isset($searchEmployee['basic_salary']) ? $searchEmployee['basic_salary'] : 0
        );

        $data["attendanceType"] = $this->staffattendancemodel->getStaffAttendanceType();

        $data["alloted_leave"] = $alloted_leave[0]["alloted_leave"];

        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/create", $data);
        $this->load->view("layout/footer", $data);
    }

    function monthAttendance($st_month, $no_of_months, $emp) {
        $record = array();
        for ($i = 1; $i <= $no_of_months; $i++) {
            $month = date('m', strtotime($st_month . " -$i month"));
            $year = date('Y', strtotime($st_month . " -$i month"));
            $normalized = $this->getNormalizedAttendanceCounts($emp, $month, $year);
            $r = $normalized['counts'];
            $r['approved_leave'] = $normalized['approved_leave'];

            $record['01-' . $month . '-' . $year] = $r;
        }
        return $record;
    }

    function monthLeaves($st_month, $no_of_months, $emp) {
        $record = array();
        for ($i = 1; $i <= $no_of_months; $i++) {

            $r = array();
            $month = date('m', strtotime($st_month . " -$i month"));
            $year = date('Y', strtotime($st_month . " -$i month"));
            $leave_count = $this->staff_model->count_leave($month, $year, $emp);
            if (!empty($leave_count["tl"])) {
                $l = $leave_count["tl"];
            } else {
                $l = "0";
            }

            $record[$month] = $l;
        }

        return $record;
    }

    private function getAttendancePayrollAdjustment($staff_id, $month, $year, $basic_salary) {
        $month_value = trim((string) $month);
        $timestamp = ctype_digit($month_value)
            ? mktime(0, 0, 0, (int) $month_value, 1, (int) $year)
            : strtotime('1 ' . $month_value . ' ' . $year);
        $empty = array(
            'salary_days' => 0,
            'recorded_days' => 0,
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'half_day' => 0,
            'holiday' => 0,
            'approved_leave' => 0,
            'unpaid_days' => 0,
            'daily_rate' => 0,
            'deduction' => 0,
        );

        if ($timestamp === false || (int) $staff_id <= 0 || (int) $year <= 0) {
            return $empty;
        }

        $month_number = date('m', $timestamp);
        $year_number = date('Y', $timestamp);
        $normalized = $this->getNormalizedAttendanceCounts($staff_id, $month_number, $year_number);
        $counts = $normalized['counts'];
        $approved_leave = $normalized['approved_leave'];
        $salary_days = (int) date('t', $timestamp);
        $recorded_days = array_sum($counts) + $approved_leave;
        $unpaid_days = (float) $counts['absent'] + ((float) $counts['half_day'] / 2);
        $basic_salary = max(0, (float) $basic_salary);
        $daily_rate = $salary_days > 0 ? $basic_salary / $salary_days : 0;

        // Do not assume missing attendance is absence. Only explicitly marked
        // absent and half-day records produce an automatic deduction.
        $deduction = $recorded_days > 0 ? round($daily_rate * $unpaid_days, 2) : 0;

        return array(
            'salary_days' => $salary_days,
            'recorded_days' => $recorded_days,
            'present' => isset($counts['present']) ? $counts['present'] : 0,
            'late' => isset($counts['late']) ? $counts['late'] : 0,
            'absent' => isset($counts['absent']) ? $counts['absent'] : 0,
            'half_day' => isset($counts['half_day']) ? $counts['half_day'] : 0,
            'holiday' => isset($counts['holiday']) ? $counts['holiday'] : 0,
            'approved_leave' => $approved_leave,
            'unpaid_days' => $unpaid_days,
            'daily_rate' => round($daily_rate, 2),
            'deduction' => $deduction,
        );
    }

    private function getNormalizedAttendanceCounts($staff_id, $month, $year) {
        $attendance_types = is_array($this->staff_attendance) ? $this->staff_attendance : array(
            'present' => 1,
            'half_day' => 4,
            'late' => 2,
            'absent' => 3,
            'holiday' => 5,
        );
        $counts = array();
        foreach ($attendance_types as $key => $attendance_type_id) {
            $counts[$key] = 0.0;
        }

        $attendance_by_date = array();
        foreach ($this->getPayrollAttendanceRows($month, $year, $staff_id) as $attendance) {
            $attendance_time = strtotime($attendance['date']);
            if ($attendance_time === false) {
                continue;
            }

            // Keep one effective attendance status per calendar date. If legacy
            // data contains duplicates, the last record returned by id wins.
            $attendance_date = date('Y-m-d', $attendance_time);
            $attendance_by_date[$attendance_date] = (int) $attendance['staff_attendance_type_id'];
        }

        $approved_dates = array();
        foreach ($this->getPayrollApprovedLeaveDates($month, $year, $staff_id) as $date => $leave_value) {
            $leave_time = strtotime($date);
            if ($leave_time === false) {
                continue;
            }

            $approved_dates[date('Y-m-d', $leave_time)] = min(1, max(0, (float) $leave_value));
        }

        foreach ($attendance_by_date as $date => $attendance_type_id) {
            $attendance_key = array_search($attendance_type_id, $attendance_types, true);
            if ($attendance_key === false || !isset($counts[$attendance_key])) {
                continue;
            }

            // Approved leave owns the date. It must replace an Absent/Half Day
            // entry instead of becoming an additional 32nd day in the month.
            $leave_value = isset($approved_dates[$date]) ? $approved_dates[$date] : 0;
            $counts[$attendance_key] += max(0, 1 - $leave_value);
        }

        return array(
            'counts' => $counts,
            'approved_leave' => array_sum($approved_dates),
        );
    }

    private function getPayrollAttendanceRows($month, $year, $staff_id) {
        return $this->db
            ->select('date, staff_attendance_type_id')
            ->where('staff_id', (int) $staff_id)
            ->where('month(date)', (int) $month)
            ->where('year(date)', (int) $year)
            ->order_by('date', 'ASC')
            ->order_by('id', 'ASC')
            ->get('staff_attendance')
            ->result_array();
    }

    private function getPayrollApprovedLeaveDates($month, $year, $staff_id) {
        $month = (int) $month;
        $year = (int) $year;
        $staff_id = (int) $staff_id;
        if ($month < 1 || $month > 12 || $year < 1 || $staff_id < 1) {
            return array();
        }

        $month_start = sprintf('%04d-%02d-01', $year, $month);
        $month_end = date('Y-m-t', strtotime($month_start));
        $requests = $this->db
            ->select('leave_days, leave_from, leave_to, date')
            ->where('staff_id', $staff_id)
            ->where('status', 'approve')
            ->get('staff_leave_request')
            ->result_array();
        $approved_dates = array();
        $month_start_time = strtotime($month_start);
        $month_end_time = strtotime($month_end);

        foreach ($requests as $request) {
            $from = !empty($request['leave_from']) && $request['leave_from'] !== '0000-00-00'
                ? $request['leave_from'] : $request['date'];
            $to = !empty($request['leave_to']) && $request['leave_to'] !== '0000-00-00'
                ? $request['leave_to'] : $from;
            $cursor = strtotime($from);
            $last = strtotime($to);
            $remaining = max(0, (float) $request['leave_days']);

            if ($cursor === false || $last === false || $cursor > $last || $remaining <= 0) {
                continue;
            }
            if ($last < $month_start_time || $cursor > $month_end_time) {
                continue;
            }

            while ($cursor <= $last && $remaining > 0) {
                $date = date('Y-m-d', $cursor);
                $day_value = min(1, $remaining);
                if ($date >= $month_start && $date <= $month_end) {
                    $approved_dates[$date] = max(
                        isset($approved_dates[$date]) ? $approved_dates[$date] : 0,
                        $day_value
                    );
                }
                $remaining -= $day_value;
                $cursor = strtotime('+1 day', $cursor);
            }
        }

        return $approved_dates;
    }

    private function sumPayrollAmounts($amounts) {
        $total = 0;
        foreach ((array) $amounts as $amount) {
            if (is_numeric($amount)) {
                $total += max(0, (float) $amount);
            }
        }

        return round($total, 2);
    }

    function payslip() {
        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_add')) {
            access_denied();
        }
        $basic = max(0, (float) $this->input->post("basic"));
        $status = $this->input->post("status");
        $staff_id = (int) $this->input->post("staff_id");
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        $tax = max(0, (float) $this->input->post("tax"));
        $allowance_type = (array) $this->input->post("allowance_type");
        $deduction_type = (array) $this->input->post("deduction_type");
        $allowance_amount = (array) $this->input->post("allowance_amount");
        $deduction_amount = (array) $this->input->post("deduction_amount");
        $attendance_payroll = $this->getAttendancePayrollAdjustment($staff_id, $month, $year, $basic);
        $total_allowance = $this->sumPayrollAmounts($allowance_amount);
        $manual_deduction = $this->sumPayrollAmounts($deduction_amount);
        $leave_deduction = $attendance_payroll['deduction'];
        $total_deduction = round($manual_deduction + $leave_deduction, 2);
        $net_salary = round($basic + $total_allowance - $total_deduction - $tax, 2);
        $this->form_validation->set_rules('net_salary', 'Net Salary', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->create($month, $year, $staff_id);
        } else {

            $data = array('staff_id' => $staff_id,
                'basic' => $basic,
                'total_allowance' => $total_allowance,
                'total_deduction' => $total_deduction,
                'net_salary' => $net_salary,
                'payment_date' => date("Y-m-d"),
                'status' => $status,
                'month' => $month,
                'year' => $year,
                'tax' => $tax,
                'leave_deduction' => $leave_deduction
            );

            $checkForUpdate = $this->payroll_model->checkPayslip($month, $year, $staff_id);
          
            if ($checkForUpdate == true) {
               // print_r($data);die;
                $insert_id = $this->payroll_model->createPayslip($data);

                $payslipid = $insert_id;
                
                if (!empty($allowance_type)) {

                    $i = 0;
                    foreach ($allowance_type as $key => $all) {
                        $amount = isset($allowance_amount[$i]) ? max(0, (float) $allowance_amount[$i]) : 0;
                        $label = trim((string) $allowance_type[$i]);
                        if ($amount <= 0) {
                            $i++;
                            continue;
                        }

                        $all_data = array('payslip_id' => $payslipid,
                            'allowance_type' => $label !== '' ? $label : 'Additional Earning',
                            'amount' => $amount,
                            'staff_id' => $staff_id,
                            'cal_type' => "positive",
                        );

                        $insert_payslip_allowance = $this->payroll_model->add_allowance($all_data);

                        $i++;
                    }
                }

                if (!empty($deduction_type)) {
                    $j = 0;
                    foreach ($deduction_type as $key => $type) {
                        $amount = isset($deduction_amount[$j]) ? max(0, (float) $deduction_amount[$j]) : 0;
                        $label = trim((string) $deduction_type[$j]);
                        if ($amount <= 0) {
                            $j++;
                            continue;
                        }

                        $type_data = array('payslip_id' => $payslipid,
                            'allowance_type' => $label !== '' ? $label : 'Manual Deduction',
                            'amount' => $amount,
                            'staff_id' => $staff_id,
                            'cal_type' => "negative",
                        );

                        $insert_payslip_allowance = $this->payroll_model->add_allowance($type_data);

                        $j++;
                    }
                }

                if ($leave_deduction > 0) {
                    $this->payroll_model->add_allowance(array(
                        'payslip_id' => $payslipid,
                        'allowance_type' => 'Attendance Deduction (' . number_format($attendance_payroll['unpaid_days'], 2) . ' unpaid day(s))',
                        'amount' => $leave_deduction,
                        'staff_id' => $staff_id,
                        'cal_type' => 'negative',
                    ));
                }

                redirect('admin/payroll');
            } else {

                $this->session->set_flashdata("msg", $this->lang->line('payslip_already_generated'));

                redirect('admin/payroll');
            }
        }
    }

   

    function search($month, $year, $role = '') {

        $user_type = $this->staff_model->getStaffRole();
        $data['classlist'] = $user_type;
        $data['monthlist'] = $this->customlib->getMonthDropdown();

        $searchEmployee = $this->payroll_model->searchEmployee($month, $year, $emp_name = '', $role);

        $data["resultlist"] = $searchEmployee;
        $data["name"] = $emp_name;
        $data["month"] = $month;
        $data["year"] = $year;
        $data['sch_setting']        = $this->sch_setting_detail;
        
        $data["payroll_status"] = $this->payroll_status;
        $data["resultlist"] = $searchEmployee;
        $data["payment_mode"] = $this->payment_mode;
        $data["account_bank_ledgers"] = $this->getAccountBankLedgers();

        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/stafflist", $data);
        $this->load->view("layout/footer", $data);
    }

    function paymentRecord() {

        $month = $this->input->get_post("month");
        $year = $this->input->get_post("year");
        $id = $this->input->get_post("staffid");

        $searchEmployee = $this->payroll_model->searchPayment($id, $month, $year);
        $data['result'] = $searchEmployee;
        $data["month"] = $month;
        $data["year"] = $year;
        echo json_encode($data);
    }

    function paymentStatus($status) {

        $id = $this->input->get('id');

        $updateStaus = $this->payroll_model->updatePaymentStatus($status, $id);

        redirect("admin/payroll");
    }

    function paymentSuccess() {

        $payment_mode = $this->input->post("payment_mode");
        $date = $this->input->post("payment_date");
        $payment_date = date('Y-m-d', strtotime($date));
        $remark = $this->input->post("remarks");
        $status = 'paid';
        $payslipid = $this->input->post("paymentid");
        $account_bank_ledger_id = (int) $this->input->post("account_bank_ledger_id");
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $msg = array(
                'payment_mode' => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } elseif (!$this->isCashPaymentMode($payment_mode) && !$this->isValidAccountBankLedger($account_bank_ledger_id)) {
            $array = array(
                'status'  => 'fail',
                'error'   => array('account_bank_ledger_id' => 'Please select school bank account for cheque/online salary payment.'),
                'message' => '',
            );
        } else {

            $data = array('payment_mode' => $payment_mode, 'payment_date' => $payment_date, 'remark' => $remark, 'status' => $status);
            if ($this->isCashPaymentMode($payment_mode)) {
                $data['account_bank_ledger_id'] = null;
            } else {
                $data['account_bank_ledger_id'] = $account_bank_ledger_id;
            }


            $this->payroll_model->paymentSuccess($data, $payslipid);
            $this->postAccountingSalaryPayment($payslipid);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    function payslipView() {
        if (!$this->rbac->hasPrivilege('staff', 'can_view')) {
            access_denied();
        } 
        $data["payment_mode"] = $this->payment_mode;
        $this->load->model("setting_model");
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result[0];
        $id = $this->input->post("payslipid");
        $result = $this->payroll_model->getPayslip($id);
        $data['sch_setting']        = $this->sch_setting_detail;

        $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
       if(!empty($result)){ 
        $allowance = $this->payroll_model->getAllowance($result["id"]);
        $data["allowance"] = $allowance;
        $positive_allowance = $this->payroll_model->getAllowance($result["id"], "positive");
        $data["positive_allowance"] = $positive_allowance;
        $negative_allowance = $this->payroll_model->getAllowance($result["id"], "negative");
        $data["negative_allowance"] = $negative_allowance;
        $data["result"] = $result;
         $this->load->view("admin/payroll/payslipview", $data);
        }else{
            echo "<div class='alert alert-info'>No Record Found.</div>";
        }
       
    }

    function payslippdf() {

        $this->load->model("setting_model");
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result[0];
        // $id = $this->input->post("payslipid");
        $id = 15;
        $result = $this->payroll_model->getPayslip($id);
        $allowance = $this->payroll_model->getAllowance($result["id"]);
        $data["allowance"] = $allowance;
        $positive_allowance = $this->payroll_model->getAllowance($result["id"], "positive");
        $data["positive_allowance"] = $positive_allowance;
        $negative_allowance = $this->payroll_model->getAllowance($result["id"], "negative");
        $data["negative_allowance"] = $negative_allowance;
        $data["result"] = $result;
        $this->load->view("admin/payroll/payslippdf", $data);
    }

    private function getAccountBankLedgers() {
        if (!$this->db->table_exists('account_ledgers')) {
            return array();
        }

        $this->load->model('accounting_model');
        if (!$this->accounting_model->isInstalled()) {
            return array();
        }

        return $this->accounting_model->getLedgers(array('ledger_type' => 'bank'));
    }

    private function isValidAccountBankLedger($ledger_id) {
        $ledger_id = (int) $ledger_id;
        if ($ledger_id <= 0) {
            return false;
        }

        foreach ($this->getAccountBankLedgers() as $ledger) {
            if ((int) $ledger['id'] === $ledger_id) {
                return true;
            }
        }

        return false;
    }

    private function isCashPaymentMode($payment_mode) {
        return strtolower(trim((string) $payment_mode)) === 'cash';
    }

    private function postAccountingSalaryPayment($payslipid) {
        if (!$this->db->table_exists('account_vouchers')) {
            return false;
        }

        $this->load->model('accounting_model');
        return $this->accounting_model->postSalaryPaymentVoucher($payslipid);
    }

    private function deleteAccountingSalaryPayment($payslipid) {
        if (!$this->db->table_exists('account_vouchers')) {
            return false;
        }

        $this->load->model('accounting_model');
        return $this->accounting_model->deleteSalaryPaymentVoucher($payslipid);
    }

    function payrollreport() {
        if (!$this->rbac->hasPrivilege('payroll_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/human_resource');
        $this->session->set_userdata('subsub_menu','Reports/attendance/attendance_report');
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        $role = $this->input->post("role");
        $data["month"] = $month;
        $data["year"] = $year;
        $data["role_select"] = $role;
        $data['monthlist'] = $this->customlib->getMonthDropdown();
        $data['yearlist'] = $this->payroll_model->payrollYearCount();
        $staffRole = $this->staff_model->getStaffRole();
        $data["role"] = $staffRole;
        $data["payment_mode"] = $this->payment_mode;

        $this->form_validation->set_rules('year', $this->lang->line('year'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {

            $this->load->view("layout/header", $data);
            $this->load->view("admin/payroll/payrollreport", $data);
            $this->load->view("layout/footer", $data);
            
        }else {

            $result = $this->payroll_model->getpayrollReport($month, $year, $role);
            $data["result"] = $result;

            
            
            $this->load->view("layout/header", $data);
            $this->load->view("admin/payroll/payrollreport", $data);
            $this->load->view("layout/footer", $data);
        }
    }

    function deletepayroll($payslipid, $month, $year, $role = '') {
        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_delete')) {
            access_denied();
        }
        if (!empty($payslipid)) {

            $this->deleteAccountingSalaryPayment($payslipid);
            $this->payroll_model->deletePayslip($payslipid);
        }
        //redirect("admin/payroll");
        redirect('admin/payroll/search/' . $month . "/" . $year . "/" . $role);
    }

    function revertpayroll($payslipid, $month, $year, $role = '') {


        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_delete')) {
            access_denied();
        }
        if (!empty($payslipid)) {

            $this->deleteAccountingSalaryPayment($payslipid);
            $this->payroll_model->revertPayslipStatus($payslipid);
        }
        redirect('admin/payroll/search/' . $month . "/" . $year . "/" . $role);
        //$this->search($month,$year,$role);
        //redirect("admin/payroll");
    }

}

?>
