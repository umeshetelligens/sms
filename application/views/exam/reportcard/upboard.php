<?php

	if(!empty($arrExamIntervalSubject) && count($arrExamIntervalSubject)>0)
	{
			?>
				<div id="examIntervalFilters"<?php if(!empty($isReportCard)){echo ' style="display:none"';} ?>>
					<?php
					if($userType==2){
						$printActionUrl=$module_action.'/'.$studentId.'/'.$acedamicYearId.'/'.$classId.'/'.$sectionId;
						
					}else if($userType==3){
						$printActionUrl=$module_action;
						
					}else {
						$printActionUrl=$module_action.'/'.$studentId.'/'.$acedamicYearId.'/'.$classId.'/'.$sectionId;
						
					}
				
					?>
					<form id="printForm" name="submit" method="get" action="<?php echo $printActionUrl; ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

				<table class="table table-striped table-bordered" align="center" cellspacing="1" cellpadding="2" border="0" style="display:none;">
					
					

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
				
				<div class="report_card a4size">
				<table class="report_card_layout" align="center" cellspacing="1" cellpadding="2" border="0">
					<tr class="printTableTr"><td>
					<?php
					if(empty($printDiv)){
					?>
						
						<div class="print"><img onclick="printDiv()" class="printImg" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" style="width:50px;height:50px;"/></div>
					

					<?php
					}
					?>
				<div id="printDiv">
				
				    		<div>
							<table class="table table-bordered report_card_header" align="center" cellspacing="1" cellpadding="2" border="0">
								
								<?php /*
								<tr>
									<td class="repord_logo">
										<img  src="<?php echo SITE_IMAGE.REPORT_LOGO_IMAGE; ?>" alt="Schools Admin Panel" />
									</td>	
									<td class="school_details">
										<h3><?php echo REPORT_CARD_HEADER_SCHOOL_NAME; ?></h3>
										<h4><?php echo empty($isReportCard)?'STATEMENT OF MARKS':'REPORT CARD'; ?></h4>
										<b>Session : <?php echo $examAcedemicYearName; ?></b>
									</td>
								</tr>
								*/
								?>
								<tr>
									<td colspan="2">
										<div class="repord_logo" style="float:left; margin-left:10px">
										<img  src="<?php echo SITE_IMAGE.REPORT_LOGO_IMAGE; ?>" alt="Schools Admin Panel" />
										</div>
									
									<div class="school_details">
										<h3><?php echo REPORT_CARD_HEADER_SCHOOL_NAME; ?></h3>
										<h4><?php echo empty($isReportCard)?'STATEMENT OF MARKS':'REPORT CARD'; ?></h4>
										<b>Session : <?php echo $examAcedemicYearName; ?></b>
									</div>
									</td>	
								</tr>
								
							</table>
							</div>
							<div>
							<table class="table table-bordered student_details" align="center" cellspacing="1" cellpadding="2" border="0">
								<tr>
								<td><b>Name:</b></td>
								<td><?php $name= $arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
								
								echo ucwords(strtolower($name));
								//echo strtoupper($name);
								?></td>
								<td><b>Date Of Birth:</b></td>
							    <td>
									<?php 
									if(!empty($arrRecord['dateOfBirth']) && $arrRecord['dateOfBirth']!='0000-00-00')
										echo mdate($date_string,strtotime($arrRecord['dateOfBirth']));

									 ?>
							    </td>
							    <td rowspan="3">

							    	<?php 
			                        if(empty($arrRecord['profilePic']))
			                            $arrRecord['profilePic']='/public/images/user_default.jpg';
			                        else
			                            $arrRecord['profilePic']="/public/site_content/student_images/200X200/".$arrRecord['profilePic']."?time=".strtotime($arrRecord['modified']);
			                        echo !empty($arrRecord['profilePic'])?'<img style="display: block;margin-left: auto;margin-right: auto;width:80px" class="profileImg" src="'.$arrRecord['profilePic'].'"  />':''; ?>
							    </td>
								</tr>


								<tr>
								
								<td><b>Father's Name:</b></td>
							    <td>

							    	<?php
							    	if(!empty($arrRecord['fatherFirstName'])){
							    		$fName= $arrRecord['fatherFirstName'].(empty($arrRecord['fatherMiddleName'])?'':' '.$arrRecord['fatherMiddleName']).(empty($arrRecord['fatherLastName'])?'':' '.$arrRecord['fatherLastName']);

							    		echo ucwords(strtolower($fName));
							    		//echo strtoupper($fName);
							    	}
										
							 
							    	?>
							    </td>

							    <td><b>Mother's Name:</b></td>
								<td>

									<?php
							    	if(!empty($arrRecord['motherFirstName'])){
							    		$mName= $arrRecord['motherFirstName'].(empty($arrRecord['motherMiddleName'])?'':' '.$arrRecord['motherMiddleName']).(empty($arrRecord['motherLastName'])?'':' '.$arrRecord['motherLastName']);
							    		echo ucwords(strtolower($mName));
							    		//echo strtoupper($mName);
							    	}
										
							 
							    	?>
								</td>
								</tr>


								<tr>
								 <td><b>Class:</b></td>
							    <td><?php echo $examClassName; ?></td>
							   								
							    <td><b>Section:</b></td>
							    <td><?php echo $examClassSectionName; ?></td>
							    </tr>
							   
							</table>
						</div>
						<div>
							<?php
							$manualAttendance=false;
							$intervalAssmentTotal=true;
							$examHtml='';
							$arrExamHtml=array();
							$arrAllFaIds=array(3,6);
							$arrAllSaIds=array(1,2,4,5,7,8,9);
							$arrExamIntervalAsssessmentIds=array();//intervals assids
							$hasAssessment=true; $attendanceRowSpan=2;
							if(empty($arrExamAssessment)){
								$hasAssessment=false;
							}	
							foreach($arrExamData as $examPartId=>$arrExamPartData){
								if(!empty($examPartId)){
    								$partHtml=true;
    								$arrExamHtml[0]='<div class="examPart">'.$arrExamPart[$examPartId].'</div>';
    							}
    							$arrSubjectHtml=array();
    							$arrExamHtml[1]='<div class="examSubjectMarks"><table class="table table-bordered marks" align="center" cellspacing="1" cellpadding="2" border="0">';
    							$arrIntervalRowHtml=array();
    							$arrIntervalRowHtml[0]='<tr class="examHead"><td rowspan="2">Subjects</td>';//<tr class="examHead"><td rowspan="2">Subjects</td>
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
				    					if(!in_array($examAssesmentId, $arrExamIntervalAsssessmentIds[$examIntervalId]))
				    							$arrExamIntervalAsssessmentIds[$examIntervalId][]=$examAssesmentId;

				    					if(!empty($examAssesmentId)){
				    						//part two does not have examAssesmentId
				    						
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
			    						
			    					if($intervalAssmentTotal && $hasAssessment && $intervalSpan>0){
			    						//part two does not have examAssesmentId
			    						$intervalSpan++;
				    					$arrAssRowHtml[]='<td>Total</td>';	
			    					}

			    					if(!$hasAssessment){
			    						//with no fa or sa i.e for 6-12th
			    						$arrAssRowHtml[]='<td class="examAssessment">Max Marks</td>';
			    						$arrAssRowHtml[]='<td class="examAssessment">Marks Obtained</td>';
			    						$intervalSpan=2;
			    					}
			    					
				    				

				    				$arrIntervalRowHtml[]='<td class="examInterval" colspan="'.$intervalSpan.'">'.$arrExamInterval[$examIntervalId].'</td>';    					

			    				}
			    				//print_r($arrAssRowHtml);die;
			    				//all term column
			    				$allIntColspan=0;
			    				if(count($arrAllSaHead)){
			    					$allIntColspan++;//all fa
			    					//$arrAssRowHtml[]='<td class="examAssessment" width="95px">'.implode(' + ', $arrAllSaHead).'</td>';
			    				}

			    				if(count($arrAllFaHead)){
			    					$allIntColspan++;//all sa 
			    					//$arrAssRowHtml[]='<td class="examAssessment" width="55px">'.implode(' + ', $arrAllFaHead).'</td>';
			    				}
			    				

			    				if(!$hasAssessment){
		    						//with no fa or sa i.e for 6-12th
		    						$arrAssRowHtml[]='<td class="examAssessment">Max Marks</td>';
		    						$arrAssRowHtml[]='<td class="examAssessment">Marks Obtained</td>';
		    						$arrIntervalRowHtml[]='<td class="examInterval" colspan="2">Grand Total</td>';
			    				
		    					}else{
		    						$arrIntervalRowHtml[]='<td class="examInterval" rowspan="2">Grand Total</td>';
			    				
		    					}

		    					$attendanceText='N/A';
								if(!empty($arrAttendanceData['totalPresent'])){
									$totalPresent	=	$arrAttendanceData['totalPresent'];
									$totalAbsent	=	empty($arrAttendanceData['totalAbsent'])?0:$arrAttendanceData['totalAbsent'];
									
									$totalClassDays	=	$arrAttendanceTotalClassData['totalClassDays'];
									
									//$attendanceText	=	$totalPresent.'/'.($totalPresent+$totalAbsent);
									$attendanceText	=	$totalPresent.'/'.($totalClassDays);
								}
								if($manualAttendance)
									$attendanceText='';

		    					$arrIntervalRowHtml []='<td class="lastColumn tdAlignBottom" rowspan="'.(count($arrExamSubjects)+2).'">Attendance : '.$attendanceText.'</td>';
							
			    				$arrAssRowHtml[]='</tr>';
			    				$arrIntervalRowHtml[]='</tr>';

			    				$arrExamHtml[]=implode('', $arrIntervalRowHtml);
				    			if(count($arrAssRowHtml)>2){
				    				//part two does not have examAssesmentId
				    				$arrExamHtml[]=implode('', $arrAssRowHtml);
				    			}
				    			//echo '<pre>';print_r($arrSubjectHtml);echo '</pre>';
				    			$arrExamInAss=array();$arrExamMaxMarksInAss=array();
				    			foreach($arrSubjectHtml as $subjectId=>$arrData){
				    				$subjecthtml='<tr>';
				    				$subjecthtml .='<td>'.$arrExamSubjects[$subjectId].'</td>';
				    				$arrAllFaTotal=array();$arrAllSaTotal=array();$arrTotal=array();$arrMaxMarksTotal=array();
				    				foreach($arrExamInterval as $examIntervalId=>$v){
				    					$total=0;$grandTotal=0;
					    				foreach($arrExamIntervalAsssessmentIds[$examIntervalId] as $examAssesmentId){
					    					$examAssTotal=0;$examMaxMarksTotal=0;
					    					$examGrandAssTotal=0;
					    					$examGrandMaxMarksTotal=0;
					    					if(isset($arrData[$examIntervalId]) && isset($arrData[$examIntervalId][$examAssesmentId])){
					    						$arrExamData=$arrData[$examIntervalId][$examAssesmentId];
					    						$arrHtml=array();$arrRepordCardName=array();
					    						$arrExamType=array();$arrExamMarks=array();
					    						//echo '<pre>';print_r($arrExamData);echo '</pre>';
					    						foreach($arrExamData as $arrExam){
					    							$examText='';				    							
					    							if($arrExam['present']=='1'){
					    								if(!empty($isReportCard)){
					    									if($arrExam['reportCardObtainedMarksRounding']=='0')
					    										$arrExam['obtainedMarks']=round(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks']);
					    									else if($arrExam['reportCardObtainedMarksRounding']=='1')
					    										$arrExam['obtainedMarks']=floor(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks']);
					    									else if($arrExam['reportCardObtainedMarksRounding']=='2')
					    										$arrExam['obtainedMarks']=ceil(($arrExam['obtainedMarks']/$arrExam['examMarks'])*$arrExam['reportCardMarks']);


					    								}
					    								$examText=$arrExam['obtainedMarks'];
					    								$examAssTotal=$examAssTotal+$examText;//ass total
					    								$total=$total+$examText;//interval total
					    									
					    								if($arrExam['excludeInTotalMarks']!=1){
					    									$grandTotal=$grandTotal+$examText;//interval total					    									
					    									$examGrandAssTotal=$examGrandAssTotal+$examText;//ass total
					    								}
					    									
					    								
					    							}else{
					    								$examText='A';
					    							}
					    							
					    							if(!empty($isReportCard))
					    								$arrExam['examMarks']=$arrExam['reportCardMarks'];

					    							$arrHtml[]=$examText;
					    							$arrRepordCardName[]=$arrExam['reportCardName'];
					    							$arrExamType[]=$arrExam['examType'];
					    							$arrExamMarks[]=round($arrExam['examMarks']);//exam max marks i.e 100 etc
					    							$examMaxMarksTotal=$examMaxMarksTotal+round($arrExam['examMarks']);	
					    							if($arrExam['excludeInTotalMarks']!=1){
					    								//in case of game and physical education
					    								$examGrandMaxMarksTotal=$examGrandMaxMarksTotal+round($arrExam['examMarks']);
					    							}
					    							
					    						}

					    						if(count($arrHtml)>1){
					    							//in case or oral then add O/ suufix
					    							foreach($arrHtml as $etkey=>$eType){
					    								if(!empty($arrRepordCardName[$etkey]))
					    									$arrHtml[$etkey]=$arrRepordCardName[$etkey].' / '.$arrHtml[$etkey];
					    							}
					    						}
					    						if(!$hasAssessment)
				    								$subjecthtml .='<td>'.implode('<br/>',$arrExamMarks).'</td>';//max marks

				    							$subjecthtml .='<td>'.implode('<br/>',$arrHtml).'</td>';
				    						}else{
				    							if(!$hasAssessment)
				    								$subjecthtml .='<td></td>';//max marks

				    							$subjecthtml .='<td></td>';
				    						}

				    						if(in_array($examAssesmentId, $arrAllFaIds)){
					    						$arrAllFaTotal[]=$examAssTotal;
					    					}

					    					if(in_array($examAssesmentId, $arrAllSaIds)){
					    						$arrAllSaTotal []=$examAssTotal;
					    					}
					    					$arrTotal []=$examAssTotal;
					    					$arrMaxMarksTotal[]=$examMaxMarksTotal;
					    					$arrExamInAss[$examIntervalId][$examAssesmentId][]=$examGrandAssTotal;
					    					$arrExamMaxMarksInAss[$examIntervalId][$examAssesmentId][]=$examGrandMaxMarksTotal;
					    				}

					    				if($intervalAssmentTotal &&  $hasAssessment)
					    					$subjecthtml .='<td>'.$total.'</td>';

					    			}

					    			if(count($arrAllSaTotal)>0){
					    				//$subjecthtml .='<td>'.array_sum($arrAllSaTotal).'</td>';
					    			}

					    			if(count($arrAllFaTotal)>0){
					    				//$subjecthtml .='<td>'.array_sum($arrAllFaTotal).'</td>';
					    			}

					    			//$subjecthtml .='<td>'.(array_sum($arrAllSaTotal)+array_sum($arrAllFaTotal)).'</td>';
					    			//$subjecthtml .='<td>'.(array_sum($arrAllSaTotal)+array_sum($arrAllFaTotal)).'</td>';
					    			if(!$hasAssessment)
					    				$subjecthtml .='<td>'.(array_sum($arrMaxMarksTotal)).'</td>';

					    			$subjecthtml .='<td>'.(array_sum($arrTotal)).'</td>';

		    						$subjecthtml .='</tr>';
		    						$arrExamHtml[]=$subjecthtml;
		    					}

		    					$totalColumn	=	1+count($arrAssRowHtml)+1;//subject td+ total ass and total
		    					if(!$hasAssessment)
		    						$totalColumn++;//for max marks :: total column


		    					$emptyRow	=	'<tr class="subjects">';
								$emptyRow	.=	'<td colspan="'.$totalColumn.'">&nbsp;</td></tr>';

								$arrExamHtml[]=$emptyRow;

								
		    					$totalRow	=	'<tr class="subjects percentage">';
								$totalRow	.=	'<td><b>GRAND TOTAL</b><br/><br/><b>Percentage</b></td>';
								$totalMaxMarks=0;$totalMarksObtained=0;
								foreach($arrExamInterval as $examIntervalId=>$examIntervalName){
									$intervalTotalMarks=0;$intervalMaxMarks=0;
									foreach($arrExamIntervalAsssessmentIds[$examIntervalId] as $examAssesmentId){
										$assMarks=array_sum($arrExamInAss[$examIntervalId][$examAssesmentId]);
										$assMaxMarks=array_sum($arrExamMaxMarksInAss[$examIntervalId][$examAssesmentId]);
										$totalMaxMarks +=$assMaxMarks;
										$totalMarksObtained +=$assMarks;

										$intervalMaxMarks +=$assMaxMarks;
										$intervalTotalMarks +=$assMarks;
										if(!$hasAssessment)
											$totalRow	.=	'<td>'.$assMaxMarks.'</td>';

										if(!empty($assMaxMarks))
											$markPercentage=sprintf('%.2f',($assMarks/$assMaxMarks)*100).'%';
										else
											$markPercentage='0.00';//if only game nd physical education assign or no include ni marks
//.'/'.$assMaxMarks-remove by krisna sdps
										$totalRow	.=	'<td>'.$assMarks.'<br/><br/><b>'.$markPercentage.'</b></td>';

										
									}

									if($intervalAssmentTotal &&  $hasAssessment){
										if(!empty($intervalMaxMarks))
											$markPercentage=sprintf('%.2f',($intervalTotalMarks/$intervalMaxMarks)*100).'%';
										else
											$markPercentage='0.00';
			    						$totalRow	.=	'<td>'.$intervalTotalMarks.'/'.$intervalMaxMarks.'<br/><br/><b>'.$markPercentage.'</b></td>';
			    					}

								}
								if(!empty($intervalMaxMarks))
									$markPercentage=sprintf('%.2f',($totalMarksObtained/$totalMaxMarks)*100).'%';
								else
									$markPercentage='0.00';

								if(!$hasAssessment)
									$totalRow	.=	'<td>'.$totalMaxMarks.'</td>';

								$totalRow	.=	'<td>'.$totalMarksObtained.'/'.$totalMaxMarks.'<br/><br/><b>'.$markPercentage.'</b></td>';

								$classDiv='';$underlineText='_______';
								if($markPercentage>=60){
									$classDiv='';$underlineText='_______';
								}else if($markPercentage>=45){
									$classDiv='';$underlineText='_______';
								}
								$classDiv='_______';

								$totalRow .='<td width="140px"><div style="text-align:left;float:left"><b>Result</b><br/>Promoted : <br/>Passed : <br/>Failed : </div> <div style="float:right"><br/>'.$underlineText.'<br/>'.$classDiv.'<br/>'.$underlineText.'</div></td>';

								$totalRow	.=	'</tr>';


								$arrExamHtml[]=$totalRow;
								$arrExamHtml[]=$emptyRow;

								$classTeacherRemarks	=	'<tr class="subjects">';
								$classTeacherRemarks	.=	'<td colspan="'.$totalColumn.'"><span class="teacher_sig">Class Teacher Remarks:</span><span class="principal_sig">Position in Class:</span><br/><br/><br/></td></tr>';
								$arrExamHtml[]=$classTeacherRemarks;

								$signatureHtml	=	'<tr class="subjects">';
								$signatureHtml	.=	'<td colspan="'.$totalColumn.'"><div class="signRow"><div id="c1">Checker Signature</div><div id="c2">Class Teacher Signature:</div><div id="c3">Principal Signature:</div></div></td></tr>';
								$arrExamHtml[]=$signatureHtml;
							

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