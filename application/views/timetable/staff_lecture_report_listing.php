<?php
$this->load->view('common/header');
?>

<div id="content">
    <?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
<div>&nbsp;</div>



     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>   <tr class="headrow">
            <td>S.N.</td>
            <td>Staff</td>
            <td>Lecture Assigned</td>
            <td>Lecture Attained</td>
        </tr></thead>
        <?php
        if(is_array($data_records) && count($data_records)>0)
        {
            $counter=$current_page;
            foreach($data_records as $row){
                $counter++;
                ?>

                <tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
                    <td><?php echo $counter; ?></td>
                    <td><?php echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
                    echo '<br/>Username : '.$row['username'];
                    ?>

                    </td>

                    <td><?php echo $row['totalLectureAssigned']; ?></td>

                    <td><?php echo $row['totalLectureAttained']; ?></td>
                
                </tr>
                <?php


            }

            if($total_records>PER_PAGE_RECORD)
            {
            ?>
            <tr>
            <td colspan="4">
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
    </table>

</div>


</div>
<?php
$this->load->view('common/footer');
?>

