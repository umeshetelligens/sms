<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

           <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="panel panel-default">
                <div class="panel-body well">
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Roll Number:</label>
                        <div class="col-md-8">
                                <?php echo ''.$arrRecord['rollNo'];
                     ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Student Name:</label>
                        <div class="col-md-8">
                                <?php
                          echo ''.$arrRecord['firstName']; ?>
                        </div>
                    </div>
                   
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Registration Number:</label>
                        <div class="col-md-8">
                            <?php
                          echo ''.$arrRecord['registrationNo'];
                        ?>
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0" for="email">Class:</label>
                        <div class="col-md-8">
                             <?php
                          echo ''.$arrRecord['classSectionName']; ?>
                        </div>
                    </div>
                    
                </div>
        </div>
		<div class="col-md-8 padding-0">
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">

            
            <tr>
                <td width="180"><label>Attendance Date:</label></td>
                <td align="left"><?php echo mdate($date_string,strtotime($arrRecord['attendanceDate'])); ?></td>
            </tr>

            <tr>
                <td><label>Active:</label></td>
                <td align="left">
                    <select class="form-control" name="status">
                        <option value="0">A</option>
                        <option value="1"<?php if(!empty($arrRecord['status'])){echo 'selected=\'selected\'';} ?>>P</option>
                    </select> 
                </td>
            </tr>
            <tr>
                <td><label>Comment:</label></td>
                <td align="left">
                    <textarea class="form-control" name="comment"><?php echo $arrRecord['comment']; ?></textarea>
                </td>
            </tr>
            

            <tr>
                <td colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'attendance/manage_student_attendance_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/attendance/manage_student_attendance_listing/" class="cancelButton btn btn-grey">Back</a>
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

