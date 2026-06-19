<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inputdata extends CI_Controller {
function __construct()
	{
		parent :: __construct();
		$this->load->model('m_inputdata');
		$this->load->library('csvimport');
	}



function index()
{

	$data['konten']='konten/back/v_inputdata';
	$this->load->view('template_admin/site_back',$data);
}

 function importcsv() {
        $data['error'] = '';    //initialize image upload error array to empty

        $this->load->library('upload');
        $config['upload_path'] = './upload_csv/';
        $config['allowed_types'] = 'csv|txt';
        $config['max_size'] = 1000;
        $this->upload->initialize($config);
        


        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = "File CSV gagal di upload";
            $data['konten']='konten/back/v_inputdata';
			$this->load->view('template_admin/site_back',$data);
        } 
        else {
            
            $file_data = $this->upload->data();
            $file_path =  './upload_csv/'.$file_data['file_name'];
            
            if ($this->csvimport->get_array($file_path)) {
                $csv_array = $this->csvimport->get_array($file_path);

                foreach ($csv_array as $row) {
                    $insert_data = array(
                        'logger_id'=>$row['id_alat'],
                        'waktu'=>$row['tanggal'].' '.$row['jam'],
                        'sensor1'=>$row['sensor1'],
                        'sensor2'=>$row['sensor2'],
                        'sensor3'=>$row['sensor3'],
                        'sensor4'=>$row['sensor4'],
                         'sensor5'=>$row['sensor5'],
                        'sensor6'=>$row['sensor6'],
                        'sensor7'=>$row['sensor7'],
                        'sensor8'=>$row['sensor8'],
                         'sensor9'=>$row['sensor9'],
                        'sensor10'=>$row['sensor10'],
                        'sensor11'=>$row['sensor11'],
                        'sensor12'=>$row['sensor12'],
                         'sensor13'=>$row['sensor13'],
                        'sensor14'=>$row['sensor14'],
                        'sensor15'=>$row['sensor15'],
                        'sensor16'=>$row['sensor16'],

                    );
                    $this->m_inputdata->insert_csv($insert_data);
                }
                $this->session->set_flashdata('success', 'Data CSV Sukses di import');
                redirect('inputdata');
                //echo "<pre>"; print_r($insert_data);
            } 
            else 
            
                $data['konten']='konten/back/v_inputdata';
				$this->load->view('template_admin/site_back',$data);
            }
            
        } 
	function importcsvawr() {
        $data['error'] = '';    //initialize image upload error array to empty

        $this->load->library('upload');
        $config['upload_path'] = './upload_csv/';
        $config['allowed_types'] = 'csv|txt';
        $config['max_size'] = 1000;
        $this->upload->initialize($config);
        


        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = "File CSV gagal di upload";
           // $data['halaman']='AWLR';
        	//$data['halaman2']='Input CSV';
        	//$data['konten']='konten/back/analisa_awr';
        	//$this->load->view('site',$data);
			$this->session->set_flashdata('gagal', 'Gagal Upload Data Pastikan format file .CSV');
			redirect('awr/analisa');
        } else {
            $file_data = $this->upload->data();
            $file_path =  './upload_csv/'.$file_data['file_name'];
          
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			 $csvreader = PHPExcel_IOFactory::createReader('CSV');
				$loadcsv = $csvreader->load($file_path); // Load file yang tadi diupload ke folder csv
				$sheet = $loadcsv->getActiveSheet()->getRowIterator();

				// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
				$dataup = array();

				$numrow = 1;
				foreach($sheet as $row){
				  // Cek $numrow apakah lebih dari 1
				  // Artinya karena baris pertama adalah nama-nama kolom
				  // Jadi dilewat saja, tidak usah diimport
				  if($numrow > 1){
					// START -->
					// Skrip untuk mengambil value nya
					$cellIterator = $row->getCellIterator();
					$cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set

					$get = array(); // Valuenya akan di simpan kedalam array,dimulai dari index ke 0
					foreach ($cellIterator as $cell) {
					  array_push($get, $cell->getValue()); // Menambahkan value ke variabel array $get
					}
					// <-- END

				

					// Kita push (add) array data ke variabel data
					array_push($dataup, array(
					  	'code_logger'=>$get[0],
                        'waktu'=>$get[1].' '.$get[2],
                        'sensor1'=>$get[3],
                        'sensor2'=>$get[4],
                        'sensor3'=>$get[5],
                        'sensor4'=>$get[6],
                         'sensor5'=>$get[7],
                        'sensor6'=>$get[8],
                        'sensor7'=>$get[9],
                        'sensor8'=>$get[10],
                         'sensor9'=>$get[11],
                        'sensor10'=>$get[12],
                        'sensor11'=>$get[13],
                        'sensor12'=>$get[14],
                         'sensor13'=>$get[15],
                        'sensor14'=>$get[16],
                        'sensor15'=>$get[17],
                        'sensor16'=>$get[18],
					));
				  }

				  $numrow++; // Tambah 1 setiap kali looping
				}
				// Panggil fungsi insert_multiple yg telah kita buat sebelumnya di model
			 	$this->session->set_flashdata('success', 'Csv Data Sukses di import');
				$this->m_inputdata->insert_csv($dataup, 't_klimatologi');
			 sleep(3);
                 //if(file_exists($file_path)){
                    //$this->keserver2($file_path);
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import');
                    //}else{
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import <br/> Sinkronisasi data gagal');
                    //}
			redirect('awr/analisa');
            }
            
        }
	
	
	function importcsvvnotch() {
        $data['error'] = '';    //initialize image upload error array to empty

        $this->load->library('upload');
        $config['upload_path'] = './upload_csv/';
        $config['allowed_types'] = 'csv|txt';
        $config['max_size'] = 1000;
        $this->upload->initialize($config);
        


        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = "File CSV gagal di upload";
           // $data['halaman']='AWLR';
        	//$data['halaman2']='Input CSV';
        	//$data['konten']='konten/back/analisa_awr';
        	//$this->load->view('site',$data);
			$this->session->set_flashdata('gagal', 'Gagal Upload Data Pastikan format file .CSV');
			redirect('vnotch/analisa');
        } else {
            $file_data = $this->upload->data();
            $file_path =  './upload_csv/'.$file_data['file_name'];
          
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			 $csvreader = PHPExcel_IOFactory::createReader('CSV');
				$loadcsv = $csvreader->load($file_path); // Load file yang tadi diupload ke folder csv
				$sheet = $loadcsv->getActiveSheet()->getRowIterator();

				// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
				$dataup = array();

				$numrow = 1;
				foreach($sheet as $row){
				  // Cek $numrow apakah lebih dari 1
				  // Artinya karena baris pertama adalah nama-nama kolom
				  // Jadi dilewat saja, tidak usah diimport
				  if($numrow > 1){
					// START -->
					// Skrip untuk mengambil value nya
					$cellIterator = $row->getCellIterator();
					$cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set

					$get = array(); // Valuenya akan di simpan kedalam array,dimulai dari index ke 0
					foreach ($cellIterator as $cell) {
					  array_push($get, $cell->getValue()); // Menambahkan value ke variabel array $get
					}
					// <-- END

				

					// Kita push (add) array data ke variabel data
					array_push($dataup, array(
					  	'code_logger'=>$get[0],
                        'waktu'=>$get[1].' '.$get[2],
                        'sensor1'=>$get[3],
                        'sensor2'=>$get[4],
                        'sensor3'=>$get[5],
                        'sensor4'=>$get[6],
                         'sensor5'=>$get[7],
                        'sensor6'=>$get[8],
                        'sensor7'=>$get[9],
                        'sensor8'=>$get[10],
                         'sensor9'=>$get[11],
                        'sensor10'=>$get[12],
                        'sensor11'=>$get[13],
                        'sensor12'=>$get[14],
                         'sensor13'=>$get[15],
                        'sensor14'=>$get[16],
                        'sensor15'=>$get[17],
                        'sensor16'=>$get[18],
					));
				  }

				  $numrow++; // Tambah 1 setiap kali looping
				}
				// Panggil fungsi insert_multiple yg telah kita buat sebelumnya di model
			 	$this->session->set_flashdata('success', 'Csv Data Sukses di import');
				$this->m_inputdata->insert_csv($dataup, 'v_notch');
			 sleep(3);
                 //if(file_exists($file_path)){
                    //$this->keserver2($file_path);
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import');
                    //}else{
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import <br/> Sinkronisasi data gagal');
                    //}
			redirect('vnotch/analisa');
            }
            
        }

