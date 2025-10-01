<?php
$this->load->view('common/header');
error_reporting(1);


?>

<div id="content" class="box box-primary">
	<div class="panel-body">
        <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		</div>
		
		<table class="table">
			<thead>
				<tr>
					<th></th>
					<?php if($fee_types[0]['head1'] != null ) { ?>
						<th><?php echo $fee_types[0]['head1'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head2'] != null ) { ?>
						<th><?php echo $fee_types[0]['head2'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head3'] != null ) { ?>
						<th><?php echo $fee_types[0]['head3'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head4'] != null ) { ?>
						<th><?php echo $fee_types[0]['head4'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head5'] != null ) { ?>
						<th><?php echo $fee_types[0]['head5'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head6'] != null ) { ?>
						<th><?php echo $fee_types[0]['head6']; ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head7'] != null ) { ?>
						<th><?php echo $fee_types[0]['head7'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head8'] != null ) { ?>
						<th><?php echo $fee_types[0]['head8'] ; ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head9'] != null ) { ?>
						<th><?php echo $fee_types[0]['head9'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head10'] != null ) { ?>
						<th><?php echo $fee_types[0]['head10'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head11'] != null ) { ?>
						<th><?php echo $fee_types[0]['head11'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head12'] != null ) { ?>
						<th><?php echo $fee_types[0]['head12'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head13'] != null ) { ?>
						<th><?php echo $fee_types[0]['head13'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head14'] != null ) { ?>
						<th><?php echo $fee_types[0]['head14'];  ?></th>
					<?php } ?>	
					<?php if($fee_types[0]['head15'] != null ) { ?>
						<th><?php echo $fee_types[0]['head15'];  ?></th>
					<?php } ?>	
					<th>Transport</th>
					<th>G.Total</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><b>School Fee<b></td>
					<?php if($fee_types[0]['head1'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head1'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head2'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head2'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head3'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head3'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head4'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head4'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head5'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head5'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head6'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head6'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head7'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head7'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head8'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head8'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head9'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head9'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head10'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head10'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head11'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head11'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head12'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head12'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head13'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head13'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head14'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head14'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head15'] != null ) { ?>
						<td><?php echo round($actual_fee[0]['head15'],2);  ?></td>
					<?php } ?>
					<td><?php echo round($actual_fee[0]['transport'],2);  ?></td>
					<td><?php echo round(($actual_fee[0]['head1'] + $actual_fee[0]['head2'] + $actual_fee[0]['head3'] + $actual_fee[0]['head4'] + $actual_fee[0]['head5'] + $actual_fee[0]['head6'] + $actual_fee[0]['head7'] + $actual_fee[0]['head8'] + $actual_fee[0]['head9'] + $actual_fee[0]['head10'] + $actual_fee[0]['head11'] + $actual_fee[0]['head12'] + $actual_fee[0]['head13'] + $actual_fee[0]['head14'] + $actual_fee[0]['head15'] + $actual_fee[0]['transport']),2);  ?></td>
					
				</tr>
				
				<tr>
					<td><b>Paid Fee<b></td>
					<?php if($fee_types[0]['head1'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head1'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head2'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head2'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head3'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head3'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head4'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head4'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head5'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head5'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head6'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head6'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head7'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head7'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head8'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head8'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head9'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head9'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head10'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head10'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head11'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head11'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head12'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head12'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head13'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head13'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head14'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head14'],2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head15'] != null ) { ?>
						<td><?php echo round($fee_paid[0]['head15'],2);  ?></td>
					<?php } ?>
					<td><?php echo round($fee_paid[0]['transport'],2);  ?></td>
					<td><?php echo round(($fee_paid[0]['head1'] + $fee_paid[0]['head2'] + $fee_paid[0]['head3'] + $fee_paid[0]['head4'] + $fee_paid[0]['head5'] + $fee_paid[0]['head6'] + $fee_paid[0]['head7'] + $fee_paid[0]['head8'] + $fee_paid[0]['head9'] + $fee_paid[0]['head10'] + $fee_paid[0]['head11'] + $fee_paid[0]['head12'] + $fee_paid[0]['head13'] + $fee_paid[0]['head14'] + $fee_paid[0]['head15'] + $fee_paid[0]['transport']),2);  ?></td>
					
				</tr>
				
					
				<tr>
					<td><b>Balance<b></td>
					<?php if($fee_types[0]['head1'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head1'] - $fee_paid[0]['head1']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head2'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head2'] - $fee_paid[0]['head2']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head3'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head3'] - $fee_paid[0]['head3']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head4'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head4'] - $fee_paid[0]['head4']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head5'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head5'] - $fee_paid[0]['head5']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head6'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head6'] - $fee_paid[0]['head6']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head7'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head7'] - $fee_paid[0]['head7']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head8'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head8'] - $fee_paid[0]['head8']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head9'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head9'] - $fee_paid[0]['head9']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head10'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head10'] - $fee_paid[0]['head10']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head11'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head11'] - $fee_paid[0]['head11']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head12'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head12'] - $fee_paid[0]['head12']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head13'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head13'] - $fee_paid[0]['head13']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head14'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head14'] - $fee_paid[0]['head14']),2);  ?></td>
					<?php } ?>	
					<?php if($fee_types[0]['head15'] != null ) { ?>
						<td><?php echo round(($actual_fee[0]['head15'] - $fee_paid[0]['head15']),2);  ?></td>
					<?php } ?>
					<td><?php echo round(($actual_fee[0]['transport'] - $fee_paid[0]['transport']),2);  ?></td>
					
					<td><?php echo round(($actual_fee[0]['head1'] + $actual_fee[0]['head2'] + $actual_fee[0]['head3'] + $actual_fee[0]['head4'] + $actual_fee[0]['head5'] + $actual_fee[0]['head6'] + $actual_fee[0]['head7'] + $actual_fee[0]['head8'] + $actual_fee[0]['head9'] + $actual_fee[0]['head10'] + $actual_fee[0]['head11'] + $actual_fee[0]['head12'] + $actual_fee[0]['head13'] + $actual_fee[0]['head14'] + $actual_fee[0]['head15'] + $actual_fee[0]['transport']) - ($fee_paid[0]['head1'] + $fee_paid[0]['head2'] + $fee_paid[0]['head3'] + $fee_paid[0]['head4'] + $fee_paid[0]['head5'] + $fee_paid[0]['head6'] + $fee_paid[0]['head7'] + $fee_paid[0]['head8'] + $fee_paid[0]['head9'] + $fee_paid[0]['head10'] + $fee_paid[0]['head11'] + $fee_paid[0]['head12'] + $fee_paid[0]['head13'] + $fee_paid[0]['head14'] + $fee_paid[0]['head15'] + $fee_paid[0]['transport']),2);  ?></td>
					
				</tr>
			</tbody>
		</table>
    </div>
</div>
<?php
$this->load->view('common/footer');
?>


