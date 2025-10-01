<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');
$s = @$_REQUEST['filters']['name'];
?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
        $this->load->view('common/search');
    ?>
   <?php
            $controllerName=$this->uri->segment(1);
            $limit=($this->uri->segment(3))?$this->uri->segment(3):0;
	        
	        $addActionName=$controllerName.'/add';
	        $editActionName=$controllerName.'/edit';
	        $manageFloorsActionName=$controllerName.'/manage_floors';
	        if(check_module_action_access($actionLists, $addActionName)){
	        	  echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
	         echo '</div>'; 
	        }  

	          echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/hostel/csv_export/'.$limit.'?filters='.$s.'','class'=>'exportIcon','label'=>'CSV Export'))));
	         echo '</div>'; 
            ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
	<td>Address</td>
	<td>Incharge</td>
	<td>Mobile</td>
	<td>Type</td>    
	<td>No of Floors</td>        
	<td>Action</td>
            
            
	</tr></thead>
	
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
				<td><?php echo $row['name'];?></td>
				<td><?php echo $row['address']; ?></td>
                                <td><?php echo $row['hostel_incharge']; ?></td>
                                <td><?php echo $row['hostel_incharge_mobile_no']; ?></td>
                                <td><?php echo $row['hostel_type']; ?></td>
                                <td><?php echo $row['number_of_floors']; ?></td>
                                <td>
				<?php


				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                }

                if(check_module_action_access($actionLists, $manageFloorsActionName)){ 
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$manageFloorsActionName.'/'.$row['id'],'label'=>'Floors','class'=>'childIcon waves-effect waves-light',"data-toggle"=>"modal", "data-target"=>"#myModal");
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

</div>
<?php
$this->load->view('common/footer');
?>


