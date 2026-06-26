<!-- BANNER
================================================== -->
<section class="p-0 bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="8" data-background="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_background_image']; ?>">
    <div class="container">
        <div class="row align-items-center justify-content-center min-vh-100 text-left pt-6 pt-md-0">
            <div class="col-lg-9 mb-1-9 mb-lg-0 pt-6 pb-12 py-sm-6">
            <span class="text-primary text-uppercase small letter-spacing-4 d-block mb-3 font-weight-600 anim"><?php echo $home_header['home_top_header']; ?></span>
                <h1 class="display-16 display-sm-13 display-md-10 display-lg-8 display-xl-4 font-weight-800 mb-4 w-xl-90 w-xxl-80 cd-headline clip text-white"><?php echo $home_header['home_main_header']; ?>
                    <!-- <br><span class="cd-words-wrapper fw-normal pt-0 text-secondary mb-0 d-block d-lg-inline-block">
                        <b class="is-visible font-weight-800 text-center text-primary"><?php echo $home_header['home_featured_header_1']; ?></b>
                        <b class="is-hidden font-weight-800 text-center text-primary"><?php echo $home_header['home_featured_header_2']; ?></b>
                    </span> -->
                </h1>
                <a href="<?php echo base_url();?><?php echo $home_header['home_button_url']; ?>" class="butn-style1 text-white"><span><?php echo $home_header['home_button_text']; ?></span></a>
            </div>
        </div>
    </div>
    <div class="bg-primary p-14 p-lg-20 p-xxl-24 d-inline-block rounded-circle position-absolute left-n10 left-lg-n15 left-xl-n10 bottom-n15 ani-top-bottom z-index-1 d-none d-md-block my-shake"></div>
</section>  

        <style>
            .card-background {
                background-size: cover;
                background-position: center;
                height: 200px; /* Set the height of the card */
                border-radius: 10px; /* Optional: Add border-radius for rounded corners */
            }

            .card-body {
                background-color: rgba(0, 0, 0, 0.5); /* Optional: Add a semi-transparent background color for better contrast with the text */
                border-radius: 4px; /* Optional: Add border-radius for rounded corners */
            }

            .title {
                color: #fff; /* Optional: Set the color of the title text */
            }

        </style>
        <!-- JOBS
        ================================================== -->
        <section class="position-relative z-index-9">
            <div class="container">
                <div class="mb-2-3 mb-lg-2-6 text-center position-relative z-index-9">
                    <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $blogs_header['blogs_top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800 display-16 cd-headline clip"><?php echo $blogs_header['blogs_main_title']; ?> 
                        <span class="cd-words-wrapper fw-normal pt-0 text-secondary mb-0 text-center">
                            <b class="is-visible font-weight-800 text-primary"><?php echo $blogs_header['blogs_top_featured_header_1']; ?> </b>
                            <b class="is-hidden font-weight-800 text-primary"><?php echo $blogs_header['blogs_top_featured_header_2']; ?> </b>
                        </span>
                    </h2>
                </div>
                <div class="service-carousel owl-carousel owl-theme gx-xxl-5 mt-n10">

                    <?php foreach($blogs as $blog): ?>
                        <div class="mt-10">
                            <div class="card-style02">
                                <div class="card-background" style="background-image: url('<?php echo base_url();?>assets/img/blogs/<?php echo $blog->blog_image; ?>');">
                                    <div class="card-body p-0">
                                        <div class="position-relative main-title overflow-hidden">
                                            <h3 class="title"><a href="#!"><?php echo $blog->blog_title; ?></a></h3>
                                        </div>
                                        <p class="text-white opacity7 mb-0"><?php echo word_limiter($blog->blog_description, 6); ?></p>
                                        <div class="card-btn-part">
                                            <a class="card-butn" href="#!">More Details <i class="ti-arrow-right align-middle ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </section>

        <section class="p-0">
            <div class="container">
                <div class="row align-items-center gx-xl-5">
                    <div class="col-lg-7 order-2 order-lg-1">
                        <div class="pe-xl-7">
                            <div class="mb-2-3 mb-lg-2-6">
                                <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $about['about_top_title']; ?></span>
                                <h2 class="mb-0 display-5 font-weight-800"><?php echo $about['about_main_title']; ?></h2>
                            </div>
                            <p class="mb-4"><?php echo $about['about_main_description']; ?></p>
                            <a class="butn-style1" href="<?php echo base_url();?><?php echo $about['about_button_url']; ?>"><?php echo $about['about_button_text']; ?></a>
                        </div>
                    </div>

                    <div class="col-lg-5 order-1 order-lg-2 mb-1-9 mb-lg-0">
                        <div>
                            <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['image']; ?>" alt="...">
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- FEATURE
        ================================================== -->
        <section class="bg-light">
            <div class="container">
                <div class="row mt-n2-9">
                    <div class="col-lg-5 col-xl-4 mt-2-9">
                        <div class="pe-xxl-5 position-relative">
                            <div class="mb-lg-2-6">
                                <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $choose_us_header['choose_top_header']; ?></span>
                                <h2 class="mb-0 display-5 font-weight-800"><?php echo $choose_us_header['choose_main_header']; ?></h2>
                            </div>
                            <div id="circle" class="feature-circle d-none d-lg-block fill-white">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="400px" height="400px" viewBox="0 0 300 300" enable-background="new 0 0 300 300" xml:space="preserve" class="left-0 bottom-0">
                                    <defs>
                                        <path id="circlePath" d="M 150, 150 m -60, 0 a 60,60 0 0,1 120,0 a 60,60 0 0,1 -120,0 "></path>
                                    </defs>
                                    <circle cx="150" cy="100" r="75" fill="none"></circle>
                                    <g>
                                        <use xlink:href="#circlePath" fill="none"></use>
                                        <text>
                                            <textPath xlink:href="#circlePath" style="font-size: 16px;"><?php echo $choose_us_header['choose_rolling_text']; ?></textPath>
                                        </text>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>    
                    <div class="col-lg-7 col-xl-8 mt-2-9">
                        <div class="row mt-n5 pt-lg-5">
                            <?php foreach($choose_us as $data): ?>
                            <div class="col-sm-6 mt-5">
                                <div class="pe-xxl-1-9">
                                    <div class="d-inline-block mb-3">
                                        <img src="<?php echo base_url();?>assets/img/choose_us/<?php echo $data->item_image;?>" width="60px" alt="...">
                                    </div>
                                    <h3 class="h4 mb-3"><?php echo $data->item_title;?></h3>
                                    <p class="mb-0"><?php echo $data->item_description;?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                        </div>
                    </div>       
                </div>
            </div>
        </section>

        <!-- CLIENT
        ================================================== -->
        <!-- <section>
            <div class="container">
                <div class="owl-carousel owl-theme clients-carousel text-center">
                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-1.png" alt="..."></div>

                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-2.png" alt="..."></div>

                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-3.png" alt="..."></div>

                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-4.png" alt="..."></div>

                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-5.png" alt="..."></div>

                    <div><img src="<?php echo base_url();?>assets/img/partners/partner-6.png" alt="..."></div>
                </div>
            </div>
        </section> -->

        