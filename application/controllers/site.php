<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Site extends MY_Controller {

	/**
	 * Site controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Site/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Site class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }
		

        
        public function add_module(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;      
            if($this->input->post('submit',TRUE))
            {
                
                $this->data['arrRecord']['name'] =   $this->input->post('name',TRUE);
                $this->data['arrRecord']['url'] =   $this->input->post('url',TRUE);
                $this->data['arrRecord']['flow'] =   $this->input->post('flow',TRUE);
                $this->data['arrRecord']['position'] =   $this->input->post('position',TRUE);
                
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('url', 'Url','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Flow','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('position', 'Position','required|alpha_numeric|strip_tags');
                
                
                //print_r($this->input->post('moduleAction',TRUE));
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=$this->data['arrRecord'];
                    $arrErrors=array();
                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                       
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('moduleAdded');$hasError=false;
                        $moduleId=$this->common_model->insert('site_module_name',$this->data['Data'], 1);
                        unset($this->data['Data']);unset($this->data['arrRecord']);
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function module_listing($start_limit=0){
            $query="SELECT * FROM site_module_name";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function view_module($id){
            $this->load->model('common_model');
            
             //reterive the records by using the primary key
            $query="SELECT * FROM site_module_name WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            
            
            unset($this->data['query']);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

         public function search(){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $downloadData=0;
            $arrConditions  =   array();
            $orderBy='Student.srId DESC';

         
            if($this->input->get('q')){
               $arrFilterSelected  =   $this->input->get('q');
                  

                if(!empty($arrFilterSelected)){

                    $arrConditions[]    =   'Student.srId=\''.$this->input->get('q').'\' 
                    OR  Student.name LIKE \'%'.$this->input->get('q').'%\'
                    OR Student.firstName LIKE \'%'.$this->input->get('q').'%\'
                    OR Student.lastName LIKE \'%'.$this->input->get('q').'%\'
                    OR Student.middleName LIKE \'%'.$this->input->get('q').'%\'
                    OR Student.registrationNo LIKE \'%'.$this->input->get('q').'%\'
                    OR Student.email LIKE \'%'.$this->input->get('q').'%\' ';
                }
                
            }
            
            if(count($arrConditions)){
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                }

            if(!empty($arrFilterSelected)){
              
               $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherFirstName,
                StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
                    FROM students Student 
                    INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId                  
                    ".$varWhereClause ." ORDER BY $orderBy
                ";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
               }
             $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        
     }
        public function edit_module($id){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            $query="SELECT * FROM site_module_name WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
                 
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['name'] =   $this->input->post('name',TRUE);
                $this->data['arrRecord']['url'] =   $this->input->post('url',TRUE);
                $this->data['arrRecord']['flow'] =   $this->input->post('flow',TRUE);
                $this->data['arrRecord']['position'] =   $this->input->post('position',TRUE);

                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }

                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('url', 'Url','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Flow','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('position', 'Position','required|alpha_numeric|strip_tags');
 
                //print_r($this->input->post('moduleAction',TRUE));
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=$this->data['arrRecord'];
                    $arrErrors=array();
                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                       
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('moduleUpdated');$hasError=false;
                        $moduleId=$this->common_model->update('site_module_name',$this->data['Data'], array('id'=>$id));
                        unset($this->data['Data']);
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function cms_page_listing($start_limit=0){
            $query='SELECT * FROM site_pages';
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
    
        public function add_cms_page(){
            $this->load->model('common_model');
            $this->load->helper('url'); //You should autoload this one ;)
            $this->load->helper('ckeditor');
            
            $arrMessages=array();      
            $hasError=true; 
            //Ckeditor's configuration
            $this->data['ckeditor'] = array(
                                            
                                            //ID of the textarea that will be replaced
                                            'id' 	=> 	'page_content',
                                            'path'	=>	'public/ckeditor',
                                            
                                            //Optionnal values
                                            'config' => array(
                                                              'toolbar' 	=> 	"Full", 	//Using the Full toolbar
                                                              'width' 	=> 	"550px",	//Setting a custom width
                                                              'height' 	=> 	'300px',	//Setting a custom height
                                                              
                                                              ),
                                            
                                            
                                            );
        
        if($this->input->post('submit',TRUE))
        {
                //page_name,page_heading,meta_title,meta_description,meta_keywords,page_content
            $this->data['arrRecord']['page_name'] =   $this->input->post('page_name',TRUE);
            $this->data['arrRecord']['page_heading'] =   $this->input->post('page_heading',TRUE);
            $this->data['arrRecord']['meta_title'] =   $this->input->post('meta_title',TRUE);
            $this->data['arrRecord']['meta_description'] =   $this->input->post('meta_description',TRUE);
            $this->data['arrRecord']['meta_keywords'] =   $this->input->post('meta_keywords',TRUE);
            $this->data['arrRecord']['page_content'] =   $this->input->post('page_content',TRUE);
            
            if($this->input->post('isActive',TRUE))
            {
                $this->data['arrRecord']['isActive']    =   '1';
            }
            else
            {
                $this->data['arrRecord']['isActive']    =   '0';
            }
            
            $this->form_validation->set_rules('page_name', 'Page Name','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('page_heading', 'Page Heading','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('meta_title', 'Meta Title','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('page_content', 'Page Content','required|alpha_numeric|strip_tags');
            
            
            //print_r($this->input->post('moduleAction',TRUE));
            if ($this->form_validation->run() != FALSE)
            {
                $this->data['Data']=$this->data['arrRecord'];
                $arrErrors=array();
                if(count($arrErrors)>0){
                    $arrMessages=$arrErrors;
                    //$this->data['message']=implode('<br/>',$arrErrors);
                }else{
                    
                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $arrMessages[]     =$this->lang->line('cmsPageAdded');$hasError=false;
                    $moduleId=$this->common_model->insert('site_pages',$this->data['Data'], 1);
                    unset($this->data['Data']);unset($this->data['arrRecord']);
                    
                }
                
            }else{
                $arrMessages=$this->form_validation->error_array();
            }
            
        }
        $this->data['arrMessages']=$arrMessages;
        $this->data['hasError']=$hasError;
        //echo '<pre>';print_r($this->data['modules']);die;
          $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
    }
    
    public function view_cms_page($id){
        $this->load->model('common_model');
        
        //reterive the records by using the primary key
        $query="SELECT * FROM site_pages WHERE id=".$id;
        
        $this->data['query']  =   $query;
        $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
        if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
        {
            redirect(SITE_REDIRECT_LOGGED);
        }
        
        
        
        unset($this->data['query']);
        
          $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
    }
    
    public function edit_cms_page($id){
        $this->load->model('common_model');
        $arrMessages=array();      
        $hasError=true; 

        $query="SELECT * FROM site_pages WHERE id=".$id;
        
        $this->data['query']  =   $query;
        $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
        if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
        {
            redirect(SITE_REDIRECT_LOGGED);
        }
        
        $this->load->helper('url'); //You should autoload this one ;)
        $this->load->helper('ckeditor');
        
        $this->data['ckeditor'] = array(
                                        
                                        //ID of the textarea that will be replaced
                                        'id' 	=> 	'page_content',
                                        'path'	=>	'public/ckeditor',
                                        
                                        //Optionnal values
                                        'config' => array(
                                                          'toolbar' 	=> 	"Full", 	//Using the Full toolbar
                                                          'width' 	=> 	"550px",	//Setting a custom width
                                                          'height' 	=> 	'300px',	//Setting a custom height
                                                          
                                                          ),
                                        
                                        
                                        );

        
        if($this->input->post('submit',TRUE))
        {
            $this->data['arrRecord']['page_name'] =   $this->input->post('page_name',TRUE);
            $this->data['arrRecord']['page_heading'] =   $this->input->post('page_heading',TRUE);
            $this->data['arrRecord']['meta_title'] =   $this->input->post('meta_title',TRUE);
            $this->data['arrRecord']['meta_description'] =   $this->input->post('meta_description',TRUE);
            $this->data['arrRecord']['meta_keywords'] =   $this->input->post('meta_keywords',TRUE);
            $this->data['arrRecord']['page_content'] =   $this->input->post('page_content',TRUE);
            
            if($this->input->post('isActive',TRUE))
            {
                $this->data['arrRecord']['isActive']    =   '1';
            }
            else
            {
                $this->data['arrRecord']['isActive']    =   '0';
            }
            
            $this->form_validation->set_rules('page_name', 'Page Name','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('page_heading', 'Page Heading','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('meta_title', 'Meta Title','required|alpha_numeric|strip_tags');
            $this->form_validation->set_rules('page_content', 'Page Content','required|alpha_numeric|strip_tags');
            
            //print_r($this->input->post('moduleAction',TRUE));
            if ($this->form_validation->run() != FALSE)
            {
                $this->data['Data']=$this->data['arrRecord'];
                $arrErrors=array();
                if(count($arrErrors)>0){
                    $arrMessages=$arrErrors;
                    //$this->data['message']=implode('<br/>',$arrErrors);
                }else{
                    
                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $arrMessages[]     =$this->lang->line('cmsPageUpdated');$hasError=false;
                    $moduleId=$this->common_model->update('site_pages',$this->data['Data'], array('id'=>$id));
                    unset($this->data['Data']);
                    
                }
                
            }else{
                $arrMessages=$this->form_validation->error_array();
            }
            
        }
        $this->data['arrMessages']=$arrMessages;
        $this->data['hasError']=$hasError;
        //echo '<pre>';print_r($this->data['modules']);die;
          $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
    }

}

/* End of file Site */
/* Location: ./application/controllers/Site.php */
