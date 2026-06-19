 <?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Riset extends CI_Controller {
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
		//$this->m_inputdata->add_awlr();
		//$this->m_inputdata->update_awlr();
		$this->m_inputdata->update_riset();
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
					//$this->sendMessage($chatid,$pesan , $token);

				}




			}

		}


	}

	public function sesi_loggerawlr()
	{
		$this->session->set_userdata('log_id',$this->input->post('logger_id'));
		redirect ('datamasuk/data_awlr');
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
				//	$siaga==$set->riset_siaga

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
						$this->db->where('logger_ews', $logger);
						$this->db->update('set_ews', $dataupdatestat);
						//	$this->m_inputdata->update_status($logger,$dataupdatestat);
						//echo json_encode($dataupdatestat);
						// $this->kirimnotif($judul,$pesan);



						$this->kirimnotifonesignal($judul,$pesan);

					}
					else{

						$logger=$this->input->post('id_alat');
						$dataupdatestat=array(
							'status_siaga'=>$status,
							'status_speaker'=>'1',
							// 'arah'=>$arah
							//  'riset_siaga'=>$status,
							// 'riset_speaker'=>'1',
						);
						$this->db->where('logger_ews', $logger);
						$this->db->update('set_ews', $dataupdatestat);
						//	$this->m_inputdata->update_status($logger,$dataupdatestat);
						// echo json_encode($dataupdatestat);
						//  $this->kirimnotif($judul,$pesan);
						$this->kirimnotifonesignal($judul,$pesan);						  

					}

				}


			}

		}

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

				$speaker=$set->status_speaker;

				$siaga=$set->riset_siaga;

				//   $siaga1=json_decode($set->riset_s1);
				//	$siaga2=json_decode($set->riset_s2);
				//	$siaga3=json_decode($set->riset_s3);

				$tma=$this->input->post('sensor8');
				//  $tma='2.5';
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
				//	$this->kirimnotifonesignal($judul,$pesan);

				//echo 'Siaga '.$status.' - kearah '.$arah;
				//if($status != $set->riset_siaga)
				//{
				//update data
				//update speaker
				if($status == '0')
				{
					$logger=$this->input->post('id_alat');
					$dataupdatestat=array(
						//'status_siaga'=>$status,
						//'status_speaker'=>'0',
						//arah'=>$arah
						'riset_siaga'=>$status,
						'riset_speaker'=>'0',
					);
					$this->db->where('logger_ews', $logger);
					$this->db->update('set_ews', $dataupdatestat);
					//$this->m_inputdata->update_status($logger,$dataupdatestat);
					//echo json_encode($dataupdatestat);
					// $this->kirimnotif($judul,$pesan);

					//	$this->kirimnotifonesignal($judul,$pesan,$this->input->post('id_alat'),$id_sensor);

					$this->send_fcm($judul,$pesan, $siaga1,$siaga2, $siaga3,$this->input->post('sensor8'),$this->input->post('sensor9'),$this->input->post('sensor15'),$this->input->post('sensor16'),$this->input->post('tanggal'),$this->input->post('jam'),$this->input->post('id_alat'),$speaker,$nama_pos, $id_sensor);

				}
				else{

					$logger=$this->input->post('id_alat');
					$dataupdatestat=array(
						//'status_siaga'=>$status,
						//'status_speaker'=>'1',
						// 'arah'=>$arah
						'riset_siaga'=>$status,
						'riset_speaker'=>'1',
					);
					$this->db->where('logger_ews', $logger);
					$this->db->update('set_ews', $dataupdatestat);
					//	$this->m_inputdata->update_status($logger,$dataupdatestat);
					// echo json_encode($dataupdatestat);
					//  $this->kirimnotif($judul,$pesan);
					$this->send_fcm($judul,$pesan, $siaga1,$siaga2, $siaga3,$this->input->post('sensor8'),$this->input->post('sensor9'),$this->input->post('sensor15'),$this->input->post('sensor16'),$this->input->post('tanggal'),$this->input->post('jam'),$this->input->post('id_alat'),$speaker,$nama_pos, $id_sensor);
					//	$this->kirimnotifonesignal($judul,$pesan,$this->input->post('id_alat'),$id_sensor);

				}

				//}


			}

		}
	}

	public function sesi_loggerews()
	{
		$this->session->set_userdata('log_id',$this->input->post('logger_id'));
		redirect ('datamasuk/data_ews');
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
			'data' => $tokens,
			'notification' => $msg
		);
		$headers = array(
			'Authorization:key = AAAABEKc4dI:APA91bEztD-kO3ogAhXec6eEFwWwNcPUqgj0EaMIcEzDmGMAZQymTAW2xcfs8owxDiwwBSq1DsM985OVNG8rJkdmb39Jru58G5ZC1Ia-d0TA0EuZRGGuTz4LZGWPd-PEtkCJ4CV4eS-E',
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
	//($judul,$pesan, $siaga1,$siaga2, $siaga3,$this->input->post('sensor8'),$this->input->post('sensor9'),$this->input->post('sensor15'),$this->input->post('sensor16'),$this->input->post('tanggal'),$this->input->post('jam'),$this->input->post('id_alat'),$speaker,$nama_pos);


	function send_fcm($title,$message,$siaga1,$siaga2,$siaga3,$sensor8,$sensor9,$sensor15,$sensor16,$tanggal,$jam,$id_alat,$speaker,$nama_pos, $id_sensor)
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
			'siaga1' =>$siaga1,
			'siaga2' => $siaga2,
			'siaga3'=>$siaga3,
			'sensor8'=>$sensor8,
			'sensor9'=>$sensor9,
			'sensor15'=>$sensor15,
			'sensor16'=>$sensor16,
			'tanggal'=>$tanggal,
			'jam'=>$jam,
			'id_alat'=>$id_alat,
			'speaker'=>$speaker,
			'nama_pos'=>$nama_pos,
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

	function klik_fcm() {
		$token="/topics/NEWS";
		$pesan="level Siaga";
		$title="cwdyigcygyg";
		$aksi="ACTIVITY_3";
		$this->send_fcm($title,$pesan);
	}

	function coba_kirim()
	{
		$token="wefwfwr";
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

	function kirimnotifonesignal($judul,$pesan,$id,$param)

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
				"foo" => "bar",
				"idlogger"=>$id,
				"id_param"=>$param,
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

	function tampil_semua_sesi() {
		echo "<pre>";
		echo print_r($_SESSION); // or echo print_r($_SESSION);  $this->session()
		echo "</pre>";

	}
	function tes_pos() {


		$myObj = new stdClass();
		$myObj->name = "fdfd";
		$myObj->age = 30;
		$myObj->city = "New York";

		$myJSON = json_encode($myObj);

		echo $myJSON;
		//echo json_encode();
		//$this->testing_pos($a,$b);
	}
	function testing_pos() {
		
	
		$url = base_url().'/riset/tes_pos';
		//$url = $this->tampiljson;
		$json = file_get_contents($url);
		$jo = json_decode($json);
		print_r($jo->name);
	}

}
