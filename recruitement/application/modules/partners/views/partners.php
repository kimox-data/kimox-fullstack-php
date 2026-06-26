<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/partners/bg/<?php echo $partners_header['partners_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $partners_header['top_title']; ?></h1>
                <ul>
                    <li><a href="index-2.html">Home</a></li>
                    <li><?php echo $partners_header['top_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- PERTNERS
================================================== -->
<section class="service-04 position-relative overflow-x overflow-y">
    <div class="container">
        <div class="mb-2-3 mb-lg-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $partners_header['top_title']; ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $partners_header['partners_main_title']; ?></h2>
        </div>
        <div class="row g-xl-5 mt-n1-6">

            <?php $count = 0; foreach ($partners as $data): ?>
                <?php //if($data->is_employer == 0){ ?>
                    <div class="col-md-6 col-xl-3 mt-1-6">
                        <div class="card-style01 bg-img cover-background overflow-visible bg-light" data-background="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php //echo $data->partner_logo; ?>">
                            <i class="icon">✍︎</i>
                            <div class="overflow-hidden position-relative z-index-9">
                                <center>
                                <h3 class="h2 mb-3"><a href="<?php echo base_url();?>partners/view/<?php echo $data->company_id; ?>"> <?php echo $data->company_name; ?> </a></h3>
                                </center>
                                <div class="card-content">
                                    <center>
                                    <span class="text text-center">
                                        <img src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $data->company_logo; ?>" alt="" width="200px;">
                                    </span>
                                    <a class="text-secondary text-primary-hover text-uppercase small letter-spacing-4 ms-1 font-weight-700" href="<?php echo base_url();?>partners/view/<?php echo $data->company_id; ?>">Read more</a>
                                    </center>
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