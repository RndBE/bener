<?php
function loggercombo(){
	$ci=& get_instance();

	$datalokasi=$ci->lokasi();
	foreach( $datalokasi as $row)
			
			{
				$drop['']=  'Pilih Pos';
				$drop[$row->logger_id.','.$row->tabel.','.$row->nama_logger] = $row->nama_logger;
			}
		return ($drop);
	//return $data->result();
}

function lokasilogger()
	{
		$url="https://api.beacontelemetry.com/lokasi/weblokasi?iduser=12&leveluser=User";
        $get_url = file_get_contents($url);
        $data = json_decode($get_url);
        return $data;

	}

function pilihlogger()
{
	$ci=& get_instance();
	$ci->load->database('default');
	
	$data=$ci->db->query('select * from t_logger inner join t_lokasi on t_lokasi.idlokasi=t_logger.lokasi_logger inner join kategori_logger on kategori_logger.id_katlogger=t_logger.kategori_log');
	if(  $data->num_rows() > 0){
		$drop=array();
		foreach( $data->result() as $row)
			
			{
				$drop['']=  'Pilih Pos Logger';
				$drop[$row->id_logger.','.$row->controller.','.$row->tabel] = $row->nama_lokasi;
			}
		return ($drop);
	}
	else 
	{
		$drop=array(
		''=>"Tidak Ada LOgger"
			);
		return $drop;
	}
}

