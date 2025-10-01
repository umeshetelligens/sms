<?php
$this->load->view('common/header');
?>
<script type="text/javascript">
function addExamEntryRow(){

    var removeRowHtml='<div style="float:right">';
    removeRowHtml +='<a href="javascript:void(0)" onclick="removeExamEntryRow(this)"><i class="fa fa-remove red"></i></a>';
    removeRowHtml +='</div>';                     
                

    var examHtml=$('#examDiv').html();
    examHtml='<div>'+examHtml+'</div>';
    var rowCount = $('#multiExamTable tr').length;
    rowCount=rowCount+1;
    var rowHtml='<tr><td>'+rowCount+'.</td><td>'+examHtml+'</td></tr>';
    $('#multiExamTable').append(rowHtml);
}

function removeExamEntryRow(obj){
    $(obj).parent().parent().remove();
}
</script>
<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
                <td colspan="2">
                    <div style="float:right">
                      <a href="javascript:void(0)" onclick="addExamEntryRow()"><i class="fa fa-plus-square green"></i></a>
                </div>
                </td>
            </tr>

            <tr>

            <td colspan="2">
                <table class="table table-striped table-bordered jambo_table" id="multiExamTable" align="center" cellspacing="1" cellpadding="2" border="0">
                   <tr>
                    <td>1.</td>
                    <td>

                <div id="examDiv"><div style="float:left; width:400px">
                            <select class="form-control form-control-auto" name="academicYearId[]">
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
                        <br/>
                            <select class="form-control form-control-auto" name="examIntervalId[]">
                                <option value="">Select Interval Name</option>
                                <?php
                                if (!empty($examIntervals)) {
                                    for ($i = 0; $i < count($examIntervals); $i++) {
                                        $sel = '';
                                        if (!empty($arrRecord['examIntervalId']) && $arrRecord['examIntervalId'] == $examIntervals[$i]['id'])
                                            $sel = ' selected="selected"';

                                        echo '<option' . $sel . ' value="' . $examIntervals[$i]['id'] . '">' . $examIntervals[$i]['examIntervalName'] . '</option>';
                                    }
                                }
                                ?>
                            </select>
                       
                        <?php
                            if (!empty($examPart)) {
                                ?>
                                <br/>
                                <select class="form-control form-control-auto" name="examPartId[]">
                                    <option value="0">Select Part</option>
                                    <?php
                                    if (!empty($examPart)) {
                                        for ($i = 0; $i < count($examPart); $i++) {
                                            $sel = '';
                                            if (!empty($arrRecord['examPartId']) && $arrRecord['examPartId'] == $examPart[$i]['id'])
                                                $sel = ' selected="selected"';

                                            echo '<option' . $sel . ' value="' . $examPart[$i]['id'] . '">' . $examPart[$i]['name'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <?php
                            }
                            if (!empty($examSkills)) {
                                ?><br/>
                                <select class="form-control form-control-auto" name="examSkillsId[]">
                                    <option value="0">Select Skills</option>
                                    <?php
                                    if (!empty($examSkills)) {
                                        for ($i = 0; $i < count($examSkills); $i++) {
                                            $sel = '';
                                            if (!empty($arrRecord['examSkillsId']) && $arrRecord['examSkillsId'] == $examSkills[$i]['id'])
                                                $sel = ' selected="selected"';
                                            echo '<option' . $sel . ' value="' . $examSkills[$i]['id'] . '">' . $examSkills[$i]['name'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <?php
                            }

                            if (!empty($examAssessment)) {
                                ?> <br/>
                                <select class="form-control form-control-auto" name="examAssessmentId[]">
                                    <option value="0">Select Assessment</option>
                                    <?php
                                    if (!empty($examAssessment)) {
                                        for ($i = 0; $i < count($examAssessment); $i++) {
                                            $sel = '';
                                            if (!empty($arrRecord['examAssessmentId']) && $arrRecord['examAssessmentId'] == $examAssessment[$i]['id'])
                                                $sel = ' selected="selected"';
                                            
                                            echo '<option' . $sel . ' value="' . $examAssessment[$i]['id'] . '">' . $examAssessment[$i]['name'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <?php
                            }
                        ?>
                       <br/>
                            <select class="form-control form-control-auto" name="examType[]">
                                <option value="">Select Exam Type</option>
                                <option<?php if(isset($arrRecord) && $arrRecord['examType']=='0'){echo ' selected="selected"';} ?> value="0">Written</option>
                                <option<?php if(isset($arrRecord) && $arrRecord['examType']=='1'){echo ' selected="selected"';} ?> value="1">Oral</option>


                            </select>
                        <br/>
                            <select class="form-control form-control-auto" style="width:150px" name="classSectionId[]">
                                <option value="">Select Class</option>
                                <?php
                                if (!empty($classSection)) {
                                    for ($i = 0; $i < count($classSection); $i++)
                                        echo '<option value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                                }
                                ?>
                            </select>
                       <br/>
                            <select class="form-control form-control-auto" name="subjectId[]">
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
                        </div>
                    <div>
                       
                            <input type="text" name="name[]" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"> Name
                        <br/><br/>
                            <input type="text" name="examMarks[]" value="<?php echo !empty($arrRecord['examMarks'])?$arrRecord['examMarks']:''; ?>"> Exam Marks
                       <br/><br/>
                            <input type="text" name="reportCardMarks[]" value="<?php echo !empty($arrRecord['reportCardMarks'])?$arrRecord['reportCardMarks']:''; ?>"> Report Card Marks
                       <br/><br/>
                            <select class="form-control form-control-auto" name="reportCardObtainedMarksRounding[]">
                                <option value="0">Round</option>
                                <option value="1"<?php if(!empty($arrRecord['reportCardObtainedMarksRounding']) && $arrRecord['reportCardObtainedMarksRounding']=='1'){echo ' selected="selected"';} ?>>Floor</option>
                                <option value="2"<?php if(!empty($arrRecord['reportCardObtainedMarksRounding']) && $arrRecord['reportCardObtainedMarksRounding']=='2'){echo ' selected="selected"';} ?>>Ceil</option>
                            </select>
                       <br/><br/>
                            <input type="text" name="passingMarks[]" value="<?php echo !empty($arrRecord['passingMarks'])?$arrRecord['passingMarks']:''; ?>"> Passing Marks
                        <br/><br/>
                            <input type="text" name="examDate[]" value="<?php echo !empty($arrRecord['examDate'])?$arrRecord['examDate']:''; ?>"> Exam Date(YYYY-MM-DD)
                       
                       
                         
                          
                             </div>
                    </div>
                </td>
                </tr>

            </table>

             

            </td>





            <div class="form-group"><label class="col-md-2 padding-0 mt-9">
                    <?php
                    if(check_module_action_access($actionLists, 'exam/listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/exam/listing/" class="cancelButton">Cancel</a>
                    <?php } 
                    ?>

                </td>
                <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

