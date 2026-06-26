        <!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/places/bg/<?php echo $places_header['header_bg']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1><?php echo $places_header['main_header']; ?></h1>
                        <ul>
                            <li><a href="index-2.html">Home</a></li>
                            <li><?php echo $places_header['main_header']; ?></li>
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
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $places_header['sub_header']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php //echo $places_header['services_main_title']; ?></h2>
                </div>
                <div class="row g-lg-5">
                <?php foreach($places as $place): ?>

                    <div class="col-lg-12 order-6 order-lg-1">
                        <div class="sidebar">
                            <center>
                            <div class="bg-img cover-background dark-overlay p-1-9 p-xl-5" data-overlay-dark="7" data-background="<?php echo base_url();?>assets/img/places/<?php echo $place->place_image; ?>">
                                <div class="position-relative z-index-9">
                                    <h3 class="text-white h2"><?php echo $place->place_title; ?><hr></h3>
                                    <p class="text-white w-lg-80 mb-1-9"><?php echo $place->place_description; ?></p>
                                    <div>
                                        <a href="#!" class="butn-style1 sm"><?php echo $place->place_button_text; ?></a>
                                    </div>
                                </div>
                            </div>
                            </center>
                        </div>
                    </div>
                    
                <?php endforeach; ?>

                </div>
            </div>
        </section>
        