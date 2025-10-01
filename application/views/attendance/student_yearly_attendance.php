<?php
$this->load->view('common/header');


?>

<div id="content" class="card-box">
	 <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search"  id="searchForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" width="auto" border="0">
        	<tr>
                <td align="right">Academic Year:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="academicYearId">
                        
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel='';
                                if($academicYearId==$acedemicYears[$i]['id'])
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
            </tr> 
           
            <tr>
                <td align="right">Student Details:</td>
                <td align="left">
                    <?php echo 'Name:'.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
				if(!empty($arrRecord['fatherFirstName']))
					echo '<br/>'.$arrRecord['guardianPrefix'].' '.$arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
				 ?>
				 <?php echo '<br/>Class:'.$arrRecord['className'].'-'.$arrRecord['classSectionName']; ?>
				 <?php echo '<br/>('.$arrRecord['registrationNo'].')'; ?>
                </td>
            </tr> 
            <tr>
                <td align="right">
                    <?php
                    if(check_module_action_access($actionLists, 'student/listing')){
                    ?>
                    <a class="cancelButton  btn btn-dark" href="<?php echo SITE_ROOT_URL;?>/student/listing"> Back</a>
                    <?php
                    }else if(check_module_action_access($actionLists, 'parents/parent_child_listing')){
                    ?>
                    <a class="cancelButton  btn btn-dark" href="<?php echo SITE_ROOT_URL;?>/parents/parent_child_listing"> Back</a>
                    <?php
                    }
                    ?>
                </td>
                <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>
        </table>
</form>
	</div>
<div>&nbsp;</div>
 <?php
if(!empty($arrStudentAttndanceData['monthlyData'])){
    $monthlyData=json_encode($arrStudentAttndanceData['monthlyData']);
    //echo '<br/><br/>';
    $monthlyDetailData=json_encode($arrStudentAttndanceData['monthlyDetailData']);
    ?>

    <script type="text/javascript">
    var monthlyData=<?php echo $monthlyData; ?>;
    var monthlyDetailData=<?php echo $monthlyDetailData; ?>;

    //studentYearlyAttendanceReport('container',monthlyData,monthlyDetailData);
    </script>
    <div id="container" ng-controller="AttendanceController" ng-init="studentYearlyReport();" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
    
    <?php
}
 ?>


</div>
<?php
$this->load->view('common/footer');
?>

