<?php
$this->load->view('common/header');
?>
<style type="text/css">.margin-bottom-10{
  margin-bottom: 10px !important;
}</style>
<div id="content" class="box box-primary">
	
	
	<div class="panel-body overhidden">
	<?php
            $this->load->view('common/form_heading_msg');
        ?>
		<span class="pull-right btn-right-top">
			 <?php
            $controllerActionName=$this->uri->segment(2);
            $arrControllerActionName=explode('_',$controllerActionName);
            $moduleName=$arrControllerActionName[0];
            if(check_module_action_access($actionLists, 'conf/add_'.$moduleName)){
            	$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/conf/add_'.$moduleName,'class'=>'addIcon','label'=>'Add Role'))));
            } 
            ?>
		</span>
	<?php
    $this->load->view('common/search');
   
   ?>
    <div class="tableList">
    	
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow table-active">
	<th>S.NO.</th>
	<th>Role Name</th>
	<th>Discount</th>
	<th>Active</th>
	<th> Action</th>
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
				<td><?php echo $row['name']; ?></td>
				<td><?php echo !empty($row['discountName'])?$row['discountName']:'N/A'; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                
                                <td>
				<?php
                              
					$arrAllLinks=array();
	                if(check_module_action_access($actionLists, 'conf/edit_'.$moduleName)){
	                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/conf/edit_'.$moduleName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
	                } 
	                if(check_module_action_access($actionLists, 'conf/view_'.$moduleName)){
	                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/conf/view_'.$moduleName.'/'.$row['id'],'label'=>'View','class'=>'viewIcon'); 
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
       
    </table>
</div>
</div>

</div>
<?php
$this->load->view('common/footer');
?>

