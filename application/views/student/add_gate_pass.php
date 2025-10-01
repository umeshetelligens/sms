<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
?>

<div id="content" class="box box-primary box-custom-0">
	<div class="panel">
<div class="panel-body">
<form name="submit" id="add_gate_pass" class="form-horizontal" method="post"  enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">

<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">


   
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		 <div class="inputForm col-xs-12">
		<div class="form-group">
		<div  class="col-md-9" id="colmd4">
		
		
			<script type="text/javascript" src="<?php echo SITE_ROOT_URL ?>/public/js/webcam.js"></script>
				<script language="JavaScript">
					document.write( webcam.get_html(320, 240) );
			</script>

		<form>
		<input type=button value="Take Snapshot" onClick="take_snapshot()">&nbsp;&nbsp;&nbsp;&nbsp;<a href="https://get.adobe.com/flashplayer/" target="_blank">Download Flash Player</a>
		</form>
		
		<div id="upload_results" style="background-color:#eee;"></div>
		<hr>
		<div id="divmsg"></div>
		</div>	
		</div>
		
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Guardian Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
			
				<input type="hidden" name='pic' id='pic'>
				<input type="text" class="form-control" name="gardien_name" value="<?php echo $arrRecord['gardien_name']; ?>" placeholder="Guardian Name">
			</div>
		</div>
		
		
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Contact No.<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" class="form-control" name="contact_no" value="<?php echo !empty($arrRecord['contact_no'])?$arrRecord['contact_no']:''; ?>" placeholder=" Contact number">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Address<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" class="form-control" name="address" value="<?php echo !empty($arrRecord['address'])?$arrRecord['address']:''; ?>" placeholder="Address">
			</div>
		</div>
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Relationship<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
			<div class="col-sm-8">
				<input type="text" class="form-control" name="relationship" value="<?php echo !empty($arrRecord['relationship'])?$arrRecord['relationship']:''; ?>" placeholder="Relationship">
			</div>
		</div>
	
		<div class="form-group">
			<label class="col-md-2 padding-0 mt-9" for="email">Active :</label>
			<div class="col-sm-8">
				  <input class="flat" type="checkbox" <?php echo (!isset($arrRecord['isActive']) || !empty($arrRecord['isActive']))?' checked="checked"':''; ?> name="isActive" value="1">
			</div>
		</div>
		<div class="form-group">
			
			<div class="col-sm-8 mt-9">
				 <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                &nbsp;&nbsp;
               
			</div>
		</div>
		
		
		
		
		
		
	</div>
</form>
</div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>



<script>
function get_detail_eng (elem)
{
	var enq_id = $(elem).data("id");
	
	$('#orderModal').modal('toggle');
			$.ajax({
			  type: "GET",
			  data: {'enq_id':enq_id},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_enq_details", 
			  success: function(result){
					var enq_details =  JSON.parse(result);
					console.log(enq_details);		
					
					$("input[name='firstName']").val(enq_details[0]['student_name']);
					$("select[name='classSectionId']").val(enq_details[0]['class_id']+"-1");
					$("select[name='academicYearId']").val(enq_details[0]['academicYearId']);
					$("input[name='enq_no_id']").val(enq_details[0]['id']);
				}
			});
	
}
function modal_open()
{
		
		
			$.ajax({
			  type: "GET",
			  
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_enq_detail", 
			  success: function(result){
					var enq_details =  JSON.parse(result);
					var j = enq_details.length;
					var i=0;
					
					var body = "<table class='table'><tr ><td>#</td><td>Enq No</td><td>Name</td><td>Father Name</td><td>Mobile No</td></tr>" ;
					if(j>0)
					{
					for(i=0;i<j;i++)
					{
						body += "<tr   onclick='get_detail_eng(this)' data-id="+ enq_details[i]['id'] +"  class=";
						if(i%2==0)
						{
						body += "row1";
						}
						else {
							body +=  "row2";
						}
						body += "><td>"+ (i+1) +"</td> <td> "+ enq_details[i]['enq_no']  +" </td> <td> "+ enq_details[i]['student_name']  +" </td> <td> "+ enq_details[i]['f_name']  +" </td> <td> "+ enq_details[i]['m_number']  +" </td>  </tr>"; 	
					}	
					}
					else
					{
						body += "<tr class=";
						if(i%2==0)
						{
						body += "row1";
						}
						else {
							body +=  "row2";
						}
						body += "><td colspan=5 align=center  style=color:red;>No Record Found</td>  </tr>"; 	
					}
					body += "</table>";
					$("#orderModal").modal();	
					$('#orderDetails').html(body);					
				}
			});
			
		
}
  
	
	

</script>

<script language="JavaScript">
		webcam.set_api_url( '<?php echo SITE_ROOT_URL ?>/sms_ajax/save_image_from_webcam' );
		webcam.set_quality( 100 ); // JPEG quality (1 - 100)
		webcam.set_shutter_sound( false ); // play shutter click sound
		webcam.set_hook( 'onComplete', 'my_completion_handler' );

		function take_snapshot(){
			// take snapshot and upload to server
			document.getElementById('upload_results').innerHTML = '<img src="img/update.gif">';
			webcam.snap();
		}

		function my_completion_handler(msg) {
			debugger;
			// extract URL out of PHP output
			if (msg.match(/jpg/gi)) {
				// show JPEG image in page
				document.getElementById('upload_results').innerHTML ='<h4>Picture Taken!</h4>';
				document.getElementById('pic').value = msg;
				document.getElementById('cap_image').innerHTML = "<img src='public/images/upload/"+msg+"' style='width: 122px;'>";
				// reset camera for another shot
				webcam.reset();
			}
			else {alert("PHP Error: " + msg);
		}
		}
	</script>


