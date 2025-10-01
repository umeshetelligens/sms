<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       
       
        <tr>
                <td align="right">Voucher Date:</td>
                <td align="left">
                    <?php
                    echo date('Y-m-d', strtotime($arrRecordData[0]['voucherDate']));

                    ?>
                </td>
        </tr>

        <tr>
            <td colspan="2">
                <table class="table table-striped table-bordered jambo_table" id="journalEntryTable" align="center" cellspacing="1" cellpadding="2" border="0">
                    <thead>
                    <tr class="row2">
                        <td>
                            Account
                        </td>
                        <td>
                            Debit
                        </td>
                        <td>
                            Credit
                        </td>
                        <td>
                            Memo
                        </td>
                      
                    </tr>
                   </thead>
                    <?php
                    if(!empty($arrRecordData)){
                        foreach($arrRecordData as $key=>$arrData){
                            ?>
                            <tr>

                                <td>
                                    <?php echo $arrData['accountName']; ?>

                                </td>

                                <td>
                                    Rs.<?php echo ($arrData['flowType']=='1')?$arrData['amount']:0; ?>
                                </td>
                                    
                                <td>
                                    Rs.<?php echo ($arrData['flowType']=='2')?$arrData['amount']:0; ?>
                                </td>

                                <td>
                                    <?php echo $arrData['transactionMemo']; ?>
                                </td>

                               
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                   


                </table>

            </td>

        </tr>
  
       
        <tr>
            <td align="left" colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'account/journal_entry_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/journal_entry_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                <?php
                if(check_module_action_access($actionLists, 'account/edit_journal_entry')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/edit_journal_entry/<?php echo $arrRecordData[0]['entryIdentity']; ?>" class="editButton btn btn-success">Edit</a>
                <?php } 
                ?>

            </td>
        </tr>
       
    </table></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

