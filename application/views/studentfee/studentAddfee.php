<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$language = $this->customlib->getLanguage();
$language_name = $language["short_code"];

if (!function_exists('smart_fee_amount_base')) {
    function smart_fee_amount_base($fee_value)
    {
        if (!empty($fee_value->is_system) && isset($fee_value->student_fees_master_amount)) {
            return (float) $fee_value->student_fees_master_amount;
        }

        return (float) $fee_value->amount;
    }
}

if (!function_exists('smart_fee_paid_meta')) {
    function smart_fee_paid_meta($amount_detail)
    {
        $meta = array('paid' => 0, 'discount' => 0, 'fine' => 0);
        if (empty($amount_detail)) {
            return $meta;
        }

        $details = json_decode($amount_detail);
        if (!is_object($details) && !is_array($details)) {
            return $meta;
        }

        foreach ($details as $detail) {
            $meta['paid']     += isset($detail->amount) ? (float) $detail->amount : 0;
            $meta['discount'] += isset($detail->amount_discount) ? (float) $detail->amount_discount : 0;
            $meta['fine']     += isset($detail->amount_fine) ? (float) $detail->amount_fine : 0;
        }

        return $meta;
    }
}

if (!function_exists('smart_fee_due_days')) {
    function smart_fee_due_days($due_date)
    {
        if (empty($due_date) || $due_date == '0000-00-00') {
            return 0;
        }

        $days = floor((strtotime(date('Y-m-d')) - strtotime($due_date)) / 86400);
        return $days > 0 ? (int) $days : 0;
    }
}

if (!function_exists('smart_fee_is_empty_previous_balance')) {
    function smart_fee_is_empty_previous_balance($fee_value, $base_amount, $paid_meta)
    {
        $group_name = isset($fee_value->name) ? strtolower(trim((string) $fee_value->name)) : '';
        $fee_code   = isset($fee_value->code) ? strtolower(trim((string) $fee_value->code)) : '';

        return $group_name === 'balance master'
            && $fee_code === 'previous session balance'
            && abs((float) $base_amount) < 0.00001
            && abs((float) $paid_meta['paid']) < 0.00001
            && abs((float) $paid_meta['discount']) < 0.00001
            && abs((float) $paid_meta['fine']) < 0.00001;
    }
}

if (!function_exists('smart_fee_money')) {
    function smart_fee_money($amount, $currency_symbol)
    {
        return $currency_symbol . number_format((float) $amount, 2, '.', '');
    }
}

$smart_fee_summary = array(
    'total_amount'        => 0,
    'total_paid'          => 0,
    'total_discount'      => 0,
    'total_fine'          => 0,
    'total_balance'       => 0,
    'transport_due'       => 0,
    'overdue_count'       => 0,
    'critical_count'      => 0,
    'unpaid_count'        => 0,
    'partial_count'       => 0,
    'due_items'           => 0,
    'max_due_days'        => 0,
    'next_due_date'       => '',
);

