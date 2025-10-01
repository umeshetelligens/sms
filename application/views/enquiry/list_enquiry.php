<?php
$this->load->view('common/header');
?>
<style type="text/css">.margin-bottom-10{
  margin-bottom: 10px !important;
}</style>

<div id="content" class="box box-primary">
	<div class="panel-body">
	<?php
	$this->load->view('common/form_heading_msg');   
  
   ?>
    <?php 
    $this->load->view('common/search');
    ?>
   
    <div class="modal fade bs-example-modal-sm" id="orderModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm" style="width: 600px;">
                  <div class="modal-content">

                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                      </button>
                      <h4 class="modal-title" id="myModalLabel2">Remarks Detail</h4>
                    </div>
						<div id="orderDetails" class="modal-body"></div>
                    <div class="modal-footer">
                      <button type="button" name="closeModelButton" class="btn btn-default" data-dismiss="modal">Close</button>
                      
                    </div>

                  </div>
                </div>
              </div>
			  
    <div class="tableList"> 

    <table class="table table-striped table-bordered jambo_table"  id="dataTables-example" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<th><STRONG><b>#</b></STRONG></th>
	<th><STRONG><b>Enq Number</b></STRONG></th>
	<th><STRONG><b>Date</b></STRONG></th>
	<th><STRONG><b>Student Name</b></STRONG></th>
	<th><STRONG><b>Class</b></STRONG></th>
	<th><STRONG><b>Father Name</b></STRONG></th>
	<th><STRONG><b>Mother Name</b></STRONG></th>
	<th><STRONG><b>Current School</b></STRONG></th>
	<th><STRONG><b>Mode of Enquiry</b></STRONG></th>
	<th><STRONG><b>Mobile Number</b></STRONG></th>
	<th><STRONG><b>Status</b></STRONG></th>
	<th><STRONG><b>Action</b></STRONG></th>
	</tr>
	</thead>
	<?php
if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
			$counter++;
			?>
			<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>" onclick="modal_open(this)"
			  data-id="<?php echo $row['id']; ?>"   >
			 
			
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['enq_no']; ?></td>
				<td><?php echo date('d-m-Y',  strtotime($row['created'])); ?></td>
				<td><?php echo $row['student_name']; ?></td>
				<td><?php echo $row['class_name']; ?></td>
				<td><?php echo $row['f_name']; ?></td>
				<td><?php echo $row['m_name']; ?></td>
				<td><?php echo $row['cur_school']; ?></td>
				<td><?php echo $row['mode_name']; ?></td>
				<td><?php echo $row['m_number']; ?></td>
				<td><?php echo $row['status']; ?></td>
				<td><a href="" onclick="enquiry_remarks(this)"  data-value="<?php echo $row['id']; ?>"  class="btn btn-success">Add Comment</a></td>
			</tr>
			<?php
		}
		if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="6">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}
	else 
	{
        ?>
            <tr>
				<td colspan="10" align="center"  style="color:red;"><?php echo 'No records found'; ?></td>
			</tr>
            <?php
        }
	
	?>
       
    </table>

</div></div></div>
<?php
$this->load->view('common/footer');
?>

<script>
function enquiry_remarks(elem)
{

	var enq_id = $(elem).data("value");
	remark = prompt('Kindly Enter Remarks','');
	remark = remark.replace(/[^a-zA-Z ]/g, "");
	if(remark !='' && remark != null )
	{
		$.ajax({
			  type: "GET",
			  data: {'enq_id':enq_id},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/enquiry_remarks?remark="+remark, 
			  success: function(result){
					
					alert("Remark Added Successfully");

					
				}
			});
	   }
    }
</script>

<script>

function modal_open(elem)
{
		var enq_id = $(elem).data("id");
		
			$.ajax({
			  type: "GET",
			  data: {'enq_id':enq_id},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_enq_remarks", 
			  success: function(result){
					var enq_details =  JSON.parse(result);
					var j = enq_details.length;
					var i=0;
					
					var body = "<table class='table'><tr ><td>#</td><td>Date</td><td>Remarks</td><td>Given By</td></tr>" ;
					if(j>0)
					{
					for(i=0;i<j;i++)
					{
						body += "<tr class=";
						if(i%2==0)
						{
						body += "row1";
						}
						else {
							body +=  "row2";
						}
						body += "><td>"+ (i+1) +"</td> <td> "+ enq_details[i]['created']  +" </td> <td> "+ enq_details[i]['remarks']  +" </td> <td> "+ enq_details[i]['name']  +" </td>  </tr>"; 	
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
						body += "><td colspan=4 align=center  style=color:red;>No Record Found</td>  </tr>"; 	
					}
					body += "</table>";
					$("#orderModal").modal();	
					$('#orderDetails').html(body);					
				}
			});
			
		
}
  
	
	

</script>

