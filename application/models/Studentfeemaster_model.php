<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Studentfeemaster_model extends MY_Model
{

    protected $balance_group;
    protected $balance_type;
    protected $transport_group;
    protected $transport_type;

    public function __construct()
    {
        parent::__construct();
        $this->load->config('ci-blog');
        $this->balance_group   = $this->config->item('ci_balance_group');
        $this->balance_type    = $this->config->item('ci_balance_type');
        $this->transport_group = 'Transport Fees';
        $this->transport_type  = 'Transport Fees';
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function searchAssignFeeByClassSection($class_id = null, $section_id = null, $fee_session_group_id = null, $category = null, $gender = null, $rte = null)
    {
        $sql = "SELECT IFNULL(`student_fees_master`.`id`, '0') as `student_fees_master_id`,`classes`.`id` AS `class_id`,"
        . " `student_session`.`id` as `student_session_id`, `students`.`id`, "
        . "`classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, "
        . "`students`.`id`, `students`.`admission_no`, `students`.`roll_no`,"
        . " `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`,"
        . " `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`,"
        . " `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, "
        . "`students`.`current_address`, `students`.`permanent_address`,"
        . " IFNULL(students.category_id, 0) as `category_id`,"
        . " IFNULL(categories.category, '') as `category`,"
        . " `students`.`adhar_no`, `students`.`samagra_id`,"
        . " `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`,"
        . " `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`,"
        . " `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`,"
        . " `students`.`updated_at`, `students`.`father_name`, `students`.`rte`,"
        . " `students`.`gender` FROM `students` JOIN `student_session` "
        . "ON `student_session`.`student_id` = `students`.`id` JOIN `classes` "
        . "ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` "
        . "ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `categories` "
        . "ON `students`.`category_id` = `categories`.`id` LEFT JOIN student_fees_master on"
        . " student_fees_master.student_session_id=student_session.id"
        . "  AND student_fees_master.fee_session_group_id=" . $this->db->escape($fee_session_group_id)
        . "WHERE `student_session`.`session_id` =  " . $this->current_session
            . " and `students`.`is_active` =  'yes'";

        if ($class_id != null) {
            $sql .= " AND `student_session`.`class_id` = " . $this->db->escape($class_id);
        }
        if ($section_id != null) {
            $sql .= " AND `student_session`.`section_id` =" . $this->db->escape($section_id);
        }
        if ($category != null) {
            $sql .= " AND `students`.`category_id` =" . $this->db->escape($category);
        }
        if ($gender != null) {
            $sql .= " AND `students`.`gender` =" . $this->db->escape($gender);
        }
        if ($rte != null) {
            $sql .= " AND `students`.`rte` =" . $this->db->escape($rte);
        }
        $sql .= " ORDER BY `students`.`id`";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function add($data) {

        $this->db->where('student_session_id', $data['student_session_id']);
        $this->db->where('fee_session_group_id', $data['fee_session_group_id']);
        $q = $this->db->get('student_fees_master');

        if ($q->num_rows() > 0) {
            return $q->row()->id;
        } else {
            $this->db->insert('student_fees_master', $data);
            return $this->db->insert_id();
        }
    }

    public function syncTransportFee($student_session_id, $amount = null)
    {
        $student_session_id = (int) $student_session_id;
        if ($student_session_id <= 0) {
            return false;
        }

        $transport_details = $this->getStudentTransportDetails($student_session_id);
        if ($amount !== null) {
            $transport_details['amount'] = (float) $amount;
        }

        if ($transport_details['amount'] <= 0) {
            $fee_session_group_id = $this->getTransportFeeSessionGroupId();
            if ($fee_session_group_id > 0) {
                $this->removeUnpaidTransportFee($student_session_id, $fee_session_group_id);
            }

            return true;
        }

        $this->db->where('id', $student_session_id);
        $this->db->update('student_session', array(
            'route_id'       => $transport_details['route_id'],
            'vehroute_id'    => $transport_details['vehroute_id'],
            'transport_fees' => $transport_details['amount'],
        ));

        $fee_session_group_id = $this->getOrCreateTransportFeeSessionGroup();
        $data = array(
            'is_system'            => 1,
            'student_session_id'   => $student_session_id,
            'fee_session_group_id' => $fee_session_group_id,
            'amount'               => $transport_details['amount'],
            'is_active'            => 'yes',
        );

        $this->db->where('student_session_id', $student_session_id);
        $this->db->where('fee_session_group_id', $fee_session_group_id);
        $q = $this->db->get('student_fees_master');

        if ($q->num_rows() > 0) {
            $row = $q->row();
            $this->db->where('id', $row->id);
            $this->db->update('student_fees_master', array(
                'is_system' => 1,
                'amount'    => $transport_details['amount'],
                'is_active' => 'yes',
            ));

            return $row->id;
        }

        $this->db->insert('student_fees_master', $data);
        return $this->db->insert_id();
    }

    private function getStudentTransportDetails($student_session_id)
    {
        $transport_details = array(
            'route_id'    => 0,
            'vehroute_id' => 0,
            'amount'      => 0,
        );

        $sql = "SELECT student_session.transport_fees, COALESCE(NULLIF(student_session.vehroute_id, 0), NULLIF(students.vehroute_id, 0)) as vehroute_id, COALESCE(NULLIF(student_session.route_id, 0), vehicle_routes.route_id) as route_id, transport_route.fare FROM student_session INNER JOIN students ON students.id = student_session.student_id LEFT JOIN vehicle_routes ON vehicle_routes.id = COALESCE(NULLIF(student_session.vehroute_id, 0), NULLIF(students.vehroute_id, 0)) LEFT JOIN transport_route ON transport_route.id = COALESCE(NULLIF(student_session.route_id, 0), vehicle_routes.route_id) WHERE student_session.id = ?";
        $row = $this->db->query($sql, array((int) $student_session_id))->row();
        if (empty($row)) {
            return $transport_details;
        }

        $transport_details['route_id']    = (int) $row->route_id;
        $transport_details['vehroute_id'] = (int) $row->vehroute_id;
        $transport_details['amount']      = !empty($row->fare) ? (float) $row->fare : (float) $row->transport_fees;

        return $transport_details;
    }

    private function getTransportFeeSessionGroupId()
    {
        $fee_group = $this->db->where('name', $this->transport_group)->get('fee_groups')->row();
        if (empty($fee_group)) {
            return 0;
        }

        $fee_session_group = $this->db->where('fee_groups_id', $fee_group->id)->where('session_id', $this->current_session)->get('fee_session_groups')->row();
        if (empty($fee_session_group)) {
            return 0;
        }

        return (int) $fee_session_group->id;
    }

    private function getOrCreateTransportFeeSessionGroup()
    {
        $fee_group_id = $this->getOrCreateTransportFeeGroup();
        $fee_type_id  = $this->getOrCreateTransportFeeType();

        $fee_session_group = $this->db->where('fee_groups_id', $fee_group_id)->where('session_id', $this->current_session)->get('fee_session_groups')->row();
        if (empty($fee_session_group)) {
            $this->db->insert('fee_session_groups', array(
                'fee_groups_id' => $fee_group_id,
                'session_id'    => $this->current_session,
                'is_active'     => 'yes',
            ));
            $fee_session_group_id = $this->db->insert_id();
        } else {
            $fee_session_group_id = $fee_session_group->id;
        }

        $fee_groups_feetype = $this->db->where('fee_session_group_id', $fee_session_group_id)->where('fee_groups_id', $fee_group_id)->where('feetype_id', $fee_type_id)->where('session_id', $this->current_session)->get('fee_groups_feetype')->row();
        $fee_groups_feetype_data = array(
            'fee_session_group_id' => $fee_session_group_id,
            'fee_groups_id'        => $fee_group_id,
            'feetype_id'           => $fee_type_id,
            'session_id'           => $this->current_session,
            'amount'               => 0,
            'fine_type'            => 'none',
            'due_date'             => date('Y-m-d'),
            'fine_percentage'      => 0,
            'fine_amount'          => 0,
            'is_active'            => 'yes',
        );

        if (empty($fee_groups_feetype)) {
            $this->db->insert('fee_groups_feetype', $fee_groups_feetype_data);
        }

        return (int) $fee_session_group_id;
    }

    private function getOrCreateTransportFeeGroup()
    {
        $fee_group = $this->db->where('name', $this->transport_group)->get('fee_groups')->row();
        if (!empty($fee_group)) {
            return (int) $fee_group->id;
        }

        $this->db->insert('fee_groups', array(
            'name'        => $this->transport_group,
            'is_system'   => 1,
            'description' => 'Auto generated transport fee group',
            'is_active'   => 'yes',
        ));

        return (int) $this->db->insert_id();
    }

    private function getOrCreateTransportFeeType()
    {
        $fee_type = $this->db->where('type', $this->transport_type)->get('feetype')->row();
        if (!empty($fee_type)) {
            return (int) $fee_type->id;
        }

        $this->db->insert('feetype', array(
            'is_system'   => 1,
            'type'        => $this->transport_type,
            'code'        => $this->transport_type,
            'is_active'   => 'yes',
            'description' => 'Auto generated transport fee type',
        ));

        return (int) $this->db->insert_id();
    }

    private function removeUnpaidTransportFee($student_session_id, $fee_session_group_id)
    {
        $masters = $this->db->where('student_session_id', $student_session_id)->where('fee_session_group_id', $fee_session_group_id)->get('student_fees_master')->result();
        foreach ($masters as $master) {
            $deposit = $this->db->where('student_fees_master_id', $master->id)->get('student_fees_deposite');
            if ($deposit->num_rows() == 0) {
                $this->db->where('id', $master->id);
                $this->db->delete('student_fees_master');
            }
        }
    }

    public function syncTransportFeesByFilter($filters = array())
    {
        $this->db->select('student_session.id');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('student_session.is_active', 'yes');

        if (!empty($filters['class_id'])) {
            $this->db->where('student_session.class_id', $filters['class_id']);
        }
        if (!empty($filters['section_id'])) {
            $this->db->where('student_session.section_id', $filters['section_id']);
        }

        $sessions = $this->db->get()->result();
        $synced   = 0;
        foreach ($sessions as $session) {
            $this->syncTransportFee($session->id);
            $synced++;
        }

        return $synced;
    }

    public function getSmartFeeTransportDue($filters = array())
    {
        $students = $this->getSmartDueStudents($filters);
        if (empty($students)) {
            return array(
                'summary'       => $this->emptySmartDueSummary(),
                'students'      => array(),
                'route_summary' => array(),
            );
        }

        $student_session_ids = array();
        $student_map         = array();
        foreach ($students as $student) {
            $student['total_fee']          = 0;
            $student['total_paid']         = 0;
            $student['total_discount']     = 0;
            $student['total_fine']         = 0;
            $student['total_due']          = 0;
            $student['fee_due']            = 0;
            $student['transport_due']      = 0;
            $student['transport_paid']     = 0;
            $student['today_collection']   = 0;
            $student['overdue_count']      = 0;
            $student['oldest_due_date']    = '';
            $student['max_due_days']       = 0;
            $student['aging_bucket']       = 'current';
            $student['aging_label']        = 'Current';
            $student['last_reminder']      = null;
            $student['reminder_count']     = 0;
            $student['reminder_today']     = 0;
            $student['fee_items']          = array();
            $student['expected_transport'] = (float) $student['expected_transport'];
            $student['transport_synced']   = 0;
            $student['missing_transport']  = (empty($student['route_id']) || empty($student['vehroute_id'])) ? 1 : 0;
            $student_map[$student['student_session_id']] = $student;
            $student_session_ids[] = $student['student_session_id'];
        }

        $fee_rows = $this->getSmartDueFeeRows($student_session_ids);
        foreach ($fee_rows as $fee_row) {
            $student_session_id = $fee_row->student_session_id;
            if (!isset($student_map[$student_session_id])) {
                continue;
            }

            $is_transport = $this->isTransportFeeRow($fee_row);
            $amount       = $fee_row->is_system != 0 ? (float) $fee_row->student_fees_master_amount : (float) $fee_row->amount;
            $payment      = $this->parseAmountDetail($fee_row->amount_detail);
            $paid         = $payment['paid'];
            $discount     = $payment['discount'];
            $fine         = $payment['fine'];
            $balance      = max(0, $amount - ($paid + $discount));

            $student_map[$student_session_id]['total_fee']      += $amount;
            $student_map[$student_session_id]['total_paid']     += $paid;
            $student_map[$student_session_id]['total_discount'] += $discount;
            $student_map[$student_session_id]['total_fine']     += $fine;
            $student_map[$student_session_id]['total_due']      += $balance;
            $student_map[$student_session_id]['today_collection'] += $payment['today'];

            if ($balance > 0 && !empty($fee_row->due_date) && $fee_row->due_date != '0000-00-00' && strtotime($fee_row->due_date) < strtotime(date('Y-m-d'))) {
                $student_map[$student_session_id]['overdue_count']++;
                $due_days = (int) floor((strtotime(date('Y-m-d')) - strtotime($fee_row->due_date)) / 86400);
                if ($due_days > $student_map[$student_session_id]['max_due_days']) {
                    $student_map[$student_session_id]['max_due_days']    = $due_days;
                    $student_map[$student_session_id]['oldest_due_date'] = $fee_row->due_date;
                }
            }

            if ($is_transport) {
                $student_map[$student_session_id]['transport_synced'] = 1;
                $student_map[$student_session_id]['transport_due']   += $balance;
                $student_map[$student_session_id]['transport_paid']  += $paid;
            } else {
                $student_map[$student_session_id]['fee_due'] += $balance;
            }

            $student_map[$student_session_id]['fee_items'][] = array(
                'name'      => $fee_row->name,
                'code'      => $fee_row->code,
                'amount'    => $amount,
                'paid'      => $paid,
                'discount'  => $discount,
                'fine'      => $fine,
                'balance'   => $balance,
                'due_date'  => $fee_row->due_date,
                'transport' => $is_transport,
            );
        }

        foreach ($student_map as $student_session_id => $student) {
            if ($student['expected_transport'] > 0 && !$student['transport_synced']) {
                $student_map[$student_session_id]['transport_due'] = $student['expected_transport'];
                $student_map[$student_session_id]['total_due']    += $student['expected_transport'];
            }
        }

        $students = array_values($student_map);
        $students = $this->attachSmartFeeReminderStatus($students);
        $students = $this->filterSmartDueStudentsByStatus($students, isset($filters['status']) ? $filters['status'] : '');
        foreach ($students as $key => $student) {
            $aging = $this->getSmartDueAging($student['max_due_days']);
            $students[$key]['aging_bucket'] = $aging['bucket'];
            $students[$key]['aging_label']  = $aging['label'];
        }
        usort($students, array($this, 'sortSmartDueStudents'));

        return array(
            'summary'       => $this->buildSmartDueSummary($students),
            'students'      => $students,
            'route_summary' => $this->buildSmartDueRouteSummary($students),
        );
    }

    public function getSmartFeeStudentDue($student_session_id)
    {
        $dashboard = $this->getSmartFeeTransportDue(array(
            'student_session_id' => (int) $student_session_id,
            'status'             => 'all',
        ));

        return !empty($dashboard['students']) ? $dashboard['students'][0] : array();
    }

    public function addSmartFeeReminderLog($student_session_id, $channel, $status, $message, $created_by = null)
    {
        if (!$this->db->table_exists('smart_fee_reminder_logs')) {
            return false;
        }

        $student = $this->getSmartFeeStudentDue($student_session_id);
        if (empty($student)) {
            return false;
        }

        $phone = !empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone'];
        $data  = array(
            'student_session_id' => (int) $student_session_id,
            'student_id'         => (int) $student['student_id'],
            'session_id'         => (int) $this->current_session,
            'channel'            => $channel,
            'status'             => $status,
            'phone'              => $phone,
            'message'            => $message,
            'total_due'          => (float) $student['total_due'],
            'transport_due'      => (float) $student['transport_due'],
            'fee_due'            => (float) $student['fee_due'],
            'created_by'         => $created_by,
            'created_at'         => date('Y-m-d H:i:s'),
        );

        $this->db->insert('smart_fee_reminder_logs', $data);
        return $this->db->insert_id();
    }

    private function getSmartDueStudents($filters)
    {
        $this->db->select('student_session.id as student_session_id, student_session.student_id, student_session.class_id, student_session.section_id, classes.class, sections.section, students.admission_no, students.firstname, students.lastname, students.guardian_name, students.guardian_phone, students.father_name, students.father_phone, IFNULL(NULLIF(student_session.vehroute_id,0), students.vehroute_id) as vehroute_id, IFNULL(NULLIF(student_session.route_id,0), vehicle_routes.route_id) as route_id, IFNULL(transport_route.route_title, "") as route_title, IFNULL(transport_route.fare, student_session.transport_fees) as expected_transport, vehicles.vehicle_no');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('vehicle_routes', 'vehicle_routes.id = IFNULL(NULLIF(student_session.vehroute_id,0), students.vehroute_id)', 'left');
        $this->db->join('transport_route', 'transport_route.id = IFNULL(NULLIF(student_session.route_id,0), vehicle_routes.route_id)', 'left');
        $this->db->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('student_session.is_active', 'yes');

        if (!empty($filters['class_id'])) {
            $this->db->where('student_session.class_id', $filters['class_id']);
        }
        if (!empty($filters['section_id'])) {
            $this->db->where('student_session.section_id', $filters['section_id']);
        }
        if (!empty($filters['student_session_id'])) {
            $this->db->where('student_session.id', (int) $filters['student_session_id']);
        }
        if (!empty($filters['search_text'])) {
            $this->db->group_start();
            $this->db->like('students.firstname', $filters['search_text']);
            $this->db->or_like('students.lastname', $filters['search_text']);
            $this->db->or_like('students.admission_no', $filters['search_text']);
            $this->db->or_like('students.guardian_phone', $filters['search_text']);
            $this->db->group_end();
        }

        $this->db->order_by('classes.class', 'asc');
        $this->db->order_by('sections.section', 'asc');
        $this->db->order_by('students.admission_no', 'asc');

        return $this->db->get()->result_array();
    }

    private function getSmartDueFeeRows($student_session_ids)
    {
        $this->db->select('student_fees_master.id, student_fees_master.student_session_id, student_fees_master.is_system, student_fees_master.amount as student_fees_master_amount, fee_groups.name, feetype.code, feetype.type, fee_groups_feetype.amount, fee_groups_feetype.due_date, IFNULL(student_fees_deposite.amount_detail, 0) as amount_detail');
        $this->db->from('student_fees_master');
        $this->db->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_deposite', 'student_fees_deposite.student_fees_master_id = student_fees_master.id and student_fees_deposite.fee_groups_feetype_id = fee_groups_feetype.id', 'left');
        $this->db->where_in('student_fees_master.student_session_id', $student_session_ids);
        $this->db->order_by('student_fees_master.student_session_id', 'asc');
        $this->db->order_by('fee_groups_feetype.due_date', 'asc');

        return $this->db->get()->result();
    }

    private function isTransportFeeRow($fee_row)
    {
        return strtolower(trim($fee_row->name)) == strtolower($this->transport_group)
            || strtolower(trim($fee_row->code)) == strtolower($this->transport_type)
            || strtolower(trim($fee_row->type)) == strtolower($this->transport_type);
    }

    private function parseAmountDetail($amount_detail)
    {
        $payment = array(
            'paid'     => 0,
            'discount' => 0,
            'fine'     => 0,
            'today'    => 0,
        );

        if (empty($amount_detail) || $amount_detail == '0') {
            return $payment;
        }

        $details = json_decode($amount_detail);
        if (!is_object($details) && !is_array($details)) {
            return $payment;
        }

        foreach ($details as $detail) {
            $amount   = isset($detail->amount) ? (float) $detail->amount : 0;
            $discount = isset($detail->amount_discount) ? (float) $detail->amount_discount : 0;
            $fine     = isset($detail->amount_fine) ? (float) $detail->amount_fine : 0;

            $payment['paid']     += $amount;
            $payment['discount'] += $discount;
            $payment['fine']     += $fine;

            if (!empty($detail->date) && $detail->date == date('Y-m-d')) {
                $payment['today'] += ($amount + $fine);
            }
        }

        return $payment;
    }

    private function attachSmartFeeReminderStatus($students)
    {
        if (empty($students) || !$this->db->table_exists('smart_fee_reminder_logs')) {
            return $students;
        }

        $student_session_ids = array();
        foreach ($students as $student) {
            $student_session_ids[] = $student['student_session_id'];
        }

        $this->db->select('student_session_id, channel, status, phone, total_due, transport_due, created_at');
        $this->db->from('smart_fee_reminder_logs');
        $this->db->where_in('student_session_id', $student_session_ids);
        $this->db->order_by('created_at', 'desc');
        $logs = $this->db->get()->result_array();

        $last_logs    = array();
        $counts       = array();
        $today_counts = array();
        foreach ($logs as $log) {
            $student_session_id = $log['student_session_id'];
            if (!isset($counts[$student_session_id])) {
                $counts[$student_session_id]       = 0;
                $today_counts[$student_session_id] = 0;
            }
            $counts[$student_session_id]++;
            if (date('Y-m-d', strtotime($log['created_at'])) == date('Y-m-d')) {
                $today_counts[$student_session_id]++;
            }
            if (!isset($last_logs[$student_session_id])) {
                $last_logs[$student_session_id] = $log;
            }
        }

        foreach ($students as $key => $student) {
            $student_session_id = $student['student_session_id'];
            if (isset($last_logs[$student_session_id])) {
                $students[$key]['last_reminder']  = $last_logs[$student_session_id];
                $students[$key]['reminder_count'] = $counts[$student_session_id];
                $students[$key]['reminder_today'] = $today_counts[$student_session_id];
            }
        }

        return $students;
    }

    private function filterSmartDueStudentsByStatus($students, $status)
    {
        if (empty($status) || $status == 'all') {
            return $students;
        }

        $filtered = array();
        foreach ($students as $student) {
            if ($status == 'due' && $student['total_due'] > 0) {
                $filtered[] = $student;
            } elseif ($status == 'transport_due' && $student['transport_due'] > 0) {
                $filtered[] = $student;
            } elseif ($status == 'missing_transport' && $student['missing_transport']) {
                $filtered[] = $student;
            } elseif ($status == 'unsynced_transport' && $student['expected_transport'] > 0 && !$student['transport_synced']) {
                $filtered[] = $student;
            } elseif ($status == 'paid' && $student['total_due'] <= 0) {
                $filtered[] = $student;
            } elseif ($status == 'overdue_30' && $student['max_due_days'] >= 31) {
                $filtered[] = $student;
            } elseif ($status == 'reminded_today' && $student['reminder_today'] > 0) {
                $filtered[] = $student;
            } elseif ($status == 'not_reminded' && $student['total_due'] > 0 && $student['reminder_count'] == 0) {
                $filtered[] = $student;
            }
        }

        return $filtered;
    }

    private function getSmartDueAging($days)
    {
        $days = (int) $days;
        if ($days >= 31) {
            return array('bucket' => 'age_31_plus', 'label' => '31+ days');
        }
        if ($days >= 8) {
            return array('bucket' => 'age_8_30', 'label' => '8-30 days');
        }
        if ($days >= 1) {
            return array('bucket' => 'age_1_7', 'label' => '1-7 days');
        }

        return array('bucket' => 'current', 'label' => 'Current');
    }

    private function sortSmartDueStudents($a, $b)
    {
        if ($a['max_due_days'] != $b['max_due_days']) {
            return ($a['max_due_days'] > $b['max_due_days']) ? -1 : 1;
        }
        if ($a['total_due'] == $b['total_due']) {
            return 0;
        }

        return ($a['total_due'] > $b['total_due']) ? -1 : 1;
    }

    private function emptySmartDueSummary()
    {
        return array(
            'total_students'       => 0,
            'due_students'         => 0,
            'transport_due_students' => 0,
            'missing_transport'    => 0,
            'unsynced_transport'   => 0,
            'overdue_students'     => 0,
            'total_due'            => 0,
            'fee_due'              => 0,
            'transport_due'        => 0,
            'today_collection'     => 0,
            'expected_transport'   => 0,
            'reminders_today'      => 0,
            'not_reminded'         => 0,
            'age_current_count'    => 0,
            'age_1_7_count'        => 0,
            'age_8_30_count'       => 0,
            'age_31_plus_count'    => 0,
            'age_current_amount'   => 0,
            'age_1_7_amount'       => 0,
            'age_8_30_amount'      => 0,
            'age_31_plus_amount'   => 0,
        );
    }

    private function buildSmartDueSummary($students)
    {
        $summary = $this->emptySmartDueSummary();
        $summary['total_students'] = count($students);

        foreach ($students as $student) {
            $summary['total_due']          += $student['total_due'];
            $summary['fee_due']            += $student['fee_due'];
            $summary['transport_due']      += $student['transport_due'];
            $summary['today_collection']   += $student['today_collection'];
            $summary['expected_transport'] += $student['expected_transport'];
            $summary['reminders_today']    += $student['reminder_today'];

            if ($student['total_due'] > 0) {
                $summary['due_students']++;
                if ($student['reminder_count'] == 0) {
                    $summary['not_reminded']++;
                }
            }
            if ($student['transport_due'] > 0) {
                $summary['transport_due_students']++;
            }
            if ($student['missing_transport']) {
                $summary['missing_transport']++;
            }
            if ($student['expected_transport'] > 0 && !$student['transport_synced']) {
                $summary['unsynced_transport']++;
            }
            if ($student['overdue_count'] > 0) {
                $summary['overdue_students']++;
            }

            if ($student['aging_bucket'] == 'age_31_plus') {
                $summary['age_31_plus_count']++;
                $summary['age_31_plus_amount'] += $student['total_due'];
            } elseif ($student['aging_bucket'] == 'age_8_30') {
                $summary['age_8_30_count']++;
                $summary['age_8_30_amount'] += $student['total_due'];
            } elseif ($student['aging_bucket'] == 'age_1_7') {
                $summary['age_1_7_count']++;
                $summary['age_1_7_amount'] += $student['total_due'];
            } else {
                $summary['age_current_count']++;
                $summary['age_current_amount'] += $student['total_due'];
            }
        }

        return $summary;
    }

    private function buildSmartDueRouteSummary($students)
    {
        $routes = array();
        foreach ($students as $student) {
            $route_key = !empty($student['route_id']) ? $student['route_id'] : 'none';
            if (!isset($routes[$route_key])) {
                $routes[$route_key] = array(
                    'route_title'        => !empty($student['route_title']) ? $student['route_title'] : 'No Route Assigned',
                    'students'           => 0,
                    'expected_transport' => 0,
                    'transport_paid'     => 0,
                    'transport_due'      => 0,
                    'missing_bus'        => 0,
                    'overdue_students'   => 0,
                );
            }

            $routes[$route_key]['students']++;
            $routes[$route_key]['expected_transport'] += $student['expected_transport'];
            $routes[$route_key]['transport_paid']     += $student['transport_paid'];
            $routes[$route_key]['transport_due']      += $student['transport_due'];
            if (empty($student['vehroute_id'])) {
                $routes[$route_key]['missing_bus']++;
            }
            if ($student['max_due_days'] >= 31) {
                $routes[$route_key]['overdue_students']++;
            }
        }

        return array_values($routes);
    }

    public function addPreviousBal($student_data, $due_date)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);
        $fee_group_exists = $this->feegroup_model->checkGroupExistsByName($this->balance_group);
        $fee_type_exists  = $this->feetype_model->checkFeetypeByName($this->balance_type);
        $fee_group_id     = 0;
        $fee_type_id      = 0;
        if (!$fee_group_exists) {
            $this->db->insert('fee_groups', array('name' => $this->balance_group, 'is_system' => 1));
            $fee_group_id = $this->db->insert_id();
        } else {
            $fee_group_id = $fee_group_exists->id;
        }

        if (!$fee_type_exists) {
            $this->db->insert('feetype', array('type' => $this->balance_type, 'code' => $this->balance_type, 'is_system' => 1));
            $fee_type_id = $this->db->insert_id();
        } else {
            $fee_type_id = $fee_type_exists->id;
        }
        $to_be_insert = array(
            'session_id'           => $this->current_session,
            'fee_groups_id'        => $fee_group_id,
            'feetype_id'           => $fee_type_id,
            'fee_session_group_id' => 0,
            'due_date'             => $due_date,
        );
        $parentid = $this->feesessiongroup_model->group_exists($to_be_insert['fee_groups_id']);

        $to_be_insert['fee_session_group_id'] = $parentid;

        $session_group_exists = $this->feesessiongroup_model->checkExists($to_be_insert);
        if (!$session_group_exists) {
            $this->db->insert('fee_groups_feetype', $to_be_insert);
        } else {
            $this->db->where('id', $session_group_exists);
            $this->db->update('fee_groups_feetype', $to_be_insert);
        }
        $student_list = array();
        if (isset($student_data) && !empty($student_data)) {

            $total_rec = count($student_data);
            for ($i = 0; $i < $total_rec; $i++) {
                $student_list[]                           = $student_data[$i]['student_session_id'];
                $student_data[$i]['id']                   = 0;
                $student_data[$i]['fee_session_group_id'] = $parentid;
            }
            $check_insert_feemaster = $this->selectInArray($parentid, $student_list);
            if (!empty($check_insert_feemaster)) {
                $insert_new_student = array();
                foreach ($student_data as $student_key => $student_value) {
                    $student_data[$student_key]['id'] = $this->findValueExists($check_insert_feemaster, $student_value['student_session_id']);
                    if ($student_data[$student_key]['id'] == 0) {
                        $insert_new_student[] = $student_data[$student_key];
                        unset($student_data[$student_key]);
                    }
                }

                if (!empty($insert_new_student)) {
                    $this->db->insert_batch('student_fees_master', $insert_new_student);
                }
                $this->db->update_batch('student_fees_master', $student_data, 'id');
            } else {
                $this->db->insert_batch('student_fees_master', $student_data);
            }
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function findValueExists($array, $find)
    {
        $id = 0;
        foreach ($array as $x => $x_value) {
            if ($x_value->student_session_id == $find) {
                return $x_value->id;
            }

        }
        return $id;
    }

    public function selectInArray($fee_session_groups, $student_session_array)
    {

        $this->db->where('fee_session_group_id', $fee_session_groups);
        $this->db->where_in('student_session_id', $student_session_array);
        $q      = $this->db->get('student_fees_master');
        $result = $q->result();
        return $result;
    }

    public function delete($fee_session_groups, $array)
    {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('fee_session_group_id', $fee_session_groups);
        $this->db->where_in('student_session_id', $array);
        $this->db->delete('student_fees_master');
		$message      = DELETE_RECORD_CONSTANT." On  student fees master ".$fee_session_groups;
        $action       = "Delete";
        $record_id    = $fee_session_groups;
        $this->log($message, $record_id, $action);
		//======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /*Optional*/
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
        //return $return_value;
        }
    }

    public function getBalanceMasterRecord($group_name, $student_session_array)
    {
        $sql = "select * from student_fees_master where student_session_id in $student_session_array and fee_session_group_id=(SELECT id FROM `fee_session_groups` where fee_groups_id=(SELECT id FROM `fee_groups` WHERE name=" . "'" . $group_name . "'" . ") and session_id=$this->current_session)";

        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }

    public function getStudentFees($student_session_id)
    {
        $sql= "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
               
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }
     
     
        return $result;
    }

    public function getFeeCardStudentByAdmissionNo($admission_no)
    {
        $this->db->select('students.id as student_id, students.admission_no, students.firstname, students.lastname, students.father_name, students.mobileno, students.father_phone, students.guardian_phone, student_session.id as student_session_id, student_session.session_id, classes.class, sections.section, sessions.session');
        $this->db->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('sessions', 'sessions.id = student_session.session_id', 'left');
        $this->db->where('students.admission_no', trim($admission_no));
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_session.id', 'DESC');
        return $this->db->get()->row_array();
    }

    public function getStudentFeeCard($student_session_id)
    {
        $this->db->select('student_fees_master.id as student_fees_master_id, student_fees_master.is_system, student_fees_master.amount as student_fees_master_amount, fee_groups.name as fee_group_name, fee_groups.is_system as fee_group_is_system, feetype.type as fee_type, feetype.code as fee_code, fee_groups_feetype.id as fee_groups_feetype_id, fee_groups_feetype.amount, fee_groups_feetype.due_date, IFNULL(student_fees_deposite.id, 0) as student_fees_deposite_id, IFNULL(student_fees_deposite.amount_detail, 0) as amount_detail');
        $this->db->from('student_fees_master');
        $this->db->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_deposite', 'student_fees_deposite.student_fees_master_id = student_fees_master.id and student_fees_deposite.fee_groups_feetype_id = fee_groups_feetype.id', 'left');
        $this->db->where('student_fees_master.student_session_id', (int) $student_session_id);
        $this->db->order_by('fee_groups_feetype.due_date', 'ASC');
        $this->db->order_by('fee_groups_feetype.id', 'ASC');
        $fee_rows = $this->db->get()->result_array();

        $summary = array();
        $transactions = array();
        $totals = array(
            'fee_amount'    => 0,
            'tuition_paid'  => 0,
            'old_paid'      => 0,
            'bus_paid'      => 0,
            'remain'        => 0,
            'discount'      => 0,
            'fine'          => 0,
            'paid'          => 0,
            'received'      => 0,
        );

        foreach ($fee_rows as $row) {
            $fee_title = trim($row['fee_type']);
            if ($fee_title === '') {
                $fee_title = trim($row['fee_group_name']);
            }

            $fee_amount = !empty($row['is_system']) ? (float) $row['student_fees_master_amount'] : (float) $row['amount'];
            $payments = $this->decodeFeeCardPayments($row['amount_detail']);
            $bucket = $this->feeCardBucket($row);

            $paid = 0;
            $discount = 0;
            $fine = 0;
            foreach ($payments as $inv_no => $payment) {
                $amount = isset($payment['amount']) ? (float) $payment['amount'] : 0;
                $amount_discount = isset($payment['amount_discount']) ? (float) $payment['amount_discount'] : 0;
                $amount_fine = isset($payment['amount_fine']) ? (float) $payment['amount_fine'] : 0;
                $paid += $amount;
                $discount += $amount_discount;
                $fine += $amount_fine;

                $transactions[] = array(
                    'receipt_no'   => !empty($payment['receipt_number']) ? $payment['receipt_number'] : ($row['student_fees_deposite_id'] . '/' . $inv_no),
                    'date'         => !empty($payment['date']) ? $payment['date'] : '',
                    'fee_title'    => $fee_title,
                    'paid'         => $amount,
                    'discount'     => $amount_discount,
                    'fine'         => $amount_fine,
                    'payment_mode' => !empty($payment['payment_mode']) ? $payment['payment_mode'] : '',
                    'cheque_no'    => !empty($payment['transaction_id']) ? $payment['transaction_id'] : (!empty($payment['bank_details']) ? $payment['bank_details'] : ''),
                    'remark'       => $this->cleanFeeCardRemark(!empty($payment['description']) ? $payment['description'] : ''),
                    'bucket'       => $bucket,
                );
            }

            $remain = max(0, $fee_amount - ($paid + $discount));
            $summary[] = array(
                'fee_head'     => $fee_title,
                'fee_amount'   => $fee_amount,
                'tuition_paid' => $bucket == 'tuition' ? $paid : 0,
                'old_paid'     => $bucket == 'old' ? $paid : 0,
                'bus_paid'     => $bucket == 'bus' ? $paid : 0,
                'remain'       => $remain,
            );

            $totals['fee_amount'] += $fee_amount;
            $totals['paid'] += $paid;
            $totals['discount'] += $discount;
            $totals['fine'] += $fine;
            $totals['remain'] += $remain;
            if ($bucket == 'bus') {
                $totals['bus_paid'] += $paid;
            } elseif ($bucket == 'old') {
                $totals['old_paid'] += $paid;
            } else {
                $totals['tuition_paid'] += $paid;
            }
        }

        usort($transactions, array($this, 'sortFeeCardTransactions'));
        $totals['received'] = $totals['paid'] + $totals['fine'] - $totals['discount'];

        return array(
            'summary'      => $summary,
            'transactions' => $transactions,
            'totals'       => $totals,
        );
    }

    private function decodeFeeCardPayments($amount_detail)
    {
        if (empty($amount_detail) || $amount_detail == '0') {
            return array();
        }

        $payments = json_decode($amount_detail, true);
        if (!is_array($payments)) {
            return array();
        }

        return $payments;
    }

    private function feeCardBucket($row)
    {
        $text = strtolower(trim($row['fee_group_name'] . ' ' . $row['fee_type'] . ' ' . $row['fee_code']));
        if (strpos($text, 'transport') !== false || strpos($text, 'bus') !== false) {
            return 'bus';
        }
        if (strpos($text, 'old') !== false || strpos($text, 'previous') !== false || strpos($text, 'arrear') !== false || strpos($text, 'carry') !== false || strpos($text, 'balance') !== false) {
            return 'old';
        }

        return 'tuition';
    }

    private function cleanFeeCardRemark($description)
    {
        $description = trim($description);
        if ($description === '') {
            return '';
        }

        $description = preg_replace('/Collected By:.*/i', '', $description);
        return trim($description);
    }

    private function sortFeeCardTransactions($a, $b)
    {
        $date_a = !empty($a['date']) ? strtotime($a['date']) : 0;
        $date_b = !empty($b['date']) ? strtotime($b['date']) : 0;
        if ($date_a == $date_b) {
            return strcmp((string) $a['receipt_no'], (string) $b['receipt_no']);
        }

        return $date_a < $date_b ? -1 : 1;
    }

    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id)
    {
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.due_date ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getDueFeeByFeeSessionGroupFeetype($fee_session_groups_id, $student_fees_master_id, $fee_groups_feetype_id)
    {

        $sql = "SELECT student_fees_master.id,student_fees_master.is_system,student_fees_master.student_session_id,student_fees_master.fee_session_group_id,student_fees_master.amount as `student_fees_master_amount`,fee_groups_feetype.id as `fee_groups_feetype_id`,students.firstname,students.admission_no,students.lastname,student_session.class_id,classes.class,sections.section,students.guardian_name,students.father_name,student_session.section_id,student_session.student_id,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id INNER JOIN student_session on student_session.id= student_fees_master.student_session_id INNER JOIN classes on classes.id= student_session.class_id INNER JOIN sections on sections.id= student_session.section_id INNER JOIN students on students.id=student_session.student_id  WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " and fee_groups_feetype.id= " . $fee_groups_feetype_id;
   
        $query = $this->db->query($sql);
        return $query->row();
    }
    
    /**
     * Generate next receipt number
     * Generates continuous receipt numbers starting from 10001
     */
    private function getNextReceiptNumber() {
        $max_receipt = 0;

        if ($this->db->field_exists('receipt_number', 'student_fees_deposite')) {
            $this->db->select('MAX(CAST(receipt_number AS UNSIGNED)) as max_receipt');
            $result = $this->db->get('student_fees_deposite')->row();
            if ($result && !empty($result->max_receipt)) {
                $max_receipt = max($max_receipt, (int) $result->max_receipt);
            }
        }

        $this->db->select('amount_detail');
        $this->db->where('amount_detail IS NOT NULL', null, false);
        $this->db->where('amount_detail !=', '');
        $this->db->where('amount_detail !=', '0');
        $rows = $this->db->get('student_fees_deposite')->result();
        foreach ($rows as $row) {
            $details = json_decode($row->amount_detail, true);
            if (!is_array($details)) {
                continue;
            }
            foreach ($details as $detail) {
                if (!empty($detail['receipt_number']) && is_numeric($detail['receipt_number'])) {
                    $max_receipt = max($max_receipt, (int) $detail['receipt_number']);
                }
            }
        }

        if ($max_receipt == 0) {
            return '10001';
        }

        return (string) ($max_receipt + 1);
    }

    public function getFeesByReceiptNumber($receipt_number)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`,`fee_groups`.`description`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $query = $this->db->get();
        $results = array();

        foreach ($query->result() as $row) {
            $details = json_decode($row->amount_detail, true);
            if (!is_array($details)) {
                continue;
            }
            foreach ($details as $sub_invoice_id => $detail) {
                if (isset($detail['receipt_number']) && (string) $detail['receipt_number'] === (string) $receipt_number) {
                    $results[] = array(
                        'fee_record'      => $row,
                        'sub_invoice_id'  => $sub_invoice_id,
                        'payment_detail'  => (object) $detail,
                    );
                }
            }
        }

        return $results;
    }

    public function getSharedReceiptNumberFromFeeArray($feearray)
    {
        $receipt_numbers = array();

        foreach ($feearray as $feeList) {
            if (empty($feeList->amount_detail)) {
                continue;
            }
            $deposits = json_decode($feeList->amount_detail);
            if (!is_object($deposits) || empty((array) $deposits)) {
                continue;
            }
            $keys   = array_keys((array) $deposits);
            $latest = $deposits->{max($keys)};
            if (!empty($latest->receipt_number)) {
                $receipt_numbers[] = $latest->receipt_number;
            }
        }

        if (empty($receipt_numbers)) {
            return null;
        }

        $unique = array_unique($receipt_numbers);
        if (count($unique) === 1) {
            return reset($unique);
        }

        return implode(', ', $unique);
    }

    public function getLatestPaymentDetailFromFeeArray($feearray)
    {
        foreach ($feearray as $feeList) {
            if (empty($feeList->amount_detail)) {
                continue;
            }
            $deposits = json_decode($feeList->amount_detail);
            if (!is_object($deposits) || empty((array) $deposits)) {
                continue;
            }
            $keys = array_keys((array) $deposits);
            return $deposits->{max($keys)};
        }

        return null;
    }

    public function getReceiptGroupsFromFeeArray($feearray)
    {
        $groups = array();

        foreach ($feearray as $feeList) {
            if (empty($feeList->amount_detail)) {
                continue;
            }

            $deposits = json_decode($feeList->amount_detail);
            if (!is_object($deposits)) {
                continue;
            }

            foreach ($deposits as $deposit) {
                $receipt_no = !empty($deposit->receipt_number)
                    ? $deposit->receipt_number
                    : ($feeList->student_fees_deposite_id . '/' . $deposit->inv_no);

                if (!isset($groups[$receipt_no])) {
                    $groups[$receipt_no] = array(
                        'receipt_number' => $receipt_no,
                        'payment_mode'   => isset($deposit->payment_mode) ? $deposit->payment_mode : '',
                        'transaction_id' => isset($deposit->transaction_id) ? $deposit->transaction_id : '',
                        'bank_details'   => isset($deposit->bank_details) ? $deposit->bank_details : '',
                        'payment_date'   => isset($deposit->date) ? $deposit->date : date('Y-m-d'),
                        'items'          => array(),
                        'total_paid'     => 0,
                        'total_discount' => 0,
                        'total_fine'     => 0,
                        'remarks'        => array(),
                    );
                }

                $groups[$receipt_no]['items'][] = array(
                    'feeList' => $feeList,
                    'deposit' => $deposit,
                );
                $groups[$receipt_no]['total_paid']     += (float) $deposit->amount;
                $groups[$receipt_no]['total_discount'] += (float) $deposit->amount_discount;
                $groups[$receipt_no]['total_fine']     += (float) $deposit->amount_fine;

                if (!empty($deposit->description)) {
                    $desc_clean = trim(strtok($deposit->description, '('));
                    if ($desc_clean !== '') {
                        $groups[$receipt_no]['remarks'][mb_strtolower($desc_clean)] = $desc_clean;
                    }
                }
            }
        }

        uasort($groups, function ($a, $b) {
            if (is_numeric($a['receipt_number']) && is_numeric($b['receipt_number'])) {
                return (int) $a['receipt_number'] - (int) $b['receipt_number'];
            }
            return strcmp($a['receipt_number'], $b['receipt_number']);
        });

        foreach ($groups as &$group) {
            $group['remark'] = implode(' | ', array_values($group['remarks']));
            unset($group['remarks']);
        }
        unset($group);

        return array_values($groups);
    }

    public function getStudentTotalFeeBalance($student_session_id)
    {
        $student_due_fee = $this->getStudentFees($student_session_id);
        $total_balance   = 0;

        if (empty($student_due_fee)) {
            return $total_balance;
        }

        foreach ($student_due_fee as $fee) {
            if (empty($fee->fees)) {
                continue;
            }

            foreach ($fee->fees as $fee_value) {
                $fee_paid     = 0;
                $fee_discount = 0;
                $due_amount   = $fee_value->amount;

                if (!empty($fee_value->is_system) && isset($fee_value->student_fees_master_amount)) {
                    $due_amount = $fee_value->student_fees_master_amount;
                }

                if (!empty($fee_value->amount_detail)) {
                    $fee_deposits = json_decode($fee_value->amount_detail);
                    if (is_object($fee_deposits)) {
                        foreach ($fee_deposits as $fee_deposits_value) {
                            $fee_paid     += (float) $fee_deposits_value->amount;
                            $fee_discount += (float) $fee_deposits_value->amount_discount;
                        }
                    }
                }

                $total_balance += $due_amount - ($fee_paid + $fee_discount);
            }
        }

        return $total_balance;
    }
 
    public function fee_deposit($data, $send_to, $student_fees_discount_id =null)
    {
        $this->db->trans_start();
        $receipt_number = $this->getNextReceiptNumber();
        $data['amount_detail']['receipt_number'] = $receipt_number;

        if (!empty($data['transaction_id'])) {
            $data['amount_detail']['transaction_id'] = $data['transaction_id'];
        }
        if (!empty($data['bank_details'])) {
            $data['amount_detail']['bank_details'] = $data['bank_details'];
        }

        unset($data['receipt_number']);

        $this->db->where('student_fees_master_id', $data['student_fees_master_id']);
        $this->db->where('fee_groups_feetype_id', $data['fee_groups_feetype_id']);
        $q = $this->db->get('student_fees_deposite');
        if ($q->num_rows() > 0) {
            $desc = $data['amount_detail']['description'];
            $row = $q->row();
            $this->db->where('id', $row->id);
            $a                               = json_decode($row->amount_detail, true);
            $inv_no                          = max(array_keys($a)) + 1;
            $data['amount_detail']['inv_no'] = $inv_no;
            $a[$inv_no]                      = $data['amount_detail'];
            $data['amount_detail']           = json_encode($a);
            $this->db->update('student_fees_deposite', $data);

            if ($student_fees_discount_id != null) {
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $receipt_number));
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                return false;
            }

            $this->postAccountingFeeReceipt($row->id, $inv_no);

            return json_encode(array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no, 'receipt_number' => $receipt_number));
        } else {
            $data['amount_detail']['inv_no'] = 1;
            $desc                            = $data['amount_detail']['description'];
            $data['amount_detail']           = json_encode(array('1' => $data['amount_detail']));
            $this->db->insert('student_fees_deposite', $data);
            $inserted_id = $this->db->insert_id();
            if ($student_fees_discount_id != null) {
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $receipt_number));
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === false) {
                return false;
            }

            $this->postAccountingFeeReceipt($inserted_id, 1);

            return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1, 'receipt_number' => $receipt_number));
        }
    }

 public function get_feesreceived_by(){
      $result= $this->db->select('CONCAT_WS(" ",staff.name,staff.surname) as name, staff.employee_id,staff.id')->from('staff')->join('staff_roles','staff.id=staff_roles.staff_id')->where('staff.is_active','1')->where_in('staff_roles.role_id',array('1','3','7'))->get()->result_array();
      $data = array();
      foreach ($result as $key => $value) {
          $data[$value['id']]=$value['name']." (".$value['employee_id'].")";
      }
      return $data;

 
 }  

 public function getFeeCollectionReport($start_date, $end_date,$received_by=null,$group=null)
    {

        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_session.session_id', $this->current_session);
        //$this->db->where('student_fees_deposite.id !=',65);
        $this->db->order_by('student_fees_deposite.id');
       
 
        $query        = $this->db->get();
        $result_value = $query->result();
  //echo $this->db->last_query();die;
        $return_array = array();
        if (!empty($result_value)) {
             $st_date = strtotime($start_date);
            $ed_date  = strtotime($end_date);
            foreach ($result_value as $key => $value) {
               if($received_by!=null){

                $return = $this->findObjectByCollectId($value, $st_date, $ed_date,$received_by);
               }else{

                $return = $this->findObjectById($value, $st_date, $ed_date);

               }
          
                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                      
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['receipt_number']         = isset($r_value->receipt_number) ? $r_value->receipt_number : '';
                        $a['received_by']            = $r_value->received_by;
                        if(isset($r_value->received_by)){

                        $a['received_by']            = $r_value->received_by;
                        $a['received_byname']        = $this->staff_model->get_StaffNameById($r_value->received_by);

                        }else{

                       $a['received_by']            = '';
                        $a['received_byname']        = array('name'=>'','employee_id'=>'','id'=>'');
                       }
                       
                        $return_array[]              = $a;
                      
                    }
                }
                
            }
          
        }

        return $return_array;
    }

    public function getFeeBetweenDate($start_date, $end_date)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');

        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');

        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();
        //echo $this->db->last_query();die;
        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
               //  print_r($value);die;
                $return = $this->findObjectById($value, $st_date, $ed_date);

                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;

                        $return_array[]              = $a;
                    }
                }
            }
        }

        return $return_array;
    }




    public function getDepositAmountBetweenDate($start_date, $end_date)
    {

        $this->db->select('`student_fees_deposite`.*')->from('student_fees_deposite');
        $this->db->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id = student_fees_master.student_session_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();

        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
                $return = $this->findObjectById($value, $st_date, $ed_date);

                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a                    = array();
                        $a['amount']          = $r_value->amount;
                        $a['date']            = $r_value->date;
                        $a['amount_discount'] = $r_value->amount_discount;
                        $a['amount_fine']     = $r_value->amount_fine;
                        $a['description']     = $r_value->description;
                        $a['payment_mode']    = $r_value->payment_mode;
                        $a['inv_no']          = $r_value->inv_no;
                        $return_array[]       = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function findObjectAmount($array, $st_date, $ed_date)
    {

        $ar     = json_decode($array->amount_detail);
        $array  = array();
        $amount = 0;
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if ($row_value->date == $find) {

                    $array[] = $row_value;
                }
            }
        }
        return $array;
    }

    public function findObjectById($array, $st_date, $ed_date)
    {

        $ar    = json_decode($array->amount_detail);
       
        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if($row_value->date == $find) {
                    $array[] = $row_value;
                }
            }
        } 

        return $array;

    }

     public function findObjectByCollectId($array, $st_date, $ed_date,$receivedBy)
    {

        $ar    = json_decode($array->amount_detail);
    
        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                 if(isset($row_value->received_by)){
                if($row_value->date == $find && $row_value->received_by==$receivedBy) {
                    $array[] = $row_value;
                }
            }
            }
        }

        return $array;

    }


    public function getFeeByInvoice($invoice_id, $sub_invoice_id)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`,`fee_groups`.`description`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');

        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');

        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_fees_deposite.id', $invoice_id);
        $q = $this->db->get();

        if ($q->num_rows() > 0) {
            $result = $q->row();
            $res    = json_decode($result->amount_detail);
            $a      = (array) $res;

            foreach ($a as $key => $value) {
                if ($key == $sub_invoice_id) {

                    return $result;
                }
            }
        }

        return false;
    }

    public function studentDeposit($data)
    {
        $sql = "SELECT fee_groups.is_system,student_fees_master.amount as `student_fees_master_amount`, fee_groups.name as `fee_group_name`,feetype.code as `fee_type_code`,fee_groups_feetype.amount,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,fee_groups_feetype.due_date,IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` from student_fees_master
               INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id
              INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_groups_id=fee_session_groups.fee_groups_id
              INNER JOIN fee_groups on fee_groups_feetype.fee_groups_id=fee_groups.id
              INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
         LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.id =" . $data['student_fees_master_id'] . " and fee_groups_feetype.id =" . $data['fee_groups_feetype_id'];
        $query = $this->db->query($sql);

        return $query->row();
    }

    public function getPreviousStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }

    public function fee_deposit_collections($data)
    {
        if (empty($data)) {
            return false;
        }

        $this->db->trans_start();
        $receipt_number = $this->getNextReceiptNumber();
        $accounting_items = array();

        foreach ($data as $d_key => $d_value) {
            $data[$d_key]['amount_detail']['receipt_number'] = $receipt_number;

            if (!empty($data[$d_key]['transaction_id'])) {
                $data[$d_key]['amount_detail']['transaction_id'] = $data[$d_key]['transaction_id'];
            }
            if (!empty($data[$d_key]['bank_details'])) {
                $data[$d_key]['amount_detail']['bank_details'] = $data[$d_key]['bank_details'];
            }

            unset($data[$d_key]['receipt_number']);

            $this->db->where('student_fees_master_id', $data[$d_key]['student_fees_master_id']);
            $this->db->where('fee_groups_feetype_id', $data[$d_key]['fee_groups_feetype_id']);
            $q = $this->db->get('student_fees_deposite');
            if ($q->num_rows() > 0) {
                $row = $q->row();
                $this->db->where('id', $row->id);
                $a                               = json_decode($row->amount_detail, true);
                $inv_no                          = max(array_keys($a)) + 1;
                $data[$d_key]['amount_detail']['inv_no'] = $inv_no;
                $a[$inv_no]                      = $data[$d_key]['amount_detail'];
                $data[$d_key]['amount_detail']   = json_encode($a);

                $this->db->update('student_fees_deposite', $data[$d_key]);
                $accounting_items[] = array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no);
            } else {
                $data[$d_key]['amount_detail']['inv_no'] = 1;
                $data[$d_key]['amount_detail']           = json_encode(array('1' => $data[$d_key]['amount_detail']));

                $this->db->insert('student_fees_deposite', $data[$d_key]);
                $accounting_items[] = array('invoice_id' => $this->db->insert_id(), 'sub_invoice_id' => 1);
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            return false;
        }

        $this->postAccountingFeeReceiptCollection($receipt_number, $accounting_items);

        return json_encode(array('receipt_number' => $receipt_number, 'status' => 'success'));
    }

    private function postAccountingFeeReceipt($invoice_id, $sub_invoice_id)
    {
        if (!$this->db->table_exists('account_vouchers')) {
            return false;
        }

        $this->load->model('accounting_model');
        return $this->accounting_model->postFeeReceiptVoucher($invoice_id, $sub_invoice_id);
    }

    private function postAccountingFeeReceiptCollection($receipt_number, $items)
    {
        if (!$this->db->table_exists('account_vouchers')) {
            return false;
        }

        $this->load->model('accounting_model');
        return $this->accounting_model->postFeeReceiptVoucherBatch($receipt_number, $items);
    }

    public function findOnlineObjectById($array, $st_date, $ed_date)
    {

        $ar    = json_decode($array->amount_detail);
       // echo "</pre>";
       // print_r($ar);
       // echo "<pre>";
        $mode = array('Cheque','Cash','DD');
        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if($row_value->date == $find ) {
                    if(!in_array($row_value->payment_mode, $mode, TRUE)){
                        $array[] = $row_value;
                    }
                    
                }
            }
        }
