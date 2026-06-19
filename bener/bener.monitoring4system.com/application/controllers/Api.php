<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api extends CI_Controller {

function __construct()
	{
		parent :: __construct();
		$this->load->model('mlogin');
		$this->load->model('m_analisa');
	}

	function login_app()
	{
		$username = $this->input->get('username');
		$password = md5($this->input->get('password'));
		$this->mlogin->apiambilPengguna($username, $password);
		
	}
	
	function menu()
	{
		$dataMenu=array();
		$kategori=$this->db->query("SELECT * FROM kategori_logger");
			foreach ($kategori->result() as $kat) {
				$dataMenu[]=array(
				'id_kategori' =>$kat->id_katlogger,
				'menu' =>$kat->nama_kategori,
				'controller'=>$kat->controller,
				'tabel'=>$kat->tabel,
				'icon'=>$kat->icon_app
			);
			}
		echo json_encode($dataMenu);
	}
	
	function menur()
	{
		$dataMenu=array();
		$kategori=$this->db->query("SELECT * FROM kategori_logger");
			foreach ($kategori->result() as $kat) {
				$dataMenu[]=array(
				'id_kategori' =>$kat->id_katlogger,
				'menu' =>$kat->nama_kategori,
				'controller'=>$kat->controller,
				'tabel'=>$kat->tabel,
				'icon'=>$kat->icon_app,
				'temp_tabel'=>$kat->temp,

			);
			}
		echo json_encode($dataMenu);
	}
	
	function logout() {
		$this->session->sess_destroy();
		redirect('login');
	}
	

	
	function lokasi()
	{
		$kategori=$this->input->get('kategori_log');
		$tabel=$this->input->get('tabel');
		$dataLokasi=array();
		
		$query_lokasi = $this->db->query("SELECT * FROM t_logger join t_lokasi on t_logger.lokasi_logger=t_lokasi.idlokasi where kategori_log='".$kategori."'");
		foreach($query_lokasi->result() as $lokasilog)
		{
			$query_perbaikan=$this->db->query('select * from t_perbaikan where id_logger="'.$lokasilog->id_logger.'" ');
			if($query_perbaikan->num_rows() == null) {
			
			if($this->m_analisa->cek_marker($lokasilog->id_logger,$tabel)->num_rows() > 0 )
			{
             //   $icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|00FF00|000000';
                $status='On';
			
			}
			else
			{
				//$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|FF0000|000000';
				$status='Off';
			
			}

			$dataLokasi[]=array(
				'logger_id' =>$lokasilog->id_logger,
				'nama_logger' =>$lokasilog->nama_logger,
				'lokasi' =>$lokasilog->nama_lokasi,
				'latitude'=>$lokasilog->latitude,
				'longitude'=>$lokasilog->longitude,
				'status'=>$status,
				'pemasangan'=>$lokasilog->tgl_pemasangan,
				'garansi'=>$lokasilog->garansi,
				);
			}
			else {
				$dataLokasi[]=array(
				'logger_id' =>$lokasilog->id_logger,
				'nama_logger' =>$lokasilog->nama_logger,
				'lokasi' =>$lokasilog->nama_lokasi,
				'latitude'=>$lokasilog->latitude,
				'longitude'=>$lokasilog->longitude,
				'status'=>"Perbaikan",	
				'pemasangan'=>$lokasilog->tgl_pemasangan,
				'garansi'=>$lokasilog->garansi,
				);
			}
		}
		echo json_encode($dataLokasi);
	}
	
	function dtakhir()
	{
		$idlog = $this->input->get('idlogger');
		$tabeldt = $this->input->get('tabel');
		$data_terakhir=array();
			
		$query_perbaikan=$this->db->query('select * from t_perbaikan where id_logger="'.$idlogger.'" ');
		if($query_perbaikan->num_rows() == null)
		{
		
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlog."'");		
		foreach($qparam->result() as $sensor)
		{
			$kolom=$sensor->kolom_sensor;
			$qdataparam=$this->db->query("SELECT * FROM ".$tabeldt." where code_logger='".$idlog."' order by waktu desc limit 1");
			
			if(preg_match("/debit/i", $sensor->nama_parameter)){
							foreach($qdataparam->result() as $data)
								{
									$datasensor=number_format(1380*(pow($data->$kolom/100,2.5)),3);
									$waktu=$data->waktu;
								}
						}
			elseif($kolom == 'status')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_id ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from awlr where code_logger="'.$setews->logger_ews.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor1;
								}
					if($dtews >= $setews->siaga3 && $dtews < $setews->siaga2)
					{
						$status = 'Siaga 3';
					}
					elseif($dtews >= $setews->siaga2 && $dtews < $setews->siaga1)
					{
						$status =  'Siaga 2';
					}
					elseif($dtews >= $setews->siaga1 )
					{
						$status =  'Siaga 1';
					}
					else
					{
						$status =  'Aman';
					}
							$datasensor=$status;	
								
							}
							
						}
			elseif($kolom == 'tma_ews')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_id ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from awlr where code_logger="'.$setews->logger_ews.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor1;
								}
					
							$datasensor=$dtews;	
								
							}
							
						}
						else{
							foreach($qdataparam->result() as $data)
								{
									$datasensor=$data->$kolom;
									$waktu=$data->waktu;
								}
					}
			
			
			$data_terakhir[]=array(
							
							'idsensor'=>$sensor->id_param,
							'sensor'=>$sensor->nama_parameter,
							'data'=>$datasensor,
							'satuan'=>$sensor->satuan,
							'icon'=>$sensor->icon_app,
							'tampil'=>$sensor->tampil
							);
			
		}
		$data_akhir=array(
			'waktu'=>$waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
		}
		else {
			foreach($query_perbaikan->result() as $data_perbaikan) {
				$d_per=	$data_perbaikan->data_terakhir;
				$data_per = json_decode($d_per);
				$data_akhir = $data_per->$kolom;
							$data_terakhir[]=array(
							
							'idsensor'=>$sensor->id_param,
							'sensor'=>$sensor->nama_parameter,
							'data'=>$data_akhir,
							'satuan'=>$sensor->satuan,
							'icon'=>$sensor->icon_sensor,
							'tampil'=>$sensor->tampil
							);
			
		}
		$data_akhir=array(
			'waktu'=>$data_per->waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
				
		}
		
	}
	
		
	function dtakhirews()
	{
		$idlog = $this->input->get('idlogger');
		$tabeldt = $this->input->get('tabel');
		$data_terakhir=array();
			
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlog."'");		
		foreach($qparam->result() as $sensor)
		{
			$field=$sensor->kolom_sensor;
			$qdataparam=$this->db->query("SELECT * FROM ".$tabeldt." where code_logger='".$idlog."' order by waktu desc limit 1");
			
			if(preg_match("/debit/i", $sensor->nama_parameter)){
							foreach($qdataparam->result() as $data)
								{
									$datasensor=number_format(1380*(pow($data->$field/100,2.5)),3);
									$waktu=$data->waktu;
								}
						}
			elseif($field == 'status')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_ews where code_logger="'.$setews->logger_ews.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor8;
								}
								if($dtews >= $setews->siaga3 && $dtews < $setews->siaga2)
								{
									$status = 'Siaga 3';
								}
								elseif($dtews >= $setews->siaga2 && $dtews < $setews->siaga1)
								{
									$status =  'Siaga 2';
								}
								elseif($dtews >= $setews->siaga1 )
								{
									$status =  'Siaga 1';
								}
								else
								{
									$status =  'Aman';
								}
							$datasensor=$status;	
								
							}
							
						}
			elseif($field == 'tma_ews')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_awlr where code_logger="'.$setews->logger_id.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor1;
								}
					
							$datasensor=$dtews;	
								
							}
							
						}
						else{
							foreach($qdataparam->result() as $data)
								{
									$datasensor=$data->$field;
									$waktu=$data->waktu;
								}
					}
			
			
			$data_terakhir[]=array(
							
							'idsensor'=>$sensor->id_param,
							'sensor'=>$sensor->nama_parameter,
							'data'=>$datasensor,
							'satuan'=>$sensor->satuan,
							'icon'=>$sensor->icon_app,
							'tampil'=>$sensor->tampil
							);
			
		}
		$data_akhir=array(
			'waktu'=>$waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
	
	}
	
		function dtakhirews2()
	{
		$idlog = $this->input->get('idlogger');
		$tabeldt = $this->input->get('tabel');
		$data_terakhir=array();
			
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlog."'");		
		foreach($qparam->result() as $sensor)
		{
			$field=$sensor->kolom_sensor;
			$qdataparam=$this->db->query("SELECT * FROM ".$tabeldt." where code_logger='".$idlog."' order by waktu desc limit 1");
			
			$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$idlog.'"');
			foreach($query_setews->result() as $setews)
			{
				$query_dataawlr=$this->db->query('select * from temp_ews where code_logger="'.$setews->logger_ews.'" order by waktu desc limit 1');
				foreach($query_dataawlr->result() as $dtlogews)
				{
					 $dtews=$dtlogews->sensor8;
					
				}
			}
			
			
			if(preg_match("/debit/i", $sensor->nama_parameter)){
							foreach($qdataparam->result() as $data)
								{
									$datasensor=number_format(1380*(pow($data->$field/100,2.5)),3);
									$waktu=$data->waktu;
								}
						}
		elseif($field == 'status')	{

			if($dtews==1)
			{
				$status = 'Siaga 1';
				
			}
			elseif($dtews==2)
			{
				$status =  'Siaga 2';
			}
			elseif($dtews==3 )
			{
				$status =  'Siaga 3';
			}
			elseif($dtews==6 )
			{
				$status =  'Siaga 1';
			}
			elseif($dtews==7 )
			{
				$status =  'Siaga 2';
			}
			elseif($dtews==8 )
			{
				$status =  'Siaga 3';
			}
			else
			{
				$status =  'Aman';
				//$sepaker = 'off';
			}
			$datasensor=$status;	
		}
			
		
		elseif($field == 'tma_ews'){
			foreach($query_dataawlr->result() as $dtlogews)
			{
				$dtews=$dtlogews->sensor9;
			}

			$datasensor=$dtews;	
		}
		else {
			foreach($qdataparam->result() as $data)
			{
				$datasensor=$data->$field;
				$waktu=$data->waktu;
			}
		}
					
							
						

			
			
			$data_terakhir[]=array(
							
							'idsensor'=>$sensor->id_param,
							'sensor'=>$sensor->nama_parameter,
							'data'=>$datasensor,
							'satuan'=>$sensor->satuan,
							'icon'=>$sensor->icon_app,
							'tampil'=>$sensor->tampil
							);
			
		}
		$data_akhir=array(
			'waktu'=>$waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
	
	}

	
	function analisapertanggal()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tanggal');
		
		$data=array();
		$min=array();
		$max=array();
		
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$idsensor."'");		
		foreach($qparam->result() as $param)
		{
			
			if($tabel == 't_klimatologi' && $param->kolom_sensor == 'sensor8')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}elseif($tabel == 'arr' && $param->kolom_sensor == 'sensor9')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}
			else{
				$namaSensor='Rerata_'.$param->nama_parameter;
				$select='avg('.$param->kolom_sensor.')as '.$namaSensor;
			}
			$sensor=$param->kolom_sensor;
			$satuan=$param->satuan;
			$namaparameter=$param->nama_parameter;
		}
		$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
        
		if(preg_match("/debit/i", $namaparameter)){
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
				$data[]=  number_format(1380*(pow($datalog->$namaSensor/100,2.5)),3);
				$min[]=number_format(1380*(pow($datalog->min/100,2.5)),3);
				$max[]=number_format(1380*(pow($datalog->max/100,2.5)),3);
			}
		}
		else{
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
				$data[]= number_format($datalog->$namaSensor,3); 
				$min[]=number_format($datalog->min,3);
				$max[]=number_format($datalog->max,3);
			}
		}
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'tipegraf'=>$param->tipe_graf,
				'waktu' =>$waktu,
				'data'=>$data,
				'datamin'=>$min,
				'datamax'=>$max,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function analisaperbulan()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tanggal');
		
		$data=array();
		$min=array();
		$max=array();
		
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$idsensor."'");		
		foreach($qparam->result() as $param)
		{
			
			if($tabel == 't_klimatologi' && $param->kolom_sensor == 'sensor8')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}elseif($tabel == 'arr' && $param->kolom_sensor == 'sensor9')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}
			else{
				$namaSensor='Rerata_'.$param->nama_parameter;
				$select='avg('.$param->kolom_sensor.')as '.$namaSensor;
			}
			$sensor=$param->kolom_sensor;
			$satuan=$param->satuan;
			$namaparameter=$param->nama_parameter;
		}
		$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
        
		if(preg_match("/debit/i", $namaparameter)){
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m-d',strtotime($datalog->waktu));
				$data[]=  number_format(1380*(pow($datalog->$namaSensor/100,2.5)),3);
				$min[]=number_format(1380*(pow($datalog->min/100,2.5)),3);
				$max[]=number_format(1380*(pow($datalog->max/100,2.5)),3);
			}
		}
		else{
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m-d',strtotime($datalog->waktu));
				$data[]= number_format($datalog->$namaSensor,3); 
				$min[]=number_format($datalog->min,3);
				$max[]=number_format($datalog->max,3);
			}
		}
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'waktu' =>$waktu,
				'data'=>$data,
				'tipegraf'=>$param->tipe_graf,
				'datamin'=>$min,
				'datamax'=>$max,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function analisapertahun()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tahun');
		
		$data=array();
		$min=array();
		$max=array();
		
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where id_param='".$idsensor."'");		
		foreach($qparam->result() as $param)
		{
			
			if($tabel == 't_klimatologi' && $param->kolom_sensor == 'sensor8')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}elseif($tabel == 'arr' && $param->kolom_sensor == 'sensor9')
			{
				$namaSensor='Akumulasi_'.$param->nama_parameter;
				$select='sum('.$param->kolom_sensor.')as '.$namaSensor;
			}
			else{
				$namaSensor='Rerata_'.$param->nama_parameter;
				$select='avg('.$param->kolom_sensor.')as '.$namaSensor;
			}
			$sensor=$param->kolom_sensor;
			$satuan=$param->satuan;
			$namaparameter=$param->nama_parameter;
		}
		$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by MONTH(waktu),YEAR(waktu);");
        
		if(preg_match("/debit/i", $namaparameter)){
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m',strtotime($datalog->waktu));
				$data[]=  number_format(1380*(pow($datalog->$namaSensor/100,2.5)),3);
				$min[]=number_format(1380*(pow($datalog->min/100,2.5)),3);
				$max[]=number_format(1380*(pow($datalog->max/100,2.5)),3);
			}
		}
		else{
			foreach($query_data->result() as $datalog)
			{
				$waktu[]= date('Y-m',strtotime($datalog->waktu));
				$data[]= number_format($datalog->$namaSensor,3); 
				$min[]=number_format($datalog->min,3);
				$max[]=number_format($datalog->max,3);
			}
		}
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'waktu' =>$waktu,
				'data'=>$data,
				'datamin'=>$min,
				'datamax'=>$max,
				'tipegraf'=>$param->tipe_graf,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function info()
	{
		$idlogger=$this->input->get('idlogger');
		$tabel=$this->input->get('tabel');
		$query_info=$this->db->query('select * from t_logger where id_logger="'.$idlogger.'"');
		foreach($query_info->result() as $info)
		{
			$seri_logger=$info->seri;
			$sensor=$info->sensor;
		}
		$query_dataterakhir=$this->db->query('select * from '.$tabel.' where code_logger="'.$idlogger.'" order by waktu desc limit 1');
		foreach($query_dataterakhir->result() as $dt)
		{
			if($dt->sensor13 == '1')
			{
				$sdcard='OK';
			}
			else{
				$sdcard='Terjadi Kesalahan';
			}
		}
		$dataInfo=array(
				
				'idLogger' =>$idlogger,
				'seri'=>$seri_logger,
				'sensor' =>$sensor,
				'sdcard' =>$sdcard
			);
		echo '['.json_encode($dataInfo).']';
	}
	
	############################ APi User ##############
		function dataterakhir()
	{
		$idlog = $this->input->get('idlogger');
		$tabeldt = $this->input->get('kategori');
		
		if($tabeldt=='avw')	
		{
			$sensoravw=array();
			$qsensor=$this->db->query("SELECT * FROM sensor where logger_id='".$idlog."' ");
			foreach($qsensor->result() as $sensor)
			{
				$data_terakhir=array();
				$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$sensor->id_avw."'");	
						if($q_dataset->num_rows() > 0)
						{
							foreach($q_dataset->result() as $dtset){	
							$a=$dtset->a;
							$b=$dtset->b;
							$r0=$dtset->L0;
							$t0=$dtset->t0;
							$tct=$dtset->tct;
							$c=-(($a*pow($r0,2))+($b*$r0));
							$elevasi=$dtset->elevasi;
							}
						}
				$qparam=$this->db->query("SELECT * FROM parameter_avw where avw_id='".$sensor->id_avw."' ");		
				foreach($qparam->result() as $param)
				{
					$kolom=explode(',',$param->kolom);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$qdataavw=$this->db->query("SELECT waktu,".$kolom1.",".$kolom2." FROM temp_avw where code_logger='".$idlog."' ");
							}
							else{
								
								$kolom1=$kolom[0];
								$qdataavw=$this->db->query("SELECT waktu,".$kolom1." FROM temp_avw where code_logger='".$idlog."' ");
							}
							
					foreach($qdataavw->result() as $dtvw){
					
							if(count($kolom) > 1)
							{
								$temp=$dtvw->$kolom2;
							}
							$waktu=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							$b_unit=$dataavw;
							$kpa=(($a*pow($b_unit,2))+($b*$b_unit)+$c)-($tct*($temp-$t0));
							$mh2o=$kpa*10.017;
							$elev=$elevasi+$mh2o;
							
					}
					  if($param->jenis_parameter=='b_unit')
							  {
								  $dta=$b_unit;
							  }elseif($param->jenis_parameter=='kpa'){
								  $dta=number_format($kpa,3);
							  }
							elseif($param->jenis_parameter=='mh2o'){
								  $dta=number_format($mh2o,3);
							  }
							elseif($param->jenis_parameter=='elevasi'){
								  $dta=number_format($elev,3);
							  }
							else{
								$dta=$dataavw;
							}
					
					
					$data_terakhir[]=array(
									'parameter'=>$param->nama_parameter,
									'data'=> $dta,
									'satuan'=>$param->satuan,
									);

				}
				$sensoravw[]=array(
							'nama_sensor'=>$sensor->nama_sensor,
							'data_terakhir'=>$data_terakhir
							);
			}
		
			$data_akhir=array(
				'waktu'=>$waktu,
				'sensor'=>$sensoravw
				);
			echo json_encode($data_akhir);
			
		}
		else{
		$data_terakhir=array();
		$query_perbaikan=$this->db->query('select * from t_perbaikan where id_logger="'.$idlogger.'" ');
		if($query_perbaikan->num_rows() == null)
		{
		
		$qparam=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlog."'");		
		foreach($qparam->result() as $sensor)
		{
			$kolom=$sensor->kolom_sensor;
			$qdataparam=$this->db->query("SELECT * FROM ".$tabeldt." where code_logger='".$idlog."' order by waktu desc limit 1");
			
			if(preg_match("/debit/i", $sensor->nama_parameter)){
							foreach($qdataparam->result() as $data)
								{
									$datasensor=number_format(1380*(pow($data->$kolom/100,2.5)),3);
									$waktu=$data->waktu;
								}
						}
						else{
							foreach($qdataparam->result() as $data)
								{
									$datasensor=$data->$kolom;
									$waktu=$data->waktu;
								}
					}
			
			
			$data_terakhir[]=array(
							
							
							'sensor'=>$sensor->nama_parameter,
							'data'=>$datasensor,
							'satuan'=>$sensor->satuan,
							
							);
			
		}
		$data_akhir=array(
			'waktu'=>$waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
		}
		else {
			foreach($query_perbaikan->result() as $data_perbaikan) {
				$d_per=	$data_perbaikan->data_terakhir;
				$data_per = json_decode($d_per);
				$data_akhir = $data_per->$kolom;
							$data_terakhir[]=array(
							
							'idsensor'=>$sensor->id_param,
							'sensor'=>$sensor->nama_parameter,
							'data'=>$data_akhir,
							'satuan'=>$sensor->satuan,
							'icon'=>$sensor->icon_sensor
							);
			
		}
		$data_akhir=array(
			'waktu'=>$data_per->waktu,
			'data_terakhir'=>$data_terakhir
			);
		echo json_encode($data_akhir);
				
		}
		}
		
	}
	
		############################################### Sensor AVW ################################
	function sensoravw()
	{
		//$kategori=$this->input->get('kategori_log');
		//$tabel=$this->input->get('tabel');
		$dataSensor=array();
		$query_sensor = $this->db->query("SELECT * FROM sensor ");
		foreach($query_sensor->result() as $sensor)
		{
						$query_informasi=$this->db->query('SELECT * FROM t_info where logger_id="'.$sensor->logger_id.'"');
			foreach($query_informasi->result() as $data)
			{
				$seri=$data->seri_logger;
				$sensor1=$data->sensor;
			}
			
					
						$query_ceksd=$this->db->query('SELECT sensor97 FROM avw where code_logger="'.$sensor->logger_id.'" order by waktu desc limit 1');
						foreach($query_ceksd->result() as $ceksd)
						{
							if($ceksd->sensor97 == '1')
							{
								$status_sd='OK';
							}
							else{
								$status_sd='Terjadi Kesalahan';
							}
							
						}

				
				
			$dataSensor[]=array(
				'logger_id' =>$sensor->logger_id,
				'id_avw' =>$sensor->id,
				'namasensor' =>$sensor->nama_sensor,
				'kolom'=>$sensor->kolom,
				'seri'=>$seri,
				'sensor'=>$sensor1,
				'status_sd'=>$status_sd,
				//'status'=>$status,
				
				
			);
			
		}
		echo json_encode($dataSensor);
	}
	
		function sensoravwbaru()
	{
		//$kategori=$this->input->get('kategori_log');
		$tabel='avw';
		//$tabel=$this->input->get('tabel');
		$dataSensor=array();
		$query_sensor = $this->db->query("SELECT * FROM sensor ");
		foreach($query_sensor->result() as $sensor)
		{
						$query_informasi=$this->db->query('SELECT * FROM t_info where logger_id="'.$sensor->logger_id.'"');
			foreach($query_informasi->result() as $data)
			{
				$seri=$data->seri_logger;
				$sensor1=$data->sensor;
			}
			
					
						$query_ceksd=$this->db->query('SELECT sensor97 FROM avw where code_logger="'.$sensor->logger_id.'" order by waktu desc limit 1');
						foreach($query_ceksd->result() as $ceksd)
						{
							if($ceksd->sensor97 == '1')
							{
								$status_sd='OK';
							}
							else{
								$status_sd='Terjadi Kesalahan';
							}
							
						}

				
				
			/*$dataSensor[]=array(
				'logger_id' =>$sensor->logger_id,
				'id_avw' =>$sensor->id,
				'namasensor' =>$sensor->nama_sensor,
				'kolom'=>$sensor->kolom,
				'seri'=>$seri,
				'sensor'=>$sensor1,
				'status_sd'=>$status_sd,
				'status'=>$status,
				
				
			);*/
			
			$query_perbaikan=$this->db->query('select * from t_perbaikan where id_logger="'.$sensor->logger_id.'" ');
			if($query_perbaikan->num_rows() == null) {
			
			if($this->m_analisa->cek_marker($sensor->logger_id,$tabel)->num_rows() > 0 )
			{
             //   $icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|00FF00|000000';
                $status='On';
			
			}
			else
			{
				//$icon_marker='https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld='.$loklogger->icon.'|FF0000|000000';
				$status='Off';
			
			}

			$dataSensor[]=array(
				
				'logger_id' =>$sensor->logger_id,
				'id_avw' =>$sensor->id,
				'namasensor' =>$sensor->nama_sensor,
				'kolom'=>$sensor->kolom,
				'seri'=>$seri,
				'sensor'=>$sensor1,
				'status_sd'=>$status_sd,
				'status'=>$status,
				);
			}
			else {
				$dataSensor[]=array(
				'logger_id' =>$sensor->logger_id,
				'id_avw' =>$sensor->id,
				'namasensor' =>$sensor->nama_sensor,
				'kolom'=>$sensor->kolom,
				'seri'=>$seri,
				'sensor'=>$sensor1,
				'status_sd'=>$status_sd,
				'status'=>"perbaikan",		
				);
			}
			
		}
		echo json_encode($dataSensor);
	}
	
	function dtakhiravwv1()
	{
		$idlog = $this->input->get('idlogger');
		$idsen = $this->input->get('idsensor');
		$tabeldt = $this->input->get('tabel');
		//$data_akhir=array();
			$data_terakhir=array();
		$qsensor=$this->db->query("SELECT * FROM sensor where logger_id='".$idlog."' and id='".$idsen."'");		
		foreach($qsensor->result() as $sensor)
		{
			
			
			$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$sensor->id_avw."'");	
						if($q_dataset->num_rows() > 0)
						{
							foreach($q_dataset->result() as $dtset){	
							$a=$dtset->a;
							$b=$dtset->b;
							$r0=$dtset->r0;
								$t0=$dtset->t0;
								$tct=$dtset->tct;
								$elv_tim=$dtset->elevasi_tim;
							//$ax=$a*$r0;
							$c=-($a*pow($r0,2)+($b*$r0));
							$elevasi=$dtset->elevasi;
							}
							
						}
			else {
							$a='';
							$b='';
							$r0='';
							$t0='';
							$tct='';
							$elv_tim=0;
							//$ax=$a*$r0;
							$c='';
							$elevasi='';
			}
						
						
					
						$dtavwparameter=array();
						$q_paramavw=$this->db->query("select * from parameter_avw where avw_id='".$sensor->id_avw."'");
						foreach($q_paramavw->result() as $dtparam){	
							
							$kolom=explode(',',$dtparam->kolom);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$q_datavw=$this->db->query("select waktu,".$kolom1.",".$kolom2." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							else{
								$kolom1=$kolom[0];
								$q_datavw=$this->db->query("select waktu,".$kolom1." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							
					foreach($q_datavw->result() as $dtvw){
						
						
						if($a == '')
						{
							$waktuavw=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							
						}else{
							if(count($kolom) > 1)
							{
								$temp=$dtvw->$kolom2;
							}
							$waktuavw=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							$b_unit=$dataavw;
							$kpa=(($a*pow($b_unit,2))+($b*$b_unit)+$c)-($tct*($temp-$t0)); //kurang -Bcbx (Bc - Bi)
							$mh2o=$kpa*10.017;
							$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
							$elev=$elevasi+$mh2o;
							}
						
					}
							
							  if($dtparam->jenis_parameter=='b_unit')
							  {
								  $dta=$b_unit;
							  }elseif($dtparam->jenis_parameter=='kpa'){
								  $dta=number_format($kpa,3);
							  }
							elseif($dtparam->jenis_parameter=='mh2o'){
								  $dta=number_format($mh2o,3);
							  }
							elseif($dtparam->jenis_parameter=='ru'){
								  $dta=number_format($ru,3);
							  }
							elseif($dtparam->jenis_parameter=='elevasi'){
								  $dta=number_format($elev,3);
							  }
							else{
								$dta=$dataavw;
							}
							
							$dtavwparameter[]=array(
							
										'idsensor'=>$sensor->id,
										'idavw'=>$dtparam->avw_id,
										'idparameter'=>$dtparam->id,
										'parameter'=>$dtparam->nama_parameter,
										'data'=>$dta,
										'satuan'=>$dtparam->satuan,
										'icon'=>$dtparam->icon
										);
							}
			$data_terakhir=array(
			'waktu'=>$waktuavw,
			'data_terakhir'=>$dtavwparameter
			);
			
		}
		
			echo json_encode($data_terakhir);
	
	}
	
	function dtakhiravw() {
		$idlog = $this->input->get('idlogger');
		$idsen = $this->input->get('idsensor');
		$tabeldt = $this->input->get('tabel');
		//$data_akhir=array();
		$data_terakhir=array();
	
				
		$query_perbaikan=$this->db->query('select * from t_perbaikan where id_logger="'.$idlog.'" ');
		if($query_perbaikan->num_rows() == null)
		{ 
		$qsensor=$this->db->query("SELECT * FROM sensor where logger_id='".$idlog."' and id='".$idsen."'");		
		foreach($qsensor->result() as $sensor)
		{
			
			
			$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$sensor->id_avw."'");	
						if($q_dataset->num_rows() > 0)
						{
							foreach($q_dataset->result() as $dtset){	
							$a=$dtset->a;
							$b=$dtset->b;
							$r0=$dtset->L0;
							$t0=$dtset->t0;
							$tct=$dtset->tct;
							$elv_tim=$dtset->elevasi_tim;
							//$ax=$a*$r0;
							$c=-(($a*pow($r0,2))+($b*$r0));
							$elevasi=$dtset->elevasi;
							}
							
						}
			else {
							$a='';
							$b='';
							$r0='';
							$t0='';
							$tct='';
							$elv_tim=0;
							//$ax=$a*$r0;
							$c='';
							$elevasi='';
			}
						
						
					
						$dtavwparameter=array();
						$q_paramavw=$this->db->query("select * from parameter_avw where avw_id='".$sensor->id_avw."'");
						foreach($q_paramavw->result() as $dtparam){	
							
							$kolom=explode(',',$dtparam->kolom);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$q_datavw=$this->db->query("select waktu,".$kolom1.",".$kolom2." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							else{
								
								$kolom1=$kolom[0];
								
								$q_datavw=$this->db->query("select waktu,".$kolom1." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							
					foreach($q_datavw->result() as $dtvw){
						
						
						if($a == '')
						{
							$waktuavw=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							
						}else{
							if(count($kolom) > 1)
							{
								$temp=$dtvw->$kolom2;
							}
							$waktuavw=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							$b_unit=$dataavw;
							$kpa=(($a*pow($b_unit,2))+($b*$b_unit)+$c)-($tct*($temp-$t0));
							$mh2o=$kpa*10.017;
							$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
							$elev=$elevasi+$mh2o;
							
							
							}
						
					}
							
							  if($dtparam->jenis_parameter=='b_unit')
							  {
								  $dta=$b_unit;
							  }elseif($dtparam->jenis_parameter=='kpa'){
								  $dta=number_format($kpa,3);
							  }
							elseif($dtparam->jenis_parameter=='mh2o'){
								  $dta=number_format($mh2o,3);
							  }
							elseif($dtparam->jenis_parameter=='ru'){
								  $dta=number_format($ru,3);
							  }
							elseif($dtparam->jenis_parameter=='elevasi'){
								  $dta=number_format($elev,3);
							  }
							else{
								$dta=$dataavw;
							}
							
							$dtavwparameter[]=array(
							
										'idsensor'=>$sensor->id,
										'idavw'=>$dtparam->avw_id,
										'idparameter'=>$dtparam->id,
										'parameter'=>$dtparam->nama_parameter,
										'data'=>$dta,
										'satuan'=>$dtparam->satuan,
										'icon'=>$dtparam->icon
										);
							}
			$data_terakhir=array(
			'waktu'=>$waktuavw,
			'data_terakhir'=>$dtavwparameter
			);
			
		}
		
			echo json_encode($data_terakhir);
		}
	else {
			foreach($query_perbaikan->result() as $data_perbaikan) {
				$d_per=	$data_perbaikan->data_terakhir;
				$data_per = json_decode($d_per);
				
		$qsensor=$this->db->query("SELECT * FROM sensor where logger_id='".$idlog."' and id='".$idsen."'");		
		foreach($qsensor->result() as $sensor)
		{
			
			
			$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$sensor->id_avw."'");	
						if($q_dataset->num_rows() > 0)
						{
							foreach($q_dataset->result() as $dtset){	
							$a=$dtset->a;
							$b=$dtset->b;
							$r0=$dtset->r0;
								$t0=$dtset->t0;
								$tct=$dtset->tct;
								$elv_tim=$dtset->elevasi_tim;
							//$ax=$a*$r0;
							$c=-($a*pow($r0,2)+($b*$r0));
							$elevasi=$dtset->elevasi;
							}
							
						}
			else {
							$a='';
							$b='';
							$r0='';
							$t0='';
							$tct='';
							$elv_tim=0;
							//$ax=$a*$r0;
							$c='';
							$elevasi='';
			}
						
						
					
						$dtavwparameter=array();
						$q_paramavw=$this->db->query("select * from parameter_avw where avw_id='".$sensor->id_avw."'");
						foreach($q_paramavw->result() as $dtparam){	
							
							$kolom=explode(',',$dtparam->kolom);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$q_datavw=array('waktu'=>$data_per->waktu,$kolom1=>$data_per->$kolom1,$kolom2=>$data_per->$kolom2);
								//$q_datavw=$this->db->query("select waktu,".$kolom1.",".$kolom2." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							else{
								$kolom1=$kolom[0];
								$q_datavw=array('waktu'=>$data_per->waktu,$kolom1=>$data_per->$kolom1);
								//$q_datavw=$this->db->query("select waktu,".$kolom1." from ".$tabeldt." where code_logger='".$sensor->logger_id."' order by waktu desc limit 1");
							}
							
					foreach($q_datavw as $dtvw){
						
						
						if($a == '')
						{
							$waktuavw=$data_per->waktu;
							$dataavw=$dtvw->$kolom1;
						}else{
							if(count($kolom) > 1)
							{
								$temp=$data_per->$kolom2;
							}
							$waktuavw=$data_per->waktu;
							$dataavw=$data_per->$kolom1;
							$b_unit=$dataavw;
							$kpa=(($a*pow($b_unit,2))+($b*$b_unit)+$c)-($tct*($temp-$t0));
							$mh2o=$kpa*10.017;
							$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
							$elev=$elevasi+$mh2o;
							}
						
					}
							
							  if($dtparam->jenis_parameter=='b_unit')
							  {
								  $dta=$b_unit;
							  }elseif($dtparam->jenis_parameter=='kpa'){
								  $dta=number_format($kpa,3);
							  }
							elseif($dtparam->jenis_parameter=='mh2o'){
								  $dta=number_format($mh2o,3);
							  }
							elseif($dtparam->jenis_parameter=='ru'){
								  $dta=number_format($ru,3);
							  }
							elseif($dtparam->jenis_parameter=='elevasi'){
								  $dta=number_format($elev,3);
							  }
							else{
								$dta=$dataavw;
							}
							
							$dtavwparameter[]=array(
							
										'idsensor'=>$sensor->id,
										'idavw'=>$dtparam->avw_id,
										'idparameter'=>$dtparam->id,
										'parameter'=>$dtparam->nama_parameter,
										'data'=>$dta,
										'satuan'=>$dtparam->satuan,
										'icon'=>$dtparam->icon
										);
							}
			$data_terakhir=array(
			'waktu'=>$waktuavw,
			'data_terakhir'=>$dtavwparameter
			);
			
		}
		echo json_encode($data_terakhir);
			}
		}
	
	}

	
	function analisapertanggalavw()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$idparameter=$this->input->get('idparameter');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tanggal');
		
		$data=array();
		$min=array();
		$max=array();
		//$waktu=array();
		
		$qsensor=$this->db->query("SELECT * FROM sensor where id='".$idsensor."'");		
		foreach($qsensor->result() as $sensoravw)
		{
			
			
			$qparameter=$this->db->query("SELECT * FROM parameter_avw where id='".$idparameter."' and avw_id='".$sensoravw->id_avw."'");
			foreach($qparameter->result() as $parameter)
			{
				$namaSensor='Rerata_'.$parameter->nama_parameter.'_'.$sensoravw->nama_sensor;
				$jenis_parameter=$parameter->jenis_parameter;
				
				$sensor=$parameter->kolom;
				$satuan=$parameter->satuan;
			}	
			
			$qdataset=$this->db->query("SELECT * FROM dataset_avw where avw_setid='".$sensoravw->id_avw."'");
			if($qdataset->num_rows() > 0)
			{
				foreach($qdataset->result() as $dtset)
				{
					$a=$dtset->a;
					$b=$dtset->b;
					$r0=$dtset->L0;
					$t0=$dtset->t0;
					$tct=$dtset->tct;
					$elv_tim=$dtset->elevasi_tim;
						//$ax=$a*$r0;
					$c=-($a*pow($r0,2)+($b*$r0));
					$elevasi=$dtset->elevasi;
				}
			}else{
						$a=0;
						$b=0;
						$r0=0;
						$t0=0;
						$tct=0;
						$elv_tim=0;
						$c=0;
						$elevasi=0;
			}
			
		}
		
		$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$jenis_parameter.','.$kolom2;
								//$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$jenis_parameter;
								
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
								
							}	
		
		
		//$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
        
		
			foreach($query_data->result() as $datalog)
			{
				if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
					
						$bunit=$datalog->$jenis_parameter;
						$kpa=(($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0));
						$mh2o=$kpa*10.017;
						$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;
						$rumin=(abs($kpamin)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
						$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=(abs($kpamax)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
						}
					else{
						$temp=0;
					}
				
						
				if($jenis_parameter == 'b_unit')
					{
						$dataavw=number_format($bunit,3,'.','');
						$mina=$bunitmin;
						$maxa=$bunitmax;
					}
					elseif($jenis_parameter == 'kpa')
					{
						$dataavw=number_format($kpa,3,'.','');
						$mina=$kpamax;
						$maxa=$kpamin;
					}
					elseif($jenis_parameter == 'mh2o')
					{
						$dataavw=number_format($mh2o,3,'.','');
						$mina=$mh2omax;
						$maxa=$mh2omin;
					}
					elseif($jenis_parameter == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
						$mina=$rumin;
						$maxa=$rumax;
					}
					elseif($jenis_parameter == 'elevasi')
					{
						$dataavw=number_format($elev,3,'.','');
						$mina=$elevmax;
						$maxa=$elevmin;
					}
					else {
						$dataavw=number_format($datalog->$jenis_parameter,4,'.','');
						$mina=$datalog->min;
						$maxa=$datalog->max;
					}
				$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
				$data[]= number_format($dataavw,3); 
				$min[]=number_format($mina,3);
				$max[]=number_format($maxa,3);
			}
		
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'waktu' =>$waktu,
				'data'=>$data,
				'datamin'=>$min,
				'datamax'=>$max,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function analisaperbulanavw()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$idparameter=$this->input->get('idparameter');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tanggal');
		
		$data=array();
		$min=array();
		$max=array();
		
		$qsensor=$this->db->query("SELECT * FROM sensor where id='".$idsensor."'");		
		foreach($qsensor->result() as $sensoravw)
		{
			
			
			$qparameter=$this->db->query("SELECT * FROM parameter_avw where id='".$idparameter."' and avw_id='".$sensoravw->id_avw."'");
			foreach($qparameter->result() as $parameter)
			{
				$namaSensor='Rerata_'.$parameter->nama_parameter.'_'.$sensoravw->nama_sensor;
				$jenis_parameter=$parameter->jenis_parameter;
			//	$select='avg('.$parameter->kolom.') as '.$jenis_parameter;
				$sensor=$parameter->kolom;
				$satuan=$parameter->satuan;
			}	
			
			$qdataset=$this->db->query("SELECT * FROM dataset_avw where avw_setid='".$sensoravw->id_avw."'");
			if($qdataset->num_rows() > 0)
			{
				foreach($qdataset->result() as $dtset)
				{
					$a=$dtset->a;
					$b=$dtset->b;
					$r0=$dtset->L0;
					$t0=$dtset->t0;
					$tct=$dtset->tct;
					$elv_tim=$dtset->elevasi_tim;
						//$ax=$a*$r0;
					$c=-($a*pow($r0,2)+($b*$r0));
					$elevasi=$dtset->elevasi;
				}
			}else{
						$a=0;
						$b=0;
						$r0=0;
						$t0=0;
						$tct=0;
						$elv_tim=0;
						$c=0;
						$elevasi=0;
			}
			
		}
		
		$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$jenis_parameter.','.$kolom2;
								//$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$jenis_parameter;
								
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
								
							}	
		
		
		
		//$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
        
		
			foreach($query_data->result() as $datalog)
			{
				if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
					
						$bunit=$datalog->$jenis_parameter;
						$kpa=(($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0));
						$mh2o=$kpa*10.017;
						$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;	
						$rumin=(abs($kpamin)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
						$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=(abs($kpamax)*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
						}
					else{
						$temp=0;
					}
		
		
				
				if($jenis_parameter == 'b_unit')
					{
						$dataavw=number_format($bunit,3,'.','');
						$mina=$bunitmin;
						$maxa=$bunitmax;
					}
					elseif($jenis_parameter == 'kpa')
					{
						$dataavw=number_format($kpa,3,'.','');
						$mina=$kpamax;
						$maxa=$kpamin;
					}
					elseif($jenis_parameter == 'mh2o')
					{
						$dataavw=number_format($mh2o,3,'.','');
						$mina=$mh2omax;
						$maxa=$mh2omin;
					}
					elseif($jenis_parameter == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
						$mina=$rumax;
						$maxa=$rumin;
					}
					elseif($jenis_parameter == 'elevasi')
					{
						$dataavw=number_format($elev,3,'.','');
						$mina=$elevmax;
						$maxa=$elevmin;
					}
					else {
						$dataavw=number_format($datalog->$jenis_parameter,3,'.','');
						$mina=$datalog->min;
						$maxa=$datalog->max;
					}
				$waktu[]= date('Y-m-d H',strtotime($datalog->waktu));
				$data[]= number_format($dataavw,3); 
				$min[]=number_format($mina,3);
				$max[]=number_format($maxa,3);
			}
		
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'waktu' =>$waktu,
				'data'=>$data,
				'datamin'=>$min,
				'datamax'=>$max,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function analisapertahunavw()
	{
		$idlogger=$this->input->get('idlogger');
		$idsensor=$this->input->get('idsensor');
		$idparameter=$this->input->get('idparameter');
		$tabel=$this->input->get('tabel');
		$tanggal=$this->input->get('tahun');
		
		$data=array();
		$min=array();
		$max=array();
		
		$qsensor=$this->db->query("SELECT * FROM sensor where id='".$idsensor."'");		
		foreach($qsensor->result() as $sensoravw)
		{
			
			
			$qparameter=$this->db->query("SELECT * FROM parameter_avw where id='".$idparameter."' and avw_id='".$sensoravw->id_avw."'");
			foreach($qparameter->result() as $parameter)
			{
				$namaSensor='Rerata_'.$parameter->nama_parameter.'_'.$sensoravw->nama_sensor;
				$jenis_parameter=$parameter->jenis_parameter;
				//$select='avg('.$parameter->kolom.') as '.$jenis_parameter;
				$sensor=$parameter->kolom;
				$satuan=$parameter->satuan;
			}	
			
			$qdataset=$this->db->query("SELECT * FROM dataset_avw where avw_setid='".$sensoravw->id_avw."'");
			if($qdataset->num_rows() > 0)
			{
				foreach($qdataset->result() as $dtset)
				{
					$a=$dtset->a;
					$b=$dtset->b;
					$r0=$dtset->L0;
					$t0=$dtset->t0;
					$tct=$dtset->tct;
					$elv_tim=$dtset->elevasi_tim;
					//$ax=$a*$r0;
					$c=-($a*pow($r0,2)+($b*$r0));
					$elevasi=$dtset->elevasi;
				}
			}else{
						$a=0;
						$b=0;
						$r0=0;
						$t0=0;
						$tct=0;
						$elv_tim=0;
						$c=0;
						$elevasi=0;
			}
			
		}
		
		$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$jenis_parameter.','.$kolom2;
								//$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by MONTH(waktu),YEAR(waktu);");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$jenis_parameter;
								
								$query_data = $this->db->query("SELECT waktu,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by MONTH(waktu),YEAR(waktu);");
								
							}	
		
		//$query_data = $this->db->query("SELECT waktu,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$tabel." where code_logger='".$idlogger."' and waktu like '".$tanggal."%'  group by MONTH(waktu),YEAR(waktu);");
        
		
			foreach($query_data->result() as $datalog)
			{
				if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
								$bunit=$datalog->$jenis_parameter;
								$kpa=(($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0));
								$mh2o=$kpa*10.017;
								$ru=(abs($kpa)*100)/((($elv_tim-$elevasi)*19.02)/100);
								$elev=$elevasi+$mh2o;

							##### Min #########
								$bunitmin=$datalog->min;
								$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
								$mh2omin=$kpamin*10.017;
								$rumin=(abs($kpamin)*100)/((($elv_tim-$elevasi)*19.02)/100);
								$elevmin=$elevasi+$mh2omin;
							##### Max #########
								$bunitmax=$datalog->max;
								$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
								$mh2omax=$kpamax*10.017;
								$rumax=(abs($kpamax)*100)/((($elv_tim-$elevasi)*19.02)/100);
								$elevmax=$elevasi+$mh2omax;
						}
					else{
						$temp=0;
					}
		
				
				if($jenis_parameter == 'b_unit')
					{
						$dataavw=number_format($bunit,3,'.','');
						$mina=$bunitmin;
						$maxa=$bunitmax;
					}
					elseif($jenis_parameter == 'kpa')
					{
						$dataavw=number_format($kpa,3,'.','');
						$mina=$kpamax;
						$maxa=$kpamin;
					}
					elseif($jenis_parameter == 'mh2o')
					{
						$dataavw=number_format($mh2o,3,'.','');
						$mina=$mh2omax;
						$maxa=$mh2omin;
					}
					elseif($jenis_parameter == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
						$mina=$rumin;
						$maxa=$rumax;
					}
					elseif($jenis_parameter == 'elevasi')
					{
						$dataavw=number_format($elev,3,'.','');
						$mina=$elevmax;
						$maxa=$elevmin;
					}
					else {
						$dataavw=number_format($datalog->$jenis_parameter,3,'.','');
						$mina=$datalog->min;
						$maxa=$datalog->max;
					}
				$waktu[]= date('Y-m-d H',strtotime($datalog->waktu));
				$data[]= number_format($dataavw,3); 
				$min[]=number_format($mina,3);
				$max[]=number_format($maxa,3);
			}
		
		$dataAnalisa=array(
				
				'idLogger' =>$idlogger,
				'nosensor'=>$sensor,
				'namaSensor' =>$namaSensor,
				'satuan'=>$satuan,
				'waktu' =>$waktu,
				'data'=>$data,
				'datamin'=>$min,
				'datamax'=>$max,
				
			);
		echo json_encode($dataAnalisa);
	}
	
	function tampiljson() {
	$id='10080';
	
	$data=array();
	$query = $this->db->query("SELECT * FROM awlr where code_logger='".$id."'  ORDER BY waktu DESC  LIMIT 1;");
	foreach($query->result() as $data) {
	/*{	
		while($row = $data->fetch_assoc()) {
        echo "id: " . $row["id"]. "code_logger: " . $row["code_logger"];
    }
	}*/
	//file_put_contents("data.json", $data); 
		
/*	if (file_put_contents("data.json", $data))
		echo "JSON file created successfully...";
	else 
		echo "Oops! Error creating json file...";
		
*/	//$data2=array('waktu'=>$data->waktu,'sensor1'=>$data->sensor1);
	echo json_encode($data);
	//echo json_encode($data2);
		}	

	
	//echo ".$current_data.<br>.  $array_data.";
}
	
