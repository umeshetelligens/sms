<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
      

        <tr>
                <td align="right">Voucher Date:</td>
                <td align="left"><?php echo date('Y-m-d', strtotime($arrRecord['voucherDate'])); ?></td>
        </tr>

        <tr>
            <td  align="right"><strong>Debit:</strong></td>
            <td  align="left">
                <?php
                $bankModeSelected='';
                $debitMode='Cash';$displayChequeDetails='none';
                if(!empty($arrRecord['debitPaymentModeId']) && $arrRecord['debitPaymentModeId']=='2'){
                    $bankModeSelected=' selected="selected"';
                    $displayChequeDetails='';
                    $debitMode='Bank';
                }
                echo $debitMode;
                ?>
            </td>
        </tr>

        <tr id="tr_bank_debit" style="display:<?php echo $displayChequeDetails; ?>">
            <td  align="right">Bank A/c.:</strong></td>
            <td  align="left">
               <?php echo $arrRecord['debitBankName'];?>
            </td>
        </tr>

        
      
        <tr>
                <td align="right"><strong>Credit:</strong></td>
                <td align="left">
                    <?php
                    $displayChequeDetails='none';$bankModeSelected='';$displayDDDetails='none';
                    $creditMode='Cash';
                    if(!empty($arrRecord['creditPaymentModeId']) && $arrRecord['creditPaymentModeId']=='2'){
                        $bankModeSelected=' selected="selected"';
                        $displayChequeDetails='';$displayDDDetails='';
                        $creditMode='Bank';
                    }
                    echo $creditMode;
                    ?>

                </td>
        </tr> 

        <tr id="tr_bank" style="display:<?php echo $displayChequeDetails; ?>">
            <td  align="right">Bank A/c.:</strong></td>
            <td  align="left">
               <?php echo $arrRecord['creditBankName'];?>
            </td>
        </tr>
        <tr id="tr_bank_cheque" style="display:<?php echo $displayChequeDetails; ?>">
                <td align="right">Cheque/Draft No.:</td>
                <td align="left">
                    <?php echo !empty($arrRecord['chequeNo'])?$arrRecord['chequeNo']:''; ?>
                </td>

        </tr>
         <tr id="tr_bank_cheque_date" style="display:<?php echo $displayChequeDetails; ?>">
                <td align="right">Cheque/Draft Date:</td>
                <td align="left">
                    <?php echo !(empty($arrRecord['chequeDated']))?date('Y-m-d', strtotime($arrRecord['chequeDated'])):''; ?>
                </td>
        </tr>

        <tr id="tr_bank_cheque_payable" style="display:<?php echo $displayDDDetails; ?>">
                <td align="right">Draft Payable AT:</td>
                <td align="left">
                    <?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>
                </td>
        </tr>
       
         <tr>
            <td align="right">Amount:</td>
            <td align="left">Rs. <?php echo !empty($arrRecord['amount'])?$arrRecord['amount']:''; ?></td>
        </tr>

       
        <tr>
            <td align="right"> Comments:</td>
            <td align="left">
               <?php echo !empty($arrRecord['transactionMemo'])?$arrRecord['transactionMemo']:''; ?>
            </td>
        </tr>
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'account/contra_entry_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/contra_entry_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>

            </td>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'account/edit_contra_entry')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/edit_contra_entry/<?php echo $arrRecord['entryIdentity']; ?>" class="editButton btn btn-primary">Edit</a>
                <?php } 
                ?>
            </td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

