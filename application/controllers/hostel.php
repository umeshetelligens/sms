<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Hostel extends MY_Controller {

	/**
	 * Student controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Hostel/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Hostel class.
        * @access	public
        */
		
        function __construct(){
            
                //The Call Hostel constructor
                parent::__construct();                   
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');  
                $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
                $this->output->set_header('Pragma: no-cache');
                $this->output->set_header("Expires: Mon, 26 Jun 2017 05:00:00 GMT");                
        }

  	      
        public function home(){
            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 

            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        } 
        
        public function listing($start_limit=0){
            
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Hostel.name LIKE \'%'.$arrFilterSelected['name'].'%\'';
               

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query="SELECT Hostel.* FROM hostels Hostel".$varWhereClause ."";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            //print_r($this->data['arrResult']);die;


            $arrFilters =   array();

           
            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Hostel Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
           
         

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        public function csv_export($start_limit=0){ 
            // file name 
            $filename = 'data_'.date('Ymd').'.csv'; 
            $varWhereClause = '';
            if($_GET['filters']){
                $arrFilterSelected  =   $_GET['filters'];
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected))
                    $arrConditions[]    =   'Hostel.name LIKE \'%'.$_GET['filters'].'%\'';
               

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }
            $query="SELECT Hostel.* FROM hostels Hostel ".$varWhereClause ."";
            $this->data['usersData']=$this->get_records($start_limit, $query);
           
            header("Content-Description: File Transfer"); 
            header("Content-Disposition: attachment; filename=$filename"); 
            header("Content-Type: application/csv; ");
            // file creation 
            $file = fopen('php://output', 'w');

            $header = array("S.N.","Hotel Name",'address',"hostel_type","number_of_floors",'hostel_incharge','hostel_incharge_mobile_no','in_time','out_time','created','modified'); 

            fputcsv($file, $header);
            foreach ($this->data['data_records'] as $key=>$line){ 
            fputcsv($file,$line); 
            }
            fclose($file); 
            exit; 
        }
        public function add(){
            $this->load->model('hostel_model');
            $arrMessages=array();      
            $hasError=true;  

            $hostelId=empty($this->data['arrRecord']['id'])?0:$this->data['arrRecord']['id'];
                         
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['name'] =   $this->input->post('name',TRUE);
                $this->data['arrRecord']['address'] =   $this->input->post('address',TRUE);
                $this->data['arrRecord']['hostel_type'] =   $this->input->post('hostel_type',TRUE);
                $this->data['arrRecord']['number_of_floors'] =   $this->input->post('number_of_floors',TRUE);
                $this->data['arrRecord']['hostel_incharge'] = $this->input->post('hostel_incharge',TRUE);
                
                $this->data['arrRecord']['hostel_incharge_mobile_no']=$this->input->post('hostel_incharge_mobile_no',TRUE);
                $this->data['arrRecord']['out_time']= $this->input->post('out_time',TRUE);
                $this->data['arrRecord']['in_time']=$this->input->post('in_time',TRUE);
                
                
                
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('address', 'Address','required|alpha_numeric|strip_tags');                
                $this->form_validation->set_rules('hostel_incharge', 'InCharge','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('hostel_incharge_mobile_no', 'InCharge mobileno','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();

                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                        $this->data['Data']=$this->data['arrRecord'];
                         if(empty($hostelId)){
                               $Id=$this->hostel_model->insert('hostels',$this->data['Data'], 1);
                                unset($this->data['Data']);unset($this->data['arrRecord']);
                                 $arrMessages[]     =$this->lang->line('hostelAdded');$hasError=false;
                         }else{
                                $arrConditions=array('id'=>$hostelId);
                                $arrMessages[]     =$this->lang->line('hostelUpdated');$hasError=false;
                                $this->hostel_model->update('hostels',$this->data['Data'], $arrConditions);                              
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
            $this->load->model('hostel_model');
            
            $query="SELECT * FROM hostels Hostel WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->hostel_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $this->data['view_file_path']=$this->uri->segments[1].'/add'; 
            $this->add();
        }
        function manage_floors($hostel_id) {
            $this->load->model('hostel_floor_details_model');
            $arrFilterSelected = array();
            $varWhereClause = '';
            $this->data['arrRecord']['hostel_id'] = $hostel_id;
            $arrConditions = array();

           // $arrConditions[] = 'HostelFloors.hostel_id =  \'' .$hostel_id. '\'';
            if ($this->input->get('filters', TRUE)) {
                $arrFilterSelected = $this->input->get('filters', TRUE); 
                  
                if (!empty($arrFilterSelected['floor_name']))
                    $arrConditions[] = 'HostelFloors.floor_name LIKE \'%' . $arrFilterSelected['floor_name'] . '%\'';
                if (!empty($arrFilterSelected['floor_number']))
                    $arrConditions[] = 'HostelFloors.floor_number  =  \'' . $arrFilterSelected['floor_number'] . '\'';

            }
            if (count($arrConditions))
                $varWhereClause = ' WHERE ' . implode(' AND ', $arrConditions);            
            
            $query = "SELECT Hostel.name as hostel_name,HostelFloors.* FROM hostel_floor_details HostelFloors INNER JOIN hostels Hostel ON HostelFloors.hostel_id = Hostel.id " . $varWhereClause . "";
            $this->data['data_records'] = $this->common_model->findAll($query);
            

            $arrFilters = array();


            $selValue = html_escape(!empty($arrFilterSelected['floor_name']) ? $arrFilterSelected['floor_name'] : '');
            $arrFilters[] = array('title' => 'Floor Name', 'type' => 'input', 'options' => array('name' => 'filters[floor_name]', 'value' => $selValue));
         
            
            $arrSelectOptions123     =$this->common_model->findAll('SELECT HFD.floor_number as name,HFD.id as id FROM hostel_floor_details HFD WHERE HFD.hostel_id= "'.$hostel_id.'" ');
            
            $arrSelectOptions           =   $this->selected_input_options('Floors',$arrSelectOptions123);           
            $selValue = html_escape(!empty($arrFilterSelected['floor_number'])?$arrFilterSelected['floor_number']:'');
           // $arrFilters[]  =   array('title'=>'Floor number','type'=>'dropdown','options'=>array('name'=>'filters[floor_number]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->data['arrFilters'] = $arrFilters;
            $this->load->view($this->data['view_file_path'], $this->data);
    }
    
    function add_floor($hostel_id){
            $this->load->model('hostel_floor_details_model');
            $this->load->model('hostel_model');
            $arrMessages=array();      
            $hasError=true;  

             $hostelId = $hostel_id;
             $floorId = empty($this->data['arrRecord']['id'])?0:$this->data['arrRecord']['id'];
                         
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['hostel_id'] =   $hostel_id;
                $this->data['arrRecord']['floor_name'] =   $this->input->post('floor_name',TRUE);
                $this->data['arrRecord']['floor_number'] =   $this->input->post('floor_number',TRUE);
                $this->data['arrRecord']['no_of_rooms_on_floor'] =   $this->input->post('no_of_rooms_on_floor',TRUE);
               
                //Generate Floor name 
                if($this->data['arrRecord']['floor_number']==0){
                   $floorname = 'Ground Floor'; 
                }else{
                    $floorname = 'Floor No '.$this->data['arrRecord']['floor_number'];
                }
                $this->data['arrRecord']['floor_name'] = $floorname;
                
                //$this->form_validation->set_rules('floor_name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('floor_number', 'Floor number','required|alpha_numeric|strip_tags');                
                $this->form_validation->set_rules('no_of_rooms_on_floor', 'No of rooms on the floor','required|alpha_numeric|strip_tags');
             
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();
                    
                        if(!($this->hostel_model->validate_hostel_floor_and_rooms_count($hostel_id,$this->data['arrRecord']['floor_number'],$floorId))){
                            $arrErrors[] = 'Rooms are already added in the floor.';
                        }
                    

                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                        $this->data['Data']=$this->data['arrRecord'];
                         if(empty($floorId)){
                               $Id=$this->hostel_floor_details_model->insert('hostel_floor_details',$this->data['Data'], 1);
                                unset($this->data['Data']);unset($this->data['arrRecord']);
                                 $arrMessages[]     = $this->lang->line('hostelFloorAdded');$hasError=false;
                                 redirect(SITE_HOME.'hostel/manage_floors/'.$hostel_id);
                         }else{
                                $arrConditions=array('id'=>$floorId);
                                $arrMessages[]     =$this->lang->line('hostelFloorUpdated');$hasError=false;
                                $this->hostel_floor_details_model->update('hostel_floor_details',$this->data['Data'], $arrConditions);   
                                redirect(SITE_HOME.'hostel/manage_floors/'.$hostel_id);
                         }
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
            $query="SELECT * FROM hostels Hostel WHERE id=".$hostel_id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']['Hostel']=$this->hostel_model->get_row_record($this->data['query']);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));        
    }
        
    function edit_floor($id){
        
            $this->load->model('hostel_floor_details_model');           
            $query="SELECT * FROM hostel_floor_details  WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->hostel_floor_details_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $this->data['view_file_path']=$this->uri->segments[1].'/add_floor'; 
            $this->add_floor($this->data['arrRecord']['hostel_id']);
    }

}

/* End of file hostel.php */
/* Location: ./application/controllers/hostel.php */        