<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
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
	        	      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';

	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
	                    echo '</div>'; 
 }  
            ?>
     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Interval Name</td>
	<td>Use In Class Mark Sheet</td>
	<td>Use In Report Card</td>
	<td>Flow</td>
	<td>Active</td>
	<td>Action</td>
           
            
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
				<td><?php echo $row['examIntervalName']; ?></td>
				<td><?php if(!empty($row['useInClassMarkSheet'])){echo 'Yes';}else{echo 'No';} ?></td>
				<td><?php if(!empty($row['useInReportCard'])){echo 'Yes';}else{echo 'No';} ?></td>
				<td><?php echo $row['flow']; ?></td>
				
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td>
				<?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 

                if(check_module_action_access($actionLists, $viewActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionName.'/'.$row['id'],'label'=>'View','class'=>'viewIcon');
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
			<td colspan="7">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	else {
        ?>
            <tr>
            <td colspan="7" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       </table>
    </div></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

