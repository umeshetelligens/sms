<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<?php
foreach($arrJs as $v)
    echo '<script type="text/javascript" src="'.SITE_PUBLIC_PATH.$v.'.js?v='.JS_VERSION.'"></script>';

foreach($arrCss as $v)
    echo '<link href="'.SITE_PUBLIC_PATH.$v.'.css?v='.CSS_VERSION.'" rel="stylesheet" type="text/css">';
?>
<script type="text/javascript">
var apiDomain = '<?php echo $apiDomain; ?>';

</script>
</head><body class="printBody" ng-app="schoolApp">

