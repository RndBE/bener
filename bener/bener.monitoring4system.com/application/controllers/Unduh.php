<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Unduh extends CI_Controller {

function __construct()
	{
		parent :: __construct();
		$this->load->helper(array('url','download'));				

	}

	public function index($filename = NULL)
	{	
		$this->load->view('unduhandroid');
	}
	
	function android($filename = NULL)
		{
		force_download('unggah/bintangbano.apk',NULL);
		
	}
	function pdf($filename = NULL)
		{
		force_download('unggah/kalibrasi/567537',NULL);
	}
}
