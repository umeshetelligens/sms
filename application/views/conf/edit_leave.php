<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" method="post" class="form-horizontal" id="add_leave" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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


            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Leave Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="leaveTypeId">
                        <option value="">Select Leave Type</option>
<?php
if (!empty($leaveTypes)) {
    for ($i = 0; $i < count($leaveTypes); $i++) {
        $sel = '';
        if ($arrRecord['leaveTypeId'] == $leaveTypes[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $leaveTypes[$i]['id'] . '">' . $leaveTypes[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </div></div>
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Total Leave<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="totalLeave" value="<?php echo $arrRecord['totalLeave']; ?>"></div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Status:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></div></div>
        
        
       
      
        <div class="form-group">
		<label class="col-md-12 padding-0 mt-9"  for="email">
                <?php
                if(check_module_action_access($actionLists, 'conf/leave_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/leave_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                <input type="submit" name="submit" class="btn btn-success" value="Submit">
            </label>
			</div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

