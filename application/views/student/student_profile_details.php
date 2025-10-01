<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
//$this->load->view('student/student_sub_menu');
?>
<div id="content" class="card-box overhidden">
<form name="submit" id="add_student_details_update_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal"   enctype="multipart/form-data">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <?php
            $this->load->view('common/form_heading_msg');
        ?>
     <div class="inputForm col-xs-9 ">
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Student Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <div class="row">   
                     <div class="col-md-4" ><input type="text" class="form-control" name="firstName" value="<?php echo !empty($arrRecord1['firstName'])?$arrRecord1['firstName']:''; ?>" autofocus></div>
                    <div class="col-md-4" ><input type="text" class="form-control" name="middleName" value="<?php echo !empty($arrRecord1['middleName'])?$arrRecord1['middleName']:''; ?>"></div>
                    <div class="col-md-4" ><input type="text" class="form-control" name="lastName" value="<?php echo !empty($arrRecord1['lastName'])?$arrRecord1['lastName']:''; ?>"></div>
             </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Gender<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="radio" class="flat" name="gender" <?php if(empty($arrRecord1['gender']) || $arrRecord1['gender']=='M'){echo 'checked="checked"';} ?>  value="M">&nbsp;Male
                <input type="radio" class="flat" name="gender" <?php if(!empty($arrRecord1['gender']) && $arrRecord1['gender']=='F'){echo 'checked="checked"';} ?> value="F">&nbsp;Female
            </div>
        </div>
        
         <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Profile Pic. :</label>
            <div class="col-sm-8">
                  <input type="file" class="form-control" name="profilePic">
                <?php echo !empty($arrRecord1['profilePic'])?'<p><img class="profileImg"  src="'.SITE_ROOT_URL.'/public/site_content/student_images/200X200/'.$arrRecord1['profilePic']."?time=".time().'" /></p>':''; ?>
             
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Father's Name:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                    <div class="col-md-4" ><input type="text" name="fatherFirstName" class="form-control" id="fatherFirstName" value="<?php echo !empty($arrRecord['fatherFirstName'])?$arrRecord['fatherFirstName']:''; ?>" placeholder="Enter first name" autofocus></div>
                    <div class="col-md-4"><input type="text" name="fatherMiddleName" class="form-control" value="<?php echo !empty($arrRecord['fatherMiddleName'])?$arrRecord['fatherMiddleName']:''; ?>" placeholder="Enter middle name"></div>
                    <div class="col-md-4"><input type="text" name="fatherLastName" class="form-control" value="<?php echo !empty($arrRecord['fatherLastName'])?$arrRecord['fatherLastName']:''; ?>" placeholder="Enter last name"></div>
                 </div>
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mother's Name:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                    <div class="col-md-4"> <input type="text" name="motherFirstName" id="motherFirstName" class="form-control" value="<?php echo !empty($arrRecord['motherFirstName'])?$arrRecord['motherFirstName']:''; ?>" placeholder="Enter first name"></div>
                    <div class="col-md-4"><input type="text" name="motherMiddleName"  class="form-control" value="<?php echo !empty($arrRecord['motherMiddleName'])?$arrRecord['motherMiddleName']:''; ?>"  placeholder="Enter middle name"></div>
                    <div class="col-md-4"><input type="text" name="motherLastName"  class="form-control" value="<?php echo !empty($arrRecord['motherLastName'])?$arrRecord['motherLastName']:''; ?>" placeholder="Enter last name"></div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" name="mobileNumber" id="mobileNumber" class="form-control" value="<?php echo !empty($arrRecord['mobileNumber'])?$arrRecord['mobileNumber']:''; ?>" placeholder="please enter mobile no">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date Of Birth(yyyy-mm-dd):<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
               <div class="input-group">
                    <input type="text" class="form-control" name="dateOfBirth" id="dateOfBirth" value="<?php echo !empty($arrRecord['dateOfBirth'])?$arrRecord['dateOfBirth']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('dateOfBirth', 'dateOfBirthImg')" id="dateOfBirthImg" title="click to change date" /></span>
               </div>  
         </div>
        </div>
        <!--  <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date of Joining(yyyy-mm-dd):<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
              <div class="input-group">
                    <input type="text" name="dateOfJoining" class="form-control" id="dateOfJoining" value="<?php echo !empty($arrRecord['dateOfJoining'])?$arrRecord['dateOfJoining']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('dateOfJoining', 'dateOfJoiningImg')" id="dateOfJoiningImg" title="click to change date" /></span>
               </div>  
            </div>
        </div> -->
        <!--  <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date of Leaving(yyyy-mm-dd):<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <div class="input-group">
                   <input type="text" name="dateOfLeaving" class="form-control" id="dateOfLeaving" value="<?php echo !empty($arrRecord['dateOfLeaving'])?$arrRecord['dateOfLeaving']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('dateOfLeaving', 'dateOfLeavingImg')" id="dateOfLeavingImg" title="click to change date" /></span>
               </div> 
           </div>
        </div> -->
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Height:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <div class="input-group">
                   <input type="text" class="form-control" name="height" id="height" value="<?php echo !empty($arrRecord['height'])?$arrRecord['height']:''; ?>" placeholder="please enter height">
                    <span class="input-group-addon">cm</span>
               </div> 
               
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Weight:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <div class="input-group">
                  <input type="text" class="form-control" name="weight" id="weight" value="<?php echo !empty($arrRecord['weight'])?$arrRecord['weight']:''; ?>" placeholder="please enter weight">
                    <span class="input-group-addon">kg</span>
               </div> 
                </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Blood Group:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" name="bloodGroup" class="form-control" id="bloodGroup" value="<?php echo !empty($arrRecord['bloodGroup'])?$arrRecord['bloodGroup']:''; ?>" placeholder="please enter blood group">
                </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Aadhar Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" size="20"  class="form-control" name="aadharNo" id="aadharNo" value="<?php echo !empty($arrRecord['aadharNo'])?$arrRecord['aadharNo']:''; ?>" placeholder="please enter Aadhaar no">
            </div>
        </div>
        <div class="row"><div class="col-xs-12 padding-0"><h4>Permanent Address:</h4><hr style="width:30px;border-top:2px solid #3c8dbc;float:left;margin-top:0px;"></div></div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 1:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8"> 
                <input type="text" class="form-control" name="permanentAddress1" id="permanentAddress1" value="<?php echo !empty($arrRecord['permanentAddress1'])?$arrRecord['permanentAddress1']:''; ?>" placeholder="please enter address">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text"  class="form-control" name="permanentAddress2" id="permanentAddress2" value="<?php echo !empty($arrRecord['permanentAddress2'])?$arrRecord['permanentAddress2']:''; ?>" placeholder="please enter address">
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Country:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8 mt-9">
                India        
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">State:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <select class="form-control" onchange="get_child_values('distirct',this.value,'permanentAddressDistrictId','District','')" name="permanentAddressStateId" id="permanentAddressStateId">
                    <option value="">Select State</option>
                    <?php
                    for($i=0; $i<count($states); $i++){
                        $sel='';
                        if($arrRecord['permanentAddressStateId']==$states[$i]['id'])
                            $sel=' selected="selected"';
                        
                        echo '<option'.$sel.' value="'.$states[$i]['id'].'">'.$states[$i]['name'].'</option>';
                    }
                    ?>
                </select>    
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">District:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <select class="form-control " onchange="get_child_values('',this.value,'','','permanentAddressOtherDistirct')" name="permanentAddressDistrictId" id="permanentAddressDistrictId">
                    <option value="">Select District</option>
                    <?php
                    $otherDistirctStyle='none';
                    if(!empty($permanentAddressCity)){
                        for($i=0; $i<count($permanentAddressCity); $i++){
                            $sel='';
                            if($arrRecord['permanentAddressDistrictId']==$permanentAddressCity[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="'.$permanentAddressCity[$i]['id'].'">'.$permanentAddressCity[$i]['name'].'</option>';
                        }
                        
                        $sel='';
                        if($arrRecord['permanentAddressDistrictId']==0 && !empty($arrRecord['permanentAddressOtherDistirct'])){
                            $otherDistirctStyle='block';
                            $sel=' selected="selected"';
                        }
                                
                        
                        echo '<option'.$sel.' value="other">Other</option>';
                    }
                    ?>
                </select> <input type="text" style="display:<?php echo $otherDistirctStyle; ?>" name="permanentAddressOtherDistirct" id="permanentAddressOtherDistirct" value="<?php echo !empty($arrRecord['permanentAddressOtherDistirct'])?$arrRecord['permanentAddressOtherDistirct']:''; ?>">
                 
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <div class="row">                    
                        <div class="col-md-2" ><input type="text" name="permanentAddressCountryCode" class="form-control" id="permanentAddressCountryCode" value="<?php echo !empty($arrRecord['permanentAddressCountryCode'])?$arrRecord['permanentAddressCountryCode']:''; ?>" placeholder="country code"></div>
                     <div class="col-md-3"><input type="text"  name="permanentAddressStdCode" class="form-control" id="permanentAddressStdCode" value="<?php echo !empty($arrRecord['permanentAddressStdCode'])?$arrRecord['permanentAddressStdCode']:''; ?>" placeholder="std code"></div>
                     <div class="col-md-7"><input type="text"  name="permanentAddressPhoneNumber" class="form-control" id="permanentAddressPhoneNumber" value="<?php echo !empty($arrRecord['permanentAddressPhoneNumber'])?$arrRecord['permanentAddressPhoneNumber']:''; ?>" placeholder="phone number"></div>
                    <div class="col-xs-12"> Country Code - STD Code - Phone Number</div>
                </div>
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="permanentAddressMobileNumber" id="permanentAddressMobileNumber" value="<?php echo !empty($arrRecord['permanentAddressMobileNumber'])?$arrRecord['permanentAddressMobileNumber']:''; ?>" placeholder="please enter mobile number">
          
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 padding-0">
                <h4>Correspondence Address: </h4>
                <hr style="width:30px;border-top:2px solid #3c8dbc;float:left;margin-top:0px;">
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 1:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="correspondenceAddress1" id="correspondenceAddress1" value="<?php echo !empty($arrRecord['correspondenceAddress1'])?$arrRecord['correspondenceAddress1']:''; ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="correspondenceAddress2" id="correspondenceAddress2" value="<?php echo !empty($arrRecord['correspondenceAddress2'])?$arrRecord['correspondenceAddress2']:''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Country:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8 mt-9">
                India        
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">State:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <select class="form-control form-control-auto" onchange="get_child_values('distirct',this.value,'correspondenceAddressDistrictId','District','')" name="correspondenceAddressStateId" id="correspondenceAddressStateId">
                    <option value="">Select State</option>
                    <?php
                    for($i=0; $i<count($states); $i++){
                        $sel='';
                        if($arrRecord['correspondenceAddressStateId']==$states[$i]['id'])
                            $sel=' selected="selected"';
                            
                        echo '<option'.$sel.' value="'.$states[$i]['id'].'">'.$states[$i]['name'].'</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">District:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <select  class="form-control form-control-auto" onchange="get_child_values('',this.value,'','','correspondenceAddressOtherDistirct')" name="correspondenceAddressDistrictId" id="correspondenceAddressDistrictId">
                    <option value="">Select District</option>
                    <?php
                    $otherDistirctStyle='none';
                    if(!empty($correspondenceAddressCity)){
                        for($i=0; $i<count($correspondenceAddressCity); $i++){
                            $sel='';
                            if($arrRecord['correspondenceAddressDistrictId']==$correspondenceAddressCity[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="'.$correspondenceAddressCity[$i]['id'].'">'.$correspondenceAddressCity[$i]['name'].'</option>';
                        }
                        
                        $sel='';
                        if($arrRecord['correspondenceAddressDistrictId']==0 && !empty($arrRecord['correspondenceAddressOtherDistirct'])){
                            $otherDistirctStyle='block';
                            $sel=' selected="selected"';
                        }
                                
                        
                        echo '<option'.$sel.' value="other">Other</option>';
                    }
                    ?>
                </select>
                <input type="text" style="display:<?php echo $otherDistirctStyle; ?>" name="correspondenceAddressOtherDistirct" id="correspondenceAddressOtherDistirct" value="<?php echo !empty($arrRecord['correspondenceAddressOtherDistirct'])?$arrRecord['correspondenceAddressOtherDistirct']:''; ?>">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
               <div class="row">                    
                    <div class="col-md-2"><input type="text" size="3" class="form-control" name="correspondenceAddressCountryCode" id="correspondenceAddressCountryCode" value="<?php echo !empty($arrRecord['correspondenceAddressCountryCode'])?$arrRecord['correspondenceAddressCountryCode']:''; ?>"></div>
                    <div class="col-md-3"><input type="text" class="form-control" size="6" name="correspondenceAddressStdCode" id="correspondenceAddressStdCode" value="<?php echo !empty($arrRecord['correspondenceAddressStdCode'])?$arrRecord['correspondenceAddressStdCode']:''; ?>"></div>
                    <div class="col-md-7"><input type="text" class="form-control" size="10" name="correspondenceAddressPhoneNumber" id="correspondenceAddressPhoneNumber" value="<?php echo !empty($arrRecord['correspondenceAddressPhoneNumber'])?$arrRecord['correspondenceAddressPhoneNumber']:''; ?>"></div>
                </div>
                   Country Code - STD Code - Phone Number
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
               <input type="text" class="form-control" name="correspondenceAddressMobileNumber" id="correspondenceAddressMobileNumber" value="<?php echo !empty($arrRecord['correspondenceAddressMobileNumber'])?$arrRecord['correspondenceAddressMobileNumber']:''; ?>">
            
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-12 padding-0 mt-9" for="email">           
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </label>
        </div>


</div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

