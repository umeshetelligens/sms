<style class="text/css">
.spanAutoLineHeight, .spanAutoLineHeight span{line-height:12px !important}
.a4bytwo{height:650px;}
</style>
	
	
	<?php
	//793X1122
	// width:790px!important;
	
			
			
				
			
	if(!empty($arrStudentFeePayment)){
		$studentName=$arrStudentFeePayment[0]['firstName'].(empty($arrStudentFeePayment[0]['middleName'])?'':' '.$arrStudentFeePayment[0]['middleName']).(empty($arrStudentFeePayment[0]['lastName'])?'':' '.$arrStudentFeePayment[0]['lastName']);
		
		$fatherName=$arrStudentFeePayment[0]['fatherFirstName'].(empty($arrStudentFeePayment[0]['fatherMiddleName'])?'':' '.$arrStudentFeePayment[0]['fatherMiddleName']).(empty($arrStudentFeePayment[0]['fatherLastName'])?'':' '.$arrStudentFeePayment[0]['fatherLastName']);
		
		$motherName=$arrStudentFeePayment[0]['motherFirstName'].(empty($arrStudentFeePayment[0]['motherMiddleName'])?'':' '.$arrStudentFeePayment[0]['motherMiddleName']).(empty($arrStudentFeePayment[0]['motherLastName'])?'':' '.$arrStudentFeePayment[0]['motherLastName']);
		$month =$arrStudentFeePayment[0]['month'];
		$remarks =$arrStudentFeePayment[0]['remarks'];
		if(!empty($arrStudentFeePayment[0]['oldReceipt']))
			$receiptNo =$arrStudentFeePayment[0]['oldReceipt'];
		else
			$receiptNo =$arrStudentFeePayment[0]['invoiceno'];

		$finalInvoicehtml='<div align="center" class="view_invoice a4bytwo" style="font-size:12px">';
		$finalInvoicehtml .='<table align="center" cellspacing="1" cellpadding="2" border="0">';
		
		if(empty($printDiv))
		{
			$finalInvoicehtml .='<tr class="printTableTr"><td colspan="3"><div class="print"><img class="printImg" onclick="printDiv();" src="../public/images/print.png" /></div>';
			$finalInvoicehtml .='<br></td></tr>';
		}
		

		
		$invoiceHtml ='<div id="printDiv"><table class="table table-bordered theme1" align="center" cellspacing="1" cellpadding="2" border="0"  style="background-color:white;">';
		$invoiceHtml .='';

		$invoiceHtml .='<tr><td colspan="8">';
		$invoiceHtml .='<span><img src="'.SITE_ROOT_URL.'/'.$schoolData['logo_path'].'" alt="Genius" height="80" width="130" /></span>';
		$invoiceHtml .='<span style="float:right; text-align:center;"><b style="font-size:18px;">'.$schoolData['school_name'].'</b><br/><p style="width:80%; text-align:center; padding-left:20px;">'.$schoolData['school_address'].'</p><b>USER_COPY_TYPE</b></span> ';
		$invoiceHtml .='</td></tr>';

		/*$invoiceHtml .='<tr><td colspan="4">';
		$invoiceHtml .='Student Name : '.$studentName;
		$invoiceHtml .='<br/>Father\'s Name : '.$fatherName;
		$invoiceHtml .='</td>';
		$invoiceHtml .='<td colspan="4">';
		$invoiceHtml .='S.R. No. : '.$arrStudentFeePayment[0]['srId'].'';
		$invoiceHtml .='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		$invoiceHtml .='Class : '.$arrStudentFeePayment[0]['className'].'-'.$arrStudentFeePayment[0]['classSectionName'].'';
		
		$invoiceHtml .='<br/>Mother\'s Name : '.$motherName;
		$invoiceHtml .='</td><tr>';*/

		$invoiceHtml .='<tr><td colspan="8">';
		$invoiceHtml .='<span class="spanAutoLineHeight"><span>Student Name : '.$studentName.'</span><span style="float:right">S.R. No. : '.$arrStudentFeePayment[0]['srId'];
		$invoiceHtml .='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		$invoiceHtml .='Class : '.$arrStudentFeePayment[0]['className'].'-'.$arrStudentFeePayment[0]['classSectionName'].'';
		$invoiceHtml .='</span></span>';
		$invoiceHtml .='<br/><span class="spanAutoLineHeight"><span>Father\'s Name : '.$fatherName.'</span><span style="float:right">Mother\'s Name : '.$motherName.'</span></span>';
		$invoiceHtml .='</td></tr>';
		
		
		$invoiceHtml .='<tr><td colspan="8">';
		
		$invoiceHtml .='<span class="spanAutoLineHeight"><span>Month : '.$month.'</span>';
		$invoiceHtml .='</td></tr>';
		
		
		

		$chequeDdNumberDate='';
		if(in_array($arrStudentFeePayment[0]['paymentModeId'], array(2,3))){
			$chequeDdNumberDate=' ('.$arrStudentFeePayment[0]['chq_dd_number'].' / '.$arrStudentFeePayment[0]['chq_dd_date'].')';
		}

		$invoiceHtml .='<tr><td colspan="8">';
		$invoiceHtml .='<span class="spanAutoLineHeight"><span>Payment Mode : '.$arrStudentFeePayment[0]['paymentMode'].$chequeDdNumberDate.'</span><span style="float:right">Session : '.$arrStudentFeePayment[0]['acedemicYearName'].'</span></span>';
		$invoiceHtml .='<br/><span class="spanAutoLineHeight"><span>Payment Id : '.$arrStudentFeePayment[0]['studentFeePaymentId'].'</span><span style="float:right">Date : '.$arrStudentFeePayment[0]['paymentReceivedDate'].'</span></span>';
		$invoiceHtml .='<br/><span class="spanAutoLineHeight"><span>Book No. : </span><span style="float:right">Receipt No. : '.$receiptNo.'</span></span>';
		$invoiceHtml .='</td></tr>';

	
		$invoiceHtml .='<tr>';
		//$invoiceHtml .='<th width="">S.No.</th>';
		//$invoiceHtml .='<th colspan="2">Fee Type</th>';
		$invoiceHtml .='<th colspan="5">Fees</th>';	
		
		$invoiceHtml .='<th>Amount</th>';		
		$invoiceHtml .='</tr>';
		$arrFeeHead=array();
		$arrFeeFineAmount=array();
		$arrFeeDiscountAmount=array();
		$arrFeePaidAmount=array();
		$feeAmount=0;$feeFineAmount=0;
		$discountAmount=0;$paidAmount=0;
		for($i=0; $i<count($arrStudentFeePayment); $i++){
			$feeAmount +=$arrStudentFeePayment[$i]['feeAmount'];
			$feeFineAmount +=$arrStudentFeePayment[$i]['feeFineAmount'];
			$discountAmount =$arrStudentFeePayment[$i]['discountAmount'];
			$paidAmount +=$arrStudentFeePayment[$i]['paidAmount'];

			$arrFeeHead[]=$arrStudentFeePayment[$i]['feeHead'];
			$arrFeeAndFineAmount[]=$arrStudentFeePayment[$i]['feeAmount'].'('.$arrStudentFeePayment[$i]['feeFineAmount'].')';
			$arrFeeDiscountAmount[]=$arrStudentFeePayment[$i]['discountAmount'];
			$arrFeePaidAmount[]=$arrStudentFeePayment[$i]['paidAmount'];
		}

		for($j=1; $j<=15;$j++)
		{
			if($arrStudentFeePayment[0]['head'.$j] > 0 )
			{
				$invoiceHtml .='<tr>';
				$invoiceHtml .='<td colspan="5" width="375px">'.$fee_types[0]['head'.$j].'</td>';	
				$invoiceHtml .='<td>'.$arrStudentFeePayment[0]['head'.$j].'</td>';		
				$invoiceHtml .='</tr>';
			}
		}
		
		if($arrStudentFeePayment[0]['transport'] > 0 )
			{
				$invoiceHtml .='<tr>';
				$invoiceHtml .='<td colspan="5" width="375px">'.$fee_types[0]['transport'].'</td>';	
				$invoiceHtml .='<td>'.$arrStudentFeePayment[0]['transport'].'</td>';		
				$invoiceHtml .='</tr>';
			}
		

		$feeAmount=sprintf("%.2f",$feeAmount);
		$feeFineAmount=sprintf("%.2f",$feeFineAmount);
		$discountAmount=sprintf("%.2f",$discountAmount);
		$paidAmount=sprintf("%.2f",$paidAmount);
	
		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="2">Discount : </th>';	
		$invoiceHtml .='<td>'.$discountAmount.'</td>';
		$invoiceHtml .='<th colspan="2">Fine : </th>';	
		$invoiceHtml .='<td>'.$feeFineAmount.'</td>';
		$invoiceHtml .='</tr>';
		
		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="4">Total : </th>';	
		$invoiceHtml .='<td></td>';		
		$invoiceHtml .='<td>'.($paidAmount - $discountAmount + $feeFineAmount).'</td>';
		$invoiceHtml .='</tr>';


		$invoiceHtml .='<tr>';
		//$invoiceHtml .='<th colspan="2">Rupees In Word :</th>';		
		$invoiceHtml .='<td colspan="7">Rupees In Word : '.get_rupees_word_from_number($paidAmount - $discountAmount).'</td>';
		//$invoiceHtml .='<td colspan="2">Mode :</td>';
		//$invoiceHtml .='<td colspan="2">Mode : '.$arrStudentFeePayment[0]['paymentMode'].'</td>';		
		$invoiceHtml .='</tr>';

		//$invoiceHtml .='<tr><td colspan="8"></td></tr>';

		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th>Remark :</th>';		
		$invoiceHtml .='<th colspan="3">'.($remarks).'</th>';		
		
		$invoiceHtml .='<td colspan="4">Auth Sign.  :</td>';
		//$invoiceHtml .='<td colspan="2"></td>';
		$invoiceHtml .='</tr>';
	
		if($arrStudentFeePayment[0]['cancelled'] =='YES' )
		{
		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="8" style="text-align: center;color:red;">CANCELLED</th>';		
		
		$invoiceHtml .='</tr>';
		}
		

		$invoiceHtml .='</table></div>';

		$invoiceStudentCopyHtml=str_replace('USER_COPY_TYPE', 'Student Copy', $invoiceHtml);
		$invoiceSchoolCopyHtml=str_replace('USER_COPY_TYPE', 'School Copy', $invoiceHtml);

		$finalInvoicehtml .='<tr class="printTableTr"><td>'.$invoiceStudentCopyHtml.'</td>';
		$finalInvoicehtml .='<td width="20px">&nbsp;</td>';
		$finalInvoicehtml .='<td>'.$invoiceSchoolCopyHtml.'</td></tr>';

		$finalInvoicehtml .='</table>';
		$finalInvoicehtml .='</div><div style="clear:both;margin-bottom:70px;"></div>';
		echo $finalInvoicehtml;

	}

	?>
