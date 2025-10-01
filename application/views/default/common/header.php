<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
foreach($arrJs as $v)
    echo '<script type="text/javascript" src="'.SITE_PUBLIC_PATH.$v.'.js?v='.JS_VERSION.'"></script>';

foreach($arrCss as $v)
    echo '<link href="'.SITE_PUBLIC_PATH.$v.'.css?v='.CSS_VERSION.'" rel="stylesheet" type="text/css" />';
?>
<script type="text/javascript">
var apiDomain = '<?php echo $apiDomain; ?>';

</script>
</head>
<body ng-app="schoolApp">

	<div align="center">
	Welcome <strong><?php echo $userName; ?></strong>
	</div>
	<div align="left">
	<img width="50px" src="<?php echo SITE_IMAGE.ADMIN_LOGO_IMAGE; ?>" alt="Schools Admin Panel" />
	
	</div>
<br/>
<div id="Menu">
    <ul>
        <?php
        for($i=0; $i<count($headerMenuOptions); $i++){
          
            if(count($headerMenuOptions[$i]['actions'])>1){
                $liClass=' HasSubMenu';
                echo '<li class="'.$liClass.'"><a href="#" onclick="return false;">'.$headerMenuOptions[$i]['moduleName'].'</a>';
                echo '<ul>';
                for($j=0; $j<count($headerMenuOptions[$i]['actions']); $j++){
                    if($headerMenuOptions[$i]['actions'][$j]['showInHeaderMenu']==1)
                        echo '<li><a href="'.SITE_HOME.$headerMenuOptions[$i]['actions'][$j]['actionUrl'].'">'.$headerMenuOptions[$i]['actions'][$j]['actionName'].'</a></li>';
                }
                echo '</ul>';
                
                echo '</li>';
            }else{
                $liClass='First';
                echo '<li class="'.$liClass.'"><a href="'.SITE_HOME.$headerMenuOptions[$i]['actions'][0]['actionUrl'].'">'.$headerMenuOptions[$i]['moduleName'].'</a></li>';
            }
                
            
            
        }
        ?>
    </ul>
</div>
<div class="headDiv">&nbsp;</div>
