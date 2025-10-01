<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box overhidden">
 <?php
	$this->load->view('common/form_heading_msg');
	?>
<div class="col-md-6">	
<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        
		<div class="form-group">
			<label class="col-md-2 mt-8" for="email">Theme: </label>
			<div class="col-sm-7">
				<select class="form-control" name="theme">
                    <option value="">Select Theme</option>
                    <option value="default">Default</option>
                    <option value="theme_gen">Gentelella</option>
                </select>
			</div>
			<div class="col-sm-3">
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			</div>
		</div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

