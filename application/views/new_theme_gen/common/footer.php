
				</div> <!-- container -->
			</div> <!-- content -->
<style>			
.footer {
	position: fixed;
	left: 20;
	bottom: 0;
	width: 80%;
	text-align: center;
}
</style>
		<footer class="footer text-right ">
			<div class="pull-left">
			
			
			 
				<?php 
				 $school_data = ($this->session->all_userdata());
				
				echo $school_data['school_data']['school_name']; ?> 
			</div>
			<div class="pull-right">
				@Copyright <?php echo date('Y'); ?> Education ERP Solution
			</div>
			
			<div  style="text-align: center;"> 
				Academic Year
				<?php
				 $sessData = ($this->session->all_userdata());

			?>
			
			<select name="acedemic_years_ajax" id="acedemic_years_ajax"  >
				<?php
				foreach($sessData['acedemic_years'] as $row){ 
					if($sessData['academic_year']==$row['id'])
						echo '<option selected="selected" value="'.$row['id'].'">'.$row['name'].'</option>';
                    else
						echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
				}?>
			</select>
			</div>
			
			<div class="clearfix"></div>
		</footer>
	</div>
	<!-- ============================================================== -->
	<!-- End Right content here -->
	<!-- ============================================================== -->
</div>
<!-- END wrapper -->

<?php
foreach($arrJs as $v)
    echo '<script type="text/javascript" src="'.SITE_PUBLIC_PATH.$v.'.js?v='.JS_VERSION.'"></script>';
?>
	<script>
		var resizefunc = [];
	</script>
	
	
<script>
	$('#acedemic_years_ajax').change (function () {
		var acedemic_years_ajax =  $('#acedemic_years_ajax :selected').val();
		  $.ajax({
			  type: "GET",
			  data: {'acedemic_years_ajax':acedemic_years_ajax},
			  url: "<?php echo SITE_ROOT_URL ?>/sms_ajax/set_academic_year", 
			  success: function(result){
					//console.log(result);
					location.reload();
					
				}
			});
	});
</script>
	  

</body>
</html>




