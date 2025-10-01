<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
       <?php
    $this->load->view('common/form_heading_msg');
	?>
	
	<?php
    $this->load->view('common/search');
    ?>
   <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
        <tr class="headrow">         
            <td>Name</td>
            <td>User Type</td>
            <td>Details</td> 
                     
        </td>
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
                   
                    <td><?php echo '<span style="color:#333;">'.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']).'</span>';
     
                        if(!empty($row['fatherFirstName']))
                            echo '<br/>'.$row['guardianPrefix'].'<span style="color:#333;"> '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']).'</span>';
                         
                        echo '<br/>S.R. Id: <span style="color:#333;">'.$row['srId'].'</span>';
                     '<br/> Class:<span style="color:#333;">'.$row['className'].'-'.$row['classSectionName'].'</span>'; ?>
                   </td>
                    <td>Student</td>
                    <td>
                    <?php
                     $arrAllLinks=array();
                         $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/view/'.$row['id'],'label'=>'View','class'=>'viewIcon');
                          if(count($arrAllLinks)){
                        $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                    }
                       
                     ?>
                    </td>
                </tr>
                <?php
            }

            if ($total_records > PER_PAGE_RECORD) {
                ?>
                <tr>
                    <td colspan="6">
        <?php echo $pagelinks; ?>
                    </td>
                </tr>
        <?php
    }
}
if (empty($data_records)) { ?>
    <tr>
                    <td colspan="6" style="color:red">
                            No Records found
                    </td>
                </tr>
<?php } 
?>

    </table></div>

    </div>
<?php
$this->load->view('common/footer');
?>

