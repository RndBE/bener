<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Informasi extends CI_Controller {
	function __construct()
	{
		parent :: __construct();
		$this->load->model('m_bat');

		
	}
	

	public function index()
	{
		$skr2 = date('Y-m-d H:i',mktime(0,0,0,date('m'),date('d')-1,date('Y')));

		$idlogger=$this->input->get('idlogger');
		$data_informasi=array();

		$query = $this->db->query('SELECT * from kategori_logger INNER JOIN t_logger on t_logger.kategori_log = kategori_logger.id_katlogger;');
		
		
		foreach($query->result() as $code_l)
		{
			$tabel = $code_l->tabel;
		}
		
				
	//	$q_info23=$this->db->query('SELECT * FROM t_info_bat where code_logger="'.$idlogger.'" and waktu>="'.$skr2.'"');
	//	$q_info23=$this->db->query('SELECT * FROM t_info_bat where code_logger="'.$idlogger.'" and waktu>=curdate()-1');
			//	foreach($q_info23->result() as $info_23)
				/*{
					$info2 = $info_23->info2;
					$info3 = $info_23->info3;
					
					if(empty($info2)) {
							$info2p = 'Tidak ada Data';	
					}
					else {
						$info2p = $info2;
					}
					
					if(empty($info3)) {
							
						$info2p = 'Tidak ada Data';	
					}
					else {
						$info2p = $info2;
					}
					
				}*/

		
/*		$query_status=$this->db->query('SELECT * FROM catatan where logger_id="'.$idlogger.'" order by waktu desc limit 1');
				foreach($query_status->result() as $dtstatus)
				{
					$keterangan= $dtstatus->keterangan;
				}
*/		
		$query_informasi=$this->db->query('SELECT * FROM t_info where logger_id="'.$idlogger.'"');
			foreach($query_informasi->result() as $data)
			{
				$query_logger=$this->db->query('SELECT * FROM t_logger where id_logger="'.$idlogger.'"');
				foreach($query_logger->result() as $logger)
				{
					$query_kategori=$this->db->query('SELECT * FROM kategori_logger where id_katlogger="'.$logger->kategori_log.'"');
					foreach($query_kategori->result() as $kategori)
					{
						$query_ceksd=$this->db->query('SELECT sensor13 FROM '.$kategori->tabel.' where code_logger="'.$idlogger.'" order by waktu desc limit 1');
						foreach($query_ceksd->result() as $ceksd)
						{
							if($ceksd->sensor13 == '1')
							{
								$status_sd='OK';
							}
							else{
								$status_sd='Terjadi Kesalahan';
							}
						}
					}
				}
				
				/*	if(empty($info2)) {
							$info2p = 'Tidak ada Data';	
					}
					else {
						$info2p = $info2;
					}
					
					if(empty($info3)) {
							
						$info3p = 'Tidak ada Data';	
					}
					else {
						$info3p = $info3;
					} */
				$data_informasi[]=array(
					'idlogger'=>$data->logger_id,
					'seri'=>$logger->seri,
					'sensor'=>$logger->sensor,
					//'simcard'=>$data->nosell,
					'elevasi'=>$data->elevasi,
					//'status'=>strip_tags($keterangan),
					'status_sd'=>$status_sd,
					//'notif'=>$this->notif($data->logger_id,$kategori->tabel),
					
					//'notif4'=>$this->notif4($data->logger_id,$kategori->tabel),
					//'notif2'=>$info2p,
					//'notif3'=>$info3p,
			//		'simcard'=>$data->nosell,

	
					);
			}
		echo json_encode($data_informasi);
		

		
	}
	
		function notif($idlogger,$tabel)
//		function notif()
	{
		//$tabel='awlr';
			//$this->input->get('tabel');

//		if($this->m_awlr->m_notif('10014')->num_rows() > 0)
		if($this->m_bat->m_notif($idlogger,$tabel)->num_rows() > 0)
		{
			//foreach($this->m_awlr->m_notif('10014')->result() as $notif)
			foreach($this->m_bat->m_notif($idlogger,$tabel)->result() as $notif)
				{
					if(empty($notif->sensor15)){
						$a='data belum atau tidak masuk sejak '.$notif->waktu;
					}
					else if($notif->sensor15 < 11)
					{
						$a= ' Bateray lemah '.$notif->sensor15;
						//$this->session->set_userdata('notif','Bateray lemah');
						//$this->load->view('analisa_awlr',$notif->sensor15);
					}
					else{
						$a='Baterai aman';
					}

				}

		}else{
			$a = 'Tidak ada Data';
		}
		return $a;
		//echo $a;	

	}
	function notif4($idlogger,$tabel)
//	function notif4()
	{		
//		$idlogger=$this->input->get('idlogger');
		//$skr1 = date('Y-m-d H:i',mktime(0,0,0,date('01'),date('01'),date('2021')));
		$skr2 = date('Y-m-d H:i',mktime(5,0,0,date('m'),date('d'),date('Y')));
		$skr3 = date('Y-m-d H:i',mktime(19,0,0,date('m'),date('d'),date('Y')));
		
		
		
		if($this->m_bat->m_notif4($idlogger,$tabel)->num_rows()>0)
		{
			

			$dat=array();
			foreach($this->m_bat->m_notif4($idlogger,$tabel)->result() as $notif4) {

				$dat[]=$notif4->sensor15;
				//echo $notif4->waktu;
				$wkt[] = $notif4->waktu;
			}

			//if(date('2021-1-1 13:0') <= $skr2) {
			//	$d='tidak ada pengisian'.$dat[0].' '.$dat[1]. ' '.$notif4->waktu;
			//}
			$jml_s = count($dat)-1;
			$jml1 = count($dat)-2;
			$jml2 = count($dat)-3;
			
			if(date('Y-m-d H:i',mktime(13,0,0,date('m'),date('d'),date('Y'))) > $skr2 && date('Y-m-d H:i',mktime(13,0,0,date('m'),date('d'),date('Y'))) < $skr3) {
				//if($dat[0]<=$dat[1]) {
				if($dat[$jml_s]>=$dat[0]) {
					$d='baterai sedang terisi '.$dat[$jml_s];					
				}
				elseif($dat[$jml2]>$dat[$jml1]&&$dat[$jml1]>$dat[$jml_s]) 
				{
		
					$d='tidak ada pengisian '.$dat[$jml_s].'pada '.$notif4->waktu;
				}
				
				else{
				
					$d='tidak ada pengisian'; 
				}
			}
			else {
				$d='tidak ada pengisian '.$dat[$jml_s];
			}
				
		}
		else {
			$d = 'Tidak ada Data';
		}
		return $d;
		//echo $d;
	}

		function notif2($idlogger,$tabel)
//	function notif2()
	{	//$idlogger=$this->input->get('idlogger');
		if($this->m_bat->m_notif2($idlogger,$tabel)->num_rows() > 0)
		{
			
			//$waktu=array();
			$maks=array();
			foreach($this->m_bat->m_notif2($idlogger,$tabel)->result() as $notif2)
			{
				$maks[]=$notif2->sensor15;
				//$waktu[]=$notif2->waktu;

			}
			if($maks[]=0)
			{
			$b='data 0';
			}
			
			//$ave = array_sum($maks)/count($maks);
			//echo max($max);
			if(max($maks)<=13.5) {
				//echo $waktu[0];
				$b='cuaca atau pengisian kurang maks. dg V maks. '.max($maks).' V';
			}
			elseif($maks[5]>$maks[10]){
				$b="tdk ada pengisian baterai pada".$notif2->waktu;
				//echo $waktu[];
			}
			else {
				$b="tidak terjadi masalah ";
			}
		//}else if{
		//	$b = 'Tidak ada Data';
		}
		
		else {
			$b = 'Tidak ada Data';
		}
		return $b ;
		//echo $b;
	}
	
//	function notif3($idlogger)
	function notif3($idlogger,$tabel)
	{	//$idlogger=$this->input->get('idlogger');
		if($this->m_bat->m_notif3($idlogger,$tabel)->num_rows() > 0)
		{
			foreach($this->m_bat->m_notif3($idlogger,$tabel)->result() as $notif3)
			{
				$dt[]=$notif3->sensor15;
				$wt[] = $notif3->waktu;
			
			}
			$jm = count($dt)-1;
			if($dt[$jm]<=10) {
				$c='baterai mulai drop dg tegangan '.$dt[$jm].'V ';
					
			}
			else if($dt[$jm]>14) {
				$c = 'ada masalah di logger';			
			}
			else {
				$c='baterai aman '.$dt[$jm].'V ';
				}

		}
	
		
		else if ($this->m_bat->m_notif31($idlogger,$tabel)->num_rows() > 0) {
			foreach($this->m_bat->m_notif31($idlogger,$tabel)->result() as $notif31)
			{
			$dt2[]=$notif31->sensor15;
			$wt2[] = $notif31->waktu;
		
			}
			$jm2 = count($dt2)-1;
			if($dt2[$jm2]<=10) {
				$c='baterai mulai drop dg tegangan '.$dt[$jm].'V pada '.$wt[$jm];
					
			}
			elseif($dt[$jm]>14) {
				$c = 'ada masalah di logger';	}
			else {
				$c='baterai aman '.$dt2[$jm2].'V';
				}
		
		}
		else {
			$c = 'Tidak ada Data';
			}
		return $c;
	//	echo $c;
	}

	
function notif231($idlogger)
{	
//	$idlogger=$this->input->get('idlogger');
			if($this->m_bat->m_notif23($idlogger)->num_rows() > 0)
		{
			//foreach($this->m_awlr->m_notif('10014')->result() as $notif)
			foreach($this->m_bat->m_notif23($idlogger)->result() as $notif)
				{
					$e = $notif->info2;

				}

		}else{
			$e = 'Tidak ada Data';
		}
		return $e;
		//echo $e;
}
	
function notif232($idlogger)
{	
//	$idlogger=$this->input->get('idlogger');
		if($this->m_bat->m_notif23($idlogger)->num_rows() > 0)
		{
			//foreach($this->m_awlr->m_notif('10014')->result() as $notif)
			foreach($this->m_bat->m_notif23($idlogger)->result() as $notif)
				{
					$f = $notif->info3;

				}

		}else{
			$f = 'Tidak ada Data';
		}
		return $f;

}

	################# input info #############
function tambah_info()
{
$query = $this->db->query('SELECT * from kategori_logger INNER JOIN t_logger on t_logger.kategori_log = kategori_logger.id_katlogger;');
	foreach($query->result() as $code_l)
	{		
			
			
			$idlog= $code_l->id_logger;
			$tabel = $code_l->tabel;
			$data = array(
			'info2' => $this->notif2($idlog,$tabel),
			// $idlogger;
			//echo $this->notif2($idlogger,$tabel);
			'info3' => $this->notif3($idlog,$tabel),
			'code_logger' => $idlog,
			'waktu' => date("Y-m-d H:m:",time()),
			
			);

			$this->db->insert('t_info_bat', $data);

		
			
		}
echo "telah diperbarui";
}

############### END ################
}

