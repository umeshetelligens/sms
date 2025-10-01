<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   <?php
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
   
   	$canEdit=false;$canAdd=false;$canManageRoute=false;
	
   	if(check_module_action_access($actionLists, $addActionName)){
   		$canAdd=true;
            echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
        $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
        echo '</div>';
    }  

    if(check_module_action_access($actionLists, $editActionName)){
		$canEdit=true;
	}
	?> 
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Account Class</td>
	<td>Account Group</td>
	<td>Ledger/Account Name</td>
	<td>Order</td>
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
				<td><div class="uw"><?php echo $row['accountClassName']; ?></div></td>
				<td><div class="uw"><?php echo $row['accountGroupName'].(!empty($row['parentGroupName'])?'('.$row['parentGroupName'].')':''); ?></div></td>
				<td><div class="uw"><?php echo $row['ledgerName']; 

				echo !empty($row['accountTypeName'])?'<br/><br/><b>Account Type:</b> '.$row['accountTypeName']:'';
				?></div></td>
					
				<td><?php echo $row['flow']; ?></td>	

				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>

				
					<?php
                    if($canEdit){
                    	$arrAllLinks=array();
                    	echo '<td>';
                    	if($canEdit)
                    		$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                    	if(count($arrAllLinks)){
		                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
		                }
                    	echo '</td>';
                	}else if($canAdd){
                		echo '<td></td>';
                	}
                    ?>
						
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="4">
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

<div>
<?php
$this->load->view('common/footer');
?>

