<?php
$this->load->view('common/header');
//include 'staff_menu.php';
//include 'staff_sub_menu.php';
?>

<div id="content" class="card-box overhidden">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
                <div class="col-md-12 padding-0"><h3 class="pageHeading">Staff Experience Details</h3></div>

        <a href="javascript:void(0)" onclick="addWorkExp()" class="pull-right btn btn-success btn-right-top">Add More <i class="fa fa-plus-circle"></i></a>
        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
      
      
        
       
       <!-- <tr>
            <td align="left" colspan="2"><strong></strong></td>
            
        </tr>-->
        <tr>
                <td colspan="2" class="padding-0" id="workExp">
                    
                    <?php
                    if(!empty($arrRecords)){
                        
                        for($i=0;$i<count($arrRecords); $i++){
                            ?>
                             <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
                                <tr>
                                    <td align="right">Employer Name:</td>
                                    <td align="left" colspan="5">
                                        <?php
                                       // pr($arrRecords[$i]);
                                        ?>
                                        <input type="hidden" name="staffWorkExpId[]" value="<?php echo $arrRecords[$i]['id']; ?>">
                                        <input type="text" class="from-control" name="employerName[]" value="<?php echo $arrRecords[$i]['employerName']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right">Duration:</td>
                                    <td align="left">
                                        <select class="" name="monthFrom[]">
                                            <option value="0">Month</option>
                                            <?php
                                            if(!empty($arrMonths)){
                                               foreach($arrMonths as $k=>$v){
                                                   $sel='';
                                                   if($arrRecords[$i]['monthFrom']==$k)
                                                       $sel=' selected="selected"';
                                                   
                                                    echo '<option'.$sel.' value="'.$k.'">'.$v.'</option>';
                                               }
                                            }
                                            ?>
                                        </select>
                                        </td>
                                        <td>
                                        <select class="" name="yearFrom[]">
                                            <option value="0">Year</option>
                                            <?php
                                            if(!empty($arrYears)){
                                               for($j=1; $j<count($arrYears); $j++){
                                                   $sel='';
                                                   if($arrRecords[$i]['yearFrom']==$arrYears[$j])
                                                       $sel=' selected="selected"';
                                                   
                                                    echo '<option'.$sel.' value="'.$arrYears[$j].'">'.$arrYears[$j].'</option>';
                                               }
                                            }
                                            ?>
                                        </select>
                                       </td>
                                       <td> &nbsp;To&nbsp;</td><td>
                                        <select class="" name="monthTo[]">
                                            <option value="0">Month</option>
                                            <?php
                                            if(!empty($arrMonths)){
                                               foreach($arrMonths as $k=>$v){
                                                   $sel='';
                                                   if($arrRecords[$i]['monthTo']==$k)
                                                       $sel=' selected="selected"';
                                                   
                                                    echo '<option'.$sel.' value="'.$k.'">'.$v.'</option>';
                                               }
                                            }
                                            ?>
                                        </select>
                                        </td><td>
                                        <select class="" name="yearTo[]">
                                            <option value="0">Year</option>
                                            <?php
                                            if(!empty($arrYears)){
                                               for($j=0; $j<count($arrYears); $j++){
                                                   $sel='';
                                                   if(($arrRecords[$i]['isPresentEmployer']=='0' && $arrRecords[$i]['yearTo']==$arrYears[$j]) || ($arrRecords[$i]['isPresentEmployer']=='1' && strtolower($arrYears[$j])=='present'))
                                                       $sel=' selected="selected"';
                                                   
                                                echo '<option'.$sel.' value="'.$arrYears[$j].'">'.$arrYears[$j].'</option>';
                                               }
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right">Designation:</td>
                                    <td align="left" colspan="5">
                                        <input type="text" name="designation[]" value="<?php echo $arrRecords[$i]['designation']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right">Display Order:</td>
                                    <td align="left" colspan="5">
                                        <input type="text" name="flow[]" value="<?php echo $arrRecords[$i]['flow']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right">Job Profile:</td>
                                    <td align="left" colspan="5">
                                        <textarea name="jobProfile[]"><?php echo $arrRecords[$i]['jobProfile']; ?></textarea>
                                    </td>
                                </tr>
                            </table>
                            <?php
                        }
                    }
                    ?>
                   
                </td>
                  
        </tr>
        
        
        
    </table>
    <div class="col-xs-12 padding-0">
            <?php
            if(check_module_action_access($actionLists, 'staff/listing')){
            ?>
            <a href="<?php echo SITE_ROOT_URL;?>/staff/update_education_details/<?php echo $this->uri->segment('3');?>" class="cancelButton btn btn-grey">Back</a>
            <?php } 
            ?>
            <input type="submit" name="submit" class="btn btn-success" value="Finish" />
    </div>
</div>
</form>
    <div style="display:none">
        <select class="" name="monthSelect" id="monthSelect">
            <option value="0">Month</option>
            <?php
            if(!empty($arrMonths)){
               foreach($arrMonths as $k=>$v)
                echo '<option value="'.$k.'">'.$v.'</option>';
            }
            ?>
        </select>
        
        <select class="" name="yearFromSelect" id="yearFromSelect">
            <option value="0">Year</option>
            <?php
            if(!empty($arrYears)){
               for($i=1; $i<count($arrYears); $i++)
                echo '<option value="'.$arrYears[$i].'">'.$arrYears[$i].'</option>';
            }
            ?>
        </select>
        <select class="" name="yearToSelect" id="yearToSelect">
            <option value="0">Year</option>
            <?php
            if(!empty($arrYears)){
               for($i=0; $i<count($arrYears); $i++)
                echo '<option value="'.$arrYears[$i].'">'.$arrYears[$i].'</option>';
            }
            ?>
        </select>
    </div>
</div>
<?php
$this->load->view('common/footer');
?>

