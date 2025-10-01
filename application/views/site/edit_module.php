<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box overhidden">
  <?php
        $this->load->view('common/form_heading_msg');
        ?>
	<div class="col-md-6 col-md-offset-3">
    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
          
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">Module Name: </label>
			<div class="col-sm-8">
				<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">Url: </label>
			<div class="col-sm-8">
				<input type="text" name="url" value="<?php echo $arrRecord['url']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">Display Order: </label>
			<div class="col-sm-8">
				<input type="text" name="flow" value="<?php echo $arrRecord['flow']; ?>" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">Position: </label>
			<div class="col-sm-8 mt-8">
				<input id="position1" class="flat" type="radio" name="position" <?php echo ($arrRecord['position']==0)?"checked='checked'":""; ?> value="0"> <label for="position1">Header</lable>
				<input id="position2" class="flat" type="radio" <?php echo ($arrRecord['position']==1)?"checked='checked'":""; ?> name="position" value="1"> <label for="position2">Footer</lable>
				<input id="position3" class="flat" type="radio" <?php echo ($arrRecord['position']==2)?"checked='checked'":""; ?> name="position" value="2"> <label for="position3">Header & Footer</lable>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">Active: </label>
			<div class="col-sm-8 mt-8">
				<input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 control-label" for="email">
				<?php
                    if(check_module_action_access($actionLists, 'site/module_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/site/module_listing/" class="cancelButton btn btn-grey"><i class="fa fa-arrow-left"></i></a>
                    <?php } 
                    ?>
			</label>
			<div class="col-sm-8 mt-8">
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			</div>
		</div></div>
    </form>

    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

