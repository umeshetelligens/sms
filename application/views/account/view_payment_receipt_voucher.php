<?php
if(!empty($printDiv))
	$this->load->view('common/headerPrint');
else
	$this->load->view('common/header');
?>
<div id="content" class="box box-primary">
<div class="panel-body">

	<?php
	if(empty($printDiv)){
		?>
		<?php
        $this->load->view('common/form_heading_msg');
        ?>
        
		<p>
		<form id="printForm" name="submit" method="get" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

			<input type="hidden" id="printInput" name="printInput" value="0" />
		</form>
		</p>
		<?php 
	}


	?>

	<div class="view_voucher">
		<div class="inputForm">
        <table class="printTable" align="center" cellspacing="1" cellpadding="2" border="0">
			
			<?php
			if(empty($printDiv)){
				?>
			<tr class="printTableTr">
				<td>
					<div class="print">
                                            <img style="height:10px; width: 20px;"  class="printImg" onclick="printDiv();" 
                                            src="<?php echo SITE_ROOT_URL?>/public/images/print.png">
					</div>
				</td>
			</tr>	
				<?php
			}

			?>
			

			<tr class="printTableTr">
				<td>
					<div id="printDiv">
						<table border="0" align="center" cellpadding="0" cellspacing="0">
						  <tr>
						    <td><table class="table table-bordered" width="100%" cellspacing="0" cellpadding="0">
						      <tr>
						        <td width="120" align="center"><img src="<?php echo SITE_IMAGE.INVOICE_LOGO_IMAGE; ?>" /></td>
						        <td align="center" colspan="2" valign="middle"><span class="style1">
						        	<?php echo REPORT_CARD_HEADER_SCHOOL_NAME; ?>
						        </span><br /><br />

						          <span class="style3">
						          	<?php
						          	echo INVOICE_SCHOOL_ADDRESS;
						          	?>
						          </span><br /><br />

						         <span class="style4"> <b><?php echo $arrRecord['voucherType']; ?> Voucher</b></span></td>
						        
						      </tr>
						      <tr>
						        <td colspan="3">
						        			          
								  		<table class="table table-bordered"  border="0" cellspacing="3" cellpadding="3" align="center">
								  		            <tr>
								  		              <td colspan="2">Voucher No.: <?php 
								  		              //check table border 1
								  		              echo $arrRecord['voucherNo']; ?></td>
								  		              <td  colspan="2">Date: <?php echo format_date_local($arrRecord['voucherDate']); ?></td>
								  		            </tr>
								  		            <tr>
								  		              <td><?php echo $arrOptions['from']; ?>:</td>
								  		              <td class="typo">
								  		              	<?php echo $arrRecord['ledgerName']; ?>
								  		              </td>
								  		              <td  colspan="2">Amount: Rs. <?php echo number_format(round($arrRecord['amount'])); ?></td>
								  		            </tr>
								  		                     
								  					    <tr>
								  		              <td><?php echo $arrOptions['to']; ?>: </td>
								  		              <td colspan="3" class="typo"><?php 
								  					  if ($arrRecord['paymentModeId'] == "2"){ echo "Cheque &nbsp; &nbsp; &nbsp; Cheque No.: " . $arrRecord['chequeNo'] . " &nbsp;  &nbsp; &nbsp; &nbsp; Dated: " . format_date_local($arrRecord['chequeDated']); }
								  					  else if ($arrRecord['paymentModeId'] == "3"){ echo "Draft &nbsp; &nbsp; &nbsp; Draft No.: " . $arrRecord['chequeNo'] . " &nbsp;  &nbsp; &nbsp; &nbsp; Dated: " . format_date_local($arrRecord['chequeDated']); }
								  					  else { echo "Cash"; }
								  					   ?> </td>
								  		              </tr>
								  		            <tr>
								  		              <td>Memo: </td>
								  		              <td colspan="3" class="typo"><?php echo $arrRecord['transactionMemo']; ?></td>
								  		              </tr>
								  					  <tr>
								  		              <td colspan="2"><strong>Amount in Words: </strong><?php echo convert_number($arrRecord['amount']); ?> Only</td>
								  					  <td colspan="2"><strong>Total:</strong><strong>Rs. <?php echo number_format(round($arrRecord['amount'])); ?></strong></td>
								  		              </tr>
								  		            <tr>
								  		              <td colspan="4" align="center" valign="bottom">
								  					  <br />

								  					  <table width="100%" border="0" cellspacing="0" cellpadding="0">
								  		  <tr>
								  		    <td width="50%" align="center"><br />
								  		      <br />
								  		      Signature of Accountant <br />&nbsp;
								  		      <table width="100%" border="0" cellspacing="0" cellpadding="0">
								  		        <tr>
								  				<?php 
								  				
								  				if ($arrRecord['amount'] > 4999){ ?>
								  				
								  		          <td width="100"><table width="100%" border="1" cellspacing="3" cellpadding="3">
								  		            <tr>
								  		              <td align="center">Affix<br />
								  		                Revenue<br />
								  		                Stamp</td>
								  		            </tr>
								  		          </table></td>
								  				  <?php } ?>
								  		          <td valign="top" align="center" style="padding-left:5px"><br />
								  		            <?php echo ($arrRecord['voucherType']=='Payment')?'Paid':'Received'; ?> Rs.: <strong><?php echo number_format(round($arrRecord['amount'])); ?></strong><br />
								  		            In Words: <span class="style5"><?php echo convert_number($arrRecord['amount']); ?></span></td>
								  		        </tr>
								  		      </table>
								  			  <?php 
								  				
								  				if ($arrRecord['amount'] > 5000){ ?>
								  				<br />
								  		Signature on revenue stamp for Rs 5000/- &amp; above &nbsp;
								  		<?php } ?></td>
								  		    <td width="50%" valign="top" style="padding-left:20px" align="center">Passed for Rs. <?php echo number_format(round($arrRecord['amount'])); ?>/-<br />
								  		      <br /><br />
								  		     <center> Auth. Signatory</center><br />
								  		      <br />
								  		      <?php echo ($arrRecord['voucherType']=='Payment')?'Paid':'Received'; ?>  by me Rs. <?php echo number_format(round($arrRecord['amount'])); ?>/-<br />
								  		      <br /><br />
								  		      <center>Cashier</center></td>
								  		  </tr>
								  		</table>

								  					  
								  					  
								  					   </td>
								  		              </tr>
								  		          </table>
								  	
								  </td>
						        </tr>
						    
						    </table></td>
						  </tr>
						</table>
					</div>
				</td>
			</tr>

		</table></div>
	</div>     
                     

</div>
</div>
<?php
if(!empty($printDiv))
	$this->load->view('common/footerPrint');
else
	$this->load->view('common/footer');
?>

