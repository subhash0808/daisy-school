<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Sms_Controller.php';

class Dashboard extends Sms_Controller
{
    public function index()
    {
        $this->require_login('admin');

        $stats = $this->db->query("
            SELECT
              (SELECT COUNT(*) FROM sms_students WHERE is_active=1) AS total_students,
              (SELECT COUNT(*) FROM sms_fee_invoices WHERE status IN ('Unpaid','PartiallyPaid')) AS pending_invoices,
              (SELECT IFNULL(SUM(amount),0) FROM sms_fee_payments WHERE paid_on = CURDATE()) AS today_collection,
              (SELECT COUNT(*) FROM sms_attendance WHERE att_date = CURDATE()) AS today_attendance_marked
        ")->row_array();

        $data = [
            'sms_title' => 'Dashboard - SMS v1',
            'stats' => $stats ?: [
                'total_students' => 0,
                'pending_invoices' => 0,
                'today_collection' => 0,
                'today_attendance_marked' => 0,
            ],
        ];

        $this->render('sms/admin/dashboard', $data);
    }
}

