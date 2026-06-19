<?php
class M_ews extends CI_Model {

	function __construct(){
		parent::__construct();
		
	}
	
	function update_ews($logger_ews,$data)
	{
		$this->db->where('logger_ews', $logger_ews);
		$this->db->update('set_ews', $data);
	}
	


}