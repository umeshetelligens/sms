<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="edit_adu_category_frm" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="padding-0 alert alert-error">
        <ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
        </div>

     <div class="inputForm col-md-8">
		
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Education Category Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="flow" value="<?php echo $arrRecord['flow']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Active:</label>
			<div class="col-sm-8 mt-9">
				<input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-12 padding-0 mt-9" for="email">
				<?php
                if(check_module_action_access($actionLists, 'conf/education_category_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/education_category_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">
		</div>
		</div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

