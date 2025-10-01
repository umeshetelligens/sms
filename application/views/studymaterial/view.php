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
                <td align="right"> Class: </td>
                <td align="left"> <?php echo $arrRecord['class_name']; ?>
				
				</td>
            </tr>   
			
			<tr>
                <td align="right">Section:</td>
                
				  <td align="left"> <?php echo $arrRecord['section_name']; ?>
				</td>
            </tr>   
			
			
			<tr>
                <td align="right">Subject Name:</td>
                <td align="left"><?php echo $arrRecord['subject_name']; ?></td>
            </tr>
           
           
          

             <tr>
                <td align="right">Description:</td>
                <td align="left"><?php echo $arrRecord['description']; ?></td>
            </tr>


          


</table></div>
<div>&nbsp;</div>
	
	
   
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
