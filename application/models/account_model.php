<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Account Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      School
 * @author		Deepesh
 */
class Account_model extends MY_Model{

        /**
        * The default constructor
        * @access	public
        */
        function __construct()
        {
                //The Call Parent constructor i.e. Model Constructor
                parent::__construct();
                //obj hold the instance of super object
                //$this->obj =& get_instance();
                $this->load->database();
        }

        public function get_account_voucher(){
            $query='SELECT count(DISTINCT voucherNo) totalVoucher FROM account_vouchers AV WHERE AV.studentFeeMapId IS NULL AND AV.transportStudentFeeMapId IS NULL';
            $arrData=$this->get_row_record($query);

            $voucherNo=$arrData['totalVoucher']+1;
            $voucherNo=SCHOOL_VOUCHER_PREFIX.$voucherNo;
            return $voucherNo;
        }

        public function save_contra_voucher($arrContraData){
            $arrDebit=$arrContraData;
            $arrCredit=$arrContraData;

            $arrDebit['paymentModeId']=$arrContraData['debitPaymentModeId'];
            $arrDebit['bankAccountId']=$arrContraData['debitBankAccountId'];
            $arrDebit['accountNameId']=($arrDebit['paymentModeId']!=1)?BANK_ACCOUNT_ID:CASH_ACCOUNT_ID;
            $arrDebit['flowType']='1';
            unset($arrDebit['debitPaymentModeId']);unset($arrDebit['debitBankAccountId']);
            unset($arrDebit['creditPaymentModeId']);unset($arrDebit['creditBankAccountId']);

            $arrCredit['paymentModeId']=$arrContraData['creditPaymentModeId'];
            $arrCredit['bankAccountId']=$arrContraData['creditBankAccountId'];
            $arrCredit['accountNameId']=($arrCredit['paymentModeId']!=1)?BANK_ACCOUNT_ID:CASH_ACCOUNT_ID;
            $arrCredit['flowType']='2';
            unset($arrCredit['debitPaymentModeId']);unset($arrCredit['debitBankAccountId']);
            unset($arrCredit['creditPaymentModeId']);unset($arrCredit['creditBankAccountId']);
            //echo '<pre>';print_r($arrContraData);print_r($arrDebit);print_r($arrCredit);die;
            if(empty($arrCredit['entryIdentity'])){
                $entryIdentity=uniqid('inflow');
            
                $voucherNo=$this->get_account_voucher();
                $arrCredit['entryIdentity']=$entryIdentity;
                $arrCredit['voucherNo']=$voucherNo;
                $arrCredit['voucherType']='Contra';

                $arrDebit['entryIdentity']=$entryIdentity;
                $arrDebit['voucherNo']=$voucherNo;
                $arrDebit['voucherType']='Contra';
                //echo '<pre>';print_r($arrDebit);print_r($arrCredit);die;
                $this->insert('account_vouchers', $arrDebit);
                $this->insert('account_vouchers', $arrCredit);
            }else{
                $entryIdentity=$arrCredit['entryIdentity'];
                unset($arrDebit['entryIdentity']);unset($arrCredit['entryIdentity']);
                $this->update('account_vouchers', $arrDebit, array('entryIdentity'=>$entryIdentity,'flowType'=>'1'));
                $this->update('account_vouchers', $arrCredit, array('entryIdentity'=>$entryIdentity,'flowType'=>'2'));
            }
        }


