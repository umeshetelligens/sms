<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box" ng-controller="FeeDailyCollectionReportController">
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>

<div>&nbsp;</div>
<form name="submit" id="daily_fee_collection" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		    <div class="form-group">
            <label class="col-md-1 padding-0 mt-9 " for="email" style="text-align: right;">From <sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-3">
               <div class="input-group">
                    <input type="text" class="form-control" name="date_from" id="date_from" value ="<?php if ($this->data['date_from']!= null) { echo $this->data['date_from']; } ?>" >
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('date_from', 'date_from')" id="date_from" title="click to change date" /></span>
               </div>  
			</div>
		 
		 <label class="col-md-1 padding-0 mt-9" for="email" style="text-align: right;">To <sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-3">
               <div class="input-group">
                    <input type="text" class="form-control" name="date_to" id="date_to" value ="<?php if ($this->data['date_to']!= null) { echo $this->data['date_to']; } ?>">
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars1()" id="date_to" title="click to change date" /></span>
               </div>  
			</div>
        
		 <div class="col-sm-2">
		 <input  type="submit" name="submit" class="btn btn-success" value="Get Data" />
		  <a href="<?php echo SITE_ROOT_URL;?>/fees/daily_fee_collection_report" class="cancelButton btn btn-grey">Reset</a>
		 </div>
		 </div>
		</form>

