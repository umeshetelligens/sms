<?php
$this->load->view('common/header');

?>
<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit"  id="receipt_voucher"  class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


<script type="text/javascript">
var arrAccountName=<?php echo json_encode($arrAccountName); ?>;
var accountNameId='';
<?php
if(!empty($arrRecord['accountNameId'])){
?>
accountNameId=''+<?php echo $arrRecord['accountNameId']; ?>;
<?php
}
?>   
</script>
    <div ng-controller="AccountController" ng-init="addAutoCompletePaymentReceiptVocuher();<?php echo !empty($arrRecord['accountType'])?'toggleAccountTypePaymentReceiptVocuher(\''.$arrRecord['accountType'].'\');':''; ?>" class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <div class="col-md-12">
        
        
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><label>Voucher Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="voucherDate" name="voucherDate" value="<?php echo !(empty($arrRecord['voucherDate']))?date('Y-m-d', strtotime($arrRecord['voucherDate'])):date('Y-m-d'); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('voucherDate', 'voucherDateImg')" id="voucherDateImg" title="click to change date" /></span></div></div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><label><?php echo $arrOptions['to']; ?>:</label></label><div class="col-md-8">
                <select class="form-control" name="paymentModeId" onchange="TogglePaymentModePaymentReciptVoucher(this.value);">
                        <?php
                        $displayChequeDetails=$displayDDDetails='none';
                        if(!empty($arrRecord) && $arrRecord['paymentModeId']==2){
                            $displayChequeDetails='';
                        }else if(!empty($arrRecord) && $arrRecord['paymentModeId']==3){
                            $displayDDDetails='';$displayChequeDetails='';
                        }
                        if (!empty($arrPaymentMode)) {
                            for ($i = 0; $i < count($arrPaymentMode); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['paymentModeId'])  && $arrRecord['paymentModeId']==$arrPaymentMode[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrPaymentMode[$i]['id'] . '">' .$arrPaymentMode[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </div></div>

        <div class="form-group" id="tr_bank" style="display:<?php echo $displayChequeDetails; ?>">
            <label class="col-md-2 padding-0 mt-9">Bank A/c.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <select class="form-control" name="bankAccountId">
                        <option value="">Select Bank A/c</option>
                        <?php
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['bankAccountId'])  && $arrRecord['bankAccountId']==$arrBankAccountName[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrBankAccountName[$i]['id'] . '">' . $arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name']  . '</option>';
                            }
                                
                        }
                        ?>

                </select>
            </div></div>
        <div class="form-group" id="tr_bank_cheque" style="display:<?php echo $displayChequeDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Cheque/Draft No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8">
                    <input type="text" class="form-control" name="chequeNo" value="<?php echo !empty($arrRecord['chequeNo'])?$arrRecord['chequeNo']:''; ?>">
                </div></div>
         <div class="form-group" id="tr_bank_cheque_date" style="display:<?php echo $displayChequeDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Cheque/Draft Date<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8"><div class="input-group"><input type="text" class="form-control" readonly="true" id="chequeDated" name="chequeDated" value="<?php echo !(empty($arrRecord['chequeDated']))?date('Y-m-d', strtotime($arrRecord['chequeDated'])):''; ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('chequeDated', 'chequeDatedImg')" id="chequeDatedImg" title="click to change date" /></span></div></div></div>

        <div class="form-group" id="tr_bank_cheque_payable" style="display:<?php echo $displayDDDetails; ?>">
                <label class="col-md-2 padding-0 mt-9">Draft Payable At<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8">
                    <input type="text" class="form-control" name="draftPayableAt" value="<?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>">
                </div></div>
      
        <div class="form-group">
                <label class="col-md-2 padding-0 mt-9"><?php echo $arrOptions['from']; ?>:</label></label><div class="col-md-8">
                <?php
                if(empty($arrOptions['isStudentOtherFee'])){
                ?>
                <select class="form-control" id="accountGroupId" name="accountGroupId" onchange="changeAccountGroupPaymentReceiptVoucher(this.value);">
                        <option value="">Select Account Group</option>
                        <?php
                        if (!empty($arrAccountGroup)) {
                            for ($i = 0; $i < count($arrAccountGroup); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['accountGroupId'])  && $arrRecord['accountGroupId']==$arrAccountGroup[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAccountGroup[$i]['id'] . '">' . $arrAccountGroup[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select><br/>

                    <select class="form-control"  id="accountType" name="accountType" onchange="toggleAccountTypePaymentReceiptVocuher(this.value);">
                        <option value="">Select Account Type</option>
                        <?php
                        if (!empty($arrAccountType)) {
                            for ($i = 0; $i < count($arrAccountType); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['accountType'])  && $arrRecord['accountType']==$arrAccountType[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAccountType[$i]['id'] . '">' . $arrAccountType[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select><br/>
                    <?php
                }else{

                    echo '<input type="hidden" id="accountGroupId" name="accountGroupId" value="all" />';
                    echo '<input type="hidden" id="accountType" name="accountType" value="1" />';
                }
                    ?>
                    <select class="form-control" name="accountNameId" id="accountNameId1">
                        <option value="">Select Account Name</option>
                       
                       <?php
                        if (!empty($arrAccountName)) {
                            for ($i = 0; $i < count($arrAccountName); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['accountNameId'])  && $arrRecord['accountNameId']==$arrAccountName[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAccountName[$i]['id'] . '">' . $arrAccountName[$i]['ledgerName'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div> 

        <div class="form-group" id="tr_srId" style="display:none">
            <label class="col-md-2 padding-0 mt-9">S.R. Id<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8"><input type="text" class="form-control" id="srId" name="srId" value="<?php echo !empty($arrRecord['srId'])?$arrRecord['srId']:''; ?>"></div></div>

        <div class="form-group" id="tr_staffId" style="display:none">
            <label class="col-md-2 padding-0 mt-9">Staff Id<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8"><input type="text" class="form-control" name="staffId" value="<?php echo !empty($arrRecord['staffId'])?$arrRecord['staffId']:''; ?>"></div></div>
       
         <div class="form-group"><label class="col-md-2 padding-0 mt-9"><label>Amount<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></label><div class="col-md-8"><input type="text" class="form-control udec" name="amount" value="<?php echo !empty($arrRecord['amount'])?$arrRecord['amount']:''; ?>"></div></div>

       
        <div class="form-group"><label class="col-md-2 padding-0 mt-9"><label>Narration:</label></label><div class="col-md-8">
               <textarea class="form-control" name="transactionMemo"><?php echo !empty($arrRecord['transactionMemo'])?$arrRecord['transactionMemo']:''; ?></textarea>
            </div></div>
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if($arrOptions['to']=='Debit' && check_module_action_access($actionLists, 'account/receipt_voucher_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/receipt_voucher_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                else if($arrOptions['from']=='Debit' && check_module_action_access($actionLists, 'account/payment_voucher_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/payment_voucher_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit"></div></div>
       
    </div></div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

