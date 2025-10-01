<ul class="nav nav-tabs"> 
	<li class="<?php echo ($this->uri->segment('1')=='hostel')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/hostel/listing"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Manage Hostel</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('1')=='hostel_rooms')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/hostel_rooms/listing"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Manage Hostel Rooms</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('1')=='hostel_room_allotment')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/hostel_room_allotment/listing"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Manage Hostel Room Allotments</span> 
	</a> 
	</li> 
</ul>
<style type="text/css">
.form-control{ width: auto!important;}
</style>
