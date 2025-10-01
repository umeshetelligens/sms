<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Parent Model Class
 * This Class Represents the Parent Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Parent
 * @author		School
 */
class Parent_model extends MY_Model{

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
            $arrData=$this->db->get_where('parents', $arrConditions);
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
            $arrData=$this->db->get_where('parents', $arrConditions);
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
            $arrData=$this->db->update('parents', $arrData,$arrConditions);
            
        }
        function email_exist($email, $id=0){
            $query='SELECT * FROM parents Parent WHERE Parent.email=\''.$email.'\'';
            if($id>0)
                $query .=' AND Parent.id!='.$id;
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }
        
        function username_exist($username, $id=0){
            $query='SELECT * FROM parents Parent WHERE Parent.username=\''.$username.'\'';
            if($id>0)
                $query .=' AND Parent.id!='.$id;
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function getChilds($arrOptions){
            $parentId   =   $arrOptions['parentId'];

            $query      =   'SELECT Student.id,Student.firstName,Student.middleName,Student.lastName,Student.profilePic,CONCAT(Class.name,\'-\',ClassSection.name) className,
                            AY.name academiYearName ,PSM.isActive isLink
                            FROM parent_student_map PSM 
                            INNER JOIN students Student ON PSM.parentId='.$parentId.' AND PSM.studentId=Student.id
                            INNER JOIN classes Class ON Class.id=Student.classId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                            INNER JOIN acedemic_years AY ON AY.id=Student.academicYearId
                            ';

            $arrChilds=$this->findAll($query);

            return $arrChilds;
        }
// END Admin Parent Model Class

/* End of file parent_model.php */
/* Location: ./system/application/models/admin/parent_model.php */
}

?>
