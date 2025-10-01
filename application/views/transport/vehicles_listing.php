<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    
	
    ?>
   	<?php
		$colspancount=10;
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
       		$colspancount++;
       		echo '<div class="row" style="padding-right: 20px; padding-bottom: 10px">';
            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
            echo '</div>';
        }  
	?>    
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
    <td>Registration No.</td>  
    <td>Purchase Date</td>
    <td>Capacity</td>
    <td>Vehicle Type</td>
    <td>Vehicle Make</td>
    <td>Vehicle Model</td>
    <td>Market Value</td>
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
				<td><?php echo $row['name']; ?></td>	
				<td><?php echo $row['registrationNo']; ?></td>
				<td><?php echo $row['purchaseDate']; ?></td>
				<td><?php echo $row['capacity']; ?></td>
				<td><?php echo $row['vehicleType']; ?></td>
				<td><?php echo $row['vehicleMake']; ?></td>
				<td><?php echo $row['vehicleModel']; ?></td>
				<td><?php echo $row['marketValue']; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>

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
			<td colspan="<?php echo $colspancount; ?>">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
		?>
			<tr>
			<td colspan="<?php echo $colspancount; ?>" align="center"  style="color:red;">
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

