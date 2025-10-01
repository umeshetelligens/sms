<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" id="add_my_leave" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
            <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
           

            <?php
            if(!empty($staffs)){

                ?>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Staff:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <select class="form-control " name="staffId">
                        <option value="">Select Staff</option>
                        <?php
                                for ($i = 0; $i < count($staffs); $i++)
                                    echo '<option value="' . $staffs[$i]['id'] . '">' . $staffs[$i]['firstName'].'('.$staffs[$i]['email'].')' . '</option>';
                            
                            ?>
                    </select>

                </div></div> 
                <?php
            }

            ?>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Leave Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="leaveTypeId">
                        <option value="">Select Leave Type</option>
<?php
if (!empty($leaveTypes)) {
    for ($i = 0; $i < count($leaveTypes); $i++)
        echo '<option value="' . $leaveTypes[$i]['id'] . '">' . $leaveTypes[$i]['name'] . '</option>';
}
?>
                    </select>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Leave Period<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="leavePeriodId">
                        <option value="">Select Leave Period</option>
<?php
if (!empty($leavePeriod)) {
    for ($i = 0; $i < count($leavePeriod); $i++)
        echo '<option value="' . $leavePeriod[$i]['id'] . '">' . $leavePeriod[$i]['name'] . '</option>';
}
?>
                    </select>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Leave Reason<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="leaveReasonId">
                        <option value="">Select Leave Reason</option>
<?php
if (!empty($leaveReasons)) {
    for ($i = 0; $i < count($leaveReasons); $i++)
        echo '<option value="' . $leaveReasons[$i]['id'] . '">' . $leaveReasons[$i]['name'] . '</option>';
}
?>
                    </select>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Start Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
				<div class="input-group">
					<input type="text" class="form-control" readonly="true" id="startDate" name="startDate" value="" onclick="setupCalendars('startDate', 'startDate')" >
					<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer;" onclick="setupCalendars('startDate', 'startDateImg')" id="startDateImg" title="click to change date" /></span>
				</div>
			
                </div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">End Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
			<div class="input-group">
					<input type="text" class="form-control" readonly="true" id="endDate" name="endDate" value="" onclick="setupCalendars('endDate', 'endDate')">
					<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer;" onclick="setupCalendars('endDate', 'endDateImg')" id="endDateImg" title="click to change date" /></span>
				</div>
			
		</div></div>

            <?php
            if(!empty($leaveStatus)){

                ?>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Status<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select  class="form-control " name="status">
                        <?php
                                for ($i = 0; $i < count($leaveStatus); $i++)
                                    echo '<option value="' . $leaveStatus[$i]['id'] . '">' . $leaveStatus[$i]['name'] . '</option>';
                            
                            ?>
                    </select>

                </div></div> 
                <?php
            }

            ?>
           
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Comment:</label><div class="col-md-8">
                    <textarea class="form-control" name="comment"></textarea>
                </div></div>




            <div class="form-group"><label class="col-md-12 padding-0 mt-9" for="email">
                    <?php
                    if(check_module_action_access($actionLists, 'leave/'.$listing_action)){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/leave/<?php echo $listing_action; ?>/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit">
                </label></div>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

