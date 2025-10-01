<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm" ng-controller="AttendanceController" ng-init="initManageDailyStudentAttendance()">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="well overhidden">
		<div class="col-md-8 padding-0">
			<table class="table table-form"  align="center" cellspacing="1" cellpadding="2" border="0">

             <tr>
                <td width="140"><label>Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select required="required" class="form-control"  id="classSectionId" ng-model="classSectionId" ng-change="getStudentDailyAttendanceLecture(classSectionId)" name="classSectionId">
                           <?php

                           foreach($classSection as $arrClassSection){
                            $sel='';
                            if($arrClassSection['id']==$selClassSection)
                                $sel=' ng-selected="true"';
                            echo '<option'.$sel.' value="'.$arrClassSection['id'].'">'.$arrClassSection['name'].'</option>';
                           }
                           ?>                    
                    </select>

                    
                </td>
            </tr> 
             <tr>
                <td><label>Attendance Date:</label></td>
                <td align="left"><div class="input-group"><input type="text" class="form-control" readonly="true" id="attendanceDate" ng-model="attendanceDate" ng-change="getStudentDailyAttendanceLecture(attendanceDate)" name="attendanceDate" ng-init="attendanceDate='<?php echo $attendanceDate; ?>'"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('attendanceDate', 'attendanceDateImg')" id="attendanceDateImg" title="click to change date" /></span></div></td>
            </tr>
            <?php
            if(!empty($hasLectureWiseAttendance)){
                ?>
                <tr>
                    <td><label>Lecture:</label></td>
                    <td align="left">
                        <select required="required" ng-model="lectureTimeTableId" class="form-control" id="lectureTimeTableId" name="lectureTimeTableId">
                            <?php
                            foreach($arrLectureData as $arrOptionData){
                                $sel='';
                                if($arrOptionData['lectureTimeTableId']==$lectureTimeTableId)
                                    $sel=' ng-selected="true"';
                                $name=$arrOptionData['name'];
                                if(isset($arrOptionData['startTime']))
                                    $name .='('.$arrOptionData['startTime'].'-'.$arrOptionData['endTime'].')';

                                echo '<option'.$sel.' value="'.$arrOptionData['lectureTimeTableId'].'">'.$name.'</option>';
                               }
                               ?> 

                            
                        </select>

                    </td>
                </tr>
                <?php
            }
            ?>



            <tr>
                <td colspan="2">
                    <?php
                    

                    if(check_module_action_access($actionLists, 'attendance/manage_student_attendance_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/attendance/manage_student_attendance_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?><input type="submit" name="attendanceDateSubmit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div>
    
		</div>
        
    </div>



    
    
    <?php
    if(isset($data_records) && is_array($data_records) && count($data_records)>0)
    {
            ?>
            <hr/>
            

     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
    <tr class="headrow">
    <td>S.N.</td>   
    <td>Student</td>
    <td>Status</td>
    <td>Comment</td>
    <td><input type="submit" name="submitAttendance" class="btn btn-success" value="Update">

         <br/><label id="selectAllLabel">
                <input type="checkbox" id="check-all" checked="checked" name="check-all" onclick="check_uncheck_checkbox(this.checked);" class="flat selectAll" value="1" /> All</label>
    </td>
    </tr>
</thead>
            <?php
            $counter=0;
            foreach($data_records as $row)
            {
                $counter++;
                
                
                ?>
                <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
                <td><?php echo $counter; ?></td>
               
                <td><?php echo 'Roll No.: '.$row['rollNo'];echo '<br/>';
                          echo 'Name    : '.$row['name'];echo '<br/>';
                          if(!empty($row['fatherName']))
                            echo $row['guardianPrefix'].' '.$row['fatherName'].'<br/>';

                          echo 'S.R. Id: '.$row['srId'];echo '<br/>';
                          echo 'Class   : '.$row['classSectionName'];
                     ?></td>
                
                <td align="center">
                    <select name="status_<?php echo $row['studentId']; ?>">
                        <option value="1">P</option>
                        <option value="0"<?php if(isset($row['status']) && $row['status']=='0'){echo 'selected=\'selected\'';} ?>>A</option>
                    </select>    
                </td>
                <td align="center">
                    <textarea name="comment_<?php echo $row['studentId']; ?>"><?php echo $row['comment']; ?></textarea>
                </td>
                <td><input class="flat checkedClass" type="checkbox" checked="checked" name="recordId[]" value="<?php echo $row['studentId']; ?>" /></td>
                                        
                </tr>
                <?php
            }

            echo '  </table></div>';
            
            
    }
    ?>
       
  </form>
</div>


<?php
$this->load->view('common/footer');
?>

