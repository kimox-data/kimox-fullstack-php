<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $job['job_image'];?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $job['job_title']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $job['job_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>



        <!-- BLOG DETAILS
        ================================================== -->
        <section>
            <div class="container">
                <div class="row g-5 mt-n1-9">
                    <div class="col-lg-8 mt-1-9">
                        <article class="card card-style03 border-0 h-auto">
                            <img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $job['job_image'];?>" alt="...">
                            <div class="card-body p-1-9">
                                <?php
                                    $job_description = $job['job_description'];
                                    $first_char = $job_description[0];
                                    $remaining_text = substr($job_description, 1);
                                    $dropcap = "<span class='display-5 text-dark font-weight-600 pe-2'>{$first_char}</span>{$remaining_text}";
                                ?>
                                <div align="justify">
                                    <?php echo $job['job_description']; ?>
                                </div>
                                <!-- <div class="text-start p-1-6 p-sm-1-9 position-relative mb-4 bg-secondary">
                                    <p class="text-white">"You must bring your creativity to us and allow us to guide you on your way. We can't teach you how to be creative. the most crucial quality"</p>
                                    <h5 class="mb-0"><span class="text-white">– Faith Brooks</span></h5>
                                </div> -->
                                <div class="row border-top border-color-light-black pt-4 pt-lg-5 mt-4 mt-lg-5 g-0">
                                    <?php if(!empty($job['category_name'])): ?>
                                    <div class="col-md-8 mb-4 mb-md-0">
                                        <h5 class="h6 mb-3">Category :</h5>
                                        <div class="blog-tags mt-n2">
                                            <a href="#!"><?php echo $job['category_name']; ?></a>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <!-- <div class="col-md-4">
                                        <div class="blog-share-icon text-start text-md-end">
                                            <h5 class="h6 mb-3">Share:</h5>
                                            <ul class="list-unstyled m-0 p-0">
                                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-twitter"></i></a></li>
                                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-dribbble"></i></a></li>
                                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-youtube"></i></a></li>
                                                <li class="d-inline-block"><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>-->
                                </div> 
                            </div>
                        </article>

                        <div class="page-navigation mb-6 mt-2-9">
                            <!-- <div class="prev-page">
                                <div class="page-info">
                                    <a href="#!">
                                        <span class="image-prev"><img src="img/blog/prev-blog.jpg" alt="..."></span>
                                        <div class="prev-link-page-info">
                                            <h4 class="prev-title">Here's what no one tells you about business.</h4>
                                            <span class="date-details"><span class="create-date">January 11, 2022</span></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="next-page">
                                <div class="page-info">
                                    <a href="#!">
                                        <div class="next-link-page-info">
                                            <h4 class="next-title">The ultimate revelation of business.</h4>
                                            <span class="date-details"><span class="create-date">April 06, 2023</span></span>
                                        </div>
                                        <span class="image-next"><img src="img/blog/next-blog.jpg" alt="..."></span>
                                    </a>
                                </div>
                            </div> -->
                        </div>

                        <!-- <div class="mb-5">
                            <div class="mb-1-6">
                                <h2 class="mb-0 display-24 font-weight-800">3 Comments</h2>
                            </div>
                            <div class="d-flex border-bottom border-color-light-black pb-4 mb-5">
                                <div class="flex-shrink-0 me-4">
                                    <img src="img/avatar/avatar-01.jpg" alt="...">
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-2">Denis Irwin</h4>
                                    <p>
                                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                                    </p>
                                    <a class="comment-reply-link" href="#!">Reply</a>
                                </div>
                            </div>
                            <div class="d-flex border-bottom border-color-light-black pb-4 mb-5">
                                <div class="flex-shrink-0 me-4">
                                    <img src="img/avatar/avatar-02.jpg" alt="...">
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-2">Erica Turner</h4>
                                    <p>
                                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                                    </p>
                                    <a class="comment-reply-link" href="#!">Reply</a>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-4">
                                    <img src="img/avatar/avatar-03.jpg" alt="...">
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-2">John Martin</h4>
                                    <p>
                                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                                    </p>
                                    <a class="comment-reply-link" href="#!">Reply</a>
                                </div>
                            </div>
                        </div> -->

                        <div>
                            <!-- <div class="mb-1-6">
                                <h2 class="mb-0 display-24 font-weight-800">Leave a reply</h2>
                            </div> -->




                            <!-- Form -->
                            <form action="<?php echo base_url();?>jobs/job_comment/" method="post" >
                                <div class="row">
                                    <div class="form-group">
                                        <textarea name="comment" rows="6" class="form-control h-100 border-secondary" placeholder="Your Comment" required></textarea>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control border-secondary" name="name" placeholder="Your Name" required>
                                            <input type="hidden" value="<?php echo $job['job_id']; ?>" name="job_id">
                                            <input type="hidden" value="<?php echo $selected_catch['name']; ?>" name="catch_name">
                                            <input type="hidden" value="JOBS" name="section">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <input type="email" class="form-control border-secondary" name="email" placeholder="Email Address" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="quform-element">
                                            <div class="form-group">
                                                <div class="quform-input">
                                                    <input class="form-control border-secondary" id="type_the_word" type="text" name="get_catch" required/>
                                                    <label class="text-dark">Type the below word</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="quform-captcha">
                                                    <div class="quform-captcha-inner">
                                                        <img src="<?php echo base_url();?>assets/img/contact/catch/<?php echo $selected_catch['path']; ?>" alt="...">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button type="submit" class="butn-style1 secondary fill md"><span>Leave a Comment</span></button>
                                </div>
                            </form>
                            <!-- End Form -->




                        </div>
                    </div>

                    <div class="col-lg-4 mt-1-9">
                        <div class="sidebar bg-grey px-1-9 py-2-9">
                            <div class="mb-1-9">
                                <div class="mb-1-6">
                                    <h2 class="mb-0 display-24 font-weight-800">Other Jobs</h2>
                                </div>
                                <?php $jb = array_reverse($jobs);?>
                                <?php foreach($jb as $data): ?>
                                    <?php if($data->job_title != $job['job_title']): ?>
                                    <div class="d-flex mt-4 recent-post align-items-start align-items-sm-center align-items-lg-start">
                                        <div class="flex-shrink-0 image-hover me-3">
                                            <a href="<?php echo base_url();?>jobs/view/<?php echo $data->job_id; ?>"><img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $data->job_image;?>" alt="job"></a>
                                        </div>
                                        <div class="flex-grow-1">
                                            <!-- <span class="display-30 d-block mb-2 font-weight-500">January 20, 2023</span> -->
                                            <h4 class="h6 mb-0"><a href="<?php echo base_url();?>jobs/view/<?php echo $data->job_id; ?>"><?php echo $data->job_title; ?></a></h4>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="widget-categories mb-1-9">
                                <?php if(!empty($categories)): ?>
                                <div class="mb-1-6">
                                    <h2 class="mb-0 display-24 font-weight-800">Categories</h2>
                                </div>
                                <?php endif; ?>
                                <ul>
                                    <?php foreach($categories as $data): ?>
                                        <li class="cat-item"><a href="#!"><span class="cat-name"><?php echo $data->category_name; ?></span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>