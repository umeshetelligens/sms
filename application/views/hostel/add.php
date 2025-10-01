<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_hostel" name="add_hostel"  enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       <tr>
            <td align="right">Hostel Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" name="name" placeholder="Hostel name" value="<?php echo !empty($arrRecord['name'])?$arrRecord['name']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>
        <tr>
            <td align="right">Address<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <textarea placeholder="Building address" name="address"  autofocus rows="4" cols="25" ><?php echo !empty($arrRecord['address'])?$arrRecord['address']:''; ?></textarea> &nbsp;
                
            </td>
        </tr>
        <tr>
            <td align="right">Hostel Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="hostel_type" class="select"> 
                    <option value="">-- Select Hostel Type --</option>
                    <option value="Boys" <?php if($arrRecord['hostel_type']=='Boys'){echo 'selected';} ?>>Boys</option>
                    <option value="Girls" <?php if($arrRecord['hostel_type']=='Girls'){echo 'selected';} ?>>Girls</option>
                    <option value="Coed" <?php if($arrRecord['hostel_type']=='Coed'){echo 'selected';} ?>>Coed</option>
                    <option value="Others" <?php if($arrRecord['hostel_type']=='Others'){echo 'selected';} ?>>Others</option>
                    <option value="All" <?php if($arrRecord['hostel_type']=='All'){echo 'selected';} ?>>All</option>

                </select>&nbsp;
                
            </td>
        </tr>        
        <tr>
            <td align="right">Number of Floors<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="number" placeholder="No. of floors in building" name="number_of_floors" value="<?php echo !empty($arrRecord['number_of_floors'])?$arrRecord['number_of_floors']:''; ?>" autofocus>&nbsp;
            </td>
        </tr>
        <tr>
            <td align="right">Incharge<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" placeholder="Building Incharge"  name="hostel_incharge" value="<?php echo !empty($arrRecord['hostel_incharge'])?$arrRecord['hostel_incharge']:''; ?>">
            </td>
        </tr>
         <tr>
            <td align="right">Mobile<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" class="unum" placeholder="Incharge Mobile No."  name="hostel_incharge_mobile_no" value="<?php echo !empty($arrRecord['hostel_incharge_mobile_no'])?$arrRecord['hostel_incharge_mobile_no']:''; ?>">
            </td>
        </tr>
       
        <tr>
            <td align="right">In time<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
               <input type="time"  name="in_time" value="<?php echo !empty($arrRecord['in_time'])?$arrRecord['in_time']:''; ?>">
            </td>
        </tr>        
         <tr>
            <td align="right">Out time<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
               <input type="time"  name="out_time" value="<?php echo !empty($arrRecord['out_time'])?$arrRecord['out_time']:''; ?>">
            </td>
        </tr>
        
        
      
        <tr>
             <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'hostel/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/hostel/listing/" class="cancelButton btn btn-dark">Back</a>
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <input type="submit" name="submit" class="btn btn-success" value="Save" />               
            </td>
        </tr>
       
    </table></div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

