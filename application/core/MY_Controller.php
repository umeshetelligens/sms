<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * My Controller Class
 * This Class Represents the My Controller extend the CI_Controller class.
 * have some function that used in all site admin controllers
 *
 * @package     My Controller
 * @author		Schools
 */
class MY_Controller extends CI_Controller
{
        /*
        * contain the logged username value
        */
        var $logged_user_name;
        var $userId;
        var $userType;
        var $data;
        var $sessionName='User';
        var $loggedRedirectUrl;
        var $isListingPage=false;
        /**
        * The default constructor for My_Controller class.
        * @access	public
        */
        function __construct()
        {
                //call parent constructor
                parent::__construct();
                $this->obj =& get_instance();
                $this->load->library('session');
                $this->load->helper(array('form', 'url','language','common'));

                $this->load->library('form_validation');


                $this->set_db_group();
                
                $this->data=array();
                
                $this->userType=1;              
              
                if($this->uri->segments[1] != 'sms_ajax' )
				{
					if($this->uri->segments[2] != 'forgot_password' )
					{
						$this->check_access();
					}
				}

                $this->set_vars_title();
                //print_r($this->session->userdata($this->sessionName));
                $this->data['apiDomain']    = SITE_HOME;
                $this->data['schoolTheme']  =   $this->load->theme;
                $this->data['arrCss']=get_theme_css($this->load->theme);
                $this->data['arrJs']=get_theme_jss($this->load->theme);
                $this->data['date_string']   =   '%d-%m-%Y (%D)';
                $this->data['siteConfigName']   =   $this->siteConfigName;
                $this->data['notify']   =   $this->notify();
				

                
        }


        /**
        * same logic in My_Loader file function set_theme
        */
        private function set_db_group(){
		
            $arrDbDomainConfig= unserialize(DB_DOMAIN_CONFIG);
            $siteConfigName='';
            if(isset($arrDbDomainConfig[$_SERVER['HTTP_HOST']])){   
                $siteConfigName=$arrDbDomainConfig[$_SERVER['HTTP_HOST']];             
                $this->lang->load($arrDbDomainConfig[$_SERVER['HTTP_HOST']], 'english/schoolConfig');
                $this->load->database($arrDbDomainConfig[$_SERVER['HTTP_HOST']]);
            }else{
                $siteConfigName='local'; 
                $this->lang->load('local', 'english/schoolConfig');
                $this->load->database('local');
            }
            $this->siteConfigName   =   $siteConfigName;

            if($this->session->userdata('theme')){
			
                $this->load->theme= $this->session->userdata('theme');
            }else if(defined('SCHOOL_THEME')){
                $this->load->theme=SCHOOL_THEME;
				
            }

            
        }
        
        protected function check_access(){
            $this->data['currentModuleId']=0;
            $this->data['moduleName']='';
           //print_r($this->uri->segments);die;
            $uriString=isset($this->uri->segments[2])?strtolower($this->uri->segments[2]):'';

            if($uriString=='get_captcha'){
                return true;
            }
            $isLogged=$this->is_logged();
			if($this->uri->segments[2]=='forgot_password' && !$isLogged)
			{
				redirect(SITE_REDIRECT_LOGIN_FORGET_PASSWORD);
                exit();
			}else
            if((empty($uriString) || in_array($uriString,array('login'))) && $isLogged){
			    redirect($this->loggedRedirectUrl);
                exit();
            }else if((empty($uriString) || !in_array($uriString,array('login'))) && !$isLogged){
			    redirect(SITE_REDIRECT_LOGIN);
                  exit();
            }
            $action=$this->uri->segments[1].'/'.$this->uri->segments[2];
            //echo check_module_action_access($this->data['actionLists'],$action);die;
            if(!in_array($action, array('staff/login','staff/logout')) && !check_module_action_access($this->data['actionLists'],$action)){
                redirect($this->loggedRedirectUrl);//show unauthorize access
                  exit();
            }

            if(!empty($this->data['arrActionModuleId']) && isset($this->data['arrActionModuleId'][$action])){
                $this->data['currentModuleId']=$this->data['arrActionModuleId'][$action];
                $moduleId=$this->data['currentModuleId'];
                $moduleHeaderMenuIndex = array_search($moduleId, $this->data['arrHeaderMenuModuleId']);
                $this->data['moduleName']=$this->data['headerMenuOptions'][$moduleHeaderMenuIndex]['moduleName'];
            }
        }
        
