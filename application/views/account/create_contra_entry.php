<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form  id="add_contra"  class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
      
      
       <?php
        $displayChequeDetails='none';$displayDDDetails='none';
        ?>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Voucher Date:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="voucherDate" name="voucherDate" value="<?php echo !(empty($arrRecord['voucherDate']))?date('Y-m-d', strtotime($arrRecord['voucherDate'])):date('Y-m-d'); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('voucherDate', 'voucherDateImg')" id="voucherDateImg" title="click to change date" /></span></div></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><strong>Debit:<sup><i class="fa fa-asterisk text-danger"></i></sup></strong></label><div class="col-md-8">
                <?php
                $bankModeSelected='';
                if(!empty($arrRecord['debitPaymentModeId']) && $arrRecord['debitPaymentModeId']=='2'){
                    $bankModeSelected=' selected="selected"';
                    $displayChequeDetails='';
                }
                ?>
                <select class="form-control"  name="debitPaymentModeId" onchange="ToggleDebitPaymentMode(this.value);">
                        <option value="1">Cash</option>
                        <option value="2"<?php echo $bankModeSelected; ?>>Bank</option>
                </select>
            </div></div>

        <div class="form-group" id="tr_bank_debit" style="display:<?php echo $displayChequeDetails; ?>">
            <label class="col-md-2 padding-0 mt-9">Bank A/c.:<sup><i class="fa fa-asterisk text-danger"></i></sup></strong></label><div class="col-md-8">
                <select class="form-control"  name="debitBankAccountId">
                        <option value="">Select Bank A/c</option>
                        <?php
                        
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['debitBankAccountId'])  && $arrRecord['debitBankAccountId']==$arrBankAccountName[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrBankAccountName[$i]['id'] . '">' . $arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </div></div>

        
      
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><strong>Credit:<sup><i class="fa fa-asterisk text-danger"></i></sup></strong></label><div class="col-md-8">
                    <?php
                    $displayChequeDetails='none';$bankModeSelected='';
                    if(!empty($arrRecord['creditPaymentModeId']) && $arrRecord['creditPaymentModeId']=='2'){
                        $bankModeSelected=' selected="selected"';
                        $displayChequeDetails='';$displayDDDetails='';
                    }
                    ?>
                    <select class="form-control"  name="creditPaymentModeId" onchange="TogglePaymentMode(this.value);">
                        <option value="1">Cash</option>
                        <option value="2"<?php echo $bankModeSelected; ?>>Bank</option>
                </select>

                </div></div> 

        <div class="form-group" id="tr_bank" style="display:<?php echo $displayChequeDetails; ?>">
            <label class="col-md-2 padding-0 mt-9">Bank A/c.:<sup><i class="fa fa-asterisk text-danger"></i></sup></strong></label><div class="col-md-8">
                <select class="form-control" name="creditBankAccountId">
                        <option value="">Select Bank A/c</option>
                        <?php
                        
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['creditBankAccountId'])  && $arrRecord['creditBankAccountId']==$arrBankAccountName[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrBankAccountName[$i]['id'] . '">' . $arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </div></div>
        <div class="form-group" id="tr_bank_cheque" style="display:<?php echo $displayChequeDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Cheque/Draft No.:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <input type="text" class="form-control" name="chequeNo" value="<?php echo !empty($arrRecord['chequeNo'])?$arrRecord['chequeNo']:''; ?>">
                </div></div>
         <div class="form-group" id="tr_bank_cheque_date" style="display:<?php echo $displayChequeDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Cheque/Draft Date:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="chequeDated" name="chequeDated" value="<?php echo !(empty($arrRecord['chequeDated']))?date('Y-m-d', strtotime($arrRecord['chequeDated'])):''; ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chequeDated', 'chequeDatedImg')" id="chequeDatedImg" title="click to change date" /></span></div></div></div>

        <div class="form-group" id="tr_bank_cheque_payable" style="display:<?php echo $displayDDDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Draft Payable At:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <input type="text" class="form-control" name="draftPayableAt" value="<?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>">
                </div></div>
       
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Amount:<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8"><input type="number" class="form-control" name="amount" value="<?php echo !empty($arrRecord['amount'])?$arrRecord['amount']:''; ?>"></div></div>

       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"> Narration:</label><div class="col-md-8">
               <textarea class="form-control" name="transactionMemo"><?php echo !empty($arrRecord['transactionMemo'])?$arrRecord['transactionMemo']:''; ?></textarea>
            </div></div>
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'account/contra_entry_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/contra_entry_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
				<input type="submit" name="submit" class="btn btn-success" value="Submit">
            </label></div>
       
    </div></div>
</form>

<script type="text/javascript">
function ToggleDebitPaymentMode(Which){
    if(Which == 1){
        document.getElementById("tr_bank_debit").style.display  = "none";
    }else{
        document.getElementById("tr_bank_debit").style.display  = "";
    }
}
function TogglePaymentMode(Which){
   
    if(Which == 1){
        document.getElementById("tr_bank").style.display  = "none";
        document.getElementById("tr_bank_cheque").style.display  = "none";
        document.getElementById("tr_bank_cheque_date").style.display  = "none";
        document.getElementById("tr_bank_cheque_payable").style.display  = "none";
    }else{
        document.getElementById("tr_bank").style.display  = "";
        document.getElementById("tr_bank_cheque").style.display  = "";
        document.getElementById("tr_bank_cheque_date").style.display  = "";
        document.getElementById("tr_bank_cheque_payable").style.display  = "";
    }
}
</script>
</div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

