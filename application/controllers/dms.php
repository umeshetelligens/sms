<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dms extends MY_Controller {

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

         
        public function home(){
            $this->data['arrJs'][]='js/highcharts/highcharts';
            $this->data['arrJs'][]='js/highcharts/modules/data';
            $this->data['arrJs'][]='js/highcharts/modules/drilldown'; 

              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        } 
        
        public function listing($start_limit=0){
            
            $this->data['arrFilters']   =   $arrFilters;
              $this->load->view($this->data['view_file_path'], html_escape($this->security->xss_clean($this->data)));
        }
       

}

/* End of file hostel.php */
/* Location: ./application/controllers/hostel.php */        