<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
    <?php
        $pagingColSpan=3;
        $controllerActionName=$this->uri->segment(2);
        $controllerName=$this->uri->segment(1);
        $arrControllerActionName=explode('_',$controllerActionName);
        $moduleName=$arrControllerActionName[0];
        if(count($arrControllerActionName)>2){
            $liVar=array_pop($arrControllerActionName);
            $moduleName=implode('_', $arrControllerActionName);
        }
        $addActionName=$controllerName.'/add_'.$moduleName;
        $editActionName=$controllerName.'/edit_'.$moduleName;
       
       	if(check_module_action_access($actionLists, $addActionName)){
       		$pagingColSpan++;
        	      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
            echo '</div>';
        }  

        ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
	<td>Frequency</td>
	<td>Is Infinite</td>
	<td>Start Time</td>
	<td>Validity</td>
	
	<td>Active</td>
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
				<td><?php echo $row['name']; ?></td>
				<td><?php echo $row['frequency']; 
								$arrMetaData=array();
						        if(!empty($row['metaData'])){
						            $arrMetaData=json_decode($row['metaData'],TRUE);
						            if(!empty($arrMetaData['weekMonthYearDay']))
						            	echo '<br/>Day : '.$arrMetaData['weekMonthYearDay'];
						        }

				?></td>
				
				<td><?php echo !empty($row['isInfinite'])?'Yes':'No'; ?></td>
				<td><?php echo $row['startTime']; ?></td>
				<td><?php 
				$dateRange='-';
				if(empty($row['isInfinite'])){
					$dateRange= date('Y-m-d',strtotime($row['startDate'])).' - '.date('Y-m-d',strtotime($row['endDate']));
				}
				echo $dateRange;
				 ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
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
			<td colspan="<?php echo $pagingColSpan; ?>">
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
       
    </table>

</div></div>
<?php
$this->load->view('common/footer');
?>

