<?php

error_reporting(0);
class Demo extends CI_Controller {
	public function __construct() {
		parent::__construct();
	}
	
	public function index() {	
	    if (empty($_SESSION['log_userid'])) {
            redirect('master');   
            return;
	    }
	    
		$this->load->view('demo');
	}
	
	function test() {
	    echo '<h2>Testing this!</h2>';
	    return;
	}
}

?>