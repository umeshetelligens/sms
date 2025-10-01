<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
      
      
          <tr>
            <td class="padding-0" width="140"><label>Fee Type:</label></td>
            <td class="padding-0" align="left"><?php echo $arrRecord['feeType']; ?></td>
        </tr>
        <tr>
            <td class="padding-0"><label>Fee Head</label></td>
            <td align="left" class="padding-0"><?php echo $arrRecord['name']; ?></td>
        </tr>
        <tr>
            <td class="padding-0"><label>Account Name</label></td>
            <td align="left"><?php echo !empty($arrRecord['accountName'])?$arrRecord['accountName']:'N/A'; ?></td>
        </tr>
        <tr>
            <td class="padding-0"><label>Status</label></td>
            <td align="left" class="padding-0"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
        
        
        
        <tr>
            <td class="padding-0" colspan="2"><br>
                <?php
                if(check_module_action_access($actionLists, 'conf/fee_head_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_head_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_fee_head')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_fee_head/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
                <?php } 
                ?>
               
            </td>
        </tr>
       
    </table></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

