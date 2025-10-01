<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Schools
 *
 * An Schools ERP
 *
 * @package		Schools
 * @author		Deepesh Pathak
 * @copyright	Copyright (c) 2014
 * @since		Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * CodeIgniter Common Helpers
 *
 * @package		Schools
 * @subpackage	Helpers
 * @category	Helpers
 * @author		Deepesh
 */

// ------------------------------------------------------------------------

/**
 * pr
 *
 * print the obj in pre format
 *
 * @access	public
 * @param	obj
 * @return	void
 */

function get_theme_css($theme){
    $arrCss=array();
    if($theme=='default'){
        $arrCss=array('css/styles','css/ie','css/calendar/jquery.datetimepicker');
    }else if($theme=='theme_gen'){
        $arrCss[]='theme_gen/vendors/bootstrap/dist/css/bootstrap.min';
        $arrCss[]='theme_gen/vendors/font-awesome/css/font-awesome';
        $arrCss[]='theme_gen/vendors/nprogress/nprogress';
        $arrCss[]='theme_gen/vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min';
        $arrCss[]='theme_gen/build/css/custom.min';
        $arrCss[]='theme_gen/vendors/iCheck/skins/flat/green';
        $arrCss[]='theme_gen/vendors/switchery/dist/switchery';
        $arrCss[]='css/calendar/jquery.datetimepicker';
    }else if($theme=='new_theme_gen'){
		$arrCss[]='new_theme_gen/assets/plugins/morris/morris';
		$arrCss[]='new_theme_gen/assets/plugins/bootstrap-table/css/bootstrap-table.min';
		$arrCss[]='new_theme_gen/assets/css/bootstrap.min';
		$arrCss[]='theme_gen/vendors/font-awesome/css/font-awesome';
        $arrCss[]='new_theme_gen/assets/css/core';
        $arrCss[]='new_theme_gen/assets/css/components';
        $arrCss[]='new_theme_gen/assets/css/icons';
        $arrCss[]='new_theme_gen/assets/css/pages';
        $arrCss[]='new_theme_gen/assets/css/responsive';
        $arrCss[]='css/calendar/jquery.datetimepicker';
        $arrCss[]='css/jquery.dataTables';
        $arrCss[]='css/select2.min';
	}
    return $arrCss;
}

function get_theme_jss($theme){
    $arrJs=array();
    if($theme=='default'){
        $arrJs=array('js/jquery','js/angular','js/menudrop','js/page_view','js/calendar/jquery.datetimepicker','js/common','js/controller','js/services');
    }else if($theme=='theme_gen'){
        $arrJs[]='theme_gen/vendors/jquery/dist/jquery.min';
        $arrJs[]='theme_gen/vendors/bootstrap/dist/js/bootstrap.min';
        $arrJs[]='theme_gen/vendors/fastclick/lib/fastclick';
        $arrJs[]='theme_gen/vendors/nprogress/nprogress';
        $arrJs[]='theme_gen/vendors/iCheck/icheck.min';
        $arrJs[]='theme_gen/vendors/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min';
        $arrJs[]='theme_gen/build/js/custom';//custom.min
        $arrJs[]='theme_gen/vendors/switchery/dist/switchery';
        

        $arrJs[]='js/calendar/jquery.datetimepicker';
        $arrJs[]='js/angular';
        $arrJs[]='js/common';
        $arrJs[]='js/controller';
        $arrJs[]='js/services';


    }else if($theme=='new_theme_gen'){
		$arrJs[]='new_theme_gen/assets/js/jquery.min';
		$arrJs[]='new_theme_gen/assets/js/bootstrap.min';
		$arrJs[]='new_theme_gen/assets/js/jquery.validate';
		$arrJs[]='new_theme_gen/assets/plugins/bootstrap-table/js/bootstrap-table.min';	
		$arrJs[]='new_theme_gen/assets/pages/jquery.bs-table';	
		$arrJs[]='new_theme_gen/assets/js/detect';
		$arrJs[]='new_theme_gen/assets/js/fastclick';
		$arrJs[]='new_theme_gen/assets/js/jquery.slimscroll';
		$arrJs[]='new_theme_gen/assets/js/jquery.blockUI';
		$arrJs[]='new_theme_gen/assets/js/waves';
		$arrJs[]='new_theme_gen/assets/js/wow.min';
		$arrJs[]='new_theme_gen/assets/js/jquery.nicescroll';
		$arrJs[]='new_theme_gen/assets/js/jquery.scrollTo.min';
		$arrJs[]='new_theme_gen/assets/plugins/peity/jquery.peity.min';
		$arrJs[]='new_theme_gen/assets/plugins/waypoints/lib/jquery.waypoints';
		$arrJs[]='new_theme_gen/assets/plugins/counterup/jquery.counterup.min';
		$arrJs[]='new_theme_gen/assets/plugins/morris/morris.min';
		$arrJs[]='new_theme_gen/assets/plugins/raphael/raphael-min';
		$arrJs[]='new_theme_gen/assets/plugins/jquery-knob/jquery.knob';
		$arrJs[]='new_theme_gen/assets/pages/jquery.dashboard';
		$arrJs[]='new_theme_gen/assets/js/jquery.core';
		$arrJs[]='new_theme_gen/assets/js/jquery.app';
                $arrJs[]='js/calendar/jquery.datetimepicker';
                $arrJs[]='js/select2.min';

                $arrJs[]='js/conf_jquery_form_validation';
                $arrJs[]='js/config_common';
                $arrJs[]='js/studentAttandence';
                $arrJs[]='js/jquery.dataTables.min';
                $arrJs[]='js/angular';
                $arrJs[]='js/common';
                $arrJs[]='js/controller';
                $arrJs[]='js/services';
	}
    return $arrJs;
}

