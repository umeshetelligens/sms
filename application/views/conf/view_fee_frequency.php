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
            <td align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
        <tr>
            <td align="right">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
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
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_fee_frequency')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_fee_frequency/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-primary">Edit</a>
                <?php } 
                ?>
               
            </td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