        private function get_header_menu_options($loggedUserId){
            $this->load->model('common_model');
            $query='SELECT Module.displayName moduleName, Module.configName,  Module.module_tag, ModuleAction.moduleId, ModuleAction.displayName actionName, ModuleAction.actionUrl, ModuleAction.showInHeaderMenu,
            ModuleAction.id moduleActionId';

            if($this->userType==1){
                $query .=' FROM staff_od_map StaffOdMap
                    INNER JOIN od_role_map OdRoleMap ON StaffOdMap.odId=OdRoleMap.odId AND StaffOdMap.staffId='.$loggedUserId.'
                    INNER JOIN role_action_map RoleActionMap ON RoleActionMap.roleId=OdRoleMap.roleId';
            }else if($this->userType==2){
                $query .=' FROM roles Role INNER JOIN role_action_map RoleActionMap ON RoleActionMap.roleId=Role.id AND Role.id='.STUDENT_ROLE_ID;
            }else if($this->userType==3){
                $query .=' FROM roles Role INNER JOIN role_action_map RoleActionMap ON RoleActionMap.roleId=Role.id AND Role.id='.PARENT_ROLE_ID;
            }
            $query .='
                    INNER JOIN module_actions ModuleAction ON RoleActionMap.moduleActionId=ModuleAction.id AND ModuleAction.isActive=\'1\'
                    INNER JOIN modules Module ON ModuleAction.moduleId=Module.id AND Module.isActive=\'1\'
                    GROUP BY ModuleAction.id
                    ORDER BY Module.flow,ModuleAction.flow ';
            $arrHeaderMenu=$this->common_model->get_rows_record($query);
            if(empty($arrHeaderMenu)){
                
            }else{
                $arrModuleActionsList=array();
                $arrMenuData=array();                
                $arrAllActions=array();
                $arrHeaderMenuModuleId=array();
                $arrActionModuleId=array();
                for($i=0; $i<count($arrHeaderMenu); $i++){
                    
                    $arrAction=array('actionName'=>$arrHeaderMenu[$i]['actionName'],'actionUrl'=>$arrHeaderMenu[$i]['actionUrl'],'showInHeaderMenu'=>$arrHeaderMenu[$i]['showInHeaderMenu']);
                    $arrModuleActionsList[]=$arrHeaderMenu[$i]['actionUrl'];
                    $arrActionModuleId[$arrHeaderMenu[$i]['actionUrl']]=$arrHeaderMenu[$i]['moduleId'];
                    if($arrHeaderMenu[$i]['showInHeaderMenu']=='1'){
                        $moduleHeaderMenuIndex=count($arrHeaderMenuModuleId);
                        if(in_array($arrHeaderMenu[$i]['moduleId'],$arrHeaderMenuModuleId)){
                            $moduleHeaderMenuIndex = array_search($arrHeaderMenu[$i]['moduleId'], $arrHeaderMenuModuleId);
                        }else{
                            $arrHeaderMenuModuleId[]=$arrHeaderMenu[$i]['moduleId'];
                            $arrMenuData[$moduleHeaderMenuIndex]=array('moduleName'=>$arrHeaderMenu[$i]['moduleName'],'configName'=>strtolower($arrHeaderMenu[$i]['configName']) , 'module_tag'=>$arrHeaderMenu[$i]['module_tag'], 'moduleId'=>$arrHeaderMenu[$i]['moduleId']);
                        }
                        $arrMenuData[$moduleHeaderMenuIndex]['actions'][]=$arrAction;
                    }
                    
                    
                }
                //echo '<pre>';print_r($arrMenuData);die;
                $this->data['headerMenuOptions']=$arrMenuData;
                $this->data['actionLists']=$arrModuleActionsList;
                $this->data['arrActionModuleId']=$arrActionModuleId;
                $this->data['arrHeaderMenuModuleId']=$arrHeaderMenuModuleId;
            }
        }
        
