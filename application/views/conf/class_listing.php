<?php
$this->load->view('common/header');
?>
<style type="text/css">.margin-bottom-10{
  margin-bottom: 10px !important;
}</style>

<div id="content" class="box box-primary">
	<div class="panel-body">
	<?php
	$this->load->view('common/form_heading_msg');   
    $this->load->view('common/search');
   
   ?>
    <div class="tableList"> <?php
            $controllerActionName=$this->uri->segment(2);
            $arrControllerActionName=explode('_',$controllerActionName);
            $moduleName=$arrControllerActionName[0];
            if(check_module_action_access($actionLists, 'conf/add_'.$moduleName)){
            	$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/conf/add_'.$moduleName,'class'=>'addIcon','label'=>'Add Class'))));
            } 
            ?>

    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<th><STRONG><b>S.NO.</b></STRONG></th>
	<th><STRONG><b>Class Name</b></STRONG></th>
	<th><STRONG><b>Order</b></STRONG></th>
	<th><STRONG><b>Active</b></STRONG></th>
	<th><STRONG><b>Action</b></STRONG></th>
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
				<td><?php echo $row['flow']; ?></td>
				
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
                } ?>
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

</div></div></div>
<?php
$this->load->view('common/footer');
?>

