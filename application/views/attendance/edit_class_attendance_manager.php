<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" id="add_class_attendance_manager" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
                <td width="100"><label>Staff<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control" name="staffId">
                        <option value="">Select Staff</option>
<?php
if (!empty($staffs)) {
    for ($i = 0; $i < count($staffs); $i++) {
        $sel = '';
        if ($arrRecord['staffId'] == $staffs[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $staffs[$i]['id'] . '">' .  $staffs[$i]['firstName'].'('.$staffs[$i]['email'].')' . '</option>';
    }
}
?>
                    </select>

                </td>
            </tr> 
            <tr>
                <td ><label>Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control" name="classSectionId">
                        <option value="">Select Class</option>
<?php
if (!empty($classSection)) {
    for ($i = 0; $i < count($classSection); $i++) {
        $sel = '';
        if ($arrRecord['classSectionId'] == $classSection[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </td>
            </tr> 
            <tr>
                <td ><label>Active:</label></td>
                <td align="left"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></td>
            </tr>

            <tr>
                <td colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'attendance/class_attendance_manager_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/attendance/class_attendance_manager_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div></div>
    </form>

    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

