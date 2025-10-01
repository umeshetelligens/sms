<?php
$this->load->view('common/header_no_menu');
?>
<div id="content" class="box box-primary">
<div class="panel-body">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		
		
		
		
		
		
		
        <table class="table table-form"  align="center" cellspacing="1" cellpadding="2" border="0">
        
        
        <tr>
            <td class="padding-0"><label>Student Fee Payment ID:</label></td>
            <td align="left">
                <?php echo $arrRecord['studentFeePaymentId']; ?>
            </td>
        </tr>

        <tr>
            <td class="padding-0" width="180"><label>Fee:</label></td>
            <td align="left">
                <?php echo $arrRecord['feeHeadName']; ?>
            </td>
        </tr>
        <tr>
            <td class="padding-0"><label>Paid Amount:</label></td>
            <td align="left">
                <div class="input-group"><span class="input-group-addon">Rs.</span> <input type="text" class="form-control" name="paidAmount" value="<?php echo $arrRecord['paidAmount']; ?>"></span>
            </td>
        </tr>
        <tr>
             
            <td align="left" colspan="2" class="padding-0"><br>
                <input type="submit" name="submit" class="btn btn-success" value="Save" />
            </td>
        </tr>
       
    </table></div>
</form>

</div>
</div>