function tambahjson(){
//$url = 'https://bintangbano.monitoring4system.com/api/tampiljson';
 $url = $this->tampiljson;
$json = file_get_contents($url);
$jo = json_decode($json);
echo $json;
	
	$query = $this->db->query('SELECT * from t_perbaikan;');
	foreach($query->result() as $code_l)
	{		
			
			
			//$idlog= $code_l->code_logger;
			//$tabel = $code_l->tabel;
			$data = array(
	
			// $idlogger;
			//echo $this->notif2($idlogger,$tabel);
			'data_terakhir' => $json,
			'id_logger' => '10080',

			
			);

			$this->db->insert('t_perbaikan', $data);


			
		}
}
	
	function ews() {
		$idlog = $this->input->get('idlogger');
	//	$idlog = '10085';
	
		
			$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_awlr where code_logger="'.$setews->logger_id.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor1;
								}
					if($dtews >= $setews->siaga3 && $dtews < $setews->siaga2)
					//if($dtews >= $setews->riset4 && $dtews < $setews->riset3)
					{
						$status = 'Siaga 3';
					}
					elseif($dtews >= $setews->siaga2 && $dtews < $setews->siaga1)
					//elseif($dtews >= $setews->riset3 && $dtews < $setews->riset2)
					{
						$status =  'Siaga 2';
					}
					elseif($dtews >= $setews->siaga1 )
					//elseif($dtews >= $setews->riset2 )
					{
						$status =  'Siaga 1';
					}
					else
					{
						$status =  'Aman';
					}
							$datasensor=$status;	
								
										
			//echo date('d/m/Y H:i:s');
			//echo $status;
			//echo $dtews;
		$dataInfo=array(
				'Tanggal'=>$dtlogews->waktu,
				'Status' =>$status,
				'TMA' =>$dtews.' m',
				//'speaker'=>$setews->status_speaker,
				'speaker'=>$setews->status_speaker,
				'siaga1'=>$setews->siaga1,
				'siaga2'=>$setews->siaga2,
				'siaga3'=>$setews->siaga3,
			);
		echo '['.json_encode($dataInfo).']';
							}

	}
	
		function ews2() {
		$idlog = $this->input->get('idlogger');
	//	$idlog = '10085';
	
		
			$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$idlog.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_ews where code_logger="'.$setews->logger_ews.'"');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor8;
									$dlews=$dtlogews->sensor9;
									
									$bat=$dtlogews->sensor15;
									$temp=$dtlogews->sensor16;
								}
								
					if($dtews >= $setews->siaga3 && $dtews < $setews->siaga2)
					//if($dtews >= $setews->riset_s3 && $dtews < $setews->riset_s2)
					{
						$status = 'Siaga 3';
					}
					elseif($dtews >= $setews->siaga2 && $dtews < $setews->siaga1)
					//elseif($dtews >= $setews->riset_s2 && $dtews < $setews->riset_s1)
					{
						$status =  'Siaga 2';
					}
					elseif($dtews >= $setews->siaga1 )
					//elseif($dtews >= $setews->riset_s1 )
					{
						$status =  'Siaga 1';
					}
					else
					{
						$status =  'Aman';
					}
								

								//echo $dtlogews->sensor9;
								
								if ($dlews==1){
									$tomblog='Siaga 1';
									$spealog='Nyala';
								}	
								elseif ($dlews==2){
									$tomblog='Siaga 2';
									$spealog='Nyala';
								}
								elseif ($dlews==3){
									$tomblog='Siaga 3';
									$spealog='Nyala';
								}
								
								elseif ($dlews==6){
									$tomblog='Siaga 1';
									$spealog='Mati';
								} elseif ($dlews==7){
									$tomblog='Siaga 2';
									$spealog='Mati';
								}elseif ($dlews==8){
									$tomblog='Siaga 3';
									$spealog='Mati';
								}else {
									$tomblog='Aman';
									$spealog='Mati';
								}
								
							$datasensor=$status;	
								
										
			//echo date('d/m/Y H:i:s');
			//echo $status;
			//echo $dtews;
		$dataInfo=array(
				'Tanggal'=>$dtlogews->waktu,
				'Status' =>$status,
				'TMA' =>$dtews.' m',
				'speaker'=>$setews->status_speaker,
				//'speaker'=>$setews->riset_tombol,
				'siaga1'=>$setews->siaga1,
				'siaga2'=>$setews->siaga2,
				'siaga3'=>$setews->siaga3,
			
				//'siaga1'=>$setews->riset_s1,
				//'siaga2'=>$setews->riset_s2,
				//'siaga3'=>$setews->riset_s3,
			
				'tombolog'=>$tomblog,
				'spealog'=>$spealog,
			
				'bat'=>$bat. ' Volt',
				'temp'=>$temp. ' °C',
			);
		echo '['.json_encode($dataInfo).']';
							}

	}
	
	
	function tombolEWS(){
	//	$sql = "UPDATE INTO set_ews set riset1='4' WHERE idsetews='1'";
	//	echo $sql;
		$data = [
    'status_speaker' => '0',
	//'riset_tombol' => '0',
		];
		
		$this->db->update('set_ews', $data);
		//$query = $this->db->query('SELECT * from t_perbaikan;');
	}
	
		function nyalakanEWS(){
	//	$sql = "UPDATE INTO set_ews set riset1='4' WHERE idsetews='1'";
	//	echo $sql;
		$data = [
    'status_speaker' => '1',
	//'riset_tombol' => '1',
		];
		
		$this->db->update('set_ews', $data);
		//$query = $this->db->query('SELECT * from t_perbaikan;');
	}
	
	
	
	function gantiEWS(){
		$siaga1=$this->input->get('siaga1');
		$siaga2=$this->input->get('siaga2');
		$siaga3=$this->input->get('siaga3');
		
	//	$sql = "UPDATE INTO set_ews set riset1='4' WHERE idsetews='1'";
	//	echo $sql;
		$data = [
   'siaga1' => $siaga1,
	'siaga2' => $siaga2,
	'siaga3' => $siaga3,
			
//	 'riset_s1' => $siaga1,
//	'riset_s2' => $siaga2,
//	'riset_s3' => $siaga3,
		];
		
		$this->db->update('set_ews', $data);
		//$query = $this->db->query('SELECT * from t_perbaikan;');
	}
			
	function infov2() {
		$skr2 = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d')-1,date('Y')));

		$idlogger=$this->input->get('idlogger');
		$data_informasi=array();
		$data_terakhir=array();

//		$nilai = array();
	
	/*	$query = $this->db->query('SELECT * from kategori_logger INNER JOIN t_logger on t_logger.kategori_log = kategori_logger.id_katlogger;');
		
		
		foreach($query->result() as $code_l)
		{
			$tabel = $code_l->tabel;
		} */
		
		$query_informasi=$this->db->query('SELECT * FROM t_info where logger_id="'.$idlogger.'"');
			foreach($query_informasi->result() as $data)
			{
				$query_logger=$this->db->query('SELECT * FROM t_logger where id_logger="'.$idlogger.'"');
				foreach($query_logger->result() as $logger)
				{
					$query_kategori=$this->db->query('SELECT * FROM kategori_logger where id_katlogger="'.$logger->kategori_log.'"');
					foreach($query_kategori->result() as $kategori)
					{
						$query_ceksd=$this->db->query('SELECT sensor13,sensor12,sensor11,sensor3 FROM '.$kategori->tabel.' where code_logger="'.$idlogger.'" order by waktu desc limit 1');
						foreach($query_ceksd->result() as $ceksd)
						{
							if($ceksd->sensor13 == '1')
							{
								$status_sd='OK';
							}
							else{
								$status_sd='Terjadi Kesalahan';
							}
							
							if($kategori->id_katlogger=='2') {
								if($ceksd->sensor12 == '0')
								{
									$status_koneksi_ews='OK';
								}
								else{
									$status_koneksi_ews='Terjadi Kesalahan';
								}

								if($ceksd->sensor11 == '1')
								{
									$status_modul_ews='OK';
								}
								else{
									$status_modul_ews='Terjadi Kesalahan';
								}
							}
							else {
								if($ceksd->sensor3 == '1')
								{
									$status_sensor='OK';
								}
								else{
									$status_sensor='Terjadi Kesalahan';
								}

							}
							

							

							
						}
						
					}
				}
				
				
				if ($kategori->id_katlogger=='2') {
					$data_informasi=array(array(
						'nama'=>'Idlogger','nilai'=>$data->logger_id),
										  array('nama'=>
												'Seri', 'nilai'=>$logger->seri),
										  //array('nama'=>	'Sensor','nilai'=>$logger->sensor),
										  //'simcard'=>$data->nosell,
										  //'elevasi'=>$data->elevasi,

										  //'status'=>strip_tags($keterangan),

										  array('nama'=>
												'Status SD','nilai'=>$status_sd),
										  array('nama'=>
												'Status Koneksi EWS','nilai'=>$status_koneksi_ews),												
										  array('nama'=>
												'Status Modul EWS','nilai'=>$status_modul_ews),
										  array('nama'=>
												'Pemasangan','nilai'=>$logger->tgl_pemasangan),
										  array('nama'=>
												'Akhir Garansi','nilai'=>$logger->garansi),
										//  array('nama'=>'Elevasi','nilai'=>$data->elevasi),
										//  array('nama'=>'No. SIM','nilai'=>$data->nosell),

										  //'simcard'=>$data->nosell,

										 );
				} else {
					if (empty($data->elevasi)) {
						$data_informasi=array(array(
							'nama'=>'Idlogger','nilai'=>$data->logger_id),
											  array('nama'=>
													'Seri', 'nilai'=>$logger->seri),
											  array('nama'=>
													'Sensor','nilai'=>$logger->sensor),
											  //'simcard'=>$data->nosell,
											  //'elevasi'=>$data->elevasi,

											  //'status'=>strip_tags($keterangan),

											  array('nama'=>
													'Status SD','nilai'=>$status_sd),
											  array('nama'=>				'Status Sensor','nilai'=>$status_sensor),
											  array('nama'=>
													'Pemasangan','nilai'=>$logger->tgl_pemasangan),
											  array('nama'=>
													'Akhir Garansi','nilai'=>$logger->garansi),

											//  array('nama'=>'No. SIM','nilai'=>$data->nosell),

											  // 'simcard'=>$data->nosell,
											 );
					}else {
						$data_informasi=array(array(
							'nama'=>'Idlogger','nilai'=>$data->logger_id),
											  array('nama'=>
													'Seri', 'nilai'=>$logger->seri),
											  array('nama'=>
													'Sensor','nilai'=>$logger->sensor),
											  //'simcard'=>$data->nosell,
											  //'elevasi'=>$data->elevasi,

											  //'status'=>strip_tags($keterangan),

											  array('nama'=>
													'Status SD','nilai'=>$status_sd),
											  array('nama'=>	'Status Sensor','nilai'=>$status_sensor),
											  array('nama'=>
													'Pemasangan','nilai'=>$logger->tgl_pemasangan),
											  array('nama'=>
													'Akhir Garansi','nilai'=>$logger->garansi),
											  array('nama'=>'Elevasi','nilai'=>$data->elevasi),
											//  array('nama'=>'No. SIM','nilai'=>$data->nosell),

											  //'simcard'=>$data->nosell,
											 );
					}
				}
			}
	
			$data_terakhir=array(
			'data'=>$data_informasi,
				'elevasi'=>$data->elevasi,
			);
		echo json_encode($data_terakhir);
		
}
	
	##################### Akhir ##########################	
}
