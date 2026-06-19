<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Datamasuk extends CI_Controller {
	function __construct() {
 		parent::__construct();
 		
 		$this->load->model('m_inputdata');
 	}

	

#################### --AWLR--########################


 public function data_awlr()
	{
		$data['data_awlr']=$this->m_inputdata->view_awlr($this->session->userdata('log_id'));
		$this->load->view('konten/inputdata/view_awlr',$data);
	}
      public function add_awlr()
	{
		 
		  
		  	if($this->input->post('sensor1')>=7.5) {
				$this->m_inputdata->add_awlr_bener();
			}
		  else {

			  $this->m_inputdata->add_awlr();
			  $this->m_inputdata->update_awlr();
			  
			  
			  ######################## RTC ##########################################
			  
			  		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;
		
		$date_now = date('Y:m:d H:i:s');
		  
				$querywaktubaru=$this->db->query('select * from temp_awlr where code_logger="'.$this->input->post('id_alat').'"');
		
		foreach ($querywaktubaru->result() as $log) {
			//$server_baru=$log->waktu_server_lama;
			$logger_temp_awr=$log->waktu;
			$server_temp_awr=$log->waktu_server;
		}
		
		$data = array(
			//'id_alat' => $this->input->post('id_alat'),
			'waktu_logger_lama' => $logger_temp_awr,
			'waktu_server_lama' => $server_temp_awr,
		);
		
		$data2 = array(
			//'id_alat' => $this->input->post('id_alat'),
			'waktu' => $waktu,
			'waktu_server' => $date_now,
		);
		
	$this->db->where('id_logger',$this->input->post('id_alat'));
	$this->db->update('temp_waktu',$data);
		
		
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_awlr',$data2);
		
	return;

			  
			  		############### Update Set EWS ########################
		 $query_setews=$this->db->query('select * from set_ews where logger_id="'.$this->input->post('id_alat').'"');
		  if($query_setews->num_rows() > 0 )
		  {
			  foreach($query_setews->result() as $set)
			  {
				 	$siaga1=$set->siaga1;
					$siaga2=$set->siaga2;
					$siaga3=$set->siaga3;

				  $tma=$this->input->post('sensor1');
				  if($tma >= $siaga3 && $tma < $siaga2)
					{
						$status='3';
					  	$pesan1='Siaga 3';
					}elseif($tma >=$siaga2 && $tma < $siaga1)
					{
						$status='2';
					  	$pesan1='Siaga 2';
					}elseif($tma >= $siaga1)
					{
						$status='1';
					  	$pesan1='Siaga 1';
					}
					else{
						$status='0';
						$pesan1='Aman';
					}
				
					   if($status != $set->status_siaga)
				  		{
						   if($status == '0')
							{
								$speaker= '0' ;
							}
							else
							{
								$speaker= '1' ;
							}
						   
						   $logger_awlr=$this->input->post('id_alat');
						   $dataupdatestat=array(
							  'status_siaga'=>$status,
							  'status_speaker'=>$speaker
						  );
				
						$this->m_inputdata->update_status($logger_awlr,$dataupdatestat);
					################### -- Notif Telegram -- ##################
				 		$query_log=$this->db->query('select * from t_logger where id_logger="'.$this->input->post('id_alat').'"');
					  	foreach($query_log->result() as $log)
					  		{
						  		$namalog=$log->nama_logger;
					  		}
					  
						 $token = '5684273059:AAF652-EtJKtP7w21Y2pZRDu_dFQUG7TtAU';
						$chatid = "-1001848234369";
						$pesan= 'TMA '. $namalog.' '. $this->input->post('sensor1') .' m - Status '. $pesan1 ;
						$this->sendMessage($chatid,$pesan , $token);
						 //  $this->kirimnotifonesignal('Peringatan!!!Status '.$status,$pesan);
				  		}
				}
			  
		  }
		  }

		

		  
		  
	}

        public function sesi_loggerawlr()
	{
	    $this->session->set_userdata('log_id',$this->input->post('logger_id'));
	    redirect ('datamasuk/data_awlr');
	}

		function tgl_awlr()
	{
		$date=date_create($this->input->post('tgl'));
		$tgl=date_format($date,"Y-m-d");
	//	echo $tgl;
		$this->session->set_userdata('tgl_awlr',$tgl);
		redirect('datamasuk/data_awlr');
	}
#################### --ARR--########################


 public function data_arr()
	{
		$data['data_arr']=$this->m_inputdata->view_arr($this->session->userdata('log_id'));
		$this->load->view('konten/inputdata/view_arr',$data);
	}
	
	

      public function add_arr()
	{
		$this->m_inputdata->add_arr();
		$this->m_inputdata->update_arr();

	}

        public function sesi_loggerarr()
	{
	    $this->session->set_userdata('log_id',$this->input->post('logger_id'));
	    redirect ('datamasuk/data_arr');
	}

#################### --AWR/Klimatologi--########################


 public function data_awr()
	{
		$data['data_awr']=$this->m_inputdata->view_awr($this->session->userdata('log_id'));
		$this->load->view('konten/inputdata/view_awr',$data);
	}
	
	public function awr_post($waktu_server_lama,$waktu_logger_lama,$waktu_server_baru,$waktu_logger_baru) {
		$data = array();
		$data['waktu_server_lama'] = $waktu_server_lama;
		$data['waktu_logger_lama'] = $waktu_logger_lama;
		$data['waktu_server_baru'] = $waktu_server_baru;
		$data['waktu_logger_baru'] = $waktu_logger_baru;
		
		echo json_encode($data);

	}

      public function add_awr()
	{
		$this->m_inputdata->add_awr();
		$this->m_inputdata->update_awr();


	}

        public function sesi_loggerawr()
	{
	    $this->session->set_userdata('log_id',$this->input->post('logger_id'));
	    redirect ('datamasuk/data_awr');
	}
	
		function tgl_awr()
	{
		$date=date_create($this->input->post('tgl'));
		$tgl=date_format($date,"Y-m-d");
		//echo $tgl;
		$this->session->set_userdata('tgl_awr',$tgl);
		redirect('datamasuk/data_awr');
	}
#################### --Piezometer--########################


 public function data_avw()
	{
		$data['data_avw']=$this->m_inputdata->view_avw($this->session->userdata('log_id'));
		$this->load->view('konten/inputdata/view_avw',$data);
	}
	
	

      public function add_avw()
	{
		$this->m_inputdata->add_avw();
		$this->m_inputdata->update_avw();

	}

        public function sesi_loggeravw()
	{
	    $this->session->set_userdata('log_id',$this->input->post('logger_id'));
	    redirect ('datamasuk/data_avw');
	}
	
	
#################### --EWS--########################


 public function data_ews()
	{
		$data['data_ews']=$this->m_inputdata->view_ews($this->session->userdata('log_id'));
		$this->load->view('konten/inputdata/view_ews',$data);
	}
	
	public function add_ews()
	{
		$this->m_inputdata->add_ews();
		$this->m_inputdata->update_tempews();

		$query_setews=$this->db->query('select * from set_ews where logger_ews="'.$this->input->post('id_alat').'"');
		if($query_setews->num_rows() > 0 )
		{
			$query_param=$this->db->query('select * from parameter_sensor where logger_id="'.$this->input->post('id_alat').'"and kolom_sensor="status"');
			foreach($query_param->result() as $param){
				$id_sensor=$param->id_param;
			}
			
			$query_logger=$this->db->query('select * from t_logger where id_logger="'.$this->input->post('id_alat').'"');
			foreach($query_logger->result() as $logger){
				$nama_pos=$logger->nama_pos;
			}
			
			foreach($query_setews->result() as $set)
			{
				$siaga1=$set->siaga1;
				$siaga2=$set->siaga2;
				$siaga3=$set->siaga3;
			

				//   $siaga1=json_decode($set->riset_s1);
				//	$siaga2=json_decode($set->riset_s2);
				//	$siaga3=json_decode($set->riset_s3);

				$tma=$this->input->post('sensor8');
				 // $tma='15';
				$pesan='TMA saat ini '.$tma.' m.';
				if($tma >= $siaga3 && $tma < $siaga2)
				{
					$min= $siaga3 - 0.1;
					$max= $siaga2 + 0.1;
					$status='3';
					$pesan1='Siaga 3';
					$judul="Peringatan!!! Level Siaga 3";
				}elseif($tma >=$siaga2 && $tma < $siaga1)
				{
					$status='2';
					$pesan1='Siaga 2';
					$judul="Peringatan!!! Level Siaga 2";
				}elseif($tma >= $siaga1)
				{
					$status='1';
					$pesan1='Siaga 1';
					$judul="Peringatan!!! Level Siaga 1";
				}
				else{
					$status='0';
					$pesan1='Aman';
					$judul="Level Siaga Aman";
				}

				//if($this->input->post('sensor10')=='1') {

					//}
					//echo 'Siaga '.$status.' - kearah '.$arah;
					if($status != $set->status_siaga_ews)
					{
						//update data
						//update speaker
						if($status == '0')
						{
							$logger=$this->input->post('id_alat');
							$dataupdatestat=array(
								'status_siaga_ews'=>$status,
								//'status_speaker'=>'0',
								//arah'=>$arah
								// 'riset_siaga'=>$status,
								//  'riset_speaker'=>'0',
							);
							$this->db->where('logger_ews', $logger);
							$this->db->update('set_ews', $dataupdatestat);
							//	$this->m_inputdata->update_status($logger,$dataupdatestat);
							//echo json_encode($dataupdatestat);
							// $this->kirimnotif($judul,$pesan);
							
							$this->send_fcm($judul,$pesan,$this->input->post('id_alat'),$nama_pos, $id_sensor);


							//$this->kirimnotifonesignal($judul,$pesan);

						}
						else{

							$logger=$this->input->post('id_alat');
							$dataupdatestat=array(
								'status_siaga_ews'=>$status,
								//'status_speaker'=>'1',
								// 'arah'=>$arah
								//	  'riset_siaga'=>$status,
								//	 'riset_speaker'=>'1',
							);
							$this->db->where('logger_ews', $logger);
							$this->db->update('set_ews', $dataupdatestat);
							//	$this->m_inputdata->update_status($logger,$dataupdatestat);
							// echo json_encode($dataupdatestat);
							//  $this->kirimnotif($judul,$pesan);
							//$this->kirimnotifonesignal($judul,$pesan);						  
							$this->send_fcm($judul,$pesan,$this->input->post('id_alat'),$nama_pos, $id_sensor);
						}

					} //if($status != $set->status_siaga)
				//}// if $this->input->post('sensor10')=='1'

			} //foreach($query_setews->result() as $set)

		}
		
		######################## RTC ###########################
		
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$date_now = date('Y:m:d H:i:s');

		$querywaktubaru=$this->db->query('select * from temp_ews where code_logger="'.$this->input->post('id_alat').'"');

		foreach ($querywaktubaru->result() as $log) {
			//$server_baru=$log->waktu_server_lama;
			$logger_temp_awr=$log->waktu;
			$server_temp_awr=$log->waktu_server;
		}

		$data = array(
			//'id_alat' => $this->input->post('id_alat'),
			'waktu_logger_lama' => $logger_temp_awr,
			'waktu_server_lama' => $server_temp_awr,
		);

		$data2 = array(
			//'id_alat' => $this->input->post('id_alat'),
			'waktu' => $waktu,
			'waktu_server' => $date_now,
		);

		$this->db->where('id_logger',$this->input->post('id_alat'));
		$this->db->update('temp_waktu',$data);


		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_ews',$data2);

		return;

	}
	
	public function tambah_ews() {
		$query_setews=$this->db->query('select * from set_ews where logger_ews="'.$this->input->post('id_alat').'"');
		if($query_setews->num_rows() > 0 )
		{
			$query_param=$this->db->query('select * from parameter_sensor where logger_id="'.$this->input->post('id_alat').'"and kolom_sensor="status"');
			foreach($query_param->result() as $param){
				$id_sensor=$param->id_param;
			}

			$query_logger=$this->db->query('select * from t_logger where id_logger="'.$this->input->post('id_alat').'"');
			foreach($query_logger->result() as $logger){
				$nama_pos=$logger->nama_pos;
			}
			foreach($query_setews->result() as $set)
			{
				$siaga1=$set->siaga1;
				$siaga2=$set->siaga2;
				$siaga3=$set->siaga3;
				//$siaga=$set->riset_siaga

				//   $siaga1=json_decode($set->riset_s1);
				//	$siaga2=json_decode($set->riset_s2);
				//	$siaga3=json_decode($set->riset_s3);

				$tma=$this->input->post('sensor8');
				//  $tma='5';
				$pesan='TMA saat ini '.$tma.' m.';
				if($tma >= $siaga3 && $tma < $siaga2)
				{
					$min= $siaga3 - 0.1;
					$max= $siaga2 + 0.1;
					$status='3';
					$pesan1='Siaga 3';
					$judul="Peringatan!!! Level Siaga 3";
				}elseif($tma >=$siaga2 && $tma < $siaga1)
				{
					$status='2';
					$pesan1='Siaga 2';
					$judul="Peringatan!!! Level Siaga 2";
				}elseif($tma >= $siaga1)
				{
					$status='1';
					$pesan1='Siaga 1';
					$judul="Peringatan!!! Level Siaga 1";
				}
				else{
					$status='0';
					$pesan1='Aman';
					$judul="Level Siaga Aman";
				}

				//echo 'Siaga '.$status.' - kearah '.$arah;
				if($status != $set->status_siaga)
				{
					//update data
					//update speaker
					if($status == '0')
					{
						$logger=$this->input->post('id_alat');
						$dataupdatestat=array(
							'status_siaga'=>$status,
							'status_speaker'=>'0',
							//arah'=>$arah
							//  'riset_siaga'=>$status,
							//  'riset_speaker'=>'0',
						);
						//$this->m_inputdata->update_status($logger,$dataupdatestat);
						$this->db->where('logger_ews', $logger);
						$this->db->update('set_ews', $dataupdatestat);
						//echo json_encode($dataupdatestat);
						// $this->kirimnotif($judul,$pesan);

						
						$this->send_fcm($judul,$pesan,$this->input->post('id_alat'),$nama_pos, $id_sensor);
						//$this->kirimnotifonesignal($judul,$pesan);

					}
					else{

						$logger=$this->input->post('id_alat');
						$dataupdatestat=array(
							'status_siaga'=>$status,
							'status_speaker'=>'1',
							// 'arah'=>$arah
							 // 'riset_siaga'=>$status,
							// 'riset_speaker'=>'1',
						);
						$this->db->where('logger_ews', $logger);
						$this->db->update('set_ews', $dataupdatestat);
						//$this->m_inputdata->update_status($logger,$dataupdatestat);
						// echo json_encode($dataupdatestat);
						//  $this->kirimnotif($judul,$pesan);
					//	$this->kirimnotifonesignal($judul,$pesan);						  
						$this->send_fcm($judul,$pesan,$this->input->post('id_alat'),$nama_pos, $id_sensor);
					}

				}


			}

		}
	}

        public function sesi_loggerews()
	{
	    $this->session->set_userdata('log_id',$this->input->post('logger_id'));
	    redirect ('datamasuk/data_ews');
	}

	function tgl_ews()
	{
		$date=date_create($this->input->post('tgl'));
		$tgl=date_format($date,"Y-m-d");
	//	echo $tgl;
		$this->session->set_userdata('tgl_ews',$tgl);
		redirect('datamasuk/data_ews');
	}
################## ke firebase Notifikasi ##################
	
	function kirim_notifikasi ($tokens, $pesan)
		{
		 $url = 'https://fcm.googleapis.com/fcm/send';

		 $msg = array
		 (
		 'body' => "$pesan",
		 'title' => "PUSH NOTIFICATION"
		 );
		 $fields = array
		 (
		 'registration_ids' => $tokens,
		 'notification' => $msg
		 );
		 $headers = array(
		 'Authorization:key = Your_AUTH_KEY_FIND_FROM_FIREBASE_CONSOLE',
		 'Content-Type: application/json'
		 );

		 $ch = curl_init();
		 curl_setopt($ch, CURLOPT_URL, $url);
		 curl_setopt($ch, CURLOPT_POST, true);
		 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		 curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);  
		 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		 curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
		 $result = curl_exec($ch);           
		 if ($result === FALSE) {
		 die('Curl failed: ' . curl_error($ch));
		 }
		 curl_close($ch);
		 return $result;
		}
	
	function coba_kirim()
	{
		$token="";
		$pesan="level Siaga";
		$this->kirim_notifikasi($token,$pesan);
	}

