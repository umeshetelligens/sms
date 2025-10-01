<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
?>
<div id="content" class="card-box overhidden">
<form name="submit" id="add_student_details_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <?php
            $this->load->view('common/form_heading_msg');
        ?>
     <div class="inputForm col-xs-9 ">
        
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Father's Name:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                    <div class="col-md-4" ><input type="text" name="fatherFirstName" class="form-control" id="fatherFirstName" value="<?php echo !empty($arrRecord['fatherFirstName'])?$arrRecord['fatherFirstName']:''; ?>" placeholder="Enter first name" autofocus></div>
                    <div class="col-md-4"><input type="text" name="fatherMiddleName" class="form-control" value="<?php echo !empty($arrRecord['fatherMiddleName'])?$arrRecord['fatherMiddleName']:''; ?>" placeholder="Enter middle name"></div>
                    <div class="col-md-4"><input type="text" name="fatherLastName" class="form-control" value="<?php echo !empty($arrRecord['fatherLastName'])?$arrRecord['fatherLastName']:''; ?>" placeholder="Enter last name"></div>
                 </div>
            </div>
        </div>
		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Father Company:</label>
            <div class="col-sm-8">
                <input type="text" name="fat_comp" id="fat_comp" class="form-control" value="<?php echo !empty($arrRecord['fat_comp'])?$arrRecord['fat_comp']:''; ?>" placeholder="please enter father company">
                
            </div>
        </div>
		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Father Aadhar No:</label>
            <div class="col-sm-8">
                <input type="text" name="fat_aadhar" id="fat_aadhar" class="form-control unum" value="<?php echo !empty($arrRecord['fat_aadhar'])?$arrRecord['fat_aadhar']:''; ?>" placeholder="please enter father aadhar number">
                
            </div>
        </div>
		
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mother's Name:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                    <div class="col-md-4"> <input type="text" name="motherFirstName" id="motherFirstName" class="form-control" value="<?php echo !empty($arrRecord['motherFirstName'])?$arrRecord['motherFirstName']:''; ?>" placeholder="Enter first name"></div>
                    <div class="col-md-4"><input type="text" name="motherMiddleName"  class="form-control" value="<?php echo !empty($arrRecord['motherMiddleName'])?$arrRecord['motherMiddleName']:''; ?>"  placeholder="Enter middle name"></div>
                    <div class="col-md-4"><input type="text" name="motherLastName"  class="form-control" value="<?php echo !empty($arrRecord['motherLastName'])?$arrRecord['motherLastName']:''; ?>" placeholder="Enter last name"></div>
                </div>
            </div>
        </div>
		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mother Company:</label>
            <div class="col-sm-8">
                <input type="text" name="mot_comp" id="mot_comp" class="form-control" value="<?php echo !empty($arrRecord['mot_comp'])?$arrRecord['mot_comp']:''; ?>" placeholder="please enter mother company">
                
            </div>
        </div>
		<div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mother Aadhar No:</label>
            <div class="col-sm-8">
                <input type="text" name="mot_aadhar" id="mot_aadhar" class="form-control unum" value="<?php echo !empty($arrRecord['mot_aadhar'])?$arrRecord['mot_aadhar']:''; ?>" placeholder="please enter mother aadhar number">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
                <input type="text" name="mobileNumber" id="mobileNumber" class="form-control unum" value="<?php echo !empty($arrRecord['mobileNumber'])?$arrRecord['mobileNumber']:''; ?>" placeholder="please enter mobile no">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date Of Birth(yyyy-mm-dd):<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
               <div class="input-group">
                    <input type="text" class="form-control" name="dateOfBirth" id="dateOfBirth" value="<?php echo !empty($arrRecord['dateOfBirth'])?$arrRecord['dateOfBirth']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars1('dateOfBirth', 'dateOfBirthImg')" id="dateOfBirthImg" title="click to change date" /></span>
               </div>  
         </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date of Joining(yyyy-mm-dd):</label>
            <div class="col-sm-8">
              <div class="input-group">
                    <input type="text" name="dateOfJoining" class="form-control" id="dateOfJoining" value="<?php echo !empty($arrRecord['dateOfJoining'])?$arrRecord['dateOfJoining']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('dateOfJoining', 'dateOfJoiningImg')" id="dateOfJoiningImg" title="click to change date" /></span>
               </div>  
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date of Leaving(yyyy-mm-dd):</label>
            <div class="col-sm-8">
                <div class="input-group">
                   <input type="text" name="dateOfLeaving" class="form-control" id="dateOfLeaving" value="<?php echo !empty($arrRecord['dateOfLeaving'])?$arrRecord['dateOfLeaving']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('dateOfLeaving', 'dateOfLeavingImg')" id="dateOfLeavingImg" title="click to change date" /></span>
               </div> 
           </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Height:</label>
            <div class="col-sm-8">
                <div class="input-group">
                   <input type="text" class="form-control unum" name="height" id="height" value="<?php echo !empty($arrRecord['height'])?$arrRecord['height']:''; ?>" placeholder="please enter height">
                    <span class="input-group-addon">cm</span>
               </div> 
               
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Weight:</label>
            <div class="col-sm-8">
                 <div class="input-group">
                  <input type="text" class="form-control unum" name="weight" id="weight" value="<?php echo !empty($arrRecord['weight'])?$arrRecord['weight']:''; ?>" placeholder="please enter weight">
                    <span class="input-group-addon">kg</span>
               </div> 
                </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Blood Group:</label>
            <div class="col-sm-8">
                <input type="text" name="bloodGroup" class="form-control" id="bloodGroup" value="<?php echo !empty($arrRecord['bloodGroup'])?$arrRecord['bloodGroup']:''; ?>" placeholder="please enter blood group">
                </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Aadhar Number:</label>
            <div class="col-sm-8">
                <input type="text" size="20"  class="form-control unum" name="aadharNo" id="aadharNo" value="<?php echo !empty($arrRecord['aadharNo'])?$arrRecord['aadharNo']:''; ?>" placeholder="please enter Aadhaar no">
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
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:</label>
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
                <select class="form-control" onchange="get_child_values1('distirct',this.value,'permanentAddressDistrictId','District','')" name="permanentAddressStateId" id="permanentAddressStateId">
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
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:</label>
            <div class="col-sm-8">
                <div class="row">                    
                        <div class="col-md-2" ><input type="text" name="permanentAddressCountryCode" class="form-control unum" id="permanentAddressCountryCode" value="<?php echo !empty($arrRecord['permanentAddressCountryCode'])?$arrRecord['permanentAddressCountryCode']:''; ?>" placeholder="country code"></div>
                     <div class="col-md-3"><input type="text"  name="permanentAddressStdCode" class="form-control unum" id="permanentAddressStdCode" value="<?php echo !empty($arrRecord['permanentAddressStdCode'])?$arrRecord['permanentAddressStdCode']:''; ?>" placeholder="std code"></div>
                     <div class="col-md-7"><input type="text"  name="permanentAddressPhoneNumber" class="form-control unum" id="permanentAddressPhoneNumber" value="<?php echo !empty($arrRecord['permanentAddressPhoneNumber'])?$arrRecord['permanentAddressPhoneNumber']:''; ?>" placeholder="phone number"></div>
                    <div class="col-xs-12"> Country Code - STD Code - Phone Number</div>
                </div>
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control unum" name="permanentAddressMobileNumber" id="permanentAddressMobileNumber" value="<?php echo !empty($arrRecord['permanentAddressMobileNumber'])?$arrRecord['permanentAddressMobileNumber']:''; ?>" placeholder="please enter mobile number">
          
            </div>
        </div>

        <div class="row"><div class="col-xs-12 padding-0"><h4>Correspondence Address: </h4>
                            <input id="caSaPa" class="js-switch" type="checkbox" <?php echo !empty($arrRecord['caSaPa'])?' checked="checked"':''; ?> name="caSaPa" value="1" onclick="caSaPaClick();"> <i>same as permanent address</i>


        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 1:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="correspondenceAddress1" id="correspondenceAddress1" value="<?php echo !empty($arrRecord['correspondenceAddress1'])?$arrRecord['correspondenceAddress1']:''; ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="correspondenceAddress2" id="correspondenceAddress2" value="<?php echo !empty($arrRecord['correspondenceAddress2'])?$arrRecord['correspondenceAddress2']:''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Country:</label>
            <div class="col-sm-8 mt-9">
                India        
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">State:</label>
            <div class="col-sm-8">
                 <select class="form-control form-control-auto" onchange="get_child_values1('distirct',this.value,'correspondenceAddressDistrictId','District','')" name="correspondenceAddressStateId" id="correspondenceAddressStateId">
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
            <label class="col-md-3 padding-0 mt-9" for="email">District:</label>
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
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:</label>
            <div class="col-sm-8">
               <div class="row">                    
                    <div class="col-md-2"><input type="text" size="3" class="form-control unum" name="correspondenceAddressCountryCode" id="correspondenceAddressCountryCode" value="<?php echo !empty($arrRecord['correspondenceAddressCountryCode'])?$arrRecord['correspondenceAddressCountryCode']:''; ?>"></div>
                    <div class="col-md-3"><input type="text" class="form-control unum" size="6" name="correspondenceAddressStdCode" id="correspondenceAddressStdCode" value="<?php echo !empty($arrRecord['correspondenceAddressStdCode'])?$arrRecord['correspondenceAddressStdCode']:''; ?>"></div>
                    <div class="col-md-7"><input type="text" class="form-control unum" size="10" name="correspondenceAddressPhoneNumber" id="correspondenceAddressPhoneNumber" value="<?php echo !empty($arrRecord['correspondenceAddressPhoneNumber'])?$arrRecord['correspondenceAddressPhoneNumber']:''; ?>"></div>
                </div>
                   Country Code - STD Code - Phone Number
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
               <input type="text" class="form-control unum" name="correspondenceAddressMobileNumber" id="correspondenceAddressMobileNumber" value="<?php echo !empty($arrRecord['correspondenceAddressMobileNumber'])?$arrRecord['correspondenceAddressMobileNumber']:''; ?>">
            
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-12 padding-0 mt-9" for="email">
                 <?php
                if(check_module_action_access($actionLists, 'student/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL."/student/edit/".$this->uri->rsegments[3];?>" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
                
                <input type="hidden" id="goToNext" name="goToNext" value="0" />
            </label>
        </div>


</div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>


<script>


function setupCalendars1() {
    var dateOfBirth = $('#dateOfBirth').val();
    $('#dateOfBirth').datetimepicker({
	timepicker:false,
	format:'Y-m-d',
	maxDate: '0',
	formatDate:'Y/m/d'
    });
    $('#dateOfBirth').datetimepicker('show');
    //console.log('b');
}


function get_child_values1(childName, parentValue, childContainerId, childContainerName, childOtherContainerId){
	
    if(parentValue=='' && childContainerId!=''){
        document.getElementById(childContainerId).innerHTML='<option value="">Select '+childContainerName+'</option>';
    }else if(parentValue=='other'){
        document.getElementById(childOtherContainerId).value='';document.getElementById(childOtherContainerId).style.display='block';
    }else{
        //console.log(childOtherContainerId);
        if(childOtherContainerId!='')
            document.getElementById(childOtherContainerId).style.display='none';
        
        if(childName!=''){
            
            $.ajax({
                type: "GET",
                url:  "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_dropdown_child_value",
                data: {parentValue: parentValue, childName: childName},
                success: function(response) { 
						console.log(response);
						debugger;
                        var res = response;
                        //alert(childName);alert(res);
                        if (childName == 'distirct') {
                            document.getElementById(childContainerId).innerHTML = '<option value="0">Select '+childContainerName+'</option>' + res;
							$("#correspondenceAddressDistrictId").append(res);
							
							//document.getElementById(correspondenceAddressDistrictId).innerHTML = res;
							
                        }
                    }
              });
        }
    }
    
}
</script>

