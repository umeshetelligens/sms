<?php
$this->load->view('common/header');


?>

<div id="content">
    <?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
<div>&nbsp;</div>
<?php
	$timeTableHtml = '';
 $timeTableHtml='<div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>';
    $timeTableHtml .=   '<tr class="headrow">';
    $timeTableHtml .=   '<td>S.N.</td>';
    $timeTableHtml .=   '<td>Date</td>';
    foreach($arrTimeInterval as $lectureTime){
        $timeTableHtml .=   '<td>'.$lectureTime.'</td>';
    }
    $timeTableHtml .='</tr></thead>';
if(!empty($arrWeekLectureData)){

    $counter=empty($current_page)?0:$current_page;
   


    foreach($arrWeekLectureData as $lectureDate=>$arrLectureData){
        $counter++;
        if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}
        $timeTableHtml .=   '<tr class="'.$rowClass.'">';
        $timeTableHtml .=   '<td>'.$counter.'</td>';
        $timeTableHtml .=   '<td>'.mdate($date_string,strtotime($lectureDate)).'</td>';
        foreach($arrTimeInterval as $lectureIntervalId=>$lectureTime){
            $timeTableText='';    
            if(isset($arrWeekLectureData[$lectureDate][$lectureIntervalId])){
                $arrLectureDetails=$arrWeekLectureData[$lectureDate][$lectureIntervalId];
                $timeTableText .='<b>Class</b> : '.$arrLectureDetails['classSectionName'];
                $timeTableText .='<br/><b>Subject</b> : '.$arrLectureDetails['subjectName']; 
                $timeTableText .='<br/><b>Staff</b> : '.$arrLectureDetails['firstName'].(!empty($arrLectureDetails['middleName'])?' '.$arrLectureDetails['middleName']:'').(!empty($arrLectureDetails['lastName'])?' '.$arrLectureDetails['lastName']:''); 
                $timeTableText .='<br/><b>Topic</b> : '.$arrLectureDetails['lectureTopic'];
                $timeTableText .='<br/><b>Remark</b> : '.$arrLectureDetails['lectureRemark'];
            }else{
                $timeTableText='N/A';
            }
            $timeTableHtml .=   '<td>'.$timeTableText.'</td>';
        }
        $timeTableHtml .='</tr>';
    }

    if(!empty($total_records) && $total_records>PER_PAGE_RECORD)
    {
        $timeTableHtml .='<tr><td colspan="'.(count($arrTimeInterval)+2).'">'.$pagelinks;
        $timeTableHtml .='</td></tr>';
       
    }

   $timeTableHtml .='</table></div>';
   //echo $timeTableHtml;


}else { 
    $timeTableHtml .= '<tr>
            <td colspan="14" align="center"  style="color:red;">
            No records found
            </td>
            </tr>';
          
        }
  $timeTableHtml .='</table></div>';
    echo $timeTableHtml;
?>


</div>
<?php
$this->load->view('common/footer');
?>

