<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$setting = $this->setting_model->getSetting();
$current_session_name = $this->setting_model->getCurrentSessionName();
$generated_on = date('d-m-Y h:i A');
//print_r();die;
?>
<style type="text/css">
    /*REQUIRED*/
    .carousel-row {
        margin-bottom: 10px;
    }
    .slide-row {
        padding: 0;
        background-color: #ffffff;
        min-height: 150px;
        border: 1px solid #e7e7e7;
        overflow: hidden;
        height: auto;
        position: relative;
    }
    .slide-carousel {
        width: 20%;
        float: left;
        display: inline-block;
    }
    .slide-carousel .carousel-indicators {
        margin-bottom: 0;
        bottom: 0;
        background: rgba(0, 0, 0, .5);
    }
    .slide-carousel .carousel-indicators li {
        border-radius: 0;
        width: 20px;
        height: 6px;
    }
    .slide-carousel .carousel-indicators .active {
        margin: 1px;
    }
    .slide-content {
        position: absolute;
        top: 0;
        left: 20%;
        display: block;
        float: left;
        width: 80%;
        max-height: 76%;
        padding: 1.5% 2% 2% 2%;
        overflow-y: auto;
    }
    .slide-content h4 {
        margin-bottom: 3px;
        margin-top: 0;
    }
    .slide-footer {
        position: absolute;
        bottom: 0;
        left: 20%;
        width: 78%;
        height: 20%;
        margin: 1%;
    }
    /* Scrollbars */
    .slide-content::-webkit-scrollbar {
        width: 5px;
    }
    .slide-content::-webkit-scrollbar-thumb:vertical {
        margin: 5px;
        background-color: #999;
        -webkit-border-radius: 5px;
    }
    .slide-content::-webkit-scrollbar-button:start:decrement,
    .slide-content::-webkit-scrollbar-button:end:increment {
        height: 5px;
        display: block;
    }
    table {
  border-collapse: collapse;
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th, td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even){background-color: #f2f2f2}

.collection-report-box {
  background: #ffffff;
}

.collection-report-box .report-title-line {
  color: #334155;
  font-weight: 600;
  margin-bottom: 8px;
}

.collection-report-box .report-action-btn {
  border: 1px solid #cbd5e1;
  border-radius: 4px;
  color: #0f172a;
  margin-left: 5px;
  transition: all .18s ease;
}

.collection-report-box .report-action-btn:hover {
  background: #e0f2fe;
  border-color: #38bdf8;
  color: #075985;
}

.collection-report-box #headerTable {
  border: 1px solid #dbe4ee;
  box-shadow: 0 1px 4px rgba(15, 23, 42, .06);
}

.collection-report-box #headerTable thead th {
  background: #eef6ff;
  border-bottom: 2px solid #9bc8ee;
  color: #1e293b;
  font-weight: 700;
  white-space: nowrap;
}

.collection-report-box #headerTable tbody tr.collection-row {
  transition: background .18s ease, box-shadow .18s ease;
}

.collection-report-box #headerTable tbody tr.collection-row:hover {
  background: #f0f9ff !important;
  box-shadow: inset 4px 0 0 #0ea5e9;
}

.receipt-pill,
.mode-pill {
  display: inline-block;
  border-radius: 4px;
  font-weight: 700;
  line-height: 1.2;
  padding: 4px 8px;
}

.receipt-pill {
  background: #e0f2fe;
  color: #075985;
}

.mode-pill {
  background: #f1f5f9;
  color: #334155;
  border: 1px solid #dbe4ee;
}

.amount-paid {
  color: #15803d;
  font-weight: 700;
}

.amount-discount {
  color: #7c3aed;
  font-weight: 700;
}

.amount-fine {
  color: #c2410c;
  font-weight: 700;
}

.amount-total {
  color: #0f4c81;
  font-weight: 800;
}

