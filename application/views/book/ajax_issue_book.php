<?php
if($no_record_found){?>

 <div class="row">
  <div class="col-md-12">
    No Record Found!
  </div>
</div>
<?php
}else{
?> 

 <div class="row"> 
    <div class="col-md-12">     
      <div class="box box-primary">
        <div class="box-header">
          <h3 class="box-title">Issue New Book</h3>
        </div>
        <div class="box-body table-responsive no-padding">
          <div class="form-group"> 
            <div class="col-md-3">
              <label>Enter Accession No.</label>
            </div>
            <div class="col-md-5">
              <input type="text" name="accession_no" id="accession_no" class="form-control" placeholder="Enter Accession No."> 
            </div>
            <div class="col-md-4">
              <input value="Add Book" name="Add Book" id="add_book_in_issue_list_btn"  class="btn btn-primary" type="button">
            </div>
          </div>
          <br>
          <table id="issue_new_book" class="table no-pad">          
           <thead>
            <tr>
              <th>Select  <input type="checkbox" class="selectAll" /></th>
              <th>Accession No.</th>
              <th>Book Name</th>
              <th>Author</th>
              <th>Publisher</th>
            </tr>
          </thead>
          <tbody id="add_new_issue_book"></tbody>
        </table>
        <table class="table" id="">
          <tfoot>
            <tr>
              <td colspan="6">
                <input value="Delete Book"  id="remove-from-new-issue-list" class="btn btn-xs btn-danger" type="button">
                &nbsp;
                <input value="Issue"  id="book-issue" class="btn btn-xs btn-success" type="button">
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

 <!--<div class="col-md-4">    
    <div class="box box-primary">
      <div class="box-header">
        <h3 class="box-title">
          <?php 
          if(sizeof($member_details)){
            if($member_details->type=='1'){
                echo"Student Details";
            }else if($member_details->type=='2'){
                echo"Faculty Details";
            }else{
              echo"Employee Details";
            }
          }
          ?></h3>
      </div>
      <div class="box-body table-responsive no-padding">
       <table class="table no-pad">
        <tbody>
          <tr>
            <th>Name</th>
            <td>
              <?php 
              if(sizeof($member_details)){
                if($member_details->member_name){
                  echo $member_details->member_name;
                }else{
                  echo"N/A";
                }
              }
              ?>
            </td>
            <td colspan="3" rowspan="4">
             <?php 
             if(sizeof($member_details)){
              if($member_details->profilePic){
                if($member_details->type=='1'){
                  $img = SITE_ROOT_URL."/public/site_content/student_images/".$member_details->profilePic;
                }else if($member_details->type=='2'){
                 $img = SITE_ROOT_URL."/public/site_content/staff_images/".$member_details->profilePic;
               }else{
                $img = SITE_ROOT_URL."/public/site_content/staff_images/".$member_details->profilePic;
              }

            }else{
              $img="";
            }
          }
          ?>
          <img src="<?php echo $img; ?>" height="100" width="100" style=" float:right">
        </td>
      </tr>
      <tr>
        <th>Library Id</th>
        <td> 
          <?php 
          if(sizeof($member_details)){
            if($member_details->library_id){
              echo $member_details->library_id;
            }else{
              echo 'N/A';
            }
          }
          ?>

        </td>
          </tr>
          <tr>
            <th>Registration Id</th>
            <td>
              <?php 
              if(sizeof($member_details)){
                if($member_details->registration_id){
                  echo $member_details->registration_id;
                }else{
                  echo 'N/A';
                }
              }
              ?> 
          </td>
          </tr>
          <tr>
            <th>
              <?php 
              if(sizeof($member_details)){
                if($member_details->type=='1'){
                  echo"Classs";
                }else if($member_details->type=='2'){
                  echo"Faculty";
                }else{
                  echo"Employee";
                }
              }
              ?> 
            </th>
            <td>
              <?php 
              if(sizeof($member_details)){
                if($member_details->member_section){
                  echo $member_details->member_section;
                }else{
                  echo 'N/A';
                }
              }
              ?> 
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div> -->

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header">
        <h3 class="box-title">Issued Books</h3>
      </div>
      <div class="box-body table-responsive no-padding">
       <table class="table no-pad table-hover" id="rttable">
         <thead>
          <tr class="bg-light-blue">
            <th>Select <input type="checkbox" class="selectAll" /></th>
            <th>Accession No.</th>
            <th>MFN</th>
            <th>ISBN</th>
            <th>Book Name</th>
            <th>Is Return</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Late Fine</th>
          </tr>  
        </thead>
        <tbody>
          <?php
          if(sizeof($issued_book)){
            foreach ($issued_book as $key => $value) {?>
             <tr>
                 <td> <input type="checkbox" name="book[]" value="<?php echo $value->book_issue_id; ?>"></td>
                  <td><?php echo $value->accession_no; ?></td>
                  <td><?php echo $value->mfn; ?></td>
                  <td><?php echo $value->isbn; ?></td>
                  <td><?php echo $value->book_name; ?></td>
                   <td><?php if($value->is_return =='1'){
                                 echo "Yes";
                              }
                              else {
                                echo "No";
                              }
                            
                    ?></td>
                  <td><?php echo $value->issue_date; ?></td>
                  <td><?php echo $value->due_date; ?></td>
                  <td><?php
                
                  $currentDate  = date('Y-m-d');
                  $currentDateval  = strtotime($currentDate);
                  $issue_date = strtotime($value->issue_date);
                  $due_date = strtotime($value->due_date);
                  //echo $currentDateval.'/'.$due_date;
                  
                  if($currentDateval > $due_date){
                     $diff = $currentDateval - $due_date;
                       $fine_day = (round($diff / 86400)-$value->fine_allow_day);
                       echo "Due Day ".$fine_day;
                       echo "<br >";
                      echo 'Fine Rs. '.$fine_day*$value->book_fine;
                    

                  }else {
                    echo 0;
                  }
                 


                   ?></td>
                  </tr>
           <?php }

          }

          ?>
        </tbody>
      </table>
    </div><!-- /.box -->
    <div class="box-footer">
       
      <input type="button" value="Return" name="Return" id="Return" class="btn btn-success">
    </div>
  </div>
</div>
</div> 
</div>
<?php } ?>