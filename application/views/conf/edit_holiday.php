<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
    <form name="submit"  id="add_holiday" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

       <div class="inputForm">
          <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">

            
            
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Holiday Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo $arrRecord['name']; ?>"></div></div>
				
				
			
			
			
             <div class="form-group"><label class="col-md-2 padding-0 mt-9">Holiday Start Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group">
					<input type="text" class="form-control" readonly="true" id="holidayStartDate" name="holidayStartDate" value="<?php echo date('Y-m-d', strtotime($arrRecord['holidayStartDate'])); ?>">
					<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('holidayStartDate', 'holidayStartDateImg')" id="holidayStartDateImg" title="click to change date" /></span>
				</div></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Holiday End Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group">
					<input type="text" class="form-control" readonly="true" id="holidayEndDate" name="holidayEndDate" value="<?php echo date('Y-m-d', strtotime($arrRecord['holidayEndDate'])); ?>">
					<span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('holidayEndDate', 'holidayEndDateImg')" id="holidayEndDateImg" title="click to change date" /></span>
				</div></div></div>

            <?php
            if(!empty($isClassHolidayAccess) || !empty($arrClassSection[$arrRecord['classId'].'-'.$arrRecord['sectionId']])){
                ?>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Class:</label><div class="col-md-8">
                        
                        <?php
                        if(!empty($isClassHolidayAccess)){
                            echo '<select class="form-control " name="classSectionId">';
                            $existClassSecId=$arrRecord['classId'].'-'.$arrRecord['sectionId'];
                            foreach($arrClassSection as $classSecId=>$classSecName){
                                $sel='';
                                if($existClassSecId==$classSecId)
                                    $sel=' selected="selected"';

                                echo '<option'.$sel.' value="'.$classSecId.'">'.$classSecName.'</option>';
                            }
                            echo '</select>';
                        }else{
                            echo $arrClassSection[$arrRecord['classId'].'-'.$arrRecord['sectionId']];
                        }
                        ?>
                    
                    </div></div>
                <?php
            }

            ?>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></div></div>

            <div class="form-group">
			<label class="col-md-12 padding-0 mt-9">
                    <?php
                    if(check_module_action_access($actionLists, 'conf/holiday_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/holiday_listing/" class="cancelButton btn btn-grey">Back</a>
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

