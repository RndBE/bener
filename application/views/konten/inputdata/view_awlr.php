<?php
	$this->load->view('konten/inputdata/_data_table', array(
		'title'           => 'AWLR',
		'rows'            => $data_awlr->result(),
		'sensor_count'    => 16,
		'logger_action'   => 'datamasuk/sesi_loggerawlr',
		'date_action'     => 'datamasuk/tgl_awlr',
		'refresh_action'  => 'datamasuk/data_awlr',
		'tgl_key'         => 'tgl_awlr',
		'completeness'    => true,
		'date_today_only' => false,
	));
