<?php
$this->load->view('common/header');
error_reporting(1);

?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" method="post" id="add_fee" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
		
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">

            
            <tr >
                <td style="padding: 0px" ><label>Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left" style="padding: 0px"> 
                    <select class="form-control" name="academicYearId">
                        <option value="">Select Academic Year</option>
						<?php
						if (!empty($acedemicYears)) {
							for ($i = 0; $i < count($acedemicYears); $i++) {
								$sel = '';
								if ($arrRecord['academicYearId'] == $acedemicYears[$i]['id'])
									$sel = ' selected="selected"';

								echo '<option' . $sel . ' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
							}
						}
						?>
                    </select>

                </td>
				
				 <td><label>Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control"  name="class_id">
					  <option value="">Select Class</option>
					<?php
					
					if (!empty($class)) {
						for ($i = 0; $i < count($class); $i++) {
							$sel = '';
							if ($arrRecord['class_id'] == $class[$i]['id'])
							$sel = ' selected="selected"';
							
							echo '<option' . $sel . ' value="' . $class[$i]['id'] . '">' . $class[$i]['name'] . '</option>';
						}
					}
					?>
										</select>

                </td>
				
				
				 <td><label>NEW/OLD<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control"  name="new_old">
						<option value="">Select</option>
						<option value="new" <?php if($arrRecord['new_old'] == 'new') {echo "selected";} ?> >NEW</option>
						<option value="old" <?php if($arrRecord['new_old'] == 'old') {echo "selected";} ?>>OLD</option>
					</select>

                </td>
            </tr> 
           

 
           



            <tr><td> </td>
                <td>
                    <?php
                    if(check_module_action_access($actionLists, 'conf/add_fee')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/add_fee/" class="cancelButton btn btn-grey">Reset</a>
                    <?php } 
                    ?>
					<input type="submit" name="submit" class="btn btn-success" value="Submit">
            </tr>

        </table></div>
		
		
		<table class ="table ">
			<tr>
				<td>Head/Month 
				<input type="hidden" name = "id" value = "<?php echo $class_fee[0]['id']; ?>"  >
				</td>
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
				
			</tr>
			
			<?php if($fee_types[0]['head1'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head1']; ?></td>
				<td><input type="text" name = "head1_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_apr']; ?>"  ></td>
				<td><input type="text" name = "head1_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_may']; ?>"  ></td>
				<td><input type="text" name = "head1_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_jun']; ?>"  ></td>
				<td><input type="text" name = "head1_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_jul']; ?>"  ></td>
				<td><input type="text" name = "head1_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_aug']; ?>"  ></td>
				<td><input type="text" name = "head1_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_sep']; ?>"  ></td>
				<td><input type="text" name = "head1_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_oct']; ?>"  ></td>
				<td><input type="text" name = "head1_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_nov']; ?>"  ></td>
				<td><input type="text" name = "head1_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_dec']; ?>"  ></td>
				<td><input type="text" name = "head1_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_jan']; ?>"  ></td>
				<td><input type="text" name = "head1_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_feb']; ?>"  ></td>
				<td><input type="text" name = "head1_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head1_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head2'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head2']; ?></td>
				<td><input type="text" name = "head2_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_apr']; ?>"  ></td>
				<td><input type="text" name = "head2_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_may']; ?>"  ></td>
				<td><input type="text" name = "head2_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_jun']; ?>"  ></td>
				<td><input type="text" name = "head2_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_jul']; ?>"  ></td>
				<td><input type="text" name = "head2_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_aug']; ?>"  ></td>
				<td><input type="text" name = "head2_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_sep']; ?>"  ></td>
				<td><input type="text" name = "head2_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_oct']; ?>"  ></td>
				<td><input type="text" name = "head2_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_nov']; ?>"  ></td>
				<td><input type="text" name = "head2_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_dec']; ?>"  ></td>
				<td><input type="text" name = "head2_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_jan']; ?>"  ></td>
				<td><input type="text" name = "head2_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_feb']; ?>"  ></td>
				<td><input type="text" name = "head2_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head2_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head3'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head3']; ?></td>
				<td><input type="text" name = "head3_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_apr']; ?>"  ></td>
				<td><input type="text" name = "head3_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_may']; ?>"  ></td>
				<td><input type="text" name = "head3_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_jun']; ?>"  ></td>
				<td><input type="text" name = "head3_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_jul']; ?>"  ></td>
				<td><input type="text" name = "head3_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_aug']; ?>"  ></td>
				<td><input type="text" name = "head3_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_sep']; ?>"  ></td>
				<td><input type="text" name = "head3_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_oct']; ?>"  ></td>
				<td><input type="text" name = "head3_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_nov']; ?>"  ></td>
				<td><input type="text" name = "head3_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_dec']; ?>"  ></td>
				<td><input type="text" name = "head3_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_jan']; ?>"  ></td>
				<td><input type="text" name = "head3_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_feb']; ?>"  ></td>
				<td><input type="text" name = "head3_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head3_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head4'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head4']; ?></td>
				<td><input type="text" name = "head4_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_apr']; ?>"  ></td>
				<td><input type="text" name = "head4_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_may']; ?>"  ></td>
				<td><input type="text" name = "head4_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_jun']; ?>"  ></td>
				<td><input type="text" name = "head4_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_jul']; ?>"  ></td>
				<td><input type="text" name = "head4_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_aug']; ?>"  ></td>
				<td><input type="text" name = "head4_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_sep']; ?>"  ></td>
				<td><input type="text" name = "head4_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_oct']; ?>"  ></td>
				<td><input type="text" name = "head4_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_nov']; ?>"  ></td>
				<td><input type="text" name = "head4_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_dec']; ?>"  ></td>
				<td><input type="text" name = "head4_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_jan']; ?>"  ></td>
				<td><input type="text" name = "head4_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_feb']; ?>"  ></td>
				<td><input type="text" name = "head4_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head4_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head5'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head5']; ?></td>
				<td><input type="text" name = "head5_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_apr']; ?>"  ></td>
				<td><input type="text" name = "head5_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_may']; ?>"  ></td>
				<td><input type="text" name = "head5_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_jun']; ?>"  ></td>
				<td><input type="text" name = "head5_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_jul']; ?>"  ></td>
				<td><input type="text" name = "head5_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_aug']; ?>"  ></td>
				<td><input type="text" name = "head5_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_sep']; ?>"  ></td>
				<td><input type="text" name = "head5_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_oct']; ?>"  ></td>
				<td><input type="text" name = "head5_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_nov']; ?>"  ></td>
				<td><input type="text" name = "head5_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_dec']; ?>"  ></td>
				<td><input type="text" name = "head5_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_jan']; ?>"  ></td>
				<td><input type="text" name = "head5_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_feb']; ?>"  ></td>
				<td><input type="text" name = "head5_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head5_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head6'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head6']; ?></td>
				<td><input type="text" name = "head6_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_apr']; ?>"  ></td>
				<td><input type="text" name = "head6_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_may']; ?>"  ></td>
				<td><input type="text" name = "head6_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_jun']; ?>"  ></td>
				<td><input type="text" name = "head6_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_jul']; ?>"  ></td>
				<td><input type="text" name = "head6_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_aug']; ?>"  ></td>
				<td><input type="text" name = "head6_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_sep']; ?>"  ></td>
				<td><input type="text" name = "head6_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_oct']; ?>"  ></td>
				<td><input type="text" name = "head6_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_nov']; ?>"  ></td>
				<td><input type="text" name = "head6_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_dec']; ?>"  ></td>
				<td><input type="text" name = "head6_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_jan']; ?>"  ></td>
				<td><input type="text" name = "head6_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_feb']; ?>"  ></td>
				<td><input type="text" name = "head6_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head6_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head7'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head7']; ?></td>
				<td><input type="text" name = "head7_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_apr']; ?>"  ></td>
				<td><input type="text" name = "head7_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_may']; ?>"  ></td>
				<td><input type="text" name = "head7_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_jun']; ?>"  ></td>
				<td><input type="text" name = "head7_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_jul']; ?>"  ></td>
				<td><input type="text" name = "head7_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_aug']; ?>"  ></td>
				<td><input type="text" name = "head7_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_sep']; ?>"  ></td>
				<td><input type="text" name = "head7_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_oct']; ?>"  ></td>
				<td><input type="text" name = "head7_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_nov']; ?>"  ></td>
				<td><input type="text" name = "head7_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_dec']; ?>"  ></td>
				<td><input type="text" name = "head7_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_jan']; ?>"  ></td>
				<td><input type="text" name = "head7_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_feb']; ?>"  ></td>
				<td><input type="text" name = "head7_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head7_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head8'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head8']; ?></td>
				<td><input type="text" name = "head8_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_apr']; ?>"  ></td>
				<td><input type="text" name = "head8_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_may']; ?>"  ></td>
				<td><input type="text" name = "head8_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_jun']; ?>"  ></td>
				<td><input type="text" name = "head8_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_jul']; ?>"  ></td>
				<td><input type="text" name = "head8_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_aug']; ?>"  ></td>
				<td><input type="text" name = "head8_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_sep']; ?>"  ></td>
				<td><input type="text" name = "head8_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_oct']; ?>"  ></td>
				<td><input type="text" name = "head8_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_nov']; ?>"  ></td>
				<td><input type="text" name = "head8_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_dec']; ?>"  ></td>
				<td><input type="text" name = "head8_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_jan']; ?>"  ></td>
				<td><input type="text" name = "head8_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_feb']; ?>"  ></td>
				<td><input type="text" name = "head8_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head8_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head9'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head9']; ?></td>
				<td><input type="text" name = "head9_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_apr']; ?>"  ></td>
				<td><input type="text" name = "head9_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_may']; ?>"  ></td>
				<td><input type="text" name = "head9_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_jun']; ?>"  ></td>
				<td><input type="text" name = "head9_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_jul']; ?>"  ></td>
				<td><input type="text" name = "head9_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_aug']; ?>"  ></td>
				<td><input type="text" name = "head9_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_sep']; ?>"  ></td>
				<td><input type="text" name = "head9_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_oct']; ?>"  ></td>
				<td><input type="text" name = "head9_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_nov']; ?>"  ></td>
				<td><input type="text" name = "head9_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_dec']; ?>"  ></td>
				<td><input type="text" name = "head9_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_jan']; ?>"  ></td>
				<td><input type="text" name = "head9_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_feb']; ?>"  ></td>
				<td><input type="text" name = "head9_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head9_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head10'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head10']; ?></td>
				<td><input type="text" name = "head10_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_apr']; ?>"  ></td>
				<td><input type="text" name = "head10_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_may']; ?>"  ></td>
				<td><input type="text" name = "head10_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_jun']; ?>"  ></td>
				<td><input type="text" name = "head10_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_jul']; ?>"  ></td>
				<td><input type="text" name = "head10_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_aug']; ?>"  ></td>
				<td><input type="text" name = "head10_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_sep']; ?>"  ></td>
				<td><input type="text" name = "head10_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_oct']; ?>"  ></td>
				<td><input type="text" name = "head10_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_nov']; ?>"  ></td>
				<td><input type="text" name = "head10_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_dec']; ?>"  ></td>
				<td><input type="text" name = "head10_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_jan']; ?>"  ></td>
				<td><input type="text" name = "head10_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_feb']; ?>"  ></td>
				<td><input type="text" name = "head10_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head10_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head11'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head11']; ?></td>
				<td><input type="text" name = "head11_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_apr']; ?>"  ></td>
				<td><input type="text" name = "head11_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_may']; ?>"  ></td>
				<td><input type="text" name = "head11_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_jun']; ?>"  ></td>
				<td><input type="text" name = "head11_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_jul']; ?>"  ></td>
				<td><input type="text" name = "head11_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_aug']; ?>"  ></td>
				<td><input type="text" name = "head11_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_sep']; ?>"  ></td>
				<td><input type="text" name = "head11_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_oct']; ?>"  ></td>
				<td><input type="text" name = "head11_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_nov']; ?>"  ></td>
				<td><input type="text" name = "head11_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_dec']; ?>"  ></td>
				<td><input type="text" name = "head11_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_jan']; ?>"  ></td>
				<td><input type="text" name = "head11_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_feb']; ?>"  ></td>
				<td><input type="text" name = "head11_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head11_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head12'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head12']; ?></td>
				<td><input type="text" name = "head12_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_apr']; ?>"  ></td>
				<td><input type="text" name = "head12_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_may']; ?>"  ></td>
				<td><input type="text" name = "head12_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_jun']; ?>"  ></td>
				<td><input type="text" name = "head12_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_jul']; ?>"  ></td>
				<td><input type="text" name = "head12_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_aug']; ?>"  ></td>
				<td><input type="text" name = "head12_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_sep']; ?>"  ></td>
				<td><input type="text" name = "head12_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_oct']; ?>"  ></td>
				<td><input type="text" name = "head12_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_nov']; ?>"  ></td>
				<td><input type="text" name = "head12_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_dec']; ?>"  ></td>
				<td><input type="text" name = "head12_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_jan']; ?>"  ></td>
				<td><input type="text" name = "head12_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_feb']; ?>"  ></td>
				<td><input type="text" name = "head12_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head12_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head13'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head13']; ?></td>
				<td><input type="text" name = "head13_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_apr']; ?>"  ></td>
				<td><input type="text" name = "head13_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_may']; ?>"  ></td>
				<td><input type="text" name = "head13_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_jun']; ?>"  ></td>
				<td><input type="text" name = "head13_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_jul']; ?>"  ></td>
				<td><input type="text" name = "head13_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_aug']; ?>"  ></td>
				<td><input type="text" name = "head13_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_sep']; ?>"  ></td>
				<td><input type="text" name = "head13_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_oct']; ?>"  ></td>
				<td><input type="text" name = "head13_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_nov']; ?>"  ></td>
				<td><input type="text" name = "head13_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_dec']; ?>"  ></td>
				<td><input type="text" name = "head13_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_jan']; ?>"  ></td>
				<td><input type="text" name = "head13_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_feb']; ?>"  ></td>
				<td><input type="text" name = "head13_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head13_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head14'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head14']; ?></td>
				<td><input type="text" name = "head14_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_apr']; ?>"  ></td>
				<td><input type="text" name = "head14_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_may']; ?>"  ></td>
				<td><input type="text" name = "head14_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_jun']; ?>"  ></td>
				<td><input type="text" name = "head14_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_jul']; ?>"  ></td>
				<td><input type="text" name = "head14_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_aug']; ?>"  ></td>
				<td><input type="text" name = "head14_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_sep']; ?>"  ></td>
				<td><input type="text" name = "head14_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_oct']; ?>"  ></td>
				<td><input type="text" name = "head14_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_nov']; ?>"  ></td>
				<td><input type="text" name = "head14_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_dec']; ?>"  ></td>
				<td><input type="text" name = "head14_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_jan']; ?>"  ></td>
				<td><input type="text" name = "head14_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_feb']; ?>"  ></td>
				<td><input type="text" name = "head14_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head14_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head15'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head15']; ?></td>
				<td><input type="text" name = "head15_apr" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_apr']; ?>"  ></td>
				<td><input type="text" name = "head15_may" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_may']; ?>"  ></td>
				<td><input type="text" name = "head15_jun" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_jun']; ?>"  ></td>
				<td><input type="text" name = "head15_jul" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_jul']; ?>"  ></td>
				<td><input type="text" name = "head15_aug" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_aug']; ?>"  ></td>
				<td><input type="text" name = "head15_sep" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_sep']; ?>"  ></td>
				<td><input type="text" name = "head15_oct" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_oct']; ?>"  ></td>
				<td><input type="text" name = "head15_nov" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_nov']; ?>"  ></td>
				<td><input type="text" name = "head15_dec" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_dec']; ?>"  ></td>
				<td><input type="text" name = "head15_jan" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_jan']; ?>"  ></td>
				<td><input type="text" name = "head15_feb" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_feb']; ?>"  ></td>
				<td><input type="text" name = "head15_mar" style="width: 60px;" value = "<?php echo $class_fee[0]['head15_mar']; ?>"  ></td>
				
			</tr>
			<?php } ?>
			
		</table>
		
		<input type="submit" name="submit1" class="btn btn-success" value="Submit"></td>
		</div>
		
		
		
		
		
		
		
		
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
       

  

var feeCollectionStartDate;
         $("#feeCollectionStartDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               feeCollectionStartDate = $("#feeCollectionStartDate").val();
                                                           }
                                                           });
        $("#feeCollectionEndDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var feeCollectionEndDate = $("#feeCollectionEndDate").val();
                            if(feeCollectionStartDate>feeCollectionEndDate){
                                $("#feeCollectionEndDate").val('');
                                   alert('Please select valid Collection date');

                             }
             }
              });


        var validFrom;
         $("#validFrom").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               validFrom = $("#validFrom").val();
                                                           }
                                                           });
        $("#validTo").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var validTo = $("#validTo").val();
                            if(validFrom>validTo){
                                $("#validTo").val('');
                                   alert('Please select valid date');

                             }
             }
              });
</script> 

