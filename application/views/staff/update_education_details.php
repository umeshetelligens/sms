<?php
$this->load->view('common/header');
//include 'staff_menu.php';
//include 'staff_sub_menu.php';
?>

<div id="content" class="card-box">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
                <div class="col-md-12 padding-0"><h3 class="pageHeading">Staff Educational Details</h3></div>

        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
       

       <?php
        
        if($educationCategory){
            for($i=0;$i<count($educationCategory); $i++){
                ?>
                <tr>
                    <td align="left" colspan="2"><strong><?php echo $educationCategory[$i]['name']; ?>:</strong>&nbsp;&nbsp;<a class="pull-right" href="javascript:void(0)" onclick="addEducation('educationCategory<?php echo $educationCategory[$i]['id']; ?>')"><i class="fa fa-plus-circle f-size-20"></i></a></td>

                </tr>
               <tr>
                    <td colspan="2" class="padding-0" id="educationCategory<?php echo $educationCategory[$i]['id']; ?>">
                    
                    <?php
                    if(isset($arrStaffEducationData[$educationCategory[$i]['id']])){
                        $arrItems=$arrEducations[$educationCategory[$i]['id']];
                        $arrEducationData=$arrStaffEducationData[$educationCategory[$i]['id']];
                        
                        for($j=0;$j<count($arrEducationData);$j++){
                            ?>

                            <div class="panel panel-default">
                                    <div class="panel-body">
                                         <table class="table border-0 table-form" align="center" cellspacing="1" cellpadding="2" border="0">
                                <tr><td align="right"><?php echo $educationCategory[$i]['name']; ?>:</td>
                                    <td align="left">
                                        <input type="hidden" name="staffEducationId[]" value="<?php echo $arrEducationData[$j]['id'] ?>" />
                                        <select class="form-control" name="educationId[]">
                                             <option value="0">Select</option>
                                                <?php
                                                if(!empty($arrItems)){
                                                   for($k=0; $k<count($arrItems); $k++){
                                                       $sel='';
                                                       if($arrItems[$k]['id']==$arrEducationData[$j]['educationId'])
                                                           $sel=' selected="selected"';
                                                       
                                                       echo '<option'.$sel.' value="'.$arrItems[$k]['id'].'">'.$arrItems[$k]['name'].'</option>';
                                                   }
                                                    
                                                }
                                                ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr><td align="right">Education Medium:</td>
                                    <td align="left">
                                        <select class="form-control" name="educationMediumId[]">
                                            <option value="0">Select Education Medium</option>
                                            <?php
                                            if(!empty($educationMedium)){
                                                for($k=0; $k<count($educationMedium); $k++){
                                                       $sel='';
                                                       if($educationMedium[$k]['id']==$arrEducationData[$j]['educationMediumId'])
                                                           $sel=' selected="selected"';
                                                       
                                                       echo '<option'.$sel.' value="'.$educationMedium[$k]['id'].'">'.$educationMedium[$k]['name'].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr><td align="right">Specialization:</td>
                                    <td align="left">
                                        <input type="text" class="form-control" name="educationSpecialization[]" value="<?php echo $arrEducationData[$j]['educationSpecialization']; ?>">
                                    </td>
                                </tr>
                                <tr><td align="right">University/Boards:</td>
                                    <td align="left">
                                        <input type="text" class="form-control" name="educationUniversity[]" value="<?php echo $arrEducationData[$j]['educationUniversity']; ?>">
                                    </td>
                                </tr>
                                <tr><td align="right">Display Order:</td>
                                    <td align="left">
                                        <input type="text" class="form-control" name="flow[]" value="<?php echo $arrEducationData[$j]['flow']; ?>">
                                    </td>
                                </tr>
                                <tr><td align="right">Passing Year:</td>
                                    <td align="left">
                                        <select class="form-control"  name="passingYear[]">
                                            <option value="0">Select Passing year</option>
                                            <?php
                                            if(!empty($passingYears)){
                                                for($k=0; $k<count($passingYears); $k++){
                                                       $sel='';
                                                       if($passingYears[$k]['id']==$arrEducationData[$j]['passingYear'])
                                                           $sel=' selected="selected"';
                                                       
                                                       echo '<option'.$sel.' value="'.$passingYears[$k].'">'.$passingYears[$k].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                                    </div>
                            </div>


                           
                            <?php
                        }
                        ?>
                        
                        <?php
                    }
                    ?>
                    </td>

                </tr>
                <?php
            }
        }
        ?>
        <tr>
            <td align="left" colspan="2">
                <h4>Subject Specialization:</h4>
                <?php
                if(!empty($subjects)){
                    //print_r($modules);
                    $totalRow=count($subjects);
                    echo '<div><table class="table table-form">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                        
                        $checked='';
                        if(!empty($subjects[$i]['subjectId']))
                            $checked=' checked="checked"';
                            
                        $inputCheckbox ='<input '.$checked.' class="flat"  type="checkbox" value="'.$subjects[$i]['id'].'" name="subjectId[]" id="action'.$subjects[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$subjects[$i]['id'].'">'.$subjects[$i]['name'].'</label>';
                            
                        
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
                <a href="<?php echo SITE_ROOT_URL;?>/staff/update_personal_details/<?php echo $this->uri->segment('3');?>" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
                <input type="submit" name="goToNext" class="btn btn-success" value="Save & Continue" />
            </td>
        </tr>
       
    </table></div>
</form>
    <div style="display:none">
        
        <?php
        if($educationCategory){
            for($i=0;$i<count($educationCategory); $i++){
                if(isset($arrEducations[$educationCategory[$i]['id']])){
                    
                    $arrItems=$arrEducations[$educationCategory[$i]['id']];
                    ?>
                    <input type="hidden" name="educationCategory<?php echo $educationCategory[$i]['id']; ?>name" value="<?php echo $educationCategory[$i]['name']; ?>" id="educationCategory<?php echo $educationCategory[$i]['id']; ?>name" />
                    <select class="form-control" name="educationCategory<?php echo $educationCategory[$i]['id']; ?>Select" id="educationCategory<?php echo $educationCategory[$i]['id']; ?>Select">
                        <option value="0">Select</option>
                        <?php
                        if(!empty($arrItems)){
                           for($j=0; $j<count($arrItems); $j++)
                            echo '<option value="'.$arrItems[$j]['id'].'">'.$arrItems[$j]['name'].'</option>';
                        }
                        ?>
                    </select>
                    <?php
                }
            }
        }
        ?>
        
        <select class="form-control" name="educationMediumIdSelect" id="educationMediumIdSelect">
            <option value="0">Select Education Medium</option>
            <?php
            if(!empty($educationMedium)){
               for($i=0; $i<count($educationMedium); $i++)
                echo '<option value="'.$educationMedium[$i]['id'].'">'.$educationMedium[$i]['name'].'</option>';
            }
            ?>
        </select>
        
        <select class="form-control" name="passingYearSelect" id="passingYearSelect">
                        <option value="0">Passing year</option>
                        <?php
                        if(!empty($passingYears)){
                           for($i=0; $i<count($passingYears); $i++)
                            echo '<option value="'.$passingYears[$i].'">'.$passingYears[$i].'</option>';
                        }
                        ?>
        </select>
    </div>
    
</div>
<?php
$this->load->view('common/footer');
?>

