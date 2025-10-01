<?php
if(empty($printDiv))
    $this->load->view('common/header');
else
    $this->load->view('common/headerPrint');
?>

<div id="content" class="box box-primary">
<div class="panel-body">   
    
    <div class="inputForm">
         <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" width="auto" border="0">
          

           
            <tr>
                <td align="right">Staff Details:</td>
                <td align="left">
                    <?php echo 'Name:'.$arrRecord['firstName'].(empty($arrRecord['middleName'])?'':' '.$arrRecord['middleName']).(empty($arrRecord['lastName'])?'':' '.$arrRecord['lastName']);
                if(!empty($arrRecord['email']))
                    echo '<br/>Email: '.$arrRecord['email'];
                 ?>
                 
                </td>
            </tr> 
            <tr>
                <td align="right" colspan="2">
                    <?php
                    if(check_module_action_access($actionLists, 'staff/listing')){
                    ?>
                    <a class="cancelButton btn btn-dark" href="<?php echo SITE_ROOT_URL;?>/staff/listing"> Back</a>
                    <?php
                    }
                    ?>
                </td>
            </tr>
        </table>

    </div>

    <div>
        <?php
        if(!empty($arrSalaryComponent)){
            echo '<form method="post" accept-charset="utf-8" action="'.$module_action.'"  class="search"  id="printForm" />
        ';
            echo '<p>&nbsp;</p><table class="table table-striped table-bordered jambo_table" width="700px" align="center" cellspacing="1" cellpadding="2" border="0">';
            if(!empty($message)){
                echo '<tr><td colspan="2" align="center" class="errormsg">'.$message.'</td></tr>';
            }

            $arrIncome=array();$arrDeduction=array();
            foreach($arrSalaryComponent as $arrData){
                $componentAmount=0;
                if(isset($arrStaffComponentAmount[$arrData['id']])){
                    $componentAmount=$arrStaffComponentAmount[$arrData['id']];
                }
                $inputText='Rs. <input type="text" name="component['.$arrData['id'].']" value="'.$componentAmount.'" />';
                if($arrData['isDeductable']){
                    if(count($arrDeduction)%2==0){$rowClass='row2';}else{$rowClass='row1';}
                    $rowHtml='<tr class="'.$rowClass.'"><td width="200px">'.$arrData['name'].'</td><td width="150px">'.$inputText.'</td></tr>';
                    $arrDeduction[]=$rowHtml;
                }else{
                    if(count($arrIncome)%2==0){$rowClass='row2';}else{$rowClass='row1';}
                    $rowHtml='<tr class="'.$rowClass.'"><td  width="200px">'.$arrData['name'].'</td><td width="150px">'.$inputText.'</td></tr>';
                    $arrIncome[]=$rowHtml;
                }
            }
            echo '<thead><tr class="headrow">';
            echo '<td>Income</td>';
            if(count($arrDeduction)){
                echo '<td>Deduction</td>';
            }
            echo '</tr></thead>';
            echo '<tr>';
            $comHtml='<td align="left">';
            $comHtml .='<table class="table table-striped table-bordered jambo_table" style="border:0px" width="100%" align="center" cellspacing="1" cellpadding="2">';
            $comHtml .='COMPONENT';
            $comHtml .='</table>';
            $comHtml .='</td>';
            if(count($arrIncome))
                echo str_replace('COMPONENT', implode('',$arrIncome), $comHtml);

            if(count($arrDeduction))
                echo str_replace('COMPONENT', implode('',$arrDeduction), $comHtml);

            echo '</tr>';
            echo '<tr><td colspan="2" align="right">';
            echo '<input type="submit" name="submit" class="btn btn-success" value="Submit">';
            echo '</td></tr>';
            echo '<table>';
            echo '</form>';

        }

        ?>

    </div>


</div>
</div>
<?php
if(empty($printDiv))
    $this->load->view('common/footer');
else
    $this->load->view('common/footerPrint');
?>


