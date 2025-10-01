<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Calendar extends MY_Controller {

    /**
     * Attendance controller.
     *
     * So any other public methods not prefixed with an underscore will
     * map to /Attendance/<method_name>
     */
    
    
        /**
        * The default constructor.
        * @access   public
        */
        
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');   
                $this->load->model('calendar_model');       
        }

    public function listing($start_limit=0) 
    {

        $this->load->view($this->data['view_file_path'], $this->data);
    }
	
    public function get_events() 
    {
     
        // Our Stand and End Dates
        $start = trim($this->input->get("start"));
        $end = trim($this->input->get("end"));

        $startdt = new DateTime('now'); // setup a local datetime
        $startdt->setTimestamp($start); // Set the date based on timestamp
        $format = $startdt->format('Y-m-d H:i:s');

        $enddt = new DateTime('now'); // setup a local datetime
        $enddt->setTimestamp($end); // Set the date based on timestamp
        $format2 = $enddt->format('Y-m-d H:i:s');

        $events = $this->calendar_model->get_events($format, $format2);

        $data_events = array();

        foreach($events->result() as $r) { 

            $data_events[] = array(
                "id" => $r->ID,
                "title" => $r->title,
                "description" => $r->description,
                "end" => $r->end,
                "start" => $r->start
            );
        }

        echo json_encode(array("events" => $data_events));
        exit();
    }

    public function add_event() 
    {
        /* Our calendar data */
        $name = trim($this->input->post("name"));
        $desc = trim($this->input->post("description"));
        $start_date = trim($this->input->post("start_date"));
        $end_date = trim($this->input->post("end_date"));

        if(!empty($start_date)) {
    
            $start_date = date('Y-m-d H:i:s',strtotime($start_date));
          
        } else {
            $start_date = date("Y-m-d H:i:s", time());
          
        }

        if(!empty($end_date)) {
          
            $end_date = date('Y-m-d H:i:s',strtotime($end_date));
           
        } else {
            $end_date = date("Y-m-d H:i:s", time());
           
        }

        $this->calendar_model->add_event(array(
            "title" => $name,
            "description" => $desc,
            "start" => $start_date,
            "end" => $end_date
            )
        );       
        redirect(SITE_ROOT_URL."/calendar/listing");
    }

    public function edit_event() 
    {
        $eventid = intval($this->input->post("eventid"));
        $event = $this->calendar_model->get_event($eventid);
        if($event->num_rows() == 0) {
            echo"Invalid Event";
            exit();
        }

        $event->row();

        /* Our calendar data */
        $name = trim($this->input->post("name"));
        $desc = trim($this->input->post("description"));
        $start_date = trim($this->input->post("start_date"));
        $end_date = trim($this->input->post("end_date"));
        $delete = intval($this->input->post("delete"));

        if(!$delete) {

            if(!empty($start_date)) {
    
            $start_date = date('Y-m-d H:i:s',strtotime($start_date));
          
        } else {
            $start_date = date("Y-m-d H:i:s", time());
          
        }

        if(!empty($end_date)) {
          
            $end_date = date('Y-m-d H:i:s',strtotime($end_date));
           
        } else {
            $end_date = date("Y-m-d H:i:s", time());
           
        }

            $this->calendar_model->update_event($eventid, array(
                "title" => $name,
                "description" => $desc,
                "start" => $start_date,
                "end" => $end_date,
                )
            );
            
        } else {
            $this->calendar_model->delete_event($eventid);
        }

         redirect(SITE_ROOT_URL."/calendar/listing");
    }

}

?>