.collection-detail-btn {
  background: #e0f2fe;
  border: 1px solid #bae6fd;
  border-radius: 4px;
  color: #075985;
  cursor: pointer;
  font-weight: 800;
  height: 26px;
  line-height: 20px;
  min-width: 28px;
  transition: all .18s ease;
}

.collection-detail-btn:hover,
.collection-detail-btn.active {
  background: #0ea5e9;
  border-color: #0284c7;
  color: #ffffff;
  transform: scale(1.06);
}

.receipt-detail-row {
  display: none;
}

.collection-report-box #headerTable tbody tr.receipt-detail-row td {
  background: #f8fbff !important;
  border-top: 0;
  padding: 14px 18px;
}

.receipt-detail-panel {
  border: 1px solid #bfdbfe;
  border-left: 4px solid #0ea5e9;
  border-radius: 6px;
  background: #eff6ff;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.6);
  padding: 12px;
}

.receipt-detail-title {
  color: #0f172a;
  font-weight: 800;
  margin-bottom: 8px;
}

.receipt-detail-table {
  background: #ffffff;
  border: 1px solid #dbeafe;
  margin-bottom: 0;
}

.receipt-detail-table thead th {
  background: #dbeafe !important;
  border-bottom: 1px solid #93c5fd !important;
  color: #1e3a8a !important;
}

.receipt-detail-table tbody tr:hover {
  background: #f0f9ff !important;
}

.collection-report-box #headerTable tbody tr.subtotal-row td {
  background: #fff7ed !important;
  border-top: 1px solid #fed7aa;
  color: #7c2d12;
  font-weight: 700;
}

.collection-report-box #headerTable tbody tr.grand-total-row td {
  background: #172554 !important;
  border-top: 2px solid #0f172a;
  color: #ffffff;
  font-weight: 800;
}

.collection-report-box #headerTable tbody tr.grand-total-row .amount-paid,
.collection-report-box #headerTable tbody tr.grand-total-row .amount-discount,
.collection-report-box #headerTable tbody tr.grand-total-row .amount-fine,
.collection-report-box #headerTable tbody tr.grand-total-row .amount-total {
  color: #ffffff;
}

.collection-print-header,
.collection-print-footer {
  display: none;
}

@media print {
  @page {
    size: A4 portrait;
    margin: 7mm;
  }
  html,
  body {
    margin: 0 !important;
    padding: 0 !important;
    background: #fff !important;
    color: #000 !important;
    font-family: Arial, sans-serif;
  }
  .report-action-btn,
  .report-title-line,
  .collection-details-cell,
  .receipt-detail-row {
    display: none !important;
  }
  .collection-print-header {
    display: block !important;
    text-align: center;
    border: 2px solid #111;
    border-bottom: 0;
    padding: 8px 10px 6px;
  }
  .collection-print-header h2 {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 0;
  }
  .collection-print-header .school-address {
    margin-top: 2px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
  }
  .collection-print-header h3 {
    margin: 7px 0 2px;
    font-size: 16px;
    font-weight: 800;
    text-transform: uppercase;
  }
  .collection-print-header .report-period {
    font-size: 12px;
    font-weight: 700;
  }
  .collection-print-meta {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 6px;
    border-top: 1px solid #111;
    padding-top: 4px;
    font-size: 11px;
    font-weight: 700;
    text-align: left;
  }
  .collection-report-box {
    padding: 0 !important;
  }
  .collection-report-box #headerTable {
    border: 2px solid #111 !important;
    box-shadow: none !important;
    font-size: 10.5px;
    margin: 0 !important;
    table-layout: fixed;
    width: 100% !important;
  }
  .collection-report-box #headerTable thead th {
    background: #f1f5f9 !important;
    border: 1px solid #111 !important;
    color: #000 !important;
    padding: 4px 3px !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .collection-report-box #headerTable td {
    border: 1px solid #111 !important;
    color: #000 !important;
    padding: 4px 3px !important;
    vertical-align: top !important;
  }
  .collection-report-box #headerTable tr:nth-child(even),
  .collection-report-box #headerTable tbody tr.collection-row:hover {
    background: #fff !important;
    box-shadow: none !important;
  }
  .receipt-pill,
  .mode-pill {
    background: transparent !important;
    border: 0 !important;
    color: #000 !important;
    padding: 0 !important;
    font-weight: 700;
  }
  .amount-paid,
  .amount-discount,
  .amount-fine,
  .amount-total {
    color: #000 !important;
  }
  .subtotal-row td,
  .grand-total-row td {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .collection-report-box #headerTable tbody tr.subtotal-row td {
    background: #f8fafc !important;
    color: #000 !important;
    font-weight: 800;
  }
  .collection-report-box #headerTable tbody tr.grand-total-row td {
    background: #e5e7eb !important;
    color: #000 !important;
    font-weight: 900;
  }
  .collection-print-footer {
    display: block !important;
    border: 2px solid #111;
    border-top: 0;
    padding: 22px 18px 6px;
    page-break-inside: avoid;
  }
  .collection-sign-row {
    display: flex;
    justify-content: space-between;
    gap: 30px;
    margin-top: 20px;
    font-size: 12px;
    font-weight: 700;
  }
  .collection-sign-row span {
    display: inline-block;
    min-width: 190px;
    border-top: 1px solid #111;
    padding-top: 5px;
    text-align: center;
  }
}
</style>

