<?php
$this->load->view('common/header');
?>

<div id="content" ng-controller="EventController" class="card-box">
	 <?php
        $this->load->view('common/form_heading_msg');
		
	
        ?>
				<form name="uploadclassFrm" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action;  ?>">
				<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="tableList">
   
	<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

		<tr>
			<td> Download Sample</td>
			<td> 
			<a href="<?php echo SITE_ROOT_URL ?>/public/uploaded_sample_files/classes.csv" class="btn btn-default" >
			<i class="fa fa-download"> Sample File</i>
			</a>

			</td>
		</tr>
	</table>
</div>
<div>&nbsp;</div>
	<div id="uploadGallaryDiv">

			 <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
 					<tr>
	                	<td>Class Excel : <br><sup class="text-danger">In Sample file only change class name</sup></td>	 
	                	<td><span class="btn btn-success fileinput-button">
						        <i class="glyphicon glyphicon-plus"></i>
						        <span>Add file...</span>
						        
						        <input id="fileupload" type="file" name="files" multiple>
						    </span>
						</td>
					</tr>

					<tr>
						<td></td>
						<td>
							<label class="col-md-12 padding-0 mt-9" for="email">
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
			               
						</td>
					</tr>
			</table>
	                

 		</form>
	</div>
	
   
</div>


	
<?php
$this->load->view('common/footer');
?>