function importcsvawlr() {
        $data['error'] = '';    //initialize image upload error array to empty

        $this->load->library('upload');
        $config['upload_path'] = './upload_csv/';
        $config['allowed_types'] = 'csv|txt';
        $config['max_size'] = 1000;
        $this->upload->initialize($config);
        


        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = "File CSV gagal di upload";
           // $data['halaman']='AWLR';
        	//$data['halaman2']='Input CSV';
        	//$data['konten']='konten/back/analisa_awr';
        	//$this->load->view('site',$data);
			$this->session->set_flashdata('gagal', 'Gagal Upload Data Pastikan format file .CSV');
			redirect('awlr/analisa');
        } else {
            $file_data = $this->upload->data();
            $file_path =  './upload_csv/'.$file_data['file_name'];
          
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			 $csvreader = PHPExcel_IOFactory::createReader('CSV');
				$loadcsv = $csvreader->load($file_path); // Load file yang tadi diupload ke folder csv
				$sheet = $loadcsv->getActiveSheet()->getRowIterator();

				// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
				$dataup = array();

				$numrow = 1;
				foreach($sheet as $row){
				  // Cek $numrow apakah lebih dari 1
				  // Artinya karena baris pertama adalah nama-nama kolom
				  // Jadi dilewat saja, tidak usah diimport
				  if($numrow > 1){
					// START -->
					// Skrip untuk mengambil value nya
					$cellIterator = $row->getCellIterator();
					$cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set

					$get = array(); // Valuenya akan di simpan kedalam array,dimulai dari index ke 0
					foreach ($cellIterator as $cell) {
					  array_push($get, $cell->getValue()); // Menambahkan value ke variabel array $get
					}
					// <-- END

				

					// Kita push (add) array data ke variabel data
					array_push($dataup, array(
					  	'code_logger'=>$get[0],
                        'waktu'=>$get[1].' '.$get[2],
                        'sensor1'=>$get[3],
                        'sensor2'=>$get[4],
                        'sensor3'=>$get[5],
                        'sensor4'=>$get[6],
                         'sensor5'=>$get[7],
                        'sensor6'=>$get[8],
                        'sensor7'=>$get[9],
                        'sensor8'=>$get[10],
                         'sensor9'=>$get[11],
                        'sensor10'=>$get[12],
                        'sensor11'=>$get[13],
                        'sensor12'=>$get[14],
                         'sensor13'=>$get[15],
                        'sensor14'=>$get[16],
                        'sensor15'=>$get[17],
                        'sensor16'=>$get[18],
					));
				  }

				  $numrow++; // Tambah 1 setiap kali looping
				}
				// Panggil fungsi insert_multiple yg telah kita buat sebelumnya di model
				$this->m_inputdata->insert_csv($dataup, 'awlr');
			 	$this->session->set_flashdata('success', 'Data Csv  Sukses di import');
				
			 sleep(3);
                 //if(file_exists($file_path)){
                    //$this->keserver2($file_path);
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import');
                    //}else{
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import <br/> Sinkronisasi data gagal');
                    //}
			redirect('awlr/analisa');
            }
            
        }
	
	function importcsvarr() {
        $data['error'] = '';    //initialize image upload error array to empty

        $this->load->library('upload');
        $config['upload_path'] = './upload_csv/';
        $config['allowed_types'] = 'csv|txt';
        $config['max_size'] = 1000;
        $this->upload->initialize($config);
        


        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = "File CSV gagal di upload";
           // $data['halaman']='AWLR';
        	//$data['halaman2']='Input CSV';
        	//$data['konten']='konten/back/analisa_awr';
        	//$this->load->view('site',$data);
			$this->session->set_flashdata('gagal', 'Gagal Upload Data Pastikan format file .CSV');
			redirect('arr/analisa');
        } else {
            $file_data = $this->upload->data();
            $file_path =  './upload_csv/'.$file_data['file_name'];
          
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			 $csvreader = PHPExcel_IOFactory::createReader('CSV');
				$loadcsv = $csvreader->load($file_path); // Load file yang tadi diupload ke folder csv
				$sheet = $loadcsv->getActiveSheet()->getRowIterator();

				// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
				$dataup = array();

				$numrow = 1;
				foreach($sheet as $row){
				  // Cek $numrow apakah lebih dari 1
				  // Artinya karena baris pertama adalah nama-nama kolom
				  // Jadi dilewat saja, tidak usah diimport
				  if($numrow > 1){
					// START -->
					// Skrip untuk mengambil value nya
					$cellIterator = $row->getCellIterator();
					$cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set

					$get = array(); // Valuenya akan di simpan kedalam array,dimulai dari index ke 0
					foreach ($cellIterator as $cell) {
					  array_push($get, $cell->getValue()); // Menambahkan value ke variabel array $get
					}
					// <-- END

				

					// Kita push (add) array data ke variabel data
					array_push($dataup, array(
					  	'code_logger'=>$get[0],
                        'waktu'=>$get[1].' '.$get[2],
                        'sensor1'=>$get[3],
                        'sensor2'=>$get[4],
                        'sensor3'=>$get[5],
                        'sensor4'=>$get[6],
                         'sensor5'=>$get[7],
                        'sensor6'=>$get[8],
                        'sensor7'=>$get[9],
                        'sensor8'=>$get[10],
                         'sensor9'=>$get[11],
                        'sensor10'=>$get[12],
                        'sensor11'=>$get[13],
                        'sensor12'=>$get[14],
                         'sensor13'=>$get[15],
                        'sensor14'=>$get[16],
                        'sensor15'=>$get[17],
                        'sensor16'=>$get[18],
					));
				  }

				  $numrow++; // Tambah 1 setiap kali looping
				}
				// Panggil fungsi insert_multiple yg telah kita buat sebelumnya di model
				$this->m_inputdata->insert_csv($dataup, 'arr');
			 	$this->session->set_flashdata('success', 'Data Csv  Sukses di import');
				
			 sleep(3);
                 //if(file_exists($file_path)){
                    //$this->keserver2($file_path);
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import');
                    //}else{
                    //$this->session->set_flashdata('success', 'Csv Data Sukses di import <br/> Sinkronisasi data gagal');
                    //}
			redirect('arr/analisa');
            }
            
        }

}