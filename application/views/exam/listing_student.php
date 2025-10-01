<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	 <?php
        $this->load->view('common/form_heading_msg');
        ?>
	<div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>Subject</td>
	<td>Exam Name</td>
	<td>Academic Year</td>
	<td>Interval Name</td>
        <td>Class</td>
	<td>Active</td>
	
	</tr></thead>

	<tr class="row2">
				<td><?php echo $arrRecord[0]['subjectName']; ?></td>
				<td><?php echo $arrRecord[0]['name']; 

				if($arrRecord[0]['examType']==1)
					echo '-Oral';
				else
					echo '-Written';
				
				$arrOtherAttr=array();
                if(!empty($arrRecord['examPartName']))
                    $arrOtherAttr[]='Part : '.$arrRecord['examPartName'];

                if(!empty($arrRecord['examSkillsName']))
                    $arrOtherAttr[]='Skills : '.$arrRecord['examSkillsName'];

                if(!empty($arrRecord['examAssesmentName']))
                    $arrOtherAttr[]='Assesment : '.$arrRecord['examAssesmentName'];

                if(!empty($arrOtherAttr))
                    echo '<br/>'.implode('<br/>', $arrOtherAttr);

				?></td>
				<td><?php echo $arrRecord[0]['acedemicYearName']; ?></td>
				<td><?php echo $arrRecord[0]['examIntervalName']; ?></td>
				<td><?php echo $arrRecord[0]['className']; ?></td>
				
				<td><?php echo ($arrRecord[0]['isActive']=='1')?'Yes':'No'; ?></td>
				
                                      
				</tr>
</table></div>
<div>&nbsp;</div>


   <form name="submit" method="post" action="/exam/listing_student/<?php echo $examId; ?>">
 <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Student</td>
	<td>Max. Marks</td>
    <td>Present</td>
    <td>Obtained Marks</td>
    <td>Grace Marks</td>
    
	
		<?php
			if(!empty($canEdit) && is_array($arrResult) && count($arrResult)>0)
			{
				echo '<td><input type="submit" name="submit" class="btn btn-success" value="Publish">';
				echo '<br/><label id="selectAllLabel">
                <input type="checkbox" checked="checked" id="check-all" name="check-all" class="selectAll" value="1" /> All</label>';
                echo '</td>';

			}
		?>
	</tr></thead>
	
	<?php
	if(is_array($arrResult) && count($arrResult)>0)
	{
			$counter=0;
			$arrStudentTypeList=array($arrResult, $arrAllStudent);

			$arrStudentIds=array();
			foreach($arrStudentTypeList as $arrStudentList){

				if(!empty($arrStudentList)){
					foreach($arrStudentList as $row)
					{
						if(in_array($row['studentId'], $arrStudentIds))	
							continue;

						$counter++;
						$arrStudentIds[]=$row['studentId'];
						?>
						<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
						<td><?php echo $counter; ?></td>
		               <td><?php   echo 'Name:'.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
		               		if(!empty($row['fatherFirstName']))
							echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']);

		               		echo '<br/>';
		                                            echo 'S.R. Id:'.$row['srId'];echo '<br/>';
		                                            echo 'Class:'.$row['className'].'-'.$row['sectionName'];
		                                        ?></td>
		                <td>
						<input type = "hidden" id ="maximum_marks" value ="<?php echo $arrRecord[0]['examMarks']; ?>">
						<?php echo $arrRecord[0]['examMarks']; ?></td>
		                <td>
		                		<select class="drop_select" name="present<?php echo $row['studentId']; ?>">
		                				<option value="1"<?php if(!isset($row['present']) || !empty($row['present'])){echo ' selected="selected"';} ?>>Yes</option>
		                				<option value="0"<?php if(isset($row['present']) && $row['present']=='0'){echo ' selected="selected"';} ?>>No</option>
		                				<option value="-1"<?php if(isset($row['present']) && $row['present']=='-1'){echo ' selected="selected"';} ?>>N/A</option>
		                				
		                		</select>
		                </td>
		    			<td><input class="unum obtainedMarks" type="number" size="5" <?php if(isset($row['present']) && $row['present']=='0'){echo ' disabled="disabled"';} ?>  name="obtainedMarks<?php echo $row['studentId']; ?>" value="<?php if(!empty($row['obtainedMarks'])){echo $row['obtainedMarks'];} ?>">

		    			</td>
						
						<td><input class="unum"  type="number" size="5" name="graceMarks<?php echo $row['studentId']; ?>" value="<?php if(!empty($row['graceMarks'])){echo $row['graceMarks'];} ?>">

		    			</td>
		                     <?php
		                     if(!empty($canEdit)){
		                     ?>           <td>
		                                    <input class="flat" checked="checked" type="checkbox" name="recordId[]" value="<?php echo $row['studentId']; ?>" />
		                                    
						</td>
		                     <?php
		                 }
		                     ?>           
		                                
						</tr>
		                                
		                                
						<?php
					}
				}
			}

			
			

			
			
			
	}
	?>
       
    </table><br><a href="<?php echo SITE_ROOT_URL;?>/exam/listing" class="cancelButton btn btn-grey"> Back</a></div>
       
   </form>
</div>
</div>
<?php
$this->load->view('common/footer');
?>
<script type="text/javascript">
$(document).on('click','.selectAll',function(e){
    var table= $(e.target).closest('table');
    $('td input:checkbox',table).prop('checked',this.checked)
});
</script>

<script>
$('.drop_select').change(function(){
	  var drop_val = $('option:selected', this).text();
	  if(drop_val == 'No')
	  {
			$(this).closest('td').next('td').find('input').val(0);
		    $(this).closest('td').next('td').find('input').prop("disabled", true);
	  }
	  else
	  {
		  $(this).closest('td').next('td').find('input').prop("disabled", false);
	  }
	  
});
</script>


<script type="text/javascript">
$('.obtainedMarks').keyup(function(event) {
		var ob_marks = this.value;
		var currentRow=$(this).closest("tr"); 
		var col3=currentRow.find("td:eq(2)").text();
		
		if( parseInt(ob_marks) > parseInt(col3))
		{
			alert("Please Enter less or equal marks to maximum marks" ); 
			  this.value  =0;
			
		}
			 
});
</script>

