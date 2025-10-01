<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
          <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
       
       
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo $arrRecord['name']; ?>" required></div></div>
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Start Time<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" size="5" id="startTime" name="startTime" required value="<?php echo date('H:i',strtotime($arrRecord['startTime'])); ?>">
                <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupTimeCalendars('startTime', 'startTimeImg')" id="startTimeImg" title="click to change time" /></span></div>
            </div></div>
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">End Time<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" size="5" id="endTime" name="endTime" required value="<?php echo date('H:i',strtotime($arrRecord['endTime'])); ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupTimeCalendars('endTime', 'endTimeImg')" id="endTimeImg" title="click to change time" /></span></div>
            </div></div>

       
        <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></div></div>
        
        
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9" for ="email">
                <?php
                if(check_module_action_access($actionLists, 'conf/lecture_time_interval_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/lecture_time_interval_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                
            <input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

