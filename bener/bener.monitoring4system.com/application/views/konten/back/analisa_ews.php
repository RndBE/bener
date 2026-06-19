
<style>
	.mdi {
		background-repeat: no-repeat;
		background-attachment: scroll;
		background-position: 0 0;
		background-color: transparent;
		width: 36x;
		height: 36x;
		display: block;
		margin: 3 auto 15px;
	}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>


<script src="<?php echo base_url();?>code/highcharts.js"></script>
<script src="<?php echo base_url();?>code/highcharts-more.js"></script>
<script src="<?php echo base_url();?>code/modules/series-label.js"></script>
<script src="<?php echo base_url();?>code/modules/exporting.js"></script>
<script src="<?php echo base_url();?>code/modules/export-data.js"></script>
<script src="<?php echo base_url();?>code/js/themes/grid.js"></script>

<?php

if ($this->session->userdata('tabel') != "t_ews")
{
	$this->load->helper('url'); 

	if ($this->session->userdata('tabel') == "awlr")
	{
		/*Redirect the user to some site*/ 
		redirect(base_url("awlr/set_sensordash?tabel=awlr&id_param=1")); 
	}
}

if($data_sensor== null )
{
	$namasensor='';

}else
{
	$namasensor=str_replace('_', ' ', $data_sensor->{'namaSensor'});
	$satuan=$data_sensor->{'satuan'};
	$tooltip=$data_sensor->{'tooltip'};

	$data = $data_sensor->{'data'};
	$range=$data_sensor->{'range'};
	$typegraf='spline';

}



?>  



<div id="content">
	<div id="content-header">
		<div id="breadcrumb"><a href="#"><i class="icon-home"></i> Home</a> <?php echo anchor('analisa',ucwords($this->uri->segment(1)),'class="current"') ?> <a href="#" class="current">Grafik </a></div>

	</div>


	<div class="container-fluid">

		<!----------  ------>
		<div class="row-fluid">
			<div class="span3">
				<div class="widget-box">

					<div class="widget-content">
						<h3><?php echo $this->session->userdata('namalokasi'); ?> </h3>

						<hr/>
						<?php  
						echo form_open('ews/set_sensor');?>

						<select name="mnsensor" class="selectpicker" onchange="this.form.submit()" data-live-search="false" >
							<option>Pilih Parameter</option>
							<?php foreach($menu_sensor as $row )
{
	echo '<option value="'.$row->idSensor.'"><i>'.str_replace('_', ' ', $row->namaSensor).'</i></option>';
}
							?>
						</select>


						<?php echo form_close() ?>

						<hr/>
						<h4>Kontrol Speaker</h4>
						<?php $query_setews=$this->db->query('select * from set_ews where logger_ews="'.$this->session->userdata('idlogger').'"'); ?>
						<!--################################# -->		 
						<?php
						if($query_setews->num_rows() > 0)
						{
							foreach($query_setews->result() as $setspeaker)
							{
								if($setspeaker->status_speaker == '1')
								{
						?>
						<ul class="stat-boxes">
							<li>
								<div class="left">

									<img width="40" height="40" alt="User" src="<?php echo base_url()?>image/speakeron.png" />

								</div>
								<div class="right"> <strong>ON</strong><?php echo anchor('ews/update_speaker/0/'.$setspeaker->logger_ews,'Matikan')?></div>
							</li>
						</ul>
						<?php 
									}else{
						?>

						<ul class="stat-boxes">
							<li>
								<div class="left">

									<img width="40" height="40" alt="User" src="<?php echo base_url()?>image/speakeroff.png" />

								</div>
								<div class="right"> <center><strong>OFF</strong><?php echo anchor('ews/update_speaker/1/'.$setspeaker->logger_ews,'Hidupkan')?></center>
								</div>
							</li>
						</ul>
						<?php		
									}
							}
						}
						?>


						<!--################################# -->		 
						<hr/>
			<!--			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#settingModal">Setting EWS</button>

