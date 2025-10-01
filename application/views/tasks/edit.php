<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
<form action="<?php echo SITE_ROOT_URL.'/tasks/update' ?>" method="post">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

 <input type="hidden" name="id" value="<?php echo $this->uri->segment('3');?>" >
  <?php
            $this->load->view('common/form_heading_msg');
        ?>
    <div class="alert alert-error padding-0">
    <ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
    </div>
   <div class="inputForm col-md-8">
        
    
    <div class="form-group">
      <label class="col-md-2 padding-0 mt-9" for="email">Task Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
      <div class="col-sm-8">
        <input type="text" name="task_name" value="<?php echo $row['task_name'];?>" class="form-control"  required>
      </div>
    </div>
   
    <div class="form-group">
      <label class="col-md-12" for="email"></label>
        <div class="col-sm-8">
                          <a href="<?php echo SITE_ROOT_URL;?>/tasks/listing" class="cancelButton btn btn-grey">Back</a>

          <input type="submit" name="submit" class="btn btn-success" value="Submit">
      </div>
    </div>
    
    </div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

