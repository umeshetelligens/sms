<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" class="form-horizontal" id="add_account_group" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
       
       

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Class<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="accountClassId">
                        <option value="">Select Account Class</option>
                        <?php
                        if (!empty($arrAccountClass)) {
                            for ($i = 0; $i < count($arrAccountClass); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['accountClassId'])  && $arrRecord['accountClassId']==$arrAccountClass[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAccountClass[$i]['id'] . '">' . $arrAccountClass[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div>

        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Parent Group:</label><div class="col-md-8">
                    <select class="form-control " name="parentGroupId">
                        <option value="0">Select Account Parent Group</option>
                        <?php
                        if (!empty($arrAccountGroup)) {
                            for ($i = 0; $i < count($arrAccountGroup); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['parentGroupId'])  && $arrRecord['parentGroupId']==$arrAccountGroup[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrAccountGroup[$i]['id'] . '">' . $arrAccountGroup[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </div></div>
        <div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Group<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>
         <div class="form-group"><label class="col-md-2 padding-0 mt-9">Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" size="3" name="flow" value="<?php echo !empty($arrRecord['flow'])?$arrRecord['flow']:''; ?>"></div></div>
      
        
        <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></div></div>
       
      
        <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                <?php
                if(check_module_action_access($actionLists, 'account/account_group_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/account/account_group_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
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

