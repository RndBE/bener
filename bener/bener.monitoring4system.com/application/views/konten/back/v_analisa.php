<div id="content">
  <div id="content-header">
    <div id="breadcrumb"><a href="#"><i class="icon-home"></i> Home</a> <a href="#" class="current"><?php echo ucwords($this->uri->segment(1)); ?></a></div>
  </div>


  <div class="container-fluid">
       
<!----------  ------>
 <div class="row-fluid">
      <div class="12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-map-marker"></i> </span>
            <h5>Lokasi</h5>
          </div>
          <div class="widget-content">
             <?php  
                    $this->load->helper('logger');
                    $cmblogger=pilihlogger();
                    echo form_open('analisa/combologgerpos');
                    echo form_dropdown('id_logger',$cmblogger,'','class="chosen-select" onchange="this.form.submit()" data-placeholder="Cari Logger ..." ');
                    echo form_close(); 
                ?>
			  
	<!--		  
		<div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Pos Lokasi Logger <i class='bi bi-chevron-down' style='-webkit-text-stroke-width: 0.5px;'></i>
            </button>
			<div class="dropdown-menu" >
			<?php $kategori=$this->db->query("SELECT * FROM t_logger");
				//$senlog = array();
				foreach ($kategori->result() as $tlog) { 
					
						if ($tlog->id_logger=="10115") { 
						
							?><div class="dropdown dropend">
				<a class="dropdown-item dropdown-toggle" href="#"  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $tlog->nama_logger ?>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class='bi bi-chevron-right' style='-webkit-text-stroke-width: 0.5px;'></i> </a>
				<div class="dropdown-menu dropdown-scrollbar" aria-labelledby="dropdown-layouts">
					<input class="form-control" id="filterTable" style="height:35px;width:145px" type="text" placeholder="Cari Sensor AVWR...">
							<?php
								$kategori2=$this->db->query("SELECT id_param,id_avw, nama_sensor FROM sensor");
								foreach ($kategori2->result() as $senavw) { //echo $senavw->id_avw;
									?>
									<!--<div class="dropdown-menu" aria-labelledby="dropdown-layouts">-->
                        			 <a class="dropdown-item" href="https://bintangbano.monitoring4system.com/avw/set_sensor/avw/<?php echo $senavw->id_avw?>/Pos AVWR"><?php echo $senavw->nama_sensor ?></a>
                    				<!--</div>-->
								
								<?php } ?> 
							</div></div> <?php
						}
				
					else {
						?>
						<a class="dropdown-item" href="https://bintangbano.monitoring4system.com/<?php echo $tlog->kontroler ?>/set_param/<?php echo $tlog->tabel?>/<?php echo $tlog->idparameter ?>/<?php echo $tlog->nama_pos ?>"><?php echo $tlog->nama_logger ?></a> <?php
						}
								
				
				} ?>
		
            </div>
        </div>
			  -->
			  <br/>
              <br/>
            <?php  echo $map['html']; ?>
          </div>
        </div>
     <!-- </div> -->
     <!--  <div class="span2">
        <div class="widget-box">
            <div class="widget-title">
            <h5>Keterangan</h5>
          </div>
            <div class="widget-content">
            <img src="https://chart.apis.google.com/chart?chst=d_map_pin_letter&amp;chld=|00FF00|000000"> Koneksi Terhubung
            <br/>
           <img src="https://chart.apis.google.com/chart?chst=d_map_pin_letter&amp;chld=|FF0000|000000"> Koneksi Putus
          </div>
        </div>
        </div>
      -->
  <!--  </div>

  </div>
</div>-->
<?php echo $map['js']; ?>


 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
	  

    <script type="text/javascript">
	(function($bs) {
    const CLASS_NAME = 'has-child-dropdown-show';
    $bs.Dropdown.prototype.toggle = function(_orginal) {
        return function() {
            document.querySelectorAll('.' + CLASS_NAME).forEach(function(e) {
                e.classList.remove(CLASS_NAME);
            });
            let dd = this._element.closest('.dropdown').parentNode.closest('.dropdown');
            for (; dd && dd !== document; dd = dd.parentNode.closest('.dropdown')) {
                dd.classList.add(CLASS_NAME);
            }
            return _orginal.call(this);
        }
    }($bs.Dropdown.prototype.toggle);

    document.querySelectorAll('.dropdown').forEach(function(dd) {
        dd.addEventListener('hide.bs.dropdown', function(e) {
            if (this.classList.contains(CLASS_NAME)) {
                this.classList.remove(CLASS_NAME);
                e.preventDefault();
            }
            e.stopPropagation(); // do not need pop in multi level mode
        });
    });

    // for hover
    document.querySelectorAll('.dropdown-hover, .dropdown-hover-all .dropdown').forEach(function(dd) {
        dd.addEventListener('mouseenter', function(e) {
            let toggle = e.target.querySelector(':scope>[data-bs-toggle="dropdown"]');
            if (!toggle.classList.contains('show')) {
                $bs.Dropdown.getOrCreateInstance(toggle).toggle();
                dd.classList.add(CLASS_NAME);
                $bs.Dropdown.clearMenus();
            }
        });
        dd.addEventListener('mouseleave', function(e) {
            let toggle = e.target.querySelector(':scope>[data-bs-toggle="dropdown"]');
            if (toggle.classList.contains('show')) {
                $bs.Dropdown.getOrCreateInstance(toggle).toggle();
            }
        });
    });
})(bootstrap)
    </script>
 

<script type="text/javascript">
$(document).ready(function(){
  $("#filterTable").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $(".dropdown-scrollbar a").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
