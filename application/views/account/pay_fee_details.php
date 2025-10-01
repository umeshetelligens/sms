<?php
$this->load->view('common/header');
?>




<div id="content" class="box box-primary">
	<div class="panel-body">
	<form name="submit" id="add_fee_stu" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<h4>Fee Information </h4>
	<h4>  Admission Number  <?php echo $bal_apr[0]['srId']; ?>	
	<input type = "hidden" name = "student_id" value = "<?php echo $student_id; ?>">
	</h4>	
<?php 
// echo '<pre>';
// print_r($this->data);
// echo '</pre>';
// die;
 ?>		
 	<?php if(FEE_MODE == 'MONTHLY') {  ?>
	<div class="form-group">
		<label class="col-md-1 padding-0 mt-9" for="email">Select From<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
		<div class="col-sm-4">
		
			<select name="from_month" id="from_month" class="form-control">
		
				<?php if($bal_apr[0]['balance_fee']>0) { ?><option value="1" <?php if($month1 == 0 ) {echo "selected";} ?> > April </option>  <?php } ?>
				<?php if($bal_may[0]['balance_fee']>0) { ?><option value="2" <?php if($month1 == 1 ) {echo "selected";} ?>> May </option> <?php } ?>
				<?php if($bal_jun[0]['balance_fee']>0) { ?><option value="3" <?php if($month1 == 2 ) {echo "selected";} ?>> June </option> <?php } ?>
				<?php if($bal_jul[0]['balance_fee']>0) { ?><option value="4" <?php if($month1 == 3 ) {echo "selected";} ?>> July </option> <?php } ?>
				<?php if($bal_aug[0]['balance_fee']>0) { ?><option value="5" <?php if($month1 == 4 ) {echo "selected";} ?>> August </option> <?php } ?>
				<?php if($bal_sep[0]['balance_fee']>0) { ?><option value="6" <?php if($month1 == 5 ) {echo "selected";} ?>> September </option> <?php } ?>
				<?php if($bal_oct[0]['balance_fee']>0) { ?><option value="7" <?php if($month1 == 6 ) {echo "selected";} ?>> October </option> <?php } ?>
				<?php if($bal_nov[0]['balance_fee']>0) { ?><option value="8" <?php if($month1 == 7 ) {echo "selected";} ?>> November </option> <?php } ?>
				<?php if($bal_dec[0]['balance_fee']>0) { ?><option value="9" <?php if($month1 == 8 ) {echo "selected";} ?>> December </option> <?php } ?>
				<?php if($bal_jan[0]['balance_fee']>0) { ?><option value="10" <?php if($month1 == 9 ) {echo "selected";} ?>> January </option> <?php } ?>
				<?php if($bal_feb[0]['balance_fee']>0) { ?><option value="11" <?php if($month1 == 10 ) {echo "selected";} ?>> Feburary </option> <?php } ?>
				<?php if($bal_mar[0]['balance_fee']>0) { ?><option value="12" <?php if($month1 == 11 ) {echo "selected";} ?>> March </option> <?php } ?>
				</select>
		</div>
		<label class="col-md-1 padding-0 mt-9" for="email">Select to<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
		<div class="col-sm-4">
			<select name="to_month" id="to_month"  class="form-control">
				<?php if($bal_apr[0]['balance_fee']>0) { ?><option value="1" <?php if($month2 == 0 ) {echo "selected";} ?> > April </option>  <?php } ?>
				<?php if($bal_may[0]['balance_fee']>0) { ?><option value="2" <?php if($month2 == 1 ) {echo "selected";} ?>> May </option> <?php } ?>
				<?php if($bal_jun[0]['balance_fee']>0) { ?><option value="3" <?php if($month2 == 2 ) {echo "selected";} ?>> June </option> <?php } ?>
				<?php if($bal_jul[0]['balance_fee']>0) { ?><option value="4" <?php if($month2 == 3 ) {echo "selected";} ?>> July </option> <?php } ?>
				<?php if($bal_aug[0]['balance_fee']>0) { ?><option value="5" <?php if($month2 == 4 ) {echo "selected";} ?>> August </option> <?php } ?>
				<?php if($bal_sep[0]['balance_fee']>0) { ?><option value="6" <?php if($month2 == 5 ) {echo "selected";} ?>> September </option> <?php } ?>
				<?php if($bal_oct[0]['balance_fee']>0) { ?><option value="7" <?php if($month2 == 6 ) {echo "selected";} ?>> October </option> <?php } ?>
				<?php if($bal_nov[0]['balance_fee']>0) { ?><option value="8" <?php if($month2 == 7 ) {echo "selected";} ?>> November </option> <?php } ?>
				<?php if($bal_dec[0]['balance_fee']>0) { ?><option value="9" <?php if($month2 == 8 ) {echo "selected";} ?>> December </option> <?php } ?>
				<?php if($bal_jan[0]['balance_fee']>0) { ?><option value="10" <?php if($month2 == 9 ) {echo "selected";} ?>> January </option> <?php } ?>
				<?php if($bal_feb[0]['balance_fee']>0) { ?><option value="11" <?php if($month2 == 10 ) {echo "selected";} ?>> Feburary </option> <?php } ?>
				<?php if($bal_mar[0]['balance_fee']>0) { ?><option value="12" <?php if($month2 == 11 ) {echo "selected";} ?>> March </option> <?php } ?>
			</select>
		</div>

	
	<?php } ?>
	
	
	
	
		<?php if(FEE_MODE == 'QUARTERLY') {  ?>
	<div class="form-group">
		<label class="col-md-1 padding-0 mt-9" for="email">Select From<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
		<div class="col-sm-4">
		
			<select name="from_month" id="from_month" class="form-control">

				<?php if($bal_jun[0]['balance_fee']>0 || $bal_apr[0]['balance_fee']>0 || $bal_may[0]['balance_fee']>0 ) { ?><option value="3" <?php if($month1 == 2 ) {echo "selected";} ?>> QUARTER I </option> <?php } ?>
				
				<?php if($bal_sep[0]['balance_fee']>0 || $bal_jul[0]['balance_fee']>0 || $bal_aug[0]['balance_fee']>0 ) { ?><option value="6" <?php if($month1 == 5 ) {echo "selected";} ?>> QUARTER II </option> <?php } ?>

				<?php if($bal_dec[0]['balance_fee']>0 || $bal_oct[0]['balance_fee']>0 || $bal_nov[0]['balance_fee']>0 ) { ?><option value="9" <?php if($month1 == 8 ) {echo "selected";} ?>> QUARTER III </option> <?php } ?>
				
				<?php if($bal_mar[0]['balance_fee']>0 || $bal_jan[0]['balance_fee']>0 || $bal_feb[0]['balance_fee']>0) { ?><option value="12" <?php if($month1 == 11 ) {echo "selected";} ?>> QUARTER IV </option> <?php } ?>
			</select>
		</div>
		<label class="col-md-1 padding-0 mt-9" for="email">Select to<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
		<div class="col-sm-4">
			<select name="to_month" id="to_month" class="form-control">
				
				<?php if($bal_jun[0]['balance_fee']>0 || $bal_apr[0]['balance_fee']>0 || $bal_may[0]['balance_fee']>0 ) { ?><option value="3" <?php if($month1 == 2 ) {echo "selected";} ?>> QUARTER I </option> <?php } ?>
				
				<?php if($bal_sep[0]['balance_fee']>0 || $bal_jul[0]['balance_fee']>0 || $bal_aug[0]['balance_fee']>0 ) { ?><option value="6" <?php if($month1 == 5 ) {echo "selected";} ?>> QUARTER II </option> <?php } ?>

				<?php if($bal_dec[0]['balance_fee']>0 || $bal_oct[0]['balance_fee']>0 || $bal_nov[0]['balance_fee']>0 ) { ?><option value="9" <?php if($month1 == 8 ) {echo "selected";} ?>> QUARTER III </option> <?php } ?>
				
				<?php if($bal_mar[0]['balance_fee']>0 || $bal_jan[0]['balance_fee']>0 || $bal_feb[0]['balance_fee']>0) { ?><option value="12" <?php if($month1 == 11 ) {echo "selected";} ?>> QUARTER IV </option> <?php } ?>
			</select>
		</div>

	
	<?php } ?>
	
	
	
	<div class="col-sm-2">
	
		
			<input type="submit" name="submit" class="btn btn-success" value="Submit">
		
	
	
	
		</div>
		</div>
	
		
		<?php
		
		if($visible == 1)
		{
	$month1 = $this->data['month1'];
	$month2 = $this->data['month2'];
	$month = array('APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC', 'JAN', 'FEB', 'MAR');
	
	if($month1<$month2 or $month1==$month2)
	{
		for($i=$month1; $i<=$month2; $i++)
		{
			$m_range[]=$i;
		}
	}
	$m_name = array();
	foreach($m_range as $range)
	{
		if (array_key_exists($range, $month)) {
			$m_name[]=$month[$range];
		}
	}	
	$no_month = count($m_name);
	
	if(in_array('APR', $m_name, true))
	{
		$head1_apr  =  $this->data['student_detail'][0]['head1_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head1'];
		
		$head2_apr  =  $this->data['student_detail'][0]['head2_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head2'];
		
		$head3_apr  =  $this->data['student_detail'][0]['head3_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head3'];
		
		$head4_apr  =  $this->data['student_detail'][0]['head4_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head4'];
		
		$head5_apr  =  $this->data['student_detail'][0]['head5_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head5'];
		
		$head6_apr  =  $this->data['student_detail'][0]['head6_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head6'];
		
		$head7_apr  =  $this->data['student_detail'][0]['head7_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head7'];
		
		$head8_apr  =  $this->data['student_detail'][0]['head8_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head8'];
		
		$head9_apr  =  $this->data['student_detail'][0]['head9_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head9'];
		
		$head10_apr  =  $this->data['student_detail'][0]['head10_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head10'];
		
		$head11_apr  =  $this->data['student_detail'][0]['head11_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head11'];
		
		$head12_apr  =  $this->data['student_detail'][0]['head12_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head12'];
		
		$head13_apr  =  $this->data['student_detail'][0]['head13_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head13'];
		
		$head14_apr  =  $this->data['student_detail'][0]['head14_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head14'];
		
		$head15_apr  =  $this->data['student_detail'][0]['head15_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_head15'];
		
		$tp_apr  =  $this->data['student_detail'][0]['tp_apr'] - 	$this->data['student_fee_detail']['APRIL'][0]['sum_transport'];
		?>
		<input type='hidden' name='month_apr' value='APRIL'  />
		<input type='hidden' name='head1_apr' value='<?php echo $head1_apr; ?>'  />
		<input type='hidden' name='head2_apr' value='<?php echo $head2_apr; ?>'  />
		<input type='hidden' name='head3_apr' value='<?php echo $head3_apr; ?>'  />
		<input type='hidden' name='head4_apr' value='<?php echo $head4_apr; ?>'  />
		<input type='hidden' name='head5_apr' value='<?php echo $head5_apr; ?>'  />
		<input type='hidden' name='head6_apr' value='<?php echo $head6_apr; ?>'  />
		<input type='hidden' name='head7_apr' value='<?php echo $head7_apr; ?>'  />
		<input type='hidden' name='head8_apr' value='<?php echo $head8_apr; ?>'  />
		<input type='hidden' name='head9_apr' value='<?php echo $head9_apr; ?>'  />
		<input type='hidden' name='head10_apr' value='<?php echo $head10_apr; ?>'  />
		<input type='hidden' name='head11_apr' value='<?php echo $head11_apr; ?>'  />
		<input type='hidden' name='head12_apr' value='<?php echo $head12_apr; ?>'  />
		<input type='hidden' name='head13_apr' value='<?php echo $head13_apr; ?>'  />
		<input type='hidden' name='head14_apr' value='<?php echo $head14_apr; ?>'  />
		<input type='hidden' name='head15_apr' value='<?php echo $head15_apr; ?>'  />
		<input type='hidden' name='tp_apr' value='<?php echo $tp_apr; ?>'  />
		<?php
	}
	
	
	if(in_array('MAY', $m_name, true))
	{
		$head1_may  =  $this->data['student_detail'][0]['head1_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head1'];
		
		$head2_may  =  $this->data['student_detail'][0]['head2_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head2'];
		
		$head3_may  =  $this->data['student_detail'][0]['head3_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head3'];
		
		$head4_may  =  $this->data['student_detail'][0]['head4_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head4'];
		
		$head5_may  =  $this->data['student_detail'][0]['head5_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head5'];
		
		$head6_may  =  $this->data['student_detail'][0]['head6_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head6'];
		
		$head7_may  =  $this->data['student_detail'][0]['head7_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head7'];
		
		$head8_may  =  $this->data['student_detail'][0]['head8_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head8'];
		
		$head9_may  =  $this->data['student_detail'][0]['head9_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head9'];
		
		$head10_may  =  $this->data['student_detail'][0]['head10_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head10'];
		
		$head11_may  =  $this->data['student_detail'][0]['head11_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head11'];
		
		$head12_may  =  $this->data['student_detail'][0]['head12_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head12'];
		
		$head13_may  =  $this->data['student_detail'][0]['head13_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head13'];
		
		$head14_may  =  $this->data['student_detail'][0]['head14_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head14'];
		
		$head15_may  =  $this->data['student_detail'][0]['head15_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_head15'];
		
		$tp_may  =  $this->data['student_detail'][0]['tp_may'] - 	$this->data['student_fee_detail']['MAY'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_may' value='MAY'  />
		<input type='hidden' name='head1_may' value='<?php echo $head1_may; ?>'  />
		<input type='hidden' name='head2_may' value='<?php echo $head2_may; ?>'  />
		<input type='hidden' name='head3_may' value='<?php echo $head3_may; ?>'  />
		<input type='hidden' name='head4_may' value='<?php echo $head4_may; ?>'  />
		<input type='hidden' name='head5_may' value='<?php echo $head5_may; ?>'  />
		<input type='hidden' name='head6_may' value='<?php echo $head6_may; ?>'  />
		<input type='hidden' name='head7_may' value='<?php echo $head7_may; ?>'  />
		<input type='hidden' name='head8_may' value='<?php echo $head8_may; ?>'  />
		<input type='hidden' name='head9_may' value='<?php echo $head9_may; ?>'  />
		<input type='hidden' name='head10_may' value='<?php echo $head10_may; ?>'  />
		<input type='hidden' name='head11_may' value='<?php echo $head11_may; ?>'  />
		<input type='hidden' name='head12_may' value='<?php echo $head12_may; ?>'  />
		<input type='hidden' name='head13_may' value='<?php echo $head13_may; ?>'  />
		<input type='hidden' name='head14_may' value='<?php echo $head14_may; ?>'  />
		<input type='hidden' name='head15_may' value='<?php echo $head15_may; ?>'  />
		<input type='hidden' name='tp_may' value='<?php echo $tp_may; ?>'  />
		<?php
	}
	
	if(in_array('JUN', $m_name, true))
	{
		$head1_jun  =  $this->data['student_detail'][0]['head1_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head1'];
		
		$head2_jun  =  $this->data['student_detail'][0]['head2_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head2'];
		
		$head3_jun  =  $this->data['student_detail'][0]['head3_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head3'];
		
		$head4_jun  =  $this->data['student_detail'][0]['head4_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head4'];
		
		$head5_jun  =  $this->data['student_detail'][0]['head5_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head5'];
		
		$head6_jun  =  $this->data['student_detail'][0]['head6_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head6'];
		
		$head7_jun  =  $this->data['student_detail'][0]['head7_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head7'];
		
		$head8_jun  =  $this->data['student_detail'][0]['head8_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head8'];
		
		$head9_jun  =  $this->data['student_detail'][0]['head9_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head9'];
		
		$head10_jun  =  $this->data['student_detail'][0]['head10_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head10'];
		
		$head11_jun  =  $this->data['student_detail'][0]['head11_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head11'];
		
		$head12_jun  =  $this->data['student_detail'][0]['head12_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head12'];
		
		$head13_jun  =  $this->data['student_detail'][0]['head13_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head13'];
		
		$head14_jun  =  $this->data['student_detail'][0]['head14_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head14'];
		
		$head15_jun  =  $this->data['student_detail'][0]['head15_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_head15'];
		
		$tp_jun  =  $this->data['student_detail'][0]['tp_jun'] - 	$this->data['student_fee_detail']['JUNE'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_jun' value='JUNE'  />
		<input type='hidden' name='head1_jun' value='<?php echo $head1_jun; ?>'  />
		<input type='hidden' name='head2_jun' value='<?php echo $head2_jun; ?>'  />
		<input type='hidden' name='head3_jun' value='<?php echo $head3_jun; ?>'  />
		<input type='hidden' name='head4_jun' value='<?php echo $head4_jun; ?>'  />
		<input type='hidden' name='head5_jun' value='<?php echo $head5_jun; ?>'  />
		<input type='hidden' name='head6_jun' value='<?php echo $head6_jun; ?>'  />
		<input type='hidden' name='head7_jun' value='<?php echo $head7_jun; ?>'  />
		<input type='hidden' name='head8_jun' value='<?php echo $head8_jun; ?>'  />
		<input type='hidden' name='head9_jun' value='<?php echo $head9_jun; ?>'  />
		<input type='hidden' name='head10_jun' value='<?php echo $head10_jun; ?>'  />
		<input type='hidden' name='head11_jun' value='<?php echo $head11_jun; ?>'  />
		<input type='hidden' name='head12_jun' value='<?php echo $head12_jun; ?>'  />
		<input type='hidden' name='head13_jun' value='<?php echo $head13_jun; ?>'  />
		<input type='hidden' name='head14_jun' value='<?php echo $head14_jun; ?>'  />
		<input type='hidden' name='head15_jun' value='<?php echo $head15_jun; ?>'  />
		<input type='hidden' name='tp_jun' value='<?php echo $tp_jun; ?>'  />
		<?php
	}
	
	if(in_array('JUL', $m_name, true))
	{
		$head1_jul  =  $this->data['student_detail'][0]['head1_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head1'];
		
		$head2_jul  =  $this->data['student_detail'][0]['head2_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head2'];
		
		$head3_jul  =  $this->data['student_detail'][0]['head3_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head3'];
		
		$head4_jul  =  $this->data['student_detail'][0]['head4_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head4'];
		
		$head5_jul  =  $this->data['student_detail'][0]['head5_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head5'];
		
		$head6_jul  =  $this->data['student_detail'][0]['head6_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head6'];
		
		$head7_jul  =  $this->data['student_detail'][0]['head7_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head7'];
		
		$head8_jul  =  $this->data['student_detail'][0]['head8_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head8'];
		
		$head9_jul  =  $this->data['student_detail'][0]['head9_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head9'];
		
		$head10_jul  =  $this->data['student_detail'][0]['head10_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head10'];
		
		$head11_jul  =  $this->data['student_detail'][0]['head11_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head11'];
		
		$head12_jul  =  $this->data['student_detail'][0]['head12_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head12'];
		
		$head13_jul  =  $this->data['student_detail'][0]['head13_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head13'];
		
		$head14_jul  =  $this->data['student_detail'][0]['head14_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head14'];
		
		$head15_jul  =  $this->data['student_detail'][0]['head15_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_head15'];
		
		$tp_jul  =  $this->data['student_detail'][0]['tp_jul'] - 	$this->data['student_fee_detail']['JULY'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_jul' value='JULY'  />
		<input type='hidden' name='head1_jul' value='<?php echo $head1_jul; ?>'  />
		<input type='hidden' name='head2_jul' value='<?php echo $head2_jul; ?>'  />
		<input type='hidden' name='head3_jul' value='<?php echo $head3_jul; ?>'  />
		<input type='hidden' name='head4_jul' value='<?php echo $head4_jul; ?>'  />
		<input type='hidden' name='head5_jul' value='<?php echo $head5_jul; ?>'  />
		<input type='hidden' name='head6_jul' value='<?php echo $head6_jul; ?>'  />
		<input type='hidden' name='head7_jul' value='<?php echo $head7_jul; ?>'  />
		<input type='hidden' name='head8_jul' value='<?php echo $head8_jul; ?>'  />
		<input type='hidden' name='head9_jul' value='<?php echo $head9_jul; ?>'  />
		<input type='hidden' name='head10_jul' value='<?php echo $head10_jul; ?>'  />
		<input type='hidden' name='head11_jul' value='<?php echo $head11_jul; ?>'  />
		<input type='hidden' name='head12_jul' value='<?php echo $head12_jul; ?>'  />
		<input type='hidden' name='head13_jul' value='<?php echo $head13_jul; ?>'  />
		<input type='hidden' name='head14_jul' value='<?php echo $head14_jul; ?>'  />
		<input type='hidden' name='head15_jul' value='<?php echo $head15_jul; ?>'  />
		<input type='hidden' name='tp_jul' value='<?php echo $tp_jul; ?>'  />
		<?php
	}
	
	if(in_array('AUG', $m_name, true))
	{
		$head1_aug  =  $this->data['student_detail'][0]['head1_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head1'];
		
		$head2_aug  =  $this->data['student_detail'][0]['head2_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head2'];
		
		$head3_aug  =  $this->data['student_detail'][0]['head3_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head3'];
		
		$head4_aug  =  $this->data['student_detail'][0]['head4_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head4'];
		
		$head5_aug  =  $this->data['student_detail'][0]['head5_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head5'];
		
		$head6_aug  =  $this->data['student_detail'][0]['head6_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head6'];
		
		$head7_aug  =  $this->data['student_detail'][0]['head7_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head7'];
		
		$head8_aug  =  $this->data['student_detail'][0]['head8_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head8'];
		
		$head9_aug  =  $this->data['student_detail'][0]['head9_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head9'];
		
		$head10_aug  =  $this->data['student_detail'][0]['head10_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head10'];
		
		$head11_aug  =  $this->data['student_detail'][0]['head11_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head11'];
		
		$head12_aug  =  $this->data['student_detail'][0]['head12_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head12'];
		
		$head13_aug  =  $this->data['student_detail'][0]['head13_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head13'];
		
		$head14_aug  =  $this->data['student_detail'][0]['head14_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head14'];
		
		$head15_aug  =  $this->data['student_detail'][0]['head15_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_head15'];
		
		$tp_aug  =  $this->data['student_detail'][0]['tp_aug'] - 	$this->data['student_fee_detail']['AUGUST'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_aug' value='AUGUST'  />
		<input type='hidden' name='head1_aug' value='<?php echo $head1_aug; ?>'  />
		<input type='hidden' name='head2_aug' value='<?php echo $head2_aug; ?>'  />
		<input type='hidden' name='head3_aug' value='<?php echo $head3_aug; ?>'  />
		<input type='hidden' name='head4_aug' value='<?php echo $head4_aug; ?>'  />
		<input type='hidden' name='head5_aug' value='<?php echo $head5_aug; ?>'  />
		<input type='hidden' name='head6_aug' value='<?php echo $head6_aug; ?>'  />
		<input type='hidden' name='head7_aug' value='<?php echo $head7_aug; ?>'  />
		<input type='hidden' name='head8_aug' value='<?php echo $head8_aug; ?>'  />
		<input type='hidden' name='head9_aug' value='<?php echo $head9_aug; ?>'  />
		<input type='hidden' name='head10_aug' value='<?php echo $head10_aug; ?>'  />
		<input type='hidden' name='head11_aug' value='<?php echo $head11_aug; ?>'  />
		<input type='hidden' name='head12_aug' value='<?php echo $head12_aug; ?>'  />
		<input type='hidden' name='head13_aug' value='<?php echo $head13_aug; ?>'  />
		<input type='hidden' name='head14_aug' value='<?php echo $head14_aug; ?>'  />
		<input type='hidden' name='head15_aug' value='<?php echo $head15_aug; ?>'  />
		<input type='hidden' name='tp_aug' value='<?php echo $tp_aug; ?>'  />
		<?php
	}
		
	if(in_array('SEP', $m_name, true))
	{
		$head1_sep  =  $this->data['student_detail'][0]['head1_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head1'];
		
		$head2_sep  =  $this->data['student_detail'][0]['head2_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head2'];
		
		$head3_sep  =  $this->data['student_detail'][0]['head3_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head3'];
		
		$head4_sep  =  $this->data['student_detail'][0]['head4_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head4'];
		
		$head5_sep  =  $this->data['student_detail'][0]['head5_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head5'];
		
		$head6_sep  =  $this->data['student_detail'][0]['head6_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head6'];
		
		$head7_sep  =  $this->data['student_detail'][0]['head7_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head7'];
		
		$head8_sep  =  $this->data['student_detail'][0]['head8_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head8'];
		
		$head9_sep  =  $this->data['student_detail'][0]['head9_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head9'];
		
		$head10_sep  =  $this->data['student_detail'][0]['head10_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head10'];
		
		$head11_sep  =  $this->data['student_detail'][0]['head11_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head11'];
		
		$head12_sep  =  $this->data['student_detail'][0]['head12_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head12'];
		
		$head13_sep  =  $this->data['student_detail'][0]['head13_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head13'];
		
		$head14_sep  =  $this->data['student_detail'][0]['head14_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head14'];
		
		$head15_sep  =  $this->data['student_detail'][0]['head15_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_head15'];
		
		$tp_sep  =  $this->data['student_detail'][0]['tp_sep'] - 	$this->data['student_fee_detail']['SEPTEMBER'][0]['sum_transport'];
				?>
		<input type='hidden' name='month_sep' value='SEPTEMBER'  />
		<input type='hidden' name='head1_sep' value='<?php echo $head1_sep; ?>'  />
		<input type='hidden' name='head2_sep' value='<?php echo $head2_sep; ?>'  />
		<input type='hidden' name='head3_sep' value='<?php echo $head3_sep; ?>'  />
		<input type='hidden' name='head4_sep' value='<?php echo $head4_sep; ?>'  />
		<input type='hidden' name='head5_sep' value='<?php echo $head5_sep; ?>'  />
		<input type='hidden' name='head6_sep' value='<?php echo $head6_sep; ?>'  />
		<input type='hidden' name='head7_sep' value='<?php echo $head7_sep; ?>'  />
		<input type='hidden' name='head8_sep' value='<?php echo $head8_sep; ?>'  />
		<input type='hidden' name='head9_sep' value='<?php echo $head9_sep; ?>'  />
		<input type='hidden' name='head10_sep' value='<?php echo $head10_sep; ?>'  />
		<input type='hidden' name='head11_sep' value='<?php echo $head11_sep; ?>'  />
		<input type='hidden' name='head12_sep' value='<?php echo $head12_sep; ?>'  />
		<input type='hidden' name='head13_sep' value='<?php echo $head13_sep; ?>'  />
		<input type='hidden' name='head14_sep' value='<?php echo $head14_sep; ?>'  />
		<input type='hidden' name='head15_sep' value='<?php echo $head15_sep; ?>'  />
		<input type='hidden' name='tp_sep' value='<?php echo $tp_sep; ?>'  />
		<?php
	}

	if(in_array('OCT', $m_name, true))
	{
		$head1_oct  =  $this->data['student_detail'][0]['head1_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head1'];
		
		$head2_oct  =  $this->data['student_detail'][0]['head2_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head2'];
		
		$head3_oct  =  $this->data['student_detail'][0]['head3_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head3'];
		
		$head4_oct  =  $this->data['student_detail'][0]['head4_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head4'];
		
		$head5_oct  =  $this->data['student_detail'][0]['head5_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head5'];
		
		$head6_oct  =  $this->data['student_detail'][0]['head6_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head6'];
		
		$head7_oct  =  $this->data['student_detail'][0]['head7_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head7'];
		
		$head8_oct  =  $this->data['student_detail'][0]['head8_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head8'];
		
		$head9_oct  =  $this->data['student_detail'][0]['head9_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head9'];
		
		$head10_oct  =  $this->data['student_detail'][0]['head10_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head10'];
		
		$head11_oct  =  $this->data['student_detail'][0]['head11_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head11'];
		
		$head12_oct  =  $this->data['student_detail'][0]['head12_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head12'];
		
		$head13_oct  =  $this->data['student_detail'][0]['head13_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head13'];
		
		$head14_oct  =  $this->data['student_detail'][0]['head14_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head14'];
		
		$head15_oct  =  $this->data['student_detail'][0]['head15_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_head15'];
		
		$tp_oct  =  $this->data['student_detail'][0]['tp_oct'] - 	$this->data['student_fee_detail']['OCTOBER'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_oct' value='OCTOBER'  />
		<input type='hidden' name='head1_oct' value='<?php echo $head1_oct; ?>'  />
		<input type='hidden' name='head2_oct' value='<?php echo $head2_oct; ?>'  />
		<input type='hidden' name='head3_oct' value='<?php echo $head3_oct; ?>'  />
		<input type='hidden' name='head4_oct' value='<?php echo $head4_oct; ?>'  />
		<input type='hidden' name='head5_oct' value='<?php echo $head5_oct; ?>'  />
		<input type='hidden' name='head6_oct' value='<?php echo $head6_oct; ?>'  />
		<input type='hidden' name='head7_oct' value='<?php echo $head7_oct; ?>'  />
		<input type='hidden' name='head8_oct' value='<?php echo $head8_oct; ?>'  />
		<input type='hidden' name='head9_oct' value='<?php echo $head9_oct; ?>'  />
		<input type='hidden' name='head10_oct' value='<?php echo $head10_oct; ?>'  />
		<input type='hidden' name='head11_oct' value='<?php echo $head11_oct; ?>'  />
		<input type='hidden' name='head12_oct' value='<?php echo $head12_oct; ?>'  />
		<input type='hidden' name='head13_oct' value='<?php echo $head13_oct; ?>'  />
		<input type='hidden' name='head14_oct' value='<?php echo $head14_oct; ?>'  />
		<input type='hidden' name='head15_oct' value='<?php echo $head15_oct; ?>'  />
		<input type='hidden' name='tp_oct' value='<?php echo $tp_oct; ?>'  />
		<?php
	}	
		
	if(in_array('NOV', $m_name, true))
	{
		$head1_nov  =  $this->data['student_detail'][0]['head1_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head1'];
		
		$head2_nov  =  $this->data['student_detail'][0]['head2_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head2'];
		
		$head3_nov  =  $this->data['student_detail'][0]['head3_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head3'];
		
		$head4_nov  =  $this->data['student_detail'][0]['head4_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head4'];
		
		$head5_nov  =  $this->data['student_detail'][0]['head5_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head5'];
		
		$head6_nov  =  $this->data['student_detail'][0]['head6_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head6'];
		
		$head7_nov  =  $this->data['student_detail'][0]['head7_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head7'];
		
		$head8_nov  =  $this->data['student_detail'][0]['head8_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head8'];
		
		$head9_nov  =  $this->data['student_detail'][0]['head9_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head9'];
		
		$head10_nov  =  $this->data['student_detail'][0]['head10_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head10'];
		
		$head11_nov  =  $this->data['student_detail'][0]['head11_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head11'];
		
		$head12_nov  =  $this->data['student_detail'][0]['head12_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head12'];
		
		$head13_nov  =  $this->data['student_detail'][0]['head13_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head13'];
		
		$head14_nov  =  $this->data['student_detail'][0]['head14_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head14'];
		
		$head15_nov  =  $this->data['student_detail'][0]['head15_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_head15'];
		
		$tp_nov  =  $this->data['student_detail'][0]['tp_nov'] - 	$this->data['student_fee_detail']['NOVEMBER'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_nov' value='NOVEMBER'  />
		<input type='hidden' name='head1_nov' value='<?php echo $head1_nov; ?>'  />
		<input type='hidden' name='head2_nov' value='<?php echo $head2_nov; ?>'  />
		<input type='hidden' name='head3_nov' value='<?php echo $head3_nov; ?>'  />
		<input type='hidden' name='head4_nov' value='<?php echo $head4_nov; ?>'  />
		<input type='hidden' name='head5_nov' value='<?php echo $head5_nov; ?>'  />
		<input type='hidden' name='head6_nov' value='<?php echo $head6_nov; ?>'  />
		<input type='hidden' name='head7_nov' value='<?php echo $head7_nov; ?>'  />
		<input type='hidden' name='head8_nov' value='<?php echo $head8_nov; ?>'  />
		<input type='hidden' name='head9_nov' value='<?php echo $head9_nov; ?>'  />
		<input type='hidden' name='head10_nov' value='<?php echo $head10_nov; ?>'  />
		<input type='hidden' name='head11_nov' value='<?php echo $head11_nov; ?>'  />
		<input type='hidden' name='head12_nov' value='<?php echo $head12_nov; ?>'  />
		<input type='hidden' name='head13_nov' value='<?php echo $head13_nov; ?>'  />
		<input type='hidden' name='head14_nov' value='<?php echo $head14_nov; ?>'  />
		<input type='hidden' name='head15_nov' value='<?php echo $head15_nov; ?>'  />
		<input type='hidden' name='tp_nov' value='<?php echo $tp_nov; ?>'  />
		<?php
	}	
	
	if(in_array('DEC', $m_name, true))
	{
		$head1_dec  =  $this->data['student_detail'][0]['head1_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head1'];
		
		$head2_dec  =  $this->data['student_detail'][0]['head2_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head2'];
		
		$head3_dec  =  $this->data['student_detail'][0]['head3_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head3'];
		
		$head4_dec  =  $this->data['student_detail'][0]['head4_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head4'];
		
		$head5_dec  =  $this->data['student_detail'][0]['head5_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head5'];
		
		$head6_dec  =  $this->data['student_detail'][0]['head6_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head6'];
		
		$head7_dec  =  $this->data['student_detail'][0]['head7_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head7'];
		
		$head8_dec  =  $this->data['student_detail'][0]['head8_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head8'];
		
		$head9_dec  =  $this->data['student_detail'][0]['head9_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head9'];
		
		$head10_dec  =  $this->data['student_detail'][0]['head10_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head10'];
		
		$head11_dec  =  $this->data['student_detail'][0]['head11_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head11'];
		
		$head12_dec  =  $this->data['student_detail'][0]['head12_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head12'];
		
		$head13_dec  =  $this->data['student_detail'][0]['head13_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head13'];
		
		$head14_dec  =  $this->data['student_detail'][0]['head14_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head14'];
		
		$head15_dec  =  $this->data['student_detail'][0]['head15_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_head15'];
		
		$tp_dec  =  $this->data['student_detail'][0]['tp_dec'] - 	$this->data['student_fee_detail']['DECEMBER'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_dec' value='DECEMBER'  />
		<input type='hidden' name='head1_dec' value='<?php echo $head1_dec; ?>'  />
		<input type='hidden' name='head2_dec' value='<?php echo $head2_dec; ?>'  />
		<input type='hidden' name='head3_dec' value='<?php echo $head3_dec; ?>'  />
		<input type='hidden' name='head4_dec' value='<?php echo $head4_dec; ?>'  />
		<input type='hidden' name='head5_dec' value='<?php echo $head5_dec; ?>'  />
		<input type='hidden' name='head6_dec' value='<?php echo $head6_dec; ?>'  />
		<input type='hidden' name='head7_dec' value='<?php echo $head7_dec; ?>'  />
		<input type='hidden' name='head8_dec' value='<?php echo $head8_dec; ?>'  />
		<input type='hidden' name='head9_dec' value='<?php echo $head9_dec; ?>'  />
		<input type='hidden' name='head10_dec' value='<?php echo $head10_dec; ?>'  />
		<input type='hidden' name='head11_dec' value='<?php echo $head11_dec; ?>'  />
		<input type='hidden' name='head12_dec' value='<?php echo $head12_dec; ?>'  />
		<input type='hidden' name='head13_dec' value='<?php echo $head13_dec; ?>'  />
		<input type='hidden' name='head14_dec' value='<?php echo $head14_dec; ?>'  />
		<input type='hidden' name='head15_dec' value='<?php echo $head15_dec; ?>'  />
		<input type='hidden' name='tp_dec' value='<?php echo $tp_dec; ?>'  />
		<?php
	}	
	
	
	if(in_array('JAN', $m_name, true))
	{
		$head1_jan  =  $this->data['student_detail'][0]['head1_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head1'];
		
		$head2_jan  =  $this->data['student_detail'][0]['head2_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head2'];
		
		$head3_jan  =  $this->data['student_detail'][0]['head3_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head3'];
		
		$head4_jan  =  $this->data['student_detail'][0]['head4_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head4'];
		
		$head5_jan  =  $this->data['student_detail'][0]['head5_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head5'];
		
		$head6_jan  =  $this->data['student_detail'][0]['head6_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head6'];
		
		$head7_jan  =  $this->data['student_detail'][0]['head7_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head7'];
		
		$head8_jan  =  $this->data['student_detail'][0]['head8_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head8'];
		
		$head9_jan  =  $this->data['student_detail'][0]['head9_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head9'];
		
		$head10_jan  =  $this->data['student_detail'][0]['head10_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head10'];
		
		$head11_jan  =  $this->data['student_detail'][0]['head11_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head11'];
		
		$head12_jan  =  $this->data['student_detail'][0]['head12_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head12'];
		
		$head13_jan  =  $this->data['student_detail'][0]['head13_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head13'];
		
		$head14_jan  =  $this->data['student_detail'][0]['head14_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head14'];
		
		$head15_jan  =  $this->data['student_detail'][0]['head15_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_head15'];
		
		$tp_jan  =  $this->data['student_detail'][0]['tp_jan'] - 	$this->data['student_fee_detail']['JANUARY'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_jan' value='JANUARY'  />
		<input type='hidden' name='head1_jan' value='<?php echo $head1_jan; ?>'  />
		<input type='hidden' name='head2_jan' value='<?php echo $head2_jan; ?>'  />
		<input type='hidden' name='head3_jan' value='<?php echo $head3_jan; ?>'  />
		<input type='hidden' name='head4_jan' value='<?php echo $head4_jan; ?>'  />
		<input type='hidden' name='head5_jan' value='<?php echo $head5_jan; ?>'  />
		<input type='hidden' name='head6_jan' value='<?php echo $head6_jan; ?>'  />
		<input type='hidden' name='head7_jan' value='<?php echo $head7_jan; ?>'  />
		<input type='hidden' name='head8_jan' value='<?php echo $head8_jan; ?>'  />
		<input type='hidden' name='head9_jan' value='<?php echo $head9_jan; ?>'  />
		<input type='hidden' name='head10_jan' value='<?php echo $head10_jan; ?>'  />
		<input type='hidden' name='head11_jan' value='<?php echo $head11_jan; ?>'  />
		<input type='hidden' name='head12_jan' value='<?php echo $head12_jan; ?>'  />
		<input type='hidden' name='head13_jan' value='<?php echo $head13_jan; ?>'  />
		<input type='hidden' name='head14_jan' value='<?php echo $head14_jan; ?>'  />
		<input type='hidden' name='head15_jan' value='<?php echo $head15_jan; ?>'  />
		<input type='hidden' name='tp_jan' value='<?php echo $tp_jan; ?>'  />
		<?php
	}
	
	
	if(in_array('FEB', $m_name, true))
	{
		$head1_feb  =  $this->data['student_detail'][0]['head1_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head1'];
		
		$head2_feb  =  $this->data['student_detail'][0]['head2_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head2'];
		
		$head3_feb  =  $this->data['student_detail'][0]['head3_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head3'];
		
		$head4_feb  =  $this->data['student_detail'][0]['head4_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head4'];
		
		$head5_feb  =  $this->data['student_detail'][0]['head5_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head5'];
		
		$head6_feb  =  $this->data['student_detail'][0]['head6_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head6'];
		
		$head7_feb  =  $this->data['student_detail'][0]['head7_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head7'];
		
		$head8_feb  =  $this->data['student_detail'][0]['head8_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head8'];
		
		$head9_feb  =  $this->data['student_detail'][0]['head9_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head9'];
		
		$head10_feb  =  $this->data['student_detail'][0]['head10_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head10'];
		
		$head11_feb  =  $this->data['student_detail'][0]['head11_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head11'];
		
		$head12_feb  =  $this->data['student_detail'][0]['head12_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head12'];
		
		$head13_feb  =  $this->data['student_detail'][0]['head13_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head13'];
		
		$head14_feb  =  $this->data['student_detail'][0]['head14_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head14'];
		
		$head15_feb  =  $this->data['student_detail'][0]['head15_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_head15'];
		
		$tp_feb  =  $this->data['student_detail'][0]['tp_feb'] - 	$this->data['student_fee_detail']['FEBURARY'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_feb' value='FEBURARY'  />
		<input type='hidden' name='head1_feb' value='<?php echo $head1_feb; ?>'  />
		<input type='hidden' name='head2_feb' value='<?php echo $head2_feb; ?>'  />
		<input type='hidden' name='head3_feb' value='<?php echo $head3_feb; ?>'  />
		<input type='hidden' name='head4_feb' value='<?php echo $head4_feb; ?>'  />
		<input type='hidden' name='head5_feb' value='<?php echo $head5_feb; ?>'  />
		<input type='hidden' name='head6_feb' value='<?php echo $head6_feb; ?>'  />
		<input type='hidden' name='head7_feb' value='<?php echo $head7_feb; ?>'  />
		<input type='hidden' name='head8_feb' value='<?php echo $head8_feb; ?>'  />
		<input type='hidden' name='head9_feb' value='<?php echo $head9_feb; ?>'  />
		<input type='hidden' name='head10_feb' value='<?php echo $head10_feb; ?>'  />
		<input type='hidden' name='head11_feb' value='<?php echo $head11_feb; ?>'  />
		<input type='hidden' name='head12_feb' value='<?php echo $head12_feb; ?>'  />
		<input type='hidden' name='head13_feb' value='<?php echo $head13_feb; ?>'  />
		<input type='hidden' name='head14_feb' value='<?php echo $head14_feb; ?>'  />
		<input type='hidden' name='head15_feb' value='<?php echo $head15_feb; ?>'  />
		<input type='hidden' name='tp_feb' value='<?php echo $tp_feb; ?>'  />
		<?php
	}
	
	
	if(in_array('MAR', $m_name, true))
	{
		$head1_mar  =  $this->data['student_detail'][0]['head1_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head1'];
		
		$head2_mar  =  $this->data['student_detail'][0]['head2_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head2'];
		
		$head3_mar  =  $this->data['student_detail'][0]['head3_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head3'];
		
		$head4_mar  =  $this->data['student_detail'][0]['head4_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head4'];
		
		$head5_mar  =  $this->data['student_detail'][0]['head5_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head5'];
		
		$head6_mar  =  $this->data['student_detail'][0]['head6_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head6'];
		
		$head7_mar  =  $this->data['student_detail'][0]['head7_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head7'];
		
		$head8_mar  =  $this->data['student_detail'][0]['head8_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head8'];
		
		$head9_mar  =  $this->data['student_detail'][0]['head9_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head9'];
		
		$head10_mar  =  $this->data['student_detail'][0]['head10_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head10'];
		
		$head11_mar  =  $this->data['student_detail'][0]['head11_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head11'];
		
		$head12_mar  =  $this->data['student_detail'][0]['head12_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head12'];
		
		$head13_mar  =  $this->data['student_detail'][0]['head13_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head13'];
		
		$head14_mar  =  $this->data['student_detail'][0]['head14_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head14'];
		
		$head15_mar  =  $this->data['student_detail'][0]['head15_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_head15'];
		
		$tp_mar  =  $this->data['student_detail'][0]['tp_mar'] - 	$this->data['student_fee_detail']['MARCH'][0]['sum_transport'];
		
				?>
		<input type='hidden' name='month_mar' value='MARCH'  />
		<input type='hidden' name='head1_mar' value='<?php echo $head1_mar; ?>'  />
		<input type='hidden' name='head2_mar' value='<?php echo $head2_mar; ?>'  />
		<input type='hidden' name='head3_mar' value='<?php echo $head3_mar; ?>'  />
		<input type='hidden' name='head4_mar' value='<?php echo $head4_mar; ?>'  />
		<input type='hidden' name='head5_mar' value='<?php echo $head5_mar; ?>'  />
		<input type='hidden' name='head6_mar' value='<?php echo $head6_mar; ?>'  />
		<input type='hidden' name='head7_mar' value='<?php echo $head7_mar; ?>'  />
		<input type='hidden' name='head8_mar' value='<?php echo $head8_mar; ?>'  />
		<input type='hidden' name='head9_mar' value='<?php echo $head9_mar; ?>'  />
		<input type='hidden' name='head10_mar' value='<?php echo $head10_mar; ?>'  />
		<input type='hidden' name='head11_mar' value='<?php echo $head11_mar; ?>'  />
		<input type='hidden' name='head12_mar' value='<?php echo $head12_mar; ?>'  />
		<input type='hidden' name='head13_mar' value='<?php echo $head13_mar; ?>'  />
		<input type='hidden' name='head14_mar' value='<?php echo $head14_mar; ?>'  />
		<input type='hidden' name='head15_mar' value='<?php echo $head15_mar; ?>'  />
		<input type='hidden' name='tp_mar' value='<?php echo $tp_mar; ?>'  />
		<?php
	}
				// echo '<pre>';
				// print_r($this->data);
				// echo '</pre>';
				
		$cheque_bounce = $this->data['student_detail'][0]['cheque_bounce_amt'];
				
		?>
		<input type='hidden' name='cheque_bounce' value='<?php echo $cheque_bounce; ?>'  />
		<div class="form-group">
		<?php if($fee_types[0]['head1'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head1']  ?>
			<br/>
			<?php echo $ttl_head1 =  $head1_apr + $head1_may + $head1_jun + $head1_jul + $head1_aug + $head1_sep + $head1_oct + $head1_nov + $head1_dec + $head1_jan + $head1_feb + $head1_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		<?php if($fee_types[0]['head2'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head2']  ?>
			<br/>
			<?php echo $ttl_head2 =  $head2_apr + $head2_may + $head2_jun + $head2_jul + $head2_aug + $head2_sep + $head2_oct + $head2_nov + $head2_dec + $head2_jan + $head2_feb + $head2_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		<?php if($fee_types[0]['head3'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head3']  ?>
			<br/>
			<?php echo  $ttl_head3 =  $head3_apr + $head3_may + $head3_jun + $head3_jul + $head3_aug + $head3_sep + $head3_oct + $head3_nov + $head3_dec + $head3_jan + $head3_feb + $head3_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		
		<?php if($fee_types[0]['head4'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head4']  ?>
			<br/>
			<?php echo $ttl_head4 =  $head4_apr + $head4_may + $head4_jun + $head4_jul + $head4_aug + $head4_sep + $head4_oct + $head4_nov + $head4_dec + $head4_jan + $head4_feb + $head4_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		<?php if($fee_types[0]['head5'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head5']  ?>
			<br/>
			<?php echo $ttl_head5 =  $head5_apr + $head5_may + $head5_jun + $head5_jul + $head5_aug + $head5_sep + $head5_oct + $head5_nov + $head5_dec + $head5_jan + $head5_feb + $head5_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		<?php if($fee_types[0]['head6'] != null ) { ?>
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head6']  ?>
			<br/>
			<?php echo $ttl_head6 =  $head6_apr + $head6_may + $head6_jun + $head6_jul + $head6_aug + $head6_sep + $head6_oct + $head6_nov + $head6_dec + $head6_jan + $head6_feb + $head6_mar;  ?>
			</label>
		
			</div>	
		
		<?php } ?>
		
		<?php if($fee_types[0]['head7'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head7']  ?>
			<br/>
			<?php echo $ttl_head7 =  $head7_apr + $head7_may + $head7_jun + $head7_jul + $head7_aug + $head7_sep + $head7_oct + $head7_nov + $head7_dec + $head7_jan + $head7_feb + $head7_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head8'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head8']  ?>
			<br/>
			<?php echo $ttl_head8 =  $head8_apr + $head8_may + $head8_jun + $head8_jul + $head8_aug + $head8_sep + $head8_oct + $head8_nov + $head8_dec + $head8_jan + $head8_feb + $head8_mar;  ?>
			</label>

			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head9'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head9']  ?>
			<br/>
			<?php echo $ttl_head9 =  $head9_apr + $head9_may + $head9_jun + $head9_jul + $head9_aug + $head9_sep + $head9_oct + $head9_nov + $head9_dec + $head9_jan + $head9_feb + $head9_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
			
		<?php if($fee_types[0]['head10'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head10']  ?>
			<br/>
			<?php echo $ttl_head10 =  $head10_apr + $head10_may + $head10_jun + $head10_jul + $head10_aug + $head10_sep + $head10_oct + $head10_nov + $head10_dec + $head10_jan + $head10_feb + $head10_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		
		<?php if($fee_types[0]['head11'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head11']  ?>
			<br/>
			<?php echo $ttl_head11 =  $head11_apr + $head11_may + $head11_jun + $head11_jul + $head11_aug + $head11_sep + $head11_oct + $head11_nov + $head11_dec + $head11_jan + $head11_feb + $head11_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head12'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head12']  ?>
			<br/>
			<?php echo $ttl_head12 =  $head12_apr + $head12_may + $head12_jun + $head12_jul + $head12_aug + $head12_sep + $head12_oct + $head12_nov + $head12_dec + $head12_jan + $head12_feb + $head12_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head13'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head13']  ?>
			<br/>
			<?php echo $ttl_head13 =  $head13_apr + $head13_may + $head13_jun + $head13_jul + $head13_aug + $head13_sep + $head13_oct + $head13_nov + $head13_dec + $head13_jan + $head13_feb + $head13_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head14'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head14']  ?>
			<br/>
			<?php echo $ttl_head14 =  $head14_apr + $head14_may + $head14_jun + $head14_jul + $head14_aug + $head14_sep + $head14_oct + $head14_nov + $head14_dec + $head14_jan + $head14_feb + $head14_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['head15'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['head15']  ?>
			<br/>
			<?php echo $ttl_head15 =  $head15_apr + $head15_may + $head15_jun + $head15_jul + $head15_aug + $head15_sep + $head15_oct + $head15_nov + $head15_dec + $head15_jan + $head15_feb + $head15_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		<?php if($fee_types[0]['transport'] != null ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email"><?php echo $fee_types[0]['transport']  ?>
			<br/>
			<?php echo $ttl_tp =  $tp_apr + $tp_may + $tp_jun + $tp_jul + $tp_aug + $tp_sep + $tp_oct + $tp_nov + $tp_dec + $tp_jan + $tp_feb + $tp_mar;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
			<?php if($cheque_bounce>0 ) { ?>
		
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email">Cheque Bounce
			<br/>
			<?php echo $cheque_bounce;  ?>
			</label>
	
			</div>	
	
		<?php } ?>
		
		
		</div>
	
		<div class="form-group">
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email">Total
			<br/>
			<input type ="hidden" name = "total"  id ="total" value =<?php echo $ttl_head1 + $ttl_head2 + $ttl_head3 + $ttl_head4 + $ttl_head5 + $ttl_head6 + $ttl_head7 + $ttl_head8 + $ttl_head9 + $ttl_head10 + $ttl_head11 + $ttl_head12 + $ttl_head13 + $ttl_head14 + $ttl_head15 + $ttl_tp + $cheque_bounce;  ?> >
			
			<?php echo $ttl_head1 + $ttl_head2 + $ttl_head3 + $ttl_head4 + $ttl_head5 + $ttl_head6 + $ttl_head7 + $ttl_head8 + $ttl_head9 + $ttl_head10 + $ttl_head11 + $ttl_head12 + $ttl_head13 + $ttl_head14 + $ttl_head15 + $ttl_tp + $cheque_bounce;  ?>
			</label>
	
			</div>	
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email">Discount</label><br/>
			<input class="col-md-3 padding-0 mt-9"  type = "text" id="discount" name ="discount" value ="0">
	
			</div>	
			
			<div class = "col-sm-3 ">
			<label class="col-md-4 padding-0 mt-9" for="email">Paid Fees<br>
			<span class="col-md-3 padding-0 mt-9" style="color:black;" type = "text" id="total_payable" name ="total_payable" ><?php echo $ttl_head1 + $ttl_head2 + $ttl_head3 + $ttl_head4 + $ttl_head5 + $ttl_head6 + $ttl_head7 + $ttl_head8 + $ttl_head9 + $ttl_head10 + $ttl_head11 + $ttl_head12 + $ttl_head13 + $ttl_head14 + $ttl_head15 + $ttl_tp + $cheque_bounce;  ?></span>
			</label>
			</div>
			
			
			<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email">Mode </label>
			<br/>
				<select name="mode_name" id="mode_name" class="form-control">
				<?php
				foreach($pay_mode as $row){ 
					
						echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
				}?>
				</select>
				
		
			</div>
			
			
		</div>
		
		
		<div class="form-group">
			<div class = "col-sm-9">
				<label >Remarks</label>
				<input type ="text" name = "remarks" style="width: 90%;">
			</div>
			
		</div>
		
		
		<div class="form-group" id = "mode_details" >
			<div class = "col-sm-3 ">
				<label >Cheque/DD No.</label>
				<input type="text" name="cheque_name" id="chq_no" class="unum" value="" />
			</div>
			<div class = "col-sm-3 ">
				<label >Bank Name</label>
				<select name="bank_name" id="bank_name" class="form-control">
				<option value =""> -- Select Bank -- </option>
				<?php
				foreach($bank_name as $row){ 
					
						echo '<option value="'.$row['id'].'">'.$row['bank_name'].'</option>';
				}?>
				</select>
				
			</div>
			
				<div class = "col-sm-3 ">
				<label >Date</label><br>
				 <div class="input-group">
					<input type="text" name="chq_date" id="chq_date" value="" >
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chq_date', 'chq_date')" id="chq_date" title="click to change date" /></span>
					
					</div>
				
				</div>
			
		</div>
		
		
		<div class="form-group" >
			<label class="col-md-12 padding-0 mt-9" for="email">
				<input type="submit" name="submit_fee" class="btn btn-success" value="Deposit">
			</label>
		</div>
		
		
	
		
	
	
	
	</form>
	
		<?php } ?>
	</div>
</div>
	

<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
$('#add_fee_stu input').keyup(function(event) {
	debugger;
	var total = document.getElementById('total').value;
	var discount = document.getElementById('discount').value;
	
	
	var total_payable;
	if(parseInt(total)> parseInt(discount))
	{
		total_payable = parseInt(total) - parseInt(discount);
		document.getElementById('total_payable').innerHTML = total_payable;
	}
	else
	{
		
		document.getElementById('total_payable').innerHTML = total;
		
	}
});
	
	</script>
	
<script>

$( document ).ready(function() {
     $('#mode_details').hide();
});


	$('#mode_name').change (function ()
	{
		var mode = $("#mode_name option:selected").text();
		if(mode != 'Cash')
		{
			$('#mode_details').show();
			$("#chq_no").attr('required',true);
			$("#bank_name").attr('required',true);
			$("#chq_date").attr('required',true);
		}
		else
		{
			$('#mode_details').hide();
			$("#chq_no").attr('required',false);
			$("#bank_name").attr('required',false);
			$("#chq_date").attr('required',false);
		}
		
	});
	
	
	$('#to_month').change(function(){
		debugger;
		var to_month = $("#to_month option:selected").val();
		var from_month = $("#from_month option:selected").val();
		
		if(parseInt(from_month) > parseInt(to_month))
		{
			alert("Please select To month greater then From month ");
			$("#to_month").val(0);
			$("#from_month").val(0);
		}
	});
</script>

