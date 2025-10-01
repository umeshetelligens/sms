<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box" ng-controller="AttendanceController" ng-init="initManageStudent(<?php echo $selectedYear; ?>,<?php echo $selectedMonth; ?>)">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   	<?php
   	
   		$arrDateIndex	=	array();
   		//print_r($arrYearMonthAllDates);
   		echo '<div class="tableList" style="overflow-x:auto;">';

   		if(!empty($canDownload))
   			//echo '<div style="float:left"><button onclick="tableToExcel(\'table2excel\', \'staffs_monthly_attendance_report\')" class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Download</button></div>';
       


    echo '<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">';
		echo '<td>S.N.</td><td>Staff</td>';
		$totalDays=count($arrYearMonthAllDates);
		for($i=0;$i<count($arrYearMonthAllDates);$i++){
			$arrDateIndex[strtotime($arrYearMonthAllDates[$i])]	=	$i;

			echo '<td>'.date('d',strtotime($arrYearMonthAllDates[$i])).'</td>';
		}
		echo '<td>Total W</td>';
		echo '<td>Total P</td>';
		echo '<td>Total A</td>';

		echo '</tr></thead>';
     if(!empty($arrStaffAttendanceLeave) && !empty($arrStaffDetails)){
		$arrStaffAttendanceDetails	=	array();
		foreach($arrStaffAttendanceLeave as $staffId=>$arrStaffAttendanceAndLeave){
			$arrStaffHtml=array();

			$arrStaffHtml[0]=$staffId;
			if(!empty($arrStaffAttendanceAndLeave['attendance'])){
				foreach($arrStaffAttendanceAndLeave['attendance'] as $attendanceDateTime=>$arrAttenDanceDetails){
					$dateIdIndex 	=	$arrDateIndex[$attendanceDateTime];
					$arrStaffHtml[$dateIdIndex+1]=$arrAttenDanceDetails;
				}
			}
			
			$arrStaffAttendanceDetails[]=$arrStaffHtml;
		}

		$counter=0;
		//echo '<pre>';print_r($arrStaffDetails);print_r($arrStaffAttendanceDetails);die;
		for($j=0;$j<count($arrStaffAttendanceDetails);$j++){
			$counter++;
			if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}

			$arrAttendance 	=	$arrStaffAttendanceDetails[$j];
			$arrStaff=$arrStaffDetails[$arrAttendance[0]];
			if(!empty($arrStaff)){
			echo '<tr class="'.$rowClass.'">';
			echo '<td>'.$counter.'</td>';

			
			echo '<td>'.$arrStaff['firstName'].'-('.$arrStaff['email'].')
			<br/><i>'.$arrStaff['staffType'].'</i>
			<br/><i>Employee Code:'.$arrStaff['e_code'].'</i>
			</td>';

			$totalPresent=0;$totalAbsent=0;
			$totalWorkingDays=$totalDays;
			$staffId=$arrStaff['id'];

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
					}else{
						//$isWorkingDay=0;
					}
						
				}
				if(empty($arrPrintData))
				{
				if(in_array($loopDateTime,$arrStaffAttendanceLeave[$arrAttendance[0]]['leave'])){
					$arrPrintData[]= 'L';
					$tdclass=' class="leave" ';
					$countAbsent=0;$countPresent=0;
				}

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
				}

	            if($countAbsent)
	            	$totalAbsent++;

	            if($countPresent)
	            	$totalPresent++;

	            if(!$isWorkingDay)
	            	$totalWorkingDays--;

	            if(!empty($canUpdate))
	            	echo '<td'.$tdclass.' data-status="'.$status.'" ng-click="updateStaffMonthlyDateAttendance($event, '.$loopDateTime.','.$staffId.')">';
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

		}
		echo '</table></div>';


   	}
   	if(empty($arrStaffDetails)){
   		echo '<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">';
		echo '<td colspan="35" align="center"  style="color:red;">No Record Found</td></tr>';
		echo '</table></div>';	
   	}
   	?>
   	

</div>
<?php
$this->load->view('common/footer');
?>

