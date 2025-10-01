<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Notification extends MY_Controller {

	/**
	 * Notification controller.
	 *

	 * So any other public methods not prefixed with an underscore will
	 * map to /book/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
        private $arrNotificationType=array(''=>'Please Select Type','1'=>'Bulk','2'=>'Event','3'=>'Custom');
        private $arrReceiverType=array('1'=>'Student','2'=>'Staff','3'=>'Student Parent');
        
        /**
        * The default constructor for Book class.
        * @access	public
        */
        
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }

        function mode_listing($start_limit=0){
                $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            
            $query="SELECT * FROM mn_modes".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_mode(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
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
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            if($this->check_value_exists('mn_modes','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Mode name is already exists.');
                                redirect_back();
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('modeUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('mn_modes',$this->data['Data'],$arrConditions);
                            
                        }else{
                            if($this->check_value_exists('mn_modes','name',$this->input->post('name')))
                            {
                                $this->session->set_flashdata('dup_msg','Mode name is already exists.');
                                redirect_back();
                            }

                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('modeAdded');
                            $arrReponse=$this->common_model->insert('mn_modes',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
           // print_r($arrMessages);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit_mode($id){
           $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM mn_modes WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_mode';          
            $this->add_mode();
        }


        function frequency_listing($start_limit=0){
                $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            
            $query="SELECT * FROM mn_frequency".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_frequency(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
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
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            if($this->check_value_exists('mn_frequency','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Frequency name is already exists.');
                                redirect_back();
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('frequencyUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('mn_frequency',$this->data['Data'],$arrConditions);
                            
                        }else{
                            if($this->check_value_exists('mn_frequency','name',$this->input->post('name')))
                            {
                                $this->session->set_flashdata('dup_msg','Frequency name is already exists.');
                                redirect_back();
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('frequencyAdded');
                            $arrReponse=$this->common_model->insert('mn_frequency',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
           // print_r($arrMessages);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit_frequency($id){
           $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM mn_frequency WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_frequency';          
            $this->add_frequency();
        }

        function iteration_listing($start_limit=0){
                $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['frequencyId']))
                    $arrConditions[]    =   'Iteration.frequencyId='.$arrFilterSelected['frequencyId'];

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Iteration.name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            
            $query="SELECT Iteration.*,Frequency.name frequency FROM mn_iterations Iteration 
                INNER JOIN mn_frequency Frequency ON Frequency.id=Iteration.frequencyId

                ".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM mn_frequency');
            $arrSelectOptions           =   $this->selected_input_options('Frequency',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['frequencyId'])?$arrFilterSelected['frequencyId']:'');
            $arrFilters[]  =   array('title'=>'Frequency','type'=>'dropdown','options'=>array('name'=>'filters[frequencyId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_iteration(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                
                $this->form_validation->set_rules('frequencyId', 'Frequency','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');

                $this->data['Data']['frequencyId'] =   $this->input->post('frequencyId',TRUE);
                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                $arrMetaData=array();
                if($this->input->post('weekMonthYearDay',TRUE))
                    $arrMetaData['weekMonthYearDay']=$this->input->post('weekMonthYearDay',TRUE);

                if(!empty($arrMetaData))
                    $this->data['Data']['metaData']=json_encode($arrMetaData);
                
                if($this->input->post('isInfinite',TRUE))
                {
                        $this->data['Data']['isInfinite']    =   '1';
                }
                else
                {
                        $this->data['Data']['isInfinite']    =   '0';
                }
                $this->data['Data']['startTime'] =   $this->input->post('startTime',TRUE);
                if($this->input->post('startDate',TRUE)!='')
                    $this->data['Data']['startDate'] =   $this->input->post('startDate',TRUE);
                if($this->input->post('endDate',TRUE)!='')
                    $this->data['Data']['endDate'] =   $this->input->post('endDate',TRUE);

                if($this->input->post('isActive',TRUE))
                {
                        $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                        $this->data['Data']['isActive']    =   '0';
                }

                if ($this->form_validation->run() != FALSE)
                {

                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('iterationUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('mn_iterations',$this->data['Data'],$arrConditions);
                            
                        }else{
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('iterationAdded');
                            $arrReponse=$this->common_model->insert('mn_iterations',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
            $frequencyId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $frequencyId=$this->data['arrRecord']['frequencyId'];       
            }
            $this->data['arrFrequency']     =   $this->common_model->findAll('SELECT * FROM mn_frequency WHERE isActive=\'1\' OR id='.$frequencyId);
            
           // print_r($arrMessages);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit_iteration($id){
           $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM mn_iterations WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_iteration';          
            $this->add_iteration();
        }

        function template_listing($start_limit=0){
                $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Template.name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(!empty($arrFilterSelected['modeId']))
                    $arrConditions[]    =   'Template.modeId='.$arrFilterSelected['modeId'];

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            
            $query="SELECT Template.*,Modes.name mode FROM mn_templates Template 
                INNER JOIN mn_modes Modes ON Modes.id=Template.modeId
                ".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);

            $arrFilters =   array();

            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM mn_modes');
            $arrSelectOptions           =   $this->selected_input_options('Mode',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['modeId'])?$arrFilterSelected['modeId']:'');
            $arrFilters[]  =   array('title'=>'Mode','type'=>'dropdown','options'=>array('name'=>'filters[modeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            $this->data['arrFilters']   =   $arrFilters;

            $this->_set_mode_attribute();
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_template(){
            $this->load->model('common_model');
            $this->data['arrJs'][]='ckeditor/ckeditor';
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                
                $this->form_validation->set_rules('modeId', 'Mode','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');

                $this->data['Data']['modeId'] =   $this->input->post('modeId',TRUE);
                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
               
                $this->data['Data']['content'] =   $this->input->post('content',TRUE);
                $this->data['Data']['metaData'] =   $this->input->post('metaData',TRUE);

                if($this->input->post('isActive',TRUE))
                {
                        $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                        $this->data['Data']['isActive']    =   '0';
                }

                if(!empty($this->data['arrRecord']['id'])){
                    $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                    $this->data['arrRecord']=$this->data['Data'];
                    
                }

                if ($this->form_validation->run() != FALSE)
                {

                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        $this->data['Data']['metaData']=json_encode($this->data['Data']['metaData']);
                        if(!empty($this->data['arrRecord']['id'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('templateUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('mn_templates',$this->data['Data'],$arrConditions);
                            
                        }else{
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('templateAdded');
                            $arrReponse=$this->common_model->insert('mn_templates',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    

                }else{
                    $this->data['arrRecord']=$this->data['Data'];
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
            $modeId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $modeId=$this->data['arrRecord']['modeId'];       
            }
            $this->data['arrMode']     =   $this->common_model->findAll('SELECT * FROM mn_modes WHERE isActive=\'1\' OR id='.$modeId);
            
            $this->_set_mode_attribute();
           // print_r($arrMessages);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _set_mode_attribute(){
                $this->data['arrTempArg']  =   tempArg();

                $arrModeAttribute=array();
                $arrAttributeNameIdOptions=array();

                $arrAttribute           =       array();
                
                $arrAttributeDetail         =       array('title'=>'SMS Type','name'=>'sms_type', 'type'=>'dropdown', 'options'=>array(array('id'=>'1','name'=>'Transactional'),array('id'=>'2','name'=>'Promotional')));
                $arrAttributeDetail['options']=$this->selected_input_options($arrAttributeDetail['title'], $arrAttributeDetail['options']);
                $arrAttribute[]=$arrAttributeDetail;
                $arrAttributeNameIdOptions[$arrAttributeDetail['name']]=$arrAttributeDetail['options'];

                $arrModeAttribute[1]    =       $arrAttribute;

                $arrAttribute           =       array();
                $arrAttributeDetail         =       array('title'=>'Has Action','name'=>'has_action', 'type'=>'dropdown', 'options'=>array(array('id'=>'1','name'=>'None'),array('id'=>'2','name'=>'Web Link'),array('id'=>'3','name'=>'Playstore Link'),array('id'=>'4','name'=>'Open App')));
                $arrAttributeDetail['options']=$this->selected_input_options($arrAttributeDetail['title'], $arrAttributeDetail['options']);
                $arrAttribute[]=$arrAttributeDetail;
                $arrAttributeNameIdOptions[$arrAttributeDetail['name']]=$arrAttributeDetail['options'];

                $arrAttributeDetail         =       array('title'=>'App Activity','name'=>'app_activity_name', 'type'=>'dropdown', 'options'=>array(array('id'=>'1','name'=>'Dashboard')));
                $arrAttributeDetail['options']=$this->selected_input_options($arrAttributeDetail['title'], $arrAttributeDetail['options']);
                $arrAttribute[]=$arrAttributeDetail;
                $arrAttributeNameIdOptions[$arrAttributeDetail['name']]=$arrAttributeDetail['options'];


                $arrAttribute[]         =       array('title'=>'Activity Param','size'=>100,'hasArg'=>1,'name'=>'app_activity_parameters', 'type'=>'input');
                $arrModeAttribute[2]    =       $arrAttribute;


                $arrAttribute           =       array();
                $arrAttribute[]         =       array('title'=>'From','name'=>'from', 'type'=>'input');
                $arrAttribute[]         =       array('title'=>'From Email','name'=>'from_email', 'type'=>'input');
                $arrAttribute[]         =       array('title'=>'Reply Email','name'=>'reply_email', 'type'=>'input');
                $arrAttribute[]         =       array('title'=>'Bounce Email','name'=>'bounce_email', 'type'=>'input');
                $arrAttribute[]         =       array('title'=>'Subject','name'=>'subject', 'type'=>'input','hasArg'=>1,'size'=>100);
                $arrModeAttribute[3]    =       $arrAttribute;

                $this->data['arrModeAttribute'] =       $arrModeAttribute;
                $this->data['arrAttributeNameIdOptions'] =       $arrAttributeNameIdOptions;
                //print_r($arrAttributeNameIdOptions);
                
        }

        function edit_template($id){
           $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM mn_templates WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  

            if(!empty($this->data['arrRecord']['metaData'])){
                $this->data['arrRecord']['metaData']=json_decode($this->data['arrRecord']['metaData'], true);
            }
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_template';          
            $this->add_template();
        }

        function module_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            
            $query="SELECT * FROM mn_modules".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_module(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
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
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            if($this->check_value_exists('mn_modules','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Module name is already exists.');
                                redirect_back();
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('moduleUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('mn_modules',$this->data['Data'],$arrConditions);
                            
                        }else{
                            if($this->check_value_exists('mn_modules','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Module name is already exists.');
                                redirect_back();
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('modeAdded');
                            $arrReponse=$this->common_model->insert('mn_modules',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
           // print_r($arrMessages);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit_module($id){
           $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM mn_modules WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_module';          
            $this->add_module();
        }

        function notification_listing($start_limit=0)
		{
			$arrErrors=array();    
            $arrMessages=array();  
            $hasError=true;
				
			$where = '';
		
			if($this->input->get('submit',TRUE))
            {
            		$hasError=false;
					$date_from = $this->input->get('date_from',TRUE);
					$where = " and DATE_FORMAT(a.created, '%Y-%m-%d') =  '".$date_from ."'" ;
					
					$this->data['date_from'] = $date_from;
			
			}
			
			if($this->input->get('msg_id',TRUE))
            {
				$date_from = $this->input->get('date_from',TRUE);
				$this->data['date_from'] = $date_from;
				$where = " and DATE_FORMAT(a.created, '%Y-%m-%d') =  '".$date_from ."'" ;
					
				$sql = "select a.message_text, b.permanentAddressMobileNumber, message_id from student_notifications a LEFT JOIN student_details b ON a.student_id = b.studentId where academicyearid = '". $this->session->userdata['academic_year']."' and message_id = ". $this->input->get('msg_id',TRUE);
			
				$this->data['message_list'] = $this->common_model->findAll($sql);
            	
			}
			if($this->input->get('msg_id',TRUE) && $this->input->get('send',TRUE) == 1 )
            {
				
				url: http://bulksms.anksms.com/api/mt/SendSMS?user=CBSL&password=123456&senderid=EZEEFL&channel=Trans&DCS=0&flashsms=0&number=MobileNo&text=testmessage&route=02


            	
			}
	  		$sql = "select b.content, a.message_id from student_notifications a inner join mn_templates b on b.id = a.template_id where academicyearid = '". $this->session->userdata['academic_year']."' ".$where." group by a.message_id ";
			$this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
			$this->data['notification_list'] = $this->common_model->findAll($sql);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_notification($start_limit=0){

            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
				$this->form_validation->set_rules('cs_ids', 'Class Name','required');
                $this->form_validation->set_rules('templateId', 'Template Action','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
				   
                $this->data['arrRecord']['classSectionId']  =   $this->input->post('cs_ids',TRUE);
				$this->data['arrRecord']['templateId']  =   $this->input->post('templateId',TRUE);
				$class = array();
				$section = array();
				foreach($this->data['arrRecord']['classSectionId'] as $c_s)
				{
					$class_data = explode('-',$c_s);
					$this->data['Data']['classId'][] = $class_data[0];
                    $this->data['Data']['sectionId'][] = $class_data[1];
				}
				
				$sql = 'select * from mn_templates where id = '.$this->data['arrRecord']['templateId'];
				
				$this->data['template_message'] = $this->common_model->get_row_record($sql);
				
				
				$sender_sql = 'select id,concat(firstName," ",lastName) as staff_name from staffs where isActive = "1"  ';				
				$this->data['sender_list'] = $this->common_model->findAll($sender_sql);				
				
				$query="SELECT Student.id, concat(Student.firstName,' ',Student.lastName  ) as student_name,  Class.name className, ClassSection.name classSectionName, concat(StudentDetail.fatherFirstName, ' ', StudentDetail.fatherMiddleName, ' ' ,StudentDetail.fatherLastName) as father_name, StudentDetail.permanentAddressMobileNumber 
				FROM students Student 
				INNER JOIN classes Class ON Class.id=Student.classId
				INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
				LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
				where Class.id in (". implode(',',$this->data['Data']['classId']) .") and 
				ClassSection.id in (". implode(',',$this->data['Data']['sectionId']) .") and academicYearId = '".$this->session->userdata['academic_year']."' and Student.isActive = '1'";
				
				$this->data['student_list']     =   $this->common_model->findAll($query);
					}else{
                        $arrMessages=$this->form_validation->error_array();
                    }
				
            }
			$arrTags = tempArg();
	
			if($this->input->post('submit1',TRUE))
            {
			
				$max_message_id = $this->common_model-> get_row_record('SELECT ifnull(MAX( CAST(message_id AS unsigned) ),0) +1 as 	message_id FROM student_notifications where academicYearId = '.$this->session->userdata['academic_year'].'');
				
				$hasError=false; 
				$student_name = array();
				foreach($this->input->post('sid',TRUE) as $sid ){
					$this->data['insertData']['student_id']  =   $sid;
					
					$this->data['insertData']['template_id']  =   $this->input->post('template_id',TRUE);
					$student_name = $this->input->post('student_name',TRUE);
					$student_name_val = $student_name[$sid]; 
					$message_text = $this->input->post('message_text',TRUE);
					if (strpos($message_text, 'argStudentName')== true ) 
					{
						$message_text1 = str_replace('argStudentName', $student_name_val, $message_text );
					}
					$this->data['insertData']['message_text'] =  $message_text1;
					$this->data['insertData']['send_status'] =  '0';
					$this->data['insertData']['message_id'] =  $max_message_id['message_id'];
					$this->data['insertData']['sender_id']  =   $this->input->post('sender_id',TRUE);
					$this->data['insertData']['academicyearid']  =   $this->session->userdata['academic_year'];
					$this->data['insertData']['createdBy']  =   $this->userId;		


					
					$this->common_model->insert('student_notifications',$this->data['insertData']);
				
				}
			  
			}
			

			
            $iterationId=0;$classId=0;$sectionId=0;$moduleId=0;$receiverType=0;$notificationType=0;$templateId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $this->_set_clas_section_template_map_data($this->data['arrRecord']['id']);

                $iterationId=$this->data['arrRecord']['iterationId'];
                if(isset($this->data['arrRecord']['classId']) && is_array($this->data['arrRecord']['classId']))
                    $classId=implode(',',$this->data['arrRecord']['classId']);

                if(isset($this->data['arrRecord']['templateId']) && is_array($this->data['arrRecord']['templateId']))
                    $templateId=implode(',',$this->data['arrRecord']['templateId']);

                if(isset($this->data['arrRecord']['sectionId']) && is_array($this->data['arrRecord']['sectionId']))
                    $sectionId=implode(',',$this->data['arrRecord']['sectionId']);

                
                
            }
           
            
            $this->data['templates']     =   $this->common_model->findAll('SELECT * FROM mn_templates WHERE isActive=\'1\' OR id IN ('.$templateId.')');
            
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND (Class.isActive=\'1\' OR Class.id IN ('.$classId.')) INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND (ClassSection.isActive=\'1\' OR ClassSection.id IN ('.$sectionId.')) ORDER BY Class.flow,ClassSection.flow');
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _create_notifiction_class_map($notificationId, $arrClassSectionIds){

            if(!empty($arrClassSectionIds)){
                foreach($arrClassSectionIds as $classSectionId){
                    $arrClassSectionId=explode('-', $classSectionId);
                    if(!empty($arrClassSectionId[0]) && !empty($arrClassSectionId[1])){
                        $query='INSERT INTO mn_notification_class_section_map (notificationId, classId, sectionId, isActive, created, modified) VALUES ('.$notificationId.','.$arrClassSectionId[0].', '.$arrClassSectionId[1].',
                                        \'1\',NOW(),NOW()

                                     )
                                     ON DUPLICATE KEY UPDATE isActive=\'1\',  modified=NOW()
                                     ';
                         $this->common_model->query($query);
                    }
                }
            }
            
        }

        private function _create_notifiction_template_map($notificationId, $arrTemplateIds){
            foreach($arrTemplateIds as $templateId){
                if(!empty($templateId)){
                    $query='INSERT INTO mn_notification_template_map (notificationId, templateId, isActive, created, modified) VALUES ('.$notificationId.', '.$templateId.',
                                    \'1\',NOW(),NOW()

                                 )
                                 ON DUPLICATE KEY UPDATE isActive=\'1\',  modified=NOW()
                                 ';
                     $this->common_model->query($query);
                }
            }
            
        }

        function edit_notification($id){

            $query="SELECT * FROM mn_notifications WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            } 

            
            $this->data['view_file_path']=$this->uri->segments[1].'/add_notification';          
            $this->add_notification();

        }

        private function _set_clas_section_template_map_data($notificationId){
            $query='SELECT * FROM mn_notification_template_map m WHERE m.notificationId='.$notificationId.' AND m.isActive=\'1\'';
            $arrData=$this->common_model->findAll($query);
            if(!empty($arrData)){
                foreach($arrData as $arrRow){
                    $this->data['arrRecord']['templateId'][]=$arrRow['templateId'];
                }
            }

            $query='SELECT * FROM mn_notification_class_section_map m WHERE m.notificationId='.$notificationId.' AND m.isActive=\'1\'';
            $arrData=$this->common_model->findAll($query);
            if(!empty($arrData)){
                foreach($arrData as $arrRow){
                    $this->data['arrRecord']['classSectionId'][]=$arrRow['classId'].'-'.$arrRow['sectionId'];
                    $this->data['arrRecord']['classId'][]=$arrRow['classId'];
                    $this->data['arrRecord']['sectionId'][]=$arrRow['sectionId'];
                }
            }
        }
    public function view($id){
         
          $varWhereClause .=' GROUP BY Notification.id';
            $query="SELECT Notification.*,Module.name moduleName,Iterations.name iterationName ,
            Notempl.templateId,templ.name as template_name,templ.content as message
                    FROM mn_notifications Notification
                    INNER JOIN mn_modules Module ON Module.id=Notification.moduleId
                    LEFT JOIN mn_iterations Iterations ON Iterations.id=Notification.iterationId
                    LEFT JOIN mn_notification_template_map Notempl ON Notempl.notificationId=Notification.id
                    LEFT JOIN mn_templates templ ON templ.id=Notempl.templateId
                    LEFT JOIN mn_notification_class_section_map NotificationClassSectionMap ON NotificationClassSectionMap.notificationId=Notification.id 
                    AND NotificationClassSectionMap.isActive='1' AND Notification.id = $id
                    ".$varWhereClause;
             $this->data['umsNotify'] = $this->common_model->get_row_record($query);
            $this->data['module_action_title'] = 'Notification Details'; 
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
    public function all_notification(){
         
          $varWhereClause .=' GROUP BY Notification.id';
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
             $this->data['umsNotify'] = $this->common_model->findAll($query);
            $this->data['module_action_title'] = 'Notification Details'; 
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
    
}


/* End of file notification.php */
/* Location: ./application/controllers/notification.php */