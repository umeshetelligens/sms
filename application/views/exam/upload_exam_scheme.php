<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" id="upload_exam_scheme" class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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
    for ($i = 0; $i < count($acedemicYears); $i++)
        echo '<option value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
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
                                echo '<option value="' . $examIntervals[$i]['id'] . '">' . $examIntervals[$i]['examIntervalName'] . '</option>';
                            }
                        }
                        ?>
                    </select>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="classSectionId">
<?php
if (!empty($classSection)) {
    for ($i = 0; $i < count($classSection); $i++)
        echo '<option value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
}
?>
                    </select>

                </div></div>
           
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Upload CSV File<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <input type="file" name="examSchemeCsvFile" size="20" />
                </div></div>




<div class="form-group">
            <div class="col-md-8 padding-0"><input type="submit" name="schemeSubmit" class="btn btn-success" value="Submit"></div></div>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

