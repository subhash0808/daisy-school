<!DOCTYPE html>
<html>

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
        <table width="800px" % border="7"
            style="background-color: #fff; width: 800px; font-family: 'Times New Roman', Times, serif; font-weight: 500;">
            <tbody>
                <tr>
                    <td>
                        <table width="800px">
                            <tr>
                                <td colspan="2" style="text-align: left;">
                                    <img style="background-color: #fff; width:800px; padding: 25px; font-family: serif, sans-serif; font-weight: 500;"
                                        src="<?php echo base_url('backend/images/pdf_assets/GurukulTCn.jpg')?>" alt="">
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
                                            style="margin: 0; font-size: 24px; font-weight: 600; color: rgb(80, 5, 5); background-color: aqua; padding-bottom: 8px; padding-top: 3px;">
                                            SCHOOL LEAVING CERTIFICATE 2021-22 </p> <!-- <?php echo date('Y')."-".date('y', strtotime('+1 year'))?> -->
                                            
                                    </td>
                                     
                                </tr>

                            </thead>

                            <tbody colspan="3">
                                <tr>
                                    <td style="width: 70%;">
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            BookNo. / Serial No. :  <?php echo $student_details['book_no']??0;?> / <?php echo $student_details['searial_no']??0;?> </p>
                                    </td>
                                    <td style="width: 30%;"> 
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            Date of issue:  <?php echo $student_details['dateofissue']??0;?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            Scholar No. :  <?php echo $student_details['admission_no']??0;?> </p>
                                    </td>
                                    <td>
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            Aadhar No. :  <?php echo $student_details['adhar_no']??0;?> </p>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            1. Name of the Student </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['student_name']??"-";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            2. Father's Name </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['father_name']??"-";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            3. Mother's Name </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['mother_name']??"-";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            4. Nationality </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['nationality']??"-";?></p>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            5. Whether the candidate belongs to Schedule </br>
                                            Caste / Schedule Tribe / OBC / General </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['category']??"";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            6. Date of first admission in the School </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['admission_date']??"";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            7. Date of birth (In Christian Era) according to</br>
                                            Admission Register (In Figure) </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['dob']??"-";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            8. Class in which the pupil last studied (In Figure) </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['class']??"-";?> </p>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            9. School / Board's Annual Examination last taken</br>
                                            with result </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['lastresult']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            10. Whether failed, if so once / twice in the same class </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['iffailed']??"-";?> </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            11. Subject Studied </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['subject']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            12. Whether qualified for promotion to the higher class</br>
                                            if so, to which class </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['promotionclass']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            13. Month up to which the (pupil has paid)</br>
                                            school dues </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['monthpaid']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            14. Any fee concession availed of, if so</br>
                                            the nature of such concession </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['conession']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            15. Total number of Working days</p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['workingdays']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            16. Total number of Working days present </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['presentdays']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            17. Whether NCC Cadet / Boy Scout / Girl Guide</br>
                                            (details may be given) </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['activities']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            18. Games played or extra-curricular activities in</br>
                                            which the pupil usually took part</br>
                                            (Mention Achievement level therein) </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            :  <?php echo $student_details['game']??"-";?></p>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            19. General Conduct </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['generalconduct']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            20. Date of application for certificate </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['dateofapplication']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            21. Date of issue of certificate </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['dateofissue']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            22. Reason for leaving school </p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['reason']??"-";?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 60%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            23. Any other remarks</p>
                                    </td>
                                    <td style="width: 40%;">
                                        <p
                                            style="padding-top: 3px; padding-bottom: 3px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            : <?php echo $student_details['remark']??"-";?> </p>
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
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
                                            Prepared & Checked by: </p>
                                    </td>
                                    
                                    <td style="text-align: right;">
                                        <p
                                            style="padding-top: 10px; padding-bottom: 10px; margin: 0; font-size: 16px; font-weight: 600; color: #000;">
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