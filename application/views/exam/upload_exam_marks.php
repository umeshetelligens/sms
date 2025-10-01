<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" id="upload_exam_marks" class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel = '';
                                if ($academicYearId == $acedemicYears[$i]['id'])
                                    $sel = ' selected="selected"';

                                echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';

                            }
                                
                        }
                        ?>
                    </select>

                </div></div>
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class <sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="classSectionId">
                        <?php
                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                $sel = '';
                                if ($classSectionId == $classSection[$i]['id'])
                                    $sel = ' selected="selected"';

                                echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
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
                                if ($examIntervalId == $examIntervals[$i]['id'])
                                    $sel = ' selected="selected"';
                                echo '<option'.$sel.' value="' . $examIntervals[$i]['id'] . '">' . $examIntervals[$i]['examIntervalName'] . '</option>';
                            }
                        }
                        ?>
                    </select>

                </div></div>
            <?php
            if(!empty($examPart)){

                ?>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Part:</label><div class="col-md-8">
                        <select class="form-control " name="examPartId">
                                <option value="0">Select Part</option>
                                <?php
                                if (!empty($examPart)) {
                                    for ($i = 0; $i < count($examPart); $i++) {
                                        $sel = '';
                                        if ($examPartId == $examPart[$i]['id'])
                                            $sel = ' selected="selected"';

                                        echo '<option' . $sel . ' value="' . $examPart[$i]['id'] . '">' . $examPart[$i]['name'] . '</option>';
                                    }
                                }
                                ?>
                        </select>

                    </div></div>
                <?php
            }

            if(!empty($examAssessment)){

                ?>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Exam Assessment:</label><div class="col-md-8">
                        <select class="form-control " name="examAssessmentId">
                                <option value="0">Select Assessment</option>
                                <?php
                                if (!empty($examAssessment)) {
                                    for ($i = 0; $i < count($examAssessment); $i++) {
                                        $sel = '';
                                        if ($examAssessmentId == $examAssessment[$i]['id'])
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
           
           
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Upload CSV File<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <input type="file" name="examCsvFile" size="20" />
                </div></div>





            <div class="form-group"><div class="col-md-12 padding-0"><input type="submit" name="submit" class="btn btn-success" value="Submit">

                    &nbsp;&nbsp;
                    <button type="submit" name="sampleFile" class="btn btn-default" value="Sample File">
                     <i class="fa fa-download"> Sample File</i>
                    </button>
                </div></div>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

