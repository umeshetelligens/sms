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
   	<table class="table" >
   	<?php
   	if(!empty($arrData))
	{

		?>
		
			<thead>
				<th>#</th>
				<th>SrId</th>
				<th>First Name</th>
				<th>Class</th>
				<th>Section </th>
				<th>Total Fee</th>
				<th>Paid</th>	
				<th>Balance</th>	
			</thead>
			<tbody> <?php $i=1;
				$ttl_fee = 0;
				$ttl_paid = 0;
				$ttl_bal = 0;
				foreach($arrData as $row)
				{ 
				if(($row['inv'] - $row['paid'] )>0)
				{
					
				?>
					<tr>
						<td><?php echo $i++; ?></td>
						<td><?php echo $row['srID']; ?></td>
						<td><?php echo $row['firstName']; ?></td>
						<td><?php echo $row['class']; ?></td>
						<td><?php echo $row['sec']; ?></td>
						<td><?php echo $row['inv']; $ttl_fee += $row['inv']; ?></td>
						<td><?php echo $row['paid']; $ttl_paid += $row['paid']; ?></td>
						<td><?php echo $row['inv'] - $row['paid']; $ttl_bal += ($row['inv'] - $row['paid']); ?></td>
					</tr>
				<?php }
				}
			?></tbody>
			<tfoot>
				<tr>
					<th colspan="4"></th>
					<th>Total</th>
					<th><?php echo $ttl_fee; ?></th>
					<th><?php echo $ttl_paid; ?></th>
					<th><?php echo $ttl_bal; ?></th>
				</tr>
			</tfoot>
		
		<?php
	}
	else {
        ?>
            <tr>
            <td colspan="8" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	
	?>
	</table>
</div>
<?php
if(empty($printInput))
   $this->load->view('common/footer');
else
   $this->load->view('common/footerPrint');
?>

