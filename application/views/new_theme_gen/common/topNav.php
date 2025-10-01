<style type="text/css">
.alert-error{color: red;}
</style>
<!-- Top Bar Start -->
<div class="topbar">

	<!-- LOGO -->
	<div class="topbar-left">
		<div class="text-center">
			<!--<a href="index.html" class="logo"><i class="icon-magnet icon-c-logo"></i><span>Ub<i class="md md-album"></i>ld</span></a>-->
			<!-- Image Logo here -->
			<a href="" class="logo">
				<i class="icon-c-logo"> <img src="<?php echo SITE_ROOT_URL; ?>/public/images/logo_d.png" width="50%" height="50%"/> </i>
				<!--<span><img src="<?php //echo SITE_IMAGE.ADMIN_LOGO_IMAGE; ?>" height="20"/></span>-->
				<span><img src="<?php echo SITE_ROOT_URL; ?>/public/images/logo_d.png" style="margin-top:-4px;" width="50%" height="50%"/></span>
			</a>
		</div>
	</div>

	<!-- Button mobile view to collapse sidebar menu -->
	<div class="navbar navbar-default" role="navigation">
		<div class="container">
			<div class="">
				<div class="pull-left">
					<button class="button-menu-mobile open-left waves-effect waves-light">
						<i class="md md-menu"></i>
					</button>
					<span class="clearfix"></span>
				</div>

        <form role="search" id="gsearch" method="get" action="<?php echo SITE_ROOT_URL.'/site/search'?>" class="navbar-left app-search pull-left hidden-xs">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

          <input type="text" name="q" value='' placeholder="Search..." class="form-control">
          <a href="javascript:void(0)" onclick="document.getElementById('gsearch').submit(); return false;"><i class="fa fa-search"></i></a>
          </form>

				<ul class="nav navbar-nav navbar-right pull-right">
					  <li class="dropdown top-menu-item-xs">
                                    <a href="#" data-target="#" class="dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="true">
                                        <i class="icon-bell"></i> <span class="badge badge-xs badge-danger"><?php echo count($notify)?></span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-lg">
                                        <li class="notifi-title"><span class="label label-default pull-right">New <?php echo count($notify)?></span>Notification</li>
                                        <li class="list-group slimscroll-noti notification-list">
                                           
                                        <?php if(count($notify)>0){
                                          foreach ($notify as $notifyVal) {
                                          
                                          ?>
                                           <a href="<?php echo SITE_ROOT_URL?>/notification/view/<?php echo $notifyVal['id']?>" class="list-group-item">
                                              <div class="media">
                                                 <div class="pull-left p-r-10">
                                                    <em class="fa fa-cog noti-warning"></em>
                                                 </div>
                                                 <div class="media-body">
                                                    <h5 class="media-heading"><?php echo $notifyVal['name']?></h5>
                                                    <p class="m-0">
                                                        <small><?php echo $notifyVal['template_name']?></small>
                                                    </p>
                                                 </div>
                                              </div>
                                           </a>
                                           <?php } 
                                         }?>
                                           
                                        </li>
                                        <li>
                                            <a href="<?php echo SITE_ROOT_URL?>/notification/all_notification" class="list-group-item text-right">
                                                <small class="font-600">See all notifications</small>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
						<li class="hidden-xs">
                                    <a href="#" id="btn-fullscreen" class="waves-effect waves-light"><i class="icon-size-fullscreen"></i></a>
                                </li>
                               
					<li class="dropdown top-menu-item-xs">
					
						<a href="" class="dropdown-toggle profile waves-effect waves-light" data-toggle="dropdown" aria-expanded="true"><img src="<?php echo SITE_ROOT_URL. $profilePicPath.$profilePic; ?>"  class="img-circle"> Welcome <span><strong><?php echo $userName; ?></strong></span>&nbsp;&nbsp;<span class="fa fa-angle-down"></span> </a>
						<ul class="dropdown-menu">
              <?php

           $loginData = $this->session->userdata('User');
           $utype = $loginData['userType'];

              ?>
              <?php if( $utype==1){?>
							<li><a href="<?php echo SITE_ROOT_URL?>/staff/update_profile"><i class="ti-user m-r-10 text-custom"></i>Profile</a></li>
							<li class="divider"></li>
                            <li><a href="<?php echo SITE_ROOT_URL?>/staff/change_password"><i class="ti-user m-r-10 text-custom"></i>Change Password</a></li>
                    <li class="divider"></li>            
              <?php } ?>
              <?php if( $utype==2){?>
              <li><a href="<?php echo SITE_ROOT_URL?>/student/update_profile"><i class="ti-user m-r-10 text-custom"></i>Profile</a></li>
              <li class="divider"></li>
                            <li><a href="<?php echo SITE_ROOT_URL?>/student/change_password"><i class="ti-user m-r-10 text-custom"></i>Change Password</a></li>
                    <li class="divider"></li>            
              <?php } ?>
              <?php if( $utype==3){?>
           
                            <li><a href="<?php echo SITE_ROOT_URL?>/parents/change_password"><i class="ti-user m-r-10 text-custom"></i>Change Password</a></li>
                           
              <?php } ?>
                  <li class="divider"></li> 
							<li><a href="<?php echo SITE_ROOT_URL?>/staff/logout"><i class="ti-power-off m-r-10 text-danger"></i> Logout</a></li>
						</ul>
					</li>
				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
	</div>
</div>
<!-- Top Bar End -->
