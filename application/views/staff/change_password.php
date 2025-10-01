<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box overhidden">
 <?php
        $this->load->view('common/form_heading_msg');
        ?>
		
<div class="col-md-8">
<form name="user_login_frm" id="user_login_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
       <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		<div class="form-group">
			<label class="col-md-3 mt-8" for="email">Current Password<sup><i class="fa fa-asterisk text-danger"></i></sup>: </label>
			<div class="col-sm-8">
				<input type="password" name="password" value="" autofocus class="form-control">
			</div>
		</div>
				<div class="form-group">
			<label class="col-md-3 mt-8" for="email">New Password<sup><i class="fa fa-asterisk text-danger"></i></sup>: </label>
			<div class="col-sm-8">
				<input type="password" name="new_password" value="" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 mt-8" for="email">Confirm New Password<sup><i class="fa fa-asterisk text-danger"></i></sup>: </label>
			<div class="col-sm-8">
				<input type="password" name="conf_new_password" value="" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3" for="email"></label>
			<div class="col-sm-8">
				<input type="submit" class="btn btn-success" name="submit" value="Submit">
			</div>
		</div>
		
       </div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