//die;
        return $array;

    }

    public function getOnlineFeeCollectionReport($start_date, $end_date){

         $this->db->select('`student_fees_deposite`.*,students.firstname,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');

        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id');
//$this->db->limit(0, 80); 

       

        $query        = $this->db->get();
        $result_value = $query->result();
       
        $return_array = array();
        if (!empty($result_value)) {
             $st_date = strtotime($start_date);
            $ed_date  = strtotime($end_date);
            foreach ($result_value as $key => $value) {
             $return = $this->findOnlineObjectById($value, $st_date, $ed_date);                           
                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['receipt_number']         = isset($r_value->receipt_number) ? $r_value->receipt_number : '';
                        $a['received_by']            = $r_value->received_by;
                        $a['received_byname']        = $this->staff_model->get_StaffNameById($r_value->received_by);
                        $return_array[]              = $a;
                    }
                }
                
            }
          
        }

        return $return_array;
    }

     public function getFeesAwaiting($start_date,$end_date)
    {
       $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` inner  join student_session on student_fees_master.student_session_id=student_session.id INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id where date_format(fee_groups_feetype.due_date,'%Y-%m-%d') between '".$start_date."' and '".$end_date."'    order by fee_groups_feetype.due_date asc";
//and student_session.session_id='".$this->current_session."'
        $query  = $this->db->query($sql);
        $result = $query->result();

        return $result;
    }

}
