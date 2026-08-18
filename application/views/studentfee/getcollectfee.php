<style type="text/css">
    .smart-collect-dialog {
        width: min(920px, calc(100vw - 48px));
    }
    .smart-collect-dialog .modal-content {
        background: #171b1e;
        border: 1px solid #353d44;
        border-radius: 6px;
        overflow: hidden;
    }
    .smart-collect-dialog .modal-header,
    .smart-collect-dialog .modal-footer {
        border-color: #30373e;
    }
    .smart-collect-dialog .modal-body {
        padding: 0;
        max-height: calc(100vh - 190px);
        overflow-y: auto;
        background: #171b1e;
    }
    .collect-shell {
        color: #d7dde2;
        padding: 14px 18px 0;
    }
    .collect-form-panel {
        background: #202529;
        border: 1px solid #343c43;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 12px;
    }
    .collect-form-grid {
        display: grid;
        grid-template-columns: 190px 1fr;
        gap: 10px 14px;
        align-items: center;
    }
    .collect-form-grid label {
        margin: 0;
        color: #c8cdd2;
        font-weight: 600;
        text-align: right;
    }
    .collect-form-grid .form-control {
        background: #2c3135;
        border-color: #4b545d;
        color: #e7edf2;
        border-radius: 4px;
    }
    .collect-pay-modes label {
        border: 1px solid #4b545d;
        border-radius: 4px;
        padding: 6px 10px;
        margin-right: 6px;
        background: #252a2e;
        cursor: pointer;
        color: #d7dde2;
    }
    .collect-pay-modes input {
        margin-right: 5px;
    }
    .collect-summary-top {
        display: grid;
        grid-template-columns: repeat(4, minmax(120px, 1fr));
        gap: 8px;
        margin-bottom: 12px;
    }
    .collect-summary-tile {
        background: #202529;
        border: 1px solid #343c43;
        border-left: 4px solid #3c8dbc;
        border-radius: 5px;
        padding: 9px 10px;
    }
    .collect-summary-tile.due {
        border-left-color: #d9534f;
    }
    .collect-summary-tile.warn {
        border-left-color: #f0ad4e;
    }
    .collect-summary-label {
        color: #9faab4;
        font-size: 11px;
        text-transform: uppercase;
    }
    .collect-summary-value {
        color: #f2f6f9;
        font-size: 18px;
        font-weight: 700;
        margin-top: 3px;
    }
    .fees-list {
        list-style: none;
        margin: 0;
        padding: 0 0 12px;
    }
    .collect-fee-item {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) minmax(330px, 390px);
        gap: 16px;
        align-items: start;
        background: #1f2428;
        border: 1px solid #333b42;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 9px;
    }
    .collect-fee-title {
        color: #47c7ff;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.2;
    }
    .collect-fee-code {
        color: #c5cbd1;
        font-size: 13px;
        margin-top: 3px;
    }
    .collect-fee-meta {
        color: #9faab4;
        font-size: 12px;
        margin-top: 8px;
    }
    .collect-fee-inputs {
        display: grid;
        grid-template-columns: repeat(3, minmax(92px, 1fr));
        gap: 9px;
    }
    .collect-fee-inputs label {
        display: block;
        color: #c8cdd2;
        font-size: 12px;
        margin-bottom: 4px;
    }
    .collect-fee-inputs input {
        width: 100%;
        height: 36px;
        padding: 5px 8px;
        background: #30353a;
        border: 1px solid #626b73;
        border-radius: 4px;
        color: #55d2ff;
        font-size: 15px;
        font-weight: 600;
    }
    .collect-sticky-total {
        position: sticky;
        bottom: 0;
        background: #171b1e;
        border-top: 1px solid #30373e;
        padding: 12px 0 14px;
        margin: 0 -18px;
    }
    .collect-total-inner {
        margin: 0 18px;
        background: #202529;
        border: 1px solid #343c43;
        border-radius: 6px;
        padding: 12px;
    }
    .collect-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }
    .collect-actions .btn {
        border-color: #56616b;
    }
    .collect-total-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 17px;
        font-weight: 700;
        color: #e7edf2;
    }
    .collect-total-line .amount_tot {
        font-size: 20px;
    }
    .collect-validation {
        display: none;
        color: #ff8b8b;
        margin-top: 7px;
        font-size: 12px;
    }
    @media (max-width: 767px) {
        .smart-collect-dialog {
            width: calc(100vw - 20px);
            margin: 10px;
        }
        .collect-form-grid,
        .collect-fee-item {
            grid-template-columns: 1fr;
        }
        .collect-form-grid label {
            text-align: left;
        }
        .collect-summary-top {
            grid-template-columns: repeat(2, minmax(120px, 1fr));
        }
        .collect-fee-inputs {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php
$row_counter        = 1;
$total_amount       = 0;
$selected_items     = 0;
$selected_transport = 0;
$selected_overdue   = 0;
$collect_rows       = array();

foreach ($feearray as $fee_key => $fee_value) {
    $amount_prev_paid = 0;
    $amount_to_be_pay = $fee_value->amount;

    if ($fee_value->is_system) {
        $amount_to_be_pay = $fee_value->student_fees_master_amount;
    }

    if (is_string($fee_value->amount_detail) && is_array(json_decode($fee_value->amount_detail, true))) {
        $amount_data = json_decode($fee_value->amount_detail);

        foreach ($amount_data as $amount_data_value) {
            $amount_prev_paid += ($amount_data_value->amount + $amount_data_value->amount_discount);
        }

        if ($fee_value->is_system) {
            $amount_to_be_pay = $fee_value->student_fees_master_amount - $amount_prev_paid;
        } else {
            $amount_to_be_pay = $fee_value->amount - $amount_prev_paid;
        }
    }

    if ($amount_to_be_pay > 0) {
        $is_transport_fee = (strtolower(trim($fee_value->name)) == 'transport fees' || strtolower(trim($fee_value->code)) == 'transport fees') ? 1 : 0;
        $is_overdue       = (!empty($fee_value->due_date) && $fee_value->due_date != '0000-00-00' && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) ? 1 : 0;

        $selected_items++;
        $selected_transport += $is_transport_fee;
        $selected_overdue   += $is_overdue;
        $total_amount       += $amount_to_be_pay;

        $collect_rows[] = array(
            'row_counter'              => $row_counter,
            'student_fees_master_id'   => $fee_value->id,
            'fee_groups_feetype_id'    => $fee_value->fee_groups_feetype_id,
            'name'                     => $fee_value->name,
            'code'                     => $fee_value->code,
            'amount_to_be_pay'         => $amount_to_be_pay,
            'due_date'                 => $fee_value->due_date,
            'is_transport_fee'         => $is_transport_fee,
            'is_overdue'               => $is_overdue,
        );
    }

    $row_counter++;
}
?>
<div class="collect-shell">
    <div class="collect-form-panel">
        <div class="collect-form-grid">
            <label><?php echo $this->lang->line('date'); ?></label>
            <div>
                <input id="date" name="collected_date" type="text" class="form-control date" value="<?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date('Y-m-d'))); ?>" readonly="readonly" autocomplete="off">
                <span id="form_collection_collected_date_error" class="text text-danger"></span>
            </div>

            <label><?php echo $this->lang->line('payment') . ' ' . $this->lang->line('mode'); ?></label>
            <div class="collect-pay-modes">
                <label><input type="radio" name="payment_mode_fee" value="Cash" checked="checked"> <?php echo $this->lang->line('cash'); ?></label>
                <label><input type="radio" name="payment_mode_fee" value="Cheque"> <?php echo $this->lang->line('cheque'); ?></label>
                <label><input type="radio" name="payment_mode_fee" value="OnlinePay"> Online</label>
                <span class="text-danger" id="payment_mode_error"></span>
            </div>

            <label id="account_bank_ledger_label_collect" style="display:none;">School Bank Account <small class="req">*</small></label>
            <div id="account_bank_ledger_group_collect" style="display:none;">
                <select class="form-control" id="account_bank_ledger_id_collect" name="account_bank_ledger_id_collect">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ((isset($account_bank_ledgers) ? $account_bank_ledgers : array()) as $bank_ledger) { ?>
                        <option value="<?php echo $bank_ledger['id']; ?>"><?php echo html_escape($bank_ledger['name']); ?><?php echo !empty($bank_ledger['account_number']) ? ' - ' . html_escape($bank_ledger['account_number']) : ''; ?></option>
                    <?php } ?>
                </select>
                <span class="text-danger" id="form_collection_account_bank_ledger_id_collect_error"></span>
            </div>

            <label id="transaction_id_label_collect" style="display:none;">Transaction ID <small class="req">*</small></label>
            <div id="transaction_id_group_collect" style="display:none;">
                <input type="text" class="form-control" id="transaction_id_collect" name="transaction_id_collect" placeholder="Enter Transaction ID">
                <span class="text-danger" id="transaction_id_collect_error"></span>
            </div>

            <label id="bank_details_label_collect" style="display:none;">Bank Details <small class="req">*</small></label>
            <div id="bank_details_group_collect" style="display:none;">
                <input type="text" class="form-control" id="bank_details_collect" name="bank_details_collect" placeholder="e.g., SBI - Account ending in 1234">
                <span class="text-danger" id="bank_details_collect_error"></span>
            </div>

            <label><?php echo $this->lang->line('note'); ?></label>
            <div>
                <textarea class="form-control" rows="2" name="fee_gupcollected_note" id="description" placeholder=""></textarea>
                <span id="form_collection_fee_gupcollected_note_error" class="text text-danger"></span>
            </div>
        </div>
    </div>

    <div class="collect-summary-top">
        <div class="collect-summary-tile due">
            <div class="collect-summary-label">Selected</div>
            <div class="collect-summary-value"><?php echo $selected_items; ?></div>
        </div>
        <div class="collect-summary-tile due">
            <div class="collect-summary-label">Payable</div>
            <div class="collect-summary-value"><?php echo number_format((float) $total_amount, 2, '.', ''); ?></div>
        </div>
        <div class="collect-summary-tile warn">
            <div class="collect-summary-label">Overdue</div>
            <div class="collect-summary-value"><?php echo $selected_overdue; ?></div>
        </div>
        <div class="collect-summary-tile">
            <div class="collect-summary-label">Transport</div>
            <div class="collect-summary-value"><?php echo $selected_transport; ?></div>
        </div>
    </div>

    <ul class="fees-list fees-list-in-box">
        <?php foreach ($collect_rows as $row) { ?>
            <li class="collect-fee-item">
                <input name="row_counter[]" type="hidden" value="<?php echo $row['row_counter']; ?>">
                <input name="student_fees_master_id_<?php echo $row['row_counter']; ?>" type="hidden" value="<?php echo $row['student_fees_master_id']; ?>">
                <input name="fee_groups_feetype_id_<?php echo $row['row_counter']; ?>" type="hidden" value="<?php echo $row['fee_groups_feetype_id']; ?>">
                <input class="count_fees_hid" name="fee_balance_<?php echo $row['row_counter']; ?>" type="hidden" value="<?php echo number_format((float) $row['amount_to_be_pay'], 2, '.', ''); ?>">
                <div>
                    <div class="collect-fee-title"><?php echo html_escape($row['name']); ?></div>
                    <div class="collect-fee-code"><?php echo html_escape($row['code']); ?></div>
                    <div class="collect-fee-meta">
                        Balance: <b><?php echo number_format((float) $row['amount_to_be_pay'], 2, '.', ''); ?></b>
                        <?php if ($row['is_transport_fee']) { ?>
                            &nbsp; <span class="text-info"><i class="fa fa-bus"></i> Transport</span>
                        <?php } ?>
                        <?php if ($row['is_overdue']) { ?>
                            &nbsp; <span class="text-warning"><i class="fa fa-clock-o"></i> Overdue</span>
                        <?php } ?>
                    </div>
                </div>
                <div class="collect-fee-inputs">
                    <span>
                        <label><?php echo $this->lang->line('amount'); ?></label>
                        <input class="fees_amount_tot" name="fee_amount_<?php echo $row['row_counter']; ?>" type="number" step="0.01" min="0" value="<?php echo number_format((float) $row['amount_to_be_pay'], 2, '.', ''); ?>">
                    </span>
                    <span>
                        <label><?php echo $this->lang->line('discount'); ?></label>
                        <input class="fees_discount_tot" name="fee_discount_<?php echo $row['row_counter']; ?>" type="number" step="0.01" min="0" value="0.00">
                    </span>
                    <span>
                        <label><?php echo $this->lang->line('fine'); ?></label>
                        <input class="fees_fine_tot" name="fee_fine_<?php echo $row['row_counter']; ?>" type="number" step="0.01" min="0" value="0.00">
                    </span>
                </div>
            </li>
        <?php } ?>
    </ul>

    <div class="collect-sticky-total">
        <div class="collect-total-inner">
            <div class="collect-total-line">
                <span><?php echo $this->lang->line('total') . ' ' . $this->lang->line('pay'); ?></span>
                <span class="amount_tot"><?php echo number_format((float) $total_amount, 2, '.', ''); ?></span>
            </div>
            <div class="collect-actions">
                <button type="button" class="btn btn-xs btn-primary collectSmartFill" data-mode="full"><i class="fa fa-check"></i> Full Amount</button>
                <button type="button" class="btn btn-xs btn-default collectSmartFill" data-mode="half"><i class="fa fa-adjust"></i> 50%</button>
                <button type="button" class="btn btn-xs btn-default collectSmartFill" data-mode="clear"><i class="fa fa-eraser"></i> Clear Amount</button>
                <button type="button" class="btn btn-xs btn-default collectSmartFill" data-mode="round"><i class="fa fa-calculator"></i> Round Cash</button>
            </div>
            <div class="collect-validation"></div>
        </div>
    </div>
    <input type="hidden" value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>" class="tot_pay">
</div>
