<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$school_setting = $this->setting_model->getSetting();
$print_school_name = !empty($school_setting->name) ? strtoupper($school_setting->name) : 'SCHOOL';
$print_school_address = !empty($school_setting->address) ? $school_setting->address : '';
$print_school_contact = trim(implode(' | ', array_filter(array(
    !empty($school_setting->phone) ? 'Phone: ' . $school_setting->phone : '',
    !empty($school_setting->email) ? 'Email: ' . $school_setting->email : '',
))));
$print_school_line = trim($print_school_address . (!empty($print_school_contact) ? ' | ' . $print_school_contact : ''));
$print_school_code = !empty($school_setting->dise_code) ? 'DISE Code: ' . $school_setting->dise_code : '';
$print_school_logo = !empty($school_setting->image) ? base_url('uploads/school_content/logo/' . $school_setting->image) : base_url('uploads/school_content/logo/images.png');
$render_fee_receipt_school_header = function () use ($print_school_name, $print_school_line, $print_school_code, $print_school_logo) {
    ?>
    <div class="school_name">
        <h3><b><?php echo html_escape($print_school_name); ?></b></h3>
        <?php if (!empty($print_school_line)) { ?><p class="cbse"><b><?php echo html_escape($print_school_line); ?></b></p><?php } ?>
        <?php if (!empty($print_school_code)) { ?><p class="cbse"><b><?php echo html_escape($print_school_code); ?></b></p><?php } ?>
    </div>
    <div class="school_image">
        <img src="<?php echo $print_school_logo; ?>" />
    </div>
    <?php
};
$display_receipt_no = !empty($receipt_number) ? $receipt_number : ((!empty($feeList) && isset($feeList->id)) ? ($feeList->id . "/" . $sub_invoice_id) : '');
$payment_info_parts = array();
if (!empty($payment_mode)) {
    $payment_info_parts[] = 'Payment Mode: ' . $payment_mode;
}
if (!empty($transaction_id)) {
    $payment_info_parts[] = 'Transaction ID: ' . $transaction_id;
}
if (!empty($bank_details)) {
    $payment_info_parts[] = 'Bank Details: ' . $bank_details;
}
$payment_info_line = implode(' | ', $payment_info_parts);
if (!isset($payment_remark)) {
    $payment_remark = '';
}
if (!isset($father_phone)) {
    $father_phone = '';
}
$father_phone = trim($father_phone);
if ($father_phone === '' && !empty($student)) {
    if (is_array($student) && !empty($student['father_phone'])) {
        $father_phone = trim($student['father_phone']);
    } elseif (is_object($student) && !empty($student->father_phone)) {
        $father_phone = trim($student->father_phone);
    }
}
$father_mobile_text = $father_phone !== '' ? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Father Mobile No. :<span> ' . htmlspecialchars($father_phone, ENT_QUOTES, 'UTF-8') . '</span>' : '';
?>
<style type="text/css">
       .page-break	{ display: block; page-break-before: always; }



.card_strip {

  background: #2196F3;

}


body{

     -webkit-print-color-adjust: exact;

}

.card_main {

    width: 225px;

    height: 335px;

    background: white;

    border: 1px solid #0093dd;

    float: left;

    position: relative;

    margin: 4px;

}

.card_inner {

    width: 190px;

    float: right;

     padding: 4px;

   

}

.promote2020{
    background-color: #ffc0cd7d;
}

.card_strip {

    width: 27px;

    height: 100%;

    float: left;

    background: #2196F3;

}

.logo {

    width: 100%;

    height: 60px;

    text-align: center;

}

.footer_strip {

    width: 100%;

    height: 24px;

    background: #2196f3;

    position: absolute;

    bottom: 0;

}

.sch_name {

    height: 30px;

}

.img_size {

    width: 30%;

    margin: 0 auto;

    display: block;

}

.sch_name p {

    text-align: center;

    font-size: 13px;

    width: 85%;

    margin: 0 auto;

    color: #2e319c;

}

img.img_pasport {

    width: 30%;

    display: block;

    margin: 0 auto;

}

.stu_img {

    margin-top: 6px;

    height: 60px;

    overflow: hidden;

   

}

