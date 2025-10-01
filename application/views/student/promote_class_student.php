<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

?>

<div id="content" class="card-box">
	
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
	<?php
    $this->load->view('common/search');
    ?>
   
   
	
	<?php
	if(isset($arrResult) && is_array($arrResult) && count($arrResult)>0)
	{
		

		?>
		<div>
			<form name="submit" method="post" id="promote_student_frm" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

  <div class="tableList">

        	 <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                  <div class="modal-content">

                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                      </button>
                      <h4 class="modal-title" id="myModalLabel2">Promote Student</h4>
                    </div>
                    <div class="modal-body">
                    	<p>
	                    	Class <sup><i class="fa fa-asterisk text-danger"></i></sup> : <select name="promotedClassSectionId" class="form-control form-control-auto"> 
									<option value="0">Please Select Class</option>                    
			                    <?php
			                    if (!empty($classSection)) {
			                        for ($i = 0; $i < count($classSection); $i++)
			                            echo '<option value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
			                    }
			                    ?>
			                </select>
			            </p>
			            <p>
	                      	Academic Year <sup><i class="fa fa-asterisk text-danger"></i></sup> : <select name="promotedAcademicYearId" class="form-control form-control-auto">
								<option value="0">Please Select Academic Year</option>    

			                    <?php
			                    if (!empty($academicYears)) {
			                        for ($i = 0; $i < count($academicYears); $i++)
			                            echo '<option value="' . $academicYears[$i]['id'] . '">' . $academicYears[$i]['name'] . '</option>';
			                    }
			                    ?>
			                </select>
		                </p>
                    </div>
                    <div class="modal-footer">
                      <button type="button" name="closeModelButton" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="submit" name="submit" value="1" class="btn btn-success">Save changes</button>
                    </div>

                  </div>
                </div>
              </div>
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    
		 
		 	<?php
        if(!empty($message))
        {
                ?>
                <tr>
                    <td colspan="4" align="center" class="errormsg">
                        <?php echo $message; ?>
                    </td>
                </tr>
                <?php
        }
        ?>
        <thead>
			<tr class="headrow">
				<td>S.N.</td>
				<td>Name</td>
				<td>Active</td>
				

					

                <td> 
                	<input type="button" name="Proceed" class="btn btn-primary" value="Proceed" data-toggle="modal" data-target=".bs-example-modal-sm">
                	<br/><label id="selectAllLabel">
                	<input type="checkbox" checked="checked" id="check-all" name="check-all" class="flat" value="1" onclick="check_uncheck_checkbox(this.checked);" class="flat selectAll"/> All</label>

                </td>
				
			</tr>
		</thead>

		<?php	$counter=0;
			foreach($arrResult as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
				if(!empty($row['fatherFirstName']))
					echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']);
				 	echo '<br/>Class:'.$row['className'].'-'.$row['classSectionName'];
					echo '<br/>S.R. Id: '.$row['srId'].'';
				 ?></td>
				                
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                 <td colspan="3">
                 	<input checked="checked" type="checkbox" class="flat checkedClass" name="recordId[]" value="<?php echo $row['id']; ?>" />
				</td>
                                
                                
				</tr>
                                
                                
				<?php
			}
		?>
 		</table></form></div></div>
		<?php	
		
	}else {
        ?>    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            </table></form></div></div>
            <?php
        }
	?>
       
   

</div>
<?php
$this->load->view('common/footer');
?>

