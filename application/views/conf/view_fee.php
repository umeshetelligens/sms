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
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
       
       
        <tr>
            <td width="160"><label>Academic Year:</label></td>
            <td align="left"><?php echo $arrRecord['acedemicYearName']; ?></td>
        </tr>
      
         <tr>
            <td><label>Fee Head:</label></td>
            <td align="left"><?php echo $arrRecord['feeHead']; ?></td>
        </tr>
        <tr>
            <td><label>Class:</label></td>
            <td align="left">
                <?php
                if(!empty($arrClassSectionRecord)){
                    //print_r($modules);
                    $totalRow=count($arrClassSectionRecord);
                    echo '<div><table>';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                            
                        //$inputCheckbox ='<input type="checkbox" value="'.$roles[$i]['id'].'" name="roleId[]" id="action'.$roles[$i]['id'].'" />';
                        $inputCheckbox ='&nbsp;<label for="action'.$arrClassSectionRecord[$i]['id'].'">'.$arrClassSectionRecord[$i]['name'].'</label>';
                            
                        
                        echo '<td>'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
                
            </td>
        </tr>
        
        <tr>
            <td><label>Display Order:</label></td>
            <td align="left"><?php echo $arrRecord['flow']; ?></td>
        </tr>
        <tr>
            <td><label>Fees:</label></td>
            <td align="left"><?php echo $arrRecord['fees']; ?></td>
        </tr>
        <tr>
            <td><label>Fee Fine Per Day:</label></td>
            <td align="left"><?php echo $arrRecord['feeFinePerDay']; ?></td>
        </tr>
        <tr>
            <td><label>Valid From:</label></td>
            <td align="left"><?php echo date('Y-m-d',strtotime($arrRecord['validFrom'])); ?></td>
        </tr>
         <tr>
            <td><label>Valid From:</label></td>
            <td align="left"><?php echo date('Y-m-d',strtotime($arrRecord['validTo'])); ?></td>
        </tr>
        <tr>
            <td><label>Collection Start Date:</label></td>
            <td align="left"><?php echo date('Y-m-d',strtotime($arrRecord['feeCollectionStartDate'])); ?></td>
        </tr>
         <tr>
            <td><label>Collection End Date:</label></td>
            <td align="left"><?php echo date('Y-m-d',strtotime($arrRecord['feeCollectionEndDate'])); ?></td>
        </tr>
        
        <tr>
            <td><label>Active:</label></td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
      
        <tr>
            <td colspan="2">
                 <?php
                if(check_module_action_access($actionLists, 'conf/fee_listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
                
                <?php
                if(check_module_action_access($actionLists, 'conf/edit_fee')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/conf/edit_fee/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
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

