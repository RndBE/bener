<!DOCTYPE html>
<html lang="en">
    
<head>
        <title>Login</title><meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/bootstrap.min.css" />
		<link rel="stylesheet" href="<?php echo base_url()?>template_back/css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="<?php echo base_url()?>template_back/css/maruti-login.css" />
<link rel="icon" href="https://seeklogo.com/images/D/Departemen_Pekerjaan_Umum-logo-7E29323DFE-seeklogo.com.png" type="image/x-icon" />
        <script src="<?php echo base_url()?>template_back/js/jquery.min.js"></script>  
    </head>
    <body>
        <div id="loginbox">            
            
   <?php echo form_open('login/validasi_login','id="loginform" class="form-vertical"') ?>

			<!--<div class="control-group normal_text"> <h3><img src="<?php echo base_url()?>image/logo_bintangbano.png" alt="Logo" /></h3></div>-->
			
			<div class="control-group normal_text"> <h3><img src="<?php echo base_url()?>image/bener-gede.png" alt="Logo" /></h3></div>
			
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on"><i class="icon-user"></i></span><input type="text" name='username' value="<?php echo set_value('username')?>" placeholder="Username" />
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on"><i class="icon-lock"></i></span>
                            <input type="password" id="typepass" name="password"  placeholder="Password" value="<?php echo set_value('password')?>"/>
                        </div>
                        
                    </div>
                </div>
                
                <div class="form-actions">
                   <input type="checkbox" onclick="show()" /> Tampilkan Password
                    <span class="pull-right"><input type="submit" class="btn btn-success" value="Login" /></span>
                </div>
           <?php echo form_close();?>
                
                <?php echo form_error('username');?>
                <?php echo form_error('password');?>
                <?php echo $this->session->flashdata('message');?>
        </div>
        
        
        <script type="text/javascript">
            function show() {
                var temp = document.getElementById("typepass");
                if (temp.type === "password") {
                    temp.type = "text";
                }
                else {
                    temp.type = "password";
                }
            }
        </script>
    </body>

</html>
