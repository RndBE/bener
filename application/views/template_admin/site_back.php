
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Monitoring Bendungan Bener</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/bootstrap-responsive.min.css" />
<!--<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/fullcalendar.css" />-->
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/maruti-style.css" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/maruti-media.css" class="skin-color" />
<link rel="icon" href="https://seeklogo.com/images/D/Departemen_Pekerjaan_Umum-logo-7E29323DFE-seeklogo.com.png" type="image/x-icon" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/datepicker.css" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/uniform.css" />
<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/select2.css" />

<script src="<?php echo base_url()?>template_back/js/jquery.min.js"></script> 
<script src="<?php echo base_url()?>template_back/js/jquery.ui.custom.js"></script> 

<link href="https://monitoring4system.com/themeplate/css/bootstrap-datetimepicker.min.css" rel="stylesheet" media="screen"> 

<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css'>    
	<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@mdi/font@6.9.96/css/materialdesignicons.min.css'> 

 <script type="text/javascript" src="https://monitoring4system.com/themeplate/js/datepicker/bootstrap-datetimepicker.js" ></script>
<!--<script type="text/javascript" src="https://monitoring4system.com/dist/js/datepicker/bootstrap-datetimepicker.id.js"></script>-->

	
<style type="text/css">	
	.offcanvas {
  position: fixed;
  bottom: 0;
  z-index: 1050;
  display: flex;
  flex-direction: column;
  max-width: 100%;
  visibility: hidden;
  background-color: #fff;
  background-clip: padding-box;
  outline: 0;
  transition: transform 0.3s ease-in-out;
}

.offcanvas-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1rem;
}
.offcanvas-header .btn-close {
  padding: 0.5rem 0.5rem;
  margin-top: -0.5rem;
  margin-right: -0.5rem;
  margin-bottom: -0.5rem;
}
.offcanvas-title {
  margin-bottom: 0;
  line-height: 1.5;
}
.offcanvas-body {
  flex-grow: 1;
  padding: 1rem 1rem;
  overflow-y: auto;
}
.offcanvas-start {
  top: 0;
  left: 0;
  width: 400px;
  border-right: 1px solid rgba(0, 0, 0, 0.2);
  transform: translateX(-100%);
}
.offcanvas-end {
  top: 0;
  right: 0;
  width: 400px;
  border-left: 1px solid rgba(0, 0, 0, 0.2);
  transform: translateX(100%);
}
.offcanvas-top {
  top: 0;
  right: 0;
  left: 0;
  height: 30vh;
  max-height: 100%;
  border-bottom: 1px solid rgba(0, 0, 0, 0.2);
  transform: translateY(-100%);
}
.offcanvas-bottom {
  right: 0;
  left: 0;
  height: 30vh;
  max-height: 100%;
  border-top: 1px solid rgba(0, 0, 0, 0.2);
  transform: translateY(100%);
}
.offcanvas.show {
  transform: none;
}
	</style>
	
	
			<style type="text/css">	
		.menu-buttoninf
			{
				color:fff;
				display:inline-block;
				cursor:pointer;
			}

			.hide-menuinf
			{
				background-color:#ffffff;
				position: absolute;
				top:0;
				right:0;
				z-index: 1;

				height: 100% !important;
				animation: sidebar-back 1s ease 0s 1 normal forwards ;
			}
			

			.show-menuinf      
			{
				visibility: visible;    
				height: 100% !important;
				-webkit-transform: translate3d(0,0,0);
				-moz-transform: translate3d(0,0,0);
				-o-transform: translate3d(0,0,0);
				-ms-transform: translate3d(0,0,0);
				transform: translate3d(0,0,0);
				box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
				animation: sidebar 1s ease 0s 1 normal forwards; ;


			}  
				

			@keyframes sidebar {			
				0% {
					opacity: 0;					
				}

				100% {
					opacity: 1;
					transform: translateX(0);
				}
			}

			@keyframes sidebar-back {
				0% {
					opacity: 1;
					transform: translateX(0);
				}

				100% {
					opacity: 0;
					transform: translateX(50px);
				}
			}
			

			
	</style>

	
		<style type="text/css">	
			.menu-button
			{
				color:fff;
				display:inline-block;
				cursor:pointer;
			}

			.hide-menu
			{
				background-color:#ffffff;
				position: absolute;
				top:0;
				right:0;
				z-index: 1;

				height: 100% !important;
				animation: sidebar-back 1s ease 0s 1 normal forwards ;
			}
			

			.show-menu      
			{
				visibility: visible;    
				height: 100% !important;
				-webkit-transform: translate3d(0,0,0);
				-moz-transform: translate3d(0,0,0);
				-o-transform: translate3d(0,0,0);
				-ms-transform: translate3d(0,0,0);
				transform: translate3d(0,0,0);
				box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
				animation: sidebar 1s ease 0s 1 normal forwards; ;


			}  

			@keyframes sidebar {			
				0% {
					opacity: 0;					
				}

				100% {
					opacity: 1;
					transform: translateX(0);
				}
			}

			@keyframes sidebar-back {
				0% {
					opacity: 1;
					transform: translateX(0);
				}

				100% {
					opacity: 0;
					transform: translateX(50px);
				}
			}
			

			
	</style>
	

	
	<style>
		.dropdown {
			  position: relative;
  display: inline-block;
			

		
		}
		.dropdown-menu {
			margin-left:-1px !important 
	
			display: none;
			position: absolute;
 		 	background-color: #f1f1f1;
			background-color: #f9f9f9;
		  	box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  			padding: 12px 16px;
  			z-index: 1;


		}
		.dropdown-hover > .dropdown-menu.dropend {
			   color: red;
 		  padding: 20px;
  		 text-decoration: none;


		}
		

		
		.dropdown-item {

		}
		
		/* Links inside the dropdown */
		.dropdown-menu a {
		  color: black;
		  padding: 12px 16px;
		  text-decoration: none;
		  display: block;

			
		}
		/* Change color of dropdown links on hover */
		.dropdown-menu a:hover {background-color: #ddd;
		
					
		max-height: 250px;
		  overflow-x: hidden;
		  overflow-y: auto;
		}

		.dropdown-scrollbar
		{
			height: 300px;
			overflow-x: hidden;
			overflow-y: scroll;
		}
		.dropdown-filter {
			height:60px
		}
	
	</style>
	
	
 <style type="text/css">
  .highcharts-data-table table {
    border-collapse: collapse;
    border-spacing: 0;
    background: white;
    min-width: 100%;
    margin-top: 10px;
    font-family: sans-serif;
    font-size: 0.9em;
}
.highcharts-data-table td, .highcharts-data-table th, .highcharts-data-table caption {
    border: 1px solid silver;
    padding: 0.5em;
}
.highcharts-data-table tr:nth-child(even), .highcharts-data-table thead tr {
    background: #f8f8f8;
}
.highcharts-data-table tr:hover {
    background: #eff;
}
.highcharts-data-table caption {
    border-bottom: none;
    font-size: 1.1em;
    font-weight: bold;
}
</style>
<script type="text/javascript">

