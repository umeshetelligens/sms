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
        <table class="table table-form"  align="center" cellspacing="1" cellpadding="2" border="0">
        
      
        
        <tr>
            <td align="left" class="padding-0" width="180"><label>Education Category Name:</label></td>
            <td  class="padding-0" align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
       <tr>
            <td align="left" class="padding-0"><label>Display Order:</label></td>
            <td align="left" class="padding-0"><?php echo $arrRecord['flow']; ?></td>
        </tr>
        
        <tr>
            <td align="left" class="padding-0"><label>Active:</label></td>
            <td align="left" class="padding-0"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
         <tr>
            <td align="left" colspan="2" class="padding-0"><br> 
                <?php
                if(check_module_action_access($actionLists, 'conf/education_category_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/education_category_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_education_category')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_education_category/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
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

