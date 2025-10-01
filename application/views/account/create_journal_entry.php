<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
 <script type="text/javascript">
    var arrAccountName=<?php echo json_encode($arrAccountName); ?>;
    var journalVoucherData=<?php echo !empty($arrRecordData)?json_encode($arrRecordData):'[]'; ?>;
</script>

<form name="submit" class="form-horizontal" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm" ng-controller="AccountController" ng-init="<?php echo !empty($arrRecordData)?'setJournalVoucherData();setAutoCompleteJournalVoucherData()':'addJournalEntryRow();'; ?>" >
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
       <div class="col-md-12">
        
       

        <div class="form-group"><div class="col-md-6 col-md-offset-3"><label class="col-md-3 padding-0 mt-9">Voucher Date:</label><div class="col-md-9"><div class="input-group"><input type="text" class="form-control" readonly="true" id="voucherDate" name="voucherDate" value="<?php echo !(empty($arrRecordData[0]['voucherDate']))?date('Y-m-d', strtotime($arrRecordData[0]['voucherDate'])):date('Y-m-d'); ?>"><span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('voucherDate', 'voucherDateImg')" id="voucherDateImg" title="click to change date" /></span></div></div></div></div>

        <div class="form-group"><div class="col-md-12 padding-0 mt-9">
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
                            Narration
                        </td>
                        <td>
                            <a href="javascript:void(0)" onclick="addJournalEntryRow()"><i class="fa fa-plus-square green"></i></a>
                        </td>
                    </tr>
                   </thead>
                    <?php
                    if(!empty($arrRecordData)){
                        foreach($arrRecordData as $key=>$arrData){
                            ?>
                            <tr>

                                <td>
                                    <input id="objAccountName<?php echo $key; ?>" value="<?php echo $arrData['accountName']; ?>" type="text" name="accountName[]" />
                                    <input type="hidden" value="<?php echo $arrData['accountNameId']; ?>" id="objAccountName<?php echo $key; ?>Id" name="accountNameId[]" />
                                    <?php
                                    if(!empty($arrData['voucherId'])){
                                        echo '<input type="hidden" value="'.$arrData['voucherId'].'" name="voucherId[]" />';
                                    }
                                    ?>


                                    <script type="text/javascript">
                                    //addAutoCompleteJournelAccountName('objAccountName<?php echo $key; ?>');
                                    </script>
                                </td>

                                <td>
                                    Rs.<input type="text" class="form-control" value="<?php echo !empty($arrData['debit'])?$arrData['debit']:0; ?>" name="debit[]" />
                                </td>
                                    
                                <td>
                                    Rs.<input type="text" class="form-control" value="<?php echo !empty($arrData['credit'])?$arrData['credit']:0; ?>" name="credit[]" />
                                </td>

                                <td>
                                    <input type="text" class="form-control" value="<?php echo $arrData['memo']; ?>" name="memo[]" />
                                </td>

                                <td>
                                    <?php
                                    if(empty($arrData['voucherId'])){
                                        echo '<a href="javascript:void(0)" onclick="removeJournalEntryRow(this)">X</a>';
                                    }
                                    ?>
                                    
                                </td>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                   

                

                </table>

            </div>
			</div>
  
       
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'account/journal_entry_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/journal_entry_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>

            <input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

