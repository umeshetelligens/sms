<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
		
		
           <form name="save_notification" id="save_notification" method="POST" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		   
		   <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

            <tr>
                
                <td align="right" width="20%">Class/Section<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td align="left">
                   <select class="form-control form-control-auto" style="min-width:150px" name="cs_ids[]" id="cs_ids" multiple="multiple" >
                  
                            <?php
                            if (!empty($classSection)) {
                                for ($i = 0; $i < count($classSection); $i++){
                                    $sel='';
                                            if(!empty($arrRecord['classSectionId']) && in_array($classSection[$i]['id'], $arrRecord['classSectionId']))
                                                $sel=" selected='selected'";
                                    echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                                }
                                    
                            }
                            ?>
                    </select>

                </td>
                <td align="right" width="20%">Template<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td>
                                <select onchange="notificationTemplateChange()" id="objTemplateName" name="templateId" class="templates form-control form-control-auto" >
                                    <option value="0">Please Select Template</option>
                                    <?php
                                    if (!empty($templates)) {
                                        for ($i = 0; $i < count($templates); $i++){
                                            $sel='';
                                            if(!empty($arrRecord['templateId']) && $arrRecord['templateId']==$templates[$i]['id'])
                                                $sel=" selected='selected'";
                                            echo '<option'.$sel.' value="' . $templates[$i]['id'] . '">' . $templates[$i]['name'] . '</option>';
                                        }
                                            
                                    }
                                    ?>
                                </select>
                            </td>
                 <td align="right" width="20%">
				  
				 <input type="submit" name="submit" value="Submit" class="btn btn-success">
				 <a href="<?php echo SITE_ROOT_URL;?>/notification/add_notification/" class="cancelButton btn btn-grey">Back</a>
				 </td>
            </tr> 
        </form>





           <!-- <tr>
                <td align="right" colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'notification/notification_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/notification/notification_listing/" class="cancelButton btn btn-dark">Back</a>
                    <?php } 
                    ?>

                </td>
                <td align="left" colspan="2"><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>-->

        </table>
		
		<?php 
	
		if(!empty($template_message['content'])) { ?>
		 <form name="save_notification" method="POST" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		 	   
		   <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
 <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
                
                <td align="left">Message<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td colspan="2"  width="40%"><input type="hidden" name="template_id" value = "<?php echo $template_message['id']; ?>" > <textarea name="message_text" id="message_text" style="width:100%;height:150px; background:#F7F7F7; " placeholder="Write Your Message Here" ><?php echo $template_message['content']; ?></textarea></td>
                
			<td align="left">Sender ID<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
                <td>
                                <select id="sender_id" name="sender_id" class="templates form-control form-control-auto" >
                                    <option value="0">Sender</option>
                                    <?php
                                    if (!empty($sender_list)) {
                                        foreach($sender_list as $staff){
                                            $sel='';
                                            if(!empty($arrRecord['sender_id']) && $arrRecord['sender_id']==$staff['id'])
                                                $sel=" selected='selected'";
                                            echo '<option'.$sel.' value="' . $staff['id'] . '">' . $staff['staff_name'] . '</option>';
                                        }
                                            
                                    }
                                    ?>
                                </select>
                            </td>
                
			</tr>
       
</table>


<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
		<tr>
			<th>#</th>
			<th>Student Name</th>
			<th>Father Name</th>
			<th>Class</th>
			<th>Section</th>
			<th>Phone Number</th>
			<th><label id="selectAllLabel">
                <input type="checkbox" id="check-all" checked="checked" name="check-all" onclick="check_uncheck_checkbox(this.checked);" class="flat selectAll" value="1" /> All</label></th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if(!empty($student_list)) {
				$i=1;
			foreach($student_list as $sl)
			{?>
				<tr>
					<td><?php echo $i++; ?></td>
					<td><?php echo $sl['student_name']; ?><input type="hidden" name="student_name[<?php echo $sl['id']?>]" value = "<?php echo $sl['student_name']; ?>" ></td>
					<td><?php echo $sl['father_name']; ?></td>
					<td><?php echo $sl['className']; ?></td>
					<td><?php echo $sl['classSectionName']; ?></td>
					<td><?php echo $sl['permanentAddressMobileNumber']; ?></td>
					<td><input class="flat checkedClass" type="checkbox" checked="checked" name="sid[]" value="<?php echo $sl['id']; ?>" /></td>
					
				</tr>
			<?php } }
		?>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="7" align="right"> <input type="submit" name="submit1" value="Save" class="btn btn-success"> </td>
		</tr>
	</tfoot>
	
</table>
  </form>
		<?php } ?>
    </div>

    </div>
<?php
$this->load->view('common/footer');
?>

