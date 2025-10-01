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
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
        <tr>
            <td colspan="2" align="center"><strong><?php echo $module_action_title; ?></strong></td>
        </tr>
        <tr>
            <td align="right">Page Name:</td>
            <td align="left"><?php echo $arrRecord['page_name']; ?></td>
        </tr>
        <tr>
            <td align="right">Page Heading:</td>
            <td align="left"><?php echo $arrRecord['page_heading']; ?></td>
        </tr>
         <tr>
            <td align="right">Meta Title:</td>
            <td align="left"><?php echo $arrRecord['meta_title']; ?></td>
        </tr>

        <tr>
            <td align="right">Meta Description:</td>
            <td align="left"><?php echo $arrRecord['meta_description']; ?></td>
        </tr>
        <tr>
            <td align="right">Meta Keywords:</td>
            <td align="left"><?php echo $arrRecord['meta_keywords']; ?></td>
        </tr>
        <tr>
            <td align="right">Page Content:</td>
            <td align="left"><?php echo $arrRecord['page_content']; ?></td>
        </tr>
        <tr>
            <td align="right">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
      
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'site/cms_page_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/site/cms_page_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'site/edit_cms_page')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/site/edit_cms_page/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-primary">Edit</a>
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

