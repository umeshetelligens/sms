<?php
if(!empty($printDiv))
	$this->load->view('common/headerPrint');
else
	$this->load->view('common/header');
?>
<div id="content" class="box box-primary">
<div class="panel-body">   
	<?php
	if(empty($printDiv)){
		$this->load->view('common/form_heading_msg');
	    $this->load->view('common/search');
	}
    ?>
   
   <div>
   <?php
   if(!empty($arrSalaryComponent)){

   	?>
   	<div id="list">
   	<script type="text/javascript">
   		var arrSalaryComponent=<?php echo json_encode($arrSalaryComponent); ?>;
   		var monthDays=<?php echo $totalDays; ?>;
   	</script>
   	<form method="post" accept-charset="utf-8" action="<?php echo $module_action.'?'.$queryString; ?>">
   	<table class="printTable" align="center" cellspacing="1" cellpadding="2" border="0" style="width:100%;">
   	<?php
   	if(!empty($isSalaryReport) && empty($printDiv) && is_array($data_records) && count($data_records)>0){
			echo '<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDivWithSearchForm();" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" /></div>';
			echo '</td></tr>';
		}
   	?>
   	<tr>

   	<td>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
		<tr class="headrow">
		<td>S.N.</td>
		<td>Staff</td>   
		<?php
		foreach($arrSalaryComponent as $arrData){
			echo '<td width="80px">'.$arrData['name'].'</td>';
		}
		?>   
		<td>Present Day</td> 
		<td>Modifed</td> 
		<?php
		if(empty($isSalaryReport)){
		?>
			<td>
			<input type="submit" name="submit" class="btn btn-success" value="Update" />
			<br/><label id="selectAllLabel">
                <input type="checkbox" id="check-all" name="check-all" class="flat" value="1" /> All</label>
			
			</td>     
		<?php
		}	
		?>
		</tr></thead>
		<?php
		if(is_array($data_records) && count($data_records)>0)
		{
			$counter=$current_page;
			$arrSalaryComponentSum=array();
			foreach($data_records as $row)
			{
				$counter++;
				$salaryDeclaredComponentId=$row['salaryDeclaredComponentId'];
				$salaryComponentId=$row['salaryComponentId'];
				$salaryDeclaredAmount=$row['salaryDeclaredAmount'];
				$salaryAmount=$row['salaryAmount'];
				$declaredAmount=$row['declaredAmount'];
				$presentDayCount=$row['presentDayCount'];
				if(empty($salaryComponentId)){
					$arrSalaryComponentId=explode(',', $salaryDeclaredComponentId);
					$arrSalaryAmount=explode(',', $salaryDeclaredAmount);
					$arrSalaryDeclaredAmount=explode(',', $salaryDeclaredAmount);
				}else{
					$arrSalaryComponentId=explode(',', $salaryComponentId);
					$arrSalaryAmount=explode(',', $salaryAmount);
					$arrSalaryDeclaredAmount=explode(',', $declaredAmount);
				}

				$failureFee=empty($row['isActive'])?' failureFee':'';
				?>
				<tr class="<?php if($counter%2==0){echo "row1".$failureFee;}else {echo "row2".$failureFee;} ?>">
				<td><?php echo $counter; ?></td>

				<td>
				<?php echo $row['firstName'];
					echo !empty($row['middleName'])?' '.$row['middleName']:'';
					echo !empty($row['lastName'])?' '.$row['lastName']:'';
					echo '<br/><br/>StaffId : '.$row['id'];
					
					 ?>
				</td>
				<?php
				$income=0;$expense=0;
				foreach($arrSalaryComponent as $arrData){
					$salaryAmount=0;$declaredAmount=0;
					if(in_array($arrData['id'], $arrSalaryComponentId)){
						$indexKey=array_search($arrData['id'], $arrSalaryComponentId);
						$salaryAmount=$arrSalaryAmount[$indexKey];
						$declaredAmount=$arrSalaryDeclaredAmount[$indexKey];
						if(!empty($arrData['isDeductable']))
							$expense +=$salaryAmount;
						else
							$income +=$salaryAmount;

						
					}

					if(isset($arrSalaryComponentSum[$arrData['id']]))
						$arrSalaryComponentSum[$arrData['id']] +=$salaryAmount;
					else
						$arrSalaryComponentSum[$arrData['id']]=$salaryAmount;

					$hiddenSalaryInput='<input type="hidden" id="salaryDeclared-'.$arrData['id'].'-'.$row['id'].'" name="salaryDeclaredAmount'.$arrData['id'].'-'.$row['id'].'" value="'.$declaredAmount.'" />';
					$salaryInputText='<input onchange="updateSalaryTotalAmount(arrSalaryComponent ,'.$row['id'].')" type="text" id="salaryComponent-'.$arrData['id'].'-'.$row['id'].'" size="10" name="salaryComponent'.$arrData['id'].'-'.$row['id'].'" value="'.$salaryAmount.'" />';
					if(!empty($isSalaryReport)){
						$hiddenSalaryInput='';
						$salaryInputText='Rs.'.$salaryAmount;
					}

					echo '<td>'.$hiddenSalaryInput.$salaryInputText.'</td>';

				}
				$netPay=$income-$expense;

				?>
				<td>
					<?php 
					if(!empty($isSalaryReport)){
						echo $presentDayCount;
					}else{
					?>
						<select name="presentDay[]" onchange="updateSalaryComponent(arrSalaryComponent, monthDays, <?php echo $row['id']; ?>, this.value)">
						<?php
						for($i=$totalDays; $i>0; $i--){
							$sel='';
							if($presentDayCount==$i)
								$sel=" selected='selected'";

							echo '<option'.$sel.' value="'.$i.'">'.$i.'</option>';
						}
						?>
						</select>

						<br/>
						Income :Rs. <span id="staffIncome<?php echo $row['id']; ?>"><?php echo sprintf('%.2f',$income); ?></span><br/>
						Expense :Rs. <span id="staffExpense<?php echo $row['id']; ?>"><?php echo sprintf('%.2f',$expense); ?></span><br/>
						Net Pay :Rs. <span id="staffNetPay<?php echo $row['id']; ?>"><?php echo sprintf('%.2f',$netPay); ?></span>
					<?php
					}
					?>
					
				</td>
				<td><?php echo !empty($row['salaryModified'])?$row['salaryModified']:'N/A'; ?></td>
				<?php
				if(empty($isSalaryReport)){
					echo '<td><input type="checkbox"  class="flat" name="recordId[]" value="'.$row['id'].'" /></td>';
				}

				?>
				</tr>

				<?php
			}

			if(empty($isSalaryReport)){
				if($total_records>PER_PAGE_RECORD){
					echo '<tr><td colspan="'.(5+count($arrSalaryComponent)).'">'.$pagelinks.'</td>';
					echo '</tr>';
				}
			}else{
				$counter++;
				?>
				<tr class="<?php if($counter%2==0){echo "row1".$failureFee;}else {echo "row2".$failureFee;} ?>">
					<td colspan="2"> <strong>Total  </strong></td>
				<?php
				$salaryExpense=0;$liability=0;
				foreach($arrSalaryComponent as $arrData){
					$liablityText='';
					if(!empty($arrData['isDeductable'])){
						$liability +=$arrSalaryComponentSum[$arrData['id']];
						$liablityText='<br/><strong>(Liability)</strong>';
					}
					else
						$salaryExpense +=$arrSalaryComponentSum[$arrData['id']];
					echo '<td>Rs. '.sprintf('%.2f',$arrSalaryComponentSum[$arrData['id']]).$liablityText.'</td>';
				}
				echo '<td colspan="2"><strong>Salary Expense:</strong> Rs. '.sprintf('%.2f',$salaryExpense).'<br/><br/>
						<strong>Liability:</strong> Rs. '.sprintf('%.2f',$liability).'<br/><br/>
						<strong>Salary Payable:</strong> Rs. '.sprintf('%.2f',($salaryExpense-$liability)).'
					 </td>';
				
				?>
				</tr>
				<?php
			}

		}

		
		?>

	</table></div>
	</td></tr></table>
	</form>
</div>
   	<?php


   }

   ?>
   	


   </div>
   	

</div>
</div>
<?php
if(!empty($printDiv))
	$this->load->view('common/footerPrint');
else
	$this->load->view('common/footer');
?>

