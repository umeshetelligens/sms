<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');




// get random index from array $arrX
// output the value for the random index;
?>

<div class="row">

    <div class="col-lg-4">
        <div class="card-box">
            <h4 class="text-dark header-title m-t-0 m-b-30">Daily Registration</h4>

            <div class="widget-chart text-center">
                <div id="sparkline3"></div>
                <ul class="list-inline m-t-15">
                    <li>
                        <h5 class="text-muted m-t-20">Target</h5>
                        <h4 class="m-b-0">1000</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last week</h5>
                        <h4 class="m-b-0">523</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last Month</h5>
                        <h4 class="m-b-0">965</h4>
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <h4 class="text-dark  header-title m-t-0 m-b-30">Weekly Registration</h4>

            <div class="widget-chart text-center">
                <div id="sparkline2"></div>
                <ul class="list-inline m-t-15">
                    <li>
                        <h5 class="text-muted m-t-20">Target</h5>
                        <h4 class="m-b-0">1000</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last week</h5>
                        <h4 class="m-b-0">523</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last Month</h5>
                        <h4 class="m-b-0">965</h4>
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <h4 class="text-dark  header-title m-t-0 m-b-30">Monthly Registration</h4>

            <div class="widget-chart text-center">
                <div id="sparkline1"></div>
                <ul class="list-inline m-t-15">
                    <li>
                        <h5 class="text-muted m-t-20">Target</h5>
                        <h4 class="m-b-0">1000</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last week</h5>
                        <h4 class="m-b-0">523</h4>
                    </li>
                    <li>
                        <h5 class="text-muted m-t-20">Last Month</h5>
                        <h4 class="m-b-0">965</h4>
                    </li>
                </ul>
            </div>
        </div>

    </div>



</div>

<!-- end row -->

<div class="row">						
<?php
$arrX = array("bg-icon-pink" => 'text-pink',
    "bg-icon-info" => 'text-info',
    "bg-icon-purple" => 'text-purple',
    "bg-icon-success" => 'text-success'
);
for ($i = 0; $i < count($headerMenuOptions); $i++) {

    if ($headerMenuOptions[$i]['moduleId'] == 5)
        continue;
    $randIndex = array_rand($arrX);
    ?>	
        <div class="animated flipInY col-md-4 col-lg-4">
            <a href="<?php echo SITE_HOME . $headerMenuOptions[$i]['actions'][0]['actionUrl']; ?>">
                <div class="widget-bg-color-icon card-box fadeInDown animated">
                    <div class="bg-icon <?php echo $randIndex; ?> pull-left">
                        <i class="fa <?php echo 'fa-' . $headerMenuOptions[$i]['configName']; ?> <?php echo $arrX[$randIndex]; ?>"></i>
                    </div>
                    <div class="text-right">
                        <h3 class="text-dark"><b class="counter">&nbsp;</b></h3>
                        <p class="text-muted"><?php echo $headerMenuOptions[$i]['moduleName']; ?></p>
                    </div>
                    <div class="clearfix"></div>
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
<script src="<?php echo SITE_ROOT_URL ?>/public/new_theme_gen/assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>
<script src="<?php echo SITE_ROOT_URL ?>/public/new_theme_gen/assets/pages/jquery.dashboard_3.js"></script>


