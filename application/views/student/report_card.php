<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');

?>

<div id="content" class="card-box">

	 
	 <?php
            $this->load->view('common/form_heading_msg');
        ?>
	<?php
	
	if(is_array($data_records) && count($data_records)>0)
	{
			?>
				<table align="center" cellspacing="1" cellpadding="2" border="0">
					<tr class="row2">
						<td colsspan="4"><a href="<?php echo SITE_ROOT_URL;?>/student/exam_class_listing/<?php echo $studentId; ?>"> Back</a></td>
					</tr>
					<tr class="row1">
					<td><b>Name</b></td>
					<td><?php echo $arrRecord['firstName']; ?></td>
				    <td><b>Class</b></td>
				    <td><?php echo $data_records[0]['className'].'-'.$data_records[0]['classSectionName']; ?></td>
				    </tr>
				    <tr class="row2">
				    <td><b>Registration No</b></td>
				    <td><?php echo $arrRecord['registrationNo']; ?></td>
				    <td><b>Academic Year</b></td>
				    <td><?php echo $data_records[0]['acedemicYearName']; ?></td>
					
					</tr>

					
				</table>
				<div>&nbsp;</div>
				    <table align="center" cellspacing="1" cellpadding="2" border="0">
					<tr class="headrow">
					<td>S.N.</td>
					<td>Exam</td>
				    <td>Subject</td>
				    <td>Interval</td>
				    <td>Marks</td>
				    <td>Passing Marks</td>
				    <td>Present</td>
				    <td>Obtained Marks</td>

					</tr>
			<?php
			$counter=0;
			foreach($data_records as $row)
			{
				$counter++;
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
                <td><?php echo $row['examName']; ?></td>
                <td><?php echo $row['subjectName']; ?></td>
                <td><?php echo $row['examIntervalName']; ?></td>
                <td><?php echo $row['examMarks']; ?></td>
                <td><?php echo $row['passingMarks']; ?></td>
                <td><?php echo empty($row['present'])?'A':'P'; ?></td>
                <td><?php echo empty($row['present'])?'N/A':$row['obtainedMarks']; ?></td>
                               
               
                                
                                
				</tr>
                                
                                
				<?php
			}
	}
	?>
       
    </table>
</div>
<?php
$this->load->view('common/footer');
?>

