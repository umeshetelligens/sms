<?php
$this->load->view('common/header');
//pr($arrRecord['pdf_path']);die;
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
            <td align="left" class="padding-0" width="180"><label>Notice Type</label></td>
            <td  class="padding-0" align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
       <tr>
            <td align="left" class="padding-0"><label>Description</label></td>
            <td align="left" class="padding-0"><?php echo $arrRecord['description']; ?></td>
        </tr>
        <tr>
            <td align="left" class="padding-0"><label>Description</label></td>
             <td> <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $arrRecord['pdf_path'] ?>">Download the PDF</a>
			 </td>
			 </tr>
         <tr>
            <td align="left" colspan="2" class="padding-0"><br> 
                <?php
                if(check_module_action_access($actionLists, 'notice/view_all_notice')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/notice/view_all_notice/" class="cancelButton btn btn-grey">Back</a>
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

