<?php

$this->load->view('common/header');
//print_r($schoolData['school_address']);die;
?>
<div id="content" class="card-box">

<form name="submit"  enctype="multipart/form-data" id="frmEditStaff" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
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
            <td align="right">School Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
             <td align="left">
                <input type="input" name="name" value="<?php echo $schoolData['school_name'] ?>" required>
            </td>
        </tr>
		
		<tr>
            <td align="right">School Address<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
             <td align="left">
                <textarea name="address" style="margin: 0px; width: 227px; height: 113px;"  required><?php echo $schoolData['school_address'] ?></textarea>
            </td>
        </tr>
     
        <tr>
            <td align="right">Cbsc Code<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="input" class ="unum" name="cbsc_code" value="<?php echo $schoolData['cbsc_code'] ?>" required>
            </td>
        </tr>
              
        <tr>
            <td align="right">Sms Code<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="input" name="sms_code" value="<?php echo $schoolData['sms_code'] ?>" required>
            </td>
        </tr>      
      
	   <tr>
            <td align="right">Fee Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="fee_type" value="<?php echo $schoolData['fee_type'] ?>"  >
				<option value=""> Select</option>
				<option value="QUARTERLY" <?php if($schoolData['fee_type'] == 'QUARTERLY') { echo " selected = selected" ;} ?> > Quarterly </option>
				<option value="MONTHLY" <?php if($schoolData['fee_type'] == 'MONTHLY') { echo " selected = selected" ;} ?>>Monthly </option>
				</select>
            </td>
        </tr>
		
		<tr>
            <td align="right">Logo Path<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="file" name="logo_path" value="" >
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