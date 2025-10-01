<?php if($this->session->userdata['User']['userType']==1 && $this->uri->rsegments[2] != 'receive_transport_fees_listing'){



	?><ul class="nav nav-tabs custom-nav-0"> 
	<li class="<?php echo ($this->uri->segment('2')=='listing')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/listing"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Manage Students</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='add')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/add"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">New Registration</span> 
	</a> 
	</li> 
	<!--<li class="<?php echo ($this->uri->segment('2')=='upload')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/upload"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Bulk Registration</span> 
	</a> 
	</li> -->
	<li class="<?php echo ($this->uri->segment('2')=='promote_class_student')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/promote_class_student"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Promote Student</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='generate_tc')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/generate_tc"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Generate T. C.</span> 
	</a> 
	</li>
	<li class="<?php echo ($this->uri->segment('2')=='cancel_tc')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/student/cancel_tc"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Cancel Student</span> 
	</a> 
	</li>
</ul>
<?php } ?>
<!--<style type="text/css">
.form-control{ width: auto!important;}
</style>
-->