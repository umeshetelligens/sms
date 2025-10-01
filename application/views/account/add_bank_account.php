<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="add_bank_account" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Bank Account Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Bank Account No<sup><i class="fa fa-asterisk text-danger"></i></sup>.:</label><div class="col-md-8"><input type="text" class="form-control" name="bankAccountNumber" value="<?php echo !empty($arrRecord['bankAccountNumber'])?$arrRecord['bankAccountNumber']:''; ?>"></div></div>

       <div class="form-group"><label class="col-md-2 padding-0 mt-9">Bank Account Adress.:</label><div class="col-md-8">
                <textarea class="form-control" name="bankAddress"><?php echo !empty($arrRecord['bankAddress'])?$arrRecord['bankAddress']:''; ?></textarea>
            </div></div>
        
        <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!isset($arrRecord['isActive']) || !empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'account/bank_account_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/bank_account_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
            </label></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

