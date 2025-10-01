<?php
$this->load->view('common/header');
?>

<div id="content" ng-controller="EventController" class="card-box">
	 <?php
        $this->load->view('common/form_heading_msg');
		
	
        ?>
				<form name="uploadfeesFrm" id="uploadfeesFrm" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action;  ?>">
				<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="tableList">
   
   <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" 	<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

		<tr>
			<td> Download Sample</td>
			<td> 
			<a href="<?php echo SITE_ROOT_URL ?>/public/uploaded_sample_files/fees.csv" class="btn btn-default" >
			
			
			<i class="fa fa-download"> Sample File</i>
			</a>
			
			<button type="submit" name="sampleFile" class="btn btn-default" value="Sample File">
                     <i class="fa fa-download"> Sample File Actual</i>

			</td>
		</tr>
	</table>
</div>
<div>&nbsp;</div>
	<div id="uploadGallaryDiv">

			 <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
			<tr>
				<td>Select Academic Year:</td>
				<td>
				<select class="form-control" name="academic_year" id="academic_year">
				<option value="">Select Academic Year</option>
				<?php
				if (!empty($academic_year)) {
				for ($i = 0; $i < count($academic_year); $i++){
				$sel='';
				if($arrRecord['academic_year']==$academic_year[$i]['id'])
				$sel=' selected="selected"';
				echo '<option'.$sel.' value="' . $academic_year[$i]['id'] . '">' . $academic_year[$i]['name'] . '</option>';
				}

				}
				?>
				</select>
				</td>
			</tr>   

			
 					<tr>
	                	<td>Fee Head Excel : <br><sup class="text-danger">In Sample file only fill	 head name</sup></td>	 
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
