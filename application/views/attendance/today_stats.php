<?php
$this->load->view('common/header');
?>
 <?php

    $arrStaffCount=json_encode($arrStaffCount);
    $arrStaffAttendaceStats=json_encode($arrStaffAttendaceStats);
    $arrStudentAttendaceStats=json_encode($arrStudentAttendaceStats);
    ?>

    <script type="text/javascript">
    var arrStaffCount=<?php echo $arrStaffCount; ?>;
    var arrStaffAttendaceStats=<?php echo $arrStaffAttendaceStats; ?>;
    var arrStudentAttendaceStats=<?php echo $arrStudentAttendaceStats; ?>;
    
    </script>
   
<div id="content" class="card-box" ng-controller="AttendanceController" ng-init="<?php if(!empty($todayStats)){
 ?>todayStaffStats();todayStudentStats();
<?php
}else{
  ?>
  summaryStaffStats();summaryStudentStats();
  <?php
}
?>
 ">
	 <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
  		<?php
      $this->load->view('common/search');
      ?>
	</div>
        <div class="row">
              <div class="col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Staff <small>Stats</small></h2>
                   
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div id="divTodayStaffStats">

                    </div>
                  </div>
                </div>
              </div>
            </div>
  <div class="row">
              <div class="col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Student <small>Stats</small></h2>
                  
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div id="divTodayStudentStats">

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clearfix"></div>
   

</div>
<?php
$this->load->view('common/footer');
?>

