<?php
$this->load->view('common/header');
?>

<div id="content" class="panel panel-default">
	 
	 <?php
        $this->load->view('common/form_heading_msg');
		echo'<span class="pull-right btn-right-top">';
             if(check_module_action_access($actionLists, 'module/add_action')){
            	$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/module/add_action','class'=>'addIcon','label'=>'Add Action Module'))));
            }  
           echo '</span>';
    ?>
	
	<div class="panel-body" style="overflow:hidden;">
	<?php
	$this->load->view('common/search');
    ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Module Name</td>
	<td>Action Name</td>
        <td>Display Name</td>
        <td>Action Url</td>
        <td>Action Flow</td>
        <td>Show In Header Menu</td>
	
	<td>Active</td>
	<td class="tdTwoAction">
           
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
                                <td><?php echo $row['moduleName']; ?></td>
				<td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['displayName']; ?></td>
                                <td><?php echo $row['actionUrl']; ?></td>
                                <td><?php echo $row['flow']; ?></td>
				<td><?php echo !empty($row['showInHeaderMenu'])?'Yes':'No'; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                
                <td>
            	<?php
				$arrAllLinks=array();
                if(check_module_action_access($actionLists, 'module/edit_action')){
                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/module/edit_action/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
                if(check_module_action_access($actionLists, 'module/view_action')){
                	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/module/view_action/'.$row['id'],'label'=>'View','class'=>'viewIcon'); 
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
			<td colspan="9">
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

