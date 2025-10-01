<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" id="edit_ay_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm col-md-8">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error padding-0">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Academic Year Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Start Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<div class="input-group">
					<input type="text" readonly="true" id="startDate" name="startDate" class="form-control" value="<?php echo date('Y-m-d', strtotime($arrRecord['startDate'])); ?>">
					<span class="input-group-addon"><img src="/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('startDate', 'startDateImg')" id="startDateImg" title="click to change date" /></span>
				</div>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">End Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<div class="input-group">
					<input type="text" readonly="true" id="endDate" name="endDate" class="form-control" value="<?php echo date('Y-m-d', strtotime($arrRecord['endDate'])); ?>">
					<span class="input-group-addon"><img src="/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('endDate', 'endDateImg')" id="endDateImg" title="click to change date" /></span>
				</div>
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
                    if(check_module_action_access($actionLists, 'conf/ay_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/ay_listing/" class="cancelButton btn btn-grey">Back</a>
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

