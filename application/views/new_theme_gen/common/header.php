<!DOCTYPE html>

<?php 
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
 ?>
<html>
    <head>
        <meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="Content-Security-Policy" content="default-src *;
   img-src * 'self' data: https:; script-src 'self' 'unsafe-inline' 'unsafe-eval' *;
   style-src  'self' 'unsafe-inline' *">
		<?php
		foreach($arrCss as $v)
			echo '<link href="'.SITE_PUBLIC_PATH.$v.'.css?v='.CSS_VERSION.'" rel="stylesheet" type="text/css" />';
		?>
		<script type="text/javascript">
		var apiDomain = '<?php echo $apiDomain; ?>';

		</script>

	</head>
	<body class="nav-md footer_fixed<?php echo !empty($moduleName)?' '.str_replace(' ','-',strtolower($moduleName)):''; ?>" ng-app="schoolApp">
		<!-- Begin page -->
        <div id="wrapper">
		<?php
        $this->load->view($schoolTheme.'/common/leftMenu');
        $this->load->view($schoolTheme.'/common/topNav');
		?>
	
		<!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">
                        
                    

		
	


