<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

?>

<div id="content" class="card-box">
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
                        if(check_module_action_access($actionLists, 'account/view_invoice')){
                            $viewInvoice=true;
                        }

                        for($i=0; $i<count($arrStudentFeePaymentId); $i++){
                            //if($i!=0)
                              //  echo '<br/><br/>';
                            echo '<tr>';
                            echo '<td>'.($i+1).'</td>';
                            echo '<td>';
                            if($viewInvoice)
                                echo '<a class="btn btn-warning" href="'.SITE_ROOT_URL.'/account/view_invoice/'.$arrStudentFeePaymentId[$i]['id'].'">'.$arrStudentFeePaymentId[$i]['studentFeePaymentId'].'</a>';
                            else
                                echo '<span class="btn btn-warning">'.$arrStudentFeePaymentId[$i]['studentFeePaymentId'].'</span>';
                             echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                 
      
        <tr>
             <td align="right" colspan="2">
                <?php
                if(check_module_action_access($actionLists, 'student/listing_fee')){
                    $listUrl=SITE_ROOT_URL.'/student/listing_fee/'.$studentId;
                    $listUrl .='?academicYearId='.$academicYearId;
                    $listUrl .='&classSectionId='.$classId.'-'.$sectionId;
                   
                ?>
                <a href="<?php echo $listUrl; ?>" class="cancelButton btn btn-dark">View Fees</a>
                <?php } 
                ?>
                
            </td>
        </tr>
       
    </table>
</form>

</div>
<?php
$this->load->view('common/footer');
?>

