<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" class="form-horizontal" id="add_assignment" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control" name="academicYearId">
                        <option value="">Select Academic Year</option>
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++) {
                                $sel = '';
                                if (!empty($arrRecord['academicYearId']) && $arrRecord['academicYearId'] == $acedemicYears[$i]['id'])
                                    $sel = ' selected="selected"';

                                echo '<option' . $sel . ' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <select class="form-control" name="classSectionId">
                  
                    <?php
				
                    if (!empty($classSection)) {
                        for ($i = 0; $i < count($classSection); $i++){
                             $sel = '';
                            if (!empty($arrRecord['classId']) && ($arrRecord['classId']."-".$arrRecord['sectionId']) == $classSection[$i]['id'])
                                $sel = ' selected="selected"';
                            echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                    </select>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Subject<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control" name="subjectId">
                        <option value="">Select Subject</option>
                            <?php
                            if (!empty($subjects)) {
                                for ($i = 0; $i < count($subjects); $i++) {
                                    $sel = '';
                                    if (!empty($arrRecord['subjectId']) && $arrRecord['subjectId'] == $subjects[$i]['id'])
                                        $sel = ' selected="selected"';

                                    echo '<option' . $sel . ' value="' . $subjects[$i]['id'] . '">' . $subjects[$i]['name'] . '</option>';
                                }
                            }
                            ?>
                    </select>

                </div></div> 

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Staff<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control" name="staffId">
                        <option value="">Select Staff</option>
                        <?php
                        if (!empty($arrStaffs)) {
                            for ($i = 0; $i < count($arrStaffs); $i++) {
                                $sel = '';
                                if (!empty($arrRecord['staffId']) && $arrRecord['staffId'] == $arrStaffs[$i]['id'])
                                    $sel = ' selected="selected"';

                                echo '<option' . $sel . ' value="' . $arrStaffs[$i]['id'] . '">' . $arrStaffs[$i]['firstName'].'('.$arrStaffs[$i]['email'].')' . '</option>';
                            }
                        }
                        ?>
                    </select>

                </div></div> 
          
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Topic<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="topic" value="<?php echo !empty($arrRecord['topic'])?$arrRecord['topic']:''; ?>"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Description:</label><div class="col-md-8">
                    <textarea class="form-control" name="description" cols="40" rows="8"><?php echo !empty($arrRecord['description'])?$arrRecord['description']:''; ?></textarea>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Max Marks:</label><div class="col-md-8"><input type="text" class="form-control unum" name="maxMarks" value="<?php echo !empty($arrRecord['maxMarks'])?$arrRecord['maxMarks']:'0'; ?>">
               
                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Passing Marks:</label><div class="col-md-8"><input type="text" class="form-control unum" name="passingMarks" value="<?php echo !empty($arrRecord['passingMarks'])?$arrRecord['passingMarks']:'0'; ?>"></div></div>
           
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Submission Start Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="submissionStartDate" name="submissionStartDate" value="<?php echo !empty($arrRecord['submissionStartDate'])?date('Y-m-d',strtotime($arrRecord['submissionStartDate'])):''; ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('submissionStartDate', 'submissionStartDateImg')" id="submissionStartDateImg" title="click to change date" /></span></div></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Submission End Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group">
			
			<input type="text" class="form-control" readonly="true" id="submissionEndDate" name="submissionEndDate" value="<?php echo !empty($arrRecord['submissionEndDate'])?date('Y-m-d',strtotime($arrRecord['submissionEndDate'])):''; ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars1()" id="submissionEndDateImg" title="click to change date" /></span></div></div></div>
            

            <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if(empty($arrRecord) || !empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>


            <div class="form-group"><label class="col-md-12 padding-0 mt-9" for ="email">
                    <?php
                    if(check_module_action_access($actionLists, 'assignment/assignment_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/assignment/assignment_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
<input type="submit" name="submit" class="btn btn-primary" value="Save">

                    
                <input type="hidden" id="goToNext" name="goToNext" value="0" />
                <input type="submit" name="submit" onclick="return goToNextStep();" class="btn btn-success" value="Save & Continue" />

               </label></div>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>


<script>


function setupCalendars1() {
    var submissionStartDate = $('#submissionStartDate').val();
    $('#submissionEndDate').datetimepicker({
	timepicker:false,
	format:'Y-m-d',
	minDate: new Date(submissionStartDate),
	formatDate:'Y/m/d'
    });
    $('#submissionEndDate').datetimepicker('show');
    //console.log('b');
}
</script>

