<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_template" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm"  ng-controller="NotificationController">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       
        <tr>
                <td align="left"  style="width:10%">Mode<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td align="left">
                    <select onchange="notification_template_mode_change(this.value)" class="form-control" id="modeId" name="modeId">
                        <option value="">Select Mode</option>
                        <?php
                        if (!empty($arrMode)) {
                            for ($i = 0; $i < count($arrMode); $i++){
                                $sel='';
                                if(!empty($arrRecord) && isset($arrRecord['modeId'])  && $arrRecord['modeId']==$arrMode[$i]['id'])
                                    $sel=' selected="selected"';
                                echo '<option'.$sel.' value="' . $arrMode[$i]['id'] . '">' . $arrMode[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
        </tr> 
        <tr>
            <td align="left">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left"><input type="text" class="form-control" name="name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>"></td>
        </tr>
       
        
        <tr>
            <td align="left">Content<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                 <div>
                    <button onclick="showTemplateArgument('argHoldertextContent')" class="btn btn-primary" type="button"><i class="fa"></i>Add Argument</button>
                    
                    <div class="argHolder" id="argHoldertextContent" style="display:none">
                        <?php foreach ($arrTempArg as $key=>$arg) { ?>
                            <a onclick="addTemplateAgrument('<?php echo $key ?>', 'textContent', 'argHoldertextContent')" class="btn btn-default"><?php echo $key; ?></a>
                        <?php } ?>
                    </div>
                </div>
                <textarea name="content" id="textContent" required="required" class="form-control"><?php echo !empty($arrRecord['content'])?$arrRecord['content']:''; ?></textarea>
            </td>
        </tr>
        
        <tr>
            <td align="left">Active:</td>
            <td align="left"><input class="flat" type="checkbox"<?php if(!empty($arrRecord['isActive'])){echo ' checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>

        
       
      
        <tr>
            <td align="left">
                <?php
                if(!empty($arrRecord['modeId'])){
                    echo '{{notification_template_mode_change(\''.$arrRecord['modeId'].'\')}}';
                }
                if(check_module_action_access($actionLists, 'notification/template_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/notification/template_listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>

            </td>
            <td align="left"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

