<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class TimeTable extends MY_Controller {

	/**
	 * TimeTable controller.
	 * map to /TimeTable/<method_name>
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

        public function staff_time_table(){
            $this->data['view_file_path']=$this->uri->segments[1].'/staff';
            $this->staff($this->userId);
        }

        public function staff($staffId){
            $query="SELECT Staff.*
            FROM staffs Staff WHERE id=$staffId AND id!=1
            ";

            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $academicYearId=0;$printInput=0;
            if($this->input->get('academicYearId',TRUE))
                $academicYearId=$this->input->get('academicYearId',TRUE);
            if($this->input->get('printInput',TRUE))
                $printInput=$this->input->get('printInput',TRUE);

            if(!empty($academicYearId)){
                //get academic year details
                $query='SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId;

                $arrAcademicYearDetails =   $this->common_model->findAll($query);
                if(!empty($arrAcademicYearDetails))
                {
                   $query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,CONCAT(Class.name,\'-\',ClassSection.name) classSectionName,AY.name acedemicYearName FROM lecture_time_table LTT
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                                AND AY.id='.$academicYearId.' AND LTT.staffId='.$staffId.'
                            INNER JOIN classes Class ON Class.id=LTT.classId
                            INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                            INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id ORDER BY LTI.startTime ASC';
                    $arrTimeTableData       =   $this->common_model->findAll($query);
                    if(!empty($arrTimeTableData)){
                        
                        $this->data['acedemicYearName']       =   $arrTimeTableData[0]['acedemicYearName'];
                    }
                    $this->set_staff_time_table_data($arrTimeTableData);
                }
                
            }
            $this->data['academicYearId'] = html_escape($academicYearId);
            $this->data['staffId']            =   html_escape($staffId);
            $this->data['printDiv']            =   $printInput;
            $this->data['acedemicYears']        =   $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            
            

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
        }

        private function set_staff_time_table_data($arrTimeTableData){

            $arrTimeInterval    =array();
			
            $arrWeekLectureData    =array();
            if(!empty($arrTimeTableData)){
                for($i=0; $i<count($arrTimeTableData); $i++){
                    $lectureTime=date('H:i',strtotime($arrTimeTableData[$i]['startTime'])).' - '.date('H:i',strtotime($arrTimeTableData[$i]['endTime']));
                        
                    if(!empty($arrTimeTableData[$i]['timeIntervalName'])){
                        $lectureTime=$arrTimeTableData[$i]['timeIntervalName'].'<br/>('.$lectureTime.')';
                    }    

                    $arrTimeInterval[$arrTimeTableData[$i]['lectureIntervalId']]=$lectureTime;
                    if(!empty($arrTimeTableData[$i]['lectureDate']))
                        $arrWeekLectureData[$arrTimeTableData[$i]['lectureDate']][$arrTimeTableData[$i]['lectureIntervalId']]=$arrTimeTableData[$i];
                    else
                        $arrWeekLectureData[$arrTimeTableData[$i]['lectureIntervalId']][$arrTimeTableData[$i]['weekDay']]=$arrTimeTableData[$i];
                }
            }
            //echo '<pre>';print_r($arrTimeInterval);print_r($arrWeekLectureData);die;
            $this->data['arrTimeInterval']=$arrTimeInterval;
            $this->data['arrWeekDays']          =   unserialize(WEEK_DAYS);
            $this->data['arrWeekLectureData']=$arrWeekLectureData;
        }

        public function student_time_table(){
            $this->data['view_file_path']=$this->uri->segments[1].'/student';
            $this->student($this->userId);
        }
        public function student($studentId){
            $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId."
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";


            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            $printInput=0;
            if($this->input->get('printInput',TRUE))
                $printInput=$this->input->get('printInput',TRUE);

            $query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,CONCAT(Class.name,\'-\',ClassSection.name) classSectionName ,
                            Staff.firstName,Staff.middleName,Staff.lastName,AY.name acedemicYearName
                            FROM lecture_time_table LTT
                            INNER JOIN students Student ON Student.academicYearId=LTT.academicYearId 
                             AND Student.id='.$studentId.' AND LTT.classId=Student.classId AND LTT.sectionId=Student.sectionId
                            INNER JOIN classes Class ON Class.id=LTT.classId
                            INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                            INNER JOIN staffs Staff ON Staff.id=LTT.staffId
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                            INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id ORDER BY LTI.startTime ASC';
			$this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
			
            $arrTimeTableData       =   $this->common_model->findAll($query);
            if(!empty($arrTimeTableData)){
                $this->data['classSectionName']       =   $arrTimeTableData[0]['classSectionName'];
                $this->data['acedemicYearName']       =   $arrTimeTableData[0]['acedemicYearName'];
            }
            $this->set_staff_time_table_data($arrTimeTableData);

            $this->data['studentId']            =   $studentId;
            $this->data['printDiv']            =   $printInput;

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function class_time_table(){
            $academicYearId=0;$classId=0;$sectionId=0;$printInput=0;$classSectionId='0-0';
            if($this->input->get('academicYearId',TRUE))
                $academicYearId=$this->input->get('academicYearId',TRUE);

            if($this->input->get('printInput',TRUE))
                $printInput=$this->input->get('printInput',TRUE);

            if($this->input->get('classSectionId',TRUE)){
                $classSectionId=$this->input->get('classSectionId',TRUE);
                $arrClassSection=explode("-",$this->input->get('classSectionId',TRUE));
                $classId=$arrClassSection[0];
                $sectionId=$arrClassSection[1];
            }

            $query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,CONCAT(Class.name,\'-\',ClassSection.name) classSectionName ,
                            Staff.firstName,Staff.middleName,Staff.lastName,AY.name acedemicYearName
                            FROM lecture_time_table LTT
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                             AND AY.id='.$academicYearId.' AND LTT.classId='.$classId.' AND LTT.sectionId='.$sectionId.'
                            INNER JOIN classes Class ON Class.id=LTT.classId
                            INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                            INNER JOIN staffs Staff ON Staff.id=LTT.staffId
                            INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id ORDER BY LTI.startTime ASC';

            $arrTimeTableData       =   $this->common_model->findAll($query);
            if(!empty($arrTimeTableData)){
                $this->data['classSectionName']       =   $arrTimeTableData[0]['classSectionName'];
                $this->data['acedemicYearName']       =   $arrTimeTableData[0]['acedemicYearName'];
            }
			$this->data['arrTimeInterval']      =   $this->common_model->findAll('SELECT * FROM lecture_time_interval WHERE isActive=\'1\'');
		// pr($arrTimeTableData);
		// die;
			
            $this->set_staff_time_table_data($arrTimeTableData);
            $this->data['academicYearId']       =   $academicYearId;
            $this->data['classSectionId']       =   $classSectionId;
            $this->data['printDiv']       =   $printInput;
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            
            $this->data['acedemicYears']        =   $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));            
        }

        public function lecture_attendance_listing($start_limit=0){

            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['academicYearId']))
                    $arrConditions[]    =   'AY.id='.$arrFilterSelected['academicYearId'];
                if(!empty($arrFilterSelected['lectureIntervalId']))
                    $arrConditions[]    =   'LTI.id='.$arrFilterSelected['lectureIntervalId'];
                if(!empty($arrFilterSelected['subjectId']))
                    $arrConditions[]    =   'LTT.subjectId='.$arrFilterSelected['subjectId'];

                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'LTT.classId='.$arrClassSection[0];
                    $arrConditions[]    =   'LTT.sectionId='.$arrClassSection[1];
                }

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }
            $query="SELECT AY.name academicYearName,CONCAT(Class.name,'-',ClassSection.name) classSectionName, 
                    LTI.startTime,LTI.endTime,LTT.weekDay,Subject.name subjectName,
                    AssignedStaff.firstName assignedStaffFirstName,AssignedStaff.middleName assignedStaffMiddleName,
                    AssignedStaff.lastName assignedStaffLastName,
                    Staff.firstName,Staff.middleName,Staff.lastName,LA.*
                     FROM lecture_attendance LA
                    INNER JOIN lecture_time_table LTT ON LTT.id=LA.lectureTimeTableId
                    INNER JOIN lecture_time_interval LTI ON LTI.id=LTT.lectureIntervalId
                    INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                    INNER JOIN classes Class ON Class.id=LTT.classId
                    INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                    INNER JOIN staffs AssignedStaff ON AssignedStaff.id=LA.assignedStaffId
                    INNER JOIN staffs Staff ON Staff.id=LA.attaindedStaffId".$varWhereClause;

            $this->get_records($start_limit, $query);
            

            $arrFilters =   array();

            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM acedemic_years WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,CONCAT(startTime,\'-\',endTime) name FROM lecture_time_interval WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Time Interval',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['lectureIntervalId'])?$arrFilterSelected['lectureIntervalId']:'');
            $arrFilters[]  =   array('title'=>'Time Interval','type'=>'dropdown','options'=>array('name'=>'filters[lectureIntervalId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            

            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM subjects WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Subject',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['subjectId'])?$arrFilterSelected['subjectId']:'');
            $arrFilters[]  =   array('title'=>'Subject','type'=>'dropdown','options'=>array('name'=>'filters[subjectId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->data['arrFilters']   =   $arrFilters;
            $this->data['arrWeekDays']          =   unserialize(WEEK_DAYS);
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function manage_lecture_attendance(){

            $lectureDate=date('Y-m-d');
            if($this->input->get('lectureDate',TRUE))
                $lectureDate=$this->input->get('lectureDate',TRUE);

            $classId=$sectionId=0;
            if($this->input->get('classSectionId',TRUE)){
                $arrClassSection=explode("-",$this->input->get('classSectionId',TRUE));
                $classId=$arrClassSection[0];
                $sectionId=$arrClassSection[1];
            }

            if($this->input->post('publish',TRUE)){
                $lectureDate=$this->input->post('lectureDate',TRUE);
                $arrClassSection=explode("-",$this->input->post('classSectionId',TRUE));
                $classId=$arrClassSection[0];
                $sectionId=$arrClassSection[1];

                $arrLectureTimeTableId=$this->input->post('recordId',TRUE);
                $arrLectureStaffId=$this->input->post('attaindedStaffId',TRUE);
                $arrLectureTopic=$this->input->post('lectureTopic',TRUE);
                $arrLectureRemark=$this->input->post('lectureRemark',TRUE);
                $arrAssignedStaffId=$this->input->post('assignedStaffId',TRUE);
                $arrAssignedSubjectId=$this->input->post('assignedSubjectId',TRUE);
                $arrStudiedSubjectId=$this->input->post('studiedSubjectId',TRUE);
                
               
                if(!empty($arrLectureTimeTableId)){
                    foreach($arrLectureTimeTableId as $lectureTimeTableId){
                        $arrLectureAttendanceData   =   array();
                        $arrLectureAttendanceData['lectureTimeTableId']=$lectureTimeTableId;
                        $arrLectureAttendanceData['assignedStaffId']=$arrAssignedStaffId[$lectureTimeTableId];
                        $arrLectureAttendanceData['attaindedStaffId']=$arrLectureStaffId[$lectureTimeTableId];
                        $arrLectureAttendanceData['assignedSubjectId']=$arrAssignedSubjectId[$lectureTimeTableId];
                        $arrLectureAttendanceData['studiedSubjectId']=$arrStudiedSubjectId[$lectureTimeTableId];
                        $arrLectureAttendanceData['lectureDate']=$lectureDate;
                        $arrLectureAttendanceData['lectureTopic']=$arrLectureTopic[$lectureTimeTableId];
                        $arrLectureAttendanceData['lectureRemark']=$arrLectureRemark[$lectureTimeTableId];

                        $query='SELECT * FROM lecture_attendance LA WHERE LA.lectureTimeTableId='.$lectureTimeTableId.' AND LA.lectureDate=\''.$lectureDate.'\'';
                        
                        $arrRecords=$this->common_model->findAll($query);
                        //print_r($arrLectureAttendanceData);die;
                        if(!empty($arrRecords)){
                            $arrConditions=array('id'=>$arrRecords[0]['id']);
                            $this->common_model->update('lecture_attendance',$arrLectureAttendanceData,$arrConditions);
                        }else{
                            $this->common_model->insert('lecture_attendance',$arrLectureAttendanceData);
                        }
                        $arrMessages[]     ='Lecture attendance has been updated';$hasError=false;
                    }


                }
            }
            $classSectionId=$classId.'-'.$sectionId;

            $lectureWeekDay=date('N',strtotime($lectureDate));
            $query="SELECT LTI.startTime,LTI.endTime,Subject.name subjectName,
                        Staff.firstName,Staff.middleName,LTT.staffId assignedLTTStaffId,LTT.subjectId assignedLTTSubjectId,Staff.lastName,LTT.weekDay,LTT.id timeTableId,
                        LA.* 
                        FROM lecture_time_table LTT
                        INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                            AND ('$lectureDate' BETWEEN AY.startDate AND AY.endDate) AND LTT.weekDay=$lectureWeekDay AND LTT.classId=$classId AND LTT.sectionId=$sectionId
                        INNER JOIN lecture_time_interval LTI ON LTI.id=LTT.lectureIntervalId
                        INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                        INNER JOIN staffs Staff ON Staff.id=LTT.staffId
                        LEFT JOIN lecture_attendance LA ON LA.lectureTimeTableId=LTT.id  AND LA.lectureDate='$lectureDate' ORDER BY LTI.startTime ASC
                        ";
            $arrRecords=$this->common_model->findAll($query);   
            //echo '<pre>';print_r($arrRecords);  
            $this->data['arrRecords']=   $arrRecords;    
            $this->data['lectureDate']=   $lectureDate; 
            $this->data['classSectionId']=   $classSectionId;  
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $this->data['arrStaffs']            =   $this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND isActive=\'1\' AND (id!=1)');
            $this->data['arrSubjects']           =  $this->common_model->findAll('SELECT id,name FROM subjects WHERE isActive=\'1\'');
             $this->data['arrMessages']=$arrMessages;
            $this->data['arrWeekDays']          =   unserialize(WEEK_DAYS);
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function parent_child_time_table($id){
            $this->validate_parent_child($id);
            $this->data['view_file_path']=$this->uri->segments[1].'/student';
            $this->student($id);
        }

        public function lecture_report($start_limit=0){
            $this->load->helper('date');
			$sessData = $this->session->all_userdata();
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $academicYearId=0;
            $classId=0;
			$arrTimeTableData = '';
			unset($this->set_staff_time_table_data);
            $sectionId=0;

            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
     
                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $classId    =   $arrClassSection[0];
                    $sectionId    =   $arrClassSection[1];
					$arrConditions[] = ' LTT.classId='.$classId.' AND LTT.sectionId='.$sectionId ;
                }
          
                if(!empty($arrFilterSelected['lectureStartDate']))
                    $arrConditions[]    =   'LA.lectureDate>= DATE(\''.$arrFilterSelected['lectureStartDate'].'\')';

                if(!empty($arrFilterSelected['lectureEndDate']))
                    $arrConditions[]    =   'LA.lectureDate<= DATE(\''.$arrFilterSelected['lectureEndDate'].'\')';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
				
				$query='SELECT LA.*, LTI.startTime, LTI.endTime, Subject.name subjectName, CONCAT(Class.name,\'-\',ClassSection.name) classSectionName, Staff.firstName, Staff.middleName, Staff.lastName, LTT.lectureIntervalId
				FROM 
				lecture_attendance LA
				LEFT JOIN lecture_time_table LTT ON LTT.id=LA.lectureTimeTableId
				INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
				INNER JOIN classes Class ON Class.id=LTT.classId
				INNER JOIN subjects Subject ON Subject.id=LA.studiedSubjectId
				INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
				INNER JOIN staffs Staff ON Staff.id=LA.attaindedStaffId
				LEFT JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id AND AY.id='.$sessData['academic_year'].'   '.$varWhereClause.' ORDER BY LA.lectureDate DESC, LTI.startTime ASC';

				$arrTimeTableData       =   $this->common_model->findAll($query);
		
				$this->set_staff_time_table_data($arrTimeTableData);
				
            }


            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
			
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           
            $selValue =  html_escape(!empty($arrFilterSelected['lectureStartDate'])?$arrFilterSelected['lectureStartDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[lectureStartDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['lectureEndDate'])?$arrFilterSelected['lectureEndDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[lectureEndDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
			
		
            $this->data['date_string']   =   '%d-%m-%Y (%D)';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));      
        }

        public function staff_lecture_report_listing($start_limit=0){
			
			$sessData = $this->session->all_userdata();
            $this->load->helper('date');
            $arrFilterSelected  =   array();
            $varWhereClause =   '';

            $academicYearId=0;$classId=0;$sectionId=0;
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();

                if(!empty($arrFilterSelected['staffId']))
                    $arrConditions[]    =   'Staff.id='.$arrFilterSelected['staffId'];

                if(!empty($arrFilterSelected['lectureStartDate']))
                    $arrConditions[]    =   'LA.lectureDate>= DATE(\''.$arrFilterSelected['lectureStartDate'].'\')';

                if(!empty($arrFilterSelected['lectureEndDate']))
                    $arrConditions[]    =   'LA.lectureDate<= DATE(\''.$arrFilterSelected['lectureEndDate'].'\')';

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

          $query='        SELECT 
                            Staff.firstName,Staff.middleName,Staff.lastName,Staff.username,Staff.id staffId,
                            COUNT(0) totalLectureAttained
                            FROM 
                            lecture_attendance LA
                            INNER JOIN lecture_time_table LTT ON LTT.id=LA.lectureTimeTableId
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                             AND AY.id='.$sessData['academic_year'].'                             
                            INNER JOIN staffs Staff ON Staff.id=LA.attaindedStaffId
                            '.$varWhereClause.' GROUP BY Staff.id

                        ';

            $this->get_records($start_limit, $query);
            if(!empty($this->data['data_records']) && count($this->data['data_records'])>0){
                foreach($this->data['data_records'] as $key=>$arrData){
                    $totalLectureAssigned=0;
                    $query='        SELECT 
                                    COUNT(0) totalLectureAssigned
                            FROM 
                            lecture_attendance LA
                            INNER JOIN lecture_time_table LTT ON LTT.id=LA.lectureTimeTableId
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                             AND AY.id='.$academicYearId.'                             
                            INNER JOIN staffs Staff ON Staff.id=LA.assignedStaffId AND Staff.id ='.$arrData['staffId'].'
                            '.$varWhereClause.' GROUP BY Staff.id

                        ';
                       $arrAssignedStaffData= $this->common_model->findAll($query);
                       if(!empty($arrAssignedStaffData)){
                            $totalLectureAssigned=$arrAssignedStaffData[0]['totalLectureAssigned'];
                       }

                       $this->data['data_records'][$key]['totalLectureAssigned']=$totalLectureAssigned;

                }
            }
            $arrFilters =   array();

            $arrSelectOptions     = $this->common_model->findAll('SELECT id,CONCAT(firstName,\' (\',username,\')\') name FROM staffs WHERE staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND isActive=\'1\' AND (id!=1)');
            $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:'');
            $arrFilters[]  =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           
            $selValue = html_escape(!empty($arrFilterSelected['lectureStartDate'])?$arrFilterSelected['lectureStartDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[lectureStartDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['lectureEndDate'])?$arrFilterSelected['lectureEndDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[lectureEndDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['date_string']   =   '%d-%m-%Y (%D)';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        }
}

/* End of file timetable.php */
/* Location: ./application/controllers/timetable.php */