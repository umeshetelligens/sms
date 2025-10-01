<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
     <div class="tableList table-responsive">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
	<td>Academic Year</td>
    <td>Class</td>
    <td>Subject</td>
    <td>Staff</td>
    <td>Topic</td>
    <td>Submision Date</td>
	<td>Active</td>
	<td style="padding:20px;">Action
            <?php
             $controllerActionName=$this->uri->segment(2);
	        $controllerName=$this->uri->segment(1);
	        $arrControllerActionName=explode('_',$controllerActionName);
	        $moduleName=$arrControllerActionName[0];
	        if(count($arrControllerActionName)>2){
	            $liVar=array_pop($arrControllerActionName);
	            $moduleName=implode('_', $arrControllerActionName);
	        }
	        $addActionName=$controllerName.'/add_'.$moduleName;
	        $editActionName=$controllerName.'/edit_'.$moduleName;
	        $viewActionName=$controllerName.'/view_'.$moduleName;
	        $assignActionName=$controllerName.'/assign_'.$moduleName;
	        $studentListActionName=$controllerName.'/assignment_student_list';

	        if(check_module_action_access($actionLists, $addActionName)){
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
	        }  
            ?></td>
            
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
				<td><?php echo $row['name']; 

				?></td>
				<td><?php echo $row['acedemicYearName']; ?></td>
				<td><?php echo $row['classSectionName']; ?></td>
                <td><?php echo $row['subjectName']; ?></td>
                <td><?php echo $row['staffFirstName'].'('.$row['email'].')'; ?></td>
                <td><?php echo $row['topic']; ?></td>
                
                <td><?php echo mdate($date_string,strtotime($row['submissionStartDate'])); 
                echo ' To ';
                echo mdate($date_string,strtotime($row['submissionEndDate'])); 

                ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td class="action-td">
				<?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 

                if(check_module_action_access($actionLists, $viewActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionName.'/'.$row['id'],'label'=>'View','class'=>'viewIcon');
                }

                if(check_module_action_access($actionLists, $assignActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$assignActionName.'/'.$row['id'],'label'=>'Assign','class'=>'assignIcon');
                }

                if(check_module_action_access($actionLists, $studentListActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$studentListActionName.'/'.$row['id'],'label'=>'Student','class'=>'studentIcon');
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
			<td colspan="12">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	else {
        ?>
            <tr>
            <td colspan="12" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

