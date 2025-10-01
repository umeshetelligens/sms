<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Student extends MY_Controller {

	/**
	 * Student controller.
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
		
        public function gate_pass($id){
			$this->load->model('student_model');
			$query   =   'SELECT * FROM   student_gate_pass WHERE student_id = "'.$id.'"           ';
			$this->data['arrGatePass']    =   $this->student_model->findAll($query);       
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        
    
        public function add($id)
        { 
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;      
			
            if($this->input->post('submit',TRUE))
            {
                $this->data['Data']['student_id'] =  $id;
                $this->data['Data']['gardien_name'] =   $this->input->post('gardien_name',TRUE);
                $this->data['Data']['contact_no'] =   $this->input->post('contact_no',TRUE);
                $this->data['Data']['address'] =   $this->input->post('address',TRUE);
                $this->data['Data']['photo'] =   $this->input->post('photo',TRUE);
                $this->data['Data']['relationship'] =   $this->input->post('relationship',TRUE);
                $this->data['Data']['created_by'] =   $this->user_id;          
			                   
                $this->form_validation->set_rules('gardien_name', 'Gardien Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('contact_no', 'Contact No.','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('photo', 'Photo','required|alpha_numeric|strip_tags');
                 $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }              
                if ($this->form_validation->run() != FALSE)
                {
                   
                        $hasError=false;
                        $Id=$this->student_model->insert('student_gate_pass',$this->data['Data'], 1);						
                            if(!empty($this->data['image_uploaded_data'])){
                            //resize the image with new name
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$Id.$this->data['image_uploaded_data']['file_ext'];
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->staff_model->update('student_gate_pass',array('photo'=>$imageName), array('id'=>$Id));
                        }                    
             
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
       
            
	      
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function sr_register_listing($start_limit=0){
            $this->data['isSRRegister']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit));
        }
        public function receive_transport_fees_listing($start_limit=0){
            $this->data['isReceiveTransportFees']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }

        public function receive_fees_listing($start_limit=0){
            $this->data['isReceiveFees']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }

        public function listing($start_limit=0){
			$this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }
        
        public function student_listing($arrOptions){
            $start_limit=$arrOptions['startLimit'];
            $canExport=0;
            if(check_module_action_access($this->data['actionLists'],'student/export')){
                $canExport=1;
            }
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $downloadData=0;
            $arrConditions  =   array();
            $orderBy='Student.srId DESC';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                //echo '<pre>';print_r($arrFilterSelected);
                if(!empty($arrFilterSelected['downloadData']))
                    $downloadData    =   $arrFilterSelected['downloadData'];

              
				$arrConditions[]    =   'Student.academicYearId='.$this->session->userdata['academic_year'];

                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId=\''.$arrFilterSelected['sId'].'\'';

                if(!empty($arrFilterSelected['classID'])){
                    $arrConditions[]    =   'Student.classId='.$arrFilterSelected['classID'];
                }
                
                if(!empty($arrFilterSelected['SectionId'])){
                    $arrConditions[]    =   'Student.sectionId='.$arrFilterSelected['SectionId'];
                }

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Student.name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(isset($arrFilterSelected['status']) && in_array($arrFilterSelected['status'],array('1','0')))
                    $arrConditions[]    =   'Student.isActive=\''.$arrFilterSelected['status'].'\'';

                if(!empty($arrFilterSelected['orderBy']))
                    $orderBy=$arrFilterSelected['orderBy'];

                
            }
			$arrConditions[]    =   'Student.academicYearId='.$this->session->userdata['academic_year'];
			
            if(!empty($arrOptions['tcGenerated']) && in_array($arrOptions['tcGenerated'], array('0','1'))){
                $arrConditions[]    =   'Student.tcGenerated=\''.$arrOptions['tcGenerated'].'\'';
            }
            if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

            if(!empty($downloadData) && !empty($canExport)){
                //download student data as csv
                $this->load->model('student_model');
                $arrStudentDownloadedData   =   $this->student_model->get_student_downloaded_data(array('arrConditions'=>$arrConditions));
                $this->_generate_excel($arrStudentDownloadedData);
            }else{
                $filedExtra=',tPassenger.id transportPassengerId';
                $joinExtra=" LEFT JOIN transport_passangers tPassenger ON Student.id=tPassenger.passangerId AND tPassenger.academicYearId=Student.academicYearId  AND tPassenger.isActive='1'";
                if(!empty($this->data['isReceiveTransportFees'])){
                    $filedExtra=',tPassenger.id transportPassengerId';
                    $joinExtra=" INNER JOIN transport_passangers tPassenger ON Student.id=tPassenger.passangerId AND tPassenger.academicYearId=Student.academicYearId  AND tPassenger.isActive='1'";
                }
                $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherFirstName,
                StudentDetail.fatherMiddleName,StudentDetail.fatherLastName $filedExtra
                    FROM students Student 
                    INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                    $joinExtra
                    ".$varWhereClause ." ORDER BY $orderBy
                ";
				
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;


                $arrFilters =   array();


                $arrSelectOptions     =$this->common_model->findAll('SELECT `name`, id FROM classes WHERE  isActive=\'1\'  ORDER BY flow');
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['classID'])?$arrFilterSelected['classID']:'');
                $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classID]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                $arrSelectOptions     =$this->common_model->findAll('SELECT `name`, id FROM class_sections WHERE isActive=\'1\' ORDER BY flow');
				
                $arrSelectOptions           =   $this->selected_input_options('Section',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['SectionId'])?$arrFilterSelected['SectionId']:'');
                $arrFilters[]  =   array('title'=>'Section','type'=>'dropdown','options'=>array('name'=>'filters[SectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
                $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
                $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
                
                $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
                $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));

                $arrSelectOptions=array();
                $arrSelectOptions[]=array('id'=>'1','name'=>'Active');
                $arrSelectOptions[]=array('id'=>'0','name'=>'In-Active');

                $arrSelectOptions           =   $this->selected_input_options('Status',$arrSelectOptions);
                $selValue = html_escape(isset($arrFilterSelected['status'])?$arrFilterSelected['status']:'');
                $arrFilters[]  =   array('title'=>'Status','type'=>'dropdown','options'=>array('name'=>'filters[status]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                //$selValue   =   !empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'';
                //$arrFilters[]  =   array('title'=>'Registration No.','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));
                
                $arrSelectOptions=array();
                $arrSelectOptions[]=array('id'=>'Student.srId ASC','name'=>'S.R. Id ASC');
                $arrSelectOptions[]=array('id'=>'Student.srId DESC','name'=>'S.R. Id DESC');

                $arrSelectOptions[]=array('id'=>'Student.name ASC','name'=>'Name ASC');
                $arrSelectOptions[]=array('id'=>'Student.name DESC','name'=>'Name DESC');

                $arrSelectOptions[]=array('id'=>'Student.created ASC','name'=>'Created ASC');
                $arrSelectOptions[]=array('id'=>'Student.created DESC','name'=>'Created DESC');

                $arrSelectOptions[]=array('id'=>'Student.modified ASC','name'=>'Modified ASC');
                $arrSelectOptions[]=array('id'=>'Student.modified DESC','name'=>'Modified DESC');

                $arrSelectOptions           =   $this->selected_input_options('Order',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['orderBy'])?$arrFilterSelected['orderBy']:'');
                $arrFilters[]  =   array('title'=>'Order By','type'=>'dropdown','options'=>array('name'=>'filters[orderBy]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                $this->data['arrFilters']   =   $arrFilters;
                $this->data['canExport']   =   $canExport;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
            
        }
        
        public function edit($id){
            $this->load->model('student_model');

            $isEditClass=0;
            $arrMessages=array();
            $hasError=true;
            if(check_module_action_access($this->data['actionLists'], 'student/change_class')){
                $isEditClass=1;
            }
            
            $query="SELECT Student.*,CONCAT(Student.classId,'-',Student.sectionId) classSectionId FROM students Student WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
                 
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['admissionYearId'] =   $this->input->post('admissionYearId',TRUE);
                $this->data['arrRecord']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['username'] =   strtolower($this->input->post('username',TRUE));
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['email'] =   strtolower($this->input->post('email',TRUE));
                $this->data['arrRecord']['enrollmentNo'] =   $this->input->post('enrollmentNo',TRUE);
				$this->data['arrRecord']['house_id']=   $this->input->post('house_id',TRUE);
				$this->data['arrRecord']['category_id']=   $this->input->post('category_id',TRUE);
				$this->data['arrRecord']['religion_id']=   $this->input->post('religion_id',TRUE);
				
                if($isEditClass){
                    $this->data['arrRecord']['classSectionId'] =   $this->input->post('classSectionId',TRUE);
                }
                    

                $this->data['arrRecord']['srId'] =   $this->input->post('srId',TRUE);
                if(SR_ID_IS_VARCHAR=='0')
                    $this->data['arrRecord']['srId']=(int)$this->data['arrRecord']['srId'];

                

                $this->data['arrRecord']['rollNo'] =   $this->input->post('rollNo',TRUE);
                
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                $this->form_validation->set_rules('admissionYearId', 'Admission Year','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');
                if($isEditClass){
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                }                
               

                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
               
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=$this->data['arrRecord'];
                    if($isEditClass){
                        $arrClassSection=explode('-',$this->input->post('classSectionId',TRUE));
                        $this->data['Data']['classId'] =   $arrClassSection[0];
                        $this->data['Data']['sectionId'] =   $arrClassSection[1];
                    }

                    
                    unset($this->data['Data']['classSectionId']);
                    $arrErrors=array();

                    if(empty($this->data['arrRecord']['srId'])){
                        $arrErrors[]=$this->lang->line('invalidSrId');
                    }

                    if(!empty($this->data['Data']['email']) && $this->student_model->email_exist(strtolower($this->data['Data']['email']), $id)){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }

                    if(!empty($this->data['Data']['username'])){
                        if($this->student_model->username_exist(strtolower($this->data['Data']['username']), $id)){
                            $arrErrors[]=$this->lang->line('usernameExist');
                        }                

                    }

                    if($this->student_model->sr_id_exist(strtolower($this->data['Data']['srId']), $id)){
                        $arrErrors[]=$this->lang->line('srIdExist');
                    }
                    
                    if(count($arrErrors)>0){
                        //$this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                       
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('studentUpdated');
				$hasError=false;
                        if($overWriteImage){
                            if(file_exists(FCPATH.'public/site_content/student_images/200X200/'.$this->data['arrRecord']['profilePic']))
                                unlink(FCPATH.'public/site_content/student_images/200X200/'.$this->data['arrRecord']['profilePic']);
                            
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$id.$this->data['image_uploaded_data']['file_ext'];
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->data['Data']['profilePic']=$imageName;
                        }
                      //  pr($this->data['Data']['profilePic']);die;
                        $this->data['Data']['name']=$this->data['Data']['firstName'];
                        if(!empty($this->data['Data']['middleName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                        if(!empty($this->data['Data']['lastName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];
                        
                        $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));
                        //echo '<pre>';print_r($this->data['Data']);die;
                        $studentId=$this->student_model->update('students',$this->data['Data'], array('id'=>$id));
                        $this->data['arrRecord']=$this->data['Data'];
                        $this->data['arrRecord']['classSectionId']=$this->data['Data']['classId'].'-'.$this->data['Data']['sectionId'];
                        
                        unset($this->data['Data']);
                        
                        if($this->input->post('goToNext',TRUE)==1){
                            redirect('/student/student_details/'.$id);
                        }
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['isEditClass']=$isEditClass;
            $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years');
			
			
            $this->data['religion_master'] = $this->common_model->findAll('SELECT * FROM religion_master WHERE is_active=\'1\'');
			
			$this->data['category_master'] = $this->common_model->findAll('SELECT * FROM category_master WHERE is_active=\'1\'');
			
			$this->data['house_master'] = $this->common_model->findAll('SELECT * FROM house_master WHERE is_active=\'1\'');
			
            $this->data['classSection'] = $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
			
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        


          
}

/* End of file staff.php */
/* Location: ./application/controllers/staff.php */
