<?php

$this->load->view('common/header');
//pr($noticeTypes);die;
?>
<div id="content" class="card-box">

<form name="submit"  enctype="multipart/form-data" id="addnotice" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12 padding-0">

		</div>
        <table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
       
                <input type="hidden" name="id" value="<?php echo $schoolData['id'] ?>" >
     
      
	   <tr>
            <td align="right">Notice Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="notice_type"  >
				<option value=""> Select Notice Type</option>
					<?php
					if (!empty($noticeTypes)) {
						for ($i = 0; $i < count($noticeTypes); $i++)
							echo '<option value="' . $noticeTypes[$i]['id'] . '">' . $noticeTypes[$i]['name'] . '</option>';
					}
					?>
				</select>
            </td>
        </tr>		
		 
		<tr>
		     <td align="right">Description<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
			 <td align="left">
				<textarea name="desc" style="margin: 0px; width: 227px; height: 113px;"  required><?php //echo $schoolData['school_address'] ?></textarea>
			 </td>
		</tr>
     
		<tr>
            <td align="right">Upload Document<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="file" name="notice_doc" value="" >
            </td>
        </tr> 
        <tr>
           
            <td align="left">
                <input type="submit" name="submit" class="btn btn-primary" value="Submit" />
                
            </td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>