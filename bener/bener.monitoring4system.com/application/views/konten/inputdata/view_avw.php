<html>
<head>
   <title>Data AVW</title>
</head>
<body>
<h1>Data Input AVW</h1> <?php echo 'ID LOGGER '.$this->session->userdata('log_id').' ##### |'.$this->session->userdata('tgl_avw').'|'; ?>

<hr/>



<?php echo form_open('datamasuk/sesi_loggeravw');?>
Id Logger <input type="text" name="logger_id" />
<input name="btnlog" value="Cari" type="submit"/>
<?php echo form_close();?>
	<?php 
	//echo form_open('datamasuk/tgl_awlr');?>
<!--	<label for="tgl">Tanggal:</label>
	<input type="date" id="tgl" name="tgl">
	<input name="btntgl" value="Cari" type="submit"/>
-->
	<?php //echo form_close();?>
<?php echo form_open('datamasuk/data_avw');?>
<input value="Refresh" name="btnrefresh" type="submit"/>
<?php echo form_close();?>
<hr/>
	
	<table border="1" cellspacing="1" cellpadding="1"> 
	<tr>
	<td>&nbsp;Id Logger&nbsp;</td>
         <td>&nbsp;Waktu&nbsp;</td>
         <td>&nbsp;Sensor1&nbsp;</td>
         <td>&nbsp;Sensor2&nbsp;</td>
         <td>&nbsp;Sensor3&nbsp;</td>
         <td>&nbsp;Sensor4&nbsp;</td>
         <td>&nbsp;Sensor5&nbsp;</td>
         <td>&nbsp;Sensor6&nbsp;</td>
         <td>&nbsp;Sensor7&nbsp;</td>
         <td>&nbsp;Sensor8&nbsp;</td>
         <td>&nbsp;Sensor9&nbsp;</td>
         <td>&nbsp;Sensor10&nbsp;</td>
         <td>&nbsp;Sensor11&nbsp;</td>
         <td>&nbsp;Sensor12&nbsp;</td> 
         <td>&nbsp;Sensor13&nbsp;</td>
         <td>&nbsp;Sensor14&nbsp;</td>
         <td>&nbsp;Sensor15&nbsp;</td>
         <td>&nbsp;Sensor16&nbsp;</td>
		 <td>&nbsp;Sensor17&nbsp;</td>
         <td>&nbsp;Sensor18&nbsp;</td>
         <td>&nbsp;Sensor19&nbsp;</td>
         <td>&nbsp;Sensor20&nbsp;</td>
         <td>&nbsp;Sensor21&nbsp;</td>
         <td>&nbsp;Sensor22&nbsp;</td>
         <td>&nbsp;Sensor23&nbsp;</td>
         <td>&nbsp;Sensor24&nbsp;</td>
         <td>&nbsp;Sensor25&nbsp;</td>
         <td>&nbsp;Sensor26&nbsp;</td>
         <td>&nbsp;Sensor27&nbsp;</td>
         <td>&nbsp;Sensor28&nbsp;</td> 
         <td>&nbsp;Sensor29&nbsp;</td>
         <td>&nbsp;Sensor30&nbsp;</td>
         <td>&nbsp;Sensor31&nbsp;</td>
         <td>&nbsp;Sensor32&nbsp;</td>
		 <td>&nbsp;Sensor33&nbsp;</td>
         <td>&nbsp;Sensor34&nbsp;</td>
         <td>&nbsp;Sensor35&nbsp;</td>
         <td>&nbsp;Sensor36&nbsp;</td>
         <td>&nbsp;Sensor37&nbsp;</td>
         <td>&nbsp;Sensor38&nbsp;</td>
         <td>&nbsp;Sensor39&nbsp;</td>
         <td>&nbsp;Sensor40&nbsp;</td>
         <td>&nbsp;Sensor41&nbsp;</td>
         <td>&nbsp;Sensor42&nbsp;</td>
         <td>&nbsp;Sensor43&nbsp;</td>
         <td>&nbsp;Sensor44&nbsp;</td> 
         <td>&nbsp;Sensor45&nbsp;</td>
         <td>&nbsp;Sensor46&nbsp;</td>
         <td>&nbsp;Sensor47&nbsp;</td>
         <td>&nbsp;Sensor48&nbsp;</td>
		 <td>&nbsp;Sensor49&nbsp;</td>
         <td>&nbsp;Sensor50&nbsp;</td>
         <td>&nbsp;Sensor51&nbsp;</td>
         <td>&nbsp;Sensor52&nbsp;</td>
         <td>&nbsp;Sensor53&nbsp;</td>
         <td>&nbsp;Sensor54&nbsp;</td> 
         <td>&nbsp;Sensor55&nbsp;</td>
         <td>&nbsp;Sensor56&nbsp;</td>
         <td>&nbsp;Sensor57&nbsp;</td>
         <td>&nbsp;Sensor58&nbsp;</td>
		  <td>&nbsp;Sensor59&nbsp;</td>
         <td>&nbsp;Sensor60&nbsp;</td>
		<td>&nbsp;Sensor61&nbsp;</td>
         <td>&nbsp;Sensor62&nbsp;</td>
         <td>&nbsp;Sensor63&nbsp;</td>
         <td>&nbsp;Sensor64&nbsp;</td>
         <td>&nbsp;Sensor65&nbsp;</td>
         <td>&nbsp;Sensor66&nbsp;</td>
         <td>&nbsp;Sensor67&nbsp;</td>
         <td>&nbsp;Sensor68&nbsp;</td>
         <td>&nbsp;Sensor69&nbsp;</td>
         <td>&nbsp;Sensor70&nbsp;</td>
		<td>&nbsp;Sensor71&nbsp;</td>
         <td>&nbsp;Sensor72&nbsp;</td>
         <td>&nbsp;Sensor73&nbsp;</td>
         <td>&nbsp;Sensor74&nbsp;</td>
         <td>&nbsp;Sensor75&nbsp;</td>
         <td>&nbsp;Sensor76&nbsp;</td>
         <td>&nbsp;Sensor77&nbsp;</td>
         <td>&nbsp;Sensor78&nbsp;</td>
         <td>&nbsp;Sensor79&nbsp;</td>
         <td>&nbsp;Sensor80&nbsp;</td>
		<td>&nbsp;Sensor81&nbsp;</td>
         <td>&nbsp;Sensor82&nbsp;</td>
         <td>&nbsp;Sensor83&nbsp;</td>
         <td>&nbsp;Sensor84&nbsp;</td>
         <td>&nbsp;Sensor85&nbsp;</td>
         <td>&nbsp;Sensor86&nbsp;</td>
         <td>&nbsp;Sensor87&nbsp;</td>
         <td>&nbsp;Sensor88&nbsp;</td>
         <td>&nbsp;Sensor89&nbsp;</td>
         <td>&nbsp;Sensor90&nbsp;</td>
		<td>&nbsp;Sensor91&nbsp;</td>
         <td>&nbsp;Sensor92&nbsp;</td>
         <td>&nbsp;Sensor93&nbsp;</td>
         <td>&nbsp;Sensor94&nbsp;</td>
         <td>&nbsp;Sensor95&nbsp;</td>
         <td>&nbsp;Sensor96&nbsp;</td>
         <td>&nbsp;Sensor97&nbsp;</td>
         <td>&nbsp;Sensor98&nbsp;</td>
         <td>&nbsp;Sensor99&nbsp;</td>
         <td>&nbsp;Sensor100&nbsp;</td>

         

       </tr>
