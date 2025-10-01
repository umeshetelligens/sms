
<?php
$this->load->view('common/header');


 
// get random index from array $arrX
 
// output the value for the random index;

?>

					<div class="row">
                        <h1> Welcome To <?php echo $schoolData['school_name']?></h1>
                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark header-title m-t-0 m-b-30">Students</h4>

                        			<div class="widget-chart text-center">
                                      <!--  <div id="sparkline3"></div>		-->
									<b>  Total Number of Students:- 
									  <?php echo $this->data['total_students']['no_of_student']; ?>
									  </b>
                                	</div>
                        		</div>

                            </div>

                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark  header-title m-t-0 m-b-30">New Admission</h4>

                        			<div class="widget-chart text-center">
                                    <!--    <div id="sparkline2"></div> -->
	                                <b>  Total Number of New Admission:- 
									  <?php echo $this->data['total_new_students']['no_of_student']; ?>
									  </b>	
                                	</div>
                        		</div>

                            </div>

                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark  header-title m-t-0 m-b-30">Today Birthday</h4>

                        			<div class="widget-chart text-center">
                                        <!-- <div id="sparkline1"></div>	  -->  
									<b>  Total Birthday:- 
									  <?php echo $this->data['total_birthday']['no_of_student']; ?>
									  </b>											
                                	</div>
                        		</div>

                            </div>



                        </div>
						
						<div class="row">

                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark header-title m-t-0 m-b-30">Total Withdrawan</h4>

                        			<div class="widget-chart text-center">
                                      <!--  <div id="sparkline3"></div>		-->
									<b>  Total Number of Withdrawan Students:- 
									  <?php echo $this->data['total_inactive']['no_of_student']; ?>
									  </b>
                                	</div>
                        		</div>

                            </div>

                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark  header-title m-t-0 m-b-30">Total TC Issued</h4>

                        			<div class="widget-chart text-center">
                                    <!--    <div id="sparkline2"></div> -->
	                                	<b>  Total Number of TC issued:- 
									  <?php echo $this->data['total_tc_issued']['no_of_student']; ?>
									  </b>
                                	</div>
                        		</div>

                            </div>

                            <div class="col-lg-4">
                        		<div class="card-box">
                        			<h4 class="text-dark  header-title m-t-0 m-b-30">Total Transport User</h4>

                        			<div class="widget-chart text-center">
                                        <!-- <div id="sparkline1"></div>	  --> 
										<b>  Total Number of Transport User:- 
									    <?php echo $this->data['total_transport']['no_of_student']; ?>
									  </b>										
                                	</div>
                        		</div>

                            </div>



                        </div>

                        <!-- end row -->

<div class="row">						
	<?php
	$arrX = array("bg-icon-purple"=>'text-purple',
				"bg-icon-purple"=>'text-purple',
				"bg-icon-purple"=>'text-purple',
				"bg-icon-purple"=>'text-purple'
			);
	for($i=0; $i<count($headerMenuOptions); $i++){

		if($headerMenuOptions[$i]['moduleId']==5)
			continue;
				$randIndex = array_rand($arrX);

	?>	
     <div class="animated flipInY col-md-4 col-lg-4">
		<a href="<?php echo SITE_HOME.$headerMenuOptions[$i]['actions'][0]['actionUrl']; ?>">
			<div class="widget-bg-color-icon card-box fadeInDown animated">
				<div class="bg-icon <?php echo $randIndex;?> pull-left">
					<i class="fa <?php echo 'fa-'.$headerMenuOptions[$i]['configName']; ?> <?php echo $arrX[$randIndex];?>"></i>
				</div>
				<div class="text-right">
					<h5 class="text-dark"><b class="counter">&nbsp;</b></h5>
					<p class="text-muted"><b><?php echo $headerMenuOptions[$i]['moduleName']; ?></b><br><?php echo $headerMenuOptions[$i]['module_tag']; ?></p>
				</div>
			
			</div>
		</a>
	</div>
    <?php
	}
    ?>
</div>
<?php
$this->load->view('common/footer');
?>
		<script src="<?php echo SITE_ROOT_URL?>/public/new_theme_gen/assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>
		<script src="<?php echo SITE_ROOT_URL?>/public/new_theme_gen/assets/pages/jquery.dashboard_3.js"></script>


