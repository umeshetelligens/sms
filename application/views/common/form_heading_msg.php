<div class="col-md-12 padding-0" style="padding:10px 0px 0px 10px !important">
<h3 class="pageHeading"> 
<?php
	                $cancelLink=trim($arrFormData['arrConfig']['cancel_link'],'/');
					
	                if(check_module_action_access($actionLists, $cancelLink)){
	                ?>
	               <!-- <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $cancelLink; ?>/" class="cancelButton btn btn-grey" title="Back to Module List"><i class="fa fa-arrow-left"></i></a>-->
	                <?php } 
	                ?><?php echo $module_action_title; ?></h3>
	    </div>
<br>
<?php
$this->load->view($schoolTheme.'/common/success_error_msg.php');
?>