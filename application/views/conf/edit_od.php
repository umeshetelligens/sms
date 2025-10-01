<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form name="submit" id="edit_od_frm" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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
            <td align="right">Designation name<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left"><input type="text" name="name" value="<?php echo $arrRecord['name']; ?>" class="form-control"></td>
        </tr>
        <tr>
            <td align="right">Active</td>
            <td align="left"><input class="flat" type="checkbox" <?php if(!empty($arrRecord['isActive'])){echo 'checked="checked"';} ?> name="isActive" value="1"></td>
        </tr>
        
        
        <tr>
            <td align="right" style="vertical-align:top;">Roles<sup><i class="fa fa-asterisk text-danger"></i></sup></td>
            <td align="left">
                <?php
                if(!empty($roles)){
                    //print_r($modules);
                    $totalRow=count($roles);
                    echo '<div><table class="table my-table-0">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                            
                        $checked='';
                        if(!empty($roles[$i]['roleId']))
                            $checked=' checked="checked"';
                        
                        $inputCheckbox ='<input '.$checked.' type="checkbox" value="'.$roles[$i]['id'].'" class="flat" name="roleId[]" id="action'.$roles[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$roles[$i]['id'].'">'.$roles[$i]['name'].'</label>';
                            
                        
                        echo '<td>'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
       
      
        <tr>
            <td colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'conf/od_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/od_listing/" class="cancelButton btn btn-grey">Back</a>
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

