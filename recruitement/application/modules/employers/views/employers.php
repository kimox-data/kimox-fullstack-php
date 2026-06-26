<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/employers/bg/<?php echo $employers_header['header_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $employers_header['header_title']; ?></h1>
                <ul>
                    <li><a href="index-2.html">Home</a></li>
                    <li><?php echo $employers_header['header_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- EMPLOYERS
================================================== -->
<section class="service-04 position-relative overflow-x overflow-y">
    <div class="container">
        <div class="mb-2-3 mb-lg-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $employers_header['employers_top_title']; ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $employers_header['employers_main_title']; ?></h2>
            <p>
                <span><?php echo $employers_header['employers_description']; ?></span>
            </p>
        </div>
        <div class="row g-xl-5 mt-n1-6">

            <?php foreach ($employers as $data): ?>
                <?php //if($data->is_employer == 1){ ?>
                    <div class="col-md-6 col-xl-4 mt-1-6">
                        <div class="card-style01 bg-img cover-background overflow-visible bg-light" data-background="<?php echo base_url();?>assets/img/employers/<?php echo $data->employer_logo; ?>">
                            <i class="icon icon-strategy"></i>
                            <div class="overflow-hidden position-relative z-index-9">
                                <h3 class="h2 mb-3"><a href="<?php echo base_url();?>employers/view/<?php echo $data->employer_id; ?>"> <?php echo $data->employer_name; ?> </a></h3>
                                <div class="card-content">
                                    <p><?php echo word_limiter($data->employer_description, 8); ?></p>
                                    <a class="text-secondary text-primary-hover text-uppercase small letter-spacing-4 ms-1 font-weight-700" href="<?php echo base_url();?>employers/view/<?php echo $data->employer_id; ?>">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php //} ?>
            <?php endforeach; ?>

        </div>
        <!-- <div class="mt-2-6 text-center">
            <a href="contact.html" class="butn-style1 fill secondary text-white"><span>More Information</span></a>
        </div> -->
    </div>
</section>