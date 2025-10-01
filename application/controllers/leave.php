<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Leave extends MY_Controller {

	/**
	 * Leave controller.
	 */
    
    
        /**
        * The default constructor for Leave class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }
		
        public function add_my_leave(){
            $this->load->model('common_model');
                    
            
            $this->_save_add_leave($this->userId);
            

            $this->_set_params_add_leave($this->userId);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function my_leave_listing($start_limit=0){

            $this->data['add_action']   =   'add_my_leave';
            $this->data['edit_action']   =   'edit_my_leave';
            $this->data['my_leave']   =   '1';

            $this->_get_staff_listing($start_limit , $this->userId);
            //print_r($this->data['arrResult']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_my_leave($id){
            $this->_save_edit_leave($id , $this->userId);
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function add_staff_leave(){
            
            $this->_save_add_leave();
            
            $this->_set_params_add_leave();
            
            $this->load->view('leave/add_my_leave',$this->data);
        }

        public function staff_leave_listing($start_limit=0){
            $this->data['add_action']   =   'add_staff_leave';
            $this->data['edit_action']   =   'edit_staff_leave';

            $this->_get_staff_listing($start_limit);
            //print_r($this->data['arrResult']);die;
            $this->load->view('leave/my_leave_listing',$this->data);
        }

        public function edit_staff_leave($id){
		try{
            $this->_save_edit_leave($id);
            $this->load->view('leave/edit_my_leave',$this->data);
		}
		catch(Exception $e) {
			echo 'Message: ' .$e->getMessage();
		}
        }

        private function _get_staff_listing($start_limit , $staffId=0){

            $this->load->helper('date');
            $this->data['date_string']   =   '%d-%m-%Y (%D)'; 

            $extraQuery =   '';
            if($staffId>0)
                $extraQuery =   ' AND Staff.id='.$staffId;

            $query  =   'SELECT LeaveStaff.*, LeaveType.name leaveType,LeavePeriod.name leavePeriod,LeaveReason.name leaveReason,Staff.email,Staff.username,Staff.firstName
                        FROM leave_staff LeaveStaff
                        INNER JOIN staffs Staff  ON Staff.id=LeaveStaff.staffId'.$extraQuery.'
                        INNER JOIN leave_types LeaveType  ON LeaveType.id=LeaveStaff.leaveTypeId
                        INNER JOIN leave_period LeavePeriod  ON LeavePeriod.id=LeaveStaff.leavePeriodId
                        INNER JOIN leave_reasons LeaveReason  ON LeaveReason.id=LeaveStaff.leaveReasonId
                        ';

            $this->data['arrResult']    =   $this->get_records($start_limit, $query);
            //echo '<pre>';print_r($this->data['data_records']);die;
        }

        private function _set_params_add_leave($loggedUserId=0){
            $this->data['leaveTypes']        =$this->common_model->findAll('SELECT * FROM leave_types WHERE isActive=\'1\'');
            
            $this->data['leaveReasons']     =$this->common_model->findAll('SELECT * FROM leave_reasons WHERE isActive=\'1\'');

            $this->data['leavePeriod']     =$this->common_model->findAll('SELECT * FROM leave_period WHERE isActive=\'1\'');
            
            $this->data['listing_action']     ='my_leave_listing';

            if($loggedUserId==0){
                $this->data['listing_action']     ='staff_leave_listing';

                $arrLeaveStatus =   array();
                $arrLeaveStatus[] =   array('name'=>'Pending','id'=>'0');
                $arrLeaveStatus[] =   array('name'=>'Approved','id'=>'1');
                $arrLeaveStatus[] =   array('name'=>'Reject','id'=>'2');
                $this->data['leaveStatus']     =$arrLeaveStatus;
                $this->data['staffs']     =$this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE isActive=\'1\' AND id!=1');
            }
        }

        private function _save_add_leave($loggedUserId=0){
            $arrMessages=array();      
            $hasError=true; 
            
            if($this->input->post('submit',TRUE))
            {
                if($loggedUserId==0)
                    $this->form_validation->set_rules('staffId', 'Staff','required|alpha_numeric|strip_tags');

                $this->form_validation->set_rules('leaveTypeId', 'Leave Type','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('leavePeriodId', 'Leave Period','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('leaveReasonId', 'Leave Reason','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('startDate', 'Start Date','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('endDate', 'End Date','required|alpha_numeric|strip_tags');
                
                
                if ($this->form_validation->run() != FALSE)
                {
                    if($loggedUserId==0)
                        $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                    else
                        $this->data['Data']['staffId'] =   $loggedUserId;

                    $this->data['Data']['leaveTypeId'] =   $this->input->post('leaveTypeId',TRUE);
                    $this->data['Data']['leavePeriodId'] =   $this->input->post('leavePeriodId',TRUE);
                    $this->data['Data']['leaveReasonId'] =   $this->input->post('leaveReasonId',TRUE);
                    $this->data['Data']['startDate'] =   $this->input->post('startDate',TRUE);
                    $this->data['Data']['endDate'] =   $this->input->post('endDate',TRUE);
                    
                    if($loggedUserId==0)
                        $this->data['Data']['status'] =   $this->input->post('status',TRUE);
                    else
                        $this->data['Data']['status'] =   '0';

                    $this->data['Data']['comment'] =   $this->input->post('comment',TRUE);

                    if($loggedUserId==0)
                        $arrMessages[]     =$this->lang->line('staffLeaveAdded');
                    else
                        $arrMessages[]     =$this->lang->line('myLeaveAdded');

                    $hasError=false;
                    $Id=$this->common_model->insert('leave_staff',$this->data['Data'], 1);
                    unset($this->data['Data']);
                    
                    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
        }

        private function _save_edit_leave($id , $loggedUserId=0){
            $this->load->model('common_model');
            $this->load->helper('date');
            $arrMessages=array();      
            $hasError=true; 
            
            if($this->input->post('submit',TRUE))
            {
                if($loggedUserId==0)
                    $this->data['Data']['status'] =   $this->input->post('status',TRUE);

                $this->data['Data']['comment'] =   $this->input->post('comment',TRUE);
                $arrMessages[]     =$this->lang->line('myLeaveUpdated');$hasError=false;
                $arrConditions=array('id'=>$id);
                $this->common_model->update('leave_staff',$this->data['Data'],$arrConditions);
                unset($this->data['Data']);

            }
            //reterive the records by using the primary key
            if($loggedUserId==0){
                $this->data['staffs']=1;
                $extraQuery =   ' AND LeaveStaff.id='.$id;
            }else
                $extraQuery =   ' AND Staff.id='.$this->userId.' AND LeaveStaff.id='.$id;

            $query  =   'SELECT LeaveStaff.*, LeaveType.name leaveType,LeavePeriod.name leavePeriod,LeaveReason.name leaveReason,Staff.email,Staff.username,Staff.firstName
                        FROM leave_staff LeaveStaff
                        INNER JOIN staffs Staff  ON Staff.id=LeaveStaff.staffId'.$extraQuery.'
                        INNER JOIN leave_types LeaveType  ON LeaveType.id=LeaveStaff.leaveTypeId
                        INNER JOIN leave_period LeavePeriod  ON LeavePeriod.id=LeaveStaff.leavePeriodId
                        INNER JOIN leave_reasons LeaveReason  ON LeaveReason.id=LeaveStaff.leaveReasonId
                        ';
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $this->data['listing_action']     ='my_leave_listing';
            unset($this->data['query']);
            $this->data['date_string']   =   '%d-%m-%Y (%D)'; 
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            if($loggedUserId==0){
                $this->data['listing_action']     ='staff_leave_listing';
                $arrLeaveStatus =   array();
                $arrLeaveStatus[] =   array('name'=>'Pending','id'=>'0');
                $arrLeaveStatus[] =   array('name'=>'Approved','id'=>'1');
                $arrLeaveStatus[] =   array('name'=>'Reject','id'=>'2');
                $this->data['leaveStatus']     =$arrLeaveStatus;
            }
        }
}

/* End of file leave.php */
/* Location: ./application/controllers/leave.php */