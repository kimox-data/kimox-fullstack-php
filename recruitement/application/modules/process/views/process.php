        <!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/process/bg/<?php echo $process_header['header_bg']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1><?php echo $process_header['header_title']; ?></h1>
                        <ul>
                            <li><a href="index-2.html">Home</a></li>
                            <li><?php echo $process_header['header_title']; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>


        <!-- PROCESS
        ================================================== -->
        <section>
            <div class="container">
                <div class="mb-lg-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700 wow fadeIn" data-wow-delay="200ms"><?php echo $process_header['process_top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php echo $process_header['process_main_title']; ?></h2>
                    <p>
                        <span><?php echo $process_header['process_description']; ?></span>
                    </p>
                </div>  
                <div class="owl-carousel owl-theme history-carousel wow fadeIn" data-wow-delay="400ms">

                <?php $count = 1; foreach($process as $data): ?>
                    <div class="history-timeline">
                        <div class="timeline-flag"></div>
                        <div class="me-md-4 me-xl-5">
                            <span class="history-year"> Step <?php echo $count++; ?></span>
                            <p>&nbsp<img src="<?php //echo base_url(); ?>assets/img/process/<?php //echo $data->process_bg_image;?>" class="mb-4" alt="..."></p>
                            <h3 class="h4"><?php echo $data->process_title; ?></h3>
                            <p class="mb-0"><?php echo $data->process_description; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                </div>
            </div>
        </section>