<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_mode" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       
        <tr>
            <td align="left" style="width:10%">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left"><input type="text" name="name" id="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></td>
        </tr>

        
        <tr>
            <td align="left">Active:</td>
            <td align="left"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>
       
      
        <tr>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'notification/mode_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/notification/mode_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>

            </td>
            <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