<div class="content-wrapper" style="min-height: 946px;">
 
    <section class="content-header">
       
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance');?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header ">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>

                    <form role="form" action="<?php echo site_url('studentfee/collection_report') ?>" method="post" class="">
                        <div class="box-body row">
                            <?php echo $this->customlib->getCSRF(); ?>
                              <div class="col-sm-4 col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('search') . " " . $this->lang->line('type'); ?><small class="req"> *</small></label>
                                    <select class="form-control" name="search_type" onchange="showdate(this.value)">
                                      
                                        <?php foreach ($searchlist as $key => $search) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($search_type)) && ($search_type == $key)) {
                                                echo "selected";
                                            }
                                            ?>><?php echo $search ?></option>
                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('search_type'); ?></span>
                                </div>
                            </div>
                               <div class="col-sm-4 col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('collect')." ".$this->lang->line('by'); ?></label>
                                    <select class="form-control"  name="collect_by" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                        <?php
                                       
                                         foreach ($collect_by as $key => $value) {
                                            ?>
                                           <option value="<?php echo $key ?>" <?php
                                            if((isset($received_by)) && ($received_by == $key)) {
                                                echo "selected";
                                            } ?> ><?php echo $value ?></option> 
                                      <?php  } ?>
                                    </select> 
                                    <span class="text-danger"><?php echo form_error('collect_by'); ?></span>
                                </div>
                            </div> 
                            <div id='date_result'>
                                
                            </div>
                            <div class="col-sm-4 col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('group')." ".$this->lang->line('by'); ?><small class="req"> *</small></label>
                                    <select class="form-control" name="group" >
                                        <?php foreach ($group_by as $key => $value) {
                                            ?>
                                           <option value="<?php echo $key ?>" <?php
                                            if((isset($group_byid)) && ($group_byid == $key)) {
                                                echo "selected";
                                            } ?> ><?php echo $value ?></option> 
                                      <?php  } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('group'); ?></span>
                                </div>
                            </div> 
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
               

            <div class="">
                <div class="box-header ptbnull"></div>
                <div class="box-header ptbnull">
                    <h3 class="box-title titlefix"><i class="fa fa-money"></i> <?php  ?> <?php echo $this->lang->line('fees')." ".$this->lang->line('collection')." ".$this->lang->line('report'); ?></h3> 
                </div>
                <div class="box-body table-responsive collection-report-box" id="transfee">
                    <div class="collection-print-header">
                        <h2><?php echo html_escape($setting->name); ?></h2>
                        <div class="school-address">
                            <?php echo html_escape($setting->address); ?>
                            <?php if (!empty($setting->phone)) { echo ' | Phone: ' . html_escape($setting->phone); } ?>
                            <?php if (!empty($setting->email)) { echo ' | Email: ' . html_escape($setting->email); } ?>
                        </div>
                        <h3>Fees Collection Report</h3>
                        <div class="report-period"><?php $this->customlib->get_postmessage(); ?></div>
                        <div class="collection-print-meta">
                            <span>Session: <?php echo html_escape($current_session_name); ?></span>
                            <span>Generated On: <?php echo $generated_on; ?></span>
                        </div>
                    </div>
                    <div class="report-title-line" style="overflow-x:auto;"><?php  ?> <?php echo $this->lang->line('fees')." ".$this->lang->line('collection')." ".$this->lang->line('report')."<br>"; $this->customlib->get_postmessage(); ?></div>
                    <a class="btn btn-default btn-xs pull-right report-action-btn" id="print" onclick="printDiv()" ><i class="fa fa-print"></i></a> <a class="btn btn-default btn-xs pull-right report-action-btn" id="btnExport" onclick="fnExcelReport();"> <i class="fa fa-file-excel-o"></i> </a>
                    <table class="table table-striped  table-hover " id="headerTable">
                       <thead class="header">
                                    <tr>
                                                    <th> Sr No.</th>
                                                    <th><?php echo $this->lang->line('payment_id'); ?></th>
                                                    <th><?php echo $this->lang->line('date'); ?></th>
                                                    <th><?php echo $this->lang->line('name'); ?></th>
                                                    <th><?php echo $this->lang->line('class'); ?></th>
                                                    <th><?php echo $this->lang->line('mode'); ?></th>

                                                    <th class="text text-right"><?php echo $this->lang->line('amount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                    <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                    <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                    <th class="text text-right"><?php echo $this->lang->line('total'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                    <th class="text text-center collection-details-cell">Details</th>
                                                </tr>
                                </thead>
                              <tbody>
                                  
                                  <?php
                                  if (!empty($results)) {
                                      $counter = 0;
                                      $grdamountLabel = array();
                                      $grddiscountLabel = array();
                                      $grdfineLabel = array();
                                      $grdTotalLabel = array();

                                      foreach ($results as $key => $value) {
                                          $amount_sum = 0;
                                          $discount_sum = 0;
                                          $fine_sum = 0;
                                          $total_sum = 0;

                                          foreach ($value as $collect) {
                                              $amount = (float) $collect['amount'];
                                              $discount = (float) $collect['amount_discount'];
                                              $fine = (float) $collect['amount_fine'];
                                              $total = $amount + $fine;
                                              $amount_sum += $amount;
                                              $discount_sum += $discount;
                                              $fine_sum += $fine;
                                              $total_sum += $total;
                                              $detail_row_id = "receipt_detail_" . $counter . "_" . md5($collect['receipt_no'] . $collect['student_id'] . $collect['date']);
                                              ?>
                                              <tr class="collection-row">
                                                  <td><?php echo ++$counter; ?></td>
                                                  <td><span class="receipt-pill"><?php echo !empty($collect['receipt_no']) ? $collect['receipt_no'] : (!empty($collect['receipt_number']) ? $collect['receipt_number'] : ($collect['id'] . "/" . $collect['inv_no'])); ?></span></td>
                                                  <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($collect['date'])); ?></td>
                                                  <td><?php echo $collect['firstname'] . " " . $collect['lastname']; ?></td>
                                                  <td><?php echo $collect['class'] . " (" . $collect['section'] . ")"; ?></td>
                                                  <td><span class="mode-pill"><?php echo $collect['payment_mode']; ?></span></td>
                                                  <td class="text text-right amount-paid"><?php echo number_format($amount, 2, '.', ''); ?></td>
                                                  <td class="text text-right amount-discount"><?php echo number_format($discount, 2, '.', ''); ?></td>
                                                  <td class="text text-right amount-fine"><?php echo number_format($fine, 2, '.', ''); ?></td>
                                                  <td class="text text-right amount-total"><?php echo number_format($total, 2, '.', ''); ?></td>
                                                  <td class="text text-center collection-details-cell"><button type="button" class="collection-detail-btn" onclick="toggleCollectionDetail('<?php echo $detail_row_id; ?>', this)">+</button></td>
                                              </tr>
                                              <tr id="<?php echo $detail_row_id; ?>" class="receipt-detail-row">
                                                  <td colspan="11">
                                                      <div class="receipt-detail-panel">
                                                          <div class="receipt-detail-title"><?php echo $collect['firstname'] . " " . $collect['lastname']; ?> - <?php echo $collect['receipt_no']; ?> Collection Details</div>
                                                          <table class="table receipt-detail-table">
                                                              <thead>
                                                                  <tr>
                                                                      <th>Fees Group</th>
                                                                      <th>Fees Head</th>
                                                                      <th class="text text-right">Amount <?php echo "(" . $currency_symbol . ")"; ?></th>
                                                                      <th class="text text-right">Discount <?php echo "(" . $currency_symbol . ")"; ?></th>
                                                                      <th class="text text-right">Fine <?php echo "(" . $currency_symbol . ")"; ?></th>
                                                                      <th class="text text-right">Total <?php echo "(" . $currency_symbol . ")"; ?></th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <?php
                                                                  if (!empty($collect['items'])) {
                                                                      foreach ($collect['items'] as $detail) {
                                                                          $detail_amount = isset($detail['amount']) ? (float) $detail['amount'] : 0;
                                                                          $detail_discount = isset($detail['amount_discount']) ? (float) $detail['amount_discount'] : 0;
                                                                          $detail_fine = isset($detail['amount_fine']) ? (float) $detail['amount_fine'] : 0;
                                                                          $detail_total = $detail_amount + $detail_fine;
                                                                          ?>
                                                                          <tr>
                                                                              <td><?php echo $detail['name']; ?></td>
                                                                              <td><?php echo $detail['type']; ?></td>
                                                                              <td class="text text-right amount-paid"><?php echo number_format($detail_amount, 2, '.', ''); ?></td>
                                                                              <td class="text text-right amount-discount"><?php echo number_format($detail_discount, 2, '.', ''); ?></td>
                                                                              <td class="text text-right amount-fine"><?php echo number_format($detail_fine, 2, '.', ''); ?></td>
                                                                              <td class="text text-right amount-total"><?php echo number_format($detail_total, 2, '.', ''); ?></td>
                                                                          </tr>
                                                                          <?php
                                                                      }
                                                                  }
                                                                  ?>
                                                              </tbody>
                                                          </table>
                                                      </div>
                                                  </td>
                                              </tr>
                                              <?php
                                          }
                                          ?>
                                          <tr class="subtotal-row">
                                              <td></td>
                                              <td></td>
                                              <td></td>
                                              <td></td>
                                              <td></td>
                                              <td style="font-weight:bold"><?php echo $this->lang->line('sub') . " " . $this->lang->line('total') ?></td>
                                              <td class="text text-right amount-paid"><?php echo number_format($amount_sum, 2, '.', ''); ?></td>
                                              <td class="text text-right amount-discount"><?php echo number_format($discount_sum, 2, '.', ''); ?></td>
                                              <td class="text text-right amount-fine"><?php echo number_format($fine_sum, 2, '.', ''); ?></td>
                                              <td class="text text-right amount-total"><?php echo number_format($total_sum, 2, '.', ''); ?></td>
                                              <td class="collection-details-cell"></td>
                                          </tr>
                                          <?php
                                          $grdamountLabel[] = $amount_sum;
                                          $grddiscountLabel[] = $discount_sum;
                                          $grdfineLabel[] = $fine_sum;
                                          $grdTotalLabel[] = $total_sum;
                                      }
                                      ?>
                                      <tr class="grand-total-row">
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td style="font-weight:bold"><?php echo $this->lang->line('grand') . " " . $this->lang->line('total'); ?></td>
                                          <td class="text text-right amount-paid"><?php echo number_format(array_sum($grdamountLabel), 2, '.', ''); ?></td>
                                          <td class="text text-right amount-discount"><?php echo number_format(array_sum($grddiscountLabel), 2, '.', ''); ?></td>
                                          <td class="text text-right amount-fine"><?php echo number_format(array_sum($grdfineLabel), 2, '.', ''); ?></td>
                                          <td class="text text-right amount-total"><?php echo number_format(array_sum($grdTotalLabel), 2, '.', ''); ?></td>
                                          <td class="collection-details-cell"></td>
                                      </tr>
                                      <?php
                                  }
                                  ?>
                                           
                              </tbody>
                    </table>
                    <div class="collection-print-footer">
                        <div class="collection-sign-row">
                            <span>Prepared By</span>
                            <span>Checked By</span>
                            <span>Principal / Accountant</span>
                        </div>
                    </div>
                </div>
            </div>
          </div>
         </div> 
        </div>   
