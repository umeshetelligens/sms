<?php
$this->load->view('common/header');
//include 'staff_menu.php';
//include 'staff_sub_menu.php';
?>

<div id="content" class="card-box">

<form name="submit"  enctype="multipart/form-data" id="frmEditStaff" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12 padding-0"><h3 class="pageHeading">Staff Profile Details</h3></div>
        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
       
       
        <tr>
            <td align="right">Staff Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <div class="row">                    
                    <div class="col-md-4" style="width:20%!important"><input type="text" name="firstName"  placeholder="First Name"  value="<?php echo !empty($arrRecord['firstName'])?$arrRecord['firstName']:''; ?>" autofocus></div>
                    <div class="col-md-4" style="width:20%!important;margin-left:10px;"> <input type="text" name="middleName"  placeholder="Middle Name" value="<?php echo !empty($arrRecord['middleName'])?$arrRecord['middleName']:''; ?>"></div>
                    <div class="col-md-4" style="width:20%!important;margin-left:10px;"> <input type="text" name="lastName"  placeholder="Last Name" value="<?php echo !empty($arrRecord['lastName'])?$arrRecord['lastName']:''; ?>"></div>
                </div>
            </td>
        </tr>
     
        <tr>
            <td align="right">Email<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="email" name="email" value="<?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>">
            </td>
        </tr>
      
        
         <tr>
            <td align="right">Profile Pic:</td>
            <td align="left">
                <input type="file" name="profilePic">
                
                    <?php echo !empty($arrRecord['profilePic'])?'<p><img class="profileImg" src="'.SITE_ROOT_URL.'/public/site_content/staff_images/200X200/'.$arrRecord['profilePic'].'"  height="200px"/></p>':''; ?>

            </td>
        </tr>        
      
        <tr>
           
            <td align="left">
                <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
                <input type="submit" name="goToNext" class="btn btn-success" value="Save & Continue" />
            </td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

