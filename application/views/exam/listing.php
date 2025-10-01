<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
    <?php

        $controllerName=$this->uri->segment(1);
        
        $addActionName=$controllerName.'/add';
        $editActionName=$controllerName.'/edit';
        $viewActionName=$controllerName.'/view';
        $viewStudentActionName=$controllerName.'/listing_student';
        if(check_module_action_access($actionLists, $addActionName)){
        	      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';

            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
                     echo '</div>'; 
} 

            ?>
     <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Name</td>
	<td>Academic Year</td>
	<td>Interval Name</td>
        <td>Class</td>
        <td>Subject</td>
        <td>Exam Marks</td>
        <td>Report Card Marks</td>
        <td>Passing Marks</td>
        <td>Date</td>
	<td>Active</td>
	<td>
            Action</td>
            
	</tr></thead>
	
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				$createdModtext='Created :'.$row['created'].' Modified :'.$row['modified'];
				
				?>
				<tr title="<?php echo $createdModtext; ?>" class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['name']; 
				if($row['examType']==1)
					echo '-Oral';
				else
					echo '-Written';
				$arrOtherAttr=array();
				if(!empty($row['examPartName']))
					$arrOtherAttr[]='Part : '.$row['examPartName'];

				if(!empty($row['examSkillsName']))
					$arrOtherAttr[]='Skills : '.$row['examSkillsName'];

				if(!empty($row['examAssesmentName']))
					$arrOtherAttr[]='Assesment : '.$row['examAssesmentName'];

				if(!empty($arrOtherAttr))
					echo '<br/>'.implode('<br/>', $arrOtherAttr);

				?></td>
				<td><?php echo $row['acedemicYearName']; ?></td>
				<td><?php echo $row['examIntervalName']; ?></td>
				<td><?php echo $row['classSectionName']; ?></td>
                <td><?php echo $row['subjectName']; ?></td>
                <td><?php echo $row['examMarks']; ?></td>
                <td><?php 
                		$reportCardObtainedMarksRounding='Round';
                		if($row['reportCardObtainedMarksRounding']=='1'){
                			$reportCardObtainedMarksRounding='Floor';
                		}else if($row['reportCardObtainedMarksRounding']=='2'){
                			$reportCardObtainedMarksRounding='Ceil';
                		}
                	echo $row['reportCardMarks'].'<em>('.$reportCardObtainedMarksRounding.')</em>'; ?></td>
                <td><?php echo $row['passingMarks']; ?></td>
                <td><?php echo mdate($date_string,strtotime($row['examDate'])); 

                echo '<br/>Order: '.$row['flow'];
                ?></td>
				<td ><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td class="action-td" style="text-align: center;line-height: 34px;min-width:190px;">
				<?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
             
             	if(check_module_action_access($actionLists, $viewActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewActionName.'/'.$row['id'],'label'=>'View','class'=>'viewIcon');
                } 

                if(check_module_action_access($actionLists, $viewStudentActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$viewStudentActionName.'/'.$row['id'],'label'=>'Student','class'=>'studentIcon');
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
			<td colspan="12">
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
</div>
<?php
$this->load->view('common/footer');
?>

