</div></div></div>
</div>
 <!-- end page content -->
<footer>
	<div class="pull-right">
	@Copyright <?php echo date('Y'); ?> Education ERP Solution
	</div>
	<div class="clearfix"></div>
</footer>

<!-- close main container -->
</div>
<!-- close div body container -->
</div>

</body>
<?php
foreach($arrJs as $v)
    echo '<script type="text/javascript" src="'.SITE_PUBLIC_PATH.$v.'.js?v='.JS_VERSION.'"></script>';
?>
</html>