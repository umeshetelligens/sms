<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" id="edit_district_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm col-md-8">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error padding-0">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Country Name:</label>
			<div class="col-sm-8">
				<label class="col-md-3 padding-0 mt-9" for="email"><?php echo $arrRecord['country_name']; ?></label>
			</div>
		</div>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">State Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				
			<select name="stateId" id="stateId" class="form-control">
			<option value="">--Please Select State--</option>
				<?php
				$sel = '';
				foreach($states as $row){ 
						if($row['id'] == $arrRecord['state_id'] )
							$sel = "selected";
						echo '<option value="'.$row['id'].'" '.$sel.'>'.$row['name'].'</option>';
						$sel = '';
				}?>
				</select>
				
				
			</div>
		</div>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">District Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
			</div>
		</div>

	
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Active:</label>
			<div class="col-sm-8 mt-9">
				<input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                echo 'checked="checked"';
            } ?> name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-12 padding-0 mt-9" for="email">
				<?php
                    if(check_module_action_access($actionLists, 'conf/district')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/district/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?><input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
		</div>
		
		</div>
    </form>
    
    </div>
    </div>
        <?php
        $this->load->view('common/footer');
        ?>

