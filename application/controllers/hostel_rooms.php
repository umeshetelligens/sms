<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Hostel_rooms extends MY_Controller {

	/**
	 * Student controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /HostelRooms/<method_name>listing
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for HostelRooms class.
        * @access	public
        */
		
        function __construct(){
            
                //The Call HostelRooms constructor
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
            $this->load->model('hostel_floor_details_model');
            $arrFilterSelected = array();
            $varWhereClause = '';

            if ($this->input->get('filters', TRUE)) {
                
                   // $this->data['arrRecord']['hostel_id'] = $hostel_id;
                    $arrConditions = array();

            
                $arrFilterSelected = $this->input->get('filters', TRUE); 
                
                if (!empty($arrFilterSelected['hostel_id']))
                    $arrConditions[] = 'HostelRoomsFloors.hostel_id =  '. $arrFilterSelected['hostel_id']; 

            }
            if (count($arrConditions))
                $varWhereClause = ' WHERE ' . implode(' AND ', $arrConditions);            
            
            $query = "SELECT HostelRooms.name as hostel_name,HostelRoomsFloors.* FROM hostel_floor_details HostelRoomsFloors INNER JOIN hostels HostelRooms ON HostelRoomsFloors.hostel_id = HostelRooms.id " . $varWhereClause . "";
            $this->data['data_records'] = $this->common_model->findAll($query);
            

            $arrFilters = array();
            $arrSelectOptions     =$this->common_model->findAll('SELECT Hostel.name as name,Hostel.id as id FROM hostels Hostel ');
            $arrSelectOptions           =   $this->selected_input_options('Hostel',$arrSelectOptions); 
            $selValue = html_escape(!empty($arrFilterSelected['hostel_id'])?$arrFilterSelected['hostel_id']:'');
            $arrFilters[]  =   array('title'=>'Hostel','type'=>'dropdown','options'=>array('name'=>'filters[hostel_id]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                        
            
            
            $this->data['arrFilters'] = $arrFilters;
            //$this->load->view($this->data['view_file_path'], $this->data);
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        public function csv_export(){ 
            // file name 
            $filename = 'data_'.date('Ymd').'.csv'; 
			$varWhereClause = '';
            if($_GET['filters']){
                $arrFilterSelected  =   $_GET['filters'];
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected))
                   $arrConditions[] = 'HostelRoomsFloors.hostel_id =  '. $arrFilterSelected['hostel_id']; 
               

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }
            $query = "SELECT  @a:=@a+1 AS `count`, HostelRooms.name as hostel_name,floor_name,
            floor_number,no_of_rooms_on_floor
			FROM hostel_floor_details HostelRoomsFloors 
			INNER JOIN hostels HostelRooms ON HostelRoomsFloors.hostel_id = HostelRooms.id , (SELECT @a:= 0) AS a " . $varWhereClause . "";
			
			$this->data['data_records'] = $this->common_model->findAll($query);
          
            header("Content-Description: File Transfer"); 
            header("Content-Disposition: attachment; filename=$filename"); 
            header("Content-Type: application/csv; ");
            // file creation 
            $file = fopen('php://output', 'w');

            $header = array("S.N.","hostel_name",'Floor Name',"Floor number","No of rooms"); 

            fputcsv($file, $header);
            foreach ($this->data['data_records'] as $key=>$line){ 
            fputcsv($file,$line); 
            }
            fclose($file); 
            exit; 
        }
        function view($hostel_id,$floor_no) {
            
            $query = "SELECT HostelRooms.* FROM hostel_rooms HostelRooms  WHERE HostelRooms.hostel_id = ".$hostel_id." AND hostel_floor_detail_id = ".$floor_no." ";
            $this->data['data_records'] = $this->common_model->findAll($query);    
            
            $this->data['data_set']['hostel_id'] = $hostel_id;
            
            
            $this->data['arrFilters'] = $arrFilters;
            //$this->load->view($this->data['view_file_path'], $this->data);            
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }    
        public function add($hostel_id){
            $this->load->model('hostel_rooms_model');
            $arrMessages=array();      
            $hasError=true;  

            $hostel_id = empty($hostel_id)?0:$hostel_id;
            
            $roomId=empty($this->data['arrRecord']['id'])?0:$this->data['arrRecord']['id'];
                         
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['hostel_id'] =   $this->input->post('hostel_id',TRUE);
                $this->data['arrRecord']['hostel_floor_detail_id'] =   $this->input->post('hostel_floor_detail_id',TRUE);
                
                //$this->data['arrRecord']['room_no'] =   $this->input->post('room_no',TRUE);
                
                $this->data['arrRecord']['room_name'] =   $this->input->post('room_name',TRUE);
                $this->data['arrRecord']['room_sharing_properties'] = $this->input->post('room_sharing_properties',TRUE);
                
                $this->data['arrRecord']['air_conditioned']=$this->input->post('air_conditioned',TRUE);
                $this->data['arrRecord']['room_fee_per_year']= $this->input->post('room_fee_per_year',TRUE);
               
                
                
                
                $this->form_validation->set_rules('hostel_id', 'Hostel','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('hostel_floor_detail_id', 'Floor no','required|alpha_numeric|strip_tags');                
                //$this->form_validation->set_rules('room_no', 'Room No','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('room_fee_per_year', 'Fee/year','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();
                    
                //check and set room number 
                  $this->data['Data']=$this->data['arrRecord'];
                    if(!($this->hostel_rooms_model->validate_room_count($this->data['Data']['hostel_floor_detail_id'],$roomId))){
                        $arrErrors[]=$this->lang->line('room_no_exceed');
                    }  
                   
                    

                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        $this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                        //Generate room no 
                        $room_number = $this->hostel_rooms_model->generate_room_numbers($this->data['Data']['hostel_floor_detail_id']);
                        $this->data['arrRecord']['room_no'] =   $room_number;
                        $this->data['Data']=$this->data['arrRecord'];
                         if(empty($roomId)){
                               $Id=$this->hostel_rooms_model->insert('hostel_rooms',$this->data['Data'], 1);
                                unset($this->data['Data']);unset($this->data['arrRecord']);
                                 $arrMessages[]     =$this->lang->line('hostelroomAdded');$hasError=false;
                         }else{
                                $arrConditions=array('id'=>$roomId);
                                $arrMessages[]     =$this->lang->line('hostelroomUpdated');$hasError=false;
                                $this->hostel_rooms_model->update('hostel_rooms',$this->data['Data'], $arrConditions);                              
                         }
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            if(!empty($hostel_id)){
                $this->data['arrRecord']['hostel_id'] =   $hostel_id;
            }
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
            
           
            $arrHostelFloorsSelectOptions  =$this->common_model->findAll('SELECT HFD.floor_name as name,HFD.id as id FROM hostel_floor_details HFD WHERE HFD.hostel_id= "'.$hostel_id.'" ');
            $this->data['arrRecord']['Hostel_floors'] = $arrHostelFloorsSelectOptions;
            
            
            $arrHostelSelectOptions     =$this->common_model->findAll('SELECT Hostel.name as name,Hostel.id as id FROM hostels Hostel ');
            $this->data['arrRecord']['Hostel'] = $arrHostelSelectOptions; 
             
             
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }  
        
    function edit($id){
        
            $this->load->model('hostel_rooms_model');           
            $query="SELECT * FROM hostel_rooms  WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->hostel_rooms_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $this->data['view_file_path']=$this->uri->segments[1].'/add'; 
            $this->add($this->data['arrRecord']['hostel_id']);
    }        


}

/* End of file hostel.php */
/* Location: ./application/controllers/hostel.php */        