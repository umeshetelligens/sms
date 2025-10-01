<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Library extends MY_Controller {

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
                $this->load->model('Library_model','library');       
        }

        function addmember(){

            $arrMessages = array();      
            $hasError = true;      
            if($this->input->post('submit',TRUE)){

                $this->data['arrRecord']['name']            =   $this->input->post('name',TRUE);
                $this->data['arrRecord']['registration_id'] =   $this->input->post('registration_id',TRUE);
                $this->data['arrRecord']['type']            =   $this->input->post('type',TRUE);
                
                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('registration_id', 'Registration Id','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('type', 'Type','required|alpha_numeric|strip_tags');
              
                if ($this->form_validation->run() != FALSE){

                    if($this->library->member_exist($this->data['arrRecord']['registration_id'],$this->data['arrRecord']['type'])){
                        $arrErrors[]=$this->lang->line('memberNoExist');
                    }

                    if(count($arrErrors)>0){
                        //$this->data['message']=implode('<br/>',$arrErrors);
                        $arrMessages=$arrErrors;
                    }else{
                        $this->data['Data']=$this->data['arrRecord'];
                        $Id = $this->library->insert('library_member',$this->data['Data'], 1);
                        $arrMessages[] = $this->lang->line('memberAdded');
                        $hasError      = false;   
                    }
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }

            }

            $this->data['arrMessages']=$arrMessages;
            $this->data['hasError']=$hasError;

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }

        function editmember($id){
            $arrMessages=array();
            $hasError= true;

            $query = "SELECT * FROM library_member WHERE id=".$id;
           
            $this->data['query']     =   $query;

            $this->data['arrRecord'] = $this->library->get_row_record($this->data['query']);
            if(!is_array($this->data['arrRecord']) || count($this->data['arrRecord'])==0)
            {
                redirect(SITE_REDIRECT_LOGGED);
            }

            if($this->input->post('submit',TRUE)){
                $this->data['arrRecord']['name']            =   $this->input->post('name',TRUE);
                $this->data['arrRecord']['registration_id'] =   $this->input->post('registration_id',TRUE);
                $this->data['arrRecord']['type']            =   $this->input->post('type',TRUE);

                $this->form_validation->set_rules('name', 'Name','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('registration_id', 'Registration Id','required|alpha_numeric|strip_tags');
                $this->form_validation->set_rules('type', 'Type','required|alpha_numeric|strip_tags');

                if ($this->form_validation->run() != FALSE){
                    $this->data['Data']=$this->data['arrRecord'];

                    if($this->library->edit_member_exist($this->data['arrRecord']['registration_id'],$id,$this->data['arrRecord']['type'])){
                        $arrErrors[]=$this->lang->line('memberNoExist');
                    }

                    if(count($arrErrors)>0){
                        $arrMessages=$arrErrors;
                    }else{
                        $arrMessages[] = $this->lang->line('memberUpdated');
                        $hasError      = false;
                        $studentId     = $this->library->update('library_member',$this->data['Data'], array('id'=>$id));
                    }
                }else{
                    $arrMessages=$this->form_validation->error_array();
                }
    
            }

            $this->data['arrMessages'] = $arrMessages;
            $this->data['hasError']    = $hasError;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }


        public function getlibrarymember(){
                $list = $this->library->get_datatables();
                $data = array();
                $no = $_POST['start'];
                foreach ($list as $book) {

                    $type = 'Student';

                    if($book->type=='1'){
                        $type = 'Student';
                    }else if ($book->type=='2') {
                        $type = 'Faculty';
                    }else{
                        $type = 'Employee';
                    }
                    $no++;
                    $row = array();
                    $row[] = $no;
                    $row[] = $book->id;
                    $row[] = $book->registration_id;
                    $row[] = $book->name;
                    $row[] = $type;
                    $row[] = '<a class="btn btn-success" href="'.SITE_ROOT_URL.'/library/editmember/'.$book->id.'"><i class="fa fa-pencil"></i> Edit<span></span></a>';
                    $data[] = $row;
                }

                $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->library->count_all(),
                        "recordsFiltered" => $this->library->count_filtered(),
                        "data" => $data,
                );
                //output to json format
                echo json_encode($output);
        }

       

       
    

}


/* End of file book.php */
/* Location: ./application/controllers/book.php */