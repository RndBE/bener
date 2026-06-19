<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Analisa extends CI_Controller {

	function __construct() {
		parent::__construct();

		$this->load->model('m_analisa');
	}

	public function index()
	{
		if($this->session->userdata('logged_in'))
		{
			$dataLokasi=array();
			$this->load->library('googlemaps');
			$config['center'] = '-7.6036448,110.0228442'; 
			//	$config['zoom'] = $this->session->userdata('zoom'); //zoom value
			$config['zoom'] = "12";
			$this->googlemaps->initialize($config);
			// create marker for each province

			$lokasiLogger=$this->db->query("SELECT * FROM t_lokasi 
										JOIN t_logger ON t_logger.lokasi_logger = t_lokasi.idlokasi
										JOIN kategori_logger ON kategori_logger.id_katlogger = t_logger.kategori_log
										 ");
			foreach ($lokasiLogger->result() as $loklogger) {
				if($loklogger->id_katlogger == '5')
				{
					####-Cek Data Terakhir -##########		
					$q_dataterakhir=$this->db->query("SELECT * FROM ".$loklogger->tabel." where code_logger='".$loklogger->id_logger."' order by waktu desc limit 1");
					foreach ($q_dataterakhir->result() as $dtterakhir){

						$link_sensor=array();
						$waktu=$dtterakhir->waktu;
						$q_sensoravw=$this->db->query("SELECT * FROM sensor where logger_id='".$loklogger->id_logger."'" );
						foreach($q_sensoravw->result() as $sensoravw)
						{

							$kolom=$sensoravw->kolom;
							$nama_parameter=str_replace('_', ' ', $sensoravw->nama_sensor);
							$link=$loklogger->controller.'/set_sensor/'.$loklogger->tabel.'/'.$sensoravw->id_avw.'/'.$loklogger->nama_lokasi;
							$link_sensor[]="<td><b>".anchor($link,$nama_parameter)."</b></td>";		
						}
						if($this->m_analisa->cek_marker($loklogger->id_logger,$loklogger->tabel)->num_rows() > 0 )
						{
							//$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|00FF00|000000';
							$icon_marker=base_url()."pin_marker/".$loklogger->icon."hijau.png"; 
							$status='<p style="color:green">Koneksi Terhubung</p>';

						}
						else
						{
							//$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|FF0000|000000';
							$status='<p style="color:red">Koneksi Terputus</p>';
							$icon_marker=base_url()."pin_marker/".$loklogger->icon."merah.png"; 
						}

					}

					if (isset($loklogger->status_perbaikan) && $loklogger->status_perbaikan == 1) { $icon_marker = base_url()."pin_marker/".$loklogger->icon."coklat.png"; $status = '<p style="color:#8B5E3C"><strong>Sedang Diperbaiki</strong></p>'; }
					$marker['position'] = $loklogger->latitude.','.$loklogger->longitude;

					$content =
						"<h3 style='color:#333;'><strong>".$loklogger->nama_logger."</strong></h3>".
						"<table style='color:#333;' class='table'>".
						"<tbody>".
						"<tr>".
						"<td>Location </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->nama_lokasi."</td>".
						"</tr>".
						"<tr>".
						"<td>Latitude </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->latitude."</td>".
						"</tr>".
						"<tr>".
						"<td>Longitude </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->longitude."</td>".
						"</tr>".
						"<tr>".
						"<td>Waktu </td><td>&nbsp;: &nbsp;</td> <td>".$waktu."</td>".
						"</tr>".
						"<tr>".
						"<td>Status </td><td>&nbsp;: &nbsp;</td> <td>".$status."</td>".
						"</tr>".

						"</tbody>".
						"</table>".
						"<br/><table class='table table-bordered data-table'>".
						"<thead><tr><th>Sensor</th></tr></thead>".
						"<tr>".
						join('</tr><tr>',$link_sensor).

						"</tr></table>";


					$marker['infowindow_content'] = $content;
					$marker['title'] = $sensoravw->nama_sensor;
					$marker['icon'] = $icon_marker;
					$this->googlemaps->add_marker($marker);
				}
				########################################################### END AVW ###############################

				else{


					$totabelparam=array();
					####-Cek Data Terakhir -##########		
					$q_dataterakhir=$this->db->query("SELECT * FROM ".$loklogger->tabel." where code_logger='".$loklogger->id_logger."' order by waktu desc limit 1");
					foreach ($q_dataterakhir->result() as $dtterakhir){

						$link_sensor=array();
						$waktu=$dtterakhir->waktu;

						$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$loklogger->id_logger."'" );
						foreach($q_parameter->result() as $parameter)
						{
							$nama_parameter=str_replace('_', ' ', $parameter->nama_parameter);
							$satuan=$parameter->satuan;
							$kolomparameter=$parameter->kolom_sensor;
							if($loklogger->tabel == 't_ews')
							{
								$query_setews=$this->db->query('select * from set_ews where logger_ews = "'.$loklogger->id_logger.'"');
								foreach($query_setews->result() as $setews)
								{
									$idawlr= $setews->logger_id;
									$status_siaga= $setews->status_siaga;
								}
							}
							if($kolomparameter == 'tma_ews')
							{
								$query_awlr=$this->db->query('select * from temp_awlr where code_logger="'.$idawlr.'" ' );
								foreach($query_awlr->result() as $dtawlr)
								{
									$tma= $dtawlr->sensor1;
								}
								$dataparameter=$tma;
								$nama_lok=str_replace(' ', '_', $loklogger->nama_lokasi);
								$link=$loklogger->controller.'/set_param/'.$loklogger->tabel.'/'.$parameter->id_param.'/'.$nama_lok;
								$link_sensor[]="<td><b>".anchor($link,$nama_parameter)."</b></td><td>".$dataparameter."</td><td> ". $parameter->satuan ;
							}elseif($kolomparameter == 'status'){
								if($status_siaga=='1')
								{
									$status='Siaga 1';
								}
								elseif($status_siaga=='2')
								{
									$status='Siaga 2';
								}
								elseif($status_siaga=='3')
								{
									$status='Siaga 3';
								}
								else{
									$status='Aman';
								}
								$dataparameter=$status;
								$link_sensor[]="<td><b>".$nama_parameter."</b></td><td>".$dataparameter."</td><td> ". $parameter->satuan ;

							}else{

								$dataparameter= $dtterakhir->$kolomparameter;
								$nama_lok=str_replace(' ', '_', $loklogger->nama_lokasi);
								$link=$loklogger->controller.'/set_param/'.$loklogger->tabel.'/'.$parameter->id_param.'/'.$nama_lok;
								$link_sensor[]="<td><b>".
									anchor($link,$nama_parameter).
									"</b></td><td>".$dataparameter."</td><td> ". $parameter->satuan ;
							}
						}
					}
					if($this->m_analisa->cek_marker($loklogger->id_logger,$loklogger->tabel)->num_rows() > 0 )
					{
						//$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|00FF00|000000';
						$icon_marker=base_url()."pin_marker/".$loklogger->icon."hijau.png"; 
						$status='<p style="color:green">Koneksi Terhubung</p>';
					}
					//elseif($loklogger->status=='Off')
					else	
					{
					//	$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|FF0000|000000';
						$icon_marker=base_url()."pin_marker/".$loklogger->icon."merah.png"; 
						$status='<p style="color:red">Koneksi Terputus</p>';

					}

					if (isset($loklogger->status_perbaikan) && $loklogger->status_perbaikan == 1) { $icon_marker = base_url()."pin_marker/".$loklogger->icon."coklat.png"; $status = '<p style="color:#8B5E3C"><strong>Sedang Diperbaiki</strong></p>'; }
					$marker['position'] = $loklogger->latitude.','.$loklogger->longitude;

					$content =
						"<h3 style='color:#333;'><strong>".$loklogger->nama_logger."</strong></h3>".
						"<table style='color:#333;' class='table'>".
						"<tbody>".
						"<tr>".
						"<td>Location </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->nama_lokasi."</td>".
						"</tr>".
						"<tr>".
						"<td>Latitude </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->latitude."</td>".
						"</tr>".
						"<tr>".
						"<td>Longitude </td><td>&nbsp;: &nbsp;</td> <td>".$loklogger->longitude."</td>".
						"</tr>".
						"<tr>".
						"<td>Waktu </td><td>&nbsp;: &nbsp;</td> <td>".$waktu."</td>".
						"</tr>".
						"<tr>".
						"<td>Status </td><td>&nbsp;: &nbsp;</td> <td>".$status."</td>".
						"</tr>".

						"</tbody>".
						"</table>".
						"<br/><table class='table table-bordered data-table'>".
						"<thead><tr><th>Parameter</th><th>Value</th><th>Satuan</th></tr></thead>".
						"<tr>".
						join('</tr><tr>',$link_sensor).

						"</tr></table>";


					$marker['infowindow_content'] = $content;
					$marker['title'] = $loklogger->nama_lokasi;
					$marker['icon'] = $icon_marker;
					$this->googlemaps->add_marker($marker);
				}
			}

			$data['map'] = $this->googlemaps->create_map();
			$data['konten']="konten/back/v_analisa";
			$this->load->view('template_admin/site_back',$data);
		}
		else
		{
			redirect('login');
		}

	}

	################### Lokasi Marker #################
	public function lokasi()
	{
		$dataLokasi=array();

		$lokasiLogger=$this->db->query("SELECT * FROM t_lokasi 
										JOIN t_logger ON t_logger.lokasi_logger = t_lokasi.idlokasi
										JOIN kategori_logger ON kategori_logger.id_katlogger = t_logger.kategori_log
										 ");

	}
	function combologgerpos()
	{
		$set =explode(',',$this->input->post('id_logger'));
		$idlogger=$set[0];
		$controller=$set[1];
		$tabel=$set[2];

		redirect($controller.'/set_sensorcombo/'.$idlogger.'?tabel='.$tabel);
	}

	function combologger()
	{
		$set =explode(',',$this->input->post('id_logger'));
		$idlogger=$set[0];
		$tabel=$set[1];
		$nama_logger=$set[2];
		$datasensor=$this->sensor($idlogger,$tabel);
		$sensor=array();
		foreach ($datasensor as $value) {
			# code...
			//echo $value->idSensor.' '.$value->fieldSensor.' '.$value->namaSensor;
			$this->session->set_userdata('idlogger',$idlogger);
			$this->session->set_userdata('idsensor',$value->idSensor);
			$this->session->set_userdata('tabel',$tabel);
			$this->session->set_userdata('nmlogger',$nama_logger);
			$tgl=date('Y-m-d');
			$this->session->set_userdata('pada',$tgl);
			$this->session->set_userdata('data','hari');

		}

		redirect('analisa/analisa_data');



	}

	public function sensor($idlogger,$tabel)
	{
		$url="https://api.beacontelemetry.com/menu/sensorweb?idlogger=".$idlogger."&tabel=".$tabel."";
		$get_url = file_get_contents($url);
		$data = json_decode($get_url);
		return $data;

	}


	public function menusensor($idlogger)
	{
		$url="https://api.beacontelemetry.com/menu/sensor?idlogger=".$idlogger."";
		$get_url = file_get_contents($url);
		$data = json_decode($get_url);
		return $data;

	}

	function load_analisa()
	{
		$id_logger=$this->uri->segment(3);
		$id_sensor=$this->uri->segment(4);

		$this->session->set_userdata('idlogger',$id_logger);
		$this->session->set_userdata('idsensor',$id_sensor);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		redirect('analisa/analisa_data');


	}

	function set_sensor()
	{
		$this->session->unset_userdata('idsensor');
		$this->session->set_userdata('idsensor',$this->input->post('mnsensor'));
		redirect('analisa/analisa_data');
	}

	function sesi_data()
	{
		if($this->input->post('data')=='hari')
		{
			$tgl=date('Y-m-d');
			$this->session->set_userdata('pada',$tgl);
		}
		elseif($this->input->post('data')=='bulan')
		{
			$tgl=date('Y-m');
			$this->session->set_userdata('pada',$tgl);

		}
		elseif($this->input->post('data')=='tahun')
		{
			$tgl=date('Y');
			$this->session->set_userdata('pada',$tgl);

		}
		$this->session->set_userdata('data',$this->input->post('data'));
		redirect('analisa/analisa_data');
	}

	function settgl()
	{
		$tgl=str_replace('/', '-', $this->input->post('tgl'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('analisa/analisa_data');
	}

	function setbulan()
	{
		$tgl=str_replace('/', '-', $this->input->post('tgl'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('analisa/analisa_data');
	}

	function settahun()
	{
		$tgl=str_replace('/', '-', $this->input->post('tgl'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('analisa/analisa_data');
	}

	function analisa_data()
	{

		if($this->session->userdata('logged_in'))
		{
			if($this->session->userdata('data')=='hari')
			{
				$data['data_sensor']=$this->pertanggal($this->session->userdata('idlogger'),$this->session->userdata('idsensor'),$this->session->userdata('pada'),$this->session->userdata('tabel'));
			}
			elseif($this->session->userdata('data')=='bulan')
			{
				$data['data_sensor']=$this->perbulan($this->session->userdata('idlogger'),$this->session->userdata('idsensor'),$this->session->userdata('pada'),$this->session->userdata('tabel'));

			}elseif($this->session->userdata('data')=='tahun')
			{
				$data['data_sensor']=$this->pertahun($this->session->userdata('idlogger'),$this->session->userdata('idsensor'),$this->session->userdata('pada'),$this->session->userdata('tabel'));

			}


			$data['menu_sensor']=$this->menusensor($this->session->userdata('idlogger'));
			$data['konten']='konten/back/analisa_graft';
			$this->load->view('template_admin/site_back',$data);
		}
		else
		{
			redirect('login');
		}
	}

	function pertanggal($id_logger,$idsensor,$tgl,$tabel)
	{
		$url="https://api.beacontelemetry.com/analisa/analisapertanggalweb?idlogger=".$id_logger."&idsensor=".$idsensor."&tanggal=".$tgl."&tabel=".$tabel."";
		$get_url = file_get_contents($url);
		$data = json_decode($get_url);
		return $data;
		//echo $get_url;

	}

	function perbulan($id_logger,$idsensor,$tgl,$tabel)
	{
		$url="http://api.beacontelemetry.com/analisa/analisaperbulanweb?idlogger=".$id_logger."&idsensor=".$idsensor."&tanggal=".$tgl."&tabel=".$tabel."";
		$get_url = file_get_contents($url);
		$data = json_decode($get_url);
		return $data;

	}

	function pertahun($id_logger,$idsensor,$tgl,$tabel)
	{
		$url="http://api.beacontelemetry.com/analisa/analisapertahunweb?idlogger=".$id_logger."&idsensor=".$idsensor."&tahun=".$tgl."&tabel=".$tabel."";
		$get_url = file_get_contents($url);
		$data = json_decode($get_url);
		return $data;

	}

	function tampil_semua_sesi() {
		echo "<pre>";
		echo print_r($_SESSION); // or echo print_r($_SESSION);  $this->session()
		echo "</pre>";
	}


}
