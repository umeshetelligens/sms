<?php
$this->load->view('common/header_no_menu');
?>
<br>
<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-form"  align="center" cellspacing="1" cellpadding="2" border="0">
        
        <tr>
            <td width="190"><label>Payment Mode:</label></td>
            <td align="left">
                <select class="form-control " name="paymentModeId" onchange="TogglePaymentMode(this.value)">
                    <?php
                    $rowChequeStyles='none';$rowDDStyles='none';
                    if($arrRecord['paymentModeId']==2){
                        $rowChequeStyles='';
                    }else if($arrRecord['paymentModeId']==3){
                        $rowChequeStyles='';
                        $rowDDStyles='';
                    }
                    if (!empty($paymentModes)) {
                        for ($i = 0; $i < count($paymentModes); $i++){
                            $sel='';
                            if($arrRecord['paymentModeId']==$paymentModes[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="' . $paymentModes[$i]['id'] . '">' . $paymentModes[$i]['name'] . '</option>';
                        }
                        
                            
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label>Student Fee Payment ID:</label></td>
            <td align="left">
                <input type="text" value="<?php echo $arrRecord['studentFeePaymentId']; ?>" class="form-control" disabled>
            </td>
        </tr>
        <tr>
            <td><label>Paid Amount:</label></td>
            <td align="left">
                <input type="text" value="Rs.<?php echo $arrRecord['paidAmount']; ?>" class="form-control" disabled>
            </td>
        </tr>
        <?php
        if($oldReceiptAccess){
            ?>
            <tr>
            <td><label><label>Old Receipt:</label></td>
            <td align="left">
               <input type="text" class="form-control" name="oldReceipt" value="<?php echo $arrRecord['oldReceipt']; ?>">
            </td>
        </tr>
            <?php
        }

        ?>
        <tr id="tr_bank" style="display:<?php echo $rowChequeStyles; ?>">
            <td><label>To Bank A/c.:</label></strong></td>
            <td  align="left">
                <select class="form-control" name="bankAccountId">
                        <option value="">Select Bank A/c</option>
                        <?php
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                $sel='';
                                if($arrRecord['bankAccountId']==$arrBankAccountName[$i]['id']){
                                    $sel=' selected="selected"';
                                }
                                echo '<option'.$sel.' value="' . $arrBankAccountName[$i]['id'] . '">' . $arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </td>
        </tr>

         <tr id="tr_account_holder_bank_name" style="display:<?php echo $rowChequeStyles; ?>">
            <td><label>Account Holder  Bank Name:</label></td>
            <td align="left">
               <input type="text" name="bankName" class="form-control" value="<?php echo $arrRecord['bankName']; ?>">
            </td>
        </tr>
        <tr id="tr_account_holder_name" style="display:<?php echo $rowChequeStyles; ?>">
            <td><label>Account Holder Name:</label></td>
            <td align="left">
               <input type="text" class="form-control" name="accountHolderName" value="<?php echo $arrRecord['accountHolderName']; ?>">
            </td>
        </tr>
        <tr id="tr_bank_cheque" style="display:<?php echo $rowChequeStyles; ?>">
            <td><label>Cheque / Demand Draft No.:</label></td>
            <td align="left">
               <input type="text" class="form-control" name="chequeDDNo" value="<?php echo $arrRecord['chequeDDNo']; ?>">
            </td>
        </tr>
        
       <tr id="tr_bank_cheque_date" style="display:<?php echo $rowChequeStyles; ?>">
            <td><label>Cheque / Demand Draft Date:</label></td>
            <td align="left">
               <input type="text" class="form-control" name="chequeDDDate" id="chequeDDDate" value="<?php echo $arrRecord['chequeDDDate']; ?>">
               &nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chequeDDDate', 'chequeDDDateImg')" id="chequeDDDateImg" title="click to change date" />
            </td>
        </tr>

        <tr id="tr_bank_cheque_payable" style="display:<?php echo $rowDDStyles; ?>">
            <td><label>Draft Payable AT:</label></td>
            <td align="left">
                <input type="text" class="form-control"name="draftPayableAt" value="<?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>">
            </td>
        </tr>
        
         <tr>
            <td><label>Location:</label></td>
            <td align="left">
               <input type="text" class="form-control" name="location" value="<?php echo $arrRecord['location']; ?>">
            </td>
        </tr>

         <tr>
            <td><label>Payment Received Date:</label></td>
            <td align="left">
				<div class="input-group">
               <input type="text" class="form-control" value="<?php echo date('Y-m-d' ,strtotime($arrRecord['paymentReceivedDate'])); ?>" name="paymentReceivedDate" id="paymentReceivedDate" value="">
               <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('paymentReceivedDate', 'paymentReceivedDateImg')" id="paymentReceivedDateImg" title="click to change date" /></span></div>
            </td>
        </tr>
        
        <tr>
            <td><label>Payment Status:</label></td>
            <td align="left">
               <select class="form-control" name="paymentStatus">
                    <?php
                    if (!empty($paymentStatus)) {
                        for ($i = 0; $i < count($paymentStatus); $i++){
                            $sel='';
                            if($arrRecord['paymentStatus']==$paymentStatus[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="' . $paymentStatus[$i]['id'] . '">' . $paymentStatus[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
            </td>
        </tr>
        
        
        <tr>
            <td><label>Cheque / Demand Draft / Cash Status:</label></td>
            <td align="left">
               <select class="form-control" name="chequeDDCashStatus">
                    <?php
                    if (!empty($chequeDDCashStatus)) {
                        for ($i = 0; $i < count($chequeDDCashStatus); $i++){
                            $sel='';
                            if($arrRecord['chequeDDCashStatus']==$chequeDDCashStatus[$i]['id'])
                                $sel=' selected="selected"';
                            
                            echo '<option'.$sel.' value="' . $chequeDDCashStatus[$i]['id'] . '">' . $chequeDDCashStatus[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
            </td>
        </tr>
       
       <tr>
            <td><label>Comments:</label></td>
            <td align="left">
               <textarea name="comments" class="form-control"><?php echo $arrRecord['comments']; ?></textarea>
            </td>
        </tr>
       
      
        <tr>
             
            <td align="left" colspan="2">
			<hr>
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </td>
        </tr>
       
    </table></div>
</form>
<script type="text/javascript">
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