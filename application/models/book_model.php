<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Staff Model Class
 * This Class Represents the Staff Model in system
 * Extend the My Model(application/libraries/MY_Model
 *
 * @package      Exam
 * @author		School
 */
class Book_model extends MY_Model{

        var $table = 'book';
        var $column_order = array(null, 'accession_no','mfn','isbn','book_name','publisher_name','author_name'); //set column field database for datatable orderable
        var $column_search = array('accession_no','mfn','isbn','book_name','publisher_name','author_name'); //set column field database for datatable searchable 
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

        private function _get_datatables_query($is_damage,$is_discard,$is_damage_or_discard){
//echo json_encode($_POST); die;
                $this->db->from($this->table);

                $i = 0;
                //$this->db->group_start();
                if($is_damage_or_discard=='0'){
                        $this->db->Where('is_damage',$is_damage);
                        $this->db->Where('is_discard',$is_discard);
                }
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

        public function insert_book_data($book)
		{
		
			$almirah_id=$book['almirah_id'];
			$rack_id=$book['rack_id'];
			$mfn=$book['mfn'];
			$isbn=$book['isbn'];
			$author_name=$book['  '];			
			$book_name=$book['book_name'];			
			$classification=$book['classification'];
			$language_of_book=$book['language_of_book'];
			$class=$book['class'];
			$edition_year=$book['edition_year'];
			$accession_no=$book['accession_no'];
			$edition_no=$book['edition_no'];
			$publisher_name=$book['publisher_name'];
			$book_volume=$book['book_volume'];
			$price=$book['price'];
			$no_of_page=$book['no_of_page'];
			$subject=$book['subject'];
			
			
			$sql = 'CALL InsertBookData("'.$almirah_id.'","'.$rack_id.'","'.$mfn.'","'.$isbn.'","'.$author_name.'","'.$book_name.'","'.$classification.'","'.$language_of_book.'","'.$class.'","'.$edition_year.'","'.$accession_no.'","'.$edition_no.'","'.$publisher_name.'","'.$price.'","'.$no_of_page.'","'.$subject.'")';
			
			$result=$this->db->query($sql);
			
			
		}
		
        function get_datatables($is_damage,$is_discard,$is_damage_or_discard)
        {
                $this->_get_datatables_query($is_damage,$is_discard,$is_damage_or_discard);

                if($_POST['length'] != -1)
                        $this->db->limit($_POST['length'], $_POST['start']);
                $query = $this->db->get();
                
                return $query->result();
        }

        function count_filtered($is_damage,$is_discard,$is_damage_or_discard){
                $this->_get_datatables_query($is_damage,$is_discard,$is_damage_or_discard);
                $query = $this->db->get();
                return $query->num_rows();
        }

        public function count_all($is_damage,$is_discard,$is_damage_or_discard){
                $this->db->from($this->table);
                if($is_damage_or_discard=='0'){
                        $this->db->Where('is_damage',$is_damage);
                        $this->db->Where('is_discard',$is_discard);
                }
                return $this->db->count_all_results();
        }


        function accession_no_exist($accession_no){
            $query='SELECT * FROM book b WHERE b.accession_no=\''.$accession_no.'\'';
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function edit_accession_no_exist($accession_no,$id){
            //echo $id; die;
            $query="SELECT * FROM book b WHERE b.accession_no='".$accession_no."' AND b.id !='".$id."'";
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function check_accession_no_exist($accession_no,$param){
            //echo $id; die;
            $query="SELECT * FROM book b WHERE b.accession_no='".$accession_no."'";
            if($param=='is_damage'){
                $query .=" AND b.is_discard !='1'";
            }else{
                $query .=" AND b.is_damage=!'1'";
            }
            
            $numberOfRows=$this->get_total_records($query);
            if($numberOfRows>0)
                return true;
            else
                return false;
        }

        function member_details($library_member_id){
                $this->db->select('id, registration_id, type');
                $this->db->from('library_member');
                $this->db->where('id',$library_member_id);
                $query = $this->db->get(); 
                $library = $query->row();     
                return $library;
        }

        function library_member_details($library_member_id){
            $library = $this->member_details($library_member_id);
            if($library->type=='1'){
                $this->db->select('students.id as member_id, students.name as member_name,students.profilePic,students.registrationNo as registration_id,classes.name as member_section');
                $this->db->from('students');
                $this->db->join('classes', 'classes.id = students.classId', 'left');
                $this->db->where('students.registrationNo',$library->registration_id);
                $query = $this->db->get(); 
                $member = $query->row();
                if($member){
                  $member->type = $library->type;
                  $member->library_id = $library->id;
                }
            }else{
                $this->db->select('staffs.id as member_id, staffs.name as member_name,staffs.profilePic,staffs.id as registration_id,staff_type.name as member_section');
                $this->db->from('staffs');
                $this->db->join('staff_type', 'staff_type.id = staffs.staffTypeId', 'left');
                $this->db->where('staffs.id',$library->registration_id);
                $query = $this->db->get(); 
                $member = $query->row();
                if($member){
                  $member->type = $library->type;
                  $member->library_id = $library->id;
                }
            }

            return $member;
        }

        public function book_image($book_id){
             $this->db->select('image');
                $this->db->from('book_image');
                $this->db->where('book_id',$book_id);
                $query = $this->db->get(); 
                $member = $query->row();
        }


        public function lssued_book_details($library_member_id){
                
                $this->db->select('book_issue.id as book_issue_id, book_issue.issue_date,book_issue.due_date,book_issue.late_fine,book.accession_no,book.mfn,book.isbn,book.book_name,is_return,fine_allow_day,book_fine');
                $this->db->from('book_issue');
                $this->db->join('book', 'book.id = book_issue.book_id', 'left');
                $this->db->where('book_issue.is_return','0');
   
                $this->db->where('book_issue.library_member_id',$library_member_id);
                $query = $this->db->get(); 
                $book = $query->result();
                if(sizeof($book)){
                    $i=0;
                    foreach ($book as $row){
                        $book_image = $this->book_image($book_id);
                        if($book_image){
                            $book[$i]->book_image = $book_image->image;
                        }else{
                           $book[$i]->book_image = "";  
                        }
                        
                        $i++;
                    }  
                }               
            
            return $book;
        }

        public function check_book_issued($accession_no){
                $this->db->select('book_issue.id as book_issue_id');
                $this->db->from('book_issue');
                $this->db->join('book', 'book.id = book_issue.book_id', 'left');
                $this->db->where('book_issue.is_return','0');
                $this->db->where('book.accession_no',$accession_no);
                $query = $this->db->get(); 
                $book_issue = $query->row();     
                return $book_issue;
        }

        public function check_book_issued_by_id($book_id){
                $this->db->select('book_issue.id as book_issue_id');
                $this->db->from('book_issue');
                $this->db->join('book', 'book.id = book_issue.book_id', 'left');
                $this->db->where('book_issue.is_return','0');
                $this->db->where('book.id',$book_id);
                $query = $this->db->get(); 
                $book_issue = $query->row();     
                return $book_issue;
        }



        public function book_details($accession_no){

                $this->db->select('book.id,book.accession_no,book.mfn,book.isbn,book.book_name,book.author_name,book.publisher_name');
                $this->db->from('book');
                $this->db->where('book.accession_no',$accession_no);
                $this->db->where('book.is_discard','0');
                $this->db->where('book.is_damage','0');
				
                $query = $this->db->get(); 
                $book = $query->row();     
                return $book;

        }

       
}

?>
