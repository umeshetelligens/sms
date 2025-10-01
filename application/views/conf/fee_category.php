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
            <label class="col-md-3 padding-0 mt-9" for="email">Fee Category Name</label>
            <div class="col-sm-8">
			<input type="text" name="fee_cat_name" class="form-control" /></div>
        </div>
		
		<?php if($fee_head[0]['head1']!=null) { ?>
        <div class="form-group">
             <input type="text" readonly  class="col-md-3" for="email" name="head1" value="<?php echo $fee_head[0]['head1']; ?>" />
            <div class="col-sm-4">
			  <select class="col-md-3 form-control" name="distype1" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
              </select>
			</div>			
			<div class="col-sm-4">
			<input type="text" name="amt_head1" class=" col-md-3 form-control" /></div>
			</div>
		<?php } ?>
		
		<?php if($fee_head[0]['head2']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head2" value="<?php echo $fee_head[0]['head2']; ?>" />
               <div class="col-sm-4">
			  <select class="col-md-3 form-control" name="distype2" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
              </select>
			</div>			
			<div class="col-sm-4">
			<input type="text" name="amt_head2" class=" col-md-3 form-control" /></div>
			</div>
		<?php } ?>
		
		<?php if($fee_head[0]['head3']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head3" value="<?php echo $fee_head[0]['head3']; ?>" />
              <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype3" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head3" class=" col-md-3 form-control" />
			</div>
			
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head4']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head4" value="<?php echo $fee_head[0]['head4']; ?>" />
            <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype4" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head4" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		<?php if($fee_head[0]['head5']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head5" value="<?php echo $fee_head[0]['head5']; ?>" />
        <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype5" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head5" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head6']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head6" value="<?php echo $fee_head[0]['head6']; ?>" />
			<div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype6" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head6" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head7']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head7" value="<?php echo $fee_head[0]['head7']; ?>" />
	     <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype7" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head7" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head8']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head8" value="<?php echo $fee_head[0]['head8']; ?>" />
			<div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype8" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head8" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head9']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head9" value="<?php echo $fee_head[0]['head9']; ?>" />
			     <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype9" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head9" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head10']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head10" value="<?php echo $fee_head[0]['head10']; ?>" />
		      <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype10" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head10" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head11']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head11" value="<?php echo $fee_head[0]['head11']; ?>" />
		       <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype11" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head11" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head12']!=null) { ?>
        <div class="form-group">
            <input type="text" readonly  class="col-md-3" for="email" name="head12" value="<?php echo $fee_head[0]['head12']; ?>" />
			     <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype12" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head12" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head13']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head13" value="<?php echo $fee_head[0]['head13']; ?>" />
		      <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype13" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head13" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head14']!=null) { ?>
        <div class="form-group">
           <input type="text" readonly  class="col-md-3" for="email" name="head14" value="<?php echo $fee_head[0]['head14']; ?>" />
		      <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype14" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head14" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['head15']!=null) { ?>
        <div class="form-group">
          <input type="text" readonly  class="col-md-3" for="email" name="head15" value="<?php echo $fee_head[0]['head15']; ?>" />
		      <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype15" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head15" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
		<?php if($fee_head[0]['transport']!=null) { ?>
        <div class="form-group">
          <input type="text" readonly  class="col-md-3" for="email" name="head16" value="<?php echo $fee_head[0]['transport']; ?>" />
		      <div class="col-sm-4">
				<select class="col-md-3 form-control" name="distype16" >
			 
                        <option value="">--Select--</option>
						<option value="PERCENT">PERCENT</option>
						<option value="AMOUNT">AMOUNT</option>
				</select>
			</div>			
			<div class="col-sm-4">
				<input type="text" name="amt_head16" class=" col-md-3 form-control" />
			</div>
        </div>
		<?php } ?>
		
        <div class="form-group">
            
               <div class="col-sm-8"> <?php
                if(check_module_action_access($actionLists, 'conf/fee_category')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_category/" class="cancelButton btn-grey btn">Reset</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">

        </div>
       
   </div>
</div>



<div class="col-md-8 padding-0">
	<div class="form-group">
		<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
		<thead>
			<tr>
				<th>#</th>
				<th>Name</th>
				<th <?php if($fee_head[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head1']; ?> </th>
				
				<th <?php if($fee_head[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head2']; ?> </th>
				
				<th <?php if($fee_head[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head3']; ?> </th>
				
				<th <?php if($fee_head[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head4']; ?> </th>
				
				<th <?php if($fee_head[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head5']; ?> </th>
				
				<th <?php if($fee_head[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head6']; ?> </th>
				
				<th <?php if($fee_head[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head7']; ?> </th>
				
				<th <?php if($fee_head[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head8']; ?> </th>
				
				<th <?php if($fee_head[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head9']; ?> </th>
				
				<th <?php if($fee_head[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head10']; ?> </th>
				
				<th <?php if($fee_head[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head11']; ?> </th>
				
				<th <?php if($fee_head[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head12']; ?> </th>
				
				<th <?php if($fee_head[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head13']; ?> </th>
				
				<th <?php if($fee_head[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head14']; ?> </th>
				
				<th <?php if($fee_head[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['head15']; ?> </th>
				
				<th <?php if($fee_head[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_head[0]['transport']; ?> </th>
			</tr>
		</thead>
		<tbody>
			<?php
			$i=1;
			foreach($fee_cat_discount as $fee_cat)
			{ ?>
				<tr>
					<td><?php echo $i++;  ?></td>
					<td><?php echo $fee_cat['fee_category_name'];  ?></td>
					<td <?php if($fee_head[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head1']; ?> </td>
				
					<td <?php if($fee_head[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head2']; ?> </td>
					
					<td <?php if($fee_head[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head3']; ?> </td>
					
					<td <?php if($fee_head[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head4']; ?> </td>
					
					<td <?php if($fee_head[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head5']; ?> </td>
					
					<td <?php if($fee_head[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head6']; ?> </td>
					
					<td <?php if($fee_head[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head7']; ?> </td>
					
					<td <?php if($fee_head[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head8']; ?> </td>
					
					<td <?php if($fee_head[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head9']; ?> </td>
					
					<td <?php if($fee_head[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head10']; ?> </td>
					
					<td <?php if($fee_head[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head11']; ?> </td>
					
					<td <?php if($fee_head[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head12']; ?> </td>
					
					<td <?php if($fee_head[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head13']; ?> </td>
					
					<td <?php if($fee_head[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head14']; ?> </td>
					
					<td <?php if($fee_head[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['head15']; ?> </td>
					
					<td <?php if($fee_head[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_cat['transport']; ?> </td>
				</tr>
			<?php } ?>
		</tbody>
		</table>
	</div>
</div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

