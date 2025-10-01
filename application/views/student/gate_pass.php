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

      <?php
      $student_id = $this->uri->rsegments[3];
            if(empty($isSRRegister) && check_module_action_access($actionLists, 'student/add_gate_pass')){
                 echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
                $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/student/add_gate_pass/'.$student_id,'class'=>'addIcon','label'=>'Add Gate Pass'))));
                echo "</div>";
            } 

           
            
            ?>
    
    <div class="tableList">
  

   
    
    <div id="printDiv">
    <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
         <thead>
	<tr class="headrow">
		<td>S.N.</td>
		<td colspan="2">Name</td>
        <td>Contact No</td>
        <td>Address</td>
		<td>Relationship</td>
		<td width="200px">Active</td>
            
	</tr>
	</thead>
	<?php
	if(is_array($arrGatePass) && count($arrGatePass)>0)
	{
			$counter=$current_page;
			foreach($arrGatePass as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
                <td>
                    <?php  
                        if(empty($row['photo']))
                            $row['photo']=SITE_ROOT_URL.'/public/images/user_default.jpg';
                        else
                        $row['photo']= SITE_ROOT_URL."/public/images/upload/".$row['photo'];
                        echo !empty($row['photo'])?'<img width="50px" class="profileImg" src="'.$row['photo'].'"  />':''; ?>
                </td>
				<td><?php echo '<span style="color:#333;">'.$row['gardien_name'].'</span>';?></td>
                <td><?php echo $row['contact_no']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['relationship']; ?></td>
                <td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>

               
                                
                                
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