        public function create_update_journal($arrJournalData){
            //echo '<pre>';
            //print_r($arrJournalData);
            foreach($arrJournalData as $key=>$arrData){
                unset($arrData['accountName']);
                if(!empty($arrData['debit']) && $arrData['debit']>0){
                    $arrData['flowType']='1';
                    $arrData['amount']=$arrData['debit'];
                }else if(!empty($arrData['credit'])){
                    $arrData['flowType']='2';
                    $arrData['amount']=$arrData['credit'];
                }
                $arrData['paymentMonth']=date('m',strtotime($arrData['voucherDate']));
                $arrData['paymentYear']=date('Y',strtotime($arrData['voucherDate']));
                $arrData['transactionMemo']=$arrData['memo'];
                
                unset($arrData['debit']); unset($arrData['credit']);unset($arrData['memo']);

                $arrData['voucherType']='Journal';

                $arrJournalData[$key]=$arrData;
            }

            if(isset($arrJournalData[0]['voucherId'])){
                $entryIdentity=$arrJournalData[0]['entryIdentity'];
            
                $voucherNo=$arrJournalData[0]['voucherNo'];
            }else{
                $entryIdentity=uniqid('inflow');
            
                $voucherNo=$this->get_account_voucher();
            }
            
            foreach($arrJournalData as $key=>$arrData){
                $arrData['entryIdentity']=$entryIdentity;
                $arrData['voucherNo']=$voucherNo;
                //echo '<pre>';print_r($arrData);
                if(empty($arrData['voucherId']))
                    $this->insert('account_vouchers', $arrData);
                else
                    $this->update('account_vouchers', $arrData, array('voucherId'=>$arrData['voucherId']));
            }

        }
        

        public function save_payment_receipt_voucher($arrData, $arrOptions){
            if(empty($arrData['voucherId'])){
                $arrData['entryIdentity']=uniqid('inflow');

                //flowTYpe 1 aaya 2 gaya
                $secondRawData=$arrData;
                if($arrOptions['to']=='Debit'){
                    //cash bank will be debit
                    $secondRawData['flowType']='1';
                    $arrData['flowType']='2';

                    $secondRawData['voucherType']='Receipt';
                    $arrData['voucherType']='Receipt';
                }else{
                    $secondRawData['flowType']='2';
                    $arrData['flowType']='1';

                    $secondRawData['voucherType']='Payment';
                    $arrData['voucherType']='Payment';
                }

                if(!isset($arrData['studentFeeMapId']) && !isset($arrData['transportStudentFeeMapId'])){
                    $voucherNo=$this->get_account_voucher();
                    $arrData['voucherNo']=$voucherNo;
                }else{
                    $voucherNo='';
                    $arrData['voucherNo']=$voucherNo;
                }
                

                $this->insert('account_vouchers', $arrData);
                $secondRawData['voucherNo']=$arrData['voucherNo'];
                if($secondRawData['paymentModeId']=='1'){
                    $secondRawData['accountNameId']=CASH_ACCOUNT_ID;
                }else{
                    $secondRawData['accountNameId']=BANK_ACCOUNT_ID;
                }
                $this->insert('account_vouchers', $secondRawData);
            }else{

                $this->update('account_vouchers', $arrData, array('voucherId'=>$arrData['voucherId']));
                if(isset($arrOptions['secondId'])){
                    //receive from payment receipt voucher update function
                    
                    $secondRawData=$arrData;

                    if($secondRawData['paymentModeId']=='1'){
                        $secondRawData['accountNameId']=CASH_ACCOUNT_ID;
                    }else{
                        $secondRawData['accountNameId']=BANK_ACCOUNT_ID;
                    }
                    
                    unset($secondRawData['voucherId']);
                    $this->update('account_vouchers', $secondRawData, array('voucherId'=>$arrOptions['secondId']));
                }
                
            }
            
           
        }

        public function generate_fee_vouchers($arrVoucherData, $createFailureAccountVoucher=false){
            $arrOptions=array('to'=>'Debit');
            //print_r($arrVoucherData);die;
            foreach($arrVoucherData as $arrData){
                $paymentStatus=$arrData['paymentStatus'];
                //unset($arrData['paymentStatus']);
                if($createFailureAccountVoucher==false){
                    //in case of success receipt will be created
                     $this->save_payment_receipt_voucher($arrData, $arrOptions);
                }
               
                if(empty($arrVData['voucherId']) && $paymentStatus=='0'){
                    //in case of data screation from script then only generate failuer payment receipt
                    $this->save_payment_receipt_voucher($arrData, array('to'=>'Credit'));
                    
                }
                
            }
            
        }

