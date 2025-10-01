<?php

if(empty($printDiv))
    $this->load->view('common/header');
else
    $this->load->view('common/headerPrint');

?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <?php
    if(empty($printDiv)){
    ?>
     <?php
        $this->load->view('common/form_heading_msg');
        ?>
    <div>
        <form method="get"  accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search form-horizontal"  id="printForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="col-md-12">
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <input type="hidden" name="printInput" id="printInput" value="0" />
                    <select class="form-control "  name="academicYearId">
                        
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

                </div></div>
           
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                  <select class="form-control " name="classSectionId">
                        
                        <?php

                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                $sel='';
                                if($classSectionId==$classSection[$i]['id']){
                                    $sel=" selected='selected'";
                                }
                                 echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                               
                        }
                        ?>
                    </select>
                 
                </div></div>
            <div class="form-group">
			<div class="col-md-12 padding-0 mt-9">
			<label>
			<input type="submit" onclick="return resetPrintState();" name="SubmitButton" class="btn btn-success" value="Search"></label>
			
			</div>
			</div>
            </div>
        </div>
</form>
    </div>
<div>&nbsp;
<?php

}
if(!empty($arrWeekLectureData)){
$timeTableHtml ='<table class="printTable" align="center" cellspacing="1" cellpadding="2" border="0">';
        
if(empty($printDiv)){
    $timeTableHtml .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDiv();" src="'.SITE_ROOT_URL.'/public/images/print.png" 	 /></div>';
    $timeTableHtml .='</td></tr>';
}
//$timeTableHtml .='<tr  class="timeTableHeading"><td>'.$classSectionName.'('.$acedemicYearName.')';
//$timeTableHtml .='</td></tr>';

$timeTableHtml .='<tr class="printTableTr"><td>';
$timeTableHtml .='<div id="printDiv" class="tableList">';


$timeTableHtml .=' <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>';
$timeTableHtml .=   '<tr class="headrow">';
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

$timeTableHtml .='</table></div>';
$timeTableHtml .='</td></tr></table>';
echo $timeTableHtml;


}

else
	{
        ?>
		 <table class="table jambo_table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
            <tr>
            <td colspan="7" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
			</table>
            <?php
        }

?>


</div></div>
<?php
if(empty($printDiv))
    $this->load->view('common/footer');
else
    $this->load->view('common/footerPrint');
?>

