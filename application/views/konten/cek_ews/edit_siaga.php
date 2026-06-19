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
 echo form_open('ews/update_ews');

?>
<table>
<tr><td><label> Logger EWS</label> </td><td><input type="text" name="logger_ews" value="<?php echo $set->logger_ews ?>" disabled/></td></tr>
<tr><td><label> Logger AWLR</label></td><td> <input type="text" name="logger_tujuan" value="<?php echo $set->logger_id ?>" autocomplete="false" /></td></tr>
<tr><td><label> Siaga 1</label></td><td> <input type="text" name="siaga1" value="<?php echo $set->siaga1 ?>" autocomplete="false" /></td></tr>
<tr><td><label> Siaga 2</label> </td><td><input type="text" name="siaga2" value="<?php echo $set->siaga2 ?>" autocomplete="false"/></td></tr>
<tr><td><label> Siaga 3</label> </td><td><input type="text" name="siaga3" value="<?php echo $set->siaga3 ?>" autocomplete="false"/></td></tr>
	
<tr><td>
	<input type="hidden" name="logger" value="<?php echo $set->logger_ews ?>"/>
	<input type="submit" value="Simpan"/></td></tr>
</table>
<?php 
		echo form_close();
	}
}
else{
	echo 'Logger EWS tidak ditemukan';
}
?>