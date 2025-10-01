<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Salary extends MY_Controller {

	/**
	 * Salary controller.
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Salary/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Account class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }
		


        public function component_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause='';
            $arrFilters =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
               
               if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'name LIKE \'%'.$arrFilterSelected['name'].'%\'';
               
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }
            $query='SELECT * FROM staff_salary_components '.$varWhereClause;
            $this->get_records($start_limit, $query);
            $selValue = html_escape(!empty($arrFilterSelected['voucherNo'])?$arrFilterSelected['voucherNo']:'');
            $arrFilters[]  =   array('title'=>'Voucher No.','type'=>'input','options'=>array('name'=>'filters[voucherNo]','value'=>$selValue));
            
           
            $this->data['arrFilters']   =   $arrFilters;
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_component(){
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
                    if($this->input->post('isDeductable',TRUE))
                    {
                        $this->data['Data']['isDeductable']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['isDeductable']    =   '0';
                    }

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
                            $arrMessages[]     =$this->lang->line('updatedComponent');$hasError=false;
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('staff_salary_components',$this->data['Data'],$arrConditions);
                            
                        }else{

                            $arrMessages[]     =$this->lang->line('addedComponent');$hasError=false;
                            $arrReponse=$this->common_model->insert('staff_salary_components',$this->data['Data'], 1);
                            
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

        public function edit_component($id){
            $this->load->model('common_model');
            
            

            //reterive the records by using the primary key
            $query="SELECT * FROM staff_salary_components WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_component';          
            $this->add_component();
        }

        public function staff($staffId){
            $arrMessages=array();      
            $hasError=true;  

            $query="SELECT Staff.*
            FROM staffs Staff WHERE id=$staffId AND id!=1
            ";

            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->input->post('submit',TRUE)){
                $arrStaffComponent =   $this->input->post('component',TRUE);
                if(!empty($arrStaffComponent)){
                    foreach($arrStaffComponent as $salaryComponentId=>$componentAmount){
                        
                        $query='INSERT INTO staff_salary_declared VALUES ('.$staffId.', '.$salaryComponentId.', \''.$componentAmount.'\', '.$this->userId.', NOW(), NOW()) ON DUPLICATE KEY UPDATE componentAmount=\''.$componentAmount.'\', createdBy='.$this->userId.',modified=NOW()

                        ';
                        $this->common_model->query($query);
                    }
                    $arrMessages[]     =$this->lang->line('staffSalaryAdded');$hasError=false;
                }

            }

            $query='SELECT * FROM staff_salary_declared SSD WHERE SSD.staffId='.$staffId;
            $arrStaffSalary   =   $this->common_model->findAll($query);
            $arrStaffComponentAmount=array();
            if(!empty($arrStaffSalary)){
                foreach($arrStaffSalary as $arrData){
                    $arrStaffComponentAmount[$arrData['salaryComponentId']]=$arrData['componentAmount'];
                }
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrStaffComponentAmount']=$arrStaffComponentAmount;
            $query='SELECT * FROM staff_salary_components SC WHERE SC.isActive=\'1\' ORDER BY SC.isDeductable DESC,SC.flow ';
            $this->data['arrSalaryComponent']   =   $this->common_model->findAll($query);
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
        }

        public function staff_salary_report(){
            $this->data['isSalaryReport']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/generate_salary_listing'; 
            $this->generate_salary_listing(0);
        }

        public function generate_salary_listing($start_limit=0){
            $this->data['selectedYear']=date('Y');
            $this->data['selectedMonth']=date('n');
            $arrYears   =   get_years();
            $arrMonth   =   get_months();

            $arrMessages=array();      
            $hasError=true;     
            //echo '<pre>';print_r($_SERVER);
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                //print_r($arrFilterSelected);
                if(!empty($arrFilterSelected['year']) && isset($arrYears[$arrFilterSelected['year']]))
                    $this->data['selectedYear']    =   $arrFilterSelected['year'];

                if(!empty($arrFilterSelected['month']) && isset($arrMonth[$arrFilterSelected['month']]))
                    $this->data['selectedMonth']    =   $arrFilterSelected['month'];
                
                $totalDays = cal_days_in_month(CAL_GREGORIAN, (int)$this->data['selectedMonth'], $this->data['selectedYear']);
                $this->data['totalDays']=$totalDays;

                $this->data['queryString']=$_SERVER['QUERY_STRING'];
                $query='SELECT SSC.* FROM staff_salary_components SSC 
                        INNER JOIN staff_salary_declared SSD ON SSD.salaryComponentId=SSC.Id
                        GROUP BY SSC.id
                        ';
                $this->data['arrSalaryComponent']=$this->common_model->findAll($query); 
                if(empty($this->data['isSalaryReport']) && $this->input->post('submit',TRUE)){
                    $arrPostStaffIds=$this->input->post('recordId', TRUE);
                    $arrPostPresentDay=$this->input->post('presentDay', TRUE);
                    //print_r($arrPostPresentDay);
                    if(!empty($arrPostStaffIds)){
                        foreach($arrPostStaffIds as $key=>$staffId){
                            $presentDayCount=!empty($arrPostPresentDay[$key])?$arrPostPresentDay[$key]:0;
                            foreach($this->data['arrSalaryComponent'] as $arrComponentData){
                                $amount=$this->input->post('salaryComponent'.$arrComponentData['id'].'-'.$staffId, TRUE);
                                $declaredAmount=$this->input->post('salaryDeclaredAmount'.$arrComponentData['id'].'-'.$staffId, TRUE);
                                $query='INSERT INTO staff_salary (staffId, salaryComponentId, month, year, declaredAmount, amount, presentDayCount, createdBy, created, modified) VALUES ('.$staffId.', '.$arrComponentData['id'].',
                                    '.$arrFilterSelected['month'].',
                                    '.$arrFilterSelected['year'].',
                                    '.$declaredAmount.',
                                    '.$amount.',
                                    '.$presentDayCount.','.$this->userId.',NOW(),NOW()

                                 )
                                 ON DUPLICATE KEY UPDATE presentDayCount='.$presentDayCount.',amount='.$amount.', createdBy='.$this->userId.', modified=NOW()
                                 ';

                                 $this->common_model->query($query);
                            }
                        }   
                        $hasError=false;  
                        $arrMessages[]='Details has been updated successfully'; 
                    }else{
                        $arrMessages[]='No Staff has been selected'; 
                    }
                    
                }
                $joinType=' INNER' ;$whereClause='';
                $this->data['printDiv']=$arrFilterSelected['printInput'];
                if(empty($this->data['isSalaryReport'])){
                    $joinType=' LEFT ';
                    $whereClause=' WHERE SS.staffId IS NOT NULL OR Staff.isActive=\'1\' ';
                    $this->data['printDiv']=0;
                }
                $query='SELECT Staff.*, 
                        GROUP_CONCAT(SSD.salaryComponentId) salaryDeclaredComponentId,
                        GROUP_CONCAT(SSD.componentAmount) salaryDeclaredAmount,
                        GROUP_CONCAT(SS.salaryComponentId) salaryComponentId,
                        GROUP_CONCAT(SS.amount) salaryAmount,
                        GROUP_CONCAT(SS.declaredAmount) declaredAmount,
                        SS.presentDayCount presentDayCount,SS.modified salaryModified

                         FROM staffs Staff 
                        INNER JOIN staff_salary_declared SSD ON SSD.staffId=Staff.Id
                        '.$joinType.' JOIN staff_salary SS ON SS.staffId=Staff.id AND SS.salaryComponentId=SSD.salaryComponentId AND SS.month=\''.$arrFilterSelected['month'].'\' AND SS.year='.$arrFilterSelected['year'].'
                        '.$whereClause.'
                        GROUP BY Staff.id
                        ';
                if(!empty($this->data['isSalaryReport'])){
                    $this->data['current_page']=0;
                    $this->data['data_records']=$this->common_model->findAll($query);
                }else{
                    $this->get_records($start_limit, $query);
                }        
                

             
               

            }


            $arrFilters =   array();

            $arrSelectOptions   =   $arrYears;
            $selValue = html_escape(!empty($arrFilterSelected['year'])?$arrFilterSelected['year']:$this->data['selectedYear']);
            $arrFilters[]  =   array('title'=>'Year','type'=>'dropdown','options'=>array('name'=>'filters[year]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions   =   $arrMonth;
            $selValue = html_escape(!empty($arrFilterSelected['month'])?$arrFilterSelected['month']:$this->data['selectedMonth']);
            $arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            $this->data['arrFilters']   =   $arrFilters;

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function pay_slip(){

            $this->_set_pay_slip_data(1);    
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));        
        }

        public function staff_pay_slip(){            

            $this->_set_pay_slip_data(0);
            $this->data['view_file_path']=$this->uri->segments[1].'/pay_slip';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _set_pay_slip_data($mySalary){
            $staffId=empty($mySalary)?0:$this->userId;

            $this->data['selectedYear']=date('Y');
            $this->data['selectedMonth']=date('n');

            $arrYears   =   get_years();
            $arrMonth   =   get_months();

            $salaryYear='';$salaryMonth='';
            $printInput=0;
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);

                if($mySalary==0 && !empty($arrFilterSelected['staffId'])){
                    $staffId=$arrFilterSelected['staffId'];
                }
                $printInput=$arrFilterSelected['printInput'];
                if(!empty($arrFilterSelected['year']) && isset($arrYears[$arrFilterSelected['year']]))
                    $this->data['selectedYear']    =   $arrFilterSelected['year'];

                if(!empty($arrFilterSelected['month']) && isset($arrMonth[$arrFilterSelected['month']]))
                    $this->data['selectedMonth']    =   $arrFilterSelected['month'];

                if(!empty($this->data['selectedYear']) && !empty($this->data['selectedMonth']) && !empty($staffId)){
                    $query='SELECT SS.*,Staff.firstName,Staff.middleName,Staff.lastName ,
                                SSC.name componentName,SSC.isDeductable
                            FROM staffs Staff 
                            INNER JOIN staff_salary SS ON SS.staffId=Staff.id 
                                AND SS.staffId='.$staffId.' AND SS.month='.$this->data['selectedMonth'].' AND SS.year='.$this->data['selectedYear'].'
                            
                            INNER JOIN staff_salary_components SSC ON SSC.id=SS.salaryComponentId  
                            ORDER BY SSC.flow  
                            ';

                    $arrStaffSalary   =   $this->common_model->findAll($query);
                    $arrStaffComponentAmount=array();
                    $arrSalaryComponent=array();
                    if(!empty($arrStaffSalary)){
                        foreach($arrStaffSalary as $arrData){
                            $arrStaffComponentAmount[$arrData['salaryComponentId']]=$arrData['amount'];
                            $arrSalaryComponent[]=$arrData;
                        }
                    }
                    //print_r($arrSalaryComponent);
                    $this->data['arrSalaryComponent']=$arrSalaryComponent;


                }

            }
            $this->data['arrMonth']=$arrMonth;
            $this->data['printInput']=$printInput;
            $arrFilters =   array();

            if($mySalary==0){
                $arrSelectOptions    =$this->common_model->findAll('SELECT id,CONCAT(firstName,\'(\',email,\'-\',username,\')\') name FROM staffs WHERE id!=1');
                $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
				$selValue = html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:0);
                $arrFilters[]  =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            }            

            $arrSelectOptions   =   $arrYears;
            $selValue = html_escape(!empty($arrFilterSelected['year'])?$arrFilterSelected['year']:$this->data['selectedYear']);
            $arrFilters[]  =   array('title'=>'Year','type'=>'dropdown','options'=>array('name'=>'filters[year]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions   =   $arrMonth;
            $selValue = html_escape(!empty($arrFilterSelected['month'])?$arrFilterSelected['month']:$this->data['selectedMonth']);
            $arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            $this->data['arrFilters']   =   $arrFilters;

            
        }
}

/* End of file salary.php */
/* Location: ./application/controllers/salary.php */