</div>
<?php if($this->data['visibility'] == 1) { ?>
<div id="content" class="box box-primary">
<div class="tableList" style="overflow-x:auto;">
<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
		<thead>
			<tr>
				<th>#</th>
				<th>Rec No</th>
				<th>Date</th>
				<th>Admission No</th>
				<th>Name</th>
				<th>Month</th>
				<th <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head1']; ?> </th>
				
				<th <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head2']; ?> </th>
				
				<th <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head3']; ?> </th>
				
				<th <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head4']; ?> </th>
				
				<th <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head5']; ?> </th>
				
				<th <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head6']; ?> </th>
				
				<th <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head7']; ?> </th>
				
				<th <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head8']; ?> </th>
				
				<th <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head9']; ?> </th>
				
				<th <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head10']; ?> </th>
				
				<th <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head11']; ?> </th>
				
				<th <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head12']; ?> </th>
				
				<th <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head13']; ?> </th>
				
				<th <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head14']; ?> </th>
				
				<th <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['head15']; ?> </th>
				
				<th <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_types[0]['transport']; ?> </th>
				<th>Cheque Bounce</th>
				<th>Registration Fee</th>
				<th>Discount</th>
				<th>Total</th>
				<th>Mode</th>
			</tr>
		</thead>
			<tbody>
				<?php
				$i=1;
				$ttl_head1=0;
				$ttl_head2=0;
				$ttl_head3=0;
				$ttl_head4=0;
				$ttl_head5=0;
				$ttl_head6=0;
				$ttl_head7=0;
				$ttl_head8=0;
				$ttl_head9=0;
				$ttl_head10=0;
				$ttl_head11=0;
				$ttl_head12=0;
				$ttl_head13=0;
				$ttl_head14=0;
				$ttl_head15=0;
				$ttl_fee =0;
				$ttl_reg = 0;
				foreach($fee_records as $fee_record)
				{ 
				if($fee_record['cancelled'] == 'YES' && $fee_record['type'] == 'FEE' )
				{
				?>
					<tr style= "background-color: pink !important;">
						<td><?php echo $i++; ?></td>
						<td><?php echo $fee_record['rec_no']; ?></td>
						<td><?php echo date('Y-m-d',strtotime($fee_record['created'])); ?></td>
						<td><?php echo $fee_record['srId']; ?></td>
						<td><?php echo $fee_record['name']; ?></td>
						<td><?php

							$month_paid = explode(',', $fee_record['month']); 
							
							$start=reset($month_paid);
							$end=end($month_paid);
	
							echo substr($start,0,3)."-".substr($end,0,3);
							?></td>
							
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo
						$fee_record['head1']; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head2']; ?> </td>
						
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head3'];  ?> </td>
						
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head4']; ?> </td>
						
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head5'];  ?> </td>
						
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head6']; ?> </td>
						
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head7'];  ?> </td>
						
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head8']; ?> </td>
						
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head9'];  ?> </td>
						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head10']; ?> </td>
						
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head11'];  ?> </td>
						
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head12']; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head13'];  ?> </td>
						
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head14'];  ?> </td>
						
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head15'];  ?> </td>
						
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['transport'];  ?> </td>
						<td> <?php echo $fee_record['cheque_bounce'];  ?> </td>
						<td> <?php echo '0';  ?> </td>
						<td> <?php echo $fee_record['discount'];  ?> </td>
						<td> <?php echo $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce'];
						 ?> </td>
						
						<td><?php echo $fee_record['mode_name']; ?></td>
					</tr>
					
				<?php } else if($fee_record['cancelled'] == 'NO' && $fee_record['type'] == 'FEE' ) {?>

				<tr>
						<td><?php echo $i++; ?></td>
						<td><?php echo $fee_record['rec_no']; ?></td>
						<td><?php echo date('Y-m-d',strtotime($fee_record['created'])); ?></td>
						<td><?php echo $fee_record['srId']; ?></td>
						<td><?php echo $fee_record['name']; ?></td>
						<td><?php

							$month_paid = explode(',', $fee_record['month']); 
							
							$start=reset($month_paid);
							$end=end($month_paid);
	
							echo substr($start,0,3)."-".substr($end,0,3);
							?></td>
							
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo
						$fee_record['head1']; $ttl_head1 +=  $fee_record['head1']; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head2']; $ttl_head2 += $fee_record['head2']; ?> </td>
						
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head3']; $ttl_head3 += $fee_record['head3']; ?> </td>
						
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head4']; $ttl_head4 += $fee_record['head4']; ?> </td>
						
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head5']; $ttl_head5 += $fee_record['head5']; ?> </td>
						
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head6']; $ttl_head6 += $fee_record['head6']; ?> </td>
						
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head7']; $ttl_head7 += $fee_record['head7']; ?> </td>
						
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head8']; $ttl_head8 += $fee_record['head8']; ?> </td>
						
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head9']; $ttl_head9 += $fee_record['head9']; ?> </td>
						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head10']; $ttl_head10 += $fee_record['head10']; ?> </td>
						
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head11']; $ttl_head11 += $fee_record['head11']; ?> </td>
						
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head12']; $ttl_head12 += $fee_record['head12']; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head13']; $ttl_head13 += $fee_record['head13']; ?> </td>
						
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head14']; $ttl_head14 += $fee_record['head14']; ?> </td>
						
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head15']; $ttl_head15 += $fee_record['head15']; ?> </td>
						
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['transport']; $ttl_transport += $fee_record['transport']; ?> </td>
						<td> <?php echo $fee_record['cheque_bounce']; $ttl_chq += $fee_record['cheque_bounce'];  ?> </td>
						<td> <?php echo '0';  ?> </td>
						<td> <?php echo $fee_record['discount']; $ttl_dis += $fee_record['discount']; ?> </td>
						
						<td> <?php echo $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce'];
						$ttl_fee +=  $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce']; ?> </td>
						
						<td><?php echo $fee_record['mode_name']; ?></td>
					</tr>
				
				<?php } 
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				else if($fee_record['cancelled'] == 'YES' && $fee_record['type'] == 'EXTRA' )
				{
				?>
					<tr style= "background-color: pink !important;">
						<td><?php echo $i++; ?></td>
						<td><?php echo $fee_record['rec_no']; ?></td>
						<td><?php echo date('Y-m-d',strtotime($fee_record['created'])); ?></td>
						<td><?php echo $fee_record['srId']; ?></td>
						<td><?php echo $fee_record['name']; ?></td>
						<td><?php

							$month_paid = explode(',', $fee_record['month']); 
							
							$start=reset($month_paid);
							$end=end($month_paid);
	
							echo substr($start,0,3)."-".substr($end,0,3);
							?></td>
							
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo
						$fee_record['head1']; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head2']; ?> </td>
						
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head3'];  ?> </td>
						
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head4']; ?> </td>
						
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head5'];  ?> </td>
						
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head6']; ?> </td>
						
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head7'];  ?> </td>
						
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head8']; ?> </td>
						
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head9'];  ?> </td>
						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head10']; ?> </td>
						
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head11'];  ?> </td>
						
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head12']; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head13'];  ?> </td>
						
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head14'];  ?> </td>
						
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head15'];  ?> </td>
						
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['transport'];  ?> </td>
						<td> <?php echo $fee_record['cheque_bounce'];  ?> </td>
						<td> <?php echo $fee_record['total']; $ttl_reg += $fee_record['total']  ?> </td>
						<td> <?php echo $fee_record['discount'];  ?> </td>
						<td> <?php echo $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce'] + $fee_record['total'];
						 ?> </td>
						
						<td><?php echo $fee_record['mode_name']; ?></td>
					</tr>
					
				<?php } else if($fee_record['cancelled'] == 'NO' && $fee_record['type'] == 'EXTRA' ) {?>

				<tr>
						<td><?php echo $i++; ?></td>
						<td><?php echo $fee_record['rec_no']; ?></td>
						<td><?php echo date('Y-m-d',strtotime($fee_record['created'])); ?></td>
						<td><?php echo $fee_record['srId']; ?></td>
						<td><?php echo $fee_record['name']; ?></td>
						<td><?php

							$month_paid = explode(',', $fee_record['month']); 
							
							$start=reset($month_paid);
							$end=end($month_paid);
	
							echo substr($start,0,3)."-".substr($end,0,3);
							?></td>
							
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo
						$fee_record['head1']; $ttl_head1 +=  $fee_record['head1']; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head2']; $ttl_head2 += $fee_record['head2']; ?> </td>
						
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head3']; $ttl_head3 += $fee_record['head3']; ?> </td>
						
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head4']; $ttl_head4 += $fee_record['head4']; ?> </td>
						
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head5']; $ttl_head5 += $fee_record['head5']; ?> </td>
						
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head6']; $ttl_head6 += $fee_record['head6']; ?> </td>
						
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head7']; $ttl_head7 += $fee_record['head7']; ?> </td>
						
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head8']; $ttl_head8 += $fee_record['head8']; ?> </td>
						
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head9']; $ttl_head9 += $fee_record['head9']; ?> </td>
						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head10']; $ttl_head10 += $fee_record['head10']; ?> </td>
						
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head11']; $ttl_head11 += $fee_record['head11']; ?> </td>
						
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head12']; $ttl_head12 += $fee_record['head12']; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head13']; $ttl_head13 += $fee_record['head13']; ?> </td>
						
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head14']; $ttl_head14 += $fee_record['head14']; ?> </td>
						
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['head15']; $ttl_head15 += $fee_record['head15']; ?> </td>
						
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $fee_record['transport']; $ttl_transport += $fee_record['transport']; ?> </td>
						<td> <?php echo $fee_record['cheque_bounce']; $ttl_chq += $fee_record['cheque_bounce'];  ?> </td>
						<td> <?php echo $fee_record['total']; $ttl_reg += $fee_record['total']  ?> </td>
						<td> <?php echo $fee_record['discount']; $ttl_dis += $fee_record['discount']; ?> </td>
						
						<td> <?php echo $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce'] + $fee_record['total'];
						$ttl_fee +=  $fee_record['head1'] + $fee_record['head2'] + $fee_record['head3'] + $fee_record['head4']+ $fee_record['head5'] + $fee_record['head6'] + $fee_record['head7'] + $fee_record['head8'] + $fee_record['head9'] + $fee_record['head10'] + $fee_record['head11'] + $fee_record['head12'] + $fee_record['head13'] + $fee_record['head14'] + $fee_record['head15'] + $fee_record['transport'] - $fee_record['discount'] + $fee_record['cheque_bounce'] + $fee_record['total']; ?> </td>
						
						<td><?php echo $fee_record['mode_name']; ?></td>
					</tr>
				
				<?php } 
				
				
				
				
				}
				?>
				</tbody>
				<tfoot>
				<tr >
					<th colspan ="5" > </th>
					<th> Total </th>
					
					<th <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo
						$ttl_head1; ?> </th>
						
					<th <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head2; ?> </th>
					
					<th <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head3; ?> </th>
					
					<th <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head4; ?> </th>
					
					<th <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head5; ?> </th>
					
					<th <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head6; ?> </th>
					
					<th <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head7; ?> </th>
					
					<th <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head8; ?> </th>
					
					<th <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head9; ?> </th>
					
					<th <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head10; ?> </th>
					
					<th <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head11; ?> </th>
					
					<th <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head12; ?> </th>
					
					<th <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head13; ?> </th>
					
					<th <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head14; ?> </th>
					
					<th <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head15; ?> </th>
					
					<th <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_transport; ?> </th>
					<th> <?php echo $ttl_chq; ?> </th>
					<th> <?php echo $ttl_reg;  ?> </th>
					<th> <?php echo $ttl_dis; ?> </th>
					
					<th> <?php echo $ttl_fee; ?> </th>
					
				</tr>
				
				</tfoot>
			
		<thead>
	</table>

</div>
</div>
<?php } 

?>
<?php
$this->load->view('common/footer');
?>

<script>


function setupCalendars1() {
    var date_from = $('#date_from').val();
    $('#date_to').datetimepicker({
	timepicker:false,
	format:'Y-m-d',
	minDate: new Date(date_from),
	formatDate:'Y/m/d'
    });
    $('#date_to').datetimepicker('show');
    //console.log('b');
}
</script>




