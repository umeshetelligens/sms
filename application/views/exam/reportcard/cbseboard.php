<?php

	if(!empty($arrExamIntervalSubject) && count($arrExamIntervalSubject)>0)
	{
			?>
				<div id="examIntervalFilters">
					<?php
					if($userType==2){
						$printActionUrl=$module_action.'/'.$acedamicYearId.'/'.$classId.'/'.$sectionId;
						
					}else if($userType==3){
						$printActionUrl=$module_action;
						
					}else {
						$printActionUrl=$module_action.'/'.$studentId.'/'.$acedamicYearId.'/'.$classId.'/'.$sectionId;
						
					}
					?>
					<form id="printForm" name="submit" method="get" action="<?php echo $printActionUrl; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

				<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">
					
					

					<tr>
						<td><b>Exam Interval</b></td>
						<td>

							<select name="examInterval[]" multiple>
								<?php
								foreach($arrExamInterval as $k=>$v){
									if(in_array($k, $arrSelectedExamInterval))
										echo '<option selected="selected" value="'.$k.'">'.$v.'</option>';
									else
										echo '<option value="'.$k.'">'.$v.'</option>';
								}
									
								?>
							</select>
						</td>

					</tr>
					<tr class="row2">
						<td><?php echo '<a class="backButton btn btn-dark" href="'.$backLink.'">Back</a>'; ?></td>
						<td>
							<input type="hidden" id="printInput" name="printInput" value="0" />
							<input type="submit" name="generate" class="btn btn-success" value="Generate"></td>
					</tr>

					
				</table>
			</form>
			</div>
				
				<div class="report_card">
				<table style="width:100%" align="center" cellspacing="1" cellpadding="2" border="0">
					<tr class="printTableTr"><td>
					<?php
					if(empty($printDiv)){
					?>
						
						<div class="print"><img onclick="printDiv()" class="printImg" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" style="width:50px;height:50px;" /></div>
					

					<?php
					}
					?>
				<div id="printDiv">
				
				    		<div>
							<table class="table table-bordered report_card_header" align="center" cellspacing="1" cellpadding="2" border="0">
								<tr>
									<td class="repord_logo">
										<img  src="<?php echo SITE_IMAGE.REPORT_LOGO_IMAGE; ?>" alt="Schools Admin Panel" />
									</td>	
									<td>
										<h1><?php echo REPORT_CARD_HEADER_SCHOOL_NAME; ?></h1>
										<h3>STATEMENT OF MARKS</h3>
										<h4>Session : <?php echo $examAcedemicYearName; ?></h4>
									</td>
								</tr>
								
							</table>
							</div>
							<div>
							<table class="table table-bordered student_details" align="center" cellspacing="1" cellpadding="2" border="0">
								<tr>
								<td><b>Name:</b></td>
								<td><?php echo $arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
								?></td>
								<td><b>Father's Name:</b></td>
							    <td>

							    	<?php
							    	if(!empty($arrRecord['fatherFirstName']))
										echo $arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);
							 
							    	?>
							    </td>
								</tr>
								<tr>
								 <td><b>Registration No:</b></td>
							    <td><?php echo $arrRecord['registrationNo']; ?></td>
							   								
							    <td><b>Class & Section:</b></td>
							    <td><?php echo $examClassName.'-'.$examClassSectionName; ?></td>
							    </tr>
							   
							</table>
						</div>
						<div>
							<?php
							$examHtml='';
							$arrExamHtml=array();
							$arrAllFaIds=array(3,6);
							$arrAllSaIds=array(1,2,4,5,7,8,9);
							$arrExamIntervalAsssessmentIds=array();//intervals assids
							foreach($arrExamData as $examPartId=>$arrExamPartData){
								if(!empty($examPartId)){
    								$partHtml=true;
    								$arrExamHtml[0]='<div class="examPart">'.$arrExamPart[$examPartId].'</div>';
    							}
    							$arrSubjectHtml=array();
    							$arrExamHtml[1]='<div class="examSubjectMarks"><table class="table table-bordered marks" align="center" cellspacing="1" cellpadding="2" border="0">';
    							$arrIntervalRowHtml=array();
    							$arrIntervalRowHtml[]='<tr class="examHead"><td rowspan="2">Subjects</td>';
    							$arrAssRowHtml=array();
    							$arrAssRowHtml[]='<tr class="examHead">';
    							$arrAllFaHead=array();$arrAllSaHead=array();
								foreach($arrExamPartData as $examIntervalId=>$arrExamIntervalData){				
									$intervalSpan=0;
									$arrExamIntervalAsssessmentIds[$examIntervalId]=array();
									foreach($arrExamIntervalData as $examAssesmentId=>$arrExamAssesmentData){
				    					foreach($arrExamAssesmentData as $examSkillId=>$arrExamSkillData){
				    						foreach($arrExamSkillData as $subjectId=>$arrExamSubjectData){
				    							$arrSubjectHtml[$subjectId][$examIntervalId][$examAssesmentId]=$arrExamSubjectData;  	
				    						}
				    					}	
				    					if(!empty($examAssesmentId)){
				    						//part two does not have examAssesmentId
				    						if(!in_array($examAssesmentId, $arrExamIntervalAsssessmentIds[$examIntervalId]))
				    							$arrExamIntervalAsssessmentIds[$examIntervalId][]=$examAssesmentId;

				    						$intervalSpan++;
			    							$arrAssRowHtml[]='<td  class="examAssessment">'.$arrExamAssessment[$examAssesmentId].'</td>';
				    					}

				    					if(in_array($examAssesmentId, $arrAllFaIds)){
				    						$arrAllFaHead[]=$arrExamAssessment[$examAssesmentId];
				    					}

				    					if(in_array($examAssesmentId, $arrAllSaIds)){
				    						$arrAllSaHead[]=$arrExamAssessment[$examAssesmentId];
				    					}
				    						
			    					}
			    						
			    					if($intervalSpan>0){
			    						//part two does not have examAssesmentId
			    						$intervalSpan++;
				    					$arrAssRowHtml[]='<td>Total</td>';	
			    					}
			    					
				    				

				    				$arrIntervalRowHtml[]='<td class="examInterval" colspan="'.$intervalSpan.'">'.$arrExamInterval[$examIntervalId].'</td>';    					

			    				}
			    				//all term column
			    				$allIntColspan=0;
			    				if(count($arrAllSaIds)){
			    					$allIntColspan++;
			    					$arrAssRowHtml[]='<td class="examAssessment" width="95px">'.implode(' + ', $arrAllSaHead).'</td>';
			    				}

			    				if(count($arrAllFaHead)){
			    					$allIntColspan++;
			    					$arrAssRowHtml[]='<td class="examAssessment" width="55px">'.implode(' + ', $arrAllFaHead).'</td>';
			    				}
			    				$arrIntervalRowHtml[]='<td colspan="'.$allIntColspan.'" class="examInterval">'.implode(' + ', $arrExamInterval).'</td>';


			    				$arrIntervalRowHtml[]='<td rowspan="2"><div style="width:20px" class="vertical">Overall Grade</div></td>';
			    				$arrIntervalRowHtml[]='<td rowspan="2"><div style="width:20px" class="vertical">Overall Grade Point</div></td>';

			    				$arrAssRowHtml[]='</tr>';
			    				$arrIntervalRowHtml[]='</tr>';

			    				$arrExamHtml[]=implode('', $arrIntervalRowHtml);
				    			if(count($arrAssRowHtml)>2){
				    				//part two does not have examAssesmentId
				    				$arrExamHtml[]=implode('', $arrAssRowHtml);
				    			}
				    			//echo '<pre>';print_r($arrSubjectHtml);echo '</pre>';
				    			
				    			foreach($arrSubjectHtml as $subjectId=>$arrData){
				    				$subjecthtml='<tr>';
				    				$subjecthtml .='<td>'.$arrExamSubjects[$subjectId].'</td>';
				    				$arrAllFaTotal=array();$arrAllSaTotal=array();
				    				foreach($arrExamInterval as $examIntervalId=>$v){
				    					$total=0;
					    				foreach($arrExamIntervalAsssessmentIds[$examIntervalId] as $examAssesmentId){
					    					$examAssTotal=0;
					    					if(isset($arrData[$examIntervalId]) && isset($arrData[$examIntervalId][$examAssesmentId])){
					    						$arrExamData=$arrData[$examIntervalId][$examAssesmentId];
					    						$arrHtml=array();
					    						$arrExamType=array();
					    						//echo '<pre>';print_r($arrExamData);echo '</pre>';
					    						foreach($arrExamData as $arrExam){
					    							$examText='';				    							
					    							if($arrExam['present']=='1'){
					    								if(!empty($isReportCard)){
					    									if($arrExam['reportCardObtainedMarksRounding']=='0')
					    										$arrExam['obtainedMarks']=round(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks'],1);
					    									else if($arrExam['reportCardObtainedMarksRounding']=='1')
					    										$arrExam['obtainedMarks']=floor(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks']);
					    									else if($arrExam['reportCardObtainedMarksRounding']=='2')
					    										$arrExam['obtainedMarks']=ceil(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks']);
					    								}
					    								$examText=(int)$arrExam['obtainedMarks'];
					    								$total=$total+$arrExam['obtainedMarks'];
					    								$examAssTotal=$examAssTotal+$arrExam['obtainedMarks'];
					    							}else{
					    								$examText='A';
					    							}

					    							$arrHtml[]=$examText;
					    							$arrExamType[]=$arrExam['examType'];
					    						}

					    						if(count($arrExamType)>1){
					    							//in case or oral then add O/ suufix
					    							foreach($arrExamType as $etkey=>$eType){
					    								if($eType==1){
					    									$arrHtml[$etkey]='Oral/'.$arrHtml[$etkey];
					    								}
					    							}
					    						}
				    							
				    							$subjecthtml .='<td>'.implode('<br/>',$arrHtml).'</td>';
				    						}else{
				    							$subjecthtml .='<td></td>';
				    						}

				    						if(in_array($examAssesmentId, $arrAllFaIds)){
					    						$arrAllFaTotal[]=$examAssTotal;
					    					}

					    					if(in_array($examAssesmentId, $arrAllSaIds)){
					    						$arrAllSaTotal []=$examAssTotal;
					    					}
					    				}
					    				$subjecthtml .='<td>'.$total.'</td>';

					    			}

					    			if(count($arrAllSaTotal)>0){
					    				$subjecthtml .='<td>'.array_sum($arrAllSaTotal).'</td>';
					    			}

					    			if(count($arrAllFaTotal)>0){
					    				$subjecthtml .='<td>'.array_sum($arrAllFaTotal).'</td>';
					    			}

					    			$subjecthtml .='<td>'.(array_sum($arrAllSaTotal)+array_sum($arrAllFaTotal)).'</td>';
					    			$subjecthtml .='<td>'.(array_sum($arrAllSaTotal)+array_sum($arrAllFaTotal)).'</td>';

		    						$subjecthtml .='</tr>';
		    						$arrExamHtml[]=$subjecthtml;
		    					}

		    					$arrExamHtml[]='</div></table>';
			    				
			    			}
			    			
			    			echo implode('', $arrExamHtml);

							?>
				
				</div>

			</div></td></tr></table>

			</div>
						
	<?php
			
	}

?>