if ( ! function_exists('pr'))
{
	function pr($obj)
	{
		echo '<pre>';
                print_r($obj);
                echo '</pre>';
	}
}

if ( ! function_exists('redirect_back'))
{
    function redirect_back()
    {
        if(isset($_SERVER['HTTP_REFERER']))
        {
            header('Location: '.$_SERVER['HTTP_REFERER']);
        }
        else
        {
            header('Location: http://'.$_SERVER['SERVER_NAME']);
        }
        exit;
    }
}
/**
 * check_module_action_access
 *
 * print the obj in pre format
 *
 * @access	public
 * @param	array
 * @param       string
 * @return	boolean
 */
if ( ! function_exists('check_module_action_access'))
{
	function check_module_action_access($actionLists, $action)
	{ 
                //echo $action;pr($actionLists);die;
                $arrActionParam=explode('/', $action);
                if(strtolower($arrActionParam[0])=='common')
                    return true;
		else if(count($actionLists) && in_array($action,$actionLists))
                    return true;
                else
                    return false;
	}
}

if ( ! function_exists('format_date'))
{
	function format_date($date)
	{ 
                //echo $action;pr($actionLists);die;
                return date('dMY', strtotime($date));
	}
}


if ( ! function_exists('get_discount_amount'))
{
	function get_discount_amount($amount, $discountType, $discount)
	{ 
                $discountAmount=0;
                if($discountType==1){
                    $discountAmount=floor(($amount*$discount)/100);
                }else{
                    $discountAmount=$discount;
                }
                //echo $action;pr($actionLists);die;
                return $discountAmount;
	}
}

if ( ! function_exists('format_date_local'))
{
    function format_date_local($date)
    { 
                $formatted_date = date("d-m-Y", strtotime($date));
                return $formatted_date; 
    }
}

function convert_number($number) 
{ 
    if (($number < 0) || ($number > 999999999)) 
    { 
        return "$number"; 
    } 

    $Gn = floor($number / 1000000);  /* Millions (giga) */ 
    $number -= $Gn * 1000000; 
    $kn = floor($number / 1000);     /* Thousands (kilo) */ 
    $number -= $kn * 1000; 
    $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
    $number -= $Hn * 100; 
    $Dn = floor($number / 10);       /* Tens (deca) */ 
    $n = $number % 10;               /* Ones */ 

    $res = ""; 

    if ($Gn) 
    { 
        $res .= convert_number($Gn) . " Million"; 
    } 

    if ($kn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($kn) . " Thousand"; 
    } 

    if ($Hn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($Hn) . " Hundred"; 
    } 

    $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
        "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
        "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", 
        "Nineteen"); 
    $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
        "Seventy", "Eigthy", "Ninety"); 

    if ($Dn || $n) 
    { 
        if (!empty($res)) 
        { 
            $res .= " and "; 
        } 

        if ($Dn < 2) 
        { 
            $res .= $ones[$Dn * 10 + $n]; 
        } 
        else 
        { 
            $res .= $tens[$Dn]; 

            if ($n) 
            { 
                $res .= "-" . $ones[$n]; 
            } 
        } 
    } 

    if (empty($res)) 
    { 
        $res = "zero"; 
    } 

    return $res; 
} 

if ( ! function_exists('get_rupees_word_from_number'))
{
    function get_rupees_word_from_number($number, $appendOnly=true)
    { 
            $no = round($number);
            $point = round($number - $no, 2) * 100;
            $hundred = null;
            $digits_1 = strlen($no);
            $i = 0;
            $str = array();
            $words = array('0' => '', '1' => 'One', '2' => 'Two',
            '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
            '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
            '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
            '13' => 'Thirteen', '14' => 'Fourteen',
            '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
            '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
            '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
            '60' => 'Sixty', '70' => 'Seventy',
            '80' => 'Eighty', '90' => 'Ninety');
            $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
            while ($i < $digits_1) {
                $divider = ($i == 2) ? 10 : 100;
                $number = floor($no % $divider);
                $no = floor($no / $divider);
                $i += ($divider == 10) ? 1 : 2;
                if ($number) {
                    $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                    $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                    $str [] = ($number < 21) ? $words[$number] .
                    " " . $digits[$counter] . $plural . " " . $hundred
                    :
                    $words[floor($number / 10) * 10]
                    . " " . $words[$number % 10] . " "
                    . $digits[$counter] . $plural . " " . $hundred;
                } else 
                    $str[] = null;
            }
            $str = array_reverse($str);
            $result = implode('', $str);
            $points = ($point) ?
            "." . $words[$point / 10] . " " . 
            $words[$point = $point % 10] : '';
            if($appendOnly)
                $result=$result ." Only";//$result=$result . "Rupees  " . $points . " Paise";
            return $result;
    }
}

