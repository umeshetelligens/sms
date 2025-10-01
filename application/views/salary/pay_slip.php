<?php
if(empty($printInput))
    $this->load->view('common/header');
else
    $this->load->view('common/headerPrint');
?>

<div id="content" class="box box-primary">
<div class="panel-body">      
    <?php
	if(empty($printInput)){
		$this->load->view('common/form_heading_msg');
	    $this->load->view('common/search');
	}
    ?>


    <div>
        <?php
        if(!empty($arrSalaryComponent)){
           
            $html= '<table class="table table-bordered" align="center" cellspacing="1" cellpadding="2" border="0">';
            if(empty($printInput)){
	            $html .='<tr class="printTableTr"><td colspan="2"><div class="print"><img class="printImg" onclick="printDivWithSearchForm();" src="<?php echo SITE_ROOT_URL?>/public/images/print.png" /></div>';
	            $html .='</td></tr>';
	        }

           $html .='<tr><td colspan="2">';
	        $html .='<span><img src="'.SITE_IMAGE.INVOICE_LOGO_IMAGE.'" alt="Genius" height="80" width="130" /></span>';
	        $html .='<span style="text-align:center; float:right"><b style="font-size:28px;">'.REPORT_CARD_HEADER_SCHOOL_NAME.'</b><br/>';
	        $html .=''.INVOICE_SCHOOL_ADDRESS.'<br/>';
	        $html .='<b style="font-size:18px;">Pay Slip for the month of '.$arrMonth[$selectedMonth].' '.$selectedYear.'</b>';    
	        $html .='</td></tr>';

	        $staffName=$arrSalaryComponent[0]['firstName'];
	        $staffName .=!empty($arrSalaryComponent[0]['middleName'])?' '.$arrSalaryComponent[0]['middleName']:'';
	        $staffName .=!empty($arrSalaryComponent[0]['lastName'])?' '.$arrSalaryComponent[0]['lastName']:'';
	        $html .='<tr>';
	        $html .='<td>Name : '.$staffName.'</td>';
	        $html .='<td>Staff Id : '.$arrSalaryComponent[0]['staffId'].'</td>';
	        $html .='</td></tr>';

	        $html .='<tr>';
	        $html .='<td colspan="2">Days Paybale : '.$arrSalaryComponent[0]['presentDayCount'].'</td>';
	        //$html .='<td>Staff Id : '.$arrSalaryComponent[0]['staffId'].'</td>';
	        $html .='</td></tr>';

	        echo $html;
            $arrIncome=array();$arrDeduction=array();
            $totalIncome=0;$totalDeduction=0;
            foreach($arrSalaryComponent as $arrData){
                $componentAmount=$arrData['amount'];               

                $inputText=$componentAmount;
                if($arrData['isDeductable']){
                	$totalDeduction=$totalDeduction+$componentAmount;
                    if(count($arrDeduction)%2==0){$rowClass='row2';}else{$rowClass='row1';}
                    $rowHtml='<tr class="'.$rowClass.'"><td>'.$arrData['componentName'].'</td><td>'.$inputText.'</td></tr>';
                    $arrDeduction[]=$rowHtml;
                }else{
                	$totalIncome=$totalIncome+$componentAmount;
                    if(count($arrIncome)%2==0){$rowClass='row2';}else{$rowClass='row1';}
                    $rowHtml='<tr class="'.$rowClass.'"><td>'.$arrData['componentName'].'</td><td>'.$inputText.'</td></tr>';
                    $arrIncome[]=$rowHtml;
                }
            }
            echo '<tr class="headrow">';
            echo '<td width="50%">Income</td>';
            if(count($arrDeduction)){
                echo '<td>Deduction</td>';
            }
            echo '</tr>';
            echo '<tr>';
            $comHtml='<td align="left">';
            $comHtml .='<table class="table table-bordered" style="border:0px" width="100%" align="center" cellspacing="1" cellpadding="2">';
            $comHtml .='COMPONENT';
            $comHtml .='</table>';
            $comHtml .='</td>';

            $comHeadHtml='<tr><td><b>Description</b></td><td><b>Amount</b></td></tr>';
            $comIncomeFooterHtml='<tr><td><b>Gross Pay</b></td><td><b>'.$totalIncome.'</b></td></tr>';
            $comDeductionFooterHtml='<tr><td><b>Gross Deduction</b></td><td><b>'.$totalDeduction.'</b></td></tr>';
            if(count($arrIncome)){
            	$comMainHtml=implode('',$arrIncome);
            	$footHtml='';
            	if(count($arrDeduction)>count($arrIncome)){
            		for($i=0; $i<(count($arrDeduction)-count($arrIncome)); $i++){
            			$footHtml .='<tr><td colspan="2">&nbsp;</td></tr>';
            		}
            	}

            	$comIncomeFooterHtml=$footHtml.$comIncomeFooterHtml;

            	$comMainHtml=$comHeadHtml.$comMainHtml.$comIncomeFooterHtml;
            	echo str_replace('COMPONENT', $comMainHtml, $comHtml);
            }
                

            if(count($arrDeduction)){
            	$comMainHtml=implode('',$arrDeduction);
            	$footHtml='';
            	if(count($arrDeduction)<count($arrIncome)){
            		for($i=0; $i<(count($arrIncome)-count($arrDeduction)); $i++){
            			$footHtml .='<tr><td colspan="2">&nbsp;</td></tr>';
            		}
            	}
            	$comDeductionFooterHtml=$footHtml.$comDeductionFooterHtml;

            	$comMainHtml=$comHeadHtml.$comMainHtml.$comDeductionFooterHtml;
            	echo str_replace('COMPONENT', $comMainHtml, $comHtml);
            }
                
            $netPay=round($totalIncome-$totalDeduction);
            echo '</tr>';
            echo '<tr><td><b>Net Pay : '.$netPay.'</b></td><td><b>In Words : '.get_rupees_word_from_number($netPay).'</b></td></tr>';

            echo '<tr><td colspan="2"><i>Remark : This is computer generated Payslip and does not require any signature.</i></td></tr>';
            echo '<table>';
            

        }else{
        	$this->load->view('common/no_record');
        }

        ?>

    </div>


</div>
</div>
<?php
if(empty($printInput))
    $this->load->view('common/footer');
else
    $this->load->view('common/footerPrint');
?>


