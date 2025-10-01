<?php
$this->load->view('common/header');
?>

<div id="content">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
      


        <tr>
            <td align="right">User Type:</td>
            <td align="left">
                <input type="radio"<?php echo (!isset($arrRecord['userType']) || (isset($arrRecord['userType']) && $arrRecord['userType']=='1'))?' checked="checked"':''; ?> name="userType" value="1"><lable for="passengerStudent"> Staff</lable>&nbsp;&nbsp;&nbsp;

                <input type="radio"<?php echo (isset($arrRecord['userType']) && $arrRecord['userType']=='2')?' checked="checked"':''; ?> id="passengerStaff"  name="userType" value="2"><lable for="passengerStaff"> Student</lable>

                 <input type="radio"<?php echo (isset($arrRecord['userType']) && $arrRecord['userType']=='3')?' checked="checked"':''; ?> id="passengerStaff"  name="userType" value="3"><lable for="passengerStaff"> Parent</lable>

            </td>
        </tr>

        <tr>
            <td align="right">Student ID/ Staff Id/ Parent Id:</td>
            <td align="left"><input type="text"  name="userId" value="<?php echo !empty($arrRecord['userId'])?$arrRecord['userId']:''; ?>"></td>
        </tr>
      
        <tr>
            <td align="right">
            </td>
            <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
        </tr>
       
    </table></div>
</form>

</div>
<?php

$this->load->view('common/footer');
?>

