<?php
$this->load->view('common/header');
include 'book_menu.php';
?>
<style type="text/css"> .required:after {content: " *";color: red;font-weight: bolder;font-size: 20px;}
</style><div id="content" class="box box-primary box-custom-0">
<div class="panel-body"> 
  <form name="submit" method="post" id="library_member_book_details_frm" class="form-horizontal">
  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="inputForm">
      <?php $this->load->view('common/form_heading_msg'); ?> 

      <div class="col-xs-12 ">
       <div class="col-md-6 col-md-offset-3"> 
        <div class="form-group">
			<div class="input-group">
					<input name="member_id" class="form-control" type="text" id="member_id" placeholder="SR ID">                     
					<span class="input-group-btn">
						<input class="btn btn-success" id="member_detail_submit_btn" name="submit" type="submit" value="Submit"></div>
					</span>
				</div>
		
       </div>
     </div>

   </form>
   <div id="ajax_issue_book"></div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>

<script type="text/javascript">
  var issueBookAccessionList=[];
  var issueBookList=[];
  var library_member_id="";

    function removeFromList(book_ids){     
     
      for(var i in book_ids){
        index = issueBookList.findIndex(x => x.id==book_ids[i]);        
        if(issueBookList[index] !=undefined){
          issueBookAccessionList.splice(issueBookAccessionList.indexOf(issueBookList[index].accession_no),1)
          issueBookList.splice(index,1);
        }      
      }      
      htmlBind(issueBookList);
    }

    function getMemberDetaile(library_member_id){
      var url = "<?php echo site_url('book/ajexissuebook')?>";
      var postdata = {library_member_id: library_member_id};
      $.post(url, postdata, function(data) {
          var results = JSON.parse(data);
          $('#ajax_issue_book').html(results);
      });
    }

    $("#library_member_book_details_frm").submit(function(e) {
       library_member_id = $("#member_id").val();
      if(library_member_id){
        getMemberDetaile(library_member_id);
      }
      e.preventDefault(); // avoid to execute the actual submit of the form.
    });

 

  function htmlBind(issueBookList){

    var book_list_tr="";   
    for(var j in issueBookList){
      if(issueBookList[j].id !=undefined){
        book_list_tr +="<tr>";
        book_list_tr +='<td><input type="checkbox" name="book_assign[]" value="'+issueBookList[j].id+'"></td>';
        book_list_tr +='<td>'+issueBookList[j].accession_no+'</td>';
        book_list_tr +='<td>'+issueBookList[j].book_name+'</td>';
        book_list_tr +='<td>'+issueBookList[j].author_name+'</td>';
        book_list_tr +='<td>'+issueBookList[j].publisher_name+'</td>';
        book_list_tr +="</tr>";
      }
     
    }
    $('#add_new_issue_book').html(book_list_tr);
  }
  //add book in issue list
  $(document).on('click','#add_book_in_issue_list_btn',function(){
    var accession_no = $("#accession_no").val();
   
    if(accession_no){
      if (jQuery.inArray(accession_no, issueBookAccessionList)!='-1') {
            alert("Book already selected to issue");
        } else {
          var url = "<?php echo site_url('book/addbookinissuelist')?>";
          var postdata = {accession_no: accession_no};
          $.post(url, postdata, function(data) {
            var results = JSON.parse(data);
			var count = results.book_list.length;
			console.log(count);
            if(results.success ){
              var book =results.book_list;
              issueBookAccessionList.push(book.accession_no)
              issueBookList.push(book);
              htmlBind(issueBookList);
            }
		 else{
              alert("Book already selected to issue"); 
            }        
          });
        }  
    }else {
      alert('Please enter Accession No.');
      return false;
    }
  });

$(document).on('click','.selectAll',function(e){
    var table= $(e.target).closest('table');
    $('td input:checkbox',table).prop('checked',this.checked)
});

$(document).on('click','#remove-from-new-issue-list',function(e){
   var book_ids=[];
    $.each($("input[name='book_assign[]']:checked"), function(){  
      book_ids.push($(this).val());   
    });

  removeFromList(book_ids);
  
});

$(document).on('click','#book-issue',function(e){
  var book_ids=[]
  $.each($("input[name='book_assign[]']:checked"), function(){      
      book_ids.push($(this).val());
  });

  issuebook(book_ids);

});

function issuebook(book_ids){
  var url = "<?php echo site_url('book/ajaxissue')?>";
  var postdata = {book_ids: book_ids,library_member_id:library_member_id};
  $.post(url, postdata, function(data) {
    var results = JSON.parse(data);
    if(results.success){
       alert("Book successfully issue!"); 
        if(results.length >0){
          for(var i in results.issued_book_ids){
              book_ids.splice(book_ids.indexOf(results.issued_book_ids[i]),1);
          }       
        }   
     
      var url = "<?php echo site_url('book/ajexissuebook')?>";
      var postdata = {library_member_id: library_member_id};
      $.post(url, postdata, function(data) {
          var results = JSON.parse(data);
          $('#ajax_issue_book').html(results);
          removeFromList(book_ids);
      });
      
    }else{
                     alert("Please select book to issue");
 
    }
          
  });
}


$(document).on('click','#Return',function(e){
  var book_ids=[]
  var checkBookId = '';
  $.each($("input[name='book[]']:checked"), function(){      
      book_ids.push($(this).val());
      checkBookId = 1;
  });
  if(checkBookId==''){
    alert("Please choose any book"); 
    return false;
  }
console.log("here my ids",book_ids);
  var url = "<?php echo site_url('book/ajaxreturn')?>";
  var postdata = {library_member_id: library_member_id,book_ids:book_ids};
  $.post(url, postdata, function(data) {
      var results = JSON.parse(data);
      if(results.success){
        alert("Book successfully return"); 
       
        var url = "<?php echo site_url('book/ajexissuebook')?>";
        var postdata = {library_member_id: library_member_id};
        $.post(url, postdata, function(data) {
            var results = JSON.parse(data);
            $('#ajax_issue_book').html(results);
            htmlBind(issueBookList);
        }); 
      }  
  });
});


</script>