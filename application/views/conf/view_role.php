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
		
		
        <table class="table table-striped my-table-0 table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
      
      
        <tr>
            <td align="right">Role Name:</td>
            <td align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
        <tr>
            <td align="right">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
        <tr>
            <td align="right" style="vertical-align:top;width:140px;">Module Action:</td>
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
                                echo '<div><strong>'.$modules[$i]['moduleName'].'</strong><table class="table">';
                            else
                                echo '</table></div><br/><div><strong>'.$modules[$i]['moduleName'].'</strong><table class="table">';
                            $j=0;
                        }
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($j>0 && $j%5==0){
                            echo '</tr><tr>';
                        }
                            
                        //$inputCheckbox ='<input type="checkbox" value="'.$modules[$i]['id'].'" name="moduleAction[]" id="action'.$modules[$i]['id'].'" />';
                        $inputCheckbox ='&nbsp;<label for="action'.$modules[$i]['id'].'">'.$modules[$i]['name'].'</label>';
                            
                        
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
                
            
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_role')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_role/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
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

