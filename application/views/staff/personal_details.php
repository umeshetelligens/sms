<?php
$this->load->view('common/header');
include 'staff_menu.php';
include 'staff_sub_menu.php';
?>
<div id="content" class="card-box overhidden">

<form name="submit" method="post" id="frmPersonalDetails" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>



        <!-- new design personal detail START -->
        <div class="inputForm col-xs-9 ">
        
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Father's Name:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                    <div class="col-md-4" ><input type="text" class="form-control" name="fatherFirstName" placeholder="First Name" id="fatherFirstName" value="<?php echo !empty($arrRecord['fatherFirstName'])?$arrRecord['fatherFirstName']:''; ?>"></div>
                     <div class="col-md-4" ><input type="text" class="form-control" name="fatherMiddleName" placeholder="Middle Name" value="<?php echo !empty($arrRecord['fatherMiddleName'])?$arrRecord['fatherMiddleName']:''; ?>"></div>
                    <div class="col-md-4" ><input type="text"  class="form-control" name="fatherLastName" placeholder="Last Name" value="<?php echo !empty($arrRecord['fatherLastName'])?$arrRecord['fatherLastName']:''; ?>"></div>
                </div>
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mother's Name:</label>
            <div class="col-sm-8">
                 <div class="row">                    
                     <div class="col-md-4" ><input type="text" name="motherFirstName" class="form-control" placeholder="First Name" id="motherFirstName" value="<?php echo !empty($arrRecord['motherFirstName'])?$arrRecord['motherFirstName']:''; ?>"></div>
                     <div class="col-md-4" ><input type="text" name="motherMiddleName" class="form-control" placeholder="Middle Name" value="<?php echo !empty($arrRecord['motherMiddleName'])?$arrRecord['motherMiddleName']:''; ?>"></div>
                     <div class="col-md-4" ><input type="text" name="motherLastName" class="form-control" placeholder="Last Name" value="<?php echo !empty($arrRecord['motherLastName'])?$arrRecord['motherLastName']:''; ?>"></div>
            </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
                <input type="text" name="mobileNumber" class="form-control" id="mobileNumber" value="<?php echo !empty($arrRecord['mobileNumber'])?$arrRecord['mobileNumber']:''; ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Date Of Birth(yyyy-mm-dd):</label>
            <div class="col-sm-8">
               <div class="input-group">
                    <input type="text" readonly="true" name="dateOfBirth" class="form-control" id="dateOfBirth" value="<?php echo !empty($arrRecord['dateOfBirth'])?$arrRecord['dateOfBirth']:''; ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="umsCal('dateOfBirth', 'dateOfBirthImg')" id="dateOfBirthImg" title="click to change date" />
                </span>
               </div>  
         </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Marital Status:</label>
            <div class="col-sm-8">
              <div class="input-group">
                    <input type="radio" class="flat" name="maritalStatus" <?php if(empty($arrRecord['maritalStatus']) || $arrRecord['maritalStatus']=='1'){echo 'checked="checked"';} ?>  value="1">&nbsp;Single
                    <input type="radio" class="flat" name="maritalStatus" <?php if(!empty($arrRecord['maritalStatus']) && $arrRecord['maritalStatus']=='2'){echo 'checked="checked"';} ?> value="2">&nbsp;Married
            </div>  
            </div>
        </div>
        
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Height:</label>
            <div class="col-sm-8">
                <div class="input-group">
                   <input type="text" name="height"  id="height" class="form-control unum" value="<?php echo !empty($arrRecord['height'])?$arrRecord['height']:''; ?>">
                    <span class="input-group-addon">cm</span>
               </div> 
               
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Weight:</label>
            <div class="col-sm-8">
                 <div class="input-group">
                 <input type="text" name="weight" id="weight" class="form-control unum" value="<?php echo !empty($arrRecord['weight'])?$arrRecord['weight']:''; ?>">
                    <span class="input-group-addon">kg</span>
               </div> 
                </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Blood Group:</label>
            <div class="col-sm-8">
               <input type="text" name="bloodGroup" id="bloodGroup" class="form-control" value="<?php echo !empty($arrRecord['bloodGroup'])?$arrRecord['bloodGroup']:''; ?>">
           </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Aadhar Number:</label>
            <div class="col-sm-8">
                <input type="text" size="20" name="aadharNo" id="aadharNo" value="<?php echo !empty($arrRecord['aadharNo'])?$arrRecord['aadharNo']:''; ?>" class="form-control unum">
            </div>
        </div>
        <div class="row"><div class="col-xs-12 padding-0"><h4>Permanent Address:</h4><hr style="width:30px;border-top:2px solid #3c8dbc;float:left;margin-top:0px;"></div></div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 1:</label>
            <div class="col-sm-8"> 
                <input type="text" name="permanentAddress1" class="form-control" id="permanentAddress1" value="<?php echo !empty($arrRecord['permanentAddress1'])?$arrRecord['permanentAddress1']:''; ?>">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="permanentAddress2" id="permanentAddress2" value="<?php echo !empty($arrRecord['permanentAddress2'])?$arrRecord['permanentAddress2']:''; ?>">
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
            <label class="col-md-3 padding-0 mt-9" for="email">District:</label>
            <div class="col-sm-8">
                <select class="form-control" onchange="get_child_values('',this.value,'','','permanentAddressOtherDistirct')" name="permanentAddressDistrictId" id="permanentAddressDistrictId">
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
                </select>
                <br/><input type="text" style="display:<?php echo $otherDistirctStyle; ?>" name="permanentAddressOtherDistirct" id="permanentAddressOtherDistirct" value="<?php echo !empty($arrRecord['permanentAddressOtherDistirct'])?$arrRecord['permanentAddressOtherDistirct']:''; ?>">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:</label>
            <div class="col-sm-8">
                <div class="row">
                        <div class="col-md-2" ><input type="text" class="form-control unum" size="3" name="permanentAddressCountryCode" id="permanentAddressCountryCode" value="<?php echo !empty($arrRecord['permanentAddressCountryCode'])?$arrRecord['permanentAddressCountryCode']:''; ?>"></div>
                         <div class="col-md-3" ><input type="text" class="form-control unum" size="6" name="permanentAddressStdCode" id="permanentAddressStdCode" value="<?php echo !empty($arrRecord['permanentAddressStdCode'])?$arrRecord['permanentAddressStdCode']:''; ?>"></div>
                         <div class="col-md-7" ><input type="text" class="form-control unum" size="10" name="permanentAddressPhoneNumber" id="permanentAddressPhoneNumber" value="<?php echo !empty($arrRecord['permanentAddressPhoneNumber'])?$arrRecord['permanentAddressPhoneNumber']:''; ?>"></div>
                    <div class="col-xs-12"> Country Code - STD Code - Phone Number</div>
                </div>
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
                <input type="text" class="form-control unum" name="permanentAddressMobileNumber" id="permanentAddressMobileNumber" value="<?php echo !empty($arrRecord['permanentAddressMobileNumber'])?$arrRecord['permanentAddressMobileNumber']:''; ?>">
            
            </div>
        </div>

        <div class="row"><div class="col-xs-12 padding-0"><h4>Correspondence Address: <input id="caSaPa" class="js-switch" type="checkbox" class="pull-right" <?php echo !empty($arrRecord['caSaPa'])?' checked="checked"':''; ?> name="caSaPa" value="1"  onclick="caSaPaClick()"> <i>same as permanent address</i>
               </h4><hr style="width:30px;border-top:2px solid #3c8dbc;float:left;margin-top:0px;"></div></div>

        <div class="form-group cAddress">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 1:</label>
            <div class="col-sm-8">
                <input type="text" name="correspondenceAddress1" class="form-control" id="correspondenceAddress1" value="<?php echo !empty($arrRecord['correspondenceAddress1'])?$arrRecord['correspondenceAddress1']:''; ?>">
                </div>
        </div>
        <div class="form-group cAddress">
            <label class="col-md-3 padding-0 mt-9" for="email">Address Line 2:</label>
            <div class="col-sm-8">
               <input type="text" name="correspondenceAddress2" class="form-control" id="correspondenceAddress2" value="<?php echo !empty($arrRecord['correspondenceAddress2'])?$arrRecord['correspondenceAddress2']:''; ?>">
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
            <div class="col-sm-8 cAddress">
                 <select class="form-control" onchange="get_child_values1('distirct',this.value,'correspondenceAddressDistrictId','District','')" name="correspondenceAddressStateId" id="correspondenceAddressStateId">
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
            <div class="col-sm-8 cAddress">
                 <select class="form-control " onchange="get_child_values('',this.value,'','','correspondenceAddressOtherDistirct')" name="correspondenceAddressDistrictId" id="correspondenceAddressDistrictId">
                    <option value="">Select District</option>
                    <?php
                    $otherDistirctStyle='none';
                    if(!empty($permanentAddressCity)){
                        for($i=0; $i<count($permanentAddressCity); $i++){
                            $sel='';
                            if($arrRecord['correspondenceAddressDistrictId']==$permanentAddressCity[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="'.$permanentAddressCity[$i]['id'].'">'.$permanentAddressCity[$i]['name'].'</option>';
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
                <br/><input type="text" style="display:<?php echo $otherDistirctStyle; ?>" name="correspondenceAddressOtherDistirct" id="correspondenceAddressOtherDistirct" value="<?php echo !empty($arrRecord['correspondenceAddressOtherDistirct'])?$arrRecord['correspondenceAddressOtherDistirct']:''; ?>">
                
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Phone Number:</label>
            <div class="col-sm-8">
               <div class="row cAddress">   
                     <div class="col-md-2"><input type="text" size="3" class="form-control unum" name="correspondenceAddressCountryCode" id="correspondenceAddressCountryCode" value="<?php echo !empty($arrRecord['correspondenceAddressCountryCode'])?$arrRecord['correspondenceAddressCountryCode']:''; ?>"></div>
                     <div class="col-md-3"><input type="text" size="6" class="form-control unum" name="correspondenceAddressStdCode" id="correspondenceAddressStdCode" value="<?php echo !empty($arrRecord['correspondenceAddressStdCode'])?$arrRecord['correspondenceAddressStdCode']:''; ?>"></div>
                     <div class="col-md-7"><input type="text" size="10" class="form-control unum" name="correspondenceAddressPhoneNumber" id="correspondenceAddressPhoneNumber" value="<?php echo !empty($arrRecord['correspondenceAddressPhoneNumber'])?$arrRecord['correspondenceAddressPhoneNumber']:''; ?>"></div>
                </div>
                   Country Code - STD Code - Phone Number
            </div>
        </div>
         <div class="form-group">
            <label class="col-md-3 padding-0 mt-9" for="email">Mobile Number:</label>
            <div class="col-sm-8">
               <input type="text" name="correspondenceAddressMobileNumber" class="form-control unum" id="correspondenceAddressMobileNumber" value="<?php echo !empty($arrRecord['correspondenceAddressMobileNumber'])?$arrRecord['correspondenceAddressMobileNumber']:''; ?>">
            
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-12 padding-0 mt-9" for="email">
                <?php
                if(check_module_action_access($actionLists, 'staff/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/staff/edit/<?php echo $staff_id ;?>" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
                <input type="submit" name="goToNext" class="btn btn-success" value="Save & Continue" />
            </label>
        </div>


</div>
        <!-- new design personal detail END -->


       </div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>


<script>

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

