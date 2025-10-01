<?php
$this->load->view('common/header');
error_reporting(1);
?>

<div id="content" class="box box-primary">
	<?php
    $this->load->view('common/form_heading_msg');
    
    ?>
<div class="panel-body">
<form name="submit" class="form-horizontal" id="pay_fees" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="col-md-12">
        <div class="form-group">
			<label class="col-md-2 padding-0 mt-9">Enter Enquiry Number<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-md-4"><input type="text" class="form-control unum" name="enq_no" value="<?php  echo $enq_no; ?>" required>
			</div>
		
			
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
			<?php
			if(check_module_action_access($actionLists, 'enquiry/sale_prospectus')){
			?>
			<a href="<?php echo SITE_ROOT_URL;?>/enquiry/sale_prospectus/" class="cancelButton btn btn-grey">Reset</a>
			<?php } 
			?>
			</div>
			
		</div>
		
		
		


</div>
</div>

<?php if ($visible==1) {?>
<div id="content" class="box box-primary">
	<div class="panel-body">
		<h4>Enquiry Information</h4>
		<?php if(!empty($enq_details)) { ?>
		
		<div class="col-md-6">
		<table class="table">
		
			<tr>
				<td> Student Name </td>
				<td> <?php echo $enq_details['student_name'] . "[" . $enq_details['enq_no']  . "]"; ?> 
				<input type = "hidden" name="enq_no_id" value ="<?php echo $enq_details['id']; ?> ">
				</td>
			</tr>
			<tr>
				<td> Father Name </td>
				<td> <?php echo $enq_details['f_name']; ?> </td>
			</tr>
			<tr>
				<td> Class  </td>
				<td> <?php echo $enq_details['class_name']; ?> </td>
			</tr>
			<tr>
				<td> Mobile Number</td>
				<td> <?php echo $enq_details['m_number'] ; ?> </td>
			</tr>
			<tr>
				<td> Address</td>
				<td> <?php echo $enq_details['s_address'] ; ?> </td>
			</tr>
		</table>
		
		
	
	
	<h4>Fee Information</h4>
		
		<input type="radio" name="amount" value ="0">0 &nbsp&nbsp&nbsp&nbsp&nbsp
		<input type="radio" name="amount" value ="500">500
		<br>
		
		<div class = "col-sm-3 ">
			<label class="col-md-1 padding-0 mt-9" for="email">Mode </label>
			<br/>
				<select name="mode_name" id="mode_name" class="form-control">
				<?php
				foreach($pay_mode as $row){ 
					
						echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
				}?>
				</select>
				
		
			</div>
		
				<div id = "mode_details" >
			<div class = "col-sm-3">
				<label >Cheque/DD No.</label>
				<input type="text" name="cheque_name" class="unum" value="0" />
			</div>
			<div class = "col-sm-3 ">
				<label >Bank Name</label>
				<select name="bank_name" id="bank_name" class="form-control">
				<option value =""> -- Select Bank -- </option>
				<?php
				foreach($bank_name as $row){ 
					
						echo '<option value="'.$row['id'].'">'.$row['bank_name'].'</option>';
				}?>
				</select>
				
			</div>
			
				<div class = "col-sm-3 ">
				<label >Date</label><br>
				 <div class="input-group">
				 <input type="text" name="chq_date" id="chq_date" value="0000-00-00" >
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chq_date', 'chq_date')" id="chq_date" title="click to change date" /></span>
					</div>
				
			</div>
			
		</div>
		
			<div class="form-group" >
			
		<!--<a href="<?php echo SITE_ROOT_URL;?>/enquiry/sale_prospectus?eng_id=<?php echo $enq_details['id'] ;?>" class="danger btn btn-grey">Pay Fees</a>-->
	</div>
	<label class="col-md-12 padding-0 mt-9" for="email">
		<input type="submit" name="submit1" class="btn btn-success" value="Submit">
			</label>
		
		
		<?php } else { ?>
		<div class="col-md-12"  style="text-align: center;">
			  <span style="color:red;align:center">
            <?php echo 'No records found'; ?>
            </span>
		</div>
		<?php } ?>
	</div>
</div>

<?php } ?>
</form>
<?php
$this->load->view('common/footer');
?>

	
<script>

$( document ).ready(function() {
     $('#mode_details').hide();
});


	$('#mode_name').change (function ()
	{
		var mode = $("#mode_name option:selected").text();
		if(mode != 'Cash')
		{
			$('#mode_details').show();
		}
		else
		{
			$('#mode_details').hide();
		}
		
	});

</script>

