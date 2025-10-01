<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class sms_api extends REST_Controller {

    	/**
    	 * sms_ajax controller.
    	 *
    	 * So any other public methods not prefixed with an underscore will
    	 * @see http://codeigniter.com/user_guide/general/urls.html
    	* The default constructor for sms_ajax class.
        * @access	public
        */
		
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
               
        }

        public function test_api(){  
       // echo "umesh";die; 
        $users = array(
            1 => array('id' => 1, 'name' => 'Some Guy', 'email' => 'example1@example.com', 'fact' => 'Loves swimming'),
            2 => array('id' => 2, 'name' => 'Person Face', 'email' => 'example2@example.com', 'fact' => 'Has a huge face'),
            3 => array('id' => 3, 'name' => 'Scotty', 'email' => 'example3@example.com', 'fact' => 'Is a Scott!'),
        );
        $this->response(array('error' => 'User could not be found'), 404);
           
        }
}
