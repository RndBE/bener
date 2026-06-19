<?php
class M_kamera extends CI_Model {

	function __construct(){
		parent::__construct();
		
	}
//posisi map admin

	function load_cam()
	{

		$query=$this->db->get('t_kamera');
		return $query;
	}
	

 
}