<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">

    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm">
            <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

            

            <tr>
                <td align="right">Event Name:</td>
                <td align="left"><input type="text" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></td>
            </tr>
           
           
            <tr>
                <td align="right">Event Date:</td>
                <td align="left"><input type="text" readonly="true" id="eventDate" name="eventDate" value="<?php echo !empty($arrRecord['eventDate'])?date('Y-m-d', strtotime($arrRecord['eventDate'])):''; ?>">&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('eventDate', 'eventDateImg')" id="eventDateImg" title="click to change date" /></td>
            </tr>

             <tr>
                <td align="right">Event Description:</td>
                <td align="left"><textarea name="description" ><?php echo !empty($arrRecord['description'])?$arrRecord['description']:''; ?></textarea></td>
            </tr>


            <tr>
                <td align="right">Active:</td>
                <td align="left"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive']) || !isset($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></td>
            </tr>

            <tr>
                <td align="right">
                    <?php
                    if(check_module_action_access($actionLists, 'event/listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/event/listing/" class="cancelButton btn btn-dark">Back</a>
                    <?php } 
                    ?>

                </td>
                <td align="left">

                    <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
                <input type="hidden" id="goToNext" name="goToNext" value="0" />
                <input type="submit" name="submit" onclick="return goToNextStep();" class="btn btn-success" value="Save & Continue" />

                </td>
            </tr>

        </table></div>
    </form>

    </div>
<?php
$this->load->view('common/footer');
?>

