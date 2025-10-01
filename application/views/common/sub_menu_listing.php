<?php
$arrITagClassMap=array('timeTableIcon'=>'fa-time-table',
						'attendanceIcon'=>'fa-attendance',
						'examIcon'=>'fa-exam',
						'tpFeesIcon'=>'fa-transport',
						'feesIcon'=>'fa-fees',
						'busIcon'=>'fa-bus',
						'salaryIcon'=>'fa-fees',
						'viewIcon'=>'fa-eye',
						'editIcon'=>'fa-pencil',
						'default'=>'fa-folder',
						'addIcon'=>'fa-plus',
						'studentIcon'=>'fa-student',
						'assignIcon'=>'fa-exam',
						'childIcon'=>'fa-student',
						'galleryIcon'=>'fa-image',
						'manageRouteIcon'=>'fa-map-marker',
						'experienceIcon'=>'fa-briefcase'
						);
$arrATagClassMap=array('timeTableIcon'=>'btn-info',
						'attendanceIcon'=>'btn-primary',
						'examIcon'=>'btn-danger',
						'tpFeesIcon'=>'btn-warning',
						'feesIcon'=>'btn-warning',
						'busIcon'=>'fa-primary',
						'salaryIcon'=>'btn-warning',
						'viewIcon'=>'btn-grey border-0',
						'editIcon'=>'btn-info',
						'default'=>'btn-info',
						'addIcon'=>'btn-success btn-sm',
						'studentIcon'=>'btn-info',
						'assignIcon'=>'btn-danger',
						'childIcon'=>'btn-primary',
						'galleryIcon'=>'btn-primary',
						'manageRouteIcon'=>'btn-primary'
						);

if(!empty($arrAllLinks)){
	foreach($arrAllLinks as $arrLink){
		$arrATagClassMap[$arrLink['class']]=empty($arrATagClassMap[$arrLink['class']])?$arrATagClassMap['default']:$arrATagClassMap[$arrLink['class']];
		$arrITagClassMap[$arrLink['class']]=empty($arrITagClassMap[$arrLink['class']])?$arrITagClassMap['default']:$arrITagClassMap[$arrLink['class']];
		echo '<li><a href="'.$arrLink['link'].'" class="btn '.$arrATagClassMap[$arrLink['class']].' btn-xs"><i class="fa '.$arrITagClassMap[$arrLink['class']].'"></i> '.$arrLink['label'].' </a></li>';
	}
	
}
?>