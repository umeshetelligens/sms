<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Common extends MY_Controller {

	/**
	 * Common controller.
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

        public function logged_in_as(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;  
            if($this->userId==1){
                if($this->input->post('submit',TRUE))
                {
                        $userType=$this->input->post('userType',TRUE);
                        if($userType=='1')
                            $this->form_validation->set_rules('userId', 'Staff Id','required|alpha_numeric|strip_tags');
                        else if($userType=='2')
                            $this->form_validation->set_rules('userId', 'Student Id','required|alpha_numeric|strip_tags');
                        else if($userType=='3')
                            $this->form_validation->set_rules('userId', 'Parent Id','required|alpha_numeric|strip_tags');

                        if ($this->form_validation->run() != FALSE)
                        {
                            $arrUserTypeTable=array(1=>'staffs',2=>'students',3=>'parents');
                            $userId=$this->input->post('userId',TRUE);
                            $query='SELECT * FROM '.$arrUserTypeTable[$userType].' WHERE id='.$userId;
                            $arrData=$this->common_model->findAll($query);
                            if(!empty($arrData)){
                                $arrData=$arrData[0];
                                $arrData['userType']=$userType;
                                $this->write_session($arrData);
                                redirect('/');
                            }else{
                                $arrMessages[]='No record found';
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

        public function change_theme(){
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                    $this->form_validation->set_rules('theme', 'Theme','required|alpha_numeric|strip_tags');
                    
                    if ($this->form_validation->run() != FALSE)
                    {
                        $theme=$this->input->post('theme',TRUE);
                        $theme=strtolower($theme);
                        if(in_array($theme, array('default','theme_gen'))){
                            $this->session->set_userdata('theme', $theme);
                            redirect('/');
                        }else{
                            $arrMessages[]='Invalid theme';
                        }
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
                    

            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function get_pickup_point_vehicle($pickUpPointId){
			
            $this->load->model('common_model');
			
            $query = 'SELECT perMonthCharges FROM transport_pick_up_point where id = '.$pickUpPointId.;
			
            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
			echo json_encode ($this->data);

			return ('json',$this->data);

        }

        function get_transport_fee_day_book_head_detail($acedemicYearId, $dayBookStrDateTime, $vehicleId=0, $routeId=0, $pickUpPointId=0, $pickUpPointIntervalId=0){
            $this->load->model('common_model');
            $paymentReceivedDate=date('Y-m-d', $dayBookStrDateTime);
            $acedemicYearQuery='AcedemicYear.id='.$acedemicYearId;
            $filterString  =   $this->input->get('filterString',TRUE);
            $arrFilterSelected=json_decode($filterString, TRUE);
            $varWhereClause='';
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

            $groupByClause='';
            $extraInnerJoin='';$fields='';
            if($vehicleId==0){
                $groupByClause=' GROUP BY TPPPI.vehicleId';
                $extraInnerJoin=' INNER JOIN transport_vehicles TV ON TV.id=TPPPI.vehicleId ';
                $fields=',TV.id vehicleId, TV.name vehicleName';
            }else if($routeId==0){
                $groupByClause=' GROUP BY TPPPI.routeId';
                $extraInnerJoin=' INNER JOIN transport_route TR ON TR.id=TPPPI.routeId AND TPPPI.vehicleId='.$vehicleId;
                $fields=',TR.id routeId, TR.name routeName';
            }else if($pickUpPointId==0){
                $groupByClause=' GROUP BY TPPPI.pickUpPointId';
                $extraInnerJoin=' INNER JOIN transport_pick_up_point TPP ON TPP.id=TPPPI.pickUpPointId AND TPPPI.routeId='.$routeId.' AND TPPPI.vehicleId='.$vehicleId;
                $fields=',TPP.id pickUpPointId, TPP.name pickUpPointName';
            }else if($pickUpPointIntervalId==0){
                $groupByClause=' GROUP BY TPPPI.pickUpPointIntervalId';
                $extraInnerJoin=' INNER JOIN transport_pick_up_point_interval TPPI ON TPPI.id=TPPPI.pickUpPointIntervalId AND TPPPI.pickUpPointId='.$pickUpPointId.' AND TPPPI.routeId='.$routeId.' AND TPPPI.vehicleId='.$vehicleId;
                $fields=',TPPI.id pickUpPointIntervalId, TPPI.name headName';
            }else{
                $extraInnerJoin=' INNER JOIN students Student ON Student.id=TP.passangerId AND TP.passangerType=\'0\'  AND TPPPI.pickUpPointId='.$pickUpPointId.' AND TPPPI.routeId='.$routeId.' AND TPPPI.vehicleId='.$vehicleId.' AND TPPPI.pickUpPointIntervalId='.$pickUpPointIntervalId;
                $fields=',Student.srId,Student.firstName,Student.middleName,Student.lastName';
            }
             $query='SELECT 
                     SUM(StudentFeeMap.paidAmount) receiveAmount '.$fields.'
                    FROM 
                    transport_passangers TP
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=TP.academicYearId AND '.$acedemicYearQuery.'
                    INNER JOIN  transport_passenger_pp_interval TPPPI ON TP.id=TPPPI.transportPassengerId  
                    '.$extraInnerJoin.'
                    INNER JOIN transport_student_fee_map StudentFeeMap ON StudentFeeMap.trasnportPassengerPPIntervalId=TPPPI.id
                    INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.paymentStatus=\'1\' AND StudentFee.paymentReceivedDate=\''.$paymentReceivedDate.'\'
                    
                    '.$varWhereClause.$groupByClause;

            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
            $this->load->view('json',$this->data);
        }

        function get_fee_day_book_head_detail($acedemicYearId, $dayBookStrDateTime, $feeHeadId=0){
            $this->load->model('common_model');
            $paymentReceivedDate=date('Y-m-d', $dayBookStrDateTime);
            $acedemicYearQuery='AcedemicYear.id='.$acedemicYearId;
            $filterString  =   $this->input->get('filterString',TRUE);
            $arrFilterSelected=json_decode($filterString, TRUE);
            $varWhereClause='';
            $arrConditions  =   array();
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


            if($feeHeadId==0){
                $query='SELECT FeeHead.name feeHead, FeeHead.id feeHeadId,
                    SUM(StudentFeeMap.paidAmount) receiveAmount
                    FROM fees Fee
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId AND '.$acedemicYearQuery.'
                    INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId  
                    INNER JOIN student_fee_map StudentFeeMap ON StudentFeeMap.feeId=Fee.id
                    INNER JOIN students Student ON Student.id=StudentFeeMap.studentId
                    INNER JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.paymentStatus=\'1\' AND StudentFee.paymentReceivedDate=\''.$paymentReceivedDate.'\'
                    '.$varWhereClause.' GROUP BY FeeHead.id';
                }else{
                    $query='SELECT Student.srId,Student.firstName,Student.middleName,Student.lastName,
                        StudentFeeMap.paidAmount receiveAmount
                    FROM fees Fee
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId AND '.$acedemicYearQuery.'
                    INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId AND FeeHead.id='.$feeHeadId.'
                    INNER JOIN student_fee_map StudentFeeMap ON StudentFeeMap.feeId=Fee.id
                    INNER JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.paymentStatus=\'1\' AND StudentFee.paymentReceivedDate=\''.$paymentReceivedDate.'\'
                    INNER JOIN students Student ON StudentFeeMap.studentId=Student.id
                    '.$varWhereClause;
                }
            

            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
            $this->load->view('json',$this->data);
        }

        public function generate_transport_fees_voucher_entry(){
            if($this->userId==1){
                //we should store transportStudentFeeMapId as one transportStudentFeeId have multiple transportStudentFeeMapId with different account name
                //we should stop fee updates:Deepesh
                $this->_generate_transport_fees_vouchers();
                die;
            }else{
                die;
            }
        }

        public function generate_fees_voucher_entry(){
            if($this->userId==1){
                //we should stop fee updates:Deepesh
                //we should store studentFeeMapId as one studentFeeId have multiple studentFeeMapId with different account name
                $this->_generate_fees_vouchers();
                die;
            }else{
                die;
            }
        }

        private function _generate_fees_vouchers(){
            $this->load->model('common_model');
            $this->load->model('account_model');
            echo '<pre>';
            $query='SELECT StudentFee.*,FeeHead.accountNameId,StudentFeeMap.paidAmount receiveAmount,
            StudentFeeMap.classId,StudentFeeMap.sectionId,StudentFeeMap.studentId,
            StudentFeeMap.id studentFeeMapId FROM student_fee_map StudentFeeMap
            INNER JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId
            INNER JOIN fees Fee ON Fee.id=StudentFeeMap.feeId
            INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId
            INNER JOIN account_name AN ON AN.id=FeeHead.accountNameId
                LEFT JOIN account_vouchers AV ON AV.studentFeeMapId=StudentFeeMap.id
                WHERE AV.voucherId IS NULL
                ';

            $arrData=$this->common_model->findAll($query);
            if(empty($arrData)){
                echo 'No Data Found';
            }else{
                echo 'Total Record'.count($arrData).'<br/><br/>';
                $arrVouchersData=array();
                for($i=0; $i<count($arrData); $i++){
                    $arrVData=array();
                    $arrVData['studentFeeMapId']=$arrData[$i]['studentFeeMapId'];
                    $arrVData['studentFeeId']=$arrData[$i]['id'];
                    $arrVData['paymentModeId']=$arrData[$i]['paymentModeId'];
                    $arrVData['accountNameId']=$arrData[$i]['accountNameId'];
                    $arrVData['amount']=$arrData[$i]['receiveAmount'];
                    $arrVData['studentId']=$arrData[$i]['studentId'];
                    $arrVData['sectionId']=$arrData[$i]['sectionId'];
                    $arrVData['classId']=$arrData[$i]['classId'];

                    $arrVData['transactionMemo']=$arrData[$i]['comments'];
                    if(in_array($arrVData['paymentModeId'], array(2,3))){
                         $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                        $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                        $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                            
                    }
                    if(in_array($arrVData['paymentModeId'], array(3))){
                         
                        $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];
                            
                    }
                    $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                    $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                    $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                    $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                    $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                    $arrVouchersData[]=$arrVData;
                }
                $this->account_model->generate_fee_vouchers($arrVouchersData);
                
            }
        }

        private function _generate_transport_fees_vouchers(){
            $this->load->model('common_model');
            $this->load->model('account_model');
            echo '<pre>';
            $query='SELECT StudentFee.*,TPPI.accountNameId,StudentFeeMap.paidAmount receiveAmount,StudentFeeMap.id transportStudentFeeMapId,
            StudentFeeMap.classId,StudentFeeMap.sectionId,StudentFeeMap.studentId

                 FROM transport_student_fee_map StudentFeeMap
                INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId
                INNER JOIN transport_passenger_pp_interval TTPPI ON  TTPPI.id=StudentFeeMap.trasnportPassengerPPIntervalId
                INNER JOIN transport_pick_up_point_interval TPPI ON TPPI.id=TTPPI.pickUpPointIntervalId
                INNER JOIN account_name AN ON AN.id=TPPI.accountNameId
                LEFT JOIN account_vouchers AV ON AV.transportStudentFeeMapId=StudentFeeMap.id
                WHERE AV.voucherId IS NULL
                ';

            $arrData=$this->common_model->findAll($query);
            if(empty($arrData)){
                echo 'No Data Found';
            }else{
                echo 'Total Record'.count($arrData).'<br/><br/>';
                $arrVouchersData=array();
                for($i=0; $i<count($arrData); $i++){
                    $arrVData=array();
                    $arrVData['transportStudentFeeMapId']=$arrData[$i]['transportStudentFeeMapId'];
                    $arrVData['transportStudentFeeId']=$arrData[$i]['id'];
                    $arrVData['paymentModeId']=$arrData[$i]['paymentModeId'];
                    $arrVData['accountNameId']=$arrData[$i]['accountNameId'];
                    $arrVData['amount']=$arrData[$i]['receiveAmount'];
                    $arrVData['studentId']=$arrData[$i]['studentId'];
                    $arrVData['sectionId']=$arrData[$i]['sectionId'];
                    $arrVData['classId']=$arrData[$i]['classId'];

                    $arrVData['transactionMemo']=$arrData[$i]['comments'];
                    if(in_array($arrVData['paymentModeId'], array(2,3))){
                         $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                        $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                        $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                            
                    }
                    if(in_array($arrVData['paymentModeId'], array(3))){
                         
                        $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];
                            
                    }
                    $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                    $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                    $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                    $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                    $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                    $arrVouchersData[]=$arrVData;
                }
                $this->account_model->generate_fee_vouchers($arrVouchersData);
            }
        }

        public function get_account_day_book_by_date($dayBookStrDateTime){
            $voucherDate=date('Y-m-d', $dayBookStrDateTime);
            $filterString  =   $this->input->get('filterString',TRUE);
            $arrFilterSelected=json_decode($filterString, TRUE);
            $varWhereClause='';
           
            $arrConditions  =   array();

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

            $arrConditions[]='AV.voucherType IN (\'Payment\',\'Receipt\')';
            
            if(count($arrConditions))
                $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
        
            $varWhereClause .=' ORDER BY feeReceiptNo DESC,AV.voucherId DESC';
            $query='SELECT AV.voucherDate,AN.ledgerName accountName,AV.staffId,AV.studentId,
                        IF(AV.flowType=1, AV.amount, 0) debitAmount,
                        IF(AV.flowType=2, AV.amount, 0) creditAmount,AV.paymentStatus,AV.flowType,
                        Fee.feeHeadId,
                        TPPPI.pickUpPointId,TPPPI.routeId,TPPPI.vehicleId,TPPPI.pickUpPointIntervalId,
                        Student.srId,Student.firstName,Student.middleName,Student.lastName,
                        Staff.username,Staff.id staffId,Staff.firstName  staffFirstName,Staff.middleName staffMiddleName,Staff.lastName staffLastName,
                        AV.voucherNo,AV.feeReceiptNo,AV.transactionMemo,AV.classId,AV.sectionId
                        FROM 
                        account_vouchers AV
                        INNER JOIN account_name AN ON AN.id=AV.accountNameId AND AV.voucherDate=\''.$voucherDate.'\'
                        INNER JOIN account_groups AG ON AG.id=AN.accountGroupId AND AG.accountClassId!=1
                        LEFT JOIN student_fee_map SFP ON SFP.id=AV.studentFeeMapId
                        LEFT JOIN fees Fee ON Fee.id=SFP.feeId
                        LEFT JOIN transport_student_fee_map TSFP ON TSFP.id=AV.transportStudentFeeMapId
                        LEFT JOIN transport_passenger_pp_interval TPPPI ON TPPPI.id=TSFP.trasnportPassengerPPIntervalId
                        LEFT JOIN students Student ON Student.id=AV.studentId
                        LEFT JOIN staffs Staff ON Staff.id=AV.staffId
                       '.$varWhereClause.'
                    ';
            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
            $this->load->view('json',$this->data);

        }

        function get_account_name(){
            $term=$this->input->get('term',TRUE);
            $this->data['arrJsonData']=   $this->common_model->findAll('SELECT AN.id value,CONCAT(AN.ledgerName,\'(\',AG.name,\')\') label FROM account_name AN INNER JOIN account_groups AG ON AN.accountGroupId=AG.id AND AG.accountClassId!=1 AND AN.feesRelatedAccount!=\'1\' WHERE AN.ledgerName LIKE \'%'.$term.'%\' OR AG.name LIKE \'%'.$term.'%\' ORDER BY AN.ledgerName ASC');

            $this->load->view('json',$this->data);
        }

        function get_student_srid(){
            $term=$this->input->get('term',TRUE);
            $this->data['arrJsonData']=   $this->common_model->findAll('SELECT Student.srId value,
                    CONCAT(Student.firstName,\' \',Student.middleName ,\' \',Student.lastName,\' (\',Student.srId,\')\') label 
                    FROM students Student WHERE Student.srId LIKE \'%'.$term.'%\' 
                    OR Student.firstName LIKE \'%'.$term.'%\' 
                    OR Student.middleName LIKE \'%'.$term.'%\' 
                    OR Student.lastName LIKE \'%'.$term.'%\'');

            $this->load->view('json',$this->data);
        }

        function get_student_daily_attendance_lecture(){
            $this->data['arrJsonData']=array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $this->load->model('timetable_model');
                $this->data['arrJsonData']=$this->timetable_model->get_student_daily_attendance_lecture($arrFilterSelected);

            }
            $this->load->view('json',$this->data);
        }

        function get_template_arguments(){
            $this->data['arrJsonData']=array();
            if($this->input->get('templateIds',TRUE)){

                $templateIds=$this->input->get('templateIds',TRUE);
                $query='SELECT * FROM mn_templates WHERE id IN ('.$templateIds.')';
                $arrTemplateData = $this->common_model->findAll($query);
                if(!empty($arrTemplateData)){
                    foreach($arrTemplateData as $arrData){
                        $tempContentArg = $tempOtherArg = array();

                        $tempContentArg = $this->getArgsFromString($arrData["content"],'[[',']]');
                        //app_activity_parameters
                        $arrMetaData = !empty($arrData['metaData'])?json_decode($arrData['metaData'],true):array();
                        if($arrData['modeId']==3 && !empty($arrMetaData['subject'])){
                            $tempOtherArg = $this->getArgsFromString($arrMetaData['subject'],'[[',']]');
                        }else if($arrData['modeId']==2 && !empty($arrMetaData['app_activity_parameters'])){
                            $tempOtherArg = $this->getArgsFromString($arrMetaData['app_activity_parameters'],'[[',']]');
                        }
                       // print_r($tempContentArg);print_r($tempOtherArg);
                        
                        $this->data['arrJsonData'] = array_unique(array_merge($this->data['arrJsonData'],$tempContentArg,$tempOtherArg), SORT_REGULAR);
                    }
                    if(!empty($this->data['arrJsonData'])){
                        $this->data['arrJsonData']=array_values($this->data['arrJsonData']);
                    }
                }
            }
            
            $this->load->view('json',$this->data);
        }

        private function getArgsFromString($str, $startDelimiter, $endDelimiter) {
        
            $contents = array();
            $startDelimiterLength = strlen($startDelimiter);
            $endDelimiterLength = strlen($endDelimiter);
            $startFrom = $contentStart = $contentEnd = 0;
            while (false !== ($contentStart = strpos($str, $startDelimiter, $startFrom))) {
                $contentStart += $startDelimiterLength;
                $contentEnd = strpos($str, $endDelimiter, $contentStart);
                if (false === $contentEnd) {
                  break;
                }
                $contents[] = substr($str, $contentStart, $contentEnd - $contentStart);
                $startFrom = $contentEnd + $endDelimiterLength;
            }

            return $contents;
        }



        public function notification_get_class_students($classSectionId){
            $arrClassSectionId=explode('-',$classSectionId);
            $classId=(int)$arrClassSectionId[0];
            $sectionId=!empty($arrClassSectionId[1])?(int)$arrClassSectionId[1]:0;

            $query="SELECT Student.id,Student.name,IF(Student.gender='F','D/O','S/O') guardianPrefix
                        ,StudentDetail.fatherName
                         FROM students Student 
                        LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        WHERE Student.classId=$classId AND Student.sectionId=$sectionId
                        ORDER BY Student.name
                        ";
            $arrStudent=$this->common_model->findAll($query);

            echo json_encode($arrStudent);die;
        }

        public function notification_get_staff(){
            $query="SELECT Staff.id,Staff.name,Staff.email,ST.name staffType FROM staffs Staff 
            INNER JOIN staff_type ST ON ST.id=Staff.staffTypeId AND Staff.isActive='1'   
            ORDER BY ST.id, Staff.name        
            ";

            $arrStaffs=$this->common_model->findAll($query);
            echo json_encode($arrStaffs);die;
        }
        
}

/* End of file module.php */
/* Location: ./application/controllers/module.php */