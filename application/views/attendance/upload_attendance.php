<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
    <form name="submit" method="post" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
    
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
            <tr>
              
                <td align="right">Select Date:</td>
                <td align="left">
                  <input type="text" required  name="date_from" id="date_from" value ="<?php if ($this->data['date_from']!= null) { echo $this->data['date_from']; } ?>" >
                    <span ><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('date_from', 'date_from')" id="date_from" title="click to change date" /></span>
                </td>
            </tr>
          
             <tr>
                <td align="right">Upload Txt File:</td>
                <td align="left">
                    <input type="file" name="staffCsvFile" size="20" required />
                </td>
            </tr>




            <tr>
                <td align="right"></td>
                <td align="left"><input type="submit" name="attendanceSubmit" class="btn btn-success" value="Submit">
                 
                 

                </td>
            </tr>

        </table>
    
    </div>



    
    
    
       
  </form>
</div>


<?php
$this->load->view('common/footer');
?>

