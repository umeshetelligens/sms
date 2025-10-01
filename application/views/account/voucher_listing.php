<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
   
	$canAdd=false;$addActionUrl='';$canEdit=false;$editActionUrl='';$canView=false;$viewActionUrl='';
    if($arrOptions['voucherType']=='Payment' && check_module_action_access($actionLists, 'account/payment_voucher')){
    	$addActionUrl='account/payment_voucher';
    	$canAdd=true;
     }else if($arrOptions['voucherType']=='Receipt' && check_module_action_access($actionLists, 'account/receipt_voucher')){
    	$canAdd=true;
    	$addActionUrl='account/receipt_voucher';
     }  

     if($arrOptions['voucherType']=='Payment' && check_module_action_access($actionLists, 'account/edit_payment_voucher')){
    	$editActionUrl='account/edit_payment_voucher/';
    	$canEdit=true;
     }else if($arrOptions['voucherType']=='Receipt' && check_module_action_access($actionLists, 'account/edit_receipt_voucher')){
    	$canEdit=true;
    	$editActionUrl='account/edit_receipt_voucher/';
     } 

     if($arrOptions['voucherType']=='Payment' && check_module_action_access($actionLists, 'account/view_payment_voucher')){
    	$viewActionUrl='account/view_payment_voucher/';
    	$canView=true;
     }else if($arrOptions['voucherType']=='Receipt' && check_module_action_access($actionLists, 'account/view_receipt_voucher')){
    	$canView=true;
    	$viewActionUrl='account/view_receipt_voucher/';
     } 
    ?>
   <?php
	if($canAdd || $canEdit || $canView){
		    echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
		if($canAdd){
			$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionUrl,'class'=>'addIcon','label'=>'Add'))));
		}
		echo '</div>';
	}
	?>  
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Account Group</td>
	<td>Ledger/Account Name</td>
	<td>Voucher No.</td>
    <td>Voucher Date</td> 
    <td>Amount</td> 
    <td width="300px">Narration</td>   
	  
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
				<td><?php echo $row['accountGroupName']; ?></td>
				<td><?php echo $row['accountName']; ?></td>
				<td><?php echo $row['voucherNo']; ?></td>
				<td><?php echo $row['voucherDate']; ?></td>					
				<td>Rs. <?php echo $row['amount']; ?></td>	
				<td><?php echo nl2br($row['transactionMemo']); ?></td>		
				
				
					<?php
                    if($canEdit || $canView){
                    	echo '<td>';
                    	$arrAllLinks=array();
                    	if($canEdit)
                    		$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionUrl.'/'.$row['voucherId'],'label'=>'Edit','class'=>'editIcon');
                    	
                    	if($canView)
                    		$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionUrl.'/'.$row['voucherId'],'label'=>'View','class'=>'viewIcon');
                    	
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
       
    </table>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

