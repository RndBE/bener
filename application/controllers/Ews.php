<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ews extends CI_Controller {

	function __construct() {
		parent::__construct();

		//	$this->load->model('m_analisa');
		$this->load->model('m_ews');
	}
	function set_sensordash()
	{

		$tabel=$this->input->get('tabel');
		//$idsensor=$this->input->get('idavw');
		$idparam=$this->input->get('id_param');
		$this->session->set_userdata('tabel',$tabel);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$idparam."'");
		if($q_parameter->num_rows() > 0)
		{
			$parameter = $q_parameter->row();
			//data hasil seleksi dimasukkan ke dalam $session
			$session = array(
				'idlogger' => $parameter->logger_id,
				'idparameter' => $parameter->id_param,
				'nama_parameter' => $parameter->nama_parameter,
				'kolom' => $parameter->kolom_sensor,
				'satuan'=>$parameter->satuan
			);
			//data dari $session akhirnya dimasukkan ke dalam session
			$this->session->set_userdata($session);
			$querylogger=$this->db->query('select * from t_logger INNER JOIN t_lokasi ON t_logger.lokasi_logger=t_lokasi.idlokasi where id_logger="'.$parameter->logger_id.'";');
			$log=$querylogger->row();
			$lokasilog=$log->nama_lokasi;
			$this->session->set_userdata('namalokasi',$lokasilog);
		}

		redirect('ews/analisa');
	}
	function set_sensorcombo()
	{

		$tabel=$this->input->get('tabel');
		$idlog=$this->uri->segment(3);
		//$idsensor=$this->input->get('idavw');
		//$idparam=$this->input->get('id_param');
		$this->session->set_userdata('tabel',$tabel);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlog."' limit 1");
		if($q_parameter->num_rows() > 0)
		{
			$parameter = $q_parameter->row();
			//data hasil seleksi dimasukkan ke dalam $session
			$session = array(
				'idlogger' => $parameter->logger_id,
				'idparameter' => $parameter->id_param,
				'nama_parameter' => $parameter->nama_parameter,
				'kolom' => $parameter->kolom_sensor,
				'satuan'=>$parameter->satuan
			);
			//data dari $session akhirnya dimasukkan ke dalam session
			$this->session->set_userdata($session);
			$querylogger=$this->db->query('select * from t_logger INNER JOIN t_lokasi ON t_logger.lokasi_logger=t_lokasi.idlokasi where id_logger="'.$parameter->logger_id.'";');
			$log=$querylogger->row();
			$lokasilog=$log->nama_lokasi;
			$this->session->set_userdata('namalokasi',$lokasilog);
		}

		redirect('ews/analisa');
	}
	function set_param()
	{
		$tabel=$this->uri->segment(3);
		$idparam=$this->uri->segment(4);
		$lok=str_replace('_', ' ', $this->uri->segment(5));
		$this->session->set_userdata('namalokasi',$lok);
		$this->session->set_userdata('tabel',$tabel);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$idparam."'");
		if($q_parameter->num_rows() > 0)
		{
			$parameter = $q_parameter->row();
			//data hasil seleksi dimasukkan ke dalam $session
			$session = array(
				'idlogger' => $parameter->logger_id,
				'idparameter' => $parameter->id_param,
				'nama_parameter' => $parameter->nama_parameter,
				'kolom' => $parameter->kolom_sensor,
				'satuan'=>$parameter->satuan
			);
			//data dari $session akhirnya dimasukkan ke dalam session
			$this->session->set_userdata($session);
		}
		redirect('ews/analisa');
	}



	public function menusensor($idlogger)
	{
		$data=array();
		$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlogger."' and kolom_sensor != 'status'");
		foreach($q_parameter->result() as $param)
		{
			$data[]=array(
				'idSensor'=>$param->id_param,'namaSensor'=>$param->nama_parameter,'fieldSensor'=>$param->kolom_sensor
			);
		}

		$data_param = json_encode($data);
		return json_decode($data_param);
	}

	function set_sensor()
	{
		$q_parameter=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$this->input->post('mnsensor')."'");
		if($q_parameter->num_rows() > 0)
		{
			$parameter = $q_parameter->row();
			//data hasil seleksi dimasukkan ke dalam $session
			$session = array(
				'idlogger' => $parameter->logger_id,
				'idparameter' => $parameter->id_param,
				'nama_parameter' => $parameter->nama_parameter,
				'kolom' => $parameter->kolom_sensor,
				'satuan'=>$parameter->satuan
			);
			//data dari $session akhirnya dimasukkan ke dalam session
			$this->session->set_userdata($session);
		}
		redirect('ews/analisa');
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
		redirect('ews/analisa');
	}

	function settgl()
	{
		$tgl=str_replace('/', '-', $this->input->post('tgl'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('ews/analisa');
	}

	function setbulan()
	{
		$tgl=str_replace('/', '-', $this->input->post('bulan'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('ews/analisa');
	}

	function settahun()
	{
		$tgl=str_replace('/', '-', $this->input->post('bulan'));
		$this->session->set_userdata('pada',$tgl);	
		redirect('ews/analisa');
	}

	function analisa()
	{

		if($this->session->userdata('logged_in'))
		{
			if($this->session->userdata('data')=='hari')
			{
				$data=array();
				$min=array();
				$max=array();

				$sensor=$this->session->userdata('kolom');				

				if($sensor=='tma_ews')
				{
					$query_setews = $this->db->query("SELECT * FROM set_ews where logger_ews='".$this->session->userdata('idlogger')."' ;");
					foreach($query_setews->result() as $key_ews)
					{
						$idlogews=$key_ews->logger_id;
					}
					$tabel="awlr";
					$idlogger=	$idlogews;
					$sensor='sensor1';
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$sensor.')as '.$nama_sensor;
				}
				else{
					$tabel=$this->session->userdata('tabel');
					$idlogger=	$this->session->userdata('idlogger');
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
				}

				$satuan=$this->session->userdata('satuan');		

				$query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$this->session->userdata('pada')."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
				if(preg_match("/debit/i", $this->session->userdata('nama_parameter'))){
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".number_format(1380*(pow($datalog->$nama_sensor/100,2.5)),2)."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".number_format(1380*(pow($datalog->min/100,2.5)),2).",". number_format(1380*(pow($datalog->max/100,2.5)),2) ."]";
					}
				}
				else{
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".number_format($datalog->$nama_sensor,3) ."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $datalog->min.",". $datalog->max ."]";

					}
				}

				if(empty($range))
				{
					$dataAnalisa=array(
						'idLogger' =>$this->session->userdata('idlogger'),
						'namaSensor' =>$nama_sensor,
						'satuan'=>$satuan,
						'data'=>$data,
						'nosensor'=>$sensor,
						'range'=>null,
						'tooltip'=>"Waktu %d-%m-%Y %H:%M"				
					);
				}
				else
				{
					$dataAnalisa=array(
						'idLogger' =>$this->session->userdata('idlogger'),
						'namaSensor' =>$nama_sensor,
						'satuan'=>$satuan,
						'data'=>$data,
						'nosensor'=>$sensor,
						'range'=>$range,
						'tooltip'=>"Waktu %d-%m-%Y %H:%M"				
					);
				}

				$dataparam=json_encode($dataAnalisa);
				$data['data_sensor']=json_decode($dataparam);
			}
			elseif($this->session->userdata('data')=='bulan')
			{
				$data=array();
				$min=array();
				$max=array();
				$range = array();
				$sensor=$this->session->userdata('kolom');				
				if($sensor=='tma_ews')
				{
					$query_setews = $this->db->query("SELECT * FROM set_ews where logger_ews='".$this->session->userdata('idlogger')."' ;");
					foreach($query_setews->result() as $key_ews)
					{
						$idlogews=$key_ews->logger_id;
					}
					$tabel="awlr";
					$idlogger=	$idlogews;
					$sensor='sensor1';
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$sensor.')as '.$nama_sensor;
				}
				else{
					$tabel=$this->session->userdata('tabel');
					$idlogger=	$this->session->userdata('idlogger');
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
				}			
				$satuan=$this->session->userdata('satuan');		

				$query_data = $this->db->query("SELECT DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$this->session->userdata('pada')."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
				if(preg_match("/debit/i", $this->session->userdata('nama_parameter'))){
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".number_format(1380*(pow($datalog->$nama_sensor/100,2.5)),2)."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".number_format(1380*(pow($datalog->min/100,2.5)),2).",". number_format(1380*(pow($datalog->max/100,2.5)),2) ."]";
					}
				}
				else{
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".number_format($datalog->$nama_sensor,3) ."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". $datalog->min.",". $datalog->max ."]";

					}
				}


				$dataAnalisa=array(
					'idLogger' =>$this->session->userdata('idlogger'),
					'namaSensor' =>$nama_sensor,
					'satuan'=>$satuan,
					'data'=>$data,
					'nosensor'=>$sensor,
					'range'=>$range,
					'tooltip'=>"Tanggal %d-%m-%Y"				
				);
				$dataparam=json_encode($dataAnalisa);
				$data['data_sensor']=json_decode($dataparam);

			}elseif($this->session->userdata('data')=='tahun')
			{
				$data=array();
				$min=array();
				$max=array();

				$sensor=$this->session->userdata('kolom');				
				if($sensor=='tma_ews')
				{
					$query_setews = $this->db->query("SELECT * FROM set_ews where logger_ews='".$this->session->userdata('idlogger')."' ;");
					foreach($query_setews->result() as $key_ews)
					{
						$idlogews=$key_ews->logger_id;
					}
					$tabel="awlr";
					$idlogger=	$idlogews;
					$sensor='sensor1';
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$sensor.')as '.$nama_sensor;
				}
				else{
					$tabel=$this->session->userdata('tabel');
					$idlogger=	$this->session->userdata('idlogger');
					$nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
					$select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
				}

				$satuan=$this->session->userdata('satuan');		

				$query_data = $this->db->query("SELECT MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$this->session->userdata('pada')."%' group by MONTH(waktu),YEAR(waktu);");
				if(preg_match("/debit/i", $this->session->userdata('nama_parameter'))){
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".number_format(1380*(pow($datalog->$nama_sensor/100,2.5)),2)."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".number_format(1380*(pow($datalog->min/100,2.5)),2).",". number_format(1380*(pow($datalog->max/100,2.5)),2) ."]";
					}
				}
				else{
					foreach($query_data->result() as $datalog)
					{
						//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".number_format($datalog->$nama_sensor,3) ."]";
						$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". $datalog->min.",". $datalog->max ."]";

					}
				}


				$dataAnalisa=array(
					'idLogger' =>$this->session->userdata('idlogger'),
					'namaSensor' =>$nama_sensor,
					'satuan'=>$satuan,
					'data'=>$data,
					'nosensor'=>$sensor,
					'range'=>$range,
					'tooltip'=>"Tanggal %d-%m-%Y"				
				);
				$dataparam=json_encode($dataAnalisa);
				$data['data_sensor']=json_decode($dataparam);
			}


			$data['menu_sensor']=$this->menusensor($this->session->userdata('idlogger'));
			$data['konten']='konten/back/analisa_ews';
			$this->load->view('template_admin/site_back',$data);
		}
		else
		{
			redirect('login');
		}
	}

	public function edit_siaga()
	{
		$logger=$this->session->userdata('idlogger');
		$data=array(
			//'logger_ews'=>$this->input->post('logger_tujuan'),
			'siaga1'=>$this->input->post('siaga1'),
			'siaga2'=>$this->input->post('siaga2'),
			'siaga3'=>$this->input->post('siaga3')
		);
		$this->m_ews->update_ews($logger,$data);
		redirect('ews/analisa');

	}
	function update_speaker()
	{

		$idews=$this->uri->segment(4);
		$data=array(
			'status_speaker'=>$this->uri->segment(3)
		);
		$this->m_ews->update_ews($idews,$data);
		redirect('ews/analisa');

	}

	#############################################################################################################################

	function data_ews()
	{
		$logger=$this->uri->segment(3);
		//$tma=$this->uri->segment(4);
		$query_setews = $this->db->query("SELECT * FROM set_ews where logger_ews='".$logger."' ;");
		if($query_setews->num_rows() > 0)
		{
			foreach($query_setews->result() as $set)
			{
				$siaga1=$set->siaga1;
				$siaga2=$set->siaga2;
				$siaga3=$set->siaga3;
				$status_speaker=$set->status_speaker;
				$logger_id=$set->logger_id;
				//echo 'Logger = '.$logger_ews.'<br/>Siaga 1 = '.$siaga1.'<br/>Siaga 2 ='.$siaga2.'<br/>Siaga 3 ='.$siaga3.'<br/>';
				$query_awlr = $this->db->query("SELECT * FROM awlr where code_logger='".$logger_id."' order by waktu desc limit 1 ;");
				if($query_awlr->num_rows() > 0)
				{
					foreach($query_awlr->result() as $data)
					{
						$tma=$data->sensor1;
						$waktu=$data->waktu;
					}
				}
				else{
					$tma='0';
					$waktu='0';
				}

				if($tma >= $siaga3 && $tma < $siaga2)
				{
					$status='3';
					if($status_speaker == '0')
					{
						$kontrol_speaker='8';
					}
					elseif($status_speaker == '1')
					{
						$kontrol_speaker='3';
					}
				}elseif($tma >=$siaga2 && $tma < $siaga1)
				{
					$status='2';
					if($status_speaker == '0')
					{
						$kontrol_speaker='7';
					}
					elseif($status_speaker == '1')
					{
						$kontrol_speaker='2';
					}
				}elseif($tma >= $siaga1)
				{
					$status='1';
					if($status_speaker == '0')
					{
						$kontrol_speaker='6';
					}
					elseif($status_speaker == '1')
					{
						$kontrol_speaker='1';
					}
				}
				else{
					$status='0';
					$kontrol_speaker='0';
				}

				$data=array(
					'datetime'=>$waktu,
					'ews'=>$status,
					'tma'=>$tma,
					'speaker'=>$status_speaker,
					'kontrol'=>$kontrol_speaker
				);
				echo json_encode($data);
			}
		}
		else
		{
			$error=array('error'=>'Logger Tidak Tersedia');
			echo json_encode($error);
		}
	}

	function edit_ews()
	{
		$this->load->view('konten/cek_ews/edit_siaga');
	}
	function update_ews()
	{
		$logger=$this->input->post('logger');
		$data=array(
			'logger_id'=>$this->input->post('logger_tujuan'),
			'siaga1'=>$this->input->post('siaga1'),
			'siaga2'=>$this->input->post('siaga2'),
			'siaga3'=>$this->input->post('siaga3')
		);
		$this->m_ews->update_ews($logger,$data);
		redirect('ews/edit_ews/'.$logger);

	}

	function kontrol_ews()
	{
		$this->load->view('konten/cek_ews/kontrol_ews');
	}

	function update_speakermanual()
	{
		$logger=$this->input->post('logger');
		if($this->input->post('update') == 'Hidupkan')
		{
			$data=array(
				'status_speaker'=>'1'
			);
		}elseif($this->input->post('update') == 'Matikan')
		{
			$data=array(
				'status_speaker'=>'0'
			);
		}
		$this->m_ews->update_ews($logger,$data);
		redirect('ews/kontrol_ews/'.$logger);

	}

	function matikan_speaker()
	{

		$idews=$this->uri->segment(4);
		$data=array(
			'status_speaker'=>$this->uri->segment(3)
		);
		$this->m_ews->update_ews($idews,$data);
		echo 'Speaker Dimatikan';
	}
}
