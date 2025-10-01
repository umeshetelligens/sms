<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" class="form-horizontal" method="post" id="vehicle_driver" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

   <div class="inputForm">
     <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
        
        

		<div class="form-group"><label class="col-md-2 padding-0 mt-9">Vehicle<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">

                <select class="form-control " name="vehicleId">
                    <?php
                    foreach($arrVehicles as $arrVehicleData){
                        if(!empty($arrRecord['vehicleId']) && $arrRecord['vehicleId']==$arrVehicleData['id'])
                            echo '<option selected="selected" value="'.$arrVehicleData['id'].'">'.$arrVehicleData['name'].'</option>';
                        else
                            echo '<option value="'.$arrVehicleData['id'].'">'.$arrVehicleData['name'].'</option>';
                    }

                    ?>
                </select>
            </div></div>


        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Emp. Id<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="staffId" value="<?php echo !empty($arrRecord['staffId'])?$arrRecord['staffId']:''; ?>"></div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Driver Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control"  name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Driver Mobile No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="mobileNo" value="<?php echo !empty($arrRecord['mobileNo'])?$arrRecord['mobileNo']:''; ?>"></div></div>
        
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9" for="email">
                <?php
                if(check_module_action_access($actionLists, 'transport/vehicle_driver_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/vehicle_driver_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">
				</label></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

