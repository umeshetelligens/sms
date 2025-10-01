<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Staff Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Exam
 * @author		School
 */
class Student_model extends MY_Model{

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
        function is_valid_login($arrData){
            $userName=$arrData['userName'];
            $password=$arrData['password'];
            
            $arrConditions=array('username'=>strtolower($userName),'password'=>$password,'isActive'=>'1');
            $arrData=$this->db->get_where('students', $arrConditions);
            if($arrData){
                $arrLoginData=false;
                foreach ($arrData->result_array() as $data)
                {
                    $arrLoginData=$data;
                }
                return $arrLoginData;
            }
            return false;
        }

        function is_valid_password($arrConditions){
            $arrData=$this->db->get_where('students', $arrConditions);
            $arrStaffData=false;
            if($arrData){
                foreach ($arrData->result_array() as $data)
                {
                    $arrStaffData=true;
                }
                
            }
            return $arrStaffData;
        }

        function change_password($arrData, $arrConditions){
            $arrData=$this->db->update('students', $arrData,$arrConditions);
            
        }
        function email_exist($email, $id=0){
            $query='SELECT * FROM students Student WHERE Student.email=\''.$email.'\'';
            if($id>0)
                $query .=' AND Student.id!='.$id;
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }
        function sr_id_exist($srId, $id=0){
            $query='SELECT * FROM students Student WHERE Student.srId=\''.$srId.'\'';
            if($id>0)
                $query .=' AND Student.id!='.$id;
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }
        
        function username_exist($username, $id=0){
            $query='SELECT * FROM students Student WHERE Student.username=\''.$username.'\'';
            if($id>0)
                $query .=' AND Student.id!='.$id;
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }
        
        function get_registration_no($classId){
            if($classId<10 && strlen($classId)==1)
                $classId='0'.$classId;
            
            $registrationNo = '';
            $days = array('0'=>'A','1'=>'B','2'=>'C','3'=>'D','4'=>'E','5'=>'F','6'=>'G');
            $year = date('Y');
            $month = date('m');
            $date = date('d');
            $day = date('w');
            
            $registrationNo = $days[$day].$year.$month.$date.'-'.$classId;
            $registrationNo = $registrationNo.'-'.mt_rand(111111,999999);
            
            $query='SELECT * FROM students WHERE registrationNo=\''.$registrationNo.'\'';
            $numberOfRows=$this->get_total_records($query);
            
            if($numberOfRows>0) {
                return $this->get_registration_no($classId);
            }
            
            return $registrationNo;
            
        }
        
        function get_fee_payment_id(){
            
            $feePaymentId = '';
            $days = array('0'=>'A','1'=>'B','2'=>'C','3'=>'D','4'=>'E','5'=>'F','6'=>'G');
            $year = date('Y');
            $month = date('m');
            $date = date('d');
            $day = date('w');
            
            $feePaymentId = $days[$day].$year.$month.$date;
            $feePaymentId = $feePaymentId.'-'.mt_rand(111111,999999);
            
            $query='SELECT * FROM student_fees WHERE studentFeePaymentId=\''.$feePaymentId.'\'';
            $numberOfRows=$this->get_total_records($query);
            
            if($numberOfRows>0) {
                return $this->get_fee_payment_id($classId);
            }
            
            return $feePaymentId;
            
        }
        function get_transport_fee_payment_id(){
            
            $feePaymentId = '';
            $days = array('0'=>'A','1'=>'B','2'=>'C','3'=>'D','4'=>'E','5'=>'F','6'=>'G');
            $year = date('Y');
            $month = date('m');
            $date = date('d');
            $day = date('w');
            
            $feePaymentId = $days[$day].$year.$month.$date;
            $feePaymentId = $feePaymentId.'-'.mt_rand(111111,999999);
            
            $query='SELECT * FROM transport_student_fees WHERE studentFeePaymentId=\''.$feePaymentId.'\'';
            $numberOfRows=$this->get_total_records($query);
            
            if($numberOfRows>0) {
                return $this->get_transport_fee_payment_id();
            }
            
            return $feePaymentId;
            
        }
        function generate_invoice($studentFeeId) {
            if ($studentFeeId > 0) {
                $query='SELECT * FROM student_fees WHERE invoiceNo IS NOT NULL';
                $numberOfRows=$this->get_total_records($query);
                if($numberOfRows>0){
                    $invoice_sql = 'update student_fees sf1, 
                    (select max(substring(invoiceNo,7)+1) as maxInvoiceNo from student_fees ) as sf2 
                    set sf1.invoiceNo = concat_ws("-",substring(sf1.studentFeePaymentId,-4,3),substring(sf1.studentFeePaymentId,-1),sf2.maxInvoiceNo), 
                    invoiceDate = \'' . date('Y-m-d H:i:s') . '\' 
                    where sf1.id = \'' . $studentFeeId . '\' and sf1.invoiceNo is null';
                    $this->db->query($invoice_sql);
                }else{
                    $invoice_sql = 'update student_fees sf1
                    set sf1.invoiceNo = concat_ws("-",substring(sf1.studentFeePaymentId,-4,3),substring(sf1.studentFeePaymentId,-1),"1"), 
                    invoiceDate = \'' . date('Y-m-d H:i:s') . '\' 
                    where sf1.id = \'' . $studentFeeId . '\' and sf1.invoiceNo is null';
                    $this->db->query($invoice_sql);
                }
            }
        }

