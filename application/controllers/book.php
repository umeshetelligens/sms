<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Book extends MY_Controller {

	/**
	 * Book controller.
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
			$this->load->model('Book_model','book');       
	}

	public function listing(){
		   //echo'<pre/>'; print_r($this->data['actionLists']); die;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function damagelisting(){
		$arrMessages = array();      
		$hasError = true;      
		if($this->input->post('submit',TRUE)){
			$this->form_validation->set_rules('accession_no', 'Accession No.','required|alpha_numeric|strip_tags');
			if($this->form_validation->run() != FALSE){
				
				$query="SELECT * FROM book b WHERE b.accession_no='".$this->input->post('accession_no',TRUE)."' and b.is_damage='1'";
				
				$data = $this->common_model->findAll($query);           

				$query="SELECT * FROM book b WHERE b.accession_no='".$this->input->post('accession_no',TRUE)."'";
				
				$data_book = $this->common_model->findAll($query);   
				 
				if(count($data)==0 && count($data_book)>0 )  
				{

					$arrMessages[] = $this->lang->line('bookAddedToDamage');
					$hasError      = false;
					$studentId     = $this->book->update('book',array('is_damage'=>'1'), array('accession_no'=>$this->input->post('accession_no',TRUE)));
				}
				else  if(count($data) >0)
				{                      
					$arrMessages[]=$this->lang->line('accessionNoExist');

				}
				else{
					$arrMessages[]=$this->lang->line('accessionNotExist');
				}

			}else{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		$this->data['arrMessages'] = $arrMessages;
		$this->data['hasError']    = $hasError;

		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function discardlisting(){
		$arrMessages = array();      
		$hasError = true;      
		if($this->input->post('submit',TRUE)){
			$this->form_validation->set_rules('accession_no', 'Accession No.','required|alpha_numeric|strip_tags');
			if($this->form_validation->run() != FALSE){

				$query="SELECT * FROM book b WHERE b.accession_no='".$this->input->post('accession_no',TRUE)."' and b.is_discard='1'";
				
				$data = $this->common_model->findAll($query);           

				$query="SELECT * FROM book b WHERE b.accession_no='".$this->input->post('accession_no',TRUE)."'";
				
				$data_book = $this->common_model->findAll($query);      
				
				if(count($data)==0 && count($data_book)>0 ){                       
					$arrMessages[] = $this->lang->line('bookAddedToDiscard');
					$hasError      = false;
					$studentId     = $this->book->update('book',array('is_discard'=>'1'), array('accession_no'=>$this->input->post('accession_no',TRUE)));
				}
				else  if(count($data) >0)
				{                      
					$arrMessages[]=$this->lang->line('accessionNoExist');
				}
				else 
				{                      
					$arrMessages[]=$this->lang->line('accessionNotExist');
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		$this->data['arrMessages'] = $arrMessages;
		$this->data['hasError']    = $hasError;

		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	function add(){

		$arrMessages = array();      
		$hasError = true;      
		if($this->input->post('submit',TRUE)){

			$this->data['arrRecord']['mfn']          =   $this->input->post('mfn',TRUE);
			$this->data['arrRecord']['accession_no'] =   $this->input->post('accession_no',TRUE);
			$this->data['arrRecord']['isbn'] =   $this->input->post('isbn',TRUE);
			$this->data['arrRecord']['edition_no'] =   $this->input->post('edition_no',TRUE);
			$this->data['arrRecord']['author_name'] =   $this->input->post('author_name',TRUE);
			$this->data['arrRecord']['publisher_name'] =   $this->input->post('publisher_name',TRUE);
			$this->data['arrRecord']['book_name'] =   $this->input->post('book_name',TRUE);
			$this->data['arrRecord']['book_volume'] =   $this->input->post('book_volume',TRUE);
			$this->data['arrRecord']['classification'] =   $this->input->post('classification',TRUE);
			$this->data['arrRecord']['price'] =   $this->input->post('price',TRUE);
			$this->data['arrRecord']['language_of_book'] =   $this->input->post('language_of_book',TRUE);
			$this->data['arrRecord']['no_of_page'] =   $this->input->post('no_of_page',TRUE);
			$this->data['arrRecord']['class'] =   $this->input->post('class',TRUE);
			$this->data['arrRecord']['subject'] =   $this->input->post('subject',TRUE);
			$this->data['arrRecord']['edition_year'] =   $this->input->post('edition_year',TRUE);
			$this->data['arrRecord']['almirah_id'] =   $this->input->post('almirah_id',TRUE);
			$this->data['arrRecord']['rack_id'] =   $this->input->post('rack_id',TRUE);

			$this->form_validation->set_rules('almirah_id', 'Almirah Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('rack_id', 'Rack Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('mfn', 'MFN','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('isbn', 'ISBN No','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('author_name', 'Author Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('book_name', 'Book Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('accession_no', 'Accession No.','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('edition_no', 'Edition No.','required|alpha_numeric|strip_tags');      
			//$this->form_validation->set_rules('photo','Image','callback_validate_image');
			if ($this->form_validation->run() != FALSE){

				if($this->book->accession_no_exist($this->data['arrRecord']['accession_no'])){
					$arrErrors[]=$this->lang->line('accessionNoExist');
				}

				if(count($arrErrors)>0){
					//$this->data['message']=implode('<br/>',$arrErrors);
					$arrMessages=$arrErrors;
				}else{
					$this->data['Data']=$this->data['arrRecord'];
					$Id = $this->book->insert('book',$this->data['Data'], 1);
					$arrMessages[] = $this->lang->line('bookAdded');
					$hasError      = false;

					$imageName=time().rand().$Id.$this->data['image_uploaded_data']['file_ext'];
					if(!empty($this->data['image_uploaded_data']['file_ext'])){
						$this->resize_staff_uploaded_image($imageName , $this->data['image_uploaded_data']);
						$this->student_model->insert('book_image',array('image'=>$imageName,'book_id'=>$Id), 1);
					}
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}

		}

		$this->data['classSectionId']='';

		$sql = 'SELECT *
		 FROM classes              
		 WHERE isActive=\'1\'             
		 ORDER BY flow';
		$this->data['classSection']     =$this->common_model->findAll($sql);
		$this->data['almirah']      =$this->common_model->findAll('SELECT * FROM book_almirah WHERE id!=0 AND isActive=\'1\'');
		$this->data['almirah_rack']      =$this->common_model->findAll('SELECT * FROM book_almirah_rack WHERE id!=0 AND isActive=\'1\'');
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;

		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	function edit($id){
		$arrMessages=array();
		$hasError=true;

		$query = "SELECT * FROM book WHERE id=".$id;
		
		$this->data['query']     =   $query;
		

		$this->data['arrRecord'] = $this->book->get_row_record($this->data['query']);
		if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
		{
			redirect(SITE_REDIRECT_LOGGED);
		}

		if($this->input->post('submit',TRUE)){
			$this->data['arrRecord']['mfn']          =   $this->input->post('mfn',TRUE);
			$this->data['arrRecord']['accession_no'] =   $this->input->post('accession_no',TRUE);
			$this->data['arrRecord']['isbn'] =   $this->input->post('isbn',TRUE);
			$this->data['arrRecord']['edition_no'] =   $this->input->post('edition_no',TRUE);
			$this->data['arrRecord']['author_name'] =   $this->input->post('author_name',TRUE);
			$this->data['arrRecord']['publisher_name'] =   $this->input->post('publisher_name',TRUE);
			$this->data['arrRecord']['book_name'] =   $this->input->post('book_name',TRUE);
			$this->data['arrRecord']['book_volume'] =   $this->input->post('book_volume',TRUE);
			$this->data['arrRecord']['classification'] =   $this->input->post('classification',TRUE);
			$this->data['arrRecord']['price'] =   $this->input->post('price',TRUE);
			$this->data['arrRecord']['language_of_book'] =   $this->input->post('language_of_book',TRUE);
			$this->data['arrRecord']['no_of_page'] =   $this->input->post('no_of_page',TRUE);
			$this->data['arrRecord']['class'] =   $this->input->post('class',TRUE);
			$this->data['arrRecord']['subject'] =   $this->input->post('subject',TRUE);
			$this->data['arrRecord']['edition_year'] =   $this->input->post('edition_year',TRUE);
			$this->data['arrRecord']['classification'] =   $this->input->post('classification',TRUE);
			$this->data['arrRecord']['almirah_id'] =   $this->input->post('almirah_id',TRUE);
			$this->data['arrRecord']['rack_id'] =   $this->input->post('rack_id',TRUE);

			$this->form_validation->set_rules('almirah_id', 'Almirah Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('rack_id', 'Rack Name','required|alpha_numeric|strip_tags');
			
			$this->form_validation->set_rules('mfn', 'MFN','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('isbn', 'ISBN No','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('author_name', 'Author Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('book_name', 'Book Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('accession_no', 'Accession No.','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('edition_no', 'Edition No','required|alpha_numeric|strip_tags');

			if ($this->form_validation->run() != FALSE){
				$this->data['Data']=$this->data['arrRecord'];

				if($this->book->edit_accession_no_exist($this->data['arrRecord']['accession_no'],$id)){
					$arrErrors[]=$this->lang->line('accessionNoExist');
				}

				if(count($arrErrors)>0){
					$arrMessages=$arrErrors;
				}else{
					$arrMessages[] = $this->lang->line('bookUpdated');
					$hasError      = false;
					$studentId     = $this->book->update('book',$this->data['Data'], array('id'=>$id));
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}

		}
		$sql = 'SELECT *
		 FROM classes              
		 WHERE isActive=\'1\'             
		 ORDER BY flow';
		$this->data['classSection'] = $this->common_model->findAll($sql);
		$this->data['almirah']      =$this->common_model->findAll('SELECT * FROM book_almirah WHERE id!=0 AND isActive=\'1\'');
		$this->data['almirah_rack']      =$this->common_model->findAll('SELECT * FROM book_almirah_rack WHERE id!=0 AND isActive=\'1\'');
	  
		$this->data['arrMessages'] = $arrMessages;
		$this->data['hasError']    = $hasError;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function getallbook(){

			$is_damage='0';
			$is_discard='0';
			$is_damage_or_discard='0';
			$list = $this->book->get_datatables($is_damage,$is_discard,$is_damage_or_discard);
			$data = array();
			$no = $_POST['start'];
			foreach ($list as $book) {
			   
				$query = "SELECT * FROM book_almirah WHERE id=".$book->almirah_id;           
				$arrRecord1 = $this->book->get_row_record($query);

				$query1 = "SELECT * FROM book_almirah_rack WHERE id=".$book->rack_id;           
				$arrRecord2 = $this->book->get_row_record($query1);

				$no++;
				$row = array();
				$row[] = $no;
				$row[] = $arrRecord1['name'];
				$row[] =  $arrRecord2['name'];
				$row[] = $book->accession_no;
				$row[] = $book->mfn;
				$row[] = $book->isbn;
				$row[] = $book->book_name;
				$row[] = $book->publisher_name;
				$row[] = $book->author_name;
				$row[] = '<a href="'.SITE_ROOT_URL.'/book/edit/'.$book->id.'" class="btn btn-success"> <i class="fa fa-pencil"></i> Edit</a> ';
				$data[] = $row;
			}

			$output = array(
					"draw" => $_POST['draw'],
					"recordsTotal" => $this->book->count_all($is_damage,$is_discard,$is_damage_or_discard),
					"recordsFiltered" => $this->book->count_filtered($is_damage,$is_discard,$is_damage_or_discard),
					"data" => $data,
			);
			//output to json format
			echo json_encode($output);
	}

	public function getdamagebook(){
			$is_damage='1';
			$is_discard='0';
			$is_damage_or_discard='0';
			$list = $this->book->get_datatables($is_damage,$is_discard,$is_damage_or_discard);
			$data = array();
			$no = $_POST['start'];
			foreach ($list as $book) {
					$no++;
					$row = array();
					$row[] = $no;
					$row[] = $book->accession_no;
					$row[] = $book->mfn;
					$row[] = $book->isbn;
					$row[] = $book->book_name;
					$row[] = $book->publisher_name;
					$row[] = $book->author_name;
					//$row[] = '<a href="/books/edit/1" class="btn btn-warning btn-xs">  Edit</a> ';
					$data[] = $row;
			}

			$output = array(
					"draw" => $_POST['draw'],
					"recordsTotal" => $this->book->count_all($is_damage,$is_discard,$is_damage_or_discard),
					"recordsFiltered" => $this->book->count_filtered($is_damage,$is_discard,$is_damage_or_discard),
					"data" => $data,
			);
			//output to json format
			echo json_encode($output);
	}

	public function getdiscardbook(){
			$is_damage='0';
			$is_discard='1';
			$is_damage_or_discard='0';
			$list = $this->book->get_datatables($is_damage,$is_discard,$is_damage_or_discard);
			$data = array();
			$no = $_POST['start'];
			foreach ($list as $book) {
					$no++;
					$row = array();
					$row[] = $no;
					$row[] = $book->accession_no;
					$row[] = $book->mfn;
					$row[] = $book->isbn;
					$row[] = $book->book_name;
					$row[] = $book->publisher_name;
					$row[] = $book->author_name;
				   // $row[] = '<a href="/books/edit/1" class="btn btn-warning btn-xs">  Edit</a> ';
					$data[] = $row;
			}

			$output = array(
					"draw" => $_POST['draw'],
					"recordsTotal" => $this->book->count_all($is_damage,$is_discard,$is_damage_or_discard),
					"recordsFiltered" => $this->book->count_filtered($is_damage,$is_discard,$is_damage_or_discard),
					"data" => $data,
			);
			//output to json format
			echo json_encode($output);
	}


	public function issue(){
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function ajexissuebook() {
		$library_member_id = $this->input->post('library_member_id');
		$data['member_details'] = array();
		$data['issued_book'] = array();
		$data['no_record_found']=0;
		$member = $this->book->member_details($library_member_id);
		if($member){
			if($library_member_id){
				$data['member_details'] = $this->book->library_member_details($library_member_id);
				$data['issued_book'] = $this->book->lssued_book_details($library_member_id);
			}
		}else{
			$data['no_record_found']=1; 
		}
		
		//echo json_encode($data); exit();

		$ajexissuebook_view = $this->load->view('book/ajax_issue_book', $data, TRUE);
		echo json_encode($ajexissuebook_view); exit();
	}

	public function addbookinissuelist(){
		$accession_no = $this->input->post('accession_no');
		$data['book_list'] = array();
		$check_book_issued = $this->book->check_book_issued($accession_no);
		if($check_book_issued){
			$data['success']=false;
		}else{
		  $data['book_list'] = $this->book->book_details($accession_no); 
		  $data['success'] = true;
		}
		echo json_encode($data); exit();
	}

	public function ajaxissue(){
		$library_member_id = $this->input->post('library_member_id');
		$book_ids = $this->input->post('book_ids');
	   
		$issued_book_ids = array();
		$data['issued_book_ids']= array();
		$data['success']=false;

		foreach ($book_ids as $book_id) {
		   $check_book_issued = $this->book->check_book_issued_by_id($book_id);
		   if($check_book_issued){
				$issued_book_ids[]=$book_id;
		   }else{
			
				$query='SELECT * FROM settings WHERE id=1';
				$settingData   =   $this->common_model->findAll($query);
				$data['success']=true;
				$fine_allow_day = $settingData[0]['fine_allow_day'];
				$book_fine = $settingData[0]['book_fine'];
				$issue_date=date('Y-m-d');
				$due_date=date('Y-m-d', strtotime($issue_date. " + $fine_allow_day days"));
				$insertData = array(
					'library_member_id'=>$library_member_id,
					'book_id'=>$book_id,
					'issue_date'=>$issue_date,
					'due_date'=>$due_date,
					'fine_allow_day'=>$fine_allow_day,
					'book_fine'=>$book_fine,
					'is_return'=>'0'
				);
				//$this->db->insert('book_issue',$insertData);
							$id=$this->common_model->insert('book_issue',$insertData, 1);
		   }
		}
		$data['issued_book_ids'] = $issued_book_ids;
		echo json_encode($data); exit();
	}

	public function ajaxreturn(){
		$library_member_id = $this->input->post('library_member_id');
		$book_ids = $this->input->post('book_ids');
		$data['success']=false;
		foreach ($book_ids as $book_id) {
			$data['success']=true;
			$updateData = array('is_return'=>'1');
			$this->db->where('id',$book_id);
			$this->db->where('library_member_id',$library_member_id);
			$this->db->update('book_issue',$updateData);
		}            
		echo json_encode($data); exit();
	}

	 public function validate_image() { //echo FCPATH;
		$config = array(
				   // 'allowed_types'=>'gif|jpg|png|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg',
					  'allowed_types'=>'jpg|png|jpeg',
					'upload_path'=> FCPATH.'public/site_content/book_images/',
					'max_size'=>0
						);
		$this->load->library('upload', $config);
		if (!$this->upload->do_upload('photo'))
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
		$config['new_image'] = FCPATH.'public/site_content/book_images/200X200/'.$imageName;
		$this->load->library('image_lib'); 
		$this->image_lib->initialize($config); 

		if (!$this->image_lib->resize())
		{
			//echo $this->image_lib->display_errors();die;
		}
		@unlink($arrImageUploadedData['full_path']);
			
	}

	public function almirah($start_limit=0){
			
		$query="SELECT * FROM book_almirah";
		$this->data['arrResult']=$this->get_records($start_limit, $query);
		//print_r($this->data['arrResult']);die;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function add_almirah(){
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true;         
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('name', 'Almirah Name','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				
				if($this->input->post('isActive',TRUE))
				{
					$this->data['Data']['isActive']    =   '1';
				}
				else
				{
					$this->data['Data']['isActive']    =   '0';
				}

				//$insert_data['creation_time'] =$this->getDateTime('DateTime');
				$arrMessages[]     ='Almirah added successfully';
				$hasError=false;
				$Id=$this->common_model->insert('book_almirah',$this->data['Data'], 1);
				unset($this->data['Data']);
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

	public function edit_almirah($id){
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true; 
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('name', 'Almirah Name','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				if($this->input->post('isActive',TRUE))
				{
					$this->data['Data']['isActive']    =   '1';
				}
				else
				{
					$this->data['Data']['isActive']    =   '0';
				}
				$arrMessages[]    ='Almirah has been updated';
				$hasError=false;
				$arrConditions=array('id'=>$id);
				$this->common_model->update('book_almirah',$this->data['Data'],$arrConditions);
				unset($this->data['Data']);
			}
			else
			{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		$query="SELECT * FROM book_almirah WHERE id=".$id;
		
		$this->data['query']  =   $query;
		$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
		if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
		{
			redirect(SITE_REDIRECT_LOGGED);
		}
		unset($this->data['query']);
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
            
	public function rack($start_limit=0){
		
		$query="SELECT * FROM book_almirah_rack";
		$this->data['arrResult']=$this->get_records($start_limit, $query);
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}

	public function add_rack(){
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true;         
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('name', 'Rack Name','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				
				if($this->check_value_exists('book_almirah_rack','name',$this->input->post('name')))
				{
					$this->session->set_flashdata('dup_msg','Rack is already exists.');
					redirect_back();
				}
					
				if($this->input->post('isActive',TRUE))
				{
					$this->data['Data']['isActive']    =   '1';
				}
				else
				{
					$this->data['Data']['isActive']    =   '0';
				}
				//$insert_data['creation_time'] =$this->getDateTime('DateTime');
				$arrMessages[]    ='Rack added successfully';$hasError=false;
			
				$id=$this->common_model->insert('book_almirah_rack',$this->data['Data'], 1);
				unset($this->data['Data']);
				$this->common_model->addCreateModified=false;
				foreach($this->input->post('almirah_id',TRUE) as $almirah_id){  
					$this->common_model->insert('book_almirah_rack_mapping',array('almirah_id'=>$almirah_id,'rack_id'=>$id));
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}

		}
		$this->data['almirah']      =$this->common_model->findAll('SELECT * FROM book_almirah WHERE id!=0 AND isActive=\'1\'');
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
            
          
            
	public function edit_rack($id){
		$this->load->model('common_model');
		$arrMessages=array();      
		$hasError=true; 
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('name', 'Rack Name','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				if($this->check_value_exists('book_almirah_rack','name',$this->input->post('name')))
				{
					$this->session->set_flashdata('dup_msg','Rack is already exists.');
					redirect_back();
				}
				if($this->input->post('isActive',TRUE))
				{
					$this->data['Data']['isActive']    =   '1';
				}
				else
				{
					$this->data['Data']['isActive']    =   '0';
				}
				//$insert_data['creation_time'] =$this->getDateTime('DateTime');
				$arrMessages[]     ='Rack has been updated';$hasError=false;
				$arrConditions=array('id'=>$id);
				$this->common_model->update('book_almirah_rack',$this->data['Data'],$arrConditions);
				unset($this->data['Data']);
				
				$this->common_model->delete('book_almirah_rack_mapping',array('rack_id'=>$id));
				$this->common_model->addCreateModified=false;
				foreach($this->input->post('almirah_id',TRUE) as $almirah_id){                            
					$this->common_model->insert('book_almirah_rack_mapping',array('almirah_id'=>$almirah_id,'rack_id'=>$id));
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		//reterive the records by using the primary key
		$query="SELECT * FROM book_almirah_rack WHERE id=".$id;
		
		$this->data['query']  =   $query;
		$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
		unset($this->data['query']);
		
		$this->data['almirah_id'] = $this->common_model->findAll('select * from book_almirah a left join book_almirah_rack_mapping b on a.id = b.almirah_id and b.rack_id  = '.$id.' ');

		if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
		{
			redirect(SITE_REDIRECT_LOGGED);
		}
		
		unset($this->data['query']);
		$this->data['almirah']      =$this->common_model->findAll('SELECT * FROM book_almirah WHERE id!=0 AND isActive=\'1\'');
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
			
	public function upload(){
		$almirah_id=0;
		$rack_id=0;
		$arrMessages=array();
		$hasError=true;
		if($this->input->post('submit',TRUE))
		{
			$this->form_validation->set_rules('almirah_id', 'Almirah Name','required|alpha_numeric|strip_tags');
			$this->form_validation->set_rules('rack_id', 'Rack Name','required|alpha_numeric|strip_tags');
			if ($this->form_validation->run() != FALSE)
			{
				$almirah_id    =   $this->input->post('almirah_id',TRUE);
				$rack_id  =   $this->input->post('rack_id',TRUE);

				$config['upload_path'] = './public/upload_books/';
				$config['allowed_types'] = 'text/plain|text/csv|csv';
				$config['max_size'] = '2000000';
				$config['file_name'] = STAFF_IMAGE_NAME_PREFIX.'student_'.$almirah_id.'_'.$rack_id.time();
				$this->load->library('upload', $config);
				$arrErrors=array();
				if (!$this->upload->do_upload('bookCsvFile')){
					//echo '<pre>';print_r($_FILES); print_r($this->upload);echo '</pre>';
					$arrErrors[]    =   $this->upload->display_errors();
					//$this->data['message']=implode(',', $arrErrors);
					$arrMessages=$arrErrors;
				}else{
					$fileWithPath=$this->upload->upload_path.$this->upload->file_name;
					$row = 0; 
					$dateColumnIndex=5;
					$arrStudentData  =   array();
					if (($fileHandle = fopen($fileWithPath, "r")) !== FALSE) {
						while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
							$num = count($data);                               
							if($row>0 && $data[0] !='mfn' && $data[1] !='isbn' )
							{
							  $arrData = array();  
							  $arrData['almirah_id'] =$this->input->post('almirah_id',TRUE);
							  $arrData['rack_id'] =$this->input->post('rack_id',TRUE);;
							  $arrData['mfn'] =$data[0];
							  $arrData['isbn'] =$data[1];
							  $arrData['author_name'] =$data[2];
							  $arrData['book_name'] =$data[3];
							  $arrData['classification'] =$data[4];
							  $arrData['language_of_book'] =$data[5];
							  $arrData['edition_year'] =$data[6];
							  $arrData['accession_no'] =$data[7];
							  $arrData['edition_no'] =$data[8];
							  $arrData['publisher_name'] =$data[9];
							  $arrData['book_volume'] =$data[10];
							  $arrData['price'] =$data[11];
							  $arrData['no_of_page'] =$data[12];
							  $arrData['subject'] =$data[13];
							  $Id = $this->book->insert('book',$arrData, 1);
							}
							$row++;
							$arrMessages[0]    ='Book uploaded successfully';$hasError=false;
						}
					}
				}
			}else{
				$arrMessages=$this->form_validation->error_array();
			}
		}
		$sql = 'SELECT * FROM classes WHERE isActive=\'1\' ORDER BY flow';
		$this->data['classSection'] = $this->common_model->findAll($sql);
		$this->data['almirah'] = $this->common_model->findAll('SELECT * FROM book_almirah WHERE id!=0 AND isActive=\'1\'');
		$this->data['almirah_rack'] = $this->common_model->findAll('SELECT * FROM book_almirah_rack WHERE id!=0 AND isActive=\'1\'');
	  
		$this->data['arrMessages']=$arrMessages;
		$this->data['hasError']=$hasError;
		$this->data['selClassSection']   =   $classId.'-'.$sectionId;
		$this->data['selAcademicYearId']   =   $academicYearId;          

		//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));  
		 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
	}
}


/* End of file book.php */
/* Location: ./application/controllers/book.php */