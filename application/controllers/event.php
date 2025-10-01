<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Event extends MY_Controller {

	/**
	 * Event controller.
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
			if($this->input->get('filters',TRUE)){
				$arrFilterSelected  =   $this->input->get('filters',TRUE);
				$arrConditions  =   array();

				if(!empty($arrFilterSelected['startDate']))
					$arrConditions[]    =   'SiteEvent.eventDate>=\''.$arrFilterSelected['startDate'].'\'';

				if(!empty($arrFilterSelected['endDate']))
					$arrConditions[]    =   'SiteEvent.eventDate<=\''.$arrFilterSelected['endDate'].'\'';


				if(!empty($arrFilterSelected['name']))
					$arrConditions[]    =   'SiteEvent.name LIKE \'%'.$arrFilterSelected['name'].'%\'';


				if(count($arrConditions))
					$varWhereClause =   ' WHERE '.implode(' AND ',$arrConditions);
			}

			$query="SELECT * FROM site_event SiteEvent ".$varWhereClause." ORDER BY SiteEvent.created DESC";
			$this->get_records($start_limit, $query);

			$selValue = html_escape(!empty($arrFilterSelected['startDate'])?$arrFilterSelected['startDate']:'');
			$arrFilters[]  =   array('title'=>'Start Date','type'=>'date','options'=>array('name'=>'filters[startDate]','id'=>'filterLectureStartDate','readonly'=>'readonly','value'=>$selValue));
			
			$selValue = html_escape(!empty($arrFilterSelected['endDate'])?$arrFilterSelected['endDate']:'');
			$arrFilters[]  =   array('title'=>'End Date','type'=>'date','options'=>array('name'=>'filters[endDate]','id'=>'filterLectureEndDate','readonly'=>'readonly','value'=>$selValue));
			
			$selValue = html_escape(!empty($arrFilterSelected['name'])?$arrFilterSelected['name']:'');
			$arrFilters[]  =   array('title'=>'Event Name','type'=>'input','options'=>array('name'=>'filters[name]','value'=>$selValue));

			$this->data['arrFilters']   =   $arrFilters;
			$this->data['date_string']   =   '%d-%m-%Y (%D)';

			//print_r($this->data['arrResult']);die;
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function add(){

			$arrMessages=array();      
			$hasError=true;      
			if($this->input->post('submit',TRUE))
			{
				$this->data['Data']['name'] =   $this->input->post('name',TRUE);
				$this->data['Data']['eventDate'] =   $this->input->post('eventDate',TRUE);
				$this->data['Data']['description'] =   $this->input->post('description',TRUE);

				if($this->input->post('isActive',TRUE))
				{
						$this->data['Data']['isActive']    =   '1';
				}
				else
				{
						$this->data['Data']['isActive']    =   '0';
				}

				$this->form_validation->set_rules('name', 'Event Name','required|alpha_numeric|strip_tags');                
				$this->form_validation->set_rules('eventDate', 'Event Date','required|alpha_numeric|strip_tags');
				$this->form_validation->set_rules('description', 'Event Description','required|alpha_numeric|strip_tags');
				if ($this->form_validation->run() != FALSE)
				{
					$arrErrors=array();
					if(count($arrErrors)==0){
							$hasError=false;
							if(!empty($this->data['arrRecord']['id'])){   
									$Id=$this->data['arrRecord']['id'];

									$arrMessages[]     =$this->lang->line('eventUpdated');
									$this->common_model->update('site_event',$this->data['Data'], array('id'=>$this->data['arrRecord']['id']));
									$this->data['arrRecord']=$this->data['Data'];
									
							}else{
									$arrMessages[]     =$this->lang->line('eventAdded');
									$Id=$this->common_model->insert('site_event',$this->data['Data'], 1);
							}

							if($this->input->post('goToNext',TRUE)==1){
								redirect('/event/gallery/'.$Id);
							}

					}else{
							$this->data['arrRecord']=$this->data['Data'];
							$arrMessages=$arrErrors;
					}
				}else{
						$this->data['arrRecord']=$this->data['Data'];
						$arrMessages=$this->form_validation->error_array();
				}
			}

			$this->data['arrMessages']=$arrMessages;
			$this->data['hasError']=$hasError;
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function edit($eventId){

			$query="SELECT * FROM site_event WHERE id=".$eventId;

			$this->data['query']  =   $query;
			$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
					redirect(SITE_REDIRECT_LOGGED);
			}           

			unset($this->data['query']);  
			//echo '<pre>'; print_r($this);die;
			$this->data['view_file_path']=$this->uri->segments[1].'/add'; 

			$this->add();
        }
		
		
		

        private function _upload_event_pic($eventId){
			$arrResponse=array();
			$this->load->library('image_lib');
			//$this->form_validation->set_rules('profilePic','Event Pic','callback_validate_image');

			$eventGalleryPath=FCPATH.'/public/site_content/'.$this->siteConfigName.'/event_gallery/'; 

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
				$newfilename = $eventId.'_'.uniqid().'_'.round(microtime(true)) . '.' . end($temp);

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
					$arrEventGallData['eventId']=$eventId;
					$arrEventGallData['fileName']=$config['file_name'];  
					$arrEventGallData['isActive']='1';
					$arrEventGallData['flow']='0';  

					$this->common_model->insert('site_event_gallery',$arrEventGallData, 1);                   
				}
			}
	
			return $arrResponse;
        }

		function view($eventId){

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
			//$this->load->view($this->data['view_file_path'],$this->data);
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
		
        function gallery($eventId){

			 $query="SELECT * FROM site_event WHERE id=".$eventId;

			$this->data['query']  =   $query;
			$this->data['arrRecord']=$this->common_model->get_row_record($this->data['query']);

			if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
			{
					redirect(SITE_REDIRECT_LOGGED);
			}   

			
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
			//$this->load->view($this->data['view_file_path'], $this->security->xss_clean($this->data));
			 $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
}


/* End of file book.php */
/* Location: ./application/controllers/book.php */