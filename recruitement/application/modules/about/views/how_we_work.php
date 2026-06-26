        <!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/about/bg/<?php echo $work_header['how_we_work_bg_image']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1> <?php echo $work_header['how_we_work_title']; ?> </h1>
                        <ul>
                            <li><a href="index-2.html">Home</a></li>
                            <li><?php echo $work_header['how_we_work_title']; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- HISTORY
        ================================================== -->
        <section>
            <div class="container">
                <div class="mb-lg-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700 wow fadeIn" data-wow-delay="200ms"><?php echo $moments_header['top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php echo $moments_header['main_title']; ?></h2>
                </div>  
                <div class="owl-carousel owl-theme history-carousel wow fadeIn" data-wow-delay="400ms">

                    <?php foreach($moments as $moment): ?>
                    <div class="history-timeline">
                        <div class="timeline-flag"></div>
                        <div class="me-md-4 me-xl-5">
                            <span class="history-year"><?php echo $moment->date_of_moment; ?></span>
                            <img src="<?php echo base_url();?>assets/img/about/moments_of_joy/<?php echo $moment->moment_image; ?>" class="mb-4" alt="...">
                            <h3 class="h4"><?php echo $moment->moment_title; ?></h3>
                            <p class="mb-0"><?php echo $moment->moment_description; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </section>


        <!-- HISTORY
        ================================================== -->
        <section class="pt-0">
            <div class="container">
                <div class="mb-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $history_header['top_header']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php echo $history_header['main_header']; ?></h2>
                </div>
                <div class="row">
                    <div class="horizontaltab tab-style1">
                        <ul class="resp-tabs-list hor_1 text-center">
                            <?php foreach($history_data as $history): ?>
                                <?php $year = explode('-', $history->date_of_event); ?>
                                <li style="padding: 0px;"> <small><?php echo $year[0]; //.'-'.$year[1]; ?></small></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="resp-tabs-container hor_1 p-0">

                            <?php $counter = 0; ?>
                            <?php $counter++; foreach($history_data as $data): ?>
                                <?php if($counter % 2 == 0){ ?>
                                    <div>
                                        <div class="row align-items-center">
                                            <div class="col-lg-6 order-lg-1 order-2">
                                                <div class="pe-0 pe-lg-3 pe-xl-4">
                                                    <div class="mb-1-6 mb-xl-2-6">
                                                    <h3 class="display-16 display-sm-13 display-md-10 display-lg-8 display-xl-4 font-weight-800 mb-4 w-xl-90 w-xxl-80 cd-headline clip"><?php echo $data->history_title; ?>
                                                        <br><span class="cd-words-wrapper fw-normal pt-0 text-secondary mb-0 d-block d-lg-inline-block">
                                                            <b class="is-visible font-weight-800 text-center text-primary"><?php echo $data->date_of_event; ?></b>
                                                            <b class="is-hidden font-weight-800 text-center text-primary"><?php echo $data->date_of_event; echo $counter; ?></b>
                                                        </span>
                                                    </h3>
                                                        <!-- <h3 class="mb-0 display-6 font-weight-800"><?php //echo $data->history_title; ?></h3> -->
                                                    </div>
                                                    <p>
                                                    <?php echo $data->history_description; ?>
                                                    </p>
                                                    <!-- <a href="#!" class="butn-style1 mb-3 mb-md-0">Read More</a> -->
                                                </div>
                                            </div>
                                            <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                                                <div class="">
                                                    <img src="<?php echo base_url()?>assets/img/about/history/<?php echo $data->history_image; ?>" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php }else{ ?>
                                    <div>
                                        <div class="row align-items-center">
                                            <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                                                <div class="">
                                                    <img src="<?php echo base_url()?>assets/img/about/history/<?php echo $data->history_image; ?>" alt="...">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 order-lg-1 order-2">
                                                <div class="pe-0 pe-lg-3 pe-xl-4">
                                                    <div class="mb-1-6 mb-xl-2-6">
                                                    <h3 class="display-16 display-sm-13 display-md-10 display-lg-8 display-xl-4 font-weight-800 mb-4 w-xl-90 w-xxl-80 cd-headline clip"><?php echo $data->history_title; ?>
                                                        <br><span class="cd-words-wrapper fw-normal pt-0 text-secondary mb-0 d-block d-lg-inline-block">
                                                            <b class="is-visible font-weight-800 text-center text-primary"><?php echo $data->date_of_event; ?></b>
                                                            <b class="is-hidden font-weight-800 text-center text-primary"><?php echo $data->date_of_event; ?></b>
                                                        </span>
                                                    </h3>
                                                        <!-- <h3 class="mb-0 display-6 font-weight-800"><?php //echo $data->history_title; ?></h3> -->
                                                    </div>
                                                    <p>
                                                    <?php echo $data->history_description; ?>
                                                    </p>
                                                    <!-- <a href="#!" class="butn-style1 mb-3 mb-md-0">Read More</a> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php endforeach; ?>


                        </div>
                    </div>
                </div>
            </div>
            <div class="d-inline-block p-2 rounded-circle bg-secondary opacity2 position-absolute z-index-1 bottom-10 left-10 ani-top-bottom"></div>
        </section>


        <!-- VIDEO
        ================================================== -->
        <section class="w-lg-90 mx-auto p-0 overflow-visible">
            <div class="container-fluid">
                <div class="position-relative counter-style1">
                    <img src="<?php echo base_url();?>assets/img/about/bg/<?php echo $work_header['how_we_work_counter_bg_image']; ?>" alt="..." class="wow fadeIn" data-wow-delay="200ms">
                    <div class="bg-img p-1-6 p-sm-2-3 bg-white w-md-95 w-lg-80 w-xl-70 count-block" data-overlay-light="9" data-background="<?php echo base_url();?>assets/img/about/bg/<?php echo $work_header['how_we_work_bg_image']; ?>">
                        <div class="row text-center mt-n1-9 position-relative z-index-1">
                            <div class="col-6 col-md-3 mt-1-9 wow fadeIn" data-wow-delay="400ms">
                                <div>
                                    <h3 class="display-16 display-sm-12 display-lg-10 text-primary"><span class="countup"><?php echo $work_header['placements_number']; ?></span>+</h3>
                                    <span class="fw-bold text-uppercase text-dark"><?php echo $work_header['placements_text']; ?></span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mt-1-9 wow fadeIn" data-wow-delay="600ms">
                                <div>
                                    <h3 class="display-16 display-sm-12 display-lg-10 text-primary"><span class="countup"><?php echo $work_header['partners_number']; ?></span>+</h3>
                                    <span class="fw-bold text-uppercase text-dark"><?php echo $work_header['partners_text']; ?></span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mt-1-9 wow fadeIn" data-wow-delay="800ms">
                                <div>
                                    <h3 class="display-16 display-sm-12 display-lg-10 text-primary"><span class="countup"><?php echo $work_header['jobs_number']; ?></span>+</h3>
                                    <span class="fw-bold text-uppercase text-dark"><?php echo $work_header['jobs_text']; ?></span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mt-1-9 wow fadeIn" data-wow-delay="1000ms">
                                <div>
                                    <h3 class="display-16 display-sm-12 display-lg-10 text-primary"><span class="countup"><?php echo $work_header['destinations_number']; ?></span>+</h3>
                                    <span class="fw-bold text-uppercase text-dark"><?php echo $work_header['destinations_text']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRICING
        ================================================== -->
        <section class="bg-ligh t pt-24 pricing-stlye1">
            <div class="container">
                <!-- <div class="mb-lg-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700 wow fadeIn" data-wow-delay="200ms"><?php echo $pricing_header['top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800"><?php echo $pricing_header['main_title']; ?></h2>
                </div>
                <div class="row g-xl-5 mt-n2-9 owl-carousel owl-theme history-carousel wow">
                    <div class="col-md-6 col-lg-11 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <h4 class="mb-3">Basic</h4>
                                <h3 class="display-5 display-lg-5 font-weight-700 mb-2">$89.99</h3>
                                <span class="display-28">Per Month</span>
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <li class="font-weight-500 display-28 mb-2">Additional team</li>
                                <li class="font-weight-500 display-28 mb-2">PreBuilt websites</li>
                                <li class="font-weight-500 display-28 text-decoration-line-through mb-2">Advanced options</li>
                                <li class="font-weight-500 display-28 text-decoration-line-through">Exclusive support</li>
                            </ul>
                            <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-11 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <h4 class="mb-3">Standard</h4>
                                <h3 class="display-5 display-lg-5 font-weight-700 mb-2">$129.99</h3>
                                <span class="display-28">Per Month</span>
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <li class="font-weight-500 display-28 mb-2">Additional team</li>
                                <li class="font-weight-500 display-28 mb-2">PreBuilt websites</li>
                                <li class="font-weight-500 display-28 mb-2">Advanced options</li>
                                <li class="font-weight-500 display-28 text-decoration-line-through">Exclusive support</li>
                            </ul>
                            <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-11 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <h4 class="mb-3">Advanced</h4>
                                <h3 class="display-5 display-lg-5 font-weight-700 mb-2">$149.99</h3>
                                <span class="display-28">Per Month</span>
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <li class="font-weight-500 display-28 mb-2">Additional team</li>
                                <li class="font-weight-500 display-28 mb-2">PreBuilt websites</li>
                                <li class="font-weight-500 display-28 mb-2">Advanced options</li>
                                <li class="font-weight-500 display-28">Exclusive support</li>
                            </ul>
                            <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </section>