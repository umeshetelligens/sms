<?php
$this->load->view('common/header');
?>

<style type="text/css">

      
       /* td, th {
            margin:0;
            border:3px solid grey; 
            border-top-width:0px; 
            white-space:nowrap;
        }
        .tableList { 
            overflow-x:scroll;  
            margin-left:5em; 
            overflow-y:visible;
            padding-bottom:1px;
        }*/
        .headcol {
            position:absolute; 
            width:5em; 
            left:0;
            top:auto;
            border-right: 0px none black; 
            border-top-width:3px; /*only relevant for first row*/
            margin-top:-3px; /*compensate for top border*/
        }
        
</style>
<div id="content" class="card-box" ng-controller="AttendanceController" ng-init="initManageStudent(<?php echo $classId; ?>,<?php echo $sectionId; ?>,<?php echo $selectedYear; ?>,<?php echo $selectedMonth; ?>,<?php echo 0; ?>)">
	
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   	<?php
   	if(!empty($arrStudentAttendance)){
   		$arrDateIndex	=	array();
   		//print_r($arrYearMonthAllDates);
   		echo '<div class="tableList" style="overflow-x:auto;">';

   		if(!empty($canDownload))
   			echo '<div style="float:left;"><button onclick="tableToExcel(\'table2excel\', \'students_monthly_attendance_report\')" class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Download</button></div>';
       
 
    echo '<table id="table2excel" class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">';
		echo '<td>S.N.</td><td>Student</td>';
		$totalDays=count($arrYearMonthAllDates);
		$arrDayStats=array();
		for($i=0;$i<count($arrYearMonthAllDates);$i++){
			$arrDateIndex[strtotime($arrYearMonthAllDates[$i])]	=	$i;
			$arrDayStats[strtotime($arrYearMonthAllDates[$i])]	=	array('totalStudent'=>0,'totalPresent'=>0,'totalAbsent'=>0);

			echo '<td>'.date('d',strtotime($arrYearMonthAllDates[$i])).'</td>';
		}
		echo '<td>Total W</td>';
		echo '<td>Total P</td>';
		echo '<td>Total A</td>';
		echo '</tr></thead>';

		$arrAttendanceDetails	=	array();
		//echo '<pre>';print_r($arrStudentAttendance);echo '</pre>';
		foreach($arrStudentAttendance as $studentId=>$arrStudentAttendanceDetails){
			$arrHtml=array();
			$arrHtml[0]=$arrStudentAttendanceDetails[0];
				
			for($i=0; $i<count($arrStudentAttendanceDetails); $i++){
				if(isset($arrStudentAttendanceDetails[$i]['attendanceDate'])){
					$attendanceDateTime=strtotime($arrStudentAttendanceDetails[$i]['attendanceDate']);
					$dateIdIndex 	=	$arrDateIndex[$attendanceDateTime];

					$arrHtml[$dateIdIndex+1]=$arrStudentAttendanceDetails[$i];
				}
				

				
			}
			$arrAttendanceDetails[]=$arrHtml;
			
		}
		

		$counter=0;//echo '<pre>';//print_r($arrAttendanceDetails);die;
		for($j=0; $j<count($arrAttendanceDetails); $j++){
			$counter++;
			if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}
			echo '<tr class="'.$rowClass.'">';
			echo '<td>'.$counter.'</td>';
			$arrAttendance=$arrAttendanceDetails[$j];
			echo '<td>'.$arrAttendance[0]['studentName'].'<br/>S.R. Id : '.$arrAttendance[0]['srId'];
            if(!empty($arrAttendance[0]['fatherName']))
				echo '<br/>'.$arrAttendance[0]['guardianPrefix'].' '.$arrAttendance[0]['fatherName'];
				echo '<br/> student ID:'.$arrAttendance[0]['srId'];;
				echo '<br/> SR ID:'.$arrAttendance[0]['srId'];;
			echo '</td>';
//echo '<pre>';print_r($arrAttendance);echo '</pre>';
			$studentColumnGenerated=false;
			$totalPresent=0;$totalAbsent=0;
			$totalWorkingDays=$totalDays;
			$studentId=$arrAttendance[0]['studentId'];
			for($i=0;$i<count($arrYearMonthAllDates);$i++){

				$loopDateTime=strtotime($arrYearMonthAllDates[$i]);
				
				$arrPrintData=array();
				$tdclass='';
				$countPresent=0;$countAbsent=0;$isWorkingDay=1;
				$status='-1';//ignore
				if(isset($arrAttendance[$i+1])){
					if(empty($arrAttendance[$i+1]['status'])){
						$arrPrintData[]= 'A';
						$tdclass=' class="absent" ';
						$countAbsent=1;$status='0';
					}else if($arrAttendance[$i+1]['status']==1){
						$arrPrintData[]= 'P';
						$tdclass=' class="present" ';
						$countPresent=1;$status='1';
					}
				}

				if(empty($arrPrintData)) 
				{
					if(in_array($loopDateTime,$arrHolidayDateStrTime)){
						$arrPrintData[]= 'H';
						$tdclass=' class="holiday" ';
						$countAbsent=0;$isWorkingDay=0;
					}

					if(count($arrWeeklyOffDays) && in_array(date('N',strtotime($arrYearMonthAllDates[$i])),$arrWeeklyOffDays)){
						$arrPrintData[]= 'W.O.';
						$tdclass=' class="weekoff" ';
						$countAbsent=0;$isWorkingDay=0;
					}

					if(!empty($arrExamDateStrTime) && in_array($loopDateTime,$arrExamDateStrTime)){
						$arrPrintData[]= 'Exam';				
					}
				}
	            if($countAbsent){
	            	$totalAbsent++;
	            	$arrDayStats[$loopDateTime]['totalAbsent']=$arrDayStats[$loopDateTime]['totalAbsent']+1;
	            	$arrDayStats[$loopDateTime]['totalStudent']=$arrDayStats[$loopDateTime]['totalStudent']+1;
	            }
	            if($countPresent){
	            	$totalPresent++;
	            	$arrDayStats[$loopDateTime]['totalPresent']=$arrDayStats[$loopDateTime]['totalPresent']+1;
	            	$arrDayStats[$loopDateTime]['totalStudent']=$arrDayStats[$loopDateTime]['totalStudent']+1;
	            }

	            if(!$isWorkingDay)
	            	$totalWorkingDays--;

	            if(!empty($canUpdate))
	            	echo '<td'.$tdclass.' data-status="'.$status.'" ng-click="updateStudentMonthlyDateAttendance($event, '.$loopDateTime.','.$studentId.')">';
	            else
	            	echo '<td'.$tdclass.'>';

	            echo implode('<br/>', $arrPrintData);
				echo '</td>';
			}

			echo '<td>'.''.$totalWorkingDays.'</td>';
			echo '<td class="totalPresent">'.''.$totalPresent.'</td>';
			echo '<td class="totalAbsent">'.''.$totalAbsent.'</td>';

			
			echo '</tr>';

			


		}

		if(empty($canUpdate)){
				if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}

				$totalStudent='<tr class="'.$rowClass.'">';
				$totalStudent .='<td></td>';
				$totalStudent .='<td>Total Student</td>';

				$counter++;
				if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}
				$totalPresent='<tr class="'.$rowClass.'">';
				$totalPresent .='<td></td>';
				$totalPresent .='<td>Total Present</td>';

				$counter++;
				if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}
				$totalAbsent='<tr class="'.$rowClass.'">';
				$totalAbsent .='<td></td>';
				$totalAbsent .='<td>Total Absent</td>';

				for($i=0;$i<count($arrYearMonthAllDates);$i++){
					$loopDateTime=strtotime($arrYearMonthAllDates[$i]);

					if(empty($arrDayStats[$loopDateTime]['totalStudent'])){
						$arrDayStats[$loopDateTime]['totalStudent']='N/A';
						$arrDayStats[$loopDateTime]['totalPresent']='N/A';
						$arrDayStats[$loopDateTime]['totalAbsent']='N/A';
					}						

					$totalStudent .='<td>'.$arrDayStats[$loopDateTime]['totalStudent'].'</td>';
					$totalPresent .='<td>'.$arrDayStats[$loopDateTime]['totalPresent'].'</td>';
					$totalAbsent .='<td>'.$arrDayStats[$loopDateTime]['totalAbsent'].'</td>';
				}


				$totalStudent .='<td></td><td></td><td></td>';
				$totalPresent .='<td></td><td></td><td></td>';
				$totalAbsent .='<td></td><td></td><td></td>';
				
				$totalStudent .='</tr>';	
				$totalPresent .='</tr>';
				$totalAbsent .='</tr>';
				echo $totalStudent;echo $totalPresent;echo $totalAbsent;

			}
		echo '</table></div>';


   	}
   	?>
   	

</div>

<?php
$this->load->view('common/footer');
?>


