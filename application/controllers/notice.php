<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Notice extends MY_Controller {

	/**
	 * Student controller.
	 *
	 
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at domain route
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /Hostel/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    
    
        /**
        * The default constructor for Hostel class.
        * @access	public
        */
		
        function __construct(){
            
                //The Call Hostel constructor
                parent::__construct();                   
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');  
                
        }


        public function notice_type_listing($start_limit=0)
		{
			
            $arrMessages=array();      
            $hasError=true; 	
			$this->data['query']  =   "SELECT * FROM notice_type";
            $this->data['arrRecord']=$this->common_model->get_records($start_limit,$this->data['query']);
			//pr($this->data['arrRecord']);die;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //$this->load->view($this->data['view_file_path'],$this->data); 
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		public function add_notice_type()
		{
			//pr($this->data['view_file_path']);die;
            $arrMessages=array();      
            $hasError=true; 				
			$this->load->model('common_model');  
			if($_POST['submit'] == 'Submit')
			{
				if($_POST['submit'] == 'Submit')
				{
					$this->form_validation->set_rules('notice_type','Notice Type','required|alpha_numeric|strip_tags');			
					if($this->form_validation->run() != FALSE)
					{
						$this->data['Data']['name'] =   $this->input->post('notice_type',TRUE);
							
						if($this->input->post('isActive',TRUE))
						{
							$this->data['Data']['isActive']    =   '1';
						}
						else
						{
							$this->data['Data']['isActive']    =   '0';
						}
						$arrMessages[]     =$this->lang->line('noticetypeadded');$hasError=false;
						$Id=$this->common_model->insert('notice_type',$this->data['Data'], 1);
						unset($this->data['Data']);
					}
				}
			}
            else
			{
			}
			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;
			//$this->load->view($this->data['view_file_path'],$this->data); 
			$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		public function add_notice()
		{
            $arrMessages=array();      
            $hasError=true; 				
			$this->load->model('common_model');  
			if($_POST['submit'] == 'Submit')
			{
				$this->form_validation->set_rules('notice_type','Notice Type','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('desc','Description','required|alpha_numeric|strip_tags');
				
				if($this->form_validation->run() != FALSE)
				{
					//pr($_POST);die;
					$this->data['Data']['notice_type'] = $this->input->post('notice_type',TRUE);;
					$this->data['Data']['description'] = $this->input->post('desc',TRUE);
					$this->data['Data']['pdf_path'] = $_FILES['notice_doc']['name'];
										
					if(!empty($this->data['Data']['pdf_path']))
					{
						$config['upload_path'] = 'uploads/pdf/';
						$config['allowed_types'] = 'pdf';
						$config['max_size'] = '500000';
                        $config['overwrite'] = false;
						$config['file_name'] = $_FILES['logo_path']['name'];						
						$this->load->library('upload',$config);
						$this->upload->initialize($config);
						
						if($this->upload->do_upload('notice_doc'))
						{
							$uploadPdf = $this->upload->data();
							$pdf = $uploadPdf['file_name'];					 
					        $this->data['Data']['pdf_path'] = $config['upload_path'].$pdf	; 
						}
					}
					$this->common_model->insert('notice_detail',$this->data['Data']);				
					
					$arrMessages[]     =$this->lang->line('noticedetailinserted');
					$hasError=false;						  
					unset($this->data['Data']);			
				}
				else
				{
					//die("2");
					$arrMessages=$this->form_validation->error_array();
                }
		
			}
            else
			{
			}
			$this->data['noticeTypes']     =$this->common_model->findAll('SELECT * FROM notice_type WHERE isActive=\'1\'');
			$arrConditions=array('id'=>$id);		
			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;

		   //$this->load->view($this->data['view_file_path'],$this->data);	
			$this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));			   
		}		
				
        public function view_all_notice($start_limit=0)
		{
            $arrMessages=array();      
            $hasError=true; 	
			$this->data['query']  =   "SELECT * FROM notice_detail INNER JOIN notice_type ON notice_detail.id = notice_type.id ";
            $this->data['arrRecord']=$this->common_model->get_records($start_limit,$this->data['query']);
			//pr($this->data['arrRecord']);die;
            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;
            //$this->load->view($this->data['view_file_path'],$this->data);
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		public function edit_notice_type()
		{
           //pr($this->data['view_file_path']);die;
            $arrMessages=array();      
            $hasError=true; 			
            $id = $this->uri->segments[3];			
			$this->load->model('common_model');  
			if($_POST['submit'] == 'Submit')
			{
				if($_POST['submit'] == 'Submit')
				{
				$this->form_validation->set_rules('notice_type','Notice Type','required|alpha_numeric|strip_tags');			
				
				if($this->form_validation->run() != FALSE)
				{
					$this->data['Data']['name'] =   $this->input->post('notice_type',TRUE);
                        
                        if($this->input->post('isActive',TRUE))
                        {
                            $this->data['Data']['isActive']    =   '1';
                        }
                        else
                        {
                            $this->data['Data']['isActive']    =   '0';
                        }
						$arrConditions=array('id'=>$id);					
					    $this->common_model->update('notice_type',$this->data['Data'], $arrConditions);
						$arrMessages[]     =$this->lang->line('noticetypeupdated');$hasError=false;
                       
                        unset($this->data['Data']);
				}
				
				}
			}
            else
			{
			}
			   $this->data['query']  =   "SELECT * FROM notice_type WHERE id = $id";
               $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);
               $this->data['arrMessages']=$arrMessages;
               $this->data['hasError']=$hasError;
               //$this->load->view($this->data['view_file_path'],$this->data); 
			    $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
		   public function view_notice(){
			    $id = $this->uri->segments[3];					
                $this->load->model('common_model');
                
                //reterive the records by using the primary key
               $this->data['query']  =   "SELECT * FROM notice_detail INNER JOIN notice_type ON notice_detail.id = notice_type.id WHERE notice_detail.id =$id
";

               $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);			   
			   $this->data['noticeTypes']     =$this->common_model->findAll('SELECT * FROM notice_type WHERE isActive=\'1\'');
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                    redirect(SITE_REDIRECT_LOGGED);
                }
                unset($this->data['query']);
                
                //$this->load->view($this->data['view_file_path'],$this->data);
				 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
                
            }
		public function edit_notice()
		{
         
            $arrMessages=array();      
            $hasError=true;             
            $id = $this->uri->segments[3];		
			$this->load->model('common_model');  
			if($_POST['submit'] == 'Submit')
			{
				$this->form_validation->set_rules('notice_type','Notice Type','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('desc','Description','required|alpha_numeric|strip_tags');
				
				if($this->form_validation->run() != FALSE)
				{
					//pr($_POST);die;
					$this->data['Data']['notice_type'] = $this->input->post('notice_type',TRUE);;
					$this->data['Data']['description'] = $this->input->post('desc',TRUE);
					$this->data['Data']['pdf_path'] = $_FILES['notice_doc']['name'];
										
					if(!empty($this->data['Data']['pdf_path']))
					{
						
						$config['upload_path'] = 'uploads/pdf/';
						$config['allowed_types'] = 'pdf';
						$config['max_size'] = '500000';
                        $config['overwrite'] = false;
						$config['file_name'] = $_FILES['logo_path']['name'];						
						$this->load->library('upload',$config);
						$this->upload->initialize($config);
						
						if($this->upload->do_upload('notice_doc'))
						{
							$uploadPdf = $this->upload->data();
							$pdf = $uploadPdf['file_name'];					 
					        $this->data['Data']['pdf_path'] = $config['upload_path'].$pdf	; 
						}
						
					}
					$arrConditions=array('id'=>$id);
					//pr($arrConditions);die;
					$this->common_model->update('notice_detail',$this->data['Data'], $arrConditions);				
					
					$arrMessages[]     =$this->lang->line('noticeupdated');
					$hasError=false;						  
					unset($this->data['Data']);			
					
				}
				else
				{
					//die("2");
					$arrMessages=$this->form_validation->error_array();
                }
			}
            else
			{
				
			}
               $this->data['query']  =   "SELECT * FROM notice_detail WHERE notice_detail.id =$id
";

               $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);			   
			   $this->data['noticeTypes']     =$this->common_model->findAll('SELECT * FROM notice_type WHERE isActive=\'1\'');
              
			   $this->data['arrMessages']=$arrMessages;
               $this->data['hasError']=$hasError;
               //$this->load->view($this->data['view_file_path'],$this->data); 
			    $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
       

}

/* End of file hostel.php */
/* Location: ./application/controllers/hostel.php */        