<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   
     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Academic Year</td>
    <td>Class</td>
    <td>Subject</td>
    <td>Week Day</td>
    <td>Time</td>
	<td>Staff</td>
	<td>Topic</td>
	<td>Remark
			<?php

			$controllerActionName=$this->uri->segment(2);
	        $controllerName=$this->uri->segment(1);
	        $arrControllerActionName=explode('_',$controllerActionName);
	        $moduleName=$arrControllerActionName[0];
	        if(count($arrControllerActionName)>2){
	            $liVar=array_pop($arrControllerActionName);
	            $moduleName=implode('_', $arrControllerActionName);
	        }
	        $addActionName=$controllerName.'/manage_'.$moduleName;
	        $editActionName=$controllerName.'/edit_'.$moduleName;

	        if(check_module_action_access($actionLists, $addActionName)){
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
	        } 

            ?>
	</td>      
	</tr></thead>
	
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
				<td><?php echo $row['academicYearName']; ?></td>
				<td><?php echo $row['classSectionName']; ?></td>
				<td><?php echo $row['subjectName']; ?></td>
				<td><?php echo $arrWeekDays[$row['weekDay']]; ?></td>
				<td><?php echo date('H:i',strtotime($row['startTime'])).' - '.date('H:i',strtotime($row['endTime'])); ?></td>
				<td><?php echo 'Attained By : '.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);	

						echo '<br/>Assigned To : '.$row['assignedStaffFirstName'].(empty($row['assignedStaffMiddleName'])?'':' '.$row['assignedStaffMiddleName']).(empty($row['assignedStaffLastName'])?'':' '.$row['assignedStaffLastName']);				
				 ?></td>
				 <td><?php echo $row['lectureTopic']; ?></td>
				 <td><?php echo $row['lectureRemark']; ?></td>
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="6">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
            ?>    <table class="table jambo_table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
        </table>
            <?php
        }
	?>
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

