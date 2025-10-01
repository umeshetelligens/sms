<?php
$this->load->view('common/header');


?>

<div id="content" class="card-box" ng-controller="AttendanceController">
	 <?php
            $this->load->view('common/form_heading_msg');
        ?>
	<?php
    $this->load->view('common/search');
    ?>
   	<?php
   	if(!empty($arrStudentAttendance)){
   		$arrDateIndex	=	array();
   		//print_r($arrYearMonthAllDates);
   		

   		echo '<div class="tableList">';
   		echo '<div style="float:left"><button onclick="tableToExcel(\'table2excel\', \'class_exam_report\')" class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Download</button></div>';

   echo '<table id="table2excel" class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">';
		echo '<td>S.N.</td><td>Student</td><td>Working Days</td><td>Present</td><td>Absent</td>';		
		echo '</tr></thead>';

		$arrAttendanceDetails	=	array();
		//echo '<pre>';print_r($arrStudentAttendance);echo '</pre>';
		$i=0;
		foreach($arrStudentAttendance as $row){
			$i++;
			echo '<tr>';
			echo '<td>'.$i.'</td>';

			echo '<td>';
			echo $row['studentName'];
				 
            if(!empty($row['fatherName']))
				echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherName'];
				 
            echo '<br/>S.R. Id: '.$row['srId'];

			echo '</td>';

			echo '<td>'.$arrAttendanceTotalWorkingDay['totalWorkingDays'].'</td>';
			echo '<td>'.$row['totalPresent'].'</td>';
			echo '<td>'.$row['totalAbsent'].'</td>';
			
			echo '</tr>';
			
		}
			
			
		echo '</table></div>';


   	}
   	?>
   	

</div>
<?php
$this->load->view('common/footer');
?>

