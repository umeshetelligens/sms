<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Attendance Model Class
 * This Class Represents the Attendance Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Attendance
 * @author		School
 */
class Attendance_model extends MY_Model{

        /**
        * The default constructor
        * @access	public
        */
        function __construct()
        {
                //The Call Attendance constructor i.e. Model Constructor
                parent::__construct();
                //obj hold the instance of super object
                //$this->obj =& get_instance();
                $this->load->database();
        }

        public function get_staff_total_working_days($arrOptions){
            $arrOptions['table']='attendance_staff';
            $arrData=$this->get_total_working_days($arrOptions);
            return $arrData;
        }

        public function get_student_total_working_days($arrOptions){
            $arrOptions['table']='attendance_student';
            $arrData=$this->get_total_working_days($arrOptions);
            return $arrData;
        }

        private function get_total_working_days($arrOptions){

            $arrConditions=array();
            if(!empty($arrOptions['studentId'])){
                $arrConditions[]='Attendance.studentId='.$arrOptions['studentId'];
            }
            if(!empty($arrOptions['staffId'])){
                $arrConditions[]='Attendance.staffId='.$arrOptions['staffId'];
            }
            if(!empty($arrOptions['classId'])){
                $arrConditions[]='Attendance.classId='.$arrOptions['classId'];
            }

            if(!empty($arrOptions['sectionId'])){
                $arrConditions[]='Attendance.sectionId='.$arrOptions['sectionId'];
            }
            if(!empty($arrOptions['startDate'])){
                $arrConditions[]='Attendance.attendanceDate>=\''.$arrOptions['startDate'].'\'';
            }

            if(!empty($arrOptions['endDate'])){
                $arrConditions[]='Attendance.attendanceDate<=\''.$arrOptions['endDate'].'\'';
            }

            $arrConditions[]='Attendance.status>=0';
            $varWhere=' WHERE '.implode(' AND ', $arrConditions);

            $query='SELECT count(DISTINCT Attendance.attendanceDate) totalWorkingDays 
                FROM '.$arrOptions['table'].' Attendance'.$varWhere;

            $arrData=$this->get_row_record($query);

            return $arrData;

        }


        public function get_staff_class_section_list($staffId){
            $queryExtra='';
            if($staffId!=1)
                $queryExtra =   'INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=ClassSectionMap.classId
                        AND AttendanceManager.sectionId=ClassSectionMap.sectionId AND AttendanceManager.staffId='.$staffId.' AND AttendanceManager.isActive=\'1\'';

            $query='SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id 
                        FROM classes Class 
                        INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' 
                        INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' '.$queryExtra.' ORDER BY Class.flow,ClassSection.flow';

            $arrStaffClassSectionList=$this->findAll($query);
            return $arrStaffClassSectionList;
        }
// END Attendance Model Class

/* End of file attendance_model.php */
/* Location: ./system/application/models/admin/attendance_model.php */
}

?>
