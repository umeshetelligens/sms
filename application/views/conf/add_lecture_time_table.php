<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" id="aad_lecture_time_table" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
          <?php
        $this->load->view('common/form_heading_msg');
        ?>
       <div class="col-md-12">
        
        
        

			<div class="form-group"><label class="col-md-2 padding-0 mt-9">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="academicYearId">
                        <option value="">Select Academic Year</option>
                        <?php
                        if (!empty($arrAcedemicYears)) {
                            for ($i = 0; $i < count($arrAcedemicYears); $i++){
                                $sel='';
                                if(!empty($arrRecord) && $arrRecord['academicYearId']==$arrAcedemicYears[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAcedemicYears[$i]['id'] . '">' . $arrAcedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div> 
        
        

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="classSectionId">
                        <option value="">Select Class</option>
                        <?php
                        if (!empty($arrClassSection)) {
                            for ($i = 0; $i < count($arrClassSection); $i++){
                                $sel='';
                                if(!empty($arrRecord) && ($arrRecord['classId'].'-'.$arrRecord['sectionId'])==$arrClassSection[$i]['id'])
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="' . $arrClassSection[$i]['id'] . '">' . $arrClassSection[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div> 
        

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Subject<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="subjectId">
                        <option value="">Select Subject</option>
                        <?php
                        if (!empty($arrSubjects)) {
                            for ($i = 0; $i < count($arrSubjects); $i++){
                                $sel='';
                                if(!empty($arrRecord) && $arrRecord['subjectId']==$arrSubjects[$i]['id'])
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="' . $arrSubjects[$i]['id'] . '">' . $arrSubjects[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div> 
        
      

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Week Day<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " <?php  if(!empty($addLectureTimeTable)){echo 'name="weekDay[]" multiple';}else{echo 'name="weekDay"';} ?>>
                        <option value="">Select Week Day</option>
                        <?php
                        if (!empty($arrWeekDays)) {
                            foreach ($arrWeekDays as $dayNumber=>$dayText){
                                $sel='';
                                if(!empty($arrRecord) && $arrRecord['weekDay']==$dayNumber)
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="' . $dayNumber . '">' . $dayText . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div> 
        
   

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Lecture Time<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="lectureIntervalId">
                        <option value="">Select Lecture Time</option>
                        <?php
                        if (!empty($arrTimeInterval)) {
                            for ($i = 0; $i < count($arrTimeInterval); $i++){
                                $sel='';
                                if(!empty($arrRecord) && $arrRecord['lectureIntervalId']==$arrTimeInterval[$i]['id'])
                                    $sel=' selected="selected"';

                                $lectureTimeIntervalName=$arrTimeInterval[$i]['name'].' ('.date('H:i',strtotime($arrTimeInterval[$i]['startTime'])).' - '.date('H:i',strtotime($arrTimeInterval[$i]['endTime'])).')';

                                echo '<option'.$sel.' value="' . $arrTimeInterval[$i]['id'] . '">' .$lectureTimeIntervalName . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div>

         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Staff<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="staffId">
                        <option value="">Select Staff</option>
                            <?php
                            if (!empty($arrStaffs)) {
                                for ($i = 0; $i < count($arrStaffs); $i++){
                                    $sel='';
                                    if(!empty($arrRecord) && $arrRecord['staffId']==$arrStaffs[$i]['id'])
                                        $sel=' selected="selected"';

                                    echo '<option'.$sel.' value="' . $arrStaffs[$i]['id'] . '">' . $arrStaffs[$i]['firstName'].'('.$arrStaffs[$i]['email'].')' . '</option>';
                                }
                                    
                            }
                            ?>
                    </select>

                </div></div> 
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9" for="email">
                <?php
                if(check_module_action_access($actionLists, 'conf/lecture_time_table_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/lecture_time_table_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit">
            </label></div></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

