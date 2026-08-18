<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Webhooks extends CI_Controller
{
    private $whatsapp_verify_token;
    private $whatsapp_api_version;
    private $whatsapp_phone_number_id;
    private $whatsapp_access_token;

	public function __construct()
	{
		parent::__construct();
        $this->config->load('whatsapp', true);
        $whatsapp_config = $this->config->item('whatsapp');
        $this->whatsapp_verify_token    = isset($whatsapp_config['whatsapp_verify_token']) ? $whatsapp_config['whatsapp_verify_token'] : 'jspr_school_verify_2026';
        $this->whatsapp_api_version     = isset($whatsapp_config['whatsapp_api_version']) ? $whatsapp_config['whatsapp_api_version'] : 'v25.0';
        $this->whatsapp_phone_number_id = isset($whatsapp_config['whatsapp_phone_number_id']) ? $whatsapp_config['whatsapp_phone_number_id'] : '';
        $this->whatsapp_access_token    = isset($whatsapp_config['whatsapp_access_token']) ? $whatsapp_config['whatsapp_access_token'] : '';
	}

    public function whatsapp()
    {
        if ($this->input->method(true) === 'GET') {
            return $this->verify_whatsapp_webhook();
        }

        if ($this->input->method(true) !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => false, 'message' => 'Method not allowed')));
        }

        $payload = file_get_contents('php://input');
        $this->log_whatsapp('incoming', $payload);

        $data = json_decode($payload, true);
        if (empty($data['entry'])) {
            return $this->json_ok();
        }

        foreach ($data['entry'] as $entry) {
            if (empty($entry['changes'])) {
                continue;
            }

            foreach ($entry['changes'] as $change) {
                $value = isset($change['value']) ? $change['value'] : array();
                if (empty($value['messages'])) {
                    continue;
                }

                foreach ($value['messages'] as $message) {
                    $from = isset($message['from']) ? $message['from'] : '';
                    $text = '';
                    if (isset($message['text']['body'])) {
                        $text = trim($message['text']['body']);
                    } elseif (isset($message['button']['text'])) {
                        $text = trim($message['button']['text']);
                    }

                    $reply = $this->build_parent_reply($from, $text);
                    if ($reply !== '') {
                        $this->send_whatsapp_text($from, $reply);
                    }
                }
            }
        }

        return $this->json_ok();
    }

    private function verify_whatsapp_webhook()
    {
        $mode      = $this->input->get('hub_mode', true);
        $token     = $this->input->get('hub_verify_token', true);
        $challenge = $this->input->get('hub_challenge', true);

        if ($mode === null) {
            $mode = $this->input->get('hub.mode', true);
        }
        if ($token === null) {
            $token = $this->input->get('hub.verify_token', true);
        }
        if ($challenge === null) {
            $challenge = $this->input->get('hub.challenge', true);
        }

        if ($mode === 'subscribe' && hash_equals($this->whatsapp_verify_token, (string) $token)) {
            return $this->output
                ->set_status_header(200)
                ->set_content_type('text/plain')
                ->set_output((string) $challenge);
        }

        $this->log_whatsapp('verify_failed', json_encode(array('mode' => $mode, 'token' => $token)));

        return $this->output
            ->set_status_header(403)
            ->set_content_type('text/plain')
            ->set_output('Forbidden');
    }

    private function build_parent_reply($from, $text)
    {
        $students = $this->find_students_by_phone($from);
        $clean_text = strtolower(trim($text));

        if (empty($students)) {
            return "Namaste. Is WhatsApp number se koi active student record linked nahi mila.\n\nKripya school office se apna registered mobile number update karwayein.";
        }

        if ($clean_text === '' || in_array($clean_text, array('hi', 'hello', 'menu', 'start', 'namaste'), true)) {
            return $this->build_menu_message($students);
        }

        if (in_array($clean_text, array('1', 'fee', 'fees', 'fee due'), true)) {
            return $this->build_fee_message($students);
        }

        if (in_array($clean_text, array('2', 'attendance'), true)) {
            return "Attendance summary option ready hai. Isme next step me student attendance table se live summary connect hogi.";
        }

        if (in_array($clean_text, array('3', 'homework'), true)) {
            return "Homework option ready hai. Isme next step me latest homework list connect hogi.";
        }

        return "Kripya valid option bhejein:\n1. Fee Due\n2. Attendance\n3. Homework\n\nMenu dobara dekhne ke liye Hello likhein.";
    }

    private function build_menu_message($students)
    {
        $lines = array('Namaste, School ERP WhatsApp Assistant me swagat hai.');
        $lines[] = '';
        $lines[] = 'Linked student(s):';
        foreach ($students as $index => $student) {
            $name = trim($student->firstname . ' ' . $student->lastname);
            $lines[] = ($index + 1) . '. ' . $name . ' - Class ' . $student->class . ' (' . $student->section . ')';
        }
        $lines[] = '';
        $lines[] = 'Option bhejein:';
        $lines[] = '1. Fee Due';
        $lines[] = '2. Attendance';
        $lines[] = '3. Homework';

        return implode("\n", $lines);
    }

    private function build_fee_message($students)
    {
        $lines = array('Fee Due Summary');
        foreach ($students as $student) {
            $name = trim($student->firstname . ' ' . $student->lastname);
            $due = $this->get_student_due_amount($student->student_session_id);
            $lines[] = '';
            $lines[] = $name . ' - Class ' . $student->class . ' (' . $student->section . ')';
            $lines[] = 'Admission No: ' . $student->admission_no;
            $lines[] = 'Current Due: Rs ' . number_format($due, 2);
        }

        return implode("\n", $lines);
    }

    private function find_students_by_phone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        $last10 = substr($digits, -10);

        if ($last10 === '') {
            return array();
        }

        $current_session = $this->setting_model->getCurrentSession();

        $this->db->select('students.id, students.admission_no, students.firstname, students.lastname, students.mobileno, students.father_phone, students.mother_phone, students.guardian_phone, student_session.id as student_session_id, classes.class, sections.section');
        $this->db->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
        $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
        $this->db->where('students.is_active', 'yes');
        if (!empty($current_session)) {
            $this->db->where('student_session.session_id', $current_session);
        }
        $this->db->group_start();
        $this->db->like('students.mobileno', $last10, 'before');
        $this->db->or_like('students.father_phone', $last10, 'before');
        $this->db->or_like('students.mother_phone', $last10, 'before');
        $this->db->or_like('students.guardian_phone', $last10, 'before');
        $this->db->group_end();
        $this->db->order_by('students.firstname', 'ASC');

        return $this->db->get()->result();
    }

    private function get_student_due_amount($student_session_id)
    {
        $total_due = 0;

        if (!$this->db->table_exists('student_fees_master') || !$this->db->table_exists('fee_groups_feetype')) {
            return $total_due;
        }

        $this->db->select('fee_groups_feetype.id as fee_type_id, fee_groups_feetype.amount, student_fees_deposite.amount_detail');
        $this->db->from('student_fees_master');
        $this->db->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id');
        $this->db->join('student_fees_deposite', 'student_fees_deposite.student_fees_master_id = student_fees_master.id AND student_fees_deposite.fee_groups_feetype_id = fee_groups_feetype.id', 'left');
        $this->db->where('student_fees_master.student_session_id', $student_session_id);
        $rows = $this->db->get()->result();

        $fee_heads = array();
        foreach ($rows as $row) {
            if (!isset($fee_heads[$row->fee_type_id])) {
                $fee_heads[$row->fee_type_id] = array(
                    'amount' => (float) $row->amount,
                    'paid'   => 0,
                );
            }

            $paid = 0;
            $details = json_decode($row->amount_detail, true);
            if (is_array($details)) {
                foreach ($details as $detail) {
                    $paid += (float) (isset($detail['amount']) ? $detail['amount'] : 0);
                    $paid += (float) (isset($detail['amount_discount']) ? $detail['amount_discount'] : 0);
                }
            }
            $fee_heads[$row->fee_type_id]['paid'] += $paid;
        }

        foreach ($fee_heads as $fee_head) {
            $total_due += max(0, $fee_head['amount'] - $fee_head['paid']);
        }

        return $total_due;
    }

    private function send_whatsapp_text($to, $message)
    {
        if ($this->whatsapp_access_token === '' || $this->whatsapp_phone_number_id === '') {
            $this->log_whatsapp('reply_skipped', 'Missing WhatsApp access token or phone number id. Reply: ' . $message);
            return false;
        }

        $url = 'https://graph.facebook.com/' . $this->whatsapp_api_version . '/' . $this->whatsapp_phone_number_id . '/messages';
        $payload = array(
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'text',
            'text'              => array('preview_url' => false, 'body' => $message),
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $this->whatsapp_access_token,
            'Content-Type: application/json',
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $this->log_whatsapp('reply_status_' . $status, $error !== '' ? $error : $response);

        return $status >= 200 && $status < 300;
    }

    private function json_ok()
    {
        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => true)));
    }

    private function log_whatsapp($type, $message)
    {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $type . ' ' . $message . PHP_EOL;
        @file_put_contents(APPPATH . 'logs/whatsapp_webhook_' . date('Y-m-d') . '.log', $line, FILE_APPEND);
    }

	public function insta_webhook(){
		$insta_webhook = $this->paymentsetting_model->insta_webhooksalt();
		
		$data = $_POST;
$mac_provided = $data['mac'];  // Get the MAC from the POST data
unset($data['mac']);  // Remove the MAC key from the data.
$ver = explode('.', phpversion());
$major = (int) $ver[0];
$minor = (int) $ver[1];
if($major >= 5 and $minor >= 4){
     ksort($data, SORT_STRING | SORT_FLAG_CASE);
}
else{
     uksort($data, 'strcasecmp');
}
// You can get the 'salt' from Instamojo's developers page(make sure to log in first): https://www.instamojo.com/developers
// Pass the 'salt' without <>
$mac_calculated = hash_hmac("sha1", implode("|", $data), "$insta_webhook->salt");
if($mac_provided == $mac_calculated){
    if($data['status'] == "Credit"){
        // Payment was successful, mark it as successful in your database.
        // You can acess payment_request_id, purpose etc here. 
    }
    else{
        // Payment was unsuccessful, mark it as failed in your database.
        // You can acess payment_request_id, purpose etc here.
    }
}
else{
    echo "MAC mismatch";
}
	}
}
