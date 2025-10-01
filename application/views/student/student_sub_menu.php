<style>
.amenu{background-color: #34d3eb !important}
</style>
<ul class="nav nav-tabs sub-tab-0"> 
	<?php
$student_id = $this->uri->rsegments[3];
$arrAllLinks=array();


/*if(check_module_action_access($actionLists, 'student/edit')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'student/edit/'.$student_id,'label'=>'Edit','class'=>'editIcon'); 
}*/ 
$clsBtn = '';
if(check_module_action_access($actionLists, 'student/view')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/view/'.$student_id,'label'=>'View Student','class'=>'viewIcon'); 
}
if(check_module_action_access($actionLists, 'student/edit')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/edit/'.$student_id,'label'=>'Edit Student','class'=>'editIcon'); 
}
if(check_module_action_access($actionLists, 'student/view')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/student_details/'.$student_id,'label'=>'Student Details','class'=>'studentIcon'); 
}

if(check_module_action_access($actionLists, 'student/view')){
	//$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'student/student_parent/'.$student_id,'label'=>'Parent Details','class'=>'viewIcon'); 
}

if(check_module_action_access($actionLists, 'student/listing_fee')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/listing_fee/'.$student_id,'label'=>'Fee','class'=>'feesIcon'); 
} 

if(check_module_action_access($actionLists, 'transport/edit_passanger')){

	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/transport/edit_passanger/'.$student_id,'label'=>'Transport','class'=>'busIcon'); 
} 

if(check_module_action_access($actionLists, 'attendance/student_attendance')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/attendance/student_attendance/'.$student_id,'label'=>'Attendance','class'=>'attendanceIcon'); 
} 
if(check_module_action_access($actionLists, 'student/exam_class_listing')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/exam_class_listing/'.$student_id,'label'=>'Exam','class'=>'examIcon'); 
} 
if(check_module_action_access($actionLists, 'timetable/student')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/timetable/student/'.$student_id,'label'=>'Time Table','class'=>'timeTableIcon'); 
} 

if(check_module_action_access($actionLists, 'student/gate_pass')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/gate_pass/'.$student_id,'label'=>'Gate Pass','class'=>'timeTableIcon'); 
} 

if(check_module_action_access($actionLists, 'student/logactions')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/student/logactions/'.$student_id,'label'=>'Logs','class'=>'timeTableIcon'); 
}

if(count($arrAllLinks)){
    $this->load->view('common/sub_menu_listing',array('arrAllLinks'=>$arrAllLinks));
}
?>
</ul>