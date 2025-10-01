<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
    <div class="tableList table-responsive">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
        <td>Student</td>

	<td>Payment Id</td>
	<td style="min-width:150px;">Fees</td>
        <td>Amount</td>
        <td>Payment Mode</td>
		<td>Status</td>
		<td>Receipt No.</td>
		<td>Created</td>
        <td>Comments</td>
    </tr></thead>
	<?php
	$viewInvoice=false;
	if(check_module_action_access($actionLists, 'transport/view_receipt')){
	    $viewInvoice=true;
	}
	$updateFailurePayment=false;
	if(check_module_action_access($actionLists, 'transport/edit_failure_transport_payment_detail')){
	    $updateFailurePayment=true;
	}
	$updateFailurePaymentAmount=false;
	if(check_module_action_access($actionLists, 'transport/update_failure_transport_fee_amount')){
	    $updateFailurePaymentAmount=true;
	}

	$updatePaymentDetails=false;
	if(check_module_action_access($actionLists, 'transport/edit_payment_detail')){
	    $updatePaymentDetails=true;
	}

	$markPaymentAsFailure=false;
	if(check_module_action_access($actionLists, 'transport/mark_payment_as_failure')){
	    $markPaymentAsFailure=true;
	}

	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				if($counter%2==0){$rowClass="row1";}else {$rowClass="row2";}

				if($row['paymentStatus']=='1')
					$rowClass='paidFee'.$rowClass;
				else if($row['paymentStatus']=='0')
					$rowClass='failureFee'.$rowClass;

				
				?>
				<tr class="<?php echo $rowClass; ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
				if(!empty($row['fatherFirstName']))
					echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']);

				echo '<br/>Reg. No.:'.$row['registrationNo'];
				echo '<br/>S.R. Id:'.$row['srId'];
				 ?></td>
				<td><?php 
				if($updatePaymentDetails && ($row['paymentStatus']=='1' || $updateFailurePayment))
					echo '<a class="btn btn-info btn-xs" href="javascript:void(0)" onclick=\'window.open("'.SITE_ROOT_URL.'/transport/edit_payment_detail/'.$row['id'].'","","width=700,height=500,toolbar=0,scrollbars=1");return false;\'><i class="fa fa-pencil"></i> '.$row['studentFeePaymentId'].'</a>'; 
				else if($markPaymentAsFailure && ($row['paymentStatus']=='1'))
					echo '<a class="btn btn-info btn-xs" href="javascript:void(0)" onclick=\'window.open("'.SITE_ROOT_URL.'/transport/mark_payment_as_failure/'.$row['id'].'","","width=700,height=500,toolbar=0,scrollbars=1");return false;\'><i class="fa fa-pencil"></i> '.$row['studentFeePaymentId'].'</a>'; 
				else
					echo $row['studentFeePaymentId'];

				echo '<br/>Date: '.date('Y-m-d', strtotime($row['paymentReceivedDate']));

				?></td>
				<td>
					<?php
					foreach($row['feeNames'] as $key=>$feeName){
						echo $feeName;
						if($isEditFeeAmount && ($row['paymentStatus']=='1' || $updateFailurePaymentAmount)){
							echo '  <a class="btn btn-info btn-xs" href="javascript:void(0)" onclick=\'window.open("'.SITE_ROOT_URL.'/transport/update_transport_fee_amount/'.$row['id'].'/'.$row['feeMapId'][$key].'","","width=700,height=500,toolbar=0,scrollbars=1");return false;\'><i class="fa fa-pencil"></i> Edit</a>';
						}
						echo '<br/>';
					}
					//echo implode("<br/>",$row['feeNames']);
					?>
				</td>

				<td><?php   echo 'Fee:'.$row['feeAmount'];echo '<br/>';
                                            echo 'Fine:'.$row['feeFineAmount'];echo '<br/>';
                                            echo 'Dis.:'.$row['discountAmount'];echo '<br/>';
                                            echo 'Paid:'.$row['paidAmount'];
                                            
                                
                                        ?></td>
                                <td><?php echo $row['PaymentModeName'];
                                if(in_array($row['paymentModeId'], array(2,3))){
                                	echo '<br/>('.$row['chequeDDNo'].' / '.$row['chequeDDDate'].')';
                                }
                                
                                 ?></td>
                                <td><?php echo $row['PaymentStatusName']; ?></td>
				<td><?php 


				if(!empty($row['invoiceNo'])){
					if($viewInvoice)
						echo '<a class="btn btn-primary btn-xs" href="'.SITE_ROOT_URL.'/transport/view_receipt/'.$row['id'].'"><i class="fa fa-eye"></i> '.$row['invoiceNo'].'</a>';
					else
						echo $row['invoiceNo'];
				}else{
					echo 'N/A';
				} 

				if(!empty($row['oldReceipt']))
					echo ' <br/>( OLD Receipt -'.$row['oldReceipt'].')';

				?></td>
				<td><?php echo mdate($date_string,strtotime($row['createdDate'])); 
				echo '<br/>By: '.$row['staffUserName'];
				?></td>
				 <td><?php echo $row['comments']; ?></td>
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
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

