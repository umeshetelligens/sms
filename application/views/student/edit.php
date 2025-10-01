<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');

?>

<div id="content" class="card-box overhidden">
     <?php
            $this->load->view('common/form_heading_msg');
        ?>


<div class="col-md-12">
<form name="edit_student_frm" id="edit_student_frm" class="form-horizontal" method="post"  enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
       

        <!-- new design -->
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <select class="form-control" name="academicYearId">
                        <option value="">Select Academic Year</option>
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel='';
                                if($arrRecord['academicYearId']==$acedemicYears[$i]['id'])
                                    $sel=' selected="selected"';
                                
                                    echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Admission Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <select class="form-control" name="admissionYearId">
                        <option value="">Select Admission Year</option>
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel='';
                                if($arrRecord['admissionYearId']==$acedemicYears[$i]['id'])
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
            </div>
        </div>
		
		
		
		
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Student Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <div class="row">   
                     <div class="col-md-4" ><input type="text" class="form-control" name="firstName" value="<?php echo !empty($arrRecord['firstName'])?$arrRecord['firstName']:''; ?>" autofocus></div>
                    <div class="col-md-4" ><input type="text" class="form-control" name="middleName" value="<?php echo !empty($arrRecord['middleName'])?$arrRecord['middleName']:''; ?>"></div>
                    <div class="col-md-4" ><input type="text" class="form-control" name="lastName" value="<?php echo !empty($arrRecord['lastName'])?$arrRecord['lastName']:''; ?>"></div>
             </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Gender<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="radio" class="flat" name="gender" <?php if(empty($arrRecord['gender']) || $arrRecord['gender']=='M'){echo 'checked="checked"';} ?>  value="M">&nbsp;Male
                <input type="radio" class="flat" name="gender" <?php if(!empty($arrRecord['gender']) && $arrRecord['gender']=='F'){echo 'checked="checked"';} ?> value="F">&nbsp;Female
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                  <select class="form-control" name="classSectionId">
                        <option value="">Select Class</option>
                        <?php
                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                if($arrRecord['classSectionId']==$classSection[$i]['id'])
                                    echo '<option selected="selected" value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                                else
                                    echo '<option value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">S.R. Id:</label>
            <div class="col-sm-8">
               <input type="text" class="form-control" readonly name="srId" value="<?php echo !empty($arrRecord['srId'])?$arrRecord['srId']:''; ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Roll No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
               <input type="text" size="3" class="form-control" name="rollNo" value="<?php echo !empty($arrRecord['rollNo'])?$arrRecord['rollNo']:''; ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Enrollment No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                 <input type="text" class="form-control" name="enrollmentNo" value="<?php echo !empty($arrRecord['enrollmentNo'])?$arrRecord['enrollmentNo']:''; ?>">
                <em>Board/University Reg./Enroll. No.</em>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Email ID<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-8">
                <input type="email" class="form-control" name="email" value="<?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>">
             </div>
        </div>
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Religion<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <select class="form-control" name="religion_id" id="religion_id">
                    <option value="">Select Religion</option>
                    <?php
                    if (!empty($religion_master)) {
                        for ($i = 0; $i < count($religion_master); $i++){
                            $sel='';
                            if($arrRecord['religion_id']==$religion_master[$i]['id'])
                                //$sel=' selected="selected"';
                                $sel=' selected="selected"';
								echo '<option'.$sel.' value="' . $religion_master[$i]['id'] . '">' . $religion_master[$i]['religion_name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Category<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <select class="form-control" name="category_id" id="category_id">
                    <option value="">Select Category</option>
                    <?php
                    if (!empty($category_master)) {
                        for ($i = 0; $i < count($category_master); $i++){
                            $sel='';
                            if($arrRecord['category_id']==$category_master[$i]['id'])
                                //$sel=' selected="selected"';
                                $sel=' selected="selected"';
								echo '<option'.$sel.' value="' . $category_master[$i]['id'] . '">' . $category_master[$i]['category_name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
			</div>
		</div>
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">House<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <select class="form-control" name="house_id" id="house_id">
                    <option value="">Select House</option>
                    <?php
                    if (!empty($category_master)) {
                        for ($i = 0; $i < count($house_master); $i++){
                            $sel='';
                            if($arrRecord['house_id']==$house_master[$i]['id'])
                                //$sel=' selected="selected"';
                                $sel=' selected="selected"';
								echo '<option'.$sel.' value="' . $house_master[$i]['id'] . '">' . $house_master[$i]['house_name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
			</div>
		</div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Username(login):</label>
            <div class="col-sm-8">
                   <input type="text" class="form-control" name="username" readonly value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>">
            </div>
        </div>       
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">Profile Pic. :</label>
            <div class="col-sm-8">
                  <input type="file" class="form-control" name="profilePic">
                <?php echo !empty($arrRecord['profilePic'])?'<p><img class="profileImg"  src="'.SITE_ROOT_URL.'/public/site_content/student_images/200X200/'.$arrRecord['profilePic']."?time=".time().'" /></p>':''; ?>
                  <!--<div class="bootstrap-filestyle input-group"><input type="text" class="form-control file-url-container"> <span class="group-span-filestyle input-group-btn" tabindex="0"><label for="filestyle-0" class="btn btn-default btn-upload-custom "><span class="icon-span-filestyle glyphicon glyphicon-folder-open"></span> <span class="buttonText">Choose file</span></label></span></div>-->
            </div>
        </div>
        <div class="form-group">
            <label class=" col-md-2 padding-0" for="email">Active :</label>
            <div class="col-sm-8">
                  <input class="flat" type="checkbox" <?php echo !empty($arrRecord['isActive'])?' checked="checked"':''; ?> name="isActive" value="1">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 padding-0 mt-9" for="email">
                 <?php
                if(check_module_action_access($actionLists, 'student/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/student/listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
            </label>
            <div class="col-sm-8 mt-9">
                  <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
                <input type="hidden" id="goToNext" name="goToNext" value="0" />
                <input type="submit" name="submit" onclick="return goToNextStep();" class="btn btn-success" value="Save & Continue" />
            </div>
        </div>
        <!-- new design END -->
    </div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

