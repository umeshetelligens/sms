<?php
$this->load->view('common/header');
include 'book_menu.php';
?>


<div id="content" class="box box-primary box-custom-0">
<div class="panel-body">   
<div class="rows">
    
          <h3 class="pageHeading padding-0">Edit Library Member </h3>
		  <div class="col-md-12">
        <form name="submit" class="form-horizontal" method="post" id="edit_library_member_frm" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


          <?php $this->load->view('common/form_heading_msg'); ?> 
           
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Name<sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <input name="name" class="form-control" type="text" id="LibraryMemberName" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>">
                  </div></div>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Registration Id <sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <input name="registration_id" class="form-control"  type="text" id="LibraryMemberRegistrationId" value="<?php echo !empty($arrRecord['registration_id'])?$arrRecord['registration_id']:''; ?>">
                  </div></div>
                <div class="form-group"><label class="col-md-2 padding-0 mt-9">Type <sup><i class="fa fa-asterisk text-danger"></i></sup></label><div class="col-md-8">
                    <select name="type" class="form-control" id="LibraryMemberType">
                      <option value="">Select</option>
                      <option value="1" <?php echo (!empty($arrRecord['type']) && $arrRecord['type']=='1')?'Selected':''; ?>>Student</option>
                      <option value="2"  <?php echo (!empty($arrRecord['type']) && $arrRecord['type']=='2')?'Selected':''; ?>>Faculty</option>
                      <option value="3" <?php echo (!empty($arrRecord['type']) && $arrRecord['type']=='3')?'Selected':''; ?>>Employee</option>
                    </select>
                </div></div>
              <div class="form-group"><label class="col-md-12 padding-0 mt-9">  
                 <a href="<?php echo SITE_ROOT_URL;?>/library/addmember" class="cancelButton btn btn-dark">Back</a>
                 <input class="btn btn-success" name="submit" type="submit" value="Submit"></label>
               </div>
               </div>
       </form>
 </div>

</div>
<?php
$this->load->view('common/footer');
?>

