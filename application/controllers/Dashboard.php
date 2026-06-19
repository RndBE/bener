
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {
	function __construct() {
 		parent::__construct();
 		
 		$this->load->model('m_dashboard');
 	}


	public function index()
	{
		if($this->session->userdata('logged_in'))
		{
			$kategori=array();
			foreach ($this->m_dashboard->kategori_logger()  as $kat) {
				$content=array();
				if($kat->id_katlogger == '5')
					{ 
					foreach ($this->m_dashboard->get_logger($kat->id_katlogger) as $log){
					$id_logger=$log->id_logger;
	
					/*foreach($q_datavw->result() as $dtvw){*/			
			$sen_avw=array();	
					$q_sensorvw=$this->db->query("select * from sensor where logger_id='".$log->id_logger."'");
					foreach($q_sensorvw->result() as $sensorvw){
					//$kolom=$sensorvw->kolom;
					$tabel=$kat->tabel;	
					//$kalibrasi=array();
						$q_dataset=$this->db->query("select * from dataset_avw where avw_setid='".$sensorvw->id_avw."'");	
						if($q_dataset->num_rows() > 0)
						{
							foreach($q_dataset->result() as $dtset){	
						$a=$dtset->a;
						$b=$dtset->b;
						$r0=$dtset->L0;
						$t0=$dtset->t0;
						$tct=$dtset->tct;
						//$ax=$a*$r0;
						$c=-($a*pow($r0,2)+($b*$r0));
						$elevasi=$dtset->elevasi;
						$kalibrasi='
						<tr><td>A</td><td>'.$a.'</td></tr>
						<tr><td>B</td><td>'.$b.'</td></tr>
						<tr><td>C</td><td>'.number_format($c,5).'</td></tr>
						<tr><td>Tct</td><td>'.number_format($tct,5).'</td></tr>
						<tr><td>L<sub>0</sub></td><td>'.$r0.'</td></tr>
						<tr><td>T<sub>0</sub></td><td>'.$t0.'</td></tr>
						<tr><td>Calibration Sheet</td><td>'.anchor('unggah/kalibrasi/'.$dtset->serial.'.pdf',$dtset->serial,'target="_blank"').'</td></tr>';	
						}
							$kalibrasisheet=$kalibrasi;
						}
						else{
							
							$kalibrasisheet=' ';
						}
						$dtavwparameter=array();
						$q_paramavw=$this->db->query("select * from parameter_avw where avw_id='".$sensorvw->id_avw."'");
						foreach($q_paramavw->result() as $dtparam){	
							//$kolom=$dtparam->kolom;

						$kolom=explode(',',$dtparam->kolom);
						if(count($kolom) > 1)
							{
								$kolom1=$kolom[0];
								$kolom2=$kolom[1];
								$qdataavw=$this->db->query("SELECT waktu,".$kolom1.",".$kolom2." FROM temp_avw where code_logger='".$id_logger."' ");
							}
							else{
								$kolom1=$kolom[0];
								$qdataavw=$this->db->query("SELECT waktu,".$kolom1." FROM temp_avw where code_logger='".$id_logger."' ");
								
							}
						foreach($qdataavw->result() as $dtvw){
							if(count($kolom) > 1)
							{
								$temp=$dtvw->$kolom2;
							}
							$waktuavw=$dtvw->waktu;
							$dataavw=$dtvw->$kolom1;
							$b_unit=$dataavw;
							$kpa=(($a*pow($b_unit,2))+($b*$b_unit)+$c)-($tct*($temp-$t0));
							// $mh2o=$kpa*0.1022; KPA
							$mh2o=$kpa*10.017; // kgf/cm
							$elev=$elevasi+$mh2o;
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
							elseif($dtparam->jenis_parameter=='elevasi'){
								  $dta=number_format($elev,3);
							  }
							else{
								$dta=$dataavw;
							}
							//$kat->controller.'/set_sensor/'.$kat->tabel.'/'.$dtparam->id.'/'.$loklogger->nama_lokasi;
							$get='tabel='.$kat->tabel.'&id_param='.$dtparam->id.'&idavw='.$dtparam->avw_id;
							$link_sensor= anchor($kat->controller.'/set_sensordash?'.$get,$dtparam->nama_parameter);
							$dtavwparameter[]='<td>'.$link_sensor.'</td><td>'.$dta.' '.$dtparam->satuan.'</td>';	
							}
						
						$awal=date('Y-m-d H:i',(mktime(date('H')-1)));
						if($waktuavw >= $awal)
						{
							$color="#98FB98";
						}
						else{
							$color="#FF6347";
						}
							
						
						$sen_avw[]='
						<div class="span3">
						<div class="widget-box" style="background-color:#dfe4e6c2">
						<div class="widget-title"><span class="icon"><i class="icon-flag"></i></span>
						<h5>'.$sensorvw->nama_sensor.' </h5>
						</div>
						<div class="widget-content nopadding" >
						<table class="table table-bordered" >
						<thead>
						<tr>
						<th>Parameter</th>
						<th>Value</th>
						</tr>
						</thead>
						<tbody>
						<tr>'.join(' </tr><tr>',$dtavwparameter).'</tr>
						'.$kalibrasisheet.'
						</tbody>
						</table>
						</div>
						</div>
						</div>
							';
							}
						
						$datarrayavw=array();
                		foreach(array_chunk($sen_avw,4) as $avwlog){
                		   $datarrayavw[]= '<div class="row-fluid">'.join($avwlog,'').'</div>';
                		}
						$content[]='
						<div class="row-fluid">
						<div class="widget-box" style="background-color:#dfe4e6c2">
						<div class="widget-title" style="background-color:'.((isset($log->status_perbaikan) && $log->status_perbaikan == 1) ? '#8B5E3C' : $color).'"><span class="icon"><i class="icon-flag"></i></span>
						<h5>'.$log->nama_logger.((isset($log->status_perbaikan) && $log->status_perbaikan == 1) ? ' <span style="font-size:11px;background:#8B5E3C;color:#fff;padding:1px 6px;border-radius:4px;">Sedang Diperbaiki</span>' : '').' </h5>

						<div style="text-align: right;font-size: 12px;
						font-weight: bold;
						padding: 12px;
						line-height: 12px;"> '.$waktuavw.' </div>
						</div>
						
							'.join(' ',$datarrayavw).'
						
						</div>
						</div>
							';
					}
					$kategori[]=join(' ',$content);
					}
					else
					{
				
				foreach ($this->m_dashboard->get_logger($kat->id_katlogger) as $log){
					$id_logger=$log->id_logger;
					$parameter=array();
					
						
					foreach ($this->m_dashboard->parameter($log->id_logger) as $param) {
						$kolom=$param->kolom_sensor;
					//	$tabel=$kat->tabel;
						$tabel=$kat->temp;
						$nm_parameter=str_replace("_"," ",$param->nama_parameter);
						
						if(preg_match("/debit/i", $nm_parameter)){
							foreach ($this->m_dashboard->data($id_logger,$kolom,$tabel) as $dt){

						$dta=number_format(1380*(pow($dt->$kolom/100,2.5)),3);
						$waktu=$dt->waktu;
					}
						}
						elseif($kolom == 'status')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$id_logger.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_awlr where code_logger="'.$setews->logger_id.'" order by waktu desc limit 1');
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
							$dta=$status;	
								
							}
							
						}
						elseif($kolom == 'tma_ews')
						{
							$query_setews=$this->db->query('select * from set_ews where logger_ews ="'.$id_logger.'"');
							foreach($query_setews->result() as $setews)
							{
								$query_dataawlr=$this->db->query('select * from temp_awlr where code_logger="'.$setews->logger_id.'" order by waktu desc limit 1');
								foreach($query_dataawlr->result() as $dtlogews)
								{
									$dtews=$dtlogews->sensor1;
								}
					
							$dta=$dtews;	
								
							}
							
						}
						else{
							foreach ($this->m_dashboard->data($id_logger,$kolom,$tabel) as $dt){

						$dta=$dt->$kolom;
						$waktu=$dt->waktu;
							}
						}
						
					$get='tabel='.$kat->tabel.'&id_param='.$param->id_param;
						if($kolom == 'status')
						{
							$link_sensor= $param->nama_parameter;
						}
						else{
							$link_sensor= anchor($kat->controller.'/set_sensordash?'.$get,$param->nama_parameter);
						}
					//$link_sensor= anchor($kat->controller.'/set_sensordash?'.$get,$param->nama_parameter);
					$parameter[]='
					<td>'.$link_sensor.'</td><td>'.$dta.' '.$param->satuan.'</td>
					';	
					}
					$awal=date('Y-m-d H:i',(mktime(date('H')-1)));
						
						if($waktu >= $awal)
						{
							$color="#98FB98";
						}
						else{
							$color="#FF6347";
						}
					
					$content[]='
				<div class="span6">
	    		<div class="widget-box" style="background-color:#f5f7f6e0">
	    		<div class="widget-title" style="background-color:'.((isset($log->status_perbaikan) && $log->status_perbaikan == 1) ? '#8B5E3C' : $color).'"><span class="icon"><i class="icon-flag"></i></span>
				<h5>'.$log->nama_logger.((isset($log->status_perbaikan) && $log->status_perbaikan == 1) ? ' <span style="font-size:11px;background:#8B5E3C;color:#fff;padding:1px 6px;border-radius:4px;">Sedang Diperbaiki</span>' : '').' </h5>
			 
				<div style="text-align: right;font-size: 12px;
                font-weight: bold;
                padding: 10px;
                line-height: 10px;">'.$waktu.'</div>
				</div>
				<div class="widget-content nopadding" >
                    
				<table class="table table-bordered" >
				<thead>
				<tr>
				<th>Parameter</th>
				<th>Value</th>
				</tr>
				</thead>
				<tbody>
				<tr>
					'.join(' </tr><tr>',$parameter).'
					</tr>
					 
				</tbody>
				</table>
				</div>
				</div>
				</div>
					';
					
                	
				}
						$contenta=array();
						foreach(array_chunk($content,2) as $datlog){
                		  $contenta[]= ' '.join(' ',$datlog);
                		}
						
				$kategori[]=join(' ',$contenta);
			}
			}

		$data['data_konten']=$kategori;
		$data['konten']='konten/back/v_dashboard';
		$this->load->view('template_admin/site_back',$data);
	}
	else{
		redirect('login');
	}
	}


	function data_sensor($loggerid,$tabel)
	{
		$url="https://api.beacontelemetry.com/lokasi/dataterakhir?idalat=".$loggerid."&tabel=".$tabel."";
        $get_url = file_get_contents($url);
        $data = json_decode($get_url);
        return $data;
	}

}
