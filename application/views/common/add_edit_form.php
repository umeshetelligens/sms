<?php
//$this->load->view($schoolTheme.'/common/add_edit_form',array('arrFormData'=>$arrFormData));
?>
<div class="box box-primary">
<div class="panel-body">
		<form name="submit" id="<?php if(isset($arrFormData['arrConfig']['id'])){echo $arrFormData['arrConfig']['id'];} ?>" method="post" action="<?php echo SITE_ROOT_URL.$arrFormData['arrConfig']['module_action']; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="inputForm">
		<?php
            $this->load->view('common/form_heading_msg');
        ?>
		
		<div class="col-md-8 padding-0">
		
		<?php
        	
        	for($i=0; $i<count($arrFormData['arrFields']); $i++){
        		$arrFields=$arrFormData['arrFields'][$i];
        		$inputType='form_'.$arrFields['type'];
        		$requiredStrik = isset($arrFields['options']['is_required'])?'<sup><i class="fa fa-asterisk text-danger"></i></sup>':'';
        		
        		?>
		<div class="form-group">
			<label class="col-md-2 text-left" for="email"><?php echo $arrFields['title'];  ?>  <?php echo $requiredStrik; ?></label>
			<div class="col-sm-9">
			  <?php
		            	if($arrFields['type']=='dropdown' || $arrFields['type']=='multiselect'){
		            		$arrFields['options']['options']           =   selected_input_options($arrFields['title'] , $arrFields['options']['options']);

		                    echo $inputType($arrFields['options']['name'],$arrFields['options']['options'],$arrFields['options']['value'],'class="form-control"');
		                }else if($arrFields['type']=='input'){
							
							$arrFields['options']['class']="form-control";
		                    echo $inputType($arrFields['options']);
		                }else if($arrFields['type']=='checkbox'){
		                	$arrFields['options']['class']="flat mt-12";
		                    echo $inputType($arrFields['options']);
		                }else if($aarrFields['type']=='date'){
		                    $arrFields['type']='input';
		                    $inputType='form_'.$arrFields['type'];
		                    echo $inputType($arrFields['options']);
		                    echo '<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars(\''.$arrFields['options']['id'].'\', \''.$arrFields['id'].'Img\')" id="'.$arrFields['options']['id'].'Img" title="click to change date" />';
		                }
		            	?>
				</div>
		  </div>
        	
        		
        		<?php

        	}
        	?>
			<div class="mt-9 col-md-9 padding-0">
					<?php
                if($backbutton){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $backbutton?>" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?>
					<input type="submit" name="submit" class="btn btn-success" value="Submit">
			</div>
			</div>
			</div>
			
	</div>
</form>
</div>
</div>

