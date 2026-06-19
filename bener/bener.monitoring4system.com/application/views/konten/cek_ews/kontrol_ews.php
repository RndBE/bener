<?php
if(empty($this->uri->segment(3)))
{
	$logger='0';
}else{
	$logger=$this->uri->segment(3);
}
$query = $this->db->query("SELECT * FROM set_ews where logger_ews='".$logger."' ;");
if($query->num_rows() > 0)
{
	foreach($query->result() as $set)
	{
		
			$siaga1=$set->siaga1;
			$siaga2=$set->siaga2;
			$siaga3=$set->siaga3;
		
		$querydt = $this->db->query("SELECT * FROM awlr where code_logger='".$set->logger_id."' order by waktu desc limit 1;");
		foreach($querydt->result() as $dt)
		{
			$waktu=$dt->waktu;
			$dttma=$dt->sensor1;
				if($dttma >= $siaga3 && $dttma < $siaga2)
			{
				$status='3';
				
			}elseif($dttma >=$siaga2 && $$dttma< $siaga1)
			{
				$status='2';
				
			}elseif($dttma >= $siaga1)
			{
				$status='1';
				
			}
			else{
				$status='0';
			}
		}
		if($set->status_speaker=='0')
		{
			$speaker='Off <input type="submit" name="update" value="Hidupkan"/></td></tr>';
		}
		elseif($set->status_speaker=='1'){
			$speaker='On <input type="submit" name="update" value="Matikan"/></td></tr>';
		}
 echo form_open('ews/update_speakermanual');

?>
<table>
<tr><td><label> Logger EWS</label> </td><td><?php echo $set->logger_ews ?></td></tr>
<tr><td><label> Logger AWLR</label></td><td> <?php echo $set->logger_id ?></td></tr>
<tr><td><label> Waktu </label></td><td> <?php echo $waktu ?></td></tr>
<tr><td><label> TMA</label> </td><td><?php echo $dttma ?></td></tr>
<tr><td><label> Status Siaga </label> </td><td><?php echo /*$set->status_siaga*/ $status ?></td></tr>
<tr><td><label> Status Speaker </label> </td><td><?php echo $speaker ?></td></tr>
	
<tr><td>
	<input type="hidden" name="logger" value="<?php echo $set->logger_ews ?>"/>
	</td></tr>
</table>
<?php 
		echo form_close();
	}
}
else{
	echo 'Logger EWS tidak ditemukan';
}
?>