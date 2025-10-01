<?php
if(!empty($printInput))
    $this->load->view('common/headerPrint');
else
    $this->load->view('common/header');

$this->load->view('student/student_menu');

?>

<div id="content" class="card-box">
	
	<?php
    if(empty($printInput)){
        //echo '<h3 align="center">'.$module_action_title.'</strong></h3>';
        $this->load->view('common/form_heading_msg');
        $this->load->view('common/search');
    
    }
     
    
    
    ?>
    <?php
    if(empty($arrRecord)){
        $this->load->view('common/no_record');
    }else{

        $html='<div class="transfer_certificate">';
        if(empty($printInput)){
            $html .='<form name="submit" method="post" action="'.SITE_ROOT_URL.$module_action.'?'.$querySting.'">';
        }
        
        $html .='<table class="table" align="center" cellspacing="1" cellpadding="2" border="0">';

        $html .='<tr class="printTableTr"><td class="printTableTd">';
        $html .='<div id="printDiv"><table class="table table-striped table-bordered " width="100%" class="theme1" align="center" cellspacing="1" cellpadding="2" border="0">';
        $html .='';
       
       if(!empty($message)){
            $html .='<tr><td colspan="2" align="center" class="errormsg">';
            $html .=''.$message;    
            $html .='</td></tr>';
       }

        $name= (!empty($arrRecord['firstName'])?$arrRecord['firstName']:'').(!empty($arrRecord['middleName'])?' '.$arrRecord['middleName']:'').(!empty($arrRecord['lastName'])?' '.$arrRecord['lastName']:'');
        $name=strtoupper($name);
       
        $html .='<tr><td>';
        $html .='1. Name of Pupil :</td><td> '.$name;    
        $html .='</td></tr>';

        $motherName=!empty($arrRecordStudentDetails['motherFirstName'])?$arrRecordStudentDetails['motherFirstName']:'';
        $motherName .= !empty($arrRecordStudentDetails['motherMiddleName'])?' '.$arrRecordStudentDetails['motherMiddleName']:'';
        $motherName .= !empty($arrRecordStudentDetails['motherLastName'])?' '.$arrRecordStudentDetails['motherLastName']:'';
        
        $motherName=strtoupper($motherName);
        $html .='<tr><td>';
        $html .='2. Mother\'s Name : </td><td>'.$motherName;    
        $html .='</td></tr>';

        $fatherName=!empty($arrRecordStudentDetails['fatherFirstName'])?$arrRecordStudentDetails['fatherFirstName']:'';
        $fatherName .=!empty($arrRecordStudentDetails['fatherMiddleName'])?' '.$arrRecordStudentDetails['fatherMiddleName']:'';
        $fatherName .=!empty($arrRecordStudentDetails['fatherLastName'])?' '.$arrRecordStudentDetails['fatherLastName']:'';
        $fatherName=strtoupper($fatherName);

        $html .='<tr><td>';
        $html .='3. Fathers/Guardian\'s Name </td><td> '.$fatherName;    
        $html .='</td></tr>';

        if(empty($printInput)){
            $html .='<tr><td></td><td>';
            $html .='<input type="submit" name="submit" class="btn btn-success" value="Cancel TC" />';    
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

