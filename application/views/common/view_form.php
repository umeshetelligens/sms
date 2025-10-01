<?php
//$this->load->view($schoolTheme.'/common/add_edit_form',array('arrFormData'=>$arrFormData));
?>
<div id="content" class="card-box">
<div class="inputForm">
		<?php
            $this->load->view('common/form_heading_msg');
        ?>
		
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
        	<?php
        	for($i=0; $i<count($arrFormData['arrFields']); $i++){
        		$arrFields=$arrFormData['arrFields'][$i];
        		
        		?>
        		<tr>
		            <td align="left" class="padding-0" style="width:200px;"><label><?php echo $arrFields['title']; ?>:</label></td>
		            <td align="left" class="padding-0">
		               <?php 
		               if(!empty($arrFields['options']['type'])){
		               		if($arrFields['options']['type']=='checkbox'){
		               			$arrFields['options']['value']=empty($arrFields['options']['value'])?'No':'Yes';
		               		}
		               }
		               echo $arrFields['options']['value']; 

		               ?>
		            </td>
		        </tr>

        		<?php

        	}
        	?>
        	<tr>
	           <td align="left" colspan="2" class="padding-0"><br>
	                <?php
	                $cancelLink=trim($arrFormData['arrConfig']['cancel_link'],'/');
	                if(check_module_action_access($actionLists, $cancelLink)){
	                ?>
	                <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $cancelLink; ?>/" class="cancelButton btn btn-grey">Back</a>
	                <?php } 
	                ?>
					<?php
	                $editLink=trim($arrFormData['arrConfig']['edit_link'],'/');
	                $editId=trim($arrFormData['arrConfig']['edit_id'],'/');
	                if(check_module_action_access($actionLists, $editLink)){
	                ?>
	                <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $editLink.'/'.$editId; ?>" class="editButton  btn btn-success">Edit</a>
					<?php } ?>
	            </td>
	        </tr>

        </table>
	</div>
</form>
</div>