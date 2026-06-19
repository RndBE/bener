<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Kamera extends CI_Controller {
function __construct()
	{
		parent :: __construct();
		$this->load->model('m_kamera');
	}



function index()
{
    $data['kamera']=$this->m_kamera->load_cam();

	$data['konten']='konten/hal_kamera';
	$this->load->view('template/site',$data);
}



}