<div class="modal fade" id="settingModal" tabindex="-2" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div> -->
						<div class="buttons">
							<a id="add-event" class="btn btn-success btn-mini" ><i class="icon-edit icon-white"></i> Setting EWS</a>
							<script>
								$(document).ready(function() {
									$('#add-event').click(function() {
										$('#modal-add-event').removeClass('hide');
										//$('#persentase').addClass('d-none');
									});
									
									$('.close').click(function() {
										$('#modal-add-event').addClass('hide');
									});
								});
							</script>
							<div class="modal hide" id="modal-add-event">
								<?php
								$query_setews=$this->db->query('select * from set_ews where logger_ews="'.$this->session->userdata('idlogger').'"');
								if($query_setews->num_rows() > 0)
								{
									foreach($query_setews->result() as $set)
									{
										$legend= '  <table style="position:absolute;top:130px;left:120px;;font-size:smaller;color:#545454">
				  <tbody>
					  <tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(255,0,0);overflow:hidden"></div></div></td><td class="legendLabel">Siaga 1 ( '.$set->siaga1.' m )</td></tr>
					  <tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(233,177,4);overflow:hidden"></div></div></td><td class="legendLabel">Siaga 2 ( '.$set->siaga2.' m )</td></tr>
					  <tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(72,140,19);overflow:hidden"></div></div></td><td class="legendLabel">Siaga 3 ( '.$set->siaga3.' m )</td></tr>
					  <tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(0,0,205);overflow:hidden"></div></div></td><td class="legendLabel">Aman ( < '.$set->siaga3.' m )</td></tr>

				  </tbody>
			  </table>';
										$zona="zones:[{
				color:'blue',//siaga3
				value:".$set->siaga3."

				},
				{
				color:'green',//siaga2
				value:".$set->siaga2."

				},
			  {
				color:'orange',//siaga1
				value:".$set->siaga1."

				},{
				color:'red',
				}]";

								?>
								<?php echo form_open('ews/edit_siaga');?>
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal">×</button>
									<h3>Setting Siaga EWS</h3>
								</div>
								<div class="modal-body">
									<p>Siaga 1:<input id="event-name" type="text" name="siaga1" value="<?php echo $set->siaga1 ?>"/></p>
									<p>Siaga 2:<input id="event-name" type="text" name="siaga2" value="<?php echo $set->siaga2 ?>"/></p>
									<p>Siaga 3:<input id="event-name" type="text" name="siaga3" value="<?php echo $set->siaga3 ?>"/></p>
								</div>
								<div class="modal-footer">
									<a href="#" class="btn close " style="margin-left:10px" data-dismiss="modal">Batal</a>
									<input class="btn btn-primary" type="submit"  value="Simpan"/>

								</div>
								<?php echo form_close();?>

								<?php }}?>
							</div>
						</div>


						<hr/> 


						<?php
						if ($this->session->userdata('data')=='jam')
						{
							echo form_open('ews/setjam') ;?>
						<div class="control-group">
							<label class="control-label">Pilih Waktu</label>
							<div class="controls">
								<input type="input" name="jam" id="jam" class="jam" placeholder="Tanggal" autocomplete="off" required />
							</div></div>
						<div class="control-group">
							<div class="controls">
								<input type="submit" class="btn btn-success" value="Tampil"/>
							</div>
						</div>
						<?php echo form_close();?>
						<hr/>
						<?php
							echo form_open('ews/sesi_data');
						?>

						<div class="control-group">
							<label class="control-label">Pilih Data</label>
							<div class="controls">
								<!--  <label>
	<input type="radio" name="data"  value="jam" onclick="javascript: submit()"  checked="checked"/>
	Jam</label> -->
								<label>
									<input type="radio" name="data"  value="hari" onclick="javascript: submit()"  />
									Hari</label>
								<label>
									<input type="radio" name="data" value="bulan" onclick="javascript: submit()"   />
									Bulan</label>
								<label>
									<input type="radio" name="data" value="tahun" onclick="javascript: submit()"  />
									Tahun</label>
								<!--    <label>
	<input type="radio" name="data" value="range" onclick="javascript: submit()"  />
	Range</label>-->
							</div>
							<?php
							echo form_close();
						}
						elseif ($this->session->userdata('data')=='hari')
						{
							echo form_open('ews/settgl') ;?>
							<div class="control-group">
								<label class="control-label">Pilih Tanggal</label>
								<div class="controls">
									<input type="input" name="tgl" id="tgl" class="tgl" placeholder="Tanggal" autocomplete="off" required/>
								</div></div>
							<div class="control-group">
								<div class="controls">
									<input type="submit" class="btn btn-success" value="Tampil"/>
								</div>
							</div>
							<?php echo form_close();?>
							<hr/>
							<?php


							echo form_open('ews/sesi_data');
							?>

							<div class="control-group">
								<label class="control-label">Pilih Data</label>
								<div class="controls">
									<!--   <label>
	<input type="radio" name="data"  value="jam" onclick="javascript: submit()"  >
	Jam</label> -->
									<label>
										<input type="radio" name="data"  value="hari" onclick="javascript: submit()"  checked="checked"/>
										Hari</label>
									<label>
										<input type="radio" name="data" value="bulan" onclick="javascript: submit()"   />
										Bulan</label>
									<label>
										<input type="radio" name="data" value="tahun" onclick="javascript: submit()"  />
										Tahun</label>
									<!--    <label>
	<input type="radio" name="data" value="range" onclick="javascript: submit()"  />
	Range</label> -->
								</div>
								<?php
							echo form_close();
						}
						elseif ($this->session->userdata('data')=='bulan')
						{
							echo form_open('ews/setbulan') ;?>
								<div class="control-group">
									<label class="control-label">Pilih Bulan</label>
									<div class="controls">
										<input type="input" name="bulan" id="bulan" class="bulan" placeholder="Bulan" autocomplete="off" required/>
									</div></div>
								<div class="control-group">
									<div class="controls">
										<input type="submit" class="btn btn-success" value="Tampil"/>
									</div>
								</div>
								<?php echo form_close();?>
								<hr/>

								<?php
							echo form_open('ews/sesi_data');
								?>

								<div class="control-group">

									<label class="control-label">Pilih Data</label>
									<div class="controls">
										<!--     <label>
		<input type="radio" name="data"  value="jam" onclick="javascript: submit()"  >
	Jam</label>-->
										<label>
											<input type="radio" name="data"  value="hari" onclick="javascript: submit()"/>
											Hari</label>
										<label>
											<input type="radio" name="data" value="bulan" onclick="javascript: submit()" checked="checked"/>
											Bulan</label>
										<label>
											<input type="radio" name="data" value="tahun" onclick="javascript: submit()"  />
											Tahun</label>
										<!--    <label>
	<input type="radio" name="data" value="range" onclick="javascript: submit()"  />
	Range</label>-->
									</div>


									<?php
							echo form_close();

						}
						elseif($this->session->userdata('data')=='tahun')
						{
							echo form_open('ews/settahun') ;?>
									<div class="control-group">
										<label class="control-label">Pilih Tahun</label>
										<div class="controls">
											<input type="input" name="tahun" id="tahun" class="tahun" placeholder="Tahun" autocomplete="off" required/>
										</div></div>
									<div class="control-group">
										<div class="controls">
											<input type="submit" class="btn btn-success" value="Tampil"/>
										</div>
									</div>
									<?php echo form_close();?>
									<hr/>
									<?php
							echo form_open('ews/sesi_data');
									?>

									<div class="control-group">
										<label class="control-label">Pilih Data</label>
										<div class="controls">
											<!--    <label>
		<input type="radio" name="data"  value="jam" onclick="javascript: submit()"  >
	Jam</label>-->
											<label>
												<input type="radio" name="data" value="hari" onclick="javascript: submit()" />
												Hari</label>
											<label>
												<input type="radio" name="data" value="bulan" onclick="javascript: submit()" />
												Bulan</label>
											<label>
												<input type="radio" name="data" value="tahun" onclick="javascript: submit()" checked="checked" />
												Tahun</label>
											<!--   <label>
	<input type="radio" name="data" value="range" onclick="javascript: submit()"  />
	Range</label> -->
										</div>
										<?php
							echo form_close();
						}

						elseif($this->session->userdata('data')=='range')
						{
							echo form_open('analisa/setrange') ;?>
										<div class="control-group">
											<label class="control-label">Pilih Tanggal</label>
										</div>
										<div class="control-group">
											<label class="control-label">Dari</label>
											<div class="controls">
												<input type="input" name="dari" id="dari"  placeholder="Dari Tanggal" autocomplete="off" required/>
											</div></div>
										<div class="control-group">
											<label class="control-label">Sampai</label>
											<div class="controls">
												<input type="input" name="sampai" id="sampai"  placeholder="Sampai Tanggal" autocomplete="off" required/>
											</div></div>
										<div class="control-group">
											<div class="controls">
												<input type="submit" class="btn btn-success" value="Tampil"/>
											</div>
										</div>
										<?php echo form_close();?>
										<hr/>
										<?php
							echo form_open('analisa/sesi_data');
										?>

										<div class="control-group">
											<label class="control-label">Pilih Data</label>
											<div class="controls">
												<!--  <label>    
		<input type="radio" name="data"  value="jam" onclick="javascript: submit()"  >
	Jam</label> -->
												<label>
													<input type="radio" name="data" value="hari" onclick="javascript: submit()" />
													Hari</label>
												<label>
													<input type="radio" name="data" value="bulan" onclick="javascript: submit()" />
													Bulan</label>
												<label>
													<input type="radio" name="data" value="tahun" onclick="javascript: submit()"  />
													Tahun</label>
												<!--    <label>
	 <input type="radio" name="data" value="range" onclick="javascript: submit()" checked="checked" />
	Range</label> -->
											</div>
											<?php
							echo form_close();
						}
											?>


										</div>
										<!-- made in jssecrets.com -->

										<hr>
										<button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Informasi</button>							    
									</div>

								</div>

							</div>

							<div class="span9">
								<div class="widget-box">
									<div class="widget-title"> <span class="icon"> <i class="icon-bullhorn"></i> </span>
										<h5>Status Perangkat EWS</h5>
									</div>
									<div class="widget-content">
										<div class="center" style="text-align:center;">
											<ul class="quick-actions">
												<?php
												$query_tempews=$this->db->query('select * from temp_ews where code_logger="'.$this->session->userdata('idlogger').'"');
												foreach($query_tempews->result() as $tempEws){
												?>
												<li> <a href="#">  <span class="mdi"> <i class="mdi mdi-36px mdi-approximately-equal-box"></i></span><strong>TMA <?php echo $tempEws->sensor8 ?> m</strong> </a> </li>

												<?php
													if($tempEws->sensor10 == '0')
													{
														$spkicon='mdi-volume-off';
														$statSpk='Speaker OFF';
													}else
													{
														$spkicon='mdi-volume-high';
														$statSpk='Speaker ON';
													}
												?>
												<li> <a href="#">  <span class="mdi"> <i class="mdi mdi-36px <?php echo $spkicon ?>"></i></span><strong><?php echo $statSpk ?></strong> </a> </li>

												<?php
													if($tempEws->sensor9 == '1'||$tempEws->sensor9 == '6')
													{

														$status='Siaga 1';

													}elseif($tempEws->sensor9 == '2'||$tempEws->sensor9 == '7')
													{

														$status='Siaga 2';
													}
													elseif($tempEws->sensor9 == '3'||$tempEws->sensor9 == '8')
													{
														$status='Siaga 3';
													}else{
														$status='Aman';
													}
												?>
												<li> <a href="#">  <span class="mdi"> <i class="mdi mdi-36px mdi-bell-ring-outline"></i></span><strong>Status <?php echo $status  ?></strong> </a> </li>
												<li> <a href="#">  <span class="mdi"> <i class="mdi mdi-36px mdi-home-battery"></i></span><strong>Baterai <?php echo $tempEws->sensor15 ?> V</strong> </a> </li>
												<li> <a href="#">  <span class="mdi"> <i class="mdi mdi-36px mdi-home-thermometer-outline"></i></span><strong>Suhu <?php echo $tempEws->sensor16 ?> °C</strong> </a> </li>

												<?php } ?>
											</ul>
										</div>

									</div>
								</div>



								<div class="widget-box">
									<div class="widget-title"> <span class="icon"> <i class="icon-signal"></i> </span>
										<h5><?php echo $namasensor?></h5>
									</div>
									<div class="widget-content">

										<div id="analisa"></div>
										<?php 
	if($this->session->userdata('kolom')=='tma_ews')
	{
		echo $legend;
	}
										?>

									</div>
								</div>
							</div>



						</div>
					</div>

				</div>
			</div>
			<?php
			$q_parameter=$this->db->query("SELECT * FROM t_logger  where id_logger='".$this->session->userdata('idlogger')."'");
			if($q_parameter->num_rows() > 0)
			{
				$parameter = $q_parameter->row();

				$q_temp=$this->db->query("SELECT * from temp_ews where code_logger='".$this->session->userdata('idlogger')."'");
				if($q_temp->num_rows() > 0)
				{
					$temp = $q_temp->row();

					if ($temp->sensor13=='1')
					{
						//$cc="#98FB98";
						//$sdc = "Ok";
						$sdc="<tr> <td class='fw-bold'>Status SDCard</td><td class='text-end ' style='color:#02de44'>OK</td></tr>";

					} else {
						//$sdc = "Bermasalah";
						//$cc="#FF6347";
						$sdc="<tr> <td class='fw-bold'>Status SDCard</td><td class='text-end ' style='color:#db0202'>Bermasalah</td></tr>";
					}

					if ($temp->sensor12=='1')
					{
						$sensor="<tr> <td class='fw-bold'>Status Sensor</td><td class='text-end ' style='color:#02de44'>OK</td></tr>";
						//$cs="#98FB98";
						//$sensor = "Ok";
					} else {
						//$sensor = "Bermasalah";
						$sensor="<tr> <td class='fw-bold'>Status Sensor</td><td class='text-end ' style='color:#db0202'>Bermasalah</td></tr>";
					}

					$awal=date('Y-m-d H:i',(mktime(date('H')-2)));

					if($temp->waktu >= $awal)
					{
						//$cw="green";
						$waktu="<tr> <td class='fw-bold'>Status Koneksi</td><td class='text-end ' style='color:#02de44'>OK</td></tr>";

					}
					else{
						//$cw="red";
						$waktu="<tr> <td class='fw-bold'>Status Koneksi</td><td class='text-end ' style='color:#db0202'>Bermasalah</td></tr>";
					}


			?>

			<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
				<div class="offcanvas-header">
					<h5 id="offcanvasRightLabel">Informasi</h5>
					<button type="button" class="btn-icon-pg" data-bs-dismiss="offcanvas" aria-label="Close"> <i class="icon-remove"></i></button>
				</div>
				<div class="offcanvas-body">
					<table class="table table-sm table-borderless">
						<tbody>
							<tr> <td class="fw-bold">IDLogger</td><td class="text-end" ><?=$this->session->userdata('idlogger')?></td></tr>
							<tr> <td class="fw-bold">Seri Logger</td><td class="text-end" ><?= $parameter->seri ?></td></tr>
							<tr> <td class="fw-bold">Sensor</td><td class="text-end" ><?= $parameter->sensor ?></td></tr>
							<tr> <td class="fw-bold">No. Seluler</td><td class="text-end" ><?= $parameter->nosell ?></td></tr>
							<tr> <td class="fw-bold">Pemasangan</td><td class="text-end" ><?= $parameter->tgl_pemasangan ?></td></tr>
							<tr> <td class="fw-bold">Akhir Garansi</td><td class="text-end" ><?= $parameter->garansi ?></td></tr>

							<?= $sdc ?>
							<?= $waktu ?>
						</tbody>
					</table>
				</div>
			</div>


			<?php }
			}
			?>


		</div>


		<script type="text/javascript">

			Highcharts.chart('analisa', {
				chart: {
					zoomType: 'xy'
				},

				title: {
					text: "<?php echo $namasensor ?> pada <?php echo $this->session->userdata('pada')?>"
				},
				subtitle: {
					text: '<?php echo str_replace('%20',' ',$this->session->userdata('namalokasi')) ?> '
				},
				xAxis: [{
					type: 'datetime',
					dateTimeLabelFormats: { // don't display the dummy year
						millisecond: '%H:%M',
						second: '%H:%M',
						minute: '%H:%M',
						hour: '%H:%M',
						day: '%e. %b %y',
						week: '%e. %b %y',
						month: '%b \'%y',
						year: '%Y'

					},
					crosshair: true
				}],
				yAxis: [ { // Secondary yAxis

					tickAmount: 5,

					title: {
						text: "<?php echo $namasensor ?>",
						style: {
							color: Highcharts.getOptions().colors[1]
						}
					},
					labels: {
						format: "{value} <?php echo $satuan?>",

						style: {
							color: Highcharts.getOptions().colors[1]
						}
					}

				}],
				tooltip: {
					xDateFormat: '<?php echo $tooltip ?>',
					shared: true
				},
				/*s  legend: {
            layout: 'vertical',
            align: 'left',
            x: 10,
            verticalAlign: 'top',
            y: 30,
            floating: true,
            backgroundColor: (Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'
        },
        */
				credits: {
					enabled: false
				},
				exporting: {


					buttons: {
						contextButton: {
							menuItems: ['printChart','separator','downloadPNG', 'downloadJPEG','downloadXLS']
						}
					},
					showTable:true

				},

				series: [ {
					name: '<?php echo $namasensor; ?>',
					type: '<?php echo $typegraf; ?>',
					data: <?php echo str_replace('"','',json_encode($data)); ?>,
					zIndex: 1,
					marker: {
					fillColor: 'white',
					lineWidth: 2,
					lineColor: Highcharts.getOptions().colors[0]
			},
							 tooltip: {
							 valueSuffix: ' <?php echo $satuan; ?>',
							 valueDecimals: 2,
							 },
				<?php 
				if($this->session->userdata('kolom')=='tma_ews')
				{
					echo $zona;
				}
				?>
			}, {
				name: 'Range',
					data: <?php echo str_replace('"','',json_encode($range)); ?>,
						type: 'arearange',
							lineWidth: 0,
								linkedTo: ':previous',
									color: Highcharts.getOptions().colors[0],
										fillOpacity: 0.3,
											zIndex: 0,
												marker: {
													enabled: false
												},
													tooltip: {
														valueSuffix: ' <?php echo $satuan; ?>',
															valueDecimals: 2,
													}
			}],

				responsive: {
					rules: [{
						condition: {
							maxWidth: 500
						},
						chartOptions: {
							legend: {
								layout: 'horizontal',
								align: 'center',
								verticalAlign: 'bottom'
							}
						}
					}]
				}

			});
		</script>

