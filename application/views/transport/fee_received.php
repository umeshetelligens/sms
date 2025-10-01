<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">    
   <?php
            $this->load->view('common/form_heading_msg');
        ?>
  <table class="table table-striped table-bordered jambo_table"  align="center" cellspacing="1" cellpadding="2" border="0">
                        <tr>
                            <th>S.N.</th>
                            <th>Invoice</th>
                        </tr>
                        <?php
                        $viewInvoice=false;
                        if(check_module_action_access($actionLists, 'transport/view_receipt')){
                            $viewInvoice=true;
                        }

                        for($i=0; $i<count($arrStudentFeePaymentId); $i++){
                           // if($i!=0)
                             //   echo '<br/><br/>';
                            echo '<tr>';
                            echo '<td>'.($i+1).'</td>';
                            echo '<td>';
                            if($viewInvoice)
                                echo '<a class="btn btn-warning" href="'.SITE_ROOT_URL.'/transport/view_receipt/'.$arrStudentFeePaymentId[$i]['id'].'">'.$arrStudentFeePaymentId[$i]['studentFeePaymentId'].'</a>';
                            else
                                echo '<span class="btn btn-warning">'.$arrStudentFeePaymentId[$i]['studentFeePaymentId'].'</span>';

                            echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                    
                 
      
        <tr>
             <td align="right" colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'transport/student_fee_listing')){
                ?>
                <a class="cancelButton btn btn-dark" href="<?php echo SITE_ROOT_URL;?>/transport/student_fee_listing/<?php echo $studentId; ?>" class="cancelButton">View Fees</a>
                <?php } 
                ?>
                
            </td>
        </tr>
       
    </table>
</form>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

