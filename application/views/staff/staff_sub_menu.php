<style>
.amenu{background-color: #34d3eb !important}
</style>
<ul class="nav nav-tabs sub-tab-0"> 
	<?php
$staff_id = $this->uri->segment('3');
$arrAllLinks=array();
/*if(check_module_action_access($actionLists, 'staff/edit')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'staff/edit/'.$staff_id,'label'=>'Edit','class'=>'editIcon'); 
}*/ 
$clsBtn = '';
if(check_module_action_access($actionLists, 'staff/view')){
	if($this->uri->segment('2')=='view'){
		//$clsBtn = 'amenu';
	}
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/view/'.$staff_id,'label'=>'View','class'=>'viewIcon'); 
}
if(check_module_action_access($actionLists, 'staff/view')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/personal_details/'.$staff_id,'label'=>'Personal Details','class'=>'studentIcon'); 
}

if(check_module_action_access($actionLists, 'staff/view')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/education_details/'.$staff_id,'label'=>'Education Details','class'=>'examIcon'); 
}

if(check_module_action_access($actionLists, 'staff/view')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/staff/work_experiences/'.$staff_id,'label'=>'Work Experiences','class'=>'experienceIcon'); 
} 

if(check_module_action_access($actionLists, 'timetable/staff')){
	$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/timetable/staff/'.$staff_id,'label'=>'Time Table','class'=>'timeTableIcon');  
}

if($staffSalary){
	$arrAllLinks[]=array('link'=>''.$staffSalaryLink.$staff_id,'label'=>'Salary','class'=>'salaryIcon');  
}

if(count($arrAllLinks)){
    $this->load->view('common/sub_menu_listing',array('arrAllLinks'=>$arrAllLinks));
}
?>
</ul>