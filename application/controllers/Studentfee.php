<?php
 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Studentfee extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->search_type = $this->config->item('search_type');
		$this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')){
            access_denied();
        }

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/index');
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeSearch', $data);
        $this->load->view('layout/footer', $data);

    }

    public function feecard()
    {
        if (!$this->rbac->hasPrivilege('fees_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feecard');

        $admission_no = trim($this->input->get('admission_no'));
        $data['title']        = 'Fees Card';
        $data['admission_no'] = $admission_no;
        $data['student']      = array();
        $data['fee_card']     = array();
        $data['amount_words'] = '';
        $data['setting']      = $this->setting_model->getSetting();

        if ($admission_no !== '') {
            $student = $this->studentfeemaster_model->getFeeCardStudentByAdmissionNo($admission_no);
            if (!empty($student)) {
                $this->studentfeemaster_model->syncTransportFee($student['student_session_id']);
                $data['student']      = $student;
                $data['fee_card']     = $this->studentfeemaster_model->getStudentFeeCard($student['student_session_id']);
                $data['amount_words'] = $this->amountInWords((int) round($data['fee_card']['totals']['received']));
            } else {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Student not found for this Scholar / Admission No.</div>');
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/fees_card', $data);
        $this->load->view('layout/footer', $data);
    }

     public function collection_report()
    {

        
     if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $data['collect_by']=$this->studentfeemaster_model->get_feesreceived_by();

        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by'] = $this->customlib->get_groupby();
       
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');
       
        if(isset($_POST['search_type']) && $_POST['search_type']!=''){

          $dates=$this->customlib->get_betweendate($_POST['search_type']);
          $data['search_type']=$_POST['search_type'];

        }else{

          $dates=$this->customlib->get_betweendate('this_year');
          $data['search_type']=''; 
           
        }

        if(isset($_POST['collect_by']) && $_POST['collect_by']!=''){

            $data['received_by']=$received_by=$_POST['collect_by'];

        }else{

            $data['received_by']=$received_by='';

        }

        if(isset($_POST['group']) && $_POST['group']!=''){

            $data['group_byid']=$group=$_POST['group'];

        }else{

            $data['group_byid']=$group='';
        }
        
        $collect_by=array();
        $collection=array();
        $start_date=date('Y-m-d',strtotime($dates['from_date']));
        $end_date=date('Y-m-d',strtotime($dates['to_date']));
         $data['collectlist']=$this->studentfeemaster_model->getFeeCollectionReport($start_date,$end_date);
        
        

        $this->form_validation->set_rules('search_type', $this->lang->line('search')." ".$this->lang->line('type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('collect_by', $this->lang->line('collect')." ".$this->lang->line('by'), 'trim|xss_clean');
        $this->form_validation->set_rules('group', $this->lang->line('group')." ".$this->lang->line('by'), 'trim|required|xss_clean');
  
       
        if ($this->form_validation->run() == false) {

        $data['results']=array();
       

        }else{

       $data['results']=$this->aggregateCollectionByReceipt($this->studentfeemaster_model->getFeeCollectionReport($start_date,$end_date,$received_by,$group));  

        if($group!=''){

         if($group=='class'){

            $group_by='class_id';

         }elseif($group=='collection'){

            $group_by='received_by';

         }elseif($group=='mode'){

            $group_by='payment_mode';

         }

        foreach($data['results'] as $key => $value) {


            $collection[$value[$group_by]][]=$value;
            

        } 
 
        }else{

          $s=0;
          foreach($data['results'] as $key => $value) {

            $collection[$s++]=array($value);
            

        }  

        }

        $data['results']=$collection;
       

        }
        
     
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/collection_report', $data);
        $this->load->view('layout/footer', $data);
    }

    private function aggregateCollectionByReceipt($results)
    {
        $collection = array();

        if (empty($results)) {
            return $collection;
        }

        foreach ($results as $row) {
            $detail_row = $row;
            $receipt_no = !empty($row['receipt_number']) ? $row['receipt_number'] : ($row['id'] . "/" . $row['inv_no']);
            $amount = isset($row['amount']) ? (float) $row['amount'] : 0;
            $discount = isset($row['amount_discount']) ? (float) $row['amount_discount'] : 0;
            $fine = isset($row['amount_fine']) ? (float) $row['amount_fine'] : 0;

            if (!empty($row['receipt_number'])) {
                $key = 'receipt|' . $receipt_no . '|' . $row['payment_mode'] . '|' . $row['date'] . '|' . $row['student_id'];
            } else {
                $key = 'legacy|' . $row['student_id'] . '|' . $row['date'] . '|' . $row['payment_mode'] . '|' . $row['description'] . '|' . $row['received_by'];
            }

            if (!isset($collection[$key])) {
                $row['receipt_no'] = $receipt_no;
                $row['amount'] = 0;
                $row['amount_discount'] = 0;
                $row['amount_fine'] = 0;
                $row['items'] = array();
                $collection[$key] = $row;
            }

            $collection[$key]['amount'] += $amount;
            $collection[$key]['amount_discount'] += $discount;
            $collection[$key]['amount_fine'] += $fine;
            $collection[$key]['items'][] = $detail_row;
        }

        return array_values($collection);
    }

    public function pdf()
    {
        $this->load->helper('pdf_helper');
    }

    public function search()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']     = 'Student Search';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $button            = $this->input->post('search');
		$data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
		$data['sch_setting']        = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $resultlist         = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $resultlist         = $this->student_model->searchFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentfeeSearch', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function feesearch()
    {
        if (!$this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch');
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $feesessiongroup   = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $data['fees_group']="";
        if(isset($_POST['feegroup_id']) && $_POST['feegroup_id']!=''){
            $data['fees_group']=$_POST['feegroup_id'];
        }

        $this->form_validation->set_rules('feegroup_id', $this->lang->line('fee_group'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id             = $this->input->post('feegroup_id');
            $feegroup                = explode("-", $feegroup_id);
            $feegroup_id             = $feegroup[0];
            $fee_groups_feetype_id   = $feegroup[1];
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $student_due_fee         = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                    $amt_due                                                  = $student_due_fee_value['amount'];
                    $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
                    $student_due_fee[$student_due_fee_key]['amount_fine']     = 0;
                    $a                                                        = json_decode($student_due_fee_value['amount_detail']);
                    if (!empty($a)) {
                        $amount          = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        foreach ($a as $a_key => $a_value) {
                            $amount          = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine     = $amount_fine + $a_value->amount_fine;
                        }
                        if ($amt_due <= $amount) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount;
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
                        }
                    }
                }
            }
 
            $data['student_due_fee'] = $student_due_fee;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function reportbyname()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportbyname');
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;

        if ($this->input->server('REQUEST_METHOD') == "GET") {

            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByName', $data);
            $this->load->view('layout/footer', $data);

        } else {

            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);

            } else {

                $data['student_due_fee']      = array();
                $class_id                     = $this->input->post('class_id');
                $section_id                   = $this->input->post('section_id');
                $student_id                   = $this->input->post('student_id');
                $student                      = $this->student_model->get($student_id);
                $data['student']              = $student;
                $student_due_fee              = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
                $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
                $data['student_discount_fee'] = $student_discount_fee;
                $data['student_due_fee']      = $student_due_fee;
                $data['class_id']             = $class_id;
                $data['section_id']           = $section_id;
                $data['student_id']           = $student_id;
                $category                     = $this->category_model->get();
                $data['categorylist']         = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function reportbyclass()
    {
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $student_fees_array      = array();
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $student_result          = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['student_due_fee'] = array();
            if (!empty($student_result)) {
                foreach ($student_result as $key => $student) {
                    $student_array                      = array();
                    $student_array['student_detail']    = $student;
                    $student_session_id                 = $student['student_session_id'];
                    $student_id                         = $student['id'];
                    $student_due_fee                    = $this->studentfee_model->getDueFeeBystudentSection($class_id, $section_id, $student_session_id);
                    $student_array['fee_detail']        = $student_due_fee;
                    $student_fees_array[$student['id']] = $student_array;
                }
            }
            $data['class_id']           = $class_id;
            $data['section_id']         = $section_id;
            $data['student_fees_array'] = $student_fees_array;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']      = 'studentfee List';
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteFee()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_delete')) {
            access_denied();
        }
        $invoice_id  = $this->input->post('main_invoice');
        $sub_invoice = $this->input->post('sub_invoice');
        if (!empty($invoice_id)) {
            $this->studentfee_model->remove($invoice_id, $sub_invoice);
        }
        $array = array('status' => 'success', 'result' => 'success');
       echo json_encode($array);
    }

    public function deleteStudentDiscount()
    {

        $discount_id = $this->input->post('discount_id');
        if (!empty($discount_id)) {
            $data = array('id' => $discount_id, 'status' => 'assigned', 'payment_id' => "");
            $this->feediscount_model->updateStudentDiscount($data);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function getcollectfee()
    {
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $data['account_bank_ledgers'] = $this->getAccountBankLedgers();
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);

        $fees_array = array();
        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id         = $value->fee_master_id;
            $fee_session_group_id  = $value->fee_session_group_id;
            $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[]          = $feeList;
        }
        $data['feearray'] = $fees_array;
        $result           = array(
            'view' => $this->load->view('studentfee/getcollectfee', $data, true),
        );

        $this->output->set_output(json_encode($result));

    }

    public function addfee($id)
    {
        $diagnose_fee_page = ((int) $id === 2070);
        if ($diagnose_fee_page) {
            $request_context = array(
                'student_session_id' => (int) $id,
                'uri'                => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
                'host'               => isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '',
                'https'              => isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : '',
                'forwarded_proto'    => isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? $_SERVER['HTTP_X_FORWARDED_PROTO'] : '',
                'base_url'           => base_url(),
            );
            log_message('error', '[FEE_PAGE_2070] request ' . json_encode($request_context));
            register_shutdown_function(function () {
                $last_error = error_get_last();
                if ($last_error !== null && in_array($last_error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR), true)) {
                    log_message('error', '[FEE_PAGE_2070] fatal ' . json_encode($last_error));
                }
            });
        }

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_add')) {
            access_denied();
        }
        $data['title']   = 'Student Detail';

        $this->studentfeemaster_model->syncTransportFee($id);
        $student         = $this->student_model->getByStudentSession($id);
        $data['student'] = $student;

        $student_due_fee = $this->studentfeemaster_model->getStudentFees($id);
      
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($id);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        $data['account_bank_ledgers'] = $this->getAccountBankLedgers();

        if ($diagnose_fee_page) {
            $fee_item_count = 0;
            foreach ($student_due_fee as $fee_group) {
                $fee_item_count += isset($fee_group->fees) && is_array($fee_group->fees) ? count($fee_group->fees) : 0;
            }
            log_message('error', '[FEE_PAGE_2070] data_ready ' . json_encode(array(
                'student_id'         => isset($student['student_id']) ? $student['student_id'] : (isset($student['id']) ? $student['id'] : null),
                'admission_no'       => isset($student['admission_no']) ? $student['admission_no'] : '',
                'class_id'           => isset($student['class_id']) ? $student['class_id'] : null,
                'section_id'         => isset($student['section_id']) ? $student['section_id'] : null,
                'fee_group_count'    => is_array($student_due_fee) ? count($student_due_fee) : 0,
                'fee_item_count'     => $fee_item_count,
                'class_section_count'=> is_array($class_section) ? count($class_section) : 0,
                'sidebar_students'   => is_array($studentlistbysection) ? count($studentlistbysection) : 0,
                'memory_bytes'       => memory_get_usage(true),
            )));
        }
  
        if ($diagnose_fee_page) {
            log_message('error', '[FEE_PAGE_2070] render_header_start');
        }
        $this->load->view('layout/header', $data);
        if ($diagnose_fee_page) {
            log_message('error', '[FEE_PAGE_2070] render_header_done');
            log_message('error', '[FEE_PAGE_2070] render_body_start');
        }
        $this->load->view('studentfee/studentAddfee', $data);
        if ($diagnose_fee_page) {
            log_message('error', '[FEE_PAGE_2070] render_body_done');
            log_message('error', '[FEE_PAGE_2070] render_footer_start');
        }
        $this->load->view('layout/footer', $data);
        if ($diagnose_fee_page) {
            log_message('error', '[FEE_PAGE_2070] render_footer_done');
        }
    }

    private function amountInWords($number)
    {
        $number = (int) $number;
        if ($number === 0) {
            return 'Zero Only';
        }

        $words = array(
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
            50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety',
        );

        $convert_two_digits = function ($num) use ($words) {
            if ($num < 21) {
                return $words[$num];
            }

            $ten = ((int) ($num / 10)) * 10;
            $unit = $num % 10;
            return trim($words[$ten] . ' ' . $words[$unit]);
        };

        $convert_three_digits = function ($num) use ($words, $convert_two_digits) {
            $result = '';
            if ($num >= 100) {
                $result .= $words[(int) ($num / 100)] . ' Hundred ';
                $num = $num % 100;
            }
            if ($num > 0) {
                $result .= $convert_two_digits($num);
            }

            return trim($result);
        };

        $parts = array();
        $crore = (int) ($number / 10000000);
        if ($crore > 0) {
            $parts[] = $convert_three_digits($crore) . ' Crore';
            $number = $number % 10000000;
        }
        $lakh = (int) ($number / 100000);
        if ($lakh > 0) {
            $parts[] = $convert_three_digits($lakh) . ' Lakh';
            $number = $number % 100000;
        }
        $thousand = (int) ($number / 1000);
        if ($thousand > 0) {
            $parts[] = $convert_three_digits($thousand) . ' Thousand';
            $number = $number % 1000;
        }
        if ($number > 0) {
            $parts[] = $convert_three_digits($number);
        }

        return trim(implode(' ', $parts)) . ' Only';
    }

    public function deleteTransportFee()
    {
        $id = $this->input->post('feeid');
        $this->studenttransportfee_model->remove($id);
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function delete($id)
    {
        $data['title'] = 'studentfee List';
        $this->studentfee_model->remove($id);
        redirect('studentfee/index');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Add studentfee';
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">'.$this->lang->line('success_message').'</div>');
            redirect('studentfee/index');
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_edit')) {
            access_denied();
        }
        $data['title']      = 'Edit studentfees';
        $data['id']         = $id;
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id'       => $id,
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">'.$this->lang->line('update_message').'</div>');
            redirect('studentfee/index');
        }
    }

    public function addstudentfee()
    {

        $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|callback_check_deposit');
        $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'amount'                 => form_error('amount'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
                'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'amount_discount'        => form_error('amount_discount'),
                'amount_fine'            => form_error('amount_fine'),
                'payment_mode'           => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $staff_record=$this->staff_model->get($this->customlib->getStaffID());
           
            $collected_by             = " Collected By: " . $this->customlib->getAdminSessionUserName()."(". $staff_record['employee_id'].")";
            $student_fees_discount_id = $this->input->post('student_fees_discount_id');
            $payment_mode = $this->input->post('payment_mode');

            if ($payment_mode == 'OnlinePay' && (trim((string) $this->input->post('transaction_id')) == '' || trim((string) $this->input->post('bank_details')) == '')) {
                $array = array(
                    'status' => 'fail',
                    'error'  => array(
                        'transaction_id' => trim((string) $this->input->post('transaction_id')) == '' ? 'Transaction ID is required for online payment.' : '',
                        'bank_details'   => trim((string) $this->input->post('bank_details')) == '' ? 'Bank details are required for online payment.' : '',
                    ),
                );
                echo json_encode($array);
                return;
            }

            $account_bank_ledger_id = (int) $this->input->post('account_bank_ledger_id');
            if (!$this->isCashPaymentMode($payment_mode) && !$this->isValidAccountBankLedger($account_bank_ledger_id)) {
                $array = array(
                    'status' => 'fail',
                    'error'  => array(
                        'account_bank_ledger_id' => 'Please select school bank account for cheque/online payment.',
                    ),
                );
                echo json_encode($array);
                return;
            }
             
            $json_array               = array(
                'amount'          => $this->input->post('amount'),
                'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'amount_discount' => $this->input->post('amount_discount'),
                'amount_fine'     => $this->input->post('amount_fine'),
                'description'     => $this->input->post('description') . $collected_by,
                'payment_mode'    => $payment_mode,
                'received_by'    => $staff_record['id'],
            );
            
            // Add transaction ID and bank details when provided
            if ($this->input->post('transaction_id')) {
                $json_array['transaction_id'] = $this->input->post('transaction_id');
            }
            if ($this->input->post('bank_details')) {
                $json_array['bank_details'] = $this->input->post('bank_details');
            }
            if (!$this->isCashPaymentMode($payment_mode) && $account_bank_ledger_id > 0) {
                $json_array['account_bank_ledger_id'] = $account_bank_ledger_id;
            }
            
            $data = array(
                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
                'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id'),
                'amount_detail'          => $json_array,
                'transaction_id'         => $this->input->post('transaction_id'),
                'bank_details'           => $this->input->post('bank_details'),
            );

            $send_to     = $this->input->post('guardian_phone');
            $email       = $this->input->post('guardian_email');
            $parent_app_key       = $this->input->post('parent_app_key');
            $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
            $mailsms_array=$this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));

              $mailsms_array->invoice = $inserted_id;
              $mailsms_array->contact_no= $send_to;
              $mailsms_array->email = $email;
              $mailsms_array->parent_app_key = $parent_app_key;

            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

            $array = array('status' => 'success', 'error' => '');
            echo json_encode($array);
        }
    }

     public function printFeesByName()
    {
        $data = array('payment' => "0");
        $record              = $this->input->post('data');
        $invoice_id          = $this->input->post('main_invoice');
        $sub_invoice_id      = $this->input->post('sub_invoice');
        $student_session_id  = $this->input->post('student_session_id');
        $total_balance_amount = $this->input->post('total_balance_amount');
        $mobileno             = $this->input->post('mobileno');
        $father_phone         = $this->input->post('father_phone');
       
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $student             = $this->studentsession_model->searchStudentsBySession($student_session_id);
        if (empty($father_phone) && !empty($student)) {
            if (is_array($student) && !empty($student['father_phone'])) {
                $father_phone = $student['father_phone'];
            } elseif (is_object($student) && !empty($student->father_phone)) {
                $father_phone = $student->father_phone;
            }
        }

        $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        $data['total_balance_amount'] = $total_balance_amount;
        $data['mobileno']      = $mobileno;
        $data['father_phone']  = $father_phone;
        $data['student']        = $student;
        $data['sub_invoice_id'] = $sub_invoice_id;
        $data['feeList']        = $fee_record;

        if (!empty($fee_record) && !empty($fee_record->amount_detail)) {
            $amount_detail = json_decode($fee_record->amount_detail);
            $record = isset($amount_detail->{$sub_invoice_id}) ? $amount_detail->{$sub_invoice_id} : null;
            if ($record) {
                $data['receipt_number'] = !empty($record->receipt_number) ? $record->receipt_number : ($invoice_id . '/' . $sub_invoice_id);
                $data['transaction_id'] = isset($record->transaction_id) ? $record->transaction_id : '';
                $data['bank_details']   = isset($record->bank_details) ? $record->bank_details : '';
                $data['payment_mode']   = isset($record->payment_mode) ? $record->payment_mode : '';
                if (!empty($record->description)) {
                    $data['payment_remark'] = trim(strtok($record->description, '('));
                }
            }
        }

        if ($total_balance_amount === null || $total_balance_amount === '') {
            $total_balance_amount = $this->studentfeemaster_model->getStudentTotalFeeBalance($student_session_id);
        }
        $data['total_balance_amount'] = (float) $total_balance_amount;

        $this->load->view('print/printFeesByName', $data);
    }

    public function printFeesByGroup()
    {
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id         = $this->input->post('fee_master_id');
        $fee_session_group_id  = $this->input->post('fee_session_group_id');
        $total_balance_amount = $this->input->post('total_balance_amount');
        $mobileno             = $this->input->post('mobileno');
        $father_phone         = $this->input->post('father_phone');
        $setting_result        = $this->setting_model->get();
        $data['settinglist']   = $setting_result;
        $data['feeList']       = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
        $data['total_balance_amount'] = $total_balance_amount;
        $data['mobileno']      = $mobileno;
        $data['father_phone']  = $father_phone;

        $this->load->view('print/printFeesByGroup', $data);
    }

    public function printFeesByGroupArray()
    {
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);
        $fees_array          = array();

        foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id         = $value->fee_master_id;
            $fee_session_group_id  = $value->fee_session_group_id;
            $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[]          = $feeList;
        }

        $data['feearray']        = $fees_array;
        $data['receipt_groups']  = $this->studentfeemaster_model->getReceiptGroupsFromFeeArray($fees_array);
        $data['mobileno']        = $this->input->post('mobileno');
        $data['father_phone']    = $this->input->post('father_phone');

        $total_balance_amount = $this->input->post('total_balance_amount');
        if ($total_balance_amount === null || $total_balance_amount === '') {
            if (!empty($fees_array[0]) && !empty($fees_array[0]->student_session_id)) {
                $total_balance_amount = $this->studentfeemaster_model->getStudentTotalFeeBalance($fees_array[0]->student_session_id);
            } else {
                $total_balance_amount = 0;
            }
        }

        $data['total_balance_amount'] = (float) $total_balance_amount;
        $this->load->view('print/printFeesByGroupArray', $data);
    }

    public function searchpayment()
    {
        if (!$this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/searchpayment');
        $data['title'] = 'Edit studentfees';
        $data['feeResults'] = array();

        $this->form_validation->set_rules('paymentid', $this->lang->line('payment_id'),'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {
            $paymentid = trim($this->input->post('paymentid'));

            if (strpos($paymentid, '/') !== false) {
                $invoice   = explode("/", $paymentid);
                if (array_key_exists(0, $invoice) && array_key_exists(1, $invoice)) {
                    $invoice_id             = $invoice[0];
                    $sub_invoice_id         = $invoice[1];
                    $feeList                = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
                    $data['feeList']        = $feeList;
                    $data['sub_invoice_id'] = $sub_invoice_id;
                    $data['feeResults']     = array();
                } else {
                    $data['feeList']    = array();
                    $data['feeResults'] = array();
                }
            } else {
                $feeResults = $this->studentfeemaster_model->getFeesByReceiptNumber($paymentid);
                $data['feeResults'] = $feeResults;
                $data['feeList']    = array();
                if (!empty($feeResults)) {
                    $data['feeList']        = $feeResults[0]['fee_record'];
                    $data['sub_invoice_id'] = $feeResults[0]['sub_invoice_id'];
                }
            }
        }
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/searchpayment', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addfeegroup()
    {
        $this->form_validation->set_rules('fee_session_groups', $this->lang->line('fee_group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_session_groups' => form_error('fee_session_groups'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $student_session_id     = $this->input->post('student_session_id');
            $fee_session_groups     = $this->input->post('fee_session_groups');
            $student_sesssion_array = isset($student_session_id) ? $student_session_id : array();
            $student_ids            = $this->input->post('student_ids');
            $delete_student         = array_diff($student_ids, $student_sesssion_array);

            $preserve_record = array();
            if (!empty($student_sesssion_array)) {
                foreach ($student_sesssion_array as $key => $value) {
                    $insert_array = array(
                        'student_session_id'   => $value,
                        'fee_session_group_id' => $fee_session_groups,
                    );
                    $inserted_id = $this->studentfeemaster_model->add($insert_array);

                    $preserve_record[] = $inserted_id;
                }
            }
            if (!empty($delete_student)) {
                $this->studentfeemaster_model->delete($fee_session_groups, $delete_student);
            }

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function geBalanceFee()
    {
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('fee_groups_feetype_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id', 'student_session_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $data                   = array();
            $student_session_id     = $this->input->post('student_session_id');
            $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
            $student_fees_master_id = $this->input->post('student_fees_master_id');
            $remain_amount_object   = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
            $discount_not_applied   = $this->getNotAppliedDiscount($student_session_id);
            $remain_amount          = json_decode($remain_amount_object)->balance;
            $remain_amount_fine     = json_decode($remain_amount_object)->fine_amount;

            $array = array('status' => 'success', 'error' => '', 'balance' => $remain_amount, 'discount_not_applied' => $discount_not_applied, 'remain_amount_fine' => $remain_amount_fine);
            echo json_encode($array);
        }
    }

    public function getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id)
    {
        $data                           = array();
        $data['fee_groups_feetype_id']  = $fee_groups_feetype_id;
        $data['student_fees_master_id'] = $student_fees_master_id;
        $result                         = $this->studentfeemaster_model->studentDeposit($data);
        $amount_balance                 = 0;
        $amount                         = 0;
        $amount_fine                    = 0;
        $amount_discount                = 0;
        $fine_amount                    = 0;
        $fee_fine_amount                = 0;
        $due_amt                        = $result->amount;
        if (strtotime($result->due_date) < strtotime(date('Y-m-d'))) {
            $fee_fine_amount = $result->fine_amount;
        }

        if ($result->is_system) {
            $due_amt = $result->student_fees_master_amount;
        }

        $amount_detail = json_decode($result->amount_detail);
        if (is_object($amount_detail)) {

            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                $amount          = $amount + $amount_detail_value->amount;
                $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                $amount_fine     = $amount_fine + $amount_detail_value->amount_fine;
            }
        }

        $amount_balance = $due_amt - ($amount + $amount_discount);
        $fine_amount    = abs($amount_fine - $fee_fine_amount);
        $array          = array('status' => 'success', 'error' => '', 'balance' => $amount_balance, 'fine_amount' => $fine_amount);
        return json_encode($array);
    }
  
    public function check_deposit($amount)
    {
        if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
            $amount          = (float) $this->input->post('amount');
            $amount_discount = (float) $this->input->post('amount_discount');
            $amount_fine     = (float) $this->input->post('amount_fine');
            if ($amount < 0 || $amount_discount < 0 || $amount_fine < 0) {
                $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
                return false;
            } else {
                $student_fees_master_id = $this->input->post('student_fees_master_id');
                $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
                $deposit_amount         = $amount + $amount_discount;
                $remain_amount          = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
                $remain_amount          = json_decode($remain_amount)->balance;
                if ($remain_amount < $deposit_amount) {
                    $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
                    return false;
                } else {
                    return true;
                }
            }
            return true;
        }
        return true;
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function addfeegrp()
    {
        
        $staff_record=$this->session->userdata('admin');

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('row_counter[]', 'Fees List', 'required|trim|xss_clean');
        $this->form_validation->set_rules('collected_date', 'Date', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'row_counter' => form_error('row_counter'),
                'collected_date' => form_error('collected_date'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $collected_array = array();
            $collected_by    = " Collected By: " . $this->customlib->getAdminSessionUserName();
            $payment_mode = $this->input->post('payment_mode_fee');
            $collected_date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('collected_date')));
            $account_bank_ledger_id = (int) $this->input->post('account_bank_ledger_id_collect');

            if (!$this->isCashPaymentMode($payment_mode) && !$this->isValidAccountBankLedger($account_bank_ledger_id)) {
                $array = array(
                    'status' => 0,
                    'error'  => array(
                        'account_bank_ledger_id_collect' => 'Please select school bank account for cheque/online payment.',
                    ),
                );
                echo json_encode($array);
                return;
            }

            $total_row = $this->input->post('row_counter');
            foreach ($total_row as $total_row_key => $total_row_value) {

                $this->input->post('student_fees_master_id_' . $total_row_value);
                $this->input->post('fee_groups_feetype_id_' . $total_row_value);

                $json_array = array(
                    'amount'          => $this->input->post('fee_amount_' . $total_row_value),
                    'date'            => $collected_date,
                    'description'     => $this->input->post('fee_gupcollected_note') . $collected_by,
                    'amount_discount' => $this->input->post('fee_discount_' . $total_row_value) ? $this->input->post('fee_discount_' . $total_row_value) : 0,
                    'amount_fine'     => $this->input->post('fee_fine_' . $total_row_value) ? $this->input->post('fee_fine_' . $total_row_value) : 0,
                    'payment_mode'    => $payment_mode,
                    'received_by'    => $staff_record['id'],
                );
                
                // Add transaction ID and bank details when provided
                if ($this->input->post('transaction_id_collect')) {
                    $json_array['transaction_id'] = $this->input->post('transaction_id_collect');
                }
                if ($this->input->post('bank_details_collect')) {
                    $json_array['bank_details'] = $this->input->post('bank_details_collect');
                }
                if (!$this->isCashPaymentMode($payment_mode) && $account_bank_ledger_id > 0) {
                    $json_array['account_bank_ledger_id'] = $account_bank_ledger_id;
                }
                
                $collected_array[] = array(
                    'student_fees_master_id' => $this->input->post('student_fees_master_id_' . $total_row_value),
                    'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id_' . $total_row_value),
                    'amount_detail'          => $json_array,
                    'transaction_id'         => $this->input->post('transaction_id_collect'),
                    'bank_details'           => $this->input->post('bank_details_collect'),
                );

            }
           
            $inserted_id = $this->studentfeemaster_model->fee_deposit_collections($collected_array);
            $array = array('status' => 1, 'error' => '');
            echo json_encode($array);
        }
    }

    private function getAccountBankLedgers()
    {
        if (!$this->db->table_exists('account_ledgers')) {
            return array();
        }

        $this->load->model('accounting_model');
        if (!$this->accounting_model->isInstalled()) {
            return array();
        }

        return $this->accounting_model->getLedgers(array('ledger_type' => 'bank'));
    }

    private function isValidAccountBankLedger($ledger_id)
    {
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

    private function isCashPaymentMode($payment_mode)
    {
        return strtolower(trim((string) $payment_mode)) === 'cash';
    }

}
