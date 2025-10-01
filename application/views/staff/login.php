<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $title; ?></title>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/plugins/morris/morris.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/plugins/bootstrap-table/css/bootstrap-table.min.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/bootstrap.min.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/theme_gen/vendors/font-awesome/css/font-awesome.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/core.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/components.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/icons.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/pages.css?v=20170329" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url()?>public/new_theme_gen/assets/css/responsive.css?v=20170329" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php echo base_url()?>public/new_theme_gen/assets/js/jquery.min.js"></script>
<script type="text/javascript">

function client_data(info)
{
    if (info == 'width')
    {
        width_height_html = '';
        width = (screen.width) ? screen.width:'';
        height = (screen.height) ? screen.height:'';
        width_height_html += '' + width + " x " +
            height + " pixels";
        (width && height) ? document.write(width_height_html):'';
    }
    else if (info == 'js' )
    {
        document.write('Yes');
    }

}



function changeCase()
{
var f = document.frmLogin;
f.user_name.value = f.user_name.value.toUpperCase();
}
</script>

        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->

        <script src="assets/js/modernizr.min.js"></script>
        <style type="text/css">
        .wrapper-page{ width: 80%;3% auto !important;}
        .transparent-back{
        background: #f5d254;
        }
        .text-custom {
        color: #707169;
        }
        .text-white,label {
        color: #707169 !important;
        }
        </style>
        <script type='text/javascript'>
function refreshCaptcha(){
  //  window.location.href=window.location.href;

    
    jQuery.get('<?php echo base_url().'sms_ajax/get_captcha'; ?>', function(data){
            var jsonData = jQuery.parseJSON(data);
            // jQuery('#captImg').html(jsonData.captch_image);
            // jQuery('#security_token').html(jsonData.security_token);
            jQuery('#cap_img').html(jsonData.security_token);

            
        });
}


