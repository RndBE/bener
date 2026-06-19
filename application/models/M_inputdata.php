<?php
class M_inputdata extends CI_Model{
	function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('default', true);
	}

	function view($log_id)
	{
		if(empty($this->session->userdata('waktu')))
		{
			$waktu=date('Y-m-d',(mktime(date('m'),date('d'),date('Y'))));
			$this->session->set_userdata('waktu',$waktu);
		}

		$this->db->select('*');
		$this->db->where('logger_id',$log_id);
		$this->db->like('waktu', $this->session->userdata('waktu'), 'after');
		//$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('t_data');
		return $query->result();

	}


	function add()
	{

		$tgl=GETDATE();
		$tanggal=$this->input->post('tanggal');
		$jam=$this->input->post('jam');
		$waktu=$tanggal.' '.$jam;

		$data = array (
			'logger_id'=>$this->input->post('id_alat'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->insert('t_data',$data);
		return;

	}


	#######--insert csv---######
	function insert_csv($data,$tabel) {
		$this->db->insert_batch($tabel, $data);
	}


	########################## Buat V-NOTCH #####################

	function view_vnotch($log_id)
	{
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('v_notch');
		return $query;
	}

	function add_vnotch()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->insert('v_notch',$data);
		return;

	}

	function update_vnotch()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_vnotch',$data);

		//$this->db->insert('v_notch',$data);
		return;

	}

	########################## Buat AWLR #####################

	function view_awlr($log_id)
	{
		$akhir= $this->session->userdata('tgl_awlr').' 23:59' ;
		$awal=$this->session->userdata('tgl_awlr').' 00:00' ;
		$this->db->where('waktu >=',$awal);
		$this->db->where('waktu <=',$akhir);
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		//$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('awlr');
		return $query;
	}

	function add_awlr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$query_param=$this->db->query('select * from temp_awlr where code_logger="'.$this->input->post('id_alat').'"');
		foreach($query_param->result() as $temp){
			$sensor1=$temp->sensor1;
		}

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),
		);
		$this->db->insert('awlr',$data);
		$data2 = array (
			'id_alat'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'tanggal'=>$this->input->post('tanggal'),
			'jam'=>$this->input->post('jam'),
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),
		);
		$url = 'https://bbwsso.monitoring4system.com/datamasuk/add_awlr';
		// Convert data to URL-encoded format
		$postData = http_build_query($data2);

		// Set up the context options for POST
		$options = [
			'http' => [
				'method' => 'POST',
				'header' => 'Content-Type: application/x-www-form-urlencoded',
				'content' => $postData
			]
		];

		// Create the context
		$context = stream_context_create($options);

		// Send the POST request and get the response
		$response = file_get_contents($url, false, $context);
		return;

	}

	function update_awlr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_awlr',$data);		

		//$this->db->insert('awlr',$data);
		return;

	}

	function add_awlr_bener() {
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$query_param=$this->db->query('select * from temp_awlr where code_logger="'.$this->input->post('id_alat').'"');
		foreach($query_param->result() as $temp){
			$sensor1=$temp->sensor1;
		}

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$sensor1,
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);

		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_awlr',$data);	
		$this->db->insert('awlr',$data);

		return;
	}

	function update_riset()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$query_param=$this->db->query('select * from temp_awlr where code_logger="'.$this->input->post('id_alat').'"');
		foreach($query_param->result() as $temp){
			$sensor1=$temp->sensor1;
		}

		if($this->input->post('sensor1')>=7.5) {
			$data = array (
				'code_logger'=>$this->input->post('id_alat'),
				//'user_id'=>$this->input->post('user_id'),
				'waktu'=>$waktu,
				'sensor1'=>$sensor1,
				'sensor2'=>$this->input->post('sensor2'),
				'sensor3'=>$this->input->post('sensor3'),
				'sensor4'=>$this->input->post('sensor4'),
				'sensor5'=>$this->input->post('sensor5'),
				'sensor6'=>$this->input->post('sensor6'),
				'sensor7'=>$this->input->post('sensor7'),
				'sensor8'=>$this->input->post('sensor8'),
				'sensor9'=>$this->input->post('sensor9'),
				'sensor10'=>$this->input->post('sensor10'),
				'sensor11'=>$this->input->post('sensor11'),
				'sensor12'=>$this->input->post('sensor12'),
				'sensor13'=>$this->input->post('sensor13'),
				'sensor14'=>$this->input->post('sensor14'),
				'sensor15'=>$this->input->post('sensor15'),
				'sensor16'=>$this->input->post('sensor16'),

			);
		}
		else {
			$data = array (
				'code_logger'=>$this->input->post('id_alat'),
				//'user_id'=>$this->input->post('user_id'),
				'waktu'=>$waktu,
				'sensor1'=>$this->input->post('sensor1'),
				'sensor2'=>$this->input->post('sensor2'),
				'sensor3'=>$this->input->post('sensor3'),
				'sensor4'=>$this->input->post('sensor4'),
				'sensor5'=>$this->input->post('sensor5'),
				'sensor6'=>$this->input->post('sensor6'),
				'sensor7'=>$this->input->post('sensor7'),
				'sensor8'=>$this->input->post('sensor8'),
				'sensor9'=>$this->input->post('sensor9'),
				'sensor10'=>$this->input->post('sensor10'),
				'sensor11'=>$this->input->post('sensor11'),
				'sensor12'=>$this->input->post('sensor12'),
				'sensor13'=>$this->input->post('sensor13'),
				'sensor14'=>$this->input->post('sensor14'),
				'sensor15'=>$this->input->post('sensor15'),
				'sensor16'=>$this->input->post('sensor16'),

			);
		}


		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_riset',$data);		

		//$this->db->insert('awlr',$data);
		return;

	}

	########################## Buat ARR #####################

	function view_arr($log_id)
	{
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('arr');
		return $query;
	}

	function add_arr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->insert('arr',$data);
		return;

	}	

	function update_arr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_arr',$data);

		//$this->db->insert('arr',$data);
		return;

	}	

	########################## Buat AWR #####################

	function view_awr($log_id)
	{
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('t_klimatologi');
		return $query;
	}

	function add_awr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->insert('t_klimatologi',$data);
		return;

	}


	function update_awr()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_awr',$data);

		//$this->db->insert('t_klimatologi',$data);
		return;

	}
	########################## Buat AVW/ piezometer #####################

	function view_avw($log_id)
	{
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		$tgl = date('Y-m-d');
		$this->db->like('waktu', $tgl);
		//$this->db->limit(60);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('avw');
		return $query;
	}

	function add_avw()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),
			'sensor17'=>$this->input->post('sensor17'),
			'sensor18'=>$this->input->post('sensor18'),
			'sensor19'=>$this->input->post('sensor19'),
			'sensor20'=>$this->input->post('sensor20'),
			'sensor21'=>$this->input->post('sensor21'),
			'sensor22'=>$this->input->post('sensor22'),
			'sensor23'=>$this->input->post('sensor23'),
			'sensor24'=>$this->input->post('sensor24'),
			'sensor25'=>$this->input->post('sensor25'),
			'sensor26'=>$this->input->post('sensor26'),
			'sensor27'=>$this->input->post('sensor27'),
			'sensor28'=>$this->input->post('sensor28'),
			'sensor29'=>$this->input->post('sensor29'),
			'sensor30'=>$this->input->post('sensor30'),
			'sensor31'=>$this->input->post('sensor31'),
			'sensor32'=>$this->input->post('sensor32'),
			'sensor33'=>$this->input->post('sensor33'),
			'sensor34'=>$this->input->post('sensor34'),
			'sensor35'=>$this->input->post('sensor35'),
			'sensor36'=>$this->input->post('sensor36'),
			'sensor37'=>$this->input->post('sensor37'),
			'sensor38'=>$this->input->post('sensor38'),
			'sensor39'=>$this->input->post('sensor39'),
			'sensor40'=>$this->input->post('sensor40'),
			'sensor41'=>$this->input->post('sensor41'),
			'sensor42'=>$this->input->post('sensor42'),
			'sensor43'=>$this->input->post('sensor43'),
			'sensor44'=>$this->input->post('sensor44'),
			'sensor45'=>$this->input->post('sensor45'),
			'sensor46'=>$this->input->post('sensor46'),
			'sensor47'=>$this->input->post('sensor47'),
			'sensor48'=>$this->input->post('sensor48'),
			'sensor49'=>$this->input->post('sensor49'),
			'sensor50'=>$this->input->post('sensor50'),
			'sensor51'=>$this->input->post('sensor51'),
			'sensor52'=>$this->input->post('sensor52'),
			'sensor53'=>$this->input->post('sensor53'),
			'sensor54'=>$this->input->post('sensor54'),
			'sensor55'=>$this->input->post('sensor55'),
			'sensor56'=>$this->input->post('sensor56'),
			'sensor57'=>$this->input->post('sensor57'),
			'sensor58'=>$this->input->post('sensor58'),
			'sensor59'=>$this->input->post('sensor59'),
			'sensor60'=>$this->input->post('sensor60'),
			'sensor61'=>$this->input->post('sensor61'),
			'sensor62'=>$this->input->post('sensor62'),
			'sensor63'=>$this->input->post('sensor63'),
			'sensor64'=>$this->input->post('sensor64'),
			'sensor65'=>$this->input->post('sensor65'),
			'sensor66'=>$this->input->post('sensor66'),
			'sensor67'=>$this->input->post('sensor67'),
			'sensor68'=>$this->input->post('sensor68'),
			'sensor69'=>$this->input->post('sensor69'),
			'sensor70'=>$this->input->post('sensor70'),
			'sensor71'=>$this->input->post('sensor71'),
			'sensor72'=>$this->input->post('sensor72'),
			'sensor73'=>$this->input->post('sensor73'),
			'sensor74'=>$this->input->post('sensor74'),
			'sensor75'=>$this->input->post('sensor75'),
			'sensor76'=>$this->input->post('sensor76'),
			'sensor77'=>$this->input->post('sensor77'),
			'sensor78'=>$this->input->post('sensor78'),
			'sensor79'=>$this->input->post('sensor79'),
			'sensor80'=>$this->input->post('sensor80'),
			'sensor81'=>$this->input->post('sensor81'),
			'sensor82'=>$this->input->post('sensor82'),
			'sensor83'=>$this->input->post('sensor83'),
			'sensor84'=>$this->input->post('sensor84'),
			'sensor85'=>$this->input->post('sensor85'),
			'sensor86'=>$this->input->post('sensor86'),
			'sensor87'=>$this->input->post('sensor87'),
			'sensor88'=>$this->input->post('sensor88'),
			'sensor89'=>$this->input->post('sensor89'),
			'sensor90'=>$this->input->post('sensor90'),
			'sensor91'=>$this->input->post('sensor91'),
			'sensor92'=>$this->input->post('sensor92'),
			'sensor93'=>$this->input->post('sensor93'),
			'sensor94'=>$this->input->post('sensor94'),
			'sensor95'=>$this->input->post('sensor95'),
			'sensor96'=>$this->input->post('sensor96'),
			'sensor97'=>$this->input->post('sensor97'),
			'sensor98'=>$this->input->post('sensor98'),
			'sensor99'=>$this->input->post('sensor99'),
			'sensor100'=>$this->input->post('sensor100'),

		);
		$this->db->insert('avw',$data);
		return;

	}

	function update_avw()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),
			'sensor17'=>$this->input->post('sensor17'),
			'sensor18'=>$this->input->post('sensor18'),
			'sensor19'=>$this->input->post('sensor19'),
			'sensor20'=>$this->input->post('sensor20'),
			'sensor21'=>$this->input->post('sensor21'),
			'sensor22'=>$this->input->post('sensor22'),
			'sensor23'=>$this->input->post('sensor23'),
			'sensor24'=>$this->input->post('sensor24'),
			'sensor25'=>$this->input->post('sensor25'),
			'sensor26'=>$this->input->post('sensor26'),
			'sensor27'=>$this->input->post('sensor27'),
			'sensor28'=>$this->input->post('sensor28'),
			'sensor29'=>$this->input->post('sensor29'),
			'sensor30'=>$this->input->post('sensor30'),
			'sensor31'=>$this->input->post('sensor31'),
			'sensor32'=>$this->input->post('sensor32'),
			'sensor33'=>$this->input->post('sensor33'),
			'sensor34'=>$this->input->post('sensor34'),
			'sensor35'=>$this->input->post('sensor35'),
			'sensor36'=>$this->input->post('sensor36'),
			'sensor37'=>$this->input->post('sensor37'),
			'sensor38'=>$this->input->post('sensor38'),
			'sensor39'=>$this->input->post('sensor39'),
			'sensor40'=>$this->input->post('sensor40'),
			'sensor41'=>$this->input->post('sensor41'),
			'sensor42'=>$this->input->post('sensor42'),
			'sensor43'=>$this->input->post('sensor43'),
			'sensor44'=>$this->input->post('sensor44'),
			'sensor45'=>$this->input->post('sensor45'),
			'sensor46'=>$this->input->post('sensor46'),
			'sensor47'=>$this->input->post('sensor47'),
			'sensor48'=>$this->input->post('sensor48'),
			'sensor49'=>$this->input->post('sensor49'),
			'sensor50'=>$this->input->post('sensor50'),
			'sensor51'=>$this->input->post('sensor51'),
			'sensor52'=>$this->input->post('sensor52'),
			'sensor53'=>$this->input->post('sensor53'),
			'sensor54'=>$this->input->post('sensor54'),
			'sensor55'=>$this->input->post('sensor55'),
			'sensor56'=>$this->input->post('sensor56'),
			'sensor57'=>$this->input->post('sensor57'),
			'sensor58'=>$this->input->post('sensor58'),
			'sensor59'=>$this->input->post('sensor59'),
			'sensor60'=>$this->input->post('sensor60'),
			'sensor61'=>$this->input->post('sensor61'),
			'sensor62'=>$this->input->post('sensor62'),
			'sensor63'=>$this->input->post('sensor63'),
			'sensor64'=>$this->input->post('sensor64'),
			'sensor65'=>$this->input->post('sensor65'),
			'sensor66'=>$this->input->post('sensor66'),
			'sensor67'=>$this->input->post('sensor67'),
			'sensor68'=>$this->input->post('sensor68'),
			'sensor69'=>$this->input->post('sensor69'),
			'sensor70'=>$this->input->post('sensor70'),
			'sensor71'=>$this->input->post('sensor71'),
			'sensor72'=>$this->input->post('sensor72'),
			'sensor73'=>$this->input->post('sensor73'),
			'sensor74'=>$this->input->post('sensor74'),
			'sensor75'=>$this->input->post('sensor75'),
			'sensor76'=>$this->input->post('sensor76'),
			'sensor77'=>$this->input->post('sensor77'),
			'sensor78'=>$this->input->post('sensor78'),
			'sensor79'=>$this->input->post('sensor79'),
			'sensor80'=>$this->input->post('sensor80'),
			'sensor81'=>$this->input->post('sensor81'),
			'sensor82'=>$this->input->post('sensor82'),
			'sensor83'=>$this->input->post('sensor83'),
			'sensor84'=>$this->input->post('sensor84'),
			'sensor85'=>$this->input->post('sensor85'),
			'sensor86'=>$this->input->post('sensor86'),
			'sensor87'=>$this->input->post('sensor87'),
			'sensor88'=>$this->input->post('sensor88'),
			'sensor89'=>$this->input->post('sensor89'),
			'sensor90'=>$this->input->post('sensor90'),
			'sensor91'=>$this->input->post('sensor91'),
			'sensor92'=>$this->input->post('sensor92'),
			'sensor93'=>$this->input->post('sensor93'),
			'sensor94'=>$this->input->post('sensor94'),
			'sensor95'=>$this->input->post('sensor95'),
			'sensor96'=>$this->input->post('sensor96'),
			'sensor97'=>$this->input->post('sensor97'),
			'sensor98'=>$this->input->post('sensor98'),
			'sensor99'=>$this->input->post('sensor99'),
			'sensor100'=>$this->input->post('sensor100'),

		);

		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_avw',$data);
		return;

	}


	########################## Buat EWS #####################
	##### Status EWS
	function update_status($logger,$data)
	{
		$this->db->where('logger_id', $logger);
		$this->db->update('set_ews', $data);
	}

	#####################################
	function view_ews($log_id)
	{	
		$akhir= $this->session->userdata('tgl_ews').' 23:59' ;
		$awal=$this->session->userdata('tgl_ews').' 00:00' ;
		$this->db->where('waktu >=',$awal);
		$this->db->where('waktu <=',$akhir);
		$this->db->select('*');
		$this->db->where('code_logger',$log_id);
		//$this->db->limit(20);
		$this->db->order_by('waktu','desc');
		$query=$this->db->get('t_ews');
		return $query;
	}

	function add_ews()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->insert('t_ews',$data);
		return;

	}
	function update_tempews()
	{
		$tgl=GETDATE();
		$tanggal = $this->input->post('tanggal');
		$jam = $this->input->post('jam');
		$waktu = $tanggal.' '.$jam;

		$data = array (
			'code_logger'=>$this->input->post('id_alat'),
			//'user_id'=>$this->input->post('user_id'),
			'waktu'=>$waktu,
			'sensor1'=>$this->input->post('sensor1'),
			'sensor2'=>$this->input->post('sensor2'),
			'sensor3'=>$this->input->post('sensor3'),
			'sensor4'=>$this->input->post('sensor4'),
			'sensor5'=>$this->input->post('sensor5'),
			'sensor6'=>$this->input->post('sensor6'),
			'sensor7'=>$this->input->post('sensor7'),
			'sensor8'=>$this->input->post('sensor8'),
			'sensor9'=>$this->input->post('sensor9'),
			'sensor10'=>$this->input->post('sensor10'),
			'sensor11'=>$this->input->post('sensor11'),
			'sensor12'=>$this->input->post('sensor12'),
			'sensor13'=>$this->input->post('sensor13'),
			'sensor14'=>$this->input->post('sensor14'),
			'sensor15'=>$this->input->post('sensor15'),
			'sensor16'=>$this->input->post('sensor16'),

		);
		$this->db->where('code_logger',$this->input->post('id_alat'));
		$this->db->update('temp_ews',$data);
		return;
	}

	############ CRUD #############################

	function edit_data_awr($where,$table){		
		return $this->db->get_where($table,$where);
	}

	function update_data_awr_crud($where,$data,$table){
		//echo $data;
		$this->db->where($where);
		$this->db->update($table,$data);
	}	

	function hapus_awr($where,$table){
		$this->db->where($where);
		$this->db->delete($table);
	}

	function edit_data_info($where) {
		//$q_info=$this->db->query("SELECT * FROM `t_logger` join t_info on t_logger.id_logger=t_info.logger_id join t_lokasi on t_logger.lokasi_logger=t_lokasi.idlokasi where id='".$where."'");
		//return $q_info;
		return $this->db->query("SELECT t_logger.*,t_info.*,t_lokasi.*,t_garansi.tgl_kontrak,t_garansi.no_kontrak,t_garansi.tgl_aktif,t_garansi.garansi FROM `t_logger` join t_info on t_logger.id_logger=t_info.logger_id join t_lokasi on t_logger.lokasi_logger=t_lokasi.idlokasi join t_garansi on t_logger.id_logger=t_garansi.id_logger where id='".$where."' group by t_logger.id_logger");

		//return $this->db->get_where($where);
	}

	function update_data_info($where1,$data1,$table1,$where2,$data2,$table2,$where3,$data3,$table3,$where4,$data4,$table4){
		//echo $data;
		$this->db->where($where1);
		$this->db->update($table1,$data1);

		$this->db->where($where2);
		$this->db->update($table2,$data2);

		$this->db->where($where3);
		$this->db->update($table3,$data3);

		$this->db->where($where4);
		$this->db->update($table4,$data4);

		//print_r($data4);
		//print_r($where4);

		//exit;
	}

	function tambah_data_info($data1,$table1,$data2,$table2,$data3,$table3){
		//echo $data;
		$this->db->insert($table1,$data1);

		$this->db->insert($table2,$data2);

		$this->db->insert($table3,$data3);
	}

	########################## END #################################
}