<?php
$this->load->view('common/header');
?>

<div id="content" ng-controller="EventController" class="card-box">
	 <?php
        $this->load->view('common/form_heading_msg');
		
	
        ?>
				<form name="uploadGallaryFrm" enctype="multipart/form-data" method="post" action="<?php echo SITE_ROOT_URL.$module_action;  ?>">
				<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

	<div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <tr>
                <td align="right">Select Class: </td>
                <td align="left">
				<select class="form-control" name="class_id" id="class_id">
                    <option value="">Select Class</option>
                    <?php
                    if (!empty($class_id)) {
                        for ($i = 0; $i < count($class_id); $i++){
                            $sel='';
                            if($arrRecord['class_id']==$class_id[$i]['id'])
                                $sel=' selected="selected"';
                            echo '<option'.$sel.' value="' . $class_id[$i]['id'] . '">' . $class_id[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
				</td>
            </tr>   
			
			<tr>
                <td align="right">Select Section:</td>
                <td align="left">
				<select class="form-control" name="sections_id" id="sections_id">
                    <option value="">Select Class</option>
                    <?php
                    if (!empty($sections_id)) {
                        for ($i = 0; $i < count($sections_id); $i++){
                            $sel='';
                            if($arrRecord['section_id']==$sections_id[$i]['id'])
                                $sel=' selected="selected"';
                            echo '<option'.$sel.' value="' . $sections_id[$i]['id'] . '">' . $sections_id[$i]['name'] . '</option>';
                        }
                            
                    }
                    ?>
                </select>
				</td>
            </tr>   
			
			
			<tr>
                <td align="right">Subject Name:</td>
                <td align="left"><input type="text" name="name" value="<?php echo !empty($arrRecord['subject_name'])?$arrRecord['subject_name']:''; ?>"></td>
            </tr>
           
           
          

             <tr>
                <td align="right">Description:</td>
                <td align="left"><textarea name="description" ><?php echo !empty($arrRecord['description'])?$arrRecord['description']:''; ?></textarea></td>
            </tr>


            <tr>
                <td align="right">Active:</td>
                <td align="left"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive']) || !isset($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></td>
            </tr>


</table></div>
<div>&nbsp;</div>

	<div id="uploadGallaryDiv">

			 <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
        
 					<tr>
	                	<td>Study Material :</td>	 
	                	<td><span class="btn btn-success fileinput-button">
						        <i class="glyphicon glyphicon-plus"></i>
						        <span>Add files...</span>
						        
						        <input id="fileupload" type="file" name="files[]" multiple>
						    </span>
						</td>
					</tr>

					<tr>
						<td></td>
						<td>
							<label class="col-md-12 padding-0 mt-9" for="email">
				<?php
                if(check_module_action_access($actionLists, 'studymaterial/listing')){
                ?>
                <a href="<?php echo SITE_ROOT_URL;?>/studymaterial/listing/" class="cancelButton btn btn-grey">Back</a>
                <?php } 
                ?><input type="submit" name="submit" class="btn btn-success" value="Submit">
			</label>
			               
						</td>
					</tr>
			</table>
	                

 		</form>
	</div>
	
   
</div>



	<?php
	

	if(!empty($arrsmRecord)){
		echo '<div class="row">';
		echo '<input type="hidden" id="study_id" name="study_id" value="'.$arrGallaryRecord[0]['eventId'].'" />';
		foreach($arrsmRecord as $arrGall){

			$imagePath='/public/site_content/'.$siteConfigName.'/syllabus/'.$arrGall['fileName'];
		?>
			<div class="col-md-55" id="gal_detail<?php echo $arrGall['id']; ?>">
				<div id="gal_cover<?php echo $arrGall['id']; ?>" class="thumbnail<?php echo !empty($arrGall['isAlbumCover'])?' albumCover':''; ?>">
					<div class="image view view-first">
						<img style="width: 100%; display: block;" src="<?php echo SITE_ROOT_URL ?>/public/site_content/<?php echo $siteConfigName; ?>/syllabus/<?php echo $arrGall['fileName']; ?>" alt="image">
						<div class="mask">
							<p id="gal_title<?php echo $arrGall['id']; ?>"><?php echo !empty($arrGall['title'])?$arrGall['title']:''; ?></p>
							<div class="tools tools-bottom">
					
								<a href="#" onclick="deleteEventGalleryPic(this)" data-value="<?php echo $arrGall['id']; ?>"><i class="fa fa-times"></i></a>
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
	
<?php
$this->load->view('common/footer');
?>


<script>
function deleteEventGalleryPic(elem)
{

	var study_mat_id = $(elem).data("value");



		$.ajax({
			  type: "GET",
			  data: {'study_mat_id':study_mat_id},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/update_study_material", 
			  success: function(result){
					
					alert("Deleted Successfully");

					
				}
			});
	   
    }
</script>
