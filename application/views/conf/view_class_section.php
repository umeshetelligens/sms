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
        <table class="table table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
     
     
        <tr>
            <td align="left" width="170"><label>Class Section Name:</label></td>
            <td align="left"><?php echo $arrRecord['name']; ?></td>
        </tr>
        <tr>
            <td align="left" style="vertical-align:top;"><label>Classes:</label></td>
            <td align="left">
                <?php
                if(!empty($classes)){
                    //print_r($modules);
                    $totalRow=count($classes);
                    echo '<div><table class="table table-form">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%4==0){
                            echo '</tr><tr>';
                        }
                            
                        //$inputCheckbox ='<input type="checkbox" value="'.$roles[$i]['id'].'" name="roleId[]" id="action'.$roles[$i]['id'].'" />';
                        $inputCheckbox ='&nbsp;<label for="action'.$classes[$i]['id'].'">'.$classes[$i]['name'].'</label>';
                            
                        
                        echo '<td class="padding-0">'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
        <tr>
            <td align="left"><label>Active:</label></td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
        
        
        <tr>
            <td align="left" colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'conf/class_section_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/class_section_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_class_section')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_class_section/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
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

