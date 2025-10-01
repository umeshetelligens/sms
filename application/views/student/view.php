<?php
$this->load->view('common/header');
 if($userType ==1)
 {
	
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
 }

?>

<div id="content" class="card-box overhidden">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        
      
        <div class="col-md-10">

                 <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Registration Number:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['registrationNo'].''; ?>
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">S.R. ID:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['srId']; ?>
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Roll Number:</label>
                        <div class="col-md-8">                                
                                <?php echo ''.$arrRecord['rollNo']; ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Student Name:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']); ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Gender:</label>
                        <div class="col-md-8">
                                <?php echo ''; echo ($arrRecord['gender']=='M')?'Male':'Female'; ?>
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Class:</label>
                        <div class="col-md-8">
                             <?php echo ''.$arrRecord['className'].'-'.$arrRecord['classSectionName']; ?>
                        </div>
                    </div>
                    <div class=""><h4>Login Details</h4></div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Username:</label>
                        <div class="col-md-8">
                             <?php echo $arrRecord['username']; ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Email:</label>
                        <div class="col-md-8">
                             <?php echo $arrRecord['email']; ?>
                        </div>
                    </div>
                    <div class=""><h4>Student Details</h4></div>
                     <?php
        //if(check_module_action_access($actionLists, 'student/view_student_details') && !empty($arrRecordStudentDetails))
		{
        ?>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Father Name:</label>
                        <div class="col-md-8">
                              <?php
                                echo !empty($arrRecordStudentDetails['fatherFirstName'])?$arrRecordStudentDetails['fatherFirstName']:'';
                                echo !empty($arrRecordStudentDetails['fatherMiddleName'])?' '.$arrRecordStudentDetails['fatherMiddleName']:'';
                                echo !empty($arrRecordStudentDetails['fatherLastName'])?' '.$arrRecordStudentDetails['fatherLastName']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Mother Name:</label>
                        <div class="col-md-8">
                             <?php
                                echo !empty($arrRecordStudentDetails['motherFirstName'])?$arrRecordStudentDetails['motherFirstName']:'';
                                echo !empty($arrRecordStudentDetails['motherMiddleName'])?' '.$arrRecordStudentDetails['motherMiddleName']:'';
                                echo !empty($arrRecordStudentDetails['motherLastName'])?' '.$arrRecordStudentDetails['motherLastName']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Mobile Number:</label>
                        <div class="col-md-8">
                             <?php
                                echo !empty($arrRecordStudentDetails['mobileNumber'])?$arrRecordStudentDetails['mobileNumber']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Date of Birth:</label>
                        <div class="col-md-8">
                              <?php
                                echo !empty($arrRecordStudentDetails['dateOfBirth'])?$arrRecordStudentDetails['dateOfBirth']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Date of Joining:</label>
                        <div class="col-md-8">
                             <?php
                                echo !empty($arrRecordStudentDetails['dateOfJoining'])?$arrRecordStudentDetails['dateOfJoining']:'';
                                ?>
                        </div>
                    </div>
                    <!--<div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Marital Status:</label>
                        <div class="col-md-8">
                             <?php
                                echo (!empty($arrRecordStudentDetails['maritalStatus']) && $arrRecordStudentDetails['maritalStatus']==1)?'Single':'';
                                echo (!empty($arrRecordStudentDetails['maritalStatus']) && $arrRecordStudentDetails['maritalStatus']==2)?'Married':'';
                                ?>
                        </div>
                    </div>-->
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">House:</label>
                        <div class="col-md-8">
                             <?php
                                echo !empty($arrRecordStudentDetails['houseName'])?$arrRecordStudentDetails['houseName']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Height:</label>
                        <div class="col-md-8">
                             <?php
                            echo !empty($arrRecordStudentDetails['height'])?$arrRecordStudentDetails['height'].' cm':'';
                            ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Weight:</label>
                        <div class="col-md-8">
                             <?php
                                echo !empty($arrRecordStudentDetails['weight'])?$arrRecordStudentDetails['weight'].' kg':'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Blood Group:</label>
                        <div class="col-md-8">
                              <?php
                                echo !empty($arrRecordStudentDetails['bloodGroup'])?$arrRecordStudentDetails['bloodGroup']:'';
                                ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Aadhar Number:</label>
                        <div class="col-md-8">
                             <?php
                            echo !empty($arrRecordStudentDetails['aadharNo'])?$arrRecordStudentDetails['aadharNo']:'';
                            ?>
                        </div>
                    </div>
					
					<div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Sibling:</label>
                        <div class="col-md-8">
                            <?php
							if(!empty($arrRecordStudentSiblingDetails))
							foreach($arrRecordStudentSiblingDetails as $arrRecordStudentSiblingDetail){
								?>
							<a href="<?php echo SITE_ROOT_URL;?>/student/view/<?php echo $arrRecordStudentSiblingDetail['sibling_adm_no']; ?>"> <?php echo $arrRecordStudentSiblingDetail['name']; ?> </a>
								<?php
								
							}
                            ?>
                        </div>
                    </div>
					
                    <?php } ?>
                    
        </div>
         <div class="col-md-2">
             <?php 
            if(empty($arrRecord['profilePic']))
                $arrRecord['profilePic']=SITE_ROOT_URL.'/public/images/user_default.jpg';
            else
                $arrRecord['profilePic']=SITE_ROOT_URL."/public/site_content/student_images/200X200/".$arrRecord['profilePic']."?time=".time();
            echo !empty($arrRecord['profilePic'])?'<img   style="border:1px solid #f0f0f0;" class="profileImg" src="'.$arrRecord['profilePic'].'"  />':''; ?>
        </div>

      </div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

