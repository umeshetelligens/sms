<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');

//pr($this->session);
?>

<div id="content" class="box box-primary">
<div class="panel-body">    

<form class="form-horizontal" name="submit" method="post" id="add_passanger" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm" >
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        <div class="form-group">
			<input type="hidden" name = "student_id" value = "<?php echo $arrRecord['student_id'] ; ?>">
			<label class="col-md-2 padding-0 mt-9">Pick-up Point<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-md-4">
				<select class="form-control " name="pickUpPointId" id="pickUpPointId" >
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

            </div>
		
			<label class="col-md-2 padding-0 mt-9">Vehicle Route<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-md-4">
                <select class="form-control " name="vehicleId" id="vehicleId">
                    <option value="">Select Vehicle</option> 
                    <?php
                    foreach($transport_vehicles as $row){
                        if(!empty($arrRecord['vehicleId']) && $arrRecord['vehicleId']==$row['vehicleId'] && $arrRecord['routeId']==$row['routeId'])
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'" SELECTED="SELECTED">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                        else
                            echo '<option value="'.$row['vehicleId'].'-'.$row['routeId'].'">'.$row['vehicleName'].'-'.$row['routeName'].'</option>';
                    }

                    ?>                  
                </select>
            </div>
		</div>

        

        <div class="form-group">
		<label class="col-md-2 padding-0">Active:</label>.
			<div class="col-md-8">
				<input class="flat" type="checkbox"<?php if($arrRecord['is_transport'] =='YES' ){echo ' checked="checked"';} ?> name="is_transport" value="1">
			</div>
		</div>

		

		<div class="form-group"  >
			<div class="col-md-1">
				<label>APR</label>
			</div>
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_apr" value="<?php echo $arrRecord['tp_apr'] ; ?>" name="tp_apr" >
			</div>
			
			<div class="col-md-1">
				<label>MAY</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_may" value="<?php echo $arrRecord['tp_may'] ; ?>" name="tp_may" >
			</div>
			
			<div class="col-md-1">
				<label>JUN</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_jun"  value="<?php echo $arrRecord['tp_jun'] ; ?>" name="tp_jun" >
			</div>
			
			<div class="col-md-1">
				<label>JUL</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_jul" value="<?php echo $arrRecord['tp_jul'] ; ?>" name="tp_jul" >
			</div>
			
			<div class="col-md-1">
				<label>AUG</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_aug" value="<?php echo $arrRecord['tp_aug'] ; ?>" name="tp_aug" >
			</div>
			
			<div class="col-md-1">
				<label>SEP</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_sep" value="<?php echo $arrRecord['tp_sep'] ; ?>" name="tp_sep" >
			</div>
		</div>
		
		
		<div class="form-group">
			<div class="col-md-1">
				<label>OCT</label>
			</div>
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_oct" value="<?php echo $arrRecord['tp_oct'] ; ?>" name="tp_oct" >
			</div>
			
			<div class="col-md-1">
				<label>NOV</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_nov" value="<?php echo $arrRecord['tp_nov'] ; ?>" name="tp_nov" >
			</div>
			
			<div class="col-md-1">
				<label>DEC</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_dec" value="<?php echo $arrRecord['tp_dec'] ; ?>" name="tp_dec" >
			</div>
			
			<div class="col-md-1">
				<label>JAN</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_jan" value="<?php echo $arrRecord['tp_jan'] ; ?>" name="tp_jan" >
			</div>
			
			<div class="col-md-1">
				<label>FEB</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_feb" value="<?php echo $arrRecord['tp_feb'] ; ?>" name="tp_feb" >
			</div>
			
			<div class="col-md-1">
				<label>MAR</label>
			</div>
			
			<div class="col-md-1">
				<input class="flat" style="width: 60px;" type="text" id="tp_mar" value="<?php echo $arrRecord['tp_mar'] ; ?>" name="tp_mar" >
			</div>
		</div>
		
		
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'transport/edit_passenger')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/edit_passenger/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
				
	
       
    </div></div>
</form>

</div>
</div>
<?php

$this->load->view('common/footer');
?>

<script>
	$('#pickUpPointId').change (function () {
		
		var pickUpPointId =  $('#pickUpPointId :selected').val();
		  $.ajax({
			  type: "GET",
			  data: {'pickUpPointId':pickUpPointId},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/edit_passanger", 
			  success: function(result){
					
					var trans_fee =  JSON.parse(result);
					
					$('#tp_apr').val(trans_fee.perMonthCharges);
					$('#tp_may').val(trans_fee.perMonthCharges);
					$('#tp_jun').val(trans_fee.perMonthCharges);
					$('#tp_jul').val(trans_fee.perMonthCharges);
					$('#tp_aug').val(trans_fee.perMonthCharges);
					$('#tp_sep').val(trans_fee.perMonthCharges);
					$('#tp_oct').val(trans_fee.perMonthCharges);
					$('#tp_nov').val(trans_fee.perMonthCharges);
					$('#tp_dec').val(trans_fee.perMonthCharges);
					$('#tp_jan').val(trans_fee.perMonthCharges);
					$('#tp_feb').val(trans_fee.perMonthCharges);
					$('#tp_mar').val(trans_fee.perMonthCharges);
					
				}
			});
	});
</script>
