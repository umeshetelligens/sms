<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box overhidden">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

   <div class="inputForm">
    <?php
        $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-6 padding-0 col-md-offset-3">
			<ul class="list-group">
				<li class="list-group-item overhidden">
					<div class="row">
						<div class="col-md-3 text-right labels">
							Module Name:
						</div>
						<div class="col-md-9">
							<span class="color-333"><?php echo $arrRecord['name']; ?></span>
						</div>
					</div>
				</li>
				<li class="list-group-item overhidden odds">
					<div class="row">
						<div class="col-md-3 text-right labels">
							Url:
						</div>
						<div class="col-md-9">
							<span class="color-333"><?php echo $arrRecord['url']; ?></span>
						</div>
					</div>
				</li>
				<li class="list-group-item overhidden">
					<div class="row">
						<div class="col-md-3 text-right labels">
							Display Order:
						</div>
						<div class="col-md-9">
							<span class="color-333"><?php echo $arrRecord['flow']; ?></span>
						</div>
					</div>
				</li>
				<li class="list-group-item overhidden odds">
					<div class="row">
						<div class="col-md-3 text-right labels">
							Position:
						</div>
						<div class="col-md-9">
							<span class="color-333"><?php if($arrRecord['position']==1){echo "Footer";}else if($arrRecord['position']==0){echo "Header";}else if($arrRecord['position']==2){echo "Header & Footer";} ?></span>
						</div>
					</div>
				</li>
				<li class="list-group-item overhidden">
					<div class="row">
						<div class="col-md-3 text-right labels">
							Active:
						</div>
						<div class="col-md-9">
							<?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?>
						</div>
					</div>
				</li>
				<li class="list-group-item overhidden odds">
					<div class="row">
						<div class="col-md-3 text-right">
							 <?php
								if(check_module_action_access($actionLists, 'site/module_listing')){
								?>
								<a href="<?php echo SITE_ROOT_URL;?>/site/module_listing/" class="cancelButton btn btn-grey"><i class="fa fa-arrow-left"></i></a>
								<?php } 
								?>
							   
						</div>
						<div class="col-md-9">
							<?php
								if(check_module_action_access($actionLists, 'site/edit_module')){
								?>
								 <a href="<?php echo SITE_ROOT_URL;?>/site/edit_module/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit Site Module</a>
								<?php } 
								?>
						</div>
					</div>
				</li>
			</ul>
		</div></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

