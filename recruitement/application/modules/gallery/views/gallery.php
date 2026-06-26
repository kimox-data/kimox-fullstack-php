<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/gallery/bg/<?php echo $gallery_header['header_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $gallery_header['main_header']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $gallery_header['main_header']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

        <!-- PORTFOLIO
        ================================================== -->
        <section>
            <div class="container">
                <div class="row portfolio-gallery mt-n1-9">
                    <?php foreach($gallery as $image): ?>
                    <div class="col-sm-6 col-xl-3 mt-1-9" data-src="<?php echo base_url();?>assets/img/gallery/<?php echo $image->image; ?>">
                        <img src="<?php echo base_url();?>assets/img/gallery/<?php echo $image->image; ?>" alt="..." class="mb-3">
                        <div>
                            <h3 class="h6"><a href="#!" class="portfolio-link"><?php echo $image->legend_title; ?></a></h3>
                            <span class="font-weight-600 display-28"><?php //echo $image->legend_description; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>