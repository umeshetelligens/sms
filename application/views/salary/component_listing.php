<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	<?php
    $this->load->view('common/form_heading_msg');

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

    
    ?>
   
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Component</td>
    <td>Flow</td>
    <td>Deduction</td>
    <td>Active</td>   
	<?php
	if(check_module_action_access($actionLists, $addActionName)){
		echo '<td>';
        $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
        echo '</td>';
    }  
	?>    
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
				<td><?php echo $row['name']; ?></td>	
				
				<td><?php echo $row['flow']; ?></td>
				<td><?php echo !empty($row['isDeductable'])?'Yes':'No'; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>

				
					<?php

					$arrAllLinks=array();
	                if(check_module_action_access($actionLists, $editActionName)){
	                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
	                } 
	             
	                if(count($arrAllLinks)){
	                	echo '<td>';
	                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
	                    echo '</td>';
	                }
                    ?>
						
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="4">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	?>
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

