<?php
$this->load->view('common/header_no_menu');
?>
<div id="content" class="box box-primary">
<div class="panel-body">    

<form class="form-horizontal" name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
       
       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Payment Mode:</label><div class="col-md-8 padding-0">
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
            </div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Student Fee Payment ID:</label><div class="col-md-8 padding-0">
                <?php echo $arrRecord['studentFeePaymentId']; ?>
            </div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Paid Amount:</label><div class="col-md-8 padding-0">
                Rs.<?php echo $arrRecord['paidAmount']; ?>
            </div></div>
        <?php
        if($oldReceiptAccess){
            ?>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Old Receipt:</label><div class="col-md-8 padding-0">
               <input type="text" class="form-control" name="oldReceipt" value="<?php echo $arrRecord['oldReceipt']; ?>">
            </div></div>
            <?php
        }

        ?>
         <div class="form-group" id="tr_bank" style="display:<?php echo $rowChequeStyles; ?>">
            <td  align="right">To Bank A/c.:</strong></td>
            <td  align="left">
                <select class="form-control " name="bankAccountId">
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
            </div></div>

         <div class="form-group" id="tr_account_holder_bank_name" style="display:<?php echo $rowChequeStyles; ?>">
            <label class="col-md-2 padding-0 mt-9">Account Holder  Bank Name:</label><div class="col-md-8 padding-0">
               <input type="text" class="form-control" name="bankName" value="<?php echo $arrRecord['bankName']; ?>">
            </div></div>
        <div class="form-group" id="tr_account_holder_name" style="display:<?php echo $rowChequeStyles; ?>">
            <label class="col-md-2 padding-0 mt-9"> Account Holder Name:</label><div class="col-md-8 padding-0">
               <input type="text" class="form-control" name="accountHolderName" value="<?php echo $arrRecord['accountHolderName']; ?>">
            </div></div>
        <div class="form-group" id="tr_bank_cheque" style="display:<?php echo $rowChequeStyles; ?>">
            <label class="col-md-2 padding-0 mt-9"> Cheque / Demand Draft No.:</label><div class="col-md-8 padding-0">
               <input type="text" class="form-control" name="chequeDDNo" value="<?php echo $arrRecord['chequeDDNo']; ?>">
            </div></div>
        
       <div class="form-group" id="tr_bank_cheque_date" style="display:<?php echo $rowChequeStyles; ?>">
            <label class="col-md-2 padding-0 mt-9"> Cheque / Demand Draft Date:</label><div class="col-md-8 padding-0">
               <div class="input-group"><input type="text" class="form-control" name="chequeDDDate" id="chequeDDDate" value="<?php echo $arrRecord['chequeDDDate']; ?>">
               <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chequeDDDate', 'chequeDDDateImg')" id="chequeDDDateImg" title="click to change date" /></span></div>
            </div></div>
         <div class="form-group" id="tr_bank_cheque_payable" style="display:<?php echo $rowDDStyles; ?>">
            <label class="col-md-2 padding-0 mt-9">Draft Payable At:</label><div class="col-md-8 padding-0">
                <input type="text" class="form-control" name="draftPayableAt" value="<?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>">
            </div></div>
         <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Location :</label><div class="col-md-8 padding-0">
               <input type="text" class="form-control" name="location" value="<?php echo $arrRecord['location']; ?>">
            </div></div>
          <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Payment Received Date:</label><div class="col-md-8 padding-0">
               <div class="input-group"><input type="text" class="form-control" value="<?php echo date('Y-m-d' ,strtotime($arrRecord['paymentReceivedDate'])); ?>" name="paymentReceivedDate" id="paymentReceivedDate" value="">
               <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('paymentReceivedDate', 'paymentReceivedDateImg')" id="paymentReceivedDateImg" title="click to change date" /></span></div>
            </div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Payment Status:</label><div class="col-md-8 padding-0">
               <select class="form-control " name="paymentStatus">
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
            </div></div>
        
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Cheque / Demand Draft / Cash Status:</label><div class="col-md-8 padding-0">
               <select class="form-control " name="chequeDDCashStatus">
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
            </div></div>
       
       <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Comments:</label><div class="col-md-8 padding-0">
               <textarea name="comments"><?php echo $arrRecord['comments']; ?></textarea>
            </div></div>
       
      
        <div class="form-group">
             <label class="col-md-12 padding-0 mt-9" style="margin-bottom:50px;">
                
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </div>
       
    </div></div>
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
<?php
$this->load->view('common/footer');
?>
