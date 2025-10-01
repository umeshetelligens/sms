<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
    <form name="submit" method="post" enctype="multipart/form-data" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
    
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">

            <tr>
                 <tr>
                <td align="right">Year:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="year">
                        <?php
                        if (!empty($arrYears)) {
                            foreach($arrYears as $k=>$v){
                                $sel='';
                                if($selectedYear==$k)
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $k . '">' . $v . '</option>';
                            }
                                
                        }
                        ?>
                    </select>
                </td>
            </tr>
                <td align="right">Month:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="month">
                        <?php
                        if (!empty($arrMonth)) {
                            foreach($arrMonth as $k=>$v){
                                $sel='';
                                if($selectedMonth==$k)
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $k . '">' . $v . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
            </tr> 
            <tr>
                <td align="right">Class:</td>
                <td align="left">
                    <select class="form-control form-control-auto" name="classSectionId">
                        <option value="">Select</option>
                        <?php
                        if (!empty($classSection)) {
                            for ($i = 0; $i < count($classSection); $i++){
                                $sel='';
                                if($selClassSection==$classSection[$i]['id'])
                                    $sel='selected="selected"';

                                echo '<option '.$sel.' value="' . $classSection[$i]['id'] . '">' . $classSection[$i]['name'] . '</option>';
                            }
                                
                        }
                        ?>
                    </select>

                </td>
            </tr> 
             <tr>
                <td align="right">Upload CSV File:</td>
                <td align="left">
                    <input type="file" name="studentCsvFile" size="20" />
                </td>
            </tr>




            <tr>
                <td align="right"></td>
                <td align="left"><input type="submit" name="attendanceSubmit" class="btn btn-success" value="Submit">
                    &nbsp;&nbsp;
                    <button type="submit" name="sampleFile" class="btn btn-info" value="Sample File">
                        <i class="fa fa-download"> Sample File</i>

                </td>
            </tr>

        </table>
    
    </div>



    
    
    
       
  </form>
</div>


<?php
$this->load->view('common/footer');
?>

