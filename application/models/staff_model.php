<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Staff Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Exam
 * @author		School
 */
class Staff_model extends MY_Model{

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
			
			// echo '<pre>';
			// print_r($arrConditions);
			// echo '</pre>';
			// die;
            $arrData=$this->db->get_where('staffs', $arrConditions);
            if($arrData){
				
				
                $arrStaffData=false;
                foreach ($arrData->result_array() as $data)
                {
                    $arrStaffData=$data;
                }
                return $arrStaffData;
            }
            return false;
        }
		
		public function insert_staff_data($staff)
		{
		
			$name=$staff['name'];
			$fname=$staff['firstName'];
			$mname=$staff['middleName'];
			$lname=$staff['lastName'];
			$email=$staff['email'];			
			$gender=$staff['gender'];			
			$fFirstName=$staff['fatherFirstName'];
			$fMiddleName=$staff['fatherMiddleName'];
			$fLastName=$staff['fatherLastName'];
			$fatherName=$staff['fatherName'];
			$mFirstName=$staff['motherFirstName'];
			$mMiddleName=$staff['motherMiddleName'];
			$mLastName=$staff['motherLastName'];
			$motherName=$staff['motherName'];
			$dob=$staff['dateOfBirth'];
			$doj=$staff['dateOfJoining'];
			$mStatus=$staff['maritalStatus'];
			$eCode=$staff['e_code'];
			$staffType=$staff['staffType'];
			$pAddress1=$staff['permanentAddress1'];
			$pAddress2=$staff['permanentAddress2'];
			$mobileNo=$staff['mobileNumber'];
			$bloodG=$staff['bloodGroup'];
			
			$sql = 'CALL InsertStaffData("'.$email.'","'.$name.'","'.$fname.'","'.$mname.'","'.$lname.'","'.$gender.'",'.$eCode.',"'.$staffType.'","'.$mStatus.'","'.$fFirstName.'","'.$fMiddleName.'","'.$fLastName.'","'.$fatherName.'","'.$mFirstName.'","'.$mMiddleName.'","'.$mLastName.'","'.$motherName.'","'.$mobileNo.'","'.$dob.'","'.$doj.'","'.$bloodG.'","'.$pAddress1.'","'.$pAddress2.'")';
			pr($sql);die;
			$this->db->query($sql);
		}
		
		function is_valid_email($arrData){
            $email=$arrData['email'];
            
            $arrConditions=array('email'=>strtolower($email),'isActive'=>'1');
            $arrData=$this->db->get_where('staffs', $arrConditions);
            if($arrData){
                $arrStaffData=false;
                foreach ($arrData->result_array() as $data)
                {
                    $arrStaffData=$data;
                }
                return $arrStaffData;
            }
            return false;
        }
        
        
        function is_valid_password($arrConditions){
            $arrData=$this->db->get_where('staffs', $arrConditions);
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
            $arrData=$this->db->update('staffs', $arrData,$arrConditions);
            
        }
        
        function email_exist($email, $id=0){
            $query='SELECT * FROM staffs Staff WHERE Staff.email=\''.$email.'\'';
            if($id>0)
                $query .=' AND Staff.id!='.$id;
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }
        
        function username_exist($username, $id=0){
            $query='SELECT * FROM staffs Staff WHERE Staff.username=\''.$username.'\'';
            if($id>0)
                $query .=' AND Staff.id!='.$id;
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function get_lecturer_list($staffId=0){
            $query='SELECT * FROM staffs Staff WHERE (Staff.staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND Staff.isActive=\'1\' AND Staff.id!=1) OR Staff.id='.$staffId;
            $arrStaffs=$this->findAll($query);
            return $arrStaffs;
        }
// END Admin Exam Model Class

/* End of file exam_model.php */
/* Location: ./system/application/models/admin/exam_model.php */
}

?>
