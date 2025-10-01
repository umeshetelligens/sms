<?php
$this->load->view('common/header');
error_reporting(1);

?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" method="post" id="add_enquiry" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
		
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
            <tr >
                <td><label>Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"> 
                    <select class="form-control" name="academicYearId">
                        <option value="">Select Academic Year</option>
						<?php
						if (!empty($acedemicYears)) {
							for ($i = 0; $i < count($acedemicYears); $i++) {
								$sel = '';
								if ($arrRecord['academicYearId'] == $acedemicYears[$i]['id'])
									$sel = ' selected="selected"';

								echo '<option' . $sel . ' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
							}
						}
						?>
                    </select>

                </td>
			</tr>
			<tr>			
				 <td><label>Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control"  name="class_id">
					  <option value="">Select Class</option>
					<?php
					
					if (!empty($class)) {
						for ($i = 0; $i < count($class); $i++) {
							$sel = '';
							if ($arrRecord['class_id'] == $class[$i]['id'])
							$sel = ' selected="selected"';
							
							echo '<option' . $sel . ' value="' . $class[$i]['id'] . '">' . $class[$i]['name'] . '</option>';
						}
					}
					?>
										</select>

                </td>
            </tr> 
			
			<tr>			
				 <td><label>Mode of Enquiry<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control"  name="mode_of_enquiry">
					  <option value="">Mode of Enquiry</option>
					<?php
					
					if (!empty($mode_of_enquiry)) {
						for ($i = 0; $i < count($mode_of_enquiry); $i++) {
							echo '<option value="' . $mode_of_enquiry[$i]['id'] . '">' . $mode_of_enquiry[$i]['mode_name'] . '</option>';
						}
					}
					?>
				</select>

                </td>
            </tr>
           
		   <tr>			
				<td><label>Student Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"> <input type="text" name="student_name" placeholder="Enter Student Name"  class ="form-control" >
					
                </td>
            </tr> 
			
			 <tr>			
				<td><label>Father's Name:</label></td>
                <td align="left"> <input type="text" name="f_name" placeholder="Enter Father Name" class ="form-control" >
					
                </td>
            </tr> 
			 <tr>			
				<td><label>Mother's Name:</label></td>
                <td align="left"> <input type="text" name="m_name" placeholder="Enter Mother Name" class ="form-control" >
					
                </td>
            </tr> 
			
			 <tr>			
				<td><label>Current School:</label></td>
                <td align="left"> <input type="text" name="cur_school" placeholder="Enter Current School" class ="form-control" >
					
                </td>
            </tr> 
			
			 <tr>			
				<td><label>Mobile Number<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"> <input type="text" name="m_number" placeholder="Enter Mobile Number" class ="form-control unum" >
					
                </td>
            </tr> 
			
			 <tr>			
				<td><label>Address:</label></td>
                <td align="left"> <input type="text" name="s_address" placeholder="Enter Address" class ="form-control" >
					
                </td>
            </tr> 

 
           



            <tr>
                <td>
                    <?php
                    if(check_module_action_access($actionLists, 'enquiry/add')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/enquiry/add/" class="cancelButton btn btn-grey">Reset</a>
                    <?php } 
                    ?>
					<input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div>
		
		
		
		
		
		</div>
		
		
		
		
		
		
		
		
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
       

  

var feeCollectionStartDate;
         $("#feeCollectionStartDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               feeCollectionStartDate = $("#feeCollectionStartDate").val();
                                                           }
                                                           });
        $("#feeCollectionEndDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var feeCollectionEndDate = $("#feeCollectionEndDate").val();
                            if(feeCollectionStartDate>feeCollectionEndDate){
                                $("#feeCollectionEndDate").val('');
                                   alert('Please select valid Collection date');

                             }
             }
              });


        var validFrom;
         $("#validFrom").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               validFrom = $("#validFrom").val();
                                                           }
                                                           });
        $("#validTo").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var validTo = $("#validTo").val();
                            if(validFrom>validTo){
                                $("#validTo").val('');
                                   alert('Please select valid date');

                             }
             }
              });
</script> 

