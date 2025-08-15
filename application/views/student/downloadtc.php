<!DOCTYPE html>
<html>
<style>
  @media print {
    @page {
      size: A4;
      margin: 10;
    }
    
    body {
      margin: 5;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid black;
    }
    
  }
</style>

<style>
  .right-align {
    text-align: right;
    padding-right: 30px
    padding-top: 3px; padding-bottom: 3px; padding-right: 3px; margin: 5; font-size: 20px; 
               }
  .Left-align {
    text-align: left;
    padding-top: 3px; padding-bottom: 3px; padding-left: 3px; margin: 5; font-size: 20px; 
  }
</style>
<head>
    <title>TC - Formate</title>
    <meta charset="UTF-8">
    <meta name="author" content="Innogent">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">
    <!--Montserrat-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;700&display=swap" rel="stylesheet">

</head>

<body style="background-color: #8e8e8e;">
    <div style="margin:none; width: 800px;">
        <table>
            <tbody>
                <tr>
                    <td>
                        <table width="800px">
                            <tr>
                                <td colspan="2" style="text-align: left; height: 250px; ">
                                    <img style="background-color: #fff; width:800px; padding: 25px; font-family: serif, sans-serif; font-weight: 500;"
                                        src="<?php echo base_url('backend/images/pdf_assets/PoojaTc.png')?>" >
                                </td>

                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="800px">
                            <thead>

                                <tr>
                                    <td colspan="2"style="text-align: center;">
                                        <p
                                            style="margin: 10; font-size: 24px; font-weight: 600; color: rgb(80, 5, 5); background-color: aqua; padding-bottom: 8px; padding-top: 40px;">
                                            SCHOOL LEAVING CERTIFICATE - <?php $previous_year = date('Y', strtotime('-1 year'));echo $previous_year . "-" . substr($previous_year + 1, -2);?>
                                            
                                    </td>
                                     
                                </tr>

                            </thead>

                            <tbody colspan="2">
                                <tr>
                                    <td style="width: 30%;">
                                        <pclass = "Left-align">
                                            Serial No. : <strong> <?php echo $student_details['searial_no'];?> </strong></p>
                                    </td>
                                    <td style="width: 70%;"> 
                                        <p class="right-align">
                                            Date of issue:  <strong> <?php echo $student_details['dateofissue'];?></strong></p>
                                    </td>
                                </tr>
                               
                                  <tr>
                                    <td colspan="3">
                                        
                                    <p class = "Left-align" >This is Certify that Mast. / Miss. :  &nbsp; <strong><?php echo $student_details['student_name'];?> </strong></p>
                                    <p class = "Left-align" >Son / Daughter Of Mr. : &nbsp; <strong><?php echo $student_details['father_name'];?> </strong></p>
                                    <p class = "Left-align" >Mother's Name Mrs. : &nbsp; <strong><?php echo $student_details['mother_name'];?></strong></p>
                                    <p class = "Left-align" >Resident of : &nbsp;&nbsp; <strong>&nbsp;<?php echo $student_details['current_address'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> &nbsp; District : &nbsp;&nbsp;&nbsp;&nbsp;<strong>Raisen</strong> </p>
                                    <p class = "Left-align" >Category : &nbsp; <strong><?php echo $student_details['category'];?> &nbsp; </strong> &nbsp; Caste : &nbsp; <strong>&nbsp;<?php echo $student_details['cast'];?>&nbsp;</strong>&nbsp; SSSMID : &nbsp;<strong>&nbsp;<?php echo $student_details['samagra_id'];?>&nbsp;</strong>&nbsp; Aadhar No. : &nbsp;<strong>&nbsp;<?php echo $student_details['adhar_no'];?></strong></p></br>
                                    <p class="right-align"> Attendent the School From </p>
                                    <p class = "Left-align"> <strong>&nbsp;<?php echo date("d-m-Y",strtotime($student_details['admission_date']))?> &nbsp;</strong> &nbsp; To &nbsp;<strong> &nbsp; <?php echo $student_details['dateofapplication'];?></strong> &nbsp; and is now leaves this institution on  &nbsp; <strong> &nbsp;<?php echo $student_details['dateofissue'];?>&nbsp;</strong> </p>
                                    <p class = "Left-align"> According to the &nbsp; Scholar No. is &nbsp;<strong> <?php echo $student_details['admission_no'];?> .&nbsp; </strong> &nbsp;  His/Her date of birth is ((in figure)) &nbsp; <strong> <?php echo date("d-m-Y",strtotime($student_details['dob']))?> </strong> </p>
                                    <p class = "Left-align"> (in words) &nbsp; <strong>
                                                <?php 
                                                        $birth_date = $student_details['dob'];//$_POST['birth_date'];
                                                        $new_birth_date = explode('-', $birth_date);
                                                        $year = $new_birth_date[0];
                                                        $month = $new_birth_date[1];
                                                        $day  = $new_birth_date[2];
                                                        $birth_day=numberTowords($day);
                                                        $birth_year=numberTowords($year);
                                                        $monthNum = $month;
                                                        $dateObj = DateTime::createFromFormat('!m', $monthNum);//Convert the number into month name
                                                        $monthName = strtoupper($dateObj->format('F'));
                                                        echo "$birth_day $monthName $birth_year";
                                                    ?> .
                                                
                                            </strong></p></br>
                                            <p class="right-align">&nbsp; He/she has been vaccinated or is otherwise protected from small pox. &nbsp;</p>
                                            <p class = "Left-align">&nbsp;The last annual promotion examination&nbsp;<strong> <?php echo $student_details['lastresult'];?>&nbsp;</strong>by him/her was that 
                                            Class &nbsp;<strong><?php echo $student_details['class'];?></strong> &nbsp;Medium &nbsp;<strong><?php echo $student_details['iffailed'];?>&nbsp;</strong> </p> 
                                            <p class = "Left-align"> Year &nbsp; <strong> 2024. &nbsp;</strong> He/She was enrolled in class &nbsp; <strong>&nbsp; <?php echo $student_details['nationality'];?> &nbsp; </strong>and Promoted To Class &nbsp; <strong><?php echo $student_details['promotionclass'];?>&nbsp;</strong></p>
                                            <p class = "Left-align"> His/her Character was &nbsp; <strong>&nbsp;<?php echo $student_details['remark'];?>.&nbsp;</strong></p>
                                        </br></br></br></br></br></br></br></br></br></br>
                                            
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="800px">
                            <tbody>
                                <tr>
                                    <td>
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 10; font-size: 16px; font-weight: 600; color: #000;">
                                            Prepared & Checked by: </p>
                                    </td>
                                    
                                    <td style="text-align: right;">
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 10; font-size: 16px; font-weight: 600; color: #000;">
                                            Signed By <br> (Principal) </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>