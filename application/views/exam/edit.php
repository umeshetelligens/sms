<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" method="post" class="form-horizontal" id="add_exam_frm"  action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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

                </div></div>
            

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Interval Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="examIntervalId">
                        <option value="">Select Interval Name</option>
<?php
if (!empty($examIntervals)) {
    for ($i = 0; $i < count($examIntervals); $i++) {
        $sel = '';
        if ($arrRecord['examIntervalId'] == $examIntervals[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $examIntervals[$i]['id'] . '">' . $examIntervals[$i]['examIntervalName'] . '</option>';
    }
}
?>
                    </select>

                </div></div>
            <?php
                if (!empty($examPart)) {
                    ?>
                     <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Part:</label><div class="col-md-8">
                            <select class="form-control " name="examPartId">
                                <option value="0">Select Part</option>
                                <?php
                                if (!empty($examPart)) {
                                    for ($i = 0; $i < count($examPart); $i++) {
                                        $sel = '';
                                        if ($arrRecord['examPartId'] == $examPart[$i]['id'])
                                            $sel = ' selected="selected"';

                                        echo '<option' . $sel . ' value="' . $examPart[$i]['id'] . '">' . $examPart[$i]['name'] . '</option>';
                                    }
                                }
                                ?>
                            </select>

                        </div></div> 
                    <?php

                }

                if (!empty($examSkills)) {
                    ?>
                     <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Skills:</label><div class="col-md-8">
                            <select class="form-control " name="examSkillsId">
                                <option value="0">Select Skills</option>
                                <?php
                                if (!empty($examSkills)) {
                                    for ($i = 0; $i < count($examSkills); $i++) {
                                        $sel = '';
                                        if ($arrRecord['examSkillsId'] == $examSkills[$i]['id'])
                                            $sel = ' selected="selected"';
                                        echo '<option' . $sel . ' value="' . $examSkills[$i]['id'] . '">' . $examSkills[$i]['name'] . '</option>';
                                    }
                                }
                                ?>
                            </select>

                        </div></div> 
                    <?php

                }

                if (!empty($examAssessment)) {
                    ?>
                     <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Assessment:</label><div class="col-md-8">
                            <select class="form-control " name="examAssessmentId">
                                <option value="0">Select Assessment</option>
                                <?php
                                if (!empty($examAssessment)) {
                                    for ($i = 0; $i < count($examAssessment); $i++) {
                                        $sel = '';
                                        if ($arrRecord['examAssessmentId'] == $examAssessment[$i]['id'])
                                            $sel = ' selected="selected"';

                                        echo '<option' . $sel . ' value="' . $examAssessment[$i]['id'] . '">' . $examAssessment[$i]['name'] . '</option>';
                                    }
                                }
                                ?>
                            </select>

                        </div></div> 
                    <?php

                }


            ?>
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="examType">
                        <option value="">Select Exam Type</option>
                        <option <?php if($arrRecord['examType']=='0'){echo ' selected="selected"';} ?> value="0">Written</option>
                        <option <?php if($arrRecord['examType']=='1'){echo ' selected="selected"';} ?> value="1">Oral</option>

                    </select>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="classSectionId">
                        <option value="">Select Class</option>
<?php
if (!empty($classSection)) {
    for ($i = 0; $i < count($classSection); $i++) {
        $sel = '';
        if (($arrRecord['classId'].'-'.$arrRecord['sectionId'])==$classSection[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </div></div>

             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Subject<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="subjectId">
                        <option value="">Select Subject</option>
<?php
if (!empty($subjects)) {
    for ($i = 0; $i < count($subjects); $i++) {
        $sel = '';
        if ($arrRecord['subjectId'] == $subjects[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $subjects[$i]['id'] . '">' . $subjects[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </div></div>


            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo $arrRecord['name']; ?>"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Report Card Exam Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="reportCardName" value="<?php echo !empty($arrRecord['reportCardName'])?$arrRecord['reportCardName']:''; ?>"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Marks<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="examMarks" value="<?php echo $arrRecord['examMarks']; ?>"></div></div>
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Report Card Marks<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="reportCardMarks" value="<?php echo $arrRecord['reportCardMarks']; ?>"></div></div>

             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Report Card's Obtained Marks Rounding By<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="reportCardObtainedMarksRounding">
                        <option value="0">Round</option>
                        <option value="1"<?php if($arrRecord['reportCardObtainedMarksRounding']=='1'){echo ' selected="selected"';} ?>>Floor</option>
                        <option value="2"<?php if($arrRecord['reportCardObtainedMarksRounding']=='2'){echo ' selected="selected"';} ?>>Ceil</option>
                    </select>

                </div></div>

             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Passing Marks:</label><div class="col-md-8"><input type="text" class="form-control" name="passingMarks" value="<?php echo $arrRecord['passingMarks']; ?>"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="examDate" name="examDate" value="<?php echo date('Y-m-d', strtotime($arrRecord['examDate'])); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('examDate', 'examDateImg')" id="examDateImg" title="click to change date" /></span></div></div></div>
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="flow" value="<?php echo !empty($arrRecord['flow'])?$arrRecord['flow']:'0'; ?>"></div></div>

             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exclude In Total Marks:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['excludeInTotalMarks'])) {
                            echo 'checked="checked"';
                        } ?> name="excludeInTotalMarks" value="1">
                    <em style="color:#ccc">marks will not be added in grand total or total</em>
                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Status<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></div></div>

            <div class="form-group"><label class="col-md-12 padding-0 mt-9" for ="email">
                    <?php
                    if(check_module_action_access($actionLists, 'exam/listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/exam/listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>

                    <?php
                    if(!empty($canEdit)){
                    ?>
                        <input type="submit" name="submit" class="btn btn-success" value="Submit">
                    <?php
                    }else{
                        echo '<div class="alert alert-info col-xs-12 text-center mt-9"><b>Can Not Update</b></div>';
                    }
                    ?>
                    </label></div></div>

        </div></div>
    </form>

    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

