
<script src="<?php echo base_url();?>code/highcharts.js"></script>
<script src="<?php echo base_url();?>code/highcharts-more.js"></script>
<script src="<?php echo base_url();?>code/modules/series-label.js"></script>
<script src="<?php echo base_url();?>code/modules/exporting.js"></script>
<script src="<?php echo base_url();?>code/modules/export-data.js"></script>
<script src="<?php echo base_url();?>code/js/themes/grid.js"></script>

<?php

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
                                    $nosensor= $data_sensor->{'nosensor'};
                                    if($nosensor=='sensor8')
                                    {
                                      $typegraf='column';

                                    }
                                     elseif($nosensor=='sensor9')
                                    {
                                      $typegraf='column';

                                    }
                                    else
                                    {
									
                                      $typegraf='spline';
                                    }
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
      <h3><?php echo str_replace('%20',' ',$this->session->userdata('namalokasi')) ?> </h3>

      <hr/>
     <?php  
 echo form_open('awr/set_sensor');?>
     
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

<?php
if ($this->session->userdata('data')=='jam')
{
  echo form_open('awr/setjam') ;?>
<div class="control-group">
<label class="control-label">Pilih Waktu</label>
<div class="controls">
<input type="input" name="jam" id="jam" class="jam" placeholder="Tanggal" autocomplete="off" required/>
</div></div>
<div class="control-group">
<div class="controls">
<input type="submit" class="btn btn-success" value="Tampil"/>
</div>
</div>
<?php echo form_close();?>
<hr/>
<?php
echo form_open('awr/sesi_data');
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
  echo form_open('awr/settgl') ;?>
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


echo form_open('awr/sesi_data');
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
  echo form_open('awr/setbulan') ;?>
<div class="control-group">
<label class="control-label">Pilih Bulan</label>
<div class="controls">
<input type="input" name="bulan" id="bulan" class="bulan" placeholder="Bulan" autocomplete="off" required />
</div></div>
<div class="control-group">
<div class="controls">
<input type="submit" class="btn btn-success" value="Tampil"/>
</div>
</div>
<?php echo form_close();?>
<hr/>

<?php
echo form_open('awr/sesi_data');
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
  echo form_open('awr/settahun') ;?>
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
  echo form_open('awr/sesi_data');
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
     <hr/>
        <div class="widget-box">
          
          
          
          <div class="widget-content">
            <h3>Input CSV</h3>
             <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success') == TRUE): ?>
                <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
            <?php endif; ?>
			  <?php if ($this->session->flashdata('gagal') == TRUE): ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('gagal'); ?></div>
            <?php endif; ?>
             
                <?php echo form_open_multipart('inputdata/importcsvawr');?>
 
               
                    <input type="file" name="userfile" ><br><br>
                    <input type="submit" name="submit" value="UPLOAD" class="btn btn-primary">
                <?php echo form_close()?>                   
        </div>
      </div>
      </div>
     </div>
	  										<hr>


										<!-- made in jssecrets.com -->

										<div id="main" class="controls">
											<div class="menu-button" id="menu-button3"><button class="btn btn-info">Informasi</button></div>
										</div>
 </div>
      <div class="span9">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-signal"></i> </span>
            <h5><?php echo $namasensor?></h5>
          </div>
          <div class="widget-content">
            
            <div id="analisa"></div>
        </div>
      </div>
    </div>

  </div>
</div>

</div>
</div>
	 <?php
	$q_parameter=$this->db->query("SELECT * FROM t_info where logger_id='".$this->session->userdata('idlogger')."'");
											if($q_parameter->num_rows() > 0)
											{
												$parameter = $q_parameter->row();

			?>
			<nav id="hide-menu" class="hide-menu ">
				<table class="table table-sm table-borderless">
					<tbody>
						<tr ><div id="main" style="text-align:right"><div class="menu-button" id="menu-button2"><button style="background-color: transparent;color: #1864ab;" class="btn">X</button></div></div></tr>
						<tr> <td class="fw-bold">IDLogger</td><td class="text-end" ><?=$this->session->userdata('idlogger')?></td></tr>
						<tr> <td class="fw-bold">Seri Logger</td><td class="text-end" ><?= $parameter->seri_logger ?></td></tr>
						<tr> <td class="fw-bold">Sensor</td><td class="text-end" ><?= $parameter->sensor ?></td></tr>
						<tr> <td class="fw-bold">Serial Number</td><td class="text-end" ></td></tr>
						<tr> <td class="fw-bold">No. Seluler</td><td class="text-end" ><?= $parameter->nosell ?></td></tr>
					</tbody>
				</table>

			</nav>


			<?php }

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

       				<?php if ($nosensor=='sensor8'||$nosensor=='sensor9') { ?>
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
							 }
			}], <?php
				}
				else { ?>
				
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
							 }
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
													}], <?php
				} ?>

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