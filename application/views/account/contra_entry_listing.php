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
	<td>Ledger Name</td>
	<td>Voucher No.</td>
    <td>Voucher Date</td> 
    <td>Amount</td> 
    <td>Narration</td>   
	<?php
	$controllerActionName=$this->uri->segment(2);
    $controllerName=$this->uri->segment(1);
    $arrControllerActionName=explode('_',$controllerActionName);
    $moduleName=$arrControllerActionName[0];
    if(count($arrControllerActionName)>2){
        $liVar=array_pop($arrControllerActionName);
        $moduleName=implode('_', $arrControllerActionName);
    }
    $addActionName=$controllerName.'/create_'.$moduleName;
    $editActionName=$controllerName.'/edit_'.$moduleName;
    $viewActionName=$controllerName.'/view_'.$moduleName;
   
   	$canEdit=false;$canAdd=false;$canView=false;
	
   	if(check_module_action_access($actionLists, $addActionName)){
   		$canAdd=true;
    }  

    if(check_module_action_access($actionLists, $editActionName)){
		$canEdit=true;
	}
	if(check_module_action_access($actionLists, $viewActionName)){
		$canView=true;
	}

	if($canAdd || $canEdit || $canView){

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
				<td><?php echo $row['accountName']; ?></td>
				<td><?php echo $row['voucherNo']; ?></td>
				<td><?php echo $row['voucherDate']; ?></td>					
				<td>Rs. <?php echo $row['amount']; ?></td>	
				<td><?php echo nl2br($row['transactionMemo']); ?></td>		
				
				
					<?php
					if($canEdit || $canView){
                    	$arrAllLinks=array();
                    	echo '<td>';
                    	if($canEdit)
                    		$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['entryIdentity'],'label'=>'Edit','class'=>'editIcon');
                    	
                    	if($canView)
                    		$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionName.'/'.$row['entryIdentity'],'label'=>'View','class'=>'viewIcon');
                    	
                    	if(count($arrAllLinks)){
		                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
		                }
                    	echo '</td>';
                	}else if($canAdd){
                		echo '<td></td>';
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
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

