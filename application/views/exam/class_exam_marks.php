<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
    <?php
    if(!empty($arrExams)){

               
    ?>
    	 <div class="tableList">
            <?php
            if(!empty($canDownload))
                echo '<div style="float:left"><button onclick="tableToExcel(\'table2excel\', \'class_exam_report\')" class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Download</button></div>';
       

            ?>
    <table id="table2excel" class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>	<tr class="headrow">
			<td>S.N.</td>
			<td>Exam/Student</td>
			<?php
			foreach($arrExams as $value){
				echo '<td>'.$value['examName'].'</td>';
			}
			?>
		            
			</tr></thead>
	
	<?php
	$counter=0;
	foreach($arrStudentExamDetails as $studentId=>$arrStudentExams){
		$counter++;
		$arrStudent=$arrStudentDetails[$studentId];
		?>
		<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
			<td><?php echo $counter; ?></td>
			<td><?php   echo 'Name:'.$arrStudent['studentName'];

               		if(!empty($arrStudent['fatherName']))
						echo '<br/>'.$arrStudent['guardianPrefix'].' '.$arrStudent['fatherName'];

               			echo '<br/>';
	                    //echo 'Reg. No.:'.$arrStudent['registrationNo'];echo '<br/>';
                        echo 'S.R. Id:'.$arrStudent['srId'];echo '<br/>';
	                    echo 'Class:'.$arrStudent['className'].'-'.$arrStudent['sectionName'];
                ?>
            </td>
            <?php
            foreach($arrExams as $value){
            	$examId=$value['examId'];
            	
            	$tdClass='weekoff';$tdvalue='';
            	if(isset($arrStudentExams[$examId])){
            		if($arrStudentExams[$examId]['present']=='1'){
            			$tdvalue = $arrStudentExams[$examId]['obtainedMarks'];$tdClass='present';
            		}else{
            			$tdClass='absent';$tdvalue='A';
            		}
            			
            	}
            	echo '<td class="'.$tdClass.'">'.$tdvalue.'</td>';
            }
            ?>
		</tr>
		<?php
	}
	?>
       
    </table></div>
    <?php
	}
        if(empty($arrExams)) {
        ?>    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
        </table>
        <?php }
    ?>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

<script>
$( document ).ready(function() {
   $('select[name="filters[classSectionId]"]').attr('required',true);
   $('select[name="filters[examIntervalId]"]').attr('required',true);
});
</script>

