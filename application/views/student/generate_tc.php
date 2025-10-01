<?php
if(!empty($printInput)){
    $this->load->view('common/headerPrint');
}
else{
    $this->load->view('common/header');
    $this->load->view('student/student_menu');
}

?>

<div id="content" class="card-box">
	
	<?php
    $arrReplaceFrom=array('TC_INPUT_NAME','TC_INPUT_VALUE');
    if(empty($printInput)){
        //echo '<h3 align="center">'.$module_action_title.'</strong></h3>';
        $this->load->view('common/form_heading_msg');
        $this->load->view('common/search');
        $inputTextBox='<input type="text" name="TC_INPUT_NAME" value="TC_INPUT_VALUE" />';
    
    }else{
        $inputTextBox='<span id="TC_INPUT_NAME">TC_INPUT_VALUE</span>';
    }
     
    
    
    ?>
    <?php
    if(empty($arrRecord)){
        $this->load->view('common/no_record');
    }else{
        $arrTcDetail=array();
        if(!empty($arrRecordStudentDetails['tcDetail']))
            $arrTcDetail=json_decode($arrRecordStudentDetails['tcDetail'],TRUE);

        $html='<div class="transfer_certificate">';
        if(empty($printInput)){
            $html .='<form name="submit" method="post" action="'.SITE_ROOT_URL.$module_action.'?'.$querySting.'">';
        }
        
        $html .='<table class="table" width="100%" class="printTable" align="center" cellspacing="1" cellpadding="2" border="0">';
        
        if(empty($printInput)){
            $html .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDivWithSearchForm();" src="'.SITE_ROOT_URL.'/public/images/print.png" width="35" height="35" /></div>';
            $html .='</td></tr>';
        }
        $html .='<tr class="printTableTr"><td class="printTableTd">';
        $html .='<div id="printDiv"><table class="table table-striped table-bordered" width="100%" class="theme1" align="center" cellspacing="1" cellpadding="2" border="0">';
        $html .='';
       
        $html .='<tr><td>';
        $html .='<span><img src="'.SITE_IMAGE.INVOICE_LOGO_IMAGE.'" alt="Genius" height="50" width="200" /></span>';
        $html .='<span style="text-align:center; float:right"><b style="font-size:28px;">'.REPORT_CARD_HEADER_SCHOOL_NAME.'</b><br/>';
        $html .=''.INVOICE_SCHOOL_ADDRESS.'<br/>';
        $html .='<b style="font-size:18px;">Transfer Certificate</b>';    
        $html .='</td></tr>';

        $html .='<tr><td>';
        $html .='<table class="tc_inner"><tr><td>Affiliation No. : '.TC_AFFILATION_NO.'</td><td>School Code : '.TC_SCHOOL_CODE.'</td></tr></table>';    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[bookNo]', (!empty($arrTcDetail['bookNo'])?$arrTcDetail['bookNo']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        
        $html .='<tr><td>';
        $html .='<table class="tc_inner"><tr><td>Book No '.$currInputText.'</td>';    
        
        $arrReplaceWith=array('tc[siNo]', (!empty($arrTcDetail['siNo'])?$arrTcDetail['siNo']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<td>SI. No. '.$currInputText.'</td><td>Admission No. : '.$arrRecord['srId'].'</td></tr></table>';    
        
        $html .='</td></tr>';

        $name= (!empty($arrRecord['firstName'])?$arrRecord['firstName']:'').(!empty($arrRecord['middleName'])?' '.$arrRecord['middleName']:'').(!empty($arrRecord['lastName'])?' '.$arrRecord['lastName']:'');
        $name=strtoupper($name);
        $arrReplaceWith=array('tc[studentName]',$name);
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        
        $html .='<tr><td>';
        $html .='1. Name of Pupil : '.$currInputText;    
        $html .='</td></tr>';

        $motherName=!empty($arrRecordStudentDetails['motherFirstName'])?$arrRecordStudentDetails['motherFirstName']:'';
        $motherName .= !empty($arrRecordStudentDetails['motherMiddleName'])?' '.$arrRecordStudentDetails['motherMiddleName']:'';
        $motherName .= !empty($arrRecordStudentDetails['motherLastName'])?' '.$arrRecordStudentDetails['motherLastName']:'';
        
        $motherName=strtoupper($motherName);

        $arrReplaceWith=array('tc[motherName]',$motherName);
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='2. Mother\'s Name : '.$currInputText;    
        $html .='</td></tr>';

        $fatherName=!empty($arrRecordStudentDetails['fatherFirstName'])?$arrRecordStudentDetails['fatherFirstName']:'';
        $fatherName .=!empty($arrRecordStudentDetails['fatherMiddleName'])?' '.$arrRecordStudentDetails['fatherMiddleName']:'';
        $fatherName .=!empty($arrRecordStudentDetails['fatherLastName'])?' '.$arrRecordStudentDetails['fatherLastName']:'';
        $fatherName=strtoupper($fatherName);

        $arrReplaceWith=array('tc[fatherName]',$fatherName);
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='3. Fathers/Guardian\'s Name : '.$currInputText;    
        $html .='</td></tr>';

        $dob=!empty($arrRecordStudentDetails['dateOfBirth'])?$arrRecordStudentDetails['dateOfBirth']:'';

        $arrReplaceWith=array('tc[dateOfBirth]',$dob);
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $dobWords='';
        if(!empty($dob) && $dob!='0000-00-00'){
            $dobWords=get_day_words(date('j',strtotime($dob)));
            $dobWords .=' '.date('F',strtotime($dob));
            $dobWords .=' '.get_rupees_word_from_number(date('Y',strtotime($dob)), false);
        }
        $html .='<tr><td>';
        $html .='4. Date of birth (in Christian Era) according to Admission & Withdrawal Register<br/>
                (in figures) : '.$currInputText.'  (in words) '.$dobWords;    
        $html .='</td></tr>';

        $html .='<tr><td>';
        $html .='5. Nationality : Indian';    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[belongsToScCaste]', (!empty($arrTcDetail['belongsToScCaste'])?$arrTcDetail['belongsToScCaste']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='*6. Whether the candidate belongs to Schedule Caste or Schedule Tribe or OBC '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[dateOfFirstAdmission]', (!empty($arrTcDetail['dateOfFirstAdmission'])?$arrTcDetail['dateOfFirstAdmission']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='7. Date of first admission in the School with class '.$currInputText;    
        $html .='</td></tr>';

        $html .='<tr><td>';
        $html .='8. Class in which the pupil last studied (in figures) : '.$arrRecord['className'].'    (in words) '.$arrRecord['classTcName'];    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[lastExamTaken]',(!empty($arrTcDetail['lastExamTaken'])?$arrTcDetail['lastExamTaken']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='9. School/Board Annual examination last taken with result '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[failedDetail]', (!empty($arrTcDetail['failedDetail'])?$arrTcDetail['failedDetail']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='10. Whether failed, if so once/twice in the same class '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[subjectStudied]', (!empty($arrTcDetail['subjectStudied'])?$arrTcDetail['subjectStudied']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='11. Subjects Studied: '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[isPrometedClass]', (!empty($arrTcDetail['isPrometedClass'])?$arrTcDetail['isPrometedClass']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='12. Whether qualified for promotion to the higher class.'.$currInputText.'<br/>';    
        
        $arrReplaceWith=array('tc[prometedClass]', (!empty($arrTcDetail['prometedClass'])?$arrTcDetail['prometedClass']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='If so, to which class (in fig.) '.$currInputText; 

        $arrReplaceWith=array('tc[prometedClassInWord]', (!empty($arrTcDetail['prometedClassInWord'])?$arrTcDetail['prometedClassInWord']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='(in words) '.$currInputText.'';    
                     
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[lastDuePaid]', (!empty($arrTcDetail['lastDuePaid'])?$arrTcDetail['lastDuePaid']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='13. Month upto which the pupil has paid school dues '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[feeConcession]', (!empty($arrTcDetail['feeConcession'])?$arrTcDetail['feeConcession']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='14. Any fee concession availed of. If so, the nature of such concession '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[totalWorkingDays]', (!empty($arrTcDetail['totalWorkingDays'])?$arrTcDetail['totalWorkingDays']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='15. Total No. of working days in the academic session '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[totalPresnt]', (!empty($arrTcDetail['totalPresnt'])?$arrTcDetail['totalPresnt']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='16. Total No. of working days pupil present in the school '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[nccCadetDetail]', (!empty($arrTcDetail['nccCadetDetail'])?$arrTcDetail['nccCadetDetail']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='17. Whether NCC Cadet/Boy Scout/Girl Guide (details may be given) '.$currInputText;    
        $html .='</td></tr>';


        $arrReplaceWith=array('tc[extraAchivements]', (!empty($arrTcDetail['extraAchivements'])?$arrTcDetail['extraAchivements']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='18. Games played or extra curricular activities in which the pupil usually took part<br/>
(mention achievement level therein)'.$currInputText;    
        $html .='</td></tr>';


        $arrReplaceWith=array('tc[generalConduct]', (!empty($arrTcDetail['generalConduct'])?$arrTcDetail['generalConduct']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='19. General conduct '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[applicationDate]', (!empty($arrTcDetail['applicationDate'])?$arrTcDetail['applicationDate']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='20. Date of application for certificate '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[issueDate]', (!empty($arrTcDetail['issueDate'])?$arrTcDetail['issueDate']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='21. Date of issue of certificate '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[reason]', (!empty($arrTcDetail['reason'])?$arrTcDetail['reason']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);
        $html .='<tr><td>';
        $html .='22. Reasons for leaving the school '.$currInputText;    
        $html .='</td></tr>';

        $arrReplaceWith=array('tc[otherRemark]', (!empty($arrTcDetail['otherRemark'])?$arrTcDetail['otherRemark']:''));
        $currInputText=str_replace($arrReplaceFrom, $arrReplaceWith, $inputTextBox);

        $html .='<tr><td>';
        $html .='23. Any other remarks '.$currInputText;    
        $html .='</td></tr>';

        $html .='<tr><td>';
        $html .='<table class="tc_inner"><tr height="30px"><td colspan="3"></td></tr><tr><td>Signature of class teacher</td><td>checked by (with full name and designation)</td><td>Signature of Principal with date</br>School SEAL</td></tr>
                 </table>';    
        $html .='</td></tr>';

        if(empty($printInput)){
            $html .='<tr><td>';
            $html .='<input type="submit" name="submit" class="btn btn-success" value="Generate TC" />';    
            $html .='</td></tr>';
        }
        

        $html .='</table></div></td></tr></table>';
        if(empty($printInput)){
            $html .='</form>';
        }
        $html .='</div>';

        echo $html;
    }

    ?>

</div>
<?php
if(!empty($printInput))
    $this->load->view('common/footerPrint');
else
    $this->load->view('common/footer');
?>

