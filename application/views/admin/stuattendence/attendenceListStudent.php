
<style type="text/css">
    .radio {
        padding-left: 20px; }
    .radio label {
        display: inline-block;
        vertical-align: middle;
        position: relative;
        padding-left: 5px; }
    .radio label::before {
        content: "";
        display: inline-block;
        position: absolute;
        width: 17px;
        height: 17px;
        left: 0;
        margin-left: -20px;
        border: 1px solid #cccccc;
        border-radius: 50%;
        background-color: #fff;
        -webkit-transition: border 0.15s ease-in-out;
        -o-transition: border 0.15s ease-in-out;
        transition: border 0.15s ease-in-out; }
    .radio label::after {
        display: inline-block;
        position: absolute;
        content: " ";
        width: 11px;
        height: 11px;
        left: 3px;
        top: 3px;
        margin-left: -20px;
        border-radius: 50%;
        background-color: #555555;
        -webkit-transform: scale(0, 0);
        -ms-transform: scale(0, 0);
        -o-transform: scale(0, 0);
        transform: scale(0, 0);
        -webkit-transition: -webkit-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -moz-transition: -moz-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -o-transition: -o-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        transition: transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33); }
    .radio input[type="radio"] {
        opacity: 0;
        z-index: 1; }
    .radio input[type="radio"]:focus + label::before {
        outline: thin dotted;
        outline: 5px auto -webkit-focus-ring-color;
        outline-offset: -2px; }
    .radio input[type="radio"]:checked + label::after {
        -webkit-transform: scale(1, 1);
        -ms-transform: scale(1, 1);
        -o-transform: scale(1, 1);
        transform: scale(1, 1); }
    .radio input[type="radio"]:disabled + label {
        opacity: 0.65; }
    .radio input[type="radio"]:disabled + label::before {
        cursor: not-allowed; }
    .radio.radio-inline {
        margin-top: 0; }
    .radio-primary input[type="radio"] + label::after {
        background-color: #337ab7; }
    .radio-primary input[type="radio"]:checked + label::before {
        border-color: #337ab7; }
    .radio-primary input[type="radio"]:checked + label::after {
        background-color: #337ab7; }
    .radio-danger input[type="radio"] + label::after {
        background-color: #d9534f; }
    .radio-danger input[type="radio"]:checked + label::before {
        border-color: #d9534f; }
    .radio-danger input[type="radio"]:checked + label::after {
        background-color: #d9534f; }
    .radio-info input[type="radio"] + label::after {
        background-color: #5bc0de; }
    .radio-info input[type="radio"]:checked + label::before {
        border-color: #5bc0de; }
    .radio-info input[type="radio"]:checked + label::after {
        background-color: #5bc0de; }
    </style>

    <div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-calendar-check-o"></i> <?php echo $this->lang->line('attendance'); ?> </h1>
    </section>
    <!-- Main content -->
    <section class="content">        
        <div class="row">  
            <div class="col-md-12">
                <div class="box box-primary">
                    <!-- <div class="box-header ptbnull"></div> -->
                      <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form id='form1' action="<?php echo site_url('student/attendance') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php
                                                if ($class_id == $class['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>
                                                        <?php
                                                        $count++;
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">
                                            <?php echo $this->lang->line('roll_no'); ?>
                                        </label>
                                        <input  name="roll_no" placeholder="" type="text" class="form-control" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">
                                            No. of Lecture
                                        </label>
                                        <input  name="no_of_lecture" placeholder="" type="text" class="form-control" />
                                    </div>
                                </div>
                               <div class="col-md-12">
                                <div class="form-group">
                                <button type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                               </div> 
                            </div>  
                            </div>
                        </div>
                        
                    </form>
                

                <?php
                if (isset($resultlist)) {
                    ?>
                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo $this->lang->line('attendance'); ?> <?php echo $this->lang->line('list'); ?> </h3>
                            <div class="box-tools pull-right">
                            </div>
                        </div>
                        <div class="box-body">
                            <?php
                            if (!empty($resultlist)) {
                                ?>
                                <div class="mailbox-controls">
                                    <div class="pull-right">
                                    </div>
                                </div>
                                <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                                <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
                                <input type="hidden" name="date" value="<?php echo $date; ?>">
                                <div class="download_label"><?php echo $this->lang->line('attendance'); ?> <?php echo $this->lang->line('list')."<br>";$this->customlib->get_postmessage(); ?></div>
                                <div class="table-responsive">    
                                    <table class="table table-hover table-striped example">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                <th><?php echo $this->lang->line('name'); ?></th>
                                                <th>Total Lecture</th>s
                                                <th>Attendance</th>
                                                <th>Percent</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $row_count = 1;
                                            foreach ($resultlist as $key => $value) {
                                                ?>
                                                <tr>
                                                <!--   <td>
                                                  <input type="hidden" name="student_session[]" value="<?php echo $value['student_session_id']; ?>">
                                                  <input  type="hidden" value="<?php echo $value['attendence_id']; ?>"  name="attendendence_id<?php echo $value['student_session_id']; ?>">

                                                  </td> -->
                                                    <td> <?php echo $row_count; ?></td>
                                                    <td>     <?php echo $value['admission_no']; ?>   </td>
                                                    <td><input type="text" name="student_roll_no" data_student_session_id="<?php echo $value['student_session_id']; ?>" value="<?php echo $value['roll_no']?>" readonly="readonly"></td>
                                                    <td>
                                                        <?php echo $value['firstname'] . " " . $value['lastname']; ?>
                                                    </td>
                                                    <td><input type="text" name="student_total_lecturer" data_student_session_id="<?php echo $value['student_session_id']; ?>" value="<?php echo $value['total_lecture']?>" readonly="readonly"></td>
                                                    <td><input type="text" data_student_session_id="<?php echo $value['student_session_id']; ?>" name="student_attendance" value="<?php echo $value['total_attendant_lecture']?>" ></td>
                                                    <td><input type="text" data_student_session_id="<?php echo $value['student_session_id']; ?>" name="student_percentage" readonly="readonly" value="<?php echo $value['attendance_percentage']?>" ></td>
                                                </tr>
                                                <?php
                                                $row_count++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>

                                    <?php
                                }else {
                                    ?>
                                    <div class="alert alert-info">
                                        <?php echo $this->lang->line('no_attendance_prepare'); ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div></div> 
                       </div> 
                    <?php
                }
                ?>
                </section>
            </div>
            <script type="text/javascript">
                $(document).ready(function () {
                    var section_id_post = '<?php echo $section_id; ?>';
                    var class_id_post = '<?php echo $class_id; ?>';
                    populateSection(section_id_post, class_id_post);
                    function populateSection(section_id_post, class_id_post) {
                        $('#section_id').html("");
                        var base_url = '<?php echo base_url() ?>';
                        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                        $.ajax({
                            type: "GET",
                            url: base_url + "sections/getByClass",
                            data: {'class_id': class_id_post},
                            dataType: "json",
                            success: function (data) {
                                $.each(data, function (i, obj)
                                {
                                    var select = "";
                                    if (section_id_post == obj.section_id) {
                                        var select = "selected=selected";
                                    }
                                    div_data += "<option value=" + obj.section_id + " " + select + ">" + obj.section + "</option>";
                                });

                                $('#section_id').html(div_data);
                            }
                        });
                    }
                    $(document).on('change', '#class_id', function (e) {
                        $('#section_id').html("");
                        var class_id = $(this).val();
                        var base_url = '<?php echo base_url() ?>';
                        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                        $.ajax({
                            type: "GET",
                            url: base_url + "sections/getByClass",
                            data: {'class_id': class_id,'day_wise':'yes'},
                            dataType: "json",
                            success: function (data) {
                                $.each(data, function (i, obj)
                                {
                                    div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                                });
                                $('#section_id').html(div_data);
                            }
                        });
                    });

                    $('input[name="roll_no"]').blur(function(){
                        var roll_no = parseInt($(this).val());
                        var student_roll_no = 0;
                        $('input[name="student_roll_no"]').each(function(){
                            var student_session_id = $(this).attr('data_student_session_id');
                            student_roll_no = roll_no;
                            console.log(student_session_id,'==',student_roll_no,'==',roll_no)
                            set_roll_no(student_session_id,student_roll_no);
                            $(this).val(roll_no);
                            roll_no++;
                        });                        
                    });

                    
                    $('input[name="no_of_lecture"]').blur(function(){
                        var no_of_lecture = parseInt($(this).val());
                        $('input[name="student_total_lecturer"]').each(function(){
                            var student_session_id = $(this).attr('data_student_session_id');
                            set_no_of_lecture(student_session_id,no_of_lecture);
                            $(this).val(no_of_lecture);
                        });             
                        updateDefaultDaysPresentage();           
                    });

                    $('input[name="attendance"]').blur(function(){
                        var no_of_lecture = parseInt($(this).val());
                        $('input[name="student_total_lecturer"]').each(function(){
                            var student_session_id = $(this).attr('data_student_session_id');
                            set_no_of_lecture(student_session_id,no_of_lecture);
                            $(this).val(no_of_lecture);
                            updateDaysPresentage(data_student_session_id,persentDay,percentage,no_of_lecture);
                        });     
                    });                    

                    $('input[name="student_attendance"]').blur(function(){
                        var data_student_session_id = $(this).attr('data_student_session_id');
                        var total_days= $('input[name="student_total_lecturer"][data_student_session_id="'+data_student_session_id+'"]').val();
                        var persentDay = parseInt($(this).val());
                        var percentage = (persentDay/total_days)*100;
                        $('input[name="student_percentage"][data_student_session_id="'+data_student_session_id+'"]').val(percentage);
                        updateDaysPresentage(data_student_session_id,persentDay,percentage,total_days);
                    })
                });

                function updateDefaultDaysPresentage() {
                    $('input[name="student_attendance"]').each(function(){
                        var data_student_session_id = $(this).attr('data_student_session_id');
                        var total_days= $('input[name="student_total_lecturer"][data_student_session_id="'+data_student_session_id+'"]').val();
                        var persentDay = parseInt($(this).val());
                        var percentage = (persentDay/total_days)*100;
                        $('input[name="student_percentage"][data_student_session_id="'+data_student_session_id+'"]').val(percentage);
                        updateDaysPresentage(data_student_session_id,persentDay,percentage,total_days);
                    })
                }

                function set_roll_no(student_session_id,student_roll_no){
                    $.ajax({
                            type: "POST",
                            url: base_url + "student/setStudentRollno",
                            data: {'student_session_id': student_session_id,'student_roll_no':student_roll_no},
                            dataType: "json",
                            success: function (data) {
                                console.log('data == ',data)
                            }
                        });
                }

                function set_no_of_lecture(student_session_id,no_of_lecture){
                    $.ajax({
                            type: "POST",
                            url: base_url + "student/setAttendance",
                            data: {'student_session_id': student_session_id,'no_of_lecture':no_of_lecture},
                            dataType: "json",
                            success: function (data) {
                                console.log('data == ',data)
                            }
                        });
                }

                function updateDaysPresentage(student_session_id,persentDay,percentage,total_days){
                    $.ajax({
                            type: "POST",
                            url: base_url + "student/studentPercentage",
                            data: {'student_session_id': student_session_id,'persentDay':persentDay,'percentage':percentage,'total_days':total_days},
                            dataType: "json",
                            success: function (data) {
                                console.log('data == ',data)
                            }
                        });
                }
            </script>