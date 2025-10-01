<?php
$this->load->view('common/header_no_menu');
?>
<div id="content" class="box box-primary">
<div class="panel-body"> 
<form name="submit" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-xs-12">
        
        
        <div class="form-group"><label class="col-xs-3 padding-0">Student Fee Payment ID:</label><div class="col-xs-8 padding-0">
                <?php echo $arrRecord['studentFeePaymentId']; ?>
            </div></div>

        <div class="form-group"><label class="col-xs-3 padding-0">Pick-up Point:</label><div class="col-xs-8 padding-0">
                <?php echo $arrRecord['pickUpPointName']; ?>
            </div></div>
        <div class="form-group"><label class="col-xs-3 padding-0">Route:</label><div class="col-xs-8 padding-0">
                <?php echo $arrRecord['routeName']; ?>
            </div></div>
        <div class="form-group"><label class="col-xs-3 padding-0">Vehicle:</label><div class="col-xs-8 padding-0">
                <?php echo $arrRecord['vehicleName']; ?>
            </div></div>
         <div class="form-group"><label class="col-xs-3 padding-0">Fee:</label><div class="col-xs-8 padding-0">
                <?php echo $arrRecord['name']; ?>
            </div></div>
        <div class="form-group"><label class="col-xs-3 padding-0 mt-9">Paid Amount:</label><div class="col-xs-8 padding-0">
               <div class="input-group"><span class="input-group-addon">Rs.</span><input type="text" class="form-control" name="paidAmount" value="<?php echo $arrRecord['paidAmount']; ?>"></div>
            </div></div>
        <div class="form-group"><label class="col-xs-12 padding-0 mt-9">
                
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </label>
        </div>
       
    </div></div>
</form>

</div>
</div>
<?php
//$this->load->view('common/footer');
?>
