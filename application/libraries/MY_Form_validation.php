<?php
class MY_Form_validation extends CI_Form_validation
{

    function __construct()
    {
        parent::__construct();  
        //log_message('debug', '*** Hello from MY_Form_validation ***');
    }
    

    public function error_array() {
        return $this->_error_array;
    }

}


?>