.stu_detail {

    height: 77px;

}

.stu_img_p p {

    text-align: center;

    font-size: 11px;

    margin: 3px 1px;

    color: #ec3232;

    font-weight: bold;

}

.vericaltext{

    width:1px;

    word-wrap: break-word;

    font-family: monospace; /* this is just for good looks */

}

.vericaltext {

    width: 1px;

    word-wrap: break-word;

    font-size: 29px;

    margin: 35px 3px;

    text-transform: uppercase;

    color: white;

    font-weight: bold;

}

p.sig {

    margin: 0;

    text-align: right;

    text-transform: capitalize;

    font-size: 10px;

}

.stu_detail table tr td {

    font-size: 9px;

}

.stu_detail table {

    width: 90%;

    margin: 0 auto;

}

.footer p {

    font-size: 9px;

    width: 90%;

    text-align: center;

    margin: 5px 0px 0 5px;

}

.footer {

    width: 100%;

    border-top: 0.5px solid #a6a8f1;

    height: 36px;

}

::-webkit-scrollbar {

    width: 6px !important;

}



::-webkit-scrollbar:vertical {

    height: 6px !important;

}



::-webkit-scrollbar:horizontal {

    height: 6px !important;

}

::-webkit-scrollbar-track {

    background: #d4d4d4 !important;

    border-radius: 4px;

}

::-webkit-scrollbar-thumb {

    background: #757575 !important;

    border-radius: 4px;

}

::-moz-scrollbar {

    width: 6px !important;

}



::-moz-scrollbar:vertical {

    height: 6px !important;

}



::-moz-scrollbar:horizontal {

    height: 6px !important;

}

::-moz-scrollbar-track {

    background: #d4d4d4 !important;

    border-radius: 4px;

}

::-moz-scrollbar-thumb {

    background: #757575 !important;

    border-radius: 4px;

}

::-ms-scrollbar {

    width: 6px !important;

}



::-ms-scrollbar:vertical {

    height: 6px !important;

}



::-ms-scrollbar:horizontal {

    height: 6px !important;

}

::-ms-scrollbar-track {

    background: #d4d4d4 !important;

    border-radius: 4px;

}

::-ms-scrollbar-thumb {

    background: #757575 !important;

    border-radius: 4px;

}

.md-status-line-pagination {

    display: inline-block;

    vertical-align: middle;

    height: 25px;

    width: 4px;

    border-radius: 3px;

    background : green;

    margin-right: 6px;

}

.active .md-status-line-pagination { background : red !important; }

.scroll_height{

    height: calc(100vh - 84px);

    overflow-x: hidden;

    overflow-y: scroll;

}

/* table css start */



.rec_header {

    width: 100%;

    float: left;

    padding: 12px;

}

.reciept_main,
.reciept_main2 {
    display: block;
  overflow: hidden; /* clears floating divs */
}

.school_name {

    width: 70%;

    float: left;

    

    

}

.school_image img {

    width: 70px;

    height: 70px;

 

}

.school_name h3 {

    font-size: 14px;

    margin: 0px;



}

.school_image {

    text-align: center;

    width: 30%;

    float: left;

    

}

p.learning {

   

    font-size: 11px;

   

    

    margin-top: 0px;

}

p.cbse {

    font-size: 10px;



    

}



h3.Reciept {

    text-align: center;

    text-transform: uppercase;

    font-size: 12px;

    

}

p.detail {

    font-size: 12px;

}

p.date span {

    float: right;

}

/* p.detail span {

    text-decoration: underline;

} */

.table table {

    width: 100%;

    border-collapse: collapse;

}

.table table {

    width: 100%;

    border-collapse: collapse;

}

.table.rec table td {

    border: 1px solid black;

    padding: 2px;

    font-size: 12px;

}

.table.rec table tr th {

    border: 0.5px solid black;

    padding: 2px;

    font-size: 12px;

}

.table.rec table th,
.table.rec table td {
    vertical-align: top;
}

.table.rec table th:nth-child(1),
.table.rec table td:nth-child(1) {
    width: 48%;
}

