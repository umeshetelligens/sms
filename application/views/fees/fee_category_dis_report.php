<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="add_fee_type" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        		<div class="form-group">
				<label class="col-md-3 padding-0 mt-9" for="email">Fee Category:</label>
				<div class="col-sm-8">
					<select class="form-control" name="fee_cat_discount" >
                        <option value="">Select Fee Category</option>
						<?php
						if (!empty($fee_cat_discount)) {
							$sel='';
							for ($i = 0; $i < count($fee_cat_discount); $i++){
								
								if($fee_cat_discount_name == $fee_cat_discount[$i]['fee_category_name'] )
									$sel = " selected = selected ";
								echo '<option'.$sel.' value="' . $fee_cat_discount[$i]['fee_category_name'] . '">' . $fee_cat_discount[$i]['fee_category_name'] . '</option>';
								$sel='';
							}
								
						}
						?>
					</select>
			</div>
		</div>
		
	</div>
	<div class="col-sm-2">
		 <input  type="submit" name="submit" class="btn btn-success" value="Get Data" />
		  <a href="<?php echo SITE_ROOT_URL;?>/fees/fee_category_dis_report" class="cancelButton btn btn-grey">Reset</a>
		
	</div>
	
	
	

<div class="col-md-8 padding-0">
	<div class="form-group">
	 	<?php if(!empty($fee_cat_discount_students))
	{ ?>
		<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
		<thead>
			<tr>
				<th>#</th>
				<th>Student Name</th>
				<th>Class</th>
				<th>Section</th>
				<th>Discount Name</th>
		
			</tr>
		</thead>
		<tbody>
			<?php
			$i=1;
			foreach($fee_cat_discount_students as $fee_cat)
			{ ?>
				<tr>
					<td><?php echo $i++;  ?></td>
					<td><?php echo $fee_cat['name'];  ?></td>
					<td><?php echo $fee_cat['class_name'];  ?></td>
					<td><?php echo $fee_cat['section_name'];  ?></td>
					<td><?php echo $fee_cat['fee_category_name'];  ?></td>
					
				</tr>
			<?php } ?>
		</tbody>	
	</table>
	
	<?php } 
	
	else
{ ?>
 <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
  
	 <tr>
            <td colspan="5" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
			</table>
<?php }	?>

</div>


</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

