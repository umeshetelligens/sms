<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Attendance extends MY_Controller {

	/**
	 * Attendance controller.
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Attendance/<method_name>
	 */
    
    
        /**
        * The default constructor.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');   
                $this->load->model('attendance_model');       
        }

        public function class_attendance_manager_listing($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $arrConditions  =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                
               
                if(!empty($arrFilterSelected['staffId']))
                    $arrConditions[]    =   'Staff.id='.$arrFilterSelected['staffId'];

                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'Class.id='.$arrClassSection[0];
                    $arrConditions[]    =   'ClassSection.id='.$arrClassSection[1];
                }
                
            }
            if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

            $query="SELECT AM.id,CONCAT(Class.name,'-',ClassSection.name) classSectionName,Staff.email
                    ,Staff.username,Staff.firstName ,AM.isActive
                    FROM attendance_managers AM 
                    INNER JOIN staffs Staff ON Staff.id=AM.staffId
                    INNER JOIN classes Class ON Class.id=AM.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=AM.sectionId
                    ".$varWhereClause;
            $this->get_records($start_limit, $query);
            
            $arrFilters =   array();
            $arrSelectOptions     =$this->common_model->get_staff_list();
            $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:'');
            $arrFilters[]  =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

            

            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function add_class_attendance_manager(){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true;      
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('staffId', 'Staff','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                    $arrClassSection=$this->input->post('classSectionId',TRUE);
                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Data']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['isActive']    =   '0';
                    }
                    //print_r($this->data['Data']);die;
                    $arrMessages[]     =$this->lang->line('classAttendanceManagerAdded');$hasError=false;
                    foreach($arrClassSection as $classSectionId){
                        if(!empty($classSectionId)){
                            $arrCSIc=explode('-',$classSectionId);
                            $this->data['Data']['classId'] =   $arrCSIc[0];
                            $this->data['Data']['sectionId'] =   $arrCSIc[1];
                            if(!$this->_class_attendance_manager_exist($this->data['Data']))
                                $Id=$this->common_model->insert('attendance_managers',$this->data['Data'], 1);
                        }
                    }
                    unset($this->data['Data']);
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            
            $this->data['staffs']     =$this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE staffTypeId IN ('.ATTENDANCE_FACULTY_TYPE.') AND isActive=\'1\' AND id!=1');
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }  

        private function _class_attendance_manager_exist($arrData, $id=0){
            $arrData=$this->common_model->findAll('SELECT * FROM attendance_managers WHERE id!='.$id.' AND staffId='.$arrData['staffId'].' AND classId='.$arrData['classId'].' AND sectionId='.$arrData['sectionId']);
            if(!empty($arrData))
            return true;
            else
            return false;                
        }      
        
        public function edit_class_attendance_manager($id){
            $this->load->model('common_model');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('staffId', 'Staff','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
               
                if ($this->form_validation->run() != FALSE)
                {
                    
                    $this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
                    
                    $arrClassSection=explode('-',$this->input->post('classSectionId',TRUE));
                    $this->data['Data']['classId'] =   $arrClassSection[0];
                    $this->data['Data']['sectionId'] =   $arrClassSection[1];

                    if($this->input->post('isActive',TRUE))
                    {
                        $this->data['Data']['isActive']    =   '1';
                    }
                    else
                    {
                        $this->data['Data']['isActive']    =   '0';
                    }

                   

                    
                    $arrConditions=array('id'=>$id);
                    if(!$this->_class_attendance_manager_exist($this->data['Data'], $id)){
                        $this->common_model->update('attendance_managers',$this->data['Data'],$arrConditions);
                        $arrMessages[]    =$this->lang->line('classAttendanceManagerUpdated');$hasError=false;
                    }else{
                        $arrMessages[]=$this->lang->line('classAttendanceManagerExist');
                    }

                    unset($this->data['Data']);

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            //reterive the records by using the primary key
            $query="SELECT staffId,isActive,CONCAT(classId,'-',sectionId) classSectionId FROM attendance_managers WHERE id=".$id;
            
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            
            unset($this->data['query']);
            
            $this->data['staffs']     =$this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE isActive=\'1\' AND id!=1');
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function manage_staff_attendance_listing($start_limit=0){
            $this->load->helper('date');
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected['startDate']))
                    $arrConditions[]    =   'AttendanceStaff.attendanceDate>=\''.$arrFilterSelected['startDate'].'\'';

                if(!empty($arrFilterSelected['endDate']))
                    $arrConditions[]    =   'AttendanceStaff.attendanceDate<=\''.$arrFilterSelected['endDate'].'\'';

                if(!empty($arrFilterSelected['staffId']))
                    $arrConditions[]    =   'Staff.id='.$arrFilterSelected['staffId'];

                

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


            $query="SELECT AttendanceStaff.id,Staff.email
                    ,Staff.username,Staff.name,Staff.firstName,AttendanceStaff.attendanceDate,AttendanceStaff.status,
                    AttendanceStaff.comment
                    FROM attendance_staff AttendanceStaff 
                    INNER JOIN staffs Staff ON Staff.id=AttendanceStaff.staffId $varWhereClause
                    ORDER BY AttendanceStaff.attendanceDate DESC
                    ";
            $this->get_records($start_limit, $query);

            $arrFilters =   array();
            
            $selValue = html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
            $arrFilters[] = array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue = html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
            
            $arrSelectOptions     =$this->common_model->get_staff_list();
            $arrSelectOptions           =   $this->selected_input_options('Staff',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['staffId'])?$arrFilterSelected['staffId']:'');
            $arrFilters[]  =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
           

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['date_string']   =   '%d-%m-%Y (%D)';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function manage_staff_daily_attendance(){
            $attendanceDate     =   date('Y-m-d');
            //echo '<pre>';print_r($_POST);echo '</pre>';
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('attendanceDateSubmit',TRUE) || $this->input->post('submitAttendance',TRUE))
            {
                    
                    $this->form_validation->set_rules('attendanceDate', 'Attendance Date','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $attendanceDate     =   $this->input->post('attendanceDate',TRUE);

                        if($this->input->post('submitAttendance',TRUE)){
                            $arrStaffId   =   $this->input->post('recordId',TRUE);//staffId-recordId
                            if(is_array($arrStaffId) && count($arrStaffId)){
                                $this->_update_staff_daily_attendance($attendanceDate, $arrStaffId);
                                $arrMessages[]=$this->lang->line('staffsAttendanceUpdated');$hasError=false;
                            }else{
                                $arrErrors=array();
                                $arrErrors[]    =   'No Staff Selected';
                                //$this->data['message']=implode(',', $arrErrors);
                                $arrMessages=$arrErrors;
                            }
                        }

                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
            }
            $this->data['attendanceDate']   =  html_escape($attendanceDate);

            if(!empty($attendanceDate)){
                $this->_get_staff_attendances($attendanceDate);
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));            
            
        }

        private function _get_staff_attendances($attendanceDate){
            $this->load->helper('date');
            $query  =   'SELECT Staff.id staffId,Staff.email,Staff.username,Staff.name,Staff.isActive staffStatus 
                        ,AttendanceStaff.id,AttendanceStaff.attendanceDate,AttendanceStaff.status,AttendanceStaff.comment
                         FROM staffs Staff
                         LEFT JOIN attendance_staff AttendanceStaff ON Staff.id=AttendanceStaff.staffId AND Staff.isActive=\'1\' 
                         AND AttendanceStaff.attendanceDate=\''.$attendanceDate.'\'
                         
                         WHERE Staff.id!=1 ORDER BY Staff.name ASC
                        ';
						//WHERE Staff.id!=1 ORDER BY Staff.name ASC
            $this->data['date_string']   =   '%d-%m-%Y (%D)';            
            $this->data['data_records']     =$this->common_model->findAll($query);
            

        }

        private function _update_staff_daily_attendance($attendanceDate, $arrStaffId){
            for($i=0; $i<count($arrStaffId); $i++){
                $staffId    =   $arrStaffId[$i];
                if($staffId!=1){
                    $comment    =   $this->input->post('comment_'.$staffId,TRUE);
                    $status    =   ($this->input->post('status_'.$staffId,TRUE)==1)?'1':'0';

                    $arrData    =   array();
                    $arrData['status']    =   $status;
                    $arrData['comment']    =   $comment;
                    $arrData['staffId']    =   $staffId;
                    $arrData['attendanceDate']    =   $attendanceDate;

                    $this->_create_update_staff_attendance($arrData);

                    /*$query  =   'SELECT id FROM attendance_staff WHERE staffId='.$staffId.' AND attendanceDate=\''.$attendanceDate.'\'';
                    $arrStaffAttendance=$this->common_model->get_row_record($query);
                    if(empty($arrStaffAttendance)){
                        //insert
                        $arrData['staffId']    =   $staffId;
                        $arrData['attendanceDate']    =   $attendanceDate;
                        $this->common_model->insert('attendance_staff',$arrData);
                    }else{
                        //update
                        $arrConditions  =   array('id'=>$arrStaffAttendance['id']);
                        $this->common_model->update('attendance_staff',$arrData,$arrConditions);
                    }*/
                }
            }
        }
		
        private function _create_update_staff_attendance($arrDetails){
            $status=$arrDetails['status'];
			$comment=$arrDetails['comment'];
            $attendanceDate=$arrDetails['attendanceDate'];
			$staffId=$arrDetails['staffId'];

            $arrData    =   array();
            $arrData['status']    =   $status;
            $arrData['comment']    =   $comment;
            $isValid    =   $this->_is_staff_id_exist($staffId);

            if($isValid){
                $query  =   'SELECT id FROM attendance_staff WHERE staffId='.$staffId.' AND attendanceDate=\''.$attendanceDate.'\'';
                $arrStaffAttendance=$this->common_model->get_row_record($query);
                if(empty($arrStaffAttendance)){
                    //insert
                    $arrData['staffId']    =   $staffId;
                    $arrData['attendanceDate']    =   $attendanceDate;
                    $this->common_model->insert('attendance_staff',$arrData);
                }else{
                    //update
                    $arrConditions  =   array('id'=>$arrStaffAttendance['id']);
                    $this->common_model->update('attendance_staff',$arrData,$arrConditions);
                }
            }
        }

        private function _is_staff_id_exist($staffId){
            $isValid    =   true;

            $query='SELECT Staff.id
                FROM  staffs Staff
               WHERE Staff.id='.$staffId;

            $arrAttendance=$this->common_model->get_row_record($query);
            if(empty($arrAttendance))
                $isValid    =   false;
                
            return $isValid;
            
        }

        public function edit_staff_attendance($id){
            $this->load->model('common_model');
            $this->load->helper('date');
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('submit',TRUE))
            {
				$this->data['Data']['comment'] =   $this->input->post('comment',TRUE);
				
				$this->data['Data']['status']    =   ($this->input->post('status',TRUE)=='1')?'1':'0';

				$arrMessages[]    =$this->lang->line('staffAttendanceUpdated');$hasError=false;
				$arrConditions=array('id'=>$id);
				$this->common_model->update('attendance_staff',$this->data['Data'],$arrConditions);
				unset($this->data['Data']);
            }
            //reterive the records by using the primary key
            $query  =   'SELECT Staff.id staffId,Staff.email,Staff.username,Staff.firstName 
                        ,AttendanceStaff.id,AttendanceStaff.attendanceDate,AttendanceStaff.status,AttendanceStaff.comment
                         FROM staffs Staff
                         INNER JOIN attendance_staff AttendanceStaff ON Staff.id=AttendanceStaff.staffId  
                         AND AttendanceStaff.id='.$id.'
                        ';
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            
            unset($this->data['query']);
            $this->data['date_string']   =   '%d-%m-%Y (%D)';  
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function manage_student_attendance_listing($start_limit=0){
            $this->load->helper('date');
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                
                if(!empty($arrFilterSelected['startDate']))
                    $arrConditions[]    =   'AttendanceStudent.attendanceDate>=\''.$arrFilterSelected['startDate'].'\'';

                if(!empty($arrFilterSelected['endDate']))
                    $arrConditions[]    =   'AttendanceStudent.attendanceDate<=\''.$arrFilterSelected['endDate'].'\'';

                if(!empty($arrFilterSelected['srId']))
                    $arrConditions[]    =   'Student.srId='.$arrFilterSelected['srId'];

                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }

            $queryExtra =   '';
            if($this->userId!=1)
                $queryExtra =   'INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Student.classId
                        AND AttendanceManager.sectionId=Student.sectionId AND AttendanceManager.staffId='.$this->userId.' AND AttendanceManager.isActive=\'1\'';

            $query="SELECT AttendanceStudent.id,Student.rollNo,Student.srId
                    ,Student.name,AttendanceStudent.attendanceDate,AttendanceStudent.status,
                    AttendanceStudent.comment,CONCAT(Class.name,'-',ClassSection.name) classSectionName
                    FROM attendance_student AttendanceStudent 
                    INNER JOIN students Student ON Student.id=AttendanceStudent.studentId
                    INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    $queryExtra $varWhereClause
                    ORDER BY AttendanceStudent.attendanceDate DESC,Student.rollNo
                    ";
            $this->get_records($start_limit, $query);
            $arrFilters =   array();
            
            $selValue   =   html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
            $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue   = html_escape(  !empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
            $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
            
            $selValue   =  html_escape( !empty($arrFilterSelected['srId'])?$arrFilterSelected['srId']:'');
            $arrFilters[]  =   array('title'=>'S.R. ID.','type'=>'input','options'=>array('name'=>'filters[srId]','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['date_string']   =   '%d-%m-%Y (%D)';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function manage_student_daily_attendance(){
            $attendanceDate     =   date('Y-m-d');
            $classId=0;
			$sectionId=0;
            $selClassSection='';
            $hasLectureWiseAttendance=0;
			$lectureTimeTableId=0;
            $arrLectureData=array();
            if(defined('HAS_STUDENT_ATTENDANCE_LECTURE_WISE')){
                $hasLectureWiseAttendance=HAS_STUDENT_ATTENDANCE_LECTURE_WISE;
            }
            //echo '<pre>';print_r($_POST);echo '</pre>';
            $arrMessages=array();      
            $hasError=true; 
            if($this->input->post('attendanceDateSubmit',TRUE) || $this->input->post('submitAttendance',TRUE))
            {
				$this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
				if(!empty($hasLectureWiseAttendance)){
					$this->form_validation->set_rules('lectureTimeTableId', 'Lecture','required|alpha_numeric|strip_tags');
					$lectureTimeTableId=$this->input->post('lectureTimeTableId',TRUE);
				}
				$this->form_validation->set_rules('attendanceDate', 'Attendance Date','required|alpha_numeric|strip_tags');
			
				if ($this->form_validation->run() != FALSE)
				{
					$attendanceDate     =   $this->input->post('attendanceDate',TRUE);
					$classSectionId     =   $this->input->post('classSectionId',TRUE);
					$arrClassSectionId=explode('-', $classSectionId);
					
					$classId    =   $arrClassSectionId[0];
					$sectionId  =   $arrClassSectionId[1];
					$selClassSection=$classId.'-'.$sectionId;
												
					if($this->input->post('submitAttendance',TRUE)){
						
						$arrStudentId   =   $this->input->post('recordId',TRUE);//studentId-recordId
						if(is_array($arrStudentId) && count($arrStudentId)){
							$this->_update_student_daily_attendance($attendanceDate , $arrStudentId, $classId , $sectionId, $lectureTimeTableId);
							$arrMessages[]=$this->lang->line('studentsAttendanceUpdated');$hasError=false;
						}else{
							$arrErrors=array();
							$arrErrors[]    =   'No Student Selected';
							//$this->data['message']=implode(',', $arrErrors);
							$arrMessages=$arrErrors;
						}
					}
				}else{
					if(!empty($classSectionId)){
						$arrClassSectionId=explode('-', $classSectionId);
						$classId    =   $arrClassSectionId[0];
						$sectionId  =   $arrClassSectionId[1];
						$selClassSection=$classId.'-'.$sectionId;
					}
					$arrMessages=$this->form_validation->error_array();
				}

				if(!empty($lectureTimeTableId)){
					$this->load->model('timetable_model');
					$arrOptions=array('classId'=>$classId,'sectionId'=>$sectionId,'attendanceDate'=>$attendanceDate);
					$arrLectureData=$this->timetable_model->get_student_daily_attendance_lecture($arrOptions);
					//print_r($this->data['arrLectureData']);
				}
            }
           
            $this->data['classSection'] = $this->attendance_model->get_staff_class_section_list($this->userId);
            $this->data['classSection'] = array_merge(array(array('id'=>'','name'=>'Select Class')),$this->data['classSection']);
            $this->data['arrLectureData'] = array_merge(array(array('lectureTimeTableId'=>'','name'=>'Select Lecture')),$arrLectureData);
            
            //print_r($this->data['classSection']);
            $this->data['attendanceDate']   =   html_escape($attendanceDate);
            $this->data['hasLectureWiseAttendance']   =   $hasLectureWiseAttendance;
            $this->data['selClassSection']   =   html_escape($selClassSection);
            $this->data['lectureTimeTableId']   =   $lectureTimeTableId;

            if(!empty($attendanceDate) && !empty($classId) && !empty($sectionId)){
                $this->_get_student_attendances($attendanceDate , $classId , $sectionId, $lectureTimeTableId);
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));            
        }

        private function _get_student_attendances($attendanceDate, $classId , $sectionId, $lectureTimeTableId){
			
            $this->load->helper('date');

            $queryExtra =   '';
            if($this->userId!=1)
                $queryExtra =   'INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Student.classId
                        AND AttendanceManager.sectionId=Student.sectionId AND AttendanceManager.staffId='.$this->userId.' AND AttendanceManager.isActive=\'1\'';

           $query="SELECT AttendanceStudent.id,Student.rollNo,Student.srId
                    ,Student.name,AttendanceStudent.attendanceDate,AttendanceStudent.status,
                    AttendanceStudent.comment,CONCAT(Class.name,'-',ClassSection.name) classSectionName,
                    Student.id studentId,StudentDetail.fatherName,IF(Student.gender='F','D/O','S/O') guardianPrefix
                    FROM students Student
                    INNER JOIN acedemic_years AY ON AY.id=Student.academicYearId AND ('$attendanceDate' BETWEEN AY.startDate AND AY.endDate) AND Student.isActive='1'
                    INNER JOIN classes Class ON Class.id=Student.classId AND Class.id=$classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId AND ClassSection.id=$sectionId
                    $queryExtra
                    LEFT JOIN attendance_student AttendanceStudent ON Student.id=AttendanceStudent.studentId AND DATE(AttendanceStudent.attendanceDate)='".$attendanceDate."' AND AttendanceStudent.lectureTimeTableId=$lectureTimeTableId
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        
                    ORDER BY Student.name ASC
                    ";

            
            $this->data['date_string']   =   '%d-%m-%Y (%D)';            
            $this->data['data_records']     =$this->common_model->findAll($query);
            

        }

        private function _update_student_daily_attendance($attendanceDate , $arrStudentId, $classId , $sectionId, $lectureTimeTableId){
            
            for($i=0; $i<count($arrStudentId); $i++){
                $studentId    =   $arrStudentId[$i];
                //$isValid    =   $this->_is_valid_student_for_user($studentId);
                //if($isValid){
                    $comment    =   $this->input->post('comment_'.$studentId,TRUE);
                    $status    =   ($this->input->post('status_'.$studentId,TRUE)==1)?'1':'2';

                    $arrData    =   array();
                    $arrData['status']    =   $status;
                    $arrData['comment']    =   $comment;
                    $arrData['classId']    =   $classId;
                    $arrData['sectionId']    =   $sectionId;
                    $arrData['sectionId']    =   $sectionId;
                    $arrData['lectureTimeTableId']    =   $lectureTimeTableId;
                    
                    $arrData['studentId']           =   $studentId;
                    $arrData['attendanceDate']    =   $attendanceDate;

                    $this->_create_update_student_attendance($arrData);
                    /*$query  =   'SELECT id FROM attendance_student WHERE studentId='.$studentId.' AND attendanceDate=\''.$attendanceDate.'\'';
                    $arrAttendance=$this->common_model->get_row_record($query);
                    if(empty($arrAttendance)){
                        //insert
                        $arrData['studentId']    =   $studentId;
                        $arrData['attendanceDate']    =   $attendanceDate;
                        $this->common_model->insert('attendance_student',$arrData);
                    }else{
                        //update
                        $arrConditions  =   array('id'=>$arrAttendance['id']);
                        $this->common_model->update('attendance_student',$arrData,$arrConditions);
                    }*/
                //}
                
                
                
            
            }
        }

        private function _create_update_student_attendance($arrDetails){
            $classId=$arrDetails['classId'];$sectionId=$arrDetails['sectionId'];
            $status=$arrDetails['status'];$comment=$arrDetails['comment'];
            $attendanceDate=$arrDetails['attendanceDate'];$studentId=$arrDetails['studentId'];
            $lectureTimeTableId=!empty($arrDetails['lectureTimeTableId'])?$arrDetails['lectureTimeTableId']:0;
            $isValid    =   $this->_is_valid_student_for_user($studentId);
            if($isValid){
                $arrData    =   array();
                $arrData['status']    =   $status;
                $arrData['comment']    =   $comment;
                $arrData['classId']    =   $classId;
                $arrData['sectionId']    =   $sectionId;

                $query  =   'SELECT id FROM attendance_student WHERE studentId='.$studentId.' AND attendanceDate=\''.$attendanceDate.'\' AND lectureTimeTableId='.$lectureTimeTableId;
                $arrAttendance=$this->common_model->get_row_record($query);
                if(empty($arrAttendance)){
                    //insert
                    $arrData['studentId']    =   $studentId;
                    $arrData['lectureTimeTableId']    =   $lectureTimeTableId;
                    $arrData['attendanceDate']    =   $attendanceDate;
                    $this->common_model->insert('attendance_student',$arrData);
                }else{
                    //update
                    $arrConditions  =   array('id'=>$arrAttendance['id']);
                    $this->common_model->update('attendance_student',$arrData,$arrConditions);
                }
            }
            
        }

        //check student is valid for add attendance
        private function _is_valid_student_for_user($studentId){
            $isValid    =   true;
            if($this->userId!=1){
                $query='SELECT Student.id
                    FROM  students Student
                    INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Student.classId
                        AND AttendanceManager.sectionId=Student.sectionId AND AttendanceManager.staffId='.$this->userId.'
                        AND Student.id='.$studentId.' AND AttendanceManager.isActive=\'1\'';
            }else{
                $query='SELECT Student.id
                FROM  students Student
               WHERE Student.id='.$studentId;
               
            }

            $arrAttendance=$this->common_model->get_row_record($query);
            if(empty($arrAttendance))
                $isValid    =   false;
                
            return $isValid;
            
        }

        //check student is valid for add attendance
        private function _is_valid_student_attendance_for_user($attendanceId){
            $isValid    =   true;
            if($this->userId!=1){
                $query='SELECT Student.id
                    FROM  attendance_student AttendanceStudent 
                    INNER JOIN students Student ON Student.id=AttendanceStudent.studentId AND AttendanceStudent.id='.$attendanceId.'
                    INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Student.classId
                        AND AttendanceManager.sectionId=Student.sectionId AND AttendanceManager.staffId='.$this->userId.' AND AttendanceManager.isActive=\'1\'';

                $arrAttendance=$this->common_model->get_row_record($query);
                if(empty($arrAttendance))
                    $isValid    =   false;
            }
                
            return $isValid;
            
        }

        public function edit_student_attendance($id){
            $this->load->model('common_model');
            $this->load->helper('date');

            $arrMessages=array();      
            $hasError=true; 

            if($this->input->post('submit',TRUE))
            {
                
                    $isValid    =   $this->_is_valid_student_attendance_for_user($id);
                    if($isValid){
                        $this->data['Data']['comment'] =   $this->input->post('comment',TRUE);
                    
                        $this->data['Data']['status']    =   ($this->input->post('status',TRUE)=='1')?'1':'0';

                       

                        $arrMessages[]     =$this->lang->line('studentAttendanceUpdated');$hasError=false;
                        $arrConditions=array('id'=>$id);
                        $this->common_model->update('attendance_student',$this->data['Data'],$arrConditions);
                        unset($this->data['Data']);
                    }
                    

                

            }
            //reterive the records by using the primary key
            $queryExtra =   '';
            if($this->userId!=1)
                $queryExtra =   'INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Student.classId
                        AND AttendanceManager.sectionId=Student.sectionId AND AttendanceManager.staffId='.$this->userId.' AND AttendanceManager.isActive=\'1\'';

            $query="SELECT AttendanceStudent.id,Student.rollNo,Student.registrationNo
                    ,Student.firstName,AttendanceStudent.attendanceDate,AttendanceStudent.status,
                    AttendanceStudent.comment,CONCAT(Class.name,'-',ClassSection.name) classSectionName
                    FROM attendance_student AttendanceStudent 
                    INNER JOIN students Student ON Student.id=AttendanceStudent.studentId AND AttendanceStudent.id=$id
                    INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    $queryExtra
                    
                    ";
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
            
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            
            unset($this->data['query']);
            $this->data['date_string']   =   '%d-%m-%Y (%D)';  
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        //staff monthly attendance
        public function attendance_report(){
            $this->load->helper('date');
            $staffId=$this->userId;
            //$staffId=2;
            $startAttendanceYear    =   ATTENDANCE_START_YEAR;
            $endAttendanceYear      =   date('Y');

            $this->data['selectedYear'] =   $endAttendanceYear;
            $this->data['selectedMonth'] =   date('n');
            $this->data['arrYears']   =  get_years();

            $this->data['arrMonth']   =   get_months();

            //superadmin
            if($staffId==1){
                $this->data['staffs']     =$this->common_model->findAll('SELECT id,email,username,firstName FROM staffs WHERE id!=1');
                if(count($this->data['staffs']))
                    $staffId=$this->data['staffs'][0]['id'];
            }
            $this->data['selectedStaffId']    =   $staffId;

            $this->data['date_string']   =   '%d-%M-%Y (%D)';

            if($this->input->post('getReport',TRUE))
            {
                if(isset($this->data['arrMonth'][$this->input->post('month',TRUE)]))
                    $this->data['selectedMonth']    =   $this->input->post('month',TRUE);

                if(isset($this->data['arrYears'][$this->input->post('year',TRUE)]))
                    $this->data['selectedYear']    =   $this->input->post('year',TRUE);

                if($this->userId==1 && $this->input->post('staffId',TRUE))
                    $this->data['selectedStaffId']    =   $this->input->post('staffId',TRUE);
            }

            $this->data['arrYearMonthAllDates']   =   $this->get_all_date_in_month($this->data['selectedYear'], $this->data['selectedMonth']);
            $this->data['arrHolidayDateStrTime']   =   $this->get_all_holiday_strtime_between_dates($this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)]);
            $this->data['arrWeeklyOffDays']         =   unserialize(ATTENDANCE_WEEKLY_OFF_DAYS);

            $this->data['arrStaffLeaveDateStrTime']   =   $this->get_staff_leave_strtime_between_dates($this->data['selectedStaffId'],$this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)]);
            

            $this->data['arrStaffAttendanceDateStrTime']   =   $this->get_staff_attendance_between_dates($this->data['selectedStaffId'],$this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)]);
            //echo '<pre>';print_r($this->data);die;

            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
        }

        private function get_all_date_in_month($year, $month){
            $arrYearMonthAllDates   =   array();
            $startDate  =   $year.'-'.$month.'-01';
            $nextMonth=$month;
            while($nextMonth==$month){
                $arrYearMonthAllDates[] =   $startDate;
                $startDate=date('Y-m-d',strtotime('+1 day',strtotime($startDate)));
                $nextMonth  =   date('n',strtotime($startDate));
            }

            return $arrYearMonthAllDates;
        }

        private function get_all_holiday_strtime_between_dates($startDate, $endDate, $classId=0, $sectionId=0){
            $arrHolidayDateStrTime   =   array();
            $query='SELECT * FROM holidays Holiday WHERE ((Holiday.holidayStartDate>=\''.$startDate.'\' AND Holiday.holidayStartDate<=\''.$endDate.'\') OR Holiday.holidayEndDate>=\''.$startDate.'\' AND Holiday.holidayEndDate<=\''.$endDate.'\') AND Holiday.isActive=\'1\'';
            if(empty($classId))
                $query .=' AND Holiday.classId=0 AND Holiday.sectionId=0';
            else
                $query .=' AND Holiday.classId IN (0,'.$classId.') AND Holiday.sectionId IN (0,'.$sectionId.')';
            
            $arrHolidays     =$this->common_model->findAll($query);
            if($arrHolidays){
                for($i=0;$i<count($arrHolidays);$i++){
                    $arrAllDate=$this->_get_all_date_between_dates($arrHolidays[$i]['holidayStartDate'], $arrHolidays[$i]['holidayEndDate']);
                    foreach($arrAllDate as $hDate){
                        $arrHolidayDateStrTime[]  = strtotime($hDate);
                    }
                    
                }
            }

            return $arrHolidayDateStrTime;
        }

        private function _get_all_date_between_dates($startDate, $endDate){
            $arrAllDate=array();

            while(strtotime($startDate)<=strtotime($endDate)){
                $arrAllDate[]=$startDate;
                $startDate=date('Y-m-d',strtotime('+1 day',strtotime($startDate)));
            }
            return $arrAllDate;
        }

        private function get_all_exam_strtime_between_dates($startDate, $endDate){
            $arrDateStrTime   =   array();
            $query='SELECT * FROM exams Exam WHERE Exam.examDate>=\''.$startDate.'\' AND Exam.examDate<=\''.$endDate.'\' AND Exam.isActive=\'1\' GROUP BY Exam.examDate';

            
            $arrData     =$this->common_model->findAll($query);
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $arrDateStrTime[]  = strtotime($arrData[$i]['examDate']);
                }
            }

            return $arrDateStrTime;
        }

        private function get_staff_leave_strtime_between_dates($staffId,$startDate, $endDate){
            $arrStaffLeaveDateStrTime   =   array();
            $staffCondition='';
            if($staffId>0)
                $staffCondition='LeaveStaff.staffId='.$staffId.' AND ';

            $query='SELECT * FROM leave_staff LeaveStaff WHERE 
            '.$staffCondition.'
            (
                (LeaveStaff.startDate>=\''.$startDate.'\' AND LeaveStaff.startDate<=\''.$endDate.'\')
                OR
                (LeaveStaff.endDate>=\''.$startDate.'\' AND LeaveStaff.endDate<=\''.$endDate.'\')
            )
            AND
            LeaveStaff.status=\'1\'';

            
            $arrData     =$this->common_model->findAll($query);
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    $leaveStartDate =   $arrData[$i]['startDate'];
                    $leaveEndDate =   $arrData[$i]['endDate'];
                    while(strtotime($leaveStartDate)<=strtotime($leaveEndDate)){
                        if(strtotime($leaveStartDate)>=strtotime($startDate) && strtotime($leaveStartDate)<=strtotime($endDate)){
                            $arrStaffLeaveDateStrTime[]  = strtotime($leaveStartDate);
                        }

                        $leaveStartDate =   date('Y-m-d',strtotime('+1 day',strtotime($leaveStartDate)));
                    }
                }
            }

            return $arrStaffLeaveDateStrTime;
        }

        private function get_staff_attendance_between_dates($staffId, $startDate, $endDate){
            $arrStaffAttendanceDateStrTime   =   array();
            $staffCondition='';
            if($staffId>0)
                $staffCondition='AttendanceStaff.staffId='.$staffId.' AND ';

            $query='SELECT * FROM attendance_staff AttendanceStaff 
                    INNER JOIN staffs Staff ON Staff.id=AttendanceStaff.staffId
                    WHERE 
                    '.$staffCondition.' AttendanceStaff.attendanceDate>=\''.$startDate.'\' 
                    AND AttendanceStaff.attendanceDate<=\''.$endDate.'\' ORDER BY Staff.name ASC';

            
            $arrData     =$this->common_model->findAll($query);
            if($arrData){
                for($i=0;$i<count($arrData);$i++){
                    if($staffId>0)
                        $arrStaffAttendanceDateStrTime[strtotime($arrData[$i]['attendanceDate'])]  = array('status'=>$arrData[$i]['status'],'comment'=>$arrData[$i]['comment'],'created'=>$arrData[$i]['created'],'modified'=>$arrData[$i]['modified']);
                    else
                        $arrStaffAttendanceDateStrTime[$arrData[$i]['staffId']][strtotime($arrData[$i]['attendanceDate'])]  = array('status'=>$arrData[$i]['status'],'comment'=>$arrData[$i]['comment'],'created'=>$arrData[$i]['created'],'modified'=>$arrData[$i]['modified']);
                }
            }

            return $arrStaffAttendanceDateStrTime;
        }

        public function manage_staff_monthly_attendance(){
            if($this->input->get('staffId', TRUE)){
                $staffId=$this->input->get('staffId', TRUE);
                $status=$this->input->get('status', TRUE);
                $monthDayDateTime=$this->input->get('monthDayDateTime', TRUE);

                $arrData    =   array();
                $arrData['status']    =   $status;
                $arrData['comment']    =   '';
                
                $arrData['staffId']           =   $staffId;
                $arrData['attendanceDate']    =   date('Y-m-d', $monthDayDateTime);
                //-1 ignore
                if(in_array($status,array('0','1','-1'))){
                    //print_r($arrData);
                    $this->_create_update_staff_attendance($arrData);
                }
                $this->data['arrJsonData']    =  array('message'=>'Successfully updates');
                $this->load->view('json',$this->data);
            }else{
                $this->data['canUpdate']=1;
                $this->data['view_file_path']='attendance/staff_monthly_attendance';
                $this->staff_monthly_attendance();
            }

            
        }

        public function manage_student_monthly_attendance(){
            
            if($this->input->get('studentId', TRUE)){
                $studentId=$this->input->get('studentId', TRUE);
                $classId=$this->input->get('classId', TRUE);
                $sectionId=$this->input->get('sectionId', TRUE);
                $status=$this->input->get('status', TRUE);
                $monthDayDateTime=$this->input->get('monthDayDateTime', TRUE);
                $lectureTimeTableId=$this->input->get('lectureTimeTableId', TRUE);

                $arrData    =   array();
                $arrData['status']    =   $status;
                $arrData['comment']    =   '';
                $arrData['classId']    =   $classId;
                $arrData['sectionId']    =   $sectionId;
                
                $arrData['studentId']           =   $studentId;
                $arrData['attendanceDate']    =   date('Y-m-d', $monthDayDateTime);
                //-1 ignore
                if(in_array($status,array('0','1','-1'))){
                    //print_r($arrData);
                    $this->_create_update_student_attendance($arrData);
                }
                $this->data['arrJsonData']    =  array('message'=>'Successfully updates');
                $this->load->view('json',$this->data);
            }else{
                $this->data['canUpdate']=1;
                $this->data['view_file_path']='attendance/student_monthly_attendance';
                $this->student_monthly_attendance();
            }
            
        }

        public function staff_monthly_attendance(){
            $this->load->helper('date');
            //$staffId=2;
            $startAttendanceYear    =   ATTENDANCE_START_YEAR;
            $endAttendanceYear      =   date('Y');

            $this->data['selectedYear'] =   $endAttendanceYear;
            $this->data['selectedMonth'] =   date('n');
            $arrYears   =   array();
            for($i=$startAttendanceYear; $i<=$endAttendanceYear; $i++){
                $arrYears[$i]   =   $i;
            }
            $arrMonth   =   array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun'
                                    ,'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
                                    );

            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                if(!empty($arrFilterSelected['year']) && isset($arrYears[$arrFilterSelected['year']]))
                    $this->data['selectedYear']    =   $arrFilterSelected['year'];

                if(!empty($arrFilterSelected['month']) && isset($arrMonth[$arrFilterSelected['month']]))
                    $this->data['selectedMonth']    =   $arrFilterSelected['month'];

                

            }


            $arrFilters =   array();

            $arrSelectOptions   =   $arrYears;
            $selValue   =   html_escape(!empty($arrFilterSelected['year'])?$arrFilterSelected['year']:$this->data['selectedYear']);
            $arrFilters[]  =   array('title'=>'Year','type'=>'dropdown','options'=>array('name'=>'filters[year]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions   =   $arrMonth;
            $selValue   =   html_escape(!empty($arrFilterSelected['month'])?$arrFilterSelected['month']:$this->data['selectedMonth']);
            $arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->load->model('common_model');
            $arrStaff     =$this->common_model->findAll('SELECT CONCAT(firstName," ",lastName) as name, id FROM staffs WHERE isActive=\'1\' ');
            $arrSelectOptions     =   $this->selected_input_options('Staff',$arrStaff);
            $selValue             =  html_escape( !empty($arrFilterSelected['staffID'])?$arrFilterSelected['staffID']:'');
            $arrFilters[]           =   array('title'=>'Staff','type'=>'dropdown','options'=>array('name'=>'filters[staffID]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                




            $this->data['arrFilters']   =   $arrFilters;

            $this->data['arrYearMonthAllDates']   =   $this->get_all_date_in_month($this->data['selectedYear'], $this->data['selectedMonth']);
            $this->data['arrHolidayDateStrTime']   =   $this->get_all_holiday_strtime_between_dates($this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)]);
            $this->data['arrWeeklyOffDays']         =   unserialize(ATTENDANCE_WEEKLY_OFF_DAYS);

            
            
            $startDate=$this->data['arrYearMonthAllDates'][0];
            $endDate=$this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)];
            $arrStaffAttendanceDateStrTime   =   $this->get_staff_attendance_between_dates(0,$startDate, $endDate);
            
            $arrStaffAttendanceLeave    =   array();
            $arrExStId=array();$arrExStId[]=1;
			$arrAllStaffId=array();
            foreach($arrStaffAttendanceDateStrTime as $staffId=>$arrStaffAttendance){
                $arrStaffLeaveDateStrTime   =   $this->get_staff_leave_strtime_between_dates($staffId,$startDate, $endDate);
                $arrStaffAttendanceLeave[$staffId]['attendance']=$arrStaffAttendance;
                $arrStaffAttendanceLeave[$staffId]['leave']=$arrStaffLeaveDateStrTime;
                $arrExStId[]=$staffId;
                $arrAllStaffId[]=$staffId;
            }
            //get new staff if any for current month
            $query='SELECT * FROM  staffs Staff 
                    WHERE Staff.id NOT IN ('.implode(',',$arrExStId).') AND Staff.isActive=\'1\' AND (Staff.joiningDate IS NULL OR Staff.joiningDate<=\''.$startDate.'\'  OR (
                     Staff.joiningDate>=\''.$startDate.'\' 
                    AND Staff.joiningDate<=\''.$endDate.'\')) ORDER BY Staff.name ASC';
            $arrData     =$this->common_model->findAll($query);

            if(!empty($arrData)){
                foreach($arrData as $arrStaff){
                    $staffId=$arrStaff['id'];
                    $arrStaffLeaveDateStrTime   =   $this->get_staff_leave_strtime_between_dates($staffId ,$startDate, $endDate);
                
                    $arrStaffAttendanceLeave[$staffId]['attendance']=array();
                    $arrStaffAttendanceLeave[$staffId]['leave']=$arrStaffLeaveDateStrTime;  

                    $arrAllStaffId[]=$staffId;                   
                }
            }


            $this->data['arrStaffAttendanceLeave']  =   $arrStaffAttendanceLeave;

            $sql = 'SELECT Staff.id,Staff.email,Staff.username,CONCAT(Staff.firstName," ",Staff.lastName) as firstName,StaffType.name staffType, Staff.e_code FROM staffs Staff 
                INNER JOIN staff_type StaffType ON StaffType.id=Staff.staffTypeId
                WHERE Staff.id IN ('.implode(',',$arrAllStaffId).')';
             if(!empty($arrFilterSelected['staffID'])){
                    $this->data['staffID']    =   $arrFilterSelected['staffID'];   
                $sql .=  'AND Staff.id ='.$arrFilterSelected['staffID'];
            }

            $sql .=  ' ORDER BY Staff.name ASC';
			
            $arrStaffs     =$this->common_model->findAll($sql);



            $arrStaffDetails    =   array();    
            for($i=0; $i<count($arrStaffs);$i++){
                    $arrStaffDetails[$arrStaffs[$i]['id']]    =   $arrStaffs[$i];
            }    
            $this->data['arrStaffDetails']  =   $arrStaffDetails;

            $canDownload=0;
            if(check_module_action_access($this->data['actionLists'],'attendance/download_staffs_monthly_attendance')){
                $canDownload=1;
                $this->data['arrJs'][]='js/jquery.table2excel';
            }
            $this->data['canDownload']=$canDownload;


              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function student_monthly_attendance(){

            $this->load->helper('date');
            //$staffId=2;
            $startAttendanceYear    =   ATTENDANCE_START_YEAR;
            $endAttendanceYear      =   date('Y');

            $this->data['selectedYear'] =   $endAttendanceYear;
            $this->data['selectedMonth'] =   date('n');
            $classId=$sectionId=0;
            $arrYears   =   array();
            for($i=$startAttendanceYear; $i<=$endAttendanceYear; $i++){
                $arrYears[$i]   =   $i;
            }
            $arrMonth   =   array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun'
                                    ,'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
                                    );

            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                if(!empty($arrFilterSelected['year']) && isset($arrYears[$arrFilterSelected['year']]))
                    $this->data['selectedYear']    =   $arrFilterSelected['year'];

                if(!empty($arrFilterSelected['month']) && isset($arrMonth[$arrFilterSelected['month']]))
                    $this->data['selectedMonth']    =   $arrFilterSelected['month'];

                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $classId    =   $arrClassSection[0];
                    $sectionId    =   $arrClassSection[1];
                }

            }

            $this->data['classId'] =   $classId;
            $this->data['sectionId'] =   $sectionId;

            $arrFilters =   array();

            $arrSelectOptions   =   $arrYears;
            $selValue   =   html_escape(!empty($arrFilterSelected['year'])?$arrFilterSelected['year']:$this->data['selectedYear']);
            $arrFilters[]  =   array('title'=>'Year','type'=>'dropdown','options'=>array('name'=>'filters[year]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions   =   $arrMonth;
            $selValue   =  html_escape( !empty($arrFilterSelected['month'])?$arrFilterSelected['month']:$this->data['selectedMonth']);
            $arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            $this->data['arrFilters']   =   $arrFilters;

            $arrSelectOptions     =$this->attendance_model->get_staff_class_section_list($this->userId);
            
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue   =  html_escape( !empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->data['arrFilters']   =   $arrFilters;


            $this->data['arrYearMonthAllDates']   =   $this->get_all_date_in_month($this->data['selectedYear'], $this->data['selectedMonth']);
            $this->data['arrHolidayDateStrTime']   =   $this->get_all_holiday_strtime_between_dates($this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)], $classId, $sectionId);
            $this->data['arrWeeklyOffDays']         =   unserialize(ATTENDANCE_WEEKLY_OFF_DAYS);

            if($classId>0 && $sectionId>0){
                $startDate=$this->data['arrYearMonthAllDates'][0];
                $endDate=$this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)];
                $query="SELECT AttendanceStudent.id,Student.rollNo,Student.registrationNo,Student.srId
                        ,Student.name studentName,AttendanceStudent.attendanceDate,AttendanceStudent.status,
                        AttendanceStudent.comment,AttendanceStudent.studentId,
                        IF(Student.gender='F','D/O','S/O') guardianPrefix,
                        StudentDetail.fatherName,AttendanceStudent.created,AttendanceStudent.modified
                        FROM attendance_student AttendanceStudent 
                        INNER JOIN students Student ON Student.id=AttendanceStudent.studentId AND AttendanceStudent.classId=$classId AND AttendanceStudent.sectionId=$sectionId
                        AND AttendanceStudent.attendanceDate>='$startDate' 
                        AND AttendanceStudent.attendanceDate<='$endDate'
                        LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        ORDER BY Student.name ASC
                        ";

                       
                $arrData     =$this->common_model->findAll($query);

                $arrStudentAttendance    =   array();
                $arrStudentIds=array();
                foreach($arrData as $arrAttendance){
                    $arrStudentAttendance[$arrAttendance['studentId']][]=$arrAttendance;
                    if(!in_array($arrAttendance['studentId'], $arrStudentIds))
                        $arrStudentIds[]=$arrAttendance['studentId'];
                }
                $extraQuery='';
                if(!empty($arrStudentIds))
                    $extraQuery=' AND Student.id NOT IN ('.implode(',', $arrStudentIds).') ';

                $query="SELECT Student.id studentId, Student.rollNo,Student.registrationNo,Student.srId
                        ,Student.name studentName,
                        IF(Student.gender='F','D/O','S/O') guardianPrefix,
                        StudentDetail.fatherName
                        FROM  students Student 
                        INNER JOIN acedemic_years AY ON AY.id=Student.academicYearId AND Student.classId=$classId AND Student.sectionId=$sectionId AND Student.isActive='1' $extraQuery
                        AND ('$startDate' BETWEEN AY.startDate AND AY.endDate)
                        AND ('$endDate' BETWEEN AY.startDate AND AY.endDate)
                        LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        ORDER BY Student.name ASC
                        ";
                $arrData     =$this->common_model->findAll($query);
                if(!empty($arrData)){
                    foreach($arrData as $arrAttendance){
                        $arrStudentAttendance[$arrAttendance['studentId']][]=$arrAttendance;                        
                    }
                }

                $this->data['arrStudentAttendance']  =   $arrStudentAttendance;

                //$this->data['arrExamDateStrTime']   =   $this->get_all_exam_strtime_between_dates($this->data['arrYearMonthAllDates'][0], $this->data['arrYearMonthAllDates'][(count($this->data['arrYearMonthAllDates'])-1)]);
            
            }

            $canDownload=0;
            if(check_module_action_access($this->data['actionLists'],'attendance/download_students_monthly_attendance')){
                $canDownload=1;
                $this->data['arrJs'][]='js/jquery.table2excel';
            }
            $this->data['canDownload']=$canDownload;

           //echo '<pre>'; print_r($this->data['arrStudentAttendance']);die;
                    
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function upload_student_attendance(){
            $attendanceDate     =   date('Y-m-d');
            $classId=0;$sectionId=0;
            $arrMessages=array();      
            $hasError=true; 
            $selectedMonth=date('n');
            $selectedYear=date('Y');
            if($this->input->post('attendanceSubmit',TRUE) || $this->input->post('sampleFile',TRUE))
            {
                    
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                    $selectedYear=$year=$this->input->post('year',TRUE);
                    $selectedMonth=$month=$this->input->post('month',TRUE);
                    $dayInYearMonth=get_cal_day_in_year_month($year, $month);         
                    if ($this->form_validation->run() != FALSE)
                    {
                        if($this->input->post('sampleFile',TRUE)){
                            //download sample file
                            $arrOptions=array('dayInYearMonth'=>$dayInYearMonth, 'userType'=>'2');
                            $this->_download_sample_attendance_file($arrOptions);
                        }else{
                            //uplaod attendance data

                            $config['upload_path'] = './public/upload_student_attendances/';
                            $config['allowed_types'] = 'text/plain|text/csv|csv';
                            $config['max_size'] = '20';
                            $config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'attendance_'.$this->userId.'_' . time();
                            $this->load->library('upload', $config);
                            $arrErrors=array();
                            if (!$this->upload->do_upload('studentCsvFile')){
                                //echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
                                $arrErrors[]    =   $this->upload->display_errors();
                                //$this->data['message']=implode(',', $arrErrors);
                                $arrMessages=$arrErrors;
                            }else{
                                //echo '<pre>';print_r($this->upload);echo '</pre>';die;
                                $fileWithPath=$this->upload->upload_path.$this->upload->file_name;
                                $row = 0; $dateColumnIndex=2;
                                $arrAttendance  =   array();$arrAttendanceDate  =   array();
                                if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
                                    while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
                                        $num = count($data);
                                        //echo "<p> $num fields in line $row: <br /></p>\n";
                                        if($row==0){
                                            
                                            for ($c=$dateColumnIndex; $c < $num; $c++) {
                                                if(strlen($data[$c])==1 && $data[$c]<9){
                                                    $data[$c]='0'.$data[$c];
                                                }
                                                //$data[$c]=str_replace('/', '-', $data[$c]);
                                                //$attendanceDate=date('Y-m-d',strtotime($data[$c]));
                                                $attendanceDate=$year.'-'.$month.'-'.$data[$c];
                                                if($data[$c]<=$dayInYearMonth){
                                                    $arrAttendance[$attendanceDate] =   array();
                                                    $arrAttendanceDate[] =   $attendanceDate;
                                                }
                                                

                                            }
                                            //echo '<pre>';print_r($arrAttendanceDate);die;

                                        }else{
                                            for ($c=$dateColumnIndex; $c < $num; $c++) {
                                                if(isset($arrAttendanceDate[$c-$dateColumnIndex])){
                                                    $attendanceDate=$arrAttendanceDate[$c-$dateColumnIndex];
                                                    $srId=(int)$data[0];
                                                    if(in_array($data[$c],array('0','1')) && !empty($srId)){
                                                        $query='SELECT * FROM students WHERE srId='.$srId;
                                                        $arrStData=$this->common_model->findAll($query);
                                                        if(!empty($arrStData))
                                                            $arrAttendance[$attendanceDate][]   =   array('id'=>$arrStData[0]['id'],'status'=>$data[$c]);
                                                    }
                                                        
                                                }
                                                
                                            }
                                        }
                                        $row++;
                                        
                                    }
                                }
                                //echo '<pre>';print_r($arrAttendance);echo '</pre>';die;
                                if(!empty($arrAttendance)){
                                    $arrClassSectionId     =   explode('-',$this->input->post('classSectionId',TRUE));
                                    $classId    =   $arrClassSectionId[0];
                                    $sectionId  =   $arrClassSectionId[1];
                                    foreach($arrAttendance as $attendanceDate=>$arrStudentDetails){
                                        if(!empty($arrStudentDetails)){
                                            foreach($arrStudentDetails as $attendanceData){
                                                $studentId=$attendanceData['id'];
                                                $status=$attendanceData['status'];

                                                $arrData    =   array();
                                                $arrData['status']    =   $status;
                                                $arrData['comment']    =   '';
                                                $arrData['classId']    =   $classId;
                                                $arrData['sectionId']    =   $sectionId;
                                                
                                                $arrData['studentId']           =   $studentId;
                                                $arrData['attendanceDate']    =   $attendanceDate;
                                                if(in_array($status,array('0','1'))){
                                                    $this->_create_update_student_attendance($arrData);
                                                }
                                                
                                            }
                                        }
                                        
                                    }
                                    $arrMessages[]=$this->lang->line('studentsAttendanceUpdated');$hasError=false;
                                }
                                
                            }
                        }
                        

                        
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }

            }

            $queryExtra =   '';
            if($this->userId!=1)
                $queryExtra =   'INNER JOIN attendance_managers AttendanceManager ON AttendanceManager.classId=Class.id
                        AND AttendanceManager.sectionId=ClassSection.id AND AttendanceManager.staffId='.$this->userId.' AND AttendanceManager.isActive=\'1\'';


            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' '.$queryExtra.' ORDER BY Class.flow,ClassSection.flow');
            
            $this->data['selClassSection']   =  html_escape( $classId.'-'.$sectionId);

            $this->data['arrYears']   =html_escape(  get_years());

            $this->data['arrMonth']   =  html_escape( get_months());
            $this->data['selectedYear'] =  html_escape( $selectedYear);
            $this->data['selectedMonth'] =  html_escape( $selectedMonth);
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        }

        private function _download_sample_attendance_file($arrOptions){
            $dayInYearMonth=$arrOptions['dayInYearMonth'];
            $userType=$arrOptions['userType'];
            $arrHead=array();$arrUserValues=array();
            $arrHead[]='ID'; $arrUserValues[]='25';

            if($userType=='2'){
                $fileName = "attendance_student_";
                $arrHead[]='S.R. ID';$arrUserValues[]='54';
                $arrUserValues[]='Student Name';
            }else{
                $fileName = "attendance_staff_";
                $arrUserValues[]='Staff Name';
            }
            $arrHead[]='Name';
            $fileName .=date('YmdHis') . ".xls";

            for($i=1; $i<=$dayInYearMonth; $i++){
                $arrHead[]=$i;
            }

            header("Content-Disposition: attachment; filename=\"$fileName\"");
            header("Content-Type: application/vnd.ms-excel");

            echo implode("\t", $arrHead) . "\n";

            $arrRowData=$arrUserValues;
            for($i=1; $i<=$dayInYearMonth; $i++){
                
                $arrRowData[]=($i%2==2)?'1':(($i%3==0)?'0':'-1');
            }
            echo implode("\t", array_values($arrRowData)) . "\n";

            exit;
        }
        
        public function upload_staff_attendance(){
            $attendanceDate     =   date('Y-m-d');
            $arrMessages=array();      
            $hasError=true; 
            $selectedMonth=date('n');
            $selectedYear=date('Y');
            if($this->input->post('attendanceSubmit',TRUE) || $this->input->post('sampleFile',TRUE))
            {
                    $selectedYear=$year=$this->input->post('year',TRUE);
                    $selectedMonth=$month=$this->input->post('month',TRUE);
                    $dayInYearMonth=get_cal_day_in_year_month($year, $month);  

                    if($this->input->post('sampleFile',TRUE)){
                        //download sample file
                        $arrOptions=array('dayInYearMonth'=>$dayInYearMonth, 'userType'=>'1');
                        $this->_download_sample_attendance_file($arrOptions);
                    }else{
                        $config['upload_path'] = './public/upload_staff_attendances/';
                        $config['allowed_types'] = 'text/plain|text/csv|csv';
                        $config['max_size'] = '20';
                        $config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'attendance_'.$this->userId.'_' . time();
                        $this->load->library('upload', $config);
                        $arrErrors=array();
                        if (!$this->upload->do_upload('staffCsvFile')){
                            //echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
                            $arrErrors[]    =   $this->upload->display_errors();
                            //$this->data['message']=implode(',', $arrErrors);
                            $arrMessages=$arrErrors;
                        }else{
                            //echo '<pre>';print_r($this->upload);echo '</pre>';die;
                            $fileWithPath=$this->upload->upload_path.$this->upload->file_name;
                            $row = 0;$dateColumnIndex=2;
                            $arrAttendance  =   array();$arrAttendanceDate  =   array();
                            if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
                                while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
                                    $num = count($data);
                                    //echo "<p> $num fields in line $row: <br /></p>\n";
                                    if($row==0){
                                        
                                        for ($c=$dateColumnIndex; $c < $num; $c++) {
                                            if(strlen($data[$c])==1 && $data[$c]<9){
                                                $data[$c]='0'.$data[$c];
                                            }
                                            //$attendanceDate=date('Y-m-d',strtotime($data[$c]));
                                            $attendanceDate=$year.'-'.$month.'-'.$data[$c];
                                            if($data[$c]<=$dayInYearMonth){
                                                $arrAttendance[$attendanceDate] =   array();
                                                $arrAttendanceDate[] =   $attendanceDate;
                                            }
                                        }

                                    }else{
                                        for ($c=$dateColumnIndex; $c < $num; $c++) {
                                            if(isset($arrAttendanceDate[$c-$dateColumnIndex])){
                                                $attendanceDate=$arrAttendanceDate[$c-$dateColumnIndex];
                                                $staffId=(int)$data[0];
                                                if(in_array($data[$c],array('0','1')) && !empty($staffId)){
                                                    $arrAttendance[$attendanceDate][]   =   array('id'=>$data[0],'status'=>$data[$c]);
                                                }
                                            }
                                            
                                            
                                        }
                                    }
                                    $row++;
                                    
                                }
                            }
                           // echo '<pre>';print_r($arrAttendance);echo '</pre>';die;
                            if(!empty($arrAttendance)){
                                
                                foreach($arrAttendance as $attendanceDate=>$arrStudentDetails){
                                    if(!empty($arrStudentDetails)){
                                        foreach($arrStudentDetails as $attendanceData){
                                            $staffId=$attendanceData['id'];
                                            $status=$attendanceData['status'];

                                            $arrData    =   array();
                                            $arrData['status']    =   $status;
                                            $arrData['comment']    =   '';
                                            $arrData['staffId']    =   $staffId;
                                            $arrData['attendanceDate']    =   $attendanceDate;

                                            if(in_array($status,array('0','1'))){
                                                $this->_create_update_staff_attendance($arrData);
                                            }
                                            
                                        }
                                    }
                                    
                                }
                                $arrMessages[]=$this->lang->line('staffsAttendanceUpdated');$hasError=false;
                            }
                            
                        }

                    }
                    

            }

            $this->data['selectedYear'] =  html_escape( $selectedYear);
            $this->data['selectedMonth'] = html_escape(  $selectedMonth);

            $this->data['arrYears']   =  html_escape(get_years());

            $this->data['arrMonth']   =   html_escape(get_months());
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        }
		
		
		public function upload_attendance(){
            $attendanceDate     =   date('Y-m-d');
            $arrMessages=array();    
			$ins = array();			
            $hasError=true; 
            $selectedMonth=date('n');
            $selectedYear=date('Y');
			$att_date =   $this->input->post('date_from',TRUE);
            if($this->input->post('attendanceSubmit',TRUE))
            {
				$config['upload_path'] = './public/upload_staff_attendances/';
				$config['allowed_types'] = '*';
				$config['max_size'] = '20';
				$config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'attendance_'.$this->userId.'_' . time();
				$this->load->library('upload', $config);
				$arrErrors=array();
				if (!$this->upload->do_upload('staffCsvFile')){
					//echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
					$arrErrors[]    =   $this->upload->display_errors();
					$this->data['message']=implode(',', $arrErrors);
					$arrMessages=$arrErrors;
				}else{
					 $fileWithPath=$this->upload->upload_path.$this->upload->file_name;
					 
					$row = 0;
					$dateColumnIndex=2;
					$arrData  =   array();
					$arrData_staff  =   array();
					
					if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
						while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
							$num = count($data);
							
							if($row>0)
							{
								$abcd = $this->common_model->get_row_record("SELECT Staff.id FROM staffs Staff WHERE e_code= ".substr($data[0], 0, 3)."") ;
								$staffid = $abcd['id']; 
								$h= substr($data[0], 13, 21);
								$arrData_staff[$staffid][] = "$h";
							}
							$row++;
						}
					}
					
					fclose($fileHandle);
					
					$staff_details = $this->common_model->findAll('SELECT id FROM staffs WHERE isActive=\'1\' ');
					foreach ($staff_details as $staff) {
						  
						if (isset($arrData_staff[$staff['id']])) {
							$in = min($arrData_staff[$staff['id']]);
							$out = count($arrData_staff[$staff['id']] > 1) && $in != max($arrData_staff[$staff['id']]) ? max($arrData_staff[$staff['id']]) : '00:00:00';
						}
						$ins[] = "('$staff[id]', '$att_date','$in','$out','1','1', NOW(), NOW())";
					}
				$sql = "delete from attendance_staff where date='$att_date'";
              	$this->common_model->query($sql);
				
                $sql1 = "insert into attendance_staff (`staffId`, `attendanceDate`, `inTime`, `outTime`, `status`,`isActive`, `created`, `modified`) values " . implode(",", $ins);
				
				$this->common_model->query($sql1);
				}
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        }
		
		  private function _create_update_staff_attendance_bymachine($arrDetails){

foreach($arrDetails as  $arrDetail)
{

            if(!empty($arrDetail['staffid']))
			{
                $query  =   'SELECT id FROM attendance_staff WHERE staffId='.$arrDetail['staffid'].' AND attendanceDate=\''.$arrDetail['attendanceDate'].'\'';
                $arrStaffAttendance=$this->common_model->get_row_record($query);
                if(empty($arrStaffAttendance)){
                    //insert
                    $arrData['staffId']    =   $arrDetail['staffid'];
                    $arrData['attendanceDate']    =   $arrDetail['attendanceDate'];
                    $arrData['inTime']    =   $arrDetail['inTime'];
                    $arrData['status']    =   '1';
					
                    $this->common_model->insert('attendance_staff',$arrData);
                }else{
                    //update
                    $arrConditions  =   array('id'=>$arrStaffAttendance['id']);
                    $this->common_model->update('attendance_staff',$arrData,$arrConditions);
                }
            }

}           
        }

        public function staff_yearly_attendance($staffId){
            $this->load->model('common_model');

            $query="SELECT Staff.*
            FROM staffs Staff WHERE id=$staffId AND id!=1
            ";

            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $academicYearId=date('Y');
            if($this->input->get('academicYearId',TRUE))
                $academicYearId=$this->input->get('academicYearId',TRUE);

             if(!empty($academicYearId)){
                //get academic year details
                $query='SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId;

                $arrAcademicYearDetails =   $this->common_model->findAll($query);
                if(!empty($arrAcademicYearDetails))
                {
                    //get attendance records
                    $query='SELECT * FROM attendance_staff AttendanceStaff WHERE AttendanceStaff.staffId='.$staffId.' AND (AttendanceStaff.attendanceDate BETWEEN \''.$arrAcademicYearDetails[0]['startDate'].'\' AND \''.$arrAcademicYearDetails[0]['endDate'].'\') ORDER BY AttendanceStaff.attendanceDate ASC';

                    $arrAttendanceDetails       =   $this->common_model->findAll($query);
                    //echo '<pre>';print_r($arrAttendanceDetails);die;
                    $arrStaffAttandenceData    =   $this->_get_student_attendance_yearly_data($arrAttendanceDetails);
                    //print_r($arrStudentAttndanceData);die;
                    $this->data['arrAttndanceData']            =   $arrStaffAttandenceData;  
                    $this->data['arrJs'][]='js/highcharts/highcharts';
                    $this->data['arrJs'][]='js/highcharts/modules/data';
                    $this->data['arrJs'][]='js/highcharts/modules/drilldown';  
                }
                
            }


            $this->data['staffId']            =   html_escape($staffId);
            $this->data['academicYearId']            =   html_escape($academicYearId);
            $this->data['acedemicYears']        =   $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data))); 
            
        }

        public function student_yearly_attendance($studentId){

            $this->load->model('student_model');


            
            $query="SELECT Student.*,Class.name className,ClassSection.name classSectionName,
            IF(Student.gender='F','D/O','S/O') guardianPrefix,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId."
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";

            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {

                redirect(SITE_REDIRECT_LOGGED);
            }

            $academicYearId=$this->data['arrRecord']['academicYearId'];
            if($this->input->get('academicYearId',TRUE))
                $academicYearId=$this->input->get('academicYearId',TRUE);


            if(!empty($academicYearId)){
                //get academic year details
                $query='SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId;

                $arrAcademicYearDetails =   $this->common_model->findAll($query);
                if(!empty($arrAcademicYearDetails))
                {
                    //get attendance records
                    $query='SELECT * FROM attendance_student AttendanceStudent WHERE AttendanceStudent.studentId='.$studentId.' AND (AttendanceStudent.attendanceDate BETWEEN \''.$arrAcademicYearDetails[0]['startDate'].'\' AND \''.$arrAcademicYearDetails[0]['endDate'].'\') ORDER BY AttendanceStudent.attendanceDate ASC';

                    $arrAttendanceDetails       =   $this->common_model->findAll($query);
                    //echo '<pre>';//print_r($arrAttendanceDetails);die;
                    $arrStudentAttndanceData    =   $this->_get_student_attendance_yearly_data($arrAttendanceDetails);
                    //print_r($arrStudentAttndanceData);die;
                    $this->data['arrStudentAttndanceData']            =   $arrStudentAttndanceData;  
                    $this->data['arrJs'][]='js/highcharts/highcharts';
                    $this->data['arrJs'][]='js/highcharts/modules/data';
                    $this->data['arrJs'][]='js/highcharts/modules/drilldown';  
                }
                
            }


            $this->data['studentId']            =   html_escape($studentId);
            $this->data['academicYearId']            =   html_escape($academicYearId);
            $this->data['acedemicYears']        =   $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _get_student_attendance_yearly_data($arrAttendanceDetails){
			
            $arrStudentAttndanceData    =   array();
            $arrMonths                  =   array();
            $arrMonthData               =   array();
            $arrMonthDetailData         =   array();
            for($i=0; $i<count($arrAttendanceDetails); $i++){
                $monthName=date('M',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                $day=date('d',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                

                $pCount=0;$aCount=0;$dataValid=false;
                if($arrAttendanceDetails[$i]['status']=='2'){
                    $aCount++;$dataValid=true;
                }else if($arrAttendanceDetails[$i]['status']=='1'){
                    $pCount++;$dataValid=true;
                }
                if($dataValid){
                    if(!in_array($monthName,$arrMonths))
                        $arrMonths[]=$monthName;

                    $monthIndex=array_search($monthName, $arrMonths);

                    $arrDateData=array();
                    if(isset($arrMonthDetailData[$monthIndex])){
                        $arrDateData=$arrMonthDetailData[$monthIndex]['data'];
                    }
                    $arrDateData[]=array($day,$pCount*100);
                    $arrMonthDetailData[$monthIndex]=array('name'=>$monthName,'id'=>$monthName,'data'=>$arrDateData);

                    if(isset($arrMonthData[$monthIndex])){
                        $pCount=$pCount+$arrMonthData[$monthIndex]['p'];
                        $aCount=$aCount+$arrMonthData[$monthIndex]['a'];
                    }

                    $percentage=round(($pCount/($pCount+$aCount))*100);

                    $arrMonthData[$monthIndex]=array('name'=>$monthName,'y'=>$percentage,'p'=>$pCount,'a'=>$aCount,'drilldown'=>$monthName);
                }
                
            }
            $arrStudentAttndanceData=array('monthlyData'=>$arrMonthData,'monthlyDetailData'=>$arrMonthDetailData);
            return $arrStudentAttndanceData;
        }

        public function students_attendance(){

            $classId=0;$sectionId=0;$classSectionId='';$startDate='';$endDate='';$groupMonthly=0;
            if($this->input->get('classSectionId',TRUE) && $this->input->get('startDate',TRUE) && $this->input->get('endDate',TRUE)){
                $classSectionId=$this->input->get('classSectionId',TRUE);
                $arrClassSection=explode('-',$classSectionId);
                $classId=$arrClassSection[0];
                $sectionId=$arrClassSection[1];

                $startDate=$this->input->get('startDate',TRUE);
                $endDate=$this->input->get('endDate',TRUE);
                if(strtotime($endDate)<strtotime($startDate))
                    $endDate=$startDate;

                if($this->input->get('groupMonthly',TRUE))
                    $groupMonthly=$this->input->get('groupMonthly',TRUE);

                $arrOptions=array('classId'=>$classId,'sectionId'=>$sectionId,'startDate'=>$startDate,'endDate'=>$endDate,'groupMonthly'=>$groupMonthly);

                $arrAttendanceData=$this->_get_students_attendance($arrOptions);
                //echo '<pre>';print_r($arrAttendanceData);
                $this->data['arrAttendanceData']   =   $arrAttendanceData;
            }
                


            $this->data['arrJs'][]='js/highcharts/highcharts';

            $this->data['classSectionId']   =   html_escape($classSectionId);
            $this->data['classId']          =   html_escape($classId);
            $this->data['sectionId']        =   html_escape($sectionId);
            $this->data['startDate']        =   html_escape($startDate);
            $this->data['endDate']          =   html_escape($endDate);
            $this->data['groupMonthly']          =   html_escape($groupMonthly);

            $this->data['classSection']     =   $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        private function _get_students_attendance($arrOptions){

            
            $query='SELECT AttendanceStudent.attendanceDate,AttendanceStudent.status,COUNT(0) attendanceCount 
            FROM attendance_student AttendanceStudent 
            WHERE AttendanceStudent.classId='.$arrOptions['classId'].' AND 
            AttendanceStudent.sectionId='.$arrOptions['sectionId'].' 
            AND (AttendanceStudent.attendanceDate BETWEEN \''.$arrOptions['startDate'].'\' AND \''.$arrOptions['endDate'].'\') 
            AND AttendanceStudent.status IN (\'1\',\'0\') 
            GROUP BY AttendanceStudent.attendanceDate,AttendanceStudent.status';
            $arrAttendanceDetails       =   $this->common_model->findAll($query);

            $arrCategory=array();$arrCategoryData=array();
            $arrTotalStudentData=array();$arrPresentData=array();$arrAbsentData=array();
            $arrTotalWorkingDayData=array();
            $arrTWDaysOptions=array();
            $arrTWDaysOptions['classId']=$arrOptions['classId'];
            $arrTWDaysOptions['sectionId']=$arrOptions['sectionId'];
            if(!empty($arrAttendanceDetails)){
                for($i=0; $i<count($arrAttendanceDetails); $i++){
                    $monthName=date('M',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                    $year=date('Y',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                    $monthNumber=date('m',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                    $day=date('d-m-Y (D)',strtotime($arrAttendanceDetails[$i]['attendanceDate']));
                    

                    $pCount=0;$aCount=0;$dataValid=false;
                    if($arrAttendanceDetails[$i]['status']=='0'){
                        $aCount=$arrAttendanceDetails[$i]['attendanceCount'];
                        $dataValid=true;
                    }else if($arrAttendanceDetails[$i]['status']=='1'){
                        $pCount=$arrAttendanceDetails[$i]['attendanceCount'];
                        $dataValid=true;
                    }
                    if($dataValid){
                        $categoryName=$day;
                        if(!empty($arrOptions['groupMonthly']))
                            $categoryName=$monthName;

                        if(!in_array($categoryName,$arrCategory)){                           

                            /*$totalMonthDays=get_cal_day_in_year_month($year, $monthNumber);
                            $arrTWDaysOptions['startDate']=$year.'-'.$monthNumber.'-01';
                            $arrTWDaysOptions['endDate']=$year.'-'.$monthNumber.'-'.$totalMonthDays;
                            //print_r($arrTWDaysOptions);
                            $arrTotalWDayData=$this->attendance_model->get_student_total_working_days($arrTWDaysOptions);
                            $arrTotalWorkingDayData[count($arrCategory)]=(int)$arrTotalWDayData['totalWorkingDays'];
                            */
                            $arrCategory[]=$categoryName;

                        }
                            

                        $catIndex=array_search($categoryName, $arrCategory);

                        if(isset($arrPresentData[$catIndex])){
                            $pCount=$pCount+$arrPresentData[$catIndex];
                        }
                        if(isset($arrAbsentData[$catIndex])){
                            $aCount=$aCount+$arrAbsentData[$catIndex];
                        }
                        $arrPresentData[$catIndex]=$pCount;
                        $arrAbsentData[$catIndex]=$aCount;
                        $arrTotalStudentData[$catIndex]=$aCount+$pCount;
                        
                    }
                    
                }
            }
            //$arrCategoryData[]=array('name'=>'Total Students','data'=>$arrTotalStudentData);
            $arrCategoryData[]=array('name'=>'Present','data'=>$arrPresentData);
            $arrCategoryData[]=array('name'=>'Absent','data'=>$arrAbsentData);
            //$arrCategoryData[]=array('name'=>'Working Days','data'=>$arrTotalWorkingDayData);
            
            //echo '<pre>';print_r($arrCategoryData);die;
            $arrAttendanceData=array('arrCategory'=>$arrCategory,'arrCategoryData'=>$arrCategoryData);
            return $arrAttendanceData;
        }

        //student attendance
        public function my_attendance(){
            $this->data['view_file_path']=$this->uri->segments[1].'/student_yearly_attendance';
            $this->student_yearly_attendance($this->userId);
        }

        public function staff_attendance_report(){
            $this->data['view_file_path']=$this->uri->segments[1].'/staff_yearly_attendance';
            $this->staff_yearly_attendance($this->userId);
        }

        public function parent_child_yearly_attendance($id){
            $this->validate_parent_child($id);
            $this->data['view_file_path']=$this->uri->segments[1].'/student_yearly_attendance';
            $this->student_yearly_attendance($id);
        }

        public function student_stats($studentId){
            $studentId=(int)$studentId;
            $this->validate_student_url($studentId);

            $query='SELECT AttendanceStudent.studentId,
                        AttendanceStudent.classId,AttendanceStudent.sectionId,
                        AttendanceStudent.attendanceDate,AttendanceStudent.status,AttendanceStudent.comment
                        FROM students Student 
                        INNER JOIN acedemic_years AY ON AY.id=Student.academicYearId AND Student.id='.$studentId.'
                        INNER JOIN attendance_student AttendanceStudent ON AttendanceStudent.studentId=Student.id 
                        AND Student.classId=AttendanceStudent.classId
                        AND Student.sectionId=AttendanceStudent.sectionId 
                        AND (AttendanceStudent.attendanceDate BETWEEN AY.startDate AND AY.endDate)
                        ORDER BY AttendanceStudent.attendanceDate

                    ';

            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
            $this->load->view('json',$this->data);
        }

        public function students_yearly_attendance(){
            $this->load->helper('date');
            //$staffId=2;
            
            $academicYearId=$classId=$sectionId=0;

            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                if(!empty($arrFilterSelected['academicYearId']))
                    $academicYearId    =   $arrFilterSelected['academicYearId'];

                
                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $classId    =   $arrClassSection[0];
                    $sectionId    =   $arrClassSection[1];
                }

            }

            
            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM acedemic_years');
            $arrSelectOptions           =   $this->selected_input_options('Acedemic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Acedemic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $this->data['arrFilters']   =   $arrFilters;


            
            if($classId>0 && $sectionId>0 && $academicYearId>0){
                $arrAyList=$this->common_model->findAll('SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId);
                $arrAyData=array();
                //print_r($arrAyData);
                if(!empty($arrAyList))
                    $arrAyData=$arrAyList[0];
                if(!empty($arrAyData)){
                    $query="SELECT AttendanceStudent.id,Student.rollNo,Student.registrationNo,Student.srId
                        ,Student.name studentName,AttendanceStudent.attendanceDate,AttendanceStudent.status,
                        AttendanceStudent.comment,AttendanceStudent.studentId,
                        IF(Student.gender='F','D/O','S/O') guardianPrefix,
                        StudentDetail.fatherName ,
                        SUM(IF(AttendanceStudent.status=1,1,0)) totalPresent,SUM(IF(AttendanceStudent.status=0,1,0)) totalAbsent
                        FROM attendance_student AttendanceStudent 
                        INNER JOIN students Student ON Student.id=AttendanceStudent.studentId AND AttendanceStudent.classId=$classId AND AttendanceStudent.sectionId=$sectionId
                        AND AttendanceStudent.attendanceDate>='".$arrAyData['startDate']."' 
                        AND AttendanceStudent.attendanceDate<='".$arrAyData['endDate']."'
                        LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        GROUP BY Student.id ORDER BY Student.name
                        ";

                       
                    $arrStudentAttendance     =$this->common_model->findAll($query);
                    //echo '<pre>';print_r($arrStudentAttendance);die;
                    if(!empty($arrStudentAttendance)){                        
                        $arrConditions=array('classId'=>$classId,'sectionId'=>$sectionId,'startDate'=>$arrAyData['startDate'],'endDate'=>$arrAyData['endDate']);
                        $arrAttendanceTotalWorkingDay=$this->attendance_model->get_student_total_working_days($arrConditions);
                        $this->data['arrAttendanceTotalWorkingDay']  =   $arrAttendanceTotalWorkingDay;
                    }
                    

                   
                    $this->data['arrStudentAttendance']  =  html_escape( $arrStudentAttendance);
                }
               
            }
           //echo '<pre>'; print_r($this->data['arrStudentAttendance']);die;
            $this->data['arrJs'][]='js/jquery.table2excel';        
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function staffs_yearly_attendance(){
            $this->load->helper('date');
            //$staffId=2;
            
            $academicYearId=$classId=$sectionId=0;

            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                if(!empty($arrFilterSelected['academicYearId']))
                    $academicYearId    =   $arrFilterSelected['academicYearId'];

            }

            
            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM acedemic_years');
            $arrSelectOptions           =   $this->selected_input_options('Acedemic Year',$arrSelectOptions);
            $selValue   =    html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Acedemic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
          
            $this->data['arrFilters']   =   $arrFilters;


            
            if($academicYearId>0){
                $arrAyList=$this->common_model->findAll('SELECT * FROM acedemic_years AY WHERE AY.id='.$academicYearId);
                $arrAyData=array();
                //print_r($arrAyData);
                if(!empty($arrAyList))
                    $arrAyData=$arrAyList[0];
                if(!empty($arrAyData)){
                    $query="SELECT Staff.*,SUM(IF(Attendance.status=1,1,0)) totalPresent,SUM(IF(Attendance.status=0,1,0)) totalAbsent
                        FROM attendance_staff Attendance 
                        INNER JOIN staffs Staff ON Staff.id=Attendance.staffId 
                        AND Attendance.attendanceDate>='".$arrAyData['startDate']."' 
                        AND Attendance.attendanceDate<='".$arrAyData['endDate']."'
                        GROUP BY Staff.id ORDER BY Staff.name
                        ";

                       
                    $arrStaffAttendance     =$this->common_model->findAll($query);
                    //echo '<pre>';print_r($arrStudentAttendance);die;
                    if(!empty($arrStaffAttendance)){

                        $arrConditions=array('startDate'=>$arrAyData['startDate'],'endDate'=>$arrAyData['endDate']);
                        $arrAttendanceTotalWorkingDay=$this->attendance_model->get_staff_total_working_days($arrConditions);
                        $this->data['arrAttendanceTotalWorkingDay']  =   $arrAttendanceTotalWorkingDay;
                    }
                    

                   
                    $this->data['arrStaffAttendance']  =   html_escape( $arrStaffAttendance);
                }
               
            }
           //echo '<pre>'; print_r($this->data['arrStudentAttendance']);die;
            $this->data['arrJs'][]='js/jquery.table2excel';        
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function attendance_summary(){
                $startDate=$endDate=date('Y-m-d');

                if($this->input->get('filters',TRUE)){
                    $arrFilterSelected  =   $this->input->get('filters',TRUE);
                    $startDate=$arrFilterSelected['startDate'];
                    $endDate=$arrFilterSelected['endDate'];
                }

                $this->data['arrStaffAttendaceStats']=$this->_get_staff_attendance_summary(array('startDate'=>$startDate,'endDate'=>$endDate));
                $this->data['arrStudentAttendaceStats']=$this->_get_student_attendance_summary(array('startDate'=>$startDate,'endDate'=>$endDate));
                $query='SELECT count(0) totalActiveStaff FROM staffs Staff WHERE Staff.id!=1 AND Staff.isActive=\'1\'';
                $arrStaffCount      =   $this->common_model->get_row_record($query);
                $this->data['arrStaffCount']  =   $arrStaffCount;
                
                
                $arrFilters =   array();

                $selValue   =    html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:$startDate);
                $arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
                
                $selValue   =    html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:$endDate);
                $arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
            
                $this->data['arrFilters']   =   $arrFilters;

                $this->data['arrJs'][]='js/highcharts/highcharts';
                $this->data['arrJs'][]='js/highcharts/modules/data';
                $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 

                $this->data['view_file_path']=$this->uri->segments[1].'/today_stats';
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function today_stats(){
            $statsDate=date('Y-m-d');
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $statsDate=$arrFilterSelected['statsDate'];
            }

            $arrFilters =   array();

            $selValue   =    html_escape(!empty($arrFilterSelected['statsDate'])?$arrFilterSelected['statsDate']:$statsDate);
            $arrFilters[]  =   array('title'=>'Stats Date','type'=>'date','options'=>array('name'=>'filters[statsDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
            
           
            $this->data['arrFilters']   =   $arrFilters;

            $query='SELECT SUM(IF(AttendanceStaff.status=1,1,0)) totalPresent, 
                SUM(IF(AttendanceStaff.status=0,1,0)) totalAbsent 
                FROM attendance_staff AttendanceStaff 
                WHERE AttendanceStaff.attendanceDate=\''.$statsDate.'\'';

            $arrStaffAttendaceStats     =   $this->common_model->get_row_record($query);
            $this->data['arrStaffAttendaceStats']  =   $arrStaffAttendaceStats;

            // OR (Staff.joiningDate IS NOT NULL AND Staff.joiningDate>=\''.$statsDate.'\')
            $query='SELECT count(0) totalActiveStaff FROM staffs Staff WHERE Staff.id!=1 AND Staff.isActive=\'1\' AND (Staff.joiningDate IS NOT NULL OR Staff.joiningDate>=\''.$statsDate.'\')';
            $arrStaffCount      =   $this->common_model->get_row_record($query);
            $this->data['arrStaffCount']  =   $arrStaffCount;

            $query='SELECT SUM(IF(AttendanceStudent.status=1,1,0)) totalPresent, 
                SUM(IF(AttendanceStudent.status=0,1,0)) totalAbsent,
                AttendanceStudent.classId,AttendanceStudent.sectionId,
                Class.name className,ClassSection.name classSectionName 
                FROM attendance_student AttendanceStudent 
                INNER JOIN classes Class ON Class.id=AttendanceStudent.classId
                INNER JOIN class_sections ClassSection ON ClassSection.id=AttendanceStudent.sectionId
                WHERE AttendanceStudent.attendanceDate=\''.$statsDate.'\' GROUP BY AttendanceStudent.classId,AttendanceStudent.sectionId';

            $arrStudentAttendaceStats     =   $this->common_model->findAll($query);
            $this->data['arrStudentAttendaceStats']  =   $arrStudentAttendaceStats;
            //echo '<pre>';print_r($this->data);die;
            $this->data['todayStats']  =   1;
            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function _get_staff_attendance_summary($arrOptions){

            $startDate=$arrOptions['startDate'];
            $endDate=$arrOptions['endDate'];

            $query='SELECT SUM(IF(AttendanceStaff.status=1,1,0)) totalPresent, 
                SUM(IF(AttendanceStaff.status=0,1,0)) totalAbsent,AttendanceStaff.attendanceDate
                ,MIN(AttendanceStaff.created) submitDate,MAX(AttendanceStaff.modified) lastUpdate 
                FROM attendance_staff AttendanceStaff 
                WHERE AttendanceStaff.attendanceDate>=\''.$startDate.'\' 
                    AND AttendanceStaff.attendanceDate<=\''.$endDate.'\'
                    GROUP BY AttendanceStaff.attendanceDate
                    ';

                    
            $arrData     =   $this->common_model->findAll($query);
            $arrStaffAttendaceStats=array();
            if(!empty($arrData)){
                $arrStaffAttendaceStats=$arrData;
            }
            return $arrStaffAttendaceStats;
        }

        private function _get_student_attendance_summary($arrOptions){

            $startDate=$arrOptions['startDate'];
            $endDate=$arrOptions['endDate'];

            $query='SELECT SUM(IF(AttendanceStudent.status=1,1,0)) totalPresent, 
                SUM(IF(AttendanceStudent.status=0,1,0)) totalAbsent,
                MIN(AttendanceStudent.created) submitDate,MAX(AttendanceStudent.modified) lastUpdate,
                AttendanceStudent.classId,AttendanceStudent.sectionId,
                Class.name className,ClassSection.name classSectionName,AttendanceStudent.attendanceDate 
                FROM attendance_student AttendanceStudent 
                INNER JOIN classes Class ON Class.id=AttendanceStudent.classId
                INNER JOIN class_sections ClassSection ON ClassSection.id=AttendanceStudent.sectionId
                WHERE AttendanceStudent.attendanceDate>=\''.$startDate.'\' 
                    AND AttendanceStudent.attendanceDate<=\''.$endDate.'\'
                    GROUP BY AttendanceStudent.attendanceDate,AttendanceStudent.classId,AttendanceStudent.sectionId';

            $arrStudentAttendaceStats     =   $this->common_model->findAll($query);
            return $arrStudentAttendaceStats;
        }

        public function student_attendance($studentId){

            $this->load->model('student_model');
            $this->data['view_file_path'] ='attendance/calendar_student_attendance';

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function get_student_monthly_attendance(){

            $input = json_decode(file_get_contents('php://input'));
            $studentId =$input->StudentID;
            $currentDate =$input->Date;

            $attendanceDate = strtotime(date("Y-m-d"));

            $query_date = date("Y-m-d",strtotime($currentDate));
            $month_start_date = date('Y-m-01', strtotime($query_date));
            $month_end_date = date('Y-m-t', strtotime($query_date));




            $query='SELECT id as AttendanceId,inTime as TimeIn,outTime as TimeOut,status as Status,
                            attendanceDate as AttendanceDate ,studentId,lectureTimeTableId asMarkBy
                          FROM attendance_student WHERE studentId='.$studentId.' AND attendanceDate>="'.$month_start_date.'"
                           AND attendanceDate<="'.$month_end_date.'"';

           // $attendanceData   =   $this->common_model->findAll($query);
            $data = array();  

            $month_start_day = date('d',strtotime($currentDate));

            
            $today_day = date('d');

            $currentMonth = date('m');
            $attendace_month = date("m",strtotime($currentDate));
            if($currentMonth==$attendace_month){
              $end_day =  date('d');; 
            }
            else {
                $end_day =   date('Y-m-t', strtotime($query_date));
            }


            $data = array();
            //if($attendace_month<=date('m'))
			{
            for($i = 0; $i<=$end_day;$i++){                       

                 $AttendanceDate = date ("Y-m-d", strtotime("+$i day", strtotime($month_start_date)));
                $AttendanceId = 0;
                $Status = 'NA';
                $UserId = '';
                $TimeIn = '';
                $TimeOut = '';
                $MarkBy = false;
                $AttendanceDate = $AttendanceDate;

                $query='SELECT id as AttendanceId,inTime as TimeIn,outTime as TimeOut,status as Status,
                            attendanceDate as AttendanceDate ,studentId,lectureTimeTableId asMarkBy
                          FROM attendance_student WHERE studentId='.$studentId.' AND attendanceDate="'.$AttendanceDate.'"';

                $attendanceData   =   $this->common_model->get_row_record($query);


                if(!empty($attendanceData['AttendanceDate']) && $attendanceData['AttendanceDate']==$AttendanceDate){
                    
                    if($attendanceData['Status']==1){
                        $Status = 'P';
                    }
                    else if($attendanceData['Status']==2){
                        $Status = 'A';
                    }
                    else{
                        $Status = $attendanceData['Status'];
                    }
                    $AttendanceId   = $attendanceData['AttendanceId'];
                    $AttendanceId         = $attendanceData['studentId'];
                    $TimeIn         = $attendanceData['TimeIn'];
                    $TimeOut        = $attendanceData['TimeOut'];
                    $MarkBy         = $attendanceData['MarkBy'];


                }

                  $rs = array("AttendanceId"=>$AttendanceId,
                                "Status"=>$Status,
                                "UserId"=>$UserId,
                                "TimeIn"=>$TimeIn,
                                "TimeOut"=>$TimeOut,
                                "MarkBy"=>$MarkBy,
                                "AttendanceDate"=>$AttendanceDate,

                            );  
                  $data[] = $rs;
              }
          }
                

           $result = array('d' =>array($data));
           $result =  json_encode($result); 
           $result = str_replace('[[', '[', $result);
           $result = str_replace(']]', ']', $result);
           echo $result;
           
           exit();
        }
		
    public function update_attendance_status(){

            $input = json_decode(file_get_contents('php://input'));

           
            $studentId =$input->StudentID;
            $currentDate =$input->Date;
            $status =$input->status;
            if($status=='P'){
                $status = 1;
            }
            else if($status=='A'){
                $status = 2;
            }
           else{
                $status = 0;
            }


                $query='SELECT * FROM students WHERE id='.$studentId.' ';
                $student   =   $this->common_model->get_row_record($query);
           
                if(!empty($student)){
                    $studentId = $student['id'];
                    $classId = $student['classId'];
                    $sectionId = $student['sectionId'];
                    $attendanceDate = date('Y-m-d',strtotime($input->Date));                        
                    $isActive = 1;
                    echo $checkSql = "SELECT * FROM attendance_student WHERE attendanceDate = '".$attendanceDate."' 
                        AND studentId = '".$studentId."'";
                    $checkStudent   =   $this->common_model->get_row_record($checkSql);


                    if(count($checkStudent)>0){
                        echo $insert='UPDATE attendance_student SET status = "'.$status.'" WHERE 
                            attendanceDate = "'.$attendanceDate.'" AND studentId=  "'.$studentId.'" ';
                    
                    }
                    else {
                       echo $insert='INSERT INTO attendance_student (status,attendanceDate,studentId,classId,sectionId,isActive,created,modified)
                          VALUES("'.$status.'","'.$attendanceDate.'","'.$studentId.'","'.$classId.'","'.$sectionId.'","'.$isActive.'","now()","now()" )';
                    
                    }
                    $this->common_model->query($insert);
                echo "OK";die;
                }
                echo "NO OK";die;



    }
        
}

/* End of file attendance.php */
/* Location: ./application/controllers/attendance.php */
