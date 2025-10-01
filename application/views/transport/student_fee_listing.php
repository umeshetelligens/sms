<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	

<?php
    $this->load->view('common/form_heading_msg');

    ?>
	<div>
		<form method="get" accept-charset="utf-8" action="<?php if($userType==3 || $userType==2){echo $module_action;}else{ echo $module_action.'/'.$studentId;} ?>"  class="search form-horizontal"  id="searchForm" />
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		
		
		
		<div class="panel panel-default">
		<div class="panel-body well">
        	
			
            <div class="form-group overhidden">
				<label class="col-md-2 padding-0 " for="email">Registration Number:</label>
				<div class="col-md-8" style="color:#797979;">
                    
				 <?php echo '('.$arrRecord['registrationNo'].')'; ?>
                </div>
			</div>
			<div class="form-group overhidden">
				<label class="col-md-2 padding-0 " for="email">Student Name:</label>
				<div class="col-md-8" style="color:#797979;">
                    <?php echo ''.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
				if(!empty($arrRecord['fatherFirstName']))
					echo ''.$arrRecord['guardianPrefix'].' '.$arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
				 ?>
                </div>
			</div><div class="form-group overhidden">
				<label class="col-md-2 padding-0 " for="email">Class:</label>
				<div class="col-md-8" style="color:#797979;">
				 <?php echo ''.$arrRecord['className'].'-'.$arrRecord['classSectionName']; ?>
                </div>
			</div>
            <div class="form-group overhidden">
				<label class="col-md-2 padding-0 mt-9" for="email">Academic Year:</label>
				<div class="col-md-8">
                  <select  class="form-control" name="academicYearId">
                        
						<?php
						if (!empty($acedemicYears)) {
							for ($i = 0; $i < count($acedemicYears); $i++){
								$sel='';
								if($academicYearId==$acedemicYears[$i]['id'])
									$sel=' selected="selected"';

								echo '<option'.$sel.' value="' . $acedemicYears[$i]['id'] . '">' . $acedemicYears[$i]['name'] . '</option>';
							}
								
						}
						?>
					</select>

                </div>
			</div>
            <div class="form-group overhidden">
				<label class="col-md-12 padding-0 mt-9" for="email">
				 <?php
                    if(check_module_action_access($actionLists, 'student/listing')){
                    ?>
                    <a class="backButton btn btn-grey" href="<?php echo SITE_ROOT_URL;?>/student/listing"> Back</a>
                    <?php
                }
                    ?>
                <input type="submit" name="submit" class="btn btn-primary" value="Submit">
				
				</label>
				
			</div>
				<br>
        </div>
		</div>
</form>
	</div>
