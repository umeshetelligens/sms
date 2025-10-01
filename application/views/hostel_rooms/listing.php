<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');
$s = @$_REQUEST['filters']['hostel_id'];

?>

<div id="content" class="card-box">
    <?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
                $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/hostel_rooms/csv_export?filters='.$s.'','class'=>'exportIcon','label'=>'CSV Export'))));
             echo '</div>'; 
    ?>

    <div class="tableList">
        <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
            <thead>
                <tr class="headrow">
                    <td>S.N.</td>
                    <td>Hostel Name</td>
                    <td>Floor Name</td>
                    <td>Floor number</td>
                    <td>No of rooms</td>        
                    <td>
                        <?php
                       
                        $controllerName = $this->uri->segment(1);

                        //$addActionName = $controllerName . '/add';
                        $editActionName = $controllerName . '/view';

                        if (check_module_action_access($actionLists, $addActionName)) {
                            //$this->load->view('common/listing_links', array('arrAllLinks' => array(0 => array('link' => SITE_ROOT_URL . '/' . $addActionName."/".$this->data['arrRecord']['hostel_id'], 'class' => 'addIcon', 'label' => 'Add'))));
                        }
                        ?>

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
                        <td><?php echo $row['hostel_name']; ?></td>
                        <td><?php echo $row['floor_name']; ?></td>
                        <td><?php echo $row['floor_number']; ?></td>
                        <td><?php echo $row['no_of_rooms_on_floor']; ?></td>
                        
                        <td>
                            <?php
                            $arrAllLinks = array();
                            if (check_module_action_access($actionLists, $editActionName)) {
                                $arrAllLinks[] = array('link' => SITE_ROOT_URL . '/' . $editActionName . '/' . $row['hostel_id'].'/'.$row['id'], 'label' => 'View Rooms', 'class' => 'viewIcon');
                            }
                        

                        if (count($arrAllLinks)) {
                            $this->load->view('common/listing_links', array('arrAllLinks' => $arrAllLinks));
                        }
                        
                }
                        ?>


                    </td>


                </tr>


    <?php
}if(empty($data_records)) {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }

if ($total_records > PER_PAGE_RECORD) {
    ?>
                <tr>
                    <td colspan="8">
                <?php echo $pagelinks; ?>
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


