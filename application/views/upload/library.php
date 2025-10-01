<?php
$this->load->view('common/header');


?>

<div id="content" class="card-box">
    <form name="submit" method="post" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="form-group">
			<label class="control-label col-md-3 padding-top-0 " for="email">Download Sample Excel File:</label>
			<div class="col-sm-6">
				 <a href="<?php echo SITE_ROOT_URL.'/upload/excel_data_lib'?>" ><i class="fa fa-download"></i> Download  Sample Excel File</a>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3 " for="email">Upload Excel File:</label>
			<div class="col-sm-6">
				 <input type="file" name="bookCsvFile" size="20" />
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3" for="email"></label>
			<div class="col-sm-6">
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			</div>
		</div>
        
    
    </div>



    
    
    
       
  </form>
</div>


<?php
$this->load->view('common/footer');
?>

