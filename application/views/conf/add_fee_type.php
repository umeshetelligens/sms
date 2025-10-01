<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="add_fee_type" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        		<div class="form-group">
				<label class="col-md-3 padding-0 mt-9" for="email">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
				<div class="col-sm-8">
					<select class="form-control" name="academicYearId" >
                        <option value="">Select Academic Year</option>
						<?php
						if (!empty($acedemicYears)) {
							for ($i = 0; $i < count($acedemicYears); $i++){
								$sel='';
								 if($fee_head[0]['academicYearId']==$acedemicYears[$i]['id'])
                                    $sel=' selected="selected"';
								 
									
									echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
							}
								
						}
						?>
					</select>
			</div>
		</div>
		
		
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head1:</label>
            <div class="col-sm-8"><input type="text" name="head1" class="form-control" value="<?php echo $fee_head[0]['head1']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head2:</label>
            <div class="col-sm-8"><input type="text" name="head2" class="form-control" value="<?php echo $fee_head[0]['head2']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head3:</label>
            <div class="col-sm-8"><input type="text" name="head3" class="form-control" value="<?php echo $fee_head[0]['head3']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head4:</label>
            <div class="col-sm-8"><input type="text" name="head4" class="form-control" value="<?php echo $fee_head[0]['head4']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head5:</label>
            <div class="col-sm-8"><input type="text" name="head5" class="form-control" value="<?php echo $fee_head[0]['head5']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head6:</label>
            <div class="col-sm-8"><input type="text" name="head6" class="form-control" value="<?php echo $fee_head[0]['head6']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head7:</label>
            <div class="col-sm-8"><input type="text" name="head7" class="form-control" value="<?php echo $fee_head[0]['head7']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head8:</label>
            <div class="col-sm-8"><input type="text" name="head8" class="form-control" value="<?php echo $fee_head[0]['head8']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head9:</label>
            <div class="col-sm-8"><input type="text" name="head9" class="form-control" value="<?php echo $fee_head[0]['head9']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head10:</label>
            <div class="col-sm-8"><input type="text" name="head10" class="form-control" value="<?php echo $fee_head[0]['head10']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head11:</label>
            <div class="col-sm-8"><input type="text" name="head11" class="form-control" value="<?php echo $fee_head[0]['head11']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head12:</label>
            <div class="col-sm-8"><input type="text" name="head12" class="form-control" value="<?php echo $fee_head[0]['head12']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head13:</label>
            <div class="col-sm-8"><input type="text" name="head13" class="form-control" value="<?php echo $fee_head[0]['head13']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head14:</label>
            <div class="col-sm-8"><input type="text" name="head14" class="form-control" value="<?php echo $fee_head[0]['head14']; ?>"></div>
        </div>

		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Type Head15:</label>
            <div class="col-sm-8"><input type="text" name="head15" class="form-control" value="<?php echo $fee_head[0]['head15']; ?>"></div>
        </div>
		
		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Transport:</label>
            <div class="col-sm-8"><input type="text" name="transport" class="form-control" value="<?php echo $fee_head[0]['transport']; ?>"></div>
        </div>

       
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email"></label>
               <div class="col-sm-8"> <?php
                if(check_module_action_access($actionLists, 'conf/add_fee_type')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/add_fee_type/" class="cancelButton btn-grey btn">Cancel</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">

        </div>
       
   </div>
</div>
</div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

