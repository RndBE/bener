<?php
	$this->load->view('konten/inputdata/_data_table', array(
		'title'           => 'AVW',
		'rows'            => $data_avw->result(),
		'sensor_count'    => 100,
		'logger_action'   => 'datamasuk/sesi_loggeravw',
		'date_action'     => '',            // model memfilter ke hari ini, tanpa pemilih tanggal
		'refresh_action'  => 'datamasuk/data_avw',
		'tgl_key'         => '',
		'completeness'    => true,
		'date_today_only' => true,          // kelengkapan dihitung untuk hari ini
		'note'            => 'Menampilkan data hari ini.',
	));
