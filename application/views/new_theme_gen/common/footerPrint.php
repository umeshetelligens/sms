
</div></div></div>
</div>


<!-- close main container -->
</div>
<!-- close div body container -->
</div>

</body>
<?php
foreach($arrJs as $v)
    echo '<script type="text/javascript" src="'.SITE_PUBLIC_PATH.$v.'.js?v='.JS_VERSION.'"></script>';
?>
<?php
if(empty($doNotPrintOnLoad)){

	?>
	<script type="text/javascript">
	/*$( document ).ready(function() {
	    //window.print();
	});*/
	
	</script>
	<?php
}
?>
</html>