<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<?php


foreach($arrCss as $v)
    echo '<link href="'.SITE_PUBLIC_PATH.$v.'.css?v='.CSS_VERSION.'" rel="stylesheet" type="text/css" />';
?>
<script type="text/javascript">
var apiDomain = '<?php echo $apiDomain; ?>';

</script>
</head>
<body class="nav-md footer_fixed printBody" ng-app="schoolApp">


<div class="container body">
      <div class="main_container">

       
       
         <!-- page content -->
        <div role="main">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel" style="padding:0px!important">
                    <div id="searchDiv" class="x_content" style="padding:0px!important;margin:0px!important">




