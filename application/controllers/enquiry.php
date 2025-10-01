<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Enquiry extends MY_Controller {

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
	
	public function add()
	{
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true;         
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('class_id', 'Class','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('student_name', 'Student Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('m_number', 'Mobile Number','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('mode_of_enquiry', 'Mode of Enquiry','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['enq_no'] = $this->common_model->get_row_record('SELECT ifnull(MAX(CAST(enq_no AS unsigned) ),0) +1 as enq_no FROM student_enquiry where academicYearId = '.$this->session->userdata['academic_year'].'');
					
				$this->data['Data']['mode_of_enquiry'] = $this->input->post('mode_of_enquiry',TRUE);
				$this->data['Data']['academicYearId'] = $this->input->post('academicYearId',TRUE);
				$this->data['Data']['class_id'] = $this->input->post('class_id',TRUE);
				$this->data['Data']['student_name'] = $this->input->post('student_name',TRUE);
				$this->data['Data']['f_name'] = $this->input->post('f_name',TRUE);
				$this->data['Data']['m_name'] = $this->input->post('m_name',TRUE);
				$this->data['Data']['cur_school'] = $this->input->post('cur_school',TRUE);
				$this->data['Data']['m_number'] = $this->input->post('m_number',TRUE);
				$this->data['Data']['s_address'] =   $this->input->post('s_address',TRUE);
				$this->data['Data']['status'] = 'Enquiry';
				$this->data['Data']['enq_no'] =    $this->data['enq_no']['enq_no'];
				$this->data['Data']['created_by'] =    $this->userId;


				$arrMessages[] = $this->lang->line('enqadd');
				$hasError=false;
				$Id=$this->common_model->insert('student_enquiry',$this->data['Data']);
				unset($this->data['Data']);
			}
			else
			{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		
		$this->data['mode_of_enquiry'] = $this->common_model->findAll('SELECT * FROM mode_of_enquiry WHERE is_active=\'1\'');
		
		$this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
		
		$this->data['class'] = $this->common_model->findAll('SELECT * FROM classes WHERE id!=0 AND isActive=\'1\'');
		
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
	
	public function list_enquiry($start_limit=0)
	{
		$arrConditions  =   array();
		$this->load->model('common_model');
		$arrMessages=array();
		$arrConditions  =   array();		
		$hasError=true; 
		$varWhereClause =   '';
		$arrFilters =   array();
	
		if($this->input->get('filters',TRUE)){
			 $arrFilterSelected  =   $this->input->get('filters',TRUE);
			
			if(!empty($arrFilterSelected['mode_name']))
                $arrConditions[]    =   ' and c.id = '.$arrFilterSelected['mode_name'];

            if(!empty($arrFilterSelected['status']))
                $arrConditions[]    =   ' and a.status = "'.$arrFilterSelected['status'].'"';
			 if(count($arrConditions))
                    $varWhereClause =   implode($arrConditions);
		}
		$sql = 'Select a.*, b.name as class_name, c.mode_name from student_enquiry a
		inner join classes b on a.class_id = b.id
		inner join mode_of_enquiry c on a.mode_of_enquiry = c.id
		where 1 = 1 and academicYearId = '.$this->session->userdata['academic_year'].' '.$varWhereClause .' order by a.enq_no desc';
	
		//$this->data['enquiry_details'] = $this->common_model->findAll($sql);
		$this->data['arrResult']=$this->get_records($start_limit, $sql);
		
        $arrSelectOptions = $this->common_model->findAll('SELECT mode_name as name, id FROM mode_of_enquiry');

        $arrSelectOptions = $this->selected_input_options('Mode of Enquiry',$arrSelectOptions);

        $selValue =  html_escape(!empty($arrFilterSelected['mode_name'])?$arrFilterSelected['mode_name']:'');

        $arrFilters[]  =   array('title'=>'Mode of Enquiry','type'=>'dropdown','options'=>array('name'=>'filters[mode_name]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
		
		$arrSelectOptions = $this->common_model->findAll("select 'Enquiry' as name , 'Enquiry' as id union select 'Prospectus' , 'Prospectus' union select 'Admitted', 'Admitted'");

        $arrSelectOptions = $this->selected_input_options('Status',$arrSelectOptions);

        $selValue =  html_escape(!empty($arrFilterSelected['status'])?$arrFilterSelected['status']:'');

        $arrFilters[]  =   array('title'=>'Status','type'=>'dropdown','options'=>array('name'=>'filters[status]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
               
		$this->data['arrFilters']   =   $arrFilters;		
		
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		
	}
	
	public function sale_prospectus()
	{
		$this->data['visible'] = 0;
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true;         
		
		if($this->input->post('submit',TRUE))
        {
			$this->form_validation->set_rules('enq_no', 'Enquiry Number','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['Role']['enq_no'] =   $this->input->post('enq_no',TRUE);
				
				$sql = 'Select a.*, b.name as class_name, c.mode_name from student_enquiry a
				inner join classes b on a.class_id = b.id
				inner join mode_of_enquiry c on a.mode_of_enquiry = c.id
				where 1 = 1 and academicYearId = '.$this->session->userdata['academic_year'].' and a.enq_no = '.$this->data['Role']['enq_no'] .' and a.status = "'.Enquiry.'"   order by a.enq_no desc';	
				
				$this->data['enq_details'] =  $this->common_model->get_row_record($sql);
				$this->data['visible'] = 1;
				$this->data['enq_no'] = $this->data['Role']['enq_no'];
				$this->data['pay_mode'] = $this->common_model->findAll('SELECT * FROM payment_modes');
				$this->data['bank_name'] = $this->common_model->findAll('SELECT * FROM bank_master where is_active = 1');
			}
		}
		
		if($this->input->post('submit1',TRUE))
        {
			$this->data['Data']['status'] = 'Prospectus';
			
			$arrConditions=array('id'=>$this->input->post('enq_no_id',TRUE));
			$arrReponse=$this->common_model->update('student_enquiry',$this->data['Data'],$arrConditions);
			
			
			unset($this->data['Data']) ;
			$this->data['ma_rec'] = $this->common_model->findAll('SELECT ifnull(MAX( CAST(rec_no AS unsigned) ),0) +1 as rec_no_max FROM student_fees where academicYearId = '.$this->session->userdata['academic_year'].'');
			
			$this->data['Data']['mode'] =    $this->input->post('mode_name',TRUE);
			$this->data['Data']['chq_dd_number'] =    $this->input->post('cheque_name',TRUE);
			$this->data['Data']['bank_id'] =    $this->input->post('bank_name',TRUE);
			$this->data['Data']['chq_dd_date'] =    $this->input->post('chq_date',TRUE);
			$this->data['Data']['createdBy'] = $this->userId;
			$this->data['Data']['cheque_bounce'] = '0';
			$this->data['Data']['cancelled'] = 'NO';
			$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
			$this->data['Data']['type'] = 'EXTRA';
			$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
			$this->data['Data']['head1'] = '0';;
			$this->data['Data']['head2'] = '0';
			$this->data['Data']['head3'] = '0';
			$this->data['Data']['head4'] = '0';
			$this->data['Data']['head5'] = '0';
			$this->data['Data']['head6'] = '0';
			$this->data['Data']['head7'] = '0';
			$this->data['Data']['head8'] = '0';
			$this->data['Data']['head9'] = '0';
			$this->data['Data']['head10'] =  '0';
			$this->data['Data']['head11'] =  '0';
			$this->data['Data']['head12'] =  '0';
			$this->data['Data']['head13'] =  '0';
			$this->data['Data']['head14'] =  '0';
			$this->data['Data']['head15'] =  '0';
			$this->data['Data']['total'] =   $this->input->post('amount',TRUE);
			$this->data['Data']['month'] = date('F', strtotime(date("Y-m-d")));
			
			$this->data['Data']['discount'] = '0';
			$this->data['Data']['student_id'] = $this->input->post('enq_no_id',TRUE);
			$this->data['Data']['transport'] = '0';
			$Id=$this->common_model->insert('student_fees',$this->data['Data']);
				
				
			
		}
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
}

/* End of file staff.php */
/* Location: ./application/controllers/staff.php */
