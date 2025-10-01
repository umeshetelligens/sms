<?php

	 
if(!empty($printDiv))
{
	$this->load->view('common/headerPrint');
}
else
{

	$this->load->view('common/header');
	if($userType ==1)
	{
		$this->load->view('student/student_menu');
		$this->load->view('student/student_sub_menu');
	}
}

?>

<div id="content" class="card-box">
	<?php
	$backLink='';
	if(empty($printDiv)){
	?>
	 <?php
            $this->load->view('common/form_heading_msg');
        ?>
		<?php
        if(check_module_action_access($actionLists, 'student/listing_fee')){
        	$backLink='/student/exam_class_listing/'.$studentId;
        
		}else if(check_module_action_access($actionLists, 'student/parent_child_exam_listing')){
			$backLink='/student/parent_child_exam_listing/'.$studentId;
       
		}else if(check_module_action_access($actionLists, 'student/my_exam')){
			$backLink='/student/my_exam';
        
		}

		if(!empty($isReportCard)){
			echo '<a class="backButton btn btn-dark" href="'.$backLink.'">Back</a><br/><br/>';
		}
		?>
       
		<?php //if(empty($isReportCard)){echo '&nbsp;&nbsp;<a href="#" onclick="hideShowExamIntervalReportOption(this,\'examIntervalFilters\')">+</a>';} 
		?>
	
	<?php
	}
	$reportCardElement='upboard';
	if(defined('REPORT_CARD_THEME')){
		$arrReportCardTheme=unserialize(REPORT_CARD_THEME);
		if(isset($arrReportCardTheme[$classId])){
			$reportCardElement=$arrReportCardTheme[$classId];
		}else if(isset($arrReportCardTheme['all'])){
			$reportCardElement=$arrReportCardTheme['all'];
		}

	}
	$this->load->view('exam/reportcard/'.$reportCardElement,array('backLink'=>$backLink));

	?>
       
    </table>
<div>
<?php
if(!empty($printDiv))
	$this->load->view('common/footerPrint');
else
	$this->load->view('common/footer');
?>

