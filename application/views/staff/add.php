<?php
$this->load->view('common/header');
include 'staff_menu.php';
?>

<style type="text/css"> .required:after {content: " *";color: red;font-weight: bolder;font-size: 20px;}
</style>
<div id="content" class="card-box overhidden">

<form name="submit" method="post" class="form-horizontal" autocomplete="off" id="frmStaff" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm col-md-10">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Staff Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-9">
				<div class="row">                    
                    <div class="col-md-4"><input type="text" class="form-control" placeholder="First Name" name="firstName" id="firstName" value="<?php echo !empty($arrRecord['firstName'])?$arrRecord['firstName']:''; ?>" autofocus></div>
                    <div class="col-md-4" > <input type="text" class="form-control"  placeholder="Middle Name" name="middleName" value="<?php echo !empty($arrRecord['middleName'])?$arrRecord['middleName']:''; ?>"></div>
                    <div class="col-md-4" ><input type="text" class="form-control"  placeholder="Last Name"  name="lastName" value="<?php echo !empty($arrRecord['lastName'])?$arrRecord['lastName']:''; ?>"></div>
                </div>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Staff Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-9">
					<select class="form-control" name="staffTypeId" id="staffTypeId">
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
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Emp Code:</label>
			<div class="col-sm-9">
				 <input type="text" class="form-control" name="e_code" value="" placeholder="Enter Emp Code">
			</div>
		</div>
		
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Email Id:<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
			<div class="col-sm-9">
				 <input type="email" class="form-control" name="email" value="" placeholder="Enter email-id">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Username(login):</label>
			<div class="col-sm-9">
				<input type="text" class="form-control" autocomplete="off" name="username" id="username" readonly placeholder="Enter username" value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Password:</label>
			<div class="col-sm-9">
				<input type="password" class="form-control" name="password" readonly id="password" value=""  autocomplete="new-password" placeholder="Enter password">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Joining Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-9">
				<div class="rows">        
					<div class="input-group">
							<input type="text" class="form-control" name="joiningDate" id="joiningDate" value="<?php echo !empty($arrRecord['joiningDate'])?$arrRecord['joiningDate']:''; ?>">
							<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="umsCal('joiningDate', 'joiningDateImg')" id="joiningDateImg" title="click to change date" /></span>
					</div>
				</div>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Gender:</label>
			<div class="col-sm-9">
				 <input type="radio" class="flat" name="gender" <?php if(empty($arrRecord['gender']) || $arrRecord['gender']=='M'){echo 'checked="checked"';} ?>  value="M">&nbsp;Male
                <input type="radio" class="flat" name="gender" <?php if(!empty($arrRecord['gender']) && $arrRecord['gender']=='F'){echo 'checked="checked"';} ?> value="F">&nbsp;Female
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Profile Pic(Size 200x200):</label>
			<div class="col-sm-9">
				 <input type="file" name="profilePic" id="profilePic">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Is Active:</label>
			<div class="col-sm-9">
				 <input class="flat" type="checkbox" <?php echo !empty($arrRecord['isActive'])?' checked="checked"':''; ?> name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email">Designation<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-9">
			<div class="row">
			<?php 
			  if(!empty($od)){
                    //print_r($modules);
                    $totalRow=count($od);
				 for($i=0; $i<($totalRow); $i++){
                        
                       echo '<div class="col-md-3">';
                            
                        $inputCheckbox ='<input class="flat" type="checkbox" value="'.$od[$i]['id'].'" name="odId[]" id="action'.$od[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$od[$i]['id'].'">'.$od[$i]['name'].'</label>';
                            
                        
                        echo ''.$inputCheckbox.'</div>';
                            
                          
			  }}
					?>
				</div>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-3 padding-0 mt-9" for="email"> <?php
                if(check_module_action_access($actionLists, 'staff/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/staff/listing/" class="cancelButton btn btn-grey"><i class="fa fa-arrow-left"></i></a>
                <?php } 
                ?></label>
			<div class="col-sm-9">
               
                
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
                &nbsp;&nbsp;
                <input type="hidden" id="goToNext" name="goToNext" value="0" />
                <input type="submit" name="submit" onclick="return goToNextStep();" class="btn btn-success" value="Save & Continue" />
			</div>
		</div>
		
		
		</div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.js"></script>