        function generate_transport_invoice($studentFeeId) {
            if ($studentFeeId > 0) {
                $query='SELECT * FROM transport_student_fees WHERE invoiceNo IS NOT NULL';
                $numberOfRows=$this->get_total_records($query);
                if($numberOfRows>0){
                    $invoice_sql = 'update transport_student_fees sf1, 
                    (select max(substring(invoiceNo,7)+1) as maxInvoiceNo from transport_student_fees ) as sf2 
                    set sf1.invoiceNo = concat_ws("-",substring(sf1.studentFeePaymentId,-4,3),substring(sf1.studentFeePaymentId,-1),sf2.maxInvoiceNo), 
                    invoiceDate = \'' . date('Y-m-d H:i:s') . '\' 
                    where sf1.id = \'' . $studentFeeId . '\' and sf1.invoiceNo is null';
                    $this->db->query($invoice_sql);
                }else{
                    $invoice_sql = 'update transport_student_fees sf1
                    set sf1.invoiceNo = concat_ws("-",substring(sf1.studentFeePaymentId,-4,3),substring(sf1.studentFeePaymentId,-1),"1"), 
                    invoiceDate = \'' . date('Y-m-d H:i:s') . '\' 
                    where sf1.id = \'' . $studentFeeId . '\' and sf1.invoiceNo is null';
                    $this->db->query($invoice_sql);
                }
            }
        }

        function update($table_name,$data,$condition,$value=NULL){
            parent::update($table_name,$data,$condition,$value);
        }

        public function get_student_downloaded_data($arrOptions){
            $arrConditions  =   $arrOptions['arrConditions'];
            $varWhereClause='';
            if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

                $query="SELECT DISTINCT(Student.SRId), 
                CONCAT(Student.firstName, IF(Student.middleName IS NULL, '', CONCAT(' ',Student.middleName)), IF(Student.lastName IS NULL, '', CONCAT(' ',Student.lastName))) `Name`,
                Student.email Email, Student.username UserName, IF(Student.`gender`='M','Male','Female') Gender,
                CONCAT(Class.name,'-',ClassSection.name) `Class`,
                CONCAT(StudentDetails.fatherFirstName, IF(StudentDetails.fatherMiddleName IS NULL, '', CONCAT(' ',StudentDetails.fatherMiddleName)), IF(StudentDetails.fatherLastName IS NULL, '', CONCAT(' ',StudentDetails.fatherLastName))) FatherName,
                CONCAT(StudentDetails.motherFirstName, IF(StudentDetails.motherMiddleName IS NULL, '', CONCAT(' ',StudentDetails.motherMiddleName)), IF(StudentDetails.motherLastName IS NULL, '', CONCAT(' ',StudentDetails.motherLastName))) MotherName,
                StudentDetails.dateOfBirth DateOfBirth, StudentDetails.mobileNumber MobileNumber,StudentDetails.permanentAddressMobileNumber AltMobileNumber,
                StudentDetails.bloodGroup BloodGroup, StudentDetails.weight Weight, StudentDetails.height Height,
                StudentHouse.name House,
                CONCAT(StudentDetails.permanentAddress1, IF(StudentDetails.permanentAddress2 IS NULL, '', CONCAT(' ',StudentDetails.permanentAddress2)), IF(PACity.name IS NULL, '', CONCAT(' ',PACity.name))) Address
                
                    FROM students Student
                    INNER JOIN classes Class ON Class.id=Student.classId 
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    LEFT JOIN student_details StudentDetails ON Student.id=StudentDetails.studentId
                    LEFT JOIN student_house StudentHouse ON StudentHouse.id=StudentDetails.houseId
                    LEFT JOIN countries PACountry ON PACountry.id=StudentDetails.permanentAddressCountryId
                    LEFT JOIN states PAState ON PAState.id=StudentDetails.permanentAddressStateId
                    LEFT JOIN cities PACity ON PACity.id=StudentDetails.permanentAddressDistrictId

                    LEFT JOIN countries CACountry ON CACountry.id=StudentDetails.correspondanceAddressCountryId
                    LEFT JOIN states CAState ON CAState.id=StudentDetails.correspondenceAddressStateId
                    LEFT JOIN cities CACity ON CACity.id=StudentDetails.correspondenceAddressDistrictId
                   ".$varWhereClause;

            $arrData    =   $this->findAll($query);   
            //echo '<pre>';print_r($arrData);die;
            return $arrData;    
        }
// END Admin Exam Model Class

/* End of file exam_model.php */
/* Location: ./system/application/models/admin/exam_model.php */
}

?>
