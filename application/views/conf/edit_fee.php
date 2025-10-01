<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit" method="post" id="add_fee" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">


            <tr>
                <td width="160"><label>Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control" name="academicYearId">
                        <option value="">Select Academic Year</option>
<?php
if (!empty($acedemicYears)) {
    for ($i = 0; $i < count($acedemicYears); $i++) {
        $sel = '';
        if ($arrRecord['academicYearId'] == $acedemicYears[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </td>
            </tr> 
           

            <tr>
                <td><label>Fee Head<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control" name="feeHeadId">
                        <option value="">Select Fee Head</option>
<?php
if (!empty($feeHeads)) {
    for ($i = 0; $i < count($feeHeads); $i++) {
        $sel = '';
        if ($arrRecord['feeHeadId'] == $feeHeads[$i]['id'])
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $feeHeads[$i]['id'] . '">' . $feeHeads[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </td>
            </tr> 
            <tr>
                <td><label>Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <select class="form-control" multiple name="classSectionId[]">
                       
<?php
if (!empty($classSection)) {
    for ($i = 0; $i < count($classSection); $i++) {
        $sel = '';
        if (!empty($classSection[$i]['feeId']))
            $sel = ' selected="selected"';

        echo '<option' . $sel . ' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
    }
}
?>
                    </select>

                </td>
            </tr> 
           
            <tr>
                <td><label>Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left">
                    <input type="text" class="form-control" size="3" name="flow" value="<?php echo $arrRecord['flow']; ?>">
                </td>
            </tr>
            <tr>
                <td><label>Fees<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><input type="text" class="form-control" name="fees" value="<?php echo $arrRecord['fees']; ?>"></td>
            </tr>

             <tr>
                <td><label>Fee Fine Per Day<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><input type="text" class="form-control" name="feeFinePerDay" value="<?php echo $arrRecord['feeFinePerDay']; ?>"></td>
            </tr>       
            <tr>
                <td><label>Valid From<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><div class="input-group"><input type="text" class="form-control" readonly="true" id="validFrom" name="validFrom" value="<?php echo date('Y-m-d', strtotime($arrRecord['validFrom'])); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('validFrom', 'validFromImg')" id="validFromImg" title="click to change date" /></span></div></td>
            </tr>
            <tr>
                <td><label>Valid To<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><div class="input-group"><input type="text" class="form-control" readonly="true" id="validTo" name="validTo" value="<?php echo date('Y-m-d', strtotime($arrRecord['validTo'])); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('validTo', 'validToImg')" id="validToImg" title="click to change date" /></span></div></td>
            </tr>

            <tr>
                <td><label>Collection Start Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><div class="input-group"><input type="text" class="form-control" readonly="true" id="feeCollectionStartDate" name="feeCollectionStartDate" value="<?php echo date('Y-m-d', strtotime($arrRecord['feeCollectionStartDate'])); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('feeCollectionStartDate', 'feeCollectionStartDateImg')" id="feeCollectionStartDateImg" title="click to change date" /></span></div></td>
            </tr>
            <tr>
                <td><label>Collection End Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><div class="input-group"><input type="text" class="form-control" readonly="true" id="feeCollectionEndDate" name="feeCollectionEndDate" value="<?php echo date('Y-m-d', strtotime($arrRecord['feeCollectionEndDate'])); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('feeCollectionEndDate', 'feeCollectionEndDateImg')" id="feeCollectionEndDateImg" title="click to change date" /></span></div></td>
            </tr>

            <tr>
                <td><label>Active:</label></td>
                <td align="left"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></td>
            </tr>

            <tr>
                <td colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'conf/fee_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
					<input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>

        </table></div></div>
    </form>

    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
       

  

var feeCollectionStartDate;
         $("#feeCollectionStartDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               feeCollectionStartDate = $("#feeCollectionStartDate").val();
                                                           }
                                                           });
        $("#feeCollectionEndDate").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var feeCollectionEndDate = $("#feeCollectionEndDate").val();
                            if(feeCollectionStartDate>feeCollectionEndDate){
                                $("#feeCollectionEndDate").val('');
                                   alert('Please select valid Collection date');

                             }
             }
              });


        var validFrom;
         $("#validFrom").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               validFrom = $("#validFrom").val();
                                                           }
                                                           });
        $("#validTo").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:true,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d',
                     onClose: function(current_time, $input){
                            var validTo = $("#validTo").val();
                            if(validFrom>validTo){
                                $("#validTo").val('');
                                   alert('Please select valid date');

                             }
             }
              });
</script> 
