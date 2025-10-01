<style class="text/css">
.spanAutoLineHeight, .spanAutoLineHeight span{line-height:12px !important;font-size:14px;}

</style>
	
	
	<?php
	if(!empty($arrStudentFeePayment)){

		$invoiceHtml='<div class="view_invoice">';
		$invoiceHtml .='<table width="750px" align="center" cellspacing="1" cellpadding="2" border="0">';
		
		if(empty($printDiv)){
			$invoiceHtml .='<tr class="printTableTr"><td><div class="print"><img class="printImg" onclick="printDiv();" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" /></div>';
			$invoiceHtml .='</td></tr>';
		}
		

		$invoiceHtml .='<tr class="printTableTr"><td>';
		$invoiceHtml .='<div id="printDiv"><table class="table table-bordered theme1" align="center" cellspacing="1" cellpadding="2" border="0">';
		$invoiceHtml .='';

		$invoiceHtml .='<tr><td colspan="8">';
		$invoiceHtml .='<span><img src="'.SITE_IMAGE.INVOICE_LOGO_IMAGE.'" alt="Genius" height="80" widt="130" /></span>';
		$invoiceHtml .='<span style="float:right; text-align:center;"><b style="font-size:16px;">'.REPORT_CARD_HEADER_SCHOOL_NAME.'</b><br/><p style="width:100%; text-align:center; padding-left:20px;">'.INVOICE_SCHOOL_ADDRESS.'</p><h4>USER_COPY_TYPE</h4></span> ';
		$invoiceHtml .='</td></tr>';


		$invoiceHtml .='<tr>';
		$invoiceHtml .='<td colspan="2">Receipt No. : </td>';
		if(!empty($arrStudentFeePayment[0]['oldReceipt']))
			$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['oldReceipt'].' </td>';
		else
			$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['invoiceNo'].' </td>';
		$invoiceHtml .='<td colspan="2">Date : </td>';
		//$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['invoiceDate'].' </td>';
		$invoiceHtml .='<td colspan="2">'.date('d-m-Y',strtotime($arrStudentFeePayment[0]['paymentReceivedDate'])).' </td>';
		$invoiceHtml .='</tr>';

		$invoiceHtml .='<tr>';
		$invoiceHtml .='<td colspan="2">Student Name : </td>';
		$studentName=$arrStudentFeePayment[0]['firstName'].(empty($arrStudentFeePayment[0]['middleName'])?'':' '.$arrStudentFeePayment[0]['middleName']).(empty($arrStudentFeePayment[0]['lastName'])?'':' '.$arrStudentFeePayment[0]['lastName']);
		$invoiceHtml .='<td colspan="2">'.$studentName.' </td>';
		$invoiceHtml .='<td colspan="2">Class : </td>';
		$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['className'].'-'.$arrStudentFeePayment[0]['classSectionName'].' </td>';
		$invoiceHtml .='</tr>';

		$fatherName=$arrStudentFeePayment[0]['fatherFirstName'].(empty($arrStudentFeePayment[0]['fatherMiddleName'])?'':' '.$arrStudentFeePayment[0]['fatherMiddleName']).(empty($arrStudentFeePayment[0]['fatherLastName'])?'':' '.$arrStudentFeePayment[0]['fatherLastName']);

		$invoiceHtml .='<tr>';
		$invoiceHtml .='<td colspan="2">Father Name : </td>';		
		$invoiceHtml .='<td colspan="2">'.$fatherName.' </td>';
		$invoiceHtml .='<td colspan="2">Session : </td>';
		$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['acedemicYearName'].' </td>';
		$invoiceHtml .='</tr>';

		
		$motherName=$arrStudentFeePayment[0]['motherFirstName'].(empty($arrStudentFeePayment[0]['motherMiddleName'])?'':' '.$arrStudentFeePayment[0]['motherMiddleName']).(empty($arrStudentFeePayment[0]['motherLastName'])?'':' '.$arrStudentFeePayment[0]['motherLastName']);

		$invoiceHtml .='<tr>';
		
		$invoiceHtml .='<td colspan="2">Mother Name : </td>';
		$invoiceHtml .='<td colspan="2">'.$motherName.' </td>';
		$invoiceHtml .='<td colspan="2">S.R. Id : </td>';		
		$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['srId'].' </td>';
		$invoiceHtml .='</tr>';

		$invoiceHtml .='<tr>';
		//$invoiceHtml .='<th width="">S.No.</th>';
		//$invoiceHtml .='<th colspan="2">Fee Type</th>';
		$invoiceHtml .='<th colspan="5">Fees</th>';	
		$invoiceHtml .='<th>Fee(Fine)</th>';		
		$invoiceHtml .='<th>Discount</th>';
		$invoiceHtml .='<th>Amount</th>';		
		$invoiceHtml .='</tr>';

		$feeAmount=0;$feeFineAmount=0;$discountAmount=0;$paidAmount=0;
		$arrFeeHead=array();
		for($i=0; $i<count($arrStudentFeePayment); $i++){
			$feeAmount +=$arrStudentFeePayment[$i]['feeAmount'];
			$feeFineAmount +=$arrStudentFeePayment[$i]['feeFineAmount'];
			$discountAmount +=$arrStudentFeePayment[$i]['discountAmount'];
			$paidAmount +=$arrStudentFeePayment[$i]['paidAmount'];

			$arrFeeHead[]=$arrStudentFeePayment[$i]['feeHead'];
			$arrFeeAndFineAmount[]=$arrStudentFeePayment[$i]['feeAmount'].'('.$arrStudentFeePayment[$i]['feeFineAmount'].')';
			$arrFeeDiscountAmount[]=$arrStudentFeePayment[$i]['discountAmount'];
			$arrFeePaidAmount[]=$arrStudentFeePayment[$i]['paidAmount'];

			/*$invoiceHtml .='<tr>';
			//$invoiceHtml .='<td>'.($i+1).'</td>';
			//$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[$i]['feeType'].'</td>';
			$invoiceHtml .='<td colspan="5" width="375px" height="80px">'.$arrStudentFeePayment[$i]['feeHead'].'</td>';	
			$invoiceHtml .='<td>'.$arrStudentFeePayment[$i]['feeAmount'].'('.$arrStudentFeePayment[$i]['feeFineAmount'].')</td>';		
			$invoiceHtml .='<td>'.$arrStudentFeePayment[$i]['discountAmount'].'</td>';
			$invoiceHtml .='<td>'.$arrStudentFeePayment[$i]['paidAmount'].'</td>';		
			$invoiceHtml .='</tr>';*/
		}
		$height="180px";
		if(count($arrFeeHead)<=2){
			//mahavidhyalaya ganiyawali
			$height="80px";
		}
		$invoiceHtml .='<tr>';
		$invoiceHtml .='<td colspan="5" width="375px" height="'.$height.'">'.implode('<br/>', $arrFeeHead).'</td>';	
		$invoiceHtml .='<td>'.implode('<br/>', $arrFeeAndFineAmount).'</td>';		
		$invoiceHtml .='<td>'.implode('<br/>', $arrFeeDiscountAmount).'</td>';
		$invoiceHtml .='<td>'.implode('<br/>', $arrFeePaidAmount).'</td>';		
		$invoiceHtml .='</tr>';
		
		$feeAmount=sprintf("%.2f",$feeAmount);
		$feeFineAmount=sprintf("%.2f",$feeFineAmount);
		$discountAmount=sprintf("%.2f",$discountAmount);
		$paidAmount=sprintf("%.2f",$paidAmount);
		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="5">Total : </th>';	
		$invoiceHtml .='<td>'.$feeAmount.'('.$feeFineAmount.')</td>';		
		$invoiceHtml .='<td>'.$discountAmount.'</td>';
		$invoiceHtml .='<td>'.$paidAmount.'</td>';
		$invoiceHtml .='</tr>';


		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="2">Rupees In Word :</th>';		
		$invoiceHtml .='<td colspan="2">'.get_rupees_word_from_number($paidAmount).'</td>';
		$invoiceHtml .='<td colspan="2">Mode :</td>';
		$invoiceHtml .='<td colspan="2">'.$arrStudentFeePayment[0]['paymentMode'].'</td>';		
		$invoiceHtml .='</tr>';

		//$invoiceHtml .='<tr><td colspan="8"></td></tr>';

		$invoiceHtml .='<tr>';
		$invoiceHtml .='<th colspan="2">Remark :</th>';		
		$invoiceHtml .='<td colspan="2"></td>';
		$invoiceHtml .='<td colspan="2">Auth Sign.  :</td>';
		$invoiceHtml .='<td colspan="2"></td>';
		$invoiceHtml .='</tr>';

		//$invoiceHtml .='<tr><td colspan="8"></td></tr>';

		$invoiceHtml .='</table></div></td></tr></table>';
		$invoiceHtml .='</div><div style="clear:both;margin-bottom:170px;"></div>';

		$invoiceStudentCopyHtml=str_replace('USER_COPY_TYPE', 'Student Copy', $invoiceHtml);
		$invoiceSchoolCopyHtml=str_replace('USER_COPY_TYPE', 'School Copy', $invoiceHtml);
		echo $invoiceStudentCopyHtml;
		//echo '<div></div>';
		echo $invoiceSchoolCopyHtml;

	}

	?>