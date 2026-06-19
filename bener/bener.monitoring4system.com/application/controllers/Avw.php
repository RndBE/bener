<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Avw extends CI_Controller {

function __construct() {
 		parent::__construct();
 		
 	//	$this->load->model('m_analisa');
 	}
	function set_sensordash()
	{
		
		$tabel=$this->input->get('tabel');
		$idsensor=$this->input->get('idavw');
		$idparameter=$this->input->get('id_param');
		
		$this->session->set_userdata('tabel',$tabel);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_sensor=$this->db->query("SELECT * FROM sensor where id_avw='".$idsensor."'");
		if($q_sensor->num_rows() > 0)
		{
		$sensor = $q_sensor->row();
            $session = array(
				'idlogger' => $sensor->logger_id,
                'idsensor' => $sensor->id_avw,
            	'nama_sensor' => $sensor->nama_sensor,
            	
            );
         
            $this->session->set_userdata($session);
			$querylogger=$this->db->query('select * from t_logger INNER JOIN t_lokasi ON t_logger.lokasi_logger=t_lokasi.idlokasi where id_logger="'.$sensor->logger_id.'";');
			$log=$querylogger->row();
			$lokasilog=$log->nama_lokasi;
			$this->session->set_userdata('namalokasi',$lokasilog);
			
		}
		$q_parameter=$this->db->query("SELECT * FROM parameter_avw where id='".$idparameter."' ");
		if($q_parameter->num_rows() > 0)
		{
		//$this->session->unset_userdata($sessionavw);

		$parameteravw = $q_parameter->row();
          
            $sessionavw= array(
				'idparameter' => $parameteravw->id,
            	'nama_parameter' => $parameteravw->nama_parameter,
				'jenis_parameter' => $parameteravw->jenis_parameter,
            	'satuan' => $parameteravw->satuan,
				'kolom' =>$parameteravw->kolom
            );
         		
            $this->session->set_userdata($sessionavw);
		}
		
		redirect('avw/analisa');
	}
		function set_sensorcombo()
	{
		
		$tabel=$this->input->get('tabel');
		$idlog=$this->uri->segment(3);
		$this->session->set_userdata('tabel',$tabel);
		
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_sensor=$this->db->query("SELECT * FROM sensor where logger_id='".$idlog."' limit 1");
		if($q_sensor->num_rows() > 0)
		{
		$sensor = $q_sensor->row();
            $session = array(
				'idlogger' => $sensor->logger_id,
                'idsensor' => $sensor->id_avw,
            	'nama_sensor' => $sensor->nama_sensor,
            	
            );
         
            $this->session->set_userdata($session);
			$querylogger=$this->db->query('select * from t_logger INNER JOIN t_lokasi ON t_logger.lokasi_logger=t_lokasi.idlokasi where id_logger="'.$idlog.'";');
			$log=$querylogger->row();
			$lokasilog=$log->nama_lokasi;
			$this->session->set_userdata('namalokasi',$lokasilog);
			
		}
		$q_parameter=$this->db->query("SELECT * FROM parameter_avw where avw_id='".$this->session->userdata('idsensor')."' ");
		if($q_parameter->num_rows() > 0)
		{
		$parameteravw = $q_parameter->row();
          
            $sessionavw= array(
				'idparameter' => $parameteravw->id,
            	'nama_parameter' => $parameteravw->nama_parameter,
				'jenis_parameter' => $parameteravw->jenis_parameter,
            	'satuan' => $parameteravw->satuan,
				'kolom' =>$parameteravw->kolom
            );
         
            $this->session->set_userdata($sessionavw);
		}
		
		redirect('avw/analisa');
	}

	function set_sensor()
	{
		$tabel=$this->uri->segment(3);
		$idsensor=$this->uri->segment(4);
		$this->session->set_userdata('namalokasi',$this->uri->segment(5));
		$this->session->set_userdata('tabel',$tabel);
		$tgl=date('Y-m-d');
		$this->session->set_userdata('pada',$tgl);
		$this->session->set_userdata('data','hari');
		$q_sensor=$this->db->query("SELECT * FROM sensor where id_avw='".$idsensor."'");
		if($q_sensor->num_rows() > 0)
		{
		$sensor = $q_sensor->row();
            
            $session = array(
				'idlogger' => $sensor->logger_id,
                'idsensor' => $sensor->id_avw,
            	'nama_sensor' => $sensor->nama_sensor,
            	
            );
         
            $this->session->set_userdata($session);
		}
		$q_parameter=$this->db->query("SELECT * FROM parameter_avw where avw_id='".$idsensor."' order by id limit 1");
		if($q_parameter->num_rows() > 0)
		{
		$parameteravw = $q_parameter->row();
          
            $sessionavw= array(
				'idparameter' => $parameteravw->id,
            	'nama_parameter' => $parameteravw->nama_parameter,
				'jenis_parameter' => $parameteravw->jenis_parameter,
            	'satuan' => $parameteravw->satuan,
				'kolom' => $parameteravw->kolom
            );
         
            $this->session->set_userdata($sessionavw);
		}
		
		redirect('avw/analisa');
	}



 public function menusensor($idsensor)
	{
	 $data=array();
		$q_parameter=$this->db->query("SELECT * FROM parameter_avw where avw_id='".$this->session->userdata('idsensor')."'");
	 foreach($q_parameter->result() as $param)
	 {
		 $data[]=array(
		 'idSensor'=>$param->id,'namaSensor'=>$param->nama_parameter,'fieldSensor'=>$param->satuan
		 );
	 }
        
       $data_param = json_encode($data);
		return json_decode($data_param);
	}

function set_parametervw()
{
	$q_parameter=$this->db->query("SELECT * FROM parameter_avw where id='".$this->input->post('mnsensor')."'");
		if($q_parameter->num_rows() > 0)
		{
		$parameter = $q_parameter->row();
            //data hasil seleksi dimasukkan ke dalam $session
            $session = array(
				//'idlogger' => $parameter->logger_id,
                'idparameter' => $parameter->id,
            	'nama_parameter' => $parameter->nama_parameter,
				'jenis_parameter' => $parameter->jenis_parameter,
            	'kolom' => $parameter->kolom,
				'satuan'=>$parameter->satuan
            );
            //data dari $session akhirnya dimasukkan ke dalam session
            $this->session->set_userdata($session);
}
	redirect('avw/analisa');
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
	elseif($this->input->post('data') == 'range')
	{
	    $dari=date('Y-m-d H:i',(mktime(date('H'),0,0,date('m'),date('d')-1,date('Y'))));
	   
	     $sampai=date('Y-m-d H:i',(mktime(date('H'),0,0,date('m'),date('d'),date('Y'))));
		
		$this->session->set_userdata('dari',$dari);
		$this->session->set_userdata('sampai',$sampai);

	}
	$this->session->set_userdata('data',$this->input->post('data'));
	redirect('avw/analisa');
}

function settgl()
{
	$tgl=str_replace('/', '-', $this->input->post('tgl'));
	$this->session->set_userdata('pada',$tgl);	
	redirect('avw/analisa');
}

function setbulan()
{
	$tgl=str_replace('/', '-', $this->input->post('bulan'));
	$this->session->set_userdata('pada',$tgl);	
	redirect('avw/analisa');
}

function settahun()
{
	$tgl=str_replace('/', '-', $this->input->post('bulan'));
	$this->session->set_userdata('pada',$tgl);	
	redirect('avw/analisa');
}
	
function setrange()
{
	$this->session->set_userdata('dari',$this->input->post('dari'));
	$this->session->set_userdata('sampai',$this->input->post('sampai'));
	redirect('avw/analisa');
}

function analisa()
{
	
	if($this->session->userdata('logged_in'))
		{
		$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$this->session->userdata('idsensor')."'");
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
		else{
						$a=0;
						$b=0;
						$r0=0;
						$t0=0;
						$tct=0;
						$elv_tim=0;
						//$ax=$a*$r0;
						$c=0;
						$elevasi=0;
		}
        	if($this->session->userdata('data')=='hari')
        	{
				$data=array();
				$min=array();
				$max=array();

				$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				
							
				$satuan=$this->session->userdata('satuan');
				$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$nama_sensor;
								// $q_datavw=$this->db->query("select waktu,".$kolom1." from avw where code_logger='".$log->id_logger."' order by waktu desc limit 1");
								$query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
								
							}	
		
				
      			foreach($query_data->result() as $datalog)
				{
					if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
									//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$bunit=$datalog->$nama_sensor;
						$kpa=((($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0)));
						$mh2o=$kpa*10.017;
						$ru=((abs($kpa))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;
						$rumin=((abs($kpamin))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
					$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=((abs($kpamax))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
						}
					else{
						$temp=0;
					}
					
					
					if($this->session->userdata('jenis_parameter') == 'b_unit')
					{
						$dataavw=number_format($bunit,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $bunitmin.",". $bunitmax ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'kpa')
					{
						$dataavw=number_format($kpa,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($kpamin,2,'.','').",". number_format($kpamax,2,'.','')."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'mh2o')
					{
						$dataavw=number_format($mh2o,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($mh2omin,2,'.','').",". number_format($mh2omax,2,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($rumin,3,'.','').",". number_format($rumax,3,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'term')
					{
						$dataavw=number_format($temp,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $datalog->min.",". $datalog->max ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'elevasi')
					{
						$dataavw=number_format($elev,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($elevmin,2,'.','').",". number_format($elevmax,2,'.','') ."]";
					}
					else {
						$dataavw=number_format($datalog->$nama_sensor,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".number_format($dataavw,3,'.','')."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $datalog->min.",". $datalog->max ."]";
					}

			}
				########
		
		$dataAnalisa=array(
				'idLogger' =>$this->session->userdata('idlogger'),
				'namaSensor' =>$nama_parameter,
				'satuan'=>$satuan,
				'data'=>$data,
				'nosensor'=>$sensor,
				'range'=>$range,
				'tooltip'=>"Waktu %d-%m-%Y %H:%M"				
			);
				$dataparam=json_encode($dataAnalisa);
        		$data['data_sensor']=json_decode($dataparam);
        	}
        	elseif($this->session->userdata('data')=='bulan')
        	{
				$data=array();
				$min=array();
				$max=array();

				/*$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				$select='avg('.$this->session->userdata('kolom').') as '.$nama_sensor;
							
				$satuan=$this->session->userdata('satuan');	
		
				$query_data = $this->db->query("SELECT DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
      			foreach($query_data->result() as $datalog)
							{
							*/
				$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				
							
				$satuan=$this->session->userdata('satuan');
				$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$nama_sensor;
								// $q_datavw=$this->db->query("select waktu,".$kolom1." from avw where code_logger='".$log->id_logger."' order by waktu desc limit 1");
								$query_data = $this->db->query("SELECT DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
								
							}	
		
				
      			foreach($query_data->result() as $datalog)
				{
					if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
						}
					else{
						$temp=0;
					}
							
						$bunit=$datalog->$nama_sensor;
						$kpa=(($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0));
						$mh2o=$kpa*10.017;
						$ru=((abs($kpa))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;
						$rumin=((abs($kpamin))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
					$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=((abs($kpamax))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
					
					if($this->session->userdata('jenis_parameter') == 'b_unit')
					{
						$dataavw=number_format($bunit,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". $bunitmin.",". $bunitmax ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'kpa')
					{
						$dataavw=number_format($kpa,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". number_format($kpamin,2,'.','').",". number_format($kpamax,2,'.','')."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'mh2o')
					{
						$dataavw=number_format($mh2o,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". number_format($mh2omin,2,'.','').",". number_format($mh2omax,2,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". number_format($rumin,3,'.','').",". number_format($rumax,3,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'elevasi')
					{
						$dataavw=number_format($elev,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". number_format($elevmin,2,'.','').",". number_format($elevmax,2,'.','') ."]";
					}
					else {
						$dataavw=number_format($datalog->$nama_sensor,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari."),". $datalog->min.",". $datalog->max ."]";
					}
							}
	
		
		$dataAnalisa=array(
				'idLogger' =>$this->session->userdata('idlogger'),
				'namaSensor' =>$nama_parameter,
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

				/*$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				$select='avg('.$this->session->userdata('kolom').') as '.$nama_sensor;
							
				$satuan=$this->session->userdata('satuan');	
		
				$query_data = $this->db->query("SELECT MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by MONTH(waktu),YEAR(waktu);");
      		foreach($query_data->result() as $datalog)
							{
							*/
				$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				
							
				$satuan=$this->session->userdata('satuan');
				$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by MONTH(waktu),YEAR(waktu) order by waktu asc;");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$nama_sensor;
								// $q_datavw=$this->db->query("select waktu,".$kolom1." from avw where code_logger='".$log->id_logger."' order by waktu desc limit 1");
								$query_data = $this->db->query("SELECT MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$kolom1.") as min,max(".$kolom1.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by MONTH(waktu),YEAR(waktu) order by waktu asc;");
								
							}	
		
				
      			foreach($query_data->result() as $datalog)
				{
					if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
						}
					else{
						$temp=0;
					}
							
						$bunit=$datalog->$nama_sensor;
						$kpa=(($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0));
						$mh2o=$kpa*10.017;
						$ru=((abs($kpa))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;
						$rumin=((abs($kpamin))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
					$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=((abs($kpamax))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
					
					if($this->session->userdata('jenis_parameter') == 'b_unit')
					{
						$dataavw=number_format($bunit,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". $bunitmin.",". $bunitmax ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'kpa')
					{
						$dataavw=number_format($kpa,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". number_format($kpamin,2,'.','').",". number_format($kpamax,2,'.','')."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'mh2o')
					{
						$dataavw=number_format($mh2o,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". number_format($mh2omin,2,'.','').",". number_format($mh2omax,2,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". number_format($rumin,3,'.','').",". number_format($rumax,3,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'elevasi')
					{
						$dataavw=number_format($elev,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". number_format($elevmin,2,'.','').",". number_format($elevmax,2,'.','') ."]";
					}
				else {
						$dataavw=number_format($datalog->$nama_sensor,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1),". $datalog->min.",". $datalog->max ."]";
					}
							}
	
		
		$dataAnalisa=array(
				'idLogger' =>$this->session->userdata('idlogger'),
				'namaSensor' =>$nama_parameter,
				'satuan'=>$satuan,
				'data'=>$data,
				'nosensor'=>$sensor,
				'range'=>$range,
				'tooltip'=>"Tanggal %d-%m-%Y"				
			);
				$dataparam=json_encode($dataAnalisa);
        		$data['data_sensor']=json_decode($dataparam);
        	}
		elseif($this->session->userdata('data')=='range')
        	{
				$data=array();
				$min=array();
				$max=array();

				$sensor=$this->session->userdata('kolom');	
				$nama_sensor="Rerata_".$this->session->userdata('jenis_parameter');
				$nama_parameter="Rerata_".$this->session->userdata('nama_parameter');
				
							
				$satuan=$this->session->userdata('satuan');
				$kolom=explode(',',$sensor);
							if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$select='avg('.$kolom1.') as '.$nama_sensor.','.$kolom2;
								$query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu >='".$this->session->userdata('dari')."' and waktu <='".$this->session->userdata('sampai')."' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
							}
							else{
								$kolom1=$kolom[0];
								$select='avg('.$kolom1.') as '.$nama_sensor;
								// $q_datavw=$this->db->query("select waktu,".$kolom1." from avw where code_logger='".$log->id_logger."' order by waktu desc limit 1");
								$query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu >='".$this->session->userdata('dari')."' and waktu <='".$this->session->userdata('sampai')."' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu) order by waktu asc;");
								
							}	
		
				
      			foreach($query_data->result() as $datalog)
				{
					if(count($kolom) > 1)
						{
								$temp=$datalog->$kolom2;
						}
					else{
						$temp=0;
					}
							
					
						
						
								//$waktu[]= date('Y-m-d H',strtotime($datalog->waktu)).":00";
						$bunit=$datalog->$nama_sensor;
						$kpa=((($a*pow($bunit,2))+($b*$bunit)+$c)-($tct*($temp-$t0)));
						$mh2o=$kpa*10.017;
						$ru=((abs($kpa))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elev=$elevasi+$mh2o;
					
					##### Min #########
						$bunitmin=$datalog->min;
						$kpamin=(($a*pow($bunitmin,2))+($b*$bunitmin)+$c)-($tct*($temp-$t0));
						$mh2omin=$kpamin*10.017;
						$rumin=((abs($kpamin))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmin=$elevasi+$mh2omin;
					##### Max #########
					$bunitmax=$datalog->max;
						$kpamax=(($a*pow($bunitmax,2))+($b*$bunitmax)+$c)-($tct*($temp-$t0));
						$mh2omax=$kpamax*10.017;
						$rumax=((abs($kpamax))*100)/((($elv_tim-$elevasi)*19.02)/100);
						$elevmax=$elevasi+$mh2omax;
					
					if($this->session->userdata('jenis_parameter') == 'b_unit')
					{
						$dataavw=number_format($bunit,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $bunitmin.",". $bunitmax ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'kpa')
					{
						$dataavw=number_format($kpa,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($kpamin,2,'.','').",". number_format($kpamax,2,'.','')."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'mh2o')
					{
						$dataavw=number_format($mh2o,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($mh2omin,2,'.','').",". number_format($mh2omax,2,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'ru')
					{
						$dataavw=number_format($ru,3,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($rumin,3,'.','').",". number_format($rumax,3,'.','') ."]";
					}
					elseif($this->session->userdata('jenis_parameter') == 'elevasi')
					{
						$dataavw=number_format($elev,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". number_format($elevmin,2,'.','').",". number_format($elevmax,2,'.','') ."]";
					}
					else {
						$dataavw=number_format($datalog->$nama_sensor,2,'.','');
								$data[]= "[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),".$dataavw."]";
								$range[] ="[ Date.UTC(".$datalog->tahun.",".$datalog->bulan."-1,".$datalog->hari.",".$datalog->jam."),". $datalog->min.",". $datalog->max ."]";
					}

			}
		
		$dataAnalisa=array(
				'idLogger' =>$this->session->userdata('idlogger'),
				'namaSensor' =>$nama_parameter,
				'satuan'=>$satuan,
				'data'=>$data,
				'nosensor'=>$sensor,
				'range'=>$range,
				'tooltip'=>"Waktu %d-%m-%Y %H:%M"				
			);
				$dataparam=json_encode($dataAnalisa);
        		$data['data_sensor']=json_decode($dataparam);
        	}

	

		$data['menu_sensor']=$this->menusensor($this->session->userdata('idlogger'));
		$data['konten']='konten/back/analisa_avw';
		$this->load->view('template_admin/site_back',$data);
		}
		else
		{
		    redirect('login');
		}
}


}
