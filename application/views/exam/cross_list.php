<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   <?php
   if(!empty($arrCrossListHeaderData)){

   	?>

   	 <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td rowspan="3">S.N.</td>
	<td rowspan="3">Student</td>
	
	<?php
	$arrIntervalHtml=array();$arrSubjectHtml=array();$arrExamHtml=array();
	$grandTotal=0;
	foreach($arrCrossListHeaderData as $arrExamInteravls){
		
		$examIntervalColSpan=0;
		
		foreach($arrExamInteravls['subjects'] as $arrSubjects){
			$subjectColSpan=count($arrSubjects['exams']);
			$examIntervalColSpan=$examIntervalColSpan+$subjectColSpan;
			$arrSubjectHtml[]= '<td align="center" colspan="'.$subjectColSpan.'">'.$arrSubjects['name'].'</td>';
			
			foreach($arrSubjects['exams'] as $arrExam){
				$grandTotal=$grandTotal+$arrExam['examMarks'];
				$arrExamHtml[]= '<td align="center">'.$arrExam['name'].'<br/>('.$arrExam['examMarks'].')</td>';
			}
			
		}

		$arrIntervalHtml[]= '<td align="center" colspan="'.$examIntervalColSpan.'">'.$arrExamInteravls['name'].'</td>';

		
		
	}
	$tableHeaderHtml= implode("", $arrIntervalHtml).'<td rowspan="3" valign="bottom">Total</td>';//('.$grandTotal.')
	echo $tableHeaderHtml .='<td rowspan="3" valign="bottom">Percentage (%)</td></tr>';
	echo '<tr class="headrow">'.implode("", $arrSubjectHtml).'</tr>';
	echo '<tr>'.implode("", $arrExamHtml).'</tr></thead>';

	$counter=0;
	foreach($data_records as $row){
		$counter++;
		$arrExamIds=explode(",",$row['examIds']);
		$arrObtainedMarks=explode(",",$row['obtainedMarks']);
		$arrPresent=explode(",",$row['present']);
		?>
		<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
		<td><?php  echo $counter; ?></td>
		<td><?php   echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
               		if(!empty($row['fatherFirstName']))
					echo '<br/>'.$row['guardianPrefix'].' '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']);

               		echo '<br/>';
                                            echo 'S.R. Id:'.$row['srId'];echo '<br/>';
                                        ?>
        </td>

        <?php
        //echo '<pre>';print_r($arrCrossListHeaderData);print_r($row);echo '</pre>';
        $grandTotals=0;
        foreach($arrCrossListHeaderData as $arrExamInteravls){
			foreach($arrExamInteravls['subjects'] as $arrSubjects){
				foreach($arrSubjects['exams'] as $arrExam){
					$examId=$arrExam['id'];
					$examText='N/A';
					if(in_array($examId,$arrExamIds)){
						$examIdIndex=array_search($examId, $arrExamIds);
						if($arrPresent[$examIdIndex]=='1'){
							$examText=$arrObtainedMarks[$examIdIndex];
						}else if($arrPresent[$examIdIndex]=='0'){
							$examText='A';
						}

						if($arrExam['excludeInTotalMarks']==0)
							$grandTotals=$grandTotals+$arrExam['examMarks'];
					}
					echo '<td>'.$examText.'</td>';
				}
			}
		}
		echo '<td>'.$row['totalMarks'].'/'.sprintf('%.2f',$grandTotals).'</td>';
		echo '<td>'.sprintf('%.2f',(($row['totalMarks']/$grandTotals)*100)).' %</td>';
        ?>
		</tr>
		<?php
	}

	?>
	
	

   	<?php
   	echo '</table></div>';
   } if(empty($arrCrossListHeaderData)){

   	?>

   	 <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td rowspan="10" align="center" style="color:red;">No record found</td>
	</table>
	</div>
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
 
   
});
$(document).submit(function() {
	if($('[name="filters[examIntervalId][]"]').val() == "")
	{
		alert("Please select interval");
		return false;
	}
	return true;
});


</script>


