<?php
$this->load->view('common/header');
include 'staff_menu.php';
$s = @$_REQUEST['filters'];

?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
	?>	

	<?php 
    $this->load->view('common/search');
    ?>
     <?php

      $controllerName=$this->uri->segment(1);
            $limit=($this->uri->segment(3))?$this->uri->segment(3):0;

    	 if(check_module_action_access($actionLists, 'staff/add')){
    	 	      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';

            	$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/staff/add','class'=>'addIcon','label'=>'Add Staff'))));
                      echo '</div>'; }

                      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/staff/csv_export/'.$limit.'?filters='.base64_encode(serialize($s)).'','class'=>'exportIcon','label'=>'CSV Export'))));
	         echo '</div>'; 
	          ?>
    <div class="tableList">
    	
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
	<tr class="headrow">
	<th>S.N.</th>
	<th>Name</th>
    <th>Email</th>
	<th>Course Details</th>
	<th>Schedule Today</th>

	<th>Active</th>
	<th width="200px">
		Action
            <?php
           

            $staffSalary=false;
            $staffSalaryLink='';
            if(check_module_action_access($actionLists, 'salary/staff')){
            	$staffSalary=true;
            	$staffSalaryLink='/salary/staff/';
            }
            ?>
      </th>      
	</tr>
	</thead>
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>

				<td><div class="row"><div class="col-md-3"><?php
						if(empty($row['profilePic']))
                            $row['profilePic']=SITE_ROOT_URL.'/public/images/user_default.jpg';
                        else
                            $row['profilePic']=SITE_ROOT_URL."/public/site_content/staff_images/200X200/".$row['profilePic']."?time=".strtotime($row['modified']);
                        echo !empty($row['profilePic'])?'<img style="width:50px !important;" class="profileImg" src="'.$row['profilePic'].'"  />':''; 

				?></div><div class="col-md-9">&nbsp;<?php echo $row['firstName'].' '.$row['middleName'].' '.$row['lastName']; ?>
					<?php echo '<br>Username : <span style="color:#333;">'. $row['username'].'</span>';
				echo '<br>Staff-Id : <span style="color:#333;">'.$row['id'].'</span>';
				echo '<br>Staff Type:<span style="color:#333;">'.$row['staffType'].'</span> <br>Joining Date:<span style="color:#333;">'.$row['joiningDate'].'</span>';
				 ?></td>
				<td><?php echo $row['email'];
					
				 ?></td>
				
				<td><?php $courseList = $this->CI->getTeacherCourse($row['id']);

				if(count($courseList)>0){
					foreach ($courseList as $course) {
						echo $course['classSectionName'].'-'.$course['subjectName'];
												echo '<br />';

					}
				}
				else {
					echo "No Course";
				}
 ?></td>
				<td><?php 
				$dayofweek = date('N');
				$todaySchedule = $this->CI->getClassSchedule($row['id'],$dayofweek);
				//print_r($todaySchedule);
				if(!empty($todaySchedule)){
					foreach ($todaySchedule as $classSchedule) {
						echo $classSchedule['classSectionName'].'-'.$classSchedule['subjectName'].' :'.trim($classSchedule['startTime']).'-'.trim($classSchedule['endTime']);
						echo '<br />';

					}
				}else {
					echo "No Class";
				}			?>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td>
								<?php
								$arrAllLinks=array();
                                if(check_module_action_access($actionLists, 'staff/edit')){
                                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/edit/'.$row['id'],'label'=>'Edit','class'=>'editIcon'); 
                                } 
                                if(check_module_action_access($actionLists, 'staff/view')){
                                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/view/'.$row['id'],'label'=>'View','class'=>'viewIcon'); 
                                } 
                                if(check_module_action_access($actionLists, 'attendance/staff_yearly_attendance')){
                                	//$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/attendance/staff_yearly_attendance/'.$row['id'],'label'=>'Attendance','class'=>'attendanceIcon'); 
                                }
                                if(check_module_action_access($actionLists, 'timetable/staff')){
                                	//$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/timetable/staff/'.$row['id'],'label'=>'Time Table','class'=>'timeTableIcon');  
                                }

                                if($staffSalary){
                                	//$arrAllLinks[]=array('link'=>''.$staffSalaryLink.$row['id'],'label'=>'Salary','class'=>'salaryIcon');  
                                }

                                if(count($arrAllLinks)){
			                        $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
			                    }
                                ?>
				</td>
                                
                                
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="8">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table>

</div></div>
<?php
$this->load->view('common/footer');
?>

