<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Transport extends MY_Controller {

	/**
	 * Transport controller.
	 *
	 
	 * So any other public methods not prefixed with an underscore will
	 * map to /Transport/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Transport class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }

        public function pick_up_point_listing($start_limit=0){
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

            $varWhereClause .=' ORDER BY distance ASC';
            $query="SELECT * FROM transport_pick_up_point".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);

            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_pick_up_point(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;          
            if($this->input->post('submit',TRUE))
            {
                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                $this->data['Data']['address'] =   $this->input->post('address',TRUE);
                $this->data['Data']['distance'] =   $this->input->post('distance',TRUE);
                $this->data['Data']['perMonthCharges'] =   $this->input->post('perMonthCharges',TRUE);
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }

                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('address', 'Address','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('distance', 'Distance','trim|required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('perMonthCharges', 'Per Month Charges','trim|required|alpha_numeric|strip_tags|numeric');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            if($this->check_value_exists('transport_pick_up_point','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Transport pick up point is already exists.');
                                redirect_back();
                            }

                            $arrMessages[]     =$this->lang->line('pickUpPointUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('transport_pick_up_point',$this->data['Data'],$arrConditions);
                            
                        }else{
                            if($this->check_value_exists('transport_pick_up_point','name',$this->input->post('name')))
                            {
                                $this->session->set_flashdata('dup_msg','Transport pick up point is already exists.');
                                redirect_back();
                            }
                            $arrMessages[]     =$this->lang->line('pickUpPointAdded');$hasError=false;
                            $arrReponse=$this->common_model->insert('transport_pick_up_point',$this->data['Data'], 1);
                        }
                        unset($this->data['Data']);
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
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

        public function edit_pick_up_point($id){
            $this->load->model('common_model');

            //reterive the records by using the primary key
            $query="SELECT * FROM transport_pick_up_point WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_pick_up_point';          
            $this->add_pick_up_point();
        }

        public function vehicles_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'registrationNo LIKE \'%'.$arrFilterSelected['registrationNo'].'%\'';

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $query="SELECT * FROM transport_vehicles".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'');
            $arrFilters[]  =   array('title'=>'Registration No','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_vehicles(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;          
            if($this->input->post('submit',TRUE))
            {

                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                $this->data['Data']['registrationNo'] =   $this->input->post('registrationNo',TRUE);
                $this->data['Data']['purchaseDate'] =   $this->input->post('purchaseDate',TRUE);
                $this->data['Data']['vehicleType'] =   $this->input->post('vehicleType',TRUE);
                $this->data['Data']['capacity'] =   $this->input->post('capacity',TRUE);
                $this->data['Data']['vehicleMake'] =   $this->input->post('vehicleMake',TRUE);
                $this->data['Data']['vehicleModel'] =   $this->input->post('vehicleModel',TRUE);
                $this->data['Data']['marketValue'] =   $this->input->post('marketValue',TRUE);
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }


                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('registrationNo', 'Registration No.','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('purchaseDate', 'Purchase Date','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('vehicleType', 'Vehicle Type','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('capacity', 'Capacity','trim|required|alpha_numeric|strip_tags|numeric');
                $this->form_validation->set_rules('marketValue', 'Market Value','trim|numeric');
                
                if ($this->form_validation->run() != FALSE)
                {
                    
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();

                    if(empty($this->data['Data']['marketValue'])){
                        $this->data['Data']['marketValue']=0;
                    }
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            $arrMessages[]     =$this->lang->line('vehiclesUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('transport_vehicles',$this->data['Data'],$arrConditions);
                            
                        }else{

                            $arrMessages[]    =$this->lang->line('vehiclesAdded');$hasError=false;
                            $arrReponse=$this->common_model->insert('transport_vehicles',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }    

                }else{
                    $this->data['arrRecord']=$this->data['Data'];
                    $arrMessages=$this->form_validation->error_array();
                }


            } 
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

            $arrVehicleType=array('Auto','Bus','Cab','Pickup Van','Rikshaw');
            $this->data['arrVehicleType']=$arrVehicleType;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_vehicles($id){
            $this->load->model('common_model');
            
            

            //reterive the records by using the primary key
            $query="SELECT * FROM transport_vehicles WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_vehicles';          
            $this->add_vehicles();
        }

        public function vehicle_driver_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'tVehicles.registrationNo LIKE \'%'.$arrFilterSelected['registrationNo'].'%\'';

                if(!empty($arrFilterSelected['staffId']))
                    $arrConditions[]    =   'Staff.id= \''.$arrFilterSelected['staffId'].'\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $query="SELECT tVehicleDriver.*,tVehicles.name vehicleName 
                    ,tVehicles.registrationNo
                    FROM transport_vehicle_driver tVehicleDriver 
                    INNER JOIN transport_vehicles tVehicles ON tVehicles.id=tVehicleDriver.vehicleId
                    INNER JOIN staffs Staff ON Staff.id=tVehicleDriver.staffId
                    ".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            $arrFilters =   array();

            $selValue =  html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:'');
            $arrFilters[]  =   array('title'=>'Emp. Id','type'=>'input','options'=>array('name'=>'filters[staffId]','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'');
            $arrFilters[]  =   array('title'=>'Registration No','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_vehicle_driver(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;          
            if($this->input->post('submit',TRUE))
            {

                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                $this->data['Data']['vehicleId'] =   $this->input->post('vehicleId',TRUE);
                $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                $this->data['Data']['mobileNo'] =   $this->input->post('mobileNo',TRUE);
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }


                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('vehicleId', 'Vehicle','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('staffId', 'Emp. Id','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('mobileNo', 'Mobile No.','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();

                    $query="SELECT * FROM staffs WHERE id!=0 AND id=".$this->data['Data']['staffId']." AND isActive='1'";
                    $arrStaffData=$this->common_model->get_row_record($query);
                    if(empty($arrStaffData)){
                        $arrErrors[]='This employee ID is inactive or not exists. Please check and try again.';
                    }else{
                        $editId=0;
                        if(!empty($this->data['arrRecord']['id'])){
                            $editId=$this->data['arrRecord']['id'];
                        }

                        $query="SELECT * FROM transport_vehicle_driver WHERE id!=$editId AND vehicleId=".$this->data['Data']['vehicleId']." AND staffId=".$this->data['Data']['staffId'];
                        $arrVehicleStaffDetails=$this->common_model->get_row_record($query);
                        if(empty($arrVehicleStaffDetails)){
                            $query="SELECT * FROM transport_vehicle_driver WHERE id!=$editId AND vehicleId=".$this->data['Data']['vehicleId'];
                            $arrVehicleData=$this->common_model->get_row_record($query);

                            $query="SELECT * FROM transport_vehicle_driver WHERE  id!=$editId AND staffId=".$this->data['Data']['staffId'];
                            $arrVehicleStaffData=$this->common_model->get_row_record($query);

                            if(!empty($arrVehicleData) && $arrVehicleData['staffId']!=$this->data['Data']['staffId']){
                                $arrErrors[]='Vehicle is already assigned';
                            }

                            if(!empty($arrVehicleStaffData) && $arrVehicleStaffData['vehicleId']!=$this->data['Data']['vehicleId']){
                                $arrErrors[]='Driver is already assigned';
                            }
                        }else{
                            $arrErrors[]='Combination Already Exist';
                        }
                        
                    }

                    
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            $arrMessages[]     =$this->lang->line('vehicleDriverUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('transport_vehicle_driver',$this->data['Data'],$arrConditions);
                            
                        }else{

                            $arrMessages[]     =$this->lang->line('vehicleDriverAdded');$hasError=false;
                            $arrReponse=$this->common_model->insert('transport_vehicle_driver',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        $arrMessages     =$arrErrors;
                    }    

                }else{
                    $this->data['arrRecord']=$this->data['Data'];
                    $arrMessages=$this->form_validation->error_array();
                }


            }  
            $vehicleId=0;

            if(!empty($this->data['arrRecord']['id'])){
                $vehicleId=$this->data['arrRecord']['id'];   
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrVehicles']     =   $this->common_model->findAll('SELECT * FROM transport_vehicles WHERE isActive=\'1\' OR id='.$vehicleId);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_vehicle_driver($id){
            $this->load->model('common_model');
            
            

            //reterive the records by using the primary key
            $query="SELECT * FROM transport_vehicle_driver WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_vehicle_driver';          
            $this->add_vehicle_driver();
        }

        public function route_listing($start_limit=0){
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


            $query="SELECT * FROM transport_route 
                    ".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);


            if(!empty($this->data['data_records'])){
                foreach($this->data['data_records'] as $key=>$row){
                    $routeId=$row['id'];
                    $query='SELECT name  FROM transport_pick_up_point PickUpPoint 
                        INNER JOIN transport_route_pick_up_point_map RoutePickUpPoint 
                        ON RoutePickUpPoint.pickUpPointId=PickUpPoint.id  AND RoutePickUpPoint.routeId='.$routeId.'
                        ORDER BY RoutePickUpPoint.flow ASC';
                    $arrData=$this->common_model->findAll($query);
                    $arrPickupPointName=array();$pickUpPoints='';
                    if(!empty($arrData)){
                        foreach($arrData as $row){
                            if(count($arrPickupPointName)>0 && count($arrPickupPointName)%5==0)
                                $arrPickupPointName[]=$row['name'].'<br/>';
                            else
                                $arrPickupPointName[]=$row['name'];
                        }
                        $pickUpPoints=implode(" >> ", $arrPickupPointName);
                    }
                    $this->data['data_records'][$key]['pickUpPoints']=$pickUpPoints;
             
                }
            }

            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_route(){
            $this->load->model('common_model');
            $arrPickUpPointIds=array();
            $arrMessages=array();      
            $hasError=true;              
            if($this->input->post('submit',TRUE))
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
                $arrPickUpPointIds=$this->input->post('pickUpPointId',TRUE);

                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('pickUpPointId', 'Pick-up Point','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    if(count($arrErrors)==0){
                        
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            if($this->check_value_exists('transport_pick_up_point','name',$this->input->post('name'),$this->data['arrRecord']['id']))
                            {
                                $this->session->set_flashdata('dup_msg','Transport pick up point is already exists.');
                                redirect_back();
                            }

                            $arrMessages[]     =$this->lang->line('routeUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $this->common_model->update('transport_route',$this->data['Data'],$arrConditions);
                            
                            $this->common_model->delete('transport_route_pick_up_point_map',array('routeId'=>$this->data['arrRecord']['id']));


                            $i=0;
                            $this->common_model->addCreateModified=false;
                            foreach($arrPickUpPointIds as $pId){
                                $i++;
                                $arrData=array('pickUpPointId'=>$pId,'routeId'=>$this->data['arrRecord']['id'],'flow'=>$i);
                                $this->common_model->insert('transport_route_pick_up_point_map',$arrData, 1);
                            }

                        }else{

                            if($this->check_value_exists('transport_route','name',$this->input->post('name')))
                            {
                                $this->session->set_flashdata('dup_msg','Route is already exists.');
                                redirect_back();
                            }


                            $arrMessages[]    =$this->lang->line('routeAdded');$hasError=false;
                            $id=$this->common_model->insert('transport_route',$this->data['Data'], 1);
                            $i=0;
                            $this->common_model->addCreateModified=false;
                            foreach($arrPickUpPointIds as $pId){
                                $i++;
                                $arrData=array('pickUpPointId'=>$pId,'routeId'=>$id,'flow'=>$i);
                                $this->common_model->insert('transport_route_pick_up_point_map',$arrData, 1);
                            }
                            unset($this->data['arrRecord']);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }   

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            

            $pickUpPointIds=0;
            if(!empty($this->data['arrRecord']['id'])){
                $query='SELECT * FROM transport_route_pick_up_point_map where routeId='.$this->data['arrRecord']['id'];
                $arrData=$this->common_model->findAll($query);
                if(!empty($arrData)){
                    $arrIds=array();
                    for($i=0; $i<count($arrData); $i++){
                        $arrIds[]=$arrData[$i]['pickUpPointId'];
                    }
                    $pickUpPointIds=implode(',',$arrIds);

                    if(empty($arrPickUpPointIds))
                        $arrPickUpPointIds=$arrIds;
                }

                
                 
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrPickUpPointIds']=$arrPickUpPointIds;
            

            $this->data['arrPickUpPoints']     =   $this->common_model->findAll('SELECT * FROM transport_pick_up_point WHERE isActive=\'1\' OR id IN ('.$pickUpPointIds.') ORDER BY distance ASC');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_route($id){
            $this->load->model('common_model');
            
            

            //reterive the records by using the primary key
            $query="SELECT * FROM transport_route WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_route';          
            $this->add_route();
        }

        public function vehicle_route_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
                if(!empty($arrFilterSelected['vehicleId']))
                    $arrConditions[]    =   'tVehicleRoute.vehicleId = \''.$arrFilterSelected['vehicleId'].'\'';

                if(!empty($arrFilterSelected['routeId']))
                    $arrConditions[]    =   'tVehicleRoute.routeId = \''.$arrFilterSelected['routeId'].'\'';

               
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $query="SELECT tVehicleRoute.*,tVehicle.name vehicleName
                    ,tRoute.name routeName
                     FROM transport_vehicle_route tVehicleRoute
                    INNER JOIN  transport_vehicles tVehicle ON tVehicle.id=tVehicleRoute.vehicleId
                    INNER JOIN  transport_route tRoute ON tRoute.id=tVehicleRoute.routeId
                    ".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);

            $arrFilters =   array();

            
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_route');            
            $arrSelectOptions           =   $this->selected_input_options('Route',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['routeId'])?$arrFilterSelected['routeId']:'');
            $arrFilters[]  =   array('title'=>'Route','type'=>'dropdown','options'=>array('name'=>'filters[routeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           
 
            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_vehicles');            
            $arrSelectOptions           =   $this->selected_input_options('Vehicle',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['vehicleId'])?$arrFilterSelected['vehicleId']:'');
            $arrFilters[]  =   array('title'=>'Vehicle','type'=>'dropdown','options'=>array('name'=>'filters[vehicleId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_vehicle_route(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;  
             if($this->input->post('submit',TRUE))
            {

                $this->data['Data']['vehicleId'] =   $this->input->post('vehicleId',TRUE);
                $this->data['Data']['routeId'] =   $this->input->post('routeId',TRUE);
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }
                $this->form_validation->set_rules('vehicleId', 'Vehicle','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('routeId', 'Route','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();$editId=0;
                    if(!empty($this->data['arrRecord']['id'])){
                        $editId=$this->data['arrRecord']['id'];
                        $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                        $this->data['arrRecord']=$this->data['Data'];
                            
                    }

                    $query="SELECT * FROM transport_vehicle_route WHERE id!=".$editId." AND vehicleId=".$this->data['Data']['vehicleId']." AND routeId=".$this->data['Data']['routeId'];
                    $arrData=$this->common_model->get_row_record($query);
                    if(!empty($arrData)){
                        $arrErrors[]='Combination Already Exist';
                    }else{
                        //
                        $query="SELECT * FROM transport_vehicle_route WHERE id!=".$editId." AND vehicleId=".$this->data['Data']['vehicleId'];
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            $arrErrors[]='Vehicle is not available';
                        }
                    
                    }

                    if(count($arrErrors)==0){
                        
                        if(!empty($this->data['arrRecord']['id'])){
                            $arrMessages[]     =$this->lang->line('vehicleRouteUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $this->common_model->update('transport_vehicle_route',$this->data['Data'],$arrConditions);
                       
                        }else{

                            $arrMessages[]     =$this->lang->line('vehicleRouteAdded');$hasError=false;
                            $id=$this->common_model->insert('transport_vehicle_route',$this->data['Data'], 1);
                           
                            unset($this->data['arrRecord']);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }   

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            

            $vehicleId=0;$routeId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $vehicleId=$this->data['arrRecord']['vehicleId'];
                $routeId=$this->data['arrRecord']['routeId'];
                 
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrVehicles']     =$this->common_model->findAll('SELECT id,name FROM transport_vehicles WHERE id='.$vehicleId.' OR isActive=\'1\''); 
            $this->data['arrRoute']     =$this->common_model->findAll('SELECT id,name FROM transport_route WHERE id='.$routeId.' OR isActive=\'1\'');            
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_vehicle_route($id){
            $this->load->model('common_model');
            
            $query="SELECT * FROM transport_vehicle_route WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_vehicle_route';          
            $this->add_vehicle_route();   
        }

        public function passanger_listing($start_limit=0){

            $arrFilterSelected  =   array();
            $varWhereClause =   ''; 
			if($this->input->get('search',TRUE))
			{
				if($this->input->get('filters',TRUE)){
					$arrFilterSelected  =   $this->input->get('filters',TRUE);
					$arrConditions  =   array();
					
					$academicYearId    =   $this->session->userdata['academic_year'];
					$arrConditions[]    =   'Student.academicYearId = \''.$academicYearId.'\'';

					if(!empty($arrFilterSelected['pickUpPointId']))
						$arrConditions[]    =   'tPassanger.pickUpPointId = \''.$arrFilterSelected['pickUpPointId'].'\'';

					if(!empty($arrFilterSelected['vehicleId']))
						$arrConditions[]    =   'tPassanger.vehicleId = \''.$arrFilterSelected['vehicleId'].'\'';

					if(!empty($arrFilterSelected['routeId']))
						$arrConditions[]    =   'tPassanger.routeId = \''.$arrFilterSelected['routeId'].'\'';               

					if(!empty($arrFilterSelected['classSectionId'])){
						$arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
						$arrConditions[]    =   'Student.classId='.$arrClassSection[0];
						$arrConditions[]    =   'Student.sectionId='.$arrClassSection[1];
					}
				   
					if(count($arrConditions))
						$varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
				}


				$query='SELECT tPassanger.id transportPassangerId, tPassanger.student_id, tPickUpPoint.name pickUpPointName,tVehicle.name vehicleName,tRoute.name routeName, Student.srId,Student.registrationNo, Student.firstName,Student.middleName,Student.lastName, 				IF(Student.gender=\'F\',\'D/O\',\'S/O\') guardianPrefix, StudentDetail.fatherFirstName, StudentDetail.fatherMiddleName, StudentDetail.fatherLastName
				FROM student_fee_details tPassanger
				INNER JOIN transport_pick_up_point tPickUpPoint ON tPickUpPoint.id=tPassanger.pickUpPointId
				INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassanger.vehicleId
				INNER JOIN transport_route tRoute ON tRoute.id=tPassanger.routeId
				inner JOIN students Student ON Student.id=tPassanger.student_id
				LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
				'.$varWhereClause;
					
				$this->get_records($start_limit, $query);        
			}

            $arrFilters =   array();
            
            $arrSelectOptions = $this->common_model->findAll('SELECT id,name FROM transport_pick_up_point WHERE isActive=\'1\'');            
            $arrSelectOptions = $this->selected_input_options('Pick-up Point',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['pickUpPointId'])?$arrFilterSelected['pickUpPointId']:'');
            $arrFilters[] = array('title'=>'Pick-up Point','type'=>'dropdown','options'=>array('name'=>'filters[pickUpPointId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions = $this->common_model->findAll('SELECT id,name FROM transport_route WHERE isActive=\'1\'');            
            $arrSelectOptions = $this->selected_input_options('Route',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['routeId'])?$arrFilterSelected['routeId']:'');
            $arrFilters[] = array('title'=>'Route','type'=>'dropdown','options'=>array('name'=>'filters[routeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
 
            $arrSelectOptions = $this->common_model->findAll('SELECT id,name FROM transport_vehicles  WHERE isActive=\'1\'');            
            $arrSelectOptions = $this->selected_input_options('Vehicle',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['vehicleId'])?$arrFilterSelected['vehicleId']:'');
            $arrFilters[] = array('title'=>'Vehicle','type'=>'dropdown','options'=>array('name'=>'filters[vehicleId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions = $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\', ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId = Class.id INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId = ClassSection.id ORDER BY Class.flow,ClassSection.flow');
			
            $arrSelectOptions = $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[] = array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            

            $this->data['arrFilters'] = $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_passanger(){
           
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;  
             if($this->input->post('submit',TRUE))
            {

                $this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                $this->data['Data']['passangerType'] =   $this->input->post('passangerType',TRUE);
                $this->data['Data']['passangerId'] =   $this->input->post('passangerId',TRUE);
                $this->data['Data']['pickUpPointId'] =   $this->input->post('pickUpPointId',TRUE);
                $this->data['Data']['vehicleId'] =   $this->input->post('vehicleId',TRUE);
                if(!empty($this->data['Data']['vehicleId'])){
                    $arrEx=explode('-',$this->data['Data']['vehicleId']);
                    $this->data['Data']['vehicleId']=$arrEx[0];
                    $this->data['Data']['routeId']=$arrEx[1];
                    
                }else{
                    $this->data['Data']['vehicleId']=0;
                    $this->data['Data']['routeId']=0;
                }

                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }
                $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('passangerType', 'Passanger Type','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('passangerId', 'S.R. Id/Staff','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('pickUpPointId', 'Pick-up Point','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('vehicleId', 'Vehicle','required|alpha_numeric|strip_tags');
                
                if ($this->form_validation->run() != FALSE)
                {
                    
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();$editId=0;
                    if(!empty($this->data['arrRecord']['id'])){
                        $editId=$this->data['arrRecord']['id'];
                        $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                        $this->data['arrRecord']=$this->data['Data'];
                            
                    }

                    $pType='';
                    if($this->data['Data']['passangerType']=='0'){
                        $query="SELECT * FROM students WHERE srId='".$this->data['Data']['passangerId']."'";
                        $arrData=$this->common_model->get_row_record($query);
                        $pType='Student';
                    }else{
                        $query="SELECT * FROM staffs WHERE id='".$this->data['Data']['passangerId']."'";
                        $arrData=$this->common_model->get_row_record($query);
                        $pType='Staff';
                    }

                    if(empty($arrData)){
                        $arrErrors[]=$pType.' does not exist';
                    }else{
                        $this->data['Data']['passangerId']=$arrData['id'];
                        $query="SELECT * FROM transport_passangers WHERE id!=".$editId." AND passangerId=".$this->data['Data']['passangerId']." AND passangerType='".$this->data['Data']['passangerType']."' AND academicYearId=".$this->data['Data']['academicYearId'];
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            $arrErrors[]='Passenger already exist';
                        }
                    }

                    if(count($arrErrors)==0){
                        
                        if(!empty($this->data['arrRecord']['id'])){
                            $arrMessages[]     =$this->lang->line('passangerUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $this->common_model->update('transport_passangers',$this->data['Data'],$arrConditions);
                       
                        }else{

                            $arrMessages[]     =$this->lang->line('passangerAdded');$hasError=false;
                            $id=$this->common_model->insert('transport_passangers',$this->data['Data'], 1);
                            $this->data['Data']['id']=$id;
                            $this->_create_passenger_monthly_pickup_point($this->data['Data']);
                            unset($this->data['arrRecord']);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }   

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }

            $pickUpPointId=0;$academicYearId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $pickUpPointId=$this->data['arrRecord']['pickUpPointId'];
                $academicYearId=$this->data['arrRecord']['academicYearId'];
                 
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$academicYearId);
            
            $this->data['arrPickUpPoints']     =$this->common_model->findAll('SELECT id,name FROM transport_pick_up_point WHERE id='.$pickUpPointId.' OR isActive=\'1\''); 
            
            $query='SELECT tPickUpPointRouteMap.*, tVehicleRoute.vehicleId,tVehicle.name vehicleName,tRoute.name routeName
                        FROM transport_route_pick_up_point_map tPickUpPointRouteMap
                        INNER JOIN transport_route tRoute ON tRoute.id=tPickUpPointRouteMap.routeId AND  tRoute.isActive=\'1\'
                        INNER JOIN transport_vehicle_route tVehicleRoute ON tVehicleRoute.routeId=tRoute.id
                        INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tVehicleRoute.vehicleId AND  tVehicle.isActive=\'1\'  ';



            $this->data['transport_vehicles']     =$this->common_model->findAll($query); 

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));          
            
        }

		public function get_stop_fees()
		{
			echo "Yahoo";
		}

        public function edit_passanger($id){

            $this->load->model('common_model');
            
            $arrMessages=array();      
            $hasError=true;  
            $query="SELECT student_id, is_transport, pickUpPointId, vehicleId, routeId, tp_apr, tp_may, tp_jun, tp_jul, tp_aug, tp_sep, tp_oct, tp_nov, tp_dec, tp_jan, tp_feb, tp_mar, tPickUpPoint.name pickUpPointName,tVehicle.name vehicleName, Student.srId 
			FROM student_fee_details tPassanger 
			left JOIN transport_pick_up_point tPickUpPoint ON tPickUpPoint.id=tPassanger.pickUpPointId 
			LEFT JOIN transport_vehicles tVehicle ON tVehicle.id=tPassanger.vehicleId 
			left JOIN transport_route tRoute ON tRoute.id=tPassanger.routeId 
			inner JOIN students Student ON Student.id=tPassanger.student_id 
			WHERE tPassanger.student_id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            $this->data['visibility'] = 0;
			
			if($this->input->post('submit',TRUE))
            {
                $this->data['Data']=array();
                if($this->input->post('is_transport',TRUE))
                {
                    $this->data['arrRecord']['is_transport']    =   'YES';
                    $this->data['Data']['is_transport']    =   'YES';
					
					$this->data['Data']['pickUpPointId'] =   $this->input->post('pickUpPointId',TRUE);
					$this->data['Data']['vehicleId'] =   $this->input->post('vehicleId',TRUE);
					
					$this->data['Data']['tp_apr'] =   $this->input->post('tp_apr',TRUE);
					$this->data['Data']['tp_may'] =   $this->input->post('tp_may',TRUE);
					$this->data['Data']['tp_jun'] =   $this->input->post('tp_jun',TRUE);
					$this->data['Data']['tp_jul'] =   $this->input->post('tp_jul',TRUE);
					$this->data['Data']['tp_aug'] =   $this->input->post('tp_aug',TRUE);
					$this->data['Data']['tp_sep'] =   $this->input->post('tp_sep',TRUE);
					$this->data['Data']['tp_oct'] =   $this->input->post('tp_oct',TRUE);
					$this->data['Data']['tp_nov'] =   $this->input->post('tp_nov',TRUE);
					$this->data['Data']['tp_dec'] =   $this->input->post('tp_dec',TRUE);
					$this->data['Data']['tp_jan'] =   $this->input->post('tp_jan',TRUE);
					$this->data['Data']['tp_feb'] =   $this->input->post('tp_feb',TRUE);
					$this->data['Data']['tp_mar'] =   $this->input->post('tp_mar',TRUE);
				
                }
                else
                {
                    $this->data['arrRecord']['is_transport']    =   'NO';
                    $this->data['Data']['is_transport']    =   'NO';
					$this->data['Data']['pickUpPointId'] =   0;
					$this->data['Data']['vehicleId'] =   0;
					
					$this->data['Data']['tp_apr'] =   0;
					$this->data['Data']['tp_may'] =   0;
					$this->data['Data']['tp_jun'] =   0;
					$this->data['Data']['tp_jul'] =   0;
					$this->data['Data']['tp_aug'] =   0;
					$this->data['Data']['tp_sep'] =   0;
					$this->data['Data']['tp_oct'] =   0;
					$this->data['Data']['tp_nov'] =   0;
					$this->data['Data']['tp_dec'] =   0;
					$this->data['Data']['tp_jan'] =   0;
					$this->data['Data']['tp_feb'] =   0;
					$this->data['Data']['tp_mar'] =   0;
                }
				

				
                if(!empty($this->data['Data']['vehicleId'])){
                    $arrEx=explode('-',$this->data['Data']['vehicleId']);
                    $this->data['Data']['vehicleId']=$arrEx[0];
                    $this->data['Data']['routeId']=$arrEx[1];
                  
				  
                }else{
                    $this->data['Data']['vehicleId']=0;
                    $this->data['Data']['routeId']=0;
                }
                $arrMessages[] = $this->lang->line('passangerUpdated');
				$hasError=false;
                $arrConditions=array('student_id'=>$this->input->post('student_id',TRUE));
		
				
                $this->common_model->update('student_fee_details',$this->data['Data'],$arrConditions);
            }

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

            unset($this->data['query']);  
            $pickUpPointId=null;$academicYearId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $pickUpPointId=$this->data['arrRecord']['pickUpPointId'];
                $academicYearId=$this->data['arrRecord']['academicYearId'];
                $pickUpPointId =  ' and id='.$pickUpPointId;
            }

           $this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$academicYearId);
            
           $this->data['arrPickUpPoints'] = $this->common_model->findAll('SELECT id,name FROM transport_pick_up_point WHERE isActive=\'1\' '.$pickUpPointId.''); 
            
            $query='SELECT tPickUpPointRouteMap.*, tVehicleRoute.vehicleId,tVehicle.name vehicleName,tRoute.name routeName
                        FROM transport_route_pick_up_point_map tPickUpPointRouteMap
                        INNER JOIN transport_route tRoute ON tRoute.id=tPickUpPointRouteMap.routeId AND  tRoute.isActive=\'1\'
                        INNER JOIN transport_vehicle_route tVehicleRoute ON tVehicleRoute.routeId=tRoute.id  AND  tVehicleRoute.isActive=\'1\' 
                        INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tVehicleRoute.vehicleId AND  tVehicle.isActive=\'1\'  ';



            $this->data['transport_vehicles']     =$this->common_model->findAll($query); 


           
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
        }


        private function _create_passenger_monthly_pickup_point($arrPassengerDetails){
            if($arrPassengerDetails['passangerType']=='0'){
                //INSERT INTO transport_passenger_pp_interval transport_passenger_pp_interval 
                $query='SELECT * FROM transport_pick_up_point_interval WHERE isActive=\'1\' ORDER BY flow ASC';
                $arrData=$this->common_model->findAll($query);
                if(!empty($arrData)){
                    foreach($arrData as $row){
                            $arrInsertData=array();
                            $arrInsertData['transportPassengerId']=$arrPassengerDetails['id'];
                            $arrInsertData['pickUpPointId']=$arrPassengerDetails['pickUpPointId'];
                            $arrInsertData['routeId']=$arrPassengerDetails['routeId'];
                            $arrInsertData['vehicleId']=$arrPassengerDetails['vehicleId'];
                            $arrInsertData['pickUpPointIntervalId']=$row['id'];
                            $arrInsertData['isActive']='1';
                            $arrInsertData['createdBy']=$arrPassengerDetails['createdBy'];
                            $this->common_model->insert('transport_passenger_pp_interval',$arrInsertData, 1);
                    }
                }
            }
                
        }

        public function manage_passanger_route($id){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;  
            if($this->input->post('submit',TRUE))
            {
                $this->data['Data']=array();
                $arrPickUpPoints=$this->input->post('pickUpPointId',TRUE);
                $arrVehicles=$this->input->post('vehicleId',TRUE);
                $arrIsActive=$this->input->post('isActive',TRUE);
                //echo '<pre>';print_r($_POST);print_r($arrisActive);print_r($arrVehicles);print_r($arrPickUpPoints);
                //echo '</pre>';
                $invalidVehicle=$invalidPickUpPoint=false;
                $arrErrors=array();
                foreach($arrPickUpPoints as $key=>$row){
                    if(empty($row)){
                        $invalidPickUpPoint=true;
                    }

                    if(empty($arrVehicles[$key])){
                        $invalidVehicle=true;
                    }
                }

                if($invalidPickUpPoint){
                    $arrErrors[]='Pick-up Point can not be empty';
                }
                if($invalidVehicle){
                    $arrErrors[]='Vehicle(Route) can not be empty';
                }
                //echo '<pre>';print_r($arrErrors);echo '</pre>';
                if(count($arrErrors)==0){
                    foreach($arrPickUpPoints as $key=>$row){
                        $arrVehcileRoute=explode('-',$arrVehicles[$key]);
                        $arrData=array();
                        $arrData['pickUpPointId']=$row;
                        $arrData['vehicleId']=$arrVehcileRoute[0];
                        $arrData['routeId']=$arrVehcileRoute[1];
                        if(empty($arrIsActive[$key])){
                            $arrData['isActive']='0';
                        }else{
                            $arrData['isActive']='1';
                        }
                        $arrData['createdBy']=$this->userId;

                        $this->common_model->update('transport_passenger_pp_interval',$arrData, array('id'=>$key));

                    }
                    $arrMessages[]     =$this->lang->line('passangerUpdated');$hasError=false;
                }else{
                    //$this->data['message']     =implode('<br/>', $arrErrors);
                    $arrMessages=$arrErrors;
                }

            }
            
            //reterive the records by using the primary key
            $query="SELECT AY.name academicYearName,tPassanger.passangerType,Student.srId,
                        tPickUpPointInterval.name feeHead,tPassangerPPInterval.*
                    FROM transport_passangers tPassanger
                    INNER JOIN transport_passenger_pp_interval tPassangerPPInterval ON 
                        tPassanger.id=tPassangerPPInterval.transportPassengerId AND tPassanger.id=".$id."                    
                    INNER JOIN acedemic_years AY ON AY.id=tPassanger.academicYearId
                    INNER JOIN transport_pick_up_point_interval tPickUpPointInterval ON tPickUpPointInterval.id=tPassangerPPInterval.pickUpPointIntervalId
                    INNER JOIN transport_pick_up_point tPickUpPoint ON tPickUpPoint.id=tPassangerPPInterval.pickUpPointId
                    INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassangerPPInterval.vehicleId
                    INNER JOIN transport_route tRoute ON tRoute.id=tPassangerPPInterval.routeId
                    LEFT JOIN students Student ON Student.id=tPassanger.passangerId 
                    ORDER BY tPickUpPointInterval.flow ASC
                    ";
            
            $this->data['query']  =   $query;

            $this->data['arrRecord']=$this->common_model->findAll($this->data['query']);
           $this->data['model']=$this;
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }    
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrPickUpPoints']     =$this->common_model->findAll('SELECT id,name FROM transport_pick_up_point'); 
           

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
        }

        public function student_fee_listing($studentId, $start_limit=0){
            $this->load->model('student_model');


            
            $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId." AND Student.tcGenerated='0'
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";


            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }


            $acedemicYearQuery='(NOW() BETWEEN AY.startDate AND AY.endDate)';
            $academicYearId=$this->data['arrRecord']['academicYearId'];
            
            if($this->input->get('academicYearId',TRUE)){
                $academicYearId=$this->input->get('academicYearId',TRUE);
            }

            if(!empty($academicYearId))
                $acedemicYearQuery='AY.id='.$academicYearId;

            $query='SELECT  
                    tPicpupPoint.*,tPassengerPPInterval.id tPassengerPPIntervalId,AY.name acedemicYearName,tPPInterval.name pickUpPointIntervalName,
                    StudentFeeMap.id studentFeeMapId,StudentFeeMap.studentFeeId,StudentFeeMap.feeAmount,StudentFeeMap.feeFineAmount,StudentFeeMap.discountAmount,StudentFeeMap.paidAmount,
                    StudentFee.paymentStatus,tRoute.name routeName,tVehicle.name vehicleName,
                    0 fine,StudentFee.oldReceipt,StudentFee.invoiceNo
                
                    FROM acedemic_years AY
                    INNER JOIN transport_passangers tPassenger ON tPassenger.academicYearId=AY.id AND '.$acedemicYearQuery.' AND tPassenger.`passangerId`='.$studentId.'   AND tPassenger.`passangerType`=\'0\' AND AY.isActive=\'1\' 
                    INNER JOIN transport_passenger_pp_interval tPassengerPPInterval ON tPassengerPPInterval.transportPassengerId=tPassenger.id  AND tPassengerPPInterval.isActive=\'1\' 
                    INNER JOIN transport_pick_up_point tPicpupPoint ON tPicpupPoint.id=tPassengerPPInterval.pickUpPointId
                    INNER JOIN transport_pick_up_point_interval tPPInterval ON tPPInterval.id=tPassengerPPInterval.pickUpPointIntervalId
                    INNER JOIN transport_route tRoute ON tRoute.id=tPassengerPPInterval.routeId
                    INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassengerPPInterval.vehicleId
                    LEFT JOIN transport_student_fee_map StudentFeeMap ON StudentFeeMap.trasnportPassengerPPIntervalId=tPassengerPPInterval.id AND StudentFeeMap.academicYearId=AY.id AND StudentFeeMap.studentId=tPassenger.`passangerId`
                    LEFT JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId 

                    ORDER BY tPPInterval.flow ASC
                    ';

            $this->get_records($start_limit, $query);
            $this->data['studentId']=$studentId;
            $this->data['academicYearId']=$academicYearId;

            $this->data['isTransportFees']=1;
            
            $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            
            //pr($this->data);die;
            if($this->userId==1){
                //echo $query;
                //echo '<pre>';print_r($this->data['data_records']);
            } 
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function add_fee($studentId){
            $this->load->model('student_model');
            $this->load->model('account_model');
            $arrMessages=array();      
            $hasError=true;  

            $academicYearId=0;
            if($this->input->post('academicYearId',TRUE)){
                $academicYearId=$this->input->post('academicYearId',TRUE);
            }
            
            $query="SELECT Student.*,Class.name className,ClassSection.name classSectionName,
            IF(Student.gender='F','D/O','S/O') guardianPrefix,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId." AND Student.tcGenerated='0'
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            $acedemicYearQuery='AY.id='.$academicYearId;
            $arrFeeId=$this->input->post('recordId',TRUE)?$this->input->post('recordId',TRUE):$this->input->post('tPassengerPPIntervalId',TRUE);

            if(is_array($arrFeeId) && count($arrFeeId)){
                $varFeeIDs=implode(',',$arrFeeId);
                //AND (NOW() BETWEEN AY.startDate AND AY.endDate) 
                $query='SELECT  
                    tPicpupPoint.*,tPassengerPPInterval.id tPassengerPPIntervalId,AY.name acedemicYearName,tPPInterval.name pickUpPointIntervalName,
                    StudentFeeMap.id studentFeeId,StudentFeeMap.feeAmount,StudentFeeMap.feeFineAmount,StudentFeeMap.discountAmount,StudentFeeMap.paidAmount feeReceived,
                    StudentFee.paymentStatus,
                    0 fine
                
                    FROM acedemic_years AY
                    INNER JOIN transport_passangers tPassenger ON tPassenger.academicYearId=AY.id AND '.$acedemicYearQuery.' AND tPassenger.`passangerId`='.$studentId.'   AND tPassenger.`passangerType`=\'0\' AND AY.isActive=\'1\'
                    INNER JOIN transport_passenger_pp_interval tPassengerPPInterval ON tPassengerPPInterval.transportPassengerId=tPassenger.id  AND tPassengerPPInterval.isActive=\'1\' 
                        AND tPassengerPPInterval.id IN ('.$varFeeIDs.')
                    INNER JOIN transport_pick_up_point tPicpupPoint ON tPicpupPoint.id=tPassengerPPInterval.pickUpPointId
                    INNER JOIN transport_pick_up_point_interval tPPInterval ON tPPInterval.id=tPassengerPPInterval.pickUpPointIntervalId
                    LEFT JOIN transport_student_fee_map StudentFeeMap ON StudentFeeMap.trasnportPassengerPPIntervalId=tPassengerPPInterval.id AND StudentFeeMap.academicYearId=AY.id AND StudentFeeMap.`studentId`=tPassenger.`passangerId`
                    LEFT JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId 
                    ORDER BY tPPInterval.flow ASC
                    ';
              

                $arrAllFeeRecords=$this->student_model->findAll($query);
                if(empty($arrAllFeeRecords)){
                    redirect(SITE_REDIRECT_LOGGED);
                }
            }else{
                redirect('/student/listing_fee/'.$studentId);
            }
            
            $arrRecords=array();$arrFeeIds=array();
            for($i=0; $i<count($arrAllFeeRecords); $i++){
                //if payment failed then not sum the amount
                if(empty($arrAllFeeRecords[$i]['feeReceived']) || empty($arrAllFeeRecords[$i]['paymentStatus']))
                        $arrAllFeeRecords[$i]['feeReceived']=0;
                    //discount is count as fee received
                if(empty($arrAllFeeRecords[$i]['discountAmount']))
                    $arrAllFeeRecords[$i]['feeDiscountGiven'] =$arrAllFeeRecords[$i]['discountAmount'];

                if(!in_array($arrAllFeeRecords[$i]['tPassengerPPIntervalId'], $arrFeeIds)){
                    $arrFeeIds[]=$arrAllFeeRecords[$i]['tPassengerPPIntervalId'];


                    $arrRecords[]=$arrAllFeeRecords[$i];
                }else{
                    $recordIndex=array_search($arrAllFeeRecords[$i]['tPassengerPPIntervalId'], $arrFeeIds);
                    $arrRecords[$recordIndex]['feeReceived'] +=$arrAllFeeRecords[$i]['feeReceived'];
                    //$arrRecords[$recordIndex]['feeDiscountGiven'] +=$arrAllFeeRecords[$i]['feeDiscountGiven'];
                }

                
            }
            
            //echo '<pre>';print_r($arrAllFeeRecords);die;
            $query='SELECT FeeDiscount.* FROM staff_od_map StaffOdMap
                    INNER JOIN od_role_map OdRoleMap ON OdRoleMap.`odId`=StaffOdMap.`odId` AND StaffOdMap.staffId='.$this->userId.'
                    INNER JOIN roles Role ON Role.`id`=OdRoleMap.`roleId`
                    INNER JOIN fee_discounts FeeDiscount ON FeeDiscount.id=Role.`feeDiscountId` AND NOW() BETWEEN FeeDiscount.`startDate` AND FeeDiscount.`endDate`
                    ORDER BY FeeDiscount.`discount` DESC LIMIT 0,1
                    ';
            
            
            $this->data['staffDiscount']        =$this->student_model->findAll($query);
            if($this->input->post('addFee',TRUE))
            { 
                $this->form_validation->set_rules('paymentModeId', 'Payment Mode','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('paymentReceivedDate', 'Payment Received Date','required|alpha_numeric|strip_tags');
                if(in_array($this->input->post('paymentModeId',TRUE),array(2,3))){
                    $this->form_validation->set_rules('bankAccountId', 'To Bank A/c','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('bankName', 'Account Holder Bank Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('accountHolderName', 'Account Holder Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDNo', 'Cheque / Demand Draft / No.','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDDate', 'Cheque / Demand Draft / Date','required|alpha_numeric|strip_tags');
                    if(in_array($this->input->post('paymentModeId',TRUE),array(3))){
                        $this->form_validation->set_rules('draftPayableAt', 'Draft Payable At','required|alpha_numeric|strip_tags');
                    }
                }

                if(in_array($this->input->post('paymentModeId',TRUE),array(1,2,3))){
                    $this->form_validation->set_rules('location', 'Location','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDCashStatus', 'Cheque / Demand Draft / Cash Status','required|alpha_numeric|strip_tags');
                }
                $isPartialPayment=0;
                
                if(check_module_action_access($this->data['actionLists'], 'transport/receive_partial_fees') && count($arrFeeId)==1 && $this->input->post('partialPayment',TRUE)==1){
                    $isPartialPayment=1;
                    $this->form_validation->set_rules('partialPaymentAmount', 'Final Amount','required|alpha_numeric|strip_tags');
                }

                if ($this->form_validation->run() != FALSE)
                {


                    $arrStudentFees=array();
                    $totalfeeAmount=0;$totalfeefineAmount=0;$partialPaymentAmount=0;$totalFeeReceived=0;
                    if($isPartialPayment==1){
                        $partialPaymentAmount=$this->input->post('partialPaymentAmount',TRUE);
                        if($partialPaymentAmount<=1){
                            $partialPaymentAmount=0;$isPartialPayment=0;
                        }
                    }

                    for($i=0;$i<count($arrRecords);$i++){

                            //todo(Deepesh) fine calculation of pending fee amount if partial fee has been paid,
                            //ask from client-schools how they want,advise keep it strict no need to do so
                            $arrData=array();
                            $arrData['trasnportPassengerPPIntervalId']=$arrRecords[$i]['tPassengerPPIntervalId'];
                            $arrData['academicYearId']=$academicYearId;
                            $arrData['classId']=$this->data['arrRecord']['classId'];
                            $arrData['sectionId']=$this->data['arrRecord']['sectionId'];
                            $arrData['feeAmount']=$arrRecords[$i]['perMonthCharges'];
                            $arrData['feeFineAmount']=$arrRecords[$i]['fine'];
                            $arrData['totalAmount']=$arrRecords[$i]['perMonthCharges']+$arrRecords[$i]['fine'];
                            $arrData['discountAmount']=0;
                            $arrData['paidAmount']=$arrRecords[$i]['perMonthCharges']+$arrRecords[$i]['fine']-$arrRecords[$i]['feeReceived'];
                            $arrData['isActive']='1';

                            $totalfeeAmount +=$arrRecords[$i]['perMonthCharges'];
                            $totalfeefineAmount +=$arrRecords[$i]['fine'];
                            $totalFeeReceived +=$arrRecords[$i]['feeReceived'];

                            $arrStudentFees[]=$arrData;
                    }
                    $feeDiscountId=0;
                    $maxDiscountAmount=0;
                    if(!empty($this->data['staffDiscount']) && $isPartialPayment==0){
                        $discountType=$this->data['staffDiscount'][0]['discountType'];
                        $discount=$this->data['staffDiscount'][0]['discount'];
                        $feeDiscountId=$this->data['staffDiscount'][0]['id'];
                        $maxDiscountAmount=get_discount_amount($totalfeeAmount+$totalfeefineAmount-$totalFeeReceived,$discountType,$discount);
                    }
                    
                    $arrErrors=array();
                    $enterMaxDiscountAmount=$this->input->post('discountAmount',TRUE);
                    if($maxDiscountAmount<$enterMaxDiscountAmount){
                        $arrErrors[]='Max. discount is not allowed.';
                    }
                    if(count($arrErrors)==0){
                        $maxDiscountAmount=$this->input->post('discountAmount',TRUE);
                        $discountpercentage=0;
                        $amount=$totalfeeAmount+$totalfeefineAmount-$totalFeeReceived;
                        if($amount<=0){
                            $arrErrors[]='Rs. 0 can not be submit,Please check once again';
                        }
                    }
                    

                    
                    if(count($arrErrors)){
                        //$this->data['message']=implode(',', $arrErrors);
                        $arrMessages=$arrErrors;
                    }else{

                        $discountpercentage=round(($maxDiscountAmount / $amount) * 100, 2);
                        $amount=$amount-$maxDiscountAmount;

                        $oldReceipt='';
                        if(check_module_action_access($this->data['actionLists'], 'transport/old_receipt')){
                            $oldReceipt    =   strtoupper(trim($this->input->post('oldReceipt',TRUE)));
                        }

                        $seperateInvoice    =   0;
                        if(check_module_action_access($this->data['actionLists'], 'transport/seperate_fee_receipt') && count($arrStudentFees)>1  && $this->input->post('seperateInvoice',TRUE)){
                            $seperateInvoice    =   1;
                        }
                        //echo $seperateInvoice;die;
                        if($isPartialPayment==1 && $partialPaymentAmount<$amount){
                            $amount=$partialPaymentAmount;
                        }else{
                            $isPartialPayment=0;
                        }
                        
                        $this->data['Data']=array();
                        $this->data['Data']['studentId'] =   $studentId;
                        $this->data['Data']['feeAmount'] =   $totalfeeAmount;
                        $this->data['Data']['feeFineAmount'] =   $totalfeefineAmount;
                        $this->data['Data']['feeTotalAmount'] =   $totalfeeAmount+$totalfeefineAmount;
                        $this->data['Data']['discountAmount'] =   $maxDiscountAmount;
                        $this->data['Data']['feeDiscountId'] =   $feeDiscountId;
                        $this->data['Data']['paidAmount'] =   $amount;
                        $this->data['Data']['paymentStatus'] =   '1';
                        $this->data['Data']['paymentModeId'] =   $this->input->post('paymentModeId',TRUE);
                        
                        if(in_array($this->data['Data']['paymentModeId'],array(2,3))){
                            $this->data['Data']['bankAccountId'] =   $this->input->post('bankAccountId',TRUE);
                            $this->data['Data']['bankName'] =   $this->input->post('bankName',TRUE);
                            $this->data['Data']['accountHolderName'] =   $this->input->post('accountHolderName',TRUE);
                            $this->data['Data']['chequeDDNo'] =   $this->input->post('chequeDDNo',TRUE);
                            $this->data['Data']['chequeDDDate'] =   $this->input->post('chequeDDDate',TRUE);
                        
                            
                        }

                        if(in_array($this->data['Data']['paymentModeId'],array(3))){
                            $this->data['Data']['draftPayableAt'] =   $this->input->post('draftPayableAt',TRUE);
                        }
                        $this->data['Data']['paymentReceivedDate'] =   $this->input->post('paymentReceivedDate',TRUE);
                        
                        $this->data['Data']['location'] =   $this->input->post('location',TRUE);
                        $this->data['Data']['chequeDDCashStatus'] =   $this->input->post('chequeDDCashStatus',TRUE);
                        $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                        $this->data['Data']['oldReceipt'] =   $oldReceipt;
                        $this->data['Data']['createdBy'] =   $this->userId;
                        
                        
                        //echo '<pre>';print_r($this->data['Data']);
                        $arrStudentFeeIds=  array();
                        $studentFeeId=0;
                        if($seperateInvoice==0){
                            $this->data['Data']['studentFeePaymentId'] =   $this->student_model->get_transport_fee_payment_id();
                            $studentFeeId=$this->student_model->insert('transport_student_fees',$this->data['Data'], 1);
                        }
                            
                        $arrStudentFeeIds[]=$studentFeeId;

                        if($studentFeeId || $seperateInvoice==1){
                            $totalDiscount=0;
                             $arrStudentFeeIds=array();
                            for($i=0;$i<count($arrStudentFees);$i++){
                               
                                $arrStudentFees[$i]['studentId']=$studentId;
                                $arrStudentFees[$i]['studentFeeId']=$studentFeeId;
                                if($maxDiscountAmount>0){
                                    $feeDiscount=floor(($arrStudentFees[$i]['paidAmount']*$discountpercentage)/100);
                                    $totalDiscount=$totalDiscount+$feeDiscount;
                                    if($i==(count($arrStudentFees)-1) && $totalDiscount!=$maxDiscountAmount){
                                        
                                        if ($maxDiscountAmount > $totalDiscount)
                                            $feeDiscount = $feeDiscount + ($maxDiscountAmount - $totalDiscount);
                                        else
                                            $feeDiscount = $feeDiscount - ($totalDiscount - $maxDiscountAmount);
                                    }
                                    $arrStudentFees[$i]['paidAmount']=$arrStudentFees[$i]['paidAmount']-$feeDiscount;
                                    $arrStudentFees[$i]['discountAmount']=$feeDiscount;
                                    
                                }

                                if($isPartialPayment==1){
                                    $arrStudentFees[$i]['paidAmount']=$partialPaymentAmount;
                                    $arrStudentFees[$i]['isPartialFee'] =   $isPartialPayment;
                                }

                                if($seperateInvoice==1){
                                    $studentFeeId                   =   0;

                                    $this->data['Data']['studentFeePaymentId'] =   $this->student_model->get_transport_fee_payment_id();
                                    $this->data['Data']['feeAmount'] =   $arrStudentFees[$i]['feeAmount'];
                                    $this->data['Data']['feeFineAmount'] =   $arrStudentFees[$i]['feeFineAmount'];
                                    $this->data['Data']['feeTotalAmount'] =   $arrStudentFees[$i]['totalAmount'];
                                    $this->data['Data']['discountAmount'] =   $arrStudentFees[$i]['discountAmount'];
                                    $this->data['Data']['paidAmount'] =   $arrStudentFees[$i]['paidAmount'];
                                   // echo '<pre>';print_r($this->data['Data']);print_r($arrStudentFees[$i]);die;
                                    $studentFeeId=$this->student_model->insert('transport_student_fees',$this->data['Data'], 1);
                                    $arrStudentFees[$i]['studentFeeId']=$studentFeeId;

                                }                               

                                if($studentFeeId){
                                    $arrStudentFeeIds[]=$studentFeeId;
                                    $studentFeeMapId=$this->student_model->insert('transport_student_fee_map',$arrStudentFees[$i], 1);

                                    // && $this->data['Data']['chequeDDCashStatus']=='1'
                                    if($seperateInvoice==1)
                                        $this->student_model->generate_transport_invoice($studentFeeId);
                                }
                                
                            }
                        }
                        //print_r($this->data['Data']);
                        // && $this->data['Data']['chequeDDCashStatus']=='1'
                        if($seperateInvoice==0)
                            $this->student_model->generate_transport_invoice($studentFeeId);

                        $this->account_model->create_transport_fee_account_vouchers($arrStudentFeeIds);
                        $allStudentFeeId=implode(",", $arrStudentFeeIds);
                        
                        redirect('/transport/fee_received/'.$studentId.'?studentFeePaymentId='.$allStudentFeeId);
                    }
                    
                    

                    
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($arrRecords);die;
            $this->data['arrRecords']=$arrRecords;
            $this->data['academicYearId']=$academicYearId;
            $this->data['studentId']=$studentId;
            
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE isActive=\'1\'');
            $this->data['paymentModes']     =$this->student_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            
            $this->data['chequeDDCashStatus']=array(array('id'=>'0','name'=>'Not Received'), array('id'=>'1','name'=>'Received'));
            //pr($this->data);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function fee_received($studentId){
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;  

            $studentFeePaymentId=$this->input->get('studentFeePaymentId',TRUE);

            $query='SELECT id,studentFeePaymentId FROM transport_student_fees WHERE studentId='.$studentId.' AND id IN ('.$studentFeePaymentId.')';
            $this->data['arrStudentFeePaymentId']        =$this->student_model->findAll($query);
            //print_r($this->data['arrStudentFeePaymentId']);

            $arrMessages[]='Student Transport Fee has been received successfully';$hasError=false;

            $this->data['studentId']=$studentId;
            $this->data['studentFeePaymentId']=$studentFeePaymentId;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function listing_fee_receipt($start_limit=0){
            $this->load->helper('date');
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['startDate']))
                    $arrConditions[]    =   'StudentFee.paymentReceivedDate>=\''.$arrFilterSelected['startDate'].'\'';

                if(!empty($arrFilterSelected['endDate']))
                    $arrConditions[]    =   'StudentFee.paymentReceivedDate<=\''.$arrFilterSelected['endDate'].'\'';

                if(!empty($arrFilterSelected['paymentModeId']))
                    $arrConditions[]    =   'StudentFee.paymentModeId='.$arrFilterSelected['paymentModeId'];
                
                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId='.$arrFilterSelected['sId'];

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(!empty($arrFilterSelected['studentFeePaymentId']))
                    $arrConditions[]    =   'StudentFee.studentFeePaymentId = \''.$arrFilterSelected['studentFeePaymentId'].'\'';
                if(!empty($arrFilterSelected['oldReceipt']))
                    $arrConditions[]    =   'StudentFee.oldReceipt LIKE \'%'.$arrFilterSelected['oldReceipt'].'%\'';
                
                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Student.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $isEditFeeAmount=0;

            if(check_module_action_access($this->data['actionLists'], 'transport/update_transport_fee_amount')){
                $isEditFeeAmount=1;
            }

            $query="SELECT StudentFee.*,Student.firstName,Student.middleName,Student.lastName,Student.registrationNo,
            Student.srId,IF(Student.gender='F','D/O','S/O') guardianPrefix,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
                    ,PaymentMode.name PaymentModeName,PaymentStatus.name PaymentStatusName,StudentFee.created createdDate,
                    Staff.username staffUserName
                    FROM transport_student_fees StudentFee 
                    INNER JOIN payment_modes PaymentMode ON PaymentMode.id=StudentFee.paymentModeId
                    INNER JOIN payment_status PaymentStatus ON PaymentStatus.id=StudentFee.paymentStatus
                    INNER JOIN students Student ON Student.id=StudentFee.studentId
                    INNER JOIN staffs Staff ON Staff.id=StudentFee.createdBy
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                    ".$varWhereClause." ORDER BY created DESC";
            $this->data['arrResult']=$this->get_records($start_limit, $query);

            if(!empty($this->data['data_records'])){
                for($i=0; $i<count($this->data['data_records']); $i++){
                    $studentFeeId=$this->data['data_records'][$i]['id'];

                    $query      =   'SELECT tPPInterval.name,tVehicle.name vehicleName
                                    ,tRoute.name routeName,tPicpupPoint.name pickUpPointName,StudentFeeMap.id feeMapId
                                     FROM transport_student_fee_map StudentFeeMap 
                                    INNER JOIN transport_passenger_pp_interval tPassengerPPInterval ON tPassengerPPInterval.id=StudentFeeMap.trasnportPassengerPPIntervalId
                                    AND StudentFeeMap.studentFeeId='.$studentFeeId.'
                                    INNER JOIN transport_pick_up_point tPicpupPoint ON tPicpupPoint.id=tPassengerPPInterval.pickUpPointId
                                    INNER JOIN transport_pick_up_point_interval tPPInterval ON tPPInterval.id=tPassengerPPInterval.pickUpPointIntervalId
                                    INNER JOIN transport_route tRoute ON tRoute.id=tPassengerPPInterval.routeId
                                    INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassengerPPInterval.vehicleId

                                    ';
                    $arrFees    =   $this->common_model->get_rows_record($query);
                    if(!empty($arrFees)){
                        for($j=0; $j<count($arrFees); $j++){
                            $feeName='<b>'.$arrFees[$j]['name'].'</b>';
                            $feeName .='<br/>Pick-up Point : '.$arrFees[$j]['pickUpPointName'];
                            $feeName .='<br/>Route : '.$arrFees[$j]['routeName'];
                            $feeName .='<br/>Vehicle : '.$arrFees[$j]['vehicleName'];
                            $this->data['data_records'][$i]['feeNames'][$j]=$feeName;
                            $this->data['data_records'][$i]['feeMapId'][$j]=$arrFees[$j]['feeMapId'];
                        }
                    }
                }
            }



            $arrFilters =   array();

            /*$arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM acedemic_years WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue   =   !empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'';
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            */
            $selValue = html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
        
            
            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Payment Mode',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['paymentModeId'])?$arrFilterSelected['paymentModeId']:'');
            $arrFilters[]  =   array('title'=>'Payment Mode','type'=>'dropdown','options'=>array('name'=>'filters[paymentModeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            

            $selValue = html_escape(!empty($arrFilterSelected['firstName'])?$arrFilterSelected['firstName']:'');
            $arrFilters[]  =   array('title'=>'First Name','type'=>'input','options'=>array('name'=>'filters[firstName]','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
            $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));


            //$selValue   =   !empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'';
            //$arrFilters[]  =   array('title'=>'Registration No','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['studentFeePaymentId'])?$arrFilterSelected['studentFeePaymentId']:'');
            $arrFilters[]  =   array('title'=>'Payment Id','type'=>'input','options'=>array('name'=>'filters[studentFeePaymentId]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['oldReceipt'])?$arrFilterSelected['oldReceipt']:'');
            $arrFilters[]  =   array('title'=>'Old Receipt','type'=>'input','options'=>array('name'=>'filters[oldReceipt]','value'=>$selValue));
            
            $this->data['arrFilters']   =   $arrFilters;
            $this->data['date_string']   =   '%d-%m-%Y %h:%i %a (%D) ';
            $this->data['isEditFeeAmount']   =   $isEditFeeAmount;

            //print_r($this->data['arrResult']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function view_receipt($receiptId){
            $this->load->model('student_model');

            $printDiv=0;
            if($this->input->get('printInput',TRUE)){
                $printDiv=$this->input->get('printInput',TRUE);
            }


            $query="SELECT  StudentFee.id,StudentFee.oldReceipt,StudentFee.invoiceNo,StudentFee.invoiceDate
            ,StudentFee.paymentReceivedDate,
            SUM(StudentFeeMap.feeAmount) feeAmount,SUM(StudentFeeMap.feeFineAmount) feeFineAmount,SUM(StudentFeeMap.discountAmount) discountAmount,SUM(StudentFeeMap.paidAmount) paidAmount,
            Student.srId,Student.registrationNo,Student.firstName,Student.middleName,Student.lastName
            ,Class.name className,ClassSection.name classSectionName,GROUP_CONCAT(' ',tPPInterval.name) feeHead,
            AcedemicYear.name acedemicYearName,PaymentMode.name paymentMode,tVehicle.name vehicleName
            ,tRoute.name routeName,tPicpupPoint.name pickUpPointName,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName,
            StudentDetail.motherFirstName,StudentDetail.motherMiddleName,StudentDetail.motherLastName 
                    FROM transport_student_fees StudentFee 
                    INNER JOIN transport_student_fee_map StudentFeeMap ON StudentFee.id=StudentFeeMap.studentFeeId
                        AND StudentFee.id=$receiptId
                        INNER JOIN transport_passenger_pp_interval tPassengerPPInterval ON tPassengerPPInterval.id=StudentFeeMap.trasnportPassengerPPIntervalId
                        INNER JOIN transport_pick_up_point tPicpupPoint ON tPicpupPoint.id=tPassengerPPInterval.pickUpPointId
                        INNER JOIN transport_pick_up_point_interval tPPInterval ON tPPInterval.id=tPassengerPPInterval.pickUpPointIntervalId
                        INNER JOIN transport_route tRoute ON tRoute.id=tPassengerPPInterval.routeId
                        INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassengerPPInterval.vehicleId

                        INNER JOIN payment_modes PaymentMode ON PaymentMode.id=StudentFee.paymentModeId
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=StudentFeeMap.academicYearId
                    INNER JOIN students Student ON Student.id=StudentFee.studentId
                     INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                   
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                    GROUP BY StudentFee.id
                    ";
                    //INNER JOIN fee_types FeeType ON FeeType.id=Fee.feeTypeId

            $this->data['arrStudentFeePayment']        =$this->student_model->findAll($query);
            $this->data['printDiv']                     =   $printDiv;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

      
        public function update_transport_fee_amount($studentFeeId, $studentFeeMapId){
           
            $this->load->model('student_model');
            $this->load->model('account_model');
            $arrMessages=array();      
            $hasError=true;  

            $query      =   'SELECT tPPInterval.name,tVehicle.name vehicleName
                                    ,tRoute.name routeName,tPicpupPoint.name pickUpPointName,StudentFeeMap.paidAmount,
                                    StudentFeeMap.discountAmount,StudentFee.studentFeePaymentId,StudentFee.paymentStatus
                                     FROM transport_student_fee_map StudentFeeMap 
                                    INNER JOIN transport_passenger_pp_interval tPassengerPPInterval ON tPassengerPPInterval.id=StudentFeeMap.trasnportPassengerPPIntervalId
                                    AND StudentFeeMap.studentFeeId='.$studentFeeId.' AND StudentFeeMap.id='.$studentFeeMapId.'
                                    INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId
                                    INNER JOIN transport_pick_up_point tPicpupPoint ON tPicpupPoint.id=tPassengerPPInterval.pickUpPointId
                                    INNER JOIN transport_pick_up_point_interval tPPInterval ON tPPInterval.id=tPassengerPPInterval.pickUpPointIntervalId
                                    INNER JOIN transport_route tRoute ON tRoute.id=tPassengerPPInterval.routeId
                                    INNER JOIN transport_vehicles tVehicle ON tVehicle.id=tPassengerPPInterval.vehicleId

                                    ';
            $this->data['arrRecord']=$this->student_model->get_row_record($query);
            //echo '<pre>';print_r($this->data['arrRecord']);
            if($this->data['arrRecord']['paymentStatus']=='0' && !check_module_action_access($this->data['actionLists'], 'transport/update_failure_transport_fee_amount')){
                die;
            }
            if(!empty($this->data['arrRecord'])){
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('paidAmount', 'Amount','trim|required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $this->data['Data']=array();
                        $this->data['Data']['paidAmount'] =   $this->input->post('paidAmount',TRUE);
                                
                        if($this->data['Data']['paidAmount']>$this->data['arrRecord']['paidAmount']){
                            $extraAmount=$this->data['Data']['paidAmount']-$this->data['arrRecord']['paidAmount'];
                            if($extraAmount<=$this->data['arrRecord']['discountAmount']){
                                $this->data['Data']['discountAmount'] =   $this->data['arrRecord']['discountAmount']-$extraAmount;
                            }else{
                                unset($this->data['Data']['paidAmount']);
                            }
                            
                        
                        }else if($this->data['Data']['paidAmount']<$this->data['arrRecord']['paidAmount']){
                            $this->data['Data']['discountAmount'] =   $this->data['arrRecord']['discountAmount']+($this->data['arrRecord']['paidAmount']-$this->data['Data']['paidAmount']);
                        
                        }else{
                            unset($this->data['Data']['paidAmount']);
                        }
                        //print_r($this->data['arrRecord']);
                        if(!empty($this->data['Data'])){
                            $this->student_model->update('transport_student_fee_map',$this->data['Data'], array('id'=>$studentFeeMapId));
                        
                            $query='SELECT paidAmount,discountAmount FROM transport_student_fee_map WHERE studentfeeId='.$studentFeeId;
                            $arrData=$this->student_model->findAll($query);
                            $this->data['arrRecord']['paidAmount']=$this->data['Data']['paidAmount'];
                            $paidAmount=0;$discountAmount=0;
                            foreach($arrData as $row){
                                $paidAmount +=$row['paidAmount'];
                                $discountAmount +=$row['discountAmount'];
                            }
                            $this->data['Data']['paidAmount'] =   $paidAmount;
                            $this->student_model->update('transport_student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                            $this->account_model->update_transport_fee_account_vouchers($studentFeeId, $studentFeeMapId);
                            $arrMessages[]     =$this->lang->line('studentFeeDetailUpdated');$hasError=false;
                        }else{
                             $arrErrors=array();
                             $arrErrors[]='Can not update. invalid amount condition';
                             //$this->data['message']=implode(',', $arrErrors);
                             $arrMessages=$arrErrors;
                        }
                        
                        
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
                    

                }
            }
            

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        //has subset mark_payment_as_failure
        public function edit_payment_detail($studentFeeId){
           
            $this->load->model('account_model');
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;  

            $query="SELECT StudentFee.*
                    FROM transport_student_fees StudentFee WHERE StudentFee.id=$studentFeeId
                    ";
            $this->data['arrRecord']=$this->student_model->get_row_record($query);

            if(empty($this->data['arrRecord'])){
                redirect(SITE_REDIRECT_LOGGED);
            }

            if($this->data['arrRecord']['paymentStatus']=='0' && !check_module_action_access($this->data['actionLists'], 'transport/edit_failure_transport_payment_detail')){
                die;
            }

            $oldReceiptAccess=0;
            if(check_module_action_access($this->data['actionLists'], 'transport/old_receipt')){
                $oldReceiptAccess    =   1;
            }
            
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('paymentModeId', 'Payment Mode','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('paymentReceivedDate', 'Payment Received Date','required|alpha_numeric|strip_tags');
                
                if(in_array($this->input->post('paymentModeId',TRUE),array(2,3))){

                    $this->form_validation->set_rules('bankName', 'Bank Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('accountHolderName', 'Account Holder Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDNo', 'Cheque / Demand Draft / No.','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDDate', 'Cheque / Demand Draft / Date','required|alpha_numeric|strip_tags');
                    
                    
                }
                
                if(in_array($this->input->post('paymentModeId',TRUE),array(1,2,3))){
                    $this->form_validation->set_rules('location', 'Location','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDCashStatus', 'Cheque / Demand Draft / Cash Status','required|alpha_numeric|strip_tags');
                }
                
                $this->form_validation->set_rules('paymentStatus', 'Payment Status','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=array();

                    if($oldReceiptAccess){
                        $this->data['Data']['oldReceipt'] =   $this->input->post('oldReceipt',TRUE);
                    }

                    $this->data['Data']['paymentModeId'] =   $this->input->post('paymentModeId',TRUE);
                    $this->data['Data']['paymentReceivedDate'] =   $this->input->post('paymentReceivedDate',TRUE);
                    
                    if(in_array($this->data['Data']['paymentModeId'], array(2,3))){
                         
                        $this->data['Data']['bankAccountId'] =   $this->input->post('bankAccountId',TRUE);
                        $this->data['Data']['bankName'] =   $this->input->post('bankName',TRUE);
                        $this->data['Data']['accountHolderName'] =   $this->input->post('accountHolderName',TRUE);
                        $this->data['Data']['chequeDDNo'] =   $this->input->post('chequeDDNo',TRUE); 
                        $this->data['Data']['chequeDDDate'] =   $this->input->post('chequeDDDate',TRUE);
                        
                        if($this->data['Data']['paymentModeId']==3){
                            $this->data['Data']['draftPayableAt'] =   $this->input->post('draftPayableAt',TRUE);  
                        }else{
                            $this->data['Data']['draftPayableAt']='';
                        }                      
                    }else{
                        $this->data['Data']['bankAccountId'] =   0;
                        $this->data['Data']['bankName'] =   '';
                        $this->data['Data']['accountHolderName'] =   '';
                        $this->data['Data']['chequeDDNo'] =   ''; 
                        $this->data['Data']['draftPayableAt']='';
                        $this->data['Data']['chequeDDDate'] =   '0000-00-00';

                    }
                    $this->data['Data']['location'] =   $this->input->post('location',TRUE);
                    $this->data['Data']['chequeDDCashStatus'] =   $this->input->post('chequeDDCashStatus',TRUE);
                    $isPaymentFail=false;
                    if($this->data['arrRecord']['paymentStatus']=='1' && $this->input->post('paymentStatus',TRUE)=='0'){
                        $this->data['Data']['paymentStatus'] =   $this->input->post('paymentStatus',TRUE); 
                        //payment fail genereate reverse antry of fee receipt  
                        $isPaymentFail=true;             
                    }
                    $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                    
                    $this->student_model->update('transport_student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                        
                    $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                    if(isset($this->data['arrRecord']['paymentStatus']) && $this->data['arrRecord']['paymentStatus']==1){
                        //generate invoice
                        $this->student_model->generate_transport_invoice($studentFeeId);
                    }
                    //update payment details in account vouchers table for update payment mode details
                    $this->account_model->update_transport_fee_account_vouchers($studentFeeId);
                    if($isPaymentFail){
                        $this->account_model->create_transport_fee_account_vouchers(array($studentFeeId), true);
                    }
                    $arrMessages[]     =$this->lang->line('studentFeeDetailUpdated');$hasError=false;
                    
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
                
                
            }
            
            $bankAccountId=0;
            if(!empty($this->data['arrRecord']['bankAccountId'])){
                $bankAccountId=$this->data['arrRecord']['bankAccountId'];
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE id='.$bankAccountId.' OR  isActive=\'1\'');
            
            
            $this->data['oldReceiptAccess']=$oldReceiptAccess;
            $this->data['paymentModes']     =$this->student_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            $this->data['chequeDDCashStatus']=array(array('id'=>'0','name'=>'Not Received'), array('id'=>'1','name'=>'Received'));
            $this->data['paymentStatus']        =$this->student_model->findAll('SELECT id,name FROM payment_status WHERE isActive=\'1\'');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        //subset of edit_payment_detail
        public function mark_payment_as_failure($studentFeeId){
            $this->load->model('student_model');
            $this->load->model('account_model');

            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT StudentFee.*
                    FROM transport_student_fees StudentFee WHERE StudentFee.id=$studentFeeId
                    ";
            $this->data['arrRecord']=$this->student_model->get_row_record($query);
            if(empty($this->data['arrRecord'])){
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->data['arrRecord']['paymentStatus']=='0'){
                die;
            }

            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('paymentStatus', 'Payment Status','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=array();

                   
                    $isPaymentFail=false;
                    if($this->data['arrRecord']['paymentStatus']=='1' && $this->input->post('paymentStatus',TRUE)=='0'){
                        $this->data['Data']['paymentStatus'] =   $this->input->post('paymentStatus',TRUE); 
                        //payment fail genereate reverse antry of fee receipt  
                        $isPaymentFail=true;             
                    }
                    $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                    
                    $this->student_model->update('transport_student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                        
                    $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                    if(isset($this->data['arrRecord']['paymentStatus']) && $this->data['arrRecord']['paymentStatus']==1){
                        //generate invoice
                        $this->student_model->generate_transport_invoice($studentFeeId);
                    }
                    //update payment details in account vouchers table for update payment mode details
                    $this->account_model->update_transport_fee_account_vouchers($studentFeeId);
                    if($isPaymentFail){
                        $this->account_model->create_transport_fee_account_vouchers(array($studentFeeId), true);
                    }
                    $arrMessages[]     =$this->lang->line('studentFeeDetailUpdated');$hasError=false;
                    
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }

            $bankAccountId=0;
            if(!empty($this->data['arrRecord']['bankAccountId'])){
                $bankAccountId=$this->data['arrRecord']['bankAccountId'];
            }

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['paymentModes']     =$this->student_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE id='.$bankAccountId.' OR  isActive=\'1\'');
            
            $this->data['paymentStatus']        =$this->student_model->findAll('SELECT id,name FROM payment_status WHERE isActive=\'1\'');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function daily_transport_fee_collection_report($start_limit=0){
            $this->isListingPage=true;
            $this->load->helper('date');
            $arrFilterSelected=array();
            $acedemicYearQuery='(NOW() BETWEEN AcedemicYear.startDate AND AcedemicYear.endDate)';
            $varWhereClause='';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();

                if(!empty($arrFilterSelected['pickUpPointId']))
                    $arrConditions[]='TPPPI.pickUpPointId='.$arrFilterSelected['pickUpPointId'];

                if(!empty($arrFilterSelected['routeId']))
                    $arrConditions[]='TPPPI.routeId='.$arrFilterSelected['routeId'];

                if(!empty($arrFilterSelected['vehicleId']))
                    $arrConditions[]='TPPPI.vehicleId='.$arrFilterSelected['vehicleId'];

                if(!empty($arrFilterSelected['pickUpPointIntervalId']))
                    $arrConditions[]='TPPPI.pickUpPointIntervalId='.$arrFilterSelected['pickUpPointIntervalId'];

                if(!empty($arrFilterSelected['academicYearId']))
                    $acedemicYearQuery='AcedemicYear.id='.$arrFilterSelected['academicYearId'];

                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'Student.classId='.$arrClassSection[0];
                    $arrConditions[]    =   'Student.sectionId='.$arrClassSection[1];               }

                
                if(!empty($arrFilterSelected['studentFirstName']))
                    $arrConditions[]    =   'Student.firstName LIKE \'%'.$arrFilterSelected['studentFirstName'].'%\'';

                if(!empty($arrFilterSelected['srId']))
                    $arrConditions[]    =   'Student.srId = \''.$arrFilterSelected['srId'].'\'';
               
                if(!empty($arrFilterSelected['startDate']))
                    $arrConditions[]    =   'StudentFee.paymentReceivedDate>=\''.$arrFilterSelected['startDate'].'\'';

                if(!empty($arrFilterSelected['endDate']))
                    $arrConditions[]    =   'StudentFee.paymentReceivedDate<=\''.$arrFilterSelected['endDate'].'\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query='SELECT 
                    AcedemicYear.name acedemicYearName,AcedemicYear.id acedemicYearId,StudentFee.paymentReceivedDate, SUM(StudentFeeMap.paidAmount) receiveAmount
                    FROM 
                    transport_passangers TP
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=TP.academicYearId AND '.$acedemicYearQuery.'
                    INNER JOIN  transport_passenger_pp_interval TPPPI ON TP.id=TPPPI.transportPassengerId  
                    INNER JOIN transport_student_fee_map StudentFeeMap ON StudentFeeMap.trasnportPassengerPPIntervalId=TPPPI.id
                    INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.paymentStatus=\'1\'
                    INNER JOIN students Student ON Student.id=StudentFeeMap.studentId
                    '.$varWhereClause.' GROUP BY StudentFee.paymentReceivedDate DESC';

            $this->get_records($start_limit, $query);
                    
            
            $selValue = html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
            
            $arrSelectOptions = $this->common_model->findAll('SELECT id,name FROM acedemic_years');
            $arrSelectOptions = $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id  ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Student Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_pick_up_point');            
            $arrSelectOptions           =   $this->selected_input_options('Pick-up Point',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['pickUpPointId'])?$arrFilterSelected['pickUpPointId']:'');
            $arrFilters[]  =   array('title'=>'Pick-up Point','type'=>'dropdown','options'=>array('name'=>'filters[pickUpPointId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_route');            
            $arrSelectOptions           =   $this->selected_input_options('Route',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['routeId'])?$arrFilterSelected['routeId']:'');
            $arrFilters[]  =   array('title'=>'Route','type'=>'dropdown','options'=>array('name'=>'filters[routeId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           
 
            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_vehicles');            
            $arrSelectOptions           =   $this->selected_input_options('Vehicle',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['vehicleId'])?$arrFilterSelected['vehicleId']:'');
            $arrFilters[]  =   array('title'=>'Vehicle','type'=>'dropdown','options'=>array('name'=>'filters[vehicleId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           
            $arrSelectOptions     =$this->common_model->findAll('SELECT id,name FROM transport_pick_up_point_interval');            
            $arrSelectOptions           =   $this->selected_input_options('Head',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['pickUpPointIntervalId'])?$arrFilterSelected['pickUpPointIntervalId']:'');
            $arrFilters[]  =   array('title'=>'Head','type'=>'dropdown','options'=>array('name'=>'filters[pickUpPointIntervalId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $selValue = html_escape(!empty($arrFilterSelected['studentFirstName'])?$arrFilterSelected['studentFirstName']:'');
            $arrFilters[]  =   array('title'=>'Student Name','type'=>'input','options'=>array('name'=>'filters[studentFirstName]','value'=>$selValue));
            
            
            $selValue = html_escape(!empty($arrFilterSelected['srId'])?$arrFilterSelected['srId']:'');
            $arrFilters[]  =   array('title'=>'S.R. Id','type'=>'input','options'=>array('name'=>'filters[srId]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['arrFilterSelected']   =   $arrFilterSelected;
            $this->data['date_string']   =   '%d-%m-%Y (%D)';


              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function fee_head_listing($start_limit=0){
            $query="SELECT FeeHead.*,AN.ledgerName accountName 
                FROM transport_pick_up_point_interval FeeHead 
                LEFT JOIN account_name AN ON AN.id=FeeHead.accountNameId
                ";
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_fee_head(){
            
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;  

            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');                
                $this->form_validation->set_rules('flow', 'Flow','required|alpha_numeric|strip_tags');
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

                    if(!empty($this->data['arrRecord']['id'])){

                        if(check_module_action_access($this->data['actionLists'], 'transport/update_pick_up_point_fee_head_account')){
                            $this->data['Data']['accountNameId'] =   $this->input->post('accountNameId',TRUE);
                        }

                    }else{
                        $this->data['Data']['accountNameId'] =   $this->input->post('accountNameId',TRUE);
                    }

                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            unset($this->data['Data']['id']);
                            
                        }

                        if(!empty($this->data['arrRecord']['id'])){
                            //echo '<pre>';print_r($this->data['Data']);print_r($_POST);
                            $arrMessages[]     =$this->lang->line('feeHeadUpdated');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('transport_pick_up_point_interval',$this->data['Data'],$arrConditions);
                            
                        }else{

                            $arrMessages[]     =$this->lang->line('feeHeadAdded');$hasError=false;
                            $arrReponse=$this->common_model->insert('transport_pick_up_point_interval',$this->data['Data'], 1);
                            
                        }
                        unset($this->data['Data']);
                        
                    }else{
                        $this->data['arrRecord']=$this->data['Data'];
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }  
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $accountNameId=!empty($this->data['arrRecord']['accountNameId'])?$this->data['arrRecord']['accountNameId']:0;
            $this->data['arrAccountName']     =   $this->common_model->findAll('SELECT AN.id,AN.ledgerName name,AN.accountType FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount=\'1\' WHERE (AN.isActive=\'1\' OR AN.id='.$accountNameId.')');
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function edit_fee_head($id){
            $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT FeeHead.*,AN.ledgerName accountName FROM transport_pick_up_point_interval FeeHead
             LEFT JOIN account_name AN ON AN.id=FeeHead.accountNameId
            WHERE FeeHead.id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_fee_head';          
            $this->add_fee_head();
        }
         function get_pickup_point_vehicle($pickUpPointId){
            $this->load->model('common_model');
            $query='SELECT * FROM transport_pick_up_point where id ='.$pickUpPointId.')';
			$data =   $this->common_model->findAll($query);
           
        return $data;
        }
}

/* End of file transport.php */
/* Location: ./application/controllers/transport.php */