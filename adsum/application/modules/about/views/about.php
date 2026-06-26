<style>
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

.my-anim-bottom {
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


</style>

<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/about/bg/<?php echo $about_data['about_us_header_image'];?>">
    <div class="container">

        <div class="row">
            <div class="col-md-12 my-anim-right">
                <h1><?= $title; ?></h1>
                <ul class="ps-0">
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><a href="#!"><?= $title; ?></a></li>
                </ul>
            </div>
        </div>

    </div>
</section>





<!-- ABOUT
================================================== -->
<section>
    <div class="container">

        <div class="row align-items-center">
            <div class="col-lg-6 ps-lg-4 ps-xl-7">
                <div class="content-box">
                    <div class="main-title title-left my-anim-bottom"><?= $title; ?><span class="line-left"></span></div>
                    <h2 class="w-lg-90 mb-1-6 mb-lg-1-9 my-anim-left"><?php echo $about_data['about_us_header'];?></h2>
                    <p class="mb-1-9 mb-lg-6 my-anim-bottom"><?php echo $about_data['about_us_description'];?></p>
                    <div class="row border-md-bottom clearfix pb-md-5 mb-5 mb-md-7">
                        <div class="tab-style1 horizontaltab my-anim-bottom">
                            <ul class="resp-tabs-list hor_1 my-anim-bottom">
                                <li><?php echo $about_data['about_us_switch_1_text'];?></li>
                                <li><?php echo $about_data['about_us_switch_2_text'];?></li>
                            </ul>
                            <div class="resp-tabs-container hor_1 my-anim-left">
                                <div>
                                    <?php echo $about_data['about_us_message_1'];?>
                                </div>
                                <div>
                                    <?php echo $about_data['about_us_message_2'];?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-sm-flex justify-content-sm-between align-items-center">
                        <div class="media mb-5 mb-sm-0 my-anim-bottom">
                            <div class="rounded-circle p-2 border my-anim-left"><img src="<?php echo base_url();?>assets/img/about/founder/<?php echo $about_data['about_us_founder_image'];?>" class="rounded-circle" width="70px" alt="..."></div>
                            <div class="media-body ps-3">
                                <h3 class="mb-0 my-anim-left"><?php echo $about_data['about_us_founder_name'];?></h3>
                                <p class="mb-0 my-anim-left"><?php echo $about_data['about_us_founder_rol'];?></p>
                            </div>
                        </div>
                        <!-- <a href="<?php //echo $about_data['about_us_button_url'];?>" class="butn"><?php //echo $about_data['about_us_button_text'];?></a> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img position-relative">
                    <div class="image-box">
                        <div class="image-1 my-anim-bottom"><img src="<?php echo base_url();?>assets/img/about/<?php echo $about_data['about_us_main_image'];?>" class="rounded" alt="..."></div>
                        <div class="image-2 my-anim-right"><img src="<?php echo base_url();?>assets/img/about/<?php echo $about_data['about_us_sub_image'];?>" class="rounded" alt="..." width="400px"></div>
                    </div>
                    <div class="about-box my-anim-bottom my-shake">
                        <h3 class="h1 text-white"><?php echo $about_data['about_us_years_of_experience_number'];?></h3>
                        <p class="mb-0 text-white"><?php echo $about_data['about_us_years_of_experience_text'];?></p>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section>

<!-- CALL A ACTION
================================================== -->
<section class="bg-img cover-background" data-overlay-dark="7" data-background="<?php echo base_url();?>assets/img/about/video/<?php echo $about_data['about_us_video_bg'];?>">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-md-10 col-xl-7">
                <a class="popup-social-video video_btn mb-4 mb-lg-6 my-anim-bottom" href="<?php echo base_url();?>assets/img/about/video/<?php echo $about_data['about_us_video'];?>"><i class="fas fa-play"></i></a>
                <h2 class="display-lg-6 text-white mb-0 font-weight-600 my-anim-right"><?php echo $about_data['about_us_video_header'];?></h2>
            </div>
        </div>
    </div>
</section>


        <!-- MISSION & VISION
        ================================================== -->
        <section class="bg-light">
            <div class="container">
                <div class="row align-items-end mb-2-3 mb-lg-6 my-anim-bottom">
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <div class="main-title title-left my-anim-left"><?php echo $about_data['vission_title'];?>
                            <span class="line-left"></span>

                        </div>
                        <h2 class="w-90 text-lg-start mb-0 my-anim-left"><?php echo $about_data['vission_header'];?></h2>
                    </div>
                    <div class="col-lg-7">
                        <p class="mb-0 my-anim-right"><?php echo $about_data['vission_description'];?></p>
                    </div>
                </div>
                <div class="row my-anim-bottom">
                    <div class="resp-vtabs verticaltab">
                        <ul class="resp-tabs-list hor_1 my-anim-left">
                            <?php $count = 1; ?>
                            <?php foreach($vission_and_mission as $mission): ?>
                            <li class="tab<?php echo $count++;?>">
                                <h3 class="h5"><?php echo $mission->vission_title; ?></h3>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="resp-tabs-container hor_1 my-anim-right">
                            <?php foreach($vission_and_mission as $vission): ?>
                                <div class="tab">
                                    <div class="col-sm-12 col-xl-12 mb-4 items business-loan other">
                                        <div class="portfolio-box position-relative overflow-hidden">
                                            <div>
                                                <img src="<?php echo base_url();?>assets/img/about/vission/<?php echo $vission->vission_image; ?>" alt="..." class="rounded">
                                            </div>
                                            <div class="portfolio-content">
                                                <span class="mb-0 text-white d-none d-md-block"><?php echo $vission->vission_description; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <?php 
            // $catch = array(
            //     ['count' => 1, 'catch' => 'first'],['count' => 2, 'catch' => 'second'],['count' => 3, 'catch' => 'third'],['count' => 4, 'catch' => 'fourth'],
            // ); 
        ?>