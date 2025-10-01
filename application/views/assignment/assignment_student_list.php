<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<div class="panel panel-default">
		<div class="panel-body well">
        	
			
            <div class="form-group overhidden margin-0">
				<label class="col-md-1 padding-0 " for="email">Name:</label>
				<div class="col-md-8">
                   
				    <?php echo ''.$arrRecord['name'].' ('.$arrRecord['acedemicYearName'].')'; 
                   
                    ?>
                </div>
			</div>
            <div class="form-group overhidden margin-0">
				<label class="col-md-1 padding-0 " for="email">Class:</label>
				<div class="col-md-8">
                   
				    <?php 
                    echo ''.$arrRecord['classSectionName'];  
                    ?>
                </div>
			</div>
            <div class="form-group overhidden margin-0">
				<label class="col-md-1 padding-0 " for="email">Subject:</label>
				<div class="col-md-8">
                   
				    <?php 
                    echo ''.$arrRecord['subjectName'].' ('.$arrRecord['topic'].')'; 
                    ?>
                </div>
			</div>
				<br>
            <?php
                    if(check_module_action_access($actionLists, 'assignment/assignment_listing')){
                    ?>
                    <a class="cancelButton btn btn-grey" href="<?php echo SITE_ROOT_URL;?>/assignment/assignment_listing"> Back</a>
                    <?php
                }
                    ?>
        </div>
		</div>

	</div>
<div>&nbsp;</div>
 <div class="tableList">
   <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
   <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table bulk_action" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
    <td>S.N.</td>
    <td>Student</td>    
    <td>Submit</td>     
    <td>Marks</td> 
    <td>Submission Date</td> 
    
        <?php
            if(is_array($arrStudentList) && count($arrStudentList)>0)
            {
                echo '<td><input type="submit" name="submit" class="btn btn-success" value="Update">';
                echo '<br/><label id="selectAllLabel">
                <input checked="checked" type="checkbox" id="check-all" onclick="check_uncheck_checkbox(this.checked);"  name="check-all" class="flat selectAll" value="1" /> All</label>';
                echo '</td>';

            }
        ?>
    </tr></thead>
    
    <?php
    if(is_array($arrStudentList) && count($arrStudentList)>0)
    {
            $counter=0;
            $arrStudentId=array();
            foreach($arrStudentList as $row)
            {
                if(in_array($row['id'], $arrStudentId))
                    continue;

                $arrStudentId[]=$row['id'];
                $counter++;
                ?>
                <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
                    <td><?php echo $counter; ?></td>
                   <td><?php   echo 'Name: '.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
                        

                        echo '<br/>';
                        echo 'S.R. Id.: '.$row['srId'];
                       // echo $row['isSubmit'].'aaa';
                                            ?>
                    </td>
                   <td>
                        <select name="isSubmit<?php echo $row['id']; ?>">
                                <option value="1"<?php if(isset($row['isSubmit']) && $row['isSubmit']!='0'){echo ' selected="selected"';} ?>>Yes</option>
                                <option value="0"<?php if(isset($row['isSubmit']) && $row['isSubmit']=='0'){echo ' selected="selected"';} ?>>No</option>
                                
                        </select>
                </td>
                <td><input type="text" size="5" name="marksObtained<?php echo $row['id']; ?>" value="<?php if(!empty($row['marksObtained'])){echo $row['marksObtained'];} ?>">

                </td>

                    <td>
                        <input type="text" readonly="true" id="submissionDate<?php echo $row['id']; ?>" name="submissionDate<?php echo $row['id']; ?>" value="<?php echo !empty($row['submissionDate'])?$row['submissionDate']:''; ?>">&nbsp;<img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('submissionDate<?php echo $row['id']; ?>', 'submissionDate<?php echo $row['id']; ?>Img')" id="submissionDate<?php echo $row['id']; ?>Img" title="click to change date" />
                    </td>
                
                
                    <td>
                            <input checked="checked" class="flat checkedClass" type="checkbox" name="recordId[]" value="<?php echo $row['id']; ?>" />
                                    
                    </td>
                                
                                
                </tr>
                                
                                
                <?php
            }
            
            
    }
    ?>
       
    </table></div>
   
   
       
   </form></div>
</div>
<?php
$this->load->view('common/footer');
?>

