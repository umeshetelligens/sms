<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
	<td>Event Date</td>
	<td>Description</td>
	<td>Cover Pic</td>
	<td>Active</td>
	<td>
            <?php
            	$controllerName=$this->uri->segment(1);
                $addActionName=$controllerName.'/add';
                $galleryActionName=$controllerName.'/gallery';
                $editActionName=$controllerName.'/edit';
                $viewActionName=$controllerName.'/view';
				
                if(check_module_action_access($actionLists, $addActionName)){                    
                    $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
                   
                }  
            ?>
            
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
				<td><?php echo $row['name']; ?></td>
				 <td><?php echo mdate($date_string,strtotime($row['eventDate'])); ?></td>
				<td><?php echo nl2br($row['description']); ?></td>
				<td><?php echo $row['name']; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                <td>
					<?php
				
					$arrAllLinks=array();
                    if(check_module_action_access($actionLists, $editActionName)){
                        $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                    } 

                    if(check_module_action_access($actionLists, $galleryActionName)){
                        $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$galleryActionName.'/'.$row['id'],'label'=>'Gallery','class'=>'galleryIcon');
                    }
					
					 if(check_module_action_access($actionLists, $viewActionName)){
                        $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionName.'/'.$row['id'],'label'=>'Gallery Student','class'=>'galleryIcon');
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
			<td colspan="7">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	?>
       
    </table></div>

</div>
<?php
$this->load->view('common/footer');
?>

