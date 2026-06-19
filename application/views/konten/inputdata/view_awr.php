<?php
	$this->load->view('konten/inputdata/_data_table', array(
		'title'           => 'AWR',
		'rows'            => $data_awr->result(),
		'sensor_count'    => 16,
		'logger_action'   => 'datamasuk/sesi_loggerawr',
		'date_action'     => '',            // model mengambil 20 data terakhir, tanpa filter tanggal
		'refresh_action'  => 'datamasuk/data_awr',
		'tgl_key'         => '',
		'completeness'    => false,         // bukan basis harian -> tanpa kartu persentase
		'date_today_only' => false,
		'note'            => 'Menampilkan 20 data terakhir.',
	));
