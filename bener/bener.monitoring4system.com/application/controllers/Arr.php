<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Arr extends CI_Controller {

function __construct() {
        parent::__construct();
        
    //  $this->load->model('m_analisa');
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
        
        redirect('arr/analisa');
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
		
		redirect('arr/analisa');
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
        redirect('arr/analisa');
    }



 public function menusensor($idlogger)
    {
     $data=array();
        $q_parameter=$this->db->query("SELECT * FROM parameter_sensor where logger_id='".$idlogger."'");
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
    redirect('arr/analisa');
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
    redirect('arr/analisa');
}

function settgl()
{
    $tgl=str_replace('/', '-', $this->input->post('tgl'));
    $this->session->set_userdata('pada',$tgl);  
    redirect('arr/analisa');
}

function setbulan()
{
    $tgl=str_replace('/', '-', $this->input->post('bulan'));
    $this->session->set_userdata('pada',$tgl);  
    redirect('arr/analisa');
}

function settahun()
{
    $tgl=str_replace(' ', '', $this->input->post('bulan'));
    $this->session->set_userdata('pada',$tgl);  
    redirect('arr/analisa');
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
                if($sensor=='sensor9')
                {
                $nama_sensor="Akumulasi_".$this->session->userdata('nama_parameter');
                $select='sum('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }else{
                $nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
                $select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }
                            
                $satuan=$this->session->userdata('satuan');     
        
                $query_data = $this->db->query("SELECT HOUR(waktu) as jam,DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by HOUR(waktu),DAY(waktu),MONTH(waktu),YEAR(waktu);");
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
    
        
        $dataAnalisa=array(
                'idLogger' =>$this->session->userdata('idlogger'),
                'namaSensor' =>$nama_sensor,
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

                $sensor=$this->session->userdata('kolom');              
                if($sensor=='sensor9')
                {
                $nama_sensor="Akumulasi_".$this->session->userdata('nama_parameter');
                $select='sum('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }else{
                $nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
                $select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }           
                $satuan=$this->session->userdata('satuan');     
        
                $query_data = $this->db->query("SELECT DAY(waktu) as hari,MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by DAY(waktu),MONTH(waktu),YEAR(waktu);");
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
                if($sensor=='sensor9')
                {
                $nama_sensor="Akumulasi_".$this->session->userdata('nama_parameter');
                $select='sum('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }else{
                $nama_sensor="Rerata_".$this->session->userdata('nama_parameter');
                $select='avg('.$this->session->userdata('kolom').')as '.$nama_sensor;
                }       
                $satuan=$this->session->userdata('satuan');     
        
                $query_data = $this->db->query("SELECT MONTH(waktu) as bulan,YEAR(waktu) as tahun,".$select.",min(".$sensor.") as min,max(".$sensor.") as max FROM ".$this->session->userdata('tabel')." where code_logger='".$this->session->userdata('idlogger')."' and waktu like '".$this->session->userdata('pada')."%' group by MONTH(waktu),YEAR(waktu);");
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
        $data['konten']='konten/back/analisa_arr';
        $this->load->view('template_admin/site_back',$data);
        }
        else
        {
            redirect('login');
        }
}


}