        public function create_fee_account_vouchers($arrStudentFeeId, $createFailureAccountVoucher=false){
            if(!empty($arrStudentFeeId)){
                $studentFeeIds=implode(',', $arrStudentFeeId);
                 $query='SELECT StudentFee.*,FeeHead.accountNameId,StudentFeeMap.paidAmount receiveAmount,
                StudentFeeMap.id studentFeeMapId 
                ,StudentFeeMap.classId,StudentFeeMap.sectionId
                FROM student_fee_map StudentFeeMap
                
                INNER JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.id IN ('.$studentFeeIds.')
                INNER JOIN fees Fee ON Fee.id=StudentFeeMap.feeId
                INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId
                INNER JOIN account_name AN ON AN.id=FeeHead.accountNameId
                ';

                $arrData=$this->findAll($query);
                if(!empty($arrData)){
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
                        $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];

                        $arrVData['transactionMemo']=$arrData[$i]['comments'];
                        if(in_array($arrVData['paymentModeId'], array(2,3))){
                             $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                            $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                            $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                                
                        }
                        if(in_array($arrVData['paymentModeId'], array(3))){
                             
                            $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];
                                
                        }
                        //$arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                        $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                        $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                        $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                        $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                        $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                        $arrVouchersData[]=$arrVData;
                    }

