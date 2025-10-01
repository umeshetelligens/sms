<?php
$this->load->view('common/header');
$this->load->view('book/book_menu');

?>

<div id="content" class="card-box">
    <form name="submit" method="post" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="form-group">
			<label class="control-label col-md-3 " for="email">Almirah Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-6">
				 <select  class="form-control form-control-auto" name="almirah_id">
                        <option value="">Select Almirah</option>
                        <?php
                        if (!empty($almirah)) {
                            for ($i = 0; $i < count($almirah); $i++){
                                $sel='';
                                if($selAcademicYearId==$almirah[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $almirah[$i]['id'] . '">' . $almirah[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3" for="email">Rack Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-6">
				 <select class="form-control form-control-auto" name="rack_id">
                        <option value="">Select Rack</option>
                        <?php
                        if (!empty($almirah_rack)) {
                            for ($i = 0; $i < count($almirah_rack); $i++){
                                $sel='';
                                if($selClassSection==$almirah_rack[$i]['id'])
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $almirah_rack[$i]['id'] . '">' . $almirah_rack[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
			</div>
		</div>
		
		<div class="form-group">
			<label class="control-label col-md-3 padding-top-0 " for="email">Download Sample CSV File:</label>
			<div class="col-sm-6">
				 <a href="<?php echo SITE_ROOT_URL.'/public/upload_books/upload_book.csv'?>" ><i class="fa fa-download"></i> Download  Sample CSV File</a>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3 " for="email">Upload CSV File:</label>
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

