<?php

	if(!empty($arrExamIntervalSubject) && count($arrExamIntervalSubject)>0)
	{
			?>
				<div id="examIntervalFilters" style="display:none">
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
						<td>&nbsp;</td>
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
						
						<div class="print"><img onclick="printDiv()" class="printImg" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" style="width:50px;height:50px;"/></div>
					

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
				    		<table class="table table-bordered marks" align="center" cellspacing="1" cellpadding="2" border="0">
				    	<?php
							$intervalRow='<tr class="exam_interval"><td rowspan="2"><h3>SUBJECTS</h3></td>';
							$interValHeadRow='<tr class="exam_interval_head">';
							$subjectRow	=	'';
							foreach($arrExamInterval as $k=>$v){
								if(empty($arrSelectedExamInterval) || in_array($k,$arrSelectedExamInterval)){
									$intervalRow .='<td colspan="2" class="heading">'.$v.'</td>';
									$interValHeadRow .='<td class="heading">Max.<br/>Marks</td><td class="heading">Marks<br/>Obtained</td>';
								}
								

							}
							$intervalRow .='<td colspan="2" class="heading">Final Result</td>';
							$interValHeadRow .='<td class="heading">Max.<br/>Marks</td><td class="heading">Marks<br/>Obtained</td>';
							
							$attendanceText='N/A';
							if(!empty($arrAttendanceData['totalPresent'])){
								$totalPresent	=	$arrAttendanceData['totalPresent'];
								$totalAbsent	=	empty($arrAttendanceData['totalAbsent'])?0:$arrAttendanceData['totalAbsent'];
								$attendanceText	=	$totalPresent.'/'.($totalPresent+$totalAbsent);
							}

							$intervalRow .='<td class="lastColumn tdAlignBottom" rowspan="'.(count($arrExamSubjects)+2).'">Attendance : '.$attendanceText.'</td>';
							//$interValHeadRow .='<td class="heading_last">&nbsp;</td>';
							

							$intervalRow .='</tr>';
							$interValHeadRow .='</tr>';

							//marks display start
							//echo '<tr><td>';
							$arrExamIntervalMarks 	=	array();
							foreach($arrExamSubjects as $k1=>$v1){
									$totalMarksInSubject=0;$totalMarksObtainedInSubject=0;
							
									$subjectRow	.=	'<tr class="subjects">';
									$subjectRow	.=	'<td class="subject_name">'.$v1.'</td>';
									foreach($arrExamInterval as $k=>$v){
										$key	=	$k.'-'.$k1;
										$marks='';$markObtained='';$markObtainedLabel='';
									
										if(isset($arrExamIntervalSubject[$key]) && (empty($arrSelectedExamInterval) || in_array($k,$arrSelectedExamInterval))){

											$subjectTotalExam	=	count($arrExamIntervalSubject[$key]);
											$arrMarkText	=	array();$arrMarkObtainedText	=	array();	
											for($s=0; $s<count($arrExamIntervalSubject[$key]);$s++){

												$marks=empty($isReportCard)?$arrExamIntervalSubject[$key][$s]['examMarks']:$arrExamIntervalSubject[$key][$s]['reportCardMarks'];
												$marks=(int)$marks;
												$totalMarksInSubject +=$marks;
												
												//$arrMarkText[]=$arrExamIntervalSubject[$key][$s]['examName'].'/'.$marks;
												$arrMarkText[]=$marks;

												if($arrExamIntervalSubject[$key][$s]['present']==1){
													if(!empty($isReportCard)){
														if($arrExamIntervalSubject[$key][$s]['reportCardObtainedMarksRounding']=='0')
															$arrExamIntervalSubject[$key][$s]['obtainedMarks']=round(($arrExamIntervalSubject[$key][$s]['obtainedMarks']/$arrExamIntervalSubject[$key][$s]['examMarks'])*$arrExamIntervalSubject[$key][$s]['reportCardMarks']);
														else if($arrExamIntervalSubject[$key][$s]['reportCardObtainedMarksRounding']=='1')
															$arrExamIntervalSubject[$key][$s]['obtainedMarks']=floor(($arrExamIntervalSubject[$key][$s]['obtainedMarks']/$arrExamIntervalSubject[$key][$s]['examMarks'])*$arrExamIntervalSubject[$key][$s]['reportCardMarks']);
														else if($arrExamIntervalSubject[$key][$s]['reportCardObtainedMarksRounding']=='2')
															$arrExamIntervalSubject[$key][$s]['obtainedMarks']=ceil(($arrExamIntervalSubject[$key][$s]['obtainedMarks']/$arrExamIntervalSubject[$key][$s]['examMarks'])*$arrExamIntervalSubject[$key][$s]['reportCardMarks']);
													}
													//$markObtainedLabel=$markObtained=sprintf("%.2f",$arrExamIntervalSubject[$key][$s]['obtainedMarks']);
													$markObtainedLabel=$markObtained=$arrExamIntervalSubject[$key][$s]['obtainedMarks'];
													$totalMarksObtainedInSubject +=$markObtained;
												}else{
													$markObtainedLabel='A';
												}
												$arrMarkObtainedText[]=($subjectTotalExam==1)?$markObtainedLabel:$arrExamIntervalSubject[$key][$s]['examName'].'/'.$markObtainedLabel;

												if(isset($arrExamIntervalMarks[$k])){
													$arrExamIntervalMarks[$k]['marks'] +=$marks;
													$arrExamIntervalMarks[$k]['marksObtained'] +=$markObtained;
												}else{
													$arrExamIntervalMarks[$k]	=	array('marks'=>$marks,'marksObtained'=>$markObtained);
												}
											}
											$marks 	=	implode('&nbsp;&nbsp;',$arrMarkText);
											$markObtainedLabel 	=	implode('&nbsp;&nbsp;',$arrMarkObtainedText);
												
										}
										if(!empty($marks)){
											$subjectRow	.=	'<td class="exam_marks">'.$marks.'</td>';
											$subjectRow	.=	'<td class="marks_obtained">'.$markObtainedLabel.'</td>';
										}
										
									}
									//$totalMarksInSubject 	=	sprintf('%.2f',$totalMarksInSubject);
									$totalMarksInSubject 	=	$totalMarksInSubject;
									//$totalMarksObtainedInSubject 	=	sprintf('%.2f',$totalMarksObtainedInSubject);
									$totalMarksObtainedInSubject 	=	$totalMarksObtainedInSubject;

									$subjectRow	.=	'<td class="exam_marks">'.$totalMarksInSubject.'</td>';
									$subjectRow	.=	'<td class="marks_obtained">'.$totalMarksObtainedInSubject.'</td>';
									//$subjectRow .='<td class="heading_last no_bottom_border"></td>';
									$subjectRow	.=	'</tr>';
									
									
							}
							$totalValidExamInterval=empty($arrSelectedExamInterval)?count($arrExamInterval):count($arrSelectedExamInterval);
							$totalColumn	=	1+($totalValidExamInterval*2)+2+1;

							$subjectRow	.=	'<tr class="subjects">';
							$subjectRow	.=	'<td colspan="'.$totalColumn.'">&nbsp;</td></tr>';

							//$subjectRow	.=	'<tr class="subjects">';
							//$subjectRow	.=	'<td colspan="'.$totalColumn.'">&nbsp;</td></tr>';

							$subjectRow	.=	'<tr class="subjects percentage">';
							$subjectRow	.=	'<td><b>TOTAL</b><br/><br/><b>Percentage</b></td>';
							$totalMarks=0;$totalMarkObtained=0;
							foreach($arrExamInterval as $k=>$v){
								$marks='';$markObtained='';$markPercentage='';
								if(isset($arrExamIntervalMarks[$k]) &&  (empty($arrSelectedExamInterval) || in_array($k,$arrSelectedExamInterval))){
									$marks=$arrExamIntervalMarks[$k]['marks']; 
									$markObtained=$arrExamIntervalMarks[$k]['marksObtained'];
									$totalMarks +=$marks;$totalMarkObtained +=$markObtained;
									$markPercentage=sprintf('%.2f',($markObtained/$marks)*100).'%';
								}
								if(!empty($marks)){
									//$subjectRow	.=	'<td class="exam_marks"><b>'.sprintf('%.2f',$marks).'</b></td>';
									//$subjectRow	.=	'<td class="marks_obtained"><b>'.sprintf('%.2f',$markObtained).'</b><br/><br/><b>'.$markPercentage.'</b></td>';

									$subjectRow	.=	'<td class="exam_marks"><b>'.$marks.'</b></td>';
									$subjectRow	.=	'<td class="marks_obtained"><b>'.$markObtained.'</b><br/><br/><b>'.$markPercentage.'</b></td>';
								}
							}
							$markPercentage=sprintf('%.2f',($totalMarkObtained/$totalMarks)*100).'%';
							//$subjectRow	.=	'<td class="exam_marks"><b>'.sprintf('%.2f',$totalMarks).'</b></td>';
							//$subjectRow	.=	'<td class="marks_obtained"><b>'.sprintf('%.2f',$totalMarkObtained).'</b><br/><br/><b>'.$markPercentage.'</b></td>';
							
							$subjectRow	.=	'<td class="exam_marks"><b>'.$totalMarks.'</b></td>';
							$subjectRow	.=	'<td class="marks_obtained"><b>'.$totalMarkObtained.'</b><br/><br/><b>'.$markPercentage.'</b></td>';
							

							$subjectRow .='<td width="50px">Grade:<br/><br/>Result:</td>';
							$subjectRow	.=	'</tr>';


							$subjectRow	.=	'<tr class="subjects">';
							$subjectRow	.=	'<td colspan="'.$totalColumn.'">&nbsp;</td></tr>';





							$subjectRow	.=	'<tr class="subjects">';
							$subjectRow	.=	'<td colspan="'.$totalColumn.'">Class Teacher Remarks:<br/><br/><br/></td></tr>';
							

							$subjectRow	.=	'<tr class="subjects">';
							$subjectRow	.=	'<td colspan="'.$totalColumn.'"><span class="teacher_sig">Class Teacher Signature:</span> <span class="principal_sig">Principal Signature:</span></td></tr>';
							

							echo $intervalRow.$interValHeadRow.$subjectRow;
							
						?>
					</table>
				</div>

			</div></td></tr></table>

			</div>
						
	<?php
			
	}

?>