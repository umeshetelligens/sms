<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">   
<form name="submit" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

   <div class="inputForm">
     <?php
        $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <div class="col-md-12">
        
        
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><label>Name:</label></label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Display Order:</label></label><div class="col-md-8"><input type="text" class="form-control" size="3" name="flow" value="<?php echo !empty($arrRecord['flow'])?$arrRecord['flow']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Is Deductable:</label></label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isDeductable'])){echo ' checked="checked"';} ?> name="isDeductable" value="1"></div></div>
        
        <div class="form-group"><label class="col-md-2 padding-0">Active:</label></label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'salary/component_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/salary/component_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
       
    </table></div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

