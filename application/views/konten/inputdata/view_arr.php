<?php
	$this->load->view('konten/inputdata/_data_table', array(
		'title'           => 'ARR',
		'rows'            => $data_arr->result(),
		'sensor_count'    => 16,
		'logger_action'   => 'datamasuk/sesi_loggerarr',
		'date_action'     => '',            // model mengambil 20 data terakhir, tanpa filter tanggal
		'refresh_action'  => 'datamasuk/data_arr',
		'tgl_key'         => '',
		'completeness'    => false,         // bukan basis harian -> tanpa kartu persentase
		'date_today_only' => false,
		'note'            => 'Menampilkan 20 data terakhir.',
	));
