<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Assignment extends MY_Controller {

	/**
	 * Assignment controller.
	 *

	 * So any other public methods not prefixed with an underscore will
	 * map to /book/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Assignment class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }

        function assignment_listing($start_limit=0){
            $this->load->helper('date');

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['academicYearId']))
                    $arrConditions[]    =   'Assignment.academicYearId = '.$arrFilterSelected['academicYearId'];
                
                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'Assignment.classId='.$arrClassSection[0];
                    $arrConditions[]    =   'Assignment.sectionId='.$arrClassSection[1];
                }

                if(!empty($arrFilterSelected['subjectId']))
                    $arrConditions[]    =   'Assignment.subjectId='.$arrFilterSelected['subjectId'];

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Assignment.name LIKE \'%'.$arrFilterSelected['name'].'%\'';
                if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
            }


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
                 ".$varWhereClause." ORDER BY Assignment.id 
                 ";
            $this->get_records($start_limit, $query);


            $arrFilters =   array();

            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM acedemic_years WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            
            $arrSelectOptions           =  $this->common_model->findAll('SELECT id,name FROM subjects WHERE isActive=\'1\'');
            $arrSelectOptions           =   $this->selected_input_options('Subject',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['subjectId'])?$arrFilterSelected['subjectId']:'');
            $arrFilters[]  =   array('title'=>'Subject','type'=>'dropdown','options'=>array('name'=>'filters[subjectId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
            $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
            
            $this->data['arrFilters']   =   $arrFilters;

            $this->data['date_string']   =   '%d-%m-%Y (%D)';
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add_assignment(){
			$arrMessages=array();      
			$hasError=true;  
			$this->load->model('staff_model');
			if($this->input->post('submit',TRUE))
			{
				$this->data['Data']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
				$this->data['Data']['subjectId'] =   $this->input->post('subjectId',TRUE);
				$this->data['Data']['classSectionId'] =   $this->input->post('classSectionId',TRUE);
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				$this->data['Data']['submissionStartDate'] =   $this->input->post('submissionStartDate',TRUE);
				$this->data['Data']['submissionEndDate'] =   $this->input->post('submissionEndDate',TRUE);
				$this->data['Data']['maxMarks'] =   $this->input->post('maxMarks',TRUE);
				$this->data['Data']['passingMarks'] =   $this->input->post('passingMarks',TRUE);
				$this->data['Data']['topic'] =   $this->input->post('topic',TRUE);
				$this->data['Data']['staffId'] =   $this->input->post('staffId',TRUE);
				$this->data['Data']['description'] =   $this->input->post('description',TRUE);
			   
				if($this->input->post('isActive',TRUE))
				{
					$this->data['Data']['isActive']    =   '1';
				}
				else
				{
					$this->data['Data']['isActive']    =   '0';
				}
				$this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags|alpha_numeric|strip_tags');                        
				$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('subjectId', 'Subject','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('staffId', 'Staff','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('topic', 'Topic','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('submissionStartDate', 'Submission Start Date','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('submissionEndDate', 'Submission End Date','required|alpha_numeric|strip_tags');
				if(!empty($this->data['arrRecord']['id'])){
					$this->data['Data']['id']=$this->data['arrRecord']['id'];//is will pas in check avalability function
					$this->data['arrRecord']=$this->data['Data'];
				}
				
				if ($this->form_validation->run() != FALSE)
				{                    
					$arrErrors=array();
					$arrClassSections=explode('-',$this->data['Data']['classSectionId']);
					unset($this->data['Data']['classSectionId']);
					$this->data['Data']['classId']=$arrClassSections[0];
					$this->data['Data']['sectionId']=$arrClassSections[1];

					if(!empty($this->data['arrRecord']['id'])){
						$hasError=false; 
						$assignmentId=$this->data['arrRecord']['id'];
						$arrMessages[]     =$this->lang->line('assignmentUpdated');
						$arrConditions=array('id'=>$this->data['arrRecord']['id']);
						$arrReponse=$this->common_model->update('assignments',$this->data['Data'],$arrConditions);
						$this->data['arrRecord']=$this->data['Data'];       
					 }else{
						$hasError=false; 
						$arrMessages[]     =$this->lang->line('assignmentAdded');
						$assignmentId=$this->common_model->insert('assignments',$this->data['Data'], 1);
							
					 }
					 unset($this->data['Data']);
					 if($this->input->post('goToNext',TRUE)==1){
						redirect(SITE_HOME.'assignment/assign_assignment/'.$assignmentId);
					 }

				}else{
						$arrMessages=$this->form_validation->error_array();
				}

			}
			$staffId=0;$academicYearId=0;$subjectId=0;$classId=0;$sectionId=0;
			if(!empty($this->data['arrRecord']['id'])){
				$staffId=!empty($this->data['arrRecord']['staffId'])?$this->data['arrRecord']['staffId']:0;
				$academicYearId=!empty($this->data['arrRecord']['academicYearId'])?$this->data['arrRecord']['academicYearId']:0;
				$classId=!empty($this->data['arrRecord']['classId'])?$this->data['arrRecord']['classId']:0;
				$sectionId=!empty($this->data['arrRecord']['sectionId'])?$this->data['arrRecord']['sectionId']:0;
				$subjectId=!empty($this->data['arrRecord']['subjectId'])?$this->data['arrRecord']['subjectId']:0;
			}
			$this->data['arrStaffs']=$this->staff_model->get_lecturer_list($staffId);
			$this->data['acedemicYears']        =$this->common_model->getValidAcademicYearList($academicYearId);         
		
			$this->data['classSection']     =$this->common_model->getClassSectionList($classId, $sectionId);
			$this->data['subjects']        =$this->common_model->getValidSubjectList($subjectId); 
						   

			$this->data['hasError']=$hasError;
			$this->data['arrMessages']=$arrMessages;
		
			$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit_assignment($id){
            $query="SELECT * FROM assignments WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }           
            
            unset($this->data['query']);  
           //echo '<pre>'; print_r($this);die;
            $this->data['view_file_path']=$this->uri->segments[1].'/add_assignment';          
            $this->add_assignment();
        }

        function view_assignment($id){

                $query="SELECT Assignment.*,
                         AcedemicYear.name acedemicYearName,Subject.name subjectName,
                         CONCAT(Class.name,'-',ClassSection.name) classSectionName,
                         Staff.email,Staff.firstName staffFirstName
                         FROM assignments Assignment
                         INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Assignment.academicYearId AND Assignment.id=$id
                         INNER JOIN subjects Subject ON Subject.id=Assignment.subjectId
                         INNER JOIN classes Class ON Class.id=Assignment.classId
                         INNER JOIN class_sections ClassSection ON ClassSection.id=Assignment.sectionId
                         INNER JOIN staffs Staff ON Staff.id=Assignment.staffId
                         ";
                $this->data['query']  =   $query; 
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function assign_assignment($assignmentId=0){
            $arrMessages=array();      
            $hasError=true; 

            $query="SELECT Assignment.*,
                         AcedemicYear.name acedemicYearName,Subject.name subjectName,
                         CONCAT(Class.name,'-',ClassSection.name) classSectionName,
                         Staff.email,Staff.firstName staffFirstName
                         FROM assignments Assignment
                         INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Assignment.academicYearId AND Assignment.id=$assignmentId
                         INNER JOIN subjects Subject ON Subject.id=Assignment.subjectId
                         INNER JOIN classes Class ON Class.id=Assignment.classId
                         INNER JOIN class_sections ClassSection ON ClassSection.id=Assignment.sectionId
                         INNER JOIN staffs Staff ON Staff.id=Assignment.staffId
                         ";
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }   

            if($this->input->post('submit',TRUE))
            {
                $arrStudentId=$this->input->post('recordId',TRUE);
                if(!empty($arrStudentId)){
                    $arrConditions=array('assignmentId'=>$assignmentId);
                    $arrReponse=$this->common_model->update('assignment_student',array('isActive'=>'0','createdBy'=>$this->userId),$arrConditions);
                                
                    foreach($arrStudentId as $studentId){
                        $query='INSERT INTO assignment_student (assignmentId, studentId, isActive, createdBy, created, modified) VALUES ('.$assignmentId.','.$studentId.', \'1\',
                                        '.$this->userId.',NOW(),NOW()

                                     )
                                     ON DUPLICATE KEY UPDATE isActive=\'1\', createdBy='.$this->userId.', modified=NOW()
                                     ';
                         $this->common_model->query($query);

                    }
                    $hasError=false; 
                    $arrMessages[]     =$this->lang->line('assignmentAssigned');

                }
            }


            $academicYearId=$this->data['arrRecord']['academicYearId'];
            $classId=$this->data['arrRecord']['classId'];
            $sectionId=$this->data['arrRecord']['sectionId'];

            $query="SELECT Student.*, 0 isAssign FROM students Student 
                   WHERE Student.academicYearId=$academicYearId 
                    AND Student.classId=$classId 
                    AND Student.sectionId=$sectionId
                    AND Student.isActive='1' AND Student.tcGenerated='0'
                    ";

            $queryTwo="SELECT Student.*, 1 isAssign FROM assignment_student AssignmentStudent
                     INNER JOIN students Student ON Student.id=AssignmentStudent.studentId AND AssignmentStudent.isActive='1' AND AssignmentStudent.assignmentId=$assignmentId
                    ";
            $queryFinal="($queryTwo) UNION ($query)";  
            $this->data['arrStudentList'] = $this->common_model->findAll($queryFinal);   
            $this->data['hasError']=$hasError;
            $this->data['arrMessages']=$arrMessages;   
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function assignment_student_list($assignmentId=0){
            $arrMessages=array();      
            $hasError=true; 
            //studentAssignmentupdated
            $query="SELECT Assignment.*,
                         AcedemicYear.name acedemicYearName,Subject.name subjectName,
                         CONCAT(Class.name,'-',ClassSection.name) classSectionName,
                         Staff.email,Staff.firstName staffFirstName
                         FROM assignments Assignment
                         INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Assignment.academicYearId AND Assignment.id=$assignmentId
                         INNER JOIN subjects Subject ON Subject.id=Assignment.subjectId
                         INNER JOIN classes Class ON Class.id=Assignment.classId
                         INNER JOIN class_sections ClassSection ON ClassSection.id=Assignment.sectionId
                         INNER JOIN staffs Staff ON Staff.id=Assignment.staffId
                         ";
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }  

            if($this->input->post('submit',TRUE))
            {
                $arrAssignmentStudentId=$this->input->post('recordId',TRUE);
                if(!empty($arrAssignmentStudentId)){
                                
                    foreach($arrAssignmentStudentId as $assignmentStudentId){
                        $arrUpdateData=array();
                        $arrUpdateData['isSubmit']=$this->input->post('isSubmit'.$assignmentStudentId,TRUE);
                        $arrUpdateData['marksObtained']=$this->input->post('marksObtained'.$assignmentStudentId,TRUE);
                        $submissionDate=$this->input->post('submissionDate'.$assignmentStudentId,TRUE);
                        if(!empty($submissionDate)){
                            $arrUpdateData['submissionDate']=$submissionDate;
                        }
                        $arrUpdateData['createdBy']=$this->userId;

                        $arrConditions=array('id'=>$assignmentStudentId);

                        $this->common_model->update('assignment_student',$arrUpdateData,$arrConditions);
                       
                    }
                    $hasError=false; 
                    $arrMessages[]     =$this->lang->line('studentAssignmentupdated');

                }
            }

            $query="SELECT AssignmentStudent.*,Student.id studentId,Student.srId, 
                Student.firstName,Student.middleName,Student.lastName
                    FROM assignment_student AssignmentStudent
                     INNER JOIN students Student ON Student.id=AssignmentStudent.studentId AND AssignmentStudent.isActive='1' AND AssignmentStudent.assignmentId=$assignmentId
                    ";
            $this->data['arrStudentList'] = $this->common_model->findAll($query);   
            $this->data['hasError']=$hasError;
            $this->data['arrMessages']=$arrMessages;   
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}


/* End of file book.php */
/* Location: ./application/controllers/book.php */