function get_months(){
    $arrMonth   =   array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun'
                                    ,'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
                                    );

    return $arrMonth;
}

function get_years(){
    $startAttendanceYear    =   ATTENDANCE_START_YEAR;
    $endAttendanceYear      =   date('Y');

    $arrYears  =   array();
    for($i=$startAttendanceYear; $i<=$endAttendanceYear; $i++){
        $arrYears[$i]   =   $i;
    }

    return $arrYears;
}


function get_day_words($day){
   
    $arrDayWord=array('1' => 'First', '2' => 'Second',
            '3' => 'Third', '4' => 'Fourth', '5' => 'Fifth', '6' => 'Sixth',
            '7' => 'Seventh', '8' => 'Eighth', '9' => 'Nineth',
            '10' => 'Tenth', '11' => 'Eleventh', '12' => 'Twelveth',
            '13' => 'Thirteenth', '14' => 'Fourteenth',
            '15' => 'Fifteenth', '16' => 'Sixteenth', '17' => 'Seventeenth',
            '18' => 'Eighteenth', '19' =>'Nineteenth', '20' => 'Twentyth',
            '21' => 'Twenty First', '22' =>'Twenty Second', '23' => 'Twenty Third',
            '24' => 'Twenty Fourth', '25' =>'Twenty Fiveth', '26' => 'Twenty Sixth',
            '27' => 'Twenty Seventh', '28' =>'Twenty Eighth', '29' => 'Twenty Nineth',
            '30' => 'Thirtyth', '31' => 'Thirty First');

            return $arrDayWord[$day];
}

function get_cal_day_in_year_month($year, $month){

    $noOfDays=cal_days_in_month(CAL_GREGORIAN, $month, $year);
    return $noOfDays;

}

function tempArg(){

    $arrTempArg=array();
	
    
    $arrTempArg['StudentName']=array('isTableField'=>1, 'columnName'=>'Student.name');
    
	//$arrTempArg['FeeAmount']=array('isTableField'=>1, 'columnName'=>'Fee.amount');

    //$arrTempArg['StaffName']=array('isTableField'=>1, 'columnName'=>'Staff.name');

    //custum input make doubt which we have tpo replace 
	
	
    // $arrTempArg['CustomDate']=array('isTableField'=>0, 'columnName'=>'CustomDate');
    // $arrTempArg['CustomText']=array('isTableField'=>0, 'columnName'=>'CustomText');

    return $arrTempArg;
}

function getNotificationConditionEntity(){
    $arrConditionEntity=array();
    //$arrConditionEntity['FeeDefaulter111']=array('isCustom'=>1, 'columnName'=>'FeeDefaulter');
    $arrConditionEntity['FeeDefaulter']=array('isCustom'=>1, 'columnName'=>'FeeDefaulter');
    return $arrConditionEntity;
}

function selected_input_options($title,$arrSelectOptions, $addSelectItem=true){
    $arrData    =   array();
    if($addSelectItem)
        $arrData['']='Please Select '.$title;
    
    for($i=0;$i<count($arrSelectOptions);$i++){
        $arrData[$arrSelectOptions[$i]['id']]=$arrSelectOptions[$i]['name'];

    }


    return $arrData;
}


function dmsApi($method, $url, $data){



        //url-ify the data for the POST
foreach($data as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
rtrim($fields_string, '&');

            $curl = curl_init();

            switch ($method){
                case "POST":
                 curl_setopt($curl, CURLOPT_POST, 1);
                 if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                ///
                curl_setopt($curl,CURLOPT_URL, $url);
curl_setopt($curl,CURLOPT_POST, count($data));
curl_setopt($curl,CURLOPT_POSTFIELDS, $fields_string);
$result = curl_exec($curl);

pr($result);die;

                //
                 break;
                case "PUT":
                 curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                 if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                 break;
                default:
                 if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
            }

            // OPTIONS:
           /* curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'APIKEY: 111111111111111111111',
            'Content-Type: application/json',
            ));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            */

            // EXECUTE:
            $result = curl_exec($curl);

            pr($result);
            if(!$result){die("Connection Failure");}
            curl_close($curl);
            return $result;
            }
/* End of file common_helper.php */
/* Location: ./application/helpers/common_helper.php */