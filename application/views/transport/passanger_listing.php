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
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Passenger</td>
    <td>Pick-up Point</td>     
    <td>Vehicle</td> 
    <td>Route</td>  
    
	<?php
	$colspancount=6;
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
    $manageRouteActionName=$controllerName.'/manage_passanger_route';
   
   	$canEdit=false;$canAdd=false;$canManageRoute=false;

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
			
				<td>
					<?php
					
						//student
						
						
						echo 'S.R. Id:'.$row['srId'];
						echo '<br/>Name:'.$row['firstName'];
						echo !empty($row['middleName'])?' '.$row['middleName']:'';
						echo !empty($row['lastName'])?' '.$row['lastName']:'';
						echo '<br/>'.$row['guardianPrefix'].':'.$row['fatherFirstName'];
						echo !empty($row['fatherMiddleName'])?' '.$row['fatherMiddleName']:'';
						echo !empty($row['fatherLastName'])?' '.$row['fatherLastName']:'';
					
					

					?>
				</td>
				<td><?php echo $row['pickUpPointName']; ?></td>	
				<td><?php echo $row['vehicleName']; ?></td>	
				<td><?php echo $row['routeName']; ?></td>
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="<?php echo $colspancount; ?>">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
		?>
			<tr>
			<td colspan="<?php echo $colspancount; ?>" align="center"  style="color:red;">
			<?php echo 'No records found'; ?>
			</td>
			</tr>
			<?php
		}
	?>
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

