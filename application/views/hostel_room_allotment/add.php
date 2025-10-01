<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_room_allotment" name="add_room_allotment" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <input type="hidden" name="room_id" id="room_id" value="<?php echo $arrRecord['room_id']; ?>" />
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       <tr>
            <td align="right">Bed No<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
            <?php $room_details = $arrRecord['Hostel_room_detailss']; 
           
                    $avaible_beds = 0;
                            switch($room_details['room_sharing_properties']){
                            case 'Single':
                                $avaible_beds = 1;
                                break;
                            case 'Double':
                                $avaible_beds = 2;
                                break;
                            case '3 Bed':
                                $avaible_beds = 3;
                                break;
                            case '4 Bed':
                                $avaible_beds = 4;
                                break;
                            case '5 Bed':
                                $avaible_beds = 5;
                                break;
                            case '6 Bed':
                                $avaible_beds = 6;
                                break;
                          
                            default: 
                                break;
                            }
                         
            ?>
                
             <select name="bed_no" id="bed_no" class="select">
                      <option value="" selected="selected">-- Please Select Bed --</option>
                    <?php for($i=1;$i<=$avaible_beds;$i++){                        
                        $generated_bed_no = $room_details['room_no']*100+$i;
                       
                           if(!in_array($generated_bed_no,  array_values($arrRecord['allocated_beds']))) {
                        ?>
                      
                            <option value="<?php echo $generated_bed_no; ?>" <?php if($arrRecord['bed_no']==$generated_bed_no) echo 'selected'; ?> ><?php echo $generated_bed_no; ?></option>
                         <?php }//end if ?>    
                            
                            
                    <?php } ?>
                </select>
            </td>
        </tr>
         <tr>
            <td align="right">Alloted to<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
               
                <input type="radio" name="alloted_to" value="Student" checked="true" id="one" onclick="rtstsugs('Student');"> <label for="one">Student</label>
                <input type="radio" name="alloted_to" value="Staff" id="two" onclick="rtstsugs('Staff');"> <label for="two">Staff</label>
                
            </td>
        </tr>

        <tr id="student_tr">
            <td align="right">Student<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="alloted_person_id" id="alloted_Student_id" class="select"  style="width: 20% !important;">
                    <option value="">Select Student</option>
                    <?php
                     $arrStudents = $arrRecord['Students']; 
                    foreach($arrStudents as $k=>$students) { ?>
                        <option value="<?php echo $students['id']; ?>"><?php echo $students['registrationNo'].' - '.$students['name']; ?></option>
                    <?php } ?>
                </select>                
            </td>
        </tr>
        <tr id="staff_tr" style="display:none;">
            <td align="right">Staff<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="alloted_person_id" id="alloted_Staff_id" disabled="true" class="select">
                    <option value="">Select Staff</option>
                    <?php
                    $arrStaff = $arrRecord['Staff']; 
                    foreach($arrStaff as $k=>$staff) { ?>
                        <option value="<?php echo $staff['id']; ?>"><?php echo $staff['name']; ?></option>
                    <?php } ?>                    
                    
                </select>                
            </td>
        </tr>        
        
        
         
         <tr>
            <td align="right">Allocated date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">                
                     <input type="text" name="joining_date" id="joining_date" placeholder="Join date" value="<?php echo !empty($arrRecord['joining_date'])?$arrRecord['joining_date']:''; ?>" >&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('joining_date', 'attendanceDateImg')" id="attendanceDateImg" title="click to change date" />          
            </td>
        </tr>
         <tr>
            <td align="right">Leaving date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">                
                <input type="text" name="leaving_date" id="leaving_date" placeholder="Leaving date" value="<?php echo !empty($arrRecord['leaving_date'])?$arrRecord['leaving_date']:''; ?>" >&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('leaving_date', 'attendanceDateImgNew')" id="attendanceDateImgNew" title="click to change date" />                    
            </td>
        </tr>     
         <tr>
            <td align="right">Room fee<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">                
                <input type="text"  disabled="true"  value="<?php echo !empty($room_details['room_fee_per_year'])?$room_details['room_fee_per_year']:''; ?>" autofocus>&nbsp;          
            </td>
        </tr>         
                
              

        
        
      
        <tr>
             <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'hostel_room_allotment/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/hostel_room_allotment/listing" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <input type="submit" name="submit" class="btn btn-success" value="Allot" />               
            </td>
        </tr>
       
    </table></div>
</form>

</div>



<?php
$this->load->view('common/footer');
?>
<script type="text/javascript"> 
        $(document).ready(function() {
            $("#alloted_Student_id").select2();
            $("#alloted_Staff_id").select2();
        });    
        
 function rtstsugs(val){
     
    if(val=='Student'){
        $("#staff_tr").hide();
        $("#student_tr").show();
        
        $( "#alloted_Student_id" ).prop( "disabled", false );
        $( "#alloted_Staff_id" ).prop( "disabled", true );
        
        
    }
    if(val=='Staff'){
        $("#staff_tr").show();
        $("#student_tr").hide();
   
        $( "#alloted_Student_id" ).prop( "disabled", true );
        $( "#alloted_Staff_id" ).prop( "disabled", false );
    }  
    
 }   
 </script>
<script type="text/javascript">   
 var joining_date;
 $("#joining_date").datetimepicker({
             timepicker:false,
             closeOnDateSelect:true,
             closeOnTimeSelect: false,
             initTime: false,
             format: 'Y-m-d',
             minDate: 0,
             roundTime: 'ceil',
             onChangeDateTime: function(dp,$input){
                joining_date = $("#joining_date").val();
             }
            });
$("#leaving_date").datetimepicker({
             timepicker:false,
             closeOnDateSelect:true,
             closeOnTimeSelect: false,
             initTime: false,
             format: 'Y-m-d',
             onClose: function(current_time, $input){
                    var leaving_date = $("#leaving_date").val();
                    if(joining_date>leaving_date){
                        $("#leaving_date").val('');
                           alert('Please select correct date');

                     }
             }
      });
</script> 