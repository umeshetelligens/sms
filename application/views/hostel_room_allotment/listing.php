<?php
$this->load->view('common/header');
$this->load->view('hostel/hostel_menu');

?>

<script type="text/javascript">
var tableToExcel1 = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>


<div id="content" class="card-box">
    <?php
    $fdata = @$_GET['filters']['hostel_id'];
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');    ?>
     <input type="button" class="btn btn-primary pull-right" style="margin-right: 5px;" onclick="tableToExcel1('testTable', 'Student')" value="Export"  />


    <div class="tableList">
        <table class="table table-striped table-bordered jambo_table"  id="testTable"  align="center" cellspacing="1" cellpadding="2" border="0">
            <thead>
                <tr class="headrow">
                    <td>S.N.</td>        
                    <td>Hostel</td>
                    <td>Floor</td>
                    <td>Room No.</td>
                   <td>Total No. of Beds</td>
                    <td>Available Bed No.</td>  
                    <td>Booked Bed No.</td>
                    <td>Sharing</td>  
                    <td>
                        <?php
                       
                        $controllerName = $this->uri->segment(1);
                        $editActionName = $controllerName . '/add';
                        if (check_module_action_access($actionLists, $addActionName)) {
                            //$this->load->view('common/listing_links', array('arrAllLinks' => array(0 => array('link' => SITE_ROOT_URL . '/' . $addActionName."/".$this->data['arrRecord']['hostel_id'], 'class' => 'addIcon', 'label' => 'Add'))));
                        }
                        ?>

                </tr></thead>

            <?php
            if (is_array($data_records) && count($data_records) > 0) {
                $counter = $current_page;

               // echo '<pre>';print_r($data_records);die;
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
                        <td><?php echo $row['room_no']; ?></td>
                        <?php 
                        $avaible_beds = 0;
                            switch($row['room_sharing_properties']){
                            case 'Single':
                                $avaible_beds = 1;
                                break;
                            case 'Double':
                                $avaible_beds = 2;
                                break;
                            case '3 Bed':
                                $avaible_beds = 3;
                                break;
                            case '4 Bed':
                                $avaible_beds = 4;
                                break;
                            case '5 Bed':
                                $avaible_beds = 5;
                                break;
                            case '6 Bed':
                                $avaible_beds = 6;
                                break;
                          
                            default: 
                            $avaible_beds = $row['room_sharing_properties'];
                                break;
                            }
                        
                        
                        ?>
                        <?php   $booked_rooms_arr = explode(",", $row['booked_beds']); ?>
                        
                       <td><?php echo $avaible_beds;?></td>

                        <td>

                            <?php 
                        
                        
                            $availble_beds_no = array();
                            for($i=1;$i<=$avaible_beds;$i++){
                                $bed_no = $row['room_no']*100+$i;
                                if(!in_array($bed_no,$booked_rooms_arr)){
                                    $availble_beds_no[] = $bed_no;
                                }
                            }
                            if(count($availble_beds_no)>0){ 
                                 echo implode(", ", $availble_beds_no);
                         }else{
                            echo 'No bed is available';
                         }   
                            ?>
                        
                        </td>
                        <td>
                            <?php 
                            foreach($booked_rooms_arr as $booked_beds){

                                if(!empty($booked_beds)){
                             ?> 

                                <a href="<?php echo SITE_ROOT_URL;?>/hostel_room_allotment/view_details/<?php echo $booked_beds."/".$row['id']; ?>" class="cancelButton btn btn-dark"><?php echo $booked_beds; ?></a>&nbsp;

                                <?php } }
                            
                            ?></td>
                        
                        
                        <td><?php echo $row['room_sharing_properties']; ?></td>
                        
                        <td>
                            <?php
                            $arrAllLinks = array();
                            if (check_module_action_access($actionLists, $editActionName)) {
                                $arrAllLinks[] = array('link' => SITE_ROOT_URL . '/' . $editActionName . '/' . $row['id'].'/', 'label' => 'Allot Room', 'class' => 'editIcon');
                            }
                        

                        if (count($arrAllLinks)) {
                            $this->load->view('common/listing_links', array('arrAllLinks' => $arrAllLinks));
                        }
                        
                }
                        ?>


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
                    }if(empty($data_records)) {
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


