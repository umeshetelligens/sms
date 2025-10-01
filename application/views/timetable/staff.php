<?php
if(empty($printDiv))
    $this->load->view('common/header');
else
    $this->load->view('common/headerPrint');

    $this->load->view('staff/staff_menu');
    $this->load->view('staff/staff_sub_menu');

?>

<div id="content" class="card-box">
    <?php
    if(empty($printDiv)){
    ?>
   <?php
            $this->load->view('common/form_heading_msg');
        ?>
    <div>
        <div class="col-md-12">
        <form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search form-horizontal"  id="printForm">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="form-group">
            <label class="col-md-2 padding-0" for="email">Name:</label>
            <div class="col-md-8">
               <?php echo ''.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0" for="email">Email ID:</label>
            <div class="col-md-8">
               <?php if(!empty($arrRecord['email']))
                    echo ''.$arrRecord['email'];
                 ?>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Academic Year:</label>
            <div class="col-sm-8">
               <input type="hidden" name="printInput" id="printInput" value="0" />
                    <select class="form-control form-control-auto" name="academicYearId">
                        
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel='';
                                if($academicYearId==$acedemicYears[$i]['id']){
                                    $sel=" selected='selected'";
                                }
                                echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-12 padding-0 mt-9" for="email">
                <?php
                    if(check_module_action_access($actionLists, 'staff/listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/staff/listing" class="cancelButton btn btn-grey"> Back</a>
                    <?php
                    }
                    ?><input type="submit" onclick="return resetPrintState();"  name="submitButton" class="btn btn-success" value="Search">
            </lable>
            
        </div>
       
</form>
</div>
    </div>
<div>&nbsp;</div>
<?php
}
if(!empty($arrWeekLectureData)){
$timeTableHtml ='<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">';
        
if(empty($printDiv)){
    $timeTableHtml .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDiv();" src="'.SITE_ROOT_URL.'"<?php echo SITE_ROOT_URL?>/public/images/print.png"" width="20" height="20"/></div>';
    $timeTableHtml .='</td></tr>';
}
//$timeTableHtml .='<tr  class="timeTableHeading"><td>('.$acedemicYearName.')';
//$timeTableHtml .='</td></tr>';

$timeTableHtml .='<tr class="printTableTr"><td>';
$timeTableHtml .='<div id="printDiv" class="tableList">';

$timeTableHtml .='
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>';
$timeTableHtml .=   '<tr class="headrow">';
$timeTableHtml .=   '<th>Day/Time Slot</th>';
foreach($arrTimeInterval as $lectureTime){
    $timeTableHtml .=   '<th>'.$lectureTime.'</th>';
}
$timeTableHtml .='</tr></thead>';


foreach($arrWeekDays as $weekId=>$weekDay){
    $timeTableHtml .=   '<tr>';
    $timeTableHtml .=   '<td>'.$weekDay.'</td>';
    foreach($arrTimeInterval as $lectureIntervalId=>$lectureTime){
        $timeTableText='';    
        if(isset($arrWeekLectureData[$lectureIntervalId][$weekId])){
            $timeTableText .='Class : '.$arrWeekLectureData[$lectureIntervalId][$weekId]['classSectionName'];
            $timeTableText .='<br/>Subject : '.$arrWeekLectureData[$lectureIntervalId][$weekId]['subjectName']; 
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
if(empty($arrWeekLectureData) && !empty($_GET['academicYearId'])){
    echo "No record found";
}

?>


</div>
<?php
if(empty($printDiv))
    $this->load->view('common/footer');
else
    $this->load->view('common/footerPrint');
?>


