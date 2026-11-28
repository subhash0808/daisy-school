<?php
if (empty($studentList)) {
    ?>
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div>
    <?php
} else {

    // if ($marksheet) {
    //     print_r($marksheet);die;
    //     if (!empty($marksheet['students'])) {
    //         $student_value = $marksheet['students'][0];
    //     }
    // }
}
$misc = miscActive();
$misc_array=getStudentsMiscResult();
$school_name = !empty($sch_setting->name) ? $sch_setting->name : $this->customlib->getAppName();
$school_logo = !empty($sch_setting->image)
    ? base_url('uploads/school_content/logo/' . $sch_setting->image)
    : base_url('uploads/school_content/logo/images.png');


?>
<?php
foreach($studentList as $st){
    $shared_summary = isset($overall_result_summaries[$st->student_id]) ? $overall_result_summaries[$st->student_id] : null;
    //print_r($st);
    ?>
    <!DOCTYPE html>
<html>

<head>
    <title></title>
    <meta charset="UTF-8">
    <meta name="author" content="Innogent">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">
    <!--Montserrat-->
    <link rel="preconnect" href=<?php echo $this->customlib->getAppName(); ?>"https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="../main.css" rel="stylesheet" type="text/css" media="print" />
    <style>
@page { size 210mm 297mm; margin: 2cm; }
div.page { page-break-after: always }
</style>
</head>

<body style="background-color: #8e8e8e;">
    <div>
        <table width="100%" style="background-color: #008000; width:100%; padding: 25px; font-family: serif, sans-serif; font-weight: 500;">
            
            <tbody>
                <tr>
                    
                    <td>
                        <table width="100%" style="background: #e8fee8; border: 3px solid #000080; padding: 15px;">
                            <thead>
                                <tr>
                                    <td>
                                        <table width="120%" style = " padding: 25px;">
                                            <thead>
                                                <tr>
                                                    <td style="text-align:center; padding:12px; border-bottom:2px solid #000080;">
                                                        <img style="height:90px; max-width:120px; object-fit:contain; vertical-align:middle;" src="<?php echo html_escape($school_logo); ?>" alt="School Logo">
                                                        <div style="display:inline-block; vertical-align:middle; padding-left:18px; text-align:left;">
                                                            <div style="font-size:30px; font-weight:800; color:#000080;"><?php echo html_escape($school_name); ?></div>
                                                            <?php if (!empty($sch_setting->address)) { ?><div style="font-size:16px;"><?php echo html_escape($sch_setting->address); ?></div><?php } ?>
                                                            <div style="font-size:16px; font-weight:600;">Session: <?php echo html_escape(isset($exam[0]['session']) ? $exam[0]['session'] : ''); ?></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <!--<td style="text-align: left;">
                                                        <img style="height: 170px;" src="<?php echo base_url()?>backend/images/pdf_assets/Session.jpg" alt="">
                                                    </td> 
                                                     <td style="text-align: center;">
                                                        
                                                        <p style="margin: 0; font-size: 30px; font-weight: 800; color: #f0474a; padding-bottom: 8px;"><?php echo $this->setting_model->getCurrentSchoolName(); ?></p>
                                                        <p style="margin: 0; background: #beeddd; display: inline-block; padding: 5px 10px; font-size: 18px; font-weight: 600; font-style: italic; color: #000;">(A Real English Medium School)</p>
                                                        <p style="margin: 0; font-size: 18px; font-weight: 600; color: #000; padding-bottom: 8px; padding-top: 8px;">Run By: Swargiya Narmada Charan Lal Saxena Smriti Manav Utthan Samiti</p>
                                                        <p style="margin: 0; font-size: 18px; font-weight: 600; color: #000; padding-bottom: 8px; padding-top: 8px;">(Affiliated to M.P.B.S.E Bhopal) </p>
                                                        <P style="margin: 0; font-size: 18px; font-weight: 600; color: #000;">Bareli District-Raisen(M.P.)</P> 
                                                    </td>
                                                   <td style="text-align: right;">
                                                        <img style="width: 120px;" src="<?php echo base_url()?>backend/images/pdf_assets/gurukul-logo.jpeg" alt="">
                                                    </td> -->
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </thead>
                
                            <tbody>
                                <!-- <tr><td colspan="2"><p style="height: 25px; margin: 0;"></p></td></tr> -->
                
                                <tr>
                                    <td>
                                        <table width="100%" style="border-collapse: collapse;">
                                            <thead>
                                                <!--<tr>
                                                    <td colspan="2" style="text-align: justify;">
                                                        <p style="margin: 0; font-size: 22px; font-weight: 600; color: #000; background-color: #ffff8a; display: inline-block; padding: 5px 10px; border-bottom: 4px solid #000;">ANNUAL PERFORMANCE REPORT CARD (2021-22)</p>
                                                        <p style="height: 10px; margin: 0;"></p>
                                                    </td>
                                                </tr>-->
                                                <tr>
                                                    <td colspan="2"><p style="margin: 0; font-size: 23px; padding-bottom: 8px; font-weight: 600; color: #1c2af7;">STUDENT'S PROFILE</p></td>
                                                    <!--<td style="text-align: right;">
                                                        <img style="width: 80px;" src="<?php echo base_url($st->image);?>" alt="">
                                                    </td>-->
                                                </tr>
                                                <tr><td><p style="height: 5px; margin: 0;"></p></td></tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Name : <span><?php echo $st->firstname . " " . $st->lastname; ?></span></p></td>
                                                    <td colspan="2" style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Class. : <span><?php echo $st->class . "  - Medium :- " . $st->Medium; ?></span></p></td>
                                                    <td colspan="2" style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Roll No. : <span><?php echo $st->new_roll_no??""; ?></span></p></td>
                                                    
                                                </tr>
                                                <tr>
                                                    <td style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Father's Name : <span><?php echo $st->father_name; ?></span></p></td>
                                                    <td colspan="2" style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Admission No : <span> <?php echo $st->admission_no; ?></span></p></td>
                                                    <td style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Aadhar No. : <span><?php echo $st->adhar_no; ?></span></p></td>
                                                </tr>
                                                <tr>
                                                    <td style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Mother's Name : <span><?php echo $st->mother_name; ?></span></p></td>
                                                    <td colspan="2" style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Date of Birth : <span><?php echo date("d/m/Y",strtotime($st->dob)) ?></span></p></td>
                                                    <td colspan="2" style="border: 2px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">SSSMID : <span><?php echo $st->samagra_id; ?></span></p></td>
                                                </tr>
                                                <tr>
                                                    <td style="border: 1px solid #000; padding: 5px;"><p style="padding-top: 5px; padding-bottom: 5px; margin: 0; font-size: 22px; font-weight: 600; color: #000;">Date of Birth(In Words)</td>
                                                    <td  colspan="10" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 22px; font-weight: 600; color: #000;"><?php 
                                                        $birth_date = $st->dob;//$_POST['birth_date'];
                                                        $new_birth_date = explode('-', $birth_date);
                                                        $year = $new_birth_date[0];
                                                        $month = $new_birth_date[1];
                                                        $day  = $new_birth_date[2];
                                                        $birth_day=numberTowords($day);
                                                        $birth_year=numberTowords($year);
                                                        $monthNum = $month;
                                                        $dateObj = DateTime::createFromFormat('!m', $monthNum);//Convert the number into month name
                                                        $monthName = strtoupper($dateObj->format('F'));
                                                        echo "<p align='Left' style='color:Black; font-weight: bold'>$birth_day $monthName $birth_year</p>";
                                                    ?></td>
                                                </tr>
                                           </tbody>
                                        </table>
                                    </td>
                                </tr>
                                
                                <tr><td><p style="height: 10px; margin: 0;"></p></td></tr>

                                <tr>
                                    <td>
                                        <table width="100%" style="border-collapse: collapse; border: 1px solid #000;">
                                                            <thead style="background-color: #fddefe;">
                                                                <tr>
                                                                    <td></td>
                                                                    <td colspan="10" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #1c2af7;">EVALUATION OF SCHOLASTIC AREAS</p></td>                               
                                                                </tr>

                                                                <tr>
                                                                    <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #1c2af7;">SUBJECTS</p></td>
                                                                    <?php
                                                                    $i = 1;
                                                                    foreach($term as $t){
                                                                        foreach($exam as $e){
                                                                            if($e['term_id'] != $t['term_id']){
                                                                                continue;
                                                                            }
                                                                            ?>
                                                                                <td  colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;"><?php echo $e['exam'];?></p></td>
                                                                            <?php
                                                                        }
                                                                        
                                                                    }       
                                                                    ?>
                                                                    <td  colspan="6" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">ANNUAL RESULT</p></td>
                                                                </tr>
                
                                                                <tr>                                                                
                                                                    <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"></p></td>
                                                                   <?php
                                                                    $i = 1;
                                                                    foreach($term as $t){
                                                                        foreach($exam as $e){
                                                                            if($e['term_id'] != $t['term_id']){
                                                                                continue;
                                                                            }
                                                                            ?>
                                                                            <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">Max Marks</p></td>
                                                                            <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">Marks Obtained</p></td>
                                                                            <?php
                                                                        }
                                                                    }
                                                                            ?>

                                                                    
                                                                    <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">Max Marks</p></td>
                                                                    <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">Marks Obtained</p></td>
                                                                     <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 500; color: #000;">Grade</p></td>
                                                                </tr>
                                                            </thead>
                
                                                            <tbody>
                                                                
                                                                    <?php
                                                                    $grand_total = 0;
                                                                    $total_max_mark = 0;
                                                                    $sub_count = 0;
                                                                    $max_arr = [];
                                                                    $obtain_marks_arr = [];
                                                                    foreach($subjectList as $sub){
                                                                        $sub_count++;
                                                                        ?>
                                                                        <tr>
                                                                        <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: left; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $sub?></p></td>
                                                                        <?php
                                                                        $term_condition = 1;
                                                                        $subject_total = 0;
                                                                        $max_marks_cal = 0;
                                                                        $get_marks_cal = 0;
                                                                        foreach($exam as $e){
                                                                            if(1 || $term_condition != $e['term_id']){
                                                                             
                                                                                ?>
                                                                                <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $max_marks[$st->student_id][$sub][$e['exam']]??0;
                                                                                $max_marks_cal += $max_marks[$st->student_id][$sub][$e['exam']]??0;
                                                                            $max_arr[$e['exam']] = ($max_arr[$e['exam']] ?? 0) + ($max_marks[$st->student_id][$sub][$e['exam']]??0);
                                                                            ?></p></td>
                                                                                <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php
                                                                                $is_absent = isset($attendance[$st->student_id][$sub][$e['exam']]) && $attendance[$st->student_id][$sub][$e['exam']] === 'absent';
                                                                                $display_mark = $get_marks[$st->student_id][$sub][$e['exam']] ?? null;
                                                                                echo $is_absent ? 'ABS' : ($display_mark === null ? '-' : $display_mark);
                                                                                if (!$is_absent && $display_mark !== null) {
                                                                                    $get_marks_cal += $display_mark;
                                                                                    $obtain_marks_arr[$e['exam']] = ($obtain_marks_arr[$e['exam']] ?? 0) + $display_mark;
                                                                                }
                                                                            ?></p></td>
                                                                                
                                                                                <?php

                                                                                $term_condition = $e['term_id'];
                                                                                $subject_total = 0;
                                                                                
                                                                            }else{
                                                                                
                                                                                ?>

                                                                                <!-- <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo "0";
                                                                                $max_marks_cal += 0;?></p></td>
                                                                                <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;">0</p></td> -->
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                            
                                                                            
                                                                            <?php
                                                                        }
                                                                        
                                                                        ?>
                                                                        <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $max_marks_cal;?></p></td>
                                                                        
                                                                        <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $get_marks_cal;?></p></td>
                                                                        <?php
                                                                        $grand_total = $grand_total+$get_marks_cal;
                                                                        $total_max_mark = $total_max_mark + $max_marks_cal;
                                                                        $per = $max_marks_cal > 0 ? (($get_marks_cal/$max_marks_cal)*100) : 0;
                                                                        ?>
                                                                        <td colspan="2" style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo get_grades(floor($per));?></p></td>
                                                                    </tr>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                    <tr>
                                                                    
                                                                    <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: left; margin: 0; font-size: 18px; font-weight: 600; color: #000;">Grand Total</p></td>
                                                                    <?php
                                                                    $total_max_mark = 0;
                                                                    $total_obtain_mark = 0;
                                                                    foreach($exam as $e){
                                                                        $total_max_mark += $max_arr[$e['exam']]; 
                                                                        $total_obtain_mark += $obtain_marks_arr[$e['exam']]; 
                                                                        ?>
                                                                        <td style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 20px; font-weight: 600; color: #000080;"><?php echo ($max_arr[$e['exam']]);?></p></td>
                                                                    <td style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 20px; font-weight: 600; color: #000080;"><?php echo ($obtain_marks_arr[$e['exam']]);?></p></td>
                                                                   <?php }
                                                                    ?>
                                                                    
                                                                    
                                                                    <td colspan="1" style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 20px; font-weight: 600; color: #000080;"><?php echo !empty($shared_summary) ? $shared_summary['maximum_marks'] : $total_max_mark;?></p></td>
                                                                    <td colspan="3" style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 20px; font-weight: 600; color: #000080;"><?php echo !empty($shared_summary) ? $shared_summary['obtained_marks'] : $total_obtain_mark;?></p></td>
                                                                    <td colspan="2" style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 20px; font-weight: 600; color: #000080;"><?php $total_per = !empty($shared_summary) ? $shared_summary['percentage'] : (($total_max_mark)?(floor((($total_obtain_mark/$total_max_mark)*100))):0);
                                                                    $per = $total_per;
                                                                    echo $grade = get_grades($total_per);
                                                                ?></p></td>
                                                                </tr>
                                                                <!-- <tr>
                                                                    <td colspan="4" style="border: 1px solid #000; padding: 5px;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #f0474a;">PERCENTAGE</p></td>
                                                                    <td colspan="2" style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #1c2af7;"><?php echo $total_per = ($total_max_mark)?(($grand_total/$total_max_mark)*100):0;?></p></td>
                                                                </tr> -->
                                                                <!-- <tr>
                                                                    
                                                                    <td colspan="6" rowspan="2" style="border: 1px solid #000; padding: 5px;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000;">
                                                                        <?php if($per >= 33){
                                                                            //if(1){
                                                                            $cls = '';
                                                                            if($st->class == 'NURSERY'){
                                                                                $cls = "LKG";
                                                                            }else if(strtolower($st->class) == 'lkg'){
                                                                                $cls = "UKG";
                                                                            }else if(strtolower($st->class) == 'ukg'){
                                                                                $cls = "I";
                                                                            }else if(strtolower($st->class) == 'KGI'){
                                                                                $cls = "KGII";
                                                                            }else if(strtolower($st->class) == 'KGII'){
                                                                                $cls = "1st";
                                                                            }else if(strtolower($st->class) == 'NURSERY.'){
                                                                                $cls = "KGI";
                                                                            }
                                                                            else{
                                                                                $cls = romanToNumberRepresentation($st->class);
                                                                                if($cls < 12){
                                                                                    $cls = $cls+1;
                                                                                    $cls = numberToRomanRepresentation($cls);  
                                                                                }                           
                                                                            }
                                                                            if($cls == 12){
                                                                                echo "Congratulations you have passed";
                                                                            }else{
                                                                                echo "Congratulation Promoted To Class : ".$cls;
                                                                            }
                                                                        ?><?php }else{echo "<span> - </span>";}?></p></td>
                                                                    <td colspan="4" style="border: 1px solid #000; padding: 5px;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #f0474a;">GRADE</p></td>
                                                                    <td colspan="2" style="border: 1px solid #000; padding: 5px; text-align: center;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #1c2af7;"><?php 
                                                                    echo $grade = get_grades($total_per);?></p></td>
                                                                </tr> -->
                                                            </tbody>
                                                        </table>
                                    </td>
                                </tr>
                            </tbody> 

                            <tfoot>
                                <tr>
                                    <td>
                                        <table width="100%">
                                            <tbody>
                                                <!-- <tr>
                                                    <td colspan="3" style="padding-top: 10px; padding-bottom: 10px;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000; background-color: #e1e1ff; padding: 10px 10px;">Class Teacher's Remark : <span style="color: #f0474a;">Very Good Performance</span></p></td>
                                                </tr> -->
                                                <tr>
                                                    <td colspan="1" style="width: 50%; padding-right: 5px;">
                                                        <table width="100%" style="border-collapse: collapse; border: 1px solid #000;">
                                                            <thead style="background-color: #fddefe;">
                                                                <tr>
                                                                    <td colspan="2"><p style="margin: 0; text-align: center; font-size: 18px; padding: 5px; font-weight: 600; color: #1c2af7;">CO-SCHOLASTIC AREAS (GRADE)</p></td>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                if(!empty($misc)){
                                                                    foreach($misc as $m){
                                                                        if($m['type'] == 2)
                                                                            continue;
                                                                        $misc_desc = json_decode($m['config']);
                                                                        foreach($misc_desc as $k1=>$md){
                                                                            ?>
                                                                            <tr>
                                                                            <td style="border: 1px solid #000; padding: 21px;"><p style="text-align: left; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo "$md";?></p></td>
                                                                            <td style="border: 1px solid #000; padding: 21px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $misc_array[$st->student_session_id."_".$k1]?></p></td>
                                                                        </tr>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                        
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                                
                                                                
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                    <td colspan="2" style="width: 50%; padding-right: 5px;">
                                                        <table width="100%" style="border-collapse: collapse; border: 1px solid #000;">
                                                            <thead style="background-color: #fddefe;">
                                                                <tr>
                                                                    <td colspan="2"><p style="margin: 0; text-align: center; font-size: 18px; padding: 5px; font-weight: 600; color: #1c2af7;">PERSONAL AND SOCIAL QUALITIES (GRADE)</p></td>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                if(!empty($misc)){
                                                                    foreach($misc as $m){
                                                                        if($m['type'] == 1)
                                                                            continue;
                                                                        $misc_desc = json_decode($m['config']);
                                                                        foreach($misc_desc as $k1=>$md){
                                                                            ?>
                                                                            <tr>
                                                                            <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: left; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo "$md";?></p></td>
                                                                            <td style="border: 1px solid #000; padding: 5px;"><p style="text-align: center; margin: 0; font-size: 18px; font-weight: 600; color: #000;"><?php echo $misc_array[$st->student_session_id."_".$k1]?></p></td>
                                                                        </tr>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                        
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                                
                                                                
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="" style="">
                                                        <table border="0" style="">
                                                            
                                                            <tbody>
                                                                <tr>
                                                                    <td style=""><p style="font-size: 20px; font-weight: 600; color: #000;">Total Teaching Days:</p></td>
                                                                    <td style=""><p style="font-size: 20px; font-weight: 600; color: #000;"><?php echo $st->total_lecture;?> days</p></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style=""><p style="font-size: 20px; font-weight: 600; color: #000;">Student's Present:</p></td>
                                                                    <td style=""><p style="\font-size: 20px; font-weight: 600; color: #000;"><?php echo $st->total_attendant_lecture;?> days</p></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style=""><p style="text-align: left; margin: 0; font-size: 20px; font-weight: 600; color: #000;">Annual Result Percentage:</p></td>
                                                                    <td rowspan="1" style=""><p style="font-size: 20px; font-weight: 600; color: #000;"><?php echo round($total_per,2);?> % </p></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style=""><p style="text-align: left; margin: 0; font-size: 20px; font-weight: 600; color: #000;">Annual Result Grade:</p></td>
                                                                    <td rowspan="1" style=""><p style="font-size: 20px; font-weight: 600; color: #000;"><?php echo $grade;?></p></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><p style="text-align:left; margin:0; font-size:20px; font-weight:600; color:#000;">Result:</p></td>
                                                                    <td><p style="font-size:20px; font-weight:700; color:#000;"><?php echo !empty($shared_summary) ? html_escape($shared_summary['status'] . ($shared_summary['division'] ? ' - ' . $shared_summary['division'] . ' Division' : '')) : ($total_per >= 33 ? 'Pass' : 'Fail'); ?></p></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style=""><p style="text-align: left; margin: 0; font-size: 20px; font-weight: 600; color: #000;">Teacher's Remark:</p></td>
                                                                    <td rowspan="1" style=""><p style="font-size: 20px; font-weight: 600; color: #000;"><?php echo getTeacherRemarks($total_per);?></p></td>
                                                                </tr>
                                                                <?php if($per >= 33){
                                                                            //if(1){
                                                                            $cls = '';
                                                                            if($st->class == 'NURSERY'){
                                                                                $cls = "LKG";
                                                                            }else if(strtolower($st->class) == 'lkg'){
                                                                                $cls = "UKG";
                                                                            }else if(strtolower($st->class) == 'ukg'){
                                                                                $cls = "I";
                                                                            }else if(strtolower($st->class) == 'KGI'){
                                                                                $cls = "KGII";
                                                                            }else if(strtolower($st->class) == 'KGII'){
                                                                                $cls = "1st";
                                                                            }else if(strtolower($st->class) == 'NURSERY.'){
                                                                                $cls = "KGI";
                                                                            }else if(strtolower($st->class) == '1'){
                                                                                $cls = "2nd";
                                                                            }else if(strtolower($st->class) == '2'){
                                                                                $cls = "3rd";
                                                                            }else if(strtolower($st->class) == '3'){
                                                                                $cls = "4th";
                                                                            }else if(strtolower($st->class) == '4'){
                                                                                $cls = "5th";
                                                                            }else if(strtolower($st->class) == '5'){
                                                                                $cls = "6th";
                                                                            }else if(strtolower($st->class) == '6'){
                                                                                $cls = "7th";
                                                                            }else if(strtolower($st->class) == '7'){
                                                                                $cls = "8th";
                                                                            }else if(strtolower($st->class) == '8'){
                                                                                $cls = "9th";
                                                                            }else if(strtolower($st->class) == '9'){
                                                                                $cls = "10th";
                                                                            }else if(strtolower($st->class) == '10'){
                                                                                $cls = "11th";
                                                                            }else if(strtolower($st->class) == '11'){
                                                                                $cls = "12th";
                                                                            }else{
                                                                                $cls = romanToNumberRepresentation($st->class);
                                                                                if($cls < 12){
                                                                                    $cls = $cls+1;
                                                                                    $cls = numberToRomanRepresentation($cls);  
                                                                                }                           
                                                                            }
                                                                            if($cls == 12){
                                                                                echo "Congratulations you have passed";
                                                                                ?>
                                                                                <tr>
                                                                    <td colspan="2" style=""><p style="text-align: left; margin: 0; font-size: 20px; font-weight: 600; color: #000;">Congratulations you have passed</p></td>
                                                                    
                                                                </tr>
                                                                                <?php
                                                                            }else{
                                                                                echo "Congratulation Promoted To Class : ".$cls;
                                                                                ?>
                                                                <tr>
                                                                    <td style=""><p style="text-align: left; margin: 0; font-size: 20px; font-weight: 600; color: #000;">The Student is Promoted to Class:</p></td>
                                                                    <td rowspan="1" style=""><p style="font-size: 20px; font-weight: 600; color: #000;"><?php echo $cls;?></p></td>
                                                                </tr>
                                                                                <?php
                                                                            }
                                                                        ?><?php }?>
                                                                
                                                            </tbody>
                                                        </table>
                                                    </td> 
                                                </tr>

                                                <tr><td><p style="height: 30px; margin: 0;"></p></td></tr>
                                                <tr>
                                                    <td style="width: 33.33%; text-align: Left;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000;"> Exam. Incharge  </p></td>
                                                    <td style="width: 33.33%; text-align: center;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000;">Sign of Class Teacher</p></td>
                                                    <td style="width: 33.33%; text-align: right;"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000;">Sign of Principal</p></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3"><p style="margin: 0; font-size: 18px; font-weight: 600; color: #000;">   </p></td>
                                                </tr>
                                                <tr><td><p style="height: 30px; margin: 0;"></p></td></tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
</body>

</html>
    <?php
}
?>
