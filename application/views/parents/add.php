<?php
$this->load->view('common/header');
?>
<div id="content" class="box box-primary">
<div class="panel-body">


<form  name="submit" method="post" id="add_parent" name="add_parent"  autocomplete="off" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
       <tr>
            <td width="140"><label>Parent Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
               <div class="row"><div class="col-md-4"> <input type="text" class="form-control" name="firstName" value="<?php echo !empty($arrRecord['firstName'])?$arrRecord['firstName']:''; ?>" placeholder="First name" autofocus></div>
                <div class="col-md-4"><input type="text" class="form-control" name="middleName" value="<?php echo !empty($arrRecord['middleName'])?$arrRecord['middleName']:''; ?>" placeholder="Middle name"></div>
                <div class="col-md-4"><input type="text" class="form-control" name="lastName" value="<?php echo !empty($arrRecord['lastName'])?$arrRecord['lastName']:''; ?>" placeholder="Last name"></div></div>
            </td>
        </tr>
        <tr>
            <td><label>Gender<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                <input type="radio" class="flat" name="gender" <?php if(empty($arrRecord['gender']) || $arrRecord['gender']=='M'){echo 'checked="checked"';} ?>  value="M">&nbsp;Male &nbsp;&nbsp;
                <input type="radio" class="flat" name="gender" <?php if(!empty($arrRecord['gender']) && $arrRecord['gender']=='F'){echo 'checked="checked"';} ?> value="F">&nbsp;Female
            </td>
        </tr>
        <tr>
            <td><label>Mobile No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                <input type="text" class="form-control"  name="mobileNumber" value="<?php echo !empty($arrRecord['mobileNumber'])?$arrRecord['mobileNumber']:''; ?>" placeholder="Mobile number">
            </td>
        </tr>
         <tr>
            <td><label>Profession<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                <input type="text" class="form-control"  name="profession" value="<?php echo !empty($arrRecord['profession'])?$arrRecord['profession']:''; ?>" placeholder="Profession">
            </td>
        </tr>
        <tr>
            <td><label>Profile Pic:</label></td>
            <td align="left">
                <input type="file" name="profilePic" class="umsfileUpload">
                <?php echo !empty($arrRecord['profilePic'])?'<p><img class="profileImg" src="'.SITE_ROOT_URL.'/public/site_content/parent_images/200X200/'.$arrRecord['profilePic'].'" /></p>':''; ?>
            </td>
        </tr>

        <tr>
            <td><label>Username(login)<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                                <input type="text" class="form-control" name="username1" autocomplete="off" value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>" style="display:none" placeholder="Username" autocomplete="off" placeholder="Username">

                <input type="text" class="form-control" name="username" autocomplete="off" value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>" placeholder="Username" autocomplete="off" placeholder="Username">
            </td>
        </tr>

        <tr>
            <td><label>Password<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                                <input type="password"  class="form-control" name="password11" value="" autocomplete="off" placeholder="Password"  autocomplete="off" placeholder="Password" style="display:none">

                <input type="password"  class="form-control" name="password" value="" autocomplete="off" placeholder="Password"  autocomplete="off" placeholder="Password">
            </td>
        </tr>

       

        <tr>
            <td><label>Email<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
            <td align="left">
                <input type="email" class="form-control" required pattern="[^.]+@[^.]+"  name="email" value="<?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>" placeholder="Email">
            </td>
        </tr>
       
        <tr>
            <td><label>Active:</label></td>
            <td align="left"><input class="flat" type="checkbox" <?php echo !empty($arrRecord['isActive'])?' checked="checked"':''; ?> name="isActive" value="1"></td>
        </tr>
        
      
        <tr>
             <td>
                <?php
                if(check_module_action_access($actionLists, 'parents/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/parents/listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Save" />               
            </td>
        </tr>
       
    </table></div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>
<script type="text/javascript">
</script>

