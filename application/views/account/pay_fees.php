<?php
$this->load->view('common/header');
error_reporting(1);
?>

<div id="content" class="box box-primary">
  <?php
            $this->load->view('common/form_heading_msg');
        ?>
<div class="panel-body">
<form name="submit" class="form-horizontal" id="pay_fees" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="col-md-12">
        <div class="form-group">
			<label class="col-md-2 padding-0 mt-9">Enter Registration No<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-md-4"><input type="text" class="form-control unum" name="reg_no" value="<?php echo $reg_no ?>" required>
			</div>
		
			
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			<?php
			if(check_module_action_access($actionLists, 'account/pay_fees')){
			?>
			<a href="<?php echo SITE_ROOT_URL;?>/account/pay_fees/" class="cancelButton btn btn-grey">Reset</a>
			<?php } 
			?>
			</div>
			
		</div>
		
		
		


</div>
</div>

<?php if ($visible==1) {?>
<div id="content" class="box box-primary">
	<div class="panel-body">
		<h4>Student Information</h4>
		<div class="col-md-6">
		<table class="table">
			<tr>
				<td> Student Name </td>
				<td> <?php echo $student_detail[0]['name'] . "[" . $student_detail[0]['srId']  . "]"; ?> 
				<input type = "hidden" name="reg_no_value" value ="<?php echo $student_detail[0]['student_id']; ?> ">
				</td>
			</tr>
			<tr>
				<td> Father Name </td>
				<td> <?php echo $student_detail[0]['fatherName']; ?> </td>
			</tr>
			<tr>
				<td> Admission Type </td>
				<td> <?php echo ucwords($student_detail[0]['new_old']); ?> </td>
			</tr>
			<tr>
				<td> Class Section </td>
				<td> <?php echo $student_detail[0]['class_name'] ."-". $student_detail[0]['section_name']; ?> </td>
			</tr>
			<tr>
				<td> Address</td>
				<td> <?php echo $student_detail[0]['permanentAddress1'] ; ?> </td>
			</tr>
		</table>
		</div>
		<div class="col-md-6">
			<table class="table">
			<thead>
				<tr>
					<th><center>Rec No.</center></th>
					<th><center>Month</center></th>
					<th><center>Date</center></th>
					<th><center>Amount</center></th>
					<th><center>Discount</center></th>
					<th><center>Paid</center></th>
					
				</tr>
			</thead>
				<?php
				
					foreach($fee_paid_rec as $fee_paid)
					{ 
					?>
					
						<tr <?php if($fee_paid['cancelled'] == 'YES') { echo 'style= "background-color: pink !important;"'; } ?>>
							<td><?php echo $fee_paid['rec_no']; ?></td>
							<td><?php

							$month_paid = explode(',', $fee_paid['month']); 
							
							$start=reset($month_paid);
							$end=end($month_paid);
	
							echo substr($start,0,3)."-".substr($end,0,3);
							?></td>
							<td><?php echo date('d-m-Y',strtotime($fee_paid['created'])); ?></td>
							<td><?php echo $fee_paid['fee_paid']; ?></td>
							<td><?php echo $fee_paid['discount']; ?></td>
							<td><?php echo $fee_paid['fee_paid'] - $fee_paid['discount']; ?></td>
						</tr>
					<?php }
				?>
			</table>
		</div>
	</div>
	
	<h4>Fee Information</h4>
		<table class="table">
			<tr>
				<td> # </td>
				<td>Apr</td>
				<td>May</td>
				<td>Jun</td>
				<td>Jul</td>
				<td>Aug</td>
				<td>Sep</td>
				<td>Oct</td>
				<td>Nov</td>
				<td>Dec</td>
				<td>Jan</td>
				<td>Feb</td>
				<td>Mar</td>
				<td>Total</td>
			<tr>
			<tr>
				<td>Total Fees</td>
				<td><?php echo $student_detail[0]['head1_apr'] + $student_detail[0]['head2_apr'] + $student_detail[0]['head3_apr'] + $student_detail[0]['head4_apr'] + $student_detail[0]['head5_apr'] +  $student_detail[0]['head6_apr'] + $student_detail[0]['head7_apr'] + $student_detail[0]['head8_apr'] + $student_detail[0]['head9_apr'] + $student_detail[0]['head10_apr'] + $student_detail[0]['head11_apr'] + $student_detail[0]['head12_apr'] + $student_detail[0]['head13_apr'] + $student_detail[0]['head14_apr'] + $student_detail[0]['head15_apr']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_may'] + $student_detail[0]['head2_may'] + $student_detail[0]['head3_may'] + $student_detail[0]['head4_may'] + $student_detail[0]['head5_may'] +  $student_detail[0]['head6_may'] + $student_detail[0]['head7_may'] + $student_detail[0]['head8_may'] + $student_detail[0]['head9_may'] + $student_detail[0]['head10_may'] + $student_detail[0]['head11_may'] + $student_detail[0]['head12_may'] + $student_detail[0]['head13_may'] + $student_detail[0]['head14_may'] + $student_detail[0]['head15_may']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jun'] + $student_detail[0]['head2_jun'] + $student_detail[0]['head3_jun'] + $student_detail[0]['head4_jun'] + $student_detail[0]['head5_jun'] +  $student_detail[0]['head6_jun'] + $student_detail[0]['head7_jun'] + $student_detail[0]['head8_jun'] + $student_detail[0]['head9_jun'] + $student_detail[0]['head10_jun'] + $student_detail[0]['head11_jun'] + $student_detail[0]['head12_jun'] + $student_detail[0]['head13_jun'] + $student_detail[0]['head14_jun'] + $student_detail[0]['head15_jun']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jul'] + $student_detail[0]['head2_jul'] + $student_detail[0]['head3_jul'] + $student_detail[0]['head4_jul'] + $student_detail[0]['head5_jul'] +  $student_detail[0]['head6_jul'] + $student_detail[0]['head7_jul'] + $student_detail[0]['head8_jul'] + $student_detail[0]['head9_jul'] + $student_detail[0]['head10_jul'] + $student_detail[0]['head11_jul'] + $student_detail[0]['head12_jul'] + $student_detail[0]['head13_jul'] + $student_detail[0]['head14_jul'] + $student_detail[0]['head15_jul']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_aug'] + $student_detail[0]['head2_aug'] + $student_detail[0]['head3_aug'] + $student_detail[0]['head4_aug'] + $student_detail[0]['head5_aug'] +  $student_detail[0]['head6_aug'] + $student_detail[0]['head7_aug'] + $student_detail[0]['head8_aug'] + $student_detail[0]['head9_aug'] + $student_detail[0]['head10_aug'] + $student_detail[0]['head11_aug'] + $student_detail[0]['head12_aug'] + $student_detail[0]['head13_aug'] + $student_detail[0]['head14_aug'] + $student_detail[0]['head15_aug']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_sep'] + $student_detail[0]['head2_sep'] + $student_detail[0]['head3_sep'] + $student_detail[0]['head4_sep'] + $student_detail[0]['head5_sep'] +  $student_detail[0]['head6_sep'] + $student_detail[0]['head7_sep'] + $student_detail[0]['head8_sep'] + $student_detail[0]['head9_sep'] + $student_detail[0]['head10_sep'] + $student_detail[0]['head11_sep'] + $student_detail[0]['head12_sep'] + $student_detail[0]['head13_sep'] + $student_detail[0]['head14_sep'] + $student_detail[0]['head15_sep']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_oct'] + $student_detail[0]['head2_oct'] + $student_detail[0]['head3_oct'] + $student_detail[0]['head4_oct'] + $student_detail[0]['head5_oct'] +  $student_detail[0]['head6_oct'] + $student_detail[0]['head7_oct'] + $student_detail[0]['head8_oct'] + $student_detail[0]['head9_oct'] + $student_detail[0]['head10_oct'] + $student_detail[0]['head11_oct'] + $student_detail[0]['head12_oct'] + $student_detail[0]['head13_oct'] + $student_detail[0]['head14_oct'] + $student_detail[0]['head15_oct']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_nov'] + $student_detail[0]['head2_nov'] + $student_detail[0]['head3_nov'] + $student_detail[0]['head4_nov'] + $student_detail[0]['head5_nov'] +  $student_detail[0]['head6_nov'] + $student_detail[0]['head7_nov'] + $student_detail[0]['head8_nov'] + $student_detail[0]['head9_nov'] + $student_detail[0]['head10_nov'] + $student_detail[0]['head11_nov'] + $student_detail[0]['head12_nov'] + $student_detail[0]['head13_nov'] + $student_detail[0]['head14_nov'] + $student_detail[0]['head15_nov']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_dec'] + $student_detail[0]['head2_dec'] + $student_detail[0]['head3_dec'] + $student_detail[0]['head4_dec'] + $student_detail[0]['head5_dec'] +  $student_detail[0]['head6_dec'] + $student_detail[0]['head7_dec'] + $student_detail[0]['head8_dec'] + $student_detail[0]['head9_dec'] + $student_detail[0]['head10_dec'] + $student_detail[0]['head11_dec'] + $student_detail[0]['head12_dec'] + $student_detail[0]['head13_dec'] + $student_detail[0]['head14_dec'] + $student_detail[0]['head15_dec']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jan'] + $student_detail[0]['head2_jan'] + $student_detail[0]['head3_jan'] + $student_detail[0]['head4_jan'] + $student_detail[0]['head5_jan'] +  $student_detail[0]['head6_jan'] + $student_detail[0]['head7_jan'] + $student_detail[0]['head8_jan'] + $student_detail[0]['head9_jan'] + $student_detail[0]['head10_jan'] + $student_detail[0]['head11_jan'] + $student_detail[0]['head12_jan'] + $student_detail[0]['head13_jan'] + $student_detail[0]['head14_jan'] + $student_detail[0]['head15_jan']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_feb'] + $student_detail[0]['head2_feb'] + $student_detail[0]['head3_feb'] + $student_detail[0]['head4_feb'] + $student_detail[0]['head5_feb'] +  $student_detail[0]['head6_feb'] + $student_detail[0]['head7_feb'] + $student_detail[0]['head8_feb'] + $student_detail[0]['head9_feb'] + $student_detail[0]['head10_feb'] + $student_detail[0]['head11_feb'] + $student_detail[0]['head12_feb'] + $student_detail[0]['head13_feb'] + $student_detail[0]['head14_feb'] + $student_detail[0]['head15_feb']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_mar'] + $student_detail[0]['head2_mar'] + $student_detail[0]['head3_mar'] + $student_detail[0]['head4_mar'] + $student_detail[0]['head5_mar'] +  $student_detail[0]['head6_mar'] + $student_detail[0]['head7_mar'] + $student_detail[0]['head8_mar'] + $student_detail[0]['head9_mar'] + $student_detail[0]['head10_mar'] + $student_detail[0]['head11_mar'] + $student_detail[0]['head12_mar'] + $student_detail[0]['head13_mar'] + $student_detail[0]['head14_mar'] + $student_detail[0]['head15_mar']; ?></td>
				
				<td><?php echo $ttl_fees =  $student_detail[0]['head1_apr'] + $student_detail[0]['head2_apr'] + $student_detail[0]['head3_apr'] + $student_detail[0]['head4_apr'] + $student_detail[0]['head5_apr'] +  $student_detail[0]['head6_apr'] + $student_detail[0]['head7_apr'] + $student_detail[0]['head8_apr'] + $student_detail[0]['head9_apr'] + $student_detail[0]['head10_apr'] + $student_detail[0]['head11_apr'] + $student_detail[0]['head12_apr'] + $student_detail[0]['head13_apr'] + $student_detail[0]['head14_apr'] + $student_detail[0]['head15_apr'] + $student_detail[0]['head1_may'] + $student_detail[0]['head2_may'] + $student_detail[0]['head3_may'] + $student_detail[0]['head4_may'] + $student_detail[0]['head5_may'] + $student_detail[0]['head6_may'] + $student_detail[0]['head7_may'] + $student_detail[0]['head8_may'] + $student_detail[0]['head9_may'] + $student_detail[0]['head10_may'] + $student_detail[0]['head11_may'] + $student_detail[0]['head12_may'] + $student_detail[0]['head13_may'] + $student_detail[0]['head14_may'] + $student_detail[0]['head15_may'] + $student_detail[0]['head1_jun'] + $student_detail[0]['head2_jun'] + $student_detail[0]['head3_jun'] + $student_detail[0]['head4_jun'] + $student_detail[0]['head5_jun'] +  $student_detail[0]['head6_jun'] + $student_detail[0]['head7_jun'] + $student_detail[0]['head8_jun'] + $student_detail[0]['head9_jun'] + $student_detail[0]['head10_jun'] + $student_detail[0]['head11_jun'] + $student_detail[0]['head12_jun'] + $student_detail[0]['head13_jun'] + $student_detail[0]['head14_jun'] + $student_detail[0]['head15_jun'] + $student_detail[0]['head1_jul'] + $student_detail[0]['head2_jul'] + $student_detail[0]['head3_jul'] + $student_detail[0]['head4_jul'] + $student_detail[0]['head5_jul'] + $student_detail[0]['head6_jul'] + $student_detail[0]['head7_jul'] + $student_detail[0]['head8_jul'] + $student_detail[0]['head9_jul'] + $student_detail[0]['head10_jul'] + $student_detail[0]['head11_jul'] + $student_detail[0]['head12_jul'] + $student_detail[0]['head13_jul'] + $student_detail[0]['head14_jul'] + $student_detail[0]['head15_jul'] + $student_detail[0]['head1_aug'] + $student_detail[0]['head2_aug'] + $student_detail[0]['head3_aug'] + $student_detail[0]['head4_aug'] + $student_detail[0]['head5_aug'] + $student_detail[0]['head6_aug'] + $student_detail[0]['head7_aug'] + $student_detail[0]['head8_aug'] + $student_detail[0]['head9_aug'] + $student_detail[0]['head10_aug'] + $student_detail[0]['head11_aug'] + $student_detail[0]['head12_aug'] +$student_detail[0]['head13_aug'] + $student_detail[0]['head14_aug'] + $student_detail[0]['head15_aug'] + $student_detail[0]['head1_sep'] + $student_detail[0]['head2_sep'] + $student_detail[0]['head3_sep'] + $student_detail[0]['head4_sep'] + $student_detail[0]['head5_sep'] + $student_detail[0]['head6_sep'] + $student_detail[0]['head7_sep'] + $student_detail[0]['head8_sep'] + $student_detail[0]['head9_sep'] + $student_detail[0]['head10_sep'] + $student_detail[0]['head11_sep'] + $student_detail[0]['head12_sep'] + $student_detail[0]['head13_sep'] + $student_detail[0]['head14_sep'] + $student_detail[0]['head15_sep'] + $student_detail[0]['head1_oct'] + $student_detail[0]['head2_oct'] + $student_detail[0]['head3_oct'] + $student_detail[0]['head4_oct'] + $student_detail[0]['head5_oct'] + $student_detail[0]['head6_oct'] + $student_detail[0]['head7_oct'] + $student_detail[0]['head8_oct'] + $student_detail[0]['head9_oct'] + $student_detail[0]['head10_oct'] + $student_detail[0]['head11_oct'] + $student_detail[0]['head12_oct'] + $student_detail[0]['head13_oct'] + $student_detail[0]['head14_oct'] + $student_detail[0]['head15_oct'] + $student_detail[0]['head1_nov'] + $student_detail[0]['head2_nov'] + $student_detail[0]['head3_nov'] + $student_detail[0]['head4_nov'] + $student_detail[0]['head5_nov'] + $student_detail[0]['head6_nov'] + $student_detail[0]['head7_nov'] + $student_detail[0]['head8_nov'] + $student_detail[0]['head9_nov'] + $student_detail[0]['head10_nov'] + $student_detail[0]['head11_nov'] + $student_detail[0]['head12_nov'] +$student_detail[0]['head13_nov'] + $student_detail[0]['head14_nov'] + $student_detail[0]['head15_nov'] + $student_detail[0]['head1_dec'] + $student_detail[0]['head2_dec'] + $student_detail[0]['head3_dec'] + $student_detail[0]['head4_dec'] + $student_detail[0]['head5_dec'] + $student_detail[0]['head6_dec'] + $student_detail[0]['head7_dec'] + $student_detail[0]['head8_dec'] + $student_detail[0]['head9_dec'] + $student_detail[0]['head10_dec'] + $student_detail[0]['head11_dec'] + $student_detail[0]['head12_dec'] + $student_detail[0]['head13_dec'] + $student_detail[0]['head14_dec'] + $student_detail[0]['head15_dec'] + $student_detail[0]['head1_jan'] + $student_detail[0]['head2_jan'] + $student_detail[0]['head3_jan'] + $student_detail[0]['head4_jan'] + $student_detail[0]['head5_jan'] +  $student_detail[0]['head6_jan'] + $student_detail[0]['head7_jan'] + $student_detail[0]['head8_jan'] + $student_detail[0]['head9_jan'] + $student_detail[0]['head10_jan'] + $student_detail[0]['head11_jan'] + $student_detail[0]['head12_jan'] + $student_detail[0]['head13_jan'] + $student_detail[0]['head14_jan'] + $student_detail[0]['head15_jan'] + $student_detail[0]['head1_feb'] + $student_detail[0]['head2_feb'] + $student_detail[0]['head3_feb'] + $student_detail[0]['head4_feb'] + $student_detail[0]['head5_feb'] + $student_detail[0]['head6_feb'] + $student_detail[0]['head7_feb'] + $student_detail[0]['head8_feb'] + $student_detail[0]['head9_feb'] + $student_detail[0]['head10_feb'] + $student_detail[0]['head11_feb'] + $student_detail[0]['head12_feb'] + $student_detail[0]['head13_feb'] + $student_detail[0]['head14_feb'] + $student_detail[0]['head15_feb'] + $student_detail[0]['head1_mar'] + $student_detail[0]['head2_mar'] + $student_detail[0]['head3_mar'] + $student_detail[0]['head4_mar'] + $student_detail[0]['head5_mar'] +  $student_detail[0]['head6_mar'] + $student_detail[0]['head7_mar'] + $student_detail[0]['head8_mar'] + $student_detail[0]['head9_mar'] + $student_detail[0]['head10_mar'] + $student_detail[0]['head11_mar'] + $student_detail[0]['head12_mar'] + $student_detail[0]['head13_mar'] + $student_detail[0]['head14_mar'] + $student_detail[0]['head15_mar']; ?> </td>
				
			</tr>
			
			<tr>
				<td>Transport Fees</td>
				<td><?php echo $student_detail[0]['tp_apr']; ?></td>
				<td><?php echo $student_detail[0]['tp_may']; ?></td>
				<td><?php echo $student_detail[0]['tp_jun']; ?></td>
				<td><?php echo $student_detail[0]['tp_jul']; ?></td>
				<td><?php echo $student_detail[0]['tp_aug']; ?></td>
				<td><?php echo $student_detail[0]['tp_sep']; ?></td>
				<td><?php echo $student_detail[0]['tp_oct']; ?></td>
				<td><?php echo $student_detail[0]['tp_nov']; ?></td>
				<td><?php echo $student_detail[0]['tp_dec']; ?></td>
				<td><?php echo $student_detail[0]['tp_jan']; ?></td>
				<td><?php echo $student_detail[0]['tp_feb']; ?></td>
				<td><?php echo $student_detail[0]['tp_mar']; ?></td>
				
				<td><?php echo $ttl_tp =  $student_detail[0]['tp_apr'] + $student_detail[0]['tp_may'] + $student_detail[0]['tp_jun'] + $student_detail[0]['tp_jul'] + $student_detail[0]['tp_aug'] + $student_detail[0]['tp_sep'] + $student_detail[0]['tp_oct'] + $student_detail[0]['tp_nov'] + $student_detail[0]['tp_dec'] + $student_detail[0]['tp_jan'] + $student_detail[0]['tp_feb'] + $student_detail[0]['tp_mar']; ?></td>
				
			</tr>
			
			<tr>
				<td>Paid</td>
				<td><?php echo $student_apr[0]['fee_paid']; ?></td>
				<td><?php echo $student_may[0]['fee_paid']; ?></td>
				<td><?php echo $student_jun[0]['fee_paid']; ?></td>
				<td><?php echo $student_jul[0]['fee_paid']; ?></td>
				<td><?php echo $student_aug[0]['fee_paid']; ?></td>
				<td><?php echo $student_sep[0]['fee_paid']; ?></td>
				<td><?php echo $student_oct[0]['fee_paid']; ?></td>
				<td><?php echo $student_nov[0]['fee_paid']; ?></td>
				<td><?php echo $student_dec[0]['fee_paid']; ?></td>
				<td><?php echo $student_jan[0]['fee_paid']; ?></td>
				<td><?php echo $student_feb[0]['fee_paid']; ?></td>
				<td><?php echo $student_mar[0]['fee_paid']; ?></td>
				<td><?php echo $ttl_fee_paid =  $student_apr[0]['fee_paid'] + $student_may[0]['fee_paid'] + $student_jun[0]['fee_paid'] + $student_jul[0]['fee_paid'] + $student_aug[0]['fee_paid'] + $student_sep[0]['fee_paid'] + $student_oct[0]['fee_paid'] + $student_nov[0]['fee_paid'] + $student_dec[0]['fee_paid'] + $student_jan[0]['fee_paid'] + $student_feb[0]['fee_paid'] + $student_mar[0]['fee_paid']; ?></td>
			</tr>
			
			
			<tr>
				<td>Balance</td>
				<td><?php echo $student_detail[0]['head1_apr'] + $student_detail[0]['head2_apr'] + $student_detail[0]['head3_apr'] + $student_detail[0]['head4_apr'] + $student_detail[0]['head5_apr'] +  $student_detail[0]['head6_apr'] + $student_detail[0]['head7_apr'] + $student_detail[0]['head8_apr'] + $student_detail[0]['head9_apr'] + $student_detail[0]['head10_apr'] + $student_detail[0]['head11_apr'] + $student_detail[0]['head12_apr'] + $student_detail[0]['head13_apr'] + $student_detail[0]['head14_apr'] + $student_detail[0]['head15_apr'] + $student_detail[0]['tp_apr'] - $student_apr[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_may'] + $student_detail[0]['head2_may'] + $student_detail[0]['head3_may'] + $student_detail[0]['head4_may'] + $student_detail[0]['head5_may'] +  $student_detail[0]['head6_may'] + $student_detail[0]['head7_may'] + $student_detail[0]['head8_may'] + $student_detail[0]['head9_may'] + $student_detail[0]['head10_may'] + $student_detail[0]['head11_may'] + $student_detail[0]['head12_may'] + $student_detail[0]['head13_may'] + $student_detail[0]['head14_may'] + $student_detail[0]['head15_may'] + $student_detail[0]['tp_may'] - $student_may[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jun'] + $student_detail[0]['head2_jun'] + $student_detail[0]['head3_jun'] + $student_detail[0]['head4_jun'] + $student_detail[0]['head5_jun'] +  $student_detail[0]['head6_jun'] + $student_detail[0]['head7_jun'] + $student_detail[0]['head8_jun'] + $student_detail[0]['head9_jun'] + $student_detail[0]['head10_jun'] + $student_detail[0]['head11_jun'] + $student_detail[0]['head12_jun'] + $student_detail[0]['head13_jun'] + $student_detail[0]['head14_jun'] + $student_detail[0]['head15_jun'] + $student_detail[0]['tp_jun'] - $student_jun[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jul'] + $student_detail[0]['head2_jul'] + $student_detail[0]['head3_jul'] + $student_detail[0]['head4_jul'] + $student_detail[0]['head5_jul'] +  $student_detail[0]['head6_jul'] + $student_detail[0]['head7_jul'] + $student_detail[0]['head8_jul'] + $student_detail[0]['head9_jul'] + $student_detail[0]['head10_jul'] + $student_detail[0]['head11_jul'] + $student_detail[0]['head12_jul'] + $student_detail[0]['head13_jul'] + $student_detail[0]['head14_jul'] + $student_detail[0]['head15_jul'] + $student_detail[0]['tp_jul'] - $student_jul[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_aug'] + $student_detail[0]['head2_aug'] + $student_detail[0]['head3_aug'] + $student_detail[0]['head4_aug'] + $student_detail[0]['head5_aug'] +  $student_detail[0]['head6_aug'] + $student_detail[0]['head7_aug'] + $student_detail[0]['head8_aug'] + $student_detail[0]['head9_aug'] + $student_detail[0]['head10_aug'] + $student_detail[0]['head11_aug'] + $student_detail[0]['head12_aug'] + $student_detail[0]['head13_aug'] + $student_detail[0]['head14_aug'] + $student_detail[0]['head15_aug'] + $student_detail[0]['tp_aug'] - $student_aug[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_sep'] + $student_detail[0]['head2_sep'] + $student_detail[0]['head3_sep'] + $student_detail[0]['head4_sep'] + $student_detail[0]['head5_sep'] +  $student_detail[0]['head6_sep'] + $student_detail[0]['head7_sep'] + $student_detail[0]['head8_sep'] + $student_detail[0]['head9_sep'] + $student_detail[0]['head10_sep'] + $student_detail[0]['head11_sep'] + $student_detail[0]['head12_sep'] + $student_detail[0]['head13_sep'] + $student_detail[0]['head14_sep'] + $student_detail[0]['head15_sep'] + $student_detail[0]['tp_sep'] - $student_sep[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_oct'] + $student_detail[0]['head2_oct'] + $student_detail[0]['head3_oct'] + $student_detail[0]['head4_oct'] + $student_detail[0]['head5_oct'] +  $student_detail[0]['head6_oct'] + $student_detail[0]['head7_oct'] + $student_detail[0]['head8_oct'] + $student_detail[0]['head9_oct'] + $student_detail[0]['head10_oct'] + $student_detail[0]['head11_oct'] + $student_detail[0]['head12_oct'] + $student_detail[0]['head13_oct'] + $student_detail[0]['head14_oct'] + $student_detail[0]['head15_oct'] + $student_detail[0]['tp_oct'] - $student_oct[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_nov'] + $student_detail[0]['head2_nov'] + $student_detail[0]['head3_nov'] + $student_detail[0]['head4_nov'] + $student_detail[0]['head5_nov'] +  $student_detail[0]['head6_nov'] + $student_detail[0]['head7_nov'] + $student_detail[0]['head8_nov'] + $student_detail[0]['head9_nov'] + $student_detail[0]['head10_nov'] + $student_detail[0]['head11_nov'] + $student_detail[0]['head12_nov'] + $student_detail[0]['head13_nov'] + $student_detail[0]['head14_nov'] + $student_detail[0]['head15_nov'] + $student_detail[0]['tp_nov'] - $student_nov[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_dec'] + $student_detail[0]['head2_dec'] + $student_detail[0]['head3_dec'] + $student_detail[0]['head4_dec'] + $student_detail[0]['head5_dec'] +  $student_detail[0]['head6_dec'] + $student_detail[0]['head7_dec'] + $student_detail[0]['head8_dec'] + $student_detail[0]['head9_dec'] + $student_detail[0]['head10_dec'] + $student_detail[0]['head11_dec'] + $student_detail[0]['head12_dec'] + $student_detail[0]['head13_dec'] + $student_detail[0]['head14_dec'] + $student_detail[0]['head15_dec'] + $student_detail[0]['tp_dec'] - $student_dec[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_jan'] + $student_detail[0]['head2_jan'] + $student_detail[0]['head3_jan'] + $student_detail[0]['head4_jan'] + $student_detail[0]['head5_jan'] +  $student_detail[0]['head6_jan'] + $student_detail[0]['head7_jan'] + $student_detail[0]['head8_jan'] + $student_detail[0]['head9_jan'] + $student_detail[0]['head10_jan'] + $student_detail[0]['head11_jan'] + $student_detail[0]['head12_jan'] + $student_detail[0]['head13_jan'] + $student_detail[0]['head14_jan'] + $student_detail[0]['head15_jan'] + $student_detail[0]['tp_jan'] - $student_jan[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_feb'] + $student_detail[0]['head2_feb'] + $student_detail[0]['head3_feb'] + $student_detail[0]['head4_feb'] + $student_detail[0]['head5_feb'] +  $student_detail[0]['head6_feb'] + $student_detail[0]['head7_feb'] + $student_detail[0]['head8_feb'] + $student_detail[0]['head9_feb'] + $student_detail[0]['head10_feb'] + $student_detail[0]['head11_feb'] + $student_detail[0]['head12_feb'] + $student_detail[0]['head13_feb'] + $student_detail[0]['head14_feb'] + $student_detail[0]['head15_feb'] + $student_detail[0]['tp_feb'] - $student_feb[0]['fee_paid']; ?></td>
				
				<td><?php echo $student_detail[0]['head1_mar'] + $student_detail[0]['head2_mar'] + $student_detail[0]['head3_mar'] + $student_detail[0]['head4_mar'] + $student_detail[0]['head5_mar'] +  $student_detail[0]['head6_mar'] + $student_detail[0]['head7_mar'] + $student_detail[0]['head8_mar'] + $student_detail[0]['head9_mar'] + $student_detail[0]['head10_mar'] + $student_detail[0]['head11_mar'] + $student_detail[0]['head12_mar'] + $student_detail[0]['head13_mar'] + $student_detail[0]['head14_mar'] + $student_detail[0]['head15_mar'] + $student_detail[0]['tp_mar'] - $student_mar[0]['fee_paid']; ?></td>
				
				<td><?php echo $ttl_fees + $ttl_tp - $ttl_fee_paid; ?></td>
			</tr>
		</table>
		
		<a href="<?php echo SITE_ROOT_URL;?>/account/pay_fee_details?<?php echo $student_detail[0]['student_id'] ;?>" class="danger btn btn-grey">Pay Fees</a>
	
</div>

<?php } 
else
{ ?>
 <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
  
	 <tr>
            <td colspan="10" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
			</table>
<?php }	?>


</form>
<?php
$this->load->view('common/footer');
?>

