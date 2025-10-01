<?php
$this->load->view('common/headerPrint');
?>
<script type="text/javascript">
var arrFilters=<?php echo json_encode($arrFilterSelected); ?>;
var arrFeeHeads=<?php echo json_encode($arrFeeHeads); ?>;
var arrPickUpPoint=<?php echo json_encode($arrPickUpPoint); ?>;
var arrVehicle=<?php echo json_encode($arrVehicle); ?>;
var arrRoute=<?php echo json_encode($arrRoute); ?>;
var arrPickUpPointInterval=<?php echo json_encode($arrPickUpPointInterval); ?>;
var arrAccountDateData=<?php echo json_encode($arrAccountDateData); ?>;
var arrClasses=<?php echo json_encode($arrClasses); ?>;
var arrClasseSections=<?php echo json_encode($arrClasseSections); ?>;
</script>


 <?php
if(!empty($arrAccountDateData)){
    $i=-1;$counter=1;
    $cancelColumnSpan=3;
    ?>
    <div id="content" class="card-box" ng-controller="AccountDayBookController" > 
    <div class="tableList">
        <?php
                $invoiceHtml ='<div><span><img src="'.SITE_IMAGE.INVOICE_LOGO_IMAGE.'" alt="Genius" height="80" widt="130" /></span>';
                echo $invoiceHtml .='<span style="float:right; text-align:center;"><b style="font-size:18px;">'.REPORT_CARD_HEADER_SCHOOL_NAME.'</b><br/><p style="width:80%; text-align:center; padding-left:20px;">'.INVOICE_SCHOOL_ADDRESS.'</p><h4>Account Day Book</h4></span> </div>';
        
                ?>
    <table class="table table-striped table-bordered jambo_table" align="center" class="printDayBook" width="910px" cellspacing="1" cellpadding="2" border="0">
      


        <tr class="row2">
            <td width="100px"><b>Date</b></td>
            <td><b>Receipt/Voucher No.</td>
            <?php
            if(empty($arrFilterSelected['accountNameId'])){
                //echo '<td><b>Account</b></td>';
                //$cancelColumnSpan++;
            }
            ?>
            <td width="600px"><b>Particulers</b></td>
            <td width="120px"><b>Debit</b></td>
            <td width="120px"><b>Credit</b></td>
            
        </tr>
    <?php
    $i=-1;$counter=1;

    foreach($arrAccountDateData as $row){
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
       <tr ng-repeat="feeheadDetails in dateFeesDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td><?php echo mdate($date_string,strtotime($row['voucherDate'])); ?></td>
                                <td>{{feeheadDetails.receiptVoucherNo}}</td>
                                <?php
                                if(empty($arrFilterSelected['accountNameId'])){
                                    //echo ' <td>'.$row['ledgerName'].'</td>';
                                }
                                ?>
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
                                <td colspan="<?php echo $cancelColumnSpan; ?>"><b>Cancel Receipts</b></td>
                                <td width="100px"><b>Rs. {{totalCancelCredit[<?php echo $i; ?>]}}</b></td>
                                <td width="100px"><b>Rs. {{totalCancelDebit[<?php echo $i; ?>]}}</b></td>  
                             </tr>
                              <tr ng-repeat="feeheadDetails in cancelDateFeesDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td><?php echo mdate($date_string,strtotime($row['voucherDate'])); ?></td>
                                <td>{{feeheadDetails.receiptVoucherNo}}</td>
                                <?php
                                if(empty($arrFilterSelected['accountNameId'])){
                                    //echo ' <td>'.$row['ledgerName'].'</td>';
                                }
                                ?>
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
                                <td colspan="<?php echo ($cancelColumnSpan+2); ?>"><b>Expenses</b></td>
                                 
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
                 <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>Rs. <?php echo $row['creditAmount']; ?></strong></td>
                    <td><strong>Rs. <?php echo $row['debitAmount']; ?></strong></td>
                 </tr>
                 <tr>
                    <td colspan="3"><strong>Balance</strong></td>
                    <td colspan="2"><strong>Rs. <?php echo sprintf('%.2f',($row['creditAmount']-$row['debitAmount'])); ?></strong></td>
                   
                 </tr>      

        <?php
    }


    ?>
</table></div>
<div  ng-init="callAllGetAccountDayBookByDate();"></div>
 </div>
<?php
}
?>

     <?php
$this->load->view('common/footerPrint');
?>

