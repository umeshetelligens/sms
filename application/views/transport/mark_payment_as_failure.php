<?php
$this->load->view('common/header_no_menu');
?>
<div id="content" class="box box-primary">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table"  align="center" cellspacing="1" cellpadding="2" border="0">
        
        <tr>
            <td align="right">Payment Mode:</td>
            <td align="left">
                
                    <?php
                    $rowChequeStyles='none';$rowDDStyles='none';
                    if($arrRecord['paymentModeId']==2){
                        $rowChequeStyles='';
                    }else if($arrRecord['paymentModeId']==3){
                        $rowChequeStyles='';
                        $rowDDStyles='';
                    }
                    $feePaymentMode='';
                    if (!empty($paymentModes)) {

                        for ($i = 0; $i < count($paymentModes); $i++){
                            $sel='';
                            if($arrRecord['paymentModeId']==$paymentModes[$i]['id'])
                                $feePaymentMode=$paymentModes[$i]['name'];
                        }
                        
                            
                    }
                    echo $feePaymentMode;
                    ?>
            </td>
        </tr>
        <tr>
            <td align="right">Student Fee Payment ID:</td>
            <td align="left">
                <?php echo $arrRecord['studentFeePaymentId']; ?>
            </td>
        </tr>
        <tr>
            <td align="right">Paid Amount:</td>
            <td align="left">
                Rs.<?php echo $arrRecord['paidAmount']; ?>
            </td>
        </tr>
        <?php
        if(!empty($arrRecord['oldReceipt'])){
            ?>
            <tr>
            <td align="right"> Old Receipt:</td>
            <td align="left">
               <?php echo $arrRecord['oldReceipt']; ?>
            </td>
        </tr>
            <?php
        }

        ?>
        <tr id="tr_bank" style="display:<?php echo $rowChequeStyles; ?>">
            <td  align="right">To Bank A/c.:</strong></td>
            <td  align="left">
                        <?php
                        $bankAccountName='';
                        if (!empty($arrBankAccountName)) {
                            for ($i = 0; $i < count($arrBankAccountName); $i++){
                                $sel='';
                                if($arrRecord['bankAccountId']==$arrBankAccountName[$i]['id']){
                                    $bankAccountName=$arrBankAccountName[$i]['bankAccountNumber'].' - '.$arrBankAccountName[$i]['name'];
                                }
                            }
                                
                        }
                        echo $bankAccountName;
                        ?>
            </td>
        </tr>

         <tr id="tr_account_holder_bank_name" style="display:<?php echo $rowChequeStyles; ?>">
            <td align="right">Account Holder  Bank Name:</td>
            <td align="left">
               <?php echo $arrRecord['bankName']; ?>
            </td>
        </tr>
        <tr id="tr_account_holder_name" style="display:<?php echo $rowChequeStyles; ?>">
            <td align="right"> Account Holder Name:</td>
            <td align="left">
               <?php echo $arrRecord['accountHolderName']; ?>
            </td>
        </tr>
        <tr id="tr_bank_cheque" style="display:<?php echo $rowChequeStyles; ?>">
            <td align="right"> Cheque / Demand Draft No.:</td>
            <td align="left">
               <?php echo $arrRecord['chequeDDNo']; ?>
            </td>
        </tr>
        
       <tr id="tr_bank_cheque_date">
            <td align="right"> Payment Received Date:</td>
            <td align="left">
               <?php echo date('Y-m-d',strtotime($arrRecord['paymentReceivedDate'])); ?>
            </td>
        </tr>

        <tr id="tr_bank_cheque_payable" style="display:<?php echo $rowDDStyles; ?>">
            <td align="right">Draft Payable AT:</td>
            <td align="left">
               <?php echo !empty($arrRecord['draftPayableAt'])?$arrRecord['draftPayableAt']:''; ?>
            </td>
        </tr>
        
         <tr>
            <td align="right"> Location No.:</td>
            <td align="left">
               <?php echo $arrRecord['location']; ?>
            </td>
        </tr>
        
        <tr>
            <td align="right"> Payment Status:</td>
            <td align="left">
               <select class="form-control form-control-auto" name="paymentStatus">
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
            <td align="right"> Comments:</td>
            <td align="left">
               <textarea name="comments"><?php echo $arrRecord['comments']; ?></textarea>
            </td>
        </tr>
       
      
        <tr>
             <td align="right">
                &nbsp;
            </td>
            <td align="left">
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </td>
        </tr>
       
    </table></div>
</form>
</div>
<?php
$this->load->view('common/footer');
?>
