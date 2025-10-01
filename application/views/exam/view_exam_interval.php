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
           <table class="table table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
         <tr>
            <td align="left" width="190">Interval Name:</td>
            <td align="left"><?php echo $arrRecord['examIntervalName']; ?></td>
        </tr>
        <tr>
            <td align="left">Display Order:</td>
            <td align="left"><?php echo $arrRecord['flow']; ?></td>
        </tr>
        <tr>
            <td align="left">Use In Class Mark Sheet:</td>
            <td align="left"><?php if(!empty($arrRecord['useInClassMarkSheet'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
		
		 <tr>
            <td align="left">Use In Report Card:</td>
            <td align="left"><?php if(!empty($arrRecord['useInReportCard'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>

   
        <tr>
            <td align="left">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
      
        <tr>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'exam/exam_interval_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/exam/exam_interval_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'exam/edit_exam_interval')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/exam/edit_exam_interval/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-primary">Edit</a>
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

