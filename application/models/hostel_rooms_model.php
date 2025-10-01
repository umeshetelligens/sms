<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Parent Model Class
 * This Class Represents the Parent Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Parent
 * @author		School
 */
class Hostel_rooms_model extends MY_Model{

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

        function validate_room_count($hostel_floor_detail_id,$room_id){
            $query = 'SELECT * FROM hostel_floor_details HFD WHERE  id = \''.$hostel_floor_detail_id.'\' LIMIT 1  ';
            $floor_details = $this->get_row_record($query);
            $no_of_rooms = $floor_details['no_of_rooms_on_floor'];
            $floor_details_id = $floor_details['id'];
            
            //Count the added rooms on the floor 
             $query2 = 'SELECT count(*) as cnt FROM hostel_rooms  WHERE  hostel_floor_detail_id = \''.$hostel_floor_detail_id.'\'   ';
             if($room_id>0)
              $query2.=" AND id <> ".$room_id; 
                         
             $query2.=" LIMIT 1";            
             $floor_room_details = $this->get_row_record($query2);
             $no_of_rooms_added = $floor_room_details['cnt'];
            
            if($no_of_rooms_added>=$no_of_rooms)
                return false;
            else
                return true;
        }
        function generate_room_numbers($hostel_floor_detail_id){
            //Count the added rooms on the floor 
              $query2 = 'SELECT count(*) as cnt, hostel_floor_details.floor_number as floor_no FROM hostel_rooms  inner join hostel_floor_details on hostel_rooms.hostel_floor_detail_id = hostel_floor_details.id WHERE  hostel_floor_detail_id = \''.$hostel_floor_detail_id.'\' LIMIT 1  ';
             $floor_room_details = $this->get_row_record($query2);
              $no_of_rooms_added = $floor_room_details['cnt'];
             
             $floor_number = $floor_room_details['floor_no'];
             //Adding room no 
             $adding_room_no = (1000*$floor_number) + ($no_of_rooms_added+1);
             return $adding_room_no;
             
            
        }
}

?>
