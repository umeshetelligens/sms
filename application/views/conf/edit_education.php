<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit"  class="form-horizontal" id="edit_aducation_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


		<?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="alert alert-error padding-0">
        <ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
        </div>
		<div class="inputForm col-md-8">
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Education Category<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <select class="form-control" name="educationCategoryId">
                    <option value="">Select Education Category</option>
                    <?php
                    if(!empty($educationCategory)){
                       for($i=0; $i<count($educationCategory); $i++){
                           if($arrRecord['educationCategoryId']==$educationCategory[$i]['id'])
                                echo '<option selected="selected" value="'.$educationCategory[$i]['id'].'">'.$educationCategory[$i]['name'].'</option>';
                           else
                               echo '<option value="'.$educationCategory[$i]['id'].'">'.$educationCategory[$i]['name'].'</option>';
                       }
                        
                    }
                    ?>
                </select>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Education<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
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
                if(check_module_action_access($actionLists, 'conf/education_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/education_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">
		</div></div>

</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

