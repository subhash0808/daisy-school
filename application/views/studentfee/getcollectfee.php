<style type="text/css">
.collect_grp_fees{
    font-size: 15px;
    font-weight: 600;
}

    .fees-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .fees-list>.item {
        border-radius: 3px;
        -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
        background: #fff;
    }
    .fees-list>.item:before, .fees-list>.item:after {
        content: " ";
        display: table;
    }
    .fees-list>.item:after {
        clear: both;
    }
    .fees-list .product-img {
        float: left;
    }
    .fees-list .product-img img {
        width: 50px;
        height: 50px;
    }
    .fees-list .product-info {
        margin-left: 0px;
    }
    .fees-list .product-title {
        font-weight: 600;
        font-size: 15px;
        display: inline;
    }
    .fees-list .product-title span{

        font-size: 15px;
        display: inline;
        font-weight: 100 !important;
    }
    .fees-list .product-description {
        display: block;
        color: #999;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    .fees-list-in-box>.item {
        -webkit-box-shadow: none;
        box-shadow: none;
        border-radius: 0;
        border-bottom: 1px solid #f4f4f4;
    }
    .fees-list-in-box>.item:last-of-type {
        border-bottom-width: 0;
    }
</style>
<div class="col-lg-12">
<div class="form-horizontal">
    <div class="form-group">
        <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
        <div class="col-sm-9">
            <input id="date" name="collected_date" placeholder="" type="text" class="form-control date" value="" readonly="readonly" autocomplete="off">
            <span id="form_collection_collected_date_error" class="text text-danger"></span>
        </div>
    </div>

      <!--                   <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php //echo $this->lang->line('amount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"> <?php //echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php// echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div> -->
    <div class="form-group">
        <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('payment') . " " . $this->lang->line('mode'); ?></label>
        <div class="col-sm-9">
            <label class="radio-inline">
                <input type="radio" name="payment_mode_fee" value="Cash" checked="checked"> <?php echo $this->lang->line('cash'); ?></label>
            <label class="radio-inline">
                <input type="radio" name="payment_mode_fee" value="Cheque"> <?php echo $this->lang->line('cheque'); ?></label>
            <label class="radio-inline">
                <input type="radio" name="payment_mode_fee" value="OnlinePay"><?php echo $this->lang->line('dd'); ?></label>
            <span class="text-danger" id="payment_mode_error"></span>
        </div>
        <span id="form_collection_payment_mode_fee_error" class="text text-danger"></span>
    </div>
    <div class="form-group">
        <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('note') ?></label>

        <div class="col-sm-9">
            <textarea class="form-control" rows="3" name="fee_gupcollected_note" id="description" placeholder=""></textarea>
            <span id="form_collection_fee_gupcollected_note_error" class="text text-danger"></span>
        </div>
    </div>

</div>
</div>
<ul class="fees-list fees-list-in-box">
    <?php
$row_counter  = 1;
$total_amount = 0;
foreach ($feearray as $fee_key => $fee_value) {
    $amount_prev_paid = 0;
    $amount_to_be_pay = $fee_value->amount;

    if ($fee_value->is_system) {
        $amount_to_be_pay = $fee_value->student_fees_master_amount;

    }

    if (is_string(($fee_value->amount_detail)) && is_array(json_decode(($fee_value->amount_detail), true))) {

        $amount_data = json_decode($fee_value->amount_detail);

        foreach ($amount_data as $amount_data_key => $amount_data_value) {
            $amount_prev_paid = $amount_prev_paid + ($amount_data_value->amount + $amount_data_value->amount_discount);
        }

        if ($fee_value->is_system) {
            $amount_to_be_pay = $fee_value->student_fees_master_amount - $amount_prev_paid;

        } else {

            $amount_to_be_pay = $fee_value->amount - $amount_prev_paid;
        }

    }
    $total_amount = $total_amount + $amount_to_be_pay;
    if ($amount_to_be_pay > 0) {
        ?>

        <li class="item">
            <input name="row_counter[]" type="hidden" value="<?php echo $row_counter; ?>">
            <input name="student_fees_master_id_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $fee_value->id; ?>">
            <input name="fee_groups_feetype_id_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $fee_value->fee_groups_feetype_id; ?>">
            <input class="count_fees_hid" name="fee_amount_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $amount_to_be_pay; ?>">
            <div class="product-info">
                <a href="#" class="product-title"><?php echo $fee_value->name; ?>
                    <span class="pull-right"><input class="fees_amount_tot" name="fee_amount_<?php echo $row_counter; ?>" type="Number" step="0.00" value="<?php echo $amount_to_be_pay; ?>"></span></a>
                <span class="product-description">

                    <?php echo $fee_value->code; ?>

                </span>
            </div>
        </li>

        <?php
}

    $row_counter++;
}
?>
</ul>

<div class="row collect_grp_fees">
    <div class="col-md-8">
       <span class="pull-right butt">
       <?php echo $this->lang->line('total') . " " . $this->lang->line('pay'); ?>
        </span>
    </div>
    <div class="col-md-4">
        <span class="pull-right amount_tot">
                  <?php echo number_format((float) $total_amount, 2, '.', ''); ?>
        </span>

    </div>
    <input type="hidden" value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>" class="tot_pay">
</div>
<script >
    // fees_amount_tot

    $( document ).ready(function() {
    
      $("input.fees_amount_tot").blur(function(){
         var sum = 0.00;
         
        var tot =  $('.tot_pay').val()
       
              $('input.fees_amount_tot').each(function() {
       
        sum += Number($(this).val());
    });
    if(sum > tot ){
        // alert("not valid")
       alert("Enter Proper value & amount should be float Like 2500.00")

           $('input.fees_amount_tot').each(function() {
        sum += $(this).val("");
        $(".payment_collect").css("display","none")

    });
         $(".amount_tot").html("0");   
           // $(".butt").html("")
    }else{
    $(".amount_tot").html(sum);
     $(".payment_collect").css("display","unset")
        // alert(sum)
    }

  
    // console.log( "ready!" );
  });
});
</script>