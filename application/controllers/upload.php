<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class upload extends MY_Controller {

	/**
	 * Study Material controller.
	 *

	 * So any other public methods not prefixed with an underscore will
	 * map to /book/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Book class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');          
        }

        function class_upload(){
			
			$ins = array();	
			$arrMessages=array();      
			$hasError=true;      
			if($this->input->post('submit',TRUE))
			{
				$config['upload_path'] = './public/uploaded_sample_files/';
				$config['allowed_types'] = 'text/plain|text/csv|csv';
				$config['max_size'] = '20';
				$config['file_name'] = 'classes_'.$this->userId.'_' . time();
				$this->load->library('upload', $config);
				$arrErrors=array();
				if ($this->upload->do_upload('files')){
					$fileWithPath=$this->upload->upload_path.$this->upload->file_name;
                    $row = 0; 
                    $arrUploadData  =   array();
					
					if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
						
						while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
							if($row>0)
							{
								$ins[] = "('', '$data[1]','0','$data[3]','1',NOW(), NOW())";	

							}
							$row++;
						}
						
						$sql1 = "insert into classes (`id`, `name`, `tcName`, `flow`,`isActive`, `created`, `modified`) values " . implode(",", $ins);
				
						$this->common_model->query($sql1);
						
						$count = $this->db->affected_rows();
						$hasError = false;     
						$arrMessages[]     =$this->lang->line('classesuploaded');
					}
				}
			}
			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;

			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		 function fee_head(){
			$ins = array();	
			$arrMessages=array();      
			$hasError=true;      
			if($this->input->post('submit',TRUE))
			{
				$this->form_validation->set_rules('academic_year', 'Academic Name','required|alpha_numeric|strip_tags');
				if ($this->form_validation->run() != FALSE)
				{
					 $aca_year =   $this->input->post('academic_year',TRUE);
					 $config['upload_path'] = './public/uploaded_sample_files/';
				$config['allowed_types'] = 'text/plain|text/csv|csv';
				$config['max_size'] = '20';
				$config['file_name'] = 'fee_head_'.$this->userId.'_' . time();
				$this->load->library('upload', $config);
				$arrErrors=array();
				if ($this->upload->do_upload('files')){
					$fileWithPath=$this->upload->upload_path.$this->upload->file_name;
                    $row = 0; 
                    $arrUploadData  =   array();
					
					if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
						
						while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
							if($row>0)
							{
								$ins[] = "('', '$data[1]', '$data[2]', '$data[3]', '$data[4]', '$data[5]', '$data[6]', '$data[7]', '$data[8]', '$data[9]', '$data[10]', '$data[11]', '$data[12]', '$data[13]', '$data[14]', '$data[15]', 'Transport', '$aca_year', NOW(), NOW())";	
							}
							$row++;
						}
						
						$sql1 = "insert into fee_types (`id`, `head1`, `head2`, `head3`, `head4`, `head5`, `head6`, `head7`, `head8`, `head9`, `head10`, `head11`, `head12`, `head13`, `head14`, `head15`, `transport`, academicYearId, `created`, `modified`) values " . implode(",", $ins);
				
						$this->common_model->query($sql1);
						$hasError = false;     
						$arrMessages[]     =$this->lang->line('feeheaduploaded');
					}
				}
				
				}
				else
				{
					$arrMessages=$this->form_validation->error_array();
				}
			}
			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;
			
			$this->data['academic_year'] = $this->common_model->findAll('SELECT `name`, id FROM acedemic_years WHERE isActive=\'1\'');
		
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		 function fees(){
			$ins = array();	
			$arrMessages=array();      
			$hasError=true;      
			if($this->input->post('submit',TRUE))
			{
			}
			if($this->input->post('sampleFile',TRUE))
			{
				$sessData = $this->session->all_userdata();
				$query="SELECT `head1`, `head2`, `head3`, `head4`, `head5`, `head6`, `head7`, `head8`, `head9`, `head10`, `head11`, `head12`, `head13`, `head14`, `head15` from fee_types where academicYearId = '".$sessData['academic_year']."'";
					
				$arrData=$this->common_model->findAll($query);	
				
				if(!empty($arrData))
				{
					$data_array = array();
					$fileName = "fees_" . date('YmdHis') . ".xls";
					header("Content-Disposition: attachment; filename=\"$fileName\"");
					header("Content-Type: application/vnd.ms-excel");

					$columns = array('heads', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec', 'jan', 'feb', 'mar');

					echo implode("\t", array_values($columns)) . "\r\n";
					for($i=0; $i<count($arrData[0]); $i++)
					{
						unset($data_array);
						$data_array = array();
						if(!empty($arrData[0]['head'.$i]))
						{
							$data_array[] = $arrData[0]['head'.$i];
							
							echo implode("\t", array_values($data_array)) . "\r\n";
							
						}
					}
				
				exit;
              
				}else{
					$this->data['arrMessages'][]='No record found';
				}
				
			}
			
			
			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;
			
			$this->data['academic_year'] = $this->common_model->findAll('SELECT `name`, id FROM acedemic_years WHERE isActive=\'1\'');
		
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		
		public function excel_data()
		{
			
			require_once FCPATH."application/third_party/PHPExcel.php";
             // Load an existing spreadsheet
			$phpExcel = PHPExcel_IOFactory::load('public/upload_student/student_sample_data.xls');			
			$religionData = $this->common_model->findAll('select * from religion_master');
			$colcount='0';
			$classes = $this->common_model->findAll('select * from classes');
			$section = $this->common_model->findAll('select * from class_sections');
			$category = $this->common_model->findAll('select * from category_master');
			$religionData=array_column($religionData,"religion_name");
			$classData=array_column($classes,"name");
			$sectionData=array_column($section,"name");
			$categoryData=array_column($category,"category_name");
			//pr($religionData);die;
			$phpExcel->setActiveSheetIndex(1);						
			$i=1;
				foreach($religionData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('A'.$i,$data);
								 $i++;			
					
				}
				foreach($classData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('B'.$i,$data);
								 $i++;			
				}
				foreach($sectionData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('C'.$i,$data);
								 $i++;			
				}
				foreach($categoryData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('D'.$i,$data);
								 $i++;			
				}

			   ob_clean();
			   header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
			   header("Content-Disposition: attachment; filename=\"school_sample_data.xls\"");
			   $writer = PHPExcel_IOFactory::createWriter($phpExcel, "Excel2007");	
			   $objSheet = $phpExcel->getActiveSheet();
			   $objSheet->protectCells('A1:B1', 'PHP');
			   $objSheet->getStyle('A1:A50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getStyle('B2:B50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getProtection()->setSheet(true);
               //$writer->save('public/upload_student/student_sample_data.xls');

                $phpExcel->setActiveSheetIndex(0);		 			   
			   $writer->save('php://output');
				exit();
				$this->data['arrMessages']=$arrMessages;
				$this->data['hasError']=$hasError;
						   
				//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data)); 
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
        
		public function students()
		{
		    
			$classId=0;
			$sectionId=0;
			$academicYearId=0;
            $arrMessages=array();
            $hasError=true;
		    $this->load->library('excel');   
			$this->form_validation->set_rules('academicYearId', 'Academic Year','required|alpha_numeric|strip_tags');
            //$this->form_validation->set_rules('classSectionId', 'Class','required|alpha_numeric|strip_tags');
			if ( $this->input->post('submit') == TRUE)
			{
				
				//$arrClassSectionId     =   explode('-',$this->input->post('classSectionId',TRUE));
				 $academicYearId     =   $this->input->post('academicYearId',TRUE);			
				//$classId    =   $arrClassSectionId[0];
				//$sectionId  =   $arrClassSectionId[1];
				$path ='public/upload_student/';
				$config['upload_path'] = 'public/upload_student/';
				
				$config['allowed_types'] = '*';
				$config['max_size'] = '20';
				$config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'student_'.$this->userId.'_'.$academicYearId.'_'.$classId.'_'.$sectionId.time();
				$this->load->library('upload', $config);
				$arrErrors=array();
				if (!$this->upload->do_upload('studentCsvFile'))
				{
				
					//echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
					$arrErrors[]    =   $this->upload->display_errors();
					//$this->data['message']=implode(',', $arrErrors);
					$arrMessages=$arrErrors;
				}
				else
				{
		
					$data = array('upload_data' => $this->upload->data());
					//$row = 0; 
					$dateColumnIndex=5;							
					
					//$arrStudentValidEntity = array('name','father name','mother name','email','gender','mobile number','date of birth','category','religion','date of joining','admission no','address line1','address line2','house','alternate no','blood group','sr Id');
					$arrStudentValidEntityIndex=array();
					if (!empty($data['upload_data']['file_name'])) {
					  $import_xls_file = $data['upload_data']['file_name'];
					} else {
					  $import_xls_file = 0;
					}
                $inputFileName = $path . $import_xls_file;
				//pr($inputFileName);die;
				 try {                
					$file_type	= PHPExcel_IOFactory::identify($inputFileName);
					$objReader	= PHPExcel_IOFactory::createReader($file_type);

					$objPHPExcel = $objReader->load($inputFileName);

					$sheet_data	= $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					//pr($sheet_data);die;

					$sheet = $objPHPExcel->getSheet(0); 
					$highestRow = $sheet->getHighestRow(); 
					$highestColumn = $sheet->getHighestColumn();
					$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
					$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,
												NULL,
												TRUE,
												FALSE);
					//pr($highestRow);die;
					for ($row = 2; $row <= $highestRow; $row++){ 
					//  Read a row of data into an array
					   $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
												NULL,
												TRUE,
												FALSE);
										
						$entityName =$headings[0];
						$entityValue=$rowData[0];
						
						$rowData[0] = array_combine($headings[0], $rowData[0]);
						$num = count($rowData[0]);	
						
		   
			
					 if($headings[0]['0']=='name')
					 {
						$arrData=explode(' ',trim($rowData[0]['name']));
						if(count($arrData)==1){
							$name=$arrData[0];
							$firstName=$arrData[0];
						}else if(count($arrData)==2){
							$name=$arrData[0].' '.$arrData[1];
							$firstName=$arrData[0];
							$lastName=$arrData[1];
						}else if(count($arrData)==3){
							$name=$arrData[0].' '.$arrData[1].' '.$arrData[2];
							$firstName=$arrData[0];
							$middleName=$arrData[1];
							$lastName=$arrData[2];						
						}					
					 }
					 if($headings[0]['1']=='father name'){
						 $entityValue=strtolower($rowData[0]['father name']);
						$entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
						$entityValue=ucwords($entityValue);
						$arrData=explode(' ',trim($entityValue));
						
						if(count($arrData)==1){
							$fName=$arrData[0];
						}else if(count($arrData)==2){
							$fName=$arrData[0].' '.$arrData[1];
							$fFirstName=$arrData[0];
							$flastName=$arrData[1];
						}else if(count($arrData)==3){
							$fName=$arrData[0].' '.$arrData[1].' '.$arrData[2];
							$fFirstName=$arrData[0];
							$fmiddleName=$arrData[1];
							$flastName=$arrData[2];
						}
					  }
					  if($headings[0]['2']=='mother name'){
						$entityValue=strtolower($rowData[0]['mother name']);
						$entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
						$entityValue=ucwords($entityValue);
						$arrData=explode(' ',trim($entityValue));
							 if(count($arrData)==1){
									$mName=$arrData[0];
								}else if(count($arrData)==2){
									$mName=$arrData[0].' '.$arrData[1];
									$mFirstName=$arrData[0];
									$mlastName=$arrData[1];
								}else if(count($arrData)==3){
									$mName=$arrData[0].' '.$arrData[1].' '.$arrData[2];
									$mFirstName=$arrData[0];
									$mmiddleName=$arrData[1];
									$mlastName=$arrData[2];
								}
					}
						if($headings[0]['6']=='date of birth'){
						$arrDOB=explode('/',$rowData[0]['date of birth']);
							if(count($arrDOB)==3){
								if(strlen($arrDOB[0])==1)
								$arrDOB[0]='0'.$arrDOB[0];
								if(strlen($arrDOB[1])==1)
									$arrDOB[1]='0'.$arrDOB[1];
								if(strlen($arrDOB[2])==1)
									$arrDOB[2]='0'.$arrDOB[2];

								$dob=$arrDOB[2].'-'.$arrDOB[0].'-'.$arrDOB[1];                 
								
							}
						}
						if($headings[0]['7']=='date of joining'){
						$arrDOJ=explode('/',$rowData[0]['date of joining']);
							if(count($arrDOJ)==3){
								if(strlen($arrDOJ[0])==1)
								$arrDOJ[0]='0'.$arrDOJ[0];
								if(strlen($arrDOJ[1])==1)
									$arrDOJ[1]='0'.$arrDOJ[1];
								if(strlen($arrDOJ[2])==1)
									$arrDOJ[2]='0'.$arrDOJ[2];

								$doj=$arrDOJ[2].'-'.$arrDOJ[0].'-'.$arrDOJ[1];                 
								
							}
						}
					
					$student = array(	
									'name'	=>  $name, 
									'firstName' => $firstName,
									'middleName' => $middleName,
									'srId'=>$rowData[0]['sr Id'],
									'lastName' => $lastName,
									'email' => $rowData[0]['email'],
									'gender' => $rowData[0]['gender'],
									'academicYearId' => $academicYearId,
									'classId' => $rowData[0]['class'],
									'sectionId' =>$rowData[0]['section'],
									'religion_id'=>$rowData[0]['Religion'],
									'category_id'=>$rowData[0]['category'],								
									'fatherFirstName' => $fFirstName,
									'fatherMiddleName' => $fmiddleName,
									'fatherLastName' => $flastName,
									'fatherName'	=>  $fName, 					
									'motherFirstName' => $mFirstName,
									'motherMiddleName' => $mmiddleName,
									'motherLastName' => $mlastName,
									'motherName' => $mName,
									'dateOfBirth' =>$dob,
									'dateOfJoining' =>$doj,
									'permanentAddress1'=>$rowData[0]['address line1'],
									'permanentAddress2'=>$rowData[0]['address line2'],
									'mobileNumber'=>$rowData[0]['alternate no'],
									'bloodGroup'=>$rowData[0]['blood group'],
						
						);
						
					//$this->load->model('common_model');	
					$this->common_model->insert_student_data($student);	
				 
					}
					//pr($rowData[0]['name']);die;
				}catch (Exception $e) {
					die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
							. '": ' . $e->getMessage());
				}
				
			}
		}
            $this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');
            
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;        

            $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));    			
			
}


	public function excel_staff_data()
		{
			
			require_once FCPATH."application/third_party/PHPExcel.php";           
			$phpExcel = PHPExcel_IOFactory::load('public/upload_staff/Sample_Staff_Excel.xls');			
			$staffType = $this->common_model->findAll('select name from od');
			$colcount='0';			
			$type=array_column($staffType,"name");	
		
			$phpExcel->setActiveSheetIndex(1);						
			$i=1;
				foreach($type as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('A'.$i,$data);
								 $i++;			
					
				}
				
			   ob_clean();
			   header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
			   header("Content-Disposition: attachment; filename=\"school_sample_data.xls\"");
			   $writer = PHPExcel_IOFactory::createWriter($phpExcel, "Excel2007");	
			   $objSheet = $phpExcel->getActiveSheet();
			   $objSheet->protectCells('A1:B1', 'PHP');
			   $objSheet->getStyle('A1:A50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getStyle('B2:B50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getProtection()->setSheet(true);
               //$writer->save('public/upload_student/student_sample_data.xls');

                $phpExcel->setActiveSheetIndex(0);		 			   
			   $writer->save('php://output');
				exit();
				
				$this->data['arrMessages']=$arrMessages;
				$this->data['hasError']=$hasError;
						   
				//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data)); 
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
        
        public function staff()
		{	    
		
            $arrMessages=array();
            $hasError=true;
		    $this->load->library('excel');   
		
			if ( $this->input->post('submit') == TRUE)
			{
				$path ='public/upload_staff/';
				$config['upload_path'] = 'public/upload_staff/';				
				$config['allowed_types'] = '*';
				$config['max_size'] = '20';
				$config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'staff_' ;
				$this->load->library('upload', $config);
				$arrErrors=array();
				if (!$this->upload->do_upload('studentCsvFile'))
				{
					$arrErrors[]    =   $this->upload->display_errors();				
					$arrMessages=$arrErrors;
				}
				else
				{
		
					$data = array('upload_data' => $this->upload->data());					
					$dateColumnIndex=5;							
					
					$arrStudentValidEntityIndex=array();
					if (!empty($data['upload_data']['file_name'])) {
					  $import_xls_file = $data['upload_data']['file_name'];
					} else {
					  $import_xls_file = 0;
					}
                $inputFileName = $path . $import_xls_file;
				
				 try {                
					$file_type	= PHPExcel_IOFactory::identify($inputFileName);
					$objReader	= PHPExcel_IOFactory::createReader($file_type);

					$objPHPExcel = $objReader->load($inputFileName);

					$sheet_data	= $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					
					$sheet = $objPHPExcel->getSheet(0); 
					$highestRow = $sheet->getHighestRow(); 
					$highestColumn = $sheet->getHighestColumn();
					$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
					$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,
												NULL,
												TRUE,
												FALSE);
					
					for ($row = 2; $row <= $highestRow; $row++){ 
					//  Read a row of data into an array
					   $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
												NULL,
												TRUE,
												FALSE);
										
						$entityName =$headings[0];
						$entityValue=$rowData[0];
						
						$rowData[0] = array_combine($headings[0], $rowData[0]);
						$num = count($rowData[0]);	
						
		   
			
					 if($headings[0]['0']=='name')
					 {
						$arrData=explode(' ',trim($rowData[0]['name']));
						if(count($arrData)==1){
							$name=$arrData[0];
							$firstName=$arrData[0];
						}else if(count($arrData)==2){
							$name=$arrData[0].' '.$arrData[1];
							$firstName=$arrData[0];
							$lastName=$arrData[1];
						}else if(count($arrData)==3){
							$name=$arrData[0].' '.$arrData[1].' '.$arrData[2];
							$firstName=$arrData[0];
							$middleName=$arrData[1];
							$lastName=$arrData[2];						
						}					
					 }
					 if($headings[0]['1']=='father name'){
						 $entityValue=strtolower($rowData[0]['father name']);
						$entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
						$entityValue=ucwords($entityValue);
						$arrData=explode(' ',trim($entityValue));
						 
						if(count($arrData)==1){
							$fName=$arrData[0];
						}else if(count($arrData)==2){
							$fName=$arrData[0].' '.$arrData[1];
							$fFirstName=$arrData[0];
							$flastName=$arrData[1];
						}else if(count($arrData)==3){
							$fName=$arrData[0].' '.$arrData[1].' '.$arrData[2];
							$fFirstName=$arrData[0];
							$fmiddleName=$arrData[1];
							$flastName=$arrData[2];
						}
					  }
					 
					  if($headings[0]['2']=='mother name'){
						$entityValue=strtolower($rowData[0]['mother name']);
						$entityValue=str_replace(array('mr. ','mrs. ','late '), array('','',''), $entityValue);
						$entityValue=ucwords($entityValue);
						$arrData=explode(' ',trim($entityValue));
							 if(count($arrData)==1){
									$mName=$arrData[0];
								}else if(count($arrData)==2){
									$mName=$arrData[0].' '.$arrData[1];
									$mFirstName=$arrData[0];
									$mlastName=$arrData[1];
								}else if(count($arrData)==3){
									$mName=$arrData[0].' '.$arrData[1].' '.$arrData[2];
									$mFirstName=$arrData[0];
									$mmiddleName=$arrData[1];
									$mlastName=$arrData[2];
								}
					}
						if($headings[0]['6']=='date of birth'){
						$arrDOB=explode('/',$rowData[0]['date of birth']);
							if(count($arrDOB)==3){
								if(strlen($arrDOB[0])==1)
								$arrDOB[0]='0'.$arrDOB[0];
								if(strlen($arrDOB[1])==1)
									$arrDOB[1]='0'.$arrDOB[1];
								if(strlen($arrDOB[2])==1)
									$arrDOB[2]='0'.$arrDOB[2];

								$dob=$arrDOB[2].'-'.$arrDOB[0].'-'.$arrDOB[1];                 
								
							}
						}
						if($headings[0]['7']=='date of joining'){
						$arrDOJ=explode('/',$rowData[0]['date of joining']);
							if(count($arrDOJ)==3){
								if(strlen($arrDOJ[0])==1)
								$arrDOJ[0]='0'.$arrDOJ[0];
								if(strlen($arrDOJ[1])==1)
									$arrDOJ[1]='0'.$arrDOJ[1];
								if(strlen($arrDOJ[2])==1)
									$arrDOJ[2]='0'.$arrDOJ[2];

								$doj=$arrDOJ[2].'-'.$arrDOJ[1].'-'.$arrDOJ[0];                 
								
							}
						}
					
					$staff = array(	
									'name'	=>  $name, 
									'firstName' => $firstName,
									'middleName' => $middleName,								
									'lastName' => $lastName,
									'email' => $rowData[0]['email'],
									'gender' => $rowData[0]['gender'],							
									'fatherFirstName' => $fFirstName,
									'fatherMiddleName' => $fmiddleName,
									'fatherLastName' => $flastName,
									'fatherName'	=>  $fName, 					
									'motherFirstName' => $mFirstName,
									'motherMiddleName' => $mmiddleName,
									'motherLastName' => $mlastName,
									'motherName' => $mName,
									'dateOfBirth' =>$dob,
									'dateOfJoining' =>$doj,
									'e_code' =>$rowData[0]['e_code'],
									'staffType' =>$rowData[0]['Staff Type'],
									'dateOfJoining' =>$doj,
									'maritalStatus' => $rowData[0]['Marital Status'],
									'permanentAddress1'=>$rowData[0]['address line1'],
									'permanentAddress2'=>$rowData[0]['address line2'],
									'mobileNumber'=>$rowData[0]['mobile'],
									'bloodGroup'=>$rowData[0]['blood group'],
						
						);	
						pr($dob);die;
					$this->load->model('staff_model');
					$this->staff_model->insert_staff_data($staff);	
				 
				}	
				}catch (Exception $e) {
					die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
							. '": ' . $e->getMessage());
				}
				
			}
		}		
            $this->data['acedemicYears'] = $this->common_model->findAll('SELECT * FROM acedemic_years WHERE isActive=\'1\'');        
                   
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));    			
			
}


public function excel_data_lib()
		{
			
			require_once FCPATH."application/third_party/PHPExcel.php";           
			$phpExcel = PHPExcel_IOFactory::load('public/upload_books/sample_book_excel.xls');			
			$almihar = $this->common_model->findAll('select * from book_almirah where isActive=1');
			$rack = $this->common_model->findAll('select book_almirah_rack.name from book_almirah_rack left join book_almirah on book_almirah.id=book_almirah_rack.almirah_id ');
			
			$colcount='0';			
			$almirahData=array_column($almihar,"name");
            $rackData=array_column($rack,"name");			
		
			$phpExcel->setActiveSheetIndex(1);						
			$i=1;
				foreach($almirahData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('A'.$i,$data);
								 $i++;			
					
				}
				foreach($rackData as $data)
				{			
								 $phpExcel->getActiveSheet()->setCellValue('B'.$i,$data);
								 $i++;			
					
				}
				
			   ob_clean();
			   header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
			   header("Content-Disposition: attachment; filename=\"school_sample_data.xls\"");
			   $writer = PHPExcel_IOFactory::createWriter($phpExcel, "Excel2007");	
			   $objSheet = $phpExcel->getActiveSheet();
			   $objSheet->protectCells('A1:B1', 'PHP');
			   $objSheet->getStyle('A1:A50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getStyle('B2:B50')->getProtection()
											->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);
			   $objSheet->getProtection()->setSheet(true);
               //$writer->save('public/upload_student/student_sample_data.xls');

                 		$phpExcel->setActiveSheetIndex(0);		   
			   $writer->save('php://output');
				exit();
				$this->data['arrMessages']=$arrMessages;
				$this->data['hasError']=$hasError;
						   
				//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data)); 
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
		}
        		
	public function library(){
		$almirah_id=0;
		$rack_id=0;
		$arrMessages=array();
		$hasError=true;
		$this->load->library('excel');  
		if($this->input->post('submit',TRUE))
		{
				$path ='public/upload_books/';
				$config['upload_path'] = 'public/upload_books/';				
				$config['allowed_types'] = '*';
				$config['max_size'] = '20';
				$config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'book_' ;
				$this->load->library('upload', $config);
				$arrErrors=array();
				if (!$this->upload->do_upload('bookCsvFile'))
				{
					$arrErrors[]    =   $this->upload->display_errors();				
					$arrMessages=$arrErrors;
				}else{
					$data = array('upload_data' => $this->upload->data());					
					$dateColumnIndex=5;							
					
					$arrStudentValidEntityIndex=array();
					if (!empty($data['upload_data']['file_name'])) {
					  $import_xls_file = $data['upload_data']['file_name'];
					} else {
					  $import_xls_file = 0;
					}
                $inputFileName = $path . $import_xls_file;
				
				 try {                
					$file_type	= PHPExcel_IOFactory::identify($inputFileName);
					$objReader	= PHPExcel_IOFactory::createReader($file_type);

					$objPHPExcel = $objReader->load($inputFileName);

					$sheet_data	= $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					
					$sheet = $objPHPExcel->getSheet(0); 
					$highestRow = $sheet->getHighestRow(); 
					$highestColumn = $sheet->getHighestColumn();
					$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
					$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,
												NULL,
												TRUE,
												FALSE);
					
					for ($row = 2; $row <= $highestRow; $row++){ 
					//  Read a row of data into an array
					   $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
												NULL,
												TRUE,
												FALSE);
										
						$entityName =$headings[0];
						$entityValue=$rowData[0];
						
						$rowData[0] = array_combine($headings[0], $rowData[0]);
						$num = count($rowData[0]);	
					//pr($rowData[0]);die;
					$book = array(	
									'mfn'	=>  $rowData[0]['MFN'], 
									'isbn' => $rowData[0]['ISBN'],
									'book_name' => $rowData[0]['Book Name'],								
									'subject' => $rowData[0]['Subject'],
									'author_name' => $rowData[0]['Author Name'],
									'classification' => $rowData[0]['Classification'],							
									'language_of_book' => $rowData[0]['Language'],
									'class' => $rowData[0]['Class'],
									'edition_year' => $rowData[0]['Edition Year'],					 					
									'accession_no' => $rowData[0]['Accession No'],
									'edition_no' => $rowData[0]['Edition No'],
									'publisher_name' => $rowData[0]['Publisher'],
									'price' => $rowData[0]['Price'],
									'no_of_page' =>$rowData[0]['No Of Page'],
									'almirah_id' =>$rowData[0]['Almirah'],
									'rack_id' =>$rowData[0]['Rack'],
									
						
						);	
					$this->load->model('book_model');
					$this->book_model->insert_book_data($book);	
				 
				}	
				}catch (Exception $e) {
					die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
							. '": ' . $e->getMessage());
				}
				
			}
		}	
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));  
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

        
}


/* End of file book.php */
/* Location: ./application/controllers/book.php */