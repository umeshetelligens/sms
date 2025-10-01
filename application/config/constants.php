<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
define('FILE_READ_MODE', 0644);
define('FILE_WRITE_MODE', 0666);
define('DIR_READ_MODE', 0755);
define('DIR_WRITE_MODE', 0777);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/

define('FOPEN_READ',							'rb');
define('FOPEN_READ_WRITE',						'r+b');
define('FOPEN_WRITE_CREATE_DESTRUCTIVE',		'wb'); // truncates existing file data, use with care
define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE',	'w+b'); // truncates existing file data, use with care
define('FOPEN_WRITE_CREATE',					'ab');
define('FOPEN_READ_WRITE_CREATE',				'a+b');
define('FOPEN_WRITE_CREATE_STRICT',				'xb');
define('FOPEN_READ_WRITE_CREATE_STRICT',		'x+b');

#####End CI Constant################

######Start School Constant###########


// Web server IP
$ip=$_SERVER['SERVER_NAME'] .':' . $_SERVER['SERVER_PORT'];
    //$ip=$_SERVER['SERVER_NAME'];
// Media server IP
$serverMDPIP=$ip;
// Front-end server IP	
$clientIP=$ip;
// Search server IP
$searchIP=$ip;
// CSS URL
define("CSSURL",$clientIP);
// JS URL
define("JSURL",$clientIP);
//Cookie domain
$COOKIEDOMAIN = '';
//Ports
$serverPort=80;
$searchPort=80;
//HTTPS URL
$httpsurl = "/index.php/";
/*
* Version of JS and css
*/    
define("JSVERSION","");
define("CSSVERSION","");
/*
* Product Based constants
*/	
//url siteroot path
$port = ($_SERVER['SERVER_PORT'] =='') ? '' : ':' . $_SERVER['SERVER_PORT'] ;
$admin_siteurl    = "http://". $_SERVER['SERVER_NAME'] . $port .'/';

$admin_siteurl    = "http://". $_SERVER['SERVER_NAME'].str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);
$siteurl    = "http://". $_SERVER['SERVER_NAME'].'/school';


$arrSchoolConfig=array();
$arrSchoolConfig['default']='localhost';
$arrSchoolConfig['demo.sdpsic.com']='demo_sdpsic';
$arrSchoolConfig['admin.sdpsic.com']='sdpsic';
$arrSchoolConfig['admin.btciglas.com']='btciglas';
$arrSchoolConfig['rhps.sdpsic.com']='rangehills';
$arrSchoolConfig['admin.rangehillspublicschool.com']='rangehills';
$arrSchoolConfig['admin.mahavidyalayaganiyawali.com']='maha_vidya_gania';

define('DB_DOMAIN_CONFIG', serialize($arrSchoolConfig));


//SITE: FRONT END CONSTANT
define('SITE_HOME',$admin_siteurl);
define('SITE_ROOT_URL',$siteurl);

//site image url root path
define('SITE_IMAGE',SITE_HOME.'public/images/');
//site css url root path
define('SITE_CSS',SITE_HOME.'public/css/');
//site js url root path
define('SITE_JS',SITE_HOME.'public/js/');
define('SITE_PUBLIC_PATH',SITE_HOME.'public/');

//SITE: BACK END CONSTANT
define('SITE_COOKIE_DOMAIN','');


//admin redirect not when logged
define('SITE_REDIRECT_LOGIN',SITE_HOME.'staff/login/');
define('SITE_REDIRECT_LOGIN_FORGET_PASSWORD',SITE_HOME.'staff/forgot_password/');
//admin redirect when logged
define('SITE_REDIRECT_LOGGED',SITE_HOME.'staff/home/');
define('SITE_STUDENT_REDIRECT_LOGGED',SITE_HOME.'student/home/');
define('SITE_PARENT_REDIRECT_LOGGED',SITE_HOME.'parents/home/');
define('STUDENT_ROLE_ID',2);
define('PARENT_ROLE_ID',3);
define('CSS_VERSION','20170329');
define('JS_VERSION','20171122');

define('WEEK_DAYS',serialize(array('1'=>'Mon','2'=>'Tue','3'=>'Wed','4'=>'Thu','5'=>'Fri','6'=>'Sat','7'=>'Sun')));
/* End of file constants.php */
/* Location: ./application/config/constants.php */