                    $this->generate_fee_vouchers($arrVouchersData, $createFailureAccountVoucher);
                }
                
            }
            
        }

        public function create_transport_fee_account_vouchers($arrStudentFeeId, $createFailureAccountVoucher=false){
            if(!empty($arrStudentFeeId)){
                $studentFeeIds=implode(',', $arrStudentFeeId);
                $query='SELECT StudentFee.*,TPPI.accountNameId,StudentFeeMap.paidAmount receiveAmount,StudentFeeMap.id transportStudentFeeMapId
                ,StudentFeeMap.classId,StudentFeeMap.sectionId
                 FROM transport_student_fee_map StudentFeeMap
                INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.id IN ('.$studentFeeIds.')
                INNER JOIN transport_passenger_pp_interval TTPPI ON  TTPPI.id=StudentFeeMap.trasnportPassengerPPIntervalId
                INNER JOIN transport_pick_up_point_interval TPPI ON TPPI.id=TTPPI.pickUpPointIntervalId
                INNER JOIN account_name AN ON AN.id=TPPI.accountNameId
                ';

                $arrData=$this->findAll($query);
                if(!empty($arrData)){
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
                        $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                        $arrVData['transactionMemo']=$arrData[$i]['comments'];
                        if(in_array($arrVData['paymentModeId'], array(2,3))){
                             $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                            $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                            $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                                
                        }
                        if(in_array($arrVData['paymentModeId'], array(3))){
                             
                            $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];
                                
                        }
                        //$arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                        $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                        $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                        $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                        $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                        $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                        $arrVouchersData[]=$arrVData;
                    }
                    $this->generate_fee_vouchers($arrVouchersData, $createFailureAccountVoucher);
                }
                

                
            }
            
        }

        public function update_fee_account_vouchers($studentFeeId, $studentFeeMapId=0){
            $varWhere='';
            if(!empty($studentFeeMapId)){
               $varWhere=' WHERE StudentFeeMap.id='.$studentFeeMapId;     
            }
             $query='SELECT StudentFee.*,StudentFeeMap.paidAmount receiveAmount,AV.accountNameId,
                StudentFeeMap.id studentFeeMapId,AV.voucherId FROM student_fee_map StudentFeeMap
                INNER JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.id='.$studentFeeId.'
                
                INNER JOIN account_vouchers AV ON AV.studentFeeMapId=StudentFeeMap.id
                '.$varWhere;

            $arrData=$this->findAll($query);
            if(!empty($arrData)){
                $arrVouchersData=array();
                for($i=0; $i<count($arrData); $i++){
                    $arrVData=array();
                   
                    $arrVData['voucherId']=$arrData[$i]['voucherId']; 
                    $arrVData['paymentModeId']=$arrData[$i]['paymentModeId'];                   
                    $arrVData['amount']=$arrData[$i]['receiveAmount'];
                    $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['transactionMemo']=$arrData[$i]['comments'];
                    if(in_array($arrVData['paymentModeId'], array(2,3))){
                        $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                        $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                        $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                    }else{
                        $arrVData['bankAccountId']=0;
                        $arrVData['chequeNo']='';
                        $arrVData['chequeDated']='0000-00-00';
                    }


                    if($arrData[$i]['accountNameId']==CASH_ACCOUNT_ID && in_array($arrVData['paymentModeId'], array(2,3))){
                        $arrVData['accountNameId']=BANK_ACCOUNT_ID;
                    }else if($arrData[$i]['accountNameId']==BANK_ACCOUNT_ID && $arrVData['paymentModeId']=='1'){
                        $arrVData['accountNameId']=CASH_ACCOUNT_ID;
                    }

                    if(in_array($arrVData['paymentModeId'], array(3))){
                         
                        $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];
                            
                    }
                    //$arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                    $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                    $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                    $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                    $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                    $arrVouchersData[]=$arrVData;
                }
                $this->generate_fee_vouchers($arrVouchersData);
            }
        }

        public function update_transport_fee_account_vouchers($studentFeeId, $studentFeeMapId=0){
            $varWhere='';
            if(!empty($studentFeeMapId)){
               $varWhere=' WHERE StudentFeeMap.id='.$studentFeeMapId;     
            }
        $query='SELECT StudentFee.*,StudentFeeMap.paidAmount receiveAmount,
           StudentFeeMap.id transportStudentFeeMapId,AV.voucherId,AV.accountNameId

                 FROM transport_student_fee_map StudentFeeMap
                INNER JOIN transport_student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId AND StudentFee.id='.$studentFeeId.'
               
                INNER JOIN account_vouchers AV ON AV.transportStudentFeeMapId=StudentFeeMap.id
                '.$varWhere;
            $arrData=$this->findAll($query);
            if(!empty($arrData)){
                $arrVouchersData=array();
                for($i=0; $i<count($arrData); $i++){
                    $arrVData=array();
                   
                    $arrVData['voucherId']=$arrData[$i]['voucherId']; 
                    $arrVData['paymentModeId']=$arrData[$i]['paymentModeId'];                   
                    $arrVData['amount']=$arrData[$i]['receiveAmount'];
                    $arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['transactionMemo']=$arrData[$i]['comments'];
                    if(in_array($arrVData['paymentModeId'], array(2,3))){
                        $arrVData['bankAccountId']=$arrData[$i]['bankAccountId'];
                        $arrVData['chequeNo']=$arrData[$i]['chequeDDNo'];
                        $arrVData['chequeDated']=$arrData[$i]['chequeDDDate'];
                            
                    }else{
                        $arrVData['bankAccountId']=0;
                        $arrVData['chequeNo']='';
                        $arrVData['chequeDated']='0000-00-00';
                    }


                    if($arrData[$i]['accountNameId']==CASH_ACCOUNT_ID && in_array($arrVData['paymentModeId'], array(2,3))){
                        $arrVData['accountNameId']=BANK_ACCOUNT_ID;
                    }else if($arrData[$i]['accountNameId']==BANK_ACCOUNT_ID && $arrVData['paymentModeId']=='1'){
                        $arrVData['accountNameId']=CASH_ACCOUNT_ID;
                    }

                    if(in_array($arrVData['paymentModeId'], array(3))){                         
                        $arrVData['draftPayableAt']=$arrData[$i]['draftPayableAt'];                      
                            
                    }else{
                        $arrVData['draftPayableAt']=''; 
                    }
                    //$arrVData['paymentStatus']=$arrData[$i]['paymentStatus'];
                    $arrVData['feeReceiptNo']=!empty($arrData[$i]['oldReceipt'])?$arrData[$i]['oldReceipt']:$arrData[$i]['invoiceNo'];

                    $arrVData['voucherDate']=$arrData[$i]['paymentReceivedDate'];
                    $arrVData['paymentMonth']=date('m',strtotime($arrVData['voucherDate'])); 
                    $arrVData['paymentYear']=date('Y',strtotime($arrVData['voucherDate'])); 
                    $arrVData['createdBy']=!empty($arrData[$i]['createdBy'])?$arrData[$i]['createdBy']:1;
                    $arrVouchersData[]=$arrVData;
                }
                $this->generate_fee_vouchers($arrVouchersData);
            }
        }
        
        
        
// END City Model Class

/* End of file account_model.php */
/* Location: ./system/application/models/account_model.php */
}

?>
