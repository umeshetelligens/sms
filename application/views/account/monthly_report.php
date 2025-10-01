<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	
    <?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
<div>&nbsp;</div>

<?php

if(!empty($arrMonthlyVoucherGraphData['arrCategory'])){

    ?>
     
    <script type="text/javascript">
    var arrMonthlyVoucherGraphData=<?php echo json_encode($arrMonthlyVoucherGraphData, JSON_NUMERIC_CHECK); ?>;
    
    //monthlyAccountVouherGraph('container',arrMonthlyVoucherGraphData);
    </script>
    <div ng-controller="AccountController" ng-init="monthlyReport();"  id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
    <?php
}

?>

</div>
<?php
$this->load->view('common/footer');
?>

