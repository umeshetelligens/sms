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

            <?php
            if(!empty($staffs)){

                ?>
                <tr>
                <td align="right">Staff:</td>
                <td align="left">
                    <?php echo $arrRecord['firstName'].'('.$arrRecord['email'].')'; ?>

                </td>
            </tr> 
                <?php
            }

            ?>

            <tr>
                <td align="right">Leave Type:</td>
                <td align="left">
                    <?php echo $arrRecord['leaveType']; ?>

                </td>
            </tr> 
            <tr>
                <td align="right">Leave Period:</td>
                <td align="left">
                    <?php echo $arrRecord['leavePeriod']; ?>

                </td>
            </tr> 
            <tr>
                <td align="right">Leave Reason:</td>
                <td align="left">
                    <?php echo $arrRecord['leaveReason']; ?>

                </td>
            </tr> 
            <tr>
                <td align="right">Start Date:</td>
                <td align="left"><?php echo mdate($date_string,strtotime($arrRecord['startDate'])); ?></td>
            </tr>
            <tr>
                <td align="right">End Date:</td>
                <td align="left"><?php echo mdate($date_string,strtotime($arrRecord['endDate'])); ?></td>
            </tr>

            <?php
            if(!empty($leaveStatus)){

                ?>
                <tr>
                <td align="right">Active:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="status">
                        <?php
                                for ($i = 0; $i < count($leaveStatus); $i++){
                                    $sel='';
                                    if($arrRecord['status']==$leaveStatus[$i]['id'])
                                        $sel=' selected="selected"';

                                    echo '<option'.$sel.' value="' . $leaveStatus[$i]['id'] . '">' . $leaveStatus[$i]['name'] . '</option>';

                                }
                                    
                            
                            ?>
                    </select>

                </td>
            </tr> 
                <?php
            }else{
                ?>
                <tr>
                    <td align="right">Active:</td>
                    <td align="left">
                        <?php
                        if($arrRecord['status']=='0')
                            echo 'Pending';
                        else if($arrRecord['status']=='1')
                            echo 'Approved';
                        else if($arrRecord['status']=='2')
                            echo 'Rejected';
                        ?>
                    </td>
                </tr>
                <?php
            }

            ?>
           
            <tr>
                <td align="right">Comment:</td>
                <td align="left">
                    <textarea name="comment" class="form-control"><?php echo $arrRecord['comment']; ?></textarea>
                </td>
            </tr>




            <tr>
                <td align="right">
                    <?php
                    if(check_module_action_access($actionLists, 'leave/'.$listing_action)){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/leave/<?php echo $listing_action; ?>/" class="cancelButton btn btn-dark">Back</a>
                    <?php } 
                    ?>

                </td>
                <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div>
    </form>
    </div>
<?php
$this->load->view('common/footer');
?>

