<ul class="nav nav-tabs"> 
	<li class="<?php echo ($this->uri->segment('2')=='listing')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/staff/listing"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">View Staff</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='add')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/staff/add"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Add New Staff</span> 
	</a> 
	</li> 
</ul>
