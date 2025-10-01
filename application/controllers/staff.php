<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
error_reporting(1);
class Staff extends MY_Controller {

	/**
	 * STaff controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Staff/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Staff class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                $this->CI = & get_instance();
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation'); 
                
        }
	
	
	public function login(){
     
        $userType=1;
		 
		if($this->input->post('loginbutton',TRUE) && $this->input->post('loginbutton',TRUE)!='')
		{
			$this->data['fee_head'] = $this->common_model->findAll('select id from acedemic_years AY where (NOW() BETWEEN AY.startDate AND AY.endDate)');
		    $this->data['schoolData'] = $this->common_model->get_school_data(); 
			
            $this->session->set_userdata('school_data',$this->data['schoolData']);
			$this->session->set_userdata('academic_year', $this->data['fee_head'][0]['id']);
			
			$this->form_validation->set_rules('userType', 'User Type','required|strip_tags');
			$this->form_validation->set_rules('user_name', 'User Name','required|strip_tags');
			$this->form_validation->set_rules('password', 'Pasword','required|strip_tags');

			$inputCaptcha = $this->input->post('CAPTCH');
			$security_token = $this->input->post('security_token');

			$sessCaptcha = $this->session->userdata('umsCaptcha');

			if($inputCaptcha != $sessCaptcha){ 
	   
				$this->data['message_Type']="ERROR";
				$this->data['message']='invalid captch code';
			}
			else 
			{ 
				if ($this->form_validation->run() != FALSE)
				{
					$userName = $this->input->post('user_name',TRUE);
					$password = $this->input->post('password',TRUE);
					$userType = $this->input->post('userType',TRUE);
					$password = md5($password);
					$arrData = array('userName'=>addslashes($userName),'password'=>addslashes($password),'userType'=>addslashes($userType));
					$arrLoggedData=$this->is_valid_login($arrData);			
					
					if(!is_array($arrLoggedData))
					{
							$this->data['message_Type']="ERROR";
							$this->data['message']='invalid Username or Password';
					}
					else
					{
						$arrLoggedData['userType']=$userType;
						$this->write_session($arrLoggedData);
						$this->send_login_otp();
						
						$this->session->set_userdata('otp_count', 0);
						redirect(SITE_ROOT_URL.'/staff/verify_otp');
				    }
				}
			}
		}
		
		//$captch = $this->my_captcha();
		//$this->data['captch_image'] = $captch['image'];
	
		//$this->session->sess_destroy();
			
		$this->session->unset_userdata('umsCaptcha');
		$sessCaptcha = $this->session->userdata('session_id');
		
		
		$cap_code = substr($sessCaptcha,0,6);
		
		$this->session->set_userdata('umsCaptcha',$cap_code); 
		
		$this->data['security_token'] =  $cap_code;
		$this->data['userType']=$userType;
		$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));		
		
		
	}

    public function forgot_password(){

	
		$userType=1;
		if($this->input->post('loginbutton',TRUE) && $this->input->post('loginbutton',TRUE)!='')
		{

			//login action is called
			$this->form_validation->set_rules('userType', 'User Type','required|strip_tags');
			$this->form_validation->set_rules('email', 'Email','required|strip_tags');
			
			if ($this->form_validation->run() != FALSE)
			{
				
				$email = $this->input->post('email',TRUE);
				$userType = $this->input->post('userType',TRUE);

				$arrData = array('email'=>addslashes($email),'userType'=>addslashes($userType));

				$arrLoggedData=$this->is_valid_email($arrData);
				
				
				if(!is_array($arrLoggedData))
				{
						$this->data['message_Type']="ERROR";
						$this->data['message']='invalid Email id';
				}
				else
				{
					 $this->data['arrRecord']['password'] = mt_rand(100000, 999999);
					
					 $message = "<b>Password:- </b>". $this->data['arrRecord']['password'] ." </br>is your password to Proceed on Ezee Edu. Please change the password after First Login. ";
			 
					$config = Array(
						'protocol' => 'smtp',
						'smtp_host' => 'mail.cbsl-india.com',
						'smtp_port' => 587,
						'smtp_user' => 'ezeefileadmin@cbsl-india.com',
						'smtp_pass' => 'Kdcs@08065',
						'mailtype'  => 'html', 
						'charset'   => 'iso-8859-1'
					);
		
					$this->load->library('email', $config);
					$this->email->from('no-reply@cbsl-india.com', 'CBSL-EDUCATION');
					$this->email->to($arrLoggedData['email']);
					
					$this->email->subject('Ezee EDU:New Password');
					$this->email->message($message);
					$this->email->set_newline("\r\n");

					$result = $this->email->send();
					$pass = md5($this->data['arrRecord']['password']);
					$this->common_model->update('staffs',array('password'=> $pass), array('id'=>$arrLoggedData['id']));
				}
			}
			
		}
		$this->data['userType']=$userType;
		$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));       
        
    }
        
        public function logout(){
			$this->session->sess_destroy();
			
            redirect(SITE_REDIRECT_LOGIN);
        }
        
        public function home(){
			//pr($_SERVER);die;
			
			$this->data['acedemic_years'] = $this->common_model->findAll('select id, name from acedemic_years WHERE isActive=\'1\' ');
			
			$this->session->set_userdata('acedemic_years', $this->data['acedemic_years']);
	
			$this->data['total_students'] = $this->common_model->get_row_record('SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.academicYearId where b.id = '.$this->session->userdata['academic_year'].'');
			
			$this->data['total_new_students'] = $this->common_model->get_row_record('SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.admissionYearId where b.id = '.$this->session->userdata['academic_year'].'');
			
			$this->data['total_birthday'] = $this->common_model->get_row_record("SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.academicYearId inner join student_details c on a.id=c.studentId where (NOW() BETWEEN b.startDate AND b.endDate) and a.isactive = '1' and b.id = ".$this->session->userdata['academic_year']." and DATE_FORMAT(c.dateOfBirth, '%m-%d')  = DATE_FORMAT(CURDATE(), '%m-%d')");
			
			$this->data['total_inactive'] = $this->common_model->get_row_record("SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.academicYearId where b.id = ".$this->session->userdata['academic_year']." and a.isactive = '0'");
			
			$this->data['total_tc_issued'] = $this->common_model->get_row_record("SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.academicYearId where b.id =  ".$this->session->userdata['academic_year']." and a.isactive = '1' and a.tcGenerated = '1'");
			
			$this->data['total_transport'] = $this->common_model->get_row_record("SELECT count(*) as no_of_student FROM students a inner join acedemic_years b on b.id=a.academicYearId inner join student_fee_details c on c.student_id=a.id where b.id =  ".$this->session->userdata['academic_year']." and c.is_transport = 'YES'");
			
			

			$this->data['schoolData'] = $this->session->userdata('school_data'); 
			
            //$this->load->view($this->data['view_file_path'],$this->data);

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function change_password(){
            $arrMessages=array();      
            $hasError=true;  
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('password', 'Current Password','required||trip_tags');
                $this->form_validation->set_rules('new_password', 'New Password','required|strip_tags|min_length[8]|matches[conf_new_password]|callback_is_password_strong');
                $this->form_validation->set_rules('conf_new_password', 'Password Confirmation', 'required|strip_tags|min_length[8]');

                if ($this->form_validation->run() == FALSE)
                {
					
                    $arrMessages=$this->form_validation->error_array();
                }
                else
                {
                    $oldPassword=md5($this->input->post('password',TRUE));
                    $arrSessionData=$this->session->userdata($this->sessionName);
                    
                    $arrData=array('id'=>$arrSessionData['userId'],'password'=>$oldPassword);
                    
                    $this->load->model('staff_model');
                    
                    if($this->staff_model->is_valid_password($arrData))
                    {
                        $user_data = array();
                        $user_data['password'] = md5($this->input->post('new_password',TRUE));
                        unset($arrData['password']);
                        $this->staff_model->change_password($user_data,$arrData);
                        $hasError=false;
                        $arrMessages[] = $this->lang->line('changePasswordPasswordChanged');
                        
                    }
                    else
                    {
                        $arrMessages[] = $this->lang->line('changePasswordInvalidOldPassword');
                    }
                }
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
    
		public function is_password_strong($password)
		{
			if (preg_match('#[0-9]#', $password) && preg_match('#[a-zA-Z]#', $password)) 
			{
				return TRUE;
			}
			else
			{
				$this->form_validation->set_message('is_password_strong', 'Must Contain One Number and One Special Character');
				return FALSE;
			}
		}

        public function validate_image() { //echo FCPATH;
            $config = array(
                        'allowed_types'=>'gif|jpg|png|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg',
                        'upload_path'=> FCPATH.'public/site_content/staff_images/',
                        'max_size'=>200
                            );
            $this->load->library('upload', $config);
			

			
            if (!$this->upload->do_upload('profilePic'))
            {
                $this->form_validation->set_message('validate_image',$this->upload->display_errors());
                
                return false;
            } else {
                //print_R();
                $this->data['image_uploaded_data']= $this->upload->data();
                return true;
                
            }
        }
        
        public function add(){
            $this->load->model('staff_model');
            $arrMessages=array();      
            $hasError=true;      
            if($this->input->post('submit',TRUE))
            {
                
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['staffTypeId'] =   $this->input->post('staffTypeId',TRUE);
				$this->data['arrRecord']['e_code'] =   $this->input->post('e_code',TRUE);
                $this->data['arrRecord']['email'] =   strtolower($this->input->post('email',TRUE));
                //$this->data['arrRecord']['username'] =   strtolower($this->input->post('username',TRUE));
                //$this->data['arrRecord']['password'] =   $this->input->post('password',TRUE);
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['joiningDate'] =   $this->input->post('joiningDate',TRUE);
                
				$this->data['arrRecord']['password']=   mt_rand(100000, 999999);
				$this->data['arrRecord']['username'] = strtolower($this->input->post('firstName',TRUE)).mt_rand(1000, 9999);
				
				
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('email', 'Email','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('staffTypeId', 'Staff Type','required|alpha_numeric|strip_tags');
               // $this->form_validation->set_rules('username', 'Username','required|alpha_numeric|strip_tags');                
                //$this->form_validation->set_rules('password', 'Password','required|alpha_numeric|strip_tags');                
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');
              //  $this->form_validation->set_rules('joiningDate', 'Joining Date','required|alpha_numeric|strip_tags');

                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
                
                
                //print_r($this->input->post('moduleAction',TRUE));
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=$this->data['arrRecord'];
                    $this->data['Data']['password']=($this->data['arrRecord']['password'])?md5($this->data['arrRecord']['password']):md5('staff@2018');
                    $arrErrors=array();
                    if($this->staff_model->email_exist(strtolower($this->data['Data']['email']))){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }
                    if($this->staff_model->username_exist(strtolower($this->data['Data']['username']))){
                        $arrErrors[]=$this->lang->line('usernameExist');
                    }
                    if(count($arrErrors)>0){
                        $this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                        $staffId = $this->staff_model->insert('staffs',$this->data['Data'], 1);
					
						$message = "<b>UserName:-</b> ".$this->data['arrRecord']['username'] ." </br><b>Password:- </b>". $this->data['arrRecord']['password'] ." </br>is your password to Proceed on Ezee Edu. Please change the password after First Login.<br>URL is:- ".SITE_ROOT_URL." ";
						
						if($staffId != 0 && $staffId['code'] ==0  )
						{
							$arrMessages[] = $this->lang->line('staffAdded');
							$hasError=false;
							$config = Array(
								'protocol' => 'smtp',
								'smtp_host' => 'mail.cbsl-india.com',
								'smtp_port' => 587,
								'smtp_user' => 'ezeefileadmin@cbsl-india.com',
								'smtp_pass' => 'Kdcs@08065',
								'mailtype'  => 'html', 
								'charset'   => 'iso-8859-1'
							);
					
							$this->load->library('email', $config);
							$this->email->from('no-reply@cbsl-india.com', 'CBSL-EDUCATION');
							$this->email->to($this->data['arrRecord']['email']);
							
							$this->email->subject('Ezee EDU:Password');
							$this->email->message($message);
							$this->email->set_newline("\r\n");

							$result = $this->email->send();
					
					
							$libraryData = array(
												'registration_id'=>$staffId,
												'name'=>$this->data['arrRecord']['firstName'].' '.$this->data['arrRecord']['middleName'].' '.$this->data['arrRecord']['lastName'],
												'type'=> 2,
												'created'=> 'NOW()',
												'modified'=>'NOW()'
												);
							$this->staff_model->insert('library_member',$libraryData, 1);


							unset($this->data['Data']);unset($this->data['arrRecord']);
							$this->staff_model->addCreateModified=false;
							if($this->input->post('odId',TRUE)){
								foreach($this->input->post('odId',TRUE) as $odId){
									if($odId!=1)
										$this->staff_model->insert('staff_od_map',array('odId'=>$odId,'staffId'=>$staffId));
								}
							}

							$this->data['Data']['name']=$this->data['Data']['firstName'];
							if(!empty($this->data['Data']['middleName']))
								$this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
							if(!empty($this->data['Data']['lastName']))
								$this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];
							
							$this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));

							if(!empty($this->data['image_uploaded_data'])){
								//resize the image with new name
								$imageName=STAFF_IMAGE_NAME_PREFIX.$staffId.$this->data['image_uploaded_data']['file_ext'];
								$this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
								$this->staff_model->update('staffs',array('profilePic'=>$imageName), array('id'=>$staffId));
							}

							if(!empty($this->input->post('goToNext'))){
								redirect('/staff/personal_details/'.$staffId);
							}
						}
						else
						{
							$arrErrors[]=$this->lang->line('errorstaff');
							$arrMessages=$arrErrors;
						}
					}

                }else{
					
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrStaffType']       =$this->staff_model->findAll('SELECT * FROM staff_type WHERE isActive=\'1\'');
            
            $this->data['od']		=$this->staff_model->findAll('SELECT * FROM od WHERE isActive=\'1\' AND id!=1');
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        function resize_staff_uploaded_image($imageName , $arrImageUploadedData){
                $this->load->library('image_lib');

                //$config['image_library'] = 'gd2';
                $config['source_image'] = $arrImageUploadedData['full_path'];
                $config['maintain_ratio'] = FALSE;
                $config['create_thumb'] = FALSE;
                $config['width']    = 200;
                $config['height']   = 200;
                $config['new_image'] = FCPATH.'public/site_content/staff_images/200X200/'.$imageName;
                $this->load->library('image_lib'); 
                $this->image_lib->initialize($config); 
                

                if (!$this->image_lib->resize())
                {
                    //echo $this->image_lib->display_errors();die;
                }
                @unlink($arrImageUploadedData['full_path']);
                
        }

        public function listing($start_limit=0){

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
               
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Staff.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';

                if(!empty($arrFilterSelected['username']))
                    $arrConditions[]    =   'Staff.username LIKE \'%'.$arrFilterSelected['username'].'%\'';

                if(!empty($arrFilterSelected['staffTypeId']))
                $arrConditions[]    =   'staffTypeId =  "'.$arrFilterSelected['staffTypeId'].'" ';

				if(!empty($arrFilterSelected['educationId']))
                $arrConditions[]    =   'educationId =  "'.$arrFilterSelected['educationId'].'" ';

                if(!empty($arrFilterSelected['email']))
                    $arrConditions[]    =   'Staff.email LIKE \'%'.$arrFilterSelected['email'].'%\'';
                
                if(count($arrConditions))
                    $varWhereClause =   ' AND '.implode(' AND ',$arrConditions);
            }
            if($this->userId!=1)
                $varWhereClause .=' AND Staff.id!=1';

            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['firstName'])?$arrFilterSelected['firstName']:'');
            $arrFilters[]  =   array('title'=>'First Name','type'=>'input','options'=>array('name'=>'filters[firstName]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['username'])?$arrFilterSelected['username']:'');
            $arrFilters[]  =   array('title'=>'User Name','type'=>'input','options'=>array('name'=>'filters[username]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['email'])?$arrFilterSelected['email']:'');
            $arrFilters[]  =   array('title'=>'Email','type'=>'input','options'=>array('name'=>'filters[email]','value'=>$selValue));
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT  id,name FROM staff_type ORDER BY name asc');
            $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['staffTypeId'])?$arrFilterSelected['staffTypeId']:'');
            $arrFilters[]  =   array('title'=>'Staff Type','type'=>'dropdown','options'=>array('name'=>'filters[staffTypeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions     =$this->common_model->findAll('SELECT  id,name FROM education where isActive=\'1\' ORDER BY name asc');
            $arrSelectOptions           =   $this->selected_input_options('education',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['educationId'])?$arrFilterSelected['educationId']:'');
            $arrFilters[]  =   array('title'=>'Education','type'=>'dropdown','options'=>array('name'=>'filters[educationId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));


            $this->data['arrFilters']   =   $arrFilters;

             $query="SELECT Staff.*,ST.name staffType FROM staffs Staff 
            INNER JOIN staff_type ST ON ST.id=Staff.staffTypeId
            LEFT JOIN staff_education_details SED ON ST.id=SED.staffId  WHERE 1=1
            ".$varWhereClause." ORDER BY staffTypeId ASC";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;
            $this->data['staffController'] = $this;
              $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
        }

        public function csv_export($start_limit=0){ 
            // file name 
			$arrFilterSelected = unserialize(base64_decode($this->input->get('filters')));

			$arrConditions  =   array();
                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Staff.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';

                if(!empty($arrFilterSelected['username']))
                    $arrConditions[]    =   'Staff.username LIKE \'%'.$arrFilterSelected['username'].'%\'';

                if(!empty($arrFilterSelected['staffTypeId']))
                $arrConditions[]    =   'staffTypeId =  "'.$arrFilterSelected['staffTypeId'].'" ';

				if(!empty($arrFilterSelected['educationId']))
                $arrConditions[]    =   'educationId =  "'.$arrFilterSelected['educationId'].'" ';

                if(!empty($arrFilterSelected['email']))
                    $arrConditions[]    =   'Staff.email LIKE \'%'.$arrFilterSelected['email'].'%\'';
                
                if(count($arrConditions))
                    $varWhereClause =   ' AND '.implode(' AND ',$arrConditions);
				
            $filename = 'staff_data_'.date('Ymd').'.csv'; 
            

            $this->load->model('common_model');
            $query="SELECT Staff.id, Staff.firstName, Staff.middleName, Staff.lastName, Staff.e_code, Staff.gender, Staff.joiningDate, Staff.leavingDate, ST.name staffType, SPD.fatherName, SPD.motherName, SPD.dateOfBirth , SPD.bloodGroup FROM staffs Staff INNER JOIN staff_type ST ON ST.id=Staff.staffTypeId LEFT JOIN staff_personal_details SPD ON Staff.id=SPD.staffId LEFT JOIN staff_education_details SED ON ST.id=SED.staffId  WHERE 1=1 ".$varWhereClause." ORDER BY Staff.id ASC";
			
            $data=$this->common_model->findAll($query);                
           
            header("Content-Description: File Transfer"); 
            header("Content-Disposition: attachment; filename=$filename"); 
            header("Content-Type: application/csv; ");
            // file creation 
            $file = fopen('php://output', 'w');

            $header = array("Staff ID","firstName",'middleName',"lastName","employee Code",
                'gender','joiningDate','leavingDate','staffType','fatherName','motherName','dateOfBirth','bloodGroup'); 

            fputcsv($file, $header);
            foreach ($data as $key=>$line){ 
            fputcsv($file,$line); 
            }
            fclose($file); 
            exit; 
        }
        
        public function view($id){
            $this->load->model('common_model');
            $varWhereClause='';
            if($this->userId!=1)
                $varWhereClause .=' AND Staff.id!=1';
             //reterive the records by using the primary key
            $query="SELECT Staff.*,ST.name staffType FROM staffs Staff
                    INNER JOIN staff_type ST ON ST.id=Staff.staffTypeId
                    WHERE Staff.id=".$id.$varWhereClause;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            
            $this->data['od'] = $this->common_model->findAll('SELECT OD.*,SatffOdMap.odId FROM od OD INNER JOIN staff_od_map SatffOdMap ON OD.id=SatffOdMap.odId AND SatffOdMap.staffId='.$id.'');
            
            unset($this->data['query']);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function edit($id){
            $this->load->model('staff_model');
            $arrMessages=array();      
            $hasError=true; 

            $varWhereClause='';
            if($this->userId!=1)
                $varWhereClause .=' AND id!=1';

            $query="SELECT * FROM staffs WHERE id=".$id.$varWhereClause;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['staffTypeId'] =   $this->input->post('staffTypeId',TRUE);
                $this->data['arrRecord']['email'] =   strtolower($this->input->post('email',TRUE));
                $this->data['arrRecord']['username'] =   strtolower($this->input->post('username',TRUE));
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['joiningDate'] =   $this->input->post('joiningDate',TRUE);
                $this->data['arrRecord']['leavingDate'] =   $this->input->post('leavingDate',TRUE);
				$this->data['arrRecord']['e_code'] =   $this->input->post('e_code',TRUE);

                if(empty($this->data['arrRecord']['leavingDate']))
                    unset($this->data['arrRecord']['leavingDate']);//for mac book

                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('staffTypeId', 'Staff Type','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('email', 'Email','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('username', 'Username','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('joiningDate', 'Joining Date','required|alpha_numeric|strip_tags');
                //$this->form_validation->set_rules('password', 'Password','required|alpha_numeric|strip_tags');
                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
                    

                //print_r($this->input->post('moduleAction',TRUE));
                if ($this->form_validation->run() != FALSE)
                {
                    
                    $this->data['Data']=$this->data['arrRecord'];

                    $this->data['Data']['name']=$this->data['Data']['firstName'];
                    if(!empty($this->data['Data']['middleName']))
                        $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                    if(!empty($this->data['Data']['lastName']))
                        $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];

                    $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));

                    //echo '<pre>';print_r($this->data['Data']);echo '</pre>';
                    $arrErrors=array();
                    if($this->staff_model->email_exist(strtolower($this->data['Data']['email']), $id)){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }
                    if($this->staff_model->username_exist(strtolower($this->data['Data']['username']), $id)){
                        $arrErrors[]=$this->lang->line('usernameExist');
                    }
                    if(count($arrErrors)>0){
                        $this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                       
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('staffUpdated');$hasError=false;

                        //resize the image with new name
                        if($overWriteImage){
                            if(file_exists(FCPATH.'public/site_content/staff_images/200X200/'.$this->data['arrRecord']['profilePic']))
                                unlink(FCPATH.'public/site_content/staff_images/200X200/'.$this->data['arrRecord']['profilePic']);
                            
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$id.$this->data['image_uploaded_data']['file_ext'];
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->data['Data']['profilePic']=$imageName;
                        }
                         
                        
                        $staffId=$this->staff_model->update('staffs',$this->data['Data'], array('id'=>$id));
                        unset($this->data['Data']);
                        
                        $this->staff_model->delete('staff_od_map',array('staffId'=>$id));
                    
                        
                        $this->staff_model->addCreateModified=false;
                        if($this->input->post('odId',TRUE)){
                            foreach($this->input->post('odId',TRUE) as $odId){
                                if($odId!=1 || $id==1)
                                    $this->staff_model->insert('staff_od_map',array('odId'=>$odId,'staffId'=>$id));
                            }
                        }
                        
                        if(!empty($this->input->post('goToNext'))){
                            redirect('/staff/personal_details/'.$id);
                        }
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $varWhereOd=' AND OD.id!=1';
            if($this->userId==1 && $id==1){
                $varWhereOd='';
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['od']		=$this->staff_model->findAll('SELECT OD.*,SatffOdMap.odId FROM od OD LEFT JOIN staff_od_map SatffOdMap ON OD.id=SatffOdMap.odId AND SatffOdMap.staffId='.$id.' WHERE OD.isActive=\'1\''.$varWhereOd);
            $this->data['arrRecord']['staffTypeId']=empty($this->data['arrRecord']['staffTypeId'])?0:$this->data['arrRecord']['staffTypeId'];
            $this->data['arrStaffType']       =$this->staff_model->findAll('SELECT * FROM staff_type WHERE id='.$this->data['arrRecord']['staffTypeId'].' OR isActive=\'1\'');
            
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function personal_details($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();
            $hasError=true;
            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $this->data['states']		=$this->common_model->findAll('SELECT * FROM states State WHERE State.countryId=1 AND State.isActive=\'1\' ORDER BY State.name');
            $query="SELECT * FROM staff_personal_details WHERE staffId=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $arrPersonalDetails=$this->data['arrRecord'];
                
                $this->data['arrRecord']['staffId'] =   $staffId;
                
                $this->data['arrRecord']['fatherFirstName'] =   $this->input->post('fatherFirstName',TRUE);
                $this->data['arrRecord']['fatherMiddleName'] =   $this->input->post('fatherMiddleName',TRUE);
                $this->data['arrRecord']['fatherLastName'] =   $this->input->post('fatherLastName',TRUE);
                $this->data['arrRecord']['motherFirstName'] =   $this->input->post('motherFirstName',TRUE);
                $this->data['arrRecord']['motherMiddleName'] =   $this->input->post('motherMiddleName',TRUE);
                $this->data['arrRecord']['motherLastName'] =   $this->input->post('motherLastName',TRUE);
                $this->data['arrRecord']['mobileNumber'] =   $this->input->post('mobileNumber',TRUE);
                $this->data['arrRecord']['dateOfBirth'] =   $this->input->post('dateOfBirth',TRUE);
                //$this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                unset($this->data['arrRecord']['gender']);
                $this->data['arrRecord']['maritalStatus'] =   $this->input->post('maritalStatus',TRUE);
                $this->data['arrRecord']['height'] =   $this->input->post('height',TRUE);
                $this->data['arrRecord']['weight'] =   $this->input->post('weight',TRUE);
                $this->data['arrRecord']['aadharNo']=   $this->input->post('aadharNo',TRUE);
                $this->data['arrRecord']['bloodGroup'] =   $this->input->post('bloodGroup',TRUE);
                
                
                $this->data['arrRecord']['permanentAddress1'] =   $this->input->post('permanentAddress1',TRUE);
                $this->data['arrRecord']['permanentAddress2'] =   $this->input->post('permanentAddress2',TRUE);
                $this->data['arrRecord']['permanentAddressCountryId'] =   1;
                $this->data['arrRecord']['permanentAddressStateId'] =   (int)$this->input->post('permanentAddressStateId',TRUE);
                $this->data['arrRecord']['permanentAddressDistrictId'] =   (int)$this->input->post('permanentAddressDistrictId',TRUE);
                $this->data['arrRecord']['permanentAddressOtherDistirct'] =   $this->input->post('permanentAddressOtherDistirct',TRUE);
                $this->data['arrRecord']['permanentAddressCountryCode'] =   $this->input->post('permanentAddressCountryCode',TRUE);
                $this->data['arrRecord']['permanentAddressStdCode'] =   $this->input->post('permanentAddressStdCode',TRUE);
                $this->data['arrRecord']['permanentAddressPhoneNumber'] =   $this->input->post('permanentAddressPhoneNumber',TRUE);
                $this->data['arrRecord']['permanentAddressMobileNumber'] =   $this->input->post('permanentAddressMobileNumber',TRUE);
                $this->data['arrRecord']['caSaPa']    =   $this->input->post('caSaPa',TRUE);
                $this->data['arrRecord']['correspondenceAddress1'] =   $this->input->post('correspondenceAddress1',TRUE);
                $this->data['arrRecord']['correspondenceAddress2'] =   $this->input->post('correspondenceAddress2',TRUE);
                $this->data['arrRecord']['correspondanceAddressCountryId'] =   1;
                $this->data['arrRecord']['correspondenceAddressStateId'] =   $this->input->post('correspondenceAddressStateId',TRUE);
                $this->data['arrRecord']['correspondenceAddressDistrictId'] =   $this->input->post('correspondenceAddressDistrictId',TRUE);
                $this->data['arrRecord']['correspondenceAddressOtherDistirct'] =   $this->input->post('correspondenceAddressOtherDistirct',TRUE);
                $this->data['arrRecord']['correspondenceAddressCountryCode'] =   $this->input->post('correspondenceAddressCountryCode',TRUE);
                $this->data['arrRecord']['correspondenceAddressStdCode'] =   $this->input->post('correspondenceAddressStdCode',TRUE);
                $this->data['arrRecord']['correspondenceAddressPhoneNumber'] =   $this->input->post('correspondenceAddressPhoneNumber',TRUE);
                $this->data['arrRecord']['correspondenceAddressMobileNumber'] =   $this->input->post('correspondenceAddressMobileNumber',TRUE);
                if(strtolower($this->data['arrRecord']['correspondenceAddressDistrictId'])=='other')
                    $this->data['arrRecord']['correspondenceAddressDistrictId']=0;
                else
                    $this->data['arrRecord']['correspondenceAddressOtherDistirct']='';
                
              
               
                $this->data['Data']=$this->data['arrRecord'];

                $arrPName=array();
                if(!empty($this->data['Data']['fatherFirstName']))
                    $arrPName[]=$this->data['Data']['fatherFirstName'];
                if(!empty($this->data['Data']['fatherMiddleName']))
                    $arrPName[]=$this->data['Data']['fatherMiddleName'];
                if(!empty($this->data['Data']['fatherLastName']))
                    $arrPName[]=$this->data['Data']['fatherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['fatherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                $arrPName=array();
                if(!empty($this->data['Data']['motherFirstName']))
                    $arrPName[]=$this->data['Data']['motherFirstName'];
                if(!empty($this->data['Data']['motherMiddleName']))
                    $arrPName[]=$this->data['Data']['motherMiddleName'];
                if(!empty($this->data['Data']['motherLastName']))
                    $arrPName[]=$this->data['Data']['motherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['motherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                
                if(empty($arrPersonalDetails)){
                    $staffPersonalDetailId=$this->staff_model->insert('staff_personal_details',$this->data['Data'], 1);
                }else{
                    $staffPersonalDetailId=$this->staff_model->update('staff_personal_details',$this->data['Data'], array('id'=>$arrPersonalDetails['id']));
                }
                
                        if(!empty($this->input->post('goToNext'))){
                    redirect('/staff/education_details/'.$staffId);
                }
                
                $arrMessages[]     =$this->lang->line('staffPerosnalDetailUpdated');$hasError=false;
                        
                    
            }
            $this->load->model('city_model');
            
                
            if(isset($this->data['arrRecord']['permanentAddressStateId']) && $this->data['arrRecord']['permanentAddressStateId']>0){
		
            
                $this->data['permanentAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['permanentAddressStateId']);
            }
            
            
            if(isset($this->data['arrRecord']['correspondenceAddressStateId']) && $this->data['arrRecord']['correspondenceAddressStateId']>0){
                $this->data['correspondenceAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['correspondenceAddressStateId']);
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            
        }
        
        public function education_details($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();
            $hasError=true;
            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $arrStaffEducation=$this->input->post('staffEducationId',TRUE);
                $arrEducationId=$this->input->post('educationId',TRUE);
                $arrEducationMediumId=$this->input->post('educationMediumId',TRUE);
                $arrEducationSpecialization=$this->input->post('educationSpecialization',TRUE);
                $arrEducationUniversity=$this->input->post('educationUniversity',TRUE);
                $arrFlow=$this->input->post('flow',TRUE);
                $arrPassingYear=$this->input->post('passingYear',TRUE);
                if(!empty($arrEducationId)){
                    for($i=0;$i<count($arrEducationId);$i++){
                        if($arrEducationId[$i]>0 || $arrStaffEducation[$i]>0){
                            $this->data['Data']['staffId']=$staffId;
                            $this->data['Data']['educationId']=$arrEducationId[$i];
                            $this->data['Data']['educationMediumId']=$arrEducationMediumId[$i];
                            $this->data['Data']['educationSpecialization']=$arrEducationSpecialization[$i];
                            $this->data['Data']['educationUniversity']=$arrEducationUniversity[$i];
                            $this->data['Data']['passingYear']=$arrPassingYear[$i];
                            $this->data['Data']['flow']=$arrFlow[$i];
                            $this->data['Data']['isActive']='1';
                            
                            if($arrStaffEducation[$i]==0){
                                $staffEducationDetailId=$this->staff_model->insert('staff_education_details',$this->data['Data'], 1);
                            }else{
                                $staffEducationDetailId=$this->staff_model->update('staff_education_details',$this->data['Data'], array('id'=>$arrStaffEducation[$i]));
                            }
                                
                        }
                    }
                    
                    
                }
                
                $this->staff_model->delete('staff_subject_specialization',array('staffId'=>$staffId));
                    
                        
                $this->staff_model->addCreateModified=false;
                if($this->input->post('subjectId',TRUE)){
                    foreach($this->input->post('subjectId',TRUE) as $subjectId){
                        $this->staff_model->insert('staff_subject_specialization',array('subjectId'=>$subjectId,'staffId'=>$staffId));
                    }
                }
                
                        if(!empty($this->input->post('goToNext'))){
                    redirect('/staff/work_experiences/'.$staffId);
                }

                $arrMessages[]     =$this->lang->line('staffEducationDetailUpdated');$hasError=false;
                
            }
            
           $query="SELECT StaffEducationDetails.*,Education.educationCategoryId FROM education_category EducationCategory
                    INNER JOIN education Education ON EducationCategory.id=Education.educationCategoryId and Education.isActive='1'
                    INNER JOIN staff_education_details StaffEducationDetails ON StaffEducationDetails.educationId=Education.id AND StaffEducationDetails.staffId=$staffId
                    INNER JOIN education_medium EducationMedium ON EducationMedium.id=StaffEducationDetails.educationMediumId
                    where EducationCategory.isActive='1'
                    ORDER BY EducationCategory.flow
                    ";
          
            $arrStaffEducationData=array();
            $arrData=$this->staff_model->findAll($query);
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $arrStaffEducationData[$arrData[$i]['educationCategoryId']][]=$arrData[$i];
                }
            }
            //pr($arrStaffEducationData);die;
            $this->data['arrStaffEducationData']		=$arrStaffEducationData;
            
            $this->data['passingYears']		=$this->get_passing_years();
            
            $this->data['educationMedium']		=$this->staff_model->findAll('SELECT * FROM education_medium');
            $this->data['educationCategory']		=$this->staff_model->findAll('SELECT * FROM education_category where isActive = \'1\'  ORDER BY flow');
            
            $arrData=$this->staff_model->findAll('SELECT * FROM education where isActive = \'1\'  ORDER BY educationCategoryId');
            $arrEducations=array();
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $arrEducations[$arrData[$i]['educationCategoryId']][]=$arrData[$i];
                }
            }
            $this->data['arrEducations']		=$arrEducations;
			
			
            $this->data['subjects'] = $this->staff_model->findAll('SELECT Subject.*,StaffSubjectSpecialization.subjectId FROM subjects Subject LEFT JOIN staff_subject_specialization StaffSubjectSpecialization ON Subject.id=StaffSubjectSpecialization.subjectId AND StaffSubjectSpecialization.staffId='.$staffId.' where Subject.isActive=\'1\' ');
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            
        }
        
        private function get_passing_years(){
            $to=date('Y')+5;
            $arrYears=array();
            for($i=1940; $i<$to; $i++)
                $arrYears[]=$i;
            
            return $arrYears;
        }
        
        public function work_experiences($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->input->post('submit',TRUE))
            {
                $arrStaffWorkExpId=$this->input->post('staffWorkExpId',TRUE);
                $arrEmployerName=$this->input->post('employerName',TRUE);
                $arrDesignation=$this->input->post('designation',TRUE);
                
                $arrMonthFrom=$this->input->post('monthFrom',TRUE);
                $arrYearFrom=$this->input->post('yearFrom',TRUE);
                $arrMonthTo=$this->input->post('monthTo',TRUE);
                $arrYearTo=$this->input->post('yearTo',TRUE);
                
                $arrJobProfile=$this->input->post('jobProfile',TRUE);
                $arrFlow=$this->input->post('flow',TRUE);
                //pr($arrEmployerName);
                if(!empty($arrEmployerName)){
                    for($i=0;$i<count($arrEmployerName);$i++){
                        $arrEmployerName[$i]=trim($arrEmployerName[$i]);
                        if(!empty($arrEmployerName[$i]) || $arrStaffWorkExpId[$i]>0){
                            $this->data['Data']['staffId']=$staffId;
                            $this->data['Data']['employerName']=$arrEmployerName[$i];
                            $this->data['Data']['designation']=$arrDesignation[$i];
                            $this->data['Data']['monthFrom']=$arrMonthFrom[$i];
                            $this->data['Data']['yearFrom']=$arrYearFrom[$i];
                            
                            $this->data['Data']['monthTo']=$arrMonthTo[$i];
                            if(strtolower($arrYearTo[$i])=='present'){
                                $this->data['Data']['isPresentEmployer']='1';
                            }else{
                                $this->data['Data']['isPresentEmployer']='0';
                                $this->data['Data']['yearTo']=$arrYearTo[$i];
                            }
                            
                            
                            $this->data['Data']['jobProfile']=$arrJobProfile[$i];
                            $this->data['Data']['flow']=$arrFlow[$i];
                            $this->data['Data']['isActive']='1';
                            
                            if($arrStaffWorkExpId[$i]==0){
                                $staffWorkExpDetailId=$this->staff_model->insert('staff_work_experiences',$this->data['Data'], 1);
                            }else{
                                $staffWorkExpDetailId=$this->staff_model->update('staff_work_experiences',$this->data['Data'], array('id'=>$arrStaffWorkExpId[$i]));
                            }
                                
                        }
                    }
                    
                    
                }

                $arrMessages[]     =$this->lang->line('staffWorkExpDetailUpdated');$hasError=false;
                
            }
            
            
            $query="SELECT * FROM staff_work_experiences Where staffId=$staffId ORDER BY flow";
            $this->data['arrRecords']		=$this->staff_model->findAll($query);
            
            $to=date('Y');
            $arrYears=array();
            $arrYears[]='Present';
            for($i=$to; $i>=1970; $i--)
                $arrYears[]=$i;
            
            //pr($arrYears);die;
            $this->data['arrYears']		=$arrYears;
            $this->data['arrMonths']		=array('01'=>'Jan','02'=>'Feb','03'=>'Mar',
                                                        '04'=>'Apr','05'=>'May','06'=>'Jun',
                                                        '07'=>'Jul','08'=>'Aug','09'=>'Sep',
                                                        '10'=>'Oct','11'=>'Nov','12'=>'Dec');

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

    public function getClassSchedule($staffId,$weekday=''){            
        $currentYear = date('Y');
        $nextYear = $currentYear+1;
        $acedemicSession = $currentYear.'-'.$nextYear;
            if(!empty($staffId))
            {
              $query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,
              CONCAT(Class.name,\'-\',ClassSection.name) classSectionName,AY.name acedemicYearName 
              FROM lecture_time_table LTT
                        INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                        INNER JOIN classes Class ON Class.id=LTT.classId
                        INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                        INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id ';
                $query .= ' WHERE AY.name="'.$acedemicSession.'" AND LTT.staffId='.$staffId.'';  
                if(!empty($weekday)){
                    $query .= ' AND weekDay = '.$weekday.' ';
                } 
                
                $query .= ' ORDER BY LTI.startTime ASC';
                $arrTimeTableData       =   $this->common_model->findAll($query);
                return $arrTimeTableData;
                
            }
        }

        public function getTeacherCourse($staffId){            
        $currentYear = date('Y');
        $nextYear = $currentYear+1;
        $acedemicSession = $currentYear.'-'.$nextYear;
            if(!empty($staffId))
            {
              $query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,
              CONCAT(Class.name,\'-\',ClassSection.name) classSectionName,AY.name acedemicYearName 
              FROM lecture_time_table LTT
                        INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                        INNER JOIN classes Class ON Class.id=LTT.classId
                        INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                        INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id ';
                //$query .= ' WHERE AY.name="'.$acedemicSession.'" AND LTT.staffId='.$staffId.'';  
                $query .= ' WHERE LTT.staffId='.$staffId.'';  
                
                $query .= '  ORDER BY LTI.startTime ASC ';
                $arrTimeTableData       =   $this->common_model->findAll($query);
                return $arrTimeTableData;
                
            }
        }

        
        public function update_profile(){
            $arrSessionData=$this->session->userdata($this->sessionName);
            $id = $arrSessionData['userId'];
           // echo"<pre/>"; print_r($id); die;
            $this->load->model('staff_model');
            $arrMessages=array();      
            $hasError=true; 

            $varWhereClause='';
            if($this->userId!=1)
                $varWhereClause .=' AND id!=1';

            $query="SELECT * FROM staffs WHERE id=".$id.$varWhereClause;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['email'] =   strtolower($this->input->post('email',TRUE));
                
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('email', 'Email','required|alpha_numeric|strip_tags');
                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
                    

                //print_r($this->input->post('moduleAction',TRUE));
                if ($this->form_validation->run() != FALSE)
                {
                    
                    $this->data['Data']=$this->data['arrRecord'];

                    $this->data['Data']['name']=$this->data['Data']['firstName'];
                    if(!empty($this->data['Data']['middleName']))
                        $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                    if(!empty($this->data['Data']['lastName']))
                        $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];

                    $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));

                    //echo '<pre>';print_r($this->data['Data']);echo '</pre>';
                    $arrErrors=array();
                    if($this->staff_model->email_exist(strtolower($this->data['Data']['email']), $id)){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }
                   
                    if(count($arrErrors)>0){
                        $this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                       
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('staffUpdated');$hasError=false;

                        //resize the image with new name
                        if($overWriteImage){
                            if(file_exists(FCPATH.'public/site_content/staff_images/200X200/'.$this->data['arrRecord']['profilePic']))
                                unlink(FCPATH.'public/site_content/staff_images/200X200/'.$this->data['arrRecord']['profilePic']);
                            
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$id.$this->data['image_uploaded_data']['file_ext'];
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->data['Data']['profilePic']=$imageName;
                        }

                        
                        $staffId=$this->staff_model->update('staffs',$this->data['Data'], array('id'=>$id));
                        unset($this->data['Data']);                       
                    
                       
                        
                        if(!empty($this->input->post('goToNext'))){
                            redirect('/staff/update_personal_details/'.$id);
                        }
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $varWhereOd=' AND OD.id!=1';
            if($this->userId==1 && $id==1){
                $varWhereOd='';
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['od']       =$this->staff_model->findAll('SELECT OD.*,SatffOdMap.odId FROM od OD LEFT JOIN staff_od_map SatffOdMap ON OD.id=SatffOdMap.odId AND SatffOdMap.staffId='.$id.' WHERE OD.isActive=\'1\''.$varWhereOd);
            $this->data['arrRecord']['staffTypeId']=empty($this->data['arrRecord']['staffTypeId'])?0:$this->data['arrRecord']['staffTypeId'];
            $this->data['arrStaffType']       =$this->staff_model->findAll('SELECT * FROM staff_type WHERE id='.$this->data['arrRecord']['staffTypeId'].' OR isActive=\'1\'');
            
            //echo '<pre>';print_r($this->data['modules']);die;     
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        

    
          public function update_personal_details($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();
            $hasError=true;
            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $this->data['states']       =$this->common_model->findAll('SELECT * FROM states State WHERE State.countryId=1 AND State.isActive=\'1\' ORDER BY State.name');
            $query="SELECT * FROM staff_personal_details WHERE staffId=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $arrPersonalDetails=$this->data['arrRecord'];
                
                $this->data['arrRecord']['staffId'] =   $staffId;
                
                $this->data['arrRecord']['fatherFirstName'] =   $this->input->post('fatherFirstName',TRUE);
                $this->data['arrRecord']['fatherMiddleName'] =   $this->input->post('fatherMiddleName',TRUE);
                $this->data['arrRecord']['fatherLastName'] =   $this->input->post('fatherLastName',TRUE);
                $this->data['arrRecord']['motherFirstName'] =   $this->input->post('motherFirstName',TRUE);
                $this->data['arrRecord']['motherMiddleName'] =   $this->input->post('motherMiddleName',TRUE);
                $this->data['arrRecord']['motherLastName'] =   $this->input->post('motherLastName',TRUE);
                $this->data['arrRecord']['mobileNumber'] =   $this->input->post('mobileNumber',TRUE);
                $this->data['arrRecord']['dateOfBirth'] =   $this->input->post('dateOfBirth',TRUE);
                //$this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                unset($this->data['arrRecord']['gender']);
                $this->data['arrRecord']['maritalStatus'] =   $this->input->post('maritalStatus',TRUE);
                $this->data['arrRecord']['height'] =   $this->input->post('height',TRUE);
                $this->data['arrRecord']['weight'] =   $this->input->post('weight',TRUE);
                $this->data['arrRecord']['aadharNo']=   $this->input->post('aadharNo',TRUE);
                $this->data['arrRecord']['bloodGroup'] =   $this->input->post('bloodGroup',TRUE);
                
                
                $this->data['arrRecord']['permanentAddress1'] =   $this->input->post('permanentAddress1',TRUE);
                $this->data['arrRecord']['permanentAddress2'] =   $this->input->post('permanentAddress2',TRUE);
                $this->data['arrRecord']['permanentAddressCountryId'] =   1;
                $this->data['arrRecord']['permanentAddressStateId'] =   (int)$this->input->post('permanentAddressStateId',TRUE);
                $this->data['arrRecord']['permanentAddressDistrictId'] =   (int)$this->input->post('permanentAddressDistrictId',TRUE);
                $this->data['arrRecord']['permanentAddressOtherDistirct'] =   $this->input->post('permanentAddressOtherDistirct',TRUE);
                $this->data['arrRecord']['permanentAddressCountryCode'] =   $this->input->post('permanentAddressCountryCode',TRUE);
                $this->data['arrRecord']['permanentAddressStdCode'] =   $this->input->post('permanentAddressStdCode',TRUE);
                $this->data['arrRecord']['permanentAddressPhoneNumber'] =   $this->input->post('permanentAddressPhoneNumber',TRUE);
                $this->data['arrRecord']['permanentAddressMobileNumber'] =   $this->input->post('permanentAddressMobileNumber',TRUE);
                

                if($this->input->post('caSaPa',TRUE))
                {
                    $this->data['arrRecord']['caSaPa']    =   '1';
                    $this->data['arrRecord']['correspondenceAddress1'] =   '';
                    $this->data['arrRecord']['correspondenceAddress2'] =   '';
                    $this->data['arrRecord']['correspondanceAddressCountryId'] =   0;
                    $this->data['arrRecord']['correspondenceAddressStateId'] =   0;
                    $this->data['arrRecord']['correspondenceAddressDistrictId'] =   0;
                    $this->data['arrRecord']['correspondenceAddressOtherDistirct'] =   '';
                    $this->data['arrRecord']['correspondenceAddressCountryCode'] =   '';
                    $this->data['arrRecord']['correspondenceAddressStdCode'] =   '';
                    $this->data['arrRecord']['correspondenceAddressPhoneNumber'] =   '';
                    $this->data['arrRecord']['correspondenceAddressMobileNumber'] =   '';
                }
                else
                {
                    $this->data['arrRecord']['caSaPa']    =   '0';
                    $this->data['arrRecord']['correspondenceAddress1'] =   $this->input->post('correspondenceAddress1',TRUE);
                    $this->data['arrRecord']['correspondenceAddress2'] =   $this->input->post('correspondenceAddress2',TRUE);
                    $this->data['arrRecord']['correspondanceAddressCountryId'] =   1;
                    $this->data['arrRecord']['correspondenceAddressStateId'] =   $this->input->post('correspondenceAddressStateId',TRUE);
                    $this->data['arrRecord']['correspondenceAddressDistrictId'] =   $this->input->post('correspondenceAddressDistrictId',TRUE);
                    $this->data['arrRecord']['correspondenceAddressOtherDistirct'] =   $this->input->post('correspondenceAddressOtherDistirct',TRUE);
                    $this->data['arrRecord']['correspondenceAddressCountryCode'] =   $this->input->post('correspondenceAddressCountryCode',TRUE);
                    $this->data['arrRecord']['correspondenceAddressStdCode'] =   $this->input->post('correspondenceAddressStdCode',TRUE);
                    $this->data['arrRecord']['correspondenceAddressPhoneNumber'] =   $this->input->post('correspondenceAddressPhoneNumber',TRUE);
                    $this->data['arrRecord']['correspondenceAddressMobileNumber'] =   $this->input->post('correspondenceAddressMobileNumber',TRUE);
                    if(strtolower($this->data['arrRecord']['correspondenceAddressDistrictId'])=='other')
                        $this->data['arrRecord']['correspondenceAddressDistrictId']=0;
                    else
                        $this->data['arrRecord']['correspondenceAddressOtherDistirct']='';
                
                }
                
                $this->data['Data']=$this->data['arrRecord'];

                $arrPName=array();
                if(!empty($this->data['Data']['fatherFirstName']))
                    $arrPName[]=$this->data['Data']['fatherFirstName'];
                if(!empty($this->data['Data']['fatherMiddleName']))
                    $arrPName[]=$this->data['Data']['fatherMiddleName'];
                if(!empty($this->data['Data']['fatherLastName']))
                    $arrPName[]=$this->data['Data']['fatherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['fatherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                $arrPName=array();
                if(!empty($this->data['Data']['motherFirstName']))
                    $arrPName[]=$this->data['Data']['motherFirstName'];
                if(!empty($this->data['Data']['motherMiddleName']))
                    $arrPName[]=$this->data['Data']['motherMiddleName'];
                if(!empty($this->data['Data']['motherLastName']))
                    $arrPName[]=$this->data['Data']['motherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['motherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                
                if(empty($arrPersonalDetails)){
                    $staffPersonalDetailId=$this->staff_model->insert('staff_personal_details',$this->data['Data'], 1);
                }else{
                    $staffPersonalDetailId=$this->staff_model->update('staff_personal_details',$this->data['Data'], array('id'=>$arrPersonalDetails['id']));
                }
                
                        if(!empty($this->input->post('goToNext'))){
                    redirect('/staff/update_education_details/'.$staffId);
                }
                
                $arrMessages[]     =$this->lang->line('staffPerosnalDetailUpdated');$hasError=false;
                        
                    
            }
            $this->load->model('city_model');
            
                
            
            if(isset($this->data['arrRecord']['permanentAddressStateId']) && $this->data['arrRecord']['permanentAddressStateId']>0){
                $this->data['permanentAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['permanentAddressStateId']);
            }
            
            
            if(isset($this->data['arrRecord']['correspondenceAddressStateId']) && $this->data['arrRecord']['correspondenceAddressStateId']>0){
                $this->data['correspondenceAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['correspondenceAddressStateId']);
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            
        }

     
        public function update_education_details($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();
            $hasError=true;
            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            if($this->input->post('submit',TRUE) || $this->input->post('goToNext',TRUE))
            {
                $arrStaffEducation=$this->input->post('staffEducationId',TRUE);
                $arrEducationId=$this->input->post('educationId',TRUE);
                $arrEducationMediumId=$this->input->post('educationMediumId',TRUE);
                $arrEducationSpecialization=$this->input->post('educationSpecialization',TRUE);
                $arrEducationUniversity=$this->input->post('educationUniversity',TRUE);
                $arrFlow=$this->input->post('flow',TRUE);
                $arrPassingYear=$this->input->post('passingYear',TRUE);
                if(!empty($arrEducationId)){
                    for($i=0;$i<count($arrEducationId);$i++){
                        if($arrEducationId[$i]>0 || $arrStaffEducation[$i]>0){
                            $this->data['Data']['staffId']=$staffId;
                            $this->data['Data']['educationId']=$arrEducationId[$i];
                            $this->data['Data']['educationMediumId']=$arrEducationMediumId[$i];
                            $this->data['Data']['educationSpecialization']=$arrEducationSpecialization[$i];
                            $this->data['Data']['educationUniversity']=$arrEducationUniversity[$i];
                            $this->data['Data']['passingYear']=$arrPassingYear[$i];
                            $this->data['Data']['flow']=$arrFlow[$i];
                            $this->data['Data']['isActive']='1';
                            
                            if($arrStaffEducation[$i]==0){
                                $staffEducationDetailId=$this->staff_model->insert('staff_education_details',$this->data['Data'], 1);
                            }else{
                                $staffEducationDetailId=$this->staff_model->update('staff_education_details',$this->data['Data'], array('id'=>$arrStaffEducation[$i]));
                            }
                                
                        }
                    }
                    
                    
                }
                
                $this->staff_model->delete('staff_subject_specialization',array('staffId'=>$staffId));
                    
                        
                $this->staff_model->addCreateModified=false;
                if($this->input->post('subjectId',TRUE)){
                    foreach($this->input->post('subjectId',TRUE) as $subjectId){
                        $this->staff_model->insert('staff_subject_specialization',array('subjectId'=>$subjectId,'staffId'=>$staffId));
                    }
                }
                
                        if(!empty($this->input->post('goToNext'))){
                    redirect('/staff/update_work_experiences/'.$staffId);
                }

                $arrMessages[]     =$this->lang->line('staffEducationDetailUpdated');$hasError=false;
                
            }
            
            $query="SELECT StaffEducationDetails.*,Education.educationCategoryId FROM education_category EducationCategory
                    INNER JOIN education Education ON EducationCategory.id=Education.educationCategoryId
                    INNER JOIN staff_education_details StaffEducationDetails ON StaffEducationDetails.educationId=Education.id AND StaffEducationDetails.staffId=$staffId
                    INNER JOIN education_medium EducationMedium ON EducationMedium.id=StaffEducationDetails.educationMediumId
                    
                    ORDER BY EducationCategory.flow
                    ";
            
            $arrStaffEducationData=array();
            $arrData=$this->staff_model->findAll($query);
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $arrStaffEducationData[$arrData[$i]['educationCategoryId']][]=$arrData[$i];
                }
            }
            //pr($arrStaffEducationData);die;
            $this->data['arrStaffEducationData']        =$arrStaffEducationData;
            
            $this->data['passingYears']     =$this->get_passing_years();
            
            $this->data['educationMedium']      =$this->staff_model->findAll('SELECT * FROM education_medium');
            $this->data['educationCategory'] = $this->staff_model->findAll('SELECT * FROM education_category ORDER BY flow');
            
            $arrData=$this->staff_model->findAll('SELECT * FROM education ORDER BY educationCategoryId');
            $arrEducations=array();
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $arrEducations[$arrData[$i]['educationCategoryId']][]=$arrData[$i];
                }
            }
            $this->data['arrEducations']        =$arrEducations;
            $this->data['subjects']     =$this->staff_model->findAll('SELECT Subject.*,StaffSubjectSpecialization.subjectId FROM subjects Subject LEFT JOIN staff_subject_specialization StaffSubjectSpecialization ON Subject.id=StaffSubjectSpecialization.subjectId AND StaffSubjectSpecialization.staffId='.$staffId.'');
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            
        }



        public function update_work_experiences($staffId){
            $this->load->model('staff_model');
            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT * FROM staffs WHERE id=".$staffId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->staff_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->input->post('submit',TRUE))
            {
                $arrStaffWorkExpId=$this->input->post('staffWorkExpId',TRUE);
                $arrEmployerName=$this->input->post('employerName',TRUE);
                $arrDesignation=$this->input->post('designation',TRUE);
                
                $arrMonthFrom=$this->input->post('monthFrom',TRUE);
                $arrYearFrom=$this->input->post('yearFrom',TRUE);
                $arrMonthTo=$this->input->post('monthTo',TRUE);
                $arrYearTo=$this->input->post('yearTo',TRUE);
                
                $arrJobProfile=$this->input->post('jobProfile',TRUE);
                $arrFlow=$this->input->post('flow',TRUE);
                //pr($arrEmployerName);
                if(!empty($arrEmployerName)){
                    for($i=0;$i<count($arrEmployerName);$i++){
                        $arrEmployerName[$i]=trim($arrEmployerName[$i]);
                        if(!empty($arrEmployerName[$i]) || $arrStaffWorkExpId[$i]>0){
                            $this->data['Data']['staffId']=$staffId;
                            $this->data['Data']['employerName']=$arrEmployerName[$i];
                            $this->data['Data']['designation']=$arrDesignation[$i];
                            $this->data['Data']['monthFrom']=$arrMonthFrom[$i];
                            $this->data['Data']['yearFrom']=$arrYearFrom[$i];
                            
                            $this->data['Data']['monthTo']=$arrMonthTo[$i];
                            if(strtolower($arrYearTo[$i])=='present'){
                                $this->data['Data']['isPresentEmployer']='1';
                            }else{
                                $this->data['Data']['isPresentEmployer']='0';
                                $this->data['Data']['yearTo']=$arrYearTo[$i];
                            }
                            
                            
                            $this->data['Data']['jobProfile']=$arrJobProfile[$i];
                            $this->data['Data']['flow']=$arrFlow[$i];
                            $this->data['Data']['isActive']='1';
                            
                            if($arrStaffWorkExpId[$i]==0){
                                $staffWorkExpDetailId=$this->staff_model->insert('staff_work_experiences',$this->data['Data'], 1);
                            }else{
                                $staffWorkExpDetailId=$this->staff_model->update('staff_work_experiences',$this->data['Data'], array('id'=>$arrStaffWorkExpId[$i]));
                            }
                                
                        }
                    }
                    
                    
                }

                $arrMessages[]     = 'Profile details has been updated.';
                $hasError=false;
                
            }
            
            
            $query="SELECT * FROM staff_work_experiences Where staffId=$staffId ORDER BY flow";
            $this->data['arrRecords']       =$this->staff_model->findAll($query);
            
            $to=date('Y');
            $arrYears=array();
            $arrYears[]='Present';
            for($i=$to; $i>=1970; $i--)
                $arrYears[]=$i;
            
            //pr($arrYears);die;
            $this->data['arrYears']     =$arrYears;
            $this->data['arrMonths']        =array('01'=>'Jan','02'=>'Feb','03'=>'Mar',
                                                        '04'=>'Apr','05'=>'May','06'=>'Jun',
                                                        '07'=>'Jul','08'=>'Aug','09'=>'Sep',
                                                        '10'=>'Oct','11'=>'Nov','12'=>'Dec');

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

    public function phptext($text,$textColor,$backgroundColor='',$fontSize,$imgWidth,$imgHeight,$dir,$fileName)
    {
        /* settings */
        $font = FCPATH.'public/new_theme_gen/assets/fonts/monofont.ttf';/* font */
        $textColor=$this->hexToRGB($textColor); 
        