        protected function set_vars_title(){
            //echo '<pre>';print_r($this->uri->segments);die;
            $uriString=$this->uri->segments[2].' '.$this->uri->segments[1];
            $this->data['view_file_path']=$this->uri->segments[1].'/'.$this->uri->segments[2];
            //echo $this->uri->segments[2];echo strpos('listing',strtolower($this->uri->segments[2]));
            if(strpos(strtolower($this->uri->segments[2]),'listing')!==FALSE)
                $this->data['module_action']='/'.$this->uri->segments[1].'/'.$this->uri->segments[2];
            else if(strpos(strtolower($this->uri->segments[2]),'daily_fee_collection_report')!==FALSE)
                $this->data['module_action']='/'.$this->uri->segments[1].'/'.$this->uri->segments[2];
            else if(strpos(strtolower($this->uri->segments[2]),'daily_transport_fee_collection_report')!==FALSE)
                $this->data['module_action']='/'.$this->uri->segments[1].'/'.$this->uri->segments[2];
            else if(strpos(strtolower($this->uri->segments[2]),'day_book')!==FALSE)
                $this->data['module_action']='/'.$this->uri->segments[1].'/'.$this->uri->segments[2];
            else
                $this->data['module_action']='/'.$this->uri->uri_string;
            
            //$this->data['moduleUri']='/'.$this->uri->segments[1]; not work in view
            //echo $this->data['module_action'];
            //$this->data['module_action_title']=  strtoupper(str_replace(array('/','_'), array(' ',' '), $uriString));
            $this->lang->load($this->uri->segments[1], 'english');
            $this->data['module_action_title']=$this->lang->line($this->uri->segments[2].'_title');
            
            $this->data['title']    =   "Welcome To ".SITE_FULL_NAME."::".$this->data['module_action_title'];
		
            //echo '<pre>';print_r($_SERVER);die;  
            $this->data['refererUrl']='';
            //echo SITE_HOME.$_SERVER['REQUEST_URI'];
            if(!empty($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], $_SERVER['REQUEST_URI'])===false){
                $this->data['refererUrl']=$_SERVER['HTTP_REFERER'];
            }  

