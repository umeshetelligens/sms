<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
     <?php
        $this->load->view('common/form_heading_msg');
        ?>
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <tr class="headrow">
    <td>Name</td>
        <td>Class</td>
        <td>Registration No</td>
    <td>Active</td>
    
    </tr>

    <tr class="row2">
                <td><?php echo $arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
                echo '<br/>S.R. Id - '.$arrRecord['srId'];
                if(!empty($arrRecord['fatherFirstName']))
                    echo '<br/>'.$arrRecord['guardianPrefix'].' '.$arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
                 ?></td>
                <td><?php echo $arrRecord['className'].'-'.$arrRecord['classSectionName']; ?></td>
                                <td><?php echo $arrRecord['registrationNo']; ?></td>
                <td><?php echo !empty($arrRecord['isActive'])?'Yes':'No'; ?></td>
                
                                      
                </tr>
</table>
<div>&nbsp;</div>
<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm"><table class="table table-striped table-bordered jambo_table"  align="center" cellspacing="1" cellpadding="2" border="0">
        
       
       <tr>
            <td align="right">Payment Mode:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
                <select class="form-control form-control-auto" name="paymentModeId" onchange="TogglePaymentMode(this.value);">
                    <option value="">Select Payment Mode</option>
                    <?php
                    if (!empty($paymentModes)) {
                        for ($i = 0; $i < count($paymentModes); $i++)
                            echo '<option value="' . $paymentModes[$i]['id'] . '">' . $paymentModes[$i]['name'] . '</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td align="right">Fees:</td>
            <td align="left">
               <?php
               $feeReceived=0;
                if(!empty($arrRecords)){
                    //print_r($modules);
                    echo '<input type="hidden" name="academicYearId" value="'.$academicYearId.'">';
                    $totalRow=count($arrRecords);
                    $moduleId=0;$j=0;
                    $feeAmount=0;$feeFineAmount=0;
                    for($i=0; $i<($totalRow); $i++){
                        
                        
                        if($i==0){
                            echo '<div><table class="table"><tr>';
                        }else if($i>0 && $i%3==0){
                            echo '</tr><tr>';
                        }
                        echo '<td title="Fee: Rs.'.$arrRecords[$i]['perMonthCharges'].', Fine: Rs.'.$arrRecords[$i]['fine'].'">';
                        if(empty($arrRecords[$i]['feeReceived']))
                            echo $arrRecords[$i]['pickUpPointIntervalName'].'(Rs.'.($arrRecords[$i]['perMonthCharges']+$arrRecords[$i]['fine']).')';
                        else
                            echo $arrRecords[$i]['pickUpPointIntervalName'].'(Rs.'.($arrRecords[$i]['perMonthCharges']+$arrRecords[$i]['fine']).') (Received: Rs.'.$arrRecords[$i]['feeReceived'].')';
                        
                        echo '<input type="hidden" name=tPassengerPPIntervalId[] value="'.$arrRecords[$i]['tPassengerPPIntervalId'].'" />';
                        
                        echo '</td>';
                        $feeAmount +=$arrRecords[$i]['perMonthCharges'];
                        $feeFineAmount +=$arrRecords[$i]['fine'];
                        $feeReceived +=$arrRecords[$i]['feeReceived'];
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
        <?php
        if(count($arrRecords)>1 && check_module_action_access($actionLists, 'fees/seperate_fee_receipt')){
            ?>
         <tr>
                <td align="right">Separte Receipt:<br/><em>(create receipt for each fees)</em></td>
                <td align="left"><input type="checkbox" class="flat" name="seperateInvoice" value="1"></td>
        </tr>
        <?php
        }


        if(check_module_action_access($actionLists, 'fees/old_receipt')){
            ?>
         <tr>
                <td align="right">Old Receipt:<br/><em>(enter old receipt)</em></td>
                <td align="left"><input type="input" name="oldReceipt" value=""></td>
        </tr>
        <?php
        }


        if($feeReceived>0){

            ?>
            <tr>
                <td align="right">Fee Received Amount:</td>
                <td align="left">
                   Rs.<?php echo $feeReceived; ?>
                </td>
            </tr> 
            <?php
        }
        ?>
        
        <tr>
            <td align="right">Fee Amount:</td>
            <td align="left">
               Rs.<?php
                $feeAmount=$feeAmount-$feeReceived;
                echo $feeAmount; ?>
            </td>
        </tr> 
        
        <tr>
            <td align="right">Fine Amount:</td>
            <td align="left">
               Rs.<?php echo $feeFineAmount; ?>
            </td>
        </tr>
        
        <tr>
            <td align="right">Total Amount:</td>
            <td align="left">
               Rs.<?php echo sprintf('%.2f',$feeAmount+$feeFineAmount); ?>
            </td>
        </tr>
        
        <tr>
            <td align="right">Discount Amount:</td>
            <td align="left">
                <?php
               $discountAmount=0;
               if(!empty($staffDiscount)){
                   $discountType=$staffDiscount[0]['discountType'];
                   $discount=$staffDiscount[0]['discount'];
                   $discountAmount=get_discount_amount($feeAmount+$feeFineAmount,$discountType,$discount);
               }
               ?>
               <input type="text" onchange="apply_discount(this)" id="discountAmount" name="discountAmount" value="0"><span>Eligible Discount: Rs.<?php echo $discountAmount; ?></span>
               <input type="hidden" name="maxDiscount" id="maxDiscount" value="<?php echo $discountAmount; ?>" />
               <input type="hidden" name="totalAmount" id="totalAmount" value="<?php echo $feeAmount+$feeFineAmount; ?>" />
            </td>
        </tr>

        <?php

        if(count($arrRecords)>0){
            ?>
                 <tr>
                    <td align="right">Partial Payment:</td>
                    <td align="left">
                        
                        <input class="js-switch" type="checkbox" id="partialPayment" name="partialPayment" value="1" onclick="partial_payment();">
                    </td>
                </tr>
                <tr>
                    <td align="right">Final Amount:</td>
                    <td align="left">
                       Rs.<span id="finalAmount"><?php echo sprintf('%.2f',$feeAmount+$feeFineAmount); ?></span>
                       <input type="text" id="partialPaymentAmount" name="partialPaymentAmount" value="<?php echo sprintf('%.2f',$feeAmount+$feeFineAmount); ?>" class="unum" style="display:none;">
                    </td>
                </tr>
            <?php
        }else{

            ?>
            <tr>
                <td align="right">Final Amount:</td>
                <td align="left">
                   Rs.<span id="finalAmount"><?php echo sprintf('%.2f',$feeAmount+$feeFineAmount); ?></span>
                </td>
            </tr>
            <?php
        }
        ?>
       
        
       
       <tr id="tr_bank" style="display:none">
            <td  align="right">To Bank A/c.:<sup><i class="fa fa-asterisk text-danger"></i></sup></strong></td>
            <td  align="left">
                <select class="form-control form-control-auto" name="bankAccountId">
                        <option value="">Select Bank A/c</option>
                        <?php
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                
                                echo '<option'.$sel.' value="' . $arrBankAccountName[$i]['id'] . '">' . $arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </td>
        </tr>
        
        <tr id="tr_account_holder_bank_name" style="display:none">
            <td align="right">Account Holder Bank Name:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" name="bankName" value="">
            </td>
        </tr>
        <tr id="tr_account_holder_name" style="display:none">
            <td align="right"> Account Holder Name:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" name="accountHolderName" value="">
            </td>
        </tr>
        <tr id="tr_bank_cheque" style="display:none">
            <td align="right"> Cheque / Demand Draft No.:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" name="chequeDDNo" value="">
            </td>
        </tr>
        
        <tr id="tr_bank_cheque_date" style="display:none">
            <td align="right"> Cheque / Demand Draft Date:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" value="" name="chequeDDDate" id="chequeDDDate" value="">
               &nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chequeDDDate', 'chequeDDDateImg')" id="chequeDDDateImg" title="click to change date" />
            </td>
        </tr>
        <tr id="tr_bank_cheque_payable" style="display:none">
            <td align="right">Draft Payable AT<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" name="draftPayableAt" value="<?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>">
            </td>
        </tr>
         <tr>
            <td align="right"> Location.:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" name="location" value="">
            </td>
        </tr>
        
         <tr>
            <td align="right"> Payment Received Date:<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
               <input type="text" value="<?php echo date("Y-m-d"); ?>" name="paymentReceivedDate" id="paymentReceivedDate" value="">
               &nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('paymentReceivedDate', 'paymentReceivedDateImg')" id="paymentReceivedDateImg" title="click to change date" />
            </td>
        </tr>
        
        <tr>
            <td align="right"> Cheque / Demand Draft / Cash Status:</td>
            <td align="left">
               <select class="form-control form-control-auto" name="chequeDDCashStatus">
                    <option value="">Select Status</option>
                    <?php
                    if (!empty($chequeDDCashStatus)) {
                        for ($i = 0; $i < count($chequeDDCashStatus); $i++)
                            echo '<option value="' . $chequeDDCashStatus[$i]['id'] . '">' . $chequeDDCashStatus[$i]['name'] . '</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
       
       <tr>
            <td align="right"> Comments:</td>
            <td align="left">
               <textarea name="comments"></textarea>
            </td>
        </tr>
        
      
        <tr>
             <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'transport/student_fee_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/transport/student_fee_listing/<?php echo $studentId; ?>" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <input type="submit" name="addFee" class="btn btn-success" value="Save" />
            </td>
        </tr>
       
    </table></div>
</form>
<script type="text/javascript">
    function apply_discount(obj) {
        var maxDiscount = parseFloat($('#maxDiscount').val());
        var discountAmount = parseFloat($('#discountAmount').val());
        //discountAmount>maxDiscount
        if (!isNaN(discountAmount) && 1==2) {
            alert('Max. discount is not allowed');
            $('#discountAmount').val(0);
        }else if (isNaN(discountAmount)) {
            $('#discountAmount').val(0);
        } 
        discountAmount = parseFloat($('#discountAmount').val());
        var totalAmount = parseFloat($('#totalAmount').val());
        $("#finalAmount").html(totalAmount-discountAmount);
    }

    function partial_payment(){
       if(document.getElementById('partialPayment').checked){
            $("#finalAmount").css('display','none');
            $("#partialPaymentAmount").css('display','block');
       }else{
            $("#finalAmount").css('display','block');
            $("#partialPaymentAmount").css('display','none');
       }
    }

    function TogglePaymentMode(Which){
        if(Which == 2 || Which == 3){
            document.getElementById("tr_bank").style.display  = "";
            document.getElementById("tr_bank_cheque").style.display  = "";
            document.getElementById("tr_bank_cheque_date").style.display  = "";
            document.getElementById("tr_account_holder_name").style.display  = "";
            document.getElementById("tr_account_holder_bank_name").style.display  = "";
            if(Which==3){
                document.getElementById("tr_bank_cheque_payable").style.display  = "";
            }else{
                document.getElementById("tr_bank_cheque_payable").style.display  = "none";
            }
        }else{
            document.getElementById("tr_bank").style.display  = "none";
            document.getElementById("tr_bank_cheque").style.display  = "none";
            document.getElementById("tr_bank_cheque_date").style.display  = "none";
            document.getElementById("tr_bank_cheque_payable").style.display  = "none";
            document.getElementById("tr_account_holder_name").style.display  = "none";
            document.getElementById("tr_account_holder_bank_name").style.display  = "none";
        }
    }
</script>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

