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
<form name="submit" id="add_category_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

<?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error padding-0">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
   <div class="inputForm col-md-8">
        
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Category Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" value="" class="form-control">
			</div>
		</div>

		<div class="form-group">
			<label class="col-md-12 padding-0 mt-9" for="email">
				 <?php
                if(check_module_action_access($actionLists, 'conf/add_category_master')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/add_category_master/" class="cancelButton btn btn-grey">Reset</a>
                <?php } 
                ?>
                <input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
		</div>
		
		</div>
</form>
</div>
</div>


<div id="content" class="box box-primary">
	<div class="panel-body">
	
    <div class="tableList">

    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<th><STRONG><b>S.NO.</b></STRONG></th>
	<th><STRONG><b>Category Name</b></STRONG></th>
	</tr>
	</thead>
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['category_name']; ?></td>
                               
				</tr>
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="6">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	?>
       
    </table>

</div></div></div>


<?php
$this->load->view('common/footer');
?>

