<div id="content">
  <div id="content-header">
   
    <div id="breadcrumb"><a href="#"><i class="icon-home"></i> Home</a> <a href="#" class="current"><?php echo ucwords($this->uri->segment(1)); ?></a></div>
   
  </div>
 
	 <div class="container-fluid"  style="height:625px;overflow: auto;">

	<div class="row-fluid">
    <?php // echo join($data_konten,'');?>
	
	 <?php  echo ($data_konten[0]);?>
	<?php  echo ($data_konten[1]);?>
	  </div>

	  
	
	<div class="row-fluid">
	<?php // echo ($data_konten[2]);?>
		  <?php // echo ($data_konten[3]);?>
	  </div>
	
<div class="row-fluid">
	<?php //  print_r ($data_konten[4]);?>	  
		 	  </div>

	</div>  
</div>