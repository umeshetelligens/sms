<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<div id="content" class="card-box">


    <div class="inputForm">
        
        <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
            <tr>
            <td align="right">Room No:</td>
            <td align="left">
            <?php echo $data_records['room_no'];  ?>
                
             
            </td>
        </tr>
        <tr>
            <td align="right">Sharing:</td>
            <td align="left">
            <?php echo $data_records['room_sharing_properties'];  ?>
                
             
            </td>
        </tr>
        <tr>
            <td align="right">A/C:</td>
            <td align="left">
            <?php echo $data_records['air_conditioned']=='Yes'?'Yes':'No';  ?>
                
             
            </td>
        </tr>        
        
       <tr>
            <td align="right">Bed No:</td>
            <td align="left">
            <?php echo $data_records['bed_no'];  ?>
                
             
            </td>
        </tr>
         <tr>
            <td align="right">Alloted to:</td>
            <td align="left">              
                <?php echo $data_records['alloted_to'];  ?>
            </td>
        </tr>

        <tr id="student_tr">
            <td align="right">Person name:</td>
            <td align="left">
                    <?php echo $data_records['person_name'];  ?>          
            </td>
        </tr>
               
        
        
         
         <tr>
            <td align="right">Joining date:</td>
            <td align="left">                
                     <?php echo $data_records['joining_date'];  ?>  
            </td>
        </tr>
         <tr>
            <td align="right">Leaving date:</td>
            <td align="left">                
                 <?php echo $data_records['leaving_date'];  ?>  
            </td>
        </tr>     
         <tr>
            <td align="right">Room fee:</td>
            <td align="left">                
                <?php echo $data_records['room_fee_per_year'];  ?>  
            </td>
        </tr>         
                
              

        
        
      
        <tr>
             <td align="right">
                <?php
                if(check_module_action_access($actionLists, 'hostel_room_allotment/listing')){
                ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/hostel_room_allotment/listing" class="cancelButton btn btn-dark">Back</a>
                   
                <?php } 
                ?>
                
            </td>
            <td align="left">
                <a href="<?php echo SITE_ROOT_URL;?>/hostel_room_allotment/delete/<?php echo $data_records['room_allotment_id'];  ?> " class="cancelButton btn btn-dark" onclick="confirm('Are you sure to delete this record ?');">Delete</a>      
            </td>
        </tr>
       
    </table></div>


</div>

<?php
$this->load->view('common/footer');
?>

