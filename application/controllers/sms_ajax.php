<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class sms_ajax extends MY_Controller {

		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');  
        }

        public function get_transport_fee()
		{  
            $requestData = json_decode(file_get_contents('php://input', 'r'));;
			pr($requestData);           
        }
		
		public function sibling_search()
		{
			
			$academicYearId    =   $this->session->userdata['academic_year'];
						
			$this->data['textSearch'] = $this->input->get('textSearch',TRUE);
			$textSearch = $this->data['textSearch'];
			$sessData = $this->session->all_userdata();
			
			$query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherName as fname, StudentDetail.motherName as mname, StudentDetail.mobileNumber
            FROM students Student 
			INNER JOIN classes Class ON Class.id=Student.classId
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId where Student.academicYearId = '".$sessData['academic_year']."'  and ( fatherName LIKE '%$textSearch%')  ";
			
			
			$sib_data = $this->common_model->findAll($query);


			$optionHtml='';
			
			$optionHtml.="<table class='table table-bordered' id ='table_sibling'><thead><tr ><th><strong>SR</strong></th><th><strong>Admission No.</strong></th><th><strong>Student Name</strong></th><th><strong>Father Name</strong></th><th><strong>Mother Name</strong></th><th><strong>Mobile</strong></th><th><stong>Class</strong></th><th><strong>Section</strong></th><th><strong>Choose Sibling</strong></th></tr></thead><tbody>";

            if($sib_data){
				$n=1;
                for($i=0;$i<count($sib_data);$i++){
					
					$sql = "select a.sibling_adm_no, b.srId  from sibling_history a, students b WHERE a.sibling_adm_no=b.id and  a.adm_no=".$sib_data[$i]['id'];
					$sib_stu_detail = $this->common_model->findAll($sql);
					 
                    $optionHtml .='<tr><td>'. $n++ .'</td><td>'.$sib_data[$i]['srId'].'</td><td>'.$sib_data[$i]['name'].'</td><td>'.$sib_data[$i]['fname'].'</td><td>'.$sib_data[$i]['mname'].'</td><td>'.$sib_data[$i]['mobileNumber'].'</td><td>'.$sib_data[$i]['className'].'</td><td>'.$sib_data[$i]['classSectionName'].'</td><td><input type="checkbox" name="student[]" value="'.$sib_data[$i]['id'].'" class="siblings">';
					
					foreach($sib_stu_detail as $StudentAdmNo)
					{
						 $optionHtml .= '<a  title="Remove From Sibling" onclick=removeSibling('.$StudentAdmNo['sibling_adm_no']  .')>  [<b style="font-color:#ff0000 !important;"> '. $StudentAdmNo['srId'] .' X</b>]</a>';
					}
					$optionHtml .='</td><tr>';
				}
				
				$optionHtml .= '<tr><td colspan="8" align="left" id="info"></td><td  align="left"><button type="button" class="btn btn-success" value="Create Sibling" onclick="createSibling()">Create Sibling</button></td></tr>';

            }
            $optionHtml .= '</tbody></table>';
			echo json_encode ($optionHtml);
			die;
		}
		
		
		public function create_sibling()
		{
			$academicYearId    =   $this->session->userdata['academic_year'];
			$sessData = ($this->session->all_userdata());
			$this->data['siblingArr'] = $this->input->get('siblingArr',TRUE);
			$allAdmNo = $this->data['siblingArr'];
			
			foreach($allAdmNo as $adm_no)
			{
				foreach($allAdmNo as $sibling_adm_no)
				{
					if($adm_no!=$sibling_adm_no)
					{
						$sql="insert into sibling_history (`adm_no`, `sibling_adm_no`, created, modified, created_by, academic_year ) values ('".$adm_no."', '".$sibling_adm_no."' , NOW(), NOW(), '".$sessData['User']['userId']."', '". $academicYearId ."')";
						$this->common_model->query($sql);
					}
				}
			}
			echo "Success";
			die;
		}
		
		
		public function remove_sibling()
		{
			$sessData = ($this->session->all_userdata());
			$this->data['adm_no'] = $this->input->get('adm_no',TRUE);
			$adm_no = $this->data['adm_no'];
			
			$sql = "delete from sibling_history where adm_no=".$adm_no;
			$sql1 = "delete from sibling_history where sibling_adm_no=".$adm_no;
			$this->common_model->query($sql);
			$this->common_model->query($sql1);
			echo "Success";
			die;
		}
		
        public function edit_passanger()
		{
			$this->data['visibility'] = 1;
			$this->data['pickUpPointId'] = $this->input->get('pickUpPointId',TRUE);
			$pickUpPointId = $this->data['pickUpPointId'];
			$query = 'SELECT perMonthCharges FROM transport_pick_up_point where id= '.$pickUpPointId;
			
			$this->data['trans_fee'] =  $this->common_model->get_row_record($query);
			
			echo json_encode($this->data['trans_fee']);
			die;
        }      
		
		public function update_site_event_gallery()
		{
			
			$this->data['pic_id'] = $this->input->get('pic_id',TRUE);
			
			$query = 'update site_event_gallery set isActive = 0 where id= '.$this->data['pic_id'];
			
			$this->common_model->query($query);
			
			echo "sucesss";
			die;
        }
		
		
		public function get_rack()
		{
			$this->data['almirah_id'] = $this->input->get('almirah_id',TRUE);
			$almirah_id = $this->data['almirah_id'];
			$query = 'select a.* from book_almirah_rack a inner join book_almirah_rack_mapping b on a.id = b.rack_id where b.almirah_id = '.$almirah_id;
			
			$this->data['rack_id'] =  $this->common_model->findAll($query);
			
			echo json_encode($this->data['rack_id']);
			die;
        }
		
		public function set_academic_year()
		{
			$this->data['acedemic_years_ajax'] = $this->input->get('acedemic_years_ajax',TRUE);
			$acedemic_years_ajax = $this->data['acedemic_years_ajax'];
			
			$this->session->set_userdata('academic_year',$acedemic_years_ajax);
			
			echo "sucesss";
			die;
		}

		
		function get_dropdown_child_value()
		{
            if($this->input->get('childName', TRUE) && $this->input->get('childName', TRUE)=='distirct'){
                $stateId = $this->input->get('parentValue', TRUE);
                $this->load->model('city_model');
       
                $arrRecords = $this->city_model->get_cities(1, $stateId);
                $optionHtml='';
                if($arrRecords){
                    for($i=0;$i<count($arrRecords);$i++){
                        $optionHtml .='<option value="'.$arrRecords[$i]['id'].'">'.$arrRecords[$i]['name'].'</option>';
                    }
                }
                $optionHtml .='<option value="other">Other</option>';
                echo ($optionHtml);
				die;
            }
			die;
        }


		public function requestData(){
           return json_decode(file_get_contents('php://input', 'r'));           
        }
        public function responseData($data){
           echo json_encode($data);die;           
        }
		
		public function get_staff_login(){
			$username = "superadmin";
			$password = "admin@123";
			
			$query = 'Select * from staffs where username = "'.strtolower($username) .'"  and password = "'.md5($password).'"';
			
			$studentData=  $this->common_model->get_row_record($query);
			if($studentData){
				
				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
                $studentData['image_path'] = SITE_ROOT_URL.'/public/site_content/student_images/';
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'Invalid login credential';
			}
			return $this->responseData($studentData);
		}
		
		public function get_staff_login_det(){
			
			$username=$this->input->post('username');
			$password=$this->input->post('password');
			
			$query = 'Select * from staffs where username = "'.strtolower($username) .'"  and password = "'.md5($password).'"';
			
			$studentData=  $this->common_model->get_row_record($query);
			if($studentData){
				
				$studentData['status'] = '200';
				$studentData['error'] = false;
				
				$studentData['message'] = 'Success';
                $studentData['image_path'] = SITE_ROOT_URL.'/public/site_content/student_images/';
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				
				$studentData['message'] = 'Invalid login credential';
			}
			return $this->responseData($studentData);
		}
		
        public function get_student_login(){
			$arrData = array();
			$request = $this->requestData();
			$this->load->model('student_model');
			$query = 'SELECT S.id as student_id,academicYearId,rollNo,firstName,lastName,gender,classId,sectionId,registrationNo,
			enrollmentNo,profilePic,religion_id,category_id,house_id,fatherFirstName,fatherMiddleName,
			fatherLastName,motherName,dateOfBirth,mobileNumber
			FROM students AS S LEFT JOIN student_details AS SD ON S.id=SD.studentId 
			WHERE username = "'.strtolower($request->username).'"
			AND password = "'.md5($request->password).'"
			AND isActive = "1" ';
			$studentData=  $this->common_model->get_row_record($query);
			if($studentData){
				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
                $studentData['image_path'] = SITE_ROOT_URL.'/public/site_content/student_images/';
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'Invalid login credential';
			}
			return $this->responseData($studentData);
        }   










		public function get_student_fees()
        {
			$arrData = array();
			$request = $this->requestData();
			$student = $this->get_student_detail_by_id($request->student_id);	
			$this->load->model('student_model');
		    $academicYearId=$student['academicYearId'];
            $where = '';
            if(!empty($request->month)){
              $where =  " AND a.month ='".$request->month."' ";
            }
            

			 $sql2 = ("SELECT rec_no, GROUP_CONCAT(month) as month, a.created,
              ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid, discount , cancelled as reciept_cancel 
              FROM student_fees a inner join students b on a.student_id = b.id 
              WHERE b.id ='".$request->student_id."'  AND a.academicYearId ='".$academicYearId."'
               $where
              group by rec_no ORDER by a.id desc");
		
			 $arrStudent_fee    =$this->student_model->findAll($sql2);   
			 
			 	if($arrStudent_fee){
				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
				$studentData['student_id'] =$request->student_id;
				$studentData['fees'] = $arrStudent_fee;
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'No record found';
				$studentData['student_id'] =$request->student_id;
				$studentData['fees'] = $arrStudent_fee;
			}
			return $this->responseData($studentData);
			
		}
		
		
		 

		
        public function get_student_attendance()
        {
			$arrData = array();
			$request = $this->requestData();
			$this->load->model('student_model');
			$student = $this->get_student_detail_by_id($request->student_id);	
			$this->load->helper('date');
            //$staffId=2;
            $startAttendanceYear    =   date('Y');//ATTENDANCE_START_YEAR;
            $endAttendanceYear      =   date('Y');

            $selectedYear =   $endAttendanceYear;
            $selectedMonth =   date('n');
            $classId=$sectionId=0;
            $arrYears   =   array();
            for($i=$startAttendanceYear; $i<=$endAttendanceYear; $i++){
                $arrYears[$i]   =   $i;
            }
            $arrMonth   =   array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun'
                                    ,'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
                                    );
			if(!empty($request->month)){
                 $selectedMonth    =   $request->month;
            }

             $classId = $student['classId'];
             $sectionId= $student['sectionId'];  

            $arrYearMonthAllDates   =   $this->get_all_date_in_month($selectedYear, $selectedMonth);
            $arrHolidayDateStrTime   =   $this->get_all_holiday_strtime_between_dates($arrYearMonthAllDates[0], $arrYearMonthAllDates[(count($arrYearMonthAllDates)-1)], $classId, $sectionId);
            $arrWeeklyOffDays         =   unserialize(ATTENDANCE_WEEKLY_OFF_DAYS);

            if($classId>0 && $sectionId>0){
                $startDate=$arrYearMonthAllDates[0];
                $endDate=$arrYearMonthAllDates[(count($arrYearMonthAllDates)-1)];
                $query="SELECT AttendanceStudent.id,AttendanceStudent.attendanceDate,
                AttendanceStudent.status as attendance_status,AttendanceStudent.comment
                FROM attendance_student AttendanceStudent 
                INNER JOIN students Student ON Student.id=AttendanceStudent.studentId AND AttendanceStudent.classId=$classId AND AttendanceStudent.sectionId=$sectionId
                AND AttendanceStudent.attendanceDate>='$startDate' 
                AND AttendanceStudent.attendanceDate<='$endDate'
                WHERE Student.id = '".$request->student_id."'
                ORDER BY Student.name ASC
                ";
                       
                $arrStudentAttendance = $this->student_model->findAll($query);                       
            } 
			if($arrStudentAttendance){
				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
				$studentData['student_id'] =$request->student_id;
				$studentData['attendance'] = $arrStudentAttendance;
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'No record found';
				$studentData['student_id'] =$request->student_id;
				$studentData['attendance'] = $arrStudentAttendance;
			}
			return $this->responseData($studentData);
        } 

        public function get_student_detail_by_id($id){
        	$query = 'SELECT S.id,academicYearId,rollNo,firstName,lastName,gender,classId,sectionId,registrationNo,
			enrollmentNo,profilePic,religion_id,category_id,house_id,fatherFirstName,fatherMiddleName,
			fatherLastName,motherName,dateOfBirth,mobileNumber
			FROM students AS S LEFT JOIN student_details AS SD ON S.id=SD.studentId 
			WHERE S.id = "'.$id.'" ';
			$studentData=  $this->common_model->get_row_record($query);
			return $studentData;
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

        public function get_student_timetable(){
			$arrData = array();
			$request = $this->requestData();
			$this->load->model('student_model');
			
			$query='SELECT LTT.*,LTI.name timeIntervalName,LTI.startTime,LTI.endTime,Subject.name subjectName,CONCAT(Class.name,\'-\',ClassSection.name) classSectionName ,
                            Staff.firstName,Staff.middleName,Staff.lastName,AY.name acedemicYearName
                            FROM lecture_time_table LTT
                            INNER JOIN students Student ON Student.academicYearId=LTT.academicYearId 
                             
                             AND LTT.classId=Student.classId 
                             AND LTT.sectionId=Student.sectionId
                            INNER JOIN classes Class ON Class.id=LTT.classId
                            INNER JOIN subjects Subject ON Subject.id=LTT.subjectId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=LTT.sectionId
                            INNER JOIN staffs Staff ON Staff.id=LTT.staffId
                            INNER JOIN acedemic_years AY ON AY.id=LTT.academicYearId 
                            INNER JOIN lecture_time_interval LTI ON LTT.lectureIntervalId=LTI.id
                            WHERE Student.id='.$request->student_id.'  ORDER BY LTI.startTime ASC';
            $arrTimeTableData       =   $this->student_model->findAll($query);
			if($arrTimeTableData){
								$studentData['student_id'] =$request->student_id;

				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
				$studentData['timetablelist'] = $arrTimeTableData;

			}else {
								$studentData['student_id'] =$request->student_id;

				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'No record found';
				$studentData['timetablelist'] = $arrTimeTableData;
			}
			return $this->responseData($studentData);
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

         public function get_school_detail(){
            $arrData = array();
            $request = $this->requestData();
            $this->load->model('student_model');
            $query = 'SELECT * FROM settings 
                    WHERE school_code = "'.strtolower($request->school_code).'"
                    AND is_active = "1" ';
            $studentData=  $this->common_model->get_row_record($query);
            if($studentData){
                $studentData['status'] = '200';
                $studentData['error'] = false;
                $studentData['message'] = 'Success';                
            }else {
                $studentData['status'] = '200';
                $studentData['error'] = true;
                $studentData['message'] = 'Invalid school code';
            }
            return $this->responseData($studentData);
        }

    public function get_academic_calendar() 
    {
         $studentData = array();
        $request = $this->requestData();
        $this->load->model('calendar_model');
        // Our Stand and End Dates
        $start = trim(strtotime($request->start));
        $end = trim(strtotime($request->end));
        $startdt = new DateTime('now'); // setup a local datetime
        $startdt->setTimestamp($start); // Set the date based on timestamp
        $format = $startdt->format('Y-m-d H:i:s');
        $enddt = new DateTime('now'); // setup a local datetime
        $enddt->setTimestamp($end); // Set the date based on timestamp
        $format2 = $enddt->format('Y-m-d H:i:s');
        $events = $this->calendar_model->get_events($format, $format2);
        $data_events = array();

        foreach($events->result() as $r) { 
            $data_events[] = array(
                "id" => $r->ID,
                "title" => $r->title,
                "description" => $r->description,
                "end" => $r->end,
                "start" => $r->start
            );
        }      
        if($data_events){
                $studentData['status'] = '200';
                $studentData['error'] = false;
                $studentData['message'] = 'Success'; 
                  $studentData['events'] = $data_events;               
            }else {
                $studentData['status'] = '200';
                $studentData['error'] = true;
                $studentData['message'] = 'No record found';
                $studentData['events'] = $data_events;               
            }
       return $this->responseData($studentData);
    } 

     public function get_my_class_teacher(){
            $arrData = array();
            $request = $this->requestData();
            $this->load->model('common_model');
            $query = 'SELECT firstName,middleName,lastName,email,profilePic,mobileNumber
                         FROM attendance_managers AS AM 
                         INNER JOIN staffs AS S ON S.id = AM.staffId
                         LEFT JOIN staff_personal_details AS SPD ON S.id = SPD.staffId
                    WHERE classId = "'.strtolower($request->classId).'"
                    AND sectionId = "'.strtolower($request->sectionId).'" AND AM.isActive = "1" ';
            $studentData=  $this->common_model->get_row_record($query);
            if($studentData){
                $arrData['status'] = '200';
                $arrData['error'] = false;
                $arrData['message'] = 'Success';
                $arrData['image_path'] = SITE_ROOT_URL.'/public/site_content/staff_images/200X200/';
                $arrData['teacher'] = $studentData;   
            }else {
                $arrData['status'] = '200';
                $arrData['error'] = true;
                $arrData['message'] = 'No record found';
                $arrData['teacher'] = $studentData;   
            }
            return $this->responseData($arrData);
        }

        public function get_exam_scheme(){
            $arrData = array();
            $request = $this->requestData();
             $this->load->model('common_model');
            $studentData =  $this->get_student_detail_by_id($request->student_id);
            $academicYearId=$studentData['academicYearId'];
            $classId=$studentData['classId'];
            $sectionId=$studentData['sectionId'];        
            $query="SELECT Exam.*,
                 AcedemicYear.name acedemicYearName,ExamInterval.examIntervalName,
                 Subject.name subjectName,
                 CONCAT(Class.name) className
                 FROM exams Exam
                 INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Exam.academicYearId                 
                 INNER JOIN subjects Subject ON Subject.id=Exam.subjectId
                 INNER JOIN classes Class ON Class.id=Exam.classId         
                 LEFT JOIN exam_intervals ExamInterval ON ExamInterval.id=Exam.examIntervalId
                 WHERE AcedemicYear.id='".$academicYearId."' 
                 AND Exam.isActive='1' 
                 AND Exam.classId= '".$classId."' 
                 AND Exam.sectionId= '".$sectionId."' 
                 ORDER BY Class.flow ASC,Exam.examDate ASC ";
                 //GROUP BY Class.id,Exam.id
            $arrExamSchemeData=$this->common_model->findAll($query);  
            if($arrExamSchemeData){
                $arrData['status'] = '200';
                $arrData['error'] = false;
                $arrData['message'] = 'Success';
                $arrData['examList'] = $arrExamSchemeData;   
            }else {
                $arrData['status'] = '200';
                $arrData['error'] = true;
                $arrData['message'] = 'No record found';
                $arrData['examList'] = $arrExamSchemeData;   
            }
            return $this->responseData($arrData);         

        }
		
		public function cheque_bounce()
		{
			$sessData = ($this->session->all_userdata());
			$this->data['rec_no'] = $this->input->get('rec_no',TRUE);
			$this->data['remark'] = $this->input->get('remark',TRUE);
			$this->data['student_id'] = $this->input->get('student_id',TRUE);
			
			$sql = 'update student_fees set cancelled = "'.YES.'" , remarks= "'.$this->data['remark'].'"  where rec_no = '.$this->data['rec_no'].' and academicYearId = '.$sessData['academic_year'];
			
			$this->common_model->query($sql);
			
			$sql1 = 'insert into cheque_bounce (srID, rec_no, academicYearId, remarks, cheque_bounce_amt, created_by, is_paid, paid_amt, created) values ('.$this->data['student_id'].', '.$this->data['rec_no'].', '.$sessData['academic_year'].',"'.$this->data['remark'].'", "100", '.$sessData['User']['userId'].', "0", "0", NOW())';
			
			$this->common_model->query($sql1);
			
			echo "sucesss";
			die;
		}
		
		public function enquiry_remarks()
		{
			$sessData = ($this->session->all_userdata());
			
			$this->data['enq_id'] = $this->input->get('enq_id',TRUE);
			$this->data['remark'] = $this->input->get('remark',TRUE);
			
			$sql = 'insert into 

			(enq_id, remarks, created_by, academicyearid, created) values ('.$this->data['enq_id'].', "'.$this->data['remark'].'", '.$sessData['User']['userId'].', '.$sessData['academic_year'].', NOW())';
			
			$this->common_model->query($sql);
			
			echo "sucesss";
			die;
		}
		
		public function get_enq_remarks()
		{
			$sessData = ($this->session->all_userdata());
			$this->data['enq_id'] = $this->input->get('enq_id',TRUE);
			$query = "SELECT a.remarks, a.created, b.name FROM enquiry_details a inner join staffs b on b.id = a.created_by 
			where a.enq_id= ".$this->data['enq_id'];
			
			$this->data['enq_details'] =  $this->common_model->findAll($query);
			
			echo json_encode($this->data['enq_details']);
			
			die;
		}
		
		public function get_enq_details()
		{
			$sessData = ($this->session->all_userdata());
			$this->data['enq_id'] = $this->input->get('enq_id',TRUE);
			$query = 'Select a.* from student_enquiry a where 1 = 1 and academicYearId = '.$this->session->userdata['academic_year'].' and a.status = "'.Prospectus.'" and a.id= "'.$this->data['enq_id'].'"  order by a.enq_no desc';
			
			$this->data['enq_details'] =  $this->common_model->findAll($query);
			
			echo json_encode($this->data['enq_details']);
			
			die;
		}
		
		public function get_enq_detail()
		{
			$sessData = ($this->session->all_userdata());
			
			$query = 'Select a.*, b.name as class_name, c.mode_name from student_enquiry a
				inner join classes b on a.class_id = b.id
				inner join mode_of_enquiry c on a.mode_of_enquiry = c.id
				where 1 = 1 and academicYearId = '.$this->session->userdata['academic_year'].' and a.status = "'.Prospectus.'"   order by a.enq_no desc';
			
			$this->data['enq_details'] =  $this->common_model->findAll($query);
			
			echo json_encode($this->data['enq_details']);
			
			die;
		}
		
		
		public function update_study_material()
		{
			
			$this->data['study_mat_id'] = $this->input->get('study_mat_id',TRUE);
			$query = 'update  study_material_description set isActive = "0" where id = '.$this->data['study_mat_id'].'  ';
			
			$this->common_model->query($query);
			
			
			echo "sucesss";
			
			die;
		}
		
		public function update_home_work()
		{
			
			$this->data['study_mat_id'] = $this->input->get('study_mat_id',TRUE);
			$query = 'update  home_work_description set isActive = "0" where id = '.$this->data['study_mat_id'].'  ';
			
			$this->common_model->query($query);
			
			
			echo "sucesss";
			
			die;
		}
		
		public function update_student_fee()
		{
			$sessData = ($this->session->all_userdata());
			$this->data['student_fee_id'] = $this->input->get('student_fee_id',TRUE);
			$this->data['student_id'] = $this->input->get('student_id',TRUE);
			
			
			
			$sql = "UPDATE student_fee_details inner join students on (student_fee_details.student_id = students.id) INNER JOIN fees ON (students.classID = fees.class_id)  and students.new_old = fees.new_old 
			SET 
			student_fee_details.head1_apr = fees.head1_apr,
			student_fee_details.head2_apr = fees.head2_apr,
			student_fee_details.head3_apr = fees.head3_apr,
			student_fee_details.head4_apr = fees.head4_apr,
			student_fee_details.head5_apr = fees.head5_apr,
			student_fee_details.head6_apr = fees.head6_apr,
			student_fee_details.head7_apr = fees.head7_apr,
			student_fee_details.head8_apr = fees.head8_apr,
			student_fee_details.head9_apr = fees.head9_apr,
			student_fee_details.head10_apr = fees.head10_apr,
			student_fee_details.head11_apr = fees.head11_apr,
			student_fee_details.head12_apr = fees.head12_apr,
			student_fee_details.head13_apr = fees.head13_apr,
			student_fee_details.head14_apr = fees.head14_apr,
			student_fee_details.head15_apr = fees.head15_apr,
			student_fee_details.head1_may = fees.head1_may,
			student_fee_details.head2_may = fees.head2_may,
			student_fee_details.head3_may = fees.head3_may,
			student_fee_details.head4_may = fees.head4_may,
			student_fee_details.head5_may = fees.head5_may,
			student_fee_details.head6_may = fees.head6_may,
			student_fee_details.head7_may = fees.head7_may,
			student_fee_details.head8_may = fees.head8_may,
			student_fee_details.head9_may = fees.head9_may,
			student_fee_details.head10_may = fees.head10_may,
			student_fee_details.head11_may = fees.head11_may,
			student_fee_details.head12_may = fees.head12_may,
			student_fee_details.head13_may = fees.head13_may,
			student_fee_details.head14_may = fees.head14_may,
			student_fee_details.head15_may = fees.head15_may,
			student_fee_details.head1_jun = fees.head1_jun,
			student_fee_details.head2_jun = fees.head2_jun,
			student_fee_details.head3_jun = fees.head3_jun,
			student_fee_details.head4_jun = fees.head4_jun,
			student_fee_details.head5_jun = fees.head5_jun,
			student_fee_details.head6_jun = fees.head6_jun,
			student_fee_details.head7_jun = fees.head7_jun,
			student_fee_details.head8_jun = fees.head8_jun,
			student_fee_details.head9_jun = fees.head9_jun,
			student_fee_details.head10_jun = fees.head10_jun,
			student_fee_details.head11_jun = fees.head11_jun,
			student_fee_details.head12_jun = fees.head12_jun,
			student_fee_details.head13_jun = fees.head13_jun,
			student_fee_details.head14_jun = fees.head14_jun,
			student_fee_details.head15_jun = fees.head15_jun,
			student_fee_details.head1_jul = fees.head1_jul,
			student_fee_details.head2_jul = fees.head2_jul,
			student_fee_details.head3_jul = fees.head3_jul,
			student_fee_details.head4_jul = fees.head4_jul,
			student_fee_details.head5_jul = fees.head5_jul,
			student_fee_details.head6_jul = fees.head6_jul,
			student_fee_details.head7_jul = fees.head7_jul,
			student_fee_details.head8_jul = fees.head8_jul,
			student_fee_details.head9_jul = fees.head9_jul,
			student_fee_details.head10_jul = fees.head10_jul,
			student_fee_details.head11_jul = fees.head11_jul,
			student_fee_details.head12_jul = fees.head12_jul,
			student_fee_details.head13_jul = fees.head13_jul,
			student_fee_details.head14_jul = fees.head14_jul,
			student_fee_details.head15_jul = fees.head15_jul,
			student_fee_details.head1_aug = fees.head1_aug,
			student_fee_details.head2_aug = fees.head2_aug,
			student_fee_details.head3_aug = fees.head3_aug,
			student_fee_details.head4_aug = fees.head4_aug,
			student_fee_details.head5_aug = fees.head5_aug,
			student_fee_details.head6_aug = fees.head6_aug,
			student_fee_details.head7_aug = fees.head7_aug,
			student_fee_details.head8_aug = fees.head8_aug,
			student_fee_details.head9_aug = fees.head9_aug,
			student_fee_details.head10_aug = fees.head10_aug,
			student_fee_details.head11_aug = fees.head11_aug,
			student_fee_details.head12_aug = fees.head12_aug,
			student_fee_details.head13_aug = fees.head13_aug,
			student_fee_details.head14_aug = fees.head14_aug,
			student_fee_details.head15_aug = fees.head15_aug,
			student_fee_details.head1_sep = fees.head1_sep,
			student_fee_details.head2_sep = fees.head2_sep,
			student_fee_details.head3_sep = fees.head3_sep,
			student_fee_details.head4_sep = fees.head4_sep,
			student_fee_details.head5_sep = fees.head5_sep,
			student_fee_details.head6_sep = fees.head6_sep,
			student_fee_details.head7_sep = fees.head7_sep,
			student_fee_details.head8_sep = fees.head8_sep,
			student_fee_details.head9_sep = fees.head9_sep,
			student_fee_details.head10_sep = fees.head10_sep,
			student_fee_details.head11_sep = fees.head11_sep,
			student_fee_details.head12_sep = fees.head12_sep,
			student_fee_details.head13_sep = fees.head13_sep,
			student_fee_details.head14_sep = fees.head14_sep,
			student_fee_details.head15_sep = fees.head15_sep,
			student_fee_details.head1_oct = fees.head1_oct,
			student_fee_details.head2_oct = fees.head2_oct,
			student_fee_details.head3_oct = fees.head3_oct,
			student_fee_details.head4_oct = fees.head4_oct,
			student_fee_details.head5_oct = fees.head5_oct,
			student_fee_details.head6_oct = fees.head6_oct,
			student_fee_details.head7_oct = fees.head7_oct,
			student_fee_details.head8_oct = fees.head8_oct,
			student_fee_details.head9_oct = fees.head9_oct,
			student_fee_details.head10_oct = fees.head10_oct,
			student_fee_details.head11_oct = fees.head11_oct,
			student_fee_details.head12_oct = fees.head12_oct,
			student_fee_details.head13_oct = fees.head13_oct,
			student_fee_details.head14_oct = fees.head14_oct,
			student_fee_details.head15_oct = fees.head15_oct,
			student_fee_details.head1_nov = fees.head1_nov,
			student_fee_details.head2_nov = fees.head2_nov,
			student_fee_details.head3_nov = fees.head3_nov,
			student_fee_details.head4_nov = fees.head4_nov,
			student_fee_details.head5_nov = fees.head5_nov,
			student_fee_details.head6_nov = fees.head6_nov,
			student_fee_details.head7_nov = fees.head7_nov,
			student_fee_details.head8_nov = fees.head8_nov,
			student_fee_details.head9_nov = fees.head9_nov,
			student_fee_details.head10_nov = fees.head10_nov,
			student_fee_details.head11_nov = fees.head11_nov,
			student_fee_details.head12_nov = fees.head12_nov,
			student_fee_details.head13_nov = fees.head13_nov,
			student_fee_details.head14_nov = fees.head14_nov,
			student_fee_details.head15_nov = fees.head15_nov,
			student_fee_details.head1_dec = fees.head1_dec,
			student_fee_details.head2_dec = fees.head2_dec,
			student_fee_details.head3_dec = fees.head3_dec,
			student_fee_details.head4_dec = fees.head4_dec,
			student_fee_details.head5_dec = fees.head5_dec,
			student_fee_details.head6_dec = fees.head6_dec,
			student_fee_details.head7_dec = fees.head7_dec,
			student_fee_details.head8_dec = fees.head8_dec,
			student_fee_details.head9_dec = fees.head9_dec,
			student_fee_details.head10_dec = fees.head10_dec,
			student_fee_details.head11_dec = fees.head11_dec,
			student_fee_details.head12_dec = fees.head12_dec,
			student_fee_details.head13_dec = fees.head13_dec,
			student_fee_details.head14_dec = fees.head14_dec,
			student_fee_details.head15_dec = fees.head15_dec,
			student_fee_details.head1_jan = fees.head1_jan,
			student_fee_details.head2_jan = fees.head2_jan,
			student_fee_details.head3_jan = fees.head3_jan,
			student_fee_details.head4_jan = fees.head4_jan,
			student_fee_details.head5_jan = fees.head5_jan,
			student_fee_details.head6_jan = fees.head6_jan,
			student_fee_details.head7_jan = fees.head7_jan,
			student_fee_details.head8_jan = fees.head8_jan,
			student_fee_details.head9_jan = fees.head9_jan,
			student_fee_details.head10_jan = fees.head10_jan,
			student_fee_details.head11_jan = fees.head11_jan,
			student_fee_details.head12_jan = fees.head12_jan,
			student_fee_details.head13_jan = fees.head13_jan,
			student_fee_details.head14_jan = fees.head14_jan,
			student_fee_details.head15_jan = fees.head15_jan,
			student_fee_details.head1_feb = fees.head1_feb,
			student_fee_details.head2_feb = fees.head2_feb,
			student_fee_details.head3_feb = fees.head3_feb,
			student_fee_details.head4_feb = fees.head4_feb,
			student_fee_details.head5_feb = fees.head5_feb,
			student_fee_details.head6_feb = fees.head6_feb,
			student_fee_details.head7_feb = fees.head7_feb,
			student_fee_details.head8_feb = fees.head8_feb,
			student_fee_details.head9_feb = fees.head9_feb,
			student_fee_details.head10_feb = fees.head10_feb,
			student_fee_details.head11_feb = fees.head11_feb,
			student_fee_details.head12_feb = fees.head12_feb,
			student_fee_details.head13_feb = fees.head13_feb,
			student_fee_details.head14_feb = fees.head14_feb,
			student_fee_details.head15_feb = fees.head15_feb,
			student_fee_details.head1_mar = fees.head1_mar,
			student_fee_details.head2_mar = fees.head2_mar,
			student_fee_details.head3_mar = fees.head3_mar,
			student_fee_details.head4_mar = fees.head4_mar,
			student_fee_details.head5_mar = fees.head5_mar,
			student_fee_details.head6_mar = fees.head6_mar,
			student_fee_details.head7_mar = fees.head7_mar,
			student_fee_details.head8_mar = fees.head8_mar,
			student_fee_details.head9_mar = fees.head9_mar,
			student_fee_details.head10_mar = fees.head10_mar,
			student_fee_details.head11_mar = fees.head11_mar,
			student_fee_details.head12_mar = fees.head12_mar,
			student_fee_details.head13_mar = fees.head13_mar,
			student_fee_details.head14_mar = fees.head14_mar,
			student_fee_details.head15_mar = fees.head15_mar,
			student_fee_details.fee_category_name = '',
			student_fee_details.remarks = ''
			where student_fee_details.id= ". $this->data['student_fee_id'] ; 
			
			$this->common_model->query($sql);
			
			$sql1 = 'insert into student_logactions (student_id, action_performed, created_by, created_on, created) values ('.$this->data['student_id'].', "FEE TYPE CHANGED TO GENERAL",'.$sessData['User']['userId'].', NOW(), NOW())';
			
			$this->common_model->query($sql1);
			
			
			echo "success";
			die;
		}
		
		public function refreshCaptcha()
		{

			$this->load->helper('captcha');
		   // Captcha configuration
			$config = array(
				'img_path'      => 'captcha_images/',
				'img_url'       => base_url().'captcha_images/',
				'font_path'     => 'system/fonts/texb.ttf',
				'img_width'     => '200',
				'img_height'    => 50,
				'word_length'   => 5,
				'font_size'     => 20
			);
			$captcha = create_captcha($config);        
			// Unset previous captcha and set new captcha word
			$this->session->unset_userdata('umsCaptcha');
			//$this->session->set_userdata('umsCaptcha',$captcha['word']); 
			

			echo $captcha['image'];
			
				
			die;
		}
        public function phptext($text,$textColor,$backgroundColor='',$fontSize,$imgWidth,$imgHeight,$dir,$fileName)
    {
        /* settings */
        $font = FCPATH.'public/new_theme_gen/assets/fonts/monofont.ttf';/* font */
        $textColor=$this->hexToRGB($textColor); 
        
        $im = imagecreatetruecolor($imgWidth, $imgHeight);  
        $textColor = imagecolorallocate($im, $textColor['r'],$textColor['g'],$textColor['b']);  
        
        if($backgroundColor==''){/*select random color*/
            $colorCode=array('#56aad8', '#61c4a8', '#d3ab92');
            $backgroundColor = $this->hexToRGB($colorCode[rand(0, count($colorCode)-1)]);
            $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
        }else{/*select background color as provided*/
            $backgroundColor = $this->hexToRGB($backgroundColor);
            $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
        }
        
        imagefill($im,0,0,$backgroundColor);    
        list($x, $y) = $this->ImageTTFCenter($im, $text, $font, $fontSize); 
        imagettftext($im, $fontSize, 0, $x, $y, $textColor, $font, $text);
        if(imagejpeg($im,$dir.$fileName,90)){/*save image as JPG*/
            return json_encode(array('status'=>TRUE,'image'=>$dir.$fileName));
        imagedestroy($im);  
        }
    }   
    
    public function phpcaptcha($textColor,$backgroundColor,$imgWidth,$imgHeight,$noiceLines=0,$noiceDots=0,$noiceColor='#162453')
    {   
        /* Settings */
        $text=$this->random();
        $font = FCPATH.'public/new_theme_gen/assets/fonts/monofont.ttf';/* font */
        $textColor=$this->hexToRGB($textColor); 
        $fontSize = $imgHeight * 0.75;
        
        $im = imagecreatetruecolor($imgWidth, $imgHeight);  
        $textColor = imagecolorallocate($im, $textColor['r'],$textColor['g'],$textColor['b']);          
        
        $backgroundColor = $this->hexToRGB($backgroundColor);
        $backgroundColor = imagecolorallocate($im, $backgroundColor['r'],$backgroundColor['g'],$backgroundColor['b']);
                
        /* generating lines randomly in background of image */
        if($noiceLines>0){
        $noiceColor=$this->hexToRGB($noiceColor);   
        $noiceColor = imagecolorallocate($im, $noiceColor['r'],$noiceColor['g'],$noiceColor['b']);
        for( $i=0; $i<$noiceLines; $i++ ) {             
            imageline($im, mt_rand(0,$imgWidth), mt_rand(0,$imgHeight),
            mt_rand(0,$imgWidth), mt_rand(0,$imgHeight), $noiceColor);
        }}              
                
        if($noiceDots>0){/* generating the dots randomly in background */
        for( $i=0; $i<$noiceDots; $i++ ) {
            imagefilledellipse($im, mt_rand(0,$imgWidth),
            mt_rand(0,$imgHeight), 3, 3, $textColor);
        }}  

        $im = imagecreatetruecolor($imgWidth, $imgHeight);

        // sets background to red
        $red = imagecolorallocate($im, 255,255,255);
    
        
        imagefill($im,0,0,$red);    
        list($x, $y) = $this->ImageTTFCenter($im, $text, $font, $fontSize); 
        imagettftext($im, $fontSize, 0, $x, $y, $textColor, $font, $text);      

        imagejpeg($im,NULL,90);/* Showing image */
        header('Content-Type: image/jpeg');/* defining the image type to be shown in browser widow */
        imagedestroy($im);/* Destroying image instance */
        
        $_SESSION['captcha_code'] = $text;/* set random text in session for captcha validation*/
        
    }
    
    /*for random string*/
    protected function random($characters=6,$letters = '23456789bcdfghjkmnpqrstvwxyz'){
        $str='';
        for ($i=0; $i<$characters; $i++) { 
            $str .= substr($letters, mt_rand(0, strlen($letters)-1), 1);
        }
        return $str;
    }   
    
    /*function to convert hex value to rgb array*/
    protected function hexToRGB($colour)
    {
            if ( $colour[0] == '#' ) {
                    $colour = substr( $colour, 1 );
            }
            if ( strlen( $colour ) == 6 ) {
                    list( $r, $g, $b ) = array( $colour[0] . $colour[1], $colour[2] . $colour[3], $colour[4] . $colour[5] );
            } elseif ( strlen( $colour ) == 3 ) {
                    list( $r, $g, $b ) = array( $colour[0] . $colour[0], $colour[1] . $colour[1], $colour[2] . $colour[2] );
            } else {
                    return false;
            }
            $r = hexdec( $r );
            $g = hexdec( $g );
            $b = hexdec( $b );
            return array( 'r' => $r, 'g' => $g, 'b' => $b );
    }       
        
    /*function to get center position on image*/
    protected function ImageTTFCenter($image, $text, $font, $size, $angle = 8) 
    {
        $xi = imagesx($image);
        $yi = imagesy($image);
        $box = imagettfbbox($size, $angle, $font, $text);
        $xr = abs(max($box[2], $box[4]));
        $yr = abs(max($box[5], $box[7]));
        $x = intval(($xi - $xr) / 2);
        $y = intval(($yi + $yr) / 2);
        return array($x, $y);   
    }

    public function get_captcha(){
		
		
		$this->session->unset_userdata('umsCaptcha');
		$sessCaptcha = $this->session->userdata('session_id');
		
		
		//$cap_code = substr($sessCaptcha,0,6);
		$cap_code =  mt_rand(100000, 999999);
		
		$this->session->set_userdata('umsCaptcha',$cap_code); 
		
		
		//$captch = $this->my_captcha();
        //$data['captch_image'] = $captch['image'];
        //$data['security_token'] = $captch['word']; 
        $data['security_token'] = $cap_code; 
        echo json_encode($data);
        die;
    } 
     public function my_captcha(){
        $this->load->helper('captcha');
       // Captcha configuration
        $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'font_path'     => 'system/fonts/texb.ttf',
            'img_width'     => '200',
            'img_height'    => 50,
            'word_length'   => 5,
            'font_size'     => 20
        );
       $captcha = create_captcha($config);        
        // Unset previous captcha and set new captcha word
        $this->session->unset_userdata('umsCaptcha');
        $this->session->set_userdata('umsCaptcha',$captcha['word']); 
        return $captcha;
       // print_r($captcha);die;       
        // Display captcha image
        //return $captcha['image'];
    } 

    public function post_student_leave_request()
        {
            $studentData = array();
            $request = $this->requestData();  

            $student_id = $request->student_id;
            $date_to = $request->date_to;
            $date_from = $request->date_from;
            $leave_reason = $request->leave_reason;
            $approve_status = 1;
            $approved_by = 0;
            $this->load->model('common_model');

            $insertData = array(
                                'student_id'=>$student_id,
                                'date_from'=>$date_from,
                                'date_to'=>$date_to,
                                'leave_reason'=>$leave_reason,
                                'approve_status'=>$approve_status,
                                'approved_by'=>$approved_by,
                                'created'=> 'NOW()',
                                'modified'=>'NOW()'
                            );
            $id = $this->common_model->insert('student_leave_request',$insertData, 1);
            if($id){
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = false;
                $studentData['message'] = 'Success';

            }else {
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = true;
                $studentData['message'] = 'No record found';
            }
          return $this->responseData($studentData);   

        }

      public function get_student_leave_request()
        {
            $studentData = array();
            $request = $this->requestData();  

            $student_id = $request->student_id;
           
            $this->load->model('student_model');

            
             $sql2 = "SELECT * FROM student_leave_request  WHERE id ='".$request->student_id."' ORDER BY id desc";
        
             $leaveData    =$this->student_model->findAll($sql2); 
            if($leaveData){
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = false;
                $studentData['message'] = 'Success';
                $studentData['leave'] = $leaveData;
            }else {
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = true;
                $studentData['message'] = 'No record found';
                 $studentData['leave'] = array();
                 
            }
          return $this->responseData($studentData);   

        }
		
		public function save_image_from_webcam()
		{
			$filename = date('YmdHis') . '.jpg';
			$result = file_put_contents( "public/images/upload/".$filename, file_get_contents('php://input') );
			
			echo $filename;
		}
		
		public function get_sibling_detail(){
			$arrData = array();
			$request = $this->requestData();
			$student_id = $request->student_id;
			$student = $this->get_student_detail_by_id($request->student_id);	
			$this->load->model('student_model');
            
			$query = "select a.*,b.name, b.username, b.password from sibling_history a, students b WHERE a.sibling_adm_no=b.id and  a.adm_no=".$request->student_id."";
			$studentData=  $this->common_model->findAll($query);
			if($studentData){
				$studentData['status'] = '200';
				$studentData['error'] = false;
				$studentData['message'] = 'Success';
				$studentData['fees'] = $studentData;
            
			}else {
				$studentData['status'] = '200';
				$studentData['error'] = true;
				$studentData['message'] = 'Invalid login credential';
				
			}
			return $this->responseData($studentData);
        }  
		
        public function get_student_assignment()
        {
            $studentData = array();
            $request = $this->requestData();  

            $student_id = $request->student_id;
            $student = $this->get_student_detail_by_id($request->student_id);   
             $classId = $student['classId'];
             $sectionId= $student['sectionId'];
             $academicYearId= $student['academicYearId'];

              $start_date= ($request->start_date)?$request->start_date." 00:00:00":"";
              $end_date= ($request->end_date)?$request->end_date." 21:59:59":"";
              $where  = "";
              if (!empty($start_date) && !empty($start_date)) {
               $where = " AND  Assignment.created >= '".$start_date."'
                  AND Assignment.created <= '".$end_date."' ";

                  # code...
              }


            $this->load->model('student_model');

            
               $query="SELECT Assignment.*,
                 AcedemicYear.name acedemicYearName,Subject.name subjectName,
                 CONCAT(Class.name,'-',ClassSection.name) classSectionName,
                 Staff.email,Staff.firstName staffFirstName
                 FROM assignments Assignment
                 INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Assignment.academicYearId
                 INNER JOIN subjects Subject ON Subject.id=Assignment.subjectId
                 INNER JOIN classes Class ON Class.id=Assignment.classId
                 INNER JOIN class_sections ClassSection ON ClassSection.id=Assignment.sectionId
                 INNER JOIN staffs Staff ON Staff.id=Assignment.staffId
                  WHERE Assignment.sectionId = '".$sectionId."'  
                  AND  Assignment.classId= '".$classId."'
                  AND Assignment.academicYearId = '".$academicYearId."'  
                   $where          

                  ORDER BY Assignment.id DESC
                 ";

                    
             $leaveData    =$this->student_model->findAll($query); 
            if($leaveData){
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = false;
                $studentData['message'] = 'Success';
                $studentData['leave'] = $leaveData;
            }else {
                $studentData['student_id'] =$request->student_id;
                $studentData['status'] = '200';
                $studentData['error'] = true;
                $studentData['message'] = 'No record found';
                 $studentData['leave'] = array();
            }
          return $this->responseData($studentData);   
    
        }

 }