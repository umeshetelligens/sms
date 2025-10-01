<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" class="form-horizontal" method="post" id="add_vehicle" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
       
       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Registration No<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="registrationNo" value="<?php echo !empty($arrRecord['registrationNo'])?$arrRecord['registrationNo']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Purchase Date<sup><i class="fa fa-asterisk text-danger"></i></sup><br/>(YYYY-mm-dd):</label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" name="purchaseDate" value="<?php echo !empty($arrRecord['purchaseDate'])?$arrRecord['purchaseDate']:''; ?>" id="purchaseDate">
                                        <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('purchaseDate', 'joiningDateImg')" id="joiningDateImg" title="click to change date" /></span>
                </div></div>
				</div>

       <div class="form-group"><label class="col-md-2 padding-0 mt-9">Vehicle Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">

                <select class="form-control " name="vehicleType">
                    <?php
                    foreach($arrVehicleType as $vType){
                        if(!empty($arrRecord['vehicleType']) && $arrRecord['vehicleType']==$vType)
                            echo '<option selected="selected" value="'.$vType.'">'.$vType.'</option>';
                        else
                            echo '<option value="'.$vType.'">'.$vType.'</option>';
                    }

                    ?>
                </select>
            </div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Capacity<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="capacity" value="<?php echo !empty($arrRecord['capacity'])?$arrRecord['capacity']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Vehicle Make:</label><div class="col-md-8"><input type="text" class="form-control" name="vehicleMake" value="<?php echo !empty($arrRecord['vehicleMake'])?$arrRecord['vehicleMake']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Vehicle Model:</label><div class="col-md-8"><input type="text" class="form-control" name="vehicleModel" value="<?php echo !empty($arrRecord['vehicleModel'])?$arrRecord['vehicleModel']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Market Value:</label><div class="col-md-8"><input type="text" class="form-control" name="marketValue" value="<?php echo !empty($arrRecord['marketValue'])?$arrRecord['marketValue']:''; ?>"></div></div>
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'transport/vehicles_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/vehicles_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>

            <input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