function sendMessage($chatID, $messaggio, $token) {
    echo "sending message to " . $chatID . "\n";

    $url = "https://api.telegram.org/bot" . $token . "/sendMessage?chat_id=" . $chatID;
    $url = $url . "&text=" . urlencode($messaggio);
    $ch = curl_init();
    $optArray = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true
    );
    curl_setopt_array($ch, $optArray);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}
	
	function notif(){
	
        $token = '5684273059:AAF652-EtJKtP7w21Y2pZRDu_dFQUG7TtAU';// token bot ews bener
        $chatid = "-1001848234369";//chat id bendungan bener
        $pesan='Notifikasi';
        $this->sendMessage($chatid,$pesan , $token);
    }
	
	function siaga()
	{
		$siaga1=4;
		$siaga2=3;
		$siaga3=2;
		$tma=1.5;
		
				  if($tma >= $siaga3 && $tma < $siaga2)
					{
					  $min= $siaga3 - 0.1;
					  $max= $siaga2 + 0.1;
						$status='3';
					  	$pesan1='Siaga 3';
					}elseif($tma >=$siaga2 && $tma < $siaga1)
					{
						$status='2';
					  	$pesan1='Siaga 2';
					}elseif($tma >= $siaga1)
					{
						$status='1';
					  	$pesan1='Siaga 1';
					}
					else{
						$status='0';
						$pesan1='Aman';
					}
		echo $status.' - '.$pesan1;
		echo '<br/>'.date('Y-m-d H:i',(mktime(date('H')-1,date('i'),0,date('m'),date('d'),date('Y'))));
	}
	
		function kirimnotifonesignal($judul,$pesan)

	{
						//$judul,
			//$judul='vbcwdfhjkcbvk';
			
			$content      = array(
				"en" => $pesan
			);
			$headings      = array(
				"en" => $judul
			);
   
    $fields = array(
        'app_id' => "10db320d-bc8d-4838-93f7-f73abedebd71",
        'included_segments' => array(
            'Subscribed Users'
        ),
        'data' => array(
            "foo" => "bar"
        ),
        'contents' => $content,
		'headings' => $headings,
       
    );
    
    $fields = json_encode($fields);
    print("\nJSON sent:\n");
    print($fields);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Basic MmU2YjUxYzctOTFlMS00YzhkLWJlNjgtOTVhYTZmMGJmODBh'
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}
	
			function kirimnotif()

	{
						//$judul,
			//$judul='vbcwdfhjkcbvk';
			
			$content      = array(
				"en" => "Pesan"
			);
			$headings      = array(
				"en" => "Judul"
			);
   
    $fields = array(
        'app_id' => "10db320d-bc8d-4838-93f7-f73abedebd71",
        'included_segments' => array(
            'Subscribed Users'
        ),
        'data' => array(
            "foo" => "bar"
        ),
        'contents' => $content,
		'headings' => $headings,
       
    );
    
    $fields = json_encode($fields);
    print("\nJSON sent:\n");
    print($fields);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Basic MmU2YjUxYzctOTFlMS00YzhkLWJlNjgtOTVhYTZmMGJmODBh'
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}
	############# ########## SEND FCM ############### #################
		function send_fcm($title,$message,$logger_id,$nama_pos, $id_sensor)
