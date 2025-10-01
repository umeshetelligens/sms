<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
   
   ?>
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

	        if(check_module_action_access($actionLists, $addActionName)){
	        	echo '<div class="row" style="padding-right: 20px; padding-bottom: 10px">';
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Apply'))));
	            echo '</div>';
	        } 
            ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<?php if(empty($my_leave)){echo '<td>Staff</td>';} ?>
	
	<td>Leave Type</td>
	<td>Leave Period</td>
	<td>Leave Reason</td>
	<td>Leave Duration</td>
	<td>Satus</td>
	<td>Comment</td>
	<td>Action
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
				<?php if(empty($my_leave)){echo '<td>'.$row['firstName'].'('.$row['email'].')'.'</td>';} ?>
				<td><?php echo $row['leaveType']; ?></td>
				<td><?php echo $row['leavePeriod']; ?></td>
				<td><?php echo $row['leaveReason']; ?></td>
				<td><?php echo mdate($date_string,strtotime($row['startDate'])) . ' <br/><b>To</b><br/> ' . mdate($date_string,strtotime($row['endDate'])); ?></td>
                    
				
				<td align="center"><?php 
						if($row['status']=='0')
							echo 'Pending';
						else if($row['status']=='1')
							echo 'Approved';
						else if($row['status']=='2')
							echo 'Rejected';

				?></td>
				<td align="center"><?php echo !empty($row['comment'])?nl2br($row['comment']):'N/A'; ?></td>
				
                                <td>
				<?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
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
			<td colspan="6">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	?>
       
    </table></div>

</div>
<?php
$this->load->view('common/footer');
?>