        $im = imagecreatetruecolor($imgWidth, $imgHeight);  
        $textColor = imagecolorallocate($im, $textColor['r'],$textColor['g'],$textColor['b']);  
        
        if($backgroundColor==''){/*select random color*/
            $colorCode=array('#56aad8', '#61c4a8', '#d3ab92');
            $backgroundColor = $this->hexToRGB($colorCode[rand(0, count($colorCode)-1)]);
            $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
        }else{/*select background color as provided*/
            $backgroundColor = $this->hexToRGB($backgroundColor);
            $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
        }
        
        imagefill($im,0,0,$backgroundColor);    
        list($x, $y) = $this->ImageTTFCenter($im, $text, $font, $fontSize); 
        imagettftext($im, $fontSize, 0, $x, $y, $textColor, $font, $text);
        if(imagejpeg($im,$dir.$fileName,90)){/*save image as JPG*/
            return json_encode(array('status'=>TRUE,'image'=>$dir.$fileName));
        imagedestroy($im);  
        }
    }   
    
    public function phpcaptcha($textColor,$backgroundColor,$imgWidth,$imgHeight,$noiceLines=0,$noiceDots=0,$noiceColor='#162453')
    {   
        /* Settings */
        $text=$this->random();
        $font = FCPATH.'public/new_theme_gen/assets/fonts/monofont.ttf';/* font */
        $textColor=$this->hexToRGB($textColor); 
        $fontSize = $imgHeight * 0.75;
        
        $im = imagecreatetruecolor($imgWidth, $imgHeight);  
        $textColor = imagecolorallocate($im, $textColor['r'],$textColor['g'],$textColor['b']);          
        
        $backgroundColor = $this->hexToRGB($backgroundColor);
        $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
                
        /* generating lines randomly in background of image */
        if($noiceLines>0){
        $noiceColor=$this->hexToRGB($noiceColor);   
        $noiceColor = imagecolorallocate($im, $noiceColor['r'],$noiceColor['g'],$noiceColor['b']);
        for( $i=0; $i<$noiceLines; $i++ ) {             
            imageline($im, mt_rand(0,$imgWidth), mt_rand(0,$imgHeight),
            mt_rand(0,$imgWidth), mt_rand(0,$imgHeight), $noiceColor);
        }}              
                
        if($noiceDots>0){/* generating the dots randomly in background */
        for( $i=0; $i<$noiceDots; $i++ ) {
            imagefilledellipse($im, mt_rand(0,$imgWidth),
            mt_rand(0,$imgHeight), 3, 3, $textColor);
        }}  

        $im = imagecreatetruecolor($imgWidth, $imgHeight);

        // sets background to red
        $red = imagecolorallocate($im, 255,255,255);
    
        
        imagefill($im,0,0,$red);    
        list($x, $y) = $this->ImageTTFCenter($im, $text, $font, $fontSize); 
        imagettftext($im, $fontSize, 0, $x, $y, $textColor, $font, $text);      

        imagejpeg($im,NULL,90);/* Showing image */
        header('Content-Type: image/jpeg');/* defining the image type to be shown in browser widow */
        imagedestroy($im);/* Destroying image instance */
        
        $_SESSION['captcha_code'] = $text;/* set random text in session for captcha validation*/
        
    }
    
    /*for random string*/
    protected function random($characters=6,$letters = '23456789bcdfghjkmnpqrstvwxyz'){
        $str='';
        for ($i=0; $i<$characters; $i++) { 
            $str .= substr($letters, mt_rand(0, strlen($letters)-1), 1);
        }
        return $str;
    }   
    
    /*function to convert hex value to rgb array*/
    protected function hexToRGB($colour)
    {
            if ( $colour[0] == '#' ) {
                    $colour = substr( $colour, 1 );
            }
            if ( strlen( $colour ) == 6 ) {
                    list( $r, $g, $b ) = array( $colour[0] . $colour[1], $colour[2] . $colour[3], $colour[4] . $colour[5] );
            } elseif ( strlen( $colour ) == 3 ) {
                    list( $r, $g, $b ) = array( $colour[0] . $colour[0], $colour[1] . $colour[1], $colour[2] . $colour[2] );
            } else {
                    return false;
            }
            $r = hexdec( $r );
            $g = hexdec( $g );
            $b = hexdec( $b );
            return array( 'r' => $r, 'g' => $g, 'b' => $b );
    }       
        
    /*function to get center position on image*/
    protected function ImageTTFCenter($image, $text, $font, $size, $angle = 8) 
    {
        $xi = imagesx($image);
        $yi = imagesy($image);
        $box = imagettfbbox($size, $angle, $font, $text);
        $xr = abs(max($box[2], $box[4]));
        $yr = abs(max($box[5], $box[7]));
        $x = intval(($xi - $xr) / 2);
        $y = intval(($yi + $yr) / 2);
        return array($x, $y);   
    }

    public function get_captcha(){
       
    } 
     public function my_captcha(){
        $this->load->helper('captcha');
       // Captcha configuration
        $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'font_path'     => 'system/fonts/texb.ttf',
            'img_width'     => '200',
            'img_height'    => 50,
            'word_length'   => 5,
            'font_size'     => 20
        );
       $captcha = create_captcha($config);        
        // Unset previous captcha and set new captcha word
        $this->session->unset_userdata('umsCaptcha');
        $this->session->set_userdata('umsCaptcha',$captcha['word']); 
        return $captcha;
       // print_r($captcha);die;       
        // Display captcha image
        //return $captcha['image'];
    } 

    public function send_login_otp(){
	
       $this->load->model('staff_model');
        $data  =  $this->get_login_user_detail();

					
        if(!empty($data)){
            $sessData = $this->session->all_userdata();
			
            $userId = $sessData['User']['userId'];
            $userType = $sessData['User']['userType'];
            $name = $data['name'];
            $email = $data['email'];
            $mobileNumber = $data['mobileNumber'];
           // $login_otp = 2571;
			 $login_otp = rand(1111,9999);
			
		
            if($userType=='1'){
            //staff

                $id  = $this->staff_model->update('staffs',array('login_otp'=>$login_otp), array('id'=>$userId));
               
            }else if($userType=='2'){
                //student
               $id  = $this->staff_model->update('students',array('login_otp'=>$login_otp), array('id'=>$userId));
               
            }else if($userType=='3'){
                //parent
                 $id  = $this->staff_model->update('parents',array('login_otp'=>$login_otp), array('id'=>$userId));
            }

            $message = "[$login_otp] is your one time password to
                    Proceed on Ezee Edu
                    It is valid for 10 minutes.
                    You required to complete the login process by entering OTP";
					 
							$config = Array(
					'protocol' => 'smtp',
					'smtp_host' => 'mail.cbsl-india.com',
					'smtp_port' => 587,
					'smtp_user' => 'ezeefileadmin@cbsl-india.com',
					'smtp_pass' => 'Kdcs@08065',
					'mailtype'  => 'html', 
					'charset'   => 'iso-8859-1'
				);
				
				$this->load->library('email', $config);
				$this->email->from('no-reply@cbsl-india.com', 'CBSL-EDUCATION');
				$this->email->to($email);
				
				$this->email->subject('Ezee EDU:Login OPT');
				$this->email->message($message);
				$this->email->set_newline("\r\n");

				$result = $this->email->send();



		
	
            // mail($email, 'Ezee EDU:Login OPT', $message); 
            // mail('uchandra1@gmail.com', 'Ezee EDU:Login OPT', $message); 
            // mail('soft.qa1@cbsl-india.com', 'Ezee EDU:Login OPT', $message); 
			//mail('himanshu3335@gmail.com', 'Ezee EDU:Login OPT', $message); 
            // mail('web@cbsl-india.com', 'Ezee EDU:Login OPT', $message);     
      }

    }
    public function get_login_user_detail()
    {
        $sessData = $this->session->all_userdata();
        $userId = $sessData['User']['userId'];
        $userType = $sessData['User']['userType'];
        if($userType=='1'){
            //staff
                $query='SELECT S.*,SPD.mobileNumber FROM staffs AS S left JOIN staff_personal_details AS SPD ON S.id = SPD.staffId  WHERE S.id='.$userId;
                $data = $this->common_model->get_row_record($query);
               
            }else if($userType=='2'){
                //student
                $query='SELECT S.*,SD.mobileNumber FROM students AS S INNER JOIN student_details AS SD ON S.id = SD.studentId WHERE S.id='.$userId;
                $data = $this->common_model->get_row_record($query);
               
            }else if($userType=='3'){
                //parent
                $query='SELECT * FROM parents WHERE id='.$userId;
                $data = $this->common_model->get_row_record($query);
            }

           return $data;
    } 
	
		public function verify_otp()
		{
			$arrMessages=array();      
			$hasError=true;  
			
			$this->load->model('common_model');
			
			if($this->input->post('otp',TRUE) && $this->input->post('otp',TRUE)!='')
			{
				$this->form_validation->set_rules('otp', 'OTP','required|alpha_numeric|strip_tags');
				 
				$sessData = ($this->session->all_userdata());
				$otp_count = $sessData['otp_count'];
				$otp_count = $otp_count + 1;
				$this->session->set_userdata('otp_count',$otp_count);
				$sessData = ($this->session->all_userdata());
				$otp_count = $sessData['otp_count'];
				if($otp_count<3)
				{
					if ($this->form_validation->run() != FALSE)
					{
						$hasError=false;
						$sessData = $this->session->all_userdata();
						$userId = $sessData['User']['userId'];
						$userType = $sessData['User']['userType'];
						$login_otp =   $this->input->post('otp',TRUE);
			
						$this->data['fee_head'] = $this->common_model->findAll('select id from acedemic_years AY where (NOW() BETWEEN AY.startDate AND AY.endDate)');
					
						$this->session->set_userdata('academic_year', $this->data['fee_head'][0]['id']);
				
						if($userType=='1'){
							$query='SELECT * FROM staffs WHERE id="'.$userId.'"  AND login_otp="'.$login_otp.'" ';
							$data = $this->common_model->get_row_record($query);
						   
						}else if($userType=='2'){
							//student
							$query='SELECT * FROM students WHERE id="'.$userId.'"  AND login_otp="'.$login_otp.'" ';
							$data = $this->common_model->get_row_record($query);
						   
						}else if($userType=='3'){
							//parent
							$query='SELECT * FROM parents WHERE id="'.$userId.'"  AND login_otp="'.$login_otp.'" ';
							$data = $this->common_model->get_row_record($query);
						}                          
						if(!empty($data))
						{
							if($userType==1){
								$this->common_model->update('staffs',array('login_otp'=>''), array('id'=>$userId));
								redirect(SITE_REDIRECT_LOGGED);
							}
							else if($userType==2){
								$this->common_model->update('students',array('login_otp'=>''), array('id'=>$userId));
								redirect(SITE_STUDENT_REDIRECT_LOGGED);
							}
							else if($userType==3){
								$this->common_model->update('parents',array('login_otp'=>''), array('id'=>$userId));
								redirect(SITE_PARENT_REDIRECT_LOGGED); 
							}
						}
						else 
						{
							$this->data['message_Type']="ERROR";
							$this->data['message']='invalid OTP';
						}                          
					}
					else 
					{
						$this->data['message'] = "INVALID OTP";
					}
				}
				else 
				{
					$this->data['message'] = "Incorrect OTP Enter 3 Times. Your Account is locked. Please contact Admin";
					$this->session->sess_destroy();
				}
			} 
			$this->data['hasError']=$hasError;
			$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));       
		}
	}

/* End of file staff.php */
/* Location: ./application/controllers/staff.php */