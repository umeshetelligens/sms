<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
?>

<div id="content" class="box box-primary box-custom-0">
    <div class="panel">
        <div class="panel-body">
	 <?php
    $this->load->view('common/form_heading_msg');
     ?>
	 
	 <?php 
    $this->load->view('common/search');
    ?>

    
    <div class="tableList">
  

   
    
    <div id="printDiv">
    <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
         <thead>
	<tr class="headrow">
		<td>#</td>
		<td>Action Performed</td>
        <td>Created By</td>
        <td>Date Time</td>
		    
	</tr>
	</thead>
	<?php
	if(is_array($logs) && count($logs)>0)
	{
			$counter=$current_page;
			foreach($logs as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
                <td><?php echo $row['action_performed']; ?></td>
                <td><?php echo $row['firstName'] ." ". $row['lastName'] ; ?></td>
                <td><?php echo $row['created_on']; ?></td>
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="8">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table></div>


</div></div></div></div>
<?php
$this->load->view('common/footer');
?>

