<?php

$this->load->view('common/header');
?>

<div id="content" ng-controller="EventController" class="card-box">
	 <?php
        $this->load->view('common/form_heading_msg');
        ?>
	<div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>Event Name</td>
	<td>Event Date</td>
	<td>Active / <a class="cancelButton btn btn-primary" href="<?php echo SITE_ROOT_URL;?>/event/listing"> Back</a></td>
	
	</tr></thead>

	<tr class="row2">
				<td><?php echo $arrRecord['name']; ?></td>
				
				<td><?php echo mdate($date_string,strtotime($arrRecord['eventDate'])); ?></td>
				
				<td><?php echo !empty($arrRecord['isActive'])?'Yes':'No'; ?></td>
				
                                      
				</tr>
</table></div>
<div>&nbsp;</div>
	<div id="uploadGallaryDiv">
		<form name="uploadGallaryFrm" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action;?>">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			 <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
 					<tr>
	                	<td>Gallary Pic :</td>	 
	                	<td><span class="btn btn-success fileinput-button">
						        <i class="glyphicon glyphicon-plus"></i>
						        <span>Add files...</span>
						        <!-- The file input field used as target for the file upload widget -->
						        <input id="fileupload" type="file" name="files[]" multiple>
						    </span>
						</td>
					</tr>

					<tr>
						<td></td>
						<td>
							<input type="submit" name="submit" class="btn btn-primary" value="Save" />
			               
						</td>
					</tr>
			</table>
	                

 		</form>
	</div>
	
	<?php
	if(!empty($arrGallaryRecord)){
		echo '<div class="row">';
		echo '<input type="hidden" id="eventId" name="eventId" value="'.$arrGallaryRecord[0]['eventId'].'" />';
		foreach($arrGallaryRecord as $arrGall){

			$imagePath='/public/site_content/'.$siteConfigName.'/event_gallery/'.$arrGall['fileName'];
		?>
			<div class="col-md-55" id="gal_detail<?php echo $arrGall['id']; ?>">
				<div id="gal_cover<?php echo $arrGall['id']; ?>" class="thumbnail<?php echo !empty($arrGall['isAlbumCover'])?' albumCover':''; ?>">
					<div class="image view view-first">
						<img style="width: 100%; display: block;" src= "<?php echo SITE_ROOT_URL ?>/public/site_content/<?php echo $siteConfigName; ?>/event_gallery/<?php echo $arrGall['fileName']; ?>" alt="image">
						<div class="mask">
							<p id="gal_title<?php echo $arrGall['id']; ?>"><?php echo !empty($arrGall['title'])?$arrGall['title']:''; ?></p>
							<div class="tools tools-bottom">
								<!--<a href="#" data-toggle="modal" data-target=".bs-example-modal-sm-<?php echo $arrGall['id']; ?>"><i class="fa fa-pencil"></i></a>-->
								<a href="#" onclick="deleteEventGalleryPic1(<?php echo $arrGall['id']; ?>)"><i class="fa fa-times"></i></a>
							</div>
						</div>
					</div>
					<div class="caption">						
						<p id="gal_des<?php echo $arrGall['id']; ?>"><?php echo !empty($arrGall['description'])?$arrGall['description']:''; ?></p>
					</div>
				</div>


				<div class="modal fade bs-example-modal-sm-<?php echo $arrGall['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">

                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                          </button>
                          <h4 class="modal-title" id="myModalLabel2">Event Gallery Pic</h4>
                        </div>
                        <div class="modal-body">
                          <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        					<tr>
        						<td>Picture :</td>
        						<td>
        							<img src="<?php echo $imagePath; ?>" width="100px" />
        						</td>
        					</tr>

        					<tr>
        						<td>Title :</td>
        						<td>
        							
        							
        							<input type="text" id="title<?php echo $arrGall['id']; ?>" name="title<?php echo $arrGall['id']; ?>" value="<?php echo !empty($arrGall['title'])?$arrGall['title']:''; ?>" />
        						</td>
        					</tr>

        					<tr>
        						<td>Order :</td>
        						<td>
        							
        							<input type="text" id="flow<?php echo $arrGall['id']; ?>" name="flow<?php echo $arrGall['id']; ?>" value="<?php echo !empty($arrGall['flow'])?$arrGall['flow']:'0'; ?>" />
        						</td>
        					</tr>

        					<tr>
        						<td>Decription :</td>
        						<td>
        							<textarea width="100px" id="description<?php echo $arrGall['id']; ?>" name="description<?php echo $arrGall['id']; ?>"><?php echo !empty($arrGall['description'])?$arrGall['description']:''; ?></textarea>
        						</td>
        					</tr>

        					<tr>
        						<td>Cover Pic :</td>
        						<td>
        							<input type="checkbox" <?php echo !empty($arrGall['isAlbumCover'])?' checked="checked"':''; ?> value="1" name="isAlbumCover<?php echo $arrGall['id']; ?>" id="isAlbumCover<?php echo $arrGall['id']; ?>" />
        						</td>
        					</tr>

        				  </table>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                          <button ng-click="saveEventGalleryPic(<?php echo $arrGall['id']; ?>)" type="button" class="btn btn-primary">Save changes</button>
                        </div>

                      </div>
                    </div>
                  </div>
		
			</div>
		<?php
		}

		?>
		<?php
		echo '</div>';
	}

	?>

   
</div>
<?php
$this->load->view('common/footer');
?>

<script>

function deleteEventGalleryPic1(pic_id)
{
	$.ajax({
		data: {'pic_id':pic_id},
        url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/update_site_event_gallery", 
        type: "GET",
        dataType: "html",
		success: function(data) {
			alert("Updated Sucessfully");
			 location.reload();
		}
    });
}
</script>


