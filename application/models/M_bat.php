<?php
class M_bat extends CI_Model {

	function __construct(){
		parent::__construct();
		
	}
 	public function m_notif($idlogger,$tabel){
	//public function m_notif(){
	  $this->db->select('sensor15');
	  $this->db->select('waktu');
	  $this->db->from($tabel);
	  $this->db->where('code_logger',$idlogger);
	  $this->db->order_by('waktu','desc');
	  $this->db->limit(1);

	  $query= $this->db->get();
	  return $query;
  }
	public function m_notif2($idlogger,$tabel) {
	//public function m_notif2() {
	$kmr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d')-1,date('Y')));

	
	//$this->db->from('kategori_logger');
	//$this->db->join('t_logger', 't_logger.katlog_id = kategori_logger.id_katlogger');
		
	

	$this->db->select('avg(sensor15) as sensor15');
	//$this->db->select('code_logger');
	//$this->db->select('max('.$this->session->userdata('field_sensor').') as max');
	$this->db->select('waktu');
	$this->db->from($tabel);
	//$this->db->where('user_id',$this->session->userdata('id_user'));
	
	$this->db->where('code_logger ',$idlogger);
	$this->db->where('waktu >=',$kmr);
	//$this->db->where('waktu','is not null');
	//$this->db->where('sensor15','is not null');
	$this->db->group_by('HOUR(waktu)');
	//$this->db->like('waktu', $this->session->userdata('analisa_bln'), 'after'); 
	//$this->db->limit($number,$offset);
	//$this->db->order_by('waktu');
	//$this->db->group_by('DAY(waktu),month(waktu),YEAR(waktu)');
	$query=$this->db->get();
	return $query;
}
/*
	public function m_notif23($idlogger)
	{
		$skr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d'),date('Y')));

		$this->db->select('code_logger');
		$this->db->select('waktu');
		$this->db->select('info2');
		$this->db->select('info3');
		$this->db->from('t_info_bat');
		
		$this->db->where('code_logger ',$idlogger);
		$this->db->where('waktu >=',$skr);
		
		$query=$this->db->get();
		return $query;	
	}
*/


//public function m_notif3($idlogger) {

//	$kmr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d')-1,date('Y')));


	//$this->db->select('sensor15');
	//$this->db->from('awlr');
	//$this->db->where('user_id',$this->session->userdata('id_user'));
	//$this->db->query("SELECT code_logger,sensor15 AS jam0 , waktu  from awlr where waktu >='".$kmr."' and code_logger='".$idlogger."' and waktu=2022-02-13 00:0:0;");
	//$this->db->where('code_logger ',$idlogger);
	//$this->db->where('waktu >=',$kmr);
	//$this->db->like('waktu', $this->session->userdata('analisa_bln'), 'after'); 
	//$this->db->limit($number,$offset);
	//$this->db->order_by('waktu');
	//$this->db->group_by('DAY(waktu),month(waktu),YEAR(waktu)');
//	$query=$this->db->get();
//	return $query;
//}
	
	
public function m_notif3($idlogger,$tabel) {
//public function m_notif3() {
	$kmr = date('Y-m-d H:i',mktime(18,0,0,date('m'),date('d')-1,date('Y')));
	$skr = date('Y-m-d H:i',mktime(05,0,0,date('m'),date('d'),date('Y')));

	$this->db->select('sensor15');
	$this->db->select('waktu');
	$this->db->from($tabel);
	$this->db->where('code_logger ',$idlogger);
	$this->db->where('waktu >=',$kmr);
	$this->db->where('waktu <=',$skr);
	
	//$this->db->order_by('waktu','desc');
	//$this->db->limit('1');
	
	$query= $this->db->get();
	return $query;

}
	
public function m_notif31($idlogger,$tabel) {
//public function m_notif31() {
	
	$kmr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d')-1,date('Y')));
	$skr = date('Y-m-d H:i',mktime(18,0,0,date('m'),date('d')-1,date('Y')));

	$this->db->select('sensor15');
	$this->db->select('waktu');
	$this->db->from($tabel);
	$this->db->where('code_logger ',$idlogger);
	$this->db->where('waktu >=',$kmr);
	$this->db->where('waktu <=',$skr);
	
	//$this->db->order_by('waktu','desc');
	//$this->db->limit('1');
	
	$query= $this->db->get();
	return $query;

} 
public function m_notif4($idlogger,$tabel) {
//public function m_notif4() {
	//$skr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d'),date('Y')));
	$skr = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d'),date('Y')));
	$km = date('Y-m-d H:i',mktime(23,0,0,date('m'),date('d'),date('Y')));


	//$this->db->select('HOUR(waktu)');
	$this->db->select('max(sensor15) as sensor15');
	$this->db->select('waktu');
	$this->db->from($tabel);
//	$this->db->where('code_logger','10014');
	$this->db->where('code_logger',$idlogger);
	$this->db->where('waktu >=',$skr);
	$this->db->where('waktu <=',$km);
	$this->db->order_by('waktu','asc');
	$this->db->group_by('HOUR(waktu)');
	//$this->db->limit('13');

	$query= $this->db->get();
	return $query;

}
public function tampil_data(){
		return $this->db->get('t_info_bat')->result_array();
	}

public function insert($data)
    {
        //insert data ke dalam tabel
        $this->db->insert('t_info_bat', $data);
    }
public function insert2() {
        $sql = sprintf("INSERT INTO t_info_bat VALUES ('%d','%s','%s')",
                        $this->code_logger,
                        $this->notif2,
                        $this->notif3);
        $this->db->query($sql);
    }
	
public function tampil_data_ById($id){


        $options=array('id'=>$id);


        $query = $this->db->get_where('t_info_bat',$options);


        $ret = $query->row();


        return $ret;


    }

public function tambahNotif(){


        $ndata = [


            'code_logger' => $this->input->post('code_logger', true),


            'notif2' => $this->input->post('notif2', true),


            'notif3' => $this->input->post('notif3')


        ];        


        $this->db->insert('t_info_bat', $ndata);


    }
public function hapusNotif($id){


        $this->db->where('id', $id);


        $this->db->delete('t_info_bat');


    }


	######### END ############
}