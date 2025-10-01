<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

?>

<div id="content" class="card-box">
    <form name="submit" method="post" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="form-group">
			<label class="control-label col-md-3 " for="email">Academic Year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-6">
				 <select  class="form-control form-control-auto" name="academicYearId">
                        <option value="">Select Academic Year</option>
                        <?php
                        if (!empty($acedemicYears)) {
                            for ($i = 0; $i < count($acedemicYears); $i++){
                                $sel='';
                                if($selAcademicYearId==$acedemicYears[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3" for="email">Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-6">
				 <select class="form-control form-control-auto" name="classSectionId">
                        <option value="">Select</option>
                        <?php
                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                $sel='';
                                if($selClassSection==$classSection[$i]['id'])
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
			</div>
		</div>
		
		<div class="form-group">
			<label class="control-label col-md-3 padding-top-0 " for="email">Download Sample CSV File:</label>
			<div class="col-sm-6">
				 <a href="<?php echo SITE_ROOT_URL.'/public/upload_student/student.csv'?>" ><i class="fa fa-download"></i> Download  Sample CSV File</a>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3 " for="email">Upload CSV File:</label>
			<div class="col-sm-6">
				 <input type="file" name="studentCsvFile" size="20" />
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

