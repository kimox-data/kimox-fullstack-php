        <!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/services/bg/<?php echo $services_header['header_bg']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1><?php echo $services_header['header_title']; ?></h1>
                        <ul>
                            <li><a href="index-2.html">Home</a></li>
                            <li><?php echo $services_header['header_title']; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE DETAILS
        ================================================== -->
        <section>
            <div class="container">
                <div class="mb-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $services_header['services_top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php echo $services_header['services_main_title']; ?></h2>
                </div>
                <div class="row g-lg-5">
                <?php foreach($services as $service): ?>
                    <div class="col-lg-4 order-2 order-lg-1">
                        <div class="sidebar">
                            <div class="bg-img cover-background dark-overlay p-1-9 p-xl-5" data-overlay-dark="7" data-background="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image; ?>">
                                <div class="position-relative z-index-9">
                                    <h3 class="text-white h2"><?php echo $service->service_title; ?></h3>
                                    <p class="text-white w-lg-80 mb-1-9">
                                        <?php echo word_limiter($service->service_description, 10); ?>
                                    </p>
                                    <div>
                                        <a href="<?php echo base_url();?>services/view/<?php echo $service->service_id; ?>" class="butn-style1 sm">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                </div>
            </div>
        </section>
        