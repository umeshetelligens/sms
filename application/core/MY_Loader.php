<?php
/**
 * My Loader Class
 * This Class Represents the My Loader extend the CI_Loader class.
 * have some function that used in all site admin theme
 *
 * @package     My Loader
 * @author      Schools
 */
class MY_Loader extends CI_Loader{

    public $theme = 'default';
    
    public function __construct()
    {
        parent::__construct();   
        $this->set_theme();     

    }

    private function set_theme(){
        /*$arrDbDomainConfig= unserialize(DB_DOMAIN_THEME);
        if(isset($arrDbDomainConfig[$_SERVER['HTTP_HOST']])){                
            $this->theme=$arrDbDomainConfig[$_SERVER['HTTP_HOST']];
        }else{
            $this->theme=$arrDbDomainConfig['default'];
        }*/

        //echo $this->theme; .$this->theme .'/'
        //$this->_ci_view_paths = array(FCPATH. 'application/views/'   => TRUE);
    }

}

?>