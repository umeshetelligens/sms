<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
	
?>
<style>
input[type=text]{

	padding: 0px 0px;

}
</style>
<div id="content" class="card-box">
	 <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<form method="post" classs="form-horizontal" accept-charset="utf-8" action="<?php if($userType==3 || $userType==2){echo SITE_ROOT_URL.$module_action;}else{ echo SITE_ROOT_URL.$module_action.'/'.$studentId;} ?>"  class="search"  id="searchForm" />
		
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

      

        <div class="panel panel-default">
                <div class="panel-body well">
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Registration Number:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['registrationNo'].''; ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Student Name:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']); ?>
                        </div>
                    </div>
                    <?php if(!empty($arrRecord['fatherFirstName'])) {?>
                    
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Father Name:</label>
                        <div class="col-md-8">
                            <?php echo ''.$arrRecord['guardianPrefix'].' '.$arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
                        ?>
                        </div>
                    </div>
                    <?php } ?>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Class:</label>
                        <div class="col-md-8">
                             <?php echo ''.$arrRecord['className'].'-'.$arrRecord['classSectionName']; ?>
                        </div>
                    </div>
                    
                </div>
        </div>
       
<table class ="table ">
			<tr>
				<td>Head 
				<input type="hidden" id="student_id" name = "id" value = "<?php echo $studentId; ?>"  >
			
				<input type="hidden" id="student_fee_id" name = "id" value = "<?php echo $class_fee[0]['id']; ?>"  >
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
				<td>Total</td>
				
			</tr>
			
			<?php if($fee_types[0]['head1'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head1']; ?></td>
				<td><input type="text" id = "head1_apr" name = "head1_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_apr']; ?>"  ></td>
				<td><input type="text" id = "head1_may" name = "head1_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_may']; ?>"  ></td>
				<td><input type="text" id = "head1_jun" name = "head1_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_jun']; ?>"  ></td>
				<td><input type="text" id = "head1_jul" name = "head1_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_jul']; ?>"  ></td>
				<td><input type="text" id = "head1_aug" name = "head1_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_aug']; ?>"  ></td>
				<td><input type="text" id = "head1_sep" name = "head1_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_sep']; ?>"  ></td>
				<td><input type="text" id = "head1_oct" name = "head1_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_oct']; ?>"  ></td>
				<td><input type="text" id = "head1_nov" name = "head1_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_nov']; ?>"  ></td>
				<td><input type="text" id = "head1_dec" name = "head1_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_dec']; ?>"  ></td>
				<td><input type="text" id = "head1_jan" name = "head1_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_jan']; ?>"  ></td>
				<td><input type="text" id = "head1_feb" name = "head1_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_feb']; ?>"  ></td>
				<td><input type="text" id = "head1_mar" name = "head1_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head1_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_apr'] + $class_fee[0]['head1_may'] + $class_fee[0]['head1_jun'] + $class_fee[0]['head1_jul'] + $class_fee[0]['head1_aug'] + $class_fee[0]['head1_sep'] + $class_fee[0]['head1_oct'] + $class_fee[0]['head1_nov'] + $class_fee[0]['head1_dec'] + $class_fee[0]['head1_jan'] + $class_fee[0]['head1_feb'] + $class_fee[0]['head1_mar']; ?> </span></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head2'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head2']; ?></td>
				<td><input type="text" id = "head2_apr" name = "head2_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_apr']; ?>"  ></td>
				<td><input type="text" id = "head2_may" name = "head2_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_may']; ?>"  ></td>
				<td><input type="text" id = "head2_jun" name = "head2_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_jun']; ?>"  ></td>
				<td><input type="text" id = "head2_jul" name = "head2_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_jul']; ?>"  ></td>
				<td><input type="text" id = "head2_aug" name = "head2_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_aug']; ?>"  ></td>
				<td><input type="text" id = "head2_sep" name = "head2_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_sep']; ?>"  ></td>
				<td><input type="text" id = "head2_oct" name = "head2_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_oct']; ?>"  ></td>
				<td><input type="text" id = "head2_nov" name = "head2_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_nov']; ?>"  ></td>
				<td><input type="text" id = "head2_dec" name = "head2_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_dec']; ?>"  ></td>
				<td><input type="text" id = "head2_jan" name = "head2_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_jan']; ?>"  ></td>
				<td><input type="text" id = "head2_feb" name = "head2_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_feb']; ?>"  ></td>
				<td><input type="text" id = "head2_mar" name = "head2_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head2_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head2_apr'] + $class_fee[0]['head2_may'] + $class_fee[0]['head2_jun'] + $class_fee[0]['head2_jul'] + $class_fee[0]['head2_aug'] + $class_fee[0]['head2_sep'] + $class_fee[0]['head2_oct'] + $class_fee[0]['head2_nov'] + $class_fee[0]['head2_dec'] + $class_fee[0]['head2_jan'] + $class_fee[0]['head2_feb'] + $class_fee[0]['head2_mar']; ?> </span><td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head3'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head3']; ?></td>
				<td><input type="text" id = "head3_apr" name = "head3_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_apr']; ?>"  ></td>
				<td><input type="text" id = "head3_may" name = "head3_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_may']; ?>"  ></td>
				<td><input type="text" id = "head3_jun" name = "head3_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_jun']; ?>"  ></td>
				<td><input type="text" id = "head3_jul" name = "head3_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_jul']; ?>"  ></td>
				<td><input type="text" id = "head3_aug" name = "head3_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_aug']; ?>"  ></td>
				<td><input type="text" id = "head3_sep" name = "head3_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_sep']; ?>"  ></td>
				<td><input type="text" id = "head3_oct" name = "head3_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_oct']; ?>"  ></td>
				<td><input type="text" id = "head3_nov" name = "head3_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_nov']; ?>"  ></td>
				<td><input type="text" id = "head3_dec" name = "head3_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_dec']; ?>"  ></td>
				<td><input type="text" id = "head3_jan" name = "head3_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_jan']; ?>"  ></td>
				<td><input type="text" id = "head3_feb" name = "head3_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_feb']; ?>"  ></td>
				<td><input type="text" id = "head3_mar" name = "head3_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head3_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head3_apr'] + $class_fee[0]['head3_may'] + $class_fee[0]['head3_jun'] + $class_fee[0]['head3_jul'] + $class_fee[0]['head3_aug'] + $class_fee[0]['head3_sep'] + $class_fee[0]['head3_oct'] + $class_fee[0]['head3_nov'] + $class_fee[0]['head3_dec'] + $class_fee[0]['head3_jan'] + $class_fee[0]['head3_feb'] + $class_fee[0]['head3_mar'] ; ?> </span> </td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head4'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head4']; ?></td>
				<td><input type="text" id = "head4_apr" name = "head4_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_apr']; ?>"  ></td>
				<td><input type="text" id = "head4_may" name = "head4_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_may']; ?>"  ></td>
				<td><input type="text" id = "head4_jun" name = "head4_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_jun']; ?>"  ></td>
				<td><input type="text" id = "head4_jul" name = "head4_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_jul']; ?>"  ></td>
				<td><input type="text" id = "head4_aug" name = "head4_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_aug']; ?>"  ></td>
				<td><input type="text" id = "head4_sep" name = "head4_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_sep']; ?>"  ></td>
				<td><input type="text" id = "head4_oct" name = "head4_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_oct']; ?>"  ></td>
				<td><input type="text" id = "head4_nov" name = "head4_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_nov']; ?>"  ></td>
				<td><input type="text" id = "head4_dec" name = "head4_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_dec']; ?>"  ></td>
				<td><input type="text" id = "head4_jan" name = "head4_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_jan']; ?>"  ></td>
				<td><input type="text" id = "head4_feb" name = "head4_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_feb']; ?>"  ></td>
				<td><input type="text" id = "head4_mar" name = "head4_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head4_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head4_apr'] + $class_fee[0]['head4_may'] + $class_fee[0]['head4_jun'] + $class_fee[0]['head4_jul'] + $class_fee[0]['head4_aug'] + $class_fee[0]['head4_sep'] + $class_fee[0]['head4_oct'] + $class_fee[0]['head4_nov'] + $class_fee[0]['head4_dec'] + $class_fee[0]['head4_jan'] + $class_fee[0]['head4_feb'] + $class_fee[0]['head4_mar'] ;?> </span>  </td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head5'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head5']; ?></td>
				<td><input type="text" id = "head5_apr" name = "head5_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_apr']; ?>"  ></td>
				<td><input type="text" id = "head5_may" name = "head5_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_may']; ?>"  ></td>
				<td><input type="text" id = "head5_jun" name = "head5_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_jun']; ?>"  ></td>
				<td><input type="text" id = "head5_jul" name = "head5_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_jul']; ?>"  ></td>
				<td><input type="text" id = "head5_aug" name = "head5_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_aug']; ?>"  ></td>
				<td><input type="text" id = "head5_sep" name = "head5_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_sep']; ?>"  ></td>
				<td><input type="text" id = "head5_oct" name = "head5_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_oct']; ?>"  ></td>
				<td><input type="text" id = "head5_nov" name = "head5_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_nov']; ?>"  ></td>
				<td><input type="text" id = "head5_dec" name = "head5_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_dec']; ?>"  ></td>
				<td><input type="text" id = "head5_jan" name = "head5_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_jan']; ?>"  ></td>
				<td><input type="text" id = "head5_feb" name = "head5_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_feb']; ?>"  ></td>
				<td><input type="text" id = "head5_mar" name = "head5_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head5_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;" > <?php echo $class_fee[0]['head5_apr'] + $class_fee[0]['head5_may'] + $class_fee[0]['head5_jun'] + $class_fee[0]['head5_jul'] + $class_fee[0]['head5_aug'] + $class_fee[0]['head5_sep'] + $class_fee[0]['head5_oct'] + $class_fee[0]['head5_nov'] + $class_fee[0]['head5_dec'] + $class_fee[0]['head5_jan'] + $class_fee[0]['head5_feb'] + $class_fee[0]['head5_mar'] ; ?> </span></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head6'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head6']; ?></td>
				<td><input type="text" id = "head6_apr" name = "head6_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_apr']; ?>"  ></td>
				<td><input type="text" id = "head6_may" name = "head6_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_may']; ?>"  ></td>
				<td><input type="text" id = "head6_jun" name = "head6_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_jun']; ?>"  ></td>
				<td><input type="text" id = "head6_jul" name = "head6_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_jul']; ?>"  ></td>
				<td><input type="text" id = "head6_aug" name = "head6_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_aug']; ?>"  ></td>
				<td><input type="text" id = "head6_sep" name = "head6_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_sep']; ?>"  ></td>
				<td><input type="text" id = "head6_oct" name = "head6_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_oct']; ?>"  ></td>
				<td><input type="text" id = "head6_nov" name = "head6_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_nov']; ?>"  ></td>
				<td><input type="text" id = "head6_dec" name = "head6_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_dec']; ?>"  ></td>
				<td><input type="text" id = "head6_jan" name = "head6_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_jan']; ?>"  ></td>
				<td><input type="text" id = "head6_feb" name = "head6_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_feb']; ?>"  ></td>
				<td><input type="text" id = "head6_mar" name = "head6_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head6_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head6_apr'] + $class_fee[0]['head6_may'] + $class_fee[0]['head6_jun'] + $class_fee[0]['head6_jul'] + $class_fee[0]['head6_aug'] + $class_fee[0]['head6_sep'] + $class_fee[0]['head6_oct'] + $class_fee[0]['head6_nov'] + $class_fee[0]['head6_dec'] + $class_fee[0]['head6_jan'] + $class_fee[0]['head6_feb'] + $class_fee[0]['head6_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head7'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head7']; ?></td>
				<td><input type="text" id = "head7_apr" name = "head7_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_apr']; ?>"  ></td>
				<td><input type="text" id = "head7_may" name = "head7_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_may']; ?>"  ></td>
				<td><input type="text" id = "head7_jun" name = "head7_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_jun']; ?>"  ></td>
				<td><input type="text" id = "head7_jul" name = "head7_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_jul']; ?>"  ></td>
				<td><input type="text" id = "head7_aug" name = "head7_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_aug']; ?>"  ></td>
				<td><input type="text" id = "head7_sep" name = "head7_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_sep']; ?>"  ></td>
				<td><input type="text" id = "head7_oct" name = "head7_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_oct']; ?>"  ></td>
				<td><input type="text" id = "head7_nov" name = "head7_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_nov']; ?>"  ></td>
				<td><input type="text" id = "head7_dec" name = "head7_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_dec']; ?>"  ></td>
				<td><input type="text" id = "head7_jan" name = "head7_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_jan']; ?>"  ></td>
				<td><input type="text" id = "head7_feb" name = "head7_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_feb']; ?>"  ></td>
				<td><input type="text" id = "head7_mar" name = "head7_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head7_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head7_apr'] + $class_fee[0]['head7_may'] + $class_fee[0]['head7_jun'] + $class_fee[0]['head7_jul'] + $class_fee[0]['head7_aug'] + $class_fee[0]['head7_sep'] + $class_fee[0]['head7_oct'] + $class_fee[0]['head7_nov'] + $class_fee[0]['head7_dec'] + $class_fee[0]['head7_jan'] + $class_fee[0]['head7_feb'] + $class_fee[0]['head7_mar'] ; ?> </span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head8'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head8']; ?></td>
				<td><input type="text" id = "head8_apr" name = "head8_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_apr']; ?>"  ></td>
				<td><input type="text" id = "head8_may" name = "head8_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_may']; ?>"  ></td>
				<td><input type="text" id = "head8_jun" name = "head8_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_jun']; ?>"  ></td>
				<td><input type="text" id = "head8_jul" name = "head8_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_jul']; ?>"  ></td>
				<td><input type="text" id = "head8_aug" name = "head8_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_aug']; ?>"  ></td>
				<td><input type="text" id = "head8_sep" name = "head8_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_sep']; ?>"  ></td>
				<td><input type="text" id = "head8_oct" name = "head8_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_oct']; ?>"  ></td>
				<td><input type="text" id = "head8_nov" name = "head8_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_nov']; ?>"  ></td>
				<td><input type="text" id = "head8_dec" name = "head8_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_dec']; ?>"  ></td>
				<td><input type="text" id = "head8_jan" name = "head8_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_jan']; ?>"  ></td>
				<td><input type="text" id = "head8_feb" name = "head8_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_feb']; ?>"  ></td>
				<td><input type="text" id = "head8_mar" name = "head8_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head8_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head8_apr'] + $class_fee[0]['head8_may'] + $class_fee[0]['head8_jun'] + $class_fee[0]['head8_jul'] + $class_fee[0]['head8_aug'] + $class_fee[0]['head8_sep'] + $class_fee[0]['head8_oct'] + $class_fee[0]['head8_nov'] + $class_fee[0]['head8_dec'] + $class_fee[0]['head8_jan'] + $class_fee[0]['head8_feb'] + $class_fee[0]['head8_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head9'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head9']; ?></td>
				<td><input type="text" id = "head9_apr" name = "head9_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_apr']; ?>"  ></td>
				<td><input type="text" id = "head9_may" name = "head9_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_may']; ?>"  ></td>
				<td><input type="text" id = "head9_jun" name = "head9_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_jun']; ?>"  ></td>
				<td><input type="text" id = "head9_jul" name = "head9_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_jul']; ?>"  ></td>
				<td><input type="text" id = "head9_aug" name = "head9_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_aug']; ?>"  ></td>
				<td><input type="text" id = "head9_sep" name = "head9_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_sep']; ?>"  ></td>
				<td><input type="text" id = "head9_oct" name = "head9_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_oct']; ?>"  ></td>
				<td><input type="text" id = "head9_nov" name = "head9_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_nov']; ?>"  ></td>
				<td><input type="text" id = "head9_dec" name = "head9_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_dec']; ?>"  ></td>
				<td><input type="text" id = "head9_jan" name = "head9_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_jan']; ?>"  ></td>
				<td><input type="text" id = "head9_feb" name = "head9_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_feb']; ?>"  ></td>
				<td><input type="text" id = "head9_mar" name = "head9_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head9_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head9_apr'] + $class_fee[0]['head9_may'] + $class_fee[0]['head9_jun'] + $class_fee[0]['head9_jul'] + $class_fee[0]['head9_aug'] + $class_fee[0]['head9_sep'] + $class_fee[0]['head9_oct'] + $class_fee[0]['head9_nov'] + $class_fee[0]['head9_dec'] + $class_fee[0]['head9_jan'] + $class_fee[0]['head9_feb'] + $class_fee[0]['head9_mar'] ; ?> </span></td>
				
			</tr>
			<?php } ?>
			
			
			<?php if($fee_types[0]['head10'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head10']; ?></td>
				<td><input type="text" id = "head10_apr" name = "head10_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_apr']; ?>"  ></td>
				<td><input type="text" id = "head10_may" name = "head10_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_may']; ?>"  ></td>
				<td><input type="text" id = "head10_jun" name = "head10_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_jun']; ?>"  ></td>
				<td><input type="text" id = "head10_jul" name = "head10_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_jul']; ?>"  ></td>
				<td><input type="text" id = "head10_aug" name = "head10_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_aug']; ?>"  ></td>
				<td><input type="text" id = "head10_sep" name = "head10_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_sep']; ?>"  ></td>
				<td><input type="text" id = "head10_oct" name = "head10_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_oct']; ?>"  ></td>
				<td><input type="text" id = "head10_nov" name = "head10_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_nov']; ?>"  ></td>
				<td><input type="text" id = "head10_dec" name = "head10_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_dec']; ?>"  ></td>
				<td><input type="text" id = "head10_jan" name = "head10_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_jan']; ?>"  ></td>
				<td><input type="text" id = "head10_feb" name = "head10_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_feb']; ?>"  ></td>
				<td><input type="text" id = "head10_mar" name = "head10_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head10_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head10_apr'] + $class_fee[0]['head10_may'] + $class_fee[0]['head10_jun'] + $class_fee[0]['head10_jul'] + $class_fee[0]['head10_aug'] + $class_fee[0]['head10_sep'] + $class_fee[0]['head10_oct'] + $class_fee[0]['head10_nov'] + $class_fee[0]['head10_dec'] + $class_fee[0]['head10_jan'] + $class_fee[0]['head10_feb'] + $class_fee[0]['head10_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head11'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head11']; ?></td>
				<td><input type="text" id = "head11_apr" name = "head11_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_apr']; ?>"  ></td>
				<td><input type="text" id = "head11_may" name = "head11_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_may']; ?>"  ></td>
				<td><input type="text" id = "head11_jun" name = "head11_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_jun']; ?>"  ></td>
				<td><input type="text" id = "head11_jul" name = "head11_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_jul']; ?>"  ></td>
				<td><input type="text" id = "head11_aug" name = "head11_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_aug']; ?>"  ></td>
				<td><input type="text" id = "head11_sep" name = "head11_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_sep']; ?>"  ></td>
				<td><input type="text" id = "head11_oct" name = "head11_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_oct']; ?>"  ></td>
				<td><input type="text" id = "head11_nov" name = "head11_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_nov']; ?>"  ></td>
				<td><input type="text" id = "head11_dec" name = "head11_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_dec']; ?>"  ></td>
				<td><input type="text" id = "head11_jan" name = "head11_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_jan']; ?>"  ></td>
				<td><input type="text" id = "head11_feb" name = "head11_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_feb']; ?>"  ></td>
				<td><input type="text" id = "head11_mar" name = "head11_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head11_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head11_apr'] + $class_fee[0]['head11_may'] + $class_fee[0]['head11_jun'] + $class_fee[0]['head11_jul'] + $class_fee[0]['head11_aug'] + $class_fee[0]['head11_sep'] + $class_fee[0]['head11_oct'] + $class_fee[0]['head11_nov'] + $class_fee[0]['head11_dec'] + $class_fee[0]['head11_jan'] + $class_fee[0]['head11_feb'] + $class_fee[0]['head11_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head12'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head12']; ?></td>
				<td><input type="text" id = "head12_apr" name = "head12_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_apr']; ?>"  ></td>
				<td><input type="text" id = "head12_may" name = "head12_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_may']; ?>"  ></td>
				<td><input type="text" id = "head12_jun" name = "head12_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_jun']; ?>"  ></td>
				<td><input type="text" id = "head12_jul" name = "head12_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_jul']; ?>"  ></td>
				<td><input type="text" id = "head12_aug" name = "head12_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_aug']; ?>"  ></td>
				<td><input type="text" id = "head12_sep" name = "head12_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_sep']; ?>"  ></td>
				<td><input type="text" id = "head12_oct" name = "head12_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_oct']; ?>"  ></td>
				<td><input type="text" id = "head12_nov" name = "head12_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_nov']; ?>"  ></td>
				<td><input type="text" id = "head12_dec" name = "head12_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_dec']; ?>"  ></td>
				<td><input type="text" id = "head12_jan" name = "head12_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_jan']; ?>"  ></td>
				<td><input type="text" id = "head12_feb" name = "head12_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_feb']; ?>"  ></td>
				<td><input type="text" id = "head12_mar" name = "head12_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head12_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head12_apr'] + $class_fee[0]['head12_may'] + $class_fee[0]['head12_jun'] + $class_fee[0]['head12_jul'] + $class_fee[0]['head12_aug'] + $class_fee[0]['head12_sep'] + $class_fee[0]['head12_oct'] + $class_fee[0]['head12_nov'] + $class_fee[0]['head12_dec'] + $class_fee[0]['head12_jan'] + $class_fee[0]['head12_feb'] + $class_fee[0]['head12_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head13'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head13']; ?></td>
				<td><input type="text" id = "head13_apr" name = "head13_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_apr']; ?>"  ></td>
				<td><input type="text" id = "head13_may" name = "head13_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_may']; ?>"  ></td>
				<td><input type="text" id = "head13_jun" name = "head13_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_jun']; ?>"  ></td>
				<td><input type="text" id = "head13_jul" name = "head13_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_jul']; ?>"  ></td>
				<td><input type="text" id = "head13_aug" name = "head13_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_aug']; ?>"  ></td>
				<td><input type="text" id = "head13_sep" name = "head13_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_sep']; ?>"  ></td>
				<td><input type="text" id = "head13_oct" name = "head13_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_oct']; ?>"  ></td>
				<td><input type="text" id = "head13_nov" name = "head13_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_nov']; ?>"  ></td>
				<td><input type="text" id = "head13_dec" name = "head13_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_dec']; ?>"  ></td>
				<td><input type="text" id = "head13_jan" name = "head13_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_jan']; ?>"  ></td>
				<td><input type="text" id = "head13_feb" name = "head13_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_feb']; ?>"  ></td>
				<td><input type="text" id = "head13_mar" name = "head13_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head13_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head13_apr'] + $class_fee[0]['head13_may'] + $class_fee[0]['head13_jun'] + $class_fee[0]['head13_jul'] + $class_fee[0]['head13_aug'] + $class_fee[0]['head13_sep'] + $class_fee[0]['head13_oct'] + $class_fee[0]['head13_nov'] + $class_fee[0]['head13_dec'] + $class_fee[0]['head13_jan'] + $class_fee[0]['head13_feb'] + $class_fee[0]['head13_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head14'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head14']; ?></td>
				<td><input type="text" id = "head14_apr" name = "head14_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_apr']; ?>"  ></td>
				<td><input type="text" id = "head14_may" name = "head14_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_may']; ?>"  ></td>
				<td><input type="text" id = "head14_jun" name = "head14_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_jun']; ?>"  ></td>
				<td><input type="text" id = "head14_jul" name = "head14_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_jul']; ?>"  ></td>
				<td><input type="text" id = "head14_aug" name = "head14_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_aug']; ?>"  ></td>
				<td><input type="text" id = "head14_sep" name = "head14_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_sep']; ?>"  ></td>
				<td><input type="text" id = "head14_oct" name = "head14_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_oct']; ?>"  ></td>
				<td><input type="text" id = "head14_nov" name = "head14_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_nov']; ?>"  ></td>
				<td><input type="text" id = "head14_dec" name = "head14_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_dec']; ?>"  ></td>
				<td><input type="text" id = "head14_jan" name = "head14_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_jan']; ?>"  ></td>
				<td><input type="text" id = "head14_feb" name = "head14_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_feb']; ?>"  ></td>
				<td><input type="text" id = "head14_mar" name = "head14_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head14_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head14_apr'] + $class_fee[0]['head14_may'] + $class_fee[0]['head14_jun'] + $class_fee[0]['head14_jul'] + $class_fee[0]['head14_aug'] + $class_fee[0]['head14_sep'] + $class_fee[0]['head14_oct'] + $class_fee[0]['head14_nov'] + $class_fee[0]['head14_dec'] + $class_fee[0]['head14_jan'] + $class_fee[0]['head14_feb'] + $class_fee[0]['head14_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['head15'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['head15']; ?></td>
				<td><input type="text" id = "head15_apr" name = "head15_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_apr']; ?>"  ></td>
				<td><input type="text" id = "head15_may" name = "head15_may" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_may']; ?>"  ></td>
				<td><input type="text" id = "head15_jun" name = "head15_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_jun']; ?>"  ></td>
				<td><input type="text" id = "head15_jul" name = "head15_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_jul']; ?>"  ></td>
				<td><input type="text" id = "head15_aug" name = "head15_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_aug']; ?>"  ></td>
				<td><input type="text" id = "head15_sep" name = "head15_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_sep']; ?>"  ></td>
				<td><input type="text" id = "head15_oct" name = "head15_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_oct']; ?>"  ></td>
				<td><input type="text" id = "head15_nov" name = "head15_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_nov']; ?>"  ></td>
				<td><input type="text" id = "head15_dec" name = "head15_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_dec']; ?>"  ></td>
				<td><input type="text" id = "head15_jan" name = "head15_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_jan']; ?>"  ></td>
				<td><input type="text" id = "head15_feb" name = "head15_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_feb']; ?>"  ></td>
				<td><input type="text" id = "head15_mar" name = "head15_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['head15_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head15_apr'] + $class_fee[0]['head15_may'] + $class_fee[0]['head15_jun'] + $class_fee[0]['head15_jul'] + $class_fee[0]['head15_aug'] + $class_fee[0]['head15_sep'] + $class_fee[0]['head15_oct'] + $class_fee[0]['head15_nov'] + $class_fee[0]['head15_dec'] + $class_fee[0]['head15_jan'] + $class_fee[0]['head15_feb'] + $class_fee[0]['head15_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<?php if($fee_types[0]['transport'] != null ) { ?>
			<tr>
				<td><?php echo $fee_types[0]['transport']; ?></td>
				<td><input type="text" name = "tp_apr" id = "head16_apr" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_apr']; ?>"  ></td>
				<td><input type="text" name = "tp_may" id = "head16_may" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_may']; ?>"  ></td>
				<td><input type="text" name = "tp_jun" id = "head16_jun" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_jun']; ?>"  ></td>
				<td><input type="text" name = "tp_jul" id = "head16_jul" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_jul']; ?>"  ></td>
				<td><input type="text" name = "tp_aug" id = "head16_aug" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_aug']; ?>"  ></td>
				<td><input type="text" name = "tp_sep" id = "head16_sep" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_sep']; ?>"  ></td>
				<td><input type="text" name = "tp_oct" id = "head16_oct" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_oct']; ?>"  ></td>
				<td><input type="text" name = "tp_nov" id = "head16_nov" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_nov']; ?>"  ></td>
				<td><input type="text" name = "tp_dec" id = "head16_dec" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_dec']; ?>"  ></td>
				<td><input type="text" name = "tp_jan" id = "head16_jan" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_jan']; ?>"  ></td>
				<td><input type="text" name = "tp_feb" id = "head16_feb" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_feb']; ?>"  ></td>
				<td><input type="text" name = "tp_mar" id = "head16_mar" style="width: 57px;" value = "<?php echo $class_fee[0]['tp_mar']; ?>"  ></td>
				
				<td><span style="width: 57px;"><?php echo $class_fee[0]['tp_apr'] + $class_fee[0]['tp_may'] + $class_fee[0]['tp_jun'] + $class_fee[0]['tp_jul'] + $class_fee[0]['tp_aug'] + $class_fee[0]['tp_sep'] + $class_fee[0]['tp_oct'] + $class_fee[0]['tp_nov'] + $class_fee[0]['tp_dec'] + $class_fee[0]['tp_jan'] + $class_fee[0]['tp_feb'] + $class_fee[0]['tp_mar'] ; ?></span></td>
				
			</tr>
			<?php } ?>
			
			<tr>
				<td>Total</td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_apr'] + $class_fee[0]['head2_apr'] + $class_fee[0]['head3_apr'] + $class_fee[0]['head4_apr'] + $class_fee[0]['head5_apr'] +  $class_fee[0]['head6_apr'] + $class_fee[0]['head7_apr'] + $class_fee[0]['head8_apr'] + $class_fee[0]['head9_apr'] + $class_fee[0]['head10_apr'] + $class_fee[0]['head11_apr'] + $class_fee[0]['head12_apr'] + $class_fee[0]['head13_apr'] + $class_fee[0]['head14_apr'] + $class_fee[0]['head15_apr'] + $class_fee[0]['tp_apr']; ?></span></td>
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_may'] + $class_fee[0]['head2_may'] + $class_fee[0]['head3_may'] + $class_fee[0]['head4_may'] + $class_fee[0]['head5_may'] + $class_fee[0]['head6_may'] + $class_fee[0]['head7_may'] + $class_fee[0]['head8_may'] + $class_fee[0]['head9_may'] + $class_fee[0]['head10_may'] + $class_fee[0]['head11_may'] + $class_fee[0]['head12_may'] + $class_fee[0]['head13_may'] + $class_fee[0]['head14_may'] + $class_fee[0]['head15_may'] + $class_fee[0]['tp_may'] ; ?></span></td>
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_jun'] + $class_fee[0]['head2_jun'] + $class_fee[0]['head3_jun'] + $class_fee[0]['head4_jun'] + $class_fee[0]['head5_jun'] +  $class_fee[0]['head6_jun'] + $class_fee[0]['head7_jun'] + $class_fee[0]['head8_jun'] + $class_fee[0]['head9_jun'] + $class_fee[0]['head10_jun'] + $class_fee[0]['head11_jun'] + $class_fee[0]['head12_jun'] + $class_fee[0]['head13_jun'] + $class_fee[0]['head14_jun'] + $class_fee[0]['head15_jun'] + $class_fee[0]['tp_jun'] ; ?></span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_jul'] + $class_fee[0]['head2_jul'] + $class_fee[0]['head3_jul'] + $class_fee[0]['head4_jul'] + $class_fee[0]['head5_jul'] + $class_fee[0]['head6_jul'] + $class_fee[0]['head7_jul'] + $class_fee[0]['head8_jul'] + $class_fee[0]['head9_jul'] + $class_fee[0]['head10_jul'] + $class_fee[0]['head11_jul'] + $class_fee[0]['head12_jul'] + $class_fee[0]['head13_jul'] + $class_fee[0]['head14_jul'] + $class_fee[0]['head15_jul'] + $class_fee[0]['tp_jul'] ; ?> </span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_aug'] + $class_fee[0]['head2_aug'] + $class_fee[0]['head3_aug'] + $class_fee[0]['head4_aug'] + $class_fee[0]['head5_aug'] + $class_fee[0]['head6_aug'] + $class_fee[0]['head7_aug'] + $class_fee[0]['head8_aug'] + $class_fee[0]['head9_aug'] + $class_fee[0]['head10_aug'] + $class_fee[0]['head11_aug'] + $class_fee[0]['head12_aug'] +$class_fee[0]['head13_aug'] + $class_fee[0]['head14_aug'] + $class_fee[0]['head15_aug'] + $class_fee[0]['tp_aug'] ; ?></span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_sep'] + $class_fee[0]['head2_sep'] + $class_fee[0]['head3_sep'] + $class_fee[0]['head4_sep'] + $class_fee[0]['head5_sep'] + $class_fee[0]['head6_sep'] + $class_fee[0]['head7_sep'] + $class_fee[0]['head8_sep'] + $class_fee[0]['head9_sep'] + $class_fee[0]['head10_sep'] + $class_fee[0]['head11_sep'] + $class_fee[0]['head12_sep'] + $class_fee[0]['head13_sep'] + $class_fee[0]['head14_sep'] + $class_fee[0]['head15_sep'] + $class_fee[0]['tp_sep'] ; ?></span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_oct'] + $class_fee[0]['head2_oct'] + $class_fee[0]['head3_oct'] + $class_fee[0]['head4_oct'] + $class_fee[0]['head5_oct'] + $class_fee[0]['head6_oct'] + $class_fee[0]['head7_oct'] + $class_fee[0]['head8_oct'] + $class_fee[0]['head9_oct'] + $class_fee[0]['head10_oct'] + $class_fee[0]['head11_oct'] + $class_fee[0]['head12_oct'] + $class_fee[0]['head13_oct'] + $class_fee[0]['head14_oct'] + $class_fee[0]['head15_oct'] + $class_fee[0]['tp_oct'] ; ?></span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_nov'] + $class_fee[0]['head2_nov'] + $class_fee[0]['head3_nov'] + $class_fee[0]['head4_nov'] + $class_fee[0]['head5_nov'] + $class_fee[0]['head6_nov'] + $class_fee[0]['head7_nov'] + $class_fee[0]['head8_nov'] + $class_fee[0]['head9_nov'] + $class_fee[0]['head10_nov'] + $class_fee[0]['head11_nov'] + $class_fee[0]['head12_nov'] +$class_fee[0]['head13_nov'] + $class_fee[0]['head14_nov'] + $class_fee[0]['head15_nov'] + $class_fee[0]['tp_nov'] ; ?> </span></td>
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_dec'] + $class_fee[0]['head2_dec'] + $class_fee[0]['head3_dec'] + $class_fee[0]['head4_dec'] + $class_fee[0]['head5_dec'] + $class_fee[0]['head6_dec'] + $class_fee[0]['head7_dec'] + $class_fee[0]['head8_dec'] + $class_fee[0]['head9_dec'] + $class_fee[0]['head10_dec'] + $class_fee[0]['head11_dec'] + $class_fee[0]['head12_dec'] + $class_fee[0]['head13_dec'] + $class_fee[0]['head14_dec'] + $class_fee[0]['head15_dec'] + $class_fee[0]['tp_dec'] ; ?></span></td>
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_jan'] + $class_fee[0]['head2_jan'] + $class_fee[0]['head3_jan'] + $class_fee[0]['head4_jan'] + $class_fee[0]['head5_jan'] +  $class_fee[0]['head6_jan'] + $class_fee[0]['head7_jan'] + $class_fee[0]['head8_jan'] + $class_fee[0]['head9_jan'] + $class_fee[0]['head10_jan'] + $class_fee[0]['head11_jan'] + $class_fee[0]['head12_jan'] + $class_fee[0]['head13_jan'] + $class_fee[0]['head14_jan'] + $class_fee[0]['head15_jan'] + $class_fee[0]['tp_jan'] ; ?> </span></td>
				<td><span style="width: 57px;"><?php echo $class_fee[0]['head1_feb'] + $class_fee[0]['head2_feb'] + $class_fee[0]['head3_feb'] + $class_fee[0]['head4_feb'] + $class_fee[0]['head5_feb'] + $class_fee[0]['head6_feb'] + $class_fee[0]['head7_feb'] + $class_fee[0]['head8_feb'] + $class_fee[0]['head9_feb'] + $class_fee[0]['head10_feb'] + $class_fee[0]['head11_feb'] + $class_fee[0]['head12_feb'] + $class_fee[0]['head13_feb'] + $class_fee[0]['head14_feb'] + $class_fee[0]['head15_feb'] + $class_fee[0]['tp_feb'] ; ?></span></td>
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_mar'] + $class_fee[0]['head2_mar'] + $class_fee[0]['head3_mar'] + $class_fee[0]['head4_mar'] + $class_fee[0]['head5_mar'] +  $class_fee[0]['head6_mar'] + $class_fee[0]['head7_mar'] + $class_fee[0]['head8_mar'] + $class_fee[0]['head9_mar'] + $class_fee[0]['head10_mar'] + $class_fee[0]['head11_mar'] + $class_fee[0]['head12_mar'] + $class_fee[0]['head13_mar'] + $class_fee[0]['head14_mar'] + $class_fee[0]['head15_mar'] + $class_fee[0]['tp_mar'] ; ?></span></td>
				
				
				<td><span style="width: 57px;"> <?php echo $class_fee[0]['head1_apr'] + $class_fee[0]['head2_apr'] + $class_fee[0]['head3_apr'] + $class_fee[0]['head4_apr'] + $class_fee[0]['head5_apr'] +  $class_fee[0]['head6_apr'] + $class_fee[0]['head7_apr'] + $class_fee[0]['head8_apr'] + $class_fee[0]['head9_apr'] + $class_fee[0]['head10_apr'] + $class_fee[0]['head11_apr'] + $class_fee[0]['head12_apr'] + $class_fee[0]['head13_apr'] + $class_fee[0]['head14_apr'] + $class_fee[0]['head15_apr'] + $class_fee[0]['tp_apr'] + $class_fee[0]['head1_may'] + $class_fee[0]['head2_may'] + $class_fee[0]['head3_may'] + $class_fee[0]['head4_may'] + $class_fee[0]['head5_may'] + $class_fee[0]['head6_may'] + $class_fee[0]['head7_may'] + $class_fee[0]['head8_may'] + $class_fee[0]['head9_may'] + $class_fee[0]['head10_may'] + $class_fee[0]['head11_may'] + $class_fee[0]['head12_may'] + $class_fee[0]['head13_may'] + $class_fee[0]['head14_may'] + $class_fee[0]['head15_may'] + $class_fee[0]['tp_may'] + $class_fee[0]['head1_jun'] + $class_fee[0]['head2_jun'] + $class_fee[0]['head3_jun'] + $class_fee[0]['head4_jun'] + $class_fee[0]['head5_jun'] +  $class_fee[0]['head6_jun'] + $class_fee[0]['head7_jun'] + $class_fee[0]['head8_jun'] + $class_fee[0]['head9_jun'] + $class_fee[0]['head10_jun'] + $class_fee[0]['head11_jun'] + $class_fee[0]['head12_jun'] + $class_fee[0]['head13_jun'] + $class_fee[0]['head14_jun'] + $class_fee[0]['head15_jun'] + $class_fee[0]['tp_jun'] + $class_fee[0]['head1_jul'] + $class_fee[0]['head2_jul'] + $class_fee[0]['head3_jul'] + $class_fee[0]['head4_jul'] + $class_fee[0]['head5_jul'] + $class_fee[0]['head6_jul'] + $class_fee[0]['head7_jul'] + $class_fee[0]['head8_jul'] + $class_fee[0]['head9_jul'] + $class_fee[0]['head10_jul'] + $class_fee[0]['head11_jul'] + $class_fee[0]['head12_jul'] + $class_fee[0]['head13_jul'] + $class_fee[0]['head14_jul'] + $class_fee[0]['head15_jul'] + $class_fee[0]['tp_jul'] + $class_fee[0]['head1_aug'] + $class_fee[0]['head2_aug'] + $class_fee[0]['head3_aug'] + $class_fee[0]['head4_aug'] + $class_fee[0]['head5_aug'] + $class_fee[0]['head6_aug'] + $class_fee[0]['head7_aug'] + $class_fee[0]['head8_aug'] + $class_fee[0]['head9_aug'] + $class_fee[0]['head10_aug'] + $class_fee[0]['head11_aug'] + $class_fee[0]['head12_aug'] +$class_fee[0]['head13_aug'] + $class_fee[0]['head14_aug'] + $class_fee[0]['head15_aug'] + $class_fee[0]['tp_aug'] + $class_fee[0]['head1_sep'] + $class_fee[0]['head2_sep'] + $class_fee[0]['head3_sep'] + $class_fee[0]['head4_sep'] + $class_fee[0]['head5_sep'] + $class_fee[0]['head6_sep'] + $class_fee[0]['head7_sep'] + $class_fee[0]['head8_sep'] + $class_fee[0]['head9_sep'] + $class_fee[0]['head10_sep'] + $class_fee[0]['head11_sep'] + $class_fee[0]['head12_sep'] + $class_fee[0]['head13_sep'] + $class_fee[0]['head14_sep'] + $class_fee[0]['head15_sep'] + $class_fee[0]['tp_sep'] + $class_fee[0]['head1_oct'] + $class_fee[0]['head2_oct'] + $class_fee[0]['head3_oct'] + $class_fee[0]['head4_oct'] + $class_fee[0]['head5_oct'] + $class_fee[0]['head6_oct'] + $class_fee[0]['head7_oct'] + $class_fee[0]['head8_oct'] + $class_fee[0]['head9_oct'] + $class_fee[0]['head10_oct'] + $class_fee[0]['head11_oct'] + $class_fee[0]['head12_oct'] + $class_fee[0]['head13_oct'] + $class_fee[0]['head14_oct'] + $class_fee[0]['head15_oct'] + $class_fee[0]['tp_oct'] + $class_fee[0]['head1_nov'] + $class_fee[0]['head2_nov'] + $class_fee[0]['head3_nov'] + $class_fee[0]['head4_nov'] + $class_fee[0]['head5_nov'] + $class_fee[0]['head6_nov'] + $class_fee[0]['head7_nov'] + $class_fee[0]['head8_nov'] + $class_fee[0]['head9_nov'] + $class_fee[0]['head10_nov'] + $class_fee[0]['head11_nov'] + $class_fee[0]['head12_nov'] +$class_fee[0]['head13_nov'] + $class_fee[0]['head14_nov'] + $class_fee[0]['head15_nov'] + $class_fee[0]['tp_nov'] + $class_fee[0]['head1_dec'] + $class_fee[0]['head2_dec'] + $class_fee[0]['head3_dec'] + $class_fee[0]['head4_dec'] + $class_fee[0]['head5_dec'] + $class_fee[0]['head6_dec'] + $class_fee[0]['head7_dec'] + $class_fee[0]['head8_dec'] + $class_fee[0]['head9_dec'] + $class_fee[0]['head10_dec'] + $class_fee[0]['head11_dec'] + $class_fee[0]['head12_dec'] + $class_fee[0]['head13_dec'] + $class_fee[0]['head14_dec'] + $class_fee[0]['head15_dec'] + $class_fee[0]['tp_dec'] + $class_fee[0]['head1_jan'] + $class_fee[0]['head2_jan'] + $class_fee[0]['head3_jan'] + $class_fee[0]['head4_jan'] + $class_fee[0]['head5_jan'] +  $class_fee[0]['head6_jan'] + $class_fee[0]['head7_jan'] + $class_fee[0]['head8_jan'] + $class_fee[0]['head9_jan'] + $class_fee[0]['head10_jan'] + $class_fee[0]['head11_jan'] + $class_fee[0]['head12_jan'] + $class_fee[0]['head13_jan'] + $class_fee[0]['head14_jan'] + $class_fee[0]['head15_jan'] + $class_fee[0]['tp_jan'] + $class_fee[0]['head1_feb'] + $class_fee[0]['head2_feb'] + $class_fee[0]['head3_feb'] + $class_fee[0]['head4_feb'] + $class_fee[0]['head5_feb'] + $class_fee[0]['head6_feb'] + $class_fee[0]['head7_feb'] + $class_fee[0]['head8_feb'] + $class_fee[0]['head9_feb'] + $class_fee[0]['head10_feb'] + $class_fee[0]['head11_feb'] + $class_fee[0]['head12_feb'] + $class_fee[0]['head13_feb'] + $class_fee[0]['head14_feb'] + $class_fee[0]['head15_feb'] + $class_fee[0]['tp_feb'] + $class_fee[0]['head1_mar'] + $class_fee[0]['head2_mar'] + $class_fee[0]['head3_mar'] + $class_fee[0]['head4_mar'] + $class_fee[0]['head5_mar'] +  $class_fee[0]['head6_mar'] + $class_fee[0]['head7_mar'] + $class_fee[0]['head8_mar'] + $class_fee[0]['head9_mar'] + $class_fee[0]['head10_mar'] + $class_fee[0]['head11_mar'] + $class_fee[0]['head12_mar'] + $class_fee[0]['head13_mar'] + $class_fee[0]['head14_mar'] + $class_fee[0]['head15_mar'] + $class_fee[0]['tp_mar'] ; ?> </span></td>
				
				
			
				
			</tr>
			
		</table>

			<div class="col-sm-5">  
			<label class="col-sm-3 padding-0 " for="email">Fee Category</label>
			<input type ="hidden" id ="fee_cat_name"  name = "fee_cat_name">
				 <select name="fee_category" id="fee_category" class="select" >
				 <option value="0" > -- Select -- </option>
				    <option value="GENERAL1">GENERAL</option>
				<?php
				if($class_fee[0]['fee_category_name'] == null)
				{
				foreach($fee_dis_category as $row){ 
					if($class_fee[0]['fee_category_name']==$row['fee_category_name'])
						echo '<option selected="selected" value="'.$row['fee_category'].'">'.$row['fee_category_name'].'</option>';
                    else
						echo '<option value="'.$row['fee_category'].'">'.$row['fee_category_name'].'</option>';
				} } ?>
			</select>

			</div>
			
		
			<div class="col-sm-3">
				 <input type="text" name="remarks" value ="<?php echo $class_fee[0]['remarks']  ?>" placeholder ="Remarks"  />

			</div>
     
			<div class="col-sm-3">
				 <input type="submit" name="submit" class="btn btn-primary" value="Save" />

			</div>
			
		
     
