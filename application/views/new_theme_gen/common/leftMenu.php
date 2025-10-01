<!-- ========== Left Sidebar Start ========== -->

<div class="left side-menu">
	<div class="sidebar-inner slimscrollleft">
		<!--- Divider -->
		<div id="sidebar-menu">
				
			<?php
			
			// echo '<pre>';
			// print_r($headerMenuOptions);
			// echo '</pre>';
			// die;
			 $loginData1 = $this->session->userdata('User');
           $utype1 = $loginData1['userType'];
            echo '<ul>';
           // echo '<li class="text-muted menu-title">Navigation</li>';               
            for($i=0; $i<count($headerMenuOptions); $i++){
                $classActive='';
				$childUiStyle='';
                if($currentModuleId==$headerMenuOptions[$i]['moduleId']){				
                  $classActive='active subdrop';
				  $childUiStyle=' style="display:block !important"';
                }
                if(empty($headerMenuOptions[$i]['configName'])){
                	$headerMenuOptions[$i]['configName'] = 'bank';
                }
                $likUR = "javascript:void(0);";
                if($headerMenuOptions[$i]['moduleId']=='5'){
                	$likUR = SITE_ROOT_URL.'/staff/home';
                }
				echo'<li class="has_sub" data-curr="'.$currentModuleId.'"   data-mid="'.$headerMenuOptions[$i]['moduleId'].'">
					<a href="'.$likUR.'" class="waves-effect '.$classActive.'"><i class="fa fa-'.$headerMenuOptions[$i]['configName'].'"></i> <span> '.$headerMenuOptions[$i]['moduleName'].' </span>'; 
					
					if($i!=0 && $userType == 1)
					{
						echo '<span class="menu-arrow"></span>';
					}
					else if ($userType == 2)
					{
						echo '<span class="menu-arrow"></span>';
					}
					
					
					echo '</a>';
					
					echo '<ul class="list-unstyled"'.$childUiStyle.'>';
					for($j=0; $j<count($headerMenuOptions[$i]['actions']); $j++){
					if($headerMenuOptions[$i]['actions'][$j]['showInHeaderMenu']==1){
						if($headerMenuOptions[$i]['moduleId']!='5'){
							if( $utype1==1 && $headerMenuOptions[$i]['actions'][$j]['actionUrl']=='timetable/staff_time_table'){
								
							}
							else{
						echo '<li><a href="'.SITE_HOME.$headerMenuOptions[$i]['actions'][$j]['actionUrl'].'">'.$headerMenuOptions[$i]['actions'][$j]['actionName'].'</a></li>';
						}
					}
					}
					}
					echo'</ul>
				</li>';			
            }
            echo '</ul>';      
         
            ?>
         
			<div class="clearfix"></div>
		</div>
		<div class="clearfix"></div>
	</div>
</div>
<!-- Left Sidebar End -->




















