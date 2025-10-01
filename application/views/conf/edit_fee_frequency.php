<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table"  align="center" cellspacing="1" cellpadding="2" border="0">
      
      
        <tr>
            <td align="right">Fee Frequency Name:</td>
            <td align="left"><input type="text" name="name" value="<?php echo $arrRecord['name']; ?>"></td>
        </tr>
        <tr>
            <td align="right">Active:</td>
            <td align="left"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>
        
        
       
      
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'conf/fee_frequency_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_frequency_listing/" class="cancelButton btn btn-dark">Back</a>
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

