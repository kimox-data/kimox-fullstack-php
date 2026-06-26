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
  0% { transform: translateY(-5px); }
  50% { transform: translateY(5px); }
  100% { transform: translateY(-5px); }
}

/* Apply animation to my-shake class */
.my-shake {
  animation: shake 1.5s infinite;
}

</style>

<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/services/<?php echo $service['service_featured_image']; ?>">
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




<!-- PERSONAL LOAN
================================================== 0754 909337 -->
<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 order-2 order-lg-1">
                <div class="sidebar pe-lg-1-9">
                    <div class="loan-type mb-4">
                        <ul class="list-unstyled m-0">

                        <?php foreach($services as $data): ?>
                            <li class="<?php if($data->service_id == $service['service_id']){echo 'active';}else{echo '';}?> my-anim-bottom"><a href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>"><?php echo $data->service_title; ?></a></li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="bg-secondary rounded mb-4 my-anim-bottom my-shake">
                        <div class="position-relative z-index-9 text-center py-5">
                            <i class="fas fa-headset text-white mb-4 display-14"></i>
                            <h5 class="text-white mb-4">Have Any Questions?</h5>
                            <div class="separator-line-horrizontal-full bg-white opacity4 mb-4"></div>
                            <ul class="text-center list-unstyled mb-0">
                                <li class="text-white mb-2"><i class="fa fa-phone small text-white me-2"></i><a href="tel:<?php echo $contacts['phone_1']; ?>" class="text-white"><?php echo $contacts['phone_1']; ?></a></li>
                                <li class="text-white"><i class="fa fa-envelope-open small text-white me-2"></i><a href="mailto:<?php echo $contacts['email_1']; ?>" class="text-white"><?php echo $contacts['email_1']; ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="mb-4">
                        <!-- <a href="<?php //echo base_url();?>services/apply_service/<?php //echo $service['service_id']; ?>" class="butn w-100">Apply Now</a> -->
                    </div>
                    <!-- <div class="widget p-4">
                        <div class="main-title title-left">Follow Us<span class="line-left"></span></div>
                        <div class="social-icon-style2">
                            <a href="<?php //echo $contacts['facebook_url_1']; ?>" class="me-1"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?php //echo $contacts['twiiter_url_1']; ?>" class="me-1"><i class="fab fa-twitter"></i></a>
                            <a href="<?php //echo $contacts['instagram_url_1']; ?>" class="me-1"><i class="fab fa-instagram"></i></a>
                            <a href="<?php //echo $contacts['youtube_url_1']; ?>" class="me-1"><i class="fab fa-youtube"></i></a>
                            <a href="<?php //echo $contacts['linkedin_url_1']; ?>"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div> -->
                </div>
            </div>



            <div class="col-lg-8 order-1 order-lg-2 mb-1-9 mb-lg-0">
                <div>
                    <div class="mb-4 my-anim-right">
                        <img src="<?php echo base_url(); ?>assets/img/services/<?php echo $service['service_image']; ?>" class="rounded" alt="...">
                    </div>
                    <h2 class="mb-3 my-anim-bottom"><?php echo $service['service_title']; ?></h2>
                    <p class="mb-4 mb-lg-5 my-anim-bottom"><?php echo $service['service_description']; ?></p>
                    <p class="mb-4 mb-lg-5 my-anim-bottom"><?php echo $service['service_sub_description']; ?></p>
                    <?php if(!$service['service_features_description'] === ''): ?>
                    <h3 class="h5 mb-3 my-anim-bottom">Features Of: <?php echo $service['service_title']; ?></h3>
                    <?php endif; ?>
                    <?php if($service['show_featured_images'] == 1): ?>
                    <div class="row mb-1-9 mt-n1-9 my-anim-bottom">
                        <div class="col-lg-6 mt-1-9">
                            <img src="<?php echo base_url(); ?>assets/img/services/<?php echo $service['service_sub_image']; ?>" class="rounded" alt="...">
                        </div>
                        <div class="col-lg-6 mt-1-9">
                            <img src="<?php echo base_url(); ?>assets/img/services/<?php echo $service['service_featured_image']; ?>" class="rounded" alt="...">
                        </div>
                    </div>
                    <?php endif; ?>
                    <p class="mb-4 mb-lg-5 my-anim-bottom"><?php echo $service['service_features_description']; ?></p>
                </div>
            </div>



            <!-- <div class="col-lg-12 order-1 order-lg-2 mb-1-9 mb-lg-0">
                <div>

                    <div class="clearfix">
                        <div class="tab-style2 horizontaltab">
                            <ul class="resp-tabs-list hor_1 mb-5 text-center">
                                <li>Wedding Loan</li>
                                <li>Commercial Loan</li>
                                <li>Car Loan</li>
                                <li>Gold Loan</li>
                            </ul>
                            <div class="resp-tabs-container hor_1">
                                <div>
                                    <div class="row">
                                        <div class="col-lg-6 mb-md-4 mb-lg-0">
                                            <img src="img/service/service-details-4.jpg" class="rounded" alt="...">
                                        </div>
                                        <div class="col-lg-6">
                                            <p class="mb-0">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur.</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-lg-6 order-2 order-xl-1">
                                            <p class="mb-0">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
                                        </div>
                                        <div class="col-lg-6 mb-md-4 mb-lg-0 order-1 order-xl-2">
                                            <img src="img/service/service-details-5.jpg" class="rounded" alt="...">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-lg-6 mb-md-4 mb-lg-0">
                                            <img src="img/service/service-details-6.jpg" class="rounded" alt="...">
                                        </div>
                                        <div class="col-lg-6">
                                            <p class="mb-0">Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-lg-6 order-2 order-xl-1">
                                            <p class="mb-0">It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                        </div>
                                        <div class="col-lg-6 mb-md-4 mb-lg-0 order-1 order-xl-2">
                                            <img src="img/service/service-details-7.jpg" class="rounded" alt="...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

        </div>
    </div>
</section>