<?php      
   foreach($data_avw->result() as $row){
      ?>
     <tr>
         <td>&nbsp;<?php echo $row->code_logger ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->waktu ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor1 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor2 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor3 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor4 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor5 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor6 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor7 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor8 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor9 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor10 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor11 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor12 ?>&nbsp;</td> 
         <td>&nbsp;<?php echo $row->sensor13 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor14 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor15 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor16 ?>&nbsp;</td>
		 <td>&nbsp;<?php echo $row->sensor17 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor18 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor19 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor20 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor21 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor22 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor23 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor24 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor25 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor26 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor27 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor28 ?>&nbsp;</td> 
         <td>&nbsp;<?php echo $row->sensor29 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor30 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor31 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor32 ?>&nbsp;</td>
		 <td>&nbsp;<?php echo $row->sensor33 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor34 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor35 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor36 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor37 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor38 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor39 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor40 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor41 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor42 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor43 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor44 ?>&nbsp;</td> 
         <td>&nbsp;<?php echo $row->sensor45 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor46 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor47 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor48 ?>&nbsp;</td>
		 <td>&nbsp;<?php echo $row->sensor49 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor50 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor51 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor52 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor53 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor54 ?>&nbsp;</td> 
         <td>&nbsp;<?php echo $row->sensor55 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor56 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor57 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor58 ?>&nbsp;</td>
		  <td>&nbsp;<?php echo $row->sensor59 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor60 ?>&nbsp;</td>
		  <td>&nbsp;<?php echo $row->sensor61 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor62 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor63 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor64 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor65 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor66 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor67 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor68 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor69 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor70 ?>&nbsp;</td>
		  <td>&nbsp;<?php echo $row->sensor71 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor72 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor73 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor74 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor75 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor76 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor77 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor78 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor79 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor80 ?>&nbsp;</td>
		  <td>&nbsp;<?php echo $row->sensor81 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor82 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor83 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor84 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor85 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor86 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor87 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor88 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor89 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor90 ?>&nbsp;</td>
		  <td>&nbsp;<?php echo $row->sensor91 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor92 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor93 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor94 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor95 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor96 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor97 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor98 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor99 ?>&nbsp;</td>
         <td>&nbsp;<?php echo $row->sensor100 ?>&nbsp;</td>
        
       </tr>

 <?php    
	   }
?>
</table>
</body>
</html>