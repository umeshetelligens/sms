<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Parent Model Class
 * This Class Represents the Parent Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Parent
 * @author		School
 */
class Hostel_room_allotment_model extends MY_Model{

        /**
        * The default constructor
        * @access	public
        */
        function __construct()
        {
                //The Call Parent constructor i.e. Model Constructor
                parent::__construct();
                //obj hold the instance of super object
                //$this->obj =& get_instance();
                $this->load->database();
        }
        
    // END Admin Hotel Model Class

    /* End of file hostel_model.php */
    /* Location: ./system/application/models/admin/hostel_model.php */
}

?>