$(function () {
    $('#dari,#sampai').datetimepicker();
   
});

</script>

<script type="text/javascript">
 $(document).ready(function(){
    $('.datepicker').datepicker();
     $('.jam').datetimepicker({ 
         format: 'yyyy-mm-dd hh:00',
          minView : 1,
         autoClose: true
     });
    $('.bulan').datepicker({
              format: 'yyyy-mm',
                viewMode: "months",
                minViewMode: "months",
                autoClose: true
    });
     $('.tgl').datepicker({
              locale: 'ru' ,
              format: 'yyyy-mm-dd',
              autoClose: true
    });

     $('.tahun').datepicker({
              format: "yyyy ",
                viewMode: "years",
                minViewMode: "years",
                 autoClose: true
    });
 });
</script>


</head>
<body>


<!--Header-part-->
<div id="header">
  <h1><a href="#">Bendungan Beringin Sila</a></h1>
</div>
<!--close-Header-part--> 



<!--top-Header-menu-->
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
 <!--   <li class="" ><a title="" href="#"><i class="icon icon-user"></i> <span class="text">Profile</span></a></li>
    <li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    -->
  <!--  <li class=""><?php echo anchor('login/logout','<i class="icon icon-off"></i> <span class="text">Logout</span>'); ?></li>-->
  </ul>
</div>

<!--close-top-Header-menu-->
<!-- Sidebar -->
<?php $this->load->view('template_admin/sidebar_back'); ?>
<!-- end sidebar -->

<!-- Konten-->
<?php $this->load->view($konten); ?>
<!-- end Konten-->


<div class="row-fluid">
  <div id="footer" class="span12"> 
  <div class="copywrite-text d-flex align-items-center justify-content-center">
      <table style="margin-left:auto; 
  margin-right:auto;">
        <tr>
			  <td style="padding:20px"><img src="<?php echo base_url()?>image/kontraktorbener1.png" width="100px"/></td>
			  <td style="padding:20px"><img src="<?php echo base_url()?>image/kontraktorbener2.png" width="170px"/></td>
			 <!--   <td style="padding:20px"><img src="<?php echo base_url()?>image/BB.png" width="85px"/></td>
			   <td style="padding:20px"><img src="<?php echo base_url()?>image/Indrakarya.jpg" width="60px"/></td>
          <td style="padding:20px"><img src="<?php echo base_url()?>image/tgu.jpg" width="70px" /></td>-->
			   

          </tr>
      </table>
     
       
        
       
         
        </div>
  &copy; Beacon Engineering 2022. <td><img src="<?php echo base_url()?>image/logo_be.png" width="75px"/></td>
	  <img src="<?php echo base_url()?>image/logostesy.png" width="75px" /> </div>
</div>

<script src="<?php echo base_url()?>template_back/js/bootstrap.min.js"></script> 
<script src="<?php echo base_url()?>template_back/js/bootstrap-colorpicker.js"></script> 
<script src="<?php echo base_url()?>template_back/js/bootstrap-datepicker.js"></script> 

<script src="<?php echo base_url()?>template_back/js/jquery.uniform.js"></script> 
<!--<script src="<?php echo base_url()?>template_back/js/select2.min.js"></script> -->
<script src="<?php echo base_url()?>template_back/js/maruti.js"></script> 
<script src="<?php echo base_url()?>template_back/js/maruti.form_common.js"></script>

<script type="text/javascript">
  // This function is called from the pop-up menus to transfer to
  // a different page. Ignore if the value returned is a null string:
  function goPage (newURL) {

      // if url is empty, skip the menu dividers and reset the menu selection to default
      if (newURL != "") {
      
          // if url is "-", it is this page -- reset the menu:
          if (newURL == "-" ) {
              resetMenu();            
          } 
          // else, send page to designated URL            
          else {  
            document.location.href = newURL;
          }
      }
  }

// resets the menu selection upon entry to this page:
function resetMenu() {
   document.gomenu.selector.selectedIndex = 2;
}
</script>
</body>
</html>
