<?php
error_reporting(1);
if(!empty($printDiv))
	$this->load->view('common/headerPrint');
else
	$this->load->view('common/header');
?>
<div id="content">
	<?php
	if(empty($printDiv)){
		?>
		 <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<p>
		<form id="printForm" name="submit" method="get" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

			<input type="hidden" id="printInput" name="printInput" value="0" />
			<input type="hidden" id="student_id" name="student_id" value="<?php echo $arrStudentFeePayment[0]['student_id'] ?>" />
<input type="hidden" id="studentFeePaymentId" name="studentFeePaymentId" value="<?php echo $arrStudentFeePayment[0]['invoiceno'] ?>" />
			<?php 
				if($cancel_rec == 1 && $arrStudentFeePayment[0]['cancelled']=='NO')
	{ ?>
		<br>
		<br>
		<br>
		<div id="content" class="box box-primary">
			<div class="panel-body">
				<table class="table table-striped table-bordered" cellspacing="1" cellpadding="2" border="0">
					<tr>
						<td>Cancel Receipt:</td>
						<td>
							<select class="form-control" name="cancel_receipt">
							<option value="NO">NO</option>
							<option value="YES">YES</option>
							</select>
						</td>
						<td>Enter Remarks:</td>
						<td><input type="text" name="cancel_remark" class ="form-control"></td>
						<td>
							<input type="submit" name="submit1" class="btn btn-success" value="Submit">
						</td>
					</tr>
				</table>
			
			</div>
		</div>
		</div>
	<?php }
	?>
		</form>
		</p>
		<?php 
	}
	if(!empty($invoiceFormat))
	{
		
		$this->load->view('fees/invoice/'.$invoiceFormat);
		
	}
	
	

     ?>
      
                     

</div>
<?php
if(!empty($printDiv))
	$this->load->view('common/footerPrint');
else
	$this->load->view('common/footer');
?>

