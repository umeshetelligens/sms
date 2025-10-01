<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * TimeTable Model Class
 * This Class Represents the TimeTable Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      School
 * @author		Deepesh
 */
class TimeTable_model extends MY_Model{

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

        public function get_student_daily_attendance_lecture($arrOptions){
	
            $classId=$sectionId=$attendanceDate='';
            $arrLectureData=array();
            if(!empty($arrOptions['classId']))
                $classId=$arrOptions['classId'];
            if(!empty($arrOptions['sectionId']))
                $sectionId=$arrOptions['sectionId'];
            if(!empty($arrOptions['attendanceDate']))
                $attendanceDate=$arrOptions['attendanceDate'];

            if(!empty($classId) && !empty($sectionId) && !empty($attendanceDate)){
                $query='SELECT * FROM acedemic_years AY WHERE DATE(AY.startDate)<=\''.$attendanceDate.'\' AND DATE(AY.endDate)>=\''.$attendanceDate.'\' ';
                $arrAcademicYearData=$this->findAll($query);

                if(!empty($arrAcademicYearData)){
                    $academicYearId=$arrAcademicYearData[0]['id'];
                    $weekDay=date('N',strtotime($attendanceDate));
                    $query='SELECT LTT.id lectureTimeTableId, LTI.name,LTI.startTime,LTI.endTime FROM lecture_time_table LTT 
                            INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id 
                                AND LTT.academicYearId='.$academicYearId.' AND LTT.classId='.$classId.'
                                AND LTT.sectionId='.$sectionId.' AND LTT.weekDay='.$weekDay.'
                                ORDER BY LTI.startTime ASC
                            ';
						
                    $arrLectureData=$this->common_model->findAll($query);
                }
            }

            return $arrLectureData;
        }
        
        
        
        
// END City Model Class

/* End of file TimeTable_model.php */
/* Location: ./system/application/models/admin/TimeTable_model.php */
}

?>
