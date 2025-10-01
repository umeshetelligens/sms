<?php
$this->load->view('common/header');
include 'book_menu.php';
?>
<style type="text/css">
 .required:after {content: " *";color: red;font-weight: bolder;font-size: 20px;}
 .form-horizontal .form-control{ color: #565656 !important;}
</style>
<div id="content" class="box box-primary box-custom-0">
<div class="panel-body">   

  <form name="submit" method="post" class="form-horizontal" id="add_almirah_frm" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
      <?php $this->load->view('common/form_heading_msg'); ?> 

      <div class="box-bodys">

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Almirah Name<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
    <div class="col-sm-8">
      <select name="almirah_id" class="form-control" id="almirah_id" onchange="get_rack(this.value)">
        <option value="">Select Almirah</option>
        <?php
        if (!empty($almirah)) {
          for ($i = 0; $i < count($almirah); $i++){
            $sel='';
            if($arrRecord['almirah_id']==$almirah[$i]['id'])
                                //$sel=' selected="selected"';
              $sel=' selected="selected"';
            echo '<option'.$sel.' value="' . $almirah[$i]['id'] . '">' . $almirah[$i]['name'] . '</option>';
          }
          
        }
        ?>

      </select>                      
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Rack Name<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
    <div class="col-sm-8">
      <select name="rack_id" class="form-control" id="rack_id">
       
        
        

      </select>                      
    </div>
  </div>
</div>
       <div class="col-md-6"> 
        <div class="form-group">
          <label class="col-md-3 padding-0 mt-9">MFN<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
          <div class="col-sm-8">
           <input name="mfn" class="form-control" type="text" id="BookMfn" value="<?php echo !empty($arrRecord['mfn'])?$arrRecord['mfn']:''; ?>">                      
         </div>
       </div>
     </div>

     <div class="col-md-6">  
      <div class="form-group">
        <label class="col-md-3 padding-0 mt-9">Accession No.<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
        <div class="col-sm-8">
         <input name="accession_no" class="form-control unum"  type="text" id="BookBarCode" value="<?php echo !empty($arrRecord['accession_no'])?$arrRecord['accession_no']:''; ?>">                      
       </div>
     </div>
   </div>

   <div class="col-md-6">  
    <div class="form-group">
      <label class="col-md-3 padding-0 mt-9">ISBN No.<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
      <div class="col-sm-8">
       <input name="isbn" class="form-control unum" type="text" id="BookIsbn" value="<?php echo !empty($arrRecord['isbn'])?$arrRecord['isbn']:''; ?>">                      
     </div>
   </div>
 </div>

 <div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Edition No.<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
    <div class="col-sm-8">
     <input name="edition_no" class="form-control unum" type="text" id="BookEditionNo" value="<?php echo !empty($arrRecord['edition_no'])?$arrRecord['edition_no']:''; ?>">                      
   </div>
 </div>
</div>
<div class="col-md-6"> 
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Author Name<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
    <div class="col-sm-8">
     <input name="author_name" class="form-control"  type="text" id="BookAuthorId" value="<?php echo !empty($arrRecord['author_name'])?$arrRecord['author_name']:''; ?>">                      
   </div>
 </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Publisher Name</label>
    <div class="col-sm-8">
     <input name="publisher_name" class="form-control" type="text" id="BookPublisherId" value="<?php echo !empty($arrRecord['publisher_name'])?$arrRecord['publisher_name']:''; ?>">                      
   </div>
 </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Book Name<sup><i class="fa fa-asterisk text-danger"></i></sup></label>
    <div class="col-sm-8">
     <input name="book_name" class="form-control" type="text" id="BookName" value="<?php echo !empty($arrRecord['book_name'])?$arrRecord['book_name']:''; ?>">
   </div>
 </div>
</div>

<div class="col-md-6"> 
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Book Volume</label>
    <div class="col-sm-8">
      <input name="book_volume" class="form-control" type="text" id="BookVolume" value="<?php echo !empty($arrRecord['book_volume'])?$arrRecord['book_volume']:''; ?>">
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Classification</label>
    <div class="col-sm-8">
      <input name="classification" rows="5" class="form-control" type="text" id="BookClassification"> 
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Price</label>
    <div class="col-sm-8">
      <input name="price" class="form-control udec" type="text" id="BookPrice" value="<?php echo !empty($arrRecord['price'])?$arrRecord['price']:''; ?>">                      
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Language Of Book</label>
    <div class="col-sm-8">
     <input name="language_of_book" rows="5" class="form-control" type="text" id="BookLanguage" value="<?php echo !empty($arrRecord['language_of_book'])?$arrRecord['language_of_book']:''; ?>">                     
   </div>
 </div>
</div>

<div class="col-md-6"> 
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">No. Of pages</label>
    <div class="col-sm-8">
      <input name="no_of_page" class="form-control unum" type="text" id="BookPage" value="<?php echo !empty($arrRecord['no_of_page'])?$arrRecord['no_of_page']:''; ?>">                      
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Class</label>
    <div class="col-sm-8">
      <select name="class" class="form-control" id="BookClass">
        <option value="">Select Class</option>
        <?php
        if (!empty($classSection)) {
          for ($i = 0; $i < count($classSection); $i++){
            $sel='';
            if($classSectionId==$classSection[$i]['id'])
                                //$sel=' selected="selected"';
              $sel=' selected="selected"';
            echo '<option'.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
          }
          
        }
        ?>

      </select>                      
    </div>
  </div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Subjects</label>
    <div class="col-sm-8">
     <div class="input text">
      <input name="subject" class="form-control" maxlength="200" type="text" id="BookSubject" value="<?php echo !empty($arrRecord['subject'])?$arrRecord['subject']:''; ?>">
    </div>                      
  </div>
</div>
</div>

<div class="col-md-6">  
  <div class="form-group">
    <label class="col-md-3 padding-0 mt-9">Edition Year</label>
    <div class="col-sm-8">
      <input name="edition_year" class="form-control unum" type="text" id="BookEditionYear" value="<?php echo !empty($arrRecord['edition_year'])?$arrRecord['edition_year']:''; ?>">                     
    </div>
  </div>
</div>

<div class="col-md-6"> 
 <div class="form-group">
  <label class="col-md-3 padding-0 mt-9">Image</label>
  <div class="col-sm-8">
    <input type="file" name="photo" class="form-control" id="BookPhoto1" >                     
  </div>
</div>
</div>


<div class="col-xs-12 padding-0">  
<hr>
  <a href="<?php echo SITE_ROOT_URL;?>/book/listing" class="cancelButton btn btn-grey">Back</a>

 <input class="btn btn-success" name="submit" type="submit" value="Submit"></div>
</div>
</form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>
<script>
function get_rack(parentValue)
{
	var almirah_id =  $('#almirah_id :selected').val();
	$.ajax({
		type: "GET",
		url:  "<?php echo SITE_ROOT_URL ?>/sms_ajax/get_rack",
		data: {almirah_id: almirah_id},
		success: function(response) 
		{ 
		
			$('#rack_id').empty();
			var optional_html = " <option value=''>Select Rack</option>";
			var rack_list =  JSON.parse(response);
			var j = rack_list.length;
			for(i=0; i<j; i++)
			{
				optional_html += "<option value =" +rack_list[i]['id']+"> "+ rack_list[i]['name'] +"</option>";	
			}
			$('#rack_id').append(optional_html);
		}
	});
}
</script>
