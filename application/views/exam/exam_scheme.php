<?php
if(empty($printInput))
	$this->load->view('common/header');
else
	$this->load->view('common/headerPrint');
?>

<div id="content" class="card-box">
	
	<?php
	if(empty($printInput)){
		echo '<h3 align="center">'.$module_action_title.'</strong></h3>';
		$this->load->view('common/search');
	}
    
    ?>
  		<?php 
  		if(!empty($arrExamSchemeData)){
  			$arrExamDate=array();
  			$arrClass=array();$arrClassName=array();$arrExamScheme=array();
  			foreach($arrExamSchemeData as $arrData){
  				if(!in_array($arrData['classId'], $arrClass)){
  					$arrClass[]=$arrData['classId'];
  					$arrClassName[]=$arrData['className'];
  				}

  				if(!in_array(strtotime($arrData['examDate']), $arrExamDate))
  					$arrExamDate[]=strtotime($arrData['examDate']);

  				$arrExamScheme[strtotime($arrData['examDate'])][$arrData['classId']][$arrData['subjectId']][]=$arrData;
  			}
  			
  			//echo '<pre>';print_r($arrExamScheme);die;
			$html ='<table class="printTable" align="center" cellspacing="1" cellpadding="2" border="0">';
			
			if(empty($printInput)){
				$html .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDivWithSearchForm();" src="'.SITE_ROOT_URL.'/public/images/print.png" /></div>';
				$html .='</td></tr>';
			}
			

			$html .='<tr class="printTableTr"><td>';
			$html .='<div id="printDiv" class="class="tableList""> 
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>';
			
			$html .='<tr class="headrow">';
			$html .='<td>S.N.</td>';
			$html .='<td>Date</td>';
			foreach($arrClassName as $k=>$v){
				$html .='<td> Class-'.$v.'</td>';
			}
			
			$html .='</tr></thead>';
			$counter=0;
			sort($arrExamDate);
			foreach($arrExamDate as $examDateTime){
				$row=$arrExamScheme[$examDateTime];
				$counter++;
				if($counter%2==0){$rowClass= "row1";}else {$rowClass= "row2";}
				$html .= '<tr class="'.$rowClass.'">';
				$html .='<td>'.$counter.'</td>';
				$html .='<td>'.mdate($date_string,$examDateTime).'</td>';

				foreach($arrClass as $k=>$v){
					if(isset($row[$v])){
						$arrExamName=array();
						$arrExamId=array();
						foreach($row[$v] as $arrExamData){
							foreach($arrExamData as $arrE){
								if(!in_array($arrE['id'], $arrExamId)){
									$arrExamId[]=$arrE['id'];
									$arrExamName[]=(!empty($arrE['name'])?$arrE['name'].'('.$arrE['subjectName'].')':$arrE['subjectName']);
								}
							}
							
							
						}
						$html .='<td>'.(implode('/<br/>', $arrExamName)).'</td>';
					}						
					else
						$html .='<td>N/A</td>';
				}

				$html .= '</tr>';
			}


			$html .='</table></div>';
			$html .='</td></tr></table>';

			echo $html;
  		}else{
  			$this->load->view('common/no_record');
  		}

  		?>


</div>
<?php
if(empty($printInput))
	$this->load->view('common/footer');
else
	$this->load->view('common/footerPrint');
?>

<script>
$( document ).ready(function() {
   $('select[name="filters[examIntervalId]"]').attr('required',true);
   
});
</script>

