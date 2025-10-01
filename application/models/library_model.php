<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Staff Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Exam
 * @author		School
 */
class Library_model extends MY_Model{

        var $table = 'library_member';
        var $column_order = array(null, 'name','registration_id','type'); //set column field database for datatable orderable
        var $column_search = array('name','registration_id','type'); //set column field database for datatable searchable 
        var $order = array('id' => 'asc'); // default order 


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

        private function _get_datatables_query(){
//echo json_encode($_POST); die;
                $this->db->from($this->table);

                $i = 0;
                //$this->db->group_start();
              
                $where ='';
                foreach ($this->column_search as $item){

                        if($_POST['search']['value']){
                                
                                if($i===0){
                                    //$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                                    //$this->db->like($item, $_POST['search']['value']);
                                    $where .= "(".$item." like '%".$_POST['search']['value']."%'";

                                   // $this->db->where("(".$item." Like '".$_POST['search']['value']."' ", NULL, FALSE)
                                     
                                }else{
                                        $where .= " or ".$item." like '%".$_POST['search']['value']."%'";
                                    //$this->db->or_like($item, $_POST['search']['value']);
                                }

                                if(count($this->column_search) - 1 == $i){ //last loop
                                         $where .= ")";
                                //  $this->db->group_end(); //close bracket
                                }
                        }
                        $i++;
                }
                if($where !=''){
                $this->db->where($where);
                }
                
                if(isset($_POST['order'])){
                    $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
                } else if(isset($this->order)){
                    $order = $this->order;
                    $this->db->order_by(key($order), $order[key($order)]);
                }

                

               
        }

        function get_datatables()
        {
                $this->_get_datatables_query();

                if($_POST['length'] != -1)
                        $this->db->limit($_POST['length'], $_POST['start']);
                $query = $this->db->get();
                
                return $query->result();
        }

        function count_filtered(){
                $this->_get_datatables_query();
                $query = $this->db->get();
                return $query->num_rows();
        }

        public function count_all(){
                $this->db->from($this->table);
                return $this->db->count_all_results();
        }


        function member_exist($member_registration_id,$type){
            
            $query = "SELECT * FROM ".$this->table."  WHERE registration_id='".$member_registration_id."' AND type='".$type."'";
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function edit_member_exist($member_registration_id,$id,$type){
            //echo $id; die;
            $query = "SELECT * FROM ".$this->table."  WHERE registration_id='".$member_registration_id."' AND type='".$type."' AND id !='".$id."'";
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }     
       
}

?>
