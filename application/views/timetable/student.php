<?php
if(empty($printDiv))
    $this->load->view('common/header');
else
    $this->load->view('common/headerPrint');
if(empty($printDiv)){
	 if($userType ==1)
 {
$this->load->view('student/student_menu');

	$this->load->view('student/student_sub_menu');
 }
}
?>

<div id="content" class="box box-primary">
    <div class="panel">
        <div class="panel-body">
     <?php
    if(empty($printDiv)){
    ?>
	<?php
            $this->load->view('common/form_heading_msg');
        ?>
	<div>
		<form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search"  id="printForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

			<input type="hidden" id="printInput" name="printInput" value="0" />

        <div class="panel panel-default">
                <div class="panel-body well">
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Registration Number:</label>
                        <div class="col-md-8">
                                 <?php echo ''.$arrRecord['registrationNo'].''; ?> 
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Student Name:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']); ?>
                                <?php if(!empty($arrRecord['fatherFirstName']))
                    echo ''.$arrRecord['guardianPrefix'].' '.$arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
                 ?>
                        </div>
                    </div>
                    
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Class:</label>
                        <div class="col-md-8">
                              <?php echo ''.$arrRecord['className'].'-'.$arrRecord['classSectionName']; ?>
                        </div>
                    </div>
                     <div class="form-group overhidden mt-9">
                        <label class="col-md-12 padding-0" for="email"><?php if(check_module_action_access($actionLists, 'student/listing')){
            ?>
            
                    <a class="cancelButton btn btn-grey" href="<?php echo SITE_ROOT_URL;?>/student/listing"> Back</a>
                    
               
            <?php
            }else if(check_module_action_access($actionLists, 'parents/parent_child_listing')){
            ?>
           
            <a class="cancelButton btn btn-grey" href="<?php echo SITE_ROOT_URL;?>/parents/parent_child_listing"> Back</a>
            
            <?php
            }
            ?></label>
                    </div>
                </div>
        </div>

</form>
	</div>
<div>&nbsp;</div>
<?php
}
if(!empty($arrWeekLectureData)){
$timeTableHtml ='<table class="printTable" align="center" cellspacing="1" cellpadding="2" border="0">';
        
if(empty($printDiv)){
    $timeTableHtml .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDiv();" src="'.SITE_ROOT_URL.'/public/images/print.png" with="40" height="40" /></div>';
    $timeTableHtml .='</td></tr>';
}
//$timeTableHtml .='<tr  class="timeTableHeading"><td>'.$classSectionName.'('.$acedemicYearName.')';
//$timeTableHtml .='</td></tr>';

$timeTableHtml .='<tr class="printTableTr"><td>';
$timeTableHtml .='<div id="printDiv">';

$timeTableHtml .='<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">';
$timeTableHtml .=   '<thead><tr class="headrow">';
$timeTableHtml .=   '<td>Day/Time</td>';
foreach($arrTimeInterval as $lectureTime){
    $timeTableHtml .=   '<td>'.$lectureTime.'</td>';
}
$timeTableHtml .='</tr></thead>';


foreach($arrWeekDays as $weekId=>$weekDay){
    $timeTableHtml .=   '<tr>';
    $timeTableHtml .=   '<td>'.$weekDay.'</td>';
    foreach($arrTimeInterval as $lectureIntervalId=>$lectureTime){
        $timeTableText='';    
        if(isset($arrWeekLectureData[$lectureIntervalId][$weekId])){
            //$timeTableText .='Class : '.$arrWeekLectureData[$lectureIntervalId][$weekId]['classSectionName'];
            $timeTableText .=$arrWeekLectureData[$lectureIntervalId][$weekId]['subjectName'];
            $timeTableText .='<br/>By: '.$arrWeekLectureData[$lectureIntervalId][$weekId]['firstName'].(!empty($arrWeekLectureData[$lectureIntervalId][$weekId]['middleName'])?' '.$arrWeekLectureData[$lectureIntervalId][$weekId]['middleName']:'').(!empty($arrWeekLectureData[$lectureIntervalId][$weekId]['lastName'])?' '.$arrWeekLectureData[$lectureIntervalId][$weekId]['lastName']:''); 
        }else{
            $timeTableText='N/A';
        }
        $timeTableHtml .=   '<td>'.$timeTableText.'</td>';
    }
    $timeTableHtml .='</tr>';
}

$timeTableHtml .='</table>';
$timeTableHtml .='</td></tr></div></table>';
echo $timeTableHtml;


}

?>

</div>
</div>
</div>
<?php
if(empty($printDiv))
    $this->load->view('common/footer');
else
    $this->load->view('common/footerPrint');
?>

