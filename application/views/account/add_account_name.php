<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" class="form-horizontal" id="add_account_name" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
       
       

			<div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Group<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                <?php
                echo '<input type="hidden" name="refererUrl" value="'.$refererUrl.'" />';

                if(empty($arrRecord['id']))
                    echo '<select class="form-control " name="accountGroupId[]" multiple="multiple">';
                else
                    echo '<select class="form-control " name="accountGroupId">';
                ?>
                        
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
                    </select>

                </div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Type:</label><div class="col-md-8">
                    <select class="form-control " name="accountType">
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
                    </select>
                </div></div> 
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Ledger/Account Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="ledgerName" value="<?php echo !empty($arrRecord['ledgerName'])?$arrRecord['ledgerName']:''; ?>"></div></div>
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" size="3" name="flow" value="<?php echo !empty($arrRecord['flow'])?$arrRecord['flow']:''; ?>"></div></div>
      
        <div class="form-group"><label class="col-md-2 padding-0">Fee Account:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['feesRelatedAccount'])){echo ' checked="checked"';} ?> name="feesRelatedAccount" value="1"></div></div>

        <div class="form-group"><label class="col-md-2 padding-0">HR Account:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['hrRelatedAccount'])){echo ' checked="checked"';} ?> name="hrRelatedAccount" value="1"></div></div>
        
        <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'account/account_name_listing')){
                ?>
                <a href="<?php echo !empty($refererUrl)?$refererUrl:'/account/account_name_listing'; ?>" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                else if(!empty($refererUrl)){
                    echo '<a href="'.$refererUrl.'" class="cancelButton btn btn-dark">Back</a>';
                }
                ?>
			<input type="submit" name="submit" class="btn btn-success" value="Submit">
            </label></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

