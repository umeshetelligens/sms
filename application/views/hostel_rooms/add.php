<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<div id="content" class="card-box">

<form name="submit" method="post" id="hostel_room_add" name="hostel_room_add"  enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
       <tr>
            <td align="right">Hostel Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
<!--                <input type="text" name="name" placeholder="Hostel name" value="<?php echo !empty($arrRecord['Hostel']['name'])?$arrRecord['Hostel']['name']:''; ?>" autofocus disabled="disabled">&nbsp;-->
                <select name="hostel_id" id="hostel_id" onchange="lefresred(this.value);"  class="select">
                      <option value="" >-- Please Select Hostel --</option>
                    <?php foreach ($arrRecord['Hostel'] as $k=>$data){ ?>
                            <option value="<?php echo $data['id']; ?>" <?php if($arrRecord['hostel_id']==$data['id']) echo 'selected'; ?> ><?php echo $data['name']; ?></option>
                    <?php } ?>
                </select>
            </td>
        </tr>
         <tr>
            <td align="right">Floor number<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
               
               
                <select name="hostel_floor_detail_id" class="select">
                        <option value="">-- Please Select Floors --</option>
                        <?php if(!empty($arrRecord['Hostel_floors'])) {
                            foreach($arrRecord['Hostel_floors'] as $k=>$floors) {
                         ?>
                            <option value="<?php echo $floors['id'] ?>" <?php if($arrRecord['hostel_floor_detail_id']==$floors['id']) echo 'selected'; ?>><?php echo $floors['name'] ?></option>
                        <?php }
                        }
                        ?>
                        
                </select> &nbsp;
            </td>
        </tr>
<!--         <tr>
            <td align="right">Room number:</td>
            <td align="left">
                <input type="text" name="room_no" placeholder="Room number" value="<?php echo !empty($arrRecord['room_no'])?$arrRecord['room_no']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>-->
         <tr>
            <td align="right">Room name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" name="room_name" placeholder="Room name" value="<?php echo !empty($arrRecord['room_name'])?$arrRecord['room_name']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>
         <tr>
            <td align="right">Total Beds<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <select name="room_sharing_properties" id="room_sharing_properties"  class="select">
                    <option value="">-- Please Select Beds --</option>
                    <option value="1" <?php if($arrRecord['room_sharing_properties']=='Single') echo 'selected'; ?>>Single</option>
                    <option value="2" <?php if($arrRecord['room_sharing_properties']=='Double') echo 'selected'; ?>>Double</option> 
                    <option value="3" <?php if($arrRecord['room_sharing_properties']=='3 Bed') echo 'selected'; ?>>3 Bed</option> 
                    <option value="4" <?php if($arrRecord['room_sharing_properties']=='4 Bed') echo 'selected'; ?>>4 Bed</option> 
                    <option value="5" <?php if($arrRecord['room_sharing_properties']=='5 Bed') echo 'selected'; ?>>5 Bed</option> 
                    <option value="6" <?php if($arrRecord['room_sharing_properties']=='6 Bed') echo 'selected'; ?>>6 Bed</option> 
                    
                </select>                 
                
            </td>
        </tr>
         <tr>
            <td align="right">Room Type<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">                
                <select name="air_conditioned" id="air_conditioned"  class="select">
                    <option value="">-- Please Select Type --</option>
                    <option value="Yes" <?php if($arrRecord['air_conditioned']=='Yes') echo 'selected'; ?>>AC</option>
                    <option value="No" <?php if($arrRecord['air_conditioned']=='No') echo 'selected'; ?>>Non AC</option>                    
                </select>               
            </td>
        </tr>
         <tr>
            <td align="right">Room fee/year<sup><i class="fa fa-asterisk text-danger"></i></sup>:</td>
            <td align="left">
                <input type="text" class="unum" name="room_fee_per_year" placeholder="Room fee(per year)" value="<?php echo !empty($arrRecord['room_fee_per_year'])?$arrRecord['room_fee_per_year']:''; ?>" autofocus>&nbsp;
                
            </td>
        </tr>        
              

        
        
      
        <tr>
             <td align="right">
                           
                <?php
                if(check_module_action_access($actionLists, 'hostel_rooms/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/hostel_rooms/listing/" class="cancelButton btn btn-dark">Back</a>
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
<script type="text/javascript">
 function lefresred(val){
    window.location.href = '<?php echo SITE_ROOT_URL;?>/hostel_rooms/add/'+val;
 }   
 </script>
<?php
$this->load->view('common/footer');
?>

