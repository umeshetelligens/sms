<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class studymaterial extends MY_Controller {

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
		
        function listing($start_limit=0){
			
			$this->load->helper('date');
			$arrFilterSelected  =   array();
			$varWhereClause =   '';
			$downloadDat=0;
			$innerjoin ='';
			if($this->input->get('filters',TRUE)){
					$arrFilterSelected  =   $this->input->get('filters',TRUE);
					$arrConditions  =   array();

					if(!empty($arrFilterSelected['class']))
						$arrConditions[]    =   'sm.class_id = \''.$arrFilterSelected['class'].'\'';

					if(!empty($arrFilterSelected['Section']))
						$arrConditions[]    =   'sm.section_id =\''.$arrFilterSelected['Section'].'\'';


					// if(!empty($arrFilterSelected['name']))
						// $arrConditions[]    =   'sm.name LIKE \'%'.$arrFilterSelected['name'].'%\'';


					if(count($arrConditions))
						$varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
			}
			
			if($this->data['userType'] ==1)
			{
				$arrSelectOptions = $this->common_model->findAll('SELECT class.id id, class.name `name` FROM classes class ORDER BY class.flow asc');
			
				$arrSelectOptions = $this->selected_input_options('Class',$arrSelectOptions);
			
				$selValue = html_escape(!empty($arrFilterSelected['class'])?$arrFilterSelected['class']:'');
			
				$arrFilters[]  =   array('title'=>'Class','type'=>'dropdown','options'=>array('name'=>'filters[class]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
				
				
				
				$arrSelectOptions = $this->common_model->findAll('SELECT section.id id, section.name `name` FROM class_sections section ORDER BY section.flow asc');
			
				$arrSelectOptions = $this->selected_input_options('Section',$arrSelectOptions);
			
				$selValue = html_escape(!empty($arrFilterSelected['Section'])?$arrFilterSelected['Section']:'');
			
				$arrFilters[]  =   array('title'=>'Section','type'=>'dropdown','options'=>array('name'=>'filters[Section]','options'=>$arrSelectOptions,'value'=>$selValue,'multiple'=>'0'));
				
			}	
			else if($this->data['userType'] ==2)
			{
				$innerjoin = " inner join students ss on ss.classId = cl.id and ss.sectionId = cs.id and ss.id = ".$this->userId;
				
			}
			$query="SELECT sm.*, cl.name as class_name, cs.name as section_name FROM study_material sm inner join classes cl on cl.id = sm.class_id inner join class_sections cs on cs.id = sm.section_id ".$innerjoin."  ".$varWhereClause." ORDER BY sm.created DESC";


			$this->get_records($start_limit, $query);


			$this->data['arrFilters']   =   $arrFilters;
			$this->data['date_string']   =   '%d-%m-%Y (%D)';


			//print_r($this->data['arrResult']);die;
			//$this->load->view($this->data['view_file_path'],$this->data);

                //print_r($this->data['arrResult']);die;
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

       
        }

        function add(){

			$arrMessages=array();      
			$hasError=true;      
			if($this->input->post('submit',TRUE))
			{
					$sessData = ($this->session->all_userdata());

					$this->data['Data']['class_id'] =   $this->input->post('class_id',TRUE);
					$this->data['Data']['section_id'] =   $this->input->post('sections_id',TRUE);
					$this->data['Data']['uploaddate'] =  date("Y-m-d H:i:s");
					$this->data['Data']['subject_name'] =   $this->input->post('name',TRUE);
					$this->data['Data']['description'] =   $this->input->post('description',TRUE);
					$this->data['Data']['createdBy'] = $sessData['User']['userId'];


					if($this->input->post('isActive',TRUE))
					{
							$this->data['Data']['isActive']    =   '1';
					}
					else
					{
							$this->data['Data']['isActive']    =   '0';
					}

					$this->form_validation->set_rules('class_id', 'Class Name','required|alpha_numeric|strip_tags');                
					$this->form_validation->set_rules('sections_id', 'Section Name','required|alpha_numeric|strip_tags');
					$this->form_validation->set_rules('name', 'Subject Name','required|alpha_numeric|strip_tags');
					$this->form_validation->set_rules('description', 'Description','required|alpha_numeric|strip_tags');
					if ($this->form_validation->run() != FALSE)
					{
						if(!empty($this->data['arrRecord']['id']))
						{   
							$hasError = false;     
							$Id=$this->data['arrRecord']['id'];
							$arrMessages[]     =$this->lang->line('studymaterialupdated');
							$this->common_model->update('study_material',$this->data['Data'], array('id'=>$this->data['arrRecord']['id']));
							$this->data['arrRecord']=$this->data['Data'];
							if(!empty($_FILES)){
								$arrResponse=$this->_upload_event_pic($Id);
							}
								
						}
						else
						{
							
							$hasError = false;     
							$arrMessages[]     =$this->lang->line('studymaterialadded');
							$Id=$this->common_model->insert('study_material',$this->data['Data'], 1);
							
							if(!empty($_FILES)){
								$arrResponse=$this->_upload_event_pic($Id);
							}
						}
						 
					}else{
							$this->data['arrRecord']=$this->data['Data'];
							$arrMessages=$this->form_validation->error_array();
					}

			}

			$this->data['class_id'] = $this->common_model->findAll('SELECT class.id id, class.name `name` FROM classes class ORDER BY class.flow asc');
 
			$this->data['sections_id'] = $this->common_model->findAll('SELECT `name`, id FROM class_sections WHERE isActive=\'1\' ORDER BY flow');

			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;

			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit($study_id){


                $query="SELECT * FROM study_material WHERE id=".$study_id;

                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);


				$query='SELECT * FROM study_material_description WHERE study_material_id	='.$study_id.' AND isActive=\'1\' ';        
			
                $this->data['query']  =   $query;
                $this->data['arrsmRecord']=$this->common_model->findAll($this->data['query']);
				
				
                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                        redirect(SITE_REDIRECT_LOGGED);
                }           

                unset($this->data['query']);  
                //echo '<pre>'; print_r($this);die;
                $this->data['view_file_path']=$this->uri->segments[1].'/add'; 

                $this->add();
        }
		
		function view($study_id){


			$query="SELECT sm.*, cl.name as class_name, cs.name as section_name FROM study_material sm inner join classes cl on cl.id = sm.class_id inner join class_sections cs on cs.id = sm.section_id WHERE sm.id=".$study_id;

			$this->data['query']  =   $query;
			$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);


			$query='SELECT * FROM study_material_description WHERE study_material_id	='.$study_id.' AND isActive=\'1\' ';        
			$this->data['query']  =   $query;
			$this->data['arrsmRecord']=$this->common_model->findAll($this->data['query']);
			
			
			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
					redirect(SITE_REDIRECT_LOGGED);
			}           

			unset($this->data['query']);  
			//echo '<pre>'; print_r($this);die;
			//$this->load->view($this->data['view_file_path'],$this->data);
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));

                
        }

        private function _upload_event_pic($study_id){
		
                $arrResponse=array();
                $this->load->library('image_lib');
                //$this->form_validation->set_rules('profilePic','Event Pic','callback_validate_image');

                $eventGalleryPath=FCPATH.'public/site_content/'.$this->siteConfigName.'/syllabus/'; 
                $config = array(
                        'allowed_types'=>'gif|jpg|png|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg|jpeg',
                        'upload_path'=> $eventGalleryPath
                            );
                $this->load->library('upload');
                $filesCount = count($_FILES['files']['name']);
                for($i=0; $i<$filesCount; $i++){
                    $_FILES['eventPic']['name'] = $_FILES['files']['name'][$i];
                    $_FILES['eventPic']['type'] = $_FILES['files']['type'][$i];
                    $_FILES['eventPic']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
                    $_FILES['eventPic']['error'] = $_FILES['files']['error'][$i];
                    $_FILES['eventPic']['size'] = $_FILES['files']['size'][$i];

                    $temp = explode(".", $_FILES["eventPic"]["name"]);
                    $newfilename = $study_id.'_'.uniqid().'_'.round(microtime(true)) . '.' . end($temp);

                    $config['file_name'] = $newfilename;
                     $this->upload->initialize($config);
                    if (!$this->upload->do_upload('eventPic'))
                    {
                        $errorMsg=$this->upload->display_errors();
                        $arrResponse['error']['code']=0;
                        $arrResponse['error']['message']=$errorMsg;
                    } else {
                        //print_R();
                        $arrResponse=$arrImageUploadedData= $this->upload->data();
                        //$config['image_library'] = 'gd2';
                        $config['source_image'] = $arrImageUploadedData['full_path'];
                        $config['maintain_ratio'] = FALSE;
                        $config['create_thumb'] = FALSE;
                        $config['width']    = 400;
                        $config['height']   = 400;
                        $config['new_image'] = $eventGalleryPath.'/'.$config['file_name'];
                        $this->load->library('image_lib'); 
                        $this->image_lib->initialize($config);                        

                        if (!$this->image_lib->resize())
                        {
                            //echo $this->image_lib->display_errors();die;
                        } 

                        $arrEventGallData=array();  
                        $arrEventGallData['study_material_id']=$study_id;
                        $arrEventGallData['fileName']=$config['file_name'];  
                        $arrEventGallData['isActive']='1';
                        

                        $this->common_model->insert('study_material_description',$arrEventGallData, 1);    
                    }
                }
           
                return $arrResponse;
        }

        function gallery($eventId){

                $query="SELECT * FROM site_event WHERE id=".$eventId;

                $this->data['query']  =   $query;
                $this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

                if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
                {
                        redirect(SITE_REDIRECT_LOGGED);
                }   

                //echo '<pre>';print_r($_POST);die;
                if(!empty($_FILES)){
                        $arrResponse=$this->_upload_event_pic($eventId);
                }else if($this->input->post('eventGalleryId', TRUE)){
                    $eventGalleryId=$this->input->post('eventGalleryId', TRUE);
                    
                    $arrData=array();
                    if($this->input->post('title', TRUE)){
                        $arrData['title']=$this->input->post('title', TRUE);
                        $arrData['description']=$this->input->post('description', TRUE);
                        $arrData['isAlbumCover']=$this->input->post('isAlbumCover', TRUE);
                        $arrData['flow']=$this->input->post('flow', TRUE);

                        if(!empty($arrData['isAlbumCover'])){
                            //set all isAlbumCover to 0
                            $this->common_model->update('site_event_gallery',array('isAlbumCover'=>'0'), array('eventId'=>$eventId));

                            $this->common_model->update('site_event',array('eventGalleryId'=>$eventGalleryId), array('id'=>$eventId));
                        }
                    }else{
                        $arrData['isActive']=$this->input->post('isActive', TRUE);
                    }
                    $arrConditions=array('id'=>$eventGalleryId);

                    $this->common_model->update('site_event_gallery',$arrData, $arrConditions);
                    $this->data['arrJsonData']=array('message'=>'Event Gallery Pic has been updated');
                    $this->data['view_file_path']='json';
                }
                $this->load->helper('date');  

                $this->data['arrCss'][]   =   'css/jqueryUpload/jquery.fileupload';       
                
                $query='SELECT * FROM site_event_gallery WHERE eventId='.$eventId.' AND isActive=\'1\' ORDER BY flow ASC';        
                $this->data['query']  =   $query;
                $this->data['arrGallaryRecord']=$this->common_model->findAll($this->data['query']);
                unset($this->data['query']);
                  $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}


/* End of file book.php */
/* Location: ./application/controllers/book.php */