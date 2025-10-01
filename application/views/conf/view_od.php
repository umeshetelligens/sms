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
        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
        
        
        <tr>
            <td align="right">Designation name:</td>
            <td align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
        <tr>
            <td align="right">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
        <tr>
            <td align="right" style="vertical-align:top;">Roles:</td>
            <td align="left">
                <?php
                if(!empty($roles)){
                    //print_r($modules);
                    $totalRow=count($roles);
                    echo '<div><table class="table">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                            
                        //$inputCheckbox ='<input type="checkbox" value="'.$roles[$i]['id'].'" name="roleId[]" id="action'.$roles[$i]['id'].'" />';
                        $inputCheckbox ='&nbsp;<label for="action'.$roles[$i]['id'].'">'.$roles[$i]['name'].'</label>';
                            
                        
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
                
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_od')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_od/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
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