</script>
  <?php
		// echo '<pre>';
		// print_r($this->data);
		// echo '</pre>';
		
		?>
    </head>
    <body>

        <div class="account-pages" style="background:url(<?php echo SITE_ROOT_URL; ?>/public/images/login.jpg) !important;"></div>
        <div class="clearfix"></div>
        <div class="container">
                <div class="col-md-12 text-center" style="background:rgba(255,255,255,0.1)">
                    <img src="<?php echo SITE_ROOT_URL; ?>/public/images/logo_d.png" height="145px">
                </div>

            </div>
        <div class="wrapper-page">

            <div class=" card-box transparent-back text-white">
                        
                        <div class="panel-body text-white">
                            <div class="col-md-8">
                                <h1 class="text-white">Welcome!</h1>
                                <p class="m-t-10"><strong>EzeeEdu Enterprise workFlow &amp;   Document Management System.</strong><br>
                                    CBSPL EzeeEdu provides flexibility to initiate and manage daily activities of school, colleges or private educational institutes.</p>
                                  <!-- <p class="bold m-t-40">Help Desk - Tel no. : 011-47547700 <br> Email Id : ezeefileadmin@cbsl-india.com</p>-->
                                <p class="bold m-t-40"><i class="fa fa-phone"></i> Help Desk - Toll Free no. : 1800-212-1526 <br> <i class="fa fa-envelope"></i> Email Us : ezee.support[at]cbsl-india[dot]com</p>
                            </div>
                            <div class="col-md-4" id="login-form">
                                <h3 class="text-left text-white"> Sign In to <strong class="text-custom">EzeeEdu </strong> </h3>
                                <?php
                                    
                    if($this->input->post('loginbutton',TRUE) && $this->input->post('loginbutton',TRUE)!='' && validation_errors())
                    {
                        
                    ?>
                   <div class="form-group" style="color:red">
                               
                                 <?php echo validation_errors(); ?>
                                
                    </div>
                    <?php
                    }
                    ?>
                  <?php
                  if (isset($message) && $message!="")
                  {
                  
                  ?>
                  <div class="form-group " style="color:red">
                    <b>
                    <?php 
                    echo $message;
                     ?>
                    </b>

                  </div>
                <?php
                }
                ?>
                                <form class="form-horizontal m-t-20" id="frmLogin" action="" method="post" name="frmLogin" >
								<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                                    <input style="display:none;" type="password" name="security_token" value="<?php echo $security_token?>" id="security_token">

                                    <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <div class="radio">
                                            <input type="radio"<?php if(!empty($userType) && $userType==1){echo ' checked="checked"';} ?> name="userType" id="staffUserType" value="1" /><label for="staffUserType" style="width:80px;"> Staff</label>
                                            &nbsp;&nbsp;
											<!--
                                           <input type="radio"<?php if(!empty($userType) && $userType==3){echo ' checked="checked"';} ?> name="userType" id="parentUserType" value="3" /> <label for="parentUserType" style="width:80px;"> Parent</label>
                                            &nbsp;&nbsp;-->
                                            <input type="radio"<?php if(!empty($userType) && $userType==2){echo ' checked="checked"';} ?> name="userType" id="studentUserType" value="2" /> <label for="studentUserType" style="width:80px;"> Student</label>


                                            </div>
                                            </div>
                                    </div>
                                    <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <input class="form-control" type="text" required="" name="user_name" id="user_name"  placeholder="Username" value="">
                                            <i class="fa fa-envelope form-control-feedback l-h-34"></i>
                                        </div>
                                    </div>

                                    <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <input class="form-control" type="password" required="" name="password" id="password" placeholder="Password" autocomplete="off">
                                            <i class="fa fa-lock form-control-feedback l-h-34"></i>
                                        </div>
                                    </div>
                                    <div class="form-group has-feedback">
                                        <div class="col-xs-9" id="captImg" style="padding:0 10px">
                                            <!--                                            <h3 id="captcha" unselectable="on"></h3>-->
                                            <!--<?php echo $captch_image;?>-->
											
											 <div style="background-image: url(<?php echo base_url()?>captcha_images/cap_image.jpg); height: 50px; width: 200px; ">
												<p style="font-size: 34px;padding-left: 43px;" name ="cap_img" id="cap_img"><?php echo $security_token;?></p>
											 </div>
											
                                        </div>
                                        <div class="col-xs-3">
                                            <!--                                                Can't read the image? click <a href='javascript: refreshCaptcha();'>here</a> to refresh.-->
                                            <a class="btn btn-default btn-lg" onclick="javascript: refreshCaptcha();" style="margin-top:11px;"><i class="glyphicon glyphicon-repeat"></i></a>
                                        </div>
                                    </div>
                                     <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <input class="form-control" style="background-color:white!important;" type="text" required="" id="capt" name="CAPTCH" placeholder="CAPTCHA" autocomplete="off" required-message="Please enter your captcha.">
                                        </div>

                                    </div>                                    
                                <div class="form-group ">
                                        <div class="col-xs-4">
                                            <button class="btn btn-primary text-uppercase waves-effect waves-light" type="submit" name="loginbutton" value="Log In">Log In</button>
                                        </div>
                                       
                                    </div>
                                    <div class="form-group m-t-30 m-b-0">
                                        <div class="col-sm-12">
                                            <a href="<?php echo SITE_ROOT_URL?>/staff/forgot_password" class="text-white" ><i class="fa fa-lock m-r-5"></i> Forgot your password?</a>
                                        </div>
                                    </div>
                                </form> 
                            </div>
            
                            <div class="col-md-12 ">
                                Copyright © 2018 <a href="http://cbslgroup.in" class="text-white">CBSL Group</a>. All rights reserved
                                <img src="<?php echo SITE_ROOT_URL?>/public/images/logo_cbsl.png" class="pull-right">

                            </div>
                            <div class="form-group">
                            </div>
                        </div>   
                    </div>
                                      
                
            
        </div>
      
        

        
        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/wow.min.js"></script>
        <script src="assets/js/jquery.nicescroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>


        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>
    
    </body>
</html>