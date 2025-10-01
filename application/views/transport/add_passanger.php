<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">    

<form name="submit" method="post" class="form-horizontal" id="add_passanger" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm" ng-controller="TransportController" <?php echo !empty($arrRecord['pickUpPointId'])?'ng-init="get_pickup_point_vehicle(\'\','.$arrRecord['routeId'].','.$arrRecord['vehicleId'].')"':''; ?>>
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
        
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Passanger Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <input class="flat"  type="radio"<?php echo (!isset($arrRecord['passangerType']) || (isset($arrRecord['passangerType']) && $arrRecord['passangerType']=='0'))?' checked="checked"':''; ?> id="passengerStudent"  name="passangerType" value="0"><lable for="passengerStudent"> Student</lable>&nbsp;&nbsp;&nbsp;

                <input class="flat"  type="radio"<?php echo (isset($arrRecord['passangerType']) && $arrRecord['passangerType']=='1')?' checked="checked"':''; ?> id="passengerStaff"  name="passangerType" value="1"><lable for="passengerStaff"> Staff</lable>

            </div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">S.R. ID/ Staff Id<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control"  name="passangerId" value="<?php echo !empty($arrRecord['passangerId'])?$arrRecord['passangerId']:''; ?>"></div></div>

         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <select class="form-control " name="academicYearId" id="academicYearId" >
                    <option value="">Select Academic Year</option>
                    <?php
                    foreach($acedemicYears as $row){
                        if(!empty($arrRecord['academicYearId']) && $arrRecord['academicYearId']==$row['id'])
                            echo '<option selected="selected" value="'.$row['id'].'">'.$row['name'].'</option>';
                        else
                            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
                    }

                    ?>
                </select>

            </div></div>
       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Pick-up Point<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <select class="form-control " name="pickUpPointId" id="pickUpPointId" onchange="get_pickup_point_vehicle1(this, 0,0,'')">
                    <option value="">Select Pick-up Point</option>
                    <?php
                    foreach($arrPickUpPoints as $row){
                        if(!empty($arrRecord['pickUpPointId']) && $arrRecord['pickUpPointId']==$row['id'])
                            echo '<option selected="selected" value="'.$row['id'].'">'.$row['name'].'</option>';
                        else
                            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
                    }

                    ?>
                </select>

            </div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Vehicle<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <select class="form-control " name="vehicleId" id="vehicleId">
                    <option value="">Select Vehicle</option> 
                    <?php
                    foreach($transport_vehicles as $row){
                        if(!empty($arrRecord['vehicleId']) && $arrRecord['vehicleId']==$row['id'])
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                        else
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                    }

                    ?>                  
                </select>

            </div></div>

        <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'transport/passanger_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/passanger_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
       
    </div></div>
</form>

</div>
</div>
<?php

$this->load->view('common/footer');
?>