</div>  
</section>
</div>
<iframe id="txtArea1" style="display:none"></iframe>

<script>
    <?php 
    if($search_type=='period'){
        ?>

          $(document).ready(function () {
            showdate('period');
          });

        <?php
    }
    ?>
  

  document.getElementById("print").style.display = "block";
  document.getElementById("btnExport").style.display = "block";

        function toggleCollectionDetail(rowId, button) {
            var row = document.getElementById(rowId);
            if (!row) {
                return;
            }

            var isOpen = row.style.display === "table-row";
            row.style.display = isOpen ? "none" : "table-row";
            button.innerHTML = isOpen ? "+" : "-";

            if (isOpen) {
                button.className = button.className.replace(" active", "");
            } else if (button.className.indexOf("active") === -1) {
                button.className += " active";
            }
        }

        function printDiv() {
            var report = document.getElementById('transfee').cloneNode(true);

            report.querySelectorAll('.report-action-btn, .report-title-line, .receipt-detail-row, .collection-details-cell').forEach(function (el) {
                el.parentNode.removeChild(el);
            });

            report.querySelectorAll('.collection-print-header, .collection-print-footer').forEach(function (el) {
                el.style.display = 'block';
            });

            var printCss = `
                @page { size: A4 portrait; margin: 8mm; }
                * { box-sizing: border-box; }
                body {
                    margin: 0;
                    padding: 0;
                    background: #fff;
                    color: #111;
                    font-family: "Segoe UI", Arial, sans-serif;
                    font-size: 11px;
                    line-height: 1.22;
                }
                .collection-report-box {
                    width: 100%;
                    padding: 0;
                }
                .collection-print-header {
                    display: block !important;
                    text-align: center;
                    border: 1.5px solid #111;
                    border-bottom: 0;
                    padding: 7px 9px 6px;
                }
                .collection-print-header h2 {
                    margin: 0;
                    font-size: 20px;
                    font-weight: 800;
                    letter-spacing: 0;
                }
                .school-address {
                    margin-top: 2px;
                    font-size: 10px;
                    font-weight: 600;
                    text-transform: uppercase;
                }
                .collection-print-header h3 {
                    margin: 6px 0 3px;
                    font-size: 14px;
                    font-weight: 800;
                    text-transform: uppercase;
                }
                .report-period,
                .collection-print-meta {
                    font-size: 10.5px;
                    font-weight: 700;
                }
                .collection-print-meta {
                    display: flex;
                    justify-content: space-between;
                    margin-top: 5px;
                    border-top: 1px solid #111;
                    padding-top: 4px;
                    text-align: left;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    table-layout: fixed;
                    margin: 0;
                }
                #headerTable {
                    border: 1.5px solid #111;
                    font-size: 10px;
                }
                #headerTable th {
                    background: #eef2f7;
                    color: #111;
                    border: 1px solid #111;
                    padding: 4px 3px;
                    font-weight: 800;
                    text-align: left;
                }
                #headerTable td {
                    border: 1px solid #222;
                    padding: 4px 3px;
                    vertical-align: top;
                    color: #111;
                }
                #headerTable th:nth-child(1), #headerTable td:nth-child(1) { width: 6%; text-align: center; }
                #headerTable th:nth-child(2), #headerTable td:nth-child(2) { width: 11%; }
                #headerTable th:nth-child(3), #headerTable td:nth-child(3) { width: 11%; }
                #headerTable th:nth-child(4), #headerTable td:nth-child(4) { width: 19%; }
                #headerTable th:nth-child(5), #headerTable td:nth-child(5) { width: 13%; }
                #headerTable th:nth-child(6), #headerTable td:nth-child(6) { width: 11%; }
                #headerTable th:nth-child(7), #headerTable td:nth-child(7),
                #headerTable th:nth-child(8), #headerTable td:nth-child(8),
                #headerTable th:nth-child(9), #headerTable td:nth-child(9),
                #headerTable th:nth-child(10), #headerTable td:nth-child(10) {
                    width: 9%;
                    text-align: right;
                }
                .receipt-pill,
                .mode-pill {
                    display: inline;
                    padding: 0;
                    border: 0;
                    background: transparent;
                    color: #111;
                    font-weight: 700;
                }
                .amount-paid,
                .amount-discount,
                .amount-fine,
                .amount-total {
                    color: #111;
                    font-weight: 700;
                }
                .subtotal-row td {
                    background: #f8fafc;
                    font-weight: 800;
                }
                .grand-total-row td {
                    background: #e5e7eb;
                    font-weight: 900;
                }
                .collection-print-footer {
                    display: block !important;
                    border: 1.5px solid #111;
                    border-top: 0;
                    padding: 24px 18px 8px;
                    page-break-inside: avoid;
                }
                .collection-sign-row {
                    display: flex;
                    justify-content: space-between;
                    gap: 30px;
                    margin-top: 18px;
                    font-size: 11px;
                    font-weight: 700;
                }
                .collection-sign-row span {
                    display: inline-block;
                    min-width: 180px;
                    border-top: 1px solid #111;
                    padding-top: 5px;
                    text-align: center;
                }
            `;

            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write('<!doctype html><html><head><title>Fees Collection Report</title><style>' + printCss + '</style></head><body>' + report.innerHTML + '</body></html>');
            printWindow.document.close();
            printWindow.focus();
            printWindow.onload = function () {
                printWindow.print();
                printWindow.close();
            };
        }
    
 function fnExcelReport()
{
    var tab_text="<table border='2px'><tr >";
    var textRange; var j=0;
    tab = document.getElementById('headerTable'); // id of table

    for(j = 0 ; j < tab.rows.length ; j++) 
    {     
        tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
        //tab_text=tab_text+"</tr>";
    }

    tab_text=tab_text+"</table>";
    tab_text= tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
    tab_text= tab_text.replace(/<img[^>]*>/gi,""); // remove if u want images in your table
    tab_text= tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

    var ua = window.navigator.userAgent;
    var msie = ua.indexOf("MSIE "); 

    if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
    {
        txtArea1.document.open("txt/html","replace");
        txtArea1.document.write(tab_text);
        txtArea1.document.close();
        txtArea1.focus(); 
        sa=txtArea1.document.execCommand("SaveAs",true,"Say Thanks to Sumit.xls");
    }  
    else                 //other browser not tested on IE 11
        sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  

    return (sa);
}






    </script>
