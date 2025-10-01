<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

?>
  <div class="modal fade bs-example-modal-sm" id="orderModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm" style="width: 600px;">
                  <div class="modal-content">

                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                      </button>
                      <h4 class="modal-title" id="myModalLabel2">Enquiry Detail</h4>
                    </div>
						<div id="orderDetails" class="modal-body"></div>
                    <div class="modal-footer">
                      <button type="button" name="closeModelButton" class="btn btn-default" data-dismiss="modal">Close</button>
                      
                    </div>

                  </div>
                </div>
              </div>
<div id="content" class="box box-primary box-custom-0">
	<div class="panel">
<div class="panel-body">
<form name="submit" id="add_student_frm" class="form-horizontal" method="post"  enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

   
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		 <div class="inputForm col-xs-12">
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<select class="form-control" name="academicYearId" >
                        <option value="">Select Academic Year</option>
<?php
if (!empty($acedemicYears)) {
    for ($i = 0; $i < count($acedemicYears); $i++){
        $sel='';
        if($i==(count($acedemicYears)-1))
           // $sel=' selected="selected"';
            $sel='';
            echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
    }
        
}
?>
                    </select>
			</div>
			
			<a href="" onclick="modal_open()" class="danger btn btn-grey">Enquiry No</a>
			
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
        if($i==(count($acedemicYears)-1))
            //$sel=' selected="selected"';
            $sel='';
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
                <div class="col-md-4">
				
				<input type="hidden" name="enq_no_id" value="0">
				
				<input type="text"  class="form-control" name="firstName" value="<?php echo !empty($arrRecord['firstName'])?$arrRecord['firstName']:''; ?>" placeholder="Enter first name" ></div>
                <div class="col-md-4" ><input type="text" class="form-control" name="middleName" value="<?php echo !empty($arrRecord['middleName'])?$arrRecord['middleName']:''; ?>" placeholder="Enter middle name"></div>
                <div class="col-md-4" ><input type="text" class="form-control" name="lastName" value="<?php echo !empty($arrRecord['lastName'])?$arrRecord['lastName']:''; ?>" placeholder="Enter last name" ></div>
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
				 <select class="form-control" name="classSectionId" id="classSectionId">
                    <option value="">Select Class</option>
                    <?php
                    if (!empty($classSection)) {
                        for ($i = 0; $i < count($classSection); $i++){
                            $sel='';
                            if($classSectionId==$classSection[$i]['id'])
                                //$sel=' selected="selected"';
                                $sel=' selected="selected"';
                            echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">S.R. Id<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" readonly class="form-control" name="srId" value="<?php echo $max_srid[0]['srID_max']; ?>" placeholder=" Enter S.R.ID">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Roll No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" class="form-control" name="rollNo" value="<?php echo !empty($arrRecord['rollNo'])?$arrRecord['rollNo']:''; ?>" placeholder=" Enter Roll No">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Enrollment No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <input type="text" class="form-control" name="enrollmentNo" value="<?php echo !empty($arrRecord['enrollmentNo'])?$arrRecord['enrollmentNo']:''; ?>"  placeholder=" Enter Enrollment No">
                <em>Board/University Reg./Enroll. No.</em>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Email ID<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				 <input type="email" class="form-control" name="email" value="<?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>" placeholder=" Enter Email-ID">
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
                            if($religion_id==$religion_master[$i]['id'])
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
                            if($category_id==$category_master[$i]['id'])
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
                            if($house_id==$house_master[$i]['id'])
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
				  <input type="text" class="form-control" name="username" value="<?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>" placeholder="Enter username" autocomplete="off" readonly>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Password:</label>
			<div class="col-sm-8">
				  <input type="password" class="form-control" name="password" value="" placeholder=" Enter password" autocomplete="new-password" readonly>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Profile Pic. :</label>
			<div class="col-sm-8">
				  <input type="file" name="profilePic"  class="file-upload-custom" placeholder="select profile picture">
				  <!--<div class="bootstrap-filestyle input-group"><input type="text" class="form-control file-url-container"> <span class="group-span-filestyle input-group-btn" tabindex="0"><label for="filestyle-0" class="btn btn-default btn-upload-custom "><span class="icon-span-filestyle glyphicon glyphicon-folder-open"></span> <span class="buttonText">Choose file</span></label></span></div>-->
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Active :</label>
			<div class="col-sm-8">
				  <input class="flat" type="checkbox" <?php echo (!isset($arrRecord['isActive']) || !empty($arrRecord['isActive']))?' checked="checked"':''; ?> name="isActive" value="1">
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
		
		
	</div>
</form>
</div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>



<script>
function get_detail_eng (elem)
{
	var enq_id = $(elem).data("id");
	
	$('#orderModal').modal('toggle');
			$.ajax({
			  type: "GET",
			  data: {'enq_id':enq_id},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_enq_details", 
			  success: function(result){
					var enq_details =  JSON.parse(result);
					console.log(enq_details);		
					
					$("input[name='firstName']").val(enq_details[0]['student_name']);
					$("select[name='classSectionId']").val(enq_details[0]['class_id']+"-1");
					$("select[name='academicYearId']").val(enq_details[0]['academicYearId']);
					$("input[name='enq_no_id']").val(enq_details[0]['id']);
				}
			});
	
}
function modal_open()
{
		
		
			$.ajax({
			  type: "GET",
			  
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_enq_detail", 
			  success: function(result){
					var enq_details =  JSON.parse(result);
					var j = enq_details.length;
					var i=0;
					
					var body = "<table class='table'><tr ><td>#</td><td>Enq No</td><td>Name</td><td>Father Name</td><td>Mobile No</td></tr>" ;
					if(j>0)
					{
					for(i=0;i<j;i++)
					{
						body += "<tr   onclick='get_detail_eng(this)' style='cursor: pointer;' data-id="+ enq_details[i]['id'] +"  class=";
						if(i%2==0)
						{
						body += "row1";
						}
						else {
							body +=  "row2";
						}
						body += "><td>"+ (i+1) +"</td> <td> "+ enq_details[i]['enq_no']  +" </td> <td> "+ enq_details[i]['student_name']  +" </td> <td> "+ enq_details[i]['f_name']  +" </td> <td> "+ enq_details[i]['m_number']  +" </td>  </tr>"; 	
					}	
					}
					else
					{
						body += "<tr class=";
						if(i%2==0)
						{
						body += "row1";
						}
						else {
							body +=  "row2";
						}
						body += "><td colspan=5 align=center  style=color:red;>No Record Found</td>  </tr>"; 	
					}
					body += "</table>";
					$("#orderModal").modal();	
					$('#orderDetails').html(body);					
				}
			});
			
		
}
  
	
	

</script>


