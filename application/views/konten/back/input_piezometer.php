<div id="content">
  <div id="content-header">
    <div id="breadcrumb"><a href="#"><i class="icon-home"></i> Home</a> <a href="#" class="current"><?php echo ucwords($this->uri->segment(1)); ?></a></div>
  </div>


  <div class="container-fluid">
       
<!----------  ------>
 <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-file"></i> </span>
            <h5>Input Data Piezometer</h5>
          </div>
          <div class="widget-content nopadding">
             <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success') == TRUE): ?>
                <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
            <?php endif; ?>
             
                
               <div class="widget-content nopadding">
           <?php 
            $this->load->helper('sensor');
            $sensor=sensorpiezometer();
            

           echo form_open('inputmanual/inputpiezometer','class="form-horizontal"');?>
             <div class="control-group">
                <label class="control-label">Waktu :</label>
                <div class="controls">
                <input type="input" name="waktu" id="jam" class="jam"  autocomplete="off" />
                </div>
              </div>

               <div class="control-group">
                <label class="control-label">Sensor :</label>
                <div class="controls">
                  <?php
                  echo form_dropdown('id_sensor',$sensor,'','class="span11" ');
                  ?>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">B Unit :</label>
                <div class="controls">
                  <input type="text" class="span11" name="bunit" placeholder="B Unit" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Temperature :</label>
                <div class="controls">
                  <input type="text" class="span11" name="temp" placeholder="Temperature" />
                </div>
              </div>
             
              <div class="form-actions">
                <button type="submit" class="btn btn-success">Save</button>
              </div>
           
                <?php echo form_close()?> 
          </div>
        </div>
      </div>
       
    </div>

  </div>
</div>