.table.rec table th:nth-child(2),
.table.rec table td:nth-child(2),
.table.rec table th:nth-child(3),
.table.rec table td:nth-child(3),
.table.rec table th:nth-child(4),
.table.rec table td:nth-child(4) {
    width: 17.33%;
}

.table {

    width: 95%;

    margin: 0 auto;

}

p.date {

    font-weight: bold;

    font-size: 12px;

}

.sig {

    text-align: right;

    margin-top: 35px;

    font-size: 12px;

    height: 20px;

}

.downloadInput md-input-container {

    margin: 0;

    margin-top: 13px;

}

.customfeeform md-input-container{



    margin: 7px 0 !important;

}

.generalDetail {

    width: 95%;

    margin: 0 auto;

}

.overlay {

    background: rgba(253, 251, 251, 0.14);

    width: 100%;

    position: absolute;

    top: 0;

    height: 100%;

}

.login_main {

    background: url(../../../app/assets/login_back.jpg);

    background-repeat: no-repeat;

    background-size: 100%;

    width: 100%;

    height: 100%;

}

.login_inner md-input-container {

    margin: 8px;

}

.login_inner md-card {

    padding: 26px 11px;

}

span.verifyIcon i {

    font-size: 29px;

    color: #4dca45;

    cursor: pointer;

}

.logout{

    text-align: right;

    float: right;

    position: absolute;

    right: 25px;

    cursor: pointer;

    top: 21px;

}

.login_inner md-card {

    background-color: rgba(253, 251, 251, 0.65)

}



.greActive {



    -webkit-filter: grayscale(100%); /* Safari 6.0 - 9.0 */

    filter: grayscale(100%);

}

.login_inner {

    position: absolute;

    top: 20%;

    right: 0;

    left: 0;

    margin: 0 auto;

}

.watch {

    position: absolute;

    top: 0;

    right: 0;

    

}

.md-errors-spacer {

    display: none;

}

.export-table td.md-cell.paid {

    color: green;

    font-weight: 500;

}

.export-table td.md-cell.unpaid {

    color: red;

    font-weight: 500;

}
md-menu-item md-icon {
    font-size: 18px !important;
    margin-top: 4px !important;
    margin-right: 4px !important;
}
tr.promote2019 {
    background: #3f51b51f;
}
.receipt-wrapper {
    border: 2px solid black;
    padding: 10px;
    box-sizing: border-box;
    width: 100%;
    display: block;
    page-break-inside: avoid;
}


/* table css end */

@media print {
  body {
    margin: 0;
    padding: 0;
  }

  .reciept_main,
  .reciept_main2 {
    page-break-inside: avoid;
  }

  .page-break {
    display: none; /* just in case */
  }
}


</style>

<html lang="en">
    <head>
        <title><?php echo $this->lang->line('fees_receipt'); ?></title>
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
    </head>
    <body>
        
         <style>
    tbody tr td:last-child {
        text-align: right;
    }
</style>

