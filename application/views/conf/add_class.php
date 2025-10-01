<?php
$this->load->view('common/header');
// Load the table view into a variable

/*
// Put the html into a temporary file
$tmpfile = time().'.html';
file_put_contents($tmpfile, $html);

// Read the contents of the file into PHPExcel Reader class
$reader = new PHPExcel_Reader_HTML; 
$content = $reader->load($tmpfile); 

// Pass to writer and output as needed
$objWriter = PHPExcel_IOFactory::createWriter($content, 'Excel2007');
$objWriter->save('excelfile.xlsx');*/

?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="add_class_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal"  autocomplete="off">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

<?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error padding-0">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
   <div class="inputForm col-md-8">
        
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Class Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="flow" value="" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Active:</label>
			<div class="col-sm-8 mt-9">
				<input class="flat" type="checkbox" name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-12 padding-0 mt-9" for="email">
				 <?php
                if(check_module_action_access($actionLists, 'conf/class_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/class_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                <input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
		</div>
		
		</div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

