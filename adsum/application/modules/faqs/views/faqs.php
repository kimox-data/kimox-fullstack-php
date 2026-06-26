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
<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/faqs/bg/<?php echo $faqs_header['faqs_header_background_image'];?>">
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


<!-- FAQ's
================================================== 0754 909 337 -->
<section>
    <div class="container">
        <div class="row mb-2-3 mb-md-6">
            <div class="col-lg-12">
                <div class="text-center">
                    <div class="main-title my-anim-bottom"><?= $title; ?>
                        <span class="line-left"></span>
                        <span class="line-right"></span>
                    </div>
                    <h2 class="w-md-80 w-lg-50 mb-0 mx-auto my-anim-bottom"><?php echo $faqs_header['faqs_header'];?></h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div id="accordion" class="accordion-style">
                <?php $count = 1; ?>
                <?php foreach($faqs_data as $data): ?>
                    <?php $count++; ?>
                    <?php if($count%2 == 0):?>
                    <div class="card">
                        <div class="card-header my-anim-right" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#collapseOne<?php echo $data->faq_id; ?>" aria-expanded="true" aria-controls="collapseOne"><?php echo $data->faq_question; ?></button>
                            </h5>
                        </div>
                        <div id="collapseOne<?php echo $data->faq_id; ?>" class="collapse <?php echo $data->faq_status; ?> my-anim-bottom" aria-labelledby="headingOne" data-bs-parent="#accordion">
                            <div class="card-body position-relative"><?php echo $data->faq_answer; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($count%2 == 1):?>
                    <div class="card">
                        <div class="card-header my-anim-left" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#collapseOne<?php echo $data->faq_id; ?>" aria-expanded="true" aria-controls="collapseOne"><?php echo $data->faq_question; ?></button>
                            </h5>
                        </div>
                        <div id="collapseOne<?php echo $data->faq_id; ?>" class="collapse <?php echo $data->faq_status; ?> my-anim-bottom" aria-labelledby="headingOne" data-bs-parent="#accordion">
                            <div class="card-body position-relative"><?php echo $data->faq_answer; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
</section>