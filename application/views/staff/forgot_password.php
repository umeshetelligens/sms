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
    </head>
    <body>

        <div class="account-pages"></div>
        <div class="clearfix"></div>
        <div class="container">
                <div class="col-md-12 text-center" style="background:rgba(255,255,255,0.1)">
                    <img src="<?php echo SITE_ROOT_URL; ?>/public/images/logo_d.png " height="145px">
                </div>

            </div>
        <div class="wrapper-page">

            <div class=" card-box transparent-back text-white">
                        
                        <div class="panel-body text-white">
                            <div class="col-md-8">
                                <h1 class="text-white">Welcome!</h1>
                                <p class="m-t-10"><strong>EzeeEdu Enterprise workFlow &amp;   Document Management System.</strong><br>
                                    Track, manage and store your documents and reduce paper.</p>
                                  <!-- <p class="bold m-t-40">Help Desk - Tel no. : 011-47547700 <br> Email Id : ezeefileadmin@cbsl-india.com</p>-->
                                <p class="bold m-t-40"><i class="fa fa-phone"></i> Help Desk - Toll Free no. : 18002121526 <br> <i class="fa fa-envelope"></i> Email Us : ezee.support[at]cbsl-india[dot]com</p>
                            </div>
                            <div class="col-md-4" id="login-form">
                                <h3 class="text-left text-white"> Forgot Passoword <strong class="text-custom">EzeeEdu </strong> </h3>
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
                                <form class="form-horizontal m-t-20" id="frmLogin" action="" method="post" name="frmLogin" autocomplete="off">
								<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                                    <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <div class="radio">
                                            <input type="radio"<?php if(!empty($userType) && $userType==1){echo ' checked="checked"';} ?> name="userType" id="staffUserType" value="1" /><label for="staffUserType" style="width:80px;"> Staff</label>
                                            &nbsp;&nbsp;
                                         <!--   <input type="radio"<?php if(!empty($userType) && $userType==3){echo ' checked="checked"';} ?> name="userType" id="parentUserType" value="3" /> <label for="parentUserType" style="width:80px;"> Parent</label>
                                            &nbsp;&nbsp;-->
                                            <input type="radio"<?php if(!empty($userType) && $userType==2){echo ' checked="checked"';} ?> name="userType" id="studentUserType" value="2" /> <label for="studentUserType" style="width:80px;"> Student</label>


                                            </div>
                                            </div>
                                    </div>
                                    <div class="form-group has-feedback">
                                        <div class="col-xs-12">
                                            <input class="form-control" type="email" required="" name="email" id="email"  placeholder="Enter your email-id" value="">
                                            <i class="fa fa-envelope form-control-feedback l-h-34"></i>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <div class="col-xs-4">
                                            <button class="btn btn-primary text-uppercase waves-effect waves-light" type="submit" name="loginbutton" value="Log In">Reset Password</button>
                                        </div>
                                       
                                    </div>
                                    <div class="form-group m-t-30 m-b-0">
                                        <div class="col-sm-12">
                                            <a href="<?php echo SITE_ROOT_URL?>/staff/login" class="text-white" ><i class="fa fa-lock m-r-5"></i>Login</a>
                                        </div>
                                    </div>
                                </form> 
                            </div>
            
                            <div class="col-md-12 ">
                                Copyright © 2018 <a href="http://cbslgroup.in" target="_blank" class="text-white">CBSL Group</a>. All rights reserved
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