    <?php
    $this->load->view('common/header');
    ?>

  <div id="content" class="box box-primary">
<div class="panel-body">
    <form class="form-horizontal" name="submit" method="post" id="add_trans_fee_head" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
             <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
            
            
            
           
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Account Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                         <?php
                        if(check_module_action_access($actionLists, 'fees/update_fee_head_account')){
                        ?>
                        <select class="form-control " name="accountNameId">
                            <option value="">Select Account Name</option>
                                <?php
                                if (!empty($arrAccountName)) {
                                    for ($i = 0; $i < count($arrAccountName); $i++){
                                        $sel = '';
                                        if (isset($arrRecord['accountNameId']) && $arrRecord['accountNameId'] == $arrAccountName[$i]['id'])
                                            $sel = ' selected="selected"';
                                        echo '<option'.$sel.' value="' . $arrAccountName[$i]['id'] . '">' . $arrAccountName[$i]['name'] . '</option>';
                                    }
                                        
                                }
                                ?>
                        </select>
                        <?php
                        }else{
                            echo !empty($arrRecord['accountName'])?$arrRecord['accountName']:'N/A';
                        }
                        ?>

                    </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Fee Head<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Flow Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="flow" value="<?php echo !empty($arrRecord['flow'])?$arrRecord['flow']:''; ?>"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></div></div>
            
            
           
          
            <div class="form-group"><label class="col-md-12 padding-0 mt-9">
                    <?php
                    if(check_module_action_access($actionLists, 'transport/fee_head_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/transport/fee_head_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?><input type="submit" name="submit" class="btn btn-success" value="Submit"></label></div>
           
        </div></div>
    </form>

    </div>
    </div>
    <?php
    $this->load->view('common/footer');
    ?>

