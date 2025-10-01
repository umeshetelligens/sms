<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

    class Conf extends MY_Controller {

    	/**
    	 * Conf controller.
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
                    //$this->load->model('admin/user_model');
                    $this->load->helper(array('form', 'url'));
                    $this->load->library('form_validation');  
                    
            }

            public function add_role(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Role Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('moduleAction', 'Module Action','required|alpha_numeric|strip_tags');
                    
                    //print_r($this->input->post('moduleAction',TRUE));
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Role']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Role']['feeDiscountId'] =   $this->input->post('feeDiscountId',TRUE);
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Role']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Role']['isActive']    =   '0';
                        }
                        if($this->check_value_exists('roles','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Role is already exists.');
                            redirect_back();
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('roleAdded');$hasError=false;
                        $roleId=$this->common_model->insert('roles',$this->data['Role'], 1);
                        unset($this->data['Role']);
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('moduleAction',TRUE) as $moduleActionId){
                            
                            if($this->userId==1 || $moduleActionId>8)
                                $this->common_model->insert('role_action_map',array('roleId'=>$roleId,'moduleActionId'=>$moduleActionId));
                        }
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['feeDiscounts']		=$this->common_model->findAll('SELECT id,detail FROM fee_discounts ORDER BY discount');
                //pr($this->data['feeDiscounts']);die;
                $moduleExtraQuery='';
                if($this->userId!=1)
                    $moduleExtraQuery=' AND Module.id!=1';

                $this->data['modules']		=$this->common_model->findAll('SELECT Module.name moduleName,ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId '.$moduleExtraQuery.' ORDER BY Module.flow ASC,ModuleAction.flow ASC');
                //echo '<pre>';print_r($this->data['modules']);die;		
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function role_listing($start_limit=0){
                $varWhere='';
                if($this->userId!=1){
                   $varWhere=' WHERE Role.id!=1';     
                }
                $query="SELECT Role.*,IF(FeeDiscount.id IS NOT NULL,CONCAT(FeeDiscount.detail,' ',FeeDiscount.discount,'%'),'') discountName FROM roles Role LEFT JOIN fee_discounts FeeDiscount ON Role.feeDiscountId=FeeDiscount.id".$varWhere;
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_role($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Role Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('moduleAction', 'Module Action','required|alpha_numeric|strip_tags');
                    if($this->check_value_exists('roles','name',$this->input->post('name'),$id))
                    {
                        $this->session->set_flashdata('dup_msg','Role is already exists.');
                        redirect_back();
                    }

                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Role']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Role']['feeDiscountId'] =   $this->input->post('feeDiscountId',TRUE);
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Role']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Role']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('roleUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('roles',$this->data['Role'],$arrConditions);
                        unset($this->data['Role']);
                        
                        $this->common_model->delete('role_action_map',array('roleId'=>$id));
                        
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('moduleAction',TRUE) as $moduleActionId){
                            
                            if($this->userId==1 || $moduleActionId>8)
                                $this->common_model->insert('role_action_map',array('roleId'=>$id,'moduleActionId'=>$moduleActionId));
                        }

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $varWhere='';
                if($this->userId!=1){
                   $varWhere=' AND id!=1';     
                }

                //reterive the records by using the primary key
                $query="SELECT * FROM roles WHERE id=".$id.$varWhere;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                $this->data['feeDiscounts']		=$this->common_model->findAll('SELECT id,CONCAT(detail,\' \',discount,\'%\') name FROM fee_discounts ORDER BY discount');
                $moduleExtraQuery='';
                if($this->userId!=1)
                    $moduleExtraQuery=' AND Module.id!=1';

                $this->data['modules'] = $this->common_model->findAll('SELECT Module.name moduleName,RoleActionMap.roleId,ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId '.$moduleExtraQuery.' LEFT JOIN role_action_map RoleActionMap ON RoleActionMap.moduleActionId=ModuleAction.id AND RoleActionMap.roleId='.$id.' ORDER BY Module.flow,ModuleAction.flow');
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
            public function update_school_profile(){
			
            $arrMessages=array();      
            $hasError=true; 				
			$this->load->model('common_model');  
			if($_POST['submit'] == 'Submit')
			{
				$this->form_validation->set_rules('name', 'School Name','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('address', 'School Address','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('fee_type', 'Fee Type','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('cbsc_code', 'Cbsc Code','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('sms_code', 'Sms Code','required|alpha_numeric|strip_tags');
				
				if ($this->form_validation->run() != FALSE)
                {
					$id = $_POST['id'];
					$this->data['Data']['school_name'] = $this->input->post('name',TRUE);;
					$this->data['Data']['school_address'] = $this->input->post('address',TRUE);
					$this->data['Data']['cbsc_code'] = $this->input->post('cbsc_code',TRUE);
					$this->data['Data']['sms_code'] = $this->input->post('sms_code',TRUE);
					$this->data['Data']['fee_type'] = $this->input->post('fee_type',TRUE);
					
					 
		        if(!empty($_FILES['logo_path']['name'])){
                    $config['upload_path'] = 'public/logo/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['file_name'] = $_FILES['logo_path']['name'];
                
                //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                
                if($this->upload->do_upload('logo_path')){
						//die("1");
                    $uploadData = $this->upload->data();
                    $picture = $uploadData['file_name'];
					 
					$this->data['Data']['logo_path'] = $config['upload_path'].$picture	; 
					
                }
				else
				{                      
                    $picture = '';
                }
                }
				
				
				  else{
                    $picture = '';
                  }
					$arrConditions=array('id'=>$id);
					  
					  
					$this->common_model->update('school_detail',$this->data['Data'], $arrConditions);
					$arrMessages[]     =$this->lang->line('schooldetailupdated');
					$hasError=false;
						  
					unset($this->data['Data']);
					
					
					 $this->data['schoolData'] = $this->common_model->get_school_data(); 
					 $this->session->set_userdata('school_data',$this->data['schoolData']);
				}
				else
				{
					$arrMessages=$this->form_validation->error_array();
                }
		
						
				$this->data['arrMessages']=$arrMessages;
				$this->data['hasError']=$hasError;
				
			}	
            $this->load->model('common_model');    
            $this->data['schoolData'] = $this->common_model->get_school_data(); 	
            
			//pr($this->session->userdata);die("test");
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //$this->load->view($this->data['view_file_path'],$this->data);
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		   
		}
            
		public function view_role($id){
			$this->load->model('common_model');
			$varWhere='';
			if($this->userId!=1){
			   $varWhere=' AND id!=1';     
			}
			 //reterive the records by using the primary key
			$query="SELECT * FROM roles WHERE id=".$id.$varWhere;
			
			$this->data['query']  =   $query;
			$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
				redirect(SITE_REDIRECT_LOGGED);
			}
			
			
			$this->data['modules'] = $this->common_model->findAll('SELECT Module.name moduleName, RoleActionMap.roleId, ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId INNER JOIN role_action_map RoleActionMap ON RoleActionMap.moduleActionId=ModuleAction.id AND RoleActionMap.roleId='.$id.' ORDER BY Module.id');
			
			unset($this->data['query']);
			
			  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
            
            public function add_od(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'OD Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('roleId', 'Role','required|alpha_numeric|strip_tags');

                    if($this->check_value_exists('od','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Desigination is already exists.');
                            redirect_back();
                        }
                    
                    //print_r($this->input->post('moduleAction',TRUE));
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('odAdded');$hasError=false;
                        $odId=$this->common_model->insert('od',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('roleId',TRUE) as $roleId){
                            if($roleId!=1){
                                $this->common_model->insert('od_role_map',array('roleId'=>$roleId,'odId'=>$odId));
                            }
                                
                        }
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                $this->data['roles']		=$this->common_model->findAll('SELECT * FROM roles WHERE id!=1 AND isActive=\'1\'');
                //echo '<pre>';print_r($this->data['modules']);die;		
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function od_listing($start_limit=0){
                
                $query="SELECT * FROM od WHERE id!=1";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_od($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'OD Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('roleId', 'Role','required|alpha_numeric|strip_tags');
                    if($this->check_value_exists('od','name',$this->input->post('name'),$id))
                        {
                            $this->session->set_flashdata('dup_msg','Desigination is already exists.');
                            redirect_back();
                        }
                    
                    //print_r($this->input->post('moduleAction',TRUE));
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('odAdded');$hasError=false;
                        $this->common_model->update('od',$this->data['Data'], array('id'=>$id));
                        unset($this->data['Data']);
                        
                        $this->common_model->delete('od_role_map',array('odId'=>$id));
                        
                        
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('roleId',TRUE) as $roleId){
                            if($roleId!=1){
                                $this->common_model->insert('od_role_map',array('roleId'=>$roleId,'odId'=>$id));
                            }
                            
                        }
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM od WHERE id!=1 AND id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                $this->data['roles']		=$this->common_model->findAll('SELECT Role.*,OdRoleMap.roleId FROM roles Role LEFT JOIN od_role_map OdRoleMap ON OdRoleMap.roleId=Role.id AND OdRoleMap.odId='.$id.' WHERE Role.id!=1');
                //print_r($this->data['roles']);
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_od($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM od WHERE id!=1 AND id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                $this->data['roles']		=$this->common_model->findAll('SELECT * FROM roles Role INNER JOIN od_role_map OdRoleMap ON OdRoleMap.roleId=Role.id AND OdRoleMap.odId='.$id.'');
                
                unset($this->data['query']);
                
                $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            public function add_class_section(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Class Section Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						if($this->check_value_exists('class_sections','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Class Section is already exists.');
                            redirect_back();
                        }
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]    =$this->lang->line('classSectionAdded');$hasError=false;
                        $id=$this->common_model->insert('class_sections',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('classId',TRUE) as $classId){
                            
			
                            $this->common_model->insert('class_section_map',array('classId'=>$classId,'sectionId'=>$id));
			
                        }
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['classes']		=$this->common_model->findAll('SELECT * FROM classes WHERE id!=0 AND isActive=\'1\'');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            
            public function class_section_listing($start_limit=0){
                
                $query="SELECT * FROM class_sections";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_class_section($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Class Section Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('classSectionUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('class_sections',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        $this->common_model->delete('class_section_map',array('sectionId'=>$id));
                        
                        
                        $this->common_model->addCreateModified=false;
                        foreach($this->input->post('classId',TRUE) as $classId){
                            
                            $this->common_model->insert('class_section_map',array('classId'=>$classId,'sectionId'=>$id));
                        }
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM class_sections WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['classes'] = $this->common_model->findAll('SELECT Class.*,ClassSectionMap.classId FROM classes Class LEFT JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND ClassSectionMap.sectionId='.$id.' WHERE Class.id!=0 AND Class.isActive="1"');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_class_section($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM class_sections WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['classes']		=$this->common_model->findAll('SELECT * FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND ClassSectionMap.sectionId='.$id.'');
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            public function add_class(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Class Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						if($this->check_value_exists('classes','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Class is already exists.');
                            redirect_back();
                        }
                  
                        $arrMessages[]     =$this->lang->line('classAdded');$hasError=false;
                        $Id=$this->common_model->insert('classes',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function class_listing($start_limit=0){
                
                $query="SELECT * FROM classes";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_class($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Class Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {

                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]    =$this->lang->line('classUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('classes',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM classes WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_class($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM classes WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            public function add_subject(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Subject Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        if($this->check_value_exists('subjects','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Subject is already exists.');
                            redirect_back();
                        }
                        $arrMessages[]     =$this->lang->line('subjectAdded');$hasError=false;
						
                        $Id=$this->common_model->insert('subjects',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
			
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function subject_listing($start_limit=0){
                
                $query="SELECT * FROM subjects";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_subject($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Subject Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]    =$this->lang->line('subjectUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('subjects',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM subjects WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            
            public function view_subject($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM subjects WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            public function add_ay(){
                $this->load->model('common_model');
                $arrErrors=array();    
                $arrMessages=array();      
                $hasError=true;     
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('startDate', 'Start Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('endDate', 'End Date','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                        if(strtotime($this->input->post('startDate',TRUE))>=strtotime($this->input->post('endDate',TRUE))){
                            $arrErrors[]='Invalid academic year selected';
                        }
                        
                        //check academic year have valid start date and end date
                        if(count($arrErrors)==0){
                            $isExist=$this->common_model->academic_year_dates_exist(array('startDate'=>$this->input->post('startDate',TRUE),'endDate'=>$this->input->post('endDate',TRUE)));
                            if($isExist){
                                $arrErrors[]='Invalid academic year selected';
                            }
                        }
                        
                        if(count($arrErrors)){
                           // $this->data['message'] = implode('<br/>',$arrErrors);
                            $arrMessages=$arrErrors;
                            
                        }else{
                            $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                            $this->data['Data']['startDate'] =   date('Y-m-d 00:00:00',strtotime($this->input->post('startDate',TRUE)));
                            $this->data['Data']['endDate'] =   date('Y-m-d 23:59:59',strtotime($this->input->post('endDate',TRUE)));
                        
                        
                            if ($this->input->post('isActive', TRUE)) {
                                $this->data['Data']['isActive'] = '1';
                            } else {
                                $this->data['Data']['isActive'] = '0';
                            }

                            //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                            $arrMessages[] = $this->lang->line('ayAdded');$hasError=false;
                            $Id = $this->common_model->insert('acedemic_years', $this->data['Data'], 1);
                            unset($this->data['Data']);
                        }
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			
            
            public function ay_listing($start_limit=0){
                
                $query="SELECT * FROM acedemic_years";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
			
		
            
            public function edit_ay($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('startDate', 'Start Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('endDate', 'End Date','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                        $arrErrors=array();
                        if(strtotime($this->input->post('startDate',TRUE))>=strtotime($this->input->post('endDate',TRUE))){
                            $arrErrors[]='Invalid academic year selected';
                        }
                        
                        //check academic year have valid start date and end date
                        if(count($arrErrors)==0){
                            $isExist=$this->common_model->academic_year_dates_exist(array('id'=>$id,'startDate'=>$this->input->post('startDate',TRUE),'endDate'=>$this->input->post('endDate',TRUE)));
                            if($isExist){
                                $arrErrors[]='Invalid academic year selected';
                            }
                        }
                        
                        if(count($arrErrors)){
                            //$this->data['message'] = implode('<br/>',$arrErrors);
                            $arrMessages=$arrErrors;
                            
                        }else{
                            $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                            $this->data['Data']['startDate'] =   date('Y-m-d 00:00:00',strtotime($this->input->post('startDate',TRUE)));
                            $this->data['Data']['endDate'] =   date('Y-m-d 23:59:59',strtotime($this->input->post('endDate',TRUE)));
                        
                        
                            if ($this->input->post('isActive', TRUE)) {
                                $this->data['Data']['isActive'] = '1';
                            } else {
                                $this->data['Data']['isActive'] = '0';
                            }
                            
                            //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('ayUpdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('acedemic_years',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                        }

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM acedemic_years WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_ay($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM acedemic_years WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
			
			public function modeeng($start_limit=0){
                
                $query="SELECT * FROM mode_of_enquiry";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
			
			public function add_modeeng(){
                $this->load->model('common_model');
                $arrErrors=array();    
                $arrMessages=array();      
                $hasError=true;     
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Mode Name','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
						   if($this->check_value_exists('mode_of_enquiry','mode_name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Mode is already exists.');
                            redirect_back();
                        }
						$this->data['Data']['mode_name'] =   $this->input->post('name',TRUE);
						
						if ($this->input->post('is_active', TRUE)) {
							$this->data['Data']['is_active'] = '1';
						} else {
							$this->data['Data']['is_active'] = '0';
						}

						//$insert_data['creation_time']	=$this->getDateTime('DateTime');
						$arrMessages[] = $this->lang->line('modeAdded');$hasError=false;
						$Id = $this->common_model->insert('mode_of_enquiry', $this->data['Data'], 1);
						unset($this->data['Data']);
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function edit_modeeng($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('mode_name', 'Mode Name','required|alpha_numeric|strip_tags');
                    
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                            $this->data['Data']['mode_name'] =   $this->input->post('mode_name',TRUE);
                        
                            if ($this->input->post('is_active', TRUE)) {
                                $this->data['Data']['is_active'] = '1';
                            } else {
                                $this->data['Data']['is_active'] = '0';
                            }
                            
                            //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('modeUpdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('mode_of_enquiry',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM mode_of_enquiry WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function view_modeeng($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM mode_of_enquiry WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
               
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function district($start_limit=0){
		
                $query="SELECT a.id , a.name, b.name as state_name, c.name as country_name, a.isActive FROM cities a inner join states b on b.id = a.stateId inner join countries c on c.id = a.countryId"; 
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
			
			public function view_district($id){
		
                $query="SELECT a.id , a.name, b.name as state_name, c.name as country_name, a.isActive FROM cities a inner join states b on b.id = a.stateId inner join countries c on c.id = a.countryId WHERE a.id=".$id; 
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			
			public function edit_district($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'District Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('stateId', 'State Name','required|alpha_numeric|strip_tags');
                    
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                            $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                            $this->data['Data']['stateId'] =   $this->input->post('stateId',TRUE);
                        
                            if ($this->input->post('isActive', TRUE)) {
                                $this->data['Data']['isActive'] = '1';
                            } else {
                                $this->data['Data']['isActive'] = '0';
                            }
                            
                            //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('districtupdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('cities',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                
				$query="SELECT * FROM states";
                
                $this->data['query']  =   $query;
                $this->data['states']=$this->common_model->findAll($this->data['query']);
				
				$query="SELECT a.id , b.id as state_id, a.name, b.name as state_name, c.name as country_name, a.isActive FROM cities a inner join states b on b.id = a.stateId inner join countries c on c.id = a.countryId WHERE a.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function add_district(){
                $this->load->model('common_model');
                $arrErrors=array();    
                $arrMessages=array();      
                $hasError=true;     
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'District Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('stateId', 'State Name','required|alpha_numeric|strip_tags');
                   
                    if ($this->form_validation->run() != FALSE)
                    {
						$this->data['Data']['name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['stateId'] =   $this->input->post('stateId',TRUE);
						$this->data['Data']['countryId'] =   '1';
						
						if ($this->input->post('isActive', TRUE)) {
							$this->data['Data']['isActive'] = '1';
						} else {
							$this->data['Data']['isActive'] = '0';
						}

						//$insert_data['creation_time']	=$this->getDateTime('DateTime');
						$arrMessages[] = $this->lang->line('districtAdded');$hasError=false;
						$Id = $this->common_model->insert('cities', $this->data['Data'], 1);
						unset($this->data['Data']);
                        
                        

                    }else{
                     $arrMessages=$this->form_validation->error_array();
					 
                    }

                }
				$query="SELECT * FROM states";
                
                $this->data['query']  =   $query;
                $this->data['states']=$this->common_model->findAll($this->data['query']);
				
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function states($start_limit=0)
			{
                $query="SELECT * FROM states";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
			
			public function view_states($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM states WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
			
			
			public function edit_states($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'State Name','required|alpha_numeric|strip_tags');
                    
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                            $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                            if ($this->input->post('isActive', TRUE)) {
                                $this->data['Data']['isActive'] = '1';
                            } else {
                                $this->data['Data']['isActive'] = '0';
                            }
                            
                            //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('statesupdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('states',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM states WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function add_states(){
                $this->load->model('common_model');
                $arrErrors=array();    
                $arrMessages=array();      
                $hasError=true;     
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'State Name','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
						   if($this->check_value_exists('states','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','State already exists.');
                            redirect_back();
                        }
						$this->data['Data']['name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['countryId'] =   '1';
						
						if ($this->input->post('isActive', TRUE)) {
							$this->data['Data']['isActive'] = '1';
						} else {
							$this->data['Data']['isActive'] = '0';
						}

						//$insert_data['creation_time']	=$this->getDateTime('DateTime');
						$arrMessages[] = $this->lang->line('statesAdded');$hasError=false;
						$Id = $this->common_model->insert('states', $this->data['Data'], 1);
						unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
            
            public function add_fee_frequency(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;          
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Fee Frequency Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('feeFrequencyAdded');$hasError=false;
                        $Id=$this->common_model->insert('fee_frequency',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function fee_frequency_listing($start_limit=0){
                
                $query="SELECT * FROM fee_frequency";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_fee_frequency($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;  
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Fee Frequency Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('feeFrequencyUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('fee_frequency',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM fee_frequency WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_fee_frequency($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT * FROM fee_frequency WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }

            public function add_fee_head(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;           
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('feeTypeId', 'Fee Type','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('name', 'Fee Head','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['feeTypeId'] = $this->input->post('feeTypeId',TRUE);
                        $this->data['Data']['accountNameId'] = $this->input->post('accountNameId',TRUE);
                        $this->data['Data']['name'] = $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[] = $this->lang->line('feeHeadAdded');$hasError=false;
                        $Id=$this->common_model->insert('fee_head',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['feeTypes'] = $this->common_model->findAll('SELECT * FROM fee_types');
                $accountNameId=0;
                $this->data['arrAccountName'] = $this->common_model->findAll('SELECT AN.id,AN.ledgerName name,AN.accountType FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount=\'1\' WHERE (AN.isActive=\'1\' OR AN.id='.$accountNameId.')');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function fee_head_listing($start_limit=0){
                
                $query="SELECT FeeHead.*,FeeType.name feeType,AN.ledgerName accountName FROM fee_head FeeHead INNER JOIN fee_types FeeType ON FeeType.id=FeeHead.feeTypeId
                LEFT JOIN account_name AN ON AN.id=FeeHead.accountNameId
                ";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
			public function add_religion(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Religion Name','required|alpha_numeric|strip_tags');
                    if($this->check_value_exists('religion_master','religion_name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Religion is already exists.');
                            redirect_back();
                        }
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['religion_name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['is_active'] =   '1';
                        $arrMessages[] = $this->lang->line('ReligionAdded');$hasError=false;
                        $Id=$this->common_model->insert('religion_master',$this->data['Data'], 1);
                        unset($this->data['Data']);
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
				}
				
				$query="SELECT * FROM religion_master";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
				
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
			public function add_category_master(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Category Name','required|alpha_numeric|strip_tags');
                  
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['category_name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['is_active'] =   '1';
                        $arrMessages[] = $this->lang->line('CategoryAdded');$hasError=false;
                        $Id=$this->common_model->insert('category_master',$this->data['Data'], 1);
                        unset($this->data['Data']);
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
				}
				
				$query="SELECT * FROM category_master";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
				
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function add_housemaster(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'House Name','required|alpha_numeric|strip_tags');
                  
                    if ($this->form_validation->run() != FALSE)
                    {
						if($this->check_value_exists('house_master','house_name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','House is already exists.');
                            redirect_back();
                        }
						
                        $this->data['Data']['house_name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['is_active'] =   '1';
                        $arrMessages[] = $this->lang->line('HouseAdded');$hasError=false;
                        $Id=$this->common_model->insert('house_master',$this->data['Data'], 1);
                        unset($this->data['Data']);
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
				}
				
				$query="SELECT * FROM house_master";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
				
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
			public function add_bankmaster(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Bank Name','required|alpha_numeric|strip_tags');
                  
                    if ($this->form_validation->run() != FALSE)
                    {
						if($this->check_value_exists('bank_master','bank_name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Bank is already exists.');
                            redirect_back();
                        }
						
                        $this->data['Data']['bank_name'] =   $this->input->post('name',TRUE);
						$this->data['Data']['is_active'] =   '1';
                        $arrMessages[] = $this->lang->line('BankAdded');$hasError=false;
                        $Id=$this->common_model->insert('bank_master',$this->data['Data'], 1);
                        unset($this->data['Data']);
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
				}
				
				$query="SELECT * FROM bank_master";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
				
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
			
            public function edit_fee_head($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;  
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('feeTypeId', 'Fee Type','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('name', 'Fee Head','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['feeTypeId'] =   $this->input->post('feeTypeId',TRUE);
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        if(check_module_action_access($this->data['actionLists'], 'fees/update_fee_head_account')){
                            $this->data['Data']['accountNameId'] =   $this->input->post('accountNameId',TRUE);
                        }
                        
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]    =$this->lang->line('feeHeadUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('fee_head',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT FeeHead.*,AN.ledgerName accountName FROM fee_head FeeHead
                LEFT JOIN account_name AN ON AN.id=FeeHead.accountNameId
                WHERE FeeHead.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['feeTypes']     =$this->common_model->findAll('SELECT * FROM fee_types WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['feeTypeId']);
                $accountNameId=!empty($this->data['arrRecord']['accountNameId'])?$this->data['arrRecord']['accountNameId']:0;
                $this->data['arrAccountName']     =   $this->common_model->findAll('SELECT AN.id,AN.ledgerName name,AN.accountType FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount=\'1\' WHERE (AN.isActive=\'1\' OR AN.id='.$accountNameId.')');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_fee_head($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT FeeHead.*,FeeType.name feeType,AN.ledgerName accountName
                 FROM fee_head  FeeHead 
                INNER JOIN fee_types FeeType ON FeeType.id=FeeHead.feeTypeId AND FeeHead.id=$id
                LEFT JOIN account_name AN ON AN.id=FeeHead.accountNameId
                ";
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            
            
            public function add_fee_type(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;          
                if($this->input->post('submit',TRUE))
                {
					$this->form_validation->set_rules('academicYearId', 'Academinc Year','required|alpha_numeric|strip_tags');
                  
                    if ($this->form_validation->run() != FALSE)
                    {
						
						$this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
						if(($this->data['Data']['academicYearId'] )!=0)
						{
							$this->data['Data']['head1'] =   $this->input->post('head1',TRUE);
							$this->data['Data']['head2'] =   $this->input->post('head2',TRUE);
							$this->data['Data']['head3'] =   $this->input->post('head3',TRUE);
							$this->data['Data']['head4'] =   $this->input->post('head4',TRUE);
							$this->data['Data']['head5'] =   $this->input->post('head5',TRUE);
							$this->data['Data']['head6'] =   $this->input->post('head6',TRUE);
							$this->data['Data']['head7'] =   $this->input->post('head7',TRUE);
							$this->data['Data']['head8'] =   $this->input->post('head8',TRUE);
							$this->data['Data']['head9'] =   $this->input->post('head9',TRUE);
							$this->data['Data']['head10'] =   $this->input->post('head10',TRUE);
							$this->data['Data']['head11'] =   $this->input->post('head11',TRUE);
							$this->data['Data']['head12'] =   $this->input->post('head12',TRUE);
							$this->data['Data']['head13'] =   $this->input->post('head13',TRUE);
							$this->data['Data']['head14'] =   $this->input->post('head14',TRUE);
							$this->data['Data']['head15'] =   $this->input->post('head15',TRUE);
							$this->data['Data']['transport'] =   $this->input->post('transport',TRUE);
							
							if($this->check_value_exists('fee_types','academicYearId',$this->input->post('academicYearId')))
							{
								$arrConditions=array('academicYearId'=>$this->input->post('academicYearId'));
								$this->common_model->update('fee_types',$this->data['Data'],$arrConditions);
							}
							else
							{
								$Id=$this->common_model->insert('fee_types',$this->data['Data']);
							}
							unset($this->data['Data']);
						}
					
						if($this->input->post('isActive',TRUE))
						{
							$this->data['Data']['isActive']    =   '1';
						}
						else
						{
							$this->data['Data']['isActive']    =   '0';
						}

						//$insert_data['creation_time']	=$this->getDateTime('DateTime');
						$arrMessages[] = $this->lang->line('feeTypeAdded');$hasError=false;
						$Id=$this->common_model->insert('fee_types',$this->data['Data'], 1);
						unset($this->data['Data']);
					}
					else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
				
				$this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
			
				$this->data['fee_head'] = $this->common_model->findAll('select a.* from fee_types a inner join    acedemic_years AY on a.academicYearId = AY.id where (NOW() BETWEEN AY.startDate AND AY.endDate)');
			
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
			public function annual_fee_coll()
			{
				$this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;    
				$sessData = $this->session->all_userdata();
				
				$this->data['fee_types'] = $this->common_model->findAll('SELECT a.* FROM fee_types a where a.academicYearId = '.$sessData['academic_year']);
					
				$query = 'SELECT (sum(head1_apr) + sum(head1_may) + sum(head1_jun) + sum(head1_jul) + sum(head1_aug) + sum(head1_sep) + sum(head1_oct) + sum(head1_nov) + sum(head1_dec) + sum(head1_jan) + sum(head1_feb) + sum(head1_mar)) as head1, (sum(head2_apr) + sum(head2_may) + sum(head2_jun) + sum(head2_jul) + sum(head2_aug) + sum(head2_sep) + sum(head2_oct) + sum(head2_nov) + sum(head2_dec) + sum(head2_jan) + sum(head2_feb) + sum(head2_mar)) as head2, (sum(head3_apr) + sum(head3_may) + sum(head3_jun) + sum(head3_jul) + sum(head3_aug) + sum(head3_sep) + sum(head3_oct) + sum(head3_nov) + sum(head3_dec) + sum(head3_jan) + sum(head3_feb) + sum(head3_mar)) as head3, (sum(head4_apr) + sum(head4_may) + sum(head4_jun) + sum(head4_jul) + sum(head4_aug) + sum(head4_sep) + sum(head4_oct) + sum(head4_nov) + sum(head4_dec) + sum(head4_jan) + sum(head4_feb) + sum(head4_mar)) as head4, (sum(head5_apr) + sum(head5_may) + sum(head5_jun) + sum(head5_jul) + sum(head5_aug) + sum(head5_sep) + sum(head5_oct) + sum(head5_nov) + sum(head5_dec) + sum(head5_jan) + sum(head5_feb) + sum(head5_mar)) as head5, (sum(head6_apr) + sum(head6_may) + sum(head6_jun) + sum(head6_jul) + sum(head6_aug) + sum(head6_sep) + sum(head6_oct) + sum(head6_nov) + sum(head6_dec) + sum(head6_jan) + sum(head6_feb) + sum(head6_mar)) as head6, (sum(head7_apr) + sum(head7_may) + sum(head7_jun) + sum(head7_jul) + sum(head7_aug) + sum(head7_sep) + sum(head7_oct) + sum(head7_nov) + sum(head7_dec) + sum(head7_jan) + sum(head7_feb) + sum(head7_mar)) as head7, (sum(head8_apr) + sum(head8_may) + sum(head8_jun) + sum(head8_jul) + sum(head8_aug) + sum(head8_sep) + sum(head8_oct) + sum(head8_nov) + sum(head8_dec) + sum(head8_jan) + sum(head8_feb) + sum(head8_mar)) as head8, (sum(head9_apr) + sum(head9_may) + sum(head9_jun) + sum(head9_jul) + sum(head9_aug) + sum(head9_sep) + sum(head9_oct) + sum(head9_nov) + sum(head9_dec) + sum(head9_jan) + sum(head9_feb) + sum(head9_mar)) as head9, (sum(head10_apr) + sum(head10_may) + sum(head10_jun) + sum(head10_jul) + sum(head10_aug) + sum(head10_sep) + sum(head10_oct) + sum(head10_nov) + sum(head10_dec) + sum(head10_jan) + sum(head10_feb) + sum(head10_mar)) as head10, (sum(head11_apr) + sum(head11_may) + sum(head11_jun) + sum(head11_jul) + sum(head11_aug) + sum(head11_sep) + sum(head11_oct) + sum(head11_nov) + sum(head11_dec) + sum(head11_jan) + sum(head11_feb) + sum(head11_mar)) as head11, (sum(head12_apr) + sum(head12_may) + sum(head12_jun) + sum(head12_jul) + sum(head12_aug) + sum(head12_sep) + sum(head12_oct) + sum(head12_nov) + sum(head12_dec) + sum(head12_jan) + sum(head12_feb) + sum(head12_mar)) as head12, (sum(head13_apr) + sum(head13_may) + sum(head13_jun) + sum(head13_jul) + sum(head13_aug) + sum(head13_sep) + sum(head13_oct) + sum(head13_nov) + sum(head13_dec) + sum(head13_jan) + sum(head13_feb) + sum(head13_mar)) as head13, (sum(head14_apr) + sum(head14_may) + sum(head14_jun) + sum(head14_jul) + sum(head14_aug) + sum(head14_sep) + sum(head14_oct) + sum(head14_nov) + sum(head14_dec) + sum(head14_jan) + sum(head14_feb) + sum(head14_mar)) as head14, (sum(head15_apr) + sum(head15_may) + sum(head15_jun) + sum(head15_jul) + sum(head15_aug) + sum(head15_sep) + sum(head15_oct) + sum(head15_nov) + sum(head15_dec) + sum(head15_jan) + sum(head15_feb) + sum(head15_mar)) as head15, (sum(tp_apr) + sum(tp_may) + sum(tp_jun) + sum(tp_jul) + sum(tp_aug) + sum(tp_sep) + sum(tp_oct) + sum(tp_nov) + sum(tp_dec) + sum(tp_jan) + sum(tp_feb) + sum(tp_mar)) as transport  FROM students a inner join student_fee_details b on a.id = b.student_id where a.tcGenerated!=\'1\' and a.isActive=\'1\' and a.academicYearId = '.$sessData['academic_year'];
				
				$this->data['actual_fee'] = $this->common_model->findAll($query);
				
				$query="SELECT sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, discount FROM student_fees where cancelled!='YES' and academicYearId = ".$sessData['academic_year'] ;
			
				$this->data['fee_paid'] = $this->common_model->findAll($query);
				
				$this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
			}
			
			public function fee_category(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;          
                if($this->input->post('submit',TRUE))
                { 
			
					$this->form_validation->set_rules('fee_cat_name', 'Fee Category Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
						$this->data['arrConditions']['head1'] =   $this->input->post('head1',TRUE);
						$this->data['arrConditions']['head2'] =   $this->input->post('head2',TRUE);
						$this->data['arrConditions']['head3'] =   $this->input->post('head3',TRUE);
						$this->data['arrConditions']['head4'] =   $this->input->post('head4',TRUE);
						$this->data['arrConditions']['head5'] =   $this->input->post('head5',TRUE);
						$this->data['arrConditions']['head6'] =   $this->input->post('head6',TRUE);
						$this->data['arrConditions']['head7'] =   $this->input->post('head7',TRUE);
						$this->data['arrConditions']['head8'] =   $this->input->post('head8',TRUE);
						$this->data['arrConditions']['head9'] =   $this->input->post('head9',TRUE);
						$this->data['arrConditions']['head10'] =   $this->input->post('head10',TRUE);
						$this->data['arrConditions']['head11'] =   $this->input->post('head11',TRUE);
						$this->data['arrConditions']['head12'] =   $this->input->post('head12',TRUE);
						$this->data['arrConditions']['head13'] =   $this->input->post('head13',TRUE);
						$this->data['arrConditions']['head14'] =   $this->input->post('head14',TRUE);
						$this->data['arrConditions']['head15'] =   $this->input->post('head15',TRUE);
						$this->data['arrConditions']['head16'] =   $this->input->post('head16',TRUE);
						
						$this->data['arrConditions']['amt_head1'] =   $this->input->post('amt_head1',TRUE);
						$this->data['arrConditions']['amt_head2'] =   $this->input->post('amt_head2',TRUE);
						$this->data['arrConditions']['amt_head3'] =   $this->input->post('amt_head3',TRUE);
						$this->data['arrConditions']['amt_head4'] =   $this->input->post('amt_head4',TRUE);
						$this->data['arrConditions']['amt_head5'] =   $this->input->post('amt_head5',TRUE);
						$this->data['arrConditions']['amt_head6'] =   $this->input->post('amt_head6',TRUE);
						$this->data['arrConditions']['amt_head7'] =   $this->input->post('amt_head7',TRUE);
						$this->data['arrConditions']['amt_head8'] =   $this->input->post('amt_head8',TRUE);
						$this->data['arrConditions']['amt_head9'] =   $this->input->post('amt_head9',TRUE);
						$this->data['arrConditions']['amt_head10'] =   $this->input->post('amt_head10',TRUE);
						$this->data['arrConditions']['amt_head11'] =   $this->input->post('amt_head11',TRUE);
						$this->data['arrConditions']['amt_head12'] =   $this->input->post('amt_head12',TRUE);
						$this->data['arrConditions']['amt_head13'] =   $this->input->post('amt_head13',TRUE);
						$this->data['arrConditions']['amt_head14'] =   $this->input->post('amt_head14',TRUE);
						$this->data['arrConditions']['amt_head15'] =   $this->input->post('amt_head15',TRUE);
						$this->data['arrConditions']['amt_head16'] =   $this->input->post('amt_head16',TRUE);
						
						$this->data['arrConditions']['type1'] =   $this->input->post('distype1',TRUE);
						$this->data['arrConditions']['type2'] =   $this->input->post('distype2',TRUE);
						$this->data['arrConditions']['type3'] =   $this->input->post('distype3',TRUE);
						$this->data['arrConditions']['type4'] =   $this->input->post('distype4',TRUE);
						$this->data['arrConditions']['type5'] =   $this->input->post('distype5',TRUE);
						$this->data['arrConditions']['type6'] =   $this->input->post('distype6',TRUE);
						$this->data['arrConditions']['type7'] =   $this->input->post('distype7',TRUE);
						$this->data['arrConditions']['type8'] =   $this->input->post('distype8',TRUE);
						$this->data['arrConditions']['type9'] =   $this->input->post('distype9',TRUE);
						$this->data['arrConditions']['type10'] =   $this->input->post('distype10',TRUE);
						$this->data['arrConditions']['type11'] =   $this->input->post('distype11',TRUE);
						$this->data['arrConditions']['type12'] =   $this->input->post('distype12',TRUE);
						$this->data['arrConditions']['type13'] =   $this->input->post('distype13',TRUE);
						$this->data['arrConditions']['type14'] =   $this->input->post('distype14',TRUE);
						$this->data['arrConditions']['type15'] =   $this->input->post('distype15',TRUE);
						$this->data['arrConditions']['type16'] =   $this->input->post('distype16',TRUE);
						
						
						$this->data['finalhead'] = "";
				
						
						
						for($i=1;$i<=15;$i++)
						{
							if($this->data['arrConditions']['amt_head'.$i]!=null)
							{
								$this->data['finalhead'] = $this->data['finalhead'] . $this->data['arrConditions']['head'.$i] . "-" . $this->data['arrConditions']['amt_head'.$i];
								
								$this->data['finalhead'] = $this->data['finalhead'] ." & ";
							}
						}
						
						$this->data['finalhead'] = substr($this->data['finalhead'], 0, -2);
						if($this->check_value_exists('fee_dis_category','fee_category',$this->data['finalhead']))
						{
							$this->session->set_flashdata('dup_msg','Fee Category already exists.');
							redirect_back();
						}
						for($i=1;$i<=16;$i++)
						{
							if($this->data['arrConditions']['amt_head'.$i]!=null)
							{
								$this->data['Data']['head'] = "head" . $i;
								$this->data['Data']['value'] = $this->data['arrConditions']['amt_head'.$i]; 
								$this->data['Data']['type'] = $this->data['arrConditions']['type'.$i];  
								$this->data['Data']['fee_category'] = $this->data['finalhead'];
								$this->data['Data']['fee_category_name'] = $this->input->post('fee_cat_name',TRUE);
								$this->data['Data']['academic_year'] = $this->session->userdata['academic_year'];
								$this->data['Data']['created_by'] = $this->userId;
								$Id=$this->common_model->insert('fee_dis_category',$this->data['Data']);
							}
						}
						$arrMessages[] = $this->lang->line('feeCatAdded');$hasError=false;
					}
					else{
						 $arrMessages=$this->form_validation->error_array();
					}
					
                }
				
				$sql = "Select fee_category_name, 
					max(case when `head` ='head1'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head1, 
					max(case when `head` ='head2'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head2,
					max(case when `head` ='head3'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head3, 
					max(case when `head` ='head4'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head4, 
					max(case when `head` ='head5'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head5,
					max(case when `head` ='head6'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head6, 
					max(case when `head` ='head7'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head7, 
					max(case when `head` ='head8'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head8,
					max(case when `head` ='head9'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head9, 
					max(case when `head` ='head10'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head10,
					max(case when `head` ='head11'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head11,
					max(case when `head` ='head12'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head12,
					max(case when `head` ='head13'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head13,
					max(case when `head` ='head14'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head14,
					max(case when `head` ='head15'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as head15,
					max(case when `head` ='head11'  then concat(value,if(type='PERCENT' , '%' , ' Rs')) end) as transport

					from fee_dis_category where academic_year = ".$this->session->userdata['academic_year']." group by fee_category";
					
				$this->data['fee_cat_discount'] = $this->common_model->findAll($sql);
			
				$this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
			
				$this->data['fee_head'] = $this->common_model->findAll('select a.* from fee_types a inner join    acedemic_years AY on a.academicYearId = AY.id where (NOW() BETWEEN AY.startDate AND AY.endDate)');
			
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
			
			
            public function fee_type_listing($start_limit=0){
                
                $query="SELECT FeeType.* FROM fee_types FeeType";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_fee_type($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;  
                if($this->input->post('submit',TRUE))
                {
                    //$this->form_validation->set_rules('feeFrequencyId', 'Fee Frequency','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('name', 'Fee Type Name','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        //$this->data['Data']['feeFrequencyId'] =   $this->input->post('feeFrequencyId',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('feeTypeUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('fee_types',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM fee_types WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_fee_type($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT FeeType.* FROM fee_types FeeType WHERE FeeType.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            public function fee_listing($start_limit=0){
                $this->load->helper('form');

                $arrFilterSelected  =   array();
                $varWhereClause =   '';
                if($this->input->get('filters',TRUE)){
                    $arrFilterSelected  =   $this->input->get('filters',TRUE);
                    $arrConditions  =   array();
                    if(!empty($arrFilterSelected['academicYearId']))
                        $arrConditions[]    =   'AcedemicYear.id='.$arrFilterSelected['academicYearId'];
                    if(!empty($arrFilterSelected['feeTypeId']))
                        $arrConditions[]    =   'FeeType.id='.$arrFilterSelected['feeTypeId'];
                    if(!empty($arrFilterSelected['feeHeadId']))
                        $arrConditions[]    =   'FeeHead.id='.$arrFilterSelected['feeHeadId'];

                    if(!empty($arrFilterSelected['classSectionId'])){
                        $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                        $arrConditions[]    =   'FeeClassSectionMap.classId='.$arrClassSection[0];
                        $arrConditions[]    =   'FeeClassSectionMap.sectionId='.$arrClassSection[1];
                    }

                    if(!empty($arrFilterSelected['name']))
                        $arrConditions[]    =   'Fee.name LIKE \'%'.$arrFilterSelected['name'].'%\'';
                    if(count($arrConditions))
                        $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                }

                $query="SELECT Fee.*,
                    AcedemicYear.name acedemicYearName,FeeHead.name feeHead
                    FROM fees Fee
                    INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId
                    INNER JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId=Fee.id 
                    ".$varWhereClause."
                     GROUP BY Fee.id     
                    ";
                            
                $this->get_records($start_limit, $query);
                
                if(!empty($this->data['data_records'])){
                    foreach($this->data['data_records'] as $key=>$row){
                        $feeId=$row['id'];
                        $query='SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name` FROM classes Class 
                            INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id  
                            INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id 
                            INNER JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId='.$feeId.' 
                                AND  (FeeClassSectionMap.classId=Class.id)
                                AND  (FeeClassSectionMap.sectionId=ClassSection.id)
                            ORDER BY Class.flow,ClassSection.flow';
                        $this->data['data_records'][$key]['feeClassSection']=$this->common_model->findAll($query);
                 
                    }
                }

                $arrFilters =   array();

                $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM acedemic_years WHERE isActive=\'1\'');
                $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
                $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
                /*$arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM fee_types WHERE isActive=\'1\'');
                $arrSelectOptions           =   $this->selected_input_options('Fee Type',$arrSelectOptions);
                $selValue   =   !empty($arrFilterSelected['feeTypeId'])?$arrFilterSelected['feeTypeId']:'';
                $arrFilters[]  =   array('title'=>'Fee Type','type'=>'dropdown','options'=>array('name'=>'filters[feeTypeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                */
                
                $arrSelectOptions     =$this->common_model->getClassSectionList();
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
                $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
                $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM fee_head');//WHERE isActive=\'1\'
                //$arrSelectOptions     =$this->common_model->findAll('SELECT AccountName.id,AccountName.ledgerName name FROM account_name AccountName INNER JOIN account_groups AG ON AG.id =AccountName.accountGroupId WHERE (AG.parentGroupId=1)');
                
                $arrSelectOptions           =   $this->selected_input_options('Fee Head',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['feeHeadId'])?$arrFilterSelected['feeHeadId']:'');
                $arrFilters[]  =   array('title'=>'Fee Head','type'=>'dropdown','options'=>array('name'=>'filters[feeHeadId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
               

                //print_r($arrSelectOptions);die;
                //$selValue   =   !empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'';
                //$arrFilters[]  =   array('title'=>'Fee Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
                

                $this->data['arrFilters']   =   $arrFilters;
                //print_r($this->data['arrFilters']);die;
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function add_fee(){
                $this->load->model('common_model');
                $this->data['arrRecord']=array();    
                $arrMessages=array();      
                $hasError=true;       

                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
					$this->form_validation->set_rules('class_id', 'Class','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('new_old', 'New Old','required|alpha_numeric|strip_tags');
                    $aca_year = null;
                    
                    if ($this->form_validation->run() != FALSE)
                    {
						$this->data['arrRecord']['academicYearId'] = $this->input->post('academicYearId',TRUE);
						$this->data['arrRecord']['class_id'] = $this->input->post('class_id',TRUE);
						$this->data['arrRecord']['new_old'] = $this->input->post('new_old',TRUE);
						
						$this->data['class_fee'] = $this->common_model->findAll('SELECT * FROM fees WHERE class_id = '.$this->input->post('class_id',TRUE).' and new_old = "'.$this->input->post('new_old',TRUE).'" and academicYearId = '.$this->input->post('academicYearId',TRUE));
                
						$aca_year = 'and academicYearId = '.$this->input->post('academicYearId',TRUE);
					}
                }
				if($this->input->post('submit1',TRUE))
                {
					$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
					if ($this->form_validation->run() != FALSE)
                    {
						$this->data['Data']['head1_apr'] =   $this->input->post('head1_apr',TRUE);
						$this->data['Data']['head2_apr'] =   $this->input->post('head2_apr',TRUE);
						$this->data['Data']['head3_apr'] =   $this->input->post('head3_apr',TRUE);
						$this->data['Data']['head4_apr'] =   $this->input->post('head4_apr',TRUE);
						$this->data['Data']['head5_apr'] =   $this->input->post('head5_apr',TRUE);
						$this->data['Data']['head6_apr'] =   $this->input->post('head6_apr',TRUE);
						$this->data['Data']['head7_apr'] =   $this->input->post('head7_apr',TRUE);
						$this->data['Data']['head8_apr'] =   $this->input->post('head8_apr',TRUE);
						$this->data['Data']['head9_apr'] =   $this->input->post('head9_apr',TRUE);
						$this->data['Data']['head10_apr'] =   $this->input->post('head10_apr',TRUE);
						$this->data['Data']['head11_apr'] =   $this->input->post('head11_apr',TRUE);
						$this->data['Data']['head12_apr'] =   $this->input->post('head12_apr',TRUE);
						$this->data['Data']['head13_apr'] =   $this->input->post('head13_apr',TRUE);
						$this->data['Data']['head14_apr'] =   $this->input->post('head14_apr',TRUE);
						$this->data['Data']['head15_apr'] =   $this->input->post('head15_apr',TRUE);
						
						$this->data['Data']['head1_may'] =   $this->input->post('head1_may',TRUE);
						$this->data['Data']['head2_may'] =   $this->input->post('head2_may',TRUE);
						$this->data['Data']['head3_may'] =   $this->input->post('head3_may',TRUE);
						$this->data['Data']['head4_may'] =   $this->input->post('head4_may',TRUE);
						$this->data['Data']['head5_may'] =   $this->input->post('head5_may',TRUE);
						$this->data['Data']['head6_may'] =   $this->input->post('head6_may',TRUE);
						$this->data['Data']['head7_may'] =   $this->input->post('head7_may',TRUE);
						$this->data['Data']['head8_may'] =   $this->input->post('head8_may',TRUE);
						$this->data['Data']['head9_may'] =   $this->input->post('head9_may',TRUE);
						$this->data['Data']['head10_may'] =   $this->input->post('head10_may',TRUE);
						$this->data['Data']['head11_may'] =   $this->input->post('head11_may',TRUE);
						$this->data['Data']['head12_may'] =   $this->input->post('head12_may',TRUE);
						$this->data['Data']['head13_may'] =   $this->input->post('head13_may',TRUE);
						$this->data['Data']['head14_may'] =   $this->input->post('head14_may',TRUE);
						$this->data['Data']['head15_may'] =   $this->input->post('head15_may',TRUE);
						
						$this->data['Data']['head1_jun'] =   $this->input->post('head1_jun',TRUE);
						$this->data['Data']['head2_jun'] =   $this->input->post('head2_jun',TRUE);
						$this->data['Data']['head3_jun'] =   $this->input->post('head3_jun',TRUE);
						$this->data['Data']['head4_jun'] =   $this->input->post('head4_jun',TRUE);
						$this->data['Data']['head5_jun'] =   $this->input->post('head5_jun',TRUE);
						$this->data['Data']['head6_jun'] =   $this->input->post('head6_jun',TRUE);
						$this->data['Data']['head7_jun'] =   $this->input->post('head7_jun',TRUE);
						$this->data['Data']['head8_jun'] =   $this->input->post('head8_jun',TRUE);
						$this->data['Data']['head9_jun'] =   $this->input->post('head9_jun',TRUE);
						$this->data['Data']['head10_jun'] =   $this->input->post('head10_jun',TRUE);
						$this->data['Data']['head11_jun'] =   $this->input->post('head11_jun',TRUE);
						$this->data['Data']['head12_jun'] =   $this->input->post('head12_jun',TRUE);
						$this->data['Data']['head13_jun'] =   $this->input->post('head13_jun',TRUE);
						$this->data['Data']['head14_jun'] =   $this->input->post('head14_jun',TRUE);
						$this->data['Data']['head15_jun'] =   $this->input->post('head15_jun',TRUE);
						
						$this->data['Data']['head1_jul'] =   $this->input->post('head1_jul',TRUE);
						$this->data['Data']['head2_jul'] =   $this->input->post('head2_jul',TRUE);
						$this->data['Data']['head3_jul'] =   $this->input->post('head3_jul',TRUE);
						$this->data['Data']['head4_jul'] =   $this->input->post('head4_jul',TRUE);
						$this->data['Data']['head5_jul'] =   $this->input->post('head5_jul',TRUE);
						$this->data['Data']['head6_jul'] =   $this->input->post('head6_jul',TRUE);
						$this->data['Data']['head7_jul'] =   $this->input->post('head7_jul',TRUE);
						$this->data['Data']['head8_jul'] =   $this->input->post('head8_jul',TRUE);
						$this->data['Data']['head9_jul'] =   $this->input->post('head9_jul',TRUE);
						$this->data['Data']['head10_jul'] =   $this->input->post('head10_jul',TRUE);
						$this->data['Data']['head11_jul'] =   $this->input->post('head11_jul',TRUE);
						$this->data['Data']['head12_jul'] =   $this->input->post('head12_jul',TRUE);
						$this->data['Data']['head13_jul'] =   $this->input->post('head13_jul',TRUE);
						$this->data['Data']['head14_jul'] =   $this->input->post('head14_jul',TRUE);
						$this->data['Data']['head15_jul'] =   $this->input->post('head15_jul',TRUE);
						
						$this->data['Data']['head1_aug'] =   $this->input->post('head1_aug',TRUE);
						$this->data['Data']['head2_aug'] =   $this->input->post('head2_aug',TRUE);
						$this->data['Data']['head3_aug'] =   $this->input->post('head3_aug',TRUE);
						$this->data['Data']['head4_aug'] =   $this->input->post('head4_aug',TRUE);
						$this->data['Data']['head5_aug'] =   $this->input->post('head5_aug',TRUE);
						$this->data['Data']['head6_aug'] =   $this->input->post('head6_aug',TRUE);
						$this->data['Data']['head7_aug'] =   $this->input->post('head7_aug',TRUE);
						$this->data['Data']['head8_aug'] =   $this->input->post('head8_aug',TRUE);
						$this->data['Data']['head9_aug'] =   $this->input->post('head9_aug',TRUE);
						$this->data['Data']['head10_aug'] =   $this->input->post('head10_aug',TRUE);
						$this->data['Data']['head11_aug'] =   $this->input->post('head11_aug',TRUE);
						$this->data['Data']['head12_aug'] =   $this->input->post('head12_aug',TRUE);
						$this->data['Data']['head13_aug'] =   $this->input->post('head13_aug',TRUE);
						$this->data['Data']['head14_aug'] =   $this->input->post('head14_aug',TRUE);
						$this->data['Data']['head15_aug'] =   $this->input->post('head15_aug',TRUE);
						
						$this->data['Data']['head1_sep'] =   $this->input->post('head1_sep',TRUE);
						$this->data['Data']['head2_sep'] =   $this->input->post('head2_sep',TRUE);
						$this->data['Data']['head3_sep'] =   $this->input->post('head3_sep',TRUE);
						$this->data['Data']['head4_sep'] =   $this->input->post('head4_sep',TRUE);
						$this->data['Data']['head5_sep'] =   $this->input->post('head5_sep',TRUE);
						$this->data['Data']['head6_sep'] =   $this->input->post('head6_sep',TRUE);
						$this->data['Data']['head7_sep'] =   $this->input->post('head7_sep',TRUE);
						$this->data['Data']['head8_sep'] =   $this->input->post('head8_sep',TRUE);
						$this->data['Data']['head9_sep'] =   $this->input->post('head9_sep',TRUE);
						$this->data['Data']['head10_sep'] =   $this->input->post('head10_sep',TRUE);
						$this->data['Data']['head11_sep'] =   $this->input->post('head11_sep',TRUE);
						$this->data['Data']['head12_sep'] =   $this->input->post('head12_sep',TRUE);
						$this->data['Data']['head13_sep'] =   $this->input->post('head13_sep',TRUE);
						$this->data['Data']['head14_sep'] =   $this->input->post('head14_sep',TRUE);
						$this->data['Data']['head15_sep'] =   $this->input->post('head15_sep',TRUE);
						
						$this->data['Data']['head1_oct'] =   $this->input->post('head1_oct',TRUE);
						$this->data['Data']['head2_oct'] =   $this->input->post('head2_oct',TRUE);
						$this->data['Data']['head3_oct'] =   $this->input->post('head3_oct',TRUE);
						$this->data['Data']['head4_oct'] =   $this->input->post('head4_oct',TRUE);
						$this->data['Data']['head5_oct'] =   $this->input->post('head5_oct',TRUE);
						$this->data['Data']['head6_oct'] =   $this->input->post('head6_oct',TRUE);
						$this->data['Data']['head7_oct'] =   $this->input->post('head7_oct',TRUE);
						$this->data['Data']['head8_oct'] =   $this->input->post('head8_oct',TRUE);
						$this->data['Data']['head9_oct'] =   $this->input->post('head9_oct',TRUE);
						$this->data['Data']['head10_oct'] =   $this->input->post('head10_oct',TRUE);
						$this->data['Data']['head11_oct'] =   $this->input->post('head11_oct',TRUE);
						$this->data['Data']['head12_oct'] =   $this->input->post('head12_oct',TRUE);
						$this->data['Data']['head13_oct'] =   $this->input->post('head13_oct',TRUE);
						$this->data['Data']['head14_oct'] =   $this->input->post('head14_oct',TRUE);
						$this->data['Data']['head15_oct'] =   $this->input->post('head15_oct',TRUE);
						
						$this->data['Data']['head1_nov'] =   $this->input->post('head1_nov',TRUE);
						$this->data['Data']['head2_nov'] =   $this->input->post('head2_nov',TRUE);
						$this->data['Data']['head3_nov'] =   $this->input->post('head3_nov',TRUE);
						$this->data['Data']['head4_nov'] =   $this->input->post('head4_nov',TRUE);
						$this->data['Data']['head5_nov'] =   $this->input->post('head5_nov',TRUE);
						$this->data['Data']['head6_nov'] =   $this->input->post('head6_nov',TRUE);
						$this->data['Data']['head7_nov'] =   $this->input->post('head7_nov',TRUE);
						$this->data['Data']['head8_nov'] =   $this->input->post('head8_nov',TRUE);
						$this->data['Data']['head9_nov'] =   $this->input->post('head9_nov',TRUE);
						$this->data['Data']['head10_nov'] =   $this->input->post('head10_nov',TRUE);
						$this->data['Data']['head11_nov'] =   $this->input->post('head11_nov',TRUE);
						$this->data['Data']['head12_nov'] =   $this->input->post('head12_nov',TRUE);
						$this->data['Data']['head13_nov'] =   $this->input->post('head13_nov',TRUE);
						$this->data['Data']['head14_nov'] =   $this->input->post('head14_nov',TRUE);
						$this->data['Data']['head15_nov'] =   $this->input->post('head15_nov',TRUE);
						
						$this->data['Data']['head1_dec'] =   $this->input->post('head1_dec',TRUE);
						$this->data['Data']['head2_dec'] =   $this->input->post('head2_dec',TRUE);
						$this->data['Data']['head3_dec'] =   $this->input->post('head3_dec',TRUE);
						$this->data['Data']['head4_dec'] =   $this->input->post('head4_dec',TRUE);
						$this->data['Data']['head5_dec'] =   $this->input->post('head5_dec',TRUE);
						$this->data['Data']['head6_dec'] =   $this->input->post('head6_dec',TRUE);
						$this->data['Data']['head7_dec'] =   $this->input->post('head7_dec',TRUE);
						$this->data['Data']['head8_dec'] =   $this->input->post('head8_dec',TRUE);
						$this->data['Data']['head9_dec'] =   $this->input->post('head9_dec',TRUE);
						$this->data['Data']['head10_dec'] =   $this->input->post('head10_dec',TRUE);
						$this->data['Data']['head11_dec'] =   $this->input->post('head11_dec',TRUE);
						$this->data['Data']['head12_dec'] =   $this->input->post('head12_dec',TRUE);
						$this->data['Data']['head13_dec'] =   $this->input->post('head13_dec',TRUE);
						$this->data['Data']['head14_dec'] =   $this->input->post('head14_dec',TRUE);
						$this->data['Data']['head15_dec'] =   $this->input->post('head15_dec',TRUE);
						
						$this->data['Data']['head1_jan'] =   $this->input->post('head1_jan',TRUE);
						$this->data['Data']['head2_jan'] =   $this->input->post('head2_jan',TRUE);
						$this->data['Data']['head3_jan'] =   $this->input->post('head3_jan',TRUE);
						$this->data['Data']['head4_jan'] =   $this->input->post('head4_jan',TRUE);
						$this->data['Data']['head5_jan'] =   $this->input->post('head5_jan',TRUE);
						$this->data['Data']['head6_jan'] =   $this->input->post('head6_jan',TRUE);
						$this->data['Data']['head7_jan'] =   $this->input->post('head7_jan',TRUE);
						$this->data['Data']['head8_jan'] =   $this->input->post('head8_jan',TRUE);
						$this->data['Data']['head9_jan'] =   $this->input->post('head9_jan',TRUE);
						$this->data['Data']['head10_jan'] =   $this->input->post('head10_jan',TRUE);
						$this->data['Data']['head11_jan'] =   $this->input->post('head11_jan',TRUE);
						$this->data['Data']['head12_jan'] =   $this->input->post('head12_jan',TRUE);
						$this->data['Data']['head13_jan'] =   $this->input->post('head13_jan',TRUE);
						$this->data['Data']['head14_jan'] =   $this->input->post('head14_jan',TRUE);
						$this->data['Data']['head15_jan'] =   $this->input->post('head15_jan',TRUE);
						
						$this->data['Data']['head1_feb'] =   $this->input->post('head1_feb',TRUE);
						$this->data['Data']['head2_feb'] =   $this->input->post('head2_feb',TRUE);
						$this->data['Data']['head3_feb'] =   $this->input->post('head3_feb',TRUE);
						$this->data['Data']['head4_feb'] =   $this->input->post('head4_feb',TRUE);
						$this->data['Data']['head5_feb'] =   $this->input->post('head5_feb',TRUE);
						$this->data['Data']['head6_feb'] =   $this->input->post('head6_feb',TRUE);
						$this->data['Data']['head7_feb'] =   $this->input->post('head7_feb',TRUE);
						$this->data['Data']['head8_feb'] =   $this->input->post('head8_feb',TRUE);
						$this->data['Data']['head9_feb'] =   $this->input->post('head9_feb',TRUE);
						$this->data['Data']['head10_feb'] =   $this->input->post('head10_feb',TRUE);
						$this->data['Data']['head11_feb'] =   $this->input->post('head11_feb',TRUE);
						$this->data['Data']['head12_feb'] =   $this->input->post('head12_feb',TRUE);
						$this->data['Data']['head13_feb'] =   $this->input->post('head13_feb',TRUE);
						$this->data['Data']['head14_feb'] =   $this->input->post('head14_feb',TRUE);
						$this->data['Data']['head15_feb'] =   $this->input->post('head15_feb',TRUE);
						
						$this->data['Data']['head1_mar'] =   $this->input->post('head1_mar',TRUE);
						$this->data['Data']['head2_mar'] =   $this->input->post('head2_mar',TRUE);
						$this->data['Data']['head3_mar'] =   $this->input->post('head3_mar',TRUE);
						$this->data['Data']['head4_mar'] =   $this->input->post('head4_mar',TRUE);
						$this->data['Data']['head5_mar'] =   $this->input->post('head5_mar',TRUE);
						$this->data['Data']['head6_mar'] =   $this->input->post('head6_mar',TRUE);
						$this->data['Data']['head7_mar'] =   $this->input->post('head7_mar',TRUE);
						$this->data['Data']['head8_mar'] =   $this->input->post('head8_mar',TRUE);
						$this->data['Data']['head9_mar'] =   $this->input->post('head9_mar',TRUE);
						$this->data['Data']['head10_mar'] =   $this->input->post('head10_mar',TRUE);
						$this->data['Data']['head11_mar'] =   $this->input->post('head11_mar',TRUE);
						$this->data['Data']['head12_mar'] =   $this->input->post('head12_mar',TRUE);
						$this->data['Data']['head13_mar'] =   $this->input->post('head13_mar',TRUE);
						$this->data['Data']['head14_mar'] =   $this->input->post('head14_mar',TRUE);
						$this->data['Data']['head15_mar'] =   $this->input->post('head15_mar',TRUE);
						
						$where_condition ='academicYearId = '.$this->input->post('academicYearId',TRUE).' and class_id = '.$this->input->post('class_id',TRUE).' and new_old = "'.$this->input->post('new_old',TRUE).'"  ' ;
						if($this->check_multiple_value_exists('fees', $where_condition))
						{
							$arrConditions = array('id'=>$this->input->post('id')); 
							$this->common_model->update('fees',$this->data['Data'],$arrConditions);
						}
						else
						{
							$this->data['Data']['academicYearId'] = $this->input->post('academicYearId',TRUE);
							$this->data['Data']['class_id'] = $this->input->post('class_id',TRUE);
							$this->data['Data']['new_old'] = $this->input->post('new_old',TRUE); 
							$Id=$this->common_model->insert('fees',$this->data['Data']);
						}
						unset($this->data['Data']);
						$hasError=false;   
						$arrMessages[]     =$this->lang->line('feeUpdated');
						$hasError=false;
					}
				}
                $this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
                
                $this->data['class'] = $this->common_model->findAll('SELECT id, name FROM classes where isActive=\'1\' ORDER BY id asc ');
				
				$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where 1 = 1 '.$aca_year);
				  
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            
            public function edit_fee($id){ 
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                    //$this->form_validation->set_rules('feeTypeId', 'Fee Type','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('feeHeadId', 'Fee Head','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                    //$this->form_validation->set_rules('name', 'Fee Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('fees', 'Fees','required|alpha_numeric|strip_tags');
                    //$this->form_validation->set_rules('startDate', 'Start Date','required|alpha_numeric|strip_tags');
                    //$this->form_validation->set_rules('endDate', 'End Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('validFrom', 'Valid From','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('validTo', 'Valid To','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('feeCollectionStartDate', 'Collection Start Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('feeCollectionEndDate', 'Collection End Date','required|alpha_numeric|strip_tags');
                   
                    if ($this->form_validation->run() != FALSE)
                    {
                        //$arrClassSection=explode('-',$this->input->post('classSectionId',TRUE));
                        $this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        //$this->data['Data']['feeTypeId'] =   $this->input->post('feeTypeId',TRUE);
                        $this->data['Data']['feeHeadId'] =   $this->input->post('feeHeadId',TRUE);
                        //$this->data['Data']['classId'] =   $arrClassSection[0];
                        //$this->data['Data']['sectionId'] =   $arrClassSection[1];
                        $this->data['Data']['name'] =   '';
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        $this->data['Data']['fees'] =   $this->input->post('fees',TRUE);
                        $this->data['Data']['feeFinePerDay'] =   $this->input->post('feeFinePerDay',TRUE);
                        
                        $this->data['Data']['feeCollectionStartDate'] =   date('Y-m-d 00:00:00',strtotime($this->input->post('feeCollectionStartDate',TRUE)));
                        $this->data['Data']['feeCollectionEndDate'] =   date('Y-m-d 23:59:59',strtotime($this->input->post('feeCollectionEndDate',TRUE)));
                        $this->data['Data']['validFrom'] =   date('Y-m-d 00:00:00',strtotime($this->input->post('validFrom',TRUE)));
                        $this->data['Data']['validTo'] =   date('Y-m-d 23:59:59',strtotime($this->input->post('validTo',TRUE)));
                        //$this->data['Data']['startDate'] =   date('Y-m-d 00:00:00',strtotime($this->input->post('startDate',TRUE)));
                        //$this->data['Data']['endDate'] =   date('Y-m-d 23:59:59',strtotime($this->input->post('endDate',TRUE)));
                        
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        
                        $arrErrors=array();
                        
                        //get acdemic year start, end date
                        $arrAcedemicYearData=$this->common_model->academic_year_details($this->data['Data']['academicYearId']);
                        if(!empty($arrAcedemicYearData)){
                            /*if(!$this->is_dates_between_dates(array('startDate'=>$this->data['Data']['startDate'],'endDate'=>$this->data['Data']['endDate'],'dateFrom'=>$arrAcedemicYearData['startDate'],'dateTo'=>$arrAcedemicYearData['endDate']))){
                                $arrErrors[]='invalid start date / end date.';
                            }else */
                            if(!$this->is_dates_between_dates(array('startDate'=>$this->data['Data']['validFrom'],'endDate'=>$this->data['Data']['validTo'],'dateFrom'=>$arrAcedemicYearData['startDate'],'dateTo'=>$arrAcedemicYearData['endDate']))){
                                $arrErrors[]='invalid valid from / valid to date.';
                            }else if(!$this->is_dates_between_dates(array('startDate'=>$this->data['Data']['feeCollectionStartDate'],'endDate'=>$this->data['Data']['feeCollectionEndDate'],'dateFrom'=>$this->data['Data']['validFrom'],'dateTo'=>$this->data['Data']['validTo']))){
                                $arrErrors[]='invalid fee collection date range.';
                            }
                        }else{
                            $arrErrors[]='invalid academic year choosen.';
                        }
                        
                        if(count($arrErrors)==0){
                            
                            $arrClassSections=$this->input->post('classSectionId',TRUE);
                            foreach($arrClassSections as $arrClassSection){
                                $arrClassSection=explode('-',$arrClassSection);
                                $arrOptions=array('academicYearId'=>$this->data['Data']['academicYearId'],
                                            'feeHeadId'=>$this->data['Data']['feeHeadId'], 
                                            'classId'=>$arrClassSection[0],
                                            'sectionId'=>$arrClassSection[1], 
                                            'validFrom'=>$this->data['Data']['validFrom'], 
                                            'validTo'=>$this->data['Data']['validTo'], 
                                            'id'=>$id);
                                $varIsExist=$this->common_model->fee_combination_exist($arrOptions);
                                if($varIsExist && count($arrErrors)==0){
                                    $arrErrors[]='fee combination already exist.';
                                }
                            }
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        if(count($arrErrors)==0){
                            $arrMessages[]     =$this->lang->line('feeUpdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('fees',$this->data['Data'],$arrConditions);
                            
                            $this->common_model->delete('fee_class_section_map',array('feeId'=>$id));
                            
                            
                            unset($this->data['Data']);
                            $this->common_model->addCreateModified=false;
                            $arrClassSections=$this->input->post('classSectionId',TRUE);
                            foreach($arrClassSections as $arrClassSection){
                                $arrClassSection=explode('-',$arrClassSection);
                                $this->data['Data']['feeId'] =   $id;
                                $this->data['Data']['classId'] =   $arrClassSection[0];
                                $this->data['Data']['sectionId'] =   $arrClassSection[1];
                                
                                
                                $this->common_model->insert('fee_class_section_map',$this->data['Data']);
                            }
                        }else{
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }
                        unset($this->data['Data']);

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM fees WHERE id=".$id;
                
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['acedemicYears']		=$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['academicYearId']);
                
                //$this->data['feeTypes']		=$this->common_model->findAll('SELECT * FROM fee_types WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['feeTypeId']);
                $this->data['feeHeads']     =$this->common_model->findAll('SELECT * FROM fee_head WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['feeHeadId']);
                
                //$this->data['feeHeads']     =$this->common_model->findAll('SELECT AccountName.id,AccountName.ledgerName name FROM account_name AccountName INNER JOIN account_groups AG ON AG.id =AccountName.accountGroupId WHERE (AG.parentGroupId=1 AND AccountName.isActive=\'1\') OR AccountName.id='.$this->data['arrRecord']['feeHeadId']);
                $query='SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, 
                            CONCAT(Class.id,\'-\',ClassSection.id) id,FeeClassSectionMap.feeId FROM classes Class 
                            INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id  
                            INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id 
                            LEFT JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId='.$id.' 
                                AND  (FeeClassSectionMap.classId=Class.id)
                                AND  (FeeClassSectionMap.sectionId=ClassSection.id)
                            WHERE FeeClassSectionMap.feeId IS NOT NULL OR (Class.isActive = \'1\' AND ClassSection.isActive = \'1\')
                            ORDER BY Class.flow,ClassSection.flow';
                $this->data['classSection']		=$this->common_model->findAll($query);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_fee($id){
                 $this->load->model('common_model');

                  //reterive the records by using the primary key
                 $query="SELECT Fee.*,
                     AcedemicYear.name acedemicYearName,FeeHead.name feeHead
                     FROM fees Fee                 
                     INNER JOIn fee_head FeeHead ON FeeHead.id=Fee.feeHeadId AND Fee.id=$id
                     INNER JOIn acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId";
                 $this->data['query']  =   $query;
                 $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                 
                 if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                 {
                     redirect(SITE_REDIRECT_LOGGED);
                 }
                 
                 $query='SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, 
                            CONCAT(Class.id,\'-\',ClassSection.id) id,FeeClassSectionMap.feeId FROM classes Class 
                            INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id  
                            INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id 
                            INNER JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId='.$id.' 
                                AND  (FeeClassSectionMap.classId=Class.id)
                                AND  (FeeClassSectionMap.sectionId=ClassSection.id)
                            ORDER BY Class.flow,ClassSection.flow';
                 $this->data['query']  =   $query;
                 $this->data['arrClassSectionRecord']=$this->common_model->findAll($this->data['query']);
                 
                 //pr($this->data['arrClassSectionRecord']);die;

                 unset($this->data['query']);

                   $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

             }
             
             public function add_education_category(){
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Education Category Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						if($this->check_value_exists('education_category','name',$this->input->post('name')))
                        {
                            $this->session->set_flashdata('dup_msg','Education Category already exists.');
                            redirect_back();
                        }
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $this->load->model('common_model');
                        $arrMessages[]     =$this->lang->line('educationCategoryAdded');$hasError=false;
                        $this->common_model->insert('education_category',$this->data['Data']);
                        unset($this->data['Data']);

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function education_category_listing($start_limit=0){
                
                $query="SELECT * FROM education_category";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_education_category($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('educationCategoryUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('education_category',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                
                //reterive the records by using the primary key
                $this->data['query']  =   "SELECT * FROM education_category WHERE id='$id'";
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_education_category($id){
                $this->load->model('common_model');
                
                //reterive the records by using the primary key
                $this->data['query']  =   "SELECT * FROM education_category WHERE id='$id'";
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                unset($this->data['query']);
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            
            
            public function add_education(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('educationCategoryId', 'Education Category','required|alpha_numeric|strip_tags');
                    
                    $this->form_validation->set_rules('name', 'Education','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
						
                        $this->data['Data']['educationCategoryId'] =   $this->input->post('educationCategoryId',TRUE);
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                       
                        
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						$where_condition ='educationCategoryId = '.$this->input->post('educationCategoryId',TRUE).' and name = "'.$this->input->post('name',TRUE).'"   ' ;
						
						if($this->check_multiple_value_exists('education', $where_condition))
						{
                            $this->session->set_flashdata('dup_msg','Education is already exists.');
                            redirect_back();
                        }
						
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('educationAdded');$hasError=false;
                        $this->common_model->insert('education',$this->data['Data']);
                        unset($this->data['Data']);

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                $this->data['educationCategory']		=$this->common_model->findAll('SELECT * FROM education_category WHERE isActive=\'1\'');
                //print_r($this->data['modules']);die;	
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;	
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function education_listing($start_limit=0){
                
                $query="SELECT Education.*,EducationCategory.name educationCategoryName FROM education Education INNER JOIN education_category EducationCategory ON EducationCategory.id=Education.educationCategoryId";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], ($this->security->xss_clean($this->data)));
            }
            
            public function edit_education($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;     
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('educationCategoryId', 'Education Category','required|alpha_numeric|strip_tags');
                    
                    $this->form_validation->set_rules('name', 'Education','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['educationCategoryId'] =   $this->input->post('educationCategoryId',TRUE);
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                       
                        
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('educationUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('education',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT Education.* FROM education Education INNER JOIN education_category EducationCategory ON EducationCategory.id=Education.educationCategoryId AND Education.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                unset($this->data['query']);
                
                $this->data['educationCategory']		=$this->common_model->findAll('SELECT * FROM education_category EducationCategory WHERE EducationCategory.isActive=\'1\' OR EducationCategory.id='.$this->data['arrRecord']['educationCategoryId']);
                //print_r($this->data['modules']);die;
                
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function view_education($id){
                $this->load->model('common_model');
                
                 //reterive the records by using the primary key
                $query="SELECT EducationCategory.name educationCategoryName,Education.* FROM education Education INNER JOIN education_category EducationCategory ON EducationCategory.id=Education.educationCategoryId AND Education.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                unset($this->data['query']);
                
               
                
                
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
            

            public function add_holiday(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;      
                //$isClassHolidayAccess=$this->check_url_access('conf/class_holiday');
                $isClassHolidayAccess=1;     
                if($this->input->post('submit',TRUE))
                {
                    //$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('name', 'Holiday Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('holidayStartDate', 'Holiday Start Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('holidayEndDate', 'Holiday End Date','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {

                        //$this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        $this->data['Data']['academicYearId']=0;
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['holidayStartDate'] =   $this->input->post('holidayStartDate',TRUE);
                        $this->data['Data']['holidayEndDate'] =   $this->input->post('holidayEndDate',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        $arrErrors  =   array();
                        /*$arrAcedemicYearData=$this->common_model->academic_year_details($this->data['Data']['academicYearId']);
                        if(!empty($arrAcedemicYearData)){
                            if(!$this->is_dates_between_dates(array('startDate'=>$this->data['Data']['holidayDate'],'endDate'=>$this->data['Data']['holidayDate'],'dateFrom'=>$arrAcedemicYearData['startDate'],'dateTo'=>$arrAcedemicYearData['endDate']))){
                                $arrErrors[]='invalid holiday date.';
                            }
                        }else{
                            $arrErrors[]='invalid academic year choosen.';
                        }*/
                        $arrClassSectionId=array('0-0');
                        if(!empty($isClassHolidayAccess) && $this->input->post('classSectionId',TRUE)){
                            $arrClassSectionId=$this->input->post('classSectionId',TRUE);
                        }
                        $arrAllClassSection=array();
                        if(strtotime($this->data['Data']['holidayStartDate'])>strtotime($this->data['Data']['holidayEndDate'])){
                            $arrErrors[]='Invalid Holiday Interval.';
                        }else{
                            $holidayExist=false;
                            foreach($arrClassSectionId as $clSecIds){
                                $classId=0;$sectionId=0;
                                if(!empty($clSecIds)){
                                    $arrAllClassSection[]=$clSecIds;

                                    $arrClassSecId=explode('-',$clSecIds);
                                    $classId=$arrClassSecId[0];
                                    $sectionId=$arrClassSecId[1];                                   
                                
                                }
                                if($this->_is_holiday_exist($this->data['Data']['holidayStartDate'],$this->data['Data']['holidayEndDate'], $classId, $sectionId))
                                    $holidayExist=true;
                            }

                            if($holidayExist)
                                $arrErrors[]='Holiday already exist.';
                        }
                        

                        if(count($arrErrors)==0){
                            //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('holidayAdded');$hasError=false;
                            foreach($arrAllClassSection as $clSecIds){
                                $arrClassSecId=explode('-',$clSecIds);
                                $this->data['Data']['classId']=$arrClassSecId[0];
                                $this->data['Data']['sectionId']=$arrClassSecId[1];
                                $Id=$this->common_model->insert('holidays',$this->data['Data'], 1);
                            
                            }
                            unset($this->data['Data']);
                            
                        }else{
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }
                        
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                if(!empty($isClassHolidayAccess)){
                    $arrSelectOptions     =$this->common_model->getClassSectionList();
                    $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                    $this->data['arrClassSection']   =   $arrSelectOptions;  
                }
                

                //$this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function holiday_listing($start_limit=0){
				
                $arrFilterSelected  =   array();
                $varWhereClause =   '';
                $arrConditions  =   array();
				
                //$isClassHolidayAccess=$this->check_url_access('conf/class_holiday');
                $isClassHolidayAccess=1;

                if($this->input->get('filters',TRUE)){
					$arrFilterSelected = $this->input->get('filters',TRUE);

					if(!empty($arrFilterSelected['startDate']))
						$arrConditions[]    =   'Holiday.holidayStartDate>=\''.$arrFilterSelected['startDate'].'\'';

					if(!empty($arrFilterSelected['endDate']))
						$arrConditions[]    =   'Holiday.holidayEndDate<=\''.$arrFilterSelected['endDate'].'\'';

					if(!empty($isClassHolidayAccess) && !empty($arrFilterSelected['classSectionId'])){
						$arrClassSec=explode('-',$arrFilterSelected['classSectionId']);
						$arrConditions[]    =   'Holiday.classId='.$arrClassSec[0];
						$arrConditions[]    =   'Holiday.sectionId='.$arrClassSec[1];
					}
					
					if(!empty($arrFilterSelected['name']))
						$arrConditions[]    =   'Holiday.name LIKE \'%'.$arrFilterSelected['name'].'%\'';
				}
				
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

                $query="SELECT Holiday.*
                    FROM holidays Holiday
                     $varWhereClause
                    ORDER BY Holiday.holidayStartDate DESC
                    ";
                $this->data['arrResult']=$this->get_records($start_limit, $query);

                $arrFilters =   array();

                $selValue = html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
                $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
                
                $selValue = html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
                $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));

                $arrSelectOptions     =$this->common_model->getClassSectionList();
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $this->data['arrClassSection']   =   $arrSelectOptions;  

                if(!empty($isClassHolidayAccess)){
                    $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
                    $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                }

                $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
                $arrFilters[]  =   array('title'=>'Holiday Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
                $this->data['arrFilters']   =   $arrFilters;
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], $this->data);
            }
            
            public function edit_holiday($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 

                //$isClassHolidayAccess=$this->check_url_access('conf/class_holiday');
                $isClassHolidayAccess=1;

                if($this->input->post('submit',TRUE))
                {
                    //$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('name', 'Holiday Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('holidayStartDate', 'Holiday Start Date','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('holidayEndDate', 'Holiday End Date','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        //$this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        $this->data['Data']['academicYearId']=0;
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['holidayStartDate'] =   $this->input->post('holidayStartDate',TRUE);
                        $this->data['Data']['holidayEndDate'] =   $this->input->post('holidayEndDate',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        $arrErrors  =   array();

                        $classSecId='0-0';
                        if(!empty($isClassHolidayAccess) && $this->input->post('classSectionId',TRUE)){
                            $classSecId=$this->input->post('classSectionId',TRUE);
                        }

                        if(strtotime($this->data['Data']['holidayStartDate'])>strtotime($this->data['Data']['holidayEndDate'])){
                            $arrErrors[]='Invalid Holiday Interval.';
                        }else{

                            $holidayExist=false;$classId=$sectionId=0;
                            if(!empty($classSecId)){
                                $arrClassSecId=explode('-',$classSecId);
                                $classId=$arrClassSecId[0];
                                $sectionId=$arrClassSecId[1];                                  
                            
                            }
                            $this->data['Data']['classId']=$classId;
                            $this->data['Data']['sectionId']=$sectionId;

                            if($this->_is_holiday_exist($this->data['Data']['holidayStartDate'],$this->data['Data']['holidayEndDate'], $classId, $sectionId, $id))
                                $arrErrors[]='Holiday already exist.';
                        }

                        if(count($arrErrors)==0){
                            //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('holidayUpdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('holidays',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                            
                        }else{
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }
                        
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                //reterive the records by using the primary key
                $query="SELECT Holiday.* FROM holidays Holiday WHERE Holiday.id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                //$this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['academicYearId']);
                
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                $this->data['isClassHolidayAccess']=$isClassHolidayAccess;

                $arrSelectOptions     =$this->common_model->getClassSectionList();
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $this->data['arrClassSection']   =   $arrSelectOptions;

                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

            private function _is_holiday_exist($startDate, $endDate, $classId, $sectionId, $id=0){

                 
                $query='SELECT * FROM holidays Holiday WHERE Holiday.id!='.$id.' 
                AND (
                        (DATE(Holiday.holidayStartDate)>=\''.$startDate.'\' AND DATE(Holiday.holidayStartDate)<=\''.$endDate.'\')';
                $query .=' OR (DATE(Holiday.holidayEndDate)>=\''.$startDate.'\' AND DATE(Holiday.holidayEndDate)<=\''.$endDate.'\')';
                $query .=' OR (DATE(Holiday.holidayStartDate)<=\''.$startDate.'\' AND DATE(Holiday.holidayEndDate)>=\''.$endDate.'\')';
                $query .=' OR (DATE(Holiday.holidayStartDate)>=\''.$startDate.'\' AND DATE(Holiday.holidayEndDate)<=\''.$endDate.'\')
                    )';
                if(empty($classId)){
                    $query .=' AND Holiday.classId=0 AND Holiday.sectionId=0';
                }else{
                    $query .=' AND Holiday.classId IN (0,'.$classId.') AND Holiday.sectionId IN (0,'.$sectionId.')';
                }
                //echo $query.'<br/>';
                $isExist=$this->common_model->get_total_records($query);
                if($isExist){
                    return true;
                }
                return false;
            }

            public function add_leave_type(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Leave Type','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveTypesAdded');$hasError=false;
                        $Id=$this->common_model->insert('leave_types',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function leave_type_listing($start_limit=0){
                
                $query="SELECT * FROM leave_types";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_leave_type($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Leave Type','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveTypesUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('leave_types',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM leave_types WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

            public function add_leave_reason(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Leave Reason','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveReasonAdded');$hasError=false;
                        $Id=$this->common_model->insert('leave_reasons',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function leave_reason_listing($start_limit=0){
                
                $query="SELECT * FROM leave_reasons";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_leave_reason($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Leave Reason','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveReasonUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('leave_reasons',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM leave_reasons WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

            public function add_leave_period(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('name', 'Leave Period','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leavePeriodAdded');$hasError=false;
                        $Id=$this->common_model->insert('leave_period',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function leave_period_listing($start_limit=0){
                
                $query="SELECT * FROM leave_period";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_leave_period($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Leave Period','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leavePeriodUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('leave_period',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM leave_period WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

            public function add_leave(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    
                    $this->form_validation->set_rules('academicYearId', 'Acedemic year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('leaveTypeId', 'Leave Type','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('totalLeave', 'Total Leave','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        $this->data['Data']['leaveTypeId'] =   $this->input->post('leaveTypeId',TRUE);
                        $this->data['Data']['totalLeave'] =   $this->input->post('totalLeave',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						if($this->check_value_exists('leaves','leaveTypeId',$this->input->post('leaveTypeId')))
                        {
                            $this->session->set_flashdata('dup_msg','Leave already exists.');
                            redirect_back();
                        }
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveAdded');$hasError=false;
                        $Id=$this->common_model->insert('leaves',$this->data['Data'], 1);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
                
                $this->data['leaveTypes']     =$this->common_model->findAll('SELECT * FROM leave_types WHERE isActive=\'1\'');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function leave_listing($start_limit=0){
                //Mis MIS management informaation system
                $query="SELECT MisLeave.*,AY.name academicYearName,LT.name leaveType FROM leaves MisLeave
                        INNER JOIN acedemic_years AY ON AY.id=MisLeave.academicYearId
                        INNER JOIN leave_types LT ON LT.id=MisLeave.leaveTypeId
                        ";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_leave($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('academicYearId', 'Acedemic year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('leaveTypeId', 'Leave Type','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('totalLeave', 'Total Leave','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        $this->data['Data']['leaveTypeId'] =   $this->input->post('leaveTypeId',TRUE);
                        $this->data['Data']['totalLeave'] =   $this->input->post('totalLeave',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }


                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('leaveUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('leaves',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                //reterive the records by using the primary key
                $query="SELECT * FROM leaves WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['academicYearId']);
                
                $this->data['leaveTypes']     =$this->common_model->findAll('SELECT * FROM leave_types WHERE isActive=\'1\' OR id='.$this->data['arrRecord']['leaveTypeId']);
                
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }


            public function add_lecture_time_interval(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;           
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('startTime', 'Start Time','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('endTime', 'End Time','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['startTime'] =   $this->input->post('startTime',TRUE);
                        $this->data['Data']['endTime'] =   $this->input->post('endTime',TRUE);
                 
						
                        if(strtotime($this->data['Data']['startTime']) > strtotime($this->data['Data']['endTime']))
                        {
                            $this->session->set_flashdata('dup_msg','Invalid Start and End Time.');
                                redirect_back();    
                        }

                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        $arrErrors  =   array();
                        $query="SELECT * FROM lecture_time_interval WHERE startTime='".$this->data['Data']['startTime']."' AND endTime='".$this->data['Data']['endTime']."'";
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            $arrErrors[]='Duplicate entry.';                        
                        }

                        if(count($arrErrors)==0){
                            //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('lectureTimeIntervalAdded');$hasError=false;
                            $Id=$this->common_model->insert('lecture_time_interval',$this->data['Data'], 1);
                            unset($this->data['Data']);
                            
                        }else{
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }    

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function lecture_time_interval_listing($start_limit=0){
                
                $query="SELECT lectureTimeInterval.*
                    FROM lecture_time_interval lectureTimeInterval";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_lecture_time_interval($id){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true; 
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('startTime', 'Start Time','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('endTime', 'End Time','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                        $this->data['Data']['startTime'] =   $this->input->post('startTime',TRUE);
                        $this->data['Data']['endTime'] =   $this->input->post('endTime',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        $arrErrors  =   array();
                        $query="SELECT * FROM lecture_time_interval WHERE startTime='".$this->data['Data']['startTime']."' AND endTime='".$this->data['Data']['endTime']."' AND id!=".$id;
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            $arrErrors[]='Duplicate entry.';                        
                        }
                        $query="SELECT * FROM lecture_time_table WHERE lectureIntervalId=".$id;
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            //$arrErrors[]='Time Interval can not be change.';
                        }
                        if(count($arrErrors)==0){
                            //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                            $arrMessages[]     =$this->lang->line('lectureTimeIntervalUpdated');$hasError=false;
                            $arrConditions=array('id'=>$id);
                            $this->common_model->update('lecture_time_interval',$this->data['Data'],$arrConditions);
                            unset($this->data['Data']);
                            
                        }else{
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }
                        
                        
                        

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }

                //reterive the records by using the primary key
                $query="SELECT * FROM lecture_time_interval WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                
                
                unset($this->data['query']);
                
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

           public function add_lecture_time_table(){
                $this->load->model('common_model');
                $arrMessages=array();      
                $hasError=true;         
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('subjectId', 'Subject','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('weekDay', 'Week Day','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('lectureIntervalId', 'Lecture Time','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('staffId', 'Staff','required|alpha_numeric|strip_tags');

                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                        $arrClassSectionId =   explode("-",$this->input->post('classSectionId',TRUE));
                        $this->data['Data']['classId']=$arrClassSectionId[0];
                        $this->data['Data']['sectionId']=$arrClassSectionId[1];
                        $this->data['Data']['subjectId'] =   $this->input->post('subjectId',TRUE);
                        $this->data['Data']['weekDay'] =   $this->input->post('weekDay',TRUE);
                        $this->data['Data']['lectureIntervalId'] =   $this->input->post('lectureIntervalId',TRUE);
                        $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }

                        

                        $arrErrors  =   array();
                        
                        if(count($arrErrors)==0){
                            $arrTimeTableData=array();
                            //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                            if(!empty($this->data['arrRecord']['id'])){
                                $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                                $this->data['arrRecord']=$this->data['Data'];
                                $arrTimeTableData[]=$this->data['Data'];
                                
                            }else{
                                $arrValidWeekDays=array();
                                $arrWeekDays=$this->data['Data']['weekDay'];
                                if(is_array($arrWeekDays)){
                                    foreach($arrWeekDays as $dayWeek){
                                        if(!empty($dayWeek)){
                                            $arrValidWeekDays[]=$dayWeek;
                                        }
                                    }
                                    foreach($arrValidWeekDays as $dayWeek){
                                        $this->data['Data']['weekDay']=$dayWeek;
                                        $arrTimeTableData[]=$this->data['Data'];
                                    }
                                }else{
                                    $arrTimeTableData[]=$this->data['Data'];
                                }
                                
                                
                            }

                            $validTTDataCount=0;
                            $arrStaffBusyWithLectureString=array();
                              $i=1;
                            foreach($arrTimeTableData as $arrTTData){
                                $arrStaffWeekDayLecture=$this->_check_staff_lecture_availability($arrTTData);
                                if(empty($arrStaffWeekDayLecture)){
                                    $validTTDataCount++;                                
                                }else{
                                    $staffBusyString='Class already having lecture '.$arrStaffWeekDayLecture[0]['className'].'-'.$arrStaffWeekDayLecture[0]['sectionName'];
                                    if(!empty($arrStaffWeekDayLecture[0]['lectureIntervalName'])){
                                        $staffBusyString .=' ,'.$arrStaffWeekDayLecture[0]['lectureIntervalName'];
                                    }
                                    $staffBusyString .=' ('.date('H:i',strtotime($arrStaffWeekDayLecture[0]['startTime']));
                                    $staffBusyString .='-'.date('H:i',strtotime($arrStaffWeekDayLecture[0]['endTime'])).')';
                                    $arrErrors[]=$staffBusyString;
                                }

                            }
                            //echo '<pre>'.$validTTDataCount;print_r($this->data['Data']);print_r($arrTimeTableData);die;
                            //$available=$this->_check_staff_lecture_availability($this->data['Data']);
                            if($validTTDataCount==count($arrTimeTableData)){
                                  $i=1;
                                foreach($arrTimeTableData as $arrTTData){
                                    if(!empty($arrTTData['id'])){
                                        if($i==1){
                                        $arrMessages[]     =$this->lang->line('lectureTimeTableUpdated');
                                       }
                                        $arrConditions=array('id'=>$arrTTData['id']);
                                        $arrReponse=$this->common_model->update('lecture_time_table',$arrTTData,$arrConditions);
                                        if(is_array($arrReponse)){
                                            if($arrReponse['code']=='1062')
                                                $arrErrors[]='Duplicate entry'; 
                                            else
                                                $arrErrors[]='Db erro'; 

                                            //$this->data['message']     =implode('<br/>', $arrErrors);
                                            $arrMessages=$arrErrors;
                                        }else{
                                            $hasError=false;
                                        }

                                    }else{
                                        if($i==1){
                                        $arrMessages[] = $this->lang->line('lectureTimeTableAdded');
                                        }
									
                                        $arrReponse=$this->common_model->insert('lecture_time_table',$arrTTData, 1);
                                        if(is_array($arrReponse)){
                                            if($arrReponse['code']=='1062')
                                                $arrErrors[]='Duplicate entry'; 
                                            else
                                                $arrErrors[]='Db2 erro'; 

                                            
                                            //$this->data['message']     =implode('<br/>', $arrErrors);
                                            $arrMessages=$arrErrors;
                                        }else{
                                            $hasError=false;
                                        }
                                           
                                            
                                    }
                                    $i++;
                                }
                                 
                                $this->data['arrRecord']=$arrTimeTableData[0];
                                unset($this->data['Data']);
                            }else{
                                $this->data['arrRecord']=$arrTimeTableData[0];
                                //$arrErrors[]='Staff is not available for selected lecture'; 
                                //$this->data['message']     =implode('<br/>', $arrErrors);
                                $arrMessages=$arrErrors;
                            }
                            
                            
                        }else{
                            $this->data['arrRecord']=$this->data['Data'];
                            //$this->data['message']     =implode('<br/>', $arrErrors);
                            $arrMessages=$arrErrors;
                        }    

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

                }
                $academicYearId=$lectureIntervalId=$subjectId=$staffId=0;
                $classId=$sectionId=0;
                $addLectureTimeTable=1;
                if(!empty($this->data['arrRecord']['id'])){
                    $academicYearId=$this->data['arrRecord']['academicYearId'];
                    $lectureIntervalId=$this->data['arrRecord']['lectureIntervalId']; 
                    $subjectId=$this->data['arrRecord']['subjectId']; 
                    $sectionId=$this->data['arrRecord']['sectionId']; 
                    $classId=$this->data['arrRecord']['classId']; 
                    $staffId=$this->data['arrRecord']['staffId'];   
                    $addLectureTimeTable=0;        
                }
                $this->data['addLectureTimeTable']=$addLectureTimeTable;
                $this->data['arrAcedemicYears']     =   $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$academicYearId);
                $this->data['arrTimeInterval']      =   $this->common_model->findAll('SELECT * FROM lecture_time_interval WHERE isActive=\'1\' OR id='.$lectureIntervalId);
			
                $this->data['arrSubjects']          =   $this->common_model->findAll('SELECT * FROM subjects WHERE isActive=\'1\' OR id='.$subjectId);
                $this->data['arrClassSection']      =   $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND (Class.isActive=\'1\' OR Class.id='.$classId.') INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND (ClassSection.isActive=\'1\' OR ClassSection.id='.$sectionId.') ORDER BY Class.flow,ClassSection.flow');
                $this->data['arrWeekDays']          =   unserialize(WEEK_DAYS);
                $this->data['arrStaffs']            =   $this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND isActive=\'1\' AND (id!=1 OR id='.$staffId.')');
                $this->data['arrMessages']=$arrMessages;
                $this->data['hasError']=$hasError;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }

            private function _check_staff_lecture_availability($arrData){
                $available=false; $id=0;
                if(!empty($arrData['id'])){
                    $id=$arrData['id'];
                }
				
                $arrStaffWeekDayLecture=array();
                $query='SELECT Class.name className,ClassSection.name sectionName, 
                        LTI.name lectureIntervalName,LTI.startTime,LTI.endTime
                        FROM lecture_time_table LTT 
                        INNER JOIN classes Class ON Class.id=LTT.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                        INNER JOIN lecture_time_interval LTI ON LTI.id=LTT.lectureIntervalId
                        WHERE LTT.id!='.$id.' AND LTT.academicYearId='.$arrData['academicYearId'].' 
                        AND LTT.weekDay='.$arrData['weekDay'].' 
						and LTT.classId = '.$arrData['classId'].' 
						and LTT.sectionId = '.$arrData['sectionId'].' 
                        AND LTT.lectureIntervalId='.$arrData['lectureIntervalId'].' 
                       
						';
						
						 //AND LTT.staffId='.$arrData['staffId'].'
                $arrStaffWeekDayLecture=$this->common_model->findAll($query);
                if(empty($arrStaffWeekDayLecture)){
                    $query='SELECT Class.name className,ClassSection.name sectionName, 
                        LTI.name lectureIntervalName,LTI.startTime,LTI.endTime
                         FROM lecture_time_table LTT 
                        INNER JOIN classes Class ON Class.id=LTT.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                        INNER JOIN lecture_time_interval LTI ON LTT.id!='.$id.' AND LTT.academicYearId='.$arrData['academicYearId'].' AND LTT.weekDay='.$arrData['weekDay'].' AND LTI.id=LTT.lectureIntervalId AND LTT.staffId='.$arrData['staffId'].'
                        INNER JOIN lecture_time_interval LTI1 ON ((LTI1.startTime>LTI.startTime AND LTI1.startTime<LTI.endTime) OR (LTI1.endTime>LTI.startTime AND LTI1.endTime<LTI.endTime)) 
                        AND LTI1.id='.$arrData['lectureIntervalId'].'
                        ';
                    $arrStaffWeekDayLecture=$this->common_model->findAll($query);
                    if(empty($arrStaffWeekDayLecture)){
                        $available=true;
                    }
                }

                return $arrStaffWeekDayLecture;
            }
            
            public function lecture_time_table_listing($start_limit=0){
                $varWhereClause='';
                if($this->input->get('filters',TRUE)){
                    $arrFilterSelected  =   $this->input->get('filters',TRUE);
                    $arrConditions  =   array();
                    if(!empty($arrFilterSelected['academicYearId']))
                        $arrConditions[]    =   'AY.id='.$arrFilterSelected['academicYearId'];

                    if(!empty($arrFilterSelected['classSectionId'])){
                        $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                        $arrConditions[]    =   'Class.id='.$arrClassSection[0];
                        $arrConditions[]    =   'ClassSection.id='.$arrClassSection[1];
                    }

                    if(!empty($arrFilterSelected['staffId']))
                        $arrConditions[]    =   'Staff.id='.$arrFilterSelected['staffId'];

                    if(count($arrConditions))
                        $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                }


                $query="SELECT LTT.*,AY.name academicYearName,LTI.startTime,LTI.endTime,LTI.name timeIntervalName,
                        CONCAT(Class.name,'-',ClassSection.name) className,Subject.name subjectName,
                        Staff.firstName,Staff.middleName,Staff.lastName
                    FROM lecture_time_table LTT
                    INNER JOIN lecture_time_interval LTI ON LTI.id=LTT.lectureIntervalId
                    INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId
                    INNER JOIN classes Class ON Class.id=LTT.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                    INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                    INNER JOIN staffs Staff ON Staff.id=LTT.staffId
                    ".$varWhereClause;

                $arrFilters =   array();

                $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM acedemic_years WHERE isActive=\'1\'');
                $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
                $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
                $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
               
                $arrSelectOptions     =$this->common_model->findAll('SELECT id,CONCAT(firstName,\' (\',username,\')\') name FROM staffs WHERE staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND (id!=1)');
                $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:'');
                $arrFilters[]  =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
               
                $this->data['arrFilters']   =   $arrFilters;
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                $this->data['arrWeekDays']=unserialize(WEEK_DAYS);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
            public function edit_lecture_time_table($id){
                $this->load->model('common_model');
                

                //reterive the records by using the primary key
                $query="SELECT * FROM lecture_time_table WHERE id=".$id;
                
                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }           
                
                unset($this->data['query']);  
               //echo '<pre>'; print_r($this);die;
                $this->data['view_file_path']=$this->uri->segments[1].'/add_lecture_time_table';          
                $this->add_lecture_time_table();
            }
			
		public function cheque_bounce($start_limit=0){
            $this->isListingPage=true;
			$hasError=true;   
            $this->load->helper('date');
            $arrFilterSelected=array();
            $acedemicYearQuery='(NOW() BETWEEN AcedemicYear.startDate AND AcedemicYear.endDate)';
            $varWhereClause='';
			$this->data['visibility'] = 0;
			if($this->input->post('submit',TRUE))
			{

				$this->form_validation->set_rules('date_from', 'Date from','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('date_to', 'Date to','required|alpha_numeric|strip_tags');
				if ($this->form_validation->run() != FALSE)
                {
					$hasError=false;   
					$this->data['fee_types'] = $this->common_model->findAll('SELECT a.* FROM fee_types a INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=a.academicYearId where  '.$acedemicYearQuery.'');
						
					$this->data['visibility'] = 1;
					$date_from  =   $this->input->post('date_from',TRUE);
					$date_to  =   $this->input->post('date_to',TRUE);
					$cheque_bounce  =   $this->input->post('cheque_bounce',TRUE);
					
					
					$arrConditions = 'date(Fee.created)>=\''.date('Y-m-d',strtotime($date_from)).'\'';
					$arrConditions .= ' and date(Fee.created)<=\''.date('Y-m-d',strtotime($date_to)).'\'';
					if($cheque_bounce == 1)
					{
						$this->data['cheque_bounce'] = 1;
						$arrConditions .= ' and cancelled = "'.YES.'"';
					}

					$varWhereClause =   ' WHERE '. $arrConditions;
				
					$query='SELECT  GROUP_CONCAT(month) as month, Student.srId, Fee.created, Student.name, Fee.student_id, rec_no, sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, discount, a.name as mode_name, chq_dd_number, b.bank_name, Fee.cancelled
					FROM student_fees Fee
					INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId AND '.$acedemicYearQuery.'
					INNER JOIN students Student ON Student.id = Fee.student_id 
					inner join payment_modes a on a.id = Fee.mode and a.id = 2
					inner join bank_master b on b.id = Fee.bank_id
					'.$varWhereClause.' GROUP BY Fee.rec_no asc';

					$this->get_records($start_limit, $query);
					
					$this->data['date_from'] =  $date_from;
					
					$this->data['date_to'] = $date_to;
				}
				else{
                        $arrMessages=$this->form_validation->error_array();
                    }
			}
			$this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
			$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
        }
		
    }

    /* End of file conf.php */
    /* Location: ./application/controllers/conf.php */