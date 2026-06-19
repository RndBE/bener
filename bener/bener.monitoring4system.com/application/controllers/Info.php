<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Info extends CI_Controller {
	
	public function index()
	{
		$data['konten']='konten/hal_tentang';
		$this->load->view('template/site',$data);
	}
}
