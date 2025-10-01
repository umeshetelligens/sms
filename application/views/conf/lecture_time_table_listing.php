<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
    <?php
    $this->load->view('common/form_heading_msg');   
    $this->load->view('common/search');
    ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>    <tr class="headrow">
            <td>S.N.</td>
           
            <td>Academic Year</td>
            <td>Class</td>
            <td>Subject</td>
            <td>Lecture Day</td>
            <td>Lecture Time</td>
            <td>Staff</td>
            <td>Active</td>
			<td>Action<?php
        $controllerActionName=$this->uri->segment(2);
        $arrControllerActionName=explode('_',$controllerActionName);
        $moduleName=$arrControllerActionName[0];
        if(count($arrControllerActionName)>2){
            $liVar=array_pop($arrControllerActionName);
            $moduleName=implode('_', $arrControllerActionName);
        }
        
        if(check_module_action_access($actionLists, 'conf/add_'.$moduleName)){
            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/conf/add_'.$moduleName,'class'=>'addIcon','label'=>'Add'))));
        } 
        ?></td>
        </tr></thead>

        <?php
        if (is_array($data_records) && count($data_records) > 0) {
            $counter = $current_page;
            foreach ($data_records as $row) {
                $counter++;
                ?>
                <tr class="<?php if ($counter % 2 == 0) {
            echo "row1";
        } else {
            echo "row2";
        } ?>">
                    <td><?php echo $counter; ?></td>
                    <td><?php echo $row['academicYearName']; ?></td>
                    <td><?php echo $row['className']; ?></td>
                    <td><?php echo $row['subjectName']; ?></td>
                    <td><?php echo isset($arrWeekDays[$row['weekDay']])?$arrWeekDays[$row['weekDay']]:''; ?></td>
                    <td><?php echo $row['timeIntervalName'].' ('.date('H:i',strtotime($row['startTime'])).' - '.date('H:i',strtotime($row['endTime'])).')'; ?></td>
                   
                    <td><?php echo $row['firstName'].(!empty($row['middleName'])?' '.$row['middleName']:'').(!empty($row['lastName'])?' '.$row['lastName']:''); ?></td>
                    <td><?php echo!empty($row['isActive']) ? 'Yes' : 'No'; ?></td>


                    <td>
        <?php

                $arrAllLinks=array();
                if(check_module_action_access($actionLists, 'conf/edit_'.$moduleName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/conf/edit_'.$moduleName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
             
                if(count($arrAllLinks)){
                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                } ?>
                    </td>
                </tr>
                <?php
            }

            if ($total_records > PER_PAGE_RECORD) {
                ?>
                <tr>
                    <td colspan="9">
        <?php echo $pagelinks; ?>
                    </td>
                </tr>
        <?php
    }
}else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
?>

    </table></div>

    </div>
<?php
$this->load->view('common/footer');
?>

