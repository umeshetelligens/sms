<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_iteration"  action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        $arrMetaData=array();
        if(!empty($arrRecord['metaData'])){
            $arrMetaData=json_decode($arrRecord['metaData'],TRUE);
        }
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       
        <tr>
                <td align="right">Frequency<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td align="left">
                    <select class="form-control form-control-auto select" name="frequencyId">
                        <option value="">Select Frequency</option>
                        <?php
                        if (!empty($arrFrequency)) {
                            for ($i = 0; $i < count($arrFrequency); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['frequencyId'])  && $arrRecord['frequencyId']==$arrFrequency[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrFrequency[$i]['id'] . '">' . $arrFrequency[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
        </tr> 
        <tr>
            <td align="right">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left"><input type="text" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></td>
        </tr>

        <tr>
            <td align="right">Week/Month/Year Day:</td>
            <td align="left"><input type="text" name="weekMonthYearDay" value="<?php echo !empty($arrMetaData['weekMonthYearDay'])?$arrMetaData['weekMonthYearDay']:'0'; ?>"></td>
        </tr>


        <tr>
            <td align="right">Is Infinite:</td>
            <td align="left"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isInfinite'])){echo ' checked="checked"';$arrRecord['startDate']=$arrRecord['endDate']='';} ?> name="isInfinite" value="1"></td>
        </tr>

        <tr>
            <td align="right">Start Time:</td>
            <td align="left"><input type="time"  size="10" name="startTime" value="<?php echo !empty($arrRecord['startTime'])?$arrRecord['startTime']:''; ?>">(HH:MM:SS)</td>
        </tr>

        <tr>
            <td align="right">Start Date:</td>
            <td align="left"><input type="text" class="form_datetime" name="startDate" value="<?php echo !empty($arrRecord['startDate'])?$arrRecord['startDate']:''; ?>"><span class="fa fa-calendar"></span></td>
        </tr>

        <tr>
            <td align="right">End Date:</td>
            <td align="left"><input type="text" class="form_datetime" name="endDate" value="<?php echo !empty($arrRecord['endDate'])?$arrRecord['endDate']:''; ?>"><span class="fa fa-calendar"></span></td>
        </tr>
        
        <tr>
            <td align="right">Active:</td>
            <td align="left"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>

        
       
      
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'notification/iteration_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/notification/iteration_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>

            </td>
            <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
    $(".form_datetime").datetimepicker({format: 'Y-m-d h:i'});
</script> 

