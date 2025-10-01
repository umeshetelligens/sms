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
             <div class="form-group"><label class="col-md-2 padding-0">Name:</label><div class="col-md-8">
                    <?php echo $arrRecord['name']; ?>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0">Academic Year:</label><div class="col-md-8">
                   <?php echo $arrRecord['acedemicYearName']; ?>

                </div></div> 

            <div class="form-group"><label class="col-md-2 padding-0">Class:</label><div class="col-md-8">
                <?php echo $arrRecord['classSectionName']; ?>

                </div></div> 
            <div class="form-group"><label class="col-md-2 padding-0">Subject:</label><div class="col-md-8">
                    <?php echo $arrRecord['subjectName']; ?>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0">Staff:</label><div class="col-md-8">
                    <?php echo $arrRecord['staffFirstName'].'('.$arrRecord['email'].')'; ?>

                </div></div> 
          
             <div class="form-group"><label class="col-md-2 padding-0">Topic:</label><div class="col-md-8"><?php echo $arrRecord['topic']; ?></div></div>
            <div class="form-group"><label class="col-md-2 padding-0">Description:</label><div class="col-md-8">
                    <?php echo $arrRecord['description']; ?>

                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0">Max Marks:</label><div class="col-md-8"><?php echo $arrRecord['maxMarks']; ?>
               
                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0">Passing Marks:</label><div class="col-md-8">
                    <?php echo $arrRecord['passingMarks']; ?>
                   
            </div>
			</div>
           
            <div class="form-group"><label class="col-md-2 padding-0">Submission Start Date:</label><div class="col-md-8">

                    <?php echo date('Y-m-d',strtotime($arrRecord['submissionStartDate'])); ?>
                </div></div>

            <div class="form-group"><label class="col-md-2 padding-0">Submission End Date:</label><div class="col-md-8"><?php echo date('Y-m-d',strtotime($arrRecord['submissionEndDate'])); ?></div></div>
            

            <div class="form-group"><label class="col-md-2 padding-0">Active:</label><div class="col-md-8"><?php if(!empty($arrRecord['isActive'])){echo 'Active';}else{echo 'In-Active';} ?>
            </div></div>





            <div class="form-group"><label class="col-md-2 padding-0">
                    <?php
                    if(check_module_action_access($actionLists, 'assignment/assignment_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/assignment/assignment_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>

                    <?php
                    if(check_module_action_access($actionLists, 'assignment/edit_assignment')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/assignment/edit_assignment/<?php echo $arrRecord['id']; ?>" class="editButton btn btn-success">Edit</a>
                    <?php } 
                    ?>
                </label></div>

        </div></div>
    </form>
    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

