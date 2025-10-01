<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Parents extends MY_Controller {

	/**
	 * Parent controller.
	 * map to /Parent/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Parent class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }


        public function home(){
            $this->load->model('parent_model');

            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 
            
            $arrChilds  =   $this->parent_model->getChilds(array('parentId'=>$this->userId));

            $this->data['arrChilds']    =   $arrChilds;


              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function change_password(){
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('password', 'Current Password','required|strip_tags');
                $this->form_validation->set_rules('new_password', 'New Password','required|strip_tags|matches[conf_new_password]');
                $this->form_validation->set_rules('conf_new_password', 'Password Confirmation', 'required|strip_tags');

                if ($this->form_validation->run() == FALSE)
                {

                }
                else
                {
                    $oldPassword=md5($this->input->post('password',TRUE));
                    $arrSessionData=$this->session->userdata($this->sessionName);
                    
                    $arrData=array('id'=>$arrSessionData['userId'],'password'=>$oldPassword);
                    
                    $this->load->model('parent_model');
                    
                    if($this->parent_model->is_valid_password($arrData))
                    {
                        $user_data      =array();
                        $user_data['password']     =md5($this->input->post('new_password',TRUE));
                        unset($arrData['password']);
                        $this->parent_model->change_password($user_data,$arrData);
                        
                        $this->data['message']     =$this->lang->line('changePasswordPasswordChanged');
                    }
                    else
                    {
                        $this->data['message']     =$this->lang->line('changePasswordInvalidPassword');
                    }
                }
            }
            $this->data['view_file_path']='staff/change_password';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function listing($start_limit=0){
            
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Parent.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';
                if(!empty($arrFilterSelected['userName']))
                    $arrConditions[]    =   'Parent.userName LIKE \'%'.$arrFilterSelected['userName'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query="SELECT Parent.* FROM parents Parent".$varWhereClause ."";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;


            $arrFilters =   array();

           
            $selValue = html_escape(!empty($arrFilterSelected['firstName'])?$arrFilterSelected['firstName']:'');
            $arrFilters[]  =   array('title'=>'First Name','type'=>'input','options'=>array('name'=>'filters[firstName]','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['userName'])?$arrFilterSelected['userName']:'');
            $arrFilters[]  =   array('title'=>'User Name','type'=>'input','options'=>array('name'=>'filters[userName]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function validate_image() { //echo FCPATH;
            $config = array(
                        'allowed_types'=>'gif|jpg|png|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg',
                        'upload_path'=> FCPATH.'public/site_content/parent_images/',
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

        function resize_staff_uploaded_image($imageName , $arrImageUploadedData){
                $this->load->library('image_lib');

                //$config['image_library'] = 'gd2';
                $config['source_image'] = $arrImageUploadedData['full_path'];
                $config['maintain_ratio'] = FALSE;
                $config['create_thumb'] = FALSE;
                $config['width']    = 200;
                $config['height']   = 200;
                $config['new_image'] = FCPATH.'public/site_content/parent_images/200X200/'.$imageName;


                $this->load->library('image_lib'); 
                $this->image_lib->initialize($config); 
                

                if (!$this->image_lib->resize())
                {
                   // echo $this->image_lib->display_errors();die;
                }

                @unlink($arrImageUploadedData['full_path']);
                
        }

        public function add(){
            $this->load->model('parent_model');
            $arrMessages=array();      
            $hasError=true;  

            $parentId=empty($this->data['arrRecord']['id'])?0:$this->data['arrRecord']['id'];
                         
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['username']=strtolower($this->input->post('username',TRUE));                
                $this->data['arrRecord']['mobileNumber']=$this->input->post('mobileNumber',TRUE);
                $this->data['arrRecord']['email']=strtolower($this->input->post('email',TRUE));
                $this->data['arrRecord']['profession']=$this->input->post('profession',TRUE);
                
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('mobileNumber', 'Mobile No.','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('profession', 'Profession','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('username', 'User Name','required|alpha_numeric|strip_tags');

                $overWriteImage=false;
                if(empty($parentId)){
                    $this->form_validation->set_rules('password', 'Password','required|alpha_numeric|strip_tags');
                }else if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
                        
                
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();
                    $userPassword=$this->input->post('password',TRUE);
                    if(empty($parentId) || !empty($userPassword))
                        $this->data['arrRecord']['password']=md5($this->input->post('password',TRUE));

                    if(!empty($this->data['arrRecord']['username'])){
                        if($this->parent_model->username_exist(strtolower($this->data['arrRecord']['username']),$parentId)){
                            $arrErrors[]=$this->lang->line('usernameExist');
                        }
                        
                    }
                    //echo '<pre>';print_r($this->data['arrRecord']);die;
                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                        
                        $this->data['Data']=$this->data['arrRecord'];

                        $this->data['Data']['name']=$this->data['Data']['firstName'];
                        if(!empty($this->data['Data']['middleName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                        if(!empty($this->data['Data']['lastName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];
                        
                        $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));
                        
                        if(empty($parentId)){
                                $arrMessages[]     =$this->lang->line('parentAdded');$hasError=false;
                                $Id=$this->parent_model->insert('parents',$this->data['Data'], 1);

                                $imageName=STAFF_IMAGE_NAME_PREFIX.$Id.$this->data['image_uploaded_data']['file_ext'];
                                $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                        
                                $this->parent_model->update('parents',array('profilePic'=>$imageName), array('id'=>$Id));


                                unset($this->data['Data']);unset($this->data['arrRecord']);
                        }else{

                                if($overWriteImage){
                                    if(file_exists(FCPATH.'public/site_content/parent_images/200X200/'.$this->data['arrRecord']['profilePic']))
                                        unlink(FCPATH.'public/site_content/parent_images/200X200/'.$this->data['arrRecord']['profilePic']);
                                    
                                    $imageName=STAFF_IMAGE_NAME_PREFIX.$parentId.$this->data['image_uploaded_data']['file_ext'];
                                    $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                                    $this->data['Data']['profilePic']=$imageName;
                                }

                                $arrConditions=array('id'=>$parentId);
                                $arrMessages[]     =$this->lang->line('parentUpdated');$hasError=false;
                                $this->parent_model->update('parents',$this->data['Data'], $arrConditions);  
                        }  
                        
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //print_r($this->data);
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit($id){
            $this->load->model('parent_model');
            
            $query="SELECT * FROM parents Parent WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->parent_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $this->data['view_file_path']=$this->uri->segments[1].'/add'; 
            $this->add();
        }

        public function manage_child($parentId){
            $this->load->model('parent_model');  
            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT * FROM parents Parent WHERE id=".$parentId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->parent_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            } 
            //print_r($this->data['actionLists']);die;
            if($this->input->post('submit',TRUE) && check_module_action_access($this->data['actionLists'], 'parents/add_edit_child'))
            {
                $this->data['arrStudentRecord']['registrationNo'] =   $this->input->post('registrationNo',TRUE);
                 
                if($this->input->post('isLink',TRUE))
                {
                    $this->data['arrStudentRecord']['isLink']    =   '1';
                }
                else
                {
                    $this->data['arrStudentRecord']['isLink']    =   '0';
                }

                $this->form_validation->set_rules('registrationNo', 'Registration No','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                        $arrErrors=array();
                        $query='SELECT Student.id FROM students Student WHERE Student.registrationNo=\''.$this->data['arrStudentRecord']['registrationNo'].'\'';  
                        $arrData=$this->parent_model->get_row_record($query); 
                        //print_r($arrData);die; 
                        if(!empty($arrData)){
                                
                                $isActive=$this->data['arrStudentRecord']['isLink'];
                                $this->data['Data']['isActive']=$isActive;
                                unset($this->data['arrStudentRecord']);
                                $studentId=$arrData['id'];

                                  $query1='SELECT * FROM parent_student_map PSM WHERE PSM.studentId='.$studentId;
                                  $arrCheckData=$this->parent_model->get_row_record($query1);

                                  if (!empty($arrCheckData)) { 
                                      $arrMessages[]     = 'Invalid entry. This student is already have parent.';

                                  }
                                  else {

                                $query='SELECT * FROM parent_student_map PSM WHERE PSM.parentId='.$parentId.' AND PSM.studentId='.$studentId;
                                $arrData=$this->parent_model->get_row_record($query);
                                if(empty($arrData)){
                                        $arrMessages[]     =$this->lang->line('parentChildAdded');$hasError=false;
                                        $this->data['Data']['studentId']=$studentId;
                                        $this->data['Data']['parentId']=$parentId;
                                        $this->parent_model->insert('parent_student_map',$this->data['Data']); 
                                
                                }else{
                                        $arrMessages[]     =$this->lang->line('parentChildUpdated');$hasError=false;
                                        $arrConditions=array('parentId'=>$parentId,'studentId'=>$studentId);
                                        $this->parent_model->update('parent_student_map',$this->data['Data'], $arrConditions); 
                                }
                                unset($this->data['Data']);
                            }

                        }else{
                                $arrMessages[]     =$this->lang->line('parentChildNotFound');
                        }
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $varWhere='';
            if($this->userType==3){
                $varWhere=' WHERE PSM.isActive=\'1\'';
            }
            $query='SELECT Student.*,PSM.isActive isLink,
                        CONCAT(Class.name,\'-\',ClassSection.name) classSectionName
                         FROM parent_student_map PSM 
                        INNER JOIN students Student ON Student.id=PSM.studentId AND PSM.parentId='.$parentId.'
                        INNER JOIN classes Class ON Class.id=Student.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                        '.$varWhere.'
                        ';  

            $arrStudentData=$this->parent_model->findAll($query);
            $this->data['arrStudentData']  =   $arrStudentData;  
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;  
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function parent_child_listing(){
                $this->data['view_file_path']=$this->uri->segments[1].'/manage_child'; 
                $this->manage_child($this->userId);
        }
        
}

/* End of file parent.php */
/* Location: ./application/controllers/parent.php */