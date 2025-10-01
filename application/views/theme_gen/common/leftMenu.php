<div class="col-md-3 left_col menu_fixed">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="<?php echo SITE_ROOT_URL;?>/" class="site_title">
                <img width="90px" src="<?php echo SITE_IMAGE.ADMIN_LOGO_IMAGE; ?>" />
              </a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile">
              <div class="profile_pic">
                <img src="<?php echo $profilePicPath.$profilePic; ?>" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Welcome,</span>
                <h2><?php echo $userName; ?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br>

            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <?php
                echo '<div class="menu_section active">';
                echo '<h3>Genral</h3>';
                echo '<ul class="nav side-menu" style="">';  
              for($i=0; $i<count($headerMenuOptions); $i++){
                $classActive='';$childUiStyle='';
                if($currentModuleId==$headerMenuOptions[$i]['moduleId']){
                  $classActive=' class="active"';$childUiStyle=' style="display:block"';
                }
                  echo '<li'.$classActive.'><a><i class="fa fa-'.$headerMenuOptions[$i]['configName'].'"></i>'.$headerMenuOptions[$i]['moduleName'].'<span class="fa fa-chevron-down"></span></a>';
                  echo '<ul class="nav child_menu"'.$childUiStyle.'>';
                  
                  for($j=0; $j<count($headerMenuOptions[$i]['actions']); $j++){
                      if($headerMenuOptions[$i]['actions'][$j]['showInHeaderMenu']==1)
                          echo '<li><a href="'.SITE_HOME.$headerMenuOptions[$i]['actions'][$j]['actionUrl'].'">'.$headerMenuOptions[$i]['actions'][$j]['actionName'].'</a></li>';
                  }
                  echo '</ul>';
                  echo '</li>';
                  
                  
              }
                echo '</ul>';      
                echo '</div>';
              ?>
         


            </div>
            <!-- /sidebar menu -->

            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">            
              <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="" href="<?php echo SITE_ROOT_URL;?>/staff/logout" data-original-title="Logout">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
            <!-- /menu footer buttons -->
          </div>
    </div>