foreach ($student_due_fee as $fee) {
    foreach ($fee->fees as $fee_value) {
        $base_amount = smart_fee_amount_base($fee_value);
        $paid_meta   = smart_fee_paid_meta($fee_value->amount_detail);
        if (smart_fee_is_empty_previous_balance($fee_value, $base_amount, $paid_meta)) {
            continue;
        }
        $balance     = max(0, $base_amount - ($paid_meta['paid'] + $paid_meta['discount']));
        $due_days    = smart_fee_due_days($fee_value->due_date);

        $smart_fee_summary['total_amount']   += $base_amount;
        $smart_fee_summary['total_paid']     += $paid_meta['paid'];
        $smart_fee_summary['total_discount'] += $paid_meta['discount'];
        $smart_fee_summary['total_fine']     += $paid_meta['fine'];
        $smart_fee_summary['total_balance']  += $balance;
        $smart_fee_summary['max_due_days']    = max($smart_fee_summary['max_due_days'], $due_days);

        if ($balance > 0) {
            $smart_fee_summary['due_items']++;
            if (strtolower(trim($fee_value->name)) == 'transport fees' || strtolower(trim($fee_value->code)) == 'transport fees') {
                $smart_fee_summary['transport_due'] += $balance;
            }
            if ($due_days > 0) {
                $smart_fee_summary['overdue_count']++;
            }
            if ($due_days >= 31) {
                $smart_fee_summary['critical_count']++;
            }
            if ($paid_meta['paid'] > 0 || $paid_meta['discount'] > 0) {
                $smart_fee_summary['partial_count']++;
            } else {
                $smart_fee_summary['unpaid_count']++;
            }
            if (!empty($fee_value->due_date) && $fee_value->due_date != '0000-00-00' && ($smart_fee_summary['next_due_date'] == '' || strtotime($fee_value->due_date) < strtotime($smart_fee_summary['next_due_date']))) {
                $smart_fee_summary['next_due_date'] = $fee_value->due_date;
            }
        }
    }
}
?>
<style>
    .smart-fee-panel {
        border: 1px solid #dfe5eb;
        background: #fff;
        border-radius: 6px;
        margin-bottom: 12px;
        padding: 12px;
    }
    .smart-fee-panel .smart-card {
        border-left: 4px solid #3c8dbc;
        background: #f9fbfd;
        min-height: 82px;
        padding: 10px 12px;
        margin-bottom: 8px;
    }
    .smart-fee-panel .smart-card.due { border-left-color: #d9534f; }
    .smart-fee-panel .smart-card.transport { border-left-color: #f0ad4e; }
    .smart-fee-panel .smart-card.ok { border-left-color: #00a65a; }
    .smart-fee-panel .smart-label {
        color: #64707d;
        font-size: 12px;
        text-transform: uppercase;
    }
    .smart-fee-panel .smart-value {
        color: #1f2d3d;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2;
        margin-top: 4px;
    }
    .smart-fee-panel .smart-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 4px;
    }
    .smart-fee-actions .btn {
        margin: 2px 2px 2px 0;
    }
    .smart-fee-modal-summary {
        border: 1px solid #dfe5eb;
        background: #f9fbfd;
        border-radius: 6px;
        padding: 10px 12px;
        margin-bottom: 12px;
    }
    .smart-fee-modal-summary .smart-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 5px;
    }
    .smart-fee-modal-summary .smart-line:last-child {
        margin-bottom: 0;
    }
    .smart-fee-modal-summary .smart-strong {
        font-weight: 700;
        color: #1f2d3d;
    }
    .smart-quick-pay {
        margin: -4px 0 10px 25%;
        padding-left: 15px;
    }
    .smart-quick-pay .btn {
        margin: 0 3px 4px 0;
    }
    .smart-pay-preview {
        border-top: 1px solid #e7ecf1;
        margin-top: 8px;
        padding-top: 8px;
        color: #53616f;
        font-size: 12px;
    }
    .smart-pay-preview b {
        color: #1f2d3d;
    }
    .smart-row-note {
        font-size: 11px;
        color: #7b8794;
        margin-top: 2px;
    }
</style>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12">
            <section class="content-header">
                <h1>
                    <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?><small><?php echo $this->lang->line('student_fee'); ?></small></h1>
            </section>
        </div>
        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">
                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar" class="studentsideclose"><i class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) {
                                ?>
                                <li <?php
                                if ($student["section_id"] == $svalue["section_id"]) {
                                    echo "class='active'";
                                }
                                ?> ><a href="#section<?php echo $svalue["section_id"] ?>" data-toggle="tab"><?php print_r($svalue["section"]); ?></a></li>
                                <?php } ?>
                        </ul>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <?php foreach ($class_section as $skey => $snvalue) {
                            ?>
                            <div class="tab-pane <?php
                            if ($student["section_id"] == $snvalue["section_id"]) {
                                echo "active";
                            }
                            ?>" id="section<?php echo $snvalue["section_id"]; ?>">
                                 <?php
                                 foreach ($studentlistbysection as $stkey => $stvalue) {
                                     if ($stvalue['section_id'] == $snvalue["section_id"]) {
                                         ?>
                                        <div class="studentname">
                                            <a class="" href="<?php echo base_url() . "studentfee/addfee/" . $stvalue["id"] ?>">
                                                <div class="icon"><img src="<?php echo base_url() . $stvalue["image"]; ?>" alt="User Image"></div>
                                                <div class="student-tittle"><?php echo $stvalue["firstname"] . " " . $stvalue["lastname"]; ?></div></a>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        <?php } ?>
                        <div class="tab-pane" id="sectionB">
                            <h3 class="control-sidebar-heading">Recent Activity 2</h3>
                        </div>

                        <div class="tab-pane" id="sectionC">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <div class="tab-pane" id="sectionD">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <!-- /.tab-pane -->
                    </div>
                </div>
            </aside>
        </div></div>
    <!-- /.control-sidebar -->
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                            </div>
                            <div class="col-md-8">
                                <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs">
                                        <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div><!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sfborder">
                                    <div class="col-md-2">
                                        <img width="115" height="115" class="round5" src="<?php
                                        if (!empty($student['image'])) {
                                            echo base_url() . $student['image'];
                                        } else {
                                            echo base_url() . "uploads/student_images/no_image.png";
                                        }
                                        ?>" alt="No Image">
                                    </div>

                                    <div class="col-md-10">
                                        <div class="row">
                                            <table class="table table-striped mb0 font13">
                                                <tbody>
                                                    <tr>
                                                        <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                                                        <td class="bozero"><?php echo $student['firstname'] . " " . $student['lastname'] ?></td>

                                                        <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                                                        <td class="bozero"><?php echo $student['class'] . " (" . $student['section'] . ")" ?> </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                                        <td><?php echo $student['father_name']; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $student['admission_no']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                        <td><?php echo $student['mobileno']; ?></td>
                                                        <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                        <td> <?php echo $student['roll_no']; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('category'); ?></th>
                                                        <td>
                                                            <?php
                                                            foreach ($categorylist as $value) {
                                                                if ($student['category_id'] == $value['id']) {
                                                                    echo $value['category'];
                                                                }
                                                            }
                                                            ?>
                                                        </td>
                                                        <th><?php echo $this->lang->line('rte'); ?></th>
                                                        <td><b class="text-danger"> <?php echo $student['rte']; ?> </b>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div></div>
                            <div class="col-md-12">
                                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"></div>
                            </div>
                        </div>
                        <div class="row no-print">
                            <div class="col-md-12">
                                <div class="smart-fee-panel">
                                    <div class="row">
                                        <div class="col-md-3 col-sm-6">
                                            <div class="smart-card due">
                                                <div class="smart-label">Total Due</div>
                                                <div class="smart-value"><?php echo smart_fee_money($smart_fee_summary['total_balance'], $currency_symbol); ?></div>
                                                <div class="smart-note"><?php echo $smart_fee_summary['due_items']; ?> pending item(s)</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <div class="smart-card transport">
                                                <div class="smart-label">Transport Due</div>
                                                <div class="smart-value"><?php echo smart_fee_money($smart_fee_summary['transport_due'], $currency_symbol); ?></div>
                                                <div class="smart-note">Auto synced from route fare</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <div class="smart-card">
                                                <div class="smart-label">Overdue Risk</div>
                                                <div class="smart-value"><?php echo $smart_fee_summary['overdue_count']; ?></div>
                                                <div class="smart-note"><?php echo $smart_fee_summary['critical_count']; ?> item(s) are 31+ days</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <div class="smart-card ok">
                                                <div class="smart-label">Paid Till Now</div>
                                                <div class="smart-value"><?php echo smart_fee_money($smart_fee_summary['total_paid'], $currency_symbol); ?></div>
                                                <div class="smart-note">Discount: <?php echo smart_fee_money($smart_fee_summary['total_discount'], $currency_symbol); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="smart-fee-actions">
                                        <button type="button" class="btn btn-xs btn-danger smartSelectDue" data-filter="overdue"><i class="fa fa-clock-o"></i> Select Overdue</button>
                                        <button type="button" class="btn btn-xs btn-warning smartSelectDue" data-filter="transport"><i class="fa fa-bus"></i> Select Transport</button>
                                        <button type="button" class="btn btn-xs btn-primary smartSelectDue" data-filter="all_due"><i class="fa fa-check-square-o"></i> Select All Due</button>
                                        <button type="button" class="btn btn-xs btn-default smartSelectDue" data-filter="clear"><i class="fa fa-square-o"></i> Clear</button>
                                        <span class="text-muted m-l-sm">
                                            <?php if (!empty($smart_fee_summary['next_due_date'])) { ?>
                                                Next pending due date: <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($smart_fee_summary['next_due_date'])); ?>
                                            <?php } else { ?>
                                                No pending fee item.
                                            <?php } ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mDMb10">
                                <a href="#" class="btn btn-sm btn-info printSelected"><i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> </a>

                                <button type="button" class="btn btn-sm btn-warning collectSelected" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><i class="fa fa-money"></i> <?php echo $this->lang->line('collect')." ".$this->lang->line('selected')?></button>

                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div class="download_label"><?php echo $this->lang->line('student_fees') . ": " . $student['firstname'] . " " . $student['lastname'] ?> </div>
                            <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        <th style="width: 10px"><input type="checkbox" id="select_all"/></th>
                                        <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                        <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text text-right"><?php echo $this->lang->line('amount') ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?></th>
                                        <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                        <th  class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                        <th class="text text-right" ><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('action'); ?></th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;

                                    foreach ($student_due_fee as $key => $fee) {

                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                            $fee_paid_meta = smart_fee_paid_meta($fee_value->amount_detail);
                                            $fee_paid      = $fee_paid_meta['paid'];
                                            $fee_discount  = $fee_paid_meta['discount'];
                                            $fee_fine      = $fee_paid_meta['fine'];
                                            $fee_base_amount = smart_fee_amount_base($fee_value);
                                            if (smart_fee_is_empty_previous_balance($fee_value, $fee_base_amount, $fee_paid_meta)) {
                                                continue;
                                            }
                                            $is_transport_fee = (strtolower(trim($fee_value->name)) == 'transport fees' || strtolower(trim($fee_value->code)) == 'transport fees') ? 1 : 0;
                                            $fee_due_days = smart_fee_due_days($fee_value->due_date);

                                            $total_amount = $total_amount + $fee_base_amount;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $fee_base_amount - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            ?>
                                            <?php
                                            if ($feetype_balance > 0 && $fee_due_days > 0) {
                                                ?>
                                                <tr class="danger font12 smart-fee-row" data-balance="<?php echo number_format((float) $feetype_balance, 2, '.', ''); ?>" data-overdue="1" data-transport="<?php echo $is_transport_fee; ?>">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray smart-fee-row" data-balance="<?php echo number_format((float) $feetype_balance, 2, '.', ''); ?>" data-overdue="0" data-transport="<?php echo $is_transport_fee; ?>">
                                                    <?php
                                                }
                                                ?>
                                                <td><input class="checkbox" type="checkbox" name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>" data-balance="<?php echo number_format((float) $feetype_balance, 2, '.', ''); ?>" data-overdue="<?php echo $fee_due_days > 0 ? 1 : 0; ?>" data-transport="<?php echo $is_transport_fee; ?>"></td>
                                                <td align="left"><?php
                                                    echo $fee_value->name;
                                                    if ($is_transport_fee) {
                                                        echo '<div class="smart-row-note"><i class="fa fa-bus"></i> Route fare linked</div>';
                                                    } elseif ($fee_due_days >= 31) {
                                                        echo '<div class="smart-row-note text-danger"><i class="fa fa-warning"></i> ' . $fee_due_days . ' days overdue</div>';
                                                    }
                                                    ?></td>
                                                <td align="left"><?php echo $fee_value->code; ?></td>
                                                <td align="left" class="text text-left">

                                                    <?php
                                                    if ($fee_value->due_date == "0000-00-00") {
                                                        
                                                    } else {

                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                    }
                                                    ?>
                                                </td>
                                                <td align="left" class="text text-left width85">
                                                    <?php
                                                    if ($feetype_balance == 0) {
                                                        ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                    } else if (!empty($fee_value->amount_detail)) {
                                                        ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                    } else {
                                                        ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                        }
                                                        ?>

                                                </td>
                                                <td class="text text-right"><?php echo number_format($fee_base_amount, 2, '.', ''); ?></td>

                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_discount, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_fine, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_paid, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    $display_none = "ss-none";
                                                    if ($feetype_balance > 0) {
                                                        $display_none = "";

                                                        echo (number_format($feetype_balance, 2, '.', ''));
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group pull-right">
                                                        <button type="button" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                data-balance="<?php echo number_format((float) $feetype_balance, 2, '.', ''); ?>"
                                                                data-overdue="<?php echo $fee_due_days; ?>"
                                                                data-transport="<?php echo $is_transport_fee; ?>"
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                title="<?php echo $this->lang->line('add_fees'); ?>" data-toggle="modal" data-target="#myFeesModal"
                                                                ><i class="fa fa-plus"></i></button>


                                                        <button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"></i> </button>
                                                    </div>
                                                </td>


                                            </tr>

                                            <?php
                                            if (!empty($fee_value->amount_detail)) {

                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    ?>
                                                    <tr class="white-td">
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                        <td class="text text-left">


                                                            <a href="#" data-toggle="popover" class="detail_popover" > <?php echo !empty($fee_deposits_value->receipt_number) ? $fee_deposits_value->receipt_number : ($fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no); ?></a>
                                                            <div class="fee_detail_popover" style="display: none">
                                                                <?php
                                                                if ($fee_deposits_value->description == "") {
                                                                    ?>
                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>


                                                        </td>
                                                        <td class="text text-left"><?php echo $fee_deposits_value->payment_mode; ?></td>
                                                        <td class="text text-left">

                                                            <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                                        </td>
                                                        <td class="text text-right"><?php echo number_format((float) $fee_deposits_value->amount_discount, 2, '.', ''); ?></td>
                                                        <td class="text text-right"><?php echo number_format((float) $fee_deposits_value->amount_fine, 2, '.', ''); ?></td>
                                                        <td class="text text-right"><?php echo number_format((float) $fee_deposits_value->amount, 2, '.', ''); ?></td>
                                                        <td></td>
                                                        <td class="text text-right">
                                                            <div class="btn-group pull-right">

                                                                <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                    <button class="btn btn-default btn-xs" data-invoiceno="<?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?>" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>" data-toggle="modal" data-target="#confirm-delete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                        <i class="fa fa-undo"> </i>
                                                                    </button>
                                                                <?php } ?>
                                                                <button  class="btn btn-xs btn-default printDoc" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>"  title="<?php echo $this->lang->line('print'); ?>"><i class="fa fa-print"></i> </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <?php
                                    if (!empty($student_discount_fee)) {

                                        foreach ($student_discount_fee as $discount_key => $discount_value) {
                                            ?>
                                            <tr class="dark-light">
                                                <td></td>
                                                <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                <td align="left">
                                                    <?php echo $discount_value['code']; ?>
                                                </td>
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php
                                                    if ($discount_value['status'] == "applied") {
                                                        ?>
                                                        <a href="#" data-toggle="popover" class="detail_popover" >

                                                            <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                        </a>
                                                        <div class="fee_detail_popover" style="display: none">
                                                            <?php
                                                            if ($discount_value['student_fees_discount_description'] == "") {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $discount_value['student_fees_discount_description'] ?></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                        <?php
                                                    } else {
                                                        echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                    }
                                                    ?>

                                                </td>
                                                <td></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td  class="text text-right">
                                                    <?php
                                                    $alot_fee_discount = $alot_fee_discount;
                                                    ?>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group pull-right">
                                                        <?php
                                                        if ($discount_value['status'] == "applied") {
                                                            ?>

                                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                <button class="btn btn-default btn-xs" data-discounttitle="<?php echo $discount_value['code']; ?>" data-discountid="<?php echo $discount_value['id']; ?>" data-toggle="modal" data-target="#confirm-discountdelete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                    <i class="fa fa-undo"> </i>
                                                                </button>
                                                                <?php
                                                            }
                                                        }
                                                        ?>

                                                        <button type="button" data-modal_title="<?php echo $this->lang->line('discount') . " : " . $discount_value['code']; ?>" data-student_fees_discount_id="<?php echo $discount_value['id']; ?>"
                                                                class="btn btn-xs btn-default applydiscount"
                                                                title="<?php echo $this->lang->line('apply_discount'); ?>"
                                                                ><i class="fa fa-check"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>


                                    <tr class="box box-solid total-bg">
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left" ><?php echo $this->lang->line('grand_total'); ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>

                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right total_balance_amount">
                                            <?php echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', '')); ?>
                                        
                                        </td>
                                        

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>

    </section>

</div>


<div class="modal fade" id="myFeesModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                    <div class="box-body">
                        <input  type="hidden" class="form-control" id="parent_app_key" value="<?php echo $student['parent_app_key'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="guardian_phone" value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="guardian_email" value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="smart_balance" value="0" readonly="readonly"/>
                        <div class="smart-fee-modal-summary">
                            <div class="smart-line">
                                <span>Selected Fee</span>
                                <span class="smart-strong smart_fee_modal_item">-</span>
                            </div>
                            <div class="smart-line">
                                <span>Remaining Balance</span>
                                <span class="smart-strong smart_fee_modal_balance"><?php echo $currency_symbol; ?>0.00</span>
                            </div>
                            <div class="smart-line">
                                <span>Risk</span>
                                <span class="smart_fee_modal_risk text-muted">Current</span>
                            </div>
                            <div class="smart-pay-preview">
                                Total pay now: <b class="smart_fee_pay_now"><?php echo $currency_symbol; ?>0.00</b>
                                <span class="pull-right">After payment due: <b class="smart_fee_after_due"><?php echo $currency_symbol; ?>0.00</b></span>
                                <div class="text-danger smart_fee_modal_error" style="display:none;"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="date" name="admission_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" readonly="readonly"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>
                        <div class="smart-quick-pay">
                            <button type="button" class="btn btn-xs btn-default smartQuickAmount" data-percent="25">25%</button>
                            <button type="button" class="btn btn-xs btn-default smartQuickAmount" data-percent="50">50%</button>
                            <button type="button" class="btn btn-xs btn-default smartQuickAmount" data-percent="100">Full Due</button>
                            <button type="button" class="btn btn-xs btn-default smartQuickAmount" data-percent="0">Clear Amount</button>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">
                              <div class="row">  
                                <div class="col-md-5 col-sm-5">
                                    <div class="">
                                        <input type="text" class="form-control" id="amount_discount" value="0">

                                        <span class="text-danger" id="amount_error"></span></div>
                                </div>
                                <div class="col-md-2 col-sm-2 ltextright">

                                    <label for="inputPassword3" class="control-label"><?php echo $this->lang->line('fine'); ?><small class="req">*</small></label>
                                </div>
                                <div class="col-md-5 col-sm-5">
                                    <div class="">
                                        <input type="text" class="form-control" id="amount_fine" value="0">

                                        <span class="text-danger" id="amount_fine_error"></span>
                                    </div>
                                </div>
                              </div>  
                            </div><!--./col-sm-9-->
                        </div>




                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cash" checked="checked"><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="OnlinePay"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group" id="account_bank_ledger_group" style="display: none;">
                            <label for="account_bank_ledger_id" class="col-sm-3 control-label">School Bank Account <small class="req">*</small></label>
                            <div class="col-sm-9">
                                <select class="form-control" id="account_bank_ledger_id">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ((isset($account_bank_ledgers) ? $account_bank_ledgers : array()) as $bank_ledger) { ?>
                                        <option value="<?php echo $bank_ledger['id']; ?>"><?php echo html_escape($bank_ledger['name']); ?><?php echo !empty($bank_ledger['account_number']) ? ' - ' . html_escape($bank_ledger['account_number']) : ''; ?></option>
                                    <?php } ?>
                                </select>
                                <span class="text-danger" id="account_bank_ledger_id_error"></span>
                            </div>
                        </div>
                        <!-- Online Payment Fields -->
                        <div class="form-group" id="transaction_id_group" style="display: none;">
                            <label for="inputPassword3" class="col-sm-3 control-label">Transaction ID <small class="req">*</small></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="transaction_id" placeholder="Enter Transaction ID">
                                <span class="text-danger" id="transaction_id_error"></span>
                            </div>
                        </div>
                        <div class="form-group" id="bank_details_group" style="display: none;">
                            <label for="inputPassword3" class="col-sm-3 control-label">Bank Details <small class="req">*</small></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="bank_details" placeholder="e.g., SBI - Account ending in 1234">
                                <span class="text-danger" id="bank_details_error"></span>
                            </div>
                        </div>
                        <!-- End Online Payment Fields -->
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button>
               
            </div>
        </div>

    </div>
</div>



<div class="modal fade" id="myDisApplyModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center discount_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body">
                        <input  type="hidden" class="form-control" id="student_fees_discount_id"  value=""/>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment_id'); ?> </label><small class="req">*</small>
                            <div class="col-sm-9">

                                <input type="text" class="form-control" id="discount_payment_id" >

                                <span class="text-danger" id="discount_payment_id_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('description'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="dis_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="box-body">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="button" class="btn cfees dis_apply_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('apply_discount'); ?></button>
                </div>
            </div>
        </div>

    </div>
</div>


<div class="delmodal modal fade" id="confirm-discountdelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to revert <b class="discount_title"></b> discount, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="discount_id"  id="discount_id" value="">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-discountdel"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="delmodal modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to delete <b class="invoice_no"></b> invoice, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="main_invoice"  id="main_invoice" value="">
                <input type="hidden" name="sub_invoice" id="sub_invoice"  value="">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="norecord modal fade" id="confirm-norecord" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">


                <p>No Record Found --r</p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>

            </div>
        </div>
    </div>
</div>



<div id="listCollectionModal" class="modal fade">
    <div class="modal-dialog modal-lg smart-collect-dialog">
        <form action="<?php echo site_url('studentfee/addfeegrp'); ?>" method="POST" id="collect_fee_group">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('collect')." ".$this->lang->line('fees');?></h4>
                </div>
                <div class="modal-body">
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><i class="fa fa-times"></i> <?php echo $this->lang->line('cancel'); ?></button>
                    <button type="submit" class="btn btn-primary payment_collect" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing"><i class="fa fa-money"></i> <?php echo $this->lang->line('pay');?></button>
                </div>
            </div>
        </form>
    </div>
</div>




<script type="text/javascript">
    $(document).ready(function () {
        // Handle payment mode change for online payment fields
        $(document).on('change', '#myFeesModal input[name="payment_mode_fee"]', function() {
            var payment_mode = $(this).val();
            if (payment_mode === 'Cash') {
                $('#account_bank_ledger_group').hide();
                $('#account_bank_ledger_id').prop('required', false).val('');
            } else {
                $('#account_bank_ledger_group').show();
                $('#account_bank_ledger_id').prop('required', true);
            }
            if (payment_mode === 'OnlinePay') {
                $('#transaction_id_group').show();
                $('#bank_details_group').show();
                $('#transaction_id').prop('required', true);
                $('#bank_details').prop('required', true);
            } else {
                $('#transaction_id_group').hide();
                $('#bank_details_group').hide();
                $('#transaction_id').prop('required', false);
                $('#bank_details').prop('required', false);
                $('#transaction_id').val('');
                $('#bank_details').val('');
            }
        });
        
        $(document).on('click', '.printDoc', function () {
            var main_invoice = $(this).data('main_invoice');
            var sub_invoice = $(this).data('sub_invoice');
            var student_session_id = '<?php echo $student['student_session_id'] ?>';
            var total_balance_amount = $('.total_balance_amount').text().replace(/[^\d.]/g, '');
            var mobileno =  '<?php echo $student['mobileno'] ?>';
            var father_phone = '<?php echo isset($student['father_phone']) ? $student['father_phone'] : ''; ?>';
            var description = '<?php echo $fee_deposits_value->description  ?>';             
            //alert("Dis Description Value: " + description);
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByName") ?>',
                type: 'post',
                data: {'student_session_id': student_session_id, 'main_invoice': main_invoice, 'sub_invoice': sub_invoice, 'total_balance_amount': total_balance_amount, 'mobileno': mobileno, 'father_phone': father_phone, 'description': description},
                success: function (response) {
                    Popup(response);
                }
            });
        });
        $(document).on('click', '.printInv', function () {
            var fee_master_id = $(this).data('fee_master_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');
            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByGroup") ?>',
                type: 'post',
                data: {'fee_groups_feetype_id': fee_groups_feetype_id, 'fee_master_id': fee_master_id, 'fee_session_group_id': fee_session_group_id},
                success: function (response) {
                    Popup(response);
                }
            });
        });
    });
</script>


<script type="text/javascript">
    $(document).on('click', '.save_button', function (e) {
        var $this = $(this);
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var amount = $('#amount').val();

        var amount_discount = $('#amount_discount').val();
        var amount_fine = $('#amount_fine').val();
        var description = $('#description').val();
        var parent_app_key = $('#parent_app_key').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        var payment_mode = $('#myFeesModal input[name="payment_mode_fee"]:checked').val();
        var student_fees_discount_id = $('#discount_group').val();
        var transaction_id = $('#transaction_id').val();
        var bank_details = $('#bank_details').val();
        var account_bank_ledger_id = $('#account_bank_ledger_id').val();
        
        $.ajax({
            url: '<?php echo site_url("studentfee/addstudentfee") ?>',
            type: 'post',
            data: {date: date, type: feetype, amount: amount, amount_discount: amount_discount, amount_fine: amount_fine, description: description, student_fees_master_id: student_fees_master_id, fee_groups_feetype_id: fee_groups_feetype_id, payment_mode: payment_mode, guardian_phone: guardian_phone, guardian_email: guardian_email, student_fees_discount_id: student_fees_discount_id, parent_app_key: parent_app_key, transaction_id: transaction_id, bank_details: bank_details, account_bank_ledger_id: account_bank_ledger_id},
            dataType: 'json',
            success: function (response) {
                // console.log(response);
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });
</script>


<script>
    var base_url = '<?php echo base_url() ?>';
    var smartFeeCurrency = '<?php echo $currency_symbol; ?>';

    function smartFeeNumber(value) {
        value = parseFloat(value);
        return isNaN(value) ? 0 : value;
    }

    function smartFeeFormat(value) {
        return smartFeeCurrency + smartFeeNumber(value).toFixed(2);
    }

    function updateSmartFeeModalPreview() {
        var balance = smartFeeNumber($('#smart_balance').val());
        var amount = smartFeeNumber($('#amount').val());
        var discount = smartFeeNumber($('#amount_discount').val());
        var fine = smartFeeNumber($('#amount_fine').val());
        var payNow = amount + fine;
        var afterDue = Math.max(0, balance - (amount + discount));
        var invalid = false;
        var error = '';

        if (amount < 0 || discount < 0 || fine < 0) {
            invalid = true;
            error = 'Amount, discount aur fine zero se kam nahi ho sakte.';
        } else if ((amount + discount) > balance) {
            invalid = true;
            error = 'Amount + discount remaining balance se jyada nahi ho sakta.';
        }

        $('.smart_fee_pay_now').text(smartFeeFormat(payNow));
        $('.smart_fee_after_due').text(smartFeeFormat(afterDue));
        if (invalid) {
            $('.smart_fee_modal_error').text(error).show();
            $('.save_button').prop('disabled', true);
        } else {
            $('.smart_fee_modal_error').hide().text('');
            $('.save_button').prop('disabled', false);
        }
    }

    function syncSingleFeeAmountFromDiscount() {
        var balance = smartFeeNumber($('#smart_balance').val());
        var discount = smartFeeNumber($('#amount_discount').val());
        var amount = Math.max(0, balance - discount);

        $('#amount').val(amount.toFixed(2));
        updateSmartFeeModalPreview();
    }

    function Popup(data)
    {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({"position": "absolute", "top": "-1000000px"});
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);


        return true;
    }
    $(document).ready(function () {
        $('.delmodal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
        $('#listCollectionModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });

        $(document).on('click', '.smartSelectDue', function () {
            var filter = $(this).data('filter');
            $("input[name='fee_checkbox']").prop('checked', false);

            if (filter === 'clear') {
                return;
            }

            $("input[name='fee_checkbox']").each(function () {
                var balance = smartFeeNumber($(this).data('balance'));
                var shouldSelect = false;

                if (filter === 'all_due' && balance > 0) {
                    shouldSelect = true;
                } else if (filter === 'overdue' && balance > 0 && Number($(this).data('overdue')) === 1) {
                    shouldSelect = true;
                } else if (filter === 'transport' && balance > 0 && Number($(this).data('transport')) === 1) {
                    shouldSelect = true;
                }

                $(this).prop('checked', shouldSelect);
            });
        });

        $('#confirm-delete').on('show.bs.modal', function (e) {
            $('.invoice_no', this).text("");
            $('#main_invoice', this).val("");
            $('#sub_invoice', this).val("");

            $('.invoice_no', this).text($(e.relatedTarget).data('invoiceno'));
            $('#main_invoice', this).val($(e.relatedTarget).data('main_invoice'));
            $('#sub_invoice', this).val($(e.relatedTarget).data('sub_invoice'));


        });

        $('#confirm-discountdelete').on('show.bs.modal', function (e) {
            $('.discount_title', this).text("");
            $('#discount_id', this).val("");
            $('.discount_title', this).text($(e.relatedTarget).data('discounttitle'));
            $('#discount_id', this).val($(e.relatedTarget).data('discountid'));
        });

        $('#confirm-delete').on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });

        $('#confirm-discountdelete').on('click', '.btn-discountdel', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var discount_id = $('#discount_id').val();


            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteStudentDiscount") ?>',
                dataType: 'JSON',
                data: {'discount_id': discount_id},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });


        $(document).on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
    var fee_amount = 0;
    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
   
</script>
<script type="text/javascript">
    $("#myFeesModal").on('shown.bs.modal', function (e) {
        e.stopPropagation();
        var discount_group_dropdown = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        var data = $(e.relatedTarget).data();
        var modal = $(this);
        var type = data.type;
        var amount = data.amount;
        var group = data.group;
        var fee_groups_feetype_id = data.fee_groups_feetype_id;
        var student_fees_master_id = data.student_fees_master_id;
        var student_session_id = data.student_session_id;
        var due_days = Number(data.overdue) || 0;
        var is_transport = Number(data.transport) === 1;

        $('.fees_title').html("");
        $('.fees_title').html("<b>" + group + ":</b> " + type);
        $('.smart_fee_modal_item').text(group + ' / ' + type);
        $('.smart_fee_modal_risk')
            .removeClass('text-danger text-warning text-info text-muted')
            .addClass(is_transport ? 'text-info' : (due_days >= 31 ? 'text-danger' : (due_days > 0 ? 'text-warning' : 'text-muted')))
            .text(is_transport ? 'Transport fare' : (due_days >= 31 ? due_days + ' days overdue' : (due_days > 0 ? due_days + ' days overdue' : 'Current')));
        $('#fee_groups_feetype_id').val(fee_groups_feetype_id);
        $('#student_fees_master_id').val(student_fees_master_id);



        $.ajax({
            type: "post",
            url: '<?php echo site_url("studentfee/geBalanceFee") ?>',
            dataType: 'JSON',
            data: {'fee_groups_feetype_id': fee_groups_feetype_id,
                'student_fees_master_id': student_fees_master_id,
                'student_session_id': student_session_id
            },
            beforeSend: function () {
                $('#discount_group').html("");
                $("span[id$='_error']").html("");
                $('#amount').val("");
                $('#amount_discount').val("0");
                $('#amount_fine').val("0");
                $('#description').val("");
                $('#transaction_id').val("");
                $('#bank_details').val("");
                $('#account_bank_ledger_id').val("");
                $('#account_bank_ledger_group').hide();
                $('#transaction_id_group').hide();
                $('#bank_details_group').hide();
                $('input[name="payment_mode_fee"][value="Cash"]').prop('checked', true);
                $('#smart_balance').val(data.balance || 0);
                $('.smart_fee_modal_balance').text(smartFeeFormat(data.balance || 0));
                updateSmartFeeModalPreview();
                modal.addClass('modal_loading');
            },
            success: function (data) {

                if (data.status === "success") {
                    fee_amount = data.balance;

                    $('#amount').val(data.balance);
                    $('#amount_fine').val(data.remain_amount_fine);
                    $('#smart_balance').val(data.balance);
                    $('.smart_fee_modal_balance').text(smartFeeFormat(data.balance));
                    updateSmartFeeModalPreview();


                    $.each(data.discount_not_applied, function (i, obj)
                    {
                        discount_group_dropdown += "<option value=" + obj.student_fees_discount_id + " data-disamount=" + obj.amount + ">" + obj.code + "</option>";
                    });
                    $('#discount_group').append(discount_group_dropdown);




                }
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");

            },
            complete: function () {
                modal.removeClass('modal_loading');
            }
        });


    });

</script>

<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('keyup change blur', '#amount, #amount_discount, #amount_fine', updateSmartFeeModalPreview);

        $(document).on('input keyup change blur', '#myFeesModal #amount_discount', function () {
            syncSingleFeeAmountFromDiscount();
        });

        $(document).on('click', '.smartQuickAmount', function () {
            var balance = smartFeeNumber($('#smart_balance').val());
            var percent = Number($(this).data('percent'));
            var amount = percent === 0 ? 0 : (balance * percent / 100);

            $('#discount_group').val('');
            $('#amount_discount').prop('readonly', false).val('0');
            $('#amount').val(amount.toFixed(2));
            updateSmartFeeModalPreview();
        });

        $.extend($.fn.dataTable.defaults, {
            searching: false,
            ordering: false,
            paging: false,
            bSort: false,
            info: false
        });
    });
    $(document).ready(function () {
        $('.table-fixed-header').fixedHeader();
    });

//  $(window).on('resize', function () {
//    $('.header-copy').width($('.table-fixed-header').width())
//});

    (function ($) {

        $.fn.fixedHeader = function (options) {
            var config = {
                topOffset: 50
                        //bgColor: 'white'
            };
            if (options) {
                $.extend(config, options);
            }

            return this.each(function () {
                var o = $(this);

                var $win = $(window);
                var $head = $('thead.header', o);
                var isFixed = 0;
                var headTop = $head.length && $head.offset().top - config.topOffset;

                function processScroll() {
                    if (!o.is(':visible')) {
                        return;
                    }
                    if ($('thead.header-copy').size()) {
                        $('thead.header-copy').width($('thead.header').width());
                    }
                    var i;
                    var scrollTop = $win.scrollTop();
                    var t = $head.length && $head.offset().top - config.topOffset;
                    if (!isFixed && headTop !== t) {
                        headTop = t;
                    }
                    if (scrollTop >= headTop && !isFixed) {
                        isFixed = 1;
                    } else if (scrollTop <= headTop && isFixed) {
                        isFixed = 0;
                    }
                    isFixed ? $('thead.header-copy', o).offset({
                        left: $head.offset().left
                    }).removeClass('hide') : $('thead.header-copy', o).addClass('hide');
                }
                $win.on('scroll', processScroll);

                // hack sad times - holdover until rewrite for 2.1
                $head.on('click', function () {
                    if (!isFixed) {
                        setTimeout(function () {
                            $win.scrollTop($win.scrollTop() - 47);
                        }, 10);
                    }
                });

                $head.clone().removeClass('header').addClass('header-copy header-fixed').appendTo(o);
                var header_width = $head.width();
                o.find('thead.header-copy').width(header_width);
                o.find('thead.header > tr:first > th').each(function (i, h) {
                    var w = $(h).width();
                    o.find('thead.header-copy> tr > th:eq(' + i + ')').width(w);
                });
                $head.css({
                    margin: '0 auto',
                    width: o.width(),
                    'background-color': config.bgColor
                });
                processScroll();
            });
        };

    })(jQuery);


    $(".applydiscount").click(function () {
        $("span[id$='_error']").html("");
        $('.discount_title').html("");
        $('#student_fees_discount_id').val("");
        var student_fees_discount_id = $(this).data("student_fees_discount_id");
        var modal_title = $(this).data("modal_title");


        $('.discount_title').html("<b>" + modal_title + "</b>");

        $('#student_fees_discount_id').val(student_fees_discount_id);
        $('#myDisApplyModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });




    $(document).on('click', '.dis_apply_button', function (e) {
        var $this = $(this);
        $this.button('loading');

        var discount_payment_id = $('#discount_payment_id').val();
        var student_fees_discount_id = $('#student_fees_discount_id').val();
        var dis_description = $('#dis_description').val();

        $.ajax({
            url: '<?php echo site_url("admin/feediscount/applydiscount") ?>',
            type: 'post',
            data: {
                discount_payment_id: discount_payment_id,
                student_fees_discount_id: student_fees_discount_id,
                dis_description: dis_description
            },
            dataType: 'json',
            success: function (response) {
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });

</script>

<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.printSelected', function () {
            var array_to_print = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                 var description = '<?php echo $fee_deposits_value->description  ?>';  
                item = {};
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;
                item ["description"] = description;

                array_to_print.push(item);
            });
            if (array_to_print.length === 0) {
                alert("<?php echo $this->lang->line('no_record_selected');?>");
            } else {
                $.ajax({
                    url: '<?php echo site_url("studentfee/printFeesByGroupArray") ?>',
                    type: 'post',
                    data: {
                        'data': JSON.stringify(array_to_print),
                        'total_balance_amount': $('.total_balance_amount').text().replace(/[^\d.]/g, ''),
                        'mobileno': '<?php echo $student['mobileno'] ?>',
                        'father_phone': '<?php echo isset($student['father_phone']) ? $student['father_phone'] : ''; ?>'
                    },
                    success: function (response) {
                        Popup(response);
                    }
                });
            }
        });


        $(document).on('click', '.collectSelected', function () {
            var $this = $(this);
            var array_to_collect_fees = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                item = {};
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_collect_fees.push(item);
            });

            $.ajax({
                type: 'POST',
                url: base_url + "studentfee/getcollectfee",
                data: {'data': JSON.stringify(array_to_collect_fees)},
                dataType: "JSON",
                beforeSend: function () {
                    $this.button('loading');
                },
                success: function (data) {

                    $("#listCollectionModal .modal-body").html(data.view);
                    $(".date").datepicker({
                        format: date_format,
                        autoclose: true,
                       
                language: '<?php echo $language_name; ?>',
                        endDate: '+0d',
                        todayHighlight: true
                    });
                    if ($("#listCollectionModal input[name='collected_date']").val() === '') {
                        $("#listCollectionModal input[name='collected_date']").datepicker('setDate', new Date());
                    }
                    recalculateSmartCollectTotal();
                    $("#listCollectionModal").modal('show');
                    $this.button('reset');
                },
                error: function (xhr) { // if error occured
                    alert("Error occured.please try again");

                },
                complete: function () {
                    $this.button('reset');
                }
            });

        });

    });


    $(function () {
        $(document).on('change', "#discount_group", function () {
            var amount = $('option:selected', this).data('disamount');

            var balance_amount = (parseFloat(fee_amount) - parseFloat(amount)).toFixed(2);
            if (typeof amount !== typeof undefined && amount !== false) {
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', true).val(amount);
                $('div#myFeesModal').find('input#amount').val(balance_amount);
                updateSmartFeeModalPreview();

            } else {
                $('div#myFeesModal').find('input#amount').val(fee_amount);
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', false).val(0);
                updateSmartFeeModalPreview();
            }

        });
    });

    function recalculateSmartCollectTotal() {
        var payable_sum = 0;
        var invalid = false;
        var message = '';

        $('#listCollectionModal input[name="row_counter[]"]').each(function () {
            var row = $(this).val();
            var amount = smartFeeNumber($('#listCollectionModal input[name="fee_amount_' + row + '"]').val());
            var discount = smartFeeNumber($('#listCollectionModal input[name="fee_discount_' + row + '"]').val());
            var fine = smartFeeNumber($('#listCollectionModal input[name="fee_fine_' + row + '"]').val());
            var balance = smartFeeNumber($('#listCollectionModal input[name="fee_balance_' + row + '"]').val());

            if (amount < 0 || discount < 0 || fine < 0) {
                invalid = true;
                message = 'Amount, discount aur fine zero se kam nahi ho sakte.';
            } else if ((amount + discount) > balance) {
                invalid = true;
                message = 'Amount + discount remaining balance se jyada nahi ho sakta.';
            }

            payable_sum += amount + fine;
        });

        $('#listCollectionModal .amount_tot').text(payable_sum.toFixed(2));
        $('#listCollectionModal .tot_pay').val(payable_sum.toFixed(2));
        $('#listCollectionModal .collect-validation').text(message).toggle(invalid);
        $('#listCollectionModal .payment_collect').prop('disabled', invalid);
    }

    function syncCollectFeeAmountFromDiscount(discountInput) {
        var inputName = $(discountInput).attr('name');
        var row = inputName ? inputName.replace('fee_discount_', '') : '';
        var balance = smartFeeNumber($('#listCollectionModal input[name="fee_balance_' + row + '"]').val());
        var discount = smartFeeNumber($(discountInput).val());
        var amount = Math.max(0, balance - discount);

        $('#listCollectionModal input[name="fee_amount_' + row + '"]').val(amount.toFixed(2));
        recalculateSmartCollectTotal();
    }

    $(document).on('keyup change blur', '#listCollectionModal input.fees_amount_tot, #listCollectionModal input.fees_discount_tot, #listCollectionModal input.fees_fine_tot', function () {
        recalculateSmartCollectTotal();
    });

    $(document).on('input keyup change blur', '#listCollectionModal input.fees_discount_tot', function () {
        syncCollectFeeAmountFromDiscount(this);
    });

    $(document).on('click', '#listCollectionModal .collectSmartFill', function () {
        var mode = $(this).data('mode');

        $('#listCollectionModal input[name="row_counter[]"]').each(function () {
            var row = $(this).val();
            var balance = smartFeeNumber($('#listCollectionModal input[name="fee_balance_' + row + '"]').val());
            var value = balance;

            if (mode === 'half') {
                value = balance / 2;
            } else if (mode === 'clear') {
                value = 0;
            } else if (mode === 'round') {
                value = Math.round(balance);
            }

            $('#listCollectionModal input[name="fee_amount_' + row + '"]').val(value.toFixed(2));
        });

        recalculateSmartCollectTotal();
    });

    $(document).on('change', '#listCollectionModal input[name="payment_mode_fee"]', function () {
        var payment_mode = $(this).val();
        if (payment_mode === 'Cash') {
            $('#account_bank_ledger_label_collect').hide();
            $('#account_bank_ledger_group_collect').hide();
            $('#account_bank_ledger_id_collect').prop('required', false).val('');
        } else {
            $('#account_bank_ledger_label_collect').show();
            $('#account_bank_ledger_group_collect').show();
            $('#account_bank_ledger_id_collect').prop('required', true);
        }
        if (payment_mode === 'OnlinePay') {
            $('#transaction_id_label_collect').show();
            $('#transaction_id_group_collect').show();
            $('#bank_details_label_collect').show();
            $('#bank_details_group_collect').show();
            $('#transaction_id_collect').prop('required', true);
            $('#bank_details_collect').prop('required', true);
        } else {
            $('#transaction_id_label_collect').hide();
            $('#transaction_id_group_collect').hide();
            $('#bank_details_label_collect').hide();
            $('#bank_details_group_collect').hide();
            $('#transaction_id_collect').prop('required', false).val('');
            $('#bank_details_collect').prop('required', false).val('');
        }
    });

    $("#collect_fee_group").submit(function (e) {
        var form = $(this);
        var url = form.attr('action');
        var smt_btn = $(this).find("button[type=submit]");
        $.ajax({
            type: "POST",
            url: url,
            dataType: 'JSON',
            data: form.serialize(), // serializes the form's elements.
            beforeSend: function () {
                smt_btn.button('loading');
            },
            success: function (response) {

                if (response.status === 1) {

                    location.reload(true);
                } else if (response.status === 0) {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#form_collection_' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            },
            error: function (xhr) { // if error occured

                alert("Error occured.please try again");

            },
            complete: function () {
                smt_btn.button('reset');
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });

    $("#select_all").change(function () {  //"select all" change 
        $('input:checkbox').not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });

</script>
