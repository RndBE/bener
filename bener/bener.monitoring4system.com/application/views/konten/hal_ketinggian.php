<script src="<?php echo base_url();?>code/highcharts.js"></script>
<script src="<?php echo base_url();?>code/modules/series-label.js"></script>
<script src="<?php echo base_url();?>code/modules/exporting.js"></script>
<script src="<?php echo base_url();?>code/modules/export-data.js"></script>


<!-- ##### About Content Wrapper Start ##### -->


    <section class="about-content-wrapper section-padding-100">
        <div class="container">

            <div class="row" >
                <?php echo join($data_terakhir,' ');?>

            </div>
           

     <div class="row">
                <!-- ##### Tabs ##### -->
                
                <div class="col-12 col-lg-12">
                    <div class="south-tabs-content">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                             <?php echo join($tab,' ');?>
                        </ul>

                        <div class="tab-content mb-100" id="myTabContent">
                            <?php echo form_open('data/sesi_data') ;?>
<!--
<div >
<label Pilih Tanggal</label>
<div class="controls">
<input type="input" name="tgl" id="tgl" class="tgl" placeholder="Tanggal" />
<input type="submit"  value="Tampil"/>
</div></div>
-->

<?php echo form_close();?>
                           <?php echo join($isitab,' ');?>
                        </div>
                    </div>
                </div>
            </div>


     

        </div>
    </section>
    <!-- ##### About Content Wrapper End ##### -->









           