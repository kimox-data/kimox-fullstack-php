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
<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/blogs/bg/<?php echo $blog_headers['blog_header_background_image'];?>">
    <div class="container">

        <div class="row">
            <div class="col-md-12 my-anim-right">
                <h1><?php echo $blog_headers['blog_header_title'];?></h1>
                <ul class="ps-0">
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><a href="#!"><?php echo $blog_headers['blog_header_title'];?></a></li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- BLOG GRID
================================================== -->
<section>
    <div class="container">
        <div class="text-center mb-2-3 mb-md-6 my-anim-bottom">
            <div class="main-title mb-2"><?php echo $blog_headers['blog_header_title'];?>
                <span class="line-left"></span>
                <span class="line-right"></span>
            </div>
            <h2 class="w-md-80 w-lg-50 mx-auto mb-0"><?php echo $blog_headers['blog_header'];?></h2>
        </div>
        <div class="row g-xl-5 mt-n2-9 my-anim-bottom">
            <?php foreach($blogs_data as $data):?>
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
            <div class="col-md-6 col-lg-4 mt-2-9">
                <article class="card card-style4 h-100">
                    <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $data->blog_image;?>" alt="...">
                    <div class="card-body p-1-9">
                        <ul class="list-unstyled mb-3">
                            <li class="d-inline-block me-3"><a href="#!" class="display-31"><i class="ti-calendar me-1 text-primary"></i> <?php echo $get_year." - ".$month." - ".$get_day; ?></a></li>
                        </ul>
                        <h3 class="h5 mb-3"><a href="<?php echo base_url();?>blogs/view/<?php echo $data->blog_id; ?>"><?php echo $data->blog_title; ?></a></h3>
                        <p class="mb-0"><?php echo word_limiter($data->blog_description, 15); ?></p>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>