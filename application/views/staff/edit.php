<?php
$this->load->view('common/header');
include 'staff_menu.php';
include 'staff_sub_menu.php';
?>

<div id="content" class="card-box">

<form name="submit"  enctype="multipart/form-data" id="frmEditStaff" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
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
                <td align="right">Staff Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td align="left">
                    <select name="staffTypeId" class="select">
                        <option value="">Select Staff Type</option>
                        <?php
                        if (!empty($arrStaffType)) {
                            for ($i = 0; $i < count($arrStaffType); $i++) {
                                $sel = '';
                                if (!empty($arrRecord['staffTypeId']) && $arrRecord['staffTypeId'] == $arrStaffType[$i]['id'])
                                    $sel = ' selected="selected"';

                                echo '<option' . $sel . ' value="' . $arrStaffType[$i]['id'] . '">' . $arrStaffType[$i]['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>

                </td>
            </tr> 
		<tr>
            <td align="right">Emp Code:</td>
            <td align="left">
                <input type="text" name="e_code" value="<?php echo !empty($arrRecord['e_code'])?$arrRecord['e_code']:''; ?>">
            </td>
        </tr>
        <tr>
            <td align="right">Email<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="email" name="email" value="<?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>">
            </td>
        </tr>
        <tr>
            <td align="right">Username(login):</td>
            <td align="left">
                <input type="text" name="username" readonly value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>">
            </td>
        </tr>
        
         <tr>
            <td align="right">Gender:</td>
            <td align="left">
                <input type="radio" class="flat" name="gender" <?php if(empty($arrRecord['gender']) || $arrRecord['gender']=='M'){echo 'checked="checked"';} ?>  value="M">&nbsp;Male
                <input type="radio" class="flat" name="gender" <?php if(!empty($arrRecord['gender']) && $arrRecord['gender']=='F'){echo 'checked="checked"';} ?> value="F">&nbsp;Female
            </td>
        </tr>
       
        <tr>
            <td align="right">Joining Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" name="joiningDate" id="joiningDate" value="<?php echo !empty($arrRecord['joiningDate'])?$arrRecord['joiningDate']:''; ?>">&nbsp;
                &nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="umsCal('joiningDate', 'joiningDateImg')" id="joiningDateImg" title="click to change date" />
            </td>
        </tr>

         <tr>
            <td align="right">Leaving Date:</td>
            <td align="left">
                <input type="text" name="leavingDate" id="leavingDate" value="<?php echo !empty($arrRecord['leavingDate'])?$arrRecord['leavingDate']:''; ?>">&nbsp;
                &nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('leavingDate', 'leavingDateImg')" id="leavingDateImg" title="click to change date" />
            </td>
        </tr>
       
        <tr>
            <td align="right">Is Active:</td>
            <td align="left"><input class="flat" type="checkbox" <?php echo !empty($arrRecord['isActive'])?' checked="checked"':''; ?> name="isActive" value="1"> Active</td>
        </tr>
         <tr>
            <td align="right">Profile Pic(Size 200x200):</td>
            <td align="left">
              
                
                    <?php echo !empty($arrRecord['profilePic'])?'<p><img class="profileImg" src="'.SITE_ROOT_URL.'/public/site_content/staff_images/200X200/'.$arrRecord['profilePic'].'"  height="200px"/></p>':''; ?>
  <input type="file" name="profilePic">
            </td>
        </tr>
        <tr>
            <td align="right">Designation<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <?php
                if(!empty($od)){
                    //print_r($modules);
                    $totalRow=count($od);
                    echo '<div><table class="table">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                        
                        $checked='';
                        if(!empty($od[$i]['odId']))
                            $checked=' checked="checked"';
                            
                        $inputCheckbox ='<input '.$checked.' class="flat" type="checkbox" value="'.$od[$i]['id'].'" name="odId[]" id="action'.$od[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$od[$i]['id'].'">'.$od[$i]['name'].'</label>';
                            
                        
                        echo '<td>'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
      
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'staff/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/staff/listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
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
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.js"></script>


