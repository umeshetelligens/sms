<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

 if($userType ==1 && $visible==0)
 {
	$this->load->view('student/student_sub_menu');
 }

?>

<div id="content" class="card-box">
	 <?php
            $this->load->view('common/form_heading_msg');
        ?>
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
                        <label class="col-md-12 padding-0" for="email">
                            <?php
                            if(check_module_action_access($actionLists, 'student/listing')){
                            ?><a class="backButton btn btn-grey" href="<?php echo SITE_ROOT_URL;?>/student/listing"> Back</a>
                            <?php } else if(check_module_action_access($actionLists, 'parents/parent_child_listing')){
                                ?>
                                <a class="backButton btn btn-btn-grey" href="<?php echo SITE_ROOT_URL;?>/parents/parent_child_listing">  Back</a>
                                <?php
                                }
                                ?>
                        </label>
                    </div>
                </div>
        </div>
	
<div>&nbsp;</div>
    <table class="table jambo_table table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead><tr class="headrow">
	<td>S.N.</td>
	<td>Academic Year</td>
    <td>Class</td>
    <td>Action</td>

	</tr></thead>
	
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=0;
			foreach($data_records as $row)
			{
				$counter++;
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
                <td><?php echo $row['acedemicYearName']; ?></td>
                <td><?php echo $row['className'].'-'.$row['classSectionName']; ?></td>
                               
                <td>
                         		<?php
                                if(check_module_action_access($actionLists, 'student/exam_class_marks_listing')){
                                ?>
									<a href="<?php echo SITE_ROOT_URL;?>/student/exam_class_marks_listing/<?php echo $studentId.'/'.$row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="editIcon">Class Marks</a>
                                <?php } 
                                if(check_module_action_access($actionLists, 'student/report_card')){
                                ?>
                                &nbsp;&nbsp;<a href="<?php echo SITE_ROOT_URL;?>/student/report_card/<?php echo $studentId.'/'.$row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="viewIcon">Report Card</a>
                                <?php } ?>

                                <?php
                           /*     if(check_module_action_access($actionLists, 'student/my_exam_class_marks_listing')){
                                ?>
									<a href="<?php echo SITE_ROOT_URL;?>/student/my_exam_class_marks_listing/<?php echo $row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="editIcon">Class Marks</a>
                                <?php } 
                                if(check_module_action_access($actionLists, 'student/my_report_card')){
                                ?>
                                &nbsp;&nbsp;<a href="<?php echo SITE_ROOT_URL;?>/student/my_report_card/<?php echo $row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="viewIcon">Report Card</a>*/
                                 
								//} 
								?>


                                <?php
                                if(check_module_action_access($actionLists, 'student/parent_child_class_marks')){
                                ?>
									<a href="<?php echo SITE_ROOT_URL;?>/student/parent_child_class_marks/<?php echo $studentId.'/'. $row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="editIcon">Class Marks</a>
                                <?php } 
                                if(check_module_action_access($actionLists, 'student/parent_child_report_card')){
                                ?>
                                &nbsp;&nbsp;<a href="<?php echo SITE_ROOT_URL;?>/student/parent_child_report_card/<?php  echo $studentId.'/'.$row['academicYearId'].'/'.$row['classId'].'/'.$row['sectionId']; ?>" class="viewIcon">Report Card</a>
                                <?php } ?>
                                    
				</td>
                                
                                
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

