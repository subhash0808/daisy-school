<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transaction extends Admin_Controller {

    function __construct() {
        parent::__construct();
		 $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function searchtransaction() {

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');

        $data['title'] = 'Search Expense';
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['search_type']=$search_type='';
   
       
            $search = $this->input->post('search_type');
          

           if(isset($_POST['search_type']) && $_POST['search_type']!=''){

                $dates=$this->customlib->get_betweendate($_POST['search_type']);
                $data['search_type']=$_POST['search_type'];

            }else{

                $dates=$this->customlib->get_betweendate('this_year');
                $data['search_type']=$search_type='this_year'; 

            }

            $dateformat=$this->customlib->getSchoolDateFormat();
        
            $date_from=$dates['from_date'];
            $date_to=$dates['to_date'];

                $data['collection_title'] = $this->lang->line('collection')." ".$this->lang->line('report')." ".$this->lang->line('from')." ".date($this->customlib->getSchoolDateFormat(),strtotime($date_from)). " To " .date($this->customlib->getSchoolDateFormat(),strtotime($date_to));
                $data['income_title'] = $this->lang->line('income')." ".$this->lang->line('report')." ".$this->lang->line('from')." ".date($this->customlib->getSchoolDateFormat(),strtotime($date_from)). " To " .date($this->customlib->getSchoolDateFormat(),strtotime($date_to));
                $data['expense_title'] = $this->lang->line('expense')." ".$this->lang->line('report')." ".$this->lang->line('from')." ".date($this->customlib->getSchoolDateFormat(),strtotime($date_from)). " To " .date($this->customlib->getSchoolDateFormat(),strtotime($date_to));
                $data['payroll_title'] = $this->lang->line('payroll')." ".$this->lang->line('report')." ".$this->lang->line('from')." ".date($this->customlib->getSchoolDateFormat(),strtotime($date_from)). " To " .date($this->customlib->getSchoolDateFormat(),strtotime($date_to));
                $date_from = date('Y-m-d',strtotime($date_from));
                $date_to = date('Y-m-d',strtotime($date_to));
                $expenseList = $this->expense_model->search("", $date_from, $date_to);
              
                $result = $this->payroll_model->getbetweenpayrollReport($date_from, $date_to);
       
                $incomeList = $this->income_model->search("", $date_from, $date_to);
                $feeList = $this->studentfeemaster_model->getFeeBetweenDate($date_from, $date_to);
                $data['expenseList'] = $expenseList;
                $data['incomeList'] = $incomeList;
                $data['feeList'] = $feeList;
                $data['payrollList']=$result;
                
          

            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/searchtransaction', $data);
            $this->load->view('layout/footer', $data);
        
    }

    function studentacademicreport() {
        
        if (!$this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/studentacademicreport');
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $class = $this->class_model->get();
		$data['sch_setting']        = $this->sch_setting_detail;
		$data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
        $data['classlist'] = $class;
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $feetype = $this->input->post('feetype');
        $feetype_arr = $this->input->post('feetype_arr');
        $as_of_date_input = $this->input->post('as_of_date');
        if ($as_of_date_input) {
            $as_of_date = date('Y-m-d', $this->customlib->datetostrtotime($as_of_date_input));
        } else {
            $as_of_date = date('Y-m-d');
            $as_of_date_input = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($as_of_date));
        }
        $data['as_of_date'] = $as_of_date_input;
        $data['section_list']=$this->section_model->getClassBySection($this->input->post('class_id'));
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('as_of_date', 'Due Date Upto', 'trim|xss_clean');
      

        if ($this->form_validation->run() == false) {
            $data['student_due_fee'] = array();
                $data['resultarray']=array();
             
                $data['class_id'] = "";
                $data['section_id'] = "";
                $data['feetype'] ="";
                $data['feetype_arr'] = array();
        }else{
         $student_Array = array();
                
                $section=array();

                $classlist=$this->student_model->getAllClassSection($class_id, $section_id);
               
                foreach ($classlist as $key => $value) {
                    $classid=$value['class_id'];
                    $sectionid=$value['section_id'];

                    $studentlist = $this->student_model->reportClassSection($classid,$sectionid);
                 
                       $student_Array=array();
                     if (!empty($studentlist)) {
                    foreach ($studentlist as $key => $eachstudent) {
                        $obj = new stdClass();
                        $obj->name = $eachstudent['firstname'] . " " . $eachstudent['lastname'];
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
                        $student_session_id = $eachstudent['student_session_id'];
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees($student_session_id);

                        if (!empty($student_total_fees)) {


                            $totalfee = 0;
                            $deposit = 0;
                            $discount = 0;
                            $balance = 0;
                            $fine = 0;
                            $due_breakup = array();
                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {


                                if (!empty($student_total_fees_value->fees)) {
                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                        $fee_due_date = !empty($each_fee_value->due_date) ? $each_fee_value->due_date : $as_of_date;
                                        if (!empty($fee_due_date) && strtotime($fee_due_date) > strtotime($as_of_date)) {
                                            continue;
                                        }

                                        $fee_amount = (float) $each_fee_value->amount;
                                        $fee_paid = 0;
                                        $fee_discount = 0;
                                        $fee_fine = 0;
                                        $totalfee = $totalfee + $fee_amount;

                                        $amount_detail = json_decode($each_fee_value->amount_detail);
                                       
                                        if (is_object($amount_detail)) {
                                            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                                                if (!empty($amount_detail_value->date) && strtotime($amount_detail_value->date) > strtotime($as_of_date)) {
                                                    continue;
                                                }
                                                $paid_amount = isset($amount_detail_value->amount) ? (float) $amount_detail_value->amount : 0;
                                                $paid_fine = isset($amount_detail_value->amount_fine) ? (float) $amount_detail_value->amount_fine : 0;
                                                $paid_discount = isset($amount_detail_value->amount_discount) ? (float) $amount_detail_value->amount_discount : 0;

                                                $deposit = $deposit + $paid_amount;
                                                $fine = $fine + $paid_fine;
                                                $discount = $discount + $paid_discount;

                                                $fee_paid = $fee_paid + $paid_amount;
                                                $fee_fine = $fee_fine + $paid_fine;
                                                $fee_discount = $fee_discount + $paid_discount;
                                            }
                                        }

                                        $fee_balance = $fee_amount - ($fee_paid + $fee_discount);
                                        if ($fee_balance > 0) {
                                            $due_breakup[] = array(
                                                'group' => $student_total_fees_value->name,
                                                'type' => $each_fee_value->type,
                                                'code' => $each_fee_value->code,
                                                'due_date' => $fee_due_date,
                                                'amount' => $fee_amount,
                                                'paid' => $fee_paid,
                                                'discount' => $fee_discount,
                                                'fine' => $fee_fine,
                                                'balance' => $fee_balance,
                                            );
                                        }
                                    }
                                }
                            }

                            $obj->totalfee = $totalfee;
                            $obj->payment_mode = "N/A";
                            $obj->deposit = $deposit;
                            $obj->fine = $fine;
                            $obj->discount = $discount;
                            $obj->balance = $totalfee - ($deposit + $discount);
                            $obj->due_breakup = $due_breakup;
                        } else {

                            $obj->totalfee = 0;
                            $obj->payment_mode = 0;
                            $obj->deposit = 0;
                            $obj->fine = 0;
                            $obj->balance = 0;
                            $obj->discount = 0;
                            $obj->due_breakup = array();
                      
                        }
                        
                        if($obj->balance>0){
                            $student_Array[] = $obj;
                       }


                        
                    }
                }

                   $classlistdata[$value['class_id']][]=array('class_name'=>$value['class'],'section' =>$value['section_id'],'section_name'=>$value['section'],'result'=>$student_Array);
                }
               
              

                $data['student_due_fee'] = $student_Array;
                $data['resultarray']=$classlistdata;
             
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['feetype'] = $feetype;
                $data['feetype_arr'] = $feetype_arr;   
        }
        
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport', $data);
                $this->load->view('layout/footer', $data);
    }

}

?>
