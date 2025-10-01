<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');

?>

<div id="content" class="box box-primary box-custom-0">
    <div class="panel">
        <div class="panel-body">
	 <?php
    $this->load->view('common/form_heading_msg');
     ?>
	 
	 <?php 
    $this->load->view('common/search');
    ?>

      <?php
            if(empty($isSRRegister) && check_module_action_access($actionLists, 'student/add')){
                 echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
                $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/student/add','class'=>'addIcon','label'=>'Add Student'))));
                echo "</div>";
            } 

            $transportFeeAccess=0;
            if(check_module_action_access($actionLists, 'transport/student_fee_listing')){
                $transportFeeAccess=1;
            }

            
            ?>
    
    <div class="tableList">
  

    <?php
    $isListingUrl=true;
    if(!empty($isReceiveFees) || !empty($isReceiveTransportFees)){
        $isListingUrl=false;
    }

    if(!empty($canExport) && $isListingUrl){
        ?>

        <button onclick="downloadWithSearchForm()" class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Download</button>
        <?php
        //echo '<div class="print">';
        //echo '<a alt="Download" onclick="downloadWithSearchForm()" title="Download" onclick="" href="#" class="download"></a>';
        //echo '</div>';
    }
    ?>
    
   
    
    <div id="printDiv">
    <table class="table jambo_table table-striped table-bordered"  align="center" cellspacing="1" cellpadding="2" border="0">
         <thead>
	<tr class="headrow">
		<td>S.N.</td>
		<td colspan="2">Name</td>
        <td>Class</td>
        <td>Registration No</td>
		<td>Active</td>
		<td width="200px">Action</td>
            
	</tr>
	</thead>
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
                <td>
                    <?php  
                        if(empty($row['profilePic']))
                            $row['profilePic']=SITE_ROOT_URL.'/public/images/user_default.jpg';
                        else
                            $row['profilePic']= SITE_ROOT_URL."/public/site_content/student_images/200X200/".$row['profilePic']."?time=".strtotime($row['modified']);
                        echo !empty($row['profilePic'])?'<img width="50px" class="profileImg" src="'.$row['profilePic'].'"  />':''; ?>
                </td>
				<td>

                    
                       <?php echo '<span style="color:#333;">'.$row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']).'</span>';
     
                        if(!empty($row['fatherFirstName']))
                            echo '<br/>'.$row['guardianPrefix'].'<span style="color:#333;"> '.$row['fatherFirstName'].(empty($row['fatherMiddleName'])?'':' '.$row['fatherMiddleName']).(empty($row['fatherLastName'])?'':' '.$row['fatherLastName']).'</span>';
                         
                        echo '<br/>S.R. Id: <span style="color:#333;">'.$row['srId'].'</span>';
                         ?>
                   

                </td>
				<td><?php echo $row['className'].'-'.$row['classSectionName']; ?></td>
                                <td><?php echo $row['registrationNo']; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                <td>
                    <?php
                    $arrAllLinks=array();
                    if($isListingUrl && check_module_action_access($actionLists, 'student/edit')){
                        $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/edit/'.$row['id'],'label'=>'Edit','class'=>'editIcon');                               
                    } 

                    if($isListingUrl && check_module_action_access($actionLists, 'student/view')){
                        $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/view/'.$row['id'],'label'=>'View','class'=>'viewIcon'); 
                    } 

                    if(($isListingUrl || !empty($isReceiveFees)) && check_module_action_access($actionLists, 'student/listing_fee')){
                        //$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/listing_fee/'.$row['id'],'label'=>'Fees','class'=>'feesIcon'); 
                    }

                    // if(($isListingUrl || !empty($isReceiveTransportFees)) && $transportFeeAccess && !empty($row['transportPassengerId']))
                    // {
                        // $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/transport/student_fee_listing/'.$row['id'],'label'=>'Transport Fees','class'=>'tpFeesIcon');                       
                    // }

                    if(($isListingUrl) && check_module_action_access($actionLists, 'student/exam_class_listing')){
                        //$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/exam_class_listing/'.$row['id'],'label'=>'Exams','class'=>'examIcon');
                    }                                

                    if(($isListingUrl) && check_module_action_access($actionLists, 'attendance/student_yearly_attendance')){
                        //$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/attendance/student_yearly_attendance/'.$row['id'],'label'=>'Attendance','class'=>'attendanceIcon');                        
                    }

                    if(($isListingUrl) && check_module_action_access($actionLists, 'timetable/student')){
                        //$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/timetable/student/'.$row['id'],'label'=>'Time Table','class'=>'timeTableIcon');  
                    }
                    
                    if(count($arrAllLinks)){
                        $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                    }
                       
                    ?>
				</td>
                                
                                
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="8">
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


</div></div></div></div>
<?php
$this->load->view('common/footer');
?>

