<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Common Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      School
 * @author		Deepesh
 */
class Common_model extends MY_Model{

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
        
        function academic_year_dates_exist($arrOptions){
            $startDate=$arrOptions['startDate'];
            $endDate=$arrOptions['endDate'];
            $id=isset($arrOptions['id'])?$arrOptions['id']:0;
            
            $query='SELECT * FROM acedemic_years AY WHERE AY.id!='.$id.' AND AY.isActive=\'1\' AND ((DATE(AY.startDate)>=\''.$startDate.'\' AND DATE(AY.startDate)<=\''.$endDate.'\')';
            $query .=' OR (DATE(AY.endDate)>=\''.$startDate.'\' AND DATE(AY.endDate)<=\''.$endDate.'\')';
            $query .=' OR (DATE(AY.startDate)<=\''.$startDate.'\' AND DATE(AY.endDate)>=\''.$endDate.'\')';
            $query .=' OR (DATE(AY.startDate)>=\''.$startDate.'\' AND DATE(AY.endDate)<=\''.$endDate.'\'))';
            //echo $query;
            $isExist=$this->get_total_records($query);
            if($isExist){
                return true;
            }
            return false;
        }
        
        function academic_year_details($academicYearId){
            $query='SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId;//echo $query;
            $arrData=$this->get_row_record($query);
            return $arrData;
        }
        function get_school_data(){
            $query='SELECT * FROM school_detail where id ="1" ';
            $schData=$this->get_row_record($query);
            return $schData;
        }
        function fee_combination_exist($arrOptions){
            $validFrom=$arrOptions['validFrom'];
            $validTo=$arrOptions['validTo'];
            
            $id=isset($arrOptions['id'])?$arrOptions['id']:0;
            
            $query='SELECT * FROM fees Fee 
                    INNER JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId=Fee.id
                    WHERE Fee.id!='.$id.'';
            $query .=' AND Fee.academicYearId='.$arrOptions['academicYearId'];
            $query .=' AND Fee.feeHeadId='.$arrOptions['feeHeadId'];
            $query .=' AND FeeClassSectionMap.classId='.$arrOptions['classId'];
            $query .=' AND FeeClassSectionMap.sectionId='.$arrOptions['sectionId'];
            $query .=' AND Fee.isActive=\'1\'';
            
            $query .='AND ((DATE(Fee.validFrom)>=\''.$validFrom.'\' AND DATE(Fee.validFrom)<=\''.$validTo.'\')';
            
            $query .=' OR (DATE(Fee.validTo)>=\''.$validFrom.'\' AND DATE(Fee.validTo)<=\''.$validTo.'\')';
            $query .=' OR (DATE(Fee.validFrom)<=\''.$validFrom.'\' AND DATE(Fee.validTo)>=\''.$validTo.'\')';
            $query .=' OR (DATE(Fee.validFrom)>=\''.$validFrom.'\' AND DATE(Fee.validTo)<=\''.$validTo.'\'))';
            $isExist=$this->get_total_records($query);
            if($isExist){
                return true;
            }
            return false;
        }


        function getClassSectionList($classId=0, $classSectionId=0){
            $query='SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND (Class.isActive=\'1\' OR Class.id='.$classId.')  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND (ClassSection.isActive=\'1\' OR ClassSection.id='.$classSectionId.')ORDER BY Class.flow,ClassSection.flow';
            $arrData=$this->findAll($query);
            return $arrData;
        }

        function getValidAcademicYearList($id=0){
            $query='SELECT * FROM acedemic_years WHERE isActive=\'1\' OR id='.$id;
            $arrData=$this->findAll($query);
            return $arrData;
        }

        function getCurrentAcademicYear(){
            $query='SELECT * FROM acedemic_years AY WHERE CURDATE()>=AY.startDate AND CURDATE()<=AY.endDate  AND AY.isActive=\'1\'';
            $arrData=$this->findAll($query);
            if(!empty($arrData)){
                $arrData=$arrData[0];
            }
            return $arrData;
        }

        function getCurrentAcademicYearId(){
            $arrData=$this->getCurrentAcademicYear();
            return empty($arrData)?0:$arrData['id'];
        }

        function getValidSubjectList($id=0){
            $query='SELECT * FROM subjects WHERE isActive=\'1\' OR id='.$id;
            $arrData=$this->findAll($query);
            return $arrData;
        }

        function get_staff_list(){
            $arrDataList=$this->findAll("SELECT Staff.id as id,CONCAT(Staff.firstName, IF(Staff.middleName IS NULL, '', CONCAT(' ',Staff.middleName)), IF(Staff.lastName IS NULL, '', CONCAT(' ',Staff.lastName))) `name` FROM staffs Staff WHERE Staff.id!=1");
            return $arrDataList;
        }

        function get_list($arrOptions){
            $tableName=$arrOptions['table'];

           $arrData =$this->findAll('SELECT * FROM '.$tableName);

            return $arrData;
        }

        function is_staff_valid_class_section($staffId, $classId, $sectionId){
           
            if($staffId==1){
                return true;
            }
            $query =   'SELECT * FROM attendance_managers AttendanceManager 
                        WHERE AttendanceManager.staffId='.$staffId.'  
                        AND AttendanceManager.classId='.$classId.'
                        AND AttendanceManager.sectionId='.$sectionId.' AND AttendanceManager.isActive=\'1\'';

           
            $arrData=$this->findAll($query);
            if(empty($arrData))
                return false;
            else 
                return true;
        }
        
        
// END Admin Exam Model Class

/* End of file exam_model.php */
/* Location: ./system/application/models/admin/exam_model.php */
}

?>
