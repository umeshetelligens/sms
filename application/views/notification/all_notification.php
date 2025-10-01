<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
	<div class="panel-body">
	<?php

	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>    
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
	<tr class="headrow">	
	<td>Subject</td>
	<td>Message</td>
	</tr>
	</thead>
	<?php
	if(is_array($umsNotify) && count($umsNotify)>0)
	{
			foreach ($umsNotify as $key => $row) {
				?>
				<tr class="row1">
				
				<td><?php echo $row['name']; ?></td>
				<td><?php echo nl2br($row['message']); ?></td>
				</tr>                               
                                
				<?php
		
			}
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="<?php echo $pagingColSpan; ?>">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
			
	}
	else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table>
    </div>
	</div>
</div>
<?php
$this->load->view('common/footer');
?>

