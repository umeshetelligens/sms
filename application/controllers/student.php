<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Student extends MY_Controller {

	/**
	 * Student controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Staff/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Staff class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }
		
	
        public function home(){
	
            $this->load->model('student_model');
            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 

            $query      =   'SELECT Student.id,Student.firstName,Student.middleName,Student.lastName,Student.profilePic,CONCAT(Class.name,\'-\',ClassSection.name) className,
                            AY.name academiYearName ,\'1\' isLink
                            FROM  students Student 
                            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id='.$this->userId.'
                            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                            INNER JOIN acedemic_years AY ON AY.id=Student.academicYearId
                            ';
            
            $arrChilds  =   $this->student_model->findAll($query);

            $this->data['arrChilds']    =   $arrChilds;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function my_fees(){
            $this->data['view_file_path']= $this->uri->segments[1].'/pay_fees';
            $this->pay_fees($this->userId);
        }
		
		public function student_report()
		{
			$sessData = $this->session->all_userdata();
			
			$sql = "select count(case when d.gender ='M' then (d.id) end) as M, count(case when d.gender ='F' then (d.id) end) as F, b.name as class_name , c.name as section_name from class_section_map a inner join classes b on b.id = a.classId inner join class_sections c on c.id = a.sectionId left join students d on d.classid = b.id and d.sectionid = c.id and d.academicYearId = '".$sessData['academic_year']."' group by b.id, c.id order by b.flow asc ";
			
			$this->data['gender'] = $this->common_model->findAll($sql);
			
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
		
		public function create_sibling()
		{
			$sessData = $this->session->all_userdata();
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
		
		
		public function logactions($id)
		{
			$sessData = $this->session->all_userdata();
			
			$sql = "select a.action_performed, a.created_on, b.firstName, b.lastName from student_logactions a inner join staffs b on created_by = b.id where a.student_id =  ".$id ;
			
			$this->data['logs'] = $this->common_model->findAll($sql);
			
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
		
		
		public function student_rel()
		{
			$sessData = $this->session->all_userdata();
			$sql_master = "select * FROM religion_master order by id asc ";
			$this->data['religion_master'] = $this->common_model->findAll($sql_master);
				
			$sql = "SELECT GROUP_CONCAT(DISTINCT CONCAT('count(CASE WHEN religion_id = ''', id, ''' THEN b.id END) AS `', religion_name, '`' ) ) as a FROM religion_master order by id asc";

			$this->data['religion_a'] = $this->common_model->get_row_record($sql);
			
			$sql_rec = "select b.name as class_name , c.name as section_name, ".$this->data['religion_a']['a'] ." from class_section_map a inner join classes b on b.id = a.classId inner join class_sections c on c.id = a.sectionId left join students d on d.classid = b.id and d.sectionid = c.id and d.academicYearId =  '".$sessData['academic_year']."' group by b.id, c.id order by b.flow asc";
			
			$this->data['religion_report'] = $this->common_model->findAll($sql_rec);
		
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
		
		public function student_cat()
		{
			$sessData = $this->session->all_userdata();
			$sql_master = "select * FROM category_master order by id asc ";
			$this->data['category_master'] = $this->common_model->findAll($sql_master);
				
			$sql = "SELECT GROUP_CONCAT(DISTINCT CONCAT('count(CASE WHEN category_id = ''', id, ''' THEN b.id END) AS `', 	category_name, '`' ) ) as a FROM category_master order by id asc";

			$this->data['category_a'] = $this->common_model->get_row_record($sql);
			
			$sql_rec = "select b.name as class_name , c.name as section_name, ".$this->data['category_a']['a'] ." from class_section_map a inner join classes b on b.id = a.classId inner join class_sections c on c.id = a.sectionId left join students d on d.classid = b.id and d.sectionid = c.id and d.academicYearId =  '".$sessData['academic_year']."' group by b.id, c.id order by b.flow asc";
			
			$this->data['category_report'] = $this->common_model->findAll($sql_rec);
		
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
		
		public function pay_fees($reg_no)
		{

			$query = 'SELECT a.*, c.*, b.* , d.name as class_name, e.name as section_name FROM students a inner join student_fee_details b on a.id = b.student_id left join student_details c on a.id = c.studentId inner join classes d on d.id = a.classId inner join class_sections e on e.id = a.sectionId where a.id = '.$reg_no.'';
			
			$this->data['student_detail'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.APRIL.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_apr'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.MAY.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_may'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.JUNE.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_jun'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid from students a inner join student_fees b on a.id = b.student_id and month = "'.JULY.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_jul'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.AUGUST.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_aug'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.SEPTEMBER.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_sep'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.OCTOBER.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_oct'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.NOVEMBER.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_nov'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.DECEMBER.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_dec'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.JANUARY.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_jan'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.FEBURARY.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_feb'] = $this->common_model->findAll($query);
			
			$query = 'select ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15) + sum(transport)),0) as fee_paid FROM students a inner join student_fees b on a.id = b.student_id and month = "'.MARCH.'" and cancelled = "'.NO.'"  where a.id = '.$reg_no ; 
			
			$this->data['student_mar'] = $this->common_model->findAll($query);
			
			
		 	$sql2=("SELECT rec_no, GROUP_CONCAT(month) as month, a.created, ifnull((sum(head1) + sum(head2) + sum(head3) + sum(head4) + sum(head5) + sum(head6) + sum(head7) + sum(head8) + sum(head9) + sum(head10) + sum(head11) + sum(head12) + sum(head13) + sum(head14) + sum(head15)  + sum(cheque_bounce) + sum(transport)),0) as fee_paid, discount FROM student_fees a inner join students b  on b.id = a.student_id WHERE b.id ='".$reg_no."' and type = 'FEE' group by rec_no ORDER by a.id desc");
	
		
			$this->data['fee_paid_rec'] = $this->common_model->findAll($sql2);
			$this->data['visible'] = 1;
			
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		
		}
		        
        public function change_password(){

            if($this->input->post('submit',TRUE))
            {
                $this->form_validation->set_rules('password', 'Current Password','required|strip_tags');
                $this->form_validation->set_rules('new_password', 'New Password','required|strip_tags|matches[conf_new_password]');
                $this->form_validation->set_rules('conf_new_password', 'Password Confirmation', 'required|strip_tags');

                if ($this->form_validation->run() == FALSE)
                {

                }
                else
                {
                    $oldPassword=md5($this->input->post('password',TRUE));
                    $arrSessionData=$this->session->userdata($this->sessionName);
                    
                    $arrData=array('id'=>$arrSessionData['userId'],'password'=>$oldPassword);
                    
                    $this->load->model('student_model');
                    
                    if($this->student_model->is_valid_password($arrData))
                    {
                        $user_data      =array();
                        $user_data['password']     =md5($this->input->post('new_password',TRUE));
                        unset($arrData['password']);
                        $this->student_model->change_password($user_data,$arrData);
                        
                        $this->data['message']     =$this->lang->line('changePasswordPasswordChanged');
                        
                    }
                    else
                    {
                        $this->data['message']     =$this->lang->line('changePasswordInvalidPassword');
                    }
                }


            }
            $this->data['view_file_path']='staff/change_password';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function validate_image() { //echo FCPATH;
            $config = array(
                       // 'allowed_types'=>'gif|jpg|png|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg',
                          'allowed_types'=>'jpg|png|jpeg',
                        'upload_path'=> FCPATH.'public/site_content/student_images/',
                        'max_size'=>0
                            );
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('profilePic'))
            {
                $this->form_validation->set_message('validate_image',$this->upload->display_errors());
                
                return false;
            } else {
                //print_R();
                $this->data['image_uploaded_data']= $this->upload->data();
                return true;
                
            }
        }

        function resize_staff_uploaded_image($imageName , $arrImageUploadedData){
                $this->load->library('image_lib');

                //$config['image_library'] = 'gd2';
                $config['source_image'] = $arrImageUploadedData['full_path'];
                $config['maintain_ratio'] = FALSE;
                $config['create_thumb'] = FALSE;
                $config['width']    = 200;
                $config['height']   = 200;
                $config['new_image'] = FCPATH.'public/site_content/student_images/200X200/'.$imageName;
                $this->load->library('image_lib'); 
                $this->image_lib->initialize($config);                
                if (!$this->image_lib->resize())
                {
                    echo $this->image_lib->display_errors();die;
                }
                @unlink($arrImageUploadedData['full_path']);
                
        }
    
        public function add(){
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;      
			$this->data['max_srid'] = $this->common_model->findAll('SELECT ifnull(MAX(srID),0) +1 as srID_max FROM students');
			
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                $this->data['arrRecord']['admissionYearId'] =   $this->input->post('admissionYearId',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['classSectionId'] =   $this->input->post('classSectionId',TRUE);
                $this->data['arrRecord']['srId'] =   $this->input->post('srId',TRUE);
                $this->data['arrRecord']['rollNo'] =   $this->input->post('rollNo',TRUE);
				$this->data['arrRecord']['new_old'] =   'new';

                if(SR_ID_IS_VARCHAR=='0')
                    $this->data['arrRecord']['srId']=(int)$this->data['arrRecord']['srId'];

                $this->data['arrRecord']['enrollmentNo'] =   $this->input->post('enrollmentNo',TRUE);
				$this->data['arrRecord']['email']   =   strtolower($this->input->post('email',TRUE));
				
                //$this->data['arrRecord']['username'] = strtolower($this->input->post('username',TRUE));
                //$this->data['arrRecord']['password']=   $this->input->post('password',TRUE);
				$this->data['arrRecord']['password'] =   mt_rand(100000, 999999);
				$this->data['arrRecord']['username'] = strtolower($this->input->post('firstName',TRUE)).mt_rand(1000, 9999);
				$this->data['arrRecord']['password_tmp'] =   $this->data['arrRecord']['password'];
				
				
				$this->data['arrRecord']['house_id']=   $this->input->post('house_id',TRUE);
				$this->data['arrRecord']['category_id']=   $this->input->post('category_id',TRUE);
				$this->data['arrRecord']['religion_id']=   $this->input->post('religion_id',TRUE);
                
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                
                $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('admissionYearId', 'Admission Year','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('srId', 'S.R. Id','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('rollNo', 'Roll No.','required|alpha_numeric|strip_tags');
				
				$this->form_validation->set_rules('religion_id', 'Religion','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('category_id', 'Category','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('house_id', 'House','required|alpha_numeric|strip_tags');
				
               // $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                if(!empty($this->data['arrRecord']['email'])){
                    $this->form_validation->set_rules('email', 'Email','trim|required|alpha_numeric|strip_tags|valid_email|xss_clean');
                }

                // if(!empty($this->data['arrRecord']['username'])){
                    // $this->form_validation->set_rules('password', 'Password','required|alpha_numeric|strip_tags');
                // }
                if ($this->form_validation->run() != FALSE)
                {

                    $arrErrors=array();
                    if(empty($this->data['arrRecord']['srId'])){
                        $arrErrors[]=$this->lang->line('invalidSrId');
                    }

                    if(!empty($this->data['arrRecord']['email']) && $this->student_model->email_exist(strtolower($this->data['arrRecord']['email']))){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }

                    if(!empty($this->data['arrRecord']['username'])){
                        if($this->student_model->username_exist(strtolower($this->data['arrRecord']['username']))){
                            $arrErrors[]=$this->lang->line('usernamesrExist');
                        }else{
                            $this->data['arrRecord']['password']=md5($this->data['arrRecord']['password']);
                        }
                        
                    }

                    if($this->student_model->sr_id_exist(strtolower($this->data['arrRecord']['srId']))){
                            $arrErrors[]=$this->lang->line('srIdExist');
                    }
                    
                    if(count($arrErrors)>0){
                        //$this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{

                        $this->data['Data']=$this->data['arrRecord'];

                        $this->data['Data']['name']=$this->data['Data']['firstName'];
                        if(!empty($this->data['Data']['middleName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                        if(!empty($this->data['Data']['lastName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];
                        
                        $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));

                        $arrClassSection=explode('-',$this->input->post('classSectionId',TRUE));
                        $this->data['Data']['classId'] =   $arrClassSection[0];
                        $this->data['Data']['sectionId'] =   $arrClassSection[1];
                        
                        $this->data['Data']['registrationNo'] =   $this->input->post('srId',TRUE);
						
						//$this->student_model->get_registration_no($arrClassSection[0]);
                    
                        unset($this->data['Data']['classSectionId']);
                        
                        $arrMessages[]    =$this->lang->line('studentAdded');
                        $hasError=false;
                        $Id=$this->student_model->insert('students',$this->data['Data'], 1);
						
						$student_fee = 'insert into student_fee_details (student_id, is_transport, created, modified, tp_apr, tp_may, tp_jun, tp_jul, tp_aug, tp_sep, tp_oct, tp_nov, tp_dec, tp_jan, tp_feb, tp_mar, head1_apr, head2_apr, head3_apr, head4_apr, head5_apr, head6_apr, head7_apr, head8_apr, head9_apr, head10_apr, head11_apr, head12_apr, head13_apr, head14_apr, head15_apr, head1_may, head2_may, head3_may, head4_may, head5_may, head6_may, head7_may, head8_may, head9_may, head10_may, head11_may, head12_may, head13_may, head14_may, head15_may, head1_jun, head2_jun, head3_jun, head4_jun, head5_jun, head6_jun, head7_jun, head8_jun, head9_jun, head10_jun, head11_jun, head12_jun, head13_jun, head14_jun, head15_jun, head1_jul, head2_jul, head3_jul, head4_jul, head5_jul, head6_jul, head7_jul, head8_jul, head9_jul, head10_jul, head11_jul, head12_jul, head13_jul, head14_jul, head15_jul, head1_aug, head2_aug, head3_aug,  head4_aug, head5_aug, head6_aug, head7_aug, head8_aug, head9_aug, head10_aug, head11_aug, head12_aug, head13_aug, head14_aug, head15_aug, head1_sep, head2_sep, head3_sep, head4_sep, head5_sep, head6_sep, head7_sep, head8_sep, head9_sep, head10_sep, head11_sep, head12_sep, head13_sep, head14_sep, head15_sep, head1_oct, head2_oct, head3_oct, head4_oct, head5_oct, head6_oct, head7_oct, head8_oct,  head9_oct, head10_oct, head11_oct, head12_oct, head13_oct, head14_oct, head15_oct, head1_nov, head2_nov, head3_nov, head4_nov, head5_nov, head6_nov, head7_nov, head8_nov, head9_nov, head10_nov, head11_nov, head12_nov, head13_nov, head14_nov, head15_nov, head1_dec, head2_dec, head3_dec, head4_dec, head5_dec, head6_dec, head7_dec, head8_dec, head9_dec, head10_dec, head11_dec, head12_dec, head13_dec, head14_dec, head15_dec, head1_jan, head2_jan, head3_jan, head4_jan, head5_jan, head6_jan, head7_jan, head8_jan, head9_jan, head10_jan, head11_jan, head12_jan, head13_jan, head14_jan, head15_jan, head1_feb, head2_feb, head3_feb, head4_feb, head5_feb, head6_feb, head7_feb, head8_feb,  head9_feb, head10_feb, head11_feb, head12_feb, head13_feb, head14_feb, head15_feb, head1_mar,  head2_mar, head3_mar, head4_mar, head5_mar, head6_mar, head7_mar, head8_mar, head9_mar, head10_mar, head11_mar, head12_mar, head13_mar, head14_mar, head15_mar)
						select '.$Id.', "NO", NOW(), NOW(), 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, head1_apr, head2_apr, head3_apr, head4_apr, head5_apr, head6_apr, head7_apr, head8_apr, head9_apr, head10_apr, head11_apr, head12_apr, head13_apr, head14_apr, head15_apr, head1_may, head2_may, head3_may, head4_may, head5_may, head6_may, head7_may, head8_may, head9_may, head10_may, head11_may, head12_may, head13_may, head14_may, head15_may, head1_jun, head2_jun, head3_jun, head4_jun, head5_jun, head6_jun, head7_jun, head8_jun, head9_jun, head10_jun, head11_jun, head12_jun, head13_jun, head14_jun, head15_jun, head1_jul, head2_jul, head3_jul, head4_jul, head5_jul, head6_jul, head7_jul, head8_jul, head9_jul, head10_jul, head11_jul, head12_jul, head13_jul, head14_jul, head15_jul, head1_aug, head2_aug, head3_aug,  head4_aug, head5_aug, head6_aug, head7_aug, head8_aug, head9_aug, head10_aug, head11_aug, head12_aug, head13_aug, head14_aug, head15_aug, head1_sep, head2_sep, head3_sep, head4_sep, head5_sep, head6_sep, head7_sep, head8_sep, head9_sep, head10_sep, head11_sep, head12_sep, head13_sep, head14_sep, head15_sep, head1_oct, head2_oct, head3_oct, head4_oct, head5_oct, head6_oct, head7_oct, head8_oct,  head9_oct, head10_oct, head11_oct, head12_oct, head13_oct, head14_oct, head15_oct, head1_nov, head2_nov, head3_nov, head4_nov, head5_nov, head6_nov, head7_nov, head8_nov, head9_nov, head10_nov, head11_nov, head12_nov, head13_nov, head14_nov, head15_nov, head1_dec, head2_dec, head3_dec, head4_dec, head5_dec, head6_dec, head7_dec, head8_dec, head9_dec, head10_dec, head11_dec, head12_dec, head13_dec, head14_dec, head15_dec, head1_jan, head2_jan, head3_jan, head4_jan, head5_jan, head6_jan, head7_jan, head8_jan, head9_jan, head10_jan, head11_jan, head12_jan, head13_jan, head14_jan, head15_jan, head1_feb, head2_feb, head3_feb, head4_feb, head5_feb, head6_feb, head7_feb, head8_feb,  head9_feb, head10_feb, head11_feb, head12_feb, head13_feb, head14_feb, head15_feb, head1_mar,  head2_mar, head3_mar, head4_mar, head5_mar, head6_mar, head7_mar, head8_mar, head9_mar, head10_mar, head11_mar, head12_mar, head13_mar, head14_mar, head15_mar from fees where class_id =  '.$this->data['Data']['classId'] .' and new_old = "'.$this->data['arrRecord']['new_old'].'" and academicYearId = '.$this->data['arrRecord']['academicYearId'] ;
						
						$this->common_model->query($student_fee);
						
						
						if($this->input->post('enq_no_id',TRUE) > 0)
						{  	
							unset($this->data['Data']);
							$this->data['Data']['status'] = 'Admitted';
				
							$arrConditions=array('id'=>$this->input->post('enq_no_id',TRUE));
							$arrReponse=$this->common_model->update('student_enquiry',$this->data['Data'],$arrConditions);
						}
						
						 $message = "<b>UserName:-</b> ".$this->data['arrRecord']['username'] ." </br><b>Password:- </b>". $this->data['arrRecord']['password_tmp'] ." </br>is your password to Proceed on Ezee Edu. Please change the password after First Login. ";
					 
							$config = Array(
					'protocol' => 'smtp',
					'smtp_host' => 'mail.cbsl-india.com',
					'smtp_port' => 587,
					'smtp_user' => 'ezeefileadmin@cbsl-india.com',
					'smtp_pass' => 'Kdcs@08065',
					'mailtype'  => 'html', 
					'charset'   => 'iso-8859-1'
				);
				
				$this->load->library('email', $config);
				$this->email->from('no-reply@cbsl-india.com', 'CBSL-EDUCATION Username and Password');
				$this->email->to($this->data['arrRecord']['email']);
				
				$this->email->subject('Ezee EDU:Password');
				$this->email->message($message);
				$this->email->set_newline("\r\n");

				$result = $this->email->send();
				
				
                        $libraryData = array(
                                            'registration_id'=>$Id,
                                            'name'=>$this->data['Data']['name'],
                                            'type'=> 1,
                                            'created'=> 'NOW()',
                                            'modified'=>'NOW()'
                                            );
                        $this->student_model->insert('library_member',$libraryData, 1);

                         
						
                        unset($this->data['Data']);
                        unset($this->data['arrRecord']);
                        
                        $imageName=STAFF_IMAGE_NAME_PREFIX.$Id.$this->data['image_uploaded_data']['file_ext'];
                        if(!empty($this->data['image_uploaded_data'])){
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->student_model->update('students',array('profilePic'=>$imageName), array('id'=>$Id));
                         }

                        if($this->input->post('goToNext',TRUE)==1){

                            redirect('/student/student_details/'.$Id);
                        }
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['classSectionId']='11-1';//for fast add
            $this->data['classSection'] =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
			
            $this->data['religion_master'] = $this->common_model->findAll('SELECT * FROM religion_master WHERE is_active=\'1\'');
			
			$this->data['category_master'] = $this->common_model->findAll('SELECT * FROM category_master WHERE is_active=\'1\'');
			
			$this->data['house_master'] = $this->common_model->findAll('SELECT * FROM house_master WHERE is_active=\'1\'');
			
			$this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
			
	      
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function sr_register_listing($start_limit=0){
            $this->data['isSRRegister']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit));
        }
        public function receive_transport_fees_listing($start_limit=0){
            $this->data['isReceiveTransportFees']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }

        public function receive_fees_listing($start_limit=0){
            $this->data['isReceiveFees']=1;
            $this->data['view_file_path']=$this->uri->segments[1].'/listing';
            $this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }

        public function listing($start_limit=0){
			$this->student_listing(array('startLimit'=>$start_limit,'tcGenerated'=>'0'));
        }
        
        public function student_listing($arrOptions){
            $start_limit=$arrOptions['startLimit'];
            $canExport=0;
            if(check_module_action_access($this->data['actionLists'],'student/export')){
                $canExport=1;
            }
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $downloadData=0;
            $arrConditions  =   array();
            $orderBy='Student.srId DESC';
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                //echo '<pre>';print_r($arrFilterSelected);
                if(!empty($arrFilterSelected['downloadData']))
                    $downloadData    =   $arrFilterSelected['downloadData'];

              
				$arrConditions[]    =   'Student.academicYearId='.$this->session->userdata['academic_year'];

                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId=\''.$arrFilterSelected['sId'].'\'';

                if(!empty($arrFilterSelected['classID'])){
                    $arrConditions[]    =   'Student.classId='.$arrFilterSelected['classID'];
                }
                
                if(!empty($arrFilterSelected['SectionId'])){
                    $arrConditions[]    =   'Student.sectionId='.$arrFilterSelected['SectionId'];
                }

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(!empty($arrFilterSelected['name']))
                    $arrConditions[]    =   'Student.name LIKE \'%'.$arrFilterSelected['name'].'%\'';

                if(isset($arrFilterSelected['status']) && in_array($arrFilterSelected['status'],array('1','0')))
                    $arrConditions[]    =   'Student.isActive=\''.$arrFilterSelected['status'].'\'';

                if(!empty($arrFilterSelected['orderBy']))
                    $orderBy=$arrFilterSelected['orderBy'];

                
            }
			$arrConditions[]    =   'Student.academicYearId='.$this->session->userdata['academic_year'];
			
            if(!empty($arrOptions['tcGenerated']) && in_array($arrOptions['tcGenerated'], array('0','1'))){
                $arrConditions[]    =   'Student.tcGenerated=\''.$arrOptions['tcGenerated'].'\'';
            }
            if(count($arrConditions))
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

            if(!empty($downloadData) && !empty($canExport)){
                //download student data as csv
                $this->load->model('student_model');
                $arrStudentDownloadedData   =   $this->student_model->get_student_downloaded_data(array('arrConditions'=>$arrConditions));
                $this->_generate_excel($arrStudentDownloadedData);
            }else{
                $filedExtra=',tPassenger.id transportPassengerId';
                $joinExtra=" LEFT JOIN transport_passangers tPassenger ON Student.id=tPassenger.passangerId AND tPassenger.academicYearId=Student.academicYearId  AND tPassenger.isActive='1'";
                if(!empty($this->data['isReceiveTransportFees'])){
                    $filedExtra=',tPassenger.id transportPassengerId';
                    $joinExtra=" INNER JOIN transport_passangers tPassenger ON Student.id=tPassenger.passangerId AND tPassenger.academicYearId=Student.academicYearId  AND tPassenger.isActive='1'";
                }
                $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherFirstName,
                StudentDetail.fatherMiddleName,StudentDetail.fatherLastName $filedExtra
                    FROM students Student 
                    INNER JOIN classes Class ON Class.id=Student.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                    $joinExtra
                    ".$varWhereClause ." ORDER BY $orderBy
                ";
				
                $this->data['arrResult']=$this->get_records($start_limit, $query);
                //print_r($this->data['arrResult']);die;


                $arrFilters =   array();


                $arrSelectOptions     =$this->common_model->findAll('SELECT `name`, id FROM classes WHERE  isActive=\'1\'  ORDER BY flow');
                $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['classID'])?$arrFilterSelected['classID']:'');
                $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classID]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                $arrSelectOptions     =$this->common_model->findAll('SELECT `name`, id FROM class_sections WHERE isActive=\'1\' ORDER BY flow');
				
                $arrSelectOptions           =   $this->selected_input_options('Section',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['SectionId'])?$arrFilterSelected['SectionId']:'');
                $arrFilters[]  =   array('title'=>'Section','type'=>'dropdown','options'=>array('name'=>'filters[SectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                
                $selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
                $arrFilters[]  =   array('title'=>'Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));
                
                $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
                $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));

                $arrSelectOptions=array();
                $arrSelectOptions[]=array('id'=>'1','name'=>'Active');
                $arrSelectOptions[]=array('id'=>'0','name'=>'In-Active');

                $arrSelectOptions           =   $this->selected_input_options('Status',$arrSelectOptions);
                $selValue = html_escape(isset($arrFilterSelected['status'])?$arrFilterSelected['status']:'');
                $arrFilters[]  =   array('title'=>'Status','type'=>'dropdown','options'=>array('name'=>'filters[status]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                //$selValue   =   !empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'';
                //$arrFilters[]  =   array('title'=>'Registration No.','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));
                
                $arrSelectOptions=array();
                $arrSelectOptions[]=array('id'=>'Student.srId ASC','name'=>'S.R. Id ASC');
                $arrSelectOptions[]=array('id'=>'Student.srId DESC','name'=>'S.R. Id DESC');

                $arrSelectOptions[]=array('id'=>'Student.name ASC','name'=>'Name ASC');
                $arrSelectOptions[]=array('id'=>'Student.name DESC','name'=>'Name DESC');

                $arrSelectOptions[]=array('id'=>'Student.created ASC','name'=>'Created ASC');
                $arrSelectOptions[]=array('id'=>'Student.created DESC','name'=>'Created DESC');

                $arrSelectOptions[]=array('id'=>'Student.modified ASC','name'=>'Modified ASC');
                $arrSelectOptions[]=array('id'=>'Student.modified DESC','name'=>'Modified DESC');

                $arrSelectOptions           =   $this->selected_input_options('Order',$arrSelectOptions);
                $selValue = html_escape(!empty($arrFilterSelected['orderBy'])?$arrFilterSelected['orderBy']:'');
                $arrFilters[]  =   array('title'=>'Order By','type'=>'dropdown','options'=>array('name'=>'filters[orderBy]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

                $this->data['arrFilters']   =   $arrFilters;
                $this->data['canExport']   =   $canExport;
                $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
            }
        }
        
		public function view_student_detail()
		{
			 $this->data['view_file_path']=$this->uri->segments[1].'/view';
             $this->view($this->userId);
		}
		
         public function view($id){
		
            $this->load->model('student_model');
            
             //reterive the records by using the primary key
            $query="SELECT Student.*,Class.name className,ClassSection.name classSectionName FROM students Student 
                INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=$id
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            ";
			
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
			
           // if(check_module_action_access($this->data['actionLists'], 'student/view_student_details'))
			{
                $query="SELECT StudentDetails.*, StudentHouse.house_name houseName,
                    PACountry.name pCountryName,PAState.name pStateName,PACity.name pCityName,
                    CACountry.name cCountryName,CAState.name cStateName,CACity.name cCityName
                     FROM students Student
                    INNER JOIN student_details StudentDetails ON Student.id=StudentDetails.studentId AND Student.id=$id
                    LEFT JOIN house_master StudentHouse ON StudentHouse.id=Student.house_id
                    LEFT JOIN countries PACountry ON PACountry.id=StudentDetails.permanentAddressCountryId
                    LEFT JOIN states PAState ON PAState.id=StudentDetails.permanentAddressStateId
                    LEFT JOIN cities PACity ON PACity.id=StudentDetails.permanentAddressDistrictId

                    LEFT JOIN countries CACountry ON CACountry.id=StudentDetails.correspondanceAddressCountryId
                    LEFT JOIN states CAState ON CAState.id=StudentDetails.correspondenceAddressStateId
                    LEFT JOIN cities CACity ON CACity.id=StudentDetails.correspondenceAddressDistrictId
                    WHERE studentId=".$id;
            
                $this->data['query']  =   $query;
                $this->data['arrRecordStudentDetails']=$this->student_model->get_row_record($this->data['query']);
				
				$sql = "select a.*,b.name from sibling_history a, students b WHERE a.sibling_adm_no=b.id and  a.adm_no=".$id."";
				
				$this->data['arrRecordStudentSiblingDetails']=$this->student_model->findAll($sql);
				
                //echo '<pre>';print_r($this->data['arrRecordStudentDetails']);
            }
            
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function edit($id){
            $this->load->model('student_model');

            $isEditClass=0;
            $arrMessages=array();
            $hasError=true;
            if(check_module_action_access($this->data['actionLists'], 'student/change_class')){
                $isEditClass=1;
            }
            
            $query="SELECT Student.*,CONCAT(Student.classId,'-',Student.sectionId) classSectionId FROM students Student WHERE id=".$id;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);

            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
                 
            if($this->input->post('submit',TRUE))
            {
                $this->data['arrRecord']['admissionYearId'] =   $this->input->post('admissionYearId',TRUE);
                $this->data['arrRecord']['academicYearId'] =   $this->input->post('academicYearId',TRUE);
                $this->data['arrRecord']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['arrRecord']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['arrRecord']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['arrRecord']['username'] =   strtolower($this->input->post('username',TRUE));
                $this->data['arrRecord']['gender'] =   $this->input->post('gender',TRUE);
                $this->data['arrRecord']['email'] =   strtolower($this->input->post('email',TRUE));
                $this->data['arrRecord']['enrollmentNo'] =   $this->input->post('enrollmentNo',TRUE);
				$this->data['arrRecord']['house_id']=   $this->input->post('house_id',TRUE);
				$this->data['arrRecord']['category_id']=   $this->input->post('category_id',TRUE);
				$this->data['arrRecord']['religion_id']=   $this->input->post('religion_id',TRUE);
				
                if($isEditClass){
                    $this->data['arrRecord']['classSectionId'] =   $this->input->post('classSectionId',TRUE);
                }
                    

                $this->data['arrRecord']['srId'] =   $this->input->post('srId',TRUE);
                if(SR_ID_IS_VARCHAR=='0')
                    $this->data['arrRecord']['srId']=(int)$this->data['arrRecord']['srId'];

                

                $this->data['arrRecord']['rollNo'] =   $this->input->post('rollNo',TRUE);
                
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['arrRecord']['isActive']    =   '1';
                }
                else
                {
                    $this->data['arrRecord']['isActive']    =   '0';
                }
                $this->form_validation->set_rules('admissionYearId', 'Admission Year','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');
                if($isEditClass){
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                }                
               

                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
               
                if ($this->form_validation->run() != FALSE)
                {
                    $this->data['Data']=$this->data['arrRecord'];
                    if($isEditClass){
                        $arrClassSection=explode('-',$this->input->post('classSectionId',TRUE));
                        $this->data['Data']['classId'] =   $arrClassSection[0];
                        $this->data['Data']['sectionId'] =   $arrClassSection[1];
                    }

                    
                    unset($this->data['Data']['classSectionId']);
                    $arrErrors=array();

                    if(empty($this->data['arrRecord']['srId'])){
                        $arrErrors[]=$this->lang->line('invalidSrId');
                    }

                    if(!empty($this->data['Data']['email']) && $this->student_model->email_exist(strtolower($this->data['Data']['email']), $id)){
                        $arrErrors[]=$this->lang->line('emailExist');
                    }

                    if(!empty($this->data['Data']['username'])){
                        if($this->student_model->username_exist(strtolower($this->data['Data']['username']), $id)){
                            $arrErrors[]=$this->lang->line('usernameExist');
                        }                

                    }

                    if($this->student_model->sr_id_exist(strtolower($this->data['Data']['srId']), $id)){
                        $arrErrors[]=$this->lang->line('srIdExist');
                    }
                    
                    if(count($arrErrors)>0){
                        //$this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                       
                        //$insert_data['creation_time']	=$this->getDateTime('DateTime');
                        $arrMessages[]     =$this->lang->line('studentUpdated');
				$hasError=false;
                        if($overWriteImage){
                            if(file_exists(FCPATH.'public/site_content/student_images/200X200/'.$this->data['arrRecord']['profilePic']))
                                unlink(FCPATH.'public/site_content/student_images/200X200/'.$this->data['arrRecord']['profilePic']);
                            
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$id.$this->data['image_uploaded_data']['file_ext'];
                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->data['Data']['profilePic']=$imageName;
                        }
                      //  pr($this->data['Data']['profilePic']);die;
                        $this->data['Data']['name']=$this->data['Data']['firstName'];
                        if(!empty($this->data['Data']['middleName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['middleName'];
                        if(!empty($this->data['Data']['lastName']))
                            $this->data['Data']['name'] .=' '.$this->data['Data']['lastName'];
                        
                        $this->data['Data']['name']=ucwords(strtolower($this->data['Data']['name']));
                        //echo '<pre>';print_r($this->data['Data']);die;
                        $studentId=$this->student_model->update('students',$this->data['Data'], array('id'=>$id));
                        $this->data['arrRecord']=$this->data['Data'];
                        $this->data['arrRecord']['classSectionId']=$this->data['Data']['classId'].'-'.$this->data['Data']['sectionId'];
                        
                        unset($this->data['Data']);
                        
                        if($this->input->post('goToNext',TRUE)==1){
                            redirect('/student/student_details/'.$id);
                        }
                        
                    }

                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
            $this->data['isEditClass']=$isEditClass;
            $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years');
			
			
            $this->data['religion_master'] = $this->common_model->findAll('SELECT * FROM religion_master WHERE is_active=\'1\'');
			
			$this->data['category_master'] = $this->common_model->findAll('SELECT * FROM category_master WHERE is_active=\'1\'');
			
			$this->data['house_master'] = $this->common_model->findAll('SELECT * FROM house_master WHERE is_active=\'1\'');
			
            $this->data['classSection'] = $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
			
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data['modules']);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function generate_tc(){
            $this->load->model('student_model');
            $arrMessages=array();$hasError=false;
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $arrConditions  =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $this->data['printInput']=$arrFilterSelected['printInput'];
                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId='.$arrFilterSelected['sId'];

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(count($arrConditions)){
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                    $query="SELECT Student.*,Class.name className,Class.tcName classTcName,ClassSection.name classSectionName FROM students Student 
                    INNER JOIN classes Class ON Class.id=Student.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    ".$varWhereClause;
                    $this->data['query']  =   $query;
                    $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);

                    


                    if(!empty($this->data['arrRecord'])){
                        if($this->input->post('submit',TRUE))
                        {
                            $this->update_tc_data();
                            $hasError=false;
                            $arrMessages[]=$this->lang->line('tcGeneratedMessage');
                        }
                        $query="SELECT StudentDetails.*, StudentHouse.name houseName,
                        PACountry.name pCountryName,PAState.name pStateName,PACity.name pCityName,
                        CACountry.name cCountryName,CAState.name cStateName,CACity.name cCityName
                         FROM students Student
                         INNER JOIN student_details StudentDetails ON Student.id=StudentDetails.studentId AND Student.id=".$this->data['arrRecord']['id']."
                        LEFT JOIN student_house StudentHouse ON StudentHouse.id=StudentDetails.houseId
                        LEFT JOIN countries PACountry ON PACountry.id=StudentDetails.permanentAddressCountryId
                        LEFT JOIN states PAState ON PAState.id=StudentDetails.permanentAddressStateId
                        LEFT JOIN cities PACity ON PACity.id=StudentDetails.permanentAddressDistrictId

                        LEFT JOIN countries CACountry ON CACountry.id=StudentDetails.correspondanceAddressCountryId
                        LEFT JOIN states CAState ON CAState.id=StudentDetails.correspondenceAddressStateId
                        LEFT JOIN cities CACity ON CACity.id=StudentDetails.correspondenceAddressDistrictId
                        ";
                
                        $this->data['query']  =   $query;
                        $this->data['arrRecordStudentDetails']=$this->student_model->get_row_record($this->data['query']);
                        //print_r($this->data['arrRecordStudentDetails']);
                    }
                    
                
                }
                
            }
            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
            $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'');
            $arrFilters[]  =   array('title'=>'Registration No.','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        private function update_tc_data(){
            if($this->input->post('submit',TRUE))
            {
                $arrTcData=$this->input->post('tc',TRUE);
                $arrStudentData=array();$arrStudentDetailData=array();
                $arrStudentData['tcGenerated']='1';
                if(!empty($arrTcData['studentName'])){
                    $arrData=explode(' ', $arrTcData['studentName']);
                    $this->data['arrRecord']['firstName']=$arrStudentData['firstName']=$arrData[0];
                    if(isset($arrData[2])){
                        $this->data['arrRecord']['middleName']=$arrStudentData['middleName']=$arrData[1];
                        $this->data['arrRecord']['lastName']=$arrStudentData['lastName']=$arrData[2];
                    }                        
                    else if(isset($arrData[1]))
                        $this->data['arrRecord']['lastName']=$arrStudentData['lastName']=$arrData[1];

                    unset($arrTcData['studentName']);
                }

                if(!empty($arrTcData['dateOfBirth'])){
                    $arrStudentDetailData['dateOfBirth']=$arrTcData['dateOfBirth'];
                    unset($arrTcData['dateOfBirth']);
                }

                if(!empty($arrTcData['motherName'])){
                    $arrData=explode(' ', $arrTcData['motherName']);
                    $arrStudentDetailData['motherFirstName']=$arrData[0];
                    if(isset($arrData[2])){
                        $arrStudentDetailData['motherMiddleName']=$arrData[1];
                        $arrStudentDetailData['motherLastName']=$arrData[2];
                    }                        
                    else if(isset($arrData[1]))
                        $arrStudentDetailData['motherLastName']=$arrData[1];

                    unset($arrTcData['motherName']);
                }

                if(!empty($arrTcData['fatherName'])){
                    $arrData=explode(' ', $arrTcData['fatherName']);
                    $arrStudentDetailData['fatherFirstName']=$arrData[0];
                    if(isset($arrData[2])){
                        $arrStudentDetailData['fatherMiddleName']=$arrData[1];
                        $arrStudentDetailData['fatherLastName']=$arrData[2];
                    }                        
                    else if(isset($arrData[1]))
                        $arrStudentDetailData['fatherLastName']=$arrData[1];

                    unset($arrTcData['fatherName']);
                }
                $arrStudentDetailData['tcDetail']=json_encode($arrTcData);

                if(count($arrStudentData)){
                    $this->student_model->update('students', $arrStudentData, array('id'=>$this->data['arrRecord']['id']));
                }

                $this->student_model->update('student_details', $arrStudentDetailData, array('studentId'=>$this->data['arrRecord']['id']));
            }
        }

        private function cancel_tc_data(){

            
            $arrStudentData=array();
            $arrStudentData['tcGenerated']='0';
            $this->student_model->update('students', $arrStudentData, array('id'=>$this->data['arrRecord']['id']));
                //tcCancelMessage
                
            
        }

        public function cancel_tc(){
            $this->load->model('student_model');
            $arrMessages=array();$hasError=false;

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $arrConditions  =   array();
            if($this->input->get('filters',TRUE)){
                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $this->data['printInput']=$arrFilterSelected['printInput'];
                if(!empty($arrFilterSelected['sId']))
                    $arrConditions[]    =   'Student.srId='.$arrFilterSelected['sId'];

                if(!empty($arrFilterSelected['registrationNo']))
                    $arrConditions[]    =   'Student.registrationNo=\''.$arrFilterSelected['registrationNo'].'\'';

                if(count($arrConditions)){
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
                    $query="SELECT Student.*,Class.name className,Class.tcName classTcName,ClassSection.name classSectionName 
                    FROM students Student 
                    INNER JOIN classes Class ON Class.id=Student.classId AND Student.tcGenerated='1'
                        INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                    ".$varWhereClause;
                    $this->data['query']  =   $query;
                    $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);

                    


                    if(!empty($this->data['arrRecord'])){
                        if($this->input->post('submit',TRUE))
                        {
                            $this->cancel_tc_data();
                            $arrMessages[]     =$this->lang->line('tcCancelMessage');$hasError=false;
                        }
                        $query="SELECT StudentDetails.*, StudentHouse.name houseName,
                        PACountry.name pCountryName,PAState.name pStateName,PACity.name pCityName,
                        CACountry.name cCountryName,CAState.name cStateName,CACity.name cCityName
                         FROM students Student
                         INNER JOIN student_details StudentDetails ON Student.id=StudentDetails.studentId AND Student.id=".$this->data['arrRecord']['id']."
                        LEFT JOIN student_house StudentHouse ON StudentHouse.id=StudentDetails.houseId
                        LEFT JOIN countries PACountry ON PACountry.id=StudentDetails.permanentAddressCountryId
                        LEFT JOIN states PAState ON PAState.id=StudentDetails.permanentAddressStateId
                        LEFT JOIN cities PACity ON PACity.id=StudentDetails.permanentAddressDistrictId

                        LEFT JOIN countries CACountry ON CACountry.id=StudentDetails.correspondanceAddressCountryId
                        LEFT JOIN states CAState ON CAState.id=StudentDetails.correspondenceAddressStateId
                        LEFT JOIN cities CACity ON CACity.id=StudentDetails.correspondenceAddressDistrictId
                        ";
                
                        $this->data['query']  =   $query;
                        $this->data['arrRecordStudentDetails']=$this->student_model->get_row_record($this->data['query']);
                        //print_r($this->data['arrRecordStudentDetails']);
                    }
                    
                
                }
                
            }

            $arrFilters =   array();

            $selValue = html_escape(!empty($arrFilterSelected['sId'])?$arrFilterSelected['sId']:'');
            $arrFilters[]  =   array('title'=>'S. ID.','type'=>'input','options'=>array('name'=>'filters[sId]','value'=>$selValue));

            $selValue = html_escape(!empty($arrFilterSelected['registrationNo'])?$arrFilterSelected['registrationNo']:'');
            $arrFilters[]  =   array('title'=>'Registration No.','type'=>'input','options'=>array('name'=>'filters[registrationNo]','value'=>$selValue));
            

            $this->data['arrFilters']   =   $arrFilters;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
	
        public function student_details($studentId){
            $this->load->model('student_model');
            $arrMessages=array();
			$hasError=true;
            $query="SELECT * FROM students WHERE id=".$studentId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $this->data['states']		=$this->common_model->findAll('SELECT * FROM states State WHERE State.countryId=1 AND State.isActive=\'1\' ORDER BY State.name');
            $this->data['houses']       =$this->common_model->findAll('SELECT * FROM student_house');
            

            $query="SELECT * FROM student_details WHERE studentId=".$studentId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
           //echo '<pre>'; print_r($_POST);die;
            if($this->input->post('submit',TRUE))
            {
                $arrDefaultAddress=unserialize(DEFAULT_ADDRESS_STUDENT);
                $arrPersonalDetails=$this->data['arrRecord'];
                $this->data['Data']=array();
                $this->data['Data']['studentId'] =   $studentId;
                
                $this->data['Data']['fatherFirstName'] =   $this->input->post('fatherFirstName',TRUE);
                $this->data['Data']['fatherMiddleName'] =   $this->input->post('fatherMiddleName',TRUE);
                $this->data['Data']['fatherLastName'] =   $this->input->post('fatherLastName',TRUE);
                $this->data['Data']['motherFirstName'] =   $this->input->post('motherFirstName',TRUE);
                $this->data['Data']['motherMiddleName'] =   $this->input->post('motherMiddleName',TRUE);
                $this->data['Data']['motherLastName'] =   $this->input->post('motherLastName',TRUE);
				$this->data['Data']['fat_comp'] =   $this->input->post('fat_comp',TRUE);
				$this->data['Data']['mot_comp'] =   $this->input->post('mot_comp',TRUE);
				$this->data['Data']['fat_aadhar'] =   $this->input->post('fat_aadhar',TRUE);
				$this->data['Data']['mot_aadhar'] =   $this->input->post('mot_aadhar',TRUE);
                $this->data['Data']['mobileNumber'] =   $this->input->post('mobileNumber',TRUE);
                $this->data['Data']['dateOfBirth'] =   $this->input->post('dateOfBirth',TRUE);
                $this->data['Data']['dateOfJoining'] =   $this->input->post('dateOfJoining',TRUE);
                if($this->input->post('dateOfLeaving',TRUE))
                    $this->data['Data']['dateOfLeaving'] =   $this->input->post('dateOfLeaving',TRUE);
                $this->data['Data']['maritalStatus'] =   $this->input->post('maritalStatus',TRUE);
                $this->data['Data']['houseId'] =   $this->input->post('houseId',TRUE);
                $this->data['Data']['height'] =   $this->input->post('height',TRUE);
                $this->data['Data']['weight'] =   $this->input->post('weight',TRUE);
                $this->data['Data']['aadharNo']=   $this->input->post('aadharNo',TRUE);
                $this->data['Data']['bloodGroup'] =   $this->input->post('bloodGroup',TRUE);
                $this->data['Data']['created_by'] =   $this->userId;
                
                $this->data['Data']['permanentAddress1'] =   $this->input->post('permanentAddress1',TRUE);
                $this->data['Data']['permanentAddress2'] =   $this->input->post('permanentAddress2',TRUE);
                $this->data['Data']['permanentAddressCountryId'] =   $arrDefaultAddress['countryId'];
                $this->data['Data']['permanentAddressStateId'] =   $this->input->post('permanentAddressStateId',TRUE);
                $this->data['Data']['permanentAddressDistrictId'] =   $this->input->post('permanentAddressDistrictId',TRUE);
                $this->data['Data']['permanentAddressOtherDistirct'] =   $this->input->post('permanentAddressOtherDistirct',TRUE);
                $this->data['Data']['permanentAddressCountryCode'] =   $this->input->post('permanentAddressCountryCode',TRUE);
                $this->data['Data']['permanentAddressStdCode'] =   $this->input->post('permanentAddressStdCode',TRUE);
                $this->data['Data']['permanentAddressPhoneNumber'] =   $this->input->post('permanentAddressPhoneNumber',TRUE);
                $this->data['Data']['permanentAddressMobileNumber'] =   $this->input->post('permanentAddressMobileNumber',TRUE);
                
                if(strtolower($this->data['Data']['permanentAddressDistrictId'])=='other')
                    $this->data['Data']['permanentAddressDistrictId']=0;
                else
                    $this->data['Data']['permanentAddressOtherDistirct']='';

                if(empty($this->data['Data']['dateOfBirth'])){
                    unset($this->data['Data']['dateOfBirth']);
                }
                if(empty($this->data['Data']['dateOfJoining'])){
                    unset($this->data['Data']['dateOfJoining']);
                }

                $arrPName=array();
                if(!empty($this->data['Data']['fatherFirstName']))
                    $arrPName[]=$this->data['Data']['fatherFirstName'];
                if(!empty($this->data['Data']['fatherMiddleName']))
                    $arrPName[]=$this->data['Data']['fatherMiddleName'];
                if(!empty($this->data['Data']['fatherLastName']))
                    $arrPName[]=$this->data['Data']['fatherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['fatherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                $arrPName=array();
                if(!empty($this->data['Data']['motherFirstName']))
                    $arrPName[]=$this->data['Data']['motherFirstName'];
                if(!empty($this->data['Data']['motherMiddleName']))
                    $arrPName[]=$this->data['Data']['motherMiddleName'];
                if(!empty($this->data['Data']['motherLastName']))
                    $arrPName[]=$this->data['Data']['motherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['motherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }


                if($this->input->post('caSaPa',TRUE))
                {
                    $this->data['Data']['caSaPa']    =   '0';
                    $this->data['Data']['correspondenceAddress1'] =   $this->input->post('correspondenceAddress1',TRUE);
                    $this->data['Data']['correspondenceAddress2'] =   $this->input->post('correspondenceAddress2',TRUE);
                    $this->data['Data']['correspondanceAddressCountryId'] =   $arrDefaultAddress['countryId'];;
                    $this->data['Data']['correspondenceAddressStateId'] =   $this->input->post('correspondenceAddressStateId',TRUE);
                    $this->data['Data']['correspondenceAddressDistrictId'] =   $this->input->post('correspondenceAddressDistrictId',TRUE);
                    $this->data['Data']['correspondenceAddressOtherDistirct'] =   $this->input->post('correspondenceAddressOtherDistirct',TRUE);
                    $this->data['Data']['correspondenceAddressCountryCode'] =   $this->input->post('correspondenceAddressCountryCode',TRUE);
                    $this->data['Data']['correspondenceAddressStdCode'] =   $this->input->post('correspondenceAddressStdCode',TRUE);
                    $this->data['Data']['correspondenceAddressPhoneNumber'] =   $this->input->post('correspondenceAddressPhoneNumber',TRUE);
                    $this->data['Data']['correspondenceAddressMobileNumber'] =   $this->input->post('correspondenceAddressMobileNumber',TRUE);
                    if(strtolower($this->data['Data']['correspondenceAddressDistrictId'])=='other')
                        $this->data['Data']['correspondenceAddressDistrictId']=0;
                    else
                        $this->data['Data']['correspondenceAddressOtherDistirct']='';
                }
                else
                {
                    $this->data['Data']['caSaPa']    =   '0';
                    $this->data['Data']['correspondenceAddress1'] =   $this->input->post('correspondenceAddress1',TRUE);
                    $this->data['Data']['correspondenceAddress2'] =   $this->input->post('correspondenceAddress2',TRUE);
                    $this->data['Data']['correspondanceAddressCountryId'] =   $arrDefaultAddress['countryId'];;
                    $this->data['Data']['correspondenceAddressStateId'] =   $this->input->post('correspondenceAddressStateId',TRUE);
                    $this->data['Data']['correspondenceAddressDistrictId'] =   $this->input->post('correspondenceAddressDistrictId',TRUE);
                    $this->data['Data']['correspondenceAddressOtherDistirct'] =   $this->input->post('correspondenceAddressOtherDistirct',TRUE);
                    $this->data['Data']['correspondenceAddressCountryCode'] =   $this->input->post('correspondenceAddressCountryCode',TRUE);
                    $this->data['Data']['correspondenceAddressStdCode'] =   $this->input->post('correspondenceAddressStdCode',TRUE);
                    $this->data['Data']['correspondenceAddressPhoneNumber'] =   $this->input->post('correspondenceAddressPhoneNumber',TRUE);
                    $this->data['Data']['correspondenceAddressMobileNumber'] =   $this->input->post('correspondenceAddressMobileNumber',TRUE);
                    if(strtolower($this->data['Data']['correspondenceAddressDistrictId'])=='other')
                        $this->data['Data']['correspondenceAddressDistrictId']=0;
                    else
                        $this->data['Data']['correspondenceAddressOtherDistirct']='';
                
                }
                //echo '<pre>';print_r($this->data['Data']);die;
                
                $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                //$this->data['Data']=$this->data['arrRecord'];
                if(empty($arrPersonalDetails)){
                    $staffPersonalDetailId=$this->student_model->insert('student_details',$this->data['Data'], 1);
					  $arrMessages[]     =$this->lang->line('studentDetailInsert');$hasError=false;
                }else{
                    $staffPersonalDetailId=$this->student_model->update('student_details',$this->data['Data'], array('id'=>$arrPersonalDetails['id']));
					  $arrMessages[]     =$this->lang->line('studentDetailUpdated');$hasError=false;
                }
                
              
                        
                    
            }
            $this->load->model('city_model');
            $arrStudentDefaultAddress  =   unserialize(DEFAULT_ADDRESS_STUDENT);  
          
            if(empty($this->data['arrRecord']))
                $this->data['arrRecord']['caSaPa'] =   $arrStudentDefaultAddress['caSaPa'];

            if(empty($this->data['arrRecord']['permanentAddress2'])) 
                $this->data['arrRecord']['permanentAddress2'] =   $arrStudentDefaultAddress['addressLine2'];

            if(empty($this->data['arrRecord']['correspondenceAddress2'])) 
                $this->data['arrRecord']['correspondenceAddress2'] =   $arrStudentDefaultAddress['addressLine2'];

            if(!empty($arrStudentDefaultAddress['stateId']))
                $this->data['permanentAddressCity']    =    $this->data['correspondenceAddressCity']    =   $this->city_model->get_cities(1, $arrStudentDefaultAddress['stateId']);
            
            if(isset($this->data['arrRecord']['permanentAddressStateId']) && $this->data['arrRecord']['permanentAddressStateId']>0){
                $this->data['permanentAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['permanentAddressStateId']);
            }else{
                $this->data['arrRecord']['permanentAddressStateId'] =   $arrStudentDefaultAddress['stateId'];
                $this->data['arrRecord']['permanentAddressDistrictId'] =   $arrStudentDefaultAddress['cityId'];
            }
         
            if(isset($this->data['arrRecord']['correspondenceAddressStateId']) && $this->data['arrRecord']['correspondenceAddressStateId']>0){
                $this->data['correspondenceAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['correspondenceAddressStateId']);
            }else{
                $this->data['arrRecord']['correspondenceAddressStateId'] =   $arrStudentDefaultAddress['stateId'];
                $this->data['arrRecord']['correspondenceAddressDistrictId'] =   $arrStudentDefaultAddress['cityId'];
            }
	
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function listing_fee($studentId, $start_limit=0){

            $this->load->model('student_model');
           
			// echo '<pre>';
			// print_r($_POST);
			// echo '</pre>';
			// die;
			if($this->input->post('submit',TRUE))
            {
				$this->data['arrRecord']['id'] =  $this->input->post('id',TRUE);
				
				$this->data['Data']['remarks'] =  $this->input->post('remarks',TRUE);
				$this->data['Data']['fee_category_name'] =  $this->input->post('fee_cat_name',TRUE);
				
				$this->data['Data']['head1_apr'] =  $this->input->post('head1_apr',TRUE);
				$this->data['Data']['head2_apr'] =  $this->input->post('head2_apr',TRUE);
				$this->data['Data']['head3_apr'] =  $this->input->post('head3_apr',TRUE);
				$this->data['Data']['head4_apr'] =  $this->input->post('head4_apr',TRUE);
				$this->data['Data']['head5_apr'] =  $this->input->post('head5_apr',TRUE);
				$this->data['Data']['head6_apr'] =  $this->input->post('head6_apr',TRUE);
				$this->data['Data']['head7_apr'] =  $this->input->post('head7_apr',TRUE);
				$this->data['Data']['head8_apr'] =  $this->input->post('head8_apr',TRUE);
				$this->data['Data']['head9_apr'] =  $this->input->post('head9_apr',TRUE);
				$this->data['Data']['head10_apr'] = $this->input->post('head10_apr',TRUE);
				$this->data['Data']['head11_apr'] = $this->input->post('head11_apr',TRUE);
				$this->data['Data']['head12_apr'] = $this->input->post('head12_apr',TRUE);
				$this->data['Data']['head13_apr'] = $this->input->post('head13_apr',TRUE);
				$this->data['Data']['head14_apr'] = $this->input->post('head14_apr',TRUE);
				$this->data['Data']['head15_apr'] = $this->input->post('head15_apr',TRUE);

				$this->data['Data']['head1_may'] =  $this->input->post('head1_may',TRUE);
				$this->data['Data']['head2_may'] =  $this->input->post('head2_may',TRUE);
				$this->data['Data']['head3_may'] =  $this->input->post('head3_may',TRUE);
				$this->data['Data']['head4_may'] =  $this->input->post('head4_may',TRUE);
				$this->data['Data']['head5_may'] =  $this->input->post('head5_may',TRUE);
				$this->data['Data']['head6_may'] =  $this->input->post('head6_may',TRUE);
				$this->data['Data']['head7_may'] =  $this->input->post('head7_may',TRUE);
				$this->data['Data']['head8_may'] =  $this->input->post('head8_may',TRUE);
				$this->data['Data']['head9_may'] =  $this->input->post('head9_may',TRUE);
				$this->data['Data']['head10_may'] = $this->input->post('head10_may',TRUE);
				$this->data['Data']['head11_may'] = $this->input->post('head11_may',TRUE);
				$this->data['Data']['head12_may'] = $this->input->post('head12_may',TRUE);
				$this->data['Data']['head13_may'] = $this->input->post('head13_may',TRUE);
				$this->data['Data']['head14_may'] = $this->input->post('head14_may',TRUE);
				$this->data['Data']['head15_may'] = $this->input->post('head15_may',TRUE);

				$this->data['Data']['head1_jun'] =  $this->input->post('head1_jun',TRUE);
				$this->data['Data']['head2_jun'] =  $this->input->post('head2_jun',TRUE);
				$this->data['Data']['head3_jun'] =  $this->input->post('head3_jun',TRUE);
				$this->data['Data']['head4_jun'] =  $this->input->post('head4_jun',TRUE);
				$this->data['Data']['head5_jun'] =  $this->input->post('head5_jun',TRUE);
				$this->data['Data']['head6_jun'] =  $this->input->post('head6_jun',TRUE);
				$this->data['Data']['head7_jun'] =  $this->input->post('head7_jun',TRUE);
				$this->data['Data']['head8_jun'] =  $this->input->post('head8_jun',TRUE);
				$this->data['Data']['head9_jun'] =  $this->input->post('head9_jun',TRUE);
				$this->data['Data']['head10_jun'] = $this->input->post('head10_jun',TRUE);
				$this->data['Data']['head11_jun'] = $this->input->post('head11_jun',TRUE);
				$this->data['Data']['head12_jun'] = $this->input->post('head12_jun',TRUE);
				$this->data['Data']['head13_jun'] = $this->input->post('head13_jun',TRUE);
				$this->data['Data']['head14_jun'] = $this->input->post('head14_jun',TRUE);
				$this->data['Data']['head15_jun'] = $this->input->post('head15_jun',TRUE);
				
				$this->data['Data']['head1_jul'] =  $this->input->post('head1_jul',TRUE);
				$this->data['Data']['head2_jul'] =  $this->input->post('head2_jul',TRUE);
				$this->data['Data']['head3_jul'] =  $this->input->post('head3_jul',TRUE);
				$this->data['Data']['head4_jul'] =  $this->input->post('head4_jul',TRUE);
				$this->data['Data']['head5_jul'] =  $this->input->post('head5_jul',TRUE);
				$this->data['Data']['head6_jul'] =  $this->input->post('head6_jul',TRUE);
				$this->data['Data']['head7_jul'] =  $this->input->post('head7_jul',TRUE);
				$this->data['Data']['head8_jul'] =  $this->input->post('head8_jul',TRUE);
				$this->data['Data']['head9_jul'] =  $this->input->post('head9_jul',TRUE);
				$this->data['Data']['head10_jul'] = $this->input->post('head10_jul',TRUE);
				$this->data['Data']['head11_jul'] = $this->input->post('head11_jul',TRUE);
				$this->data['Data']['head12_jul'] = $this->input->post('head12_jul',TRUE);
				$this->data['Data']['head13_jul'] = $this->input->post('head13_jul',TRUE);
				$this->data['Data']['head14_jul'] = $this->input->post('head14_jul',TRUE);
				$this->data['Data']['head15_jul'] = $this->input->post('head15_jul',TRUE);

				$this->data['Data']['head1_aug'] =  $this->input->post('head1_aug',TRUE);
				$this->data['Data']['head2_aug'] =  $this->input->post('head2_aug',TRUE);
				$this->data['Data']['head3_aug'] =  $this->input->post('head3_aug',TRUE);
				$this->data['Data']['head4_aug'] =  $this->input->post('head4_aug',TRUE);
				$this->data['Data']['head5_aug'] =  $this->input->post('head5_aug',TRUE);
				$this->data['Data']['head6_aug'] =  $this->input->post('head6_aug',TRUE);
				$this->data['Data']['head7_aug'] =  $this->input->post('head7_aug',TRUE);
				$this->data['Data']['head8_aug'] =  $this->input->post('head8_aug',TRUE);
				$this->data['Data']['head9_aug'] =  $this->input->post('head9_aug',TRUE);
				$this->data['Data']['head10_aug'] = $this->input->post('head10_aug',TRUE);
				$this->data['Data']['head11_aug'] = $this->input->post('head11_aug',TRUE);
				$this->data['Data']['head12_aug'] = $this->input->post('head12_aug',TRUE);
				$this->data['Data']['head13_aug'] = $this->input->post('head13_aug',TRUE);
				$this->data['Data']['head14_aug'] = $this->input->post('head14_aug',TRUE);
				$this->data['Data']['head15_aug'] = $this->input->post('head15_aug',TRUE);

				$this->data['Data']['head1_sep'] =  $this->input->post('head1_sep',TRUE);
				$this->data['Data']['head2_sep'] =  $this->input->post('head2_sep',TRUE);
				$this->data['Data']['head3_sep'] =  $this->input->post('head3_sep',TRUE);
				$this->data['Data']['head4_sep'] =  $this->input->post('head4_sep',TRUE);
				$this->data['Data']['head5_sep'] =  $this->input->post('head5_sep',TRUE);
				$this->data['Data']['head6_sep'] =  $this->input->post('head6_sep',TRUE);
				$this->data['Data']['head7_sep'] =  $this->input->post('head7_sep',TRUE);
				$this->data['Data']['head8_sep'] =  $this->input->post('head8_sep',TRUE);
				$this->data['Data']['head9_sep'] =  $this->input->post('head9_sep',TRUE);
				$this->data['Data']['head10_sep'] = $this->input->post('head10_sep',TRUE);
				$this->data['Data']['head11_sep'] = $this->input->post('head11_sep',TRUE);
				$this->data['Data']['head12_sep'] = $this->input->post('head12_sep',TRUE);
				$this->data['Data']['head13_sep'] = $this->input->post('head13_sep',TRUE);
				$this->data['Data']['head14_sep'] = $this->input->post('head14_sep',TRUE);
				$this->data['Data']['head15_sep'] = $this->input->post('head15_sep',TRUE);

				$this->data['Data']['head1_oct'] =  $this->input->post('head1_oct',TRUE);
				$this->data['Data']['head2_oct'] =  $this->input->post('head2_oct',TRUE);
				$this->data['Data']['head3_oct'] =  $this->input->post('head3_oct',TRUE);
				$this->data['Data']['head4_oct'] =  $this->input->post('head4_oct',TRUE);
				$this->data['Data']['head5_oct'] =  $this->input->post('head5_oct',TRUE);
				$this->data['Data']['head6_oct'] =  $this->input->post('head6_oct',TRUE);
				$this->data['Data']['head7_oct'] =  $this->input->post('head7_oct',TRUE);
				$this->data['Data']['head8_oct'] =  $this->input->post('head8_oct',TRUE);
				$this->data['Data']['head9_oct'] =  $this->input->post('head9_oct',TRUE);
				$this->data['Data']['head10_oct'] = $this->input->post('head10_oct',TRUE);
				$this->data['Data']['head11_oct'] = $this->input->post('head11_oct',TRUE);
				$this->data['Data']['head12_oct'] = $this->input->post('head12_oct',TRUE);
				$this->data['Data']['head13_oct'] = $this->input->post('head13_oct',TRUE);
				$this->data['Data']['head14_oct'] = $this->input->post('head14_oct',TRUE);
				$this->data['Data']['head15_oct'] = $this->input->post('head15_oct',TRUE);

				$this->data['Data']['head1_nov'] =  $this->input->post('head1_nov',TRUE);
				$this->data['Data']['head2_nov'] =  $this->input->post('head2_nov',TRUE);
				$this->data['Data']['head3_nov'] =  $this->input->post('head3_nov',TRUE);
				$this->data['Data']['head4_nov'] =  $this->input->post('head4_nov',TRUE);
				$this->data['Data']['head5_nov'] =  $this->input->post('head5_nov',TRUE);
				$this->data['Data']['head6_nov'] =  $this->input->post('head6_nov',TRUE);
				$this->data['Data']['head7_nov'] =  $this->input->post('head7_nov',TRUE);
				$this->data['Data']['head8_nov'] =  $this->input->post('head8_nov',TRUE);
				$this->data['Data']['head9_nov'] =  $this->input->post('head9_nov',TRUE);
				$this->data['Data']['head10_nov'] = $this->input->post('head10_nov',TRUE);
				$this->data['Data']['head11_nov'] = $this->input->post('head11_nov',TRUE);
				$this->data['Data']['head12_nov'] = $this->input->post('head12_nov',TRUE);
				$this->data['Data']['head13_nov'] = $this->input->post('head13_nov',TRUE);
				$this->data['Data']['head14_nov'] = $this->input->post('head14_nov',TRUE);
				$this->data['Data']['head15_nov'] = $this->input->post('head15_nov',TRUE);

				$this->data['Data']['head1_dec'] =  $this->input->post('head1_dec',TRUE);
				$this->data['Data']['head2_dec'] =  $this->input->post('head2_dec',TRUE);
				$this->data['Data']['head3_dec'] =  $this->input->post('head3_dec',TRUE);
				$this->data['Data']['head4_dec'] =  $this->input->post('head4_dec',TRUE);
				$this->data['Data']['head5_dec'] =  $this->input->post('head5_dec',TRUE);
				$this->data['Data']['head6_dec'] =  $this->input->post('head6_dec',TRUE);
				$this->data['Data']['head7_dec'] =  $this->input->post('head7_dec',TRUE);
				$this->data['Data']['head8_dec'] =  $this->input->post('head8_dec',TRUE);
				$this->data['Data']['head9_dec'] =  $this->input->post('head9_dec',TRUE);
				$this->data['Data']['head10_dec'] = $this->input->post('head10_dec',TRUE);
				$this->data['Data']['head11_dec'] = $this->input->post('head11_dec',TRUE);
				$this->data['Data']['head12_dec'] = $this->input->post('head12_dec',TRUE);
				$this->data['Data']['head13_dec'] = $this->input->post('head13_dec',TRUE);
				$this->data['Data']['head14_dec'] = $this->input->post('head14_dec',TRUE);
				$this->data['Data']['head15_dec'] = $this->input->post('head15_dec',TRUE);

				$this->data['Data']['head1_jan'] =  $this->input->post('head1_jan',TRUE);
				$this->data['Data']['head2_jan'] =  $this->input->post('head2_jan',TRUE);
				$this->data['Data']['head3_jan'] =  $this->input->post('head3_jan',TRUE);
				$this->data['Data']['head4_jan'] =  $this->input->post('head4_jan',TRUE);
				$this->data['Data']['head5_jan'] =  $this->input->post('head5_jan',TRUE);
				$this->data['Data']['head6_jan'] =  $this->input->post('head6_jan',TRUE);
				$this->data['Data']['head7_jan'] =  $this->input->post('head7_jan',TRUE);
				$this->data['Data']['head8_jan'] =  $this->input->post('head8_jan',TRUE);
				$this->data['Data']['head9_jan'] =  $this->input->post('head9_jan',TRUE);
				$this->data['Data']['head10_jan'] = $this->input->post('head10_jan',TRUE);
				$this->data['Data']['head11_jan'] = $this->input->post('head11_jan',TRUE);
				$this->data['Data']['head12_jan'] = $this->input->post('head12_jan',TRUE);
				$this->data['Data']['head13_jan'] = $this->input->post('head13_jan',TRUE);
				$this->data['Data']['head14_jan'] = $this->input->post('head14_jan',TRUE);
				$this->data['Data']['head15_jan'] = $this->input->post('head15_jan',TRUE);

				$this->data['Data']['head1_feb'] =  $this->input->post('head1_feb',TRUE);
				$this->data['Data']['head2_feb'] =  $this->input->post('head2_feb',TRUE);
				$this->data['Data']['head3_feb'] =  $this->input->post('head3_feb',TRUE);
				$this->data['Data']['head4_feb'] =  $this->input->post('head4_feb',TRUE);
				$this->data['Data']['head5_feb'] =  $this->input->post('head5_feb',TRUE);
				$this->data['Data']['head6_feb'] =  $this->input->post('head6_feb',TRUE);
				$this->data['Data']['head7_feb'] =  $this->input->post('head7_feb',TRUE);
				$this->data['Data']['head8_feb'] =  $this->input->post('head8_feb',TRUE);
				$this->data['Data']['head9_feb'] =  $this->input->post('head9_feb',TRUE);
				$this->data['Data']['head10_feb'] = $this->input->post('head10_feb',TRUE);
				$this->data['Data']['head11_feb'] = $this->input->post('head11_feb',TRUE);
				$this->data['Data']['head12_feb'] = $this->input->post('head12_feb',TRUE);
				$this->data['Data']['head13_feb'] = $this->input->post('head13_feb',TRUE);
				$this->data['Data']['head14_feb'] = $this->input->post('head14_feb',TRUE);
				$this->data['Data']['head15_feb'] = $this->input->post('head15_feb',TRUE);

				$this->data['Data']['head1_mar'] =  $this->input->post('head1_mar',TRUE);
				$this->data['Data']['head2_mar'] =  $this->input->post('head2_mar',TRUE);
				$this->data['Data']['head3_mar'] =  $this->input->post('head3_mar',TRUE);
				$this->data['Data']['head4_mar'] =  $this->input->post('head4_mar',TRUE);
				$this->data['Data']['head5_mar'] =  $this->input->post('head5_mar',TRUE);
				$this->data['Data']['head6_mar'] =  $this->input->post('head6_mar',TRUE);
				$this->data['Data']['head7_mar'] =  $this->input->post('head7_mar',TRUE);
				$this->data['Data']['head8_mar'] =  $this->input->post('head8_mar',TRUE);
				$this->data['Data']['head9_mar'] =  $this->input->post('head9_mar',TRUE);
				$this->data['Data']['head10_mar'] = $this->input->post('head10_mar',TRUE);
				$this->data['Data']['head11_mar'] = $this->input->post('head11_mar',TRUE);
				$this->data['Data']['head12_mar'] = $this->input->post('head12_mar',TRUE);
				$this->data['Data']['head13_mar'] = $this->input->post('head13_mar',TRUE);
				$this->data['Data']['head14_mar'] = $this->input->post('head14_mar',TRUE);
				$this->data['Data']['head15_mar'] = $this->input->post('head15_mar',TRUE);
				
				
				$arrConditions=array('id'=>$this->data['arrRecord']['id']);
				$arrReponse=$this->common_model->update('student_fee_details',$this->data['Data'],$arrConditions);
				
			}
            $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId." 
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";


            $this->data['query'] = $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            $acedemicYearQuery='(NOW() BETWEEN AY.startDate AND AY.endDate)';
            $academicYearId=$this->data['arrRecord']['academicYearId'];
            $classId=$this->data['arrRecord']['classId'];
            $sectionId=$this->data['arrRecord']['sectionId'];
            $classSectionId=$this->data['arrRecord']['classId'].'-'.$this->data['arrRecord']['sectionId'];
            if($this->input->get('academicYearId',TRUE)){
                $academicYearId=$this->input->get('academicYearId',TRUE);
            }
                

            if($this->input->get('classSectionId',TRUE)){
                $classSectionId=$this->input->get('classSectionId',TRUE);
                $arrClassSectionId=explode('-', $classSectionId);
                $classId=$arrClassSectionId[0];$sectionId=$arrClassSectionId[1];
            }

            if(!empty($academicYearId))
                $acedemicYearQuery='AY.id='.$academicYearId;
		  
			$this->data['fee_types'] = $this->common_model->findAll('SELECT * FROM fee_types where academicYearId = '.$academicYearId.'');

			$this->data['class_fee'] = $this->common_model->findAll('SELECT * FROM  student_fee_details WHERE student_id ='.$studentId);
				
				
            $this->data['studentId']=$studentId;
            $this->data['academicYearId']=$academicYearId;
            $this->data['classSectionId']=$classSectionId;
            $this->data['classSections'] = $this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            unset($this->data['notify']);
	
			$sql = 'select id, fee_category, head, type, value, academic_year, fee_category_name from fee_dis_category where academic_year = '.$this->session->userdata['academic_year'];

			$this->data['fee_category_v'] = $this->common_model->findAll($sql);
  
			$this->data['fee_dis_category'] = $this->common_model->findAll('select * from fee_dis_category where 	academic_year = '.$this->session->userdata['academic_year'].' group by fee_category_name');
			  
            $this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            $this->data['arrAdmissionYearFeeType']  =   unserialize(ADMISSION_YEAR_FEE_TYPE);
          
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function add_fee($studentId){
            $this->load->model('student_model');
            $this->load->model('account_model');

            $arrMessages=array();      
            $hasError=true; 

            $classId=$sectionId=$classSectionId=0;$academicYearId=0;
            if($this->input->post('classSectionId',TRUE)){
                $classSectionId=$this->input->post('classSectionId',TRUE);
                $arrClassSectionId=explode('-', $classSectionId);
                $classId=$arrClassSectionId[0];$sectionId=$arrClassSectionId[1];
            }
            
            $query="SELECT id FROM students WHERE id=".$studentId;
            $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName 
            FROM students Student 
            INNER JOIN classes Class ON Class.id=Student.classId AND Student.id=".$studentId." AND Student.tcGenerated='0'
            INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
            LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
            ";
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $arrFeeId=$this->input->post('recordId',TRUE)?$this->input->post('recordId',TRUE):$this->input->post('feeId',TRUE);//recordId is feeId
            if(is_array($arrFeeId) && count($arrFeeId)){
                $varFeeIDs=implode(',',$arrFeeId);
                //AND (NOW() BETWEEN AY.startDate AND AY.endDate) 
                $query='SELECT  
                        Fee.*,AY.name acedemicYearName,Class.name className,ClassSection.name classSectionName,FeeHead.name feeHead,
                        Class.id classId,ClassSection.id sectionId,
                        IF(DATEDIFF(NOW(),Fee.`feeCollectionEndDate`)>0,DATEDIFF(NOW(),Fee.`feeCollectionEndDate`),0)*Fee.`feeFinePerDay` fine,
                        StudentFeeMap.paidAmount feeReceived,StudentFeeMap.discountAmount,StudentFee.paymentStatus
                    
                        FROM acedemic_years AY
                        INNER JOIN fees Fee ON Fee.academicYearId=AY.id AND AY.isActive=\'1\' AND Fee.isActive=\'1\' AND Fee.id IN ('.$varFeeIDs.')
                        INNER JOIN fee_class_section_map FeeClassSectionMap ON FeeClassSectionMap.feeId=Fee.id  AND FeeClassSectionMap.classId='.$classId.' AND FeeClassSectionMap.sectionId='.$sectionId.'
                        INNER JOIN fee_head FeeHead ON FeeHead.id=Fee.feeHeadId
                        
                        INNER JOIN classes Class ON Class.id=FeeClassSectionMap.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=FeeClassSectionMap.sectionId
                        INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=FeeClassSectionMap.classId AND ClassSectionMap.sectionId=FeeClassSectionMap.sectionId
                        LEFT JOIN student_fee_map StudentFeeMap ON StudentFeeMap.feeId=Fee.id AND StudentFeeMap.classId=FeeClassSectionMap.classId AND StudentFeeMap.`sectionId`=FeeClassSectionMap.`sectionId` AND StudentFeeMap.`studentId`='.$studentId.'
                        LEFT JOIN student_fees StudentFee ON StudentFee.id=StudentFeeMap.studentFeeId
                        ORDER BY Fee.feeCollectionStartDate
                        ';


                $arrAllFeeRecords=$this->student_model->findAll($query);
                if(empty($arrAllFeeRecords)){
                    redirect(SITE_REDIRECT_LOGGED);
                }
            }else{
                redirect('/student/listing_fee/'.$studentId);
            }

            $arrRecords=array();$arrFeeIds=array();

            for($i=0; $i<count($arrAllFeeRecords); $i++){
                //if payment failed then not sum the amount

                if(empty($academicYearId))
                    $academicYearId=$arrAllFeeRecords[$i]['academicYearId'];

                if(empty($arrAllFeeRecords[$i]['feeReceived']) || empty($arrAllFeeRecords[$i]['paymentStatus']))
                        $arrAllFeeRecords[$i]['feeReceived']=0;
                    //discount is count as fee received
                if(empty($arrAllFeeRecords[$i]['discountAmount']))
                    $arrAllFeeRecords[$i]['feeDiscountGiven'] =$arrAllFeeRecords[$i]['discountAmount'];

                if(!in_array($arrAllFeeRecords[$i]['id'], $arrFeeIds)){
                    $arrFeeIds[]=$arrAllFeeRecords[$i]['id'];


                    $arrRecords[]=$arrAllFeeRecords[$i];
                }else{
                    $recordIndex=array_search($arrAllFeeRecords[$i]['id'], $arrFeeIds);
                    $arrRecords[$recordIndex]['feeReceived'] +=$arrAllFeeRecords[$i]['feeReceived'];
                    //$arrRecords[$recordIndex]['feeDiscountGiven'] +=$arrAllFeeRecords[$i]['feeDiscountGiven'];
                }

                
            }
            
            
            $query='SELECT FeeDiscount.* FROM staff_od_map StaffOdMap
                    INNER JOIN od_role_map OdRoleMap ON OdRoleMap.`odId`=StaffOdMap.`odId` AND StaffOdMap.staffId='.$this->userId.'
                    INNER JOIN roles Role ON Role.`id`=OdRoleMap.`roleId`
                    INNER JOIN fee_discounts FeeDiscount ON FeeDiscount.id=Role.`feeDiscountId` AND NOW() BETWEEN FeeDiscount.`startDate` AND FeeDiscount.`endDate`
                    ORDER BY FeeDiscount.`discount` DESC LIMIT 0,1
                    ';
            
            
            $this->data['staffDiscount']		=$this->student_model->findAll($query);
            
            
            if($this->input->post('addFee',TRUE))
            { 
                $this->form_validation->set_rules('paymentModeId', 'Payment Mode','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('paymentReceivedDate', 'Payment Received Date','required|alpha_numeric|strip_tags');
                    
                if(in_array($this->input->post('paymentModeId',TRUE),array(2,3))){
                    $this->form_validation->set_rules('bankAccountId', 'To Bank A/c','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('bankName', 'Account Holder Bank Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('accountHolderName', 'Account Holder Name','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDNo', 'Cheque / Demand Draft / No.','required|alpha_numeric|strip_tags');
                    
                    $this->form_validation->set_rules('chequeDDDate', 'Cheque / Demand Draft  Date','required|alpha_numeric|strip_tags');
                    if(in_array($this->input->post('paymentModeId',TRUE),array(3))){
                        $this->form_validation->set_rules('draftPayableAt', 'Draft Payable At','required|alpha_numeric|strip_tags');
                    }
                }
                if(in_array($this->input->post('paymentModeId',TRUE),array(1,2,3))){
                    $this->form_validation->set_rules('location', 'Location','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('chequeDDCashStatus', 'Cheque / Demand Draft / Cash Status','required|alpha_numeric|strip_tags');
                }
                $isPartialPayment=0;
                
                if(check_module_action_access($this->data['actionLists'], 'fees/receive_partial_fees') && count($arrFeeId)==1 && $this->input->post('partialPayment',TRUE)==1){
                    $isPartialPayment=1;
                    $this->form_validation->set_rules('partialPaymentAmount', 'Final Amount','required|alpha_numeric|strip_tags');
                }


                if ($this->form_validation->run() != FALSE)
                {


                    $arrStudentFees=array();
                    $totalfeeAmount=0;$totalfeefineAmount=0;$partialPaymentAmount=0;$totalFeeReceived=0;
                    if($isPartialPayment==1){
                        $partialPaymentAmount=$this->input->post('partialPaymentAmount',TRUE);
                        if($partialPaymentAmount<=1){
                            $partialPaymentAmount=0;$isPartialPayment=0;
                        }
                    }

                    for($i=0;$i<count($arrRecords);$i++){

                            //todo(Deepesh) fine calculation of pending fee amount if partial fee has been paid,
                            //ask from client-schools how they want,advise keep it strict no need to do so
                            $arrData=array();
                            $arrData['feeId']=$arrRecords[$i]['id'];
                            $arrData['classId']=$arrRecords[$i]['classId'];
                            $arrData['sectionId']=$arrRecords[$i]['sectionId'];
                            $arrData['feeAmount']=$arrRecords[$i]['fees'];
                            $arrData['feeFineAmount']=$arrRecords[$i]['fine'];
                            $arrData['totalAmount']=$arrRecords[$i]['fees']+$arrRecords[$i]['fine'];
                            $arrData['discountAmount']=0;
                            $arrData['paidAmount']=$arrRecords[$i]['fees']+$arrRecords[$i]['fine']-$arrRecords[$i]['feeReceived'];
                            $arrData['isActive']='1';

                            $totalfeeAmount +=$arrRecords[$i]['fees'];
                            $totalfeefineAmount +=$arrRecords[$i]['fine'];
                            $totalFeeReceived +=$arrRecords[$i]['feeReceived'];

                            $arrStudentFees[]=$arrData;
                    }
                    $feeDiscountId=0;
                    $maxDiscountAmount=0;//no discount in case of partial payemnt
                    if(!empty($this->data['staffDiscount']) && $isPartialPayment==0){
                        $discountType=$this->data['staffDiscount'][0]['discountType'];
                        $discount=$this->data['staffDiscount'][0]['discount'];
                        $feeDiscountId=$this->data['staffDiscount'][0]['id'];
                        $maxDiscountAmount=get_discount_amount($totalfeeAmount+$totalfeefineAmount-$totalFeeReceived,$discountType,$discount);
                    }
                    
                    $arrErrors=array();
                    $enterMaxDiscountAmount=$this->input->post('discountAmount',TRUE);

                    //if($maxDiscountAmount<$enterMaxDiscountAmount){
                    if($arrData['totalAmount']<$enterMaxDiscountAmount){
                        $arrErrors[]='Max. discount is not allowed.';
                    }
                    if(count($arrErrors)==0){
                        $maxDiscountAmount=$this->input->post('discountAmount',TRUE);
                        $discountpercentage=0;
                        $amount=$totalfeeAmount+$totalfeefineAmount-$totalFeeReceived;
                        if($amount<=0){
                            $arrErrors[]='Rs. 0 can not be submit,Please check once again';
                        }
                    }
                    

                    
                    if(count($arrErrors)){
                        //$this->data['message']=implode(',', $arrErrors);
                        $arrMessages=$arrErrors;
                    }else{

                        $discountpercentage=round(($maxDiscountAmount / $amount) * 100, 2);
                        $amount=$amount-$maxDiscountAmount;

                        $oldReceipt='';
                        if(check_module_action_access($this->data['actionLists'], 'fees/old_receipt')){
                            $oldReceipt    =   strtoupper(trim($this->input->post('oldReceipt',TRUE)));
                        }

                        $seperateInvoice    =   0;
                        if(check_module_action_access($this->data['actionLists'], 'fees/seperate_fee_receipt') && count($arrStudentFees)>1  && $this->input->post('seperateInvoice',TRUE)){
                            $seperateInvoice    =   1;
                        }
                        //echo $seperateInvoice;die;
                        if($isPartialPayment==1 && $partialPaymentAmount<$amount){
                            $amount=$partialPaymentAmount;
                        }else{
                            $isPartialPayment=0;
                        }
                        
                        $this->data['Data']=array();
                        $this->data['Data']['studentId'] =   $studentId;
                        $this->data['Data']['feeAmount'] =   $totalfeeAmount;
                        $this->data['Data']['feeFineAmount'] =   $totalfeefineAmount;
                        $this->data['Data']['feeTotalAmount'] =   $totalfeeAmount+$totalfeefineAmount;
                        $this->data['Data']['discountAmount'] =   $maxDiscountAmount;
                        $this->data['Data']['feeDiscountId'] =   $feeDiscountId;
                        $this->data['Data']['paidAmount'] =   $amount;
                        $this->data['Data']['paymentStatus'] =   '1';
                        $this->data['Data']['paymentModeId'] =   $this->input->post('paymentModeId',TRUE);
                        if(in_array($this->data['Data']['paymentModeId'],array(2,3))){
                            $this->data['Data']['bankAccountId'] =   $this->input->post('bankAccountId',TRUE);
                            $this->data['Data']['bankName'] =   $this->input->post('bankName',TRUE);
                            $this->data['Data']['accountHolderName'] =   $this->input->post('accountHolderName',TRUE);
                            $this->data['Data']['chequeDDNo'] =   $this->input->post('chequeDDNo',TRUE);
                            $this->data['Data']['chequeDDDate'] =   $this->input->post('chequeDDDate',TRUE);
                        
                            
                        }

                        if(in_array($this->data['Data']['paymentModeId'],array(3))){
                            $this->data['Data']['draftPayableAt'] =   $this->input->post('draftPayableAt',TRUE);
                        }

                        $this->data['Data']['paymentReceivedDate'] =   $this->input->post('paymentReceivedDate',TRUE);
                        $this->data['Data']['location'] =   $this->input->post('location',TRUE);
                        $this->data['Data']['chequeDDCashStatus'] =   $this->input->post('chequeDDCashStatus',TRUE);
                        $this->data['Data']['comments'] =   $this->input->post('comments',TRUE);
                        $this->data['Data']['oldReceipt'] =   $oldReceipt;
                        $this->data['Data']['createdBy'] =   $this->userId;
                        
                        
                        //echo '<pre>';print_r($this->data['Data']);
                        $arrStudentFeeIds=  array();
                        $studentFeeId=0;
                        if($seperateInvoice==0){
                            $this->data['Data']['studentFeePaymentId'] =   $this->student_model->get_fee_payment_id();
                            $studentFeeId=$this->student_model->insert('student_fees',$this->data['Data'], 1);
                        }
                            
                        $arrStudentFeeIds[]=$studentFeeId;

                        if($studentFeeId || $seperateInvoice==1){
                            $totalDiscount=0;
                             $arrStudentFeeIds=array();
                            for($i=0;$i<count($arrStudentFees);$i++){
                               
                                $arrStudentFees[$i]['studentId']=$studentId;
                                $arrStudentFees[$i]['studentFeeId']=$studentFeeId;
                                if($maxDiscountAmount>0){
                                    $feeDiscount=floor(($arrStudentFees[$i]['paidAmount']*$discountpercentage)/100);
                                    $totalDiscount=$totalDiscount+$feeDiscount;
                                    if($i==(count($arrStudentFees)-1) && $totalDiscount!=$maxDiscountAmount){
                                        
                                        if ($maxDiscountAmount > $totalDiscount)
                                            $feeDiscount = $feeDiscount + ($maxDiscountAmount - $totalDiscount);
                                        else
                                            $feeDiscount = $feeDiscount - ($totalDiscount - $maxDiscountAmount);
                                    }
                                    $arrStudentFees[$i]['paidAmount']=$arrStudentFees[$i]['paidAmount']-$feeDiscount;
                                    $arrStudentFees[$i]['discountAmount']=$feeDiscount;
                                    
                                }

                                if($isPartialPayment==1){
                                    $arrStudentFees[$i]['paidAmount']=$partialPaymentAmount;
                                    $arrStudentFees[$i]['isPartialFee'] =   $isPartialPayment;
                                }

                                if($seperateInvoice==1){
                                    $studentFeeId                   =   0;

                                    $this->data['Data']['studentFeePaymentId'] =   $this->student_model->get_fee_payment_id();
                                    $this->data['Data']['feeAmount'] =   $arrStudentFees[$i]['feeAmount'];
                                    $this->data['Data']['feeFineAmount'] =   $arrStudentFees[$i]['feeFineAmount'];
                                    $this->data['Data']['feeTotalAmount'] =   $arrStudentFees[$i]['totalAmount'];
                                    $this->data['Data']['discountAmount'] =   $arrStudentFees[$i]['discountAmount'];
                                    $this->data['Data']['paidAmount'] =   $arrStudentFees[$i]['paidAmount'];
                                   // echo '<pre>';print_r($this->data['Data']);print_r($arrStudentFees[$i]);die;
                                    $studentFeeId=$this->student_model->insert('student_fees',$this->data['Data'], 1);
                                    $arrStudentFees[$i]['studentFeeId']=$studentFeeId;

                                }                               

                                if($studentFeeId){
                                    $arrStudentFeeIds[]=$studentFeeId;
                                    $studentFeeMapId=$this->student_model->insert('student_fee_map',$arrStudentFees[$i], 1);

                                    // && $this->data['Data']['chequeDDCashStatus']=='1'
                                    if($seperateInvoice==1)
                                        $this->student_model->generate_invoice($studentFeeId);
                                }
                                
                            }
                        }
                        //print_r($this->data['Data']);
                        // && $this->data['Data']['chequeDDCashStatus']=='1'
                        if($seperateInvoice==0)
                            $this->student_model->generate_invoice($studentFeeId);

                        $this->account_model->create_fee_account_vouchers($arrStudentFeeIds);
                        $allStudentFeeId=implode(",", $arrStudentFeeIds);
                        
                        $redirectUrl='/student/fee_received/'.$studentId.'?studentFeePaymentId='.$allStudentFeeId;#academicYearId
                        $redirectUrl .='&academicYearId='.$academicYearId;
                        $redirectUrl .='&classId='.$classId;
                        $redirectUrl .='&sectionId='.$sectionId;
                        redirect($redirectUrl);
                    }
                    
                    

                    
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
            }
            
            
            
            $this->data['arrRecords']=$arrRecords;
            $this->data['classSectionId']=$classSectionId;
            $this->data['studentId']=$studentId;
            
            
            $this->data['arrBankAccountName']     =   $this->common_model->findAll('SELECT * FROM account_bank_accounts WHERE isActive=\'1\'');
            
            $this->data['paymentModes']		=$this->student_model->findAll('SELECT id,name FROM payment_modes WHERE isActive=\'1\'');
            
            $this->data['chequeDDCashStatus']=array(array('id'=>'0','name'=>'Not Received'), array('id'=>'1','name'=>'Received'));
            //pr($this->data);die;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
        
        public function fee_received($studentId){
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;  
            $studentFeePaymentId=$this->input->get('studentFeePaymentId',TRUE);
            $academicYearId=$this->input->get('academicYearId',TRUE);
            $classId=$this->input->get('classId',TRUE);
            $sectionId=$this->input->get('sectionId',TRUE);

            $query='SELECT id,studentFeePaymentId FROM student_fees WHERE studentId='.$studentId.' AND id IN ('.$studentFeePaymentId.')';
            $this->data['arrStudentFeePaymentId']        =$this->student_model->findAll($query);
            //print_r($this->data['arrStudentFeePaymentId']);
            $this->data['studentId']=$studentId;

            $this->data['studentFeePaymentId']=$studentFeePaymentId;
            $this->data['academicYearId']=$academicYearId;
            $this->data['classId']=$classId;
            $this->data['sectionId']=$sectionId;
            $arrMessages[]='Student Fee has been received successfully';$hasError=false;

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function my_exam(){
			$this->data['visible'] = 1;
            $this->data['view_file_path']=$this->uri->segments[1].'/exam_class_listing';
            $this->exam_class_listing($this->userId);
        }

        public function exam_class_listing($studentId){
            $this->load->model('student_model');
			
			
			
             //reterive the records by using the primary key
            $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,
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
            $this->data['studentId']     =$studentId;
            
            $query="SELECT AcedemicYear.name acedemicYearName,Class.name className,ClassSection.name classSectionName
                    ,Exam.classId,Exam.sectionId,Exam.academicYearId
                    FROM exam_student_map ExamStudentMap 
                    INNER JOIN exams Exam ON Exam.id=ExamStudentMap.examId AND ExamStudentMap.present IN (0,1) AND ExamStudentMap.studentId=".$studentId."
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Exam.academicYearId
                    INNER JOIN classes Class ON Class.id=Exam.classId
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Exam.sectionId
                    GROUP BY AcedemicYear.id,Class.id,ClassSection.id
                    ";

            $this->data['data_records']     =$this->common_model->findAll($query);
            
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function my_exam_class_marks_listing($acedamicYearId, $classId, $sectionId){

            $this->data['view_file_path']=$this->uri->segments[1].'/exam_class_marks_listing';
            $this->exam_class_marks_listing($this->userId, $acedamicYearId, $classId, $sectionId);
        }
        public function my_report_card($acedamicYearId , $classId, $sectionId){
            $this->report_card($this->userId , $acedamicYearId , $classId, $sectionId);
        }

        public function exam_class_marks_listing($studentId, $acedamicYearId, $classId, $sectionId){
			
		
            $this->data['arrCss'][]   =   'css/report_card';
            $this->_set_report_card_data(array('studentId'=>$studentId,'acedamicYearId'=>$acedamicYearId,'classId'=>$classId,'sectionId'=>$sectionId,'isReportCard'=>0,'isClassMarkSheet'=>1));
            
            //echo '<pre>';print_r($this->data['data_records']);die;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

        }

        public function report_card($studentId , $acedamicYearId , $classId, $sectionId){
			$this->data['arrCss'][]   =   'css/report_card';
            
            $this->_set_report_card_data(array('studentId'=>$studentId,'acedamicYearId'=>$acedamicYearId,'classId'=>$classId,'sectionId'=>$sectionId,'isReportCard'=>1));
            $this->load->view($this->uri->segments[1].'/exam_class_marks_listing',$this->data);

        }

        private function _set_report_card_data($arrData){
            $studentId      =   $arrData['studentId'];
            $acedamicYearId =   $arrData['acedamicYearId'];
            $classId        =   $arrData['classId'];
            $sectionId      =   $arrData['sectionId'];
            $isReportCard   =   $arrData['isReportCard'];
			
	
            $isClassMarkSheet=isset($arrData['isClassMarkSheet'])?$arrData['isClassMarkSheet']:'0';


            $this->load->model('student_model');
            
             //reterive the records by using the primary key
            $query="SELECT Student.*,Class.name className,ClassSection.name classSectionName ,
            StudentDetail.fatherFirstName,StudentDetail.fatherMiddleName,StudentDetail.fatherLastName,StudentDetail.dateOfBirth,
            StudentDetail.motherFirstName,StudentDetail.motherMiddleName,StudentDetail.motherLastName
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
            $this->data['studentId']     =$studentId;
            $this->data['isReportCard']     =$isReportCard;
            $this->data['acedamicYearId']     =$acedamicYearId;
            $this->data['classId']     =$classId;
            $this->data['sectionId']     =$sectionId;
            if($isReportCard==1){
                $query="SELECT AcedemicYear.name acedemicYearName,AcedemicYear.startDate acedemicYearStartDate,Class.name className,ClassSection.name classSectionName
                    ,Exam.name examName ,Exam.reportCardName, Exam.excludeInTotalMarks ,Exam.examType,Exam.examDate,Exam.examMarks,Exam.passingMarks,ExamStudentMap.present,ExamStudentMap.obtainedMarks,
                    Subject.name subjectName,ExamInterval.examIntervalName,Exam.examIntervalId,Exam.reportCardMarks,Exam.reportCardObtainedMarksRounding,
                    Exam.subjectId,Subject.name subjectName,ExamPart.name examPartName,ExamSkills.name examSkillsName,
                ExamAssessment.name examAssesmentName,Exam.examPartId,Exam.examSkillsId,Exam.examAssessmentId
                    FROM exam_student_map ExamStudentMap 
                    INNER JOIN exams Exam ON Exam.id=ExamStudentMap.examId AND ExamStudentMap.present IN (0,1) AND ExamStudentMap.studentId=".$studentId."
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Exam.academicYearId AND AcedemicYear.id=".$acedamicYearId."
                    INNER JOIN classes Class ON Class.id=Exam.classId AND Class.id=".$classId."
                    INNER JOIN subjects Subject ON Subject.id=Exam.subjectId
                    INNER JOIN exam_intervals ExamInterval ON ExamInterval.id=Exam.examIntervalId AND ExamInterval.useInReportCard='1' and ExamInterval.isActive='1'
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Exam.sectionId AND ClassSection.id=".$sectionId."
                    LEFT JOIN exam_part ExamPart ON ExamPart.id=Exam.examPartId
                    LEFT JOIN exam_skills ExamSkills ON ExamSkills.id=Exam.examSkillsId
                    LEFT JOIN exam_assessment ExamAssessment ON ExamAssessment.id=Exam.examAssessmentId
                    ORDER BY ExamInterval.flow ASC,ExamAssessment.flow ASC,Subject.flow ASC,Exam.flow ASC
                    ";//Exam.examDate ASC as chem ii before i and practical order need to manage
            }else{
                $query="SELECT AcedemicYear.name acedemicYearName,AcedemicYear.startDate acedemicYearStartDate,Class.name className,ClassSection.name classSectionName
                    ,Exam.name examName,Exam.excludeInTotalMarks ,Exam.reportCardName,Exam.examType,Exam.examDate,Exam.examMarks,Exam.passingMarks,ExamStudentMap.present,ExamStudentMap.obtainedMarks,
                    Subject.name subjectName,ExamInterval.examIntervalName,Exam.examIntervalId,
                    Exam.subjectId,Subject.name subjectName,ExamPart.name examPartName,ExamSkills.name examSkillsName,
                ExamAssessment.name examAssesmentName,Exam.examPartId,Exam.examSkillsId,Exam.examAssessmentId
                    FROM exam_student_map ExamStudentMap 
                    INNER JOIN exams Exam ON Exam.id=ExamStudentMap.examId AND ExamStudentMap.present IN (0,1) AND ExamStudentMap.studentId=".$studentId."
                    INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=Exam.academicYearId AND AcedemicYear.id=".$acedamicYearId."
                    INNER JOIN classes Class ON Class.id=Exam.classId AND Class.id=".$classId."
                    INNER JOIN subjects Subject ON Subject.id=Exam.subjectId
                    INNER JOIN exam_intervals ExamInterval ON ExamInterval.id=Exam.examIntervalId AND ExamInterval.useInClassMarkSheet='1'
                    INNER JOIN class_sections ClassSection ON ClassSection.id=Exam.sectionId AND ClassSection.id=".$sectionId."
                    LEFT JOIN exam_part ExamPart ON ExamPart.id=Exam.examPartId
                    LEFT JOIN exam_skills ExamSkills ON ExamSkills.id=Exam.examSkillsId
                    LEFT JOIN exam_assessment ExamAssessment ON ExamAssessment.id=Exam.examAssessmentId
                    ORDER BY ExamInterval.flow ASC, ExamAssessment.flow ASC, Subject.flow ASC, Exam.flow ASC
                    ";
            }
            

            $this->data['data_records']     =$this->common_model->findAll($query);

            $this->_set_report_card_unique_data();

            $this->set_report_attendance_data(array('classId'=>$this->data['classId'],'sectionId'=>$this->data['sectionId'],'reportStartDate'=>$this->data['reportStartDate'],'reportEndDate'=>$this->data['reportEndDate'],'studentId'=>$studentId));

            $this->data['studentId']     =$studentId;

            $this->load->helper('date');
        }

        private function set_report_attendance_data($arrOptions){
            $reportStartDate    =   date('Y-m-d',strtotime($arrOptions['reportStartDate']));
            $reportEndDate = date('Y-m-d',strtotime($arrOptions['reportEndDate']));
            $studentId = $arrOptions['studentId'];
            $sectionId = $arrOptions['sectionId'];
            $classId = $arrOptions['classId'];


            $query='SELECT SUM(IF(AttendanceStudent.status=\'1\',1,0)) totalPresent,
            SUM(IF(AttendanceStudent.status=\'0\',1,0)) totalAbsent FROM attendance_student AttendanceStudent 
            WHERE AttendanceStudent.studentId='.$studentId.' AND AttendanceStudent.status>=0
            AND (AttendanceStudent.attendanceDate BETWEEN \''.$reportStartDate.'\' AND \''.$reportEndDate.'\')
            ';
            $arrAttendanceData=$this->common_model->get_row_record($query);

            //get total working days for particuler class
            $query='SELECT count(DISTINCT AttendanceStudent.attendanceDate) totalClassDays FROM attendance_student AttendanceStudent 
            WHERE AttendanceStudent.classId='.$classId.' AND AttendanceStudent.sectionId='.$sectionId.'  AND AttendanceStudent.status>=0 AND (AttendanceStudent.attendanceDate BETWEEN \''.$reportStartDate.'\' AND \''.$reportEndDate.'\')
            '; 
            $arrAttendanceTotalClassData=$this->common_model->get_row_record($query);
            
            $this->data['arrAttendanceData']     =$arrAttendanceData;
            $this->data['arrAttendanceTotalClassData']     =$arrAttendanceTotalClassData;
        }

        private function _set_report_card_unique_data(){

            if(count($this->data['data_records'])){

                $arrSelectedExamInterval    =   array();
                $printDiv=0;
                if($this->input->get('generate',TRUE) && $this->input->get('examInterval',TRUE))
                {
                    $arrSelectedExamInterval    =   $this->input->get('examInterval',TRUE);
                    $this->data['arrSelectedExamInterval'] =   $arrSelectedExamInterval;
                }else if($this->input->get('printInput',TRUE))
                {
                    $printDiv=$this->input->get('printInput',TRUE);
                    $arrSelectedExamInterval    =   $this->input->get('examInterval',TRUE);
                    $this->data['arrSelectedExamInterval'] =   $arrSelectedExamInterval;
                }

                $arrExamPart=$arrExamAssessment=$arrExamSkills=$arrExamInterval= array();
                $arrExamSubjects    =   array();
                $arrExamIntervalSubject =   array();
                $reportStartDate=$reportEndDate='';//for compute attendance
                $arrExamData=array();
                //echo '<pre>';print_r($this->data['data_records']);die;
                for($i=0; $i<count($this->data['data_records']);$i++){
                    $arrExamInterval[$this->data['data_records'][$i]['examIntervalId']]  =   $this->data['data_records'][$i]['examIntervalName'];
                    $arrExamSubjects[$this->data['data_records'][$i]['subjectId']]  =   $this->data['data_records'][$i]['subjectName'];
                    
                    $arrExamPart[$this->data['data_records'][$i]['examPartId']]  =   $this->data['data_records'][$i]['examPartName'];
                    if(!empty($this->data['data_records'][$i]['examAssessmentId']))
                        $arrExamAssessment[$this->data['data_records'][$i]['examAssessmentId']]  =   $this->data['data_records'][$i]['examAssesmentName'];
                    
                    $arrExamSkills[$this->data['data_records'][$i]['examSkillsId']]  =   $this->data['data_records'][$i]['examSkillsName'];
                    
                    $key    =   $this->data['data_records'][$i]['examIntervalId'].'-'.$this->data['data_records'][$i]['subjectId'];
                    $arrExamIntervalSubject[$key][]  =   $this->data['data_records'][$i];

                    $examPartId=$this->data['data_records'][$i]['examPartId'];
                    $examAssessmentId=$this->data['data_records'][$i]['examAssessmentId'];
                    $examIntervalId=$this->data['data_records'][$i]['examIntervalId'];
                    $subjectId=$this->data['data_records'][$i]['subjectId'];
                    $examSkillsId=$this->data['data_records'][$i]['examSkillsId'];
                    $arrExamData[$examPartId][$examIntervalId][$examAssessmentId][$examSkillsId][$subjectId][]=$this->data['data_records'][$i];
                    if(empty($arrSelectedExamInterval) || in_array($this->data['data_records'][$i]['examIntervalId'],$arrSelectedExamInterval)){
                        if(empty($reportEndDate) || strtotime($reportEndDate)<strtotime($this->data['data_records'][$i]['examDate'])){
                            $reportEndDate    =   $this->data['data_records'][$i]['examDate'];
                        }
                    }
                    

                    if(empty($reportStartDate)){
                        $reportStartDate    =   $this->data['data_records'][$i]['acedemicYearStartDate'];
                    }
                }

                $this->data['arrExamInterval']              =   $arrExamInterval;
                $this->data['arrExamPart']              =   $arrExamPart;
                $this->data['arrExamAssessment']              =   $arrExamAssessment;
                $this->data['arrExamSkills']              =   $arrExamSkills;
                $this->data['arrExamData']              =   $arrExamData;

                $this->data['examClassName']              =   $this->data['data_records'][0]['className'];
                $this->data['examClassSectionName']              =   $this->data['data_records'][0]['classSectionName'];
                $this->data['examAcedemicYearName']              =   $this->data['data_records'][0]['acedemicYearName'];
                $this->data['arrExamInterval']              =   $arrExamInterval;
                $this->data['arrExamSubjects']              =   $arrExamSubjects;
                $this->data['arrExamIntervalSubject']       =   $arrExamIntervalSubject;
                $this->data['reportStartDate']              =   $reportStartDate;
                $this->data['reportEndDate']                =   $reportEndDate;
                $this->data['printDiv']                     =   $printDiv;
                $this->data['arrSelectedExamInterval']      =   $arrSelectedExamInterval;
                //echo '<pre>'.$reportEndDate;print_r($arrExamIntervalSubject);die;
                unset($arrExamInterval);
                unset($this->data['data_records']);
            }
        }

        public function class_fees_def(){
            $classId=0;
			$sectionId=0;
			$academicYearId=0;
			$feeHeadId=0;
			$printInput=0;

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
			$feeHeadCondition='';
			
			$acedemicYearQuery='(NOW() BETWEEN AcedemicYear.startDate AND AcedemicYear.endDate)';
			$this->data['fee_types'] = $this->common_model->findAll('SELECT a.* FROM fee_types a INNER JOIN acedemic_years AcedemicYear ON AcedemicYear.id=a.academicYearId where  '.$acedemicYearQuery.'');
			
			if($this->input->get('search',TRUE))
			{
				if($this->input->get('filters',TRUE))
				{
					$arrFilterSelected  =   $this->input->get('filters',TRUE);
					$arrConditions  =   array();
					if(!empty($arrFilterSelected['class'])){
						$classId    =   $arrFilterSelected['class'];
					}
					$academicYearId    =   $this->session->userdata['academic_year'];
					
					 if(!empty($arrFilterSelected['month'])){
						$month_id = $arrFilterSelected['month'];
						
						$month_id_db = $this->common_model->findAll('select * from month where id = "'.$month_id .'"');
				
						$month = $month_id_db[0]['name'];
					}
				}
				
				$months = array('APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER', 'JANUARY', 'FEBRUARY', 'MARCH');
		
				$cond = array();
				$where = array(
					"a.isActive = '1'",
					"a.tcGenerated != '1'",
					"a.academicYearId = '$academicYearId'",
				);
				  
				if ($classId != '') {
					$where[] = "a.classId='$classId'";
				}
				$where = "where " . implode(' and ', $where);
					
				$inv = array();
				$month_head = array();
				$separate_head = array();
				$separate_month = array();
				$inv_month = array();
				$month_head_temp = array();
				$month_array = array();
				$transport = array();
				foreach($months as $v) 
				{
					$m1[] = "'". $v ."'";
					for($i=1; $i<=15; $i++)	
					{
						$m = strtolower(date('M', strtotime("2018-$v-01")));
						$m_id = strtolower(date('n', strtotime("2018-$v-01")));
						$inv[] = "e.head".$i . "_$m";
						$month_head_temp[$i][] = "e.head$i" . "_$m";
					}
					$inv_month[] = strtolower($v);
					$transport[] = "tp_".$m;
					if ($v == $month) {
						break;
					}
					
				}
			
				
				foreach ($month_head_temp as $k => $v) 
				{
					$month_array[] = $k;
					$month_head[$k] = array();
					if($k =='dec')
					{
						$month_head[$k] = implode('+', $month_head_temp[$k]) . " as head$k".'1';
					}
					else
					{
						$month_head[$k] = implode('+', $month_head_temp[$k]) . " as head$k";
					}
				}

				$month_head = implode(',', $month_head);
				$m1 = "(". implode(",", $m1) .")";
				$inv = implode("+", $inv) . " as inv";
				$transport = implode("+", $transport) . " as transport";

				$paid = array('ifnull(sum(b.transport),0) as ptransport');

				$separate_paid=array();
				for($i=1; $i<=15; $i++)	
				{
					$paid[] = "ifnull(sum(b.head".$i."),0) as phead".$i;
				}
				$paid = implode(",", $paid);
					
				$fee_fields = "$inv, $paid , $month_head, $transport";
				
				$sql = "select a.srID, a.firstName, c.name as class, d.name as sec, $fee_fields from students a 
				left join student_fees as b on a.id = b.student_id and a.academicYearId = b.academicYearId and b.cancelled!='YES' and type ='FEE' and b.month in $m1  
				inner join classes c on c.id = a.classid 
				inner join class_sections d on d.id = a.sectionId 

				inner join student_fee_details e on e.student_id = a.id 

				$where  group by a.srID order by c.id asc, a.id asc";
				
				
				$this->data['arrData'] = $this->common_model->findAll($sql);

			}

            $arrFilters =   array();
			
			$arrSelectOptions = $this->common_model->findAll('select * from month');
			
			$arrSelectOptions = $this->selected_input_options('month',$arrSelectOptions);
			
			$selValue = html_escape(!empty($arrFilterSelected['month'])?$arrFilterSelected['month']:'');
			
			$arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions = $this->common_model->findAll('SELECT class.id id, class.name `name`FROM classes class ORDER BY class.flow asc');
			
            $arrSelectOptions = $this->selected_input_options('Class',$arrSelectOptions);
			
            $selValue = html_escape(!empty($arrFilterSelected['class'])?$arrFilterSelected['class']:'');
			
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[class]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $this->data['arrFilters'] = $arrFilters;
            $this->data['feeHeadId'] = $feeHeadId;
            $this->data['printInput'] = $printInput;
            $this->data['academicYearId'] = $this->session->userdata['academic_year'];
            $this->data['arrAdmissionYearFeeType']  =   unserialize(ADMISSION_YEAR_FEE_TYPE);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		   public function class_fees(){
            $classId=0;
			$sectionId=0;
			$academicYearId=0;
			$feeHeadId=0;
			$printInput=0;

            $arrFilterSelected  =   array();
            $varWhereClause =   '';
			$feeHeadCondition='';

			
			if($this->input->get('search',TRUE))
			{
				if($this->input->get('filters',TRUE))
				{
					$arrFilterSelected  =   $this->input->get('filters',TRUE);
					$arrConditions  =   array();
					if(!empty($arrFilterSelected['class'])){
						$classId    =   $arrFilterSelected['class'];
					}
					$academicYearId    =   $this->session->userdata['academic_year'];
					
					 if(!empty($arrFilterSelected['month'])){
						$month_id = $arrFilterSelected['month'];
						
						$month_id_db = $this->common_model->findAll('select * from month where id = "'.$month_id .'"');
				
						$month = $month_id_db[0]['name'];
					}
				}
				
				$months = array('APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER', 'JANUARY', 'FEBRUARY', 'MARCH');
		
				$cond = array();
				$where = array(
					"a.isActive = '1'",
					"a.tcGenerated != '1'",
					"a.academicYearId = '$academicYearId'",
				);
				  
				if ($classId != '') {
					$where[] = "a.classId='$classId'";
				}
				$where = "where " . implode(' and ', $where);
					
				$inv = array();
				$separate_head = array();
				$separate_month = array();
				$inv_month = array();
			
				foreach($months as $v) 
				{
					$m1[] = "'". $v ."'";
					for($i=1; $i<=15; $i++)	
					{
						$m = strtolower(date('M', strtotime("2018-$v-01")));
						$m_id = strtolower(date('n', strtotime("2018-$v-01")));
						$inv[] = "e.head".$i . "_$m";
					}
					$inv[] = "e.tp_".$m;
					$inv_month[] = strtolower($v);
					if ($v == $month) {
						break;
					}
				}
					
				$m1 = "(". implode(",", $m1) .")";
				$inv = implode("+", $inv) . " as inv";

				$paid = array();
				$paid = array('ifnull(sum(b.transport),0)');
				$separate_paid=array();
				for($i=1; $i<=15; $i++)	
				{
					$paid[] = "ifnull(sum(b.head".$i."),0)";
				}
				$paid = implode("+", $paid) . " as paid";
					
				$fee_fields = "$inv, $paid";
				
				$sql = "select a.srID, a.firstName, c.name as class, d.name as sec, $fee_fields from students a 
				left join student_fees as b on a.id = b.student_id and a.academicYearId = b.academicYearId and b.cancelled!='YES' and type='FEE' and b.month in $m1  
				inner join classes c on c.id = a.classid 
				inner join class_sections d on d.id = a.sectionId 
				inner join student_fee_details e on e.student_id = a.id 
				$where  group by a.srID order by c.id asc, a.id asc";
			
				
				
				$this->data['arrData'] = $this->common_model->findAll($sql);

			}

            $arrFilters =   array();
			
			$arrSelectOptions = $this->common_model->findAll('select * from month');
			
			$arrSelectOptions = $this->selected_input_options('month',$arrSelectOptions);
			
			$selValue = html_escape(!empty($arrFilterSelected['month'])?$arrFilterSelected['month']:'');
			
			$arrFilters[]  =   array('title'=>'Month','type'=>'dropdown','options'=>array('name'=>'filters[month]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

            $arrSelectOptions = $this->common_model->findAll('SELECT class.id id, class.name `name`FROM classes class ORDER BY class.flow asc');
			
            $arrSelectOptions = $this->selected_input_options('Class',$arrSelectOptions);
			
            $selValue = html_escape(!empty($arrFilterSelected['class'])?$arrFilterSelected['class']:'');
			
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[class]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));

				
            $this->data['arrFilters'] = $arrFilters;
            $this->data['feeHeadId'] = $feeHeadId;
            $this->data['printInput'] = $printInput;
            $this->data['academicYearId'] = $this->session->userdata['academic_year'];
            $this->data['arrAdmissionYearFeeType']  =   unserialize(ADMISSION_YEAR_FEE_TYPE);
            
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }



        public function promote_class_student(){
            $arrFilterSelected  =   array();
            $varWhereClause =   '';
            $arrMessages=array();      
            $hasError=true; 
           
            if($this->input->post('submit',TRUE)){
                   
                $promotedClassSectionId = $this->input->post('promotedClassSectionId',TRUE);
                $promotedAcademicYearId = $this->input->post('promotedAcademicYearId',TRUE);
                

                $arrStudentId = $this->input->post('recordId',TRUE);
                
                if(!empty($arrStudentId) && !empty($promotedClassSectionId) && !empty($promotedAcademicYearId)){
                    $arrClassSection = explode('-',$promotedClassSectionId);
                    $classId = $arrClassSection[0];
                    $sectionId = $arrClassSection[1];

                    $this->load->model('student_model');
                    for($i=0; $i<count($arrStudentId); $i++){
                        $studentId  =   $arrStudentId[$i];
                        $arrData['classId'] =   $classId;
                        $arrData['sectionId'] =   $sectionId;
                        $arrData['academicYearId'] =   $promotedAcademicYearId;
                    
                    
                        $this->student_model->update('students',$arrData, array('id'=>$studentId));
                    }
                    $hasError=false; 
                    $arrMessages[]     =$this->lang->line('studentPromoted');

                }else{
                    if(empty($promotedAcademicYearId))
                        $arrMessages[]     ='Please select promoted academic year';
                    if(empty($promotedClassSectionId))
                        $arrMessages[]     ='Please select promoted class';
                    if(empty($arrStudentId))
                        $arrMessages[]     ='Please select student';
                }

            }

            if($this->input->get('filters',TRUE)){                


                $arrFilterSelected  =   $this->input->get('filters',TRUE);
                $arrConditions  =   array();
                if(!empty($arrFilterSelected['academicYearId'])){
                    $arrConditions[]    =   'Student.academicYearId='.$arrFilterSelected['academicYearId'];
                }
                if(!empty($arrFilterSelected['classSectionId'])){
                    $arrClassSection=explode('-',$arrFilterSelected['classSectionId']);
                    $arrConditions[]    =   'Student.classId='.$arrClassSection[0];
                    $arrConditions[]    =   'Student.sectionId='.$arrClassSection[1];
                }

                if(!empty($arrFilterSelected['firstName']))
                    $arrConditions[]    =   'Student.firstName LIKE \'%'.$arrFilterSelected['firstName'].'%\'';

                if(count($arrConditions)){
                    $varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);

                    $query="SELECT Student.*,IF(Student.gender='F','D/O','S/O') guardianPrefix,Class.name className,ClassSection.name classSectionName,StudentDetail.fatherFirstName,
                    StudentDetail.fatherMiddleName,StudentDetail.fatherLastName FROM students Student INNER JOIN classes Class ON Class.id=Student.classId
                        INNER JOIN class_sections ClassSection ON ClassSection.id=Student.sectionId
                        LEFT JOIN student_details StudentDetail ON Student.id=StudentDetail.studentId
                        ".$varWhereClause ."
                    ";
                    $this->data['arrResult']=$this->common_model->get_rows_record($query);
                }


                    
            }

            
           

            $arrFilters =   array();

            $arrSelectOptions     =$this->common_model->findAll('SELECT * FROM acedemic_years where isActive=\'1\'');
            $this->data['academicYears']   =   $arrSelectOptions;
            $arrSelectOptions           =   $this->selected_input_options('Academic Year',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['academicYearId'])?$arrFilterSelected['academicYearId']:'');
            $arrFilters[]  =   array('title'=>'Academic Year','type'=>'dropdown','options'=>array('name'=>'filters[academicYearId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
                

            $arrSelectOptions     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\'  INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $this->data['classSection']   =   $arrSelectOptions;
            $arrSelectOptions           =   $this->selected_input_options('Class',$arrSelectOptions);
            $selValue = html_escape(!empty($arrFilterSelected['classSectionId'])?$arrFilterSelected['classSectionId']:'');
            $arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[classSectionId]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
            //print_r($arrSelectOptions);die;
            $selValue = html_escape(!empty($arrFilterSelected['firstName'])?$arrFilterSelected['firstName']:'');
            $arrFilters[]  =   array('title'=>'First Name','type'=>'input','options'=>array('name'=>'filters[firstName]','value'=>$selValue));
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        public function view_parent_child($id){
            $this->validate_parent_child($id);
            $this->data['view_file_path']=$this->uri->segments[1].'/view'; 
            $this->view($id);
        }

        public function parent_child_fees($id){
            $this->validate_parent_child($id);
            $this->data['view_file_path']=$this->uri->segments[1].'/listing_fee';
            $this->listing_fee($this->userId);
        }

        public function parent_child_exam_listing($id){
            $this->validate_parent_child($id);
            $this->data['view_file_path']=$this->uri->segments[1].'/exam_class_listing';
            $this->exam_class_listing($id);
        }

        public function parent_child_class_marks($studentId, $acedamicYearId, $classId, $sectionId){
            $this->validate_parent_child($studentId);
            $this->data['view_file_path']=$this->uri->segments[1].'/exam_class_marks_listing';
            $this->exam_class_marks_listing($studentId, $acedamicYearId, $classId, $sectionId);
        }

        public function parent_child_report_card($studentId, $acedamicYearId, $classId, $sectionId){
            $this->validate_parent_child($studentId);
            $this->report_card($studentId , $acedamicYearId , $classId, $sectionId);
        }

        private function get_student_house_names(){
            $query='SELECT * FROM student_house';
            $arrData=$this->common_model->findAll($query);
            $arrHouses=array();
            for($i=0; $i<count($arrData); $i++){
                $arrHouses[strtolower($arrData[$i]['name'])]=$arrData[$i]['id'];
            }
            return $arrHouses;
        }

        public function upload(){
            $classId=0;
			$sectionId=0;
			$academicYearId=0;
            $arrMessages=array();
            $hasError=true;
            if($this->input->post('submit',TRUE))
            {
                    $this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
                    $this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
                    if ($this->form_validation->run() != FALSE)
                    {
                        $arrClassSectionId     =   explode('-',$this->input->post('classSectionId',TRUE));
                        $academicYearId     =   $this->input->post('academicYearId',TRUE);
                        
                        $classId    =   $arrClassSectionId[0];
                        $sectionId  =   $arrClassSectionId[1];

                        $config['upload_path'] = './public/upload_student/';
                        $config['allowed_types'] = 'text/plain|text/csv|csv';
                        $config['max_size'] = '20';
                        $config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'student_'.$this->userId.'_'.$academicYearId.'_'.$classId.'_'.$sectionId.time();
                        $this->load->library('upload', $config);
                        $arrErrors=array();
                        if (!$this->upload->do_upload('studentCsvFile')){
                            //echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
                            $arrErrors[]    =   $this->upload->display_errors();
                            //$this->data['message']=implode(',', $arrErrors);
                            $arrMessages=$arrErrors;
                        }else{

                            $arrHouses=$this->get_student_house_names();
                            //print_r($arrHouses);
                            $arrStudentValidEntity = array('admission no', 'name','father name','mother name','email','gender','mobile number','date of birth','marital status','email','date of joining','address line1','address line2','house','bus route','bus stop','admission no','alternate no','blood group','height','weight');
                            $arrStudentValidEntityIndex=array();

                            $fileWithPath=$this->upload->upload_path.$this->upload->file_name;
                            $row = 0; 
							$dateColumnIndex=5;
                            $arrStudentData  =   array();
                            if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
                                while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
                                    $num = count($data);
                                    // echo '<pre>';print_r($data);
                                    // echo "<p> $num fields in line $row: <br /></p>\n";
                                    if($row==0)
									{
                                        for ($c=0; $c < $num; $c++) {
                                            if(in_array(strtolower($data[$c]),$arrStudentValidEntity))
											{
                                                $entityIndex=array_search(strtolower(trim($data[$c])), $arrStudentValidEntity);
                                                $arrStudentValidEntityIndex[$c]=$entityIndex;
                                            }
                                        }
                                    }else{
                                        $arrCurrentStudentDetails=array('student'=>array(),'studentDetail'=>array());
                                        for ($c=0; $c < $num; $c++) 
										{
                                            if(isset($arrStudentValidEntityIndex[$c]))
											{
												$entityIndex=$arrStudentValidEntityIndex[$c];
												$entityName=$arrStudentValidEntity[$entityIndex];
												$entitValue=trim($data[$c]);
												if(!empty($entitValue))
												{
													$arrDbValues=$this->_get_entity_db_map_values($entityName, $data[$c], $arrHouses);
													if(!empty($arrDbValues['student']))
													{
														$arrCurrentStudentDetails['student']=array_merge($arrCurrentStudentDetails['student'],$arrDbValues['student']);
													}
													else if(!empty($arrDbValues['studentDetail']))
													{
														$arrCurrentStudentDetails['studentDetail']=array_merge($arrCurrentStudentDetails['studentDetail'],$arrDbValues['studentDetail']);
													}
												}
                                            }
                                        }
                                        if(!empty($arrCurrentStudentDetails['student'])){
                                            $arrCurrentStudentDetails['student']['username']='';
											$arrCurrentStudentDetails['student']['new_old']='new';
                                            $arrCurrentStudentDetails['student']['classId']=$classId;
                                            $arrCurrentStudentDetails['student']['sectionId']=$sectionId;
                                            $arrCurrentStudentDetails['student']['academicYearId']=$academicYearId;
                                            $arrStudentData[]=$arrCurrentStudentDetails;
                                        }
                                    }
                                    $row++;
                                }
                            }
                       //    echo '<pre>';print_r($arrStudentData);die;
                            if(!empty($arrStudentData)){
                                $this->_save_uploaded_student_data($arrStudentData);
                                $arrMessages[] = $this->lang->line('studentUploaded');$hasError=false;
                            }
                            
                        }
                    }else{
                        $arrMessages=$this->form_validation->error_array();
                    }
            }

          
            $this->data['classSection']     =$this->common_model->findAll('SELECT CONCAT(Class.name,\'-\',ClassSection.name) `name`, CONCAT(Class.id,\'-\',ClassSection.id) id FROM classes Class INNER JOIN class_section_map ClassSectionMap ON ClassSectionMap.classId=Class.id AND Class.isActive=\'1\' INNER JOIN class_sections ClassSection ON ClassSectionMap.sectionId=ClassSection.id AND ClassSection.isActive=\'1\' ORDER BY Class.flow,ClassSection.flow');
            $this->data['acedemicYears']        =$this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['selClassSection']   =   $classId.'-'.$sectionId;
            $this->data['selAcademicYearId']   =   $academicYearId;

            

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));  
        }

        private function _save_uploaded_student_data($arrStudentData){
            $this->load->model('student_model');
            $arrDefaultAddress=unserialize(DEFAULT_ADDRESS_STUDENT);
            for($i=0;$i<count($arrStudentData); $i++)
			{
                $arrStudentData[$i]['student']['registrationNo'] =   $this->student_model->get_registration_no($arrStudentData[$i]['student']['classId']);
                $studentId=$this->student_model->insert('students',$arrStudentData[$i]['student'], 1);
                if(!empty($arrStudentData[$i]['studentDetail']))
				{
                    $arrStudentData[$i]['studentDetail']['studentId']=$studentId;

                    $arrStudentData[$i]['studentDetail']['permanentAddressCountryId'] = $arrDefaultAddress['countryId'];
                    $arrStudentData[$i]['studentDetail']['permanentAddressStateId'] =  $arrDefaultAddress['stateId'];
                    $arrStudentData[$i]['studentDetail']['permanentAddressDistrictId'] = $arrDefaultAddress['cityId'];
                    $arrStudentData[$i]['studentDetail']['caSaPa'] =   '1';
                    

                    $this->student_model->insert('student_details',$arrStudentData[$i]['studentDetail'], 1);
                }                
            }
        }

        private function _get_entity_db_map_values($entityName, $entityValue, $arrHouses){
                $arrStudentEntityData=array();
				$arrStudentEntityDetailData=array();
                if($entityName=='name'){
                    $arrData=explode(' ',trim($entityValue));
                    if(count($arrData)==1){
                        $arrStudentEntityData['firstName']=$arrData[0];
                    }else if(count($arrData)==2){
                        $arrStudentEntityData['firstName']=$arrData[0];
                        $arrStudentEntityData['lastName']=$arrData[1];
                    }else if(count($arrData)==3){
                        $arrStudentEntityData['firstName']=$arrData[0];
                        $arrStudentEntityData['middleName']=$arrData[1];
                        $arrStudentEntityData['lastName']=$arrData[2];
                    }
                }else if($entityName=='father name'){
                    $entityValue=strtolower($entityValue);
                    $entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
                    $entityValue=ucwords($entityValue);
                    $arrData=explode(' ',trim($entityValue));
                    if(count($arrData)==1){
                        $arrStudentEntityDetailData['fatherFirstName']=$arrData[0];
                    }else if(count($arrData)==2){
                        $arrStudentEntityDetailData['fatherFirstName']=$arrData[0];
                        $arrStudentEntityDetailData['fatherLastName']=$arrData[1];
                    }else if(count($arrData)==3){
                        $arrStudentEntityDetailData['fatherFirstName']=$arrData[0];
                        $arrStudentEntityDetailData['fatherMiddleName']=$arrData[1];
                        $arrStudentEntityDetailData['fatherLastName']=$arrData[2];
                    }
                }else if($entityName=='mother name'){
                    $entityValue=strtolower($entityValue);
                    $entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
                    $entityValue=ucwords($entityValue);
                    $arrData=explode(' ',trim($entityValue));

                    if(count($arrData)==1){
                        $arrStudentEntityDetailData['motherFirstName']=$arrData[0];
                    }else if(count($arrData)==2){
                        $arrStudentEntityDetailData['motherFirstName']=$arrData[0];
                        $arrStudentEntityDetailData['motherLastName']=$arrData[1];
                    }else if(count($arrData)==3){
                        $arrStudentEntityDetailData['motherFirstName']=$arrData[0];
                        $arrStudentEntityDetailData['motherMiddleName']=$arrData[1];
                        $arrStudentEntityDetailData['motherLastName']=$arrData[2];
                    }
                }else if($entityName=='gender'){
                    if($entityValue=='F' || $entityValue=='f')
                        $arrStudentEntityData['gender']='F';
                    else
                        $arrStudentEntityData['gender']='M';
                }else if($entityName=='mobile number'){
                    $arrMobiles=explode(',', $entityValue);
                    $arrStudentEntityDetailData['mobileNumber']=$arrMobiles[0];
                    if(isset($arrMobiles[1])){
                        $arrStudentEntityDetailData['permanentAddressMobileNumber']=$arrMobiles[1];
                    }
                }else if($entityName=='date of birth'){   
                    $arrDOB=explode('/',$entityValue);
                    if(count($arrDOB)==3){
                        if(strlen($arrDOB[0])==1)
                        $arrDOB[0]='0'.$arrDOB[0];
                        if(strlen($arrDOB[1])==1)
                            $arrDOB[1]='0'.$arrDOB[1];
                        if(strlen($arrDOB[2])==1)
                            $arrDOB[2]='0'.$arrDOB[2];

                        $entityValue=$arrDOB[2].'-'.$arrDOB[0].'-'.$arrDOB[1];                 
                        $arrStudentEntityDetailData['dateOfBirth']=$entityValue;
                    }
                    
                }else if($entityName=='date of joining'){
                    $arrDOB=explode('/',$entityValue);
                    if(strlen($arrDOB[0])==1)
                        $arrDOB[0]='0'.$arrDOB[0];
                    if(strlen($arrDOB[1])==1)
                        $arrDOB[1]='0'.$arrDOB[1];
                    if(strlen($arrDOB[2])==1)
                        $arrDOB[2]='0'.$arrDOB[2];

                    $entityValue=$arrDOB[2].'-'.$arrDOB[0].'-'.$arrDOB[1];
                    $arrStudentEntityDetailData['dateOfJoining']=$entityValue;
                }else if($entityName=='marital status'){
                    $arrStudentEntityDetailData['maritalStatus']=$entityValue;
                }else if($entityName=='email'){
                    $arrStudentEntityData['email']=$entityValue;
                }else if($entityName=='address line1'){
                    $arrStudentEntityDetailData['permanentAddress1']=$entityValue;
                }else if($entityName=='address line2'){
                    $arrStudentEntityDetailData['permanentAddress2']=$entityValue;
                }else if($entityName=='house' && isset($arrHouses[$entityValue])){
                    $arrStudentEntityDetailData['houseId']=$arrHouses[$entityValue];
                }else if($entityName=='bus route'){
                    $arrStudentEntityDetailData['busRoute']=$entityValue;
                }else if($entityName=='bus stop'){
                    $arrStudentEntityDetailData['busStop']=$entityValue;
                }else if($entityName=='alternate no'){
                    $arrStudentEntityDetailData['permanentAddressMobileNumber']=$entityValue;
                }else if($entityName=='admission no'){
                    $arrStudentEntityData['srId']=$entityValue;
                }else if($entityName=='height' || $entityName=='weight'){
                    $arrStudentEntityDetailData[$entityName]=$entityValue;
                }else if($entityName=='blood group'){
                    $arrStudentEntityDetailData['bloodGroup']=$entityValue;
                }

                $arrData=array('student'=>$arrStudentEntityData,'studentDetail'=>$arrStudentEntityDetailData);

                return $arrData;

        }
        

        
        public function update_profile(){
            $arrSessionData=$this->session->userdata($this->sessionName);
            $studentId = $arrSessionData['userId'];
            $this->load->model('student_model');
            $arrMessages=array();
            $hasError=true;

            $query1="SELECT Student.*,CONCAT(Student.classId,'-',Student.sectionId) classSectionId FROM students Student WHERE id=".$studentId;
            $this->data['query1']  =   $query1;
            $this->data['arrRecord1']=$this->student_model->get_row_record($this->data['query1']);

            if(!is_array($this->data['arrRecord1']) || count($this->data['arrRecord1'])==0){
                redirect(SITE_REDIRECT_LOGGED);
            }
            
            $this->data['states']       =$this->common_model->findAll('SELECT * FROM states State WHERE State.countryId=1 AND State.isActive=\'1\' ORDER BY State.name');
            $this->data['houses']       =$this->common_model->findAll('SELECT * FROM student_house');         
            
            $query="SELECT * FROM student_details WHERE studentId=".$studentId;
            
            $this->data['query']  =   $query;
            $this->data['arrRecord']=$this->student_model->get_row_record($this->data['query']);
               //echo"<pre/>"; print_r($this->data['arrRecord1']); die;
            if($this->input->post('submit',TRUE)){
                $arrDefaultAddress  = unserialize(DEFAULT_ADDRESS_STUDENT);
                $arrPersonalDetails = $this->data['arrRecord'];
                $this->data['Data'] = array();
                $this->data['Data']['studentId'] =   $studentId;

                $this->data['Data1']['firstName'] =   $this->input->post('firstName',TRUE);
                $this->data['Data1']['middleName'] =   $this->input->post('middleName',TRUE);
                $this->data['Data1']['lastName'] =   $this->input->post('lastName',TRUE);
                $this->data['Data1']['gender'] =   $this->input->post('gender',TRUE);
                
                $this->data['Data']['fatherFirstName'] =   $this->input->post('fatherFirstName',TRUE);
                $this->data['Data']['fatherMiddleName'] =   $this->input->post('fatherMiddleName',TRUE);
                $this->data['Data']['fatherLastName'] =   $this->input->post('fatherLastName',TRUE);
                $this->data['Data']['motherFirstName'] =   $this->input->post('motherFirstName',TRUE);
                $this->data['Data']['motherMiddleName'] =   $this->input->post('motherMiddleName',TRUE);
                $this->data['Data']['motherLastName'] =   $this->input->post('motherLastName',TRUE);
                $this->data['Data']['mobileNumber'] =   $this->input->post('mobileNumber',TRUE);
                $this->data['Data']['dateOfBirth'] =   $this->input->post('dateOfBirth',TRUE);
              
                $this->data['Data']['maritalStatus'] =   $this->input->post('maritalStatus',TRUE);
                $this->data['Data']['houseId'] =   $this->input->post('houseId',TRUE);
                $this->data['Data']['height'] =   $this->input->post('height',TRUE);
                $this->data['Data']['weight'] =   $this->input->post('weight',TRUE);
                $this->data['Data']['aadharNo']=   $this->input->post('aadharNo',TRUE);
                $this->data['Data']['bloodGroup'] =   $this->input->post('bloodGroup',TRUE);
                
                
                $this->data['Data']['permanentAddress1'] =   $this->input->post('permanentAddress1',TRUE);
                $this->data['Data']['permanentAddress2'] =   $this->input->post('permanentAddress2',TRUE);
                $this->data['Data']['permanentAddressCountryId'] =   $arrDefaultAddress['countryId'];
                $this->data['Data']['permanentAddressStateId'] =   $this->input->post('permanentAddressStateId',TRUE);
                $this->data['Data']['permanentAddressDistrictId'] =   $this->input->post('permanentAddressDistrictId',TRUE);
                $this->data['Data']['permanentAddressOtherDistirct'] =   $this->input->post('permanentAddressOtherDistirct',TRUE);
                $this->data['Data']['permanentAddressCountryCode'] =   $this->input->post('permanentAddressCountryCode',TRUE);
                $this->data['Data']['permanentAddressStdCode'] =   $this->input->post('permanentAddressStdCode',TRUE);
                $this->data['Data']['permanentAddressPhoneNumber'] =   $this->input->post('permanentAddressPhoneNumber',TRUE);
                $this->data['Data']['permanentAddressMobileNumber'] =   $this->input->post('permanentAddressMobileNumber',TRUE);
                
                if(strtolower($this->data['Data']['permanentAddressDistrictId'])=='other')
                    $this->data['Data']['permanentAddressDistrictId']=0;
                else
                    $this->data['Data']['permanentAddressOtherDistirct']='';

                if(empty($this->data['Data']['dateOfBirth'])){
                    unset($this->data['Data']['dateOfBirth']);
                }
               
                $arrPName=array();
                if(!empty($this->data['Data']['fatherFirstName']))
                    $arrPName[]=$this->data['Data']['fatherFirstName'];
                if(!empty($this->data['Data']['fatherMiddleName']))
                    $arrPName[]=$this->data['Data']['fatherMiddleName'];
                if(!empty($this->data['Data']['fatherLastName']))
                    $arrPName[]=$this->data['Data']['fatherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['fatherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }

                $arrPName=array();
                if(!empty($this->data['Data']['motherFirstName']))
                    $arrPName[]=$this->data['Data']['motherFirstName'];
                if(!empty($this->data['Data']['motherMiddleName']))
                    $arrPName[]=$this->data['Data']['motherMiddleName'];
                if(!empty($this->data['Data']['motherLastName']))
                    $arrPName[]=$this->data['Data']['motherLastName'];
                if(count($arrPName)){
                    $this->data['Data']['motherName']=ucwords(strtolower(implode(' ', $arrPName)));
                }


                if($this->input->post('caSaPa',TRUE))
                {
                    $this->data['Data']['caSaPa']    =   '1';
                    $this->data['Data']['correspondenceAddress1'] =   '';
                    $this->data['Data']['correspondenceAddress2'] =   '';
                    $this->data['Data']['correspondanceAddressCountryId'] =   0;
                    $this->data['Data']['correspondenceAddressStateId'] =   0;
                    $this->data['Data']['correspondenceAddressDistrictId'] =   0;
                    $this->data['Data']['correspondenceAddressOtherDistirct'] =   '';
                    $this->data['Data']['correspondenceAddressCountryCode'] =   '';
                    $this->data['Data']['correspondenceAddressStdCode'] =   '';
                    $this->data['Data']['correspondenceAddressPhoneNumber'] =   '';
                    $this->data['Data']['correspondenceAddressMobileNumber'] =   '';
                }
                else
                {
                    $this->data['Data']['caSaPa']    =   '0';
                    $this->data['Data']['correspondenceAddress1'] =   $this->input->post('correspondenceAddress1',TRUE);
                    $this->data['Data']['correspondenceAddress2'] =   $this->input->post('correspondenceAddress2',TRUE);
                    $this->data['Data']['correspondanceAddressCountryId'] =   $arrDefaultAddress['countryId'];;
                    $this->data['Data']['correspondenceAddressStateId'] =   $this->input->post('correspondenceAddressStateId',TRUE);
                    $this->data['Data']['correspondenceAddressDistrictId'] =   $this->input->post('correspondenceAddressDistrictId',TRUE);
                    $this->data['Data']['correspondenceAddressOtherDistirct'] =   $this->input->post('correspondenceAddressOtherDistirct',TRUE);
                    $this->data['Data']['correspondenceAddressCountryCode'] =   $this->input->post('correspondenceAddressCountryCode',TRUE);
                    $this->data['Data']['correspondenceAddressStdCode'] =   $this->input->post('correspondenceAddressStdCode',TRUE);
                    $this->data['Data']['correspondenceAddressPhoneNumber'] =   $this->input->post('correspondenceAddressPhoneNumber',TRUE);
                    $this->data['Data']['correspondenceAddressMobileNumber'] =   $this->input->post('correspondenceAddressMobileNumber',TRUE);
                    if(strtolower($this->data['Data']['correspondenceAddressDistrictId'])=='other')
                        $this->data['Data']['correspondenceAddressDistrictId']=0;
                    else
                        $this->data['Data']['correspondenceAddressOtherDistirct']='';
                
                }

                $this->form_validation->set_rules('firstName', 'First Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('gender', 'Gender','required|alpha_numeric|strip_tags');

                $overWriteImage=false;
                if(!empty($_FILES['profilePic']['name'])){
                    $this->form_validation->set_rules('profilePic','Profile Pic','callback_validate_image');
                    $overWriteImage=true;
                }
 
                if ($this->form_validation->run() != FALSE){
                    
                     if($overWriteImage){
                            if(file_exists(FCPATH.'public/site_content/student_images/200X200/'.$this->data['Data1']['profilePic']))
                                unlink(FCPATH.'public/site_content/student_images/200X200/'.$this->data['Data1']['profilePic']);
                            
                            $imageName=STAFF_IMAGE_NAME_PREFIX.$id.$this->data['image_uploaded_data']['file_ext'];

                            $this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
                            $this->data['Data1']['profilePic']=$imageName;
                        }
                      //  pr($this->data['Data']['profilePic']);die;
                        $this->data['Data1']['name']=$this->data['Data1']['firstName'];
                        if(!empty($this->data['Data1']['middleName']))
                            $this->data['Data1']['name'] .=' '.$this->data['Data1']['middleName'];
                        if(!empty($this->data['Data1']['lastName']))
                            $this->data['Data1']['name'] .=' '.$this->data['Data1']['lastName'];
                        
                        $this->data['Data1']['name']=ucwords(strtolower($this->data['Data1']['name']));
                        //echo '<pre>';print_r($this->data['Data']);die;
                        $studentId=$this->student_model->update('students',$this->data['Data1'], array('id'=>$studentId));
                        $this->data['arrRecord1']=$this->data['Data1'];
                        unset($this->data['Data1']);


                        $this->data['arrRecord']=array_merge($this->data['arrRecord'], $this->data['Data']);
                        //$this->data['Data']=$this->data['arrRecord'];
                        if(empty($arrPersonalDetails)){
                            $staffPersonalDetailId=$this->student_model->insert('student_details',$this->data['Data'], 1);
                        }else{
                            $staffPersonalDetailId=$this->student_model->update('student_details',$this->data['Data'], array('id'=>$arrPersonalDetails['id']));
                        }
                        
                        $arrMessages[]     =$this->lang->line('studentDetailUpdated');
                        $hasError=false;

                }else{
                     $arrMessages=$this->form_validation->error_array();

                } 
                    
            }
            $this->load->model('city_model');
            
            $arrStudentDefaultAddress  =   unserialize(DEFAULT_ADDRESS_STUDENT);  
          
            if(empty($this->data['arrRecord']))
                $this->data['arrRecord']['caSaPa'] =   $arrStudentDefaultAddress['caSaPa'];

            if(empty($this->data['arrRecord']['permanentAddress2'])) 
                $this->data['arrRecord']['permanentAddress2'] =   $arrStudentDefaultAddress['addressLine2'];

            if(empty($this->data['arrRecord']['correspondenceAddress2'])) 
                $this->data['arrRecord']['correspondenceAddress2'] =   $arrStudentDefaultAddress['addressLine2'];

            if(!empty($arrStudentDefaultAddress['stateId']))
                $this->data['permanentAddressCity']    =    $this->data['correspondenceAddressCity']    =   $this->city_model->get_cities(1, $arrStudentDefaultAddress['stateId']);
            
            if(isset($this->data['arrRecord']['permanentAddressStateId']) && $this->data['arrRecord']['permanentAddressStateId']>0){
                $this->data['permanentAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['permanentAddressStateId']);
            }else{
                $this->data['arrRecord']['permanentAddressStateId'] =   $arrStudentDefaultAddress['stateId'];
                $this->data['arrRecord']['permanentAddressDistrictId'] =   $arrStudentDefaultAddress['cityId'];
            }
            
            
            if(isset($this->data['arrRecord']['correspondenceAddressStateId']) && $this->data['arrRecord']['correspondenceAddressStateId']>0){
                $this->data['correspondenceAddressCity']=$this->city_model->get_cities(1, $this->data['arrRecord']['correspondenceAddressStateId']);
            }else{
                $this->data['arrRecord']['correspondenceAddressStateId'] =   $arrStudentDefaultAddress['stateId'];
                $this->data['arrRecord']['correspondenceAddressDistrictId'] =   $arrStudentDefaultAddress['cityId'];
            }
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            $this->data['view_file_path']='student/student_profile_details';
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


         public function gate_pass($id){
			$this->load->model('student_model');
			$query   =   'SELECT * FROM student_gate_pass WHERE student_id = "'.$id.'" ';
			$this->data['arrGatePass']    =   $this->student_model->findAll($query);       
			$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
        }
        public function add_gate_pass($id)
        { 
            $this->load->model('student_model');
            $arrMessages=array();      
            $hasError=true;      
			
            if($this->input->post('submit',TRUE))
            {
			
                $this->data['Data']['student_id'] =  $id;
                $this->data['Data']['gardien_name'] =   $this->input->post('gardien_name',TRUE);
                $this->data['Data']['contact_no'] =   $this->input->post('contact_no',TRUE);
                $this->data['Data']['address'] =   $this->input->post('address',TRUE);
                $this->data['Data']['relationship'] =   $this->input->post('relationship',TRUE);
                $this->data['Data']['photo'] =   $this->input->post('pic',TRUE);
                $this->data['Data']['created_by'] =   $this->user_id;    
                if($this->input->post('isActive',TRUE))
                {
                    $this->data['Data']['isActive']    =   '1';
                }
                else
                {
                    $this->data['Data']['isActive']    =   '0';
                }      
			                   
                $this->form_validation->set_rules('gardien_name', 'Gardien Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('contact_no', 'Contact No.','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('pic', 'profilePic','required|alpha_numeric|strip_tags');
             
                if ($this->form_validation->run() != FALSE)
                {
					$hasError=false;
					$Id=$this->student_model->insert('student_gate_pass',$this->data['Data'], 1);						
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }
       
            
	      
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //echo '<pre>';print_r($this->data);die;		
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }



          
}

/* End of file staff.php */
/* Location: ./application/controllers/staff.php */
