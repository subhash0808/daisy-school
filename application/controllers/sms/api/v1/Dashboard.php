<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $this->load->database();
        $stats = $this->db->query("
            SELECT
              (SELECT COUNT(*) FROM sms_students WHERE is_active=1) AS total_students,
              (SELECT COUNT(*) FROM sms_fee_invoices WHERE status IN ('Unpaid','PartiallyPaid')) AS pending_invoices,
              (SELECT IFNULL(SUM(amount),0) FROM sms_fee_payments WHERE paid_on = CURDATE()) AS today_collection,
              (SELECT COUNT(*) FROM sms_attendance WHERE att_date = CURDATE()) AS today_attendance_marked
        ")->row_array();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'ok', 'data' => $stats]));
    }
}

