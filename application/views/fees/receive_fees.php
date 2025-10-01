<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	<h3 align="center"><?php echo $module_action_title; ?></strong></h3>
	<?php
    $this->load->view('common/search');
    ?>
   
    <table align="center" cellspacing="1" cellpadding="2" border="0">
	<tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
        <td>Class</td>
        <td>Registration No</td>
	<td>Active</td>
	<td>Action</tr>
	
	<?php
	if(!empty($data_records) && is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
				if(!empty($row['fatherFirstName']))
					echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']);
				 ?></td>
				<td><?php echo $row['className'].'-'.$row['classSectionName']; ?></td>
                                <td><?php echo $row['registrationNo']; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td>
				
                                <?php
                                if(check_module_action_access($actionLists, 'student/listing_fee')){
                                ?>
                                &nbsp;&nbsp;<a href="<?php echo SITE_ROOT_URL;?>/student/listing_fee/<?php echo $row['id']; ?>" class="viewIcon">Fees</a>
                                <?php }
                                ?>
				</td>
                                
                                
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

<div>
<?php
$this->load->view('common/footer');
?>