<div>&nbsp;</div>
   <form name="submit" method="post" action="<?php echo SITE_ROOT_URL?>/transport/add_fee/<?php echo $studentId; ?>">
 
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Academic Year</td>
        <td>Pick-up Point</td>
        <td>Fee Head</td>
        <td>Fees</td>
        <td>Receipt No.</td>
        <td>Paid</td>
	
		<?php
        $canSubmitFees=false;
         $viewInvoice=false;
        if(check_module_action_access($actionLists, 'transport/view_receipt')){
            $viewInvoice=true;
        }
         echo '<td>';
			if(check_module_action_access($actionLists, 'student/add_fee') && is_array($data_records) && count($data_records)>0)
			{
                $canSubmitFees=true;
                
				echo '<input type="submit" name="submit" class="btn btn-success" value="Submit">';
                echo '<br/><label id="selectAllLabel">
                <input type="checkbox" id="check-all" name="check-all" class="selectAll" value="1" /> All</label>';
                echo '<input type="hidden" name="academicYearId" value="'.$academicYearId.'">';
               
			}
             echo '</td>';

            
		?>
	</tr></thead>
	
	<?php
    if($loggedUserId==1){

        //echo '<pre>';print_r($data_records);echo '</pre>';
    }

	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
            $arrFeeData=array();
            $arrFeeIds  =array();
            //add fee payment becoz some fee partial paid
			foreach($data_records as $row)
			{
                $arrData=array();
                $arrData['tPassengerPPIntervalId']=$row['tPassengerPPIntervalId'];
                $arrData['acedemicYearName']=$row['acedemicYearName'];
                $arrData['pickUpPointName']=$row['name'];
                $arrData['feeHead']=$row['pickUpPointIntervalName'];
                $arrData['pickUpPointName'] .='<br/>Route :'.$row['routeName'];
                $arrData['pickUpPointName'] .='<br/>Vehicle :'.$row['vehicleName'];
                $arrData['fees']=(!empty($row['feeAmount']) && !empty($row['paymentStatus']) && in_array($row['paymentStatus'],array(1,2)))?$row['feeAmount']:$row['perMonthCharges'];//$row['perMonthCharges'];
                $arrData['fine']=$row['fine'];
                $arrData['studentFeeMapId']=$row['studentFeeMapId'];
                if(!empty($row['paymentStatus']) && in_array($row['paymentStatus'],array(1,2))){
                    $arrData['feeAmount']=$row['feeAmount'];
                    $arrData['feeFineAmount']=$row['feeFineAmount'];
                    $arrData['discountAmount']=$row['discountAmount'];
                    $arrData['paidAmount']=$row['paidAmount'];
                    $receiptNoHtml=!empty($row['oldReceipt'])?$row['oldReceipt']:$row['invoiceNo'];
                    if($viewInvoice)
                        $receiptNoHtml=' <a href="'.SITE_ROOT_URL.'/transport/view_receipt/'.$row['studentFeeId'].'">'.$receiptNoHtml.'</a> ';
                    
                    $arrData['receipt'][]=$receiptNoHtml;
                }else{
                    $arrData['feeAmount']=0;
                    $arrData['feeFineAmount']=0;
                    $arrData['discountAmount']=0;
                    $arrData['paidAmount']=0;
                }
                if(in_array($row['tPassengerPPIntervalId'], $arrFeeIds)){
                    $feeIndex=array_search($row['tPassengerPPIntervalId'], $arrFeeIds);
                    if(empty($arrData['feeAmount']))
                        $arrData['feeAmount'] =$arrFeeData[$feeIndex]['feeAmount'];//if paymet is failuer then fee amount 

                    $arrData['feeFineAmount'] +=$arrFeeData[$feeIndex]['feeFineAmount'];
                    $arrData['discountAmount'] +=$arrFeeData[$feeIndex]['discountAmount'];
                    $arrData['paidAmount'] +=$arrFeeData[$feeIndex]['paidAmount'];
                    if(isset($arrFeeData[$feeIndex]['receipt']) && isset($arrData['receipt']))
                        $arrData['receipt']=array_merge($arrData['receipt'],$arrFeeData[$feeIndex]['receipt']);
                    else if(isset($arrFeeData[$feeIndex]['receipt']))
                        $arrData['receipt']=$arrFeeData[$feeIndex]['receipt'];
                }else{
                    $arrFeeIds[]=$row['tPassengerPPIntervalId'];
                    $feeIndex=array_search($row['tPassengerPPIntervalId'], $arrFeeIds);
                }
                $arrFeeData[$feeIndex]=$arrData;
            }
            $counter=0;
            if($loggedUserId==1){
                //echo '<pre>';print_r($arrFeeData);echo '</pre>';
            }
            foreach($arrFeeData as $row){
				$counter++;
				if($counter%2==0){$rowClass="row1";}else {$rowClass="row2";}

                $canAcceptFee=1;
                if(!empty($row['feeAmount']) && $row['paidAmount']>=($row['feeAmount']+$row['feeFineAmount']-$row['discountAmount'])){
                    $rowClass='paidFee'.$rowClass;$canAcceptFee=0;
                }else if(!empty($row['feeAmount']) && $row['paidAmount']<($row['feeAmount']+$row['feeFineAmount']-$row['discountAmount'])){
                    $rowClass='failureFee'.$rowClass;
                }
                    
				?>
				<tr class="<?php echo $rowClass; ?>">
				<td><?php echo $counter; ?></td>
                                <td><?php echo $row['acedemicYearName']; ?></td>
                                <td><?php echo $row['pickUpPointName']; ?></td>
                                <td><?php echo $row['feeHead']; ?></td>
                                <td><?php echo $row['fees']; ?></td>
                                <td><?php echo !empty($row['receipt'])?implode("<br/>",$row['receipt']):''; ?></td>

				                <td><?php echo !empty($row['studentFeeMapId'])?'Yes':'No'; ?></td>
                                <td>
                                    <?php
                                    if($canSubmitFees && $canAcceptFee==1){
                                        ?>
                                            <input class="flat" type="checkbox" name="recordId[]" value="<?php echo $row['tPassengerPPIntervalId']; ?>" />
                                        <?php
                                    }
                                    if(!empty($row['feeAmount'])){
                                    		echo '<br/>Fee:'.$row['feeAmount'];echo '<br/>';
                                            echo 'Fine:'.$row['feeFineAmount'];echo '<br/>';
                                            echo 'Dis.:'.$row['discountAmount'];echo '<br/>';
                                            echo 'Paid:'.$row['paidAmount'];                                          
                                
                                        
                                    }else if(!$canSubmitFees){
                                        echo 'N/A';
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
			<td colspan="12">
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
       
   </form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>
<script type="text/javascript">
$(document).on('click','.selectAll',function(e){
    var table= $(e.target).closest('table');
    $('td input:checkbox',table).prop('checked',this.checked)
});</script>

