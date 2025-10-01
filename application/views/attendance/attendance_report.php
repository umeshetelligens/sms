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
                 <tr>
                <td align="right">Year:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="year">
                        <?php
                        if (!empty($arrYears)) {
                            foreach($arrYears as $k=>$v){
                                $sel='';
                                if($selectedYear==$k)
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $k . '">' . $v . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
                </td>
            </tr>
                <td align="right">Month:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="month">
                        <?php
                        if (!empty($arrMonth)) {
                            foreach($arrMonth as $k=>$v){
                                $sel='';
                                if($selectedMonth==$k)
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $k . '">' . $v . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
            </tr> 
            <?php
            if (!empty($staffs)) {
            ?>
             <tr>
                <td align="right">Staff:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="staffId">
                        <option value="">Select Staff</option>
                        <?php

                            for ($i = 0; $i < count($staffs); $i++){
                                $sel='';
                                if($selectedStaffId==$staffs[$i]['id'])
                                    $sel='selected="selected"';
                                echo '<option '.$sel.' value="' . $staffs[$i]['id'] . '">' . $staffs[$i]['firstName'].'('.$staffs[$i]['email'].')' . '</option>';

                            }
                                
                        ?>
                    </select>

                </td>
            </tr> 
            <?php
            }
            ?>

            <tr>
                <td align="right">&nbsp;</td>
                <td align="left"><input type="submit" name="getReport" class="btn btn-success" value="Submit"></td>
            </tr>

        </table>
    
    </div>
       
  </form>


    <hr/>
       


     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
    <tr class="headrow">
    <td>S.N.</td>
    <td>Date</td>
    <td>Status</td>
    <td>Comment</td>
    </tr>
    </thead>
    <?php
    $counter=0;
    for($i=0;$i<count($arrYearMonthAllDates);$i++){
        $counter++;

        ?>
        <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
        <td><?php echo $counter; ?></td>
        <td><?php echo mdate($date_string,strtotime($arrYearMonthAllDates[$i])); ?></td>
        <td>
            <?php
            $comment='&nbsp;';
            if(count($arrStaffLeaveDateStrTime) && in_array(strtotime($arrYearMonthAllDates[$i]),$arrStaffLeaveDateStrTime)){
                echo 'On-Leave';
            }else if(count($arrHolidayDateStrTime) && in_array(strtotime($arrYearMonthAllDates[$i]),$arrHolidayDateStrTime)){
                echo 'Holiday';
            }else if(count($arrWeeklyOffDays) && in_array(date('N',strtotime($arrYearMonthAllDates[$i])),$arrWeeklyOffDays)){
                echo 'Week-Off';
            }else if(isset($arrStaffAttendanceDateStrTime[strtotime($arrYearMonthAllDates[$i])])){
                $comment=$arrStaffAttendanceDateStrTime[strtotime($arrYearMonthAllDates[$i])]['comment'];
                $status=$arrStaffAttendanceDateStrTime[strtotime($arrYearMonthAllDates[$i])]['status'];
                echo empty($status)?'A':'P';
            }else{
                echo 'A';
            }
            ?>
            

        </td>
        <td><?php echo $comment; ?></td>
        <?php
    }
    ?>

</table>


</div>


</div>


<?php
$this->load->view('common/footer');
?>

