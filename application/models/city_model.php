<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * City Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      School
 * @author		Deepesh
 */
class City_model extends MY_Model{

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
        
        
        
        function get_cities($countryId, $stateId){
            $query='SELECT * FROM cities WHERE countryId='.$countryId.' AND stateId='.$stateId.' AND isActive=\'1\' ORDER BY name';
			
            $arrData=$this->findAll($query);
            return $arrData;
        }
        
        
        
        
// END City Model Class

/* End of file exam_model.php */
/* Location: ./system/application/models/admin/exam_model.php */
}

?>
