<?php
$this->load->view('common/header');
include 'book_menu.php';
?>
<style type="text/css"> .required:after {content: " *";color: red;font-weight: bolder;font-size: 20px;}
</style>
<div id="content" class="box box-primary box-custom-0">
<div class="panel-body">   

  <div class="rows panel panel-default">
    <div class="panel-body well">
          <h3 class="pageHeading">Add Library Member </h3>
        <form name="submit" method="post"  class="form-horizontal" id="add_library_member_frm" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


          <?php $this->load->view('common/form_heading_msg'); ?> 

          <div class="col-md-12">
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
                 <input class="btn btn-success" name="submit" type="submit" value="Submit"></label></div>
                  
         </div>
       </form>
   </div>
   <div class="col-md-12">
          <h3 class="pageHeading">All Library Members </h3>

        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0" id="library-member-list">
      <thead>
        <tr class="headrow">
          <th>S.N.</th>
          <th>Member Id</th>
          <th>Registration Id</th>
          <th>Name</th>
          <th>Type</th>
          <th width="200px">Action</th>      
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    </div>
 </div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
 
var table;
 
$(document).ready(function() {
 
    //datatables
    table = $('#library-member-list').DataTable({ 
 
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
 
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo site_url('library/getlibrarymember')?>",
            "type": "POST"
        },
 
        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ 0,5], //first column / numbering column
            "orderable": false, //set not orderable
        },
        ],
 
    });
 
});
</script>
