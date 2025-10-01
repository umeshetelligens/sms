<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<div id="content" class="card-box">

<form name="submit" method="post" id="add_hostel_floor" name="add_hostel_floor" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       <tr>
            <td align="right">Hostel Name:</td>
            <td align="left">
                <input type="text" name="name" placeholder="Hostel name" value="<?php echo !empty($arrRecord['Hostel']['name'])?$arrRecord['Hostel']['name']:''; ?>" autofocus disabled="disabled">&nbsp;
                
            </td>
        </tr>
         <tr>
            <td align="right">Floor number<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">              
                <select name="floor_number" class="select">
                        <option value="" selected="selected">--Please Select Floors--</option>
                        <?php if(!empty($arrRecord['Hostel']['number_of_floors'])) {
                            for($i=0;$i<=$arrRecord['Hostel']['number_of_floors'];$i++) {
                         ?>
                            <option <?php if($arrRecord['floor_number']==$i) echo 'selected'; ?> value="<?php echo $i ?>"><?php echo $i; ?></option>
                        <?php }
                        }
                        ?>
                        
                </select> &nbsp;
            </td>
        </tr>
<!--         <tr>
            <td align="right">Floor name:</td>
            <td align="left">
                <input type="text" name="floor_name" placeholder="Floor name" value="<?php echo !empty($arrRecord['floor_name'])?$arrRecord['floor_name']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>-->
         <tr>
            <td align="right">Number of rooms<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" class="unum" name="no_of_rooms_on_floor" placeholder="No of rooms on the floor" value="<?php echo !empty($arrRecord['no_of_rooms_on_floor'])?$arrRecord['no_of_rooms_on_floor']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>
              

        
        
      
        <tr>
             <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'hostel/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/hostel/manage_floors/<?php echo $this->uri->segment('3')?>" class="cancelButton btn btn-dark">Back</a>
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

