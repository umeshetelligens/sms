<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
    <?php
    $this->load->view('common/form_heading_msg');   
    $this->load->view('common/search');
    ?>
    <?php
                $controllerActionName=$this->uri->segment(2);
                $arrControllerActionName=explode('_',$controllerActionName);
                $moduleName=$arrControllerActionName[0];
                if(count($arrControllerActionName)>2){
                    $liVar=array_pop($arrControllerActionName);
                    $moduleName=implode('_', $arrControllerActionName);
                }
                
                if(check_module_action_access($actionLists, 'conf/add_'.$moduleName)){
                                      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';

                    $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/conf/add_'.$moduleName,'class'=>'addIcon','label'=>'Add'))));
                            echo "</div>";
                 } 
                ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
        <tr class="headrow">
            <td>S.N.</td>
            <td>Academic Year</td>
            <td>Fee Head</td>
            <td>Class</td>
            
            <td>Order</td>
            <td>Fees</td>
            <td>Fine Per Day</td>
            <td>Collection Date</td>
            <td>Validity</td>
            <!--td>Start-End Date</td-->

            <td>Active</td>
            <td>Action</td>
        </tr>
        </thead>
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
                    <td><?php echo $row['acedemicYearName']; ?></td>
                    <td><?php echo $row['feeHead']; ?></td>
                    <td><?php
                        if (!empty($row['feeClassSection'])) {
                            foreach ($row['feeClassSection'] as $row1)
                                echo $row1['name'] . '<br/>';
                        }
                        ?></td>
                    
                    <td><?php echo $row['flow']; ?></td>
                    <td><?php echo $row['fees']; ?></td>
                    <td><?php echo $row['feeFinePerDay']; ?></td>
                    <td><?php echo format_date($row['feeCollectionStartDate']) . ' <br/><b>To</b><br/> ' . format_date($row['feeCollectionEndDate']); ?></td>
                    <td><?php echo format_date($row['validFrom']) . ' <br/><b>To</b><br/> ' . format_date($row['validTo']); ?></td>
                    <!--td><?php //echo format_date($row['startDate']) . ' <br/><b>To</b><br/> ' . format_date($row['endDate']); ?></td-->

                    <td><?php echo!empty($row['isActive']) ? 'Yes' : 'No'; ?></td>


                    <td>
        <?php

                $arrAllLinks=array();
                if(check_module_action_access($actionLists, 'conf/edit_'.$moduleName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/conf/edit_'.$moduleName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
                if(check_module_action_access($actionLists, 'conf/view_'.$moduleName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/conf/view_'.$moduleName.'/'.$row['id'],'label'=>'View','class'=>'viewIcon'); 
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
                    <td colspan="13">
        <?php echo $pagelinks; ?>
                    </td>
                </tr>
        <?php
    }
}
else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>

    </table>

    </div></div>
<?php
$this->load->view('common/footer');
?>

