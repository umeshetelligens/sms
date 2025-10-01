<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Account Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      School
 * @author		Deepesh
 */
class Calendar_model extends MY_Model{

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
		public function get_events($start, $end)
		{
		    return $this->db->where("start >=", $start)->where("end <=", $end)->get("calendar_events");
		}

		public function add_event($data)
		{
		    $this->db->insert("calendar_events", $data);
		}

		public function get_event($id)
		{
		    return $this->db->where("ID", $id)->get("calendar_events");
		}
		public function insert_student_data($student)
		{
		//	pr($student);die;
			
			$name=$student['name'];
			$fname=$student['firstName'];
			$mname=$student['middleName'];
			$lname=$student['lastName'];
			$email=$student['email'];
			$srId=$student['srId'];
			$gender=$student['gender'];
			$aYearId=$student['academicYearId'];
			$classId=$student['classId'];
			$sectionId=$student['sectionId'];
			$religionId=$student['religion_id'];
			$categoryId=$student['category_id'];
			$fFirstName=$student['fatherFirstName'];
			$fMiddleName=$student['fatherMiddleName'];
			$fLastName=$student['fatherLastName'];
			$fatherName=$student['fatherName'];
			$mFirstName=$student['motherFirstName'];
			$mMiddleName=$student['motherMiddleName'];
			$mLastName=$student['motherLastName'];
			$motherName=$student['motherName'];
			$dob=$student['dateOfBirth'];
			$doj=$student['dateOfJoining'];
			$pAddress1=$student['permanentAddress1'];
			$pAddress2=$student['permanentAddress2'];
			$mobileNo=$student['mobileNumber'];
			$bloodG=$student['bloodGroup'];
			
			$sql = 'CALL InsertStudentData("'.$classId.'","'.$sectionId.'","'.$religionId.'","'.$categoryId.'",'.$aYearId.',"'.$email.'","'.$name.'","'.$fname.'","'.$mname.'","'.$lname.'","'.$gender.'",'.$srId.',"'.$fFirstName.'","'.$fMiddleName.'","'.$fLastName.'","'.$fatherName.'","'.$mFirstName.'","'.$mMiddleName.'","'.$mLastName.'","'.$motherName.'","'.$mobileNo.'","'.$dob.'","'.$doj.'","'.$bloodG.'","'.$pAddress1.'","'.$pAddress2.'")';
			//pr($sql);die;
			$this->db->query($sql);
		}
		public function update_event($id, $data)
		{
		    $this->db->where("ID", $id)->update("calendar_events", $data);
		}

		public function delete_event($id)
		{
		    $this->db->where("ID", $id)->delete("calendar_events");
		}
}