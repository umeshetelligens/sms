<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Parent Model Class
 * This Class Represents the Parent Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Parent
 * @author		School
 */
class Hostel_model extends MY_Model{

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
        function validate_hostel_floor_and_rooms_count($hostel_id,$floor_no,$Id){
            $sql = 'SELECT * FROM hostel_floor_details  WHERE hostel_id = '.$hostel_id.' AND floor_number = '.$floor_no.' ';  
            if($Id>0)
              $sql.=" AND id <> ".$Id;  
            //echo $sql; die();
            $numberOfRows=$this->get_total_records($sql);
                if($numberOfRows>0)
                    return false;
                else
                    return true;             
        }

}

?>
