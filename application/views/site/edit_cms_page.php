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
                <td align="right">Page Name:</td>
                <td align="left"><input type="text" name="page_name" value="<?php echo $arrRecord['page_name']; ?>"></td>
            </tr>
            <tr>
                <td align="right">Page Heading:</td>
                <td align="left"><input type="text" name="page_heading" value="<?php echo $arrRecord['page_heading']; ?>"></td>
            </tr>

            <tr>
                <td align="right">Meta Title:</td>
                <td align="left"><input type="text" name="meta_title" value="<?php echo $arrRecord['meta_title']; ?>"></td>
            </tr>

            <tr>
                <td align="right">Meta Description:</td>
                <td align="left"><input type="text" name="meta_description" value="<?php echo $arrRecord['meta_description']; ?>"></td>
            </tr>
            <tr>
                <td align="right">Meta Keywords:</td>
                <td align="left"><input type="text" name="meta_keywords" value="<?php echo $arrRecord['meta_keywords']; ?>"></td>
            </tr>
            <tr>
                <td align="right">Page Content:</td>
                <td align="left">
                    <textarea name="page_content" id="page_content" ><?php echo $arrRecord['page_content']; ?></textarea>
                    <?php echo display_ckeditor($ckeditor); ?>

                </td>
            </tr>

            <tr>
                <td align="right">Active:</td>
                <td align="left"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></td>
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
                <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div>
    </form>

    </div>
<?php
$this->load->view('common/footer');
?>

