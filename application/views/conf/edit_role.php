<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="edit_roll_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

      <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error padding-0">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
        
        <tr>
            <td align="right" width="100">Role Name<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
			<input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control">
			<input type="hidden" name="feeDiscountId" value="0" class="form-control"></td>
        </tr>
       <!-- <tr>
            <td align="right">Fee Discount</td>
            <td align="left">
                <select class="form-control form-control-auto" name="feeDiscountId">
                    <option value="0">Select Discount</option>
                    <?php
                    if (!empty($feeDiscounts)) {
                        for ($i = 0; $i < count($feeDiscounts); $i++){
                            $sel='';
                            if($arrRecord['feeDiscountId']==$feeDiscounts[$i]['id'])
                                $sel=' selected="selected"';
                            
                            //echo '<option'.$sel.' value="' . $feeDiscounts[$i]['id'] . '">' . $feeDiscounts[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>

            </td>
        </tr> -->
        <tr>
            <td align="right">Active</td>
            <td align="left"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>
        <tr>
            <td align="right" style="vertical-align:top;width:140px;">Module Action<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
                <?php
                if(!empty($modules)){
                    //print_r($modules);
                    $totalRow=count($modules);
                    $moduleId=0;$j=0;
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($moduleId!=$modules[$i]['moduleId']){
                            $moduleId=$modules[$i]['moduleId'];
                            //echo '<strong>'.$modules[$i]['moduleName'].'<strong>';
                            if($i==0)
                                echo '<div><strong>'.$modules[$i]['moduleName'].'</strong> <input type="checkbox" class="selectAll" style="margin-left: 20px;" /> Select All<table class="table my-table-0">';
                            else
                                echo '</table></div><br/><div><strong>'.$modules[$i]['moduleName'].'</strong> <input type="checkbox" class="selectAll" style="margin-left: 20px;" />Select All<table class="table my-table-0">';
                            $j=0;
                        }
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($j>0 && $j%3==0){
                            echo '</tr><tr>';
                        }
                        
                        $checked='';
                        if(!empty($modules[$i]['roleId']))
                            $checked=' checked="checked"';
                            
                        $inputCheckbox ='<input '.$checked.' class="flat" type="checkbox" value="'.$modules[$i]['id'].'" name="moduleAction[]" id="action'.$modules[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$modules[$i]['id'].'">'.$modules[$i]['name'].'</label>';
                            
                        
                        echo '<td>'.$inputCheckbox.'</td>';
                            
                          $j++;
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
        
        
       
      
        <tr>
            <td colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'conf/role_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/role_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>

           <input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
        </tr>
       
    </table></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