</form>
	</div>
<div>&nbsp;</div>
 
 <?php 


	$fee_category=array();
	foreach($fee_category_v as $row1){
		$fee_category[$row1['fee_category']][] = $row1;
	}
  
  
 ?>
</div>
<?php
$this->load->view('common/footer');
?>

<script>

var feecategory=JSON.parse('<?php echo json_encode($fee_category);?>');
	//alert(feecategory);
		
      var monthArr=['_apr','_may','_jun','_jul','_aug','_sep','_oct','_nov','_dec','_jan','_feb','_mar'];
      var i=1;
      var feeStructure=[];
	  var data=[];
      while(i<=16){
		$.each(monthArr,function(k,v){
			feeStructure['head'+i+v]=$('#head'+i+v).val();
			console.log(feeStructure['head'+i+v]);
        });
        i++;
	}
	  
	  
$('#fee_category').change(function() {
	var fee_cat_name =  $('#fee_category :selected').text();
	$('#fee_cat_name').val(fee_cat_name);
	var value =$(this).val();
	var student_fee_id = $('#student_fee_id').val();
	var student_id = $('#student_id').val();
	
	if(value == 'GENERAL1')
	{
		$.ajax({
			 data: {'student_fee_id':student_fee_id, 'student_id':student_id},
          url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/update_student_fee", 
          type: "GET",
          dataType: "html",
		  success: function(data) {
			 
		  }
    });

	}
	else{
            for(v in feeStructure){
                $('#'+v).val(feeStructure[v]);
				
            };
            if($(this).val()!=''){
            $.each(feecategory[$(this).val()],function(k,v){
                $.each(monthArr,function(m,mon){
                  
                    var val=feeStructure[v.head+mon];
                    val=v.type=='PERCENT'?val*(100-v.value)/100:val-v.value;
                    val=val<0?0:val;
                    $('#'+v.head+mon).val(val);
                });
            });
        }
}
	});
	
</script>

