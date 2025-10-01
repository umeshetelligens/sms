<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" id="edit_exam_inter_frm" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
            <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Interval Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="examIntervalName" value="<?php echo $arrRecord['examIntervalName']; ?>"></div></div>
           <div class="form-group"><label class="col-md-2 padding-0 mt-9">Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input size="3" type="text" class="form-control" name="flow" value="<?php echo $arrRecord['flow']; ?>"></div></div>
             <div class="form-group"><label class="col-md-2 padding-0">Use In Class Mark Sheet:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['useInClassMarkSheet'])) {
                            echo 'checked="checked"';
                        } ?> name="useInClassMarkSheet" value="1"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0">Use In Report Card:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['useInReportCard'])) {
                            echo 'checked="checked"';
                        } ?> name="useInReportCard" value="1"></div></div>
            

            <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9" for ="email">
                    <?php
                    if(check_module_action_access($actionLists, 'exam/exam_interval_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/exam/exam_interval_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>

        </table></div>
    </form>

    </div>
<?php
$this->load->view('common/footer');
?>

