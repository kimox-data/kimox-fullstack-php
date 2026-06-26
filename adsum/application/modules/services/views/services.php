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


</style>

<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/services/bg/<?php echo $services_headers['service_header_background_image']; ?>">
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



<!-- SERVICES
================================================== -->
<section>
    <div class="container">
        <div class="text-center mb-2-3 mb-md-6 my-anim-bottom">
            <div class="main-title mb-2"><?= $title; ?>
                <span class="line-left"></span>
                <span class="line-right"></span>
            </div>
            <h2 class="w-md-80 w-lg-50 mx-auto mb-0"><?php echo $services_headers['service_header']; ?></h2>
        </div>
        <div class="row mt-n1-9 my-anim-bottom">

            <?php foreach($services as $service): ?>
                <div class="col-sm-6 col-xl-4 mb-4 items business-loan other">
                    <div class="portfolio-box position-relative overflow-hidden">
                        <div>
                            <img src="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image; ?>" alt="..." class="rounded">
                        </div>
                        <div class="portfolio-content image-custom-size">
                            <h class="h4 mb-1 mb-sm-3 text-center text-md-start" style="font-size: 17px;"><a href="<?php echo base_url();?>services/view/<?php echo $service->service_id; ?>" class="text-primary"><?php echo $service->service_title; ?></a></h6>
                            <span class="mb-0 text-white d-none d-md-block"><?php //echo word_limiter($service->service_description, 9); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
        </div>
    </div>
</section>