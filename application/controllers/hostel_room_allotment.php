<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Hostel_room_allotment extends MY_Controller {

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


			$this->output->set_header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
			$this->output->set_header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
			$this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
			$this->output->set_header('Pragma: no-cache');
               
        }

 		       
        public function home(){
            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 


              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        } 
        
        public function listing($start_limit=0){
            $this->load->model('hostel_rooms_model');
            $arrFilterSelected = array();
            $varWhereClause = '';

            if ($this->input->get('filters', TRUE)) {
                
                   // $this->data['arrRecord']['hostel_id'] = $hostel_id;
                    $arrConditions = array();

            
                $arrFilterSelected = $this->input->get('filters', TRUE); 
                
                if (!empty($arrFilterSelected['hostel_id']))
                    $arrConditions[] = 'HR.hostel_id =  '. $arrFilterSelected['hostel_id'] . ' '; 

            }
            if (count($arrConditions))
                $varWhereClause = ' WHERE ' . implode(' AND ', $arrConditions);            
            
           $query = "SELECT HFD.floor_name,HFD.floor_number,H.name as hostel_name,  HR.*,group_concat(HRA.bed_no) as booked_beds FROM hostel_rooms HR "
                    . "INNER JOIN hostels H on HR.hostel_id = H.id "
                    . "LEFT OUTER JOIN hostel_room_allotment HRA on HRA.room_id = HR.id "
                    . "INNER JOIN hostel_floor_details AS HFD ON HR.hostel_floor_detail_id = HFD.id " . $varWhereClause . "  GROUP BY (HR.id)" ;
           
         
            $this->data['data_records'] = $this->common_model->findAll($query);
            

            $arrFilters = array();
            $arrSelectOptions     =$this->common_model->findAll('SELECT Hostel.name as name,Hostel.id as id FROM hostels Hostel order by name asc ');
            $arrSelectOptions           =   $this->selected_input_options('Hostel',$arrSelectOptions); 
            $selValue = html_escape(!empty($arrFilterSelected['hostel_id'])?$arrFilterSelected['hostel_id']:'');
            $arrFilters[]  =   array('title'=>'Hostel','type'=>'dropdown','options'=>array('name'=>'filters[hostel_id]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                        
            
            
            $this->data['arrFilters'] = $arrFilters;
            $this->load->view($this->data['view_file_path'], $this->data);
        }
        public function csv_export(){ 
            // file name 
            $filename = 'data_'.date('Ymd').'.csv'; 
            $where     = '';
            if(!empty($_GET['fdata'])){
                $where = ' WHERE HR.hostel_id =  '. $_GET['fdata'] . ' ';
            }

			$query = "SELECT H.name as hostel_name, HFD.floor_name, room_no, room_sharing_properties,  group_concat(',',HRA.bed_no) as booked_beds
			FROM hostel_rooms HR "
			. "INNER JOIN hostels H on HR.hostel_id = H.id "
			. "LEFT OUTER JOIN hostel_room_allotment HRA on HRA.room_id = HR.id "
			. "INNER JOIN hostel_floor_details AS HFD ON HR.hostel_floor_detail_id = HFD.id 
			  $where GROUP BY (HR.id)" ;
           
            $this->data['data_records'] = $this->common_model->findAll($query);
        
            header("Content-Description: File Transfer"); 
            header("Content-Disposition: attachment; filename=$filename"); 
            header("Content-Type: application/csv; ");
            // file creation 
            $file = fopen('php://output', 'w');

            $header = array( 'hostel_name', 'floor_name', 'room_no','Total Bed','booked beds'); 

            fputcsv($file, $header);
            foreach ($this->data['data_records'] as $key=>$line){ 
            fputcsv($file,$line); 
            }
            fclose($file); 
            exit; 
        }
  
        public function add($room_id){
            $this->load->model('hostel_room_allotment_model');
            $arrMessages=array();      
            $hasError=true;  

            
            
            $allotmentId=empty($this->data['arrRecord']['id'])?0:$this->data['arrRecord']['id'];
                         
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['room_id'] =   $this->input->post('room_id',TRUE);
                $this->data['arrRecord']['bed_no'] =   $this->input->post('bed_no',TRUE);
                $this->data['arrRecord']['alloted_to'] =   $this->input->post('alloted_to',TRUE);
                $this->data['arrRecord']['alloted_person_id'] =   $this->input->post('alloted_person_id',TRUE);
               
                $this->data['arrRecord']['joining_date'] = $this->input->post('joining_date',TRUE);                
                $this->data['arrRecord']['leaving_date']=$this->input->post('leaving_date',TRUE);
                
                $this->form_validation->set_rules('room_id', 'Room no','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('bed_no', 'Bed no','required|alpha_numeric|strip_tags');                
                $this->form_validation->set_rules('alloted_to', 'Alloted to','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('alloted_person_id', 'Name of alloted person','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('joining_date', 'Date of room joining','required|alpha_numeric|strip_tags');
                
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();

                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                        //$this->data['message']=implode('<br/>',$arrErrors);
                    }else{
                        $this->data['Data']=$this->data['arrRecord'];
                         if(empty($roomId)){

                            $this->db->where('alloted_person_id',$this->data['arrRecord']['alloted_person_id']);
                            $this->db->where('alloted_to',$this->data['arrRecord']['alloted_to']);
                            $query = $this->db->get('hostel_room_allotment');

                            if (!empty($query->result_array())){
                                $this->session->set_flashdata('dup_msg','Room is already alloted to selected users.');
                                redirect_back();
                            }
                            $Id=$this->hostel_room_allotment_model->insert('hostel_room_allotment',$this->data['Data'], 1);
                                unset($this->data['Data']);unset($this->data['arrRecord']);
                                 $arrMessages[]     =$this->lang->line('hostelroomAlloted');$hasError=false;
                         }else{

                            $this->db->where('alloted_person_id',$this->data['arrRecord']['alloted_person_id']);
                            $this->db->where('alloted_to',$this->data['arrRecord']['alloted_to']);
                            if(!empty($roomId))
                            {
                                $this->db->where('id !=',$roomId);  
                            }
                            $query = $this->db->get('hostel_room_allotment');

                            if (!empty($query->result_array())){
                                $this->session->set_flashdata('dup_msg','Room is already alloted to selected users.');
                                redirect_back();
                            }
                                $arrConditions=array('id'=>$roomId);
                                $arrMessages[]     =$this->lang->line('hostelroomAllotmentUpdated');$hasError=false;
                                $this->hostel_room_allotment_model->update('hostel_room_allotment',$this->data['Data'], $arrConditions);                              
                         }
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            if(!empty($room_id)){
                $this->data['arrRecord']['room_id'] =   $room_id;
            }
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            
            
           
            $arrHostelRooms  =$this->common_model->get_row_record('SELECT HR.* FROM hostel_rooms HR WHERE HR.id= "'.$room_id.'" ');
            $this->data['arrRecord']['Hostel_room_detailss'] = $arrHostelRooms;
            
            $arrStudents = $this->common_model->findAll("SELECT id,concat(firstName,' ',lastName ) as name,registrationNo from students");
            $this->data['arrRecord']['Students'] = $arrStudents;
            
            $arrStaff = $this->common_model->findAll("SELECT id,name from staffs");
            $this->data['arrRecord']['Staff'] = $arrStaff;            
            
            // Get all allocated beds in this room 
            $query = "SELECT * FROM hostel_room_allotment WHERE room_id = ".$room_id;
            $allocated_beds_arr = $this->common_model->findAll($query);
            $allocated_beds = array();
            if(!empty($allocated_beds_arr)){
                foreach ($allocated_beds_arr as $k=>$v){
                    $allocated_beds[] = $v['bed_no'];
                }
            }
           
            $this->data['arrRecord']['allocated_beds'] = $allocated_beds;                        
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }  
        
   
    
    function view_details($bed_no,$room_id){
        $this->load->model('hostel_room_allotment_model');
        $get_details_rs =  $this->hostel_room_allotment_model->get_row_record("SELECT * FROM hostel_room_allotment WHERE bed_no = ".$bed_no." AND room_id = ".$room_id);
        
        $query = "SELECT HRA.*,HRA.id as room_allotment_id, CONCAT(S.firstName,' ',S.middleName,' ',S.lastName) AS person_name, HR.* FROM hostel_room_allotment HRA INNER JOIN hostel_rooms HR ON HRA.room_id = HR.id";
            if($get_details_rs['alloted_to'] == 'Student'){    
                $query.= " INNER JOIN students S ON HRA.alloted_person_id = S.id ";
            }else{    
                $query.= " INNER JOIN staffs S ON HRA.alloted_person_id = S.id ";
            }            
            $query.= " WHERE HRA.bed_no = ".$bed_no." AND room_id = ".$room_id;
                $this->data['data_records'] = $this->common_model->get_row_record($query); 
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
       
        
    }
    
    function delete($id){
        $this->common_model->delete('hostel_room_allotment',array('id'=>$id));
         redirect('/hostel_room_allotment/listing/');
    }


}

/* End of file hostel.php */
/* Location: ./application/controllers/hostel.php */        