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
<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_2']; ?>">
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




<?php
    $get_date = explode('-', $blog['blog_date']);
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
<!-- BLOG DETAILS
================================================== -->
<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-1-9 mb-lg-0">
                <div class="row">
                    <div class="col-lg-12 mb-6">
                        <article class="card card-style8">
                            <img class="my-anim-left" src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_image']; ?>" alt="...">
                            <div class="card-body p-1-6 p-sm-1-9">
                                <ul class="list-unstyled mb-3 my-anim-bottom">
                                    <li class="d-inline-block me-3"><a href="#!" class="display-31"><i class="ti-calendar me-1 text-primary"></i> <?php echo $get_year." - ".$month." - ".$get_day; ?></a></li>
                                    <li class="d-inline-block"><a href="#!" class="display-31"><i class="fas fa-comment me-1 text-primary"></i><?php echo $count_blog_comments." Comments"; ?></a></li>
                                    <li class="d-inline-block" style="float: right;"><a href="#!" class="display-31 btn btn-outline-secondary btn-xs"> <?php echo $blog_category['category_name'];?></a></li>
                                </ul>
                                <h2 class="mb-3 my-anim-bottom"><?php echo $blog['blog_title']; ?></h2>
                                <blockquote class="border rounded fst-italic text-center p-1-9 p-lg-4 mb-4 my-anim-bottom">
                                    <i class="fas fa-quote-left display-20 text-secondary mb-3"></i>
                                    <p class="mb-0"><?php echo $blog['blog_quote']; ?></p>
                                </blockquote>
                                <p class="mb-4 my-anim-bottom"><?php echo $blog['blog_description']; ?></p>
                                <div class="row mb-4 my-anim-bottom">
                                    <div class="col-md-6 mb-1-9 mb-md-0">
                                        <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_1']; ?>" class="rounded" alt="...">
                                    </div>
                                    <div class="col-md-6">
                                        <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_2']; ?>" class="rounded" alt="...">
                                    </div>
                                </div>
                                <p class="mb-4 my-anim-bottom"><?php echo $blog['blog_sub_description']; ?></p>
                                <!-- <div class="social-icon pt-4">
                                    <div class="main-title title-left pe-3 mb-0">Share Now :</div>
                                    <a href="#!" class="me-2"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#!" class="me-2"><i class="fab fa-twitter"></i></a>
                                    <a href="#!" class="me-2"><i class="fab fa-instagram"></i></a>
                                    <a href="#!" class="me-2"><i class="fab fa-youtube"></i></a>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </div> -->
                            </div>
                        </article>
                    </div>

                    <!-- comment -->
                    <div class="col-12 mb-2-3">
                        <div>
                            <span class="main-title title-left my-anim-bottom"><?php echo $blog_headers['blog_comments_title'];?><span class="line-left"></span></span>
                            <ul class="m-0 p-0 my-anim-bottom">

                            <?php foreach($blog_comments as $comment): ?>
                                <?php
                                    $get_date = explode('-', $comment->comment_date);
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
                                <li class="media">
                                    <a href="#!">
                                        <img class="me-3 me-md-4" src="<?php echo base_url();?>assets/img/blogs/comments/<?php echo $comment->client_image; ?>" width="50px" style="border-radius: 50%;" alt="...">
                                    </a>
                                    <div class="media-body">
                                        <h4 class="h6 mb-1"><?php echo $comment->client_name; ?> <small class="small ms-2 text-muted"> <?php echo $get_year."-".$month."-".$get_day; ?></small></h4>
                                        <p class="mb-1"><?php echo $comment->comment; ?></p>
                                        <hr>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <!-- end comment-->

                    <div class="col-12">
                        <div class="main-title title-left my-anim-bottom"><?php echo $blog_headers['blog_reply_title'];?><span class="line-left"></span></div>
                        <p class=" my-anim-bottom">Your email address will not be published. Required fields are marked.</p>

                        <!-- Form -->
                        <form action="<?php echo base_url();?>blogs/send_blog_comment" method="POST" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <input type="text" class="form-control rounded" name="client_name" placeholder="Your Name" required>
                                        <input type="hidden" class="form-control rounded" name="blog_id" value="<?php echo $blog['blog_id']; ?>">
                                        <input type="hidden" class="form-control rounded" name="is_approved" value="0">
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <input type="email" class="form-control rounded" name="client_email" placeholder="Email Address" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea name="comment" rows="6" class="form-control rounded" placeholder="Your Comment" required></textarea>
                            </div>
                            <div>
                                <button class="butn small" type="submit">Leave a comment</button>
                            </div>
                        </form>
                        <!-- End Form -->

                    </div>
                </div>
            </div>
            <div class="col-lg-4 ps-lg-5">
                <div class="sidebar">
                    
                    <div class="widget mb-4 p-4">
                        <div class="main-title title-left my-anim-bottom">Recent Posts<span class="line-left"></span></div>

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
                            <?php if($data->blog_id != $blog['blog_id']): ?>
                                <div class="media mb-4 my-anim-bottom">
                                    <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $data->blog_image; ?>" class="rounded" width="60px" alt="...">
                                    <div class="media-body ps-3">
                                        <h4 class="mb-2 h6"><a href="<?php echo base_url();?>blogs/view/<?php echo $data->blog_id; ?>"><?php echo word_limiter($data->blog_title, 5); ?></a></h4>
                                        <span class="text-primary small"><small><?php echo $get_year." - ".$month." - ".$get_day; ?></small></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>
                    <div class="widget mb-4 p-4">
                        <div class="main-title title-left my-anim-bottom"><?php echo $blog_headers['blog_categories_title'];?><span class="line-left"></span></div>
                        <ul class="list-style1 list-unstyled mb-0 ps-0 my-anim-bottom">
                            <?php foreach($blog_categories as $data): ?>
                            <li><a href="#!"><?php echo $data->category_name; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <!-- <div class="widget mb-4 p-4">
                        <div class="main-title title-left"><?php //echo $blog_headers['blog_tags_title'];?><span class="line-left"></span></div>
                        <div class="tags mt-n2">
                            <a href="#!">Banking</a>
                            <a href="#!">Credit cards</a>
                            <a href="#!">Saving</a>
                            <a href="#!">Mobile banking</a>
                            <a href="#!">Security</a>
                            <a href="#!">Costs</a>
                            <a href="#!">Account</a>
                            <a href="#!">Business</a>
                        </div>
                    </div> -->
                    <!-- <div class="widget p-4">
                        <div class="main-title title-left"><?php //echo $blog_headers['blog_media_title'];?><span class="line-left"></span></div>
                        <div class="social-icon-style2">
                            <a href="#!" class="me-1"><i class="fab fa-facebook-f"></i></a>
                            <a href="#!" class="me-1"><i class="fab fa-twitter"></i></a>
                            <a href="#!" class="me-1"><i class="fab fa-instagram"></i></a>
                            <a href="#!" class="me-1"><i class="fab fa-youtube"></i></a>
                            <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>