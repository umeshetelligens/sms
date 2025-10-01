<?php
$this->load->view('common/header');
 error_reporting(1);
 

?>

<div id="content" class="box box-primary">
<div class="panel-body">    
		
     <div class="inputForm" ng-controller="TransportController">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
		
		<div class="panel panel-default">
		<div class="panel-body well">
        	
			
            <div class="form-group overhidden margin-0">
				<label class="col-md-2 padding-0 " for="email">Passenger Type:</label>
				<div class="col-md-8">
                   
				   <?php
               if($arrRecord[0]['passangerType']=='0')
                    echo 'Student';
                else
                    echo 'Staff';
               ?>
                </div>
			</div>
            <div class="form-group overhidden margin-0">
				<label class="col-md-2 padding-0 " for="email">S.R. ID/Staff ID:</label>
				<div class="col-md-8">
                   <?php 
            if($arrRecord[0]['passangerType']=='0')
                echo $arrRecord[0]['srId'];
            else
                echo $arrRecord[0]['passangerId'];
             ?>
                </div>
			</div>
            <div class="form-group overhidden margin-0">
				<label class="col-md-2 padding-0 " for="email">Academic Year:</label>
				<div class="col-md-8">
                   
				    <?php echo $arrRecord[0]['academicYearName']; ?>
                </div>
			</div>
				<br>
        </div>
		</div>
		<div>&nbsp;</div>
    <div>
        <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
            <thead>
            <tr class="headrow">
                <td>S.N.</td>
                <td>Fee Head</td> 
                <td>Pick-up Point</td>     
                <td>Vehicle</td> 
                <td>Active</td>   
            </tr></thead>
            <?php
            $counter=0;
            foreach($arrRecord as $row){
                $counter++
                ?>
                <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">

                    <td><?php echo $counter; ?></td>
                    <td><?php echo $row['feeHead']; ?></td>
                    <td>
                        <select class="form-control form-control-auto" name="pickUpPointId[<?php echo $row['id']; ?>]" id="pickUpPointId<?php echo $row['id']; ?>" onchange="get_pickup_point_vehicle(this,<?php echo !empty($row['routeId'])?$row['routeId']:0; ?>,<?php echo !empty($row['vehicleId'])?$row['vehicleId']:0; ?>,<?php echo $row['id']; ?>)">
                            <option value="">Select Pick-up Point</option>
                            <?php
                            foreach($arrPickUpPoints as $pickUpPointRow){
                                if(!empty($row['pickUpPointId']) && $row['pickUpPointId']==$pickUpPointRow['id'])
                                    echo '<option selected="selected" value="'.$pickUpPointRow['id'].'">'.$pickUpPointRow['name'].'</option>';
                                else
                                    echo '<option value="'.$pickUpPointRow['id'].'">'.$pickUpPointRow['name'].'</option>';
                            }

                            ?>
                        </select>

                    </td>     
                    <td>
                        <?php $transport_vehicles =  $model->get_pickup_point_vehicle($row['id'], $row['routeId'],$row['vehicleId']);?>
                         <select class="form-control form-control-auto" name="vehicleId[<?php echo $row['id']; ?>]" id="vehicleId<?php echo $row['id']; ?>">
                            <option value="">Select Vehicle</option> 
                            <?php
                    foreach($transport_vehicles as $row){
                        if(!empty($arrRecord['vehicleId']) && $arrRecord['vehicleId']==$row['vehicleId'] && $arrRecord['routeId']==$row['routeId'])
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'" SELECTED="SELECTED">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                        else
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                    }?>            
                        </select>

                    </td> 
                    <td>
                        
                     
                        <input class="flat" type="checkbox"<?php if(!empty($row['isActive'])){echo ' checked="checked"';} ?> name="isActive[<?php echo $row['id']; ?>]" value="1">
                    </td> 

                </tr>
                <?php
            }
            ?>
             <tr>
            <td align="right" colspan="4">
                <?php
                if(check_module_action_access($actionLists, 'transport/passanger_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/passanger_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>

            </td>
            <td align="left"><input type="submit" name="submit" class="btn btn-primary" value="Submit"></td>
        </tr>
        </table></div>
        </form>
    </div>


</div>
</div>
<?php
if(!empty($arrRecord['pickUpPointId'])){
    echo '<script type="text/javascript">
    var SITE_ROOT_URL = "<?php echo SITE_ROOT_URL;?>";

    get_pickup_point_vehicle(document.getElementById(\'pickUpPointId\'),'.$arrRecord['routeId'].','.$arrRecord['vehicleId'].');</script>';
}
$this->load->view('common/footer');
?>