<div class="receipt-wrapper">
<div class="reciept_main">

    <div class="rec_header">

     

            <?php $render_fee_receipt_school_header(); ?>
      

    </div>
    <h3 class="Reciept"><b> <span> <strong>Student's Copy Session 2025-26 </strong></span></b></h3>
    <h3 class="Reciept"><b> <span> <strong> <?php echo $this->lang->line('payment_id'); ?>   :  <?php echo $display_receipt_no; ?></strong></span></b></h3>
    
    <div class="generalDetail">
        <p class="date">Scholar No : <?php echo $feeList->admission_no; ?> <span>Date :  <?php
                                        $date = date('d-m-Y');

                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($date));
                                        ?></span></p>
        <p class="detail">Student's Name :<span> <?php echo $feeList->firstname . " " . $feeList->lastname ; ?> </span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </br> <?php echo $this->lang->line('father_name'); ?> :  <?php echo $student['father_name']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Class :<span> <?php echo $feeList->class; ?> </span>            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sction :<span> <?php echo $feeList->section ; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Mobile No. :<span> <?php echo $mobileno ?></span><?php echo $father_mobile_text; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
             </p>
    </div>

    <div class="table rec">
        <?php
                            if (!empty($feeList)) {
                                ?>

                                <table>
                                    <thead>
                                        <tr>

                                            <th><?php echo $this->lang->line('fees_code'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('amount'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?></th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $amount = 0;
                                        $discount = 0;
                                        $fine = 0;
                                        $total = 0;
                                        $grd_total = 0;
                                        if (empty($feeList)) {
                                            ?>
                                            <tr>
                                                <td colspan="11" class="text-danger text-center">
                                                    <?php echo $this->lang->line('no_transaction_found'); ?>
                                                </td>
                                            </tr>
                                            <?php
                                        } else {
                                            $count = 1;

                                            $a = json_decode($feeList->amount_detail);
                                            $record = $a->{$sub_invoice_id};
                                            ?>
                                            <tr>

                                                

                                               
                                                <td>
                                                    <?php echo $feeList->code; ?>
                                                </td>
                                               
                                                <td class="text text-right">
                                                    <?php
                                                    $amount = number_format($record->amount, 2, '.', '');
                                                    echo $currency_symbol . $amount;
                                                    ?>
                                                </td>
                                                <td class="text text-right">
                                                    <?php
                                                    $amount_discount = number_format(isset($record->amount_discount) ? $record->amount_discount : 0, 2, '.', '');
                                                    echo $currency_symbol . $amount_discount;
                                                    ?>
                                                </td>
                                                <td class="text text-right">
                                                    <?php
                                                    $amount_fine = number_format(isset($record->amount_fine) ? $record->amount_fine : 0, 2, '.', '');
                                                    echo $currency_symbol . $amount_fine;
                                                    ?>
                                                </td>
                                                
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                <p><strong>Total Balance:</strong> ₹<?php echo number_format((float) $total_balance_amount, 2); ?></p>
                                <?php if (!empty($payment_info_line)) { ?>
                                    <p style="font-size:12px;margin-top:4px;"><strong><?php echo $payment_info_line; ?></strong></p>
                                <?php } ?>
                                <?php if (!empty($payment_remark)) { ?>
                                    <p><strong>Remark:</strong> <?php echo htmlspecialchars($payment_remark); ?></p>
                                <?php } ?>
                                <?php
                            }
                            ?>
        <!-- <p class="date"><span>Date : {{recieptfeedate}}</span></p> -->

        <div class="sig">
            
        </div>

</br>
        <p style="font-size:10px;margin-top:-49px"><b>Principal</b><b style="float:right">Sign of cashier</b></p>
        <ol style="font-size:10px;padding-left: 11px;">
            
            <?php
            $desc = strtok($feeList->name, '(');
            
            ?>
                                            <?php if ($desc == 'First Installment') 
                                                { ?>
                                                     <li> <b> The next fee date is :  </b> </li>
                                            <?php }
                                                else if ($desc == 'Second Installment') 
                                                {?>
                                                    <li> <b> The next fee date is :  </b> </li>  
                                              <?php  }
                                              else if ($desc == 'Third Installment') 
                                                {?>
                                               <li> <b> The next fee date is :  </b> </li> 
                                              <?php  }
                                              else if ($desc == 'Fourth Installment') 
                                                {?>
                                                 <li> <b> The next fee date is :  </b> </li> 
                                                
                                              <?php }
                                              else
                                              {?>
                                                  <li> <b> The next fee date is :  </b> </li> 
                                              <?php }
            
                                                ?>

            

            <li> <b>  Fees once deposited, will not be refunded in any case. </b> </li>

            
        </ol>
    </div>



</div>
<hr style="border: 1px dashed #000; margin: 20px 0;"> <!-- Divider Line -->

<div class="reciept_main2">

    <div class="rec_header">

     

            <?php $render_fee_receipt_school_header(); ?>
      

    </div>
    <h3 class="Reciept"><b> <span> <strong>School's Copy Session 2025-26</strong></span></b></h3>
    <h3 class="Reciept"><b> <span> <strong> <?php echo $this->lang->line('payment_id'); ?> :  <?php echo $display_receipt_no; ?></strong></span></b></h3>
    
    <div class="generalDetail">
        <p class="date">Scholar No : <?php echo $feeList->admission_no; ?> <span>Date :  <?php
                                        $date = date('d-m-Y');

                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($date));
                                        ?></span></p>
        <p class="detail">Student's Name :<span> <?php echo $feeList->firstname . " " . $feeList->lastname ; ?> </span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </br> <?php echo $this->lang->line('father_name'); ?> :  <?php echo $student['father_name']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Class :<span> <?php echo $feeList->class; ?> </span>            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sction :<span> <?php echo $feeList->section ; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Mobile No. :<span> <?php echo $mobileno ?></span><?php echo $father_mobile_text; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
             </p>
    </div>

    <div class="table rec">
        <?php
                            if (!empty($feeList)) {
                                ?>

                                <table>
                                    <thead>
                                        <tr>

                                           
                                            <th><?php echo $this->lang->line('fees_code'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('amount'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $amount = 0;
                                        $discount = 0;
                                        $fine = 0;
                                        $total = 0;
                                        $grd_total = 0;
                                        if (empty($feeList)) {
                                            ?>
                                            <tr>
                                                <td colspan="11" class="text-danger text-center">
                                                    <?php echo $this->lang->line('no_transaction_found'); ?>
                                                </td>
                                            </tr>
                                            <?php
                                        } else {
                                            $count = 1;

                                            $a = json_decode($feeList->amount_detail);
                                            $record = $a->{$sub_invoice_id};
                                            ?>
                                            <tr>

                                                

                                                <td>
                                                    <?php echo $feeList->code; ?>
                                                </td>
                                               
                                                <td class="text text-right">
                                                    <?php
                                                    $amount = number_format($record->amount, 2, '.', '');
                                                    echo $currency_symbol . $amount;
                                                    ?>
                                                </td>
                                                <td class="text text-right">
                                                    <?php
                                                    $amount_discount = number_format(isset($record->amount_discount) ? $record->amount_discount : 0, 2, '.', '');
                                                    echo $currency_symbol . $amount_discount;
                                                    ?>
                                                </td>
                                                <td class="text text-right">
                                                    <?php
                                                    $amount_fine = number_format(isset($record->amount_fine) ? $record->amount_fine : 0, 2, '.', '');
                                                    echo $currency_symbol . $amount_fine;
                                                    ?>
                                                </td>
                                                
                                            </tr>
                                            <?php
                        
                                                   
                                                   
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                                <p><strong>Total Balance:</strong> ₹<?php echo number_format((float) $total_balance_amount, 2); ?></p>
                                <?php if (!empty($payment_info_line)) { ?>
                                    <p style="font-size:12px;margin-top:4px;"><strong><?php echo $payment_info_line; ?></strong></p>
                                <?php } ?>
                                <?php if (!empty($payment_remark)) { ?>
                                    <p><strong>Remark:</strong> <?php echo htmlspecialchars($payment_remark); ?></p>
                                <?php } ?>

                                <?php
                            }
                            ?>
        <!-- <p class="date"><span>Date : {{recieptfeedate}}</span></p> -->

        <div class="sig">
            
        </div>

</br>
        <p style="font-size:10px;margin-top:-49px"><b>Principal</b><b style="float:right">Sign of cashier</b></p>
        <ol style="font-size:10px;padding-left: 11px;">
             <?php
            $desc = strtok($feeList->name, '(');
            
            ?>
                                            <?php if ($desc == 'First Installment') 
                                                { ?>
                                                     <li> <b> The next fee date is :  </b> </li>
                                            <?php }
                                                else if ($desc == 'Second Installment') 
                                                {?>
                                                    <li> <b> The next fee date is :  </b> </li> 
                                                     
                                              <?php  }
                                              else if ($desc == 'Third Installment') 
                                                {?>
                                               <li> <b> The next fee date is :  </b> </li> 
                                              <?php  }
                                              else if ($desc == 'Fourth Installment') 
                                                {?>
                                                 <li> <b> The next fee date is :  </b> </li> 
                                                
                                              <?php }
                                              else
                                              {?>
                                                  <li> <b> The next fee date is :  </b> </li> 
                                              <?php }
            
                                                ?>

            

            <li> <b>  Fees once deposited, will not be refunded in any case. </b> </li>

            
        </ol>
    </div>



</div>

</div>

        <div class="clearfix"></div>
        
        <footer>           
        </footer>
    </body>
</html>
