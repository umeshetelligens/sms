<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');

    ?>
    <?php
            $addActionName='attendance/manage_staff_daily_attendance';
            $editActionName='attendance/edit_staff_attendance';
            if(check_module_action_access($actionLists, $addActionName)){
            echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Manage'))));
                echo '</div>';

	        }
            ?>
     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Date</td>
	<td>Staff</td>
	<td>Status</td>
	<td>Comment</td>
	<td>Action</td>
            
	</tr>
	</thead>
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo mdate($date_string,strtotime($row['attendanceDate'])); ?></td>
				<td><?php echo $row['name'].'('.$row['email'].')'; ?></td>
				
				
				<td align="center"><?php echo !empty($row['status'])?'P':'A'; ?></td>
				<td align="center"><?php echo !empty($row['comment'])?nl2br($row['comment']):'N/A'; ?></td>
				
                                <td>
				<?php

				
                              $arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
             
                if(count($arrAllLinks)){
                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                }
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

</div></div></div>
<?php
$this->load->view('common/footer');
?>

