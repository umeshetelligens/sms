<?php

class Tasks extends MY_Controller {

 
        function __construct(){
                //The Call Parent constructor
                parent::__construct();      
                //$this->load->model('admin/user_model');
                $this->load->helper(array('form', 'url'));
                $this->load->library('form_validation');   
                $this->load->model('tasks_model');       
        }

	public function index(){
		$this->data['data'] = $this->tasks_model->dataIndex();	
		$this->load->view('tasks/index',$this->data);
	
	}
	public function listing(){
		$this->data['data'] = $this->tasks_model->dataIndex();	
		$this->load->view('tasks/index',$this->data);
	
	}
	public function create()
	{
		
		$this->data['title'] = 'create new task';
		$this->load->view('tasks/new',$this->data);

	}

	public function save(){
		$this->tasks_model->save();	
		redirect('tasks/listing');
	}

	public function done($id)
	{
		$this->tasks_model->done($id);
		redirect('tasks/listing');

			
	}	

	public function edit($id){
		$this->data['row'] = $this->tasks_model->edit($id);
		$this->load->view('tasks/edit',$this->data);

	}
	public function update(){	
	$this->tasks_model->update($_REQUEST['id']);
	//redirect('tasks/listing');
			
	}

	public function delete($id){
		$this->tasks_model->delete($id);
		redirect('tasks/listing');

	}
}