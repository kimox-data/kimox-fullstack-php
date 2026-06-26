<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/partners/bg/<?php echo $partners_header['partners_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $partner['company_name']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>home">Home</a></li>
                    <li><a href="<?php echo base_url();?>partners">partners</a></li>
                    <li><?php echo $partner['company_name']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- partnerS
================================================== -->
<section class="about-style02">
    <div class="container-fluid p-lg-0">
        <div class="row align-items-center mt-n2-9">
            <div class="col-lg-6 mt-2-9">
                <div>
                    <img src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $partner['company_logo']; ?>" style="width: 100%; border-radius: 0 40% 0 20%;" alt="...">
                </div>
            </div>
            <div class="col-lg-6 mt-2-9">
                <div class="about-us-heading">
                    <div class="tittle-style mb-4 mb-lg-3 mb-xl-4">
                        <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-xl-2 font-weight-700"><?php echo "partner"; ?></span>
                        <h2 class="mb-0 display-5 font-weight-800"><?php echo $partner['company_name']; ?></h2>
                    </div>
                    <div align="justify">
                    <p><?php echo $partner['company_description']; ?></p>
                    </div>
                    <!-- <p><?php echo $partner['about_sub_description']; ?></p> -->
                </div>
                        <!-- <?php //if($partner['partner_contacts'] == 1): ?>
                        <div class="ps-lg-5 mb-4">
                            <div class="mb-2">
                                <span class="text-dark display-28 display-lg-26 me-lg-2-3 font-weight-800">Amployer Address: <br></span>
                                <small class="display-29 display-lg-30"><?php echo $partner['partner_address']; ?></small>
                            </div>
                            <div class="mb-2">
                                <span class="text-dark display-28 display-lg-26 me-lg-3 font-weight-800">partner Email:</span>
                                <span class="display-29 display-lg-30"><a href="mailto:<?php echo $partner['partner_email']; ?>"><?php echo $partner['partner_email']; ?></a></span>
                            </div>
                            <div class="mb-2">
                                <span class="text-dark display-28 display-lg-26 me-lg-3 font-weight-800">partner Phone:</span>
                                <span class="display-29 display-lg-30"><a href="tel:<?php echo $partner['partner_phone']; ?>"><?php echo $partner['partner_phone']; ?></a></span>
                            </div>
                            <div>
                                <span class="text-dark display-28 display-lg-26 me-lg-3 font-weight-800">Category:</span>
                                <span class="display-29 display-lg-30"><?php echo "partner"; ?></span>
                            </div>
                        </div>
                        <?php // endif; ?> -->
                        <!-- <ul class="ps-lg-5 list-unstyled mb-0">
                            <li class="d-inline-block me-3"><a href="#!" class="text-dark"><i class="ti-facebook"></i></a></li>
                            <li class="d-inline-block me-3"><a href="#!" class="text-dark"><i class="ti-twitter-alt"></i></a></li>
                            <li class="d-inline-block me-3"><a href="#!" class="text-dark"><i class="ti-instagram"></i></a></li>
                            <li class="d-inline-block me-3"><a href="#!" class="text-dark"><i class="ti-linkedin"></i></a></li>
                            <li class="d-inline-block"><a href="#!" class="text-dark"><i class="ti-dribbble"></i></a></li>
                        </ul> -->
                    </div>
        </div>
    </div>
    <section>
    <div class="container">
        <div class="mb-lg-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700 wow fadeIn" data-wow-delay="200ms"><?php echo $partners_header['top_title']; ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $partners_header['partners_main_title']; ?></h2>
        </div>  
        <div class="owl-carousel owl-theme clients-carousel text-center">
            <?php foreach($partners as $partner): ?>
                <div><img src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $partner->company_logo; ?>" alt="..."></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</section>


