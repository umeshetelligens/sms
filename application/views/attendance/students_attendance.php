<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
?>

<div id="content" class="card-box">
	 <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search"  id="searchForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <table  class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" width="auto" border="0">
        	 <tr>
                <td align="right">Class:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="classSectionId">
                        <?php
                        //print_r($classSection);
                        if (!empty($classSection)) {
                            for ($i=0 ; $i < count($classSection); $i++){
                                $sel='';
                                if($classSection[$i]['id']==$classSectionId)
                                   $sel=" selected='selected'";

                                echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>

                </td>
            </tr> 
             <tr>
                <td align="right">Date:</td>
                <td align="left">From <input size="12" type="text" readonly="true" id="startDate" name="startDate" value="<?php echo $startDate; ?>">&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('startDate', 'startDateImg')" id="startDateImg" title="click to change date" /> To <input  size="12" type="text" readonly="true" id="endDate" name="endDate" value="<?php echo $endDate; ?>">&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('endDate', 'endDateImg')" id="endDateImg" title="click to change date" />


                </td>
            </tr>
            <tr>
                <td align="right">Group By Monthly:</td>
                <td align="left">
                    <input class="flat" type="checkbox"<?php if(!empty($groupMonthly)){echo " checked='checked'";} ?> name="groupMonthly" value="1" />
                </td>
            </tr>
           
            <tr>
                <td align="right"></td>
                <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>
        </table>
</form>
	</div>
<div>&nbsp;</div>
 <?php
if(!empty($arrAttendanceData['arrCategory'])){
    $arrCategory=json_encode($arrAttendanceData['arrCategory']);
    //echo '<br/><br/>';
    $arrCategoryData=json_encode($arrAttendanceData['arrCategoryData']);
    ?>

    <script type="text/javascript">
    var arrCategory=<?php echo $arrCategory; ?>;
    var arrCategoryData=<?php echo $arrCategoryData; ?>;
    
    </script>
    <div id="container" ng-controller="AttendanceController" ng-init="classStudentAttendancePercentage();" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
    
    <?php
}
 ?>


</div>
<?php
$this->load->view('common/footer');
?>