            if(!empty($_SERVER['QUERY_STRING'])){
                $this->data['querySting']=$_SERVER['QUERY_STRING'];
            }  
            //echo $this->data['refererUrl'];
        }
        
        protected function set_logged_redirect_url(){
            if($this->userType==2)
                $this->loggedRedirectUrl=SITE_STUDENT_REDIRECT_LOGGED;
            else if($this->userType==3)
                $this->loggedRedirectUrl=SITE_PARENT_REDIRECT_LOGGED;
            else
                $this->loggedRedirectUrl=SITE_REDIRECT_LOGGED;
        }

        // --------------------------------------------------------------------

        /**
        * check user validation
        *
        * @access	public
        * @param	string
        * @return	boolean
        */
        protected function is_logged()
        {
                //echo $this->session->userdata('theme');
                if($this->session->userdata($this->sessionName)){
					
                    $action=$this->uri->segments[1].'/'.$this->uri->segments[2];
            //echo check_module_action_access($this->data['actionLists'],$action);die;
            if(!in_array($action, array('staff/login','staff/logout','staff/verify_otp')) && !empty($this->check_verify_otp())){
                        redirect(SITE_ROOT_URL.'/staff/verify_otp');
                    }	
			         
                    $arrUserData=$this->session->userdata($this->sessionName);
                    $this->userId=$arrUserData['userId'];
                    $this->userType=$arrUserData['userType'];
                    $this->get_header_menu_options($arrUserData['userId']);
                    $this->data['userName']=$arrUserData['userName'];
                    $this->data['userType']=$arrUserData['userType'];
                    if($this->data['userType']==1){
                        $this->data['profilePicPath']='/public/site_content/staff_images/200X200/';
                    }else if($this->data['userType']==2){
                        $this->data['profilePicPath']='/public/site_content/parent_images/200X200/';    
                    }else if($this->data['userType']==3){
                        $this->data['profilePicPath']='/public/site_content/student_images/200X200/';
                    }
                    $this->data['profilePic']=$arrUserData['profilePic'];
                    $this->data['loggedUserId']=$this->userId;
                    $this->set_logged_redirect_url();

                    return true;
                }else{
                    return false;
                }
        }
    public function check_verify_otp()
    {
        $sessData = $this->session->all_userdata();
        $userId = $sessData['User']['userId'];
        $userType = $sessData['User']['userType'];
         $this->load->model('common_model');
        if($userType=='1'){
            //staff
                $query='SELECT S.login_otp FROM staffs AS S INNER JOIN staff_personal_details AS SPD ON S.id = SPD.staffId  WHERE S.id='.$userId;
                $data = $this->common_model->get_row_record($query);
               
            }else if($userType=='2'){
                //student
                $query='SELECT S.login_otp FROM students AS S INNER JOIN student_details AS SD ON S.id = SD.studentId WHERE S.id='.$userId;
                $data = $this->common_model->get_row_record($query);
               
            }else if($userType=='3'){
                //parent
                $query='SELECT * FROM parents WHERE id='.$userId;
                $data = $this->common_model->get_row_record($query);
            }
           return $data['login_otp'];
    } 
        protected function is_valid_login($arrData){
            $arrLoginData=array();

            if($arrData['userType']=='1'){
                $this->load->model('staff_model');
                $arrLoginData=$this->staff_model->is_valid_login($arrData);
            }else if($arrData['userType']=='2'){
                $this->load->model('student_model');
                $arrLoginData=$this->student_model->is_valid_login($arrData);
            }else if($arrData['userType']=='3'){
                $this->load->model('parent_model');
                $arrLoginData=$this->parent_model->is_valid_login($arrData);
            }
            
            return $arrLoginData;
        }
		
		protected function is_valid_email($arrData){
            $arrLoginData=array();

            if($arrData['userType']=='1'){
                $this->load->model('staff_model');
                $arrLoginData=$this->staff_model->is_valid_email($arrData);
            }
			// else if($arrData['userType']=='2'){
                // $this->load->model('student_model');
                // $arrLoginData=$this->student_model->is_valid_login($arrData);
            // }else if($arrData['userType']=='3'){
                // $this->load->model('parent_model');
                // $arrLoginData=$this->parent_model->is_valid_login($arrData);
            // }
            
            return $arrLoginData;
        }
        
		 public function get_client_ip() {
			$ipaddress = '';
			if ($_SERVER['HTTP_CLIENT_IP'])
				$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
			else if ($_SERVER['HTTP_X_FORWARDED_FOR'])
				$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
			else if ($_SERVER['HTTP_X_FORWARDED'])
				$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
			else if ($_SERVER['HTTP_FORWARDED_FOR'])
				$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
			else if ($_SERVER['HTTP_FORWARDED'])
				$ipaddress = $_SERVER['HTTP_FORWARDED'];
			else if ($_SERVER['REMOTE_ADDR'])
				$ipaddress = $_SERVER['REMOTE_ADDR'];
			else
				$ipaddress = 'UNKNOWN';
			return $ipaddress;
		}

        protected function write_session($arrLoggedData){
			
			
			$this->load->model('common_model');
		
			
            $userId=$arrLoggedData['id'];
            $userName=$arrLoggedData['username'];
            $userType=$arrLoggedData['userType'];
            $arrData=array('userId'=>$userId,'userName'=>$userName,'userType'=>$userType,'profilePic'=>$arrLoggedData['profilePic']);
            $this->session->set_userdata($this->sessionName,$arrData);
			
			$sql1 = "INSERT INTO loghistory (user,ip,date) Values ('".$userId."','".$this->get_client_ip()."','".date("Y-m-d H:i:s")."')";
			
			$this->common_model->query($sql1);
        }
        
        protected function get_records($start_limit,$query, $limit=0){
            $this->load->model('common_model');
            $arrResult=$this->common_model->get_records($start_limit,$query,$limit);
            //pr($arrResult['cur_page']);
            $this->data['data_records']     =   $arrResult['records'];
            $this->data['total_records']    =   $arrResult['total_records'];
            $this->data['current_page']     =   $arrResult['cur_page'];
         
            $baseUrl=SITE_ROOT_URL.'/'.$this->uri->segments[1].'/'.$this->uri->segments[2];//$this->data['module_action'];

            if($this->uri->segments[2]=='isting_fee' || $this->uri->segments[2]=='listing_student' || $this->uri->segments[2]=='student_fee_listing'  ){
                $baseUrl .='/'.$this->uri->segments[3];
                $this->uri->segments[3]=isset($this->uri->segments[4])?$this->uri->segments[4]:0;
            }
            //echo $_SERVER['QUERY_STRING'];
            $config['base_url']     =   $baseUrl;
            $config['total_rows']   =   $arrResult['total_records'];
            $config['per_page']     =   $arrResult['perpagerecords'];
            $config['cur_page']     =   $arrResult['cur_page'];
            $config['num_links']    =   $arrResult['num_links'];
			
           // $config['reuse_query_string'] = TRUE;
            //$config['page_query_string']    =   true;
            if(!empty($_SERVER['QUERY_STRING'])){
                $config['suffix']    =   '?'.$_SERVER['QUERY_STRING'];
                $config['first_url'] = $config['base_url'] . $config['suffix'];
                //$config['suffix']    =   '?'.$_SERVER['QUERY_STRING'];
            }
            //echo '<pre>';print_r($_SERVER);echo '</pre>';
            //pr($config);
            $this->load->library('pagination');
            //initialize the paging library
            $this->pagination->initialize($config);
            $this->pagination->num_tag_open='<li>';
            $this->pagination->num_tag_close='</li>';

            $this->pagination->next_tag_open='<li>';
            $this->pagination->next_tag_close='</li>';

            $this->pagination->prev_tag_open='<li>';
            $this->pagination->prev_tag_close='</li>';

            $this->pagination->cur_tag_open='<li><a class="btn btn-success btn-xs">';
            $this->pagination->cur_tag_close='</li></a>';

            $this->pagination->last_tag_open='<li>';
            $this->pagination->last_tag_close='</li>';

            $this->pagination->first_tag_open='<li>';
            $this->pagination->first_tag_close='</li>';
            $pagelinks  =   $this->pagination->create_links();
            $this->data['pagelinks']    =   $pagelinks;
            
            
        }

        // --------------------------------------------------------------------

        /**
        * add slashes to data or data array
        *
        * @access	public
        * @param	string/array
        * @return	string/array
        */
        function data_addslashes(&$input)
        {
                if(is_array($input))
                {
                        foreach($input as $k=>$v)
                        {
                                $input[$k]      =addslashes(trim($v));
                        }
                }
                else
                {
                        $input      =addslashes(trim($input));
                }

                
        }

         // --------------------------------------------------------------------

        /**
        * strip slashes from data or data array
        *
        * @access	public
        * @param	string/array
        * @return	string/array
        */
        function data_stripslashes(&$input)
        {
                if(is_array($input))
                {
                        foreach($input as $k=>$v)
                        {
                                $input[$k]      =stripslashes(trim($v));
                        }
                }
                else
                {
                        $input      =stripslashes(trim($input));
                }

               
        }

        /**
        * function to fill js into repos
        *
        * @access	public
        * @param	array(js array)
        * @return	get value
        */
		function fillJSRepos($jsArray)
		{
            $key = md5('JS_REPOS');
            $jsRepos = array();
            if(!$this->multicache->get($key)) {
                $jsRepos = json_decode($this->multicache->get($key), true);
            }
            foreach($jsArray as $jsName => $jsCode) {
                $jsRepos[$jsName] = $jsCode;
            }
            $this->multicache->set($key, json_encode($jsRepos));
        }

		/**
        * Get Js from Repos
        *
        * @access	public
        * @param	string(key)
        * @return	string
        */
        function getJSFromRepos()
		{
            $key = md5('JS_REPOS');
            //return array();
            if(!$this->multicache->get($key)){
                return array();
            } else {
                return json_decode($this->multicache->get($key), true);
            }
        }
		/**
        * Get Date Time
        *
        * @access	public
        * @param	string
        * @return	Date/DateTime
        */
        function getDateTime($input)
		{
            	if($input=='DateTime')
				{
						return date('Y-m-d H:i:s');
				}
				else
				{
						return date('Y-m-d');
				}
        }
        
        function is_dates_between_dates($arrParams){
            $startDate=date('Y-m-d',strtotime($arrParams['startDate']));
            $endDate=date('Y-m-d',strtotime($arrParams['endDate']));
            $dateFrom=date('Y-m-d',strtotime($arrParams['dateFrom']));
            $dateTo=date('Y-m-d',strtotime($arrParams['dateTo']));
            
            if(strtotime($startDate)>=strtotime($dateFrom) && strtotime($endDate)<=strtotime($dateTo)){
                return true;
            }
            return false;
        }
        
        protected function random_string($lim = 6, $isAlphabetOnly = 1) { //$isAlphabetOnly= 1=>Alphabet, 2=>Numeric, 3=>Both.
            $str = '';
            while (strlen($str) < $lim) {
                $chr = '';
                if ($isAlphabetOnly == 1) // Alphabet Only
                    $chr = chr(mt_rand(65, 90));
                elseif ($isAlphabetOnly == 2) // Number Only
                    $chr = chr(mt_rand(49, 57));
                else { // Both Alphabet and Number
                    if (mt_rand(65, 90) % 2 == 0)
                        $chr = chr(mt_rand(65, 90));
                    else
                        $chr = chr(mt_rand(49, 57));
                }
                if (!in_array($chr, array('1', '0', '5', 'i', 'I', 'o', 'O', 'l', 's', 'S', 'D', 'Z', '2')))
                    $str .=$chr;
            }
            return $str;
        }


        protected function selected_input_options($title,$arrSelectOptions, $addSelectItem=true){
            $arrData    =   array();
            if($addSelectItem)
                $arrData['']='Please Select '.$title;
            
            for($i=0;$i<count($arrSelectOptions);$i++){
                $arrData[$arrSelectOptions[$i]['id']]=$arrSelectOptions[$i]['name'];

            }


            return $arrData;
        }

        protected function validate_parent_child($childId){
            $query='SELECT * FROM parent_student_map PSM WHERE PSM.parentId='.$this->userId.' AND PSM.studentId='.$childId.' AND PSM.isActive=\'1\'';
            $arrStudentData=$this->common_model->findAll($query);
            if(empty($arrStudentData)){
                redirect($this->loggedRedirectUrl);
            }
        }

        protected function validate_student_url($studentId){
             if($this->userType==2 && $this->userId!=$studentId)   
                redirect($this->loggedRedirectUrl);
             else if($this->userType==3)
                $this->validate_parent_child($studentId);
        }

        protected function filter_export_data($arrRowData, $arrKeys){
            foreach($arrKeys as $key){
                if(strtolower($key)!='class')
                    $str=ucwords(strtolower($arrRowData[$key]));
                else
                    $str=strtoupper($arrRowData[$key]);


                $str = preg_replace("/\t/", "\\t", $str);
                $str = preg_replace("/\r?\n/", "\\n", $str);
                if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
                $arrRowData[$key]=$str;
            }
            return $arrRowData;
            
        }

        protected function _get_export_header_values($arrHeadValues){
            foreach($arrHeadValues as $k=>$v){
                $output = ltrim(strtolower(preg_replace('/[A-Z]/', ' $0', $v)), ' ');
                $arrHeadValues[$k]=ucwords(trim($output));
            }
            return $arrHeadValues;
            //echo '<pre>';print_r($arrHeadValues);die;
        }

        protected function _generate_excel($arrExportedData){
            if(empty($arrExportedData)){
                die('No Data');
            }else{
                $arrKeys=array_keys($arrExportedData[0]);

                $arrHeadValues=$this->_get_export_header_values($arrKeys);

                $fileName = "student_" . date('YmdHis') . ".xls";
                header("Content-Disposition: attachment; filename=\"$fileName\"");
                header("Content-Type: application/vnd.ms-excel");

                echo implode("\t", $arrHeadValues) . "\n";

                foreach($arrExportedData as $row){
                    $row=$this->filter_export_data($row, $arrKeys);
                    echo implode("\t", array_values($row)) . "\n";
                }
                exit;
            }
        }

        protected function check_url_access($url){
            $hasAcess=0;
            if(check_module_action_access($this->data['actionLists'],$url)){
                $hasAcess=1;
            }
            return $hasAcess;
        }

        public function getSettings(){
            $query='SELECT * FROM settings WHERE id=1';
            return $this->common_model->get_row_record($query);
           
        }

        public function check_value_exists($table,$field,$value,$id='')
        {
            $this->db->where($field,$value);
            if(!empty($id))
            {
              $this->db->where('id !=',$id);  
            }
            $query = $this->db->get($table);
           
            if (!empty($query->result_array())){
                return 1;
            }
            else{
             return 0;
            }
        }
		
        public function check_multiple_value_exists($table,$whereData,$id='')
        {
            $this->db->where($whereData);
            if(!empty($id))
            {
              $this->db->where('id !=',$id);  
            }
            $query = $this->db->get($table);
           
            if (!empty($query->result_array())){
                return 1;
            }
            else{
             return 0;
            }
        }

        public function notify(){
			$this->load->model('common_model');
            $varWhereClause .='GROUP BY Notification.id';
            $query="SELECT Notification.*,Module.name moduleName,Iterations.name iterationName ,
            Notempl.templateId,templ.name as template_name,templ.content as message
                    FROM mn_notifications Notification
                    INNER JOIN mn_modules Module ON Module.id=Notification.moduleId
                    LEFT JOIN mn_iterations Iterations ON Iterations.id=Notification.iterationId
                    LEFT JOIN mn_notification_template_map Notempl ON Notempl.notificationId=Notification.id
                    LEFT JOIN mn_templates templ ON templ.id=Notempl.templateId
                    LEFT JOIN mn_notification_class_section_map NotificationClassSectionMap ON NotificationClassSectionMap.notificationId=Notification.id 
                    AND NotificationClassSectionMap.isActive='1'
                    ".$varWhereClause;
             $arrResult = $this->common_model->findAll($query);
            return $arrResult;
        }




}
?>
