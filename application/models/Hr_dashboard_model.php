<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Hr_dashboard_model extends CI_Model
{
    public function get_dashboard_data($attendance_date, $payroll_month, $payroll_year)
    {
        $data = array();
        $data['active_staff'] = $this->get_active_staff_count();
        $data['attendance'] = $this->get_attendance_summary($attendance_date, $data['active_staff']);
        $data['approved_leave'] = $this->get_approved_leave_count($attendance_date);
        $data['pending_leave'] = $this->get_pending_leave_count();
        $data['payroll'] = $this->get_payroll_summary($payroll_month, $payroll_year, $data['active_staff']);
        $data['departments'] = $this->get_department_distribution();
        $data['data_quality'] = $this->get_data_quality_summary();
        $data['attendance_exceptions'] = $this->get_attendance_exceptions($attendance_date);
        $data['pending_leave_requests'] = $this->get_pending_leave_requests();
        $data['payroll_readiness'] = $this->get_payroll_readiness($payroll_month, $payroll_year);

        return $data;
    }

    private function get_active_staff_count()
    {
        return (int) $this->db->where('is_active', 1)->count_all_results('staff');
    }

    private function get_attendance_summary($date, $active_staff)
    {
        $sql = "SELECT sat.type, COUNT(DISTINCT s.id) AS total
                FROM staff_attendance_type sat
                LEFT JOIN staff_attendance sa
                    ON sa.staff_attendance_type_id = sat.id
                    AND sa.date = ?
                    AND sa.is_active = 1
                LEFT JOIN staff s ON s.id = sa.staff_id AND s.is_active = 1
                WHERE sat.is_active = 'yes'
                GROUP BY sat.id, sat.type
                ORDER BY sat.id";
        $rows = $this->db->query($sql, array($date))->result_array();
        $summary = array(
            'Present' => 0,
            'Late' => 0,
            'Absent' => 0,
            'Half Day' => 0,
            'Holiday' => 0,
            'marked' => 0,
            'unmarked' => 0,
        );

        foreach ($rows as $row) {
            $summary[$row['type']] = (int) $row['total'];
            $summary['marked'] += (int) $row['total'];
        }

        $summary['unmarked'] = max(0, (int) $active_staff - $summary['marked']);
        return $summary;
    }

    private function get_approved_leave_count($date)
    {
        $sql = "SELECT COUNT(DISTINCT staff_id) AS total
                FROM staff_leave_request
                WHERE LOWER(status) IN ('approve', 'approved')
                  AND leave_from <= ? AND leave_to >= ?";
        $row = $this->db->query($sql, array($date, $date))->row_array();
        return isset($row['total']) ? (int) $row['total'] : 0;
    }

    private function get_pending_leave_count()
    {
        $sql = "SELECT COUNT(*) AS total FROM staff_leave_request
                WHERE LOWER(status) IN ('pending', 'waiting')";
        $row = $this->db->query($sql)->row_array();
        return isset($row['total']) ? (int) $row['total'] : 0;
    }

    private function get_payroll_summary($month, $year, $active_staff)
    {
        $sql = "SELECT COUNT(DISTINCT staff_id) AS generated_count,
                       COUNT(DISTINCT CASE WHEN LOWER(status) = 'paid' THEN staff_id END) AS paid,
                       COALESCE(SUM(net_salary), 0) AS net_total,
                       COALESCE(SUM(leave_deduction), 0) AS leave_deduction
                FROM staff_payslip
                WHERE month = ? AND year = ?";
        $row = $this->db->query($sql, array($month, $year))->row_array();
        $generated = isset($row['generated_count']) ? (int) $row['generated_count'] : 0;

        return array(
            'generated' => $generated,
            'paid' => isset($row['paid']) ? (int) $row['paid'] : 0,
            'pending' => max(0, (int) $active_staff - $generated),
            'net_total' => isset($row['net_total']) ? (float) $row['net_total'] : 0,
            'leave_deduction' => isset($row['leave_deduction']) ? (float) $row['leave_deduction'] : 0,
        );
    }

    private function get_department_distribution()
    {
        $sql = "SELECT COALESCE(NULLIF(TRIM(d.department_name), ''), 'Not Assigned') AS department_name,
                       COUNT(s.id) AS total
                FROM staff s
                LEFT JOIN department d ON d.id = s.department
                WHERE s.is_active = 1
                GROUP BY d.id, d.department_name
                ORDER BY total DESC, department_name ASC";
        return $this->db->query($sql)->result_array();
    }

    private function get_data_quality_summary()
    {
        $sql = "SELECT
                    SUM(CASE WHEN COALESCE(TRIM(bank_account_no), '') = ''
                                  OR COALESCE(TRIM(bank_name), '') = ''
                                  OR COALESCE(TRIM(ifsc_code), '') = '' THEN 1 ELSE 0 END) AS bank_missing,
                    SUM(CASE WHEN COALESCE(CAST(basic_salary AS DECIMAL(12,2)), 0) <= 0 THEN 1 ELSE 0 END) AS salary_missing,
                    SUM(CASE WHEN COALESCE(TRIM(contact_no), '') = '' THEN 1 ELSE 0 END) AS contact_missing,
                    SUM(CASE WHEN COALESCE(TRIM(email), '') = '' THEN 1 ELSE 0 END) AS email_missing,
                    SUM(CASE WHEN date_of_joining IS NULL OR YEAR(date_of_joining) = 0 THEN 1 ELSE 0 END) AS joining_missing
                FROM staff WHERE is_active = 1";
        $row = $this->db->query($sql)->row_array();

        return array(
            'bank_missing' => (int) $row['bank_missing'],
            'salary_missing' => (int) $row['salary_missing'],
            'contact_missing' => (int) $row['contact_missing'],
            'email_missing' => (int) $row['email_missing'],
            'joining_missing' => (int) $row['joining_missing'],
        );
    }

    private function get_attendance_exceptions($date)
    {
        $sql = "SELECT s.id, s.employee_id, s.name, s.surname, d.department_name,
                       sat.type AS attendance_type, sa.remark
                FROM staff_attendance sa
                INNER JOIN staff s ON s.id = sa.staff_id AND s.is_active = 1
                INNER JOIN staff_attendance_type sat ON sat.id = sa.staff_attendance_type_id
                LEFT JOIN department d ON d.id = s.department
                WHERE sa.date = ? AND sa.is_active = 1
                  AND LOWER(sat.type) IN ('absent', 'late', 'half day')
                ORDER BY FIELD(LOWER(sat.type), 'absent', 'half day', 'late'), s.name, s.surname
                LIMIT 20";
        return $this->db->query($sql, array($date))->result_array();
    }

    private function get_pending_leave_requests()
    {
        $sql = "SELECT slr.id, slr.leave_from, slr.leave_to, slr.leave_days,
                       slr.employee_remark, s.employee_id, s.name, s.surname
                FROM staff_leave_request slr
                INNER JOIN staff s ON s.id = slr.staff_id AND s.is_active = 1
                WHERE LOWER(slr.status) IN ('pending', 'waiting')
                ORDER BY slr.date ASC, slr.id ASC
                LIMIT 10";
        return $this->db->query($sql)->result_array();
    }

    private function get_payroll_readiness($month, $year)
    {
        $sql = "SELECT s.id, s.employee_id, s.name, s.surname, s.basic_salary,
                       s.bank_name, s.bank_account_no, s.ifsc_code,
                       CASE WHEN sp.staff_id IS NULL THEN 0 ELSE 1 END AS payroll_generated,
                       COALESCE(sp.status, '') AS payroll_status
                FROM staff s
                LEFT JOIN (
                    SELECT staff_id, MAX(status) AS status
                    FROM staff_payslip
                    WHERE month = ? AND year = ?
                    GROUP BY staff_id
                ) sp ON sp.staff_id = s.id
                WHERE s.is_active = 1
                  AND (
                    COALESCE(CAST(s.basic_salary AS DECIMAL(12,2)), 0) <= 0
                    OR COALESCE(TRIM(s.bank_account_no), '') = ''
                    OR COALESCE(TRIM(s.bank_name), '') = ''
                    OR COALESCE(TRIM(s.ifsc_code), '') = ''
                    OR sp.staff_id IS NULL
                  )
                ORDER BY payroll_generated ASC, s.name ASC, s.surname ASC
                LIMIT 20";
        return $this->db->query($sql, array($month, $year))->result_array();
    }
}
