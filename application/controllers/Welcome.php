<?php
error_reporting(0);
class Welcome extends CI_Controller {

	
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model("Welcome_mod");
		//$this->load->model("Master_mod");	
	}
	
	public function index()
	{	
	    redirect('/docs');
	    /*
		$data['main_types'] = $this->Welcome_mod->get_main_types();
		$data['diamond_shapes'] = $this->Welcome_mod->get_diamond_shapes();
		$data['diamond_quality'] = $this->Welcome_mod->get_diamond_quality();
		$data['metal_color'] = $this->Welcome_mod->get_metal_color();
		$data['metal_karat'] = $this->Welcome_mod->get_metal_karat();
		$data['ring_size'] = $this->Welcome_mod->get_ring_size();
		$this->load->view('index', $data);
		*/
	}
}