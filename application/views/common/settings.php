<?php
//$this->load->view($schoolTheme.'/common/add_edit_form',array('arrFormData'=>$arrFormData));
?>
<div id="content" class="card-box">
<form name="submit" id="<?php if(isset($arrFormData['arrConfig']['id'])){echo $arrFormData['arrConfig']['id'];} ?>" method="post" action="<?php echo SITE_ROOT_URL.'common/settings'; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="inputForm">
		<?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
		
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        	
        		<tr>
		            <td align="right">Allow Book issue Day</td>
		            <td align="left"><input type="text" name="" id=""></td>
		        </tr>

        		<tr>
		            <td align="right">Allow Book issue Day</td>
		            <td align="left"><input type="text" name="" id=""></td>
		        </tr>
        	<tr>
	            <td align="right"></td>
	            <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
	        </tr>
        </table>
	</div>
</form>
</div>
