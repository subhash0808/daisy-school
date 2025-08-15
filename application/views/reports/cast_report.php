<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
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
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-bus"></i> <?php echo $this->lang->line('transport'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_studentinformation');?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                      <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>

                     <form role="form" action="<?php echo site_url('report/cast_report') ?>" method="post" class="">
                        <div class="box-body row">

                            <?php echo $this->customlib->getCSRF(); ?>

                             <div class="col-sm-6 col-md-3" >
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('search') . " " . $this->lang->line('type'); ?></label>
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
                               
                            <div id='date_result'>
                                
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
                    <h3 class="box-title titlefix"><i class="fa fa-money"></i> <?php echo $this->lang->line('admission')." ".$this->lang->line('report') ?></h3>
                </div>
                <div class="box-body table-responsive">
                 <div class="download_label"><?php echo  $this->lang->line('admission')." ".$this->lang->line('report')."<br>";$this->customlib->get_postmessage();; ?></div>
                    <table class="table table-striped table-bordered table-hover example">
                       <thead> <tr>
                        <th rowspan="2">Serial No</th>
                        <th rowspan="2">Class</th>
                        <th rowspan="2">Total Students</th>
                        <th rowspan="2">Total Boys</th>
                        <th rowspan="2">Total Girls</th>
                        <th colspan="3">Total Gen</th>
                        <th colspan="3">Total Obc</th>
                        <th colspan="3">Total SC</th>
                        <th colspan="3">Total ST</th>
                        <th colspan="3">Total Other</th>				  
                    </tr>
    				<tr>
                        <th>Boy</th>
                        <th>Girl</th>
                        <th>Total</th>
                        <th>Boy</th>
                        <th>Girl</th>
                        <th>Total</th>
                        <th>Boy</th>
                        <th>Girl</th>
                        <th>Total</th>
                        <th>Boy</th>
                        <th>Girl</th>
                        <th>Total</th>
                        <th>Boy</th>
                        <th>Girl</th>
                        <th>Total</th>				  
                    </tr>
                                    </thead>
                           <tbody>
                                        <?php
                                        $count = 0;
                                        if (empty($resultlist)) {
                                            ?>

                                            <?php
                                        } else {
                                             ?>
                                            
                                            <tr>
                                                <td><?php echo 1 ?></td>
                                                <td><?php echo NURSERY ?></td>
                                                <?php
                                            $count = 0;
                                            foreach ($resultlist as $student) {
                                                ?>
                                                <tr>
                                                    
                                                    <td><?php echo ++$counter; ?></td>
													<?php if ($student['category'] == "GENERAL") {  ?>
                                                    <td><?php echo $student['category']; ?></td>
													<?php } if ($student['gender'] == "Male") {  ?>
                                                    <td><?php echo $student['gender']; ?></td>
													<?php } ?>

                                                </tr>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                                
                                            </tr>
                                            <tr>
                                                <td><?php echo 2 ?></td>
                                                <td><?php echo LKG ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 3 ?></td>
                                                <td><?php echo UKG ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 4 ?></td>
                                                <td><?php echo '1st' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 5 ?></td>
                                                <td><?php echo '2nd' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 6 ?></td>
                                                <td><?php echo '3rd' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 7 ?></td>
                                                <td><?php echo '4th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 8 ?></td>
                                                <td><?php echo '5th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 9 ?></td>
                                                <td><?php echo '6th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 10 ?></td>
                                                <td><?php echo '7th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 11 ?></td>
                                                <td><?php echo '8th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 12 ?></td>
                                                <td><?php echo '9th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 13 ?></td>
                                                <td><?php echo '10th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 14 ?></td>
                                                <td><?php echo '11th' ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo 15 ?></td>
                                                <td><?php echo '12th' ?></td>
                                            </tr>
                                            
                                            <?php
                                        }
                                        ?>
                                        <tr><td></td><td></td><td></td><td></td><td>Total Admission in this duration :</td><td > <?php echo $filter_label; ?></td><td><?php echo $count; ?></td><td></td><td></td><td></td><td ></td></tr>
                                    </tbody>
                    </table>
                </div>
            </div>
        </div>
      </div>
    </div>   
</div>  
</section>
</div>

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
   
    </script>