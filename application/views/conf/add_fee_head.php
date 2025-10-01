    <?php
    $this->load->view('common/header');
    ?>

    <div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" id="addfeehead" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

         <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="col-md-8 padding-0">
        <table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">
            
            
             <tr>
                    <td width="140"><label>Fee Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                    <td align="left">
                        <select class="form-control" name="feeTypeId">
                            <option value="">Select Fee Type</option>
                            <?php
                            if (!empty($feeTypes)) {
                                for ($i = 0; $i < count($feeTypes); $i++)
                                    echo '<option value="' . $feeTypes[$i]['id'] . '">' . $feeTypes[$i]['name'] . '</option>';
                            }
                            ?>
                        </select>

                    </td>
                </tr> 


                <tr>
                    <td><label>Account Name:</label></td>
                    <td align="left">
                        <select class="form-control" name="accountNameId">
                            <option value="0">Select Account Name</option>
                                <?php
                                if (!empty($arrAccountName)) {
                                    for ($i = 0; $i < count($arrAccountName); $i++)
                                        echo '<option value="' . $arrAccountName[$i]['id'] . '">' . $arrAccountName[$i]['name'] . '</option>';
                                }
                                ?>
                        </select>

                    </td>
                </tr> 
            <tr>
                <td><label>Fee Head<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label></td>
                <td align="left"><input type="text" name="name" value="" class="form-control"></td>
            </tr>
            <tr>
                <td><label>Active:</label></td>
                <td align="left"><input class="flat" type="checkbox" name="isActive" value="1"></td>
            </tr>
           
            
            
           
          
            <tr>
                <td colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'conf/fee_head_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/conf/fee_head_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
<input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
            </tr>
           
        </table></div></div>
    </form>

    </div>
    </div>
    <?php
    $this->load->view('common/footer');
    ?>