//	function send_fcm()
	{
		
			$fcm_token="/topics/EWSBend";
				$action="ACTIVITY_2"; 
		// $title="cwdyigcygyg";
	//	$message="level Siaga";

		
	$url = "https://fcm.googleapis.com/fcm/send";            
    $header = [
        //'authorization: key=AAAAYZAi_hE:APA91bF3Xou8RCfWQlmTL-3zuRapc6sb1R3vft85rBDkYszW20eUfOaOW4uomQk3fd0DL4U39l4v_O9HXAVu5UdM6hbxi_Mc-y-PMSc3Z1gL3Jx0X6dSxrBPGmhaWizmOAo6DeYPI0re',
		 'authorization: key=AAAABEKc4dI:APA91bEztD-kO3ogAhXec6eEFwWwNcPUqgj0EaMIcEzDmGMAZQymTAW2xcfs8owxDiwwBSq1DsM985OVNG8rJkdmb39Jru58G5ZC1Ia-d0TA0EuZRGGuTz4LZGWPd-PEtkCJ4CV4eS-E',
        'content-type: application/json'
    ];    
 
    $notification = [
        'title' =>$title,
        'body' => $message,
		'icon' => 'notification_icon',
		'click_action'=>$action
    ];
    $extraNotificationData = [
							  'title' =>$title,
     						  'body' => $message,
								'siaga1'=>'siaga',
							  'logger_id'=>$logger_id,
		
							  'location_name'=>$nama_pos,
							  'sensor_id'=>$id_sensor,
							 ];
 
    $fcmNotification = [
        'to'        => $fcm_token,
        'notification' => $notification,
        'data' => $extraNotificationData
    ];
		
	//echo json_encode($fcmNotification);
 
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
 
    $result = curl_exec($ch);    
    curl_close($ch);
 
    return $result;
	}
	
	function hapus_awr($id){
		$where = array('id' => $id);
		$this->m_inputdata->hapus_awr($where,'t_klimatologi');
		redirect('datamasuk/data_weatherstation');
	}

	function edit_awr($id){
		$where = array('id' => $id);
		$data['user'] = $this->m_inputdata->edit_data_awr($where,'t_klimatologi')->result();
		$this->load->view('v_edit',$data);
	}

	function update_awr_crud() {
		$id = $this->input->post('id');

		$data = array(
			"sensor1" => $this->input->post('sensor1'),
			"sensor2" => $this->input->post('sensor2'),
			"sensor3" => $this->input->post('sensor3'),
			"sensor4" => $this->input->post('sensor4'),
			"sensor5" => $this->input->post('sensor5'),
			"sensor6" => $this->input->post('sensor6'),
			"sensor7" => $this->input->post('sensor7'),
			"sensor8" => $this->input->post('sensor8'),
			"sensor9" => $this->input->post('sensor9'),
			"sensor10" => $this->input->post('sensor10'),
			"sensor11" => $this->input->post('sensor11'),
			"sensor12" => $this->input->post('sensor12'),
			"sensor13" => $this->input->post('sensor13'),
			"sensor14" => $this->input->post('sensor14'),
			"sensor15" => $this->input->post('sensor15'),
			"sensor16" => $this->input->post('sensor16'),
		);

		$where = array(
			'id' => $id
		);

		//print_r($data);
		$this->m_inputdata->update_data_awr_crud($where,$data,'t_klimatologi');

		//print_r($where);
		redirect('datamasuk/data_weatherstation');
	}
	

	############## SET STATUS PERBAIKAN ########################
	// Toggle status perbaikan untuk logger yang sedang dipilih (dari session log_id).
	public function set_perbaikan()
	{
		$log_id  = $this->session->userdata('log_id');
		$kembali = $this->input->post('kembali');
		if (empty($kembali)) { $kembali = 'datamasuk/data_awlr'; }

		if (!empty($log_id)) {
			$row  = $this->db->where('id_logger', $log_id)->get('t_logger')->row();
			$baru = ($row && isset($row->status_perbaikan) && $row->status_perbaikan == 1) ? 0 : 1;
			$this->db->where('id_logger', $log_id);
			$this->db->update('t_logger', array('status_perbaikan' => $baru));
		}
		redirect($kembali);
	}

	############## END ########################

}
