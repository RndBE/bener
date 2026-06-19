<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inputmanual extends CI_Controller {
function __construct()
	{
		parent :: __construct();
		$this->load->model('m_inputdatamanual');
	}



function index()
{

	$data['konten']='konten/back/v_inputdata';
	$this->load->view('template_admin/site_back',$data);
}

function piezometer()
{
	$data['konten']='konten/back/input_piezometer';
	$this->load->view('template_admin/site_back',$data);

}

function inputpiezometer()
{
	$idsensor=$this->input->post('id_sensor');
	$bunit=$this->input->post('bunit');
	$temperature=$this->input->post('temp');

	foreach ($this->m_inputdatamanual->dataset($idsensor)->result() as $dataset) {
		# code...

		$a=$dataset->a;
		$b=$dataset->b;
		$l0=$dataset->l0;
		$t0=$dataset->t0;
		$tk=$dataset->tk;

		$c=-($a*pow($l0,2)+$b*$l0);
		$p=($a*(pow($bunit,2))) + ($b*($bunit)) + $c-($tk*($t0 - $temperature));
		$kpa=$p*1000;
		$mh2o=$kpa*0.10220;

		
		$insert_data=array(
			'id_logger'=>$dataset->logger_id,
			'id_sensor'=>$dataset->id_senlog,
			'waktu'=>$this->input->post('waktu'),
			'b_unit'=>$bunit,
			'temperature'=>$temperature,
			'p_mpa'=>number_format($p,3),
			'p_kpa'=>number_format($kpa,3),
			'p_mh2o'=>number_format($mh2o,3)

		);

		 $this->m_inputdatamanual->insert_data($insert_data);

	}
	$this->session->set_flashdata('success', 'Berhasil Input Data Piezometer');
    redirect('inputmanual/piezometer');




}



}