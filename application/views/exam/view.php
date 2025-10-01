<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" method="post" class="form-horizontal" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
        
        
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Academic Year:</label><div class="col-md-8"><?php echo $arrRecord['acedemicYearName']; ?></div></div>

        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Interval Name:</label><div class="col-md-8"><?php echo $arrRecord['examIntervalName']; ?></div></div>
       
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Class:</label><div class="col-md-8"><?php echo $arrRecord['classSectionName']; ?></div></div>
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Subject:</label><div class="col-md-8"><?php echo $arrRecord['subjectName']; ?></div></div>
         <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Exam Name:</label><div class="col-md-8"><?php echo $arrRecord['name']; 
                $arrOtherAttr=array();
                if(!empty($arrRecord['examPartName']))
                    $arrOtherAttr[]='Part : '.$arrRecord['examPartName'];

                if(!empty($arrRecord['examSkillsName']))
                    $arrOtherAttr[]='Skills : '.$arrRecord['examSkillsName'];

                if(!empty($arrRecord['examAssesmentName']))
                    $arrOtherAttr[]='Assesment : '.$arrRecord['examAssesmentName'];

                if(!empty($arrOtherAttr))
                    echo '<br/>'.implode('<br/>', $arrOtherAttr);


            ?></div></div>
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Exam Marks:</label><div class="col-md-8"><?php echo $arrRecord['examMarks']; ?></div></div>
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Report Card Marks:</label><div class="col-md-8"><?php echo $arrRecord['reportCardMarks']; ?>
            </em>Report card obtained marks will be calculated on the basis of percentage.</em>
            </div></div>
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Report Card's Obtained Marks Rounding By:</label><div class="col-md-8">
                <?php
                $reportCardObtainedMarksRounding='Round';
                if($arrRecord['reportCardObtainedMarksRounding']=='1'){
                    $reportCardObtainedMarksRounding='Floor';
                }else if($arrRecord['reportCardObtainedMarksRounding']=='2'){
                    $reportCardObtainedMarksRounding='Ceil';
                }
                echo $reportCardObtainedMarksRounding;
                ?>

            </div></div>
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Passing Marks:</label><div class="col-md-8"><?php echo $arrRecord['passingMarks']; ?></div></div>

        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Exam Date:</label><div class="col-md-8"><?php echo $arrRecord['examDate']; ?></div></div>

        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Exam Order:</label><div class="col-md-8"><?php echo $arrRecord['flow']; ?></div></div>
        
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">Active:</label><div class="col-md-8"><?php if(!empty($arrRecord['isActive'])){echo 'Yes';}else{echo 'No';} ?></div></div>
      
        <div class="form-group overhidden margin-0"><label class="col-md-2 padding-0 " for="email">
                <?php
                if(check_module_action_access($actionLists, 'exam/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/exam/listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            
                <?php
                if(check_module_action_access($actionLists, 'exam/edit')){
                ?>
                 <a href="<?php echo SITE_ROOT_URL;?>/exam/edit/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
                <?php } 
                ?>
               
            </label></div></div>
       
    </div></div>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

