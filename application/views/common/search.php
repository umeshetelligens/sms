
		
<?php


if(!empty($arrFilters)){
?>
 		
<div id="searchDiv">
<div class="well border-top-radius-0">
        <form method="get" accept-charset="utf-8" action="<?php echo SITE_ROOT_URL.$module_action; ?>"  class="search ums form-horizontal"  id="searchForm">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		<div class="form-group">
<div class="alert alert-error padding-0">
			<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
		<div class="row">
		<div class="alert alert-error padding-0">
			<ul class="margin-bottom-none padding-left-lg jquery_validator_errors"></ul>
		</div>
			<?php for($i=0;$i<count($arrFilters); $i=$i+2){
				$inputType='form_'.$arrFilters[$i]['type'];
			echo '<div class="col-md-6"><div class="row">';
			echo '<div class="col-md-3"><label for="email"  class="mt-9 mb15">'.$arrFilters[$i]['title'].': </label></div><div class="col-md-9">';
				if($arrFilters[$i]['type']=='dropdown' || $arrFilters[$i]['type']=='multiselect')
                    echo $inputType($arrFilters[$i]['options']['name'],$arrFilters[$i]['options']['options'],$arrFilters[$i]['options']['value'],'class="form-control form-control-autos mb15"');
                else if($arrFilters[$i]['type']=='input'){
					 $arrFilters[$i]['options']['class']="form-control  mb15";
                    echo $inputType($arrFilters[$i]['options']);
				}
                else if($arrFilters[$i]['type']=='checkbox'){
                    $arrFilters[$i]['options']['class']="flat  mb15 mt-9";
                    echo $inputType($arrFilters[$i]['options']);
                }else if($arrFilters[$i]['type']=='date'){
                    $arrFilters[$i]['type']='input';
					$arrFilters[$i]['options']['class']="form-control  mb15";
                    $inputType='form_'.$arrFilters[$i]['type'];
                    echo '<div class="input-group mb15">'.$inputType($arrFilters[$i]['options']);
                    echo '<span classs="input-group-addons" style="padding: 6px 12px;font-size: 14px;font-weight: 400;line-height: 1;color: #555;text-align: center;background-color: #eee;border: 1px solid #ccc;border-bottom-right-radius: 4px;border-top-right-radius: 4px;width: 1%;white-space: nowrap;vertical-align: middle;display:table-cell;"><img src="'.SITE_ROOT_URL.'/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars(\''.$arrFilters[$i]['options']['id'].'\', \''.$arrFilters[$i]['options']['id'].'Img\')" id="'.$arrFilters[$i]['options']['id'].'Img" title="click to change date" /></span></div>';
                }
				echo '</div></div></div>';
				if(isset($arrFilters[$i+1])){
                    $inputType='form_'.$arrFilters[$i+1]['type'];
				echo '<div class="col-md-6"><div class="row">';
			echo '<div class="col-md-3"><label for="email" class="mt-9 mb15">'.$arrFilters[$i+1]['title'].':</label></div><div class="col-md-9">';
				if($arrFilters[$i+1]['type']=='dropdown' || $arrFilters[$i+1]['type']=='multiselect')
                        echo $inputType($arrFilters[$i+1]['options']['name'],$arrFilters[$i+1]['options']['options'],$arrFilters[$i+1]['options']['value'],'class="form-control form-control-autos mb15"');
                    else if($arrFilters[$i+1]['type']=='input'){
						$arrFilters[$i+1]['options']['class']="form-control  mb15";
                        echo $inputType($arrFilters[$i+1]['options']);
					}
                    else if($arrFilters[$i+1]['type']=='checkbox'){
                        $arrFilters[$i+1]['options']['class']="flat  mb15 mt-9";
                        echo $inputType($arrFilters[$i+1]['options']);
                    }else if($arrFilters[$i+1]['type']=='date'){
                        $arrFilters[$i+1]['type']='input';
                        $inputType='form_'.$arrFilters[$i+1]['type'];
						 $arrFilters[$i+1]['options']['class']="form-control  mb15";
                        echo '<div class="input-group mb15">'.$inputType($arrFilters[$i+1]['options']);
                        echo '<span classs="input-group-addons" style="padding: 6px 12px;font-size: 14px;font-weight: 400;line-height: 1;color: #555;text-align: center;background-color: #eee;border: 1px solid #ccc;border-bottom-right-radius: 4px;border-top-right-radius: 4px;width: 1%;white-space: nowrap;vertical-align: middle;display:table-cell;"><img src="'.SITE_ROOT_URL.'/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars(\''.$arrFilters[$i+1]['options']['id'].'\', \''.$arrFilters[$i+1]['options']['id'].'Img\')" id="'.$arrFilters[$i+1]['options']['id'].'Img" title="click to change date" /></span></div>';
                    }
					
				echo '</div></div></div>';
				}
				else if(count($arrFilters)>1){
                    echo '<div></div>';
                }
			}
			
			echo '<div class="col-md-12"><input type="hidden" id="printInput" name="filters[printInput]" value="0" /><input type="hidden" id="downloadData" name="filters[downloadData]" value="0" />'.form_submit(array('name'=>'search','class'=>'btn btn-success','onclick'=>'return resetPrintStateFromSearchForm();'), 'Search').'&nbsp;<a href="'.SITE_ROOT_URL.$module_action.'" class="btn btn-grey">Reset</a> </div>	';
			?>
			</div>

			</div>
		</form>
		
       </div>
	
</div>

<?php
}
?>