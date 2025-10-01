<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	<?php
        $this->load->view('common/form_heading_msg');
        ?>
    <?php
    if(check_module_action_access($actionLists, 'parents/add_edit_child')){
    ?>
	<div>
		<form method="post" id="manage_child" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search"  id="searchForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
		<div class="well overhidden">
		<div class="col-md-8">
				<table class="table table-form" align="center" cellspacing="1" cellpadding="2" width="auto" border="0">
            <tr>
                <td width="190"><label>Parent Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <?php echo '<input type="text" class="form-control mb15" value="'.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']).'" disabled>';
					?>
                </td>
            </tr><tr>
                <td width="190"><label>Username(Login)<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <?php 
                    echo '<input type="text" class="form-control" value="'.$arrRecord['username'].'" disabled>';
				
				 ?>
                </td>
            </tr>
            <tr>
                <td><label>Student Registration No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <input type="text" class="form-control"  name="registrationNo" value="<?php echo !empty($arrStudentRecord['registrationNo'])?$arrStudentRecord['registrationNo']:''; ?>">
                </td>
            </tr> 

            <tr>
            <td><label>Link:</label></td>
            <td align="left"><input type="checkbox"<?php if(!empty($arrStudentRecord['isLink'])){echo ' checked="checked"';} ?> name="isLink" value="1"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'parents/listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/parents/listing" class="cancelButton btn btn-grey"> Back</a>
                    <?php
                    }
                    ?><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>
        </table>
		</div>
		</div>
        </div>
</form>
	</div>
    <div>&nbsp;</div>
    <?php
}
    ?>

<?php
if(!empty($arrStudentData)){

    $parentChildTimeTable=$parentChildExam=$parentChildFees=$parentChildAttendance=$parentChildView=false;
    if(check_module_action_access($actionLists, 'timetable/parent_child_time_table')){
        $parentChildTimeTable=true;
    }
    if(check_module_action_access($actionLists, 'student/parent_child_exam_listing')){
        $parentChildExam=true;
    }
    if(check_module_action_access($actionLists, 'student/parent_child_fees')){
        $parentChildFees=true;
    }

    if(check_module_action_access($actionLists, 'attendance/parent_child_yearly_attendance')){
        $parentChildAttendance=true;
    }
    if(check_module_action_access($actionLists, 'student/view_parent_child')){
        $parentChildView=true;
    }
    ?><div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead> 
    <tr class="headrow">
        <td>S.N.</td>
        <td>Student</td>  
        <?php if($userType!=3){echo '<td>Is Link</td> ';} ?>
         
        <?php
        if($parentChildView || $parentChildAttendance || $parentChildFees || $parentChildExam || $parentChildTimeTable)
            echo '<td>Action</td>';
        ?>  
    </tr></thead>
    <?php
    $counter=0;
    foreach($arrStudentData as $row){
        $counter++;
        ?>
        <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
            <td><?php echo $counter; ?></td>
            <td><?php echo 'Name : '.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);

                echo '<br/>Registration No. : '.$row['registrationNo'];
                echo '<br/>Class : '.$row['classSectionName'];
                ?></td>
            <?php if($userType!=3){echo '<td>'.(!empty($row['isLink'])?'Yes':'No').'</td> ';} ?>
            <?php
        if($parentChildView || $parentChildAttendance || $parentChildFees || $parentChildExam || $parentChildTimeTable){
            echo '<td>';
                $arrAllLinks=array();
                if($parentChildView){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/view_parent_child/'.$row['id'],'label'=>'View','class'=>'viewIcon');
                } 
                if($parentChildFees){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/parent_child_fees/'.$row['id'],'label'=>'Fees','class'=>'feesIcon');
                }

                if($parentChildExam){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/parent_child_exam_listing/'.$row['id'],'label'=>'Exams','class'=>'examIcon');
                }

                if($parentChildAttendance){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/attendance/parent_child_yearly_attendance/'.$row['id'],'label'=>'Attendance','class'=>'attendanceIcon');
                }

                if($parentChildTimeTable){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/timetable/parent_child_time_table/'.$row['id'],'label'=>'Time Table','class'=>'timeTableIcon');
                }

                if(count($arrAllLinks)){
                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                }
            echo '</td>';
        }
            
        ?>  
        </tr>
        <?php
    }
?>
</table></div>
<?php
}

?>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

