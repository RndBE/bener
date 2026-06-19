<?php
	$this->load->view('konten/inputdata/_data_table', array(
		'title'           => 'EWS',
		'rows'            => $data_ews->result(),
		'sensor_count'    => 16,
		'logger_action'   => 'datamasuk/sesi_loggerews',
		'date_action'     => 'datamasuk/tgl_ews',
		'refresh_action'  => 'datamasuk/data_ews',
		'tgl_key'         => 'tgl_ews',
		'completeness'    => true,
		'date_today_only' => false,
	));
