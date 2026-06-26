<style>
.my-anim-right {
    animation-name: slideFromRight;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromRight {
    0% {
        transform: translateX(100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

.my-anim-left {
    animation-name: slideFromLeft;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromLeft {
    0% {
        transform: translateX(-100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}
.my-anim {
    animation-name: slideFromBottom;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromBottom {
    0% {
        transform: translateY(100%);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

/* CSS for animation */
@keyframes shake {
  0% { transform: translateY(-10px); }
  50% { transform: translateY(10px); }
  100% { transform: translateY(-10px); }
}

/* Apply animation to my-shake class */
.my-shake {
  animation: shake 1.5s infinite;
}

#homeSubHeader {
  position: relative;
  animation: slideLeftCenter infinite 5s ease; /* Adjust timing and duration as needed */
}

@keyframes slideLeftCenter {
  0% {
    transform: translateX(-100%);
  }
  70% {
    transform: translateX(0%);
  }
  100% {
    transform: translateX(0%);
  }
}

</style>
<!-- BANNER
================================================== -->
<section class="bg-img cover-background full-screen top-position1 p-0" data-overlay-dark="2" data-background="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_headers['home_main_background'];?>">

    <div class="container d-flex flex-column">
        <div class="row align-items-center min-vh-100">
            <div class="col-md-10 col-lg-7 col-xl-8 mt-5 mt-lg-0 my-anim">
                <h1 class="text-white display-16 display-sm-14 display-md-9 display-lg-7 display-xl-3 lh-1 mb-2-3 text-shadow"><span class="fw-bolder"><?php echo str_replace('Adsum Capital', ' ', $home_headers['home_main_header']); ?> <img src="<?php echo base_url();?>assets/img/logos/adsum-logo-1.png" class="rounded" alt="..." width="200px;" style="margin-top: -30px; padding-right: 20px; padding-top: 20px; padding-bottom: 20px;"></h1>
                <span id="homeSubHeader" class="display-28 letter-spacing-2 d-block mb-1-6 text-primary fw-bold"><?php echo $home_headers['home_sub_header']; ?></span>

                <a href="<?php echo $home_headers['home_button_url']; ?>" class="butn"><?php echo $home_headers['home_button_text']; ?></a>
            </div>
        </div>
    </div>
</section>


<!-- SERVICE
================================================== -->
<section>
    <div class="container">
        <div class="row align-items-end mb-2-3 mb-md-6">
            <div class="col-lg-7">
                <p class="mb-0 my-anim-left"><?php echo $home_headers['home_what_we_offer_description']; ?></p>
            </div>
            <div class="col-lg-5 mb-3 mb-lg-0">
                <div class="main-title title-right my-anim-right"><?php echo $home_headers['home_what_we_offer_title']; ?>
                    <span class="line-right"></span>
                </div>
                <h2 class="w-md-90 text-lg-start mb-0 my-anim-right"><?php echo $home_headers['home_what_we_offer_header']; ?></h2>
            </div>
        </div>
        <div class="row g-lg-5 mt-n1-9 my-anim">
            <?php $number_of_items = array_slice($home_services, 0, 3); ?>
            <?php foreach($number_of_items as $service): ?>
            <div class="col-md-6 col-xl-4 mt-1-9 my-anim">
                <div class="card card-style1">
                    <img src="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image; ?>" class="d-block" alt="...">
                    <div class="service-data">
                        <!-- <div class="lh-1"><i class="ti-credit-card display-20 display-lg-15 text-white"></i></div> -->
                        <h3 class="h5 text-white mb-0 ms-3"><?php echo $service->service_title; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="service-inner">
                            <!-- <div class="lh-1"><i class="ti-credit-card display-15 text-primary"></i></div> -->
                            <h3 class="h5 mb-0 ms-3"><a href="#!" class="text-white"><?php echo $service->service_title; ?></a></h3>
                        </div>
                        <div>
                            <span class="text-white mb-lg-4"><?php echo word_limiter($service->service_description, 2); ?></span><br>
                            <span><a class="butn small primary" href="<?php echo base_url();?>services/view/<?php echo $service->service_id; ?>" style="margin-top: 30px;">Read more</a></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>



        </div>
    </div>
</section>








        <!-- ABOUT US
        ================================================== -->
        <section class="pt-0">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <div class="about-img position-relative">
                            <div class="image-box">
                                <div class="image-1 my-anim-left"><img src="<?php echo base_url();?>assets/img/about/<?php echo $about['about_us_main_image']; ?>" class="rounded" alt="..."></div>
                                <!-- <div class="image-2"><img src="<?php echo base_url();?>assets/img/about/about-2.jpg" class="rounded" alt="..."></div> -->
                            </div>
                            <div class="about-box my-anim my-shake">
                                <h3 class="h1 text-white"><?php echo $about['about_us_years_of_experience_number']; ?></h3>
                                <p class="mb-0 text-white"><?php echo $about['about_us_years_of_experience_text']; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 ps-lg-4 ps-xl-7">
                        <div class="content-box">
                            <div class="main-title title-left my-anim-right"><?php echo $about['about_us_title']; ?><span class="line-left"></span></div>
                            <h2 class="w-lg-90 mb-1-6 mb-lg-1-9 my-anim-right"><?php echo str_replace('sum', '<span class="text text-primary">SUM</span>', $about['about_us_header']); ?></h2>
                            <p class="mb-1-9 mb-lg-6 my-anim-right"><?php echo word_limiter($about['about_us_description'], 60); ?></p>

                            <div class="d-sm-flex justify-content-sm-between align-items-center">
                                <a href="<?php echo base_url();?><?php echo $about['about_us_button_url']; ?>" class="butn my-anim"><?php echo $about['about_us_button_text']; ?></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>



<!-- PROCESS
================================================== -->
<section class="bg-img cover-background" data-overlay-dark="7" data-background="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_headers['home_apply_process_background_image']; ?>">
    <div class="container">
        <div class="row align-items-end mb-7 mb-md-10 position-relative">
            <div class="col-lg-5 mb-3 mb-lg-0">
                <div class="main-title white title-left text-white my-anim-left"><?php echo $home_headers['home_apply_process_title']; ?><span class="line-left"></span></div>
                <h2 class="w-md-90 text-white mb-0 my-anim-left"><?php echo $home_headers['home_apply_process_header']; ?></h2>
            </div>
            <div class="col-lg-7">
                <p class="mb-0 text-white my-anim-right"><?php echo $home_headers['home_apply_process_description']; ?></p>
            </div>
        </div>
        <div class="row mt-n2-9 my-anim">
            <div class="col-sm-6 col-xl-4 mt-2-9">
                <div class="card card-style2">
                    <div class="card-body">
                        <span>1</span>
                        <i class="ti-check-box display-18 text-primary d-block mb-3"></i>
                        <h3 class="h5 mb-4 text-secondary">Personalized Financial Solutions</h3>
                        <p class="mb-4">AdSUM tailors financial solutions to your needs, offering personalized loans, strategic investments, and flexible mortgage options for your unique goals.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4 mt-2-9 my-anim">
                <div class="card card-style2">
                    <div class="card-body">
                        <span>2</span>
                        <i class="ti-check-box display-18 text-primary d-block mb-3"></i>
                        <h3 class="h5 mb-4 text-secondary">Efficient Application Processes</h3>
                        <p class="mb-4">Enjoy streamlined financial transactions with AdSUM. Our efficient application processes for loans and investments save you time and effort.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4 mt-2-9 my-anim">
                <div class="card card-style2">
                    <div class="card-body">
                        <span>3</span>
                        <i class="ti-check-box display-18 text-primary d-block mb-3"></i>
                        <h3 class="h5 mb-4 text-secondary">Expert Guidance and Support</h3>
                        <p class="mb-4">Count on AdSUM's financial experts for guidance and support. Whether you're investing or securing a loan, our professionals help you make informed decisions</p>
                    </div>
                </div>
            </div>
            <!-- <div class="col-sm-6 col-xl-3 mt-2-9">
                <div class="card card-style2">
                    <div class="card-body">
                        <span>4</span>
                        <i class="ti-check-box display-18 text-primary d-block mb-3"></i>
                        <h3 class="h5 mb-4 text-secondary">Client-Centric Approach</h3>
                        <p class="mb-4">Adsum prioritizes your satisfaction with a client-centric approach. We understand your needs, provide transparent solutions, and build lasting partnerships for a positive financial experience</p>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>





<!-- GETTING A LOAN
================================================== -->
<section class="bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="mx-auto text-center">
                    <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_headers['home_quick_notes_image']; ?> " class="rounded my-anim-left" alt="...">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-6 ps-xl-10 w-lg-90">
                    <div class="mb-4">
                        <div class="main-title title-left my-anim-right"><?php echo $home_headers['home_quick_notes_title']; ?><span class="line-left"></span></div>
                        <h2 class="w-90 my-anim-right"><?php echo $home_headers['home_quick_notes_header']; ?></h2>
                    </div>
                    <p class="mb-4 my-anim-right"> <?php echo $home_headers['home_quick_notes_description']; ?> </p>

                    <div id="accordion" class="accordion-style">
                        <div class="card mb-3">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0 my-anim-right">
                                    <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><?php echo $home_headers['home_quick_notes_question_1']; ?></button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show my-anim" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                <div class="card-body position-relative">
                                    <?php echo $home_headers['home_quick_notes_answer_1']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3 my-anim-right">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"><?php echo $home_headers['home_quick_notes_question_2']; ?></button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                <div class="card-body position-relative my-anim">
                                    <?php echo $home_headers['home_quick_notes_answer_2']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card my-anim-right">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"><?php echo $home_headers['home_quick_notes_question_3']; ?></button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                <div class="card-body position-relative my-anim">
                                    <?php echo $home_headers['home_quick_notes_answer_3']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- TESTIMONIALS
================================================== -->
<section>
    <div class="container">
        <div class="row mb-2-3 mb-md-6">
            <div class="col-lg-12">
                <div class="text-center">
                    <div class="main-title my-anim-left"><?php echo $home_headers['home_testimonials_title']; ?>
                        <span class="line-left"></span>
                        <span class="line-right"></span>
                    </div>
                    <h2 class="w-md-80 w-lg-50 mb-0 mx-auto my-anim-right"><?php echo $home_headers['home_testimonials_header']; ?></h2>
                </div>
            </div>
        </div>
        <div class="testimonial-carousel owl-carousel owl-theme">
            <?php foreach($testimonials as $data): ?>
                <?php if($data->is_approved == 1): ?>
                    <div class="px-3 px-lg-5">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <p class="mb-4 mb-lg-5 lead"><?php echo $data->comment; ?></p>
                                <h3 class="h5 text-secondary mb-2"><?php echo $data->client_name; ?></h3>
                                <span class="display-28"><?php //echo $data->client_rol; ?></span>
                            </div>
                            <div class="col-lg-2 order-1 order-lg-2 mb-4 mb-lg-0">
                                <div class="user-img overflow-visible text-lg-end">
                                    <img src="<?php echo base_url();?>assets/img/home/testimonials/<?php echo $data->client_image; ?>" class="rounded-circle" width="40px;" alt="...">
                                    <span class="quote position-relative">
                                        <i class="ti-quote-right text-primary"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach;?>
        </div>
    </div>
</section>





        <!-- BLOG
        ================================================== -->
        <section>
            <div class="container">
                <div class="row align-items-end mb-2-3 mb-md-6">
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <div class="main-title title-left my-anim-left"><?php echo $home_headers['home_blogs_title']; ?><span class="line-left"></span></div>
                        <h2 class="w-90 my-anim-left"><?php echo $home_headers['home_blogs_header']; ?></h2>
                    </div>
                    <div class="col-lg-7">
                        <p class="mb-0 my-anim-right"><?php echo $home_headers['home_blogs_description']; ?></p>
                    </div>
                </div>
                <div class="row g-xl-5 mt-n1-9 my-anim">

                <?php foreach($blogs_data as $data): ?>
                    <?php
                        $get_date = explode('-', $data->blog_date);
                        $get_year = $get_date[0];
                        $get_month = $get_date[1];
                        $get_day = $get_date[2];
                        if($get_month == 1){
                            $month = 'JAN';
                        }elseif($get_month == 2){
                            $month = 'FEB';
                        }elseif($get_month == 3){
                            $month = 'MAR';
                        }elseif($get_month == 4){
                            $month = 'APR';
                        }elseif($get_month == 5){
                            $month = 'MAY';
                        }elseif($get_month == 6){
                            $month = 'JUN';
                        }elseif($get_month == 7){
                            $month = 'JUL';
                        }elseif($get_month == 8){
                            $month = 'AUG';
                        }elseif($get_month == 9){
                            $month = 'SEP';
                        }elseif($get_month == 10){
                            $month = 'OCT';
                        }elseif($get_month == 11){
                            $month = 'NOV';
                        }elseif($get_month == 12){
                            $month = 'DEC';
                        }
                    ?>
                    <div class="col-md-6 col-lg-4 mt-1-9 my-anim">
                        <article class="card card-style4 h-100">
                            <img src="<?php echo base_url(); ?>assets/img/blogs/<?php echo $data->blog_image; ?>" alt="...">
                            <div class="card-body p-1-9">
                                <ul class="list-unstyled mb-3">
                                    <li class="d-inline-block me-3"><a href="#!" class="display-31"><i class="ti-calendar me-1 text-primary"></i><?php echo $get_year." - ".$month." - ".$get_day; ?></a></li>
                                    <!-- <li class="d-inline-block"><a href="#!" class="display-31"><i class="fas fa-comment me-1 text-primary"></i> 03 Comment</a></li> -->
                                </ul>
                                <h3 class="h5 mb-3"><a href="<?php echo base_url();?>blogs/view/<?php echo $data->blog_id; ?>"><?php echo $data->blog_title; ?></a></h3>
                                <p class="mb-0"><?php echo word_limiter($data->blog_description, 14); ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>

                </div>
            </div>
        </section>