<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Account extends MY_Controller {
//error_reporting(1);
	/**
	 * Account controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Staff/<method_name>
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

        public function listing_fee_invoice($start_limit=0)
		{
			$arrErrors=array();    
            $arrMessages=array();      
            $hasError=true;   
            if($this->input->post('submit',TRUE))
			{
				$this->form_validation->set_rules('fee_rec', 'Receipt Number ','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
				if ($this->form_validation->run() != FALSE)
                {
					$this->view_invoice_fee($this->input->post('fee_rec',TRUE), 1);
				}
				else
				{
					$hasError=true; 
					$arrMessages=$this->form_validation->error_array();
					$this->data['arrMessages']=$arrMessages;
					$this->data['hasError']=$hasError;
					
					//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
					 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                }
			}
			else
			{
				//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
			}
        }

        public function update_fee_amount($studentFeeId, $studentFeeMapId){

            $this->load->model('account_model');
            $this->load->model('student_model');

            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT StudentFee.studentFeePaymentId,StudentFeeMap.paidAmount,
                    StudentFeeMap.discountAmount,feeHead.name feeHeadName,StudentFee.paymentStatus
                    FROM student_fees StudentFee
                    INNER JOIN student_fee_map StudentFeeMap ON StudentFee.id=StudentFeeMap.studentFeeId
                        AND StudentFeeMap.id=$studentFeeMapId AND StudentFee.id=$studentFeeId
                        INNER JOIN fees Fee ON Fee.id=StudentFeeMap.feeId
                        INNER JOIN fee_head feeHead ON feeHead.id=Fee.feeHeadId
                    ";
            $this->data['arrRecord']=$this->student_model->get_row_record($query);
            if($this->data['arrRecord']['paymentStatus']=='0' && !check_module_action_access($this->data['actionLists'], 'account/update_failure_fee_amount')){
                die;
            }
            //echo '<pre>';print_r($this->data['arrRecord']);
            if(!empty($this->data['arrRecord'])){
                if($this->input->post('submit',TRUE))
                {
                    $this->form_validation->set_rules('paidAmount', 'Amount','trim|required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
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
                        if(!empty($this->data['Data'])){
                            $this->student_model->update('student_fee_map',$this->data['Data'], array('id'=>$studentFeeMapId));
                        
                            $query='SELECT paidAmount,discountAmount FROM student_fee_map WHERE studentfeeId='.$studentFeeId;
                            $arrData=$this->student_model->findAll($query);
                            $this->data['arrRecord']['paidAmount']=$this->data['Data']['paidAmount'];
                            $paidAmount=0;$discountAmount=0;
                            foreach($arrData as $row){
                                $paidAmount +=$row['paidAmount'];
                                $discountAmount +=$row['discountAmount'];
                            }
                            $this->data['Data']['paidAmount'] =   $paidAmount;
                            $this->student_model->update('student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                            $this->account_model->update_fee_account_vouchers($studentFeeId, $studentFeeMapId);
                            $arrMessages[]    =$this->lang->line('studentFeeDetailUpdated');$hasError=false;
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
        
        public function edit_payment_detail($studentFeeId){
           
            $this->load->model('student_model');
            $this->load->model('account_model');

            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT StudentFee.*
                    FROM student_fees StudentFee WHERE StudentFee.id=$studentFeeId
                    ";
            $this->data['arrRecord']=$this->student_model->get_row_record($query);
            if(empty($this->data['arrRecord'])){
                redirect(SITE_REDIRECT_LOGGED);
            }
            if($this->data['arrRecord']['paymentStatus']=='0' && !check_module_action_access($this->data['actionLists'], 'account/edit_failure_payment_detail')){
                die;
            }
            $oldReceiptAccess=0;
            if(check_module_action_access($this->data['actionLists'], 'fees/old_receipt')){
                $oldReceiptAccess    =   1;
            }
            
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('paymentModeId', 'Payment Mode','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('paymentReceivedDate', 'Payment Received Date','required|alpha_numeric|strip_tags');
                    
                if(in_array($this->input->post('paymentModeId',TRUE),array(2,3))){
                    $this->form_validation->set_rules('bankAccountId', 'To Bank A/c','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('bankName', 'Account Holder Bank Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('accountHolderName', 'Account Holder Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDNo', 'Cheque / Demand Draft / No.','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDDate', 'Cheque / Demand Draft / Date','required|alpha_numeric|strip_tags');

                    if($this->input->post('paymentModeId',TRUE)==3){
                        $this->form_validation->set_rules('draftPayableAt', 'Draft Payable At','required|alpha_numeric|strip_tags');
                    }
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
                    //$this->data['Data']['paymentStatus'] =   $this->input->post('paymentStatus',TRUE);
                    $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                    
                    $this->student_model->update('student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                    $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                        
                    if(isset($this->data['arrRecord']['paymentStatus']) && $this->data['arrRecord']['paymentStatus']==1){
                        //generate invoice
                        $this->student_model->generate_invoice($studentFeeId);
                    }
                    //update payment details in account vouchers table for update payment mode details
                    $this->account_model->update_fee_account_vouchers($studentFeeId);
                    if($isPaymentFail){
                        $this->account_model->create_fee_account_vouchers(array($studentFeeId), true);
                    }
                    //merge data with arrRecord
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
            $this->data['paymentModes']		=$this->student_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            $this->data['chequeDDCashStatus']=array(array('id'=>'0','name'=>'Not Received'), array('id'=>'1','name'=>'Received'));
            $this->data['paymentStatus']		=$this->student_model->findAll('SELECT id,name FROM payment_status WHERE isActive=\'1\'');
            
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function mark_payment_as_failure($studentFeeId){
            $this->load->model('student_model');
            $this->load->model('account_model');

            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT StudentFee.*
                    FROM student_fees StudentFee WHERE StudentFee.id=$studentFeeId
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
                $this->form_validation->set_rules('paymentStatus', 'Payment Status','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=array();
                    $isPaymentFail=false;
                    
                    if($this->data['arrRecord']['paymentStatus']=='1' && $this->input->post('paymentStatus',TRUE)=='0'){
                        $this->data['Data']['paymentStatus'] =   $this->input->post('paymentStatus',TRUE); 
                        //payment fail genereate reverse antry of fee receipt  
                        $isPaymentFail=true;
                    }
                    //$this->data['Data']['paymentStatus'] =   $this->input->post('paymentStatus',TRUE);
                    $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                    
                    $this->student_model->update('student_fees',$this->data['Data'], array('id'=>$studentFeeId));
                    $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                        
                    if(isset($this->data['arrRecord']['paymentStatus']) && $this->data['arrRecord']['paymentStatus']==1){
                        //generate invoice
                        $this->student_model->generate_invoice($studentFeeId);
                    }
                    //update payment details in account vouchers table for update payment mode details
                    $this->account_model->update_fee_account_vouchers($studentFeeId);
                    if($isPaymentFail){
                        $this->account_model->create_fee_account_vouchers(array($studentFeeId), true);
                    }
                    //merge data with arrRecord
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

        
		public function view_invoice_fee($studentFeePaymentId , $cancel_rec=0){
			
			$this->data['school_data']  = ($this->session->all_userdata());
			$this->data['schoolData']  = 	$this->data['school_data']['school_data'] ;
			
            $this->load->model('student_model');

            $printDiv=0;
            if($this->input->get('printInput',TRUE)){
                $printDiv=$this->input->get('printInput',TRUE);
            }
			
			$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where 1 = 1 and academicYearId = "'. $this->session->userdata['academic_year'].'" ');
			
			$query = "SELECT  StudentFee.id, StudentFee.rec_no as invoiceno, StudentFee.created as invoiceDate, StudentFee.created as paymentReceivedDate, '' as studentFeePaymentId, '' as chequeDDNo, '' as chequeDDDate, '' as feeAmount, '' as feeFineAmount, StudentFee.discount as discountAmount, StudentFee.total as paidAmount, Student.srId, Student.registrationNo, Student.firstName, Student.middleName, Student.lastName, Class.name className, ClassSection.name classSectionName, '' as  feeHead, AcedemicYear.name acedemicYearName, a.name as paymentMode, StudentDetail.fatherFirstName, StudentDetail.fatherMiddleName, StudentDetail.fatherLastName, StudentDetail.motherFirstName, StudentDetail.motherMiddleName, StudentDetail.motherLastName, StudentFee.chq_dd_date,  StudentFee.chq_dd_number, StudentFee.mode as paymentModeId, sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as Head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, sum(cheque_bounce) as cheque_bounce, cancelled, Student.id as student_id, GROUP_CONCAT(StudentFee.month) as month, StudentFee.remarks
			FROM student_fees StudentFee 
			INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=StudentFee.academicYearId 
			INNER JOIN students Student ON Student.id=StudentFee.student_Id 
			INNER JOIN classes Class ON Class.id=Student.classId 
			INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
			inner join payment_modes a on a.id = StudentFee.mode
			LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
			where rec_no = $studentFeePaymentId group by rec_no
			";
			$this->data['arrRecord']=$this->common_model->get_row_record($query);
		

			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
				$this->data['visible'] = 1;
				$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			}
			else
			{
				$this->data['arrStudentFeePayment'] = $this->student_model->findAll($query);


				$this->data['printDiv'] = $printDiv;
				$this->data['cancel_rec'] = $cancel_rec;

				if(defined('FEE_CONFIG'))
				{
					$arrFeeConfig=unserialize(FEE_CONFIG);
					$this->data['invoiceFormat']  = $arrFeeConfig['invoiceFormat'];
				}

				$this->data['view_file_path'] = "account/view_invoice";
				$this->data['module_action'] = "/account/view_invoice";

				//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
			}
        }
		
		public function view_invoice()
		{
		
			$this->data['school_data']  = ($this->session->all_userdata());
			$this->data['schoolData']  = 	$this->data['school_data']['school_data'] ;
			if($this->input->get('submit1',TRUE))
			{
				$sessData = ($this->session->all_userdata());
				$sql1 = 'insert into student_logactions (student_id, action_performed, created_by, created_on, created) values ('.$this->input->get('student_id',TRUE).', "FEE Receipt Cancelled. Rec No   '.$this->input->get('studentFeePaymentId',TRUE).' ",'.$sessData['User']['userId'].', NOW(), NOW())';
				
				$this->common_model->query($sql1);
				
				$this->data['Data']['remarks'] =   $this->input->get('cancel_remark',TRUE);
				$this->data['Data']['cancelled'] =   $this->input->get('cancel_receipt',TRUE);
				
				$arrConditions=array('rec_no'=>$this->input->get('studentFeePaymentId',TRUE),
				'academicYearId' =>$this->session->userdata['academic_year']);
				$arrReponse=$this->common_model->update('student_fees',$this->data['Data'],$arrConditions);
			}
		
			parse_str($this->data['querySting'], $query_array);
            $this->load->model('student_model');

            $printDiv=0;
            if($this->input->get('printInput',TRUE)){
                $printDiv=$this->input->get('printInput',TRUE);
            }
			
			$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where 1 = 1 and academicYearId = "'. $this->session->userdata['academic_year'].'" ');
	
			$query="SELECT  StudentFee.id, StudentFee.rec_no as invoiceno, StudentFee.created as invoiceDate, StudentFee.created as paymentReceivedDate, '' as studentFeePaymentId, '' as chequeDDNo, '' as chequeDDDate, '' as feeAmount, '' as feeFineAmount, StudentFee.discount as discountAmount, StudentFee.total as paidAmount, Student.srId, Student.registrationNo, Student.firstName, Student.middleName, Student.lastName, Class.name className, ClassSection.name classSectionName, '' as  feeHead, AcedemicYear.name acedemicYearName, a.name as paymentMode, StudentDetail.fatherFirstName, StudentDetail.fatherMiddleName, StudentDetail.fatherLastName, StudentDetail.motherFirstName, StudentDetail.motherMiddleName, StudentDetail.motherLastName, StudentFee.chq_dd_date,  StudentFee.chq_dd_number, StudentFee.mode as paymentModeId, sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as Head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, cancelled, Student.id as student_id, GROUP_CONCAT(StudentFee.month) as month, StudentFee.remarks
			FROM student_fees StudentFee 
			INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=StudentFee.academicYearId 
			INNER JOIN students Student ON Student.id=StudentFee.student_Id 
			INNER JOIN classes Class ON Class.id=Student.classId 
			INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
			inner join payment_modes a on a.id = StudentFee.mode
			LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
			where rec_no = '".$query_array['studentFeePaymentId']."' and StudentFee.academicYearId = '". $this->session->userdata['academic_year']."'  group by rec_no
			";
		
            $this->data['arrStudentFeePayment'] = $this->student_model->findAll($query);
            $this->data['printDiv'] = $printDiv;

            if(defined('FEE_CONFIG')){
                $arrFeeConfig=unserialize(FEE_CONFIG);
                $this->data['invoiceFormat']  = $arrFeeConfig['invoiceFormat'];
            }
	
			$this->data['view_file_path'] = "account/view_invoice";
			$this->data['module_action'] = "/account/view_invoice";
 
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function account_class_listing($start_limit=0){
            $query="SELECT * FROM account_class";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		public function pay_fees(){
			$this->data['visible'] = 0;
			$sessData = $this->session->all_userdata();
			if($this->input->post('submit',TRUE))
            {
				$reg_no =   $this->input->post('reg_no',TRUE);
				$this->data['reg_no'] = $reg_no;
				$query = 'SELECT a.id as student_id, a.name, a.srId, a.new_old, c.*, b.* , d.name as class_name, e.name as section_name FROM students a inner join student_fee_details b on a.id = b.student_id left join student_details c on a.id = c.studentId inner join classes d on d.id = a.classId inner join class_sections e on e.id = a.sectionId where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no.'';
				
				$this->data['student_detail'] = $this->common_model->findAll($query);
				
				$row_no = $this->common_model->get_total_records($query);
				if($row_no >0 )
				{
						$this->data['visible'] = 1;
				}
			
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid	 FROM students a inner join student_fees b on a.id = b.student_id and month = "'.APRIL.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_apr'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.MAY.'" and cancelled = "'.NO.'"   and type = "'.FEE.'" where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_may'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.JUNE.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_jun'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid from students a inner join student_fees b on a.id = b.student_id and month = "'.JULY.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_jul'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.AUGUST.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_aug'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.SEPTEMBER.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_sep'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.OCTOBER.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_oct'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.NOVEMBER.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_nov'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.DECEMBER.'" and cancelled = "'.NO.'"   and type = "'.FEE.'" where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_dec'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.JANUARY.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_jan'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.FEBURARY.'" and cancelled = "'.NO.'"   and type = "'.FEE.'" where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_feb'] = $this->common_model->findAll($query);
				
				$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.MARCH.'" and cancelled = "'.NO.'"  and type = "'.FEE.'"  where a.academicYearId = '.$sessData['academic_year'].' and a.srId = '.$reg_no ; 
				
				$this->data['student_mar'] = $this->common_model->findAll($query);
				
				$sql2=("SELECT rec_no, GROUP_CONCAT(month) as month, a.created, ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport) + sum(cheque_bounce)),0) as fee_paid, discount, cancelled FROM student_fees a inner join students b on b.id = a.student_id WHERE a.academicYearId = ".$sessData['academic_year']."  and type = 'FEE' and b.srId ='".$reg_no."' group by rec_no ORDER by a.id desc");
				
				$this->data['fee_paid_rec'] = $this->common_model->findAll($sql2);
			}
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		public function pay_fee_details($student_id=0)
		{ 
			$this->data['visible'] = 0;
			$student_id = $this->data['querySting'];
			if($this->input->post('student_id',TRUE))
			{
				$student_id = $this->input->post('student_id',TRUE);
			}

			if($student_id!= null)
			{
				$sql_apr = "select (a.head1_apr + a.head2_apr + a.head3_apr + a.head4_apr + a.head5_apr + a.head6_apr + a.head7_apr + a.head8_apr + a.head9_apr + a.head10_apr + a.head11_apr + a.head12_apr + a.head13_apr + a.head14_apr + a.head15_apr + a.tp_apr) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId 
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('APRIL')  and type = 'FEE'  where c.id =".$student_id;
			
				$this->data['bal_apr'] = $this->common_model->findAll($sql_apr);
				
				$sql_may = "select (a.head1_may + a.head2_may + a.head3_may + a.head4_may + a.head5_may + a.head6_may + a.head7_may + a.head8_may + a.head9_may + a.head10_may + a.head11_may + a.head12_may + a.head13_may + a.head14_may + a.head15_may + a.tp_may) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('MAY')  and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_may'] = $this->common_model->findAll($sql_may);
				
				$sql_jun = "select (a.head1_jun + a.head2_jun + a.head3_jun + a.head4_jun + a.head5_jun + a.head6_jun + a.head7_jun + a.head8_jun + a.head9_jun + a.head10_jun + a.head11_jun + a.head12_jun + a.head13_jun + a.head14_jun + a.head15_jun + a.tp_jun) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('JUNE')  and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_jun'] = $this->common_model->findAll($sql_jun);
			
				$sql_jul = "select (a.head1_jul + a.head2_jul + a.head3_jul + a.head4_jul + a.head5_jul + a.head6_jul + a.head7_jul + a.head8_jul + a.head9_jul + a.head10_jul + a.head11_jul + a.head12_jul + a.head13_jul + a.head14_jul + a.head15_jul + a.tp_jul) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('JULY')  and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_jul'] = $this->common_model->findAll($sql_jul);

				$sql_aug = "select (a.head1_aug + a.head2_aug + a.head3_aug + a.head4_aug + a.head5_aug + a.head6_aug + a.head7_aug + a.head8_aug + a.head9_aug + a.head10_aug + a.head11_aug + a.head12_aug + a.head13_aug + a.head14_aug + a.head15_aug + a.tp_aug) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('AUGUST') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_aug'] = $this->common_model->findAll($sql_aug);


				$sql_sep = "select (a.head1_sep + a.head2_sep + a.head3_sep + a.head4_sep + a.head5_sep + a.head6_sep + a.head7_sep + a.head8_sep + a.head9_sep + a.head10_sep + a.head11_sep + a.head12_sep + a.head13_sep + a.head14_sep + a.head15_sep + a.tp_sep) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('SEPTEMBER') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_sep'] = $this->common_model->findAll($sql_sep);			
					
				
				$sql_oct = "select (a.head1_oct + a.head2_oct + a.head3_oct + a.head4_oct + a.head5_oct + a.head6_oct + a.head7_oct + a.head8_oct + a.head9_oct + a.head10_oct + a.head11_oct + a.head12_oct + a.head13_oct + a.head14_oct + a.head15_oct + a.tp_oct) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('OCTOBER') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_oct'] = $this->common_model->findAll($sql_oct);
				
				$sql_nov = "select (a.head1_nov + a.head2_nov + a.head3_nov + a.head4_nov + a.head5_nov + a.head6_nov + a.head7_nov + a.head8_nov + a.head9_nov + a.head10_nov + a.head11_nov + a.head12_nov + a.head13_nov + a.head14_nov + a.head15_nov + a.tp_nov) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('NOVEMBER') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_nov'] = $this->common_model->findAll($sql_nov);
				
				$sql_dec = "select (a.head1_dec + a.head2_dec + a.head3_dec + a.head4_dec + a.head5_dec + a.head6_dec + a.head7_dec + a.head8_dec + a.head9_dec + a.head10_dec + a.head11_dec + a.head12_dec + a.head13_dec + a.head14_dec + a.head15_dec + a.tp_dec) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('DECEMBER') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_dec'] = $this->common_model->findAll($sql_dec);
				
				$sql_jan = "select (a.head1_jan + a.head2_jan + a.head3_jan + a.head4_jan + a.head5_jan + a.head6_jan + a.head7_jan + a.head8_jan + a.head9_jan + a.head10_jan + a.head11_jan + a.head12_jan + a.head13_jan + a.head14_jan + a.head15_jan + a.tp_jan) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('JANUARY') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_jan'] = $this->common_model->findAll($sql_jan);
				
				
				$sql_feb = "select (a.head1_feb + a.head2_feb + a.head3_feb + a.head4_feb + a.head5_feb + a.head6_feb + a.head7_feb + a.head8_feb + a.head9_feb + a.head10_feb + a.head11_feb + a.head12_feb + a.head13_feb + a.head14_feb + a.head15_feb + a.tp_feb) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('FEBURARY') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_feb'] = $this->common_model->findAll($sql_feb);
				
				$sql_mar = "select (a.head1_mar + a.head2_mar + a.head3_mar + a.head4_mar + a.head5_mar + a.head6_mar + a.head7_mar + a.head8_mar + a.head9_mar + a.head10_mar + a.head11_mar + a.head12_mar + a.head13_mar + a.head14_mar + a.head15_mar + a.tp_mar) - (ifnull(sum(b.head1),0) + ifnull(sum(b.head2),0) + ifnull(sum(b.head3),0) + ifnull(sum(b.head4),0) + ifnull(sum(b.head5),0) + ifnull(sum(b.head6),0) + ifnull(sum(b.head7),0) + ifnull(sum(b.head8),0) + ifnull(sum(b.head9),0) + ifnull(sum(b.head10),0) + ifnull(sum(b.head11),0) + ifnull(sum(b.head12),0) + ifnull(sum(b.head13),0) + ifnull(sum(b.head14),0) + ifnull(sum(b.head15),0) + ifnull(sum(b.transport),0) ) as balance_fee, c.srId
				from student_fee_details a 
				inner join students c on c.id=a.student_id
				left join student_fees as b on c.id = b.student_id and c.academicYearId = b.academicYearId and b.cancelled!='YES' and month in ('MARCH') and type = 'FEE'  where c.id =".$student_id;
				
				$this->data['bal_mar'] = $this->common_model->findAll($sql_mar);
			}
			if($this->input->post('submit',TRUE))
            {
				$this->data['visible'] = 1;
				$month = array('APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER', 'JANUARY', 'FEBURARY', 'MARCH');
				$student_id = $this->input->post('student_id',TRUE);
				$month1 = $this->input->post('from_month',TRUE) - 1;
				$month2 = $this->input->post('to_month',TRUE) - 1;
				
				$this->data['month1'] = $month1 ;
				$this->data['month2'] = $month2 ;
				if($month1<$month2 or $month1==$month2)
				{
					for($i=$month1; $i<=$month2; $i++)
					{
						$m_range[]=$i;
					}
				}
				$m_name = array();
				foreach($m_range as $range)
				{
					if (array_key_exists($range, $month)) {
						$m_name[]=$month[$range];
					}
				}	
				$no_month = count($m_name);
			
				$query = 'SELECT b.*, ifnull(sum(cheque_bounce_amt),0) as cheque_bounce_amt FROM students a inner join student_fee_details b on a.id = b.student_id left join cheque_bounce c on c.srID = a.id and c.academicYearId = a.academicYearId and c.is_paid = "0" where a.id = '.$student_id.'';
				
				$this->data['student_detail'] = $this->common_model->findAll($query);
			
				for($j=$month1; $j<=$month2; $j++)
				{
					$sql1 = ("SELECT ifnull(sum(head1),0) as sum_head1, ifnull(sum(head2),0) as sum_head2, ifnull(sum(head3),0) as sum_head3, ifnull(sum(head4),0) as sum_head4, ifnull(sum(head5),0) as sum_head5, ifnull(sum(head6),0) as sum_head6, ifnull(sum(head7),0) as sum_head7, ifnull(sum(head8),0) as sum_head8, ifnull(sum(head9),0) as sum_head9, ifnull(sum(head10),0) as sum_head10, ifnull(sum(head11),0) as sum_head11, ifnull(sum(head12),0) as sum_head12, ifnull(sum(head13),0) as sum_head13, ifnull(sum(head14),0) as sum_head14, ifnull(sum(head15),0) as sum_head15, ifnull(sum(transport),0) as sum_transport FROM students a left join student_fees b on a.srId = b.student_id and a.academicYearId = b.academicYearId and b.cancelled!='YES' and month = '".$month[$j]."' where srId ='".$reg_no."' ");
				
					$this->data['student_fee_detail'][$month[$j]] = $this->common_model->findAll($sql1);
				}
				
				
				$this->data['pay_mode'] = $this->common_model->findAll('SELECT * FROM payment_modes');
				$this->data['bank_name'] = $this->common_model->findAll('SELECT * FROM bank_master where is_active = 1');
		
				$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where 1 = 1 and academicYearId = "'. $this->session->userdata['academic_year'].'" ');
			}
			
			if($this->input->post('submit_fee',TRUE))
            {
				$query='SELECT name FROM acedemic_years AY WHERE AY.id='. $this->session->userdata['academic_year'];
                $arrData=$this->common_model->get_row_record($query);
			
				$today_year = explode("_", $arrData['name']);
			
				$this->data['ma_rec'] = $this->common_model->findAll('SELECT ifnull(MAX(CAST(rec_no AS unsigned) ),0) +1 as rec_no_max FROM student_fees where academicYearId = '.$this->session->userdata['academic_year'].'');

				$this->data['Data']['mode'] =    $this->input->post('mode_name',TRUE);
				$this->data['Data']['chq_dd_number'] =    $this->input->post('cheque_name',TRUE);
				$this->data['Data']['bank_id'] =    $this->input->post('bank_name',TRUE);
				$this->data['Data']['chq_dd_date'] =    $this->input->post('chq_date',TRUE);
				$this->data['Data']['createdBy'] =    $this->userId;
				$this->data['Data']['cheque_bounce'] =   $this->input->post('cheque_bounce',TRUE);
				$this->data['Data']['remarks'] =   $this->input->post('remarks',TRUE);
				$this->data['Data']['late_fine'] =   $this->input->post('late_fine',TRUE);
				
				if($this->input->post('month_apr',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_apr',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_apr',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_apr',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_apr',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_apr',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_apr',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_apr',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_apr',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_apr',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_apr',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_apr',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_apr',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_apr',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_apr',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_apr',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'APRIL';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_apr',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
					// pr($Id);
					// pr($this->data['Data']);
					// die;
				}
				
				if($this->input->post('month_may',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_may',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_may',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_may',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_may',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_may',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_may',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_may',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_may',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_may',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_may',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_may',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_may',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_may',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_may',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_may',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'MAY';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_may',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				
				if($this->input->post('month_jun',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =   $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_jun',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_jun',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_jun',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_jun',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_jun',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_jun',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_jun',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_jun',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_jun',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_jun',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_jun',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_jun',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_jun',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_jun',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_jun',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'JUNE';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_jun',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				
				if($this->input->post('month_jul',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =   $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_jul',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_jul',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_jul',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_jul',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_jul',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_jul',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_jul',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_jul',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_jul',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_jul',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_jul',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_jul',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_jul',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_jul',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_jul',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'JULY';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_jul',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				
				if($this->input->post('month_aug',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_aug',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_aug',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_aug',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_aug',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_aug',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_aug',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_aug',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_aug',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_aug',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_aug',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_aug',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_aug',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_aug',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_aug',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_aug',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'AUGUST';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_aug',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_sep',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_sep',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_sep',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_sep',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_sep',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_sep',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_sep',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_sep',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_sep',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_sep',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_sep',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_sep',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_sep',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_sep',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_sep',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_sep',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'SEPTEMBER';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_sep',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_oct',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_oct',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_oct',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_oct',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_oct',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_oct',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_oct',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_oct',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_oct',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_oct',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_oct',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_oct',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_oct',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_oct',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_oct',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_oct',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'OCTOBER';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_oct',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_nov',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_nov',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_nov',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_nov',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_nov',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_nov',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_nov',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_nov',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_nov',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_nov',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_nov',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_nov',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_nov',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_nov',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_nov',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_nov',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'NOVEMBER';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_nov',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_dec',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_dec',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_dec',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_dec',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_dec',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_dec',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_dec',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_dec',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_dec',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_dec',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_dec',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_dec',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_dec',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_dec',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_dec',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_dec',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'DECEMBER';
					$this->data['Data']['month_year'] = $today_year[0];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_dec',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_jan',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_jan',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_jan',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_jan',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_jan',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_jan',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_jan',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_jan',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_jan',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_jan',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_jan',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_jan',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_jan',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_jan',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_jan',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_jan',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'JANUARY';
					$this->data['Data']['month_year'] = $today_year[1];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_jan',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_feb',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =   $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_feb',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_feb',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_feb',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_feb',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_feb',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_feb',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_feb',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_feb',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_feb',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_feb',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_feb',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_feb',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_feb',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_feb',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_feb',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'FEBURARY';
					$this->data['Data']['month_year'] = $today_year[1];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_feb',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				if($this->input->post('month_mar',TRUE))
				{
					$this->data['Data']['cancelled'] =    'NO';
					$this->data['Data']['rec_no'] =    $this->data['ma_rec'][0]['rec_no_max'];
					$this->data['Data']['type'] =     'FEE';
					$this->data['Data']['academicYearId'] = $this->session->userdata['academic_year'];
					$this->data['Data']['head1'] =     $this->input->post('head1_mar',TRUE);
					$this->data['Data']['head2'] =     $this->input->post('head2_mar',TRUE);
					$this->data['Data']['head3'] =     $this->input->post('head3_mar',TRUE);
					$this->data['Data']['head4'] =     $this->input->post('head4_mar',TRUE);
					$this->data['Data']['head5'] =     $this->input->post('head5_mar',TRUE);
					$this->data['Data']['head6'] =     $this->input->post('head6_mar',TRUE);
					$this->data['Data']['head7'] =     $this->input->post('head7_mar',TRUE);
					$this->data['Data']['head8'] =     $this->input->post('head8_mar',TRUE);
					$this->data['Data']['head9'] =     $this->input->post('head9_mar',TRUE);
					$this->data['Data']['head10'] =   $this->input->post('head10_mar',TRUE);
					$this->data['Data']['head11'] =   $this->input->post('head11_mar',TRUE);
					$this->data['Data']['head12'] =   $this->input->post('head12_mar',TRUE);
					$this->data['Data']['head13'] =   $this->input->post('head13_mar',TRUE);
					$this->data['Data']['head14'] =   $this->input->post('head14_mar',TRUE);
					$this->data['Data']['head15'] =   $this->input->post('head15_mar',TRUE);
					$this->data['Data']['total'] =   $this->input->post('total',TRUE);
					$this->data['Data']['month'] =   'MARCH';
					$this->data['Data']['month_year'] = $today_year[1];
					$this->data['Data']['discount'] =   $this->input->post('discount',TRUE);
					$this->data['Data']['student_id'] =   $this->input->post('student_id',TRUE);
					$this->data['Data']['transport'] =   $this->input->post('tp_mar',TRUE);
					$Id=$this->common_model->insert('student_fees',$this->data['Data']);
					$this->data['Data']['cheque_bounce'] = "0";
				}
				
				$sql = 'update cheque_bounce set is_paid = "1", paid_date = NOW(), paid_by = '.$this->userId.', modified = NOW(), paid_amt = '.$this->input->post('cheque_bounce',TRUE).' where srID = '.$this->input->post('student_id',TRUE).' and academicYearId = '.$this->session->userdata['academic_year'];
			
				$this->common_model->query($sql);
				$studentName=$this->common_model->findAll('SELECT students.name from students where students.id = '.$this->data['Data']['student_id'].'');
				//pr($dataMessage['studentName'][0]['name']);die;
				unset($this->data['student_fee_detail']);
				unset($this->data['student_detail']);
				unset($this->data['Data']);
				unset($this->data['bal_apr']);
				unset($this->data['bal_may']);
				unset($this->data['bal_jun']);
				unset($this->data['bal_jul']);
				unset($this->data['bal_aug']);
				unset($this->data['bal_sep']);
				unset($this->data['bal_oct']);
				unset($this->data['bal_nov']);
				unset($this->data['bal_dec']);
				unset($this->data['bal_jan']);
				unset($this->data['bal_feb']);
				unset($this->data['bal_mar']);
				$schoolData = $this->session->userdata('school_data');
				$dataMessage['schoolName']=$schoolData['school_name'];
				$dataMessage['rec_no']=     $this->data['ma_rec'][0]['rec_no_max'];
				$dataMessage['studentName']=    $studentName[0]['name'];
				$dataMessage['studentID']= $_POST['student_id'];
                $dataMessage['total']= $_POST['total'] -  $this->input->post('discount',TRUE) ;
				$dataMessage['mobileNo']= $_POST['mobilenumber'];
				$msg="D/P,Thank you for Fee Submission of '".$dataMessage['studentName']."' Details Amt : Rs.'".$dataMessage['total']."' Rec No: '".$dataMessage['rec_no']."'. '".$dataMessage['schoolName']."'";
				
				$dataMessage['message']=urlencode($msg);
				//$this->send_sms_fee($dataMessage);
				
				$this->view_invoice_fee_rec($this->data['ma_rec'][0]['rec_no_max'],0);
				
			}
			$this->data['student_id'] = $student_id;
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
			
		}
		
		public function view_invoice_fee_rec($studentFeePaymentId , $cancel_rec=0){
			
			$this->data['school_data']  = ($this->session->all_userdata());
			$this->data['schoolData']  = 	$this->data['school_data']['school_data'] ;
			
            $this->load->model('student_model');

            $printDiv=0;
            if($this->input->get('printInput',TRUE)){
                $printDiv=$this->input->get('printInput',TRUE);
            }
			
			$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where 1 = 1 and academicYearId = "'. $this->session->userdata['academic_year'].'" ');
			
			$query = "SELECT  StudentFee.id, StudentFee.rec_no as invoiceno, StudentFee.created as invoiceDate, StudentFee.created as paymentReceivedDate, '' as studentFeePaymentId, '' as chequeDDNo, '' as chequeDDDate, '' as feeAmount, '' as feeFineAmount, StudentFee.discount as discountAmount, StudentFee.total as paidAmount, Student.srId, Student.registrationNo, Student.firstName, Student.middleName, Student.lastName, Class.name className, ClassSection.name classSectionName, '' as  feeHead, AcedemicYear.name acedemicYearName, a.name as paymentMode, StudentDetail.fatherFirstName, StudentDetail.fatherMiddleName, StudentDetail.fatherLastName, StudentDetail.motherFirstName, StudentDetail.motherMiddleName, StudentDetail.motherLastName, StudentFee.chq_dd_date,  StudentFee.chq_dd_number, StudentFee.mode as paymentModeId, sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as Head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, sum(cheque_bounce) as cheque_bounce, cancelled, Student.id as student_id, GROUP_CONCAT(StudentFee.month) as month, StudentFee.remarks
			FROM student_fees StudentFee 
			INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=StudentFee.academicYearId 
			INNER JOIN students Student ON Student.id=StudentFee.student_Id 
			INNER JOIN classes Class ON Class.id=Student.classId 
			INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
			inner join payment_modes a on a.id = StudentFee.mode
			LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
			where rec_no = $studentFeePaymentId group by rec_no
			";
			$this->data['arrRecord']=$this->common_model->get_row_record($query);
		
			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
				$this->data['visible'] = 1;
				$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			}
		   
            $this->data['arrStudentFeePayment'] = $this->student_model->findAll($query);
			
            $this->data['printDiv'] = $printDiv;
			$this->data['cancel_rec'] = $cancel_rec;

            if(defined('FEE_CONFIG')){
                $arrFeeConfig=unserialize(FEE_CONFIG);
                $this->data['invoiceFormat']  = $arrFeeConfig['invoiceFormat'];
            }
		
			$this->data['view_file_path'] = "account/view_invoice";
			$this->data['module_action'] = "/account/view_invoice";
        }
		
        public function add_account_class(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('name', 'Account Class','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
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

                    if($this->input->post('useInBalanceSheet',TRUE))
                    {
                        $this->data['Data']['useInBalanceSheet']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['useInBalanceSheet']    =   '0';
                    }
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('accountClassUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('account_class',$this->data['Data'],$arrConditions);
                            
                        }else{
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('accountClassAdded');
                            $arrReponse=$this->common_model->insert('account_class',$this->data['Data'], 1);
                            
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


        public function edit_account_class($id){
            $this->load->model('common_model');
            
           //reterive the records by using the primary key
            $query="SELECT * FROM account_class WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_account_class';          
            $this->add_account_class();
        }

        public function bank_account_listing($start_limit=0){
            $query="SELECT * FROM account_bank_accounts";
            $this->data['arrResult']=$this->get_records($start_limit, $query);
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_bank_account(){
            
			$this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;         
            if($this->input->post('submit',TRUE))
            {
                $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                $this->data['Data']['bankAccountNumber'] =   $this->input->post('bankAccountNumber',TRUE);
                $this->data['Data']['bankAddress'] =   $this->input->post('bankAddress',TRUE);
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

                $this->form_validation->set_rules('name', 'Bank Ledger/Account Name','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('bankAccountNumber', 'Bank Account No.','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('bankAccountUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('account_bank_accounts',$this->data['Data'],$arrConditions);
                            
                        }else{
                            unset($this->data['arrRecord']);
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('bankAccountAdded');
                            $arrReponse=$this->common_model->insert('account_bank_accounts',$this->data['Data'], 1);
                        }
                        unset($this->data['Data']);
                    }else{
                        $arrMessages=$arrErrors;
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                    }    
                }else{
                    $arrMessages=$this->form_validation->error_array();

                }
            }  
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function edit_bank_account($id){
            $this->load->model('common_model');
            
            //reterive the records by using the primary key
            $query="SELECT * FROM account_bank_accounts WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_bank_account';          
            $this->add_bank_account();
        }

        public function account_group_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['accountClassId'])){
                    $arrConditions[]    =   'AG.accountClassId='.$arrFilterSelected['accountClassId'];
                }

                if(!empty($arrFilterSelected['parentGroupId'])){
                    $arrConditions[]    =   'AG.parentGroupId='.$arrFilterSelected['parentGroupId'];
                }

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'AG.name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query="SELECT AG.*,AC.name accountClassName,AGParent.name parentGroupName FROM account_groups AG 
            INNER JOIN account_class AC ON AC.id=AG.accountClassId
            LEFT JOIN account_groups AGParent ON AGParent.id=AG.parentGroupId".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);

            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_class ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Account Class',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountClassId'])?$arrFilterSelected['accountClassId']:'');
            $arrFilters[]  =   array('title'=>'Account Class','type'=>'dropdown','options'=>array('name'=>'filters[accountClassId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            //print_r($arrSelectOptions);die;
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_groups WHERE parentGroupId=0 ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Parent Account Group',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['parentGroupId'])?$arrFilterSelected['parentGroupId']:'');
            $arrFilters[]  =   array('title'=>'Parent Account Group','type'=>'dropdown','options'=>array('name'=>'filters[parentGroupId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $selValue =  html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_account_group(){
            
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;          
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('accountClassId', 'Account Class','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('name', 'Account Group','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']['accountClassId'] =   $this->input->post('accountClassId',TRUE);
                    $this->data['Data']['name'] =   $this->input->post('name',TRUE);
                    $this->data['Data']['parentGroupId'] =   $this->input->post('parentGroupId',TRUE);
                    $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                    
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Data']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['isActive']    =   '0';
                    }
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('accountGroupUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('account_groups',$this->data['Data'],$arrConditions);
                            
                        }else{
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('accountGroupAdded');
                            $arrReponse=$this->common_model->insert('account_groups',$this->data['Data'], 1);
                            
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
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

            $accountClassId=$parentGroupId=0;
            $classId=$sectionId=0;
            $editId=0;
            if(!empty($this->data['arrRecord']['id'])){
                $editId=$this->data['arrRecord']['id'];
                $accountClassId=$this->data['arrRecord']['accountClassId'];
                $parentGroupId=$this->data['arrRecord']['parentGroupId'];       
            }
            $this->data['arrAccountClass']     =   $this->common_model->findAll('SELECT * FROM account_class WHERE isActive=\'1\' OR id='.$accountClassId);
            $this->data['arrAccountGroup']     =   $this->common_model->findAll('SELECT * FROM account_groups WHERE id!='.$editId.' AND parentGroupId=0 AND (isActive=\'1\' OR id='.$parentGroupId.') ORDER BY flow');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function edit_account_group($id){
            
            $this->load->model('common_model');
            
            

            //reterive the records by using the primary key
            $query="SELECT * FROM account_groups WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_account_group';          
            $this->add_account_group();

        }


        public function account_name_listing($start_limit=0){

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['accountClassId'])){
                    $arrConditions[]    =   'AG.accountClassId='.$arrFilterSelected['accountClassId'];
                }

                if(!empty($arrFilterSelected['accountGroupId'])){
                    $arrConditions[]    =   'AcountName.accountGroupId='.$arrFilterSelected['accountGroupId'];
                }

                if(!empty($arrFilterSelected['ledgerName']))
                    $arrConditions[]    =   'AcountName.ledgerName LIKE \'%'.$arrFilterSelected['ledgerName'].'%\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query="SELECT AcountName.*,AG.name accountGroupName,
            AC.name accountClassName,AGParent.name parentGroupName,
            AT.name accountTypeName
            FROM account_name AcountName
            INNER JOIN account_groups AG ON AG.id=AcountName.accountGroupId
            INNER JOIN account_class AC ON AC.id=AG.accountClassId
            LEFT JOIN account_types AT ON AT.id=AcountName.accountType
            LEFT JOIN account_groups AGParent ON AGParent.id=AG.parentGroupId".$varWhereClause;
            $this->data['arrResult']=$this->get_records($start_limit, $query);

             $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_class ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Account Class',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountClassId'])?$arrFilterSelected['accountClassId']:'');
            $arrFilters[]  =   array('title'=>'Account Class','type'=>'dropdown','options'=>array('name'=>'filters[accountClassId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            //print_r($arrSelectOptions);die;
            
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_groups ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Account Group',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountGroupId'])?$arrFilterSelected['accountGroupId']:'');
            $arrFilters[]  =   array('title'=>'Account Group','type'=>'dropdown','options'=>array('name'=>'filters[accountGroupId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $selValue =  html_escape(!empty($arrFilterSelected['ledgerName'])?$arrFilterSelected['ledgerName']:'');
            $arrFilters[]  =   array('title'=>'Ledger Name','type'=>'input','options'=>array('name'=>'filters[ledgerName]','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_account_name(){
            
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;       
            if($this->input->post('submit',TRUE))
            {
                $this->data['refererUrl']=$this->input->post('refererUrl',TRUE);
                $this->form_validation->set_rules('accountGroupId', 'Account Group','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('accountType', 'Account Type','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('ledgerName', 'Ledger Name','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('flow', 'Order','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']['accountGroupId'] =   $this->input->post('accountGroupId',TRUE);
                    $this->data['Data']['accountType'] =   $this->input->post('accountType',TRUE);
                    $this->data['Data']['ledgerName'] =   $this->input->post('ledgerName',TRUE);
                    $this->data['Data']['flow'] =   $this->input->post('flow',TRUE);
                    $this->data['Data']['systemAccount'] =   '0';                    
                    $this->data['Data']['hrRelatedAccount'] =   '0';
                    $this->data['Data']['cashBankRelatedAccount'] =   '0';

                    
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Data']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['isActive']    =   '0';
                    }

                    if($this->input->post('feesRelatedAccount',TRUE))
                    {
                        $this->data['Data']['feesRelatedAccount']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['feesRelatedAccount']    =   '0';
                    }

                    if($this->input->post('hrRelatedAccount',TRUE))
                    {
                        $this->data['Data']['hrRelatedAccount']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['hrRelatedAccount']    =   '0';
                    }
                    
                    $this->data['Data']['createdBy']= $this->userId;
                    $arrErrors  =   array();
                    
                    if(count($arrErrors)==0){
                        
                        //$insert_data['creation_time'] =$this->getDateTime('DateTime');
                        if(!empty($this->data['arrRecord']['id'])){
                            $this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
                            $this->data['arrRecord']=$this->data['Data'];
                            
                        }
                        if(!empty($this->data['arrRecord']['id'])){
                            //echo '<pre>';print_r($this->data['Data']);print_r($_POST);
                            $arrMessages[]     =$this->lang->line('accountNameUpdated');
                            $arrConditions=array('id'=>$this->data['arrRecord']['id']);
                            $arrReponse=$this->common_model->update('account_name',$this->data['Data'],$arrConditions);
                            $hasError=false; 
                        }else{
                            $arrAccountGroupId=$this->data['Data']['accountGroupId'];
                            if(!is_array($this->data['Data']['accountGroupId'])){
                                $arrAccountGroupId=array($this->data['Data']['accountGroupId']);
                            }
                            foreach($arrAccountGroupId as $accountGroupId){
                                $this->data['Data']['accountGroupId']=$accountGroupId;
                                $this->common_model->insert('account_name',$this->data['Data'], 1);
                            }
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('accountNameAdded');
                            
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

            $accountGroupId=0;$accountType=0;
            if(!empty($this->data['arrRecord']['id'])){
                $accountGroupId=$this->data['arrRecord']['accountGroupId'];   
                $accountType=$this->data['arrRecord']['accountType'];     
            }
            $this->data['arrAccountGroup']     =   $this->common_model->findAll('SELECT * FROM account_groups WHERE (isActive=\'1\' OR id='.$accountGroupId.')');
            $this->data['arrAccountType']     =$this->common_model->findAll('SELECT id,name FROM account_types WHERE isActive=\'1\' OR id='.$accountType.' ORDER BY flow ASC');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function edit_account_name($id){
            $this->load->model('common_model');
            //reterive the records by using the primary key
            $query="SELECT * FROM account_name WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_account_name';          
            $this->add_account_name();
        }

        public function receipt_voucher_listing($start_limit=0){

            $arrOptions=array('voucherType'=>'Receipt', 'startLimit'=>$start_limit);
            $this->voucher_listing($arrOptions);
        }

        public function payment_voucher_listing($start_limit=0){

            $arrOptions=array('voucherType'=>'Payment', 'startLimit'=>$start_limit);
            $this->voucher_listing($arrOptions);
        }

        private function voucher_listing($arrOptions){
            $arrFilterSelected  =   array();
            $varWhereClause='';
            $arrFilters =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['accountNameId'])){
                    $arrConditions[]    =   'AccountVoucher.accountNameId='.$arrFilterSelected['accountNameId'];
                }

                if(!empty($arrFilterSelected['accountGroupId'])){
                    $arrConditions[]    =   '(AccountName.accountGroupId='.$arrFilterSelected['accountGroupId'].' OR AccountGroup.parentGroupId='.$arrFilterSelected['accountGroupId'].')';
                }

                if(!empty($arrFilterSelected['voucherNo']))
                    $arrConditions[]    =   'AccountVoucher.voucherNo LIKE \'%'.$arrFilterSelected['voucherNo'].'%\'';
                if(!empty($arrFilterSelected['voucherDate']))
                    $arrConditions[]    =   'AccountVoucher.voucherDate = \''.$arrFilterSelected['voucherDate'].'\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query='SELECT 
                    AccountVoucher.*,AccountName.ledgerName accountName,AccountGroup.name accountGroupName
                    FROM account_vouchers AccountVoucher
                    INNER JOIN account_name AccountName ON AccountVoucher.accountNameId=AccountName.id AND AccountVoucher.voucherType=\''.$arrOptions['voucherType'].'\'
                    AND AccountVoucher.studentFeeMapId IS NULL AND AccountVoucher.transportStudentFeeMapId IS NULL
                    INNER JOIN account_groups AccountGroup ON AccountGroup.id=AccountName.accountGroupId AND AccountGroup.accountClassId!=1

                    '.$varWhereClause;
            
            $this->get_records($arrOptions['startLimit'], $query);

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_groups ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Account Group',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountGroupId'])?$arrFilterSelected['accountGroupId']:'');
            $arrFilters[]  =   array('title'=>'Account Group','type'=>'dropdown','options'=>array('name'=>'filters[accountGroupId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $arrSelectOptions     =$this->common_model->findAll('SELECT AN.id,AN.ledgerName name FROM account_name AN INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1 ORDER BY AN.ledgerName ASC');
            $arrSelectOptions           =   $this->selected_input_options('Ledger/Account Name',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountNameId'])?$arrFilterSelected['accountNameId']:'');
            $arrFilters[]  =   array('title'=>'Ledger/Account Name','type'=>'dropdown','options'=>array('name'=>'filters[accountNameId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $selValue =  html_escape(!empty($arrFilterSelected['voucherNo'])?$arrFilterSelected['voucherNo']:'');
            $arrFilters[]  =   array('title'=>'Voucher No.','type'=>'input','options'=>array('name'=>'filters[voucherNo]','value'=>$selValue));

            $selValue =  html_escape(!empty($arrFilterSelected['voucherDate'])?$arrFilterSelected['voucherDate']:'');
            $arrFilters[]  =   array('title'=>'Voucher Date','type'=>'date','options'=>array('name'=>'filters[voucherDate]','id'=>'filterLectureEndDate','value'=>$selValue));
            
            $this->data['arrOptions']   =   $arrOptions;
            $this->data['arrFilters']   =   $arrFilters;
            $this->data['view_file_path']=$this->uri->segments[1].'/voucher_listing';  
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

        }

        public function edit_receipt_voucher($id){
            $query='SELECT AV.* ,AN.accountType,Student.srId,AN.accountGroupId
                    FROM account_vouchers AV
                    INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.voucherId='.$id.' AND AV.studentFeeMapId IS NULL AND AV.transportStudentFeeMapId IS NULL  AND AV.voucherType=\'Receipt\'
                    INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                    LEFT JOIN students Student ON Student.id=AV.studentId

                    ';
            $this->data['query']=$query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }       

            $query='SELECT AV.voucherId
                    FROM account_vouchers AV
                    INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.entryIdentity=\''.$this->data['arrRecord']['entryIdentity'].'\' AND AV.voucherType=\'Receipt\'
                    INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId=1
                    ';
            $this->data['query']=$query;//die;
            $this->data['secondArrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['secondArrRecord']) || count($this->data['secondArrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $arrOptions=array('to'=>'Debit', 'from'=>'Credit', 'id'=>$id, 'secondId'=>$this->data['secondArrRecord']['voucherId']);
            $this->data['view_file_path']=$this->uri->segments[1].'/receipt_voucher'; 
            $this->receipt_payment_voucher($arrOptions);
        }
        public function view_receipt_voucher($id){
            $arrOptions=array('to'=>'Debit','from'=>'Credit','id'=>$id, 'voucherType'=>'Receipt');
            $this->view_payment_receipt_voucher($arrOptions); 
        }

        public function edit_payment_voucher($id){
            $query='SELECT AV.* ,AN.accountType,Student.srId,AN.accountGroupId
                    FROM account_vouchers AV
                    INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.voucherId='.$id.' AND AV.studentFeeMapId IS NULL AND AV.transportStudentFeeMapId IS NULL AND AV.voucherType=\'Payment\'
                    INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                    LEFT JOIN students Student ON Student.id=AV.studentId
                    ';
            $this->data['query']=$query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);


            

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $query='SELECT AV.voucherId
                    FROM account_vouchers AV
                    INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.entryIdentity=\''.$this->data['arrRecord']['entryIdentity'].'\' AND AV.voucherType=\'Payment\'
                    INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId=1
                    ';
            $this->data['query']=$query;//die;
            $this->data['secondArrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['secondArrRecord']) || count($this->data['secondArrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $arrOptions=array('to'=>'Credit', 'from'=>'Debit', 'id'=>$id, 'secondId'=>$this->data['secondArrRecord']['voucherId']);
            $this->data['view_file_path']=$this->uri->segments[1].'/receipt_voucher'; 
            $this->receipt_payment_voucher($arrOptions);
        }

        public function view_payment_voucher($id){
            $arrOptions=array('to'=>'Credit','from'=>'Debit','id'=>$id, 'voucherType'=>'Payment');
            $this->view_payment_receipt_voucher($arrOptions);
        }

        private function view_payment_receipt_voucher($arrOptions){
            $query='SELECT AV.* ,AN.accountType,Student.srId,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') ledgerName
                    FROM account_vouchers AV
                    INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.voucherId='.$arrOptions['id'].' AND AV.studentFeeMapId IS NULL AND AV.transportStudentFeeMapId IS NULL AND AV.voucherType=\''.$arrOptions['voucherType'].'\'
                    INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                    LEFT JOIN students Student ON Student.id=AV.studentId
                    LEFT JOIN staffs Staff ON Staff.id=AV.staffId
                    ';

            $this->data['query']=$query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }  


            $printDiv=0;
            if($this->input->get('printInput',TRUE)){
                $printDiv=$this->input->get('printInput',TRUE);
            }
            $this->data['printDiv']=$printDiv;
            $this->data['arrOptions']=$arrOptions;
            $this->data['view_file_path']=$this->uri->segments[1].'/view_payment_receipt_voucher';  
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function student_other_fee(){
            $arrOptions=array('to'=>'Debit', 'from'=>'Credit','isStudentOtherFee'=>1);
            $this->data['view_file_path']=$this->uri->segments[1].'/receipt_voucher'; 
            $this->receipt_payment_voucher($arrOptions);
        }
        public function receipt_voucher(){
            $arrOptions=array('to'=>'Debit', 'from'=>'Credit');
            $this->receipt_payment_voucher($arrOptions);
            
        }

        public function payment_voucher(){
            $arrOptions=array('to'=>'Credit', 'from'=>'Debit');
            $this->data['view_file_path']=$this->uri->segments[1].'/receipt_voucher'; 
            $this->receipt_payment_voucher($arrOptions);
        }

        private function receipt_payment_voucher($arrOptions){
            $this->data['arrJs'][]='js/jquery-ui';
            $this->data['arrCss'][]='css/jquery-ui';
            $arrMessages=array();      
            $hasError=true;  
            if($this->input->post('submit',TRUE))
            {
                $this->load->model('account_model');
                $this->form_validation->set_rules('voucherDate', 'Voucher Date','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('paymentModeId', $arrOptions['to'],'required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('accountType', $arrOptions['from'],'required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('accountNameId', 'Ledger/Account Name','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('amount', 'Amount','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');

                $this->data['Data']['voucherDate'] =   $this->input->post('voucherDate',TRUE);
                $this->data['Data']['paymentModeId'] =   $this->input->post('paymentModeId',TRUE);
                $this->data['Data']['accountNameId'] =   $this->input->post('accountNameId',TRUE);
                $this->data['Data']['accountGroupId'] =   $this->input->post('accountGroupId',TRUE);
                $this->data['Data']['accountType'] =   $this->input->post('accountType',TRUE);
                $this->data['Data']['amount'] =   $this->input->post('amount',TRUE);
                

                if($this->data['Data']['paymentModeId']=='2' || $this->data['Data']['paymentModeId']=='3'){
                    $this->data['Data']['bankAccountId'] =   $this->input->post('bankAccountId',TRUE);
                    $this->data['Data']['chequeNo'] =   $this->input->post('chequeNo',TRUE);
                    $this->data['Data']['chequeDated'] =   $this->input->post('chequeDated',TRUE);

                    $this->form_validation->set_rules('bankAccountId', 'Bank A/c','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeNo', 'Cheque/Draft No.','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDated', 'Cheque/Draft Date','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                }else{
                    $this->data['Data']['bankAccountId'] =   0;
                    $this->data['Data']['chequeNo'] =   '';
                    $this->data['Data']['chequeDated'] =   '0000-00-00';
                }
                if($this->data['Data']['paymentModeId']=='3'){
                    $this->data['Data']['draftPayableAt'] =   $this->input->post('draftPayableAt',TRUE);
                    $this->form_validation->set_rules('draftPayableAt', 'Draft Payable At','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                }else{
                    $this->data['Data']['draftPayableAt'] =   '';
                }

                if($this->data['Data']['accountType']=='1'){
                    $this->data['Data']['srId'] =   $this->input->post('srId',TRUE);
                    $this->form_validation->set_rules('srId', 'S.R. Id','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                }else if($this->data['Data']['accountType']=='2'){
                    $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                    $this->form_validation->set_rules('staffId', 'Staff Id','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                }

                $this->data['Data']['transactionMemo'] =   $this->input->post('transactionMemo',TRUE);
                //echo '<pre>';print_r($this->data['arrRecord']);
                if(!empty($this->data['arrRecord']['voucherId'])){
                    $this->data['Data']['voucherId']=$this->data['arrRecord']['voucherId']; 
                    //$this->data['Data']['entryIdentity']=$this->data['arrRecord']['entryIdentity'];                    
                }
                $this->data['arrRecord']=$this->data['Data'];
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();

                    //check valid account id
                
                    if($this->data['Data']['accountType']=='1'){
                        $query="SELECT * FROM students WHERE srId='".$this->data['Data']['srId']."'";
                        $arrData=$this->common_model->get_row_record($query);
                        if(!empty($arrData)){
                            unset($this->data['Data']['srId']);
                            $this->data['Data']['staffId']=0;
                            $this->data['Data']['studentId']=$arrData['id'];
                            $this->data['Data']['classId']=$arrData['classId'];
                            $this->data['Data']['sectionId']=$arrData['sectionId'];
                        }else{
                            $arrErrors[]='Student does not exist';
                        }
                    }else if($this->data['Data']['accountType']=='2'){
                        $query="SELECT * FROM staffs WHERE id='".$this->data['Data']['staffId']."'";
                        $arrData=$this->common_model->get_row_record($query);
                        if(empty($arrData)){
                            $arrErrors[]='Staff does not exist';
                        }else{
                            $this->data['Data']['studentId']=0;
                        }
                    }else{
                        $this->data['Data']['staffId']=0;
                        $this->data['Data']['studentId']=0;
                    }

                    if(count($arrErrors)==0){
                        unset($this->data['Data']['accountType']);
                        unset($this->data['Data']['accountGroupId']);
                        $this->data['Data']['createdBy']=$this->userId;
                        $this->data['Data']['paymentMonth']=date('m',strtotime($this->data['Data']['voucherDate'])); 
                        $this->data['Data']['paymentYear']=date('Y',strtotime($this->data['Data']['voucherDate'])); 
                        //echo '<pre>';print_r($this->data['Data']);die;
                        $this->account_model->save_payment_receipt_voucher($this->data['Data'], $arrOptions);
                        if(!empty($this->data['arrRecord']['voucherId'])){
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('voucherUpdated');
                        }else{
                            unset($this->data['arrRecord']);
                            $hasError=false; 
                            $arrMessages[]     =$this->lang->line('voucherCreated');
                        }
                    }else{
                        //$this->data['message']     =implode('<br/>', $arrErrors);
                        $arrMessages=$arrErrors;
                    }
                    
                    

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
                
                
                
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

            $accountNameId=0;$bankAccountId=0;$paymentModeId=0;$accountType=0;
            if(!empty($this->data['arrRecord']['voucherId'])){
                $accountNameId=empty($this->data['arrRecord']['accountNameId'])?0:$this->data['arrRecord']['accountNameId'];  
                $bankAccountId=empty($this->data['arrRecord']['bankAccountId'])?0:$this->data['arrRecord']['bankAccountId']; 
                $paymentModeId=$this->data['arrRecord']['paymentModeId']; 
                $accountType=$this->data['arrRecord']['accountType'];       
            }

            $varWhereAccountName='';
            if(!empty($arrOptions['isStudentOtherFee'])){
                $varWhereAccountName=' AND AN.accountType=\'1\'';
                $this->data['arrRecord']['accountType']='1';
                $this->data['arrRecord']['accountGroupId']='all';
            }

            $this->data['arrOptions']=$arrOptions;

            $this->data['arrAccountGroup']     =$this->common_model->findAll('SELECT * FROM account_groups WHERE accountClassId!=1 ORDER BY flow,name');

            $this->data['arrAccountName']     =   $this->common_model->findAll('SELECT AN.id,AN.ledgerName,AN.accountType, AN.accountGroupId, AG.parentGroupId  FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount!=\'1\' WHERE (AN.isActive=\'1\' OR AN.id='.$accountNameId.')'.$varWhereAccountName.' ORDER BY AN.ledgerName ASC');
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE (isActive=\'1\' OR id='.$bankAccountId.')');
            $this->data['arrPaymentMode']     =$this->common_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\' OR id='.$paymentModeId);
            $this->data['arrAccountType']     =$this->common_model->findAll('SELECT id,name FROM account_types WHERE isActive=\'1\' OR id='.$accountType.' ORDER BY flow ASC');
            

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function day_book($start_limit=0){
            $this->load->helper('date');
            $arrFilterSelected=array();
            
            $varWhereClause='';
            $printDayBook=0;
            $arrConditions  =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                

                if(!empty($arrFilterSelected['printDayBook']))
                    $printDayBook=1;

                if(!empty($arrFilterSelected['accountGroupId'])){
                    $arrAccountGroupId=array();
                    foreach($arrFilterSelected['accountGroupId'] as $aNameId){
                        if(!empty($aNameId)){
                            $arrAccountGroupId[]=$aNameId;
                        }

                    }
                    if(count($arrAccountGroupId))
                        $arrConditions[]    =   'AG.id IN ('.implode(',',$arrAccountGroupId).')';
                }
                
                if(!empty($arrFilterSelected['accountNameId'])){
                    $arrAccountNameId=array();
                    foreach($arrFilterSelected['accountNameId'] as $aNameId){
                        if(!empty($aNameId)){
                            $arrAccountNameId[]=$aNameId;
                        }

                    }
                    if(count($arrAccountNameId))
                        $arrConditions[]    =   'AV.accountNameId IN ('.implode(',',$arrAccountNameId).')';
                }
                    
               
                if(!empty($arrFilterSelected['startDate']))
                    $arrConditions[]    =   'AV.voucherDate>=\''.$arrFilterSelected['startDate'].'\'';

                if(!empty($arrFilterSelected['endDate']))
                    $arrConditions[]    =   'AV.voucherDate<=\''.$arrFilterSelected['endDate'].'\'';

               
            }
            $arrConditions[]='AV.voucherType IN (\'Payment\',\'Receipt\')';
            if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            //echo '<pre>';print_r($arrFilterSelected);
            $query='SELECT AV.voucherDate,SUM(IF(AV.flowType=1 AND AV.paymentStatus=1, AV.amount, 0)) debitAmount,
                        SUM(IF(AV.flowType=2 AND AV.paymentStatus=1, AV.amount, 0)) creditAmount,AN.ledgerName,
                        unix_timestamp(AV.voucherDate) voucherDateTimeStamp
                        FROM 
                        account_vouchers AV
                        INNER JOIN account_name AN ON AN.id=AV.accountNameId
                        INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                       '.$varWhereClause.' GROUP BY AV.voucherDate DESC
                    ';
            if(empty($printDayBook)){
               $this->get_records($start_limit, $query); 
            }else{
                $this->data['doNotPrintOnLoad']   =   1;
                $this->data['arrAccountDateData']=$this->common_model->findAll($query);

            }        
            




            $selValue =  html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','value'=>$selValue));
            
            $selValue =  html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','value'=>$selValue));
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_groups WHERE accountClassId!=1 ORDER BY name');
            $arrSelectOptions           =   $this->selected_input_options('Account Group',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountGroupId'])?$arrFilterSelected['accountGroupId']:'');
            $arrFilters[]  =   array('title'=>'Account Group','type'=>'multiselect','options'=>array('name'=>'filters[accountGroupId][]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $arrSelectOptions     =   $this->common_model->findAll('SELECT AN.id,AN.ledgerName name FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 ORDER BY AN.ledgerName');
            $arrSelectOptions           =   $this->selected_input_options('Ledger/Ledger/Account Name',$arrSelectOptions);
            $selValue =  html_escape(!empty($arrFilterSelected['accountNameId'])?$arrFilterSelected['accountNameId']:'');
            $arrFilters[]  =   array('title'=>'Ledger/Ledger/Account Name','type'=>'multiselect','options'=>array('name'=>'filters[accountNameId][]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['arrFilterSelected']   =   $arrFilterSelected;
            $this->data['date_string']   =   '%d-%m-%Y (%D)';

            $this->data['arrClasses']     =$this->common_model->findAll('SELECT id ,name FROM classes');
            $this->data['arrClasseSections']     =$this->common_model->findAll('SELECT id ,name FROM class_sections');
            
            $this->data['arrFeeHeads']     =$this->common_model->findAll('SELECT id ,name FROM fee_head');
            $this->data['arrPickUpPoint']     =$this->common_model->findAll('SELECT id,name FROM transport_pick_up_point');
            $this->data['arrVehicle']     =$this->common_model->findAll('SELECT id ,name FROM transport_vehicles');
            $this->data['arrRoute']     =$this->common_model->findAll('SELECT id, name FROM transport_route');
            $this->data['arrPickUpPointInterval']     =$this->common_model->findAll('SELECT id ,name FROM transport_pick_up_point_interval');
            if(empty($printDayBook)){
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }else{
                $this->load->view($this->uri->segments[1].'/day_book_print' ,$this->data);
            }          
        
        }

        function monthly_report(){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $arrConditions  =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                
                if(!empty($arrFilterSelected['academicYearId'])){
                    $query='SELECT * FROM acedemic_years AY WHERE AY.id='.$arrFilterSelected['academicYearId'];
                    $arrData=$this->common_model->get_row_record($query);
                    if(!empty($arrData)){
                        $query='SELECT 
                        SUM(IF(AV.paymentStatus=1 AND AV.flowType=1, AV.amount, 0)) debitAmount,
                        SUM(IF(AV.paymentStatus=1 AND AV.flowType=2, AV.amount, 0)) creditAmount,AV.paymentMonth
                        ,AV.voucherDate
                        FROM 
                        account_vouchers AV

                        INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.paymentStatus=1  AND (AV.voucherDate BETWEEN \''.$arrData['startDate'].'\' AND \''.$arrData['endDate'].'\')
                        INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                       
                        GROUP BY AV.voucherDate
                        ';

                        $arrMonthlyVoucherData=$this->common_model->findAll($query);
                        
                        $this->_create_graph_data_for_monthly_report($arrMonthlyVoucherData);
                        
                        $this->data['arrJs'][]='js/highcharts/highcharts';
                        $this->data['arrJs'][]='js/highcharts/modules/data';
                        $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 
                    }
                    
                }
                
            }
           
            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM acedemic_years');
            $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
             

            $this->data['arrFilters']   =   $arrFilters;
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _create_graph_data_for_monthly_report($arrMonthlyVoucherData){
            $arrMonth   =   array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun'
                                    ,'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
                                    );
            $arrMonthlyVoucherGraphData=array();
            $arrCategory=array(); $arrExpense=$arrIncome=array();
            if(!empty($arrMonthlyVoucherData)){
                for($i=0; $i<count($arrMonthlyVoucherData); $i++){
                    $arrayIndex=0;
                    if(strlen($arrMonthlyVoucherData[$i]['paymentMonth'])==1){
                        $arrMonthlyVoucherData[$i]['paymentMonth']='0'.$arrMonthlyVoucherData[$i]['paymentMonth'];
                    }
                    $arrMonthName=$arrMonth[$arrMonthlyVoucherData[$i]['paymentMonth']];
                    if(!in_array($arrMonthName, $arrCategory)){
                        $arrayIndex=count($arrCategory);
                        $arrCategory[]=$arrMonth[$arrMonthlyVoucherData[$i]['paymentMonth']];
                        $arrIncome[]=$arrMonthlyVoucherData[$i]['creditAmount'];
                        $arrExpense[]=$arrMonthlyVoucherData[$i]['debitAmount'];
                    }else{
                       $arrayIndex=array_search($arrMonthName, $arrCategory);
                       $arrIncome[$arrayIndex] +=$arrMonthlyVoucherData[$i]['creditAmount'];
                       $arrExpense[$arrayIndex] +=$arrMonthlyVoucherData[$i]['debitAmount'];
                    }
                    
                    
                }
            }
            $arrMonthlyVoucherGraphData['arrCategory']=$arrCategory;
            $arrMonthlyVoucherGraphData['arrIncome']=$arrIncome;
            $arrMonthlyVoucherGraphData['arrExpense']=$arrExpense;
            //echo '<pre>';print_r($arrMonthlyVoucherGraphData);
            $this->data['arrMonthlyVoucherGraphData']   =   $arrMonthlyVoucherGraphData;

        }

        public function journal_entry_listing($start_limit=0){

            $arrFilterSelected  =   array();
            $varWhereClause='';
            $arrFilters =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['accountNameId'])){
                    $arrConditions[]    =   'AV.accountNameId='.$arrFilterSelected['accountNameId'];
                }

                if(!empty($arrFilterSelected['accountGroupId'])){
                    $arrConditions[]    =   '(AN.accountGroupId='.$arrFilterSelected['accountGroupId'].' OR AG.parentGroupId='.$arrFilterSelected['accountGroupId'].')';
                }

                if(!empty($arrFilterSelected['voucherNo']))
                    $arrConditions[]    =   'AV.voucherNo LIKE \'%'.$arrFilterSelected['voucherNo'].'%\'';
                if(!empty($arrFilterSelected['voucherDate']))
                    $arrConditions[]    =   'AV.voucherDate = \''.$arrFilterSelected['voucherDate'].'\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $query='SELECT AV.*,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') accountName FROM account_vouchers AV 
            INNER JOIN account_name AN ON AN.id=AV.accountNameId
            AND AV.voucherType=\'Journal\' 
            INNER JOIN account_groups AG ON AG.id=AN.accountGroupId 
            '.$varWhereClause.' GROUP BY AV.entryIdentity ORDER BY AV.voucherId DESC';
            $this->get_records($start_limit, $query);

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM account_groups ORDER BY flow');
            $arrSelectOptions           =   $this->selected_input_options('Account Group',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['accountGroupId'])?$arrFilterSelected['accountGroupId']:'');
            $arrFilters[]  =   array('title'=>'Account Group','type'=>'dropdown','options'=>array('name'=>'filters[accountGroupId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $arrSelectOptions     =$this->common_model->findAll('SELECT AN.id,AN.ledgerName name FROM account_name AN INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1 ORDER BY AN.ledgerName ASC');
            $arrSelectOptions           =   $this->selected_input_options('Ledger/Account Name',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['accountNameId'])?$arrFilterSelected['accountNameId']:'');
            $arrFilters[]  =   array('title'=>'Ledger/Account Name','type'=>'dropdown','options'=>array('name'=>'filters[accountNameId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $selValue = html_escape(!empty($arrFilterSelected['voucherNo'])?$arrFilterSelected['voucherNo']:'');
            $arrFilters[]  =   array('title'=>'Voucher No.','type'=>'input','options'=>array('name'=>'filters[voucherNo]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['voucherDate'])?$arrFilterSelected['voucherDate']:'');
            $arrFilters[]  =   array('title'=>'Voucher Date','type'=>'date','options'=>array('name'=>'filters[voucherDate]','id'=>'filterLectureEndDate','value'=>$selValue));
            
           
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function create_journal_entry(){
            $this->data['arrJs'][]='js/jquery-ui';
            $this->data['arrCss'][]='css/jquery-ui';
            $arrMessages=empty($this->data['arrMessage'])?array():$this->data['arrMessage'];      
            $hasError=empty($this->data['arrMessage'])?true:false;  
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('voucherDate', 'Voucher Date','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('accountNameId[]', 'Account','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('debit[]', 'Debit','decimal_numeric');
                $this->form_validation->set_rules('credit[]', 'Credit','decimal_numeric');
                $arrVoucherId=array();
                if(!empty($this->data['arrRecordData'])){
                    //edit voucher case
                    $arrVoucherId=$this->input->post('voucherId',TRUE);

                }
                $arrRecordData=array();    
                $voucherDate=$this->input->post('voucherDate',TRUE);
                $arrAccountName=$this->input->post('accountName',TRUE);
                $arrAccountNameId=$this->input->post('accountNameId',TRUE);
                $arrAccountDebit=$this->input->post('debit',TRUE);
                $arrAccountCredit=$this->input->post('credit',TRUE);
                $arrAccountMemo=$this->input->post('memo',TRUE);
                //echo '<pre>'; print_r($arrAccountNameId);
                $arrErrors=array();
                $emptyAccount=false;
                foreach($arrAccountNameId as $key=>$accountNameId){
                    if(empty($accountNameId)){
                        $emptyAccount=true;
                    }
                    $arrData=array('voucherDate'=>$voucherDate,'createdBy'=>$this->userId,'accountName'=>$arrAccountName[$key],'accountNameId'=>$arrAccountNameId[$key],'debit'=>sprintf('%.2f',$arrAccountDebit[$key]),'credit'=>sprintf('%.2f',$arrAccountCredit[$key]),'memo'=>$arrAccountMemo[$key]);
                    if(!empty($arrVoucherId[$key]) && in_array($arrVoucherId[$key] , $this->data['arrValidVoucherId'])){
                        $arrData['voucherId']=$arrVoucherId[$key];
                        $arrData['voucherNo']=$this->data['arrRecordData'][$key]['voucherNo'];
                        $arrData['entryIdentity']=$this->data['arrRecordData'][$key]['entryIdentity'];
                    }

                    $arrRecordData[]=$arrData;
                }
                //echo '<pre>';print_r($arrRecordData);die;
                if ($this->form_validation->run() != FALSE){
                    if(!empty($this->data['arrRecordData']) && count($this->data['arrRecordData'])!= count($arrVoucherId)){
                        $arrErrors[]='Invalid data has been posted';
                    }
                    if($emptyAccount){
                    $arrErrors[]='Please select account';
                    }else{
                        $arrUniqueAccount=array_unique($arrAccountNameId);
                        //print_r($arrAccountDebit);print_r($arrAccountCredit);print_r($arrAccountNameId);
                        if(count($arrUniqueAccount)!=count($arrAccountNameId)){
                            $arrErrors[]='Please select unique account';
                        }else{
                            $accountHasDebitCredit=false;$accountDontHasDebitCredit=false;
                            $debitTotal=0;$creditTotal=0;
                            foreach($arrAccountNameId as $key=>$accountNameId){

                                if(!empty($arrAccountDebit[$key]) && $arrAccountDebit[$key]>0 && !empty($arrAccountCredit[$key]) && $arrAccountCredit[$key]>0){
                                    $accountHasDebitCredit=true;
                                }

                                if(empty($arrAccountDebit[$key]) && empty($arrAccountCredit[$key])){
                                    $accountDontHasDebitCredit=true;
                                }
                            
                            
                                $debitTotal +=(!empty($arrAccountDebit[$key])?$arrAccountDebit[$key]:0);
                                $creditTotal +=(!empty($arrAccountCredit[$key])?$arrAccountCredit[$key]:0);
                            }
                            //print_r($arrAccountCredit);
                            //echo $creditTotal;
                            if($debitTotal!=$creditTotal){
                                $arrErrors[]='Mismatch Debit/Credit amount';
                            }

                            if($accountHasDebitCredit){
                                $arrErrors[]='Same account can not have Debit and Credit amount';
                            }

                            if($accountDontHasDebitCredit){
                                $arrErrors[]='Account must have Debit or Credit amount';
                            }
                        }
                    }

                    //account either have debit/credit amount
                    if(count($arrErrors)==0){
                        //create update journal entry
                        //$this->data['arrRecordData']=$arrRecordData;
                        $this->load->model('account_model');
                        $this->account_model->create_update_journal($arrRecordData);
                        if(empty($this->data['arrValidVoucherId'])){
                            $arrMessages[]     =$this->lang->line('voucherCreated');
                            $hasError=false;
                        }else{
                            redirect('/account/edit_journal_entry/'.$arrRecordData[0]['entryIdentity'].'/1');
                            
                        }
                            
                    }else{
                        $this->data['arrRecordData']=$arrRecordData;
                        $hasError=true;
                        //print_r($arrErrors);
                        $arrMessages     = $arrErrors;
                    }  
                }else{
                    $hasError=true;
                    $arrMessages=$this->form_validation->error_array();
                    $this->data['arrRecordData']=$arrRecordData;
                }
                

                
                

            }

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $accountNameId=0;
            $this->data['arrAccountName']     =   $this->common_model->findAll('SELECT AN.id value,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') label FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount!=\'1\' ORDER BY AN.ledgerName ASC');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_journal_entry($entityJournalEntry, $updated=0){

            $query='SELECT AV.*,if(AV.flowType=\'1\',AV.amount,0) debit,if(AV.flowType=\'2\',AV.amount,0) credit,AV.transactionMemo memo,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') accountName FROM account_vouchers AV 
            INNER JOIN account_name AN ON AN.id=AV.accountNameId
            INNER JOIN account_groups AG ON AG.id=AN.accountGroupId
            AND AV.voucherType=\'Journal\' AND AV.entryIdentity=\''.$entityJournalEntry.'\' ORDER BY AV.voucherId ASC';

            $this->data['query']=$query;
            $this->data['arrRecordData']=$this->common_model->findAll($this->data['query']);

            if(!is_array($this->data['arrRecordData']) || count($this->data['arrRecordData'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }  
            $this->data['arrValidVoucherId']=array();
            foreach($this->data['arrRecordData'] as $arrData){
                $this->data['arrValidVoucherId'][]=$arrData['voucherId'];
            }
            if(!empty($updated)){
                $this->data['arrMessage'][]     =$this->lang->line('voucherUpdated');
            }
            $this->data['view_file_path']=$this->uri->segments[1].'/create_journal_entry';
            $this->create_journal_entry();

        }

        public function view_journal_entry($entityJournalEntry){

            $query='SELECT AV.*,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') accountName FROM account_vouchers AV 
            INNER JOIN account_name AN ON AN.id=AV.accountNameId
            INNER JOIN account_groups AG ON AG.id=AN.accountGroupId
            AND AV.voucherType=\'Journal\' AND AV.entryIdentity=\''.$entityJournalEntry.'\'';

            $this->data['query']=$query;
            $this->data['arrRecordData']=$this->common_model->findAll($this->data['query']);

            if(!is_array($this->data['arrRecordData']) || count($this->data['arrRecordData'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }  

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

        }


        public function contra_entry_listing($start_limit=0){

            $arrFilterSelected  =   array();
            $varWhereClause='';
            $arrFilters =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['bankAccountId'])){
                    $arrConditions[]    =   'AV.bankAccountId='.$arrFilterSelected['bankAccountId'];
                }

                if(!empty($arrFilterSelected['voucherNo']))
                    $arrConditions[]    =   'AV.voucherNo LIKE \'%'.$arrFilterSelected['voucherNo'].'%\'';
                if(!empty($arrFilterSelected['voucherDate']))
                    $arrConditions[]    =   'AV.voucherDate = \''.$arrFilterSelected['voucherDate'].'\'';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }
            $query='SELECT AV.*,AN.ledgerName accountName FROM account_vouchers AV 
            INNER JOIN account_name AN ON AN.id=AV.accountNameId
            AND AV.voucherType=\'Contra\' 
            INNER JOIN account_groups AG ON AG.id=AN.accountGroupId 
            '.$varWhereClause.' GROUP BY AV.entryIdentity ORDER BY AV.voucherId DESC';
            $this->get_records($start_limit, $query);

          
            $arrSelectOptions     =   $this->common_model->findAll('SELECT id,CONCAT(name , \'(\', bankAccountNumber, \')\') name FROM account_bank_accounts');            
            $arrSelectOptions           =   $this->selected_input_options('Bank Account',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['bankAccountId'])?$arrFilterSelected['bankAccountId']:'');
            $arrFilters[]  =   array('title'=>'Bank Account','type'=>'dropdown','options'=>array('name'=>'filters[bankAccountId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $selValue = html_escape(!empty($arrFilterSelected['voucherNo'])?$arrFilterSelected['voucherNo']:'');
            $arrFilters[]  =   array('title'=>'Voucher No.','type'=>'input','options'=>array('name'=>'filters[voucherNo]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['voucherDate'])?$arrFilterSelected['voucherDate']:'');
            $arrFilters[]  =   array('title'=>'Voucher Date','type'=>'date','options'=>array('name'=>'filters[voucherDate]','id'=>'filterLectureEndDate','value'=>$selValue));
           
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function create_contra_entry(){
            $arrMessages=array();      
            $hasError=true;  
            if($this->input->post('submit',TRUE))
            {
                $this->load->model('account_model');
                $this->form_validation->set_rules('voucherDate', 'Voucher Date','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('debitPaymentModeId', 'Debit','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('creditPaymentModeId', 'Credit','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');

                $this->data['Data']['voucherDate'] =   $this->input->post('voucherDate',TRUE);
                $this->data['Data']['debitPaymentModeId'] =   $this->input->post('debitPaymentModeId',TRUE);
                $this->data['Data']['creditPaymentModeId'] =   $this->input->post('creditPaymentModeId',TRUE);
                
                $this->data['Data']['amount'] =   $this->input->post('amount',TRUE);
                if($this->data['Data']['debitPaymentModeId']=='2' || $this->data['Data']['debitPaymentModeId']=='3'){
                    $this->data['Data']['debitBankAccountId'] =   $this->input->post('debitBankAccountId',TRUE);
                    $this->form_validation->set_rules('debitBankAccountId', 'Debit Bank A/c','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                    
                }else{
                    $this->data['Data']['debitBankAccountId'] =   0;
                }

                if($this->data['Data']['creditPaymentModeId']=='2' || $this->data['Data']['creditPaymentModeId']=='3'){
                    $this->data['Data']['creditBankAccountId'] =   $this->input->post('creditBankAccountId',TRUE);
                    $this->data['Data']['chequeNo'] =   $this->input->post('chequeNo',TRUE);
                    $this->data['Data']['chequeDated'] =   $this->input->post('chequeDated',TRUE);
                    $this->data['Data']['draftPayableAt'] =   $this->input->post('draftPayableAt',TRUE);

                    $this->form_validation->set_rules('creditBankAccountId', 'Credit Bank A/c','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeNo', 'Cheque/Draft No.','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDated', 'Cheque/Draft Date','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                }else{
                    $this->data['Data']['creditBankAccountId'] =   0;
                    $this->data['Data']['chequeNo'] =   '';
                    //$this->data['Data']['chequeDated'] =   '';
                    $this->data['Data']['draftPayableAt'] =   '';
                }
                $this->form_validation->set_rules('amount', 'Amount','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');
                $this->data['Data']['amount'] =   $this->input->post('amount',TRUE);
                
                $this->data['Data']['transactionMemo'] =   $this->input->post('transactionMemo',TRUE);
                //echo '<pre>';print_r($this->data['arrRecord']);
                if(!empty($this->data['arrRecord']['entryIdentity'])){
                    //$this->data['Data']['voucherId']=$this->data['arrRecord']['voucherId']; 
                    $this->data['Data']['entryIdentity']=$this->data['arrRecord']['entryIdentity'];                    
                }else{
                    $this->data['arrRecord']=$this->data['Data'];
                }
                
                if ($this->form_validation->run() != FALSE)
                {
                    $arrErrors=array();
                    if($this->data['Data']['debitPaymentModeId']=='1' && $this->data['Data']['creditPaymentModeId']=='1'){
                        $arrErrors[]='Debit/Credit mode should be different';
                    }else if($this->data['Data']['debitPaymentModeId']=='2' && $this->data['Data']['creditPaymentModeId']=='2' && $this->data['Data']['debitBankAccountId']==$this->data['Data']['creditBankAccountId']){
                        $arrErrors[]='Debit/Credit mode should be different';
                    }
                    if(count($arrErrors)==0){
                        $this->data['Data']['createdBy']=$this->userId;
                        $this->data['Data']['paymentMonth']=date('m',strtotime($this->data['Data']['voucherDate'])); 
                        $this->data['Data']['paymentYear']=date('Y',strtotime($this->data['Data']['voucherDate'])); 
                        //echo '<pre>';print_r($this->data['Data']);die;
                        $this->load->model('account_model');
                        $this->account_model->save_contra_voucher($this->data['Data']);
                        if(!empty($this->data['arrRecord']['entryIdentity'])){
                            $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                            $arrMessages[]     =$this->lang->line('voucherUpdated');$hasError=false;  
                        }else{
                            unset($this->data['arrRecord']);
                            $arrMessages[]     =$this->lang->line('voucherCreated');$hasError=false; 
                        }
                    }else{
                        //$this->data['message']     =implode('<br/>', $arrErrors);

                        $arrMessages=$arrErrors;
                        $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                    }
                    
                        

                }else{
                    $arrMessages=$this->form_validation->error_array();
                    $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                }

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE (isActive=\'1\')');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function edit_contra_entry($entryIdentity){
            $query='SELECT AV.* FROM account_vouchers AV 
                    WHERE AV.voucherType=\'Contra\' 
                        AND AV.entryIdentity=\''.$entryIdentity.'\' 
                        ORDER BY AV.flowType ASC';

            $this->data['query']=$query;
            $this->data['arrRecordData']=$this->common_model->findAll($this->data['query']);

            if(!is_array($this->data['arrRecordData']) || count($this->data['arrRecordData'])<2)
            {
                redirect(SITE_REDIRECT_LOGGED);
            } 

            //echo '<pre>';print_r($this->data['arrRecordData']);
            $arrContraEntryData=$this->data['arrRecordData'][0];
            $arrContraEntryData['debitPaymentModeId']=$arrContraEntryData['paymentModeId'];
            $arrContraEntryData['debitBankAccountId']=$arrContraEntryData['bankAccountId'];

            $arrContraEntryData['creditPaymentModeId']=$this->data['arrRecordData'][1]['paymentModeId'];
            $arrContraEntryData['creditBankAccountId']=$this->data['arrRecordData'][1]['bankAccountId'];
            $this->data['arrRecord']=$arrContraEntryData;
            $this->data['view_file_path']=$this->uri->segments[1].'/create_contra_entry';
            $this->create_contra_entry();
        }

        public function view_contra_entry($entryIdentity){
            $query='SELECT AV.*, CONCAT(BAD.name , \'(\', BAD.bankAccountNumber, \')\') bankName FROM account_vouchers AV 
                    LEFT JOIN account_bank_accounts BAD ON BAD.id=AV.bankAccountId
                    WHERE AV.voucherType=\'Contra\' 
                        AND AV.entryIdentity=\''.$entryIdentity.'\' 
                        ORDER BY AV.flowType ASC';

            $this->data['query']=$query;
            $this->data['arrRecordData']=$this->common_model->findAll($this->data['query']);

            if(!is_array($this->data['arrRecordData']) || count($this->data['arrRecordData'])<2)
            {
                redirect(SITE_REDIRECT_LOGGED);
            } 

            //echo '<pre>';print_r($this->data['arrRecordData']);
            $arrContraEntryData=$this->data['arrRecordData'][0];
            $arrContraEntryData['debitPaymentModeId']=$arrContraEntryData['paymentModeId'];
            $arrContraEntryData['debitBankName']=$arrContraEntryData['bankName'];

            $arrContraEntryData['creditPaymentModeId']=$this->data['arrRecordData'][1]['paymentModeId'];
            $arrContraEntryData['creditBankName']=$this->data['arrRecordData'][1]['bankName'];
            $this->data['arrRecord']=$arrContraEntryData;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}

/* End of file account.php */
/* Location: ./application/controllers/account.php */