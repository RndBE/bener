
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
				foreach ($this->m_dashboard->get_logger($kat->id_katlogger) as $log){
					$id_logger=$log->id_logger;
					$parameter=array();
					
						
					foreach ($this->m_dashboard->parameter($log->id_logger) as $param) {
						$kolom=$param->kolom_sensor;
						$tabel=$kat->tabel;
						$nm_parameter=str_replace("_"," ",$param->nama_parameter);
						
						
							foreach ($this->m_dashboard->data($id_logger,$kolom,$tabel) as $dt){

						$dta=$dt->$kolom;
						$waktu=$dt->waktu;
					}
						
						
					$get='tabel='.$kat->tabel.'&id_param='.$param->id_param;
						if($kolom == 'status')
						{
							$link_sensor= $param->nama_parameter;
						}else{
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
	    		<div class="widget-box" style="background-color:#dfe4e6c2">
	    		<div class="widget-title" style="background-color:'.$color.'"><span class="icon"><i class="icon-flag"></i></span>
				<h5>'.$log->nama_logger.' </h5>
			 
				<div style="text-align: right;font-size: 12px;
                font-weight: bold;
                padding: 12px;
                line-height: 12px;">'.$waktu.' </div>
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
                		  $contenta[]= '<div class="row-fluid">'.join(' ',$datlog).'</div>';
                		}
						
				$kategori[]=join(' ',$content);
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
