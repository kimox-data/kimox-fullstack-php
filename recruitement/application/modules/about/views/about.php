
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/about/bg/<?php echo $about_header['about_header_image']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $about_header['about_header_title']; ?></h1>
                <ul>
                    <li><a href="index-2.html">Home</a></li>
                    <li><?php echo $about_header['about_header_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT US
================================================== -->
<section class="about-style02">
    <div class="container-fluid p-lg-0">
        <div class="row align-items-center mt-n2-9">
            <div class="col-lg-6 mt-2-9">
                <div>
                    <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['image']; ?>" style="width: 100%; border-radius: 0 50% 0 0;" alt="...">
                </div>
            </div>
            <div class="col-lg-6 mt-2-9">
                <div class="about-us-heading">
                    <div class="tittle-style mb-4 mb-lg-3 mb-xl-4">
                        <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-xl-2 font-weight-700"><?php echo $about['about_top_title']; ?></span>
                        <h2 class="mb-0 display-5 font-weight-800"><?php echo $about['about_main_title']; ?></h2>
                    </div>
                        <p><?php echo $about['about_main_description']; ?></p>
                </div>
            </div>
            <div class="col-lg-12 mt-2-9">
                <div class="about-us-heading">
                    <p class="text text-center"><?php echo $about['about_sub_description']; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HISTORY
================================================== -->
<section class="pt-0">
    <div class="container">
        <div class="mb-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $vision_and_mission['vision_top_header'] ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $vision_and_mission['vision_main_header'] ?></h2>
        </div>
        <div class="row">
            <div class="horizontaltab tab-style1">
                <ul class="resp-tabs-list hor_1 text-center">
                    <li><?php echo $vision_and_mission['vision_tab_text'] ?></li>
                    <li><?php echo $vision_and_mission['mission_tab_text'] ?></li>
                    <li><?php echo $vision_and_mission['values_tab_text'] ?></li>
                </ul>
                <div class="resp-tabs-container hor_1 p-0">
                    <div>
                        <div class="row align-items-center">

                        <?php
                            
                            $visions = array(
                                $vision['item_1'],
                                $vision['item_2'],
                                $vision['item_3'],
                                $vision['item_4'],
                                $vision['item_5'],
                                $vision['item_6'],
                                $vision['item_7'],
                                $vision['item_8'],
                                $vision['item_9'],
                                $vision['item_10']
                            );
                        
                        ?>
                            <div class="col-lg-6 order-lg-1 order-2">
                                <div class="pe-0 pe-lg-3 pe-xl-4">
                                    <div class="mb-1-6 mb-xl-2-6">
                                        <h3 class="mb-0 display-6 font-weight-800"><?php echo $vision_and_mission['vision_content_header'] ?></h3>
                                    </div>
                                    <ul class="list-style1 mb-1-6 mb-xl-2-6">
                                        <?php //foreach($visions as $data): ?>
                                            <?php //if(!$data == ''){?>
                                            <li><?php //echo $data?></li>
                                            <?php //} ?>
                                        <?php //endforeach; ?>
                                    </ul>
                                    <div>
                                        <?php echo $vision['item_1']; ?>
                                    </div>
                                    <!-- <a href="<?php echo base_url();?><?php //echo $vision['button_url'] ?>" class="butn-style1 mb-3 mb-md-0"><?php //echo $vision['button_text'] ?></a> -->
                                </div>
                            </div>
                            <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                                <div class="">
                                    <img src="<?php echo base_url();?>assets/img/about/vision/<?php echo $vision['image'] ?>" alt="...">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div>
                        <div class="row align-items-center">
                            <div class="col-lg-6 mb-4 mb-lg-0">
                                <div class="">
                                    <img src="<?php echo base_url();?>assets/img/about/mission/<?php echo $mission['image'] ?>" alt="...">
                                </div>
                            </div>
                            <?php
                            
                                $missions = array(
                                    $mission['item_1'],
                                    $mission['item_2'],
                                    $mission['item_3'],
                                    $mission['item_4'],
                                    $mission['item_5'],
                                    $mission['item_6'],
                                    $mission['item_7'],
                                    $mission['item_8'],
                                    $mission['item_9'],
                                    $mission['item_10']
                                );
                            
                            ?>
                            <div class="col-lg-6">
                                <div class="ps-0 ps-lg-3 ps-xl-4">
                                    <div class="mb-1-6 mb-xl-2-6">
                                        <h3 class="mb-0 display-6 font-weight-800"><?php echo $vision_and_mission['mission_content_header'] ?></h3>
                                    </div>
                                    <ul class="list-style1 mb-1-6 mb-xl-2-6">
                                        <?php //foreach($missions as $data): ?>
                                            <?php //if(!$data == ''){?>
                                            <li><?php //echo $data?></li>
                                            <?php //} ?>
                                        <?php //endforeach; ?>
                                    </ul>
                                    <div>
                                        <?php echo $mission['item_1']; ?>
                                    </div>
                                    <!-- <a href="<?php echo base_url();?><?php // echo $mission['button_url'] ?>" class="butn-style1 mb-3 mb-md-0"><?php // echo $mission['button_text'] ?></a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="row align-items-center">
                            <div class="col-lg-6 mb-4 mb-lg-0">
                                <div class="">
                                    <img src="<?php echo base_url();?>assets/img/about/values/<?php echo $values['image'] ?>" alt="...">
                                </div>
                            </div>
                            <?php
                            
                                $value = array(
                                    $values['item_1'],
                                    $values['item_2'],
                                    $values['item_3'],
                                    $values['item_4'],
                                    $values['item_5'],
                                    $values['item_6'],
                                    $values['item_7'],
                                    $values['item_8'],
                                    $values['item_9'],
                                    $values['item_10']
                                );
                            
                            ?>
                            <div class="col-lg-6">
                                <div class="ps-0 ps-lg-3 ps-xl-4">
                                    <div class="mb-1-6 mb-xl-2-6">
                                        <h3 class="mb-0 display-6 font-weight-800"><?php echo $vision_and_mission['values_content_header'] ?></h3>
                                    </div>
                                    <!-- <ul class="list-style1 mb-1-6 mb-xl-2-6">
                                        <?php //foreach($value as $data): ?>
                                            <?php //if(!$data == ''){?>
                                            <li><?php //echo $data?></li>
                                            <?php //} ?>
                                        <?php //endforeach; ?>
                                    </ul> -->
                                    <div>
                                        <?php echo $values['item_1']; ?>
                                    </div>
                                    <!-- <a href="<?php echo base_url();?><?php // echo $mission['button_url'] ?>" class="butn-style1 mb-3 mb-md-0"><?php // echo $mission['button_text'] ?></a> -->
                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
    <div class="d-inline-block p-2 rounded-circle bg-secondary opacity2 position-absolute z-index-1 bottom-10 left-10 ani-top-bottom"></div>
</section>

<!-- TESTIMONIAL
================================================== -->
<section class="testimonials2 testimonial-about position-relative z-index-9 bg-dark">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-8">
                <div class="mb-2-3 mb-lg-2-6 text-center">
                    <span class="text-primary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $testimonial_header['top_title']; ?></span>
                    <h2 class="mb-0 display-5 font-weight-800 text-white"><?php echo $testimonial_header['main_title']; ?></h2>
                </div>
                <div class="testimonial-carousel2 owl-carousel owl-theme" data-slider-id="1">

                    <?php foreach($testimonials as $data): ?>
                        <?php if($data->status == 1): ?>
                            <div class="text-center">
                                <img src="<?php echo base_url()?>assets/img/testimonials/copy.png" class="mb-1-9 mb-lg-2-6" width="10%" alt="...">
                                <p class="mb-1-9 mb-lg-2-3 lead lh-lg text-center text-white display-md-26 font-weight-500"><?php echo $data->comment; ?></p>
                                <div class="text-center">
                                    <h4 class="h5 mb-2 text-white"><?php echo $data->name; ?></h4>
                                    <!-- <p class="mb-0 text-primary text-uppercase small letter-spacing-4 d-block text-white"><?php echo $data->client_rol; ?></p> -->
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- CLIENT
================================================== -->
<section>
    <div class="container">
        <div class="mb-lg-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700 wow fadeIn" data-wow-delay="200ms"><?php echo $partners_header['top_title']; ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $partners_header['partners_main_title']; ?></h2>
        </div>  
        <div class="owl-carousel owl-theme clients-carousel text-center">
            <?php foreach($partners as $partner): ?>
                <?php if($partner->category_access == 1): ?>
                <div><img src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $partner->company_logo; ?>" alt="..."></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>