<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box"  ng-controller="AccountDayBookController">
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   <script type="text/javascript">
var arrFilters=<?php echo json_encode($arrFilterSelected); ?>;
var arrFeeHeads=<?php echo json_encode($arrFeeHeads); ?>;
var arrPickUpPoint=<?php echo json_encode($arrPickUpPoint); ?>;
var arrVehicle=<?php echo json_encode($arrVehicle); ?>;
var arrRoute=<?php echo json_encode($arrRoute); ?>;
var arrClasses=<?php echo json_encode($arrClasses); ?>;
var arrClasseSections=<?php echo json_encode($arrClasseSections); ?>;
var arrPickUpPointInterval=<?php echo json_encode($arrPickUpPointInterval); ?>;
</script>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Date</td>
	<td>Debit</td>
	<td>Credit</td>
	</tr>
	</thead>
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			$i=-1;
			foreach($data_records as $row)
			{
				$counter++;$i++;
				
				if($counter%2==0){
                    $rowClass="row1";$rawHeadClass='row2';
                    $rowEvenClass="row2";$rowOddClass="row1";
                }else {
                    $rowClass="row2";
                    $rawHeadClass='row1';
                    $rowEvenClass="row1";$rowOddClass="row2";
                }
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td width="700px">
					<?php 
                    
                    echo '<strong class="dayBookDate" ng-click="getAccountDayBookByDate(\''.strtotime($row['voucherDate']).'\','.$i.')">'.mdate($date_string,strtotime($row['voucherDate'])).'</strong>'; ?>
                    <?php
                   // echo ' <img style="display:none" id="feeHeadLoderImg'.strtotime($row['voucherDate']).'" src="/public/images/ajax-loader.gif" />';

                    $printLink='/account/day_book?filters[printDayBook]=1&filters[startDate]='.$row['voucherDate'].'&filters[endDate]='.$row['voucherDate'];
                    
                    if(!empty($arrFilterSelected['accountNameId'])){
                        foreach($arrFilterSelected['accountNameId'] as $aId){
                            $printLink .='&filters[accountNameId][]='.$aId;
                        }
                        
                    }

                    if(!empty($arrFilterSelected['accountGroupId'])){
                        foreach($arrFilterSelected['accountGroupId'] as $aId){
                            $printLink .='&filters[accountGroupId][]='.$aId;
                        }
                        
                    }
                    //echo '<div class="print"><a target="_blank" href="'.$printLink.'"><img style="height:10px; width: 20px;"  class="printImg" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" /></a></div>';
                    ?>
                    <div id="feeHead<?php echo strtotime($row['voucherDate']); ?>" style="display:none">
                        <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                            <thead><tr class="<?php echo $rawHeadClass; ?>">
                                <td><b>S.N.</b></td>
                                <td><b>Receipt/Voucher No.</td>
                                <td width="600px"><b>Particulers</b></td>
                                <td width="100px"><b>Debit</b></td>
                                <td width="100px"><b>Credit</b></td>
                            </tr></thead>
                            <tr ng-repeat="feeheadDetails in dateFeesDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td>{{$index+1}}</td>
                                <td>{{feeheadDetails.receiptVoucherNo}}</td>
                                <td> 
                                	<strong>Account : </strong>{{feeheadDetails.accountName}}
                                	<div ng-if="feeheadDetails.hasFromTo == 1">
                                		<strong>From/To : </strong>{{feeheadDetails.fromToDetail}}
                                	</div>

                                	<div ng-if="feeheadDetails.hasFeeHead == 1">
                                		<strong>Fee Head : </strong>{{feeheadDetails.feeHeadDetail}}
                            		</div>
                                	<p ng-if="feeheadDetails.hasNarration==1">Narration: {{feeheadDetails.narration}}</p>
                                	

                                </td>
                                <td>Rs. {{feeheadDetails.creditAmount}}</td>
                                <td>Rs. {{feeheadDetails.debitAmount}}</td>
                            </tr>
                             <tr  ng-if="cancelDateFeesDetails[<?php echo $i; ?>].length>0" class="<?php echo $rawHeadClass; ?>">
                                <td colspan="3"><b>Cancel Receipts</b></td>
                                <td width="100px"><b>Rs. {{totalCancelCredit[<?php echo $i; ?>]}}</b></td>
                                <td width="100px"><b>Rs. {{totalCancelDebit[<?php echo $i; ?>]}}</b></td>  
                             </tr>
                              <tr ng-repeat="feeheadDetails in cancelDateFeesDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td>{{$index+1}}</td>
                                 <td>{{feeheadDetails.receiptVoucherNo}}</td>
                                <td> 
                                	<strong>Account : </strong>{{feeheadDetails.accountName}}
                                	<div ng-if="feeheadDetails.hasFromTo == 1">
                                		<strong>From/To : </strong>{{feeheadDetails.fromToDetail}}
                                	</div>

                                	<div ng-if="feeheadDetails.hasFeeHead == 1">
                                		<strong>Fee Head : </strong>{{feeheadDetails.feeHeadDetail}}
                            		</div>
                                	<p ng-if="feeheadDetails.hasNarration==1">Narration: {{feeheadDetails.narration}}</p>
                                	

                                </td>
                                <td>Rs. {{feeheadDetails.creditAmount}}</td>
                                <td>Rs. {{feeheadDetails.debitAmount}}</td>
                            </tr>


                            <tr  ng-if="expensesDateDetails[<?php echo $i; ?>].length>0" class="<?php echo $rawHeadClass; ?>">
                                <td colspan="5"><b>Expenses</b></td>
                                 
                             </tr>
                              <tr ng-repeat="feeheadDetails in expensesDateDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td>{{$index+1}}</td>
                                 <td>{{feeheadDetails.receiptVoucherNo}}</td>
                                <td> 
                                    <strong>Account : </strong>{{feeheadDetails.accountName}}
                                    <div ng-if="feeheadDetails.hasFromTo == 1">
                                        <strong>From/To : </strong>{{feeheadDetails.fromToDetail}}
                                    </div>

                                    <div ng-if="feeheadDetails.hasFeeHead == 1">
                                        <strong>Fee Head : </strong>{{feeheadDetails.feeHeadDetail}}
                                    </div>
                                    <p ng-if="feeheadDetails.hasNarration==1">Narration: {{feeheadDetails.narration}}</p>
                                    

                                </td>
                                <td>Rs. {{feeheadDetails.creditAmount}}</td>
                                <td>Rs. {{feeheadDetails.debitAmount}}</td>
                            </tr>

                        </table>
                    </div>

				</td>
				<td>Rs. <?php echo $row['creditAmount']; ?></td>
				<td>Rs. <?php echo $row['debitAmount']; ?></td>
				
						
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
	}
	?>
       
    </table></div>

</div>
<?php
$this->load->view('common/footer');
?>

