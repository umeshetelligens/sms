<?php
$this->load->view('common/header');
include 'staff_menu.php';
include 'staff_sub_menu.php';
?>

<div id="content" class="card-box">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="row">
        <div class="col-md-10">
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Staff Name:</label>
                        <div class="col-md-8">
                                <?php echo (!empty($arrRecord['firstName'])?$arrRecord['firstName']:'').(!empty($arrRecord['middleName'])?' '.$arrRecord['middleName']:'').(!empty($arrRecord['lastName'])?' '.$arrRecord['lastName']:''); ?>
                         </div>
                   </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Type:</label>
                        <div class="col-md-8">
                                 <?php echo !empty($arrRecord['staffType'])?$arrRecord['staffType']:''; ?>
            
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Email ID:</label>
                        <div class="col-md-8">                                
                                <?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Username:</label>
                        <div class="col-md-8">
                                <?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>
                        </div>
                    </div>
					<!--<div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Password:</label>
                        <div class="col-md-8">
                                <?php echo !empty($arrRecord['password'])?$arrRecord['password']:''; ?>
                        </div>
                    </div>-->
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Joining Date:</label>
                        <div class="col-md-8">
                               <?php echo !empty($arrRecord['joiningDate'])?$arrRecord['joiningDate']:''; ?>
                        </div>
                    </div>
                     <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Active:</label>
                        <div class="col-md-8">
                                <?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-2 padding-0 " for="email">Designation:</label>
                        <div class="col-md-8">
                                <?php
                                    if(!empty($od)){
                                        //print_r($modules);
                                        $totalRow=count($od);
                                        echo '';
                                        for($i=0; $i<($totalRow); $i++){
                                            
                                            if($i==0){
                                                echo '';
                                            }else if($i%3==0){
                                                echo '';
                                            }
                                                
                                            //$inputCheckbox ='<input type="checkbox" value="'.$od[$i]['id'].'" name="odId[]" id="action'.$od[$i]['id'].'" />';
                                            $inputCheckbox ='<p><span for="action'.$od[$i]['id'].'">'.$od[$i]['name'].'</span>';
                                                
                                            
                                            echo ''.$inputCheckbox.'</p>';
                                                
                                              
                                        }
                                        echo '';
                                        
                                    }
                                    ?>
                        </div>
                    </div>
                    <div class="form-group overhidden margin-0">
                        <label class="col-md-12 padding-0 " for="email">
                            <?php
                            if(check_module_action_access($actionLists, 'staff/listing')){
                            ?>
                            <a href="<?php echo SITE_ROOT_URL;?>/staff/listing/" class="cancelButton btn btn-grey">Back</a>
                            <?php } 
                            ?>
                            
                        </td>
                        <td align="left">
                            <?php
                            if(check_module_action_access($actionLists, 'staff/edit')){
                            ?>
                             <a href="<?php echo SITE_ROOT_URL;?>/staff/edit/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
                            <?php } 
                            ?>
                        </label>
                    </div>
                    

        </div>
        <div class="col-md-2">
                 <?php echo !empty($arrRecord['profilePic'])?'<img class="profileImg" src="'.SITE_ROOT_URL.'/public/site_content/staff_images/200X200/'.$arrRecord['profilePic'].'"  height="200px"  />':''; ?>
            
        </div>
    </div>
        <!-- <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
      
      
        
        <tr>
            <td align="right">Staff Name:</td>
            <td align="left">
                <?php echo (!empty($arrRecord['firstName'])?$arrRecord['firstName']:'').(!empty($arrRecord['middleName'])?' '.$arrRecord['middleName']:'').(!empty($arrRecord['lastName'])?' '.$arrRecord['lastName']:''); ?>
            </td>
        </tr>
        <tr>
            <td align="right">Type:</td>
            <td align="left">
                <?php echo !empty($arrRecord['staffType'])?$arrRecord['staffType']:''; ?>
            </td>
        </tr>
        <tr>
            <td align="right">Email:</td>
            <td align="left">
                <?php echo !empty($arrRecord['email'])?$arrRecord['email']:''; ?>
            </td>
        </tr>
        <tr>
            <td align="right">Username(login):</td>
            <td align="left">
                <?php echo !empty($arrRecord['username'])?$arrRecord['username']:''; ?>
            </td>
        </tr>


        <tr>
            <td align="right">Profile Pic:</td>
            <td align="left">
                <?php echo !empty($arrRecord['profilePic'])?'<img class="profileImg" src="'.SITE_ROOT_URL.'/public/site_content/staff_images/200X200/'.$arrRecord['profilePic'].'"  height="200px" />':''; ?>
            </td>
        </tr>


        <tr>
            <td align="right">Joining Date:</td>
            <td align="left">
                <?php echo !empty($arrRecord['joiningDate'])?$arrRecord['joiningDate']:''; ?>
            </td>
        </tr>
       
        <tr>
            <td align="right">Active:</td>
            <td align="left"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></td>
        </tr>
        <tr>
            <td align="right">Designation:</td>
            <td align="left">
                <?php
                if(!empty($od)){
                    //print_r($modules);
                    $totalRow=count($od);
                    echo '<div><table class="table">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                            
                        //$inputCheckbox ='<input type="checkbox" value="'.$od[$i]['id'].'" name="odId[]" id="action'.$od[$i]['id'].'" />';
                        $inputCheckbox ='&nbsp;<label for="action'.$od[$i]['id'].'">'.$od[$i]['name'].'</label>';
                            
                        
                        echo '<td>'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
            </td>
        </tr>
      
        <tr>
            <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'staff/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/staff/listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <?php
                if(check_module_action_access($actionLists, 'staff/edit')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/staff/edit/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-primary">Edit</a>
                <?php } 
                ?>
               
            </td>
        </tr>
       
    </table> --></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

