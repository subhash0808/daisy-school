<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$school_name = !empty($settinglist['name']) ? $settinglist['name'] : $sch_setting->name;
$school_address = !empty($settinglist['address']) ? $settinglist['address'] : $sch_setting->address;
$school_phone = !empty($settinglist['phone']) ? $settinglist['phone'] : $sch_setting->phone;
$school_email = !empty($settinglist['email']) ? $settinglist['email'] : $sch_setting->email;
$school_logo = !empty($settinglist['image']) ? $settinglist['image'] : 'images.png';
$school_logo_url = base_url('uploads/school_content/logo/' . rawurlencode($school_logo));
?>
<style type="text/css">
    .payslip-school-header {
        width: 100%;
        border-collapse: collapse;
        border-top: 4px solid #17233c;
        border-bottom: 1px solid #cfd6df;
        background: #ffffff;
    }
    .payslip-school-header td {
        padding: 12px 16px;
        vertical-align: middle;
    }
    .payslip-school-logo {
        width: 115px;
        text-align: center;
    }
    .payslip-school-logo img {
        display: inline-block;
        max-width: 95px;
        max-height: 82px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .payslip-school-details {
        text-align: center;
        padding-right: 115px !important;
    }
    .payslip-school-name {
        margin: 0 0 5px;
        color: #17233c;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
    }
    .payslip-school-address,
    .payslip-school-contact {
        color: #4d5968;
        font-size: 13px;
        line-height: 1.45;
    }
    .payslip-period-title {
        margin: 14px 0 20px;
        color: #263445;
        font-size: 25px;
        font-weight: 500;
    }
    @media print {
        .payslip-school-header {
            border-top-color: #17233c !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }
        .col-sm-12 {
            width: 100%;
        }
        .col-sm-11 {
            width: 91.66666667%;
        }
        .col-sm-10 {
            width: 83.33333333%;
        }
        .col-sm-9 {
            width: 75%;
        }
        .col-sm-8 {
            width: 66.66666667%;
        }
        .col-sm-7 {
            width: 58.33333333%;
        }
        .col-sm-6 {
            width: 50%;
        }
        .col-sm-5 {
            width: 41.66666667%;
        }
        .col-sm-4 {
            width: 33.33333333%;
        }
        .col-sm-3 {
            width: 25%;
        }
        .col-sm-2 {
            width: 16.66666667%;
        }
        .col-sm-1 {
            width: 8.33333333%;
        }
        .col-sm-pull-12 {
            right: 100%;
        }
        .col-sm-pull-11 {
            right: 91.66666667%;
        }
        .col-sm-pull-10 {
            right: 83.33333333%;
        }
        .col-sm-pull-9 {
            right: 75%;
        }
        .col-sm-pull-8 {
            right: 66.66666667%;
        }
        .col-sm-pull-7 {
            right: 58.33333333%;
        }
        .col-sm-pull-6 {
            right: 50%;
        }
        .col-sm-pull-5 {
            right: 41.66666667%;
        }
        .col-sm-pull-4 {
            right: 33.33333333%;
        }
        .col-sm-pull-3 {
            right: 25%;
        }
        .col-sm-pull-2 {
            right: 16.66666667%;
        }
        .col-sm-pull-1 {
            right: 8.33333333%;
        }
        .col-sm-pull-0 {
            right: auto;
        }
        .col-sm-push-12 {
            left: 100%;
        }
        .col-sm-push-11 {
            left: 91.66666667%;
        }
        .col-sm-push-10 {
            left: 83.33333333%;
        }
        .col-sm-push-9 {
            left: 75%;
        }
        .col-sm-push-8 {
            left: 66.66666667%;
        }
        .col-sm-push-7 {
            left: 58.33333333%;
        }
        .col-sm-push-6 {
            left: 50%;
        }
        .col-sm-push-5 {
            left: 41.66666667%;
        }
        .col-sm-push-4 {
            left: 33.33333333%;
        }
        .col-sm-push-3 {
            left: 25%;
        }
        .col-sm-push-2 {
            left: 16.66666667%;
        }
        .col-sm-push-1 {
            left: 8.33333333%;
        }
        .col-sm-push-0 {
            left: auto;
        }
        .col-sm-offset-12 {
            margin-left: 100%;
        }
        .col-sm-offset-11 {
            margin-left: 91.66666667%;
        }
        .col-sm-offset-10 {
            margin-left: 83.33333333%;
        }
        .col-sm-offset-9 {
            margin-left: 75%;
        }
        .col-sm-offset-8 {
            margin-left: 66.66666667%;
        }
        .col-sm-offset-7 {
            margin-left: 58.33333333%;
        }
        .col-sm-offset-6 {
            margin-left: 50%;
        }
        .col-sm-offset-5 {
            margin-left: 41.66666667%;
        }
        .col-sm-offset-4 {
            margin-left: 33.33333333%;
        }
        .col-sm-offset-3 {
            margin-left: 25%;
        }
        .col-sm-offset-2 {
            margin-left: 16.66666667%;
        }
        .col-sm-offset-1 {
            margin-left: 8.33333333%;
        }
        .col-sm-offset-0 {
            margin-left: 0%;
        }
        .visible-xs {
            display: none !important;
        }
        .hidden-xs {
            display: block !important;
        }
        table.hidden-xs {
            display: table;
        }
        tr.hidden-xs {
            display: table-row !important;
        }
        th.hidden-xs,
        td.hidden-xs {
            display: table-cell !important;
        }
        .hidden-xs.hidden-print {
            display: none !important;
        }
        .hidden-sm {
            display: none !important;
        }
        .visible-sm {
            display: block !important;
        }
        table.visible-sm {
            display: table;
        }
        tr.visible-sm {
            display: table-row !important;
        }
        th.visible-sm,
        td.visible-sm {
            display: table-cell !important;
        }
    }
</style>

<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title><?php echo $this->lang->line('payslip'); ?></title>
    </head>

    <div id="html-2-pdfwrapper">

        <div class="row">
            <!-- left column -->
            <div class="col-md-12">

                <div class="">
                    <table class="payslip-school-header">
                        <tr>
                            <td class="payslip-school-logo">
                                <img src="<?php echo html_escape($school_logo_url); ?>" alt="<?php echo html_escape($school_name); ?> logo" />
                            </td>
                            <td class="payslip-school-details">
                                <h2 class="payslip-school-name"><?php echo html_escape($school_name); ?></h2>
                                <?php if (!empty($school_address)) { ?>
                                    <div class="payslip-school-address"><?php echo html_escape($school_address); ?></div>
                                <?php } ?>
                                <?php if (!empty($school_phone) || !empty($school_email)) { ?>
                                    <div class="payslip-school-contact">
                                        <?php echo !empty($school_phone) ? $this->lang->line('phone') . ': ' . html_escape($school_phone) : ''; ?>
                                        <?php echo (!empty($school_phone) && !empty($school_email)) ? ' | ' : ''; ?>
                                        <?php echo !empty($school_email) ? $this->lang->line('email') . ': ' . html_escape($school_email) : ''; ?>
                                    </div>
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                    <table width="100%">
                        <tr>
                            <td align="center"><h3 class="payslip-period-title"><?php echo $this->lang->line('payslip_for_the_period_of'); ?> <?php echo html_escape($result["month"]); ?> <?php echo html_escape($result["year"]); ?></h3></td>
                        </tr>
                    </table>
                    <table width="100%" class="paytable2">
                        <tr>
                            <th><?php echo $this->lang->line('payslip'); ?> #<?php echo $result["id"] ?></th> <td></td>
                            <th class="text-right"></th> <th class="text-right"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($result['payment_date'])); ?></th>

                        </tr>
                    </table>
                    <hr/>
                    <table width="100%" class="paytable2" >

                        <tr>
                            <th width="25%"><?php echo $this->lang->line('staff_id'); ?></th>
                            <td width="25%"><?php echo $result["employee_id"] ?></td>
                            <th width="25%"><?php echo $this->lang->line("name"); ?></th>
                            <td width="25%"><?php echo $result["name"] . " " . $result["surname"] ?></td>
                        </tr>
                        <tr>
                            <?php if($sch_setting->staff_department){ ?>
                                <th><?php echo $this->lang->line('department'); ?></th>
                            <td><?php echo $result["department"] ?></td>
                            <?php } if($sch_setting->staff_designation){ ?>
                            
                            <th><?php echo $this->lang->line('designation'); ?></th>
                            <td><?php echo $result["designation"] ?></td>
                        <?php } ?>
                        </tr>
                    </table>
                    <br/>
                    <table class="earntable table table-striped table-responsive" >
                        <tr>
                            <th width="19%"><?php echo $this->lang->line('earning'); ?></th> 
                            <th width="16%" class="pttright reborder"><?php echo $this->lang->line('amount'); ?>(<?php echo $currency_symbol; ?>)</th>
                            <th width="20%" class="pttleft"><?php echo $this->lang->line('deduction'); ?></th>
                            <th width="16%" class="text-right"><?php echo $this->lang->line('amount'); ?>(<?php echo $currency_symbol; ?>)</th>
                        </tr>
                        <?php
                        $j = 0;
                        foreach ($allowance as $key => $value) {
                            ?>
                            <tr>

                                <?php if (array_key_exists($j, $positive_allowance)) { ?>
                                    <td><?php echo $positive_allowance[$j]["allowance_type"]; ?></td>
                                    <td class="pttright reborder"><?php echo $positive_allowance[$j]["amount"]; ?></td>
                                <?php } ?>
                                <?php if (array_key_exists($j, $negative_allowance)) { ?>

                                    <td class="pttleft"><?php echo $negative_allowance[$j]["allowance_type"]; ?></td>
                                    <td class="text-right"><?php echo $negative_allowance[$j]["amount"]; ?></td>
                                <?php } ?>
                            </tr>
                            <?php $j++;
                        }
                        ?>

                        <tr>
                            <th><?php echo $this->lang->line('total'); ?> <?php echo $this->lang->line('earning'); ?></th>
                            <th class="pttright reborder"><?php echo $result["total_allowance"] ?></th>
                            <th class="pttleft"><?php echo $this->lang->line('total'); ?> <?php echo $this->lang->line('deduction'); ?></th>
                            <th class="text-right"><?php echo $result["total_deduction"] ?></th>
                        </tr>  
                    </table>   

                    <table class="totaltable table table-striped table-responsive">
                        <tr>
                            <th width="20%"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></th> 
                            <td><?php echo $payment_mode[$result["payment_mode"]]; ?></td>
                        </tr>
                        <tr>
                            <th width="20%"><?php echo $this->lang->line('basic_salary'); ?>(<?php echo $currency_symbol; ?>)</th> 
                            <td><?php echo $result["basic"] ?></td>
                        </tr>

                        <tr>
                            <th width="20%"><?php echo $this->lang->line('gross_salary'); ?>(<?php echo $currency_symbol; ?>)</th> 
                            <td><?php echo $result["basic"] + $result["total_allowance"] ?></td>
                        </tr>
<?php if (!empty($result["tax"])) { ?>

                            <tr>
                                <th width="20%"><?php echo $this->lang->line('tax'); ?>(<?php echo $currency_symbol; ?>)</th> 
                                <td><?php echo $result["tax"] ?></td>
                            </tr>


                        <?php }
                        ?>
                        <tr>
                            <th width="20%"><?php echo $this->lang->line('net_salary'); ?>(<?php echo $currency_symbol; ?>)</th> 
                            <td><?php echo $result["net_salary"] ?></td>
                        </tr>
                          <tr>


                            <td align="center">
                                <div style="position: absolute;left:15px"><?php $this->setting_model->get_payslipfooter(); ?> <p ></p></div>
                                
                            </td>
                        </tr>
                        
                    </table>  
                   
                </div>
            </div>
            <!--/.col (left) -->

        </div>
    </div>

</html>
