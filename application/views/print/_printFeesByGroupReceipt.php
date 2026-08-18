<?php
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
$student_info = !empty($feearray[0]) ? $feearray[0] : null;
$display_date = !empty($group['payment_date'])
    ? date($this->customlib->getSchoolDateFormat(), strtotime($group['payment_date']))
    : date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date('Y-m-d')));
$payment_info_parts = array();
if (!empty($group['payment_mode'])) {
    $payment_info_parts[] = 'Payment Mode: ' . $group['payment_mode'];
}
if (!empty($group['transaction_id'])) {
    $payment_info_parts[] = 'Transaction ID: ' . $group['transaction_id'];
}
if (!empty($group['bank_details'])) {
    $payment_info_parts[] = 'Bank Details: ' . $group['bank_details'];
}
$payment_info_line = implode(' | ', $payment_info_parts);
if (!isset($father_phone)) {
    $father_phone = '';
}
$father_phone = trim($father_phone);
if ($father_phone === '' && !empty($student_info) && !empty($student_info->father_phone)) {
    $father_phone = trim($student_info->father_phone);
}
$father_mobile_text = $father_phone !== '' ? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Father Mobile No. :<span> ' . htmlspecialchars($father_phone, ENT_QUOTES, 'UTF-8') . '</span>' : '';
?>

<div class="reciept_main">
    <div class="rec_header">
        <?php $render_fee_receipt_school_header(); ?>
    </div>
    <h3 class="Reciept"><b> <span> <strong>Student's Copy</strong></span></b></h3>
    <h3 class="Reciept"><b> <span> <strong> <?php echo $this->lang->line('payment_id'); ?> : <?php echo $group['receipt_number']; ?></strong></span></b></h3>

    <div class="generalDetail">
        <p class="date">Scholar No : <?php echo $student_info ? $student_info->admission_no : ''; ?> <span>Date : <?php echo $display_date; ?></span></p>
        <p class="detail">Student's Name :<span> <?php echo $student_info ? ($student_info->firstname . ' ' . $student_info->lastname) : ''; ?> </span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </br>
            <?php echo $this->lang->line('father_name'); ?> : <?php echo $student_info ? $student_info->father_name : ''; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Class :<span> <?php echo $student_info ? $student_info->class : ''; ?> </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Sction :<span> <?php echo $student_info ? $student_info->section : ''; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Mobile No. :<span> <?php echo $mobileno; ?></span><?php echo $father_mobile_text; ?>
        </p>
    </div>

    <div class="table rec">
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
                <?php foreach ($group['items'] as $item) { ?>
                    <tr class="dark-gray">
                        <td><?php echo $item['feeList']->code; ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount, 2, '.', ''); ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount_discount, 2, '.', ''); ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount_fine, 2, '.', ''); ?></td>
                    </tr>
                <?php } ?>
                <tr class="success">
                    <td align="left" class="text text-left"><b><?php echo $this->lang->line('grand_total'); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_paid'], 2, '.', ''); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_discount'], 2, '.', ''); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_fine'], 2, '.', ''); ?></b></td>
                </tr>
            </tbody>
        </table>
        <p><strong>Total Balance:</strong> ₹<?php echo number_format($total_balance_amount, 2); ?></p>
        <?php if (!empty($payment_info_line)) { ?>
            <p style="font-size:12px;margin-top:4px;"><strong><?php echo $payment_info_line; ?></strong></p>
        <?php } ?>
        <?php if (!empty($group['remark'])) { ?>
            <p><strong>Remark:</strong> <?php echo htmlspecialchars($group['remark']); ?></p>
        <?php } ?>
        <div class="sig"></div>
        </br>
        <p style="font-size:10px;margin-top:-49px"><b>Principal</b><b style="float:right">Sign of cashier</b></p>
        <ol style="font-size:10px;padding-left: 11px;">
            <li> <b> The next fee date is :  </b> </li>
            <li> <b>  Fees once deposited, will not be refunded in any case. </b> </li>
        </ol>
    </div>
</div>

<hr style="border: 1px dashed #000; margin: 20px 0;">

<div class="reciept_main2">
    <div class="rec_header">
        <?php $render_fee_receipt_school_header(); ?>
    </div>
    <h3 class="Reciept"><b> <span> <strong>School's Copy</strong></span></b></h3>
    <h3 class="Reciept"><b> <span> <strong> <?php echo $this->lang->line('payment_id'); ?> : <?php echo $group['receipt_number']; ?></strong></span></b></h3>

    <div class="generalDetail">
        <p class="date">Scholar No : <?php echo $student_info ? $student_info->admission_no : ''; ?> <span>Date : <?php echo $display_date; ?></span></p>
        <p class="detail">Student's Name :<span> <?php echo $student_info ? ($student_info->firstname . ' ' . $student_info->lastname) : ''; ?> </span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </br>
            <?php echo $this->lang->line('father_name'); ?> : <?php echo $student_info ? $student_info->father_name : ''; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Class :<span> <?php echo $student_info ? $student_info->class : ''; ?> </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Sction :<span> <?php echo $student_info ? $student_info->section : ''; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Mobile No. :<span> <?php echo $mobileno; ?></span><?php echo $father_mobile_text; ?>
        </p>
    </div>

    <div class="table rec">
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
                <?php foreach ($group['items'] as $item) { ?>
                    <tr class="dark-gray">
                        <td><?php echo $item['feeList']->code; ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount, 2, '.', ''); ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount_discount, 2, '.', ''); ?></td>
                        <td class="text text-right"><?php echo $currency_symbol . number_format($item['deposit']->amount_fine, 2, '.', ''); ?></td>
                    </tr>
                <?php } ?>
                <tr class="success">
                    <td align="left" class="text text-left"><b><?php echo $this->lang->line('grand_total'); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_paid'], 2, '.', ''); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_discount'], 2, '.', ''); ?></b></td>
                    <td class="text text-right"><b><?php echo $currency_symbol . number_format($group['total_fine'], 2, '.', ''); ?></b></td>
                </tr>
            </tbody>
        </table>
        <p><strong>Total Balance:</strong> ₹<?php echo number_format($total_balance_amount, 2); ?></p>
        <?php if (!empty($payment_info_line)) { ?>
            <p style="font-size:12px;margin-top:4px;"><strong><?php echo $payment_info_line; ?></strong></p>
        <?php } ?>
        <?php if (!empty($group['remark'])) { ?>
            <p><strong>Remark:</strong> <?php echo htmlspecialchars($group['remark']); ?></p>
        <?php } ?>
        <div class="sig"></div>
        </br>
        <p style="font-size:10px;margin-top:-49px"><b>Principal</b><b style="float:right">Sign of cashier</b></p>
        <ol style="font-size:10px;padding-left: 11px;">
            <li> <b>  Fees once deposited, will not be refunded in any case. </b> </li>
        </ol>
    </div>
</div>
