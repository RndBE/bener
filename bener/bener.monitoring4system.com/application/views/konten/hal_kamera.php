    <section class="about-content-wrapper section-padding-100">
        <div class="container">

            <div class="row" >
                <?php
                 foreach ($kamera->result() as $row) {
                
                    ?>
                                 <div class="col-12 col-md-6 col-xl-4">
                                     <div class="single-featured-property mb-50">
                                   <span><?php echo $row->lokasi;?></span>
                                   <hr/>
                                            <?php 
                                            echo $row->url;
                                            ?>
                                           
                                </div>
                               </div>
                                
                <?php  } ?>
                   
            </div>
        </div>
    </section>