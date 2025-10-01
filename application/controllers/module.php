<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Module extends MY_Controller {

	/**
	 * Module controller.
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
		
       
        public function add(){
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Module Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('displayName', 'Display Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('configName', 'Config Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Flow','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Module']['name'] =   $this->input->post('name',TRUE);
                    $this->data['Module']['displayName'] =   $this->input->post('displayName',TRUE);
                    $this->data['Module']['configName'] =   $this->input->post('configName',TRUE);
                    $this->data['Module']['flow'] =   $this->input->post('flow',TRUE);
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Module']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Module']['isActive']    =   '0';
                    }

                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $this->load->model('common_model');
                    $arrMessages[]     =$this->lang->line('moduleAdded');$hasError=false;
                    $this->common_model->insert('modules',$this->data['Module']);
                    unset($this->data['Module']);

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
               
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['moduleName']))
                    $arrConditions[]    =   'Module.name LIKE \'%'.$arrFilterSelected['moduleName'].'%\'';
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['moduleName'])?$arrFilterSelected['moduleName']:'');
            $arrFilters[]  =   array('title'=>'Module Name','type'=>'input','options'=>array('name'=>'filters[moduleName]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;


            $query="SELECT Module.* FROM modules Module".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function edit($id){
            $this->load->model('common_model');
            
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('displayName', 'Display Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('configName', 'Config Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Flow','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Module']['name'] =   $this->input->post('name',TRUE);
                    $this->data['Module']['displayName'] =   $this->input->post('displayName',TRUE);
                    $this->data['Module']['configName'] =   $this->input->post('configName',TRUE);
                    $this->data['Module']['flow'] =   $this->input->post('flow',TRUE);
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Module']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Module']['isActive']    =   '0';
                    }

                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $arrMessages[]     =$this->lang->line('moduleUpdated');$hasError=false;
                    $arrConditions=array('id'=>$id);
                    $this->common_model->update('modules',$this->data['Module'],$arrConditions);
                    unset($this->data['Module']);

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            
            //reterive the records by using the primary key
            $this->data['query']  =   "SELECT * FROM modules Module WHERE id='$id'";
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
        
        public function view($id){
            $this->load->model('common_model');
            
            //reterive the records by using the primary key
            $this->data['query']  =   "SELECT * FROM modules Module WHERE id='$id'";
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            unset($this->data['query']);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            
        }
        
        public function add_action(){
            $this->load->model('common_model');
               
            $arrMessages=array();      
            $hasError=true;      
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('moduleId', 'Module','required|alpha_numeric|strip_tags');
                
                $this->form_validation->set_rules('name', 'Action Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('displayName', 'Display Name','required|alpha_numeric|strip_tags');
                
                $this->form_validation->set_rules('actionUrl', 'Action Url','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Action Flow','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['ModuleAction']['moduleId'] =   $this->input->post('moduleId',TRUE);
                    $this->data['ModuleAction']['name'] =   $this->input->post('name',TRUE);
                    $this->data['ModuleAction']['displayName'] =   $this->input->post('displayName',TRUE);
                    
                    $this->data['ModuleAction']['actionUrl'] =   $this->input->post('actionUrl',TRUE);
                    $this->data['ModuleAction']['flow'] =   $this->input->post('flow',TRUE);
                    
                    if($this->input->post('showInHeaderMenu',TRUE))
                    {
                        $this->data['ModuleAction']['showInHeaderMenu']    =   '1';
                    }
                    else
                    {
                        $this->data['ModuleAction']['showInHeaderMenu']    =   '0';
                    }
                    
                    
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['ModuleAction']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['ModuleAction']['isActive']    =   '0';
                    }

                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $arrMessages[]     =$this->lang->line('moduleActionAdded');$hasError=false;
                    $this->common_model->insert('module_actions',$this->data['ModuleAction']);
                    unset($this->data['ModuleAction']);

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
			}

            $this->data['modules']		=$this->common_model->findAll('SELECT * FROM modules Module WHERE Module.isActive=\'1\' order by Module.flow asc   ');
            //print_r($this->data['modules']);die;		
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function action_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['moduleId'])){
                    $arrConditions[]    =   'ModuleAction.moduleId='.$arrFilterSelected['moduleId'];
                }

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'ModuleAction.name LIKE \'%'.$arrFilterSelected['name'].'%\'';
                
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM modules Module WHERE Module.isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Module',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['moduleId'])?$arrFilterSelected['moduleId']:'');
            $arrFilters[]  =   array('title'=>'Module','type'=>'dropdown','options'=>array('name'=>'filters[moduleId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            //print_r($arrSelectOptions);die;
            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Action Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;

            $query="SELECT Module.name moduleName,ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId ".$varWhereClause." ORDER BY ModuleAction.id";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function edit_action($id){
            $this->load->model('common_model');

            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('moduleId', 'Module','required|alpha_numeric|strip_tags');
                
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('displayName', 'Display Name','required|alpha_numeric|strip_tags');
                
                $this->form_validation->set_rules('actionUrl', 'Action Url','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Action Flow','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['ModuleAction']['moduleId'] =   $this->input->post('moduleId',TRUE);
                    $this->data['ModuleAction']['name'] =   $this->input->post('name',TRUE);
                    $this->data['ModuleAction']['displayName'] =   $this->input->post('displayName',TRUE);
                    $this->data['ModuleAction']['actionUrl'] =   $this->input->post('actionUrl',TRUE);
                    $this->data['ModuleAction']['flow'] =   $this->input->post('flow',TRUE);
                   
                    if($this->input->post('showInHeaderMenu',TRUE))
                    {
                        $this->data['ModuleAction']['showInHeaderMenu']    =   '1';
                    }
                    else
                    {
                        $this->data['ModuleAction']['showInHeaderMenu']    =   '0';
                    }
                    
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['ModuleAction']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['ModuleAction']['isActive']    =   '0';
                    }
                    //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                    $arrMessages[]     =$this->lang->line('moduleActionUpdated');$hasError=false;
                    $arrConditions=array('id'=>$id);
                    $this->common_model->update('module_actions',$this->data['ModuleAction'],$arrConditions);
                    unset($this->data['ModuleAction']);

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            //reterive the records by using the primary key
            $query="SELECT Module.id moduleId,ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId AND ModuleAction.id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            unset($this->data['query']);
            
            $this->data['modules']		=$this->common_model->findAll('SELECT * FROM modules Module WHERE Module.isActive=\'1\' OR Module.id='.$this->data['arrRecord']['moduleId']);
            //print_r($this->data['modules']);die;
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function view_action($id){
            $this->load->model('common_model');
            
             //reterive the records by using the primary key
            $query="SELECT Module.name moduleName,ModuleAction.* FROM modules Module INNER JOIN module_actions ModuleAction ON Module.id=ModuleAction.moduleId AND ModuleAction.id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            unset($this->data['query']);
          
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}

/* End of file module.php */
/* Location: ./application/controllers/module.php */