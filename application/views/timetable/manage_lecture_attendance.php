<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
   <?php
    $this->load->view('common/form_heading_msg');
    ?>
    <div>
        <form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search form-horizontal"  id="searchForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="col-md-12">
            <div class="form-group">
				<label class="col-md-2 padding-0 mt-9">Lecture Date:</label>
				<div class="col-md-8">
					<div class="input-group">
						<input type="text" class="form-control" readonly="true" id="lectureDate" name="lectureDate" value="<?php echo $lectureDate; ?>">
						<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('lectureDate', 'startDateImg')" id="startDateImg" title="click to change date" /></span>
					</div>
                </div>
			</div>           
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class:</label><div class="col-md-8">
                  <select  class="form-control "  name="classSectionId">
                        
                        <?php
                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                $sel="";
                                if($classSectionId==$classSection[$i]['id'])
                                    $sel=" selected='selected'";

                                echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
                 
                </div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9" for="email">
                        <?php
                    if(check_module_action_access($actionLists, 'timetable/lecture_attendance_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/timetable/lecture_attendance_listing" class="cancelButton btn btn-dark"> Back</a>
                    <?php
                }
                    ?>

                <input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
            </div>
        </div>
</form>
    </div>
    </div>
<div>&nbsp;</div>
<?php
if(!empty($arrRecords)){
    ?>
    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
     <div class="tableList">
            <input type="hidden" name="classSectionId" value="<?php echo $classSectionId; ?>" /> 
            <input type="hidden" name="lectureDate" value="<?php echo $lectureDate; ?>" /> 
         
    <table class="table jambo_table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
            <tr class="headrow">
                <td>S.N.</td>
                <td>Time</td>
                <td>Subject</td>
                <td>Staff</td>
                <td>Topic</td>
                
                <td><input type="submit" name="publish" class="btn btn-success" value="Publish">
                    <br/><br/><label id="selectAllLabel">
                <input type="checkbox" checked="checked" id="check-all" name="check-all" class="flat selectAll" value="1"  onclick="check_uncheck_checkbox(this.checked);"/> All</label>
                </td>
            </tr></thead>
            <?php
            $counter=0;
            for($i=0; $i<count($arrRecords); $i++){
                $counter++;
                if($counter%2==0){$rowClass="row1";}else {$rowClass="row2";}
                ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td><?php echo $counter; ?></td>
                    <td><?php echo date('H:i',strtotime($arrRecords[$i]['startTime'])).' - '.date('H:i',strtotime($arrRecords[$i]['endTime']));
                        echo '<br/>'.$arrWeekDays[$arrRecords[$i]['weekDay']];
                      ?></td>
                    
                    <td><?php echo 'Scheduled : '.$arrRecords[$i]['subjectName']; ?><br/>
                        <input type="hidden" name="assignedSubjectId[<?php echo $arrRecords[$i]['timeTableId']; ?>]" value="<?php echo $arrRecords[$i]['assignedLTTSubjectId']; ?>" />
                        Studied : <select class="form-control " name="studiedSubjectId[<?php echo $arrRecords[$i]['timeTableId']; ?>]">
                            <?php
                                foreach($arrSubjects as $subject){
                                    $sel='';
                                    if(empty($arrRecords[$i]['studiedSubjectId']) && $arrRecords[$i]['assignedLTTSubjectId']==$subject['id'])
                                        $sel=' selected="selected"';
                                    else if(!empty($arrRecords[$i]['studiedSubjectId']) && $arrRecords[$i]['studiedSubjectId']==$subject['id'])
                                        $sel=' selected="selected"';
                                    echo '<option'.$sel.' value="'.$subject['id'].'">'.$subject['name'].'</option>';
                                }
                            ?>
                        </select>

                    </td>

                    <td><?php echo 'Assigned : '.$arrRecords[$i]['firstName'].(!empty($arrRecords[$i]['middleName'])?' '.$arrRecords[$i]['middleName']:'').(!empty($arrRecords[$i]['lastName'])?' '.$arrRecords[$i]['lastName']:''); ?>
                 <br/>
                        <input type="hidden" name="assignedStaffId[<?php echo $arrRecords[$i]['timeTableId']; ?>]" value="<?php echo $arrRecords[$i]['assignedLTTStaffId']; ?>" />
                        Attained : <select class="form-control " name="attaindedStaffId[<?php echo $arrRecords[$i]['timeTableId']; ?>]">
                            <?php
                                foreach($arrStaffs as $staff){
                                    $sel='';
                                    if(empty($arrRecords[$i]['attaindedStaffId']) && $arrRecords[$i]['assignedLTTStaffId']==$staff['id'])
                                        $sel=' selected="selected"';
                                    else if(!empty($arrRecords[$i]['attaindedStaffId']) && $arrRecords[$i]['attaindedStaffId']==$staff['id'])
                                        $sel=' selected="selected"';
                                    echo '<option'.$sel.' value="'.$staff['id'].'">'.$staff['firstName'].'</option>';
                                }
                            ?>
                        </select>

                    </td>
                   
                    <td>Topic :<br/>
                        <textarea name="lectureTopic[<?php echo $arrRecords[$i]['timeTableId']; ?>]"><?php echo $arrRecords[$i]['lectureTopic']; ?></textarea>
                    <br/>Remark : <br/><textarea name="lectureRemark[<?php echo $arrRecords[$i]['timeTableId']; ?>]"><?php echo $arrRecords[$i]['lectureRemark']; ?></textarea></td>
                    <td>
                        <input type="checkbox" class="flat checkedClass" checked="checked" name="recordId[]" value="<?php echo $arrRecords[$i]['timeTableId']; ?>" />
                    </td>
                </tr>
                <?php
            }

            ?>
        </div>
    </div>
    </form>
    <?php
}if(empty($arrRecords)) {
            ?>    <table class="table jambo_table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
        </table>
            <?php
        }



?>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

