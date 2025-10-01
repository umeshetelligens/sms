<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
	<div class="panel-body">
	<form name="submit" id="fee_rec_list" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		<?php
		$this->load->view('common/form_heading_msg'); 
		$this->load->view('common/search');
		
		?>
		
			 <table class="table table-striped table-bordered" cellspacing="1" cellpadding="2" border="0">
        
        <tr>
            <td >Fee Reciept Number<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td > <input type="text" name="fee_rec"  value="" class="form-control unum"> </td>
			<td > <input type="submit" name="submit" class="btn btn-success" value="Submit">
			<a href="<?php echo SITE_ROOT_URL;?>/account/listing_fee_invoice/" class="cancelButton btn btn-grey">Reset</a></td>
        </tr>
			
			</table>
			<?php if ($visible==1) {?>
			<table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
  
	 <tr>
            <td colspan="10" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
			</table>
<?php }	?>

		<div class="clearfix"></div>
	</form>	
	</div>
</div>
<?php
$this->load->view('common/footer');
?>

