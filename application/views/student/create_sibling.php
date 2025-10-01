<?php
$this->load->view('common/header');


?>

<div id="content" class="card-box overhidden">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
		<?php
			$this->load->view('common/form_heading_msg');
        ?>
	</div>
	
	<div class="col-md-2">
		<label>Enter Father Name <br>(Enter Search Text) :</label>
    </div>
	<div class="col-md-2">
		<input type="text" class="form-control" name="query" id="query" onkeyup="showUser11()" />
    </div>





  <div class="row">
	<div class="col">
		<div id="txtHint1">
		
		</div>
	</div>
</div>
</div>
</form>
<?php
$this->load->view('common/footer');
?>
<script>

	
		
function showUser11(str){ 
	var textSearch=$('#query').val();
	$('#txtHint1').html('');
		  $.ajax({
			  type: "GET",
			  data: {'textSearch':textSearch},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/sibling_search", 
			  success: function(result){
				
				var sibling_detail =  JSON.parse(result);
			
				$('#txtHint1').html(sibling_detail);
				 
			  }
			  });
}
</script>


 <script>
function createSibling() {
	var textSearch=$('#query').val();
	var siblingArr=[];
	$('#table_sibling').find('input[type="checkbox"]:checked').each(function () {
      siblingArr.push($(this).val());
    });
	
		  $.ajax({
			  type: "GET",
			  data: {'siblingArr':siblingArr},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/create_sibling", 
			  success: function(result){
				
				alert("Sibling Created");
				
				$('#table_sibling').find('input[type="checkbox"]:checked').each(function () {
					$(this).removeAttr("checked", "checked");
				});
					showUser11(textSearch);
			  }
			  });
			  
}

 </script>
 
 <script>
 function removeSibling(adm_no)
 {
	 var textSearch=$('#query').val();
	 	  $.ajax({
			  type: "GET",
			  data: {'adm_no':adm_no},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/remove_sibling", 
			  success: function(result){
				
				alert("Sibling Deleted");
				
				showUser11(textSearch);
			  }
			  });
 }
 </script>





