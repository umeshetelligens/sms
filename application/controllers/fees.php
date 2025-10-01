<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Fees extends MY_Controller {

	/**
	 * Fees controller.
	 * So any other public methods not prefixed with an underscore will
	 * map to /Fees/<method_name>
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
		
        function stats($studentId){
            $studentId=(int)$studentId;

            $this->validate_student_url($studentId);


            $query='SELECT Fee.id feeId,Fee.`feeHeadId`,Fee.`feeCollectionStartDate`,Fee.`feeCollectionEndDate`,
                        FeeHead.name feeHead,SFM.`id` studentFeeMapId,Fee.fees actualFees,SFM.`paidAmount`,SFM.`feeFineAmount`,SFM.`feeAmount`,
                        SFM.`discountAmount`
                        FROM students Student 
                        INNER JOIN fees Fee ON Fee.academicYearId=Student.academicYearId AND Student.id='.$studentId.'
                        INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId
                        INNER JOIN fee_class_section_map FCSM ON FCSM.feeId=Fee.id AND FCSM.classId=Student.classId AND FCSM.sectionId=Student.sectionId
                        LEFT JOIN student_fee_map SFM ON SFM.feeId=Fee.id AND SFM.studentId=Student.id
                        LEFT JOIN student_fees SF ON SF.id=SFM.studentFeeId AND SF.paymentStatus=\'1\'
                        ORDER BY Fee.`feeCollectionStartDate`

                    ';

            $this->data['arrJsonData']    =   $this->common_model->findAll($query);
            $this->load->view('json',$this->data);
        }

        public function receive_fees($start_limit=0){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId='.$arrFilterSelected['sId'];

                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'Student.classId='.$arrClassSection[0];
                    $arrConditions[]    =   'Student.sectionId='.$arrClassSection[1];
                }

                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Student.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';                

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(count($arrConditions)){
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                    $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherFirstName,
                        StudentDetail.fatherMiddleName,StudentDetail.fatherLastName FROM students Student INNER JOIN classes Class ON Class.id=Student.classId
                            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                            ".$varWhereClause ."
                    ";
                    $this->data['arrResult']=$this->get_records($start_limit, $query);
                }
                    
            }


            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Student Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            //print_r($arrSelectOptions);die;
            $selValue = html_escape(!empty($arrFilterSelected['firstName'])?$arrFilterSelected['firstName']:'');
            $arrFilters[]  =   array('title'=>'First Name','type'=>'input','options'=>array('name'=>'filters[firstName]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
            $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'');
            $arrFilters[]  =   array('title'=>'Registration No.','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));

            $this->data['arrFilters']   =   $arrFilters;
            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

		public function fee_category_dis_report()
		{
			$hasError = true;  
			$where = '';
			if($this->input->post('submit',TRUE))
			{
				$fee_cat_discount = $this->input->post('fee_cat_discount',TRUE);
				
				$hasError = false;  
				if($fee_cat_discount!=null)
				{
					$where = ' b.fee_category_name = "'.$fee_cat_discount.'"  and  ';
				}
				$this->data['fee_cat_discount_name'] = $fee_cat_discount;
				
			}
			
			$sql1 = "SELECT distinct(b.fee_category_name), c.name, d.name as class_name, e.name as section_name FROM student_fee_details a inner join fee_dis_category b on a.fee_category_name = b.fee_category_name inner join students c on c.id=a.student_id inner join classes d on d.id= c.classId inner join class_sections e on e.id = c.sectionId where $where a.fee_category_name is not null";
			
			$this->data['fee_cat_discount_students'] = $this->common_model->findAll($sql1);
			
			$this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
			$sql = "Select fee_category_name from fee_dis_category where academic_year = ".$this->session->userdata['academic_year']." group by fee_category";
					
			$this->data['fee_cat_discount'] = $this->common_model->findAll($sql);
			
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
			
		}
        public function daily_fee_collection_report($start_limit=0){
            $this->isListingPage=true;
			$hasError=true;   
            $this->load->helper('date');
            $arrFilterSelected=array();
            $acedemicYearQuery='(NOW() BETWEEN AcedemicYear.startDate AND AcedemicYear.endDate)';
            $varWhereClause='';
			$this->data['visibility'] = 0;
			if($this->input->post('submit',TRUE))
			{
				$this->form_validation->set_rules('date_from', 'Date from','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('date_to', 'Date to','required|alpha_numeric|strip_tags');
				if ($this->form_validation->run() != FALSE)
                {
					 $hasError=false;   
					$this->data['fee_types'] = $this->common_model->findAll('SELECT a.* FROM fee_types a INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=a.academicYearId where  '.$acedemicYearQuery.'');
						
					$this->data['visibility'] = 1;
					$date_from  =   $this->input->post('date_from',TRUE);
					$date_to  =   $this->input->post('date_to',TRUE);
					
					$arrConditions = 'date(Fee.created)>=\''.date('Y-m-d',strtotime($date_from)).'\'';
					$arrConditions .= ' and date(Fee.created)<=\''.date('Y-m-d',strtotime($date_to)).'\'';

					$varWhereClause =   ' WHERE '. $arrConditions;
				
					$query='SELECT GROUP_CONCAT(month) as month, ifnull(Student.srId, enq.enq_no) as srId, type, Fee.created, ifnull(Student.name, enq.student_name) as name, rec_no, sum(head1) as head1, sum(head2) as head2, sum(head3) as head3, sum(head4) as head4, sum(head5) as head5, sum(head6) as head6, sum(head7) as head7, sum(head8) as head8, sum(head9) as head9, sum(head10) as head10, sum(head11) as head11, sum(head12) as head12, sum(head13) as head13, sum(head14) as head14, sum(head15) as head15, sum(transport) as transport, discount, a.name as mode_name ,Fee.cancelled, sum(cheque_bounce) as cheque_bounce, total
					FROM student_fees Fee
					INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Fee.academicYearId AND '.$acedemicYearQuery.'
					left JOIN students Student ON Student.id = Fee.student_id  and Fee.type = "'.FEE.'"
					left JOIN student_enquiry enq ON enq.id = Fee.student_id  and Fee.type = "'.EXTRA.'"
					inner join payment_modes a on a.id = Fee.mode
					'.$varWhereClause.' GROUP BY Fee.rec_no asc order by cast(Fee.rec_no as UNSIGNED) asc' ;
					
					$this->data['fee_records'] = $this->common_model->findAll($query);
					
					$this->data['date_from'] = $date_from;
					
					$this->data['date_to'] = $date_to;
				}
				else
				{
                    $arrMessages=$this->form_validation->error_array();
                }
			}
			$this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}

/* End of file fees.php */
/* Location: ./application/controllers/fees.php */