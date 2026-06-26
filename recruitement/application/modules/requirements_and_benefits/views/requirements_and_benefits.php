<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/requirements/bg/<?php echo $requrements_header['header_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $requrements_header['main_title']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $requrements_header['main_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>


        <section class="bg-light pricing-stlye1">
            <div class="container">
                <div class="mb-2-3 mb-lg-2-6 text-center">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $requrements_header['main_title']; ?></span>
                    <!-- <h2 class="mb-0 display-5 font-weight-800">Our Pricing Table</h2> -->
                </div>
                <div class="row g-xl-5 mt-n2-9">
                    <div class="col-md-6 col-lg-6 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <!-- <h4 class="mb-3">Basic</h4> -->
                                <h3 class="display-6 font-weight-700 mb-2"><?php echo $requrements_header['requirements_title']; ?></h3>
                                <!-- <span class="display-28">Per Month</span> -->
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <?php foreach($requirements as $reqire): ?>
                                    <li class="font-weight-500 display-28 mb-2"><span class="text text-primary" style="font-size: 30px;">✓ </span><?php echo $reqire->requirement; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <!-- <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div> -->
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <!-- <h4 class="mb-3">Standard</h4> -->
                                <h3 class="display-6 font-weight-700 mb-2"><?php echo $requrements_header['benefits_title']; ?></h3>
                                <!-- <span class="display-28">Per Month</span> -->
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <?php foreach($benefits as $benefit): ?>
                                    <li class="font-weight-500 display-28 mb-2"><span class="text text-primary" style="font-size: 30px;">✓ </span><?php echo $benefit->benefit; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <!-- <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div> -->
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6 mt-2-9">
                        <div class="pricing-block">
                            <div class="price-plan text-center border-bottom">
                                <!-- <h4 class="mb-3">Advanced</h4> -->
                                <h3 class="display-6 font-weight-700 mb-2"><?php echo $requrements_header['offers_title']; ?></h3>
                                <!-- <span class="display-28">Per Month</span> -->
                            </div>
                            <ul class="list-style7 list-unstyled mb-1-6 mb-xl-2-3">
                                <?php foreach($offers as $offer): ?>
                                    <li class="font-weight-500 display-28 mb-2"><span class="text text-primary" style="font-size: 30px;">✓ </span><?php echo $offer->offer; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <!-- <div>
                                <a href="contact.html" class="butn-style1 w-100"><span>Select Plan</span></a>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>