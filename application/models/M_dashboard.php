<?php
class M_dashboard extends CI_Model {

	function __construct(){
		parent::__construct();
		
	}

	 function kategori_logger()        
	
	{
	
		$this->db->select('*');
		$this->db->from('kategori_logger');
		//$this->db->join('t_logger', 't_logger.lokasi_id = t_lokasi.id_lokasi');
		//$this->db->where('t_lokasi.user_id',$this->session->userdata('id_user'));
		
		$query=$this->db->get();
		if($query->num_rows() > 0)
		{
			return $query->result();
		}
		else
		{
			echo "Tidak Ada Kategori Logger";
			return array();
		}

	}

    function get_logger($idkat)        
	
	{
	
		$this->db->select('*');
		$this->db->from('t_logger');
		//$this->db->join('t_logger', 't_logger.lokasi_id = t_lokasi.id_lokasi');
		$this->db->where('kategori_log',$idkat);
		
		$query=$this->db->get();
		if($query->num_rows() > 0)
		{
			return $query->result();
		}
		else
		{
			echo "Tidak Ada Logger";
			return array();
		}

	}

/*	function sensor($id_logger)
	{
		$this->db->select('*');
		$this->db->from('sensor_logger');
		$this->db->where('logger_id',$id_logger);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return $query->result();
		}
		else
		{
		//	echo "Tidak ada Sensor";
			return array();
		}

	}
*/
	function parameter($id_logger)
	{
		$this->db->select('*');
		$this->db->from('parameter_sensor');
		$this->db->where('logger_id',$id_logger);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return $query->result();
		}
		else
		{
		//	echo "Tidak ada Sensor";
			return array();
		}

	}

	function dataset($id_sensor)
	{
		$this->db->where('sensorid',$id_sensor);
		$query=$this->db->get('t_dataset');
		if($query->num_rows()>0)
		{
			return $query->result();
		}
		else
		{
		//	echo "Tidak ada Sensor";
			return array();
		}


	}

	function data($id_logger,$kolom,$tabel)
	{
		$this->db->select('waktu');
		$this->db->select($kolom);
		$this->db->from($tabel);
		$this->db->where('code_logger',$id_logger);
		$this->db->limit('1');
		$this->db->order_by('waktu','desc');
		
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return $query->result();
		}
		else
		{
			//echo $id_logger;
			//echo $kolom;
			echo $tabel;
			//echo "Tidak Ada data";
			return array();
		}

	}
			
}

	

