<?php
$this->load->view('common/header');
include 'book_menu.php';

?>

<div id="content" class="box box-primary">
	<div class="panel-body">

<form name="submit" id="add_module" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

 <?php
 
 
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="alert alert-error">
		<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
     <div class="inputForm col-md-8">
       
		
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Rack Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" name="name" class="form-control">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Almirah:</label>
			<div class="col-sm-8">
				<?php
                if(!empty($almirah)){
                    //print_r($modules);
                    $totalRow=count($almirah);
                    echo '<div><table class="table">';
                    for($i=0; $i<($totalRow); $i++){
                        
                        if($i==0){
                            echo '<tr>';
                        }else if($i%3==0){
                            echo '</tr><tr>';
                        }
                           if($i==0){
                                echo '<div><input type="checkbox"  onClick="check_uncheck_checkbox(this.checked);" class="selectAll"/> Select All<table class="table my-table-0">';
                            }

                        $inputCheckbox ='<input class="flat checkedClass" type="checkbox" value="'.$almirah[$i]['id'].'" name="almirah_id[]" id="action'.$almirah[$i]['id'].'" />';
                        $inputCheckbox .='&nbsp;<label for="action'.$almirah[$i]['id'].'">'.$almirah[$i]['name'].'</label>';
                            
                        
                        echo '<td class="padding-0">'.$inputCheckbox.'</td>';
                            
                          
                    }
                    echo '</tr></table></div>';
                    
                }
                ?>
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Active:</label>
			<div class="col-sm-8 mt-9">
				<input class="flat" type="checkbox" name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-12 padding-0 mt-9" for="email">
				
                <a href="<?php echo SITE_ROOT_URL;?>/book/rack" class="cancelButton btn btn-grey">Back</a>
               
                <input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
		</div>
		
		
		
        </div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>
<script type="text/javascript">
</script>

