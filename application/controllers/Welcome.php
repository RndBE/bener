<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -  
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		$data = $this->db->join('t_lokasi', 't_logger.lokasi_logger=t_lokasi.idlokasi')->join('kategori_logger', 't_logger.kategori_log=kategori_logger.id_katlogger')->get('t_logger')->result_array();
		$date_now = date('Y:m:d H:i:s');
		$date = date('Y-m-d H:i:s', strtotime('-1 hour', strtotime($date_now)));

		$lebih2=date('Y-m-d H:i', strtotime($date_now. ' +1 minutes'));
		$kurang2=date('Y-m-d H:i', strtotime($date_now. ' -5 minutes'));

		foreach($data as $key => $val){
			$data[$key]['status'] = 'aktif';
			$data[$key]['sumber'] = 'Bener';
			$data[$key]['web'] = base_url()."editinfo/edit/".$val['id'];

			$queryloggerwaktu=$this->db->query('select * from temp_waktu  where id_logger="'.$val['id_logger'].'"');
			foreach ($queryloggerwaktu->result() as $logwaktu) {
				$server_lama=$logwaktu->waktu_server_lama;
				$logger_lama=$logwaktu->waktu_logger_lama;

				$lebih_lama=date('Y-m-d H:i', strtotime($server_lama. ' +3 minutes'));
				$kurang_lama=date('Y-m-d H:i', strtotime($server_lama. ' -5 minutes'));
			}

			if($val['kategori_log'] == '1'){
				$waktu = $this->db->get_where('temp_awlr', array('code_logger'=> $val['id_logger']))->row();
				$data[$key]['waktu'] = $waktu->waktu;
				if($waktu->waktu < $date ){
					$data[$key]['status'] = 'nonaktif';
				}

				if($waktu->waktu < $kurang2){
					if($waktu->waktu < $date ){
						$data[$key]['srtc'] = 'nonaktif';
					} 				
					if ($logger_lama < $kurang_lama) {
						$data[$key]['srtc'] = 'RTC Telat'; }
					elseif ($logger_lama > $kurang_lama) {
						$data[$key]['srtc'] = 'Data Tidak Lancar'; }
					else {
						$data[$key]['srtc'] = 'Belum Diketahui';
					}
				} elseif($waktu->waktu > $lebih2){
					$data[$key]['srtc'] = '> toleransi';
				} else {
					$data[$key]['srtc'] = 'Normal';
				}
			}elseif($val['kategori_log'] == '2'){
				$waktu = $this->db->get_where('temp_ews', array('code_logger'=> $val['id_logger']))->row();
				$data[$key]['waktu'] = $waktu->waktu;
				if($waktu->waktu < $date ){
					$data[$key]['status'] = 'nonaktif';
				}

				if($waktu->waktu < $kurang2){
					if($waktu->waktu < $date ){
						$data[$key]['srtc'] = 'nonaktif';
					}
					if ($logger_lama < $kurang_lama) {
						$data[$key]['srtc'] = 'RTC Telat'; }
					elseif ($logger_lama > $kurang_lama) {
						$data[$key]['srtc'] = 'Data Tidak Lancar'; }
					else {
						$data[$key]['srtc'] = 'Belum Diketahui';
					}
				} elseif($waktu->waktu > $lebih2){
					$data[$key]['srtc'] = '> toleransi';
				} else {
					$data[$key]['srtc'] = 'Normal'; }
			}
		}
		echo json_encode($data);
	}

		public function input_phone()
	{
		$data = $this->db->join('t_info','t_info.logger_id = t_logger.id_logger')->get('t_logger')->result_array();

		echo json_encode($data);
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */