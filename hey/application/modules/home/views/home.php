<?php if($this->session->userdata('logged_in')): ?>
    <?php if($this->session->userdata('user_id')): ?>
        <section class="candidates-profile-bg">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row justify-content-center">
                    <div class="col-md-6">
                    <div class="candidates-profile-details text-center">
                        <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                        <h4 class="text-white candidates-profile-name mb-2"><?php echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4>
                        <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                        <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Profile : <strong class="text text-custom"><?php echo number_format($this->session->userdata('count_views'), 0, '.', ','); ?></strong></p>
                        <ul class="candidates-profile-icons list-inline mb-3">
                                <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $this->session->userdata('user_roll'); ?></li>
                                <!-- <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li> -->
                        </ul>

                        <ul class="candidates-profile-social-icons list-inline mb-0">
                                <li class="list-inline-item"><a href="tel:<?php echo $this->session->userdata('phone_number'); ?>" class=""><i class="mdi mdi-phone"></i></a></li>
                                <li class="list-inline-item"><a href="mailto:<?php echo $this->session->userdata('email'); ?>" class=""><i class="mdi mdi-email"></i></a></li>
                        </ul>
                    </div>
                    </div>
            </div>
        </div>
        </section>
        <!-- end home -->
        <?php elseif($this->session->userdata('company_id')): ?>
            <section class="candidates-profile-bg">
            <div class="bg-overlay"></div>
            <div class="container">
                <div class="row justify-content-center">
                        <div class="col-md-6">
                        <div class="candidates-profile-details text-center">
                            <img src="<?php echo base_url();?>assets/img/companies/<?php echo $this->session->userdata('company_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                            <h4 class="text-white candidates-profile-name mb-2"><?php echo $this->session->userdata('company_name');?></h4>
                            <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                            <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Company : <strong class="text text-custom"><?php echo number_format($this->session->userdata('count_views'), 0, '.', ','); ?></strong></p>
                            <ul class="candidates-profile-icons list-inline mb-3">
                                    <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $this->session->userdata('company_role'); ?></li>
                                    <!-- <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                    <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                    <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                    <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li>
                                    <li class="list-inline-item"><a href="#" class="text-warning"><i class="mdi mdi-star"></i></a></li> -->
                            </ul>

                            <ul class="candidates-profile-social-icons list-inline mb-0">
                                    <li class="list-inline-item"><a href="tel:<?php echo $this->session->userdata('company_phone'); ?>" class=""><i class="mdi mdi-phone"></i></a></li>
                                    <li class="list-inline-item"><a href="mailto:<?php echo $this->session->userdata('company_email'); ?>" class=""><i class="mdi mdi-email"></i></a></li>
                            </ul>
                        </div>
                        </div>
                </div>
            </div>
            </section>
            <!-- end home -->
        <?php endif; ?>
<?php endif; ?>

    <!-- COUNTER START -->
    <section class="section bg-light">
        <div class="container">
            <div class="blog-post-counter">
                <div class="row" id="counter">
                    <?php if($this->session->userdata('user_id')): ?>
                    <div class="col-lg-4 col-md-6 border-right">
                        <div class="p-4">
                            <div class="blog-post counter-content text-center">
                                <h1 class="counter-value font-weight-light text-dark mb-2" data-count="<?php echo number_format($this->session->userdata('count_views'), 0, '.', ','); ?>">0</h1>
                                <p class="counter-name text-muted f-15 text-uppercase mb-2">People Viewed Your Profile</p>
                                <i class="mdi mdi-eye mr-2"></i>
                            </div>
                        </div>
                    </div>
                    <?php elseif($this->session->userdata('company_id')): ?>
                    <div class="col-lg-4 col-md-6 border-right">
                        <div class="p-4">
                            <div class="blog-post counter-content text-center">
                                <h1 class="counter-value font-weight-light text-dark mb-2" data-count="<?php echo number_format($this->session->userdata('count_views'), 0, '.', ','); ?>">0</h1>
                                <p class="counter-name text-muted f-15 text-uppercase mb-2">People Viewed Your Company</p>
                                <i class="mdi mdi-eye mr-2"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="col-lg-4 col-md-6 border-right">
                        <div class="p-4">
                            <div class="blog-post counter-content text-center">
                                <h1 class="counter-value font-weight-light text-dark mb-2" data-count="<?php if($count_users < 1500): echo (1631); else: echo ($count_users); endif; ?>">0</h1>
                                <p class="counter-name text-muted f-15 text-uppercase mb-2">Freelancers in the system</p>
                                <i class="fa fa-user mr-2"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 border-right">
                        <div class="p-4">
                            <div class="blog-post counter-content text-center">
                                <h1 class="counter-value font-weight-light text-dark mb-2" data-count="<?php if($count_companies < 900): echo (861); else: echo ($count_companies); endif; ?>">0</h1>
                                <p class="counter-name text-muted f-15 text-uppercase mb-2">Companies</p>
                                <i class="mdi mdi-bank mr-2"></i>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-3 col-md-6">
                        <div class="p-4">
                            <div class="blog-post counter-content text-center">
                                <h1 class="counter-value font-weight-light text-dark mb-2" data-count="<?php // echo $count_jobs; ?>">0</h1>
                                <p class="counter-name text-muted f-15 text-uppercase mb-2">Jobs You Applied For</p>
                                <i class="fa fa-briefcase h3 text-muted"></i>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- COUNTER END -->










    <!-- BLOG LIST START -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">


                    <div class="job-detail mt-4">
                    <?php if($this->session->userdata('user_id')): ?>
                        <h5 class="text-dark text-center p-2 mb-0">Other Freelancers</h5>
                    <?php else: ?>
                        <h5 class="text-dark text-center p-2 mb-0">Freelancers</h5>
                    <?php endif; ?>
                        <hr class="m-0">
                        <!-- Added style for height and scrolling -->
                        <div class="p-3" style="max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                           <?php foreach($users as $other): ?>
                              <?php if($other->user_id != $this->session->userdata('user_id')): ?>
                                    <div class="media">
                                       <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>">
                                                <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $other->profile_image; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                          </a>
                                       </div>
                                       <div class="media-body ml-2">
                                          <p class="mb-0 text-muted mb-0 f-13">
                                                <strong><a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>" class="text-dark"><?php echo $other->first_name.' '.$other->last_name; ?></a></strong>
                                          </p>
                                          <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                   <a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>" class="text-dark">
                                                      <p class="mb-0"><?php echo word_limiter($other->user_roll, 6); ?></p>
                                                   </a>
                                                </li>
                                          </ul>
                                       </div>
                                    </div>
                                    <hr>
                              <?php endif; ?>
                           <?php endforeach; ?>
                        </div>
                    </div>


                    <?php // if(!$this->session->userdata('company_logged_in')): ?>
                    <div class="job-detail mt-4">
                        <?php if($this->session->userdata('user_id')): ?>
                            <h5 class="text-dark text-center p-2 mb-0">Companies / Employers</h5>
                        <?php else: ?>
                            <h5 class="text-dark text-center p-2 mb-0">Other Companies / Employers</h5>
                        <?php endif; ?>
                        <hr class="m-0">
                        <!-- Added style for height and scrolling -->
                        <div class="p-3" style="max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                           <?php foreach($companies as $company_data): ?>
                              <?php if($company_data->company_id != $this->session->userdata('company_id')): ?>
                                    <div class="media">
                                        <?php if($count_user_subscriptions > 0 && $count_company_subscriptions > 0): ?>
                                       <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>">
                                                <img src="<?php echo base_url();?>assets/img/companies/<?php echo $company_data->company_logo; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                          </a>
                                       </div>
                                       <?php else: ?>
                                        <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>">
                                                <img src="<?php echo base_url();?>assets/img/companies/thumbnail1.png" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                          </a>
                                       </div>
                                       <?php endif; ?>
                                       <div class="media-body ml-2">
                                       <?php if($this->session->userdata('user_id')): ?>
                                        <?php if($count_user_subscriptions > 0 && $count_company_subscriptions > 0): ?>
                                          <p class="mb-0 text-muted mb-0 f-13">
                                                <strong><a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>" class="text-dark"><?php echo $company_data->company_name;?></a></strong>
                                          </p>
                                          <?php else: ?>
                                            <p class="mb-0 text-muted mb-0 f-13">
                                                    <strong><a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>" class="text-dark"><?php echo 'Confidential- <small class="text text-success">Subscribe to unlock</small>';?></a></strong>
                                            </p>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <p class="mb-0 text-muted mb-0 f-13">
                                                <strong><a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>" class="text-dark"><?php echo $company_data->company_name;?></a></strong>
                                            </p>
                                        <?php endif; ?>
                                          <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                   <a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>" class="text-dark">
                                                      <p class="mb-0"><?php echo word_limiter($company_data->company_role, 4); ?></p>
                                                   </a>
                                                   <!-- <li class="list-inline-item float-right">
                                                      <a href="<?php echo base_url();?>companies/company_profile/<?php echo $company_data->company_id; ?>"><i class="fa fa-eye h4 text-custom"></i></a></p>
                                                   </li> -->
                                                </li>
                                          </ul>
                                       </div>
                                    </div>
                                    <hr>
                              <?php endif; ?>
                           <?php endforeach; ?>
                        </div>
                    </div>
                    <?php // endif; ?>
                </div>



                <div class="col-lg-8">
                    <?php if($this->session->userdata('user_id')): ?>              
                    <h5 class="text-dark mt-4"><i class="mdi mdi-pencil mr-2"></i>Create Post</h5>
                    <div class="job-detail p-4">
                        <div class="custom-form">
                        <?php if($this->session->userdata('user_id')): ?>
                           <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                              <form action="<?php echo base_url();?>home/upload_post/" method="POST" enctype="multipart/form-data">
                                 <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group blog-details-form">
                                            <!-- <i class="mdi mdi-comment-processing text-muted f-17"></i> -->
                                            <textarea name="post_description" placeholder="What's on your mind?" id="post" rows="4" class="form-control blog-details summernote"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                       <!-- Clickable Image -->
                                       <img id="previewImage" src="<?php echo base_url();?>assets/img/posts/upload_image.png" 
                                             class="img-fluid mt-2" width="50px" alt="Post Image" style="cursor: pointer;">
                                       <!-- Hidden File Input -->
                                       <input type="file" name="userfile" id="postImageInput" class="d-none" accept="image/*">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group app-label">
                                            <label for="marital-status" class="text-muted">Post Status</label>
                                            <div class="form-button">
                                                <select class="nice-select" name="privacy" required>
                                                    <option value="public">Public</option>
                                                    <option value="private">Private</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col-md-12">
                                       <input type="submit" id="submit" class="submitBnt btn btn-outline-secondary btn-sm" value="Publish Post">
                                    </div>
                                 </div>
                            </form>
                            <!-- /form -->
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>









                
                  <?php if(!$this->session->userdata('company_logged_in')): ?>
                  <!-- Changed "section" to "py-3" (Bootstrap padding-y) or custom style -->
                  <section class="section py-3"> 
                     <div class="container">
                        <!-- Changed "pt-4" (Padding Top 4) to "pt-1" -->
                        <div class="row pt-1">
                              <div class="col-lg-12">
                                 <div id="owl-testi" class="owl-carousel owl-theme">

                                 <?php $data = array_slice($jobs_data, 0, 10) ?>
                                 <?php foreach($data as $job): ?>
                                    <div class="col-lg-12 col-md-6">
                                       <div class="list-grid-item mt-4">
                                          <div class="grid-item-content p-2">
                                                <ul class="list-inline mb-0">
                                                   <li class="list-inline-item f-15"><span class="badge badge-success"><?php echo $job->job_type; ?></span></li>
                                                   <li class="list-inline-item float-right">
                                                      <div class="grid-fev-icon">
                                                            <a href="#!" class="text-custom"><i class="mdi mdi-heart"></i></a>
                                                      </div>
                                                   </li>
                                                </ul>
                                                <div class="grid-list-img mt-3">
                                                   <img src="<?php echo base_url();?>assets/public/images/featured-job/img-1.png" alt="" class="img-fluid mx-auto d-block">
                                                </div>
                                                <div class="grid-list-desc text-center mt-3">
                                                   <h5 class="mb-1"><a href="<?php echo base_url();?>jobs/details/<?php echo $job->job_id; ?>" class="text-dark"><?php echo $job->job_title; ?></a></h5>
                                                   <p class="text-muted f-14 mb-1"><i class="fa fa-map h6 text-custom"></i> <?php echo $job->job_location; ?></p>
                                                   <p class="text-muted mb-1"><span class="text-custom">$</span><?php echo number_format($job->minimum_salary, 1).' - '.number_format($job->maximum_salary, 1); ?></p>
                                                </div>
                                          </div>
                                          <hr class="mt-0 mb-0">
                                          <?php if($this->session->userdata('logged_in')): ?>
                                            <?php if($this->session->userdata('user_logged_in')): ?>
                                            <div class="apply-button text-center mt-2 mb-2">
                                                <a href="<?php echo base_url(); ?>jobs/apply/<?php echo $job->job_id; ?>" class="btn btn-custom btn-sm">Apply Now</a>
                                            </div>
                                            <?php elseif($this->session->userdata('company_logged_in') && $job->company_id == $this->session->userdata('company_id')): ?>
                                            <div class="apply-button text-center mt-2 mb-2">
                                                <a href="<?php echo base_url(); ?>jobs/update_job_details/<?php echo $job->job_id; ?>" class="btn btn-custom btn-sm">Update Job</a>
                                            </div>
                                            <?php else: ?>
                                            <div class="apply-button text-center mt-2 mb-2">
                                                <a href="javascript:void(0);" class="btn btn-custom btn-sm">Not My Job</a>
                                            </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="apply-button text-center mt-2 mb-2">
                                                <a href="#!" class="btn btn-custom btn-sm" data-toggle="modal" data-target="#loginModal">Apply Now</a>
                                            </div>
                                        <?php endif; ?>
                                       </div>
                                    </div>
                                 <?php endforeach; ?>
                                 

                                 </div>
                              </div>
                        </div>
                     </div>
                  </section>
                  <!-- testimonial end -->
                  <?php endif; ?>



                  <?php foreach($posts as $post): ?>
                  <?php if($post->privacy == strtolower('public')):// || $post->user_id == $this->session->userdata('user_id')): ?>
                    <?php $data = explode(' ', $post->created_at); ?>
                    <?php if($data[0] == date('Y-m-d')): ?>
                    <div class="job-detail mt-4 p-2">
                    
                        <div class="blog-details meta mt-2">
                        <div class="media">
                           <div class="blog-list-img mr-2 rounded-circle">
                              <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>">
                                    <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $post->profile_image; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                              </a>
                           </div>
                           <div class="media-body ml-2">
                              <p class="mb-0 text-muted mb-0 f-13">Posted By</p>
                              <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <?php if($post->user_id == $this->session->userdata('user_id')): ?>
                                          <p class="mb-0 text-custom mb-0 f-13"><strong><?php echo "You"; ?></strong></p>
                                       <?php else: ?>
                                          <p class="mb-0 text-custom mb-0 f-13"><strong><a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>" class="text-dark"><?php echo $post->first_name.' '.$post->last_name; ?></a></strong></p>
                                       <?php endif; ?>
                                    </li>
                                    
                              </ul>
                           </div>
                        </div>
                        </div>
                        <hr>
                        <div class="blog-details-img">
                           <?php if($post->post_image != 'no_image'): ?>
                              <img src="<?php echo base_url(); ?>assets/img/posts/<?php echo $post->post_image;?>"  alt="Post image" class="img-fluid mx-auto d-block">
                           <?php endif;?>
                        </div>
                        <?php $data = explode(' ', $post->created_at); ?>
                        <div class="blog-details meta mt-2">
                            <ul class="list-inline mb-1">
                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-calendar-range mr-1"></i><?php echo date("d-M-Y", strtotime($data[0])); ?></p>
                                </li>

                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-clock mr-1"></i><?php echo $data[1]; ?></p>
                                </li>

                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-message-reply-text mr-1"></i><?php echo $post->comments_count;?> Comments</p>
                                </li>

                                <!-- <li class="list-inline-item">
                                    <p class="text-muted mb-0"><i class="mdi mdi-layers mr-1"></i>IT Jobs</p>
                                </li> -->
                            </ul>
                        </div>
                        <div class="blog-details-desc p-2">
                            <!-- <h6 class="mb-3 f-18"><a href="#" class="text-dark">A small river named Duden flows by their place and supplies regelialia.</a></h6> -->
                            <?php if(str_word_count(strip_tags($post->post_description)) > 50): ?>
                              <p class="mb-0">
                                 <?php echo word_limiter($post->post_description, 50); ?>
                                 <a href="<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>">More</a>
                              </p>
                           <?php else: ?>
                              <p class="mb-0"><?= $post->post_description; ?></p>
                           <?php endif; ?>

                            <!-- <div class="blog-blockquote-desc mb-5 mt-4">
                                <blockquote class="blockquote position-relative">
                                    <i class="fas fa-quote-left text-custom"></i>
                                    <p class="mb-2 font-italic f-14 text-dark">It is a paradisematic country in which roasted parts of sentences fly into your mouth Even the all-powerful Pointing has control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name as of Lorem Ipsum decided to leave.</p>
                                    <h6 class="mb-0"><a href="#" class="text-dark">By : Maude J. McDowell</a></h6>
                                </blockquote>
                            </div> -->

                            <?php //if($post->user_id == $this->session->userdata('user_id')): ?>
                           <?php if(!$this->session->userdata('company_logged_in')): ?>
                              <form action="<?php echo base_url();?>posts/post_comment" method="POST" enctype="multipart/form-data">
                                 <hr>
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                                                <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="" class="img-fluid mx-auto d-block">
                                          </a>
                                       </div>
                                    </div>
                                    <input type="hidden" name="c_count" value="<?php echo $post->comments_count;?>">
                                    <input type="hidden" name="post_id" value="<?php echo $post->post_id;?>">
                                    <div class="col-md-10">
                                        <div class="form-group blog-details-form">
                                            <i class="mdi mdi-comment-processing text-muted f-17"></i>
                                            <textarea name="post_comment" placeholder="Comment..." maxlength="250" id="comment" rows="4" class="form-control blog-details" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                       <button type="submit" class="btn btn-secondary btn-sm float-right">Comment</button>
                                    </div>
                                 </div>
                            </form>
                            <?php endif; ?>

                            <hr class="mb-2">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item mt-1">
                                    <p class="mb-0 f-17"><i class="mdi mdi-comment-processing text-custom f-17"></i> <?php echo $post->comments_count; ?></p>
                                </li>
                                <!-- <li class="list-inline-item mt-1">
                                    <a href="#" class="text-dark">
                                        <p class="mb-0 f-17"><i class="mdi mdi-heart-outline mr-1 text-custom"></i>Like</p>
                                    </a>
                                </li> -->

                                <li class="list-inline-item float-right">
                                    <ul class="blog-details-icons list-inline">
                                        <li class="list-inline-item f-16">Share :</li>
                                        <li class="list-inline-item"><a href="https://wa.me/?text=<?php echo 'Your next big chapter starts here. Come join the freelancers community.!'; ?>%0A<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>" class=""><i class="mdi mdi-whatsapp"></i></a></li>
                                        <!-- <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-facebook"></i></a></li>
                                        <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-twitter"></i></a></li>
                                        <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-whatsapp"></i></a></li>
                                        <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-instagram"></i></a></li> -->
                                    </ul>
                                </li>
                            </ul>
                            <hr class="mt-2 mb-2">
                            <?php if($post->user_id == $this->session->userdata('user_id')): ?>
                            <div class="p-3">
                                 <form action="<?php echo base_url();?>posts/delete_post/" method="POST">
                                    <input type="hidden" name="post_id" value="<?php echo $post->post_id; ?>">
                                    <input type="hidden" name="img" value="<?php echo $post->post_image; ?>">
                                    <button onclick="return confirm('Are you sure you want to delete this post?')" type="submit" class="btn btn-outline-danger btn-sm mr-1">Delete Post</button>
                                    <a href="<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>" class="btn btn-dark btn-sm mr-1">View Post</a>
                                 </form>
                            </div>
                           <?php else: ?>
                              <div class="p-3">
                                    <!-- <button type="button" class="btn btn-outline-primary btn-sm mr-1">Follow Creator</button> -->
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>" class="btn btn-outline-danger btn-sm mr-1">Visit Creator</a>
                                    <a href="<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>" class="btn btn-outline-secondary btn-sm mr-1">View Post</a>
                              </div>
                           <?php endif; ?>
                        </div>
                    </div>
                  <?php endif; ?>
                  <?php endif; ?>
                  <?php endforeach; ?>



                </div>
            </div>
        </div>
    </section>
    <!-- BLOG LIST END -->





<script>
    // Trigger file input when image is clicked
    document.getElementById('previewImage').addEventListener('click', function() {
        document.getElementById('postImageInput').click();
    });

    // Update image preview on file select
    document.getElementById('postImageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>