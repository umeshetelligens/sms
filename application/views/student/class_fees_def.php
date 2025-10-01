<?php
if(empty($printInput))
   $this->load->view('common/header');
else
   $this->load->view('common/headerPrint');



?>

<div id="content" class="card-box">
	
	<?php
   if(empty($printInput)){
		$this->load->view('common/form_heading_msg');
		$this->load->view('common/search');
   }
   
    ?>
   	
   	<?php
   	if(!empty($arrData))
	{

		?>
		<div class="tableList" style="overflow-x:auto;">
		<table class="table" >
			<thead>
				<th>#</th>
				<th>SrId</th>
				<th>First Name</th>
				<th>Class</th>
				<th>Section </th>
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
				<th>Balance</th>	
			</thead>
			<tbody> <?php $i=1;
				$ttl_fee = 0;
				$ttl_paid = 0;
				$ttl_bal = 0;
				foreach($arrData as $row)
				{ 
				if((($row['head1'] + $row['head2'] + $row['head3'] + $row['head4'] + $row['head5'] + 	$row['head6'] + $row['head7'] + $row['head8'] + $row['head9'] + $row['head10'] + $row['head11'] + 	$row['head12'] + $row['head13'] + $row['head14'] + $row['head15'] + $row['transport'] ) - ($row['phead1'] + $row['phead2'] + $row['phead3'] + $row['phead4'] + $row['phead5'] + $row['phead6'] + $row['phead7'] + $row['phead8'] + $row['phead9'] + $row['phead10'] + $row['phead11'] + $row['phead12'] + $row['phead13'] + $row['phead14'] + $row['phead15'] + $row['ptransport'])) >0)
				{
				?>
					<tr>
						<td><?php echo $i++; ?></td>
						<td><?php echo $row['srID']; ?></td>
						<td><?php echo $row['firstName']; ?></td>
						<td><?php echo $row['class']; ?></td>
						<td><?php echo $row['sec']; ?></td>
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head1'] - $row['phead1'] ; $ttl_head1 +=  $row['head1'] - $row['phead1']; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head2'] - $row['phead2'] ; $ttl_head2 +=  $row['head2'] - $row['phead2']; ?> </td>
						
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head3'] - $row['phead3'] ; $ttl_head3 +=  $row['head3'] - $row['phead3']; ?> </td>
						
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head4'] - $row['phead4'] ; $ttl_head4 +=  $row['head4'] - $row['phead4']; ?> </td>
						
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head5'] - $row['phead5'] ; $ttl_head5 +=  $row['head5'] - $row['phead5']; ?> </td>
						
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head6'] - $row['phead6'] ; $ttl_head6 +=  $row['head6'] - $row['phead6']; ?> </td>
						
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head7'] - $row['phead7'] ; $ttl_head7 +=  $row['head7'] - $row['phead7']; ?> </td>
						
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head8'] - $row['phead8'] ; $ttl_head8 +=  $row['head8'] - $row['phead8']; ?> </td>
						
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head9'] - $row['phead9'] ; $ttl_head9 +=  $row['head9'] - $row['phead9']; ?> </td>
						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head10'] - $row['phead10'] ; $ttl_head10 +=  $row['head10'] - $row['phead10']; ?> </td>
						
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head11'] - $row['phead11'] ; $ttl_head11 +=  $row['head11'] - $row['phead11']; ?> </td>
						
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head12'] - $row['phead12'] ; $ttl_head12 +=  $row['head12'] - $row['phead12']; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head13'] - $row['phead13'] ; $ttl_head13 +=  $row['head13'] - $row['phead13']; ?> </td>
						
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head14'] - $row['phead14'] ; $ttl_head14 +=  $row['head14'] - $row['phead14']; ?> </td>
						
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['head15'] - $row['phead15'] ; $ttl_head15 +=  $row['head15'] - $row['phead15']; ?> </td>
						
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $row['transport'] - $row['ptransport'] ; $ttl_transport += $row['transport'] - $row['ptransport'] ; ?> </td>
						
						<td><?php echo (($row['head1'] + $row['head2'] + $row['head3'] + $row['head4'] + $row['head5'] + 	$row['head6'] + $row['head7'] + $row['head8'] + $row['head9'] + $row['head10'] + $row['head11'] + 	$row['head12'] + $row['head13'] + $row['head14'] + $row['head15'] + $row['transport'] ) - ($row['phead1'] + $row['phead2'] + $row['phead3'] + $row['phead4'] + $row['phead5'] + $row['phead6'] +
						$row['phead7'] + $row['phead8'] + $row['phead9'] + $row['phead10'] + $row['phead11'] + $row['phead12'] + $row['phead13'] + $row['phead14'] + $row['phead15'] + $row['ptransport']));
						

						
						
						
						
						?> </td>
						
						
					</tr>
				<?php }
				}
			?></tbody>
			<tfoot>
				<tr>
					<th colspan="4"></th>
					<th>Total</th>
						
						<td <?php if($fee_types[0]['head1'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head1; ?> </td>
						
						<td <?php if($fee_types[0]['head2'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head2; ?> </td>
								
						<td <?php if($fee_types[0]['head3'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head3; ?> </td>
										
						<td <?php if($fee_types[0]['head4'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head4; ?> </td>
												
						<td <?php if($fee_types[0]['head5'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head5; ?> </td>
														
						<td <?php if($fee_types[0]['head6'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head6; ?> </td>
																
						<td <?php if($fee_types[0]['head7'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head7; ?> </td>
																		
						<td <?php if($fee_types[0]['head8'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head8; ?> </td>
																				
						<td <?php if($fee_types[0]['head9'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head9; ?> </td>
																						
						<td <?php if($fee_types[0]['head10'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head10; ?> </td>
																								
						<td <?php if($fee_types[0]['head11'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head11; ?> </td>
																										
						<td <?php if($fee_types[0]['head12'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head12; ?> </td>
						
						<td <?php if($fee_types[0]['head13'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head13; ?> </td>
										
						<td <?php if($fee_types[0]['head14'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head14; ?> </td>
												
						<td <?php if($fee_types[0]['head15'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_head15; ?> </td>
																												
						<td <?php if($fee_types[0]['transport'] == null ) { ?> style = "display:none" <?php }  ?>> <?php echo $ttl_transport; ?> </td>
						
						<td><?php echo $ttl_head1 + $ttl_head2 + $ttl_head3 + $ttl_head4 + $ttl_head5 + $ttl_head6 + $ttl_head7 + $ttl_head8 + $ttl_head9 + $ttl_head10 + $ttl_head11 + $ttl_head12 + $ttl_head13 + $ttl_head14 + $ttl_head15 + $ttl_transport ?></td>
				</tr>
			</tfoot>
		</table>
		</div>
		<?php
	}
	else
{ ?>
 <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
  
	 <tr>
            <td colspan="10" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
			</table>
<?php }	?>


</div>
<?php
if(empty($printInput))
   $this->load->view('common/footer');
else
   $this->load->view('common/footerPrint');
?>

