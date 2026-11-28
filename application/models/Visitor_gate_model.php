<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor_gate_model extends MY_Model
{
    private $settings_table = 'visitor_gate_settings';
    private $passes_table = 'visitor_gate_passes';

    public function get_settings()
    {
        return $this->db->where('id', 1)->get($this->settings_table)->row_array();
    }

    public function save_settings(array $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $exists = $this->db->where('id', 1)->count_all_results($this->settings_table) > 0;
        if ($exists) {
            return $this->db->where('id', 1)->update($this->settings_table, $data);
        }

        $data['id'] = 1;
        $data['created_at'] = $data['updated_at'];
        return $this->db->insert($this->settings_table, $data);
    }

    public function ensure_public_token()
    {
        $settings = $this->get_settings();
        if (!empty($settings['public_token'])) {
            return $settings['public_token'];
        }

        $token = bin2hex(random_bytes(32));
        $this->save_settings(array('public_token' => $token));
        return $token;
    }

    public function public_settings($token)
    {
        return $this->db
            ->where('public_token', $token)
            ->where('is_enabled', 1)
            ->get($this->settings_table)
            ->row_array();
    }

    public function find_current_student($admission_no)
    {
        $session_id = (int) $this->setting_model->getCurrentSession();

        return $this->db
            ->select("students.id AS student_id, student_session.id AS student_session_id, students.admission_no, CONCAT_WS(' ', students.firstname, students.lastname) AS student_name, classes.class, sections.section", false)
            ->from('students')
            ->join('student_session', 'student_session.student_id = students.id')
            ->join('classes', 'classes.id = student_session.class_id')
            ->join('sections', 'sections.id = student_session.section_id')
            ->where('student_session.session_id', $session_id)
            ->where('students.admission_no', trim($admission_no))
            ->where('students.is_active', 'yes')
            ->order_by('student_session.id', 'DESC')
            ->limit(1)
            ->get()
            ->row_array();
    }

    public function get_current_classes()
    {
        $session_id = (int) $this->setting_model->getCurrentSession();

        return $this->db
            ->distinct()
            ->select('classes.id, classes.class')
            ->from('student_session')
            ->join('students', 'students.id = student_session.student_id')
            ->join('classes', 'classes.id = student_session.class_id')
            ->where('student_session.session_id', $session_id)
            ->where('students.is_active', 'yes')
            ->order_by('classes.id', 'ASC')
            ->get()
            ->result_array();
    }

    public function search_current_students($class_id, $student_name, $limit = 20)
    {
        $session_id = (int) $this->setting_model->getCurrentSession();

        return $this->db
            ->select("students.admission_no, CONCAT_WS(' ', students.firstname, students.lastname) AS student_name, classes.class, sections.section", false)
            ->from('students')
            ->join('student_session', 'student_session.student_id = students.id')
            ->join('classes', 'classes.id = student_session.class_id')
            ->join('sections', 'sections.id = student_session.section_id')
            ->where('student_session.session_id', $session_id)
            ->where('student_session.class_id', (int) $class_id)
            ->where('students.is_active', 'yes')
            ->group_start()
                ->like('students.firstname', $student_name)
                ->or_like('students.lastname', $student_name)
                ->or_like("CONCAT_WS(' ', students.firstname, students.lastname)", $student_name, 'both', false)
            ->group_end()
            ->order_by('students.firstname', 'ASC')
            ->order_by('students.lastname', 'ASC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    public function create_pass(array $data)
    {
        $now = date('Y-m-d H:i:s');
        $data['pass_no'] = 'VG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $data['public_token'] = bin2hex(random_bytes(32));
        $data['created_at'] = $now;
        $data['updated_at'] = $now;

        $this->db->insert($this->passes_table, $data);
        if ($this->db->affected_rows() !== 1) {
            return false;
        }

        return $this->get_by_id($this->db->insert_id());
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get($this->passes_table)->row_array();
    }

    public function get_by_public_token($token)
    {
        return $this->db->where('public_token', $token)->get($this->passes_table)->row_array();
    }

    public function get_report(array $filters = array())
    {
        $this->db->from($this->passes_table);
        $this->apply_filters($filters);
        return $this->db->order_by('visit_datetime', 'DESC')->order_by('id', 'DESC')->get()->result_array();
    }

    public function get_summary(array $filters = array())
    {
        $this->db->select("COUNT(*) AS total, SUM(status = 'pending') AS pending, SUM(status = 'inside') AS inside_count, SUM(status = 'checked_out') AS checked_out", false)
            ->from($this->passes_table);
        $this->apply_filters($filters);
        $row = $this->db->get()->row_array();

        return array(
            'total' => (int) ($row['total'] ?? 0),
            'pending' => (int) ($row['pending'] ?? 0),
            'inside' => (int) ($row['inside_count'] ?? 0),
            'checked_out' => (int) ($row['checked_out'] ?? 0),
        );
    }

    private function apply_filters(array $filters)
    {
        if (!empty($filters['from_date'])) {
            $this->db->where('visit_datetime >=', $filters['from_date'] . ' 00:00:00');
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('visit_datetime <=', $filters['to_date'] . ' 23:59:59');
        }
        if (!empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        if (!empty($filters['keyword'])) {
            $keyword = trim($filters['keyword']);
            $this->db->group_start()
                ->like('pass_no', $keyword)
                ->or_like('admission_no', $keyword)
                ->or_like('student_name', $keyword)
                ->or_like('visitor_name', $keyword)
                ->or_like('contact_no', $keyword)
                ->group_end();
        }
    }

    public function transition($id, $action, $actor_id, $reason = '')
    {
        $map = array(
            'approve' => array('from' => array('pending'), 'status' => 'approved', 'fields' => array('approved_by', 'approved_at')),
            'checkin' => array('from' => array('pending', 'approved'), 'status' => 'inside', 'fields' => array('checked_in_by', 'checked_in_at')),
            'checkout' => array('from' => array('inside'), 'status' => 'checked_out', 'fields' => array('checked_out_by', 'checked_out_at')),
            'reject' => array('from' => array('pending', 'approved'), 'status' => 'rejected', 'fields' => array('rejected_by', 'rejected_at')),
        );

        if (!isset($map[$action])) {
            return false;
        }

        $rule = $map[$action];
        $now = date('Y-m-d H:i:s');
        $data = array(
            'status' => $rule['status'],
            $rule['fields'][0] => (int) $actor_id,
            $rule['fields'][1] => $now,
            'updated_at' => $now,
        );
        if ($action === 'checkin') {
            $data['approved_by'] = (int) $actor_id;
            $data['approved_at'] = $now;
        }
        if ($action === 'reject') {
            $data['rejection_reason'] = trim($reason);
        }

        $this->db->where('id', (int) $id)->where_in('status', $rule['from'])->update($this->passes_table, $data);
        return $this->db->affected_rows() === 1;
    }

    public function allow_request($ip_hash, $action, $limit, $window_seconds)
    {
        $now = date('Y-m-d H:i:s');
        $row = $this->db
            ->where('ip_hash', $ip_hash)
            ->where('action_name', $action)
            ->get('visitor_gate_rate_limits')
            ->row_array();

        if (!$row || strtotime($row['window_started_at']) <= (time() - $window_seconds)) {
            $data = array(
                'ip_hash' => $ip_hash,
                'action_name' => $action,
                'window_started_at' => $now,
                'attempts' => 1,
                'updated_at' => $now,
            );
            $this->db->replace('visitor_gate_rate_limits', $data);
            return true;
        }

        if ((int) $row['attempts'] >= (int) $limit) {
            return false;
        }

        $this->db
            ->where('ip_hash', $ip_hash)
            ->where('action_name', $action)
            ->set('attempts', 'attempts + 1', false)
            ->set('updated_at', $now)
            ->update('visitor_gate_rate_limits');
        return true;
    }
}
