
<?php if($this->session->userdata('logged_in')): ?>
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $user_profile['profile_image']; ?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                  <h4 class="text-white candidates-profile-name mb-2"><?php echo $user_profile['first_name'].' '.$user_profile['last_name'];?></h4>
                  <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                  <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>Profile Views : <strong class="text text-custom"><?php echo number_format($user_profile['count_views'], 0, '.', ','); ?></strong></p>
                  <ul class="candidates-profile-icons list-inline mb-3">
                        <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $user_profile['user_roll']; ?></li>
                  </ul>
               </div>
            </div>
      </div>
   </div>
</section>
<!-- end home -->
<?php endif; ?>





    <!-- CANDIDATES PROFILE START -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark">Freelancer Bio</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="job-detail mt-2 p-4">
                        <div class="job-detail-desc">
                            <!-- <p class="text-muted f-14 mb-3"></p> -->
                            <?php echo $user_profile['user_bio']; ?>
                        </div>
                        <?php if($this->session->userdata('user_logged_in')): ?>
                            <?php if($user_profile['show_contacts'] == "Show" && $count_user_subscriptions > 0): ?>
                                <hr>
                                <ul class="list-inline mt-3 mb-0">
                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-map-marker mr-2"></i><?php echo $user_profile['user_location']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-web mr-2"></i><?php echo $user_profile['user_website']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-email mr-2"></i><?php echo $user_profile['email']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-cellphone-iphone mr-2"></i><?php echo $user_profile['phone_number']; ?></a>
                                    </li>
                                </ul>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if($this->session->userdata('company_logged_in')): ?>
                            <?php if($user_profile['show_contacts'] == "Show" &&  $count_company_subscriptions > 0): ?>
                                <hr>
                                <ul class="list-inline mt-3 mb-0">
                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-map-marker mr-2"></i><?php echo $user_profile['user_location']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-web mr-2"></i><?php echo $user_profile['user_website']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-email mr-2"></i><?php echo $user_profile['email']; ?></a>
                                    </li>

                                    <li class="list-inline-item mr-3">
                                        <a href="#" class="text-muted f-15 mb-0"><i class="mdi mdi-cellphone-iphone mr-2"></i><?php echo $user_profile['phone_number']; ?></a>
                                    </li>
                                </ul>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>





            <div class="row">
                <div class="col-lg-12">
                    <!-- <div class="job-detail mt-2 p-4">
                        <div class="job-detail-desc"> -->
                        <?php if(!empty($user_posts)): ?>
                        <div class="row">
                           <div class="col-lg-12">
                              <h5 class="text-dark mt-4">Recent Posts: <small>In last 24 hours</small></h5>
                           </div>
                        </div>
                        <?php endif; ?>



                  <?php foreach($user_posts as $post): ?>
                  <?php if($post->privacy == strtolower('public')): ?>
                     <?php $data = explode(' ', $post->created_at); ?>
                     <?php if($data[0] < date('Y-m-d')): ?>
                    <div class="job-detail mt-4 p-2">
                    
                        <div class="blog-details meta mt-2">
                        <div class="media">
                           <div class="blog-list-img mr-2 rounded-circle">
                              <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>">
                                    <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $user_profile['profile_image']; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                              </a>
                           </div>
                           <div class="media-body ml-2">
                              <p class="mb-0 text-muted mb-0 f-13">Posted By</p>
                              <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <p class="mb-0 text-custom mb-0 f-13"><strong><a href="<?php echo base_url();?>profile/user_profile/<?php echo $user_profile['user_id']; ?>" class="text-dark"><?php echo $user_profile['first_name'].' '.$user_profile['last_name']; ?></a></strong></p>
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
                                            <textarea name="post_comment" placeholder="Comment..." id="comment" rows="4" class="form-control blog-details" required></textarea>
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
                              <div class="p-3">
                                    <!-- <button type="button" class="btn btn-outline-primary btn-sm mr-1">Follow Creator</button> -->
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>" class="btn btn-outline-success btn-sm mr-1">Visit Creator</a>
                                    <a href="<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>" class="btn btn-outline-secondary btn-sm mr-1">View Post</a>
                              </div>
                        </div>
                    </div>
                  <?php endif; ?>
                  <?php endif; ?>
                  <?php endforeach; ?>


                        <!-- </div>
                    </div> -->
                </div>
            </div>
            <hr>


            

            <!-- <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-4 mb-4">Education</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="job-detail candidates-profile-education text-center text-muted mb-5 mt-5">
                        <div class="profile-education-icon">
                            <i class="mdi mdi-school"></i>
                        </div>
                        <h6 class="text-uppercase f-17"><a href="#" class="text-muted">University Of USA</a></h6>
                        <p class="f-14 mb-1">May 2016 - April 2017</p>
                        <p class="f-14 mb-0">Diploma In Management Studies</p>
                        <hr class="mt-2 mb-2">
                        <p class="f-14 mb-0">Suspendisse faucibus et pellentesque egestas lacus ante convallis.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="job-detail candidates-profile-education text-center text-muted mb-5 mt-5">
                        <div class="profile-education-icon">
                            <i class="mdi mdi-library"></i>
                        </div>
                        <h6 class="text-uppercase f-17"><a href="#" class="text-muted">University Of USA</a></h6>
                        <p class="f-14 mb-1">May 2017 - April 2018</p>
                        <p class="f-14 mb-0">Diploma In Management</p>
                        <hr class="mt-2 mb-2">
                        <p class="f-14 mb-0">Suspendisse faucibus et pellentesque egestas lacus ante convallis.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="job-detail candidates-profile-education text-center text-muted mb-5 mt-5">
                        <div class="profile-education-icon">
                            <i class="mdi mdi-briefcase-check"></i>
                        </div>
                        <h6 class="text-uppercase f-17"><a href="#" class="text-muted">University Of USA</a></h6>
                        <p class="f-14 mb-1">May 2018 - April 2019</p>
                        <p class="f-14 mb-0">Management Of Company</p>
                        <hr class="mt-2 mb-2">
                        <p class="f-14 mb-0">Suspendisse faucibus et pellentesque egestas lacus ante convallis.</p>
                    </div>
                </div>
            </div> -->









            <?php if(!empty($experience)): ?>
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mb-4">Experience</h5>
                </div>
            </div>

            <div class="row">

               <?php foreach($experience as $exp): ?>
                <div class="col-md-6">
                    <div class="job-detail job-list-box mt-4 p-4">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="company-brand-logo text-center mb-4">
                                 <?php if(strtolower($exp->file_type) == 'pdf'): ?>
                                    <a href="<?php echo base_url();?>assets/img/user_files/experience/<?php echo $exp->experience_file; ?>" target="_blank" class="img-fluid ml-auto mb-auto">PDF</a>
                                 <?php else: ?>
                                    <a href="<?php echo base_url();?>assets/img/user_files/experience/<?php echo $exp->experience_file; ?>" target="_blank" class="img-fluid ml-auto mb-auto">
                                       <img class="img-fluid ml-auto mb-auto" src="<?php echo base_url();?>assets/img/user_files/experience/<?php echo $exp->experience_file; ?>" alt="">
                                    </a>
                                 <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-lg-9">
                                <div class="job-list-desc candidates-profile-exp-desc">
                                    <h5 class="f-19 mb-2"><?php echo $exp->experience_title; ?></h5>
                                    <p class="text-muted mb-0 f-16"><i class="mdi mdi-bank mr-2"></i><?php echo $exp->experience_company; ?></p>
                                    <p class="text-muted mb-0 f-16"><?php echo date('d-M-Y', strtotime($exp->experience_start_date)).' - '.date('d-M-Y', strtotime($exp->experience_start_date)); ?></p>
                                    <p class="text-muted mb-0 f-16"><?php echo $exp->experience_description; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
            <?php endif; ?>


            <?php if(!empty($education)): ?>
            <hr>
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mb-4">Education</h5>
                </div>
            </div>

            <div class="row">

               <?php foreach($education as $edu): ?>
                  <div class="col-md-6">
                    <div class="job-detail job-list-box mt-4 p-4">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="company-brand-logo text-center mb-4">
                                 <?php if(strtolower($edu->file_type) == 'pdf'): ?>
                                    <a href="<?php echo base_url();?>assets/img/user_files/education/<?php echo $edu->edu_file; ?>" target="_blank" class="img-fluid ml-auto mb-auto">PDF</a>
                                 <?php else: ?>
                                    <a href="<?php echo base_url();?>assets/img/user_files/education/<?php echo $edu->edu_file; ?>" target="_blank" class="img-fluid ml-auto mb-auto">
                                       <img class="img-fluid ml-auto mb-auto" src="<?php echo base_url();?>assets/img/user_files/education/<?php echo $edu->edu_file; ?>" alt="">
                                    </a>
                                 <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-lg-9">
                                <div class="job-list-desc candidates-profile-exp-desc">
                                    <h5 class="f-19 mb-2"><?php echo $edu->school_name; ?></h5>
                                    <p class="text-muted mb-0 f-16"><i class="mdi mdi-bank mr-2"></i><?php echo $edu->course; ?></p>
                                    <p class="text-muted mb-0 f-16"><?php echo date('d-M-Y', strtotime($edu->school_start_date)).' - '.date('d-M-Y', strtotime($edu->school_end_date)); ?></p>
                                    <p class="text-muted mb-0 f-16"><?php echo $edu->edu_description; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
            <?php endif; ?>







            <!-- <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-4">Skills</h5>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="text-center mt-4">
                                <div class="skills chart" data-percent="80">
                                    <div class="pie-chart-value">80%</div>
                                </div>
                                <h5 class="text-muted mt-4 mb-0">HTML/CSS</h5>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="text-center mt-4">
                                <div class="skills chart" data-percent="65">
                                    <div class="pie-chart-value">65%</div>
                                </div>
                                <h5 class="text-muted mt-4 mb-0">Javascript</h5>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="text-center mt-4">
                                <div class="skills chart" data-percent="75">
                                    <div class="pie-chart-value">75%</div>
                                </div>
                                <h5 class="text-muted mt-4 mb-0">PHP</h5>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="text-center mt-4">
                                <div class="skills chart" data-percent="90">
                                    <div class="pie-chart-value">90%</div>
                                </div>
                                <h5 class="text-muted mt-4 mb-0">Photoshop</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->




            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-5">Contact Information</h5>
                </div>
            </div>

            <div class="row">

            
                <?php if($this->session->userdata('user_logged_in')): ?>
                    <?php if($user_profile['show_contacts'] == "Show" && $count_user_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Quick Contacts</h5>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>E-mail</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['email']; ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Phone Number</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['phone_number']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')): ?>
                    <?php if($user_profile['show_contacts'] == "Show" && $count_company_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Quick Contacts</h5>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>E-mail</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['email']; ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Phone Number</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['phone_number']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>



                
                <?php if($this->session->userdata('user_logged_in')): ?>
                    <?php if($user_profile['show_medias'] == "Show" && $count_user_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Handles & Repostories</h5>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="e-mail" class="text-muted">Instagram URL</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['user_instagram']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Website URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_website']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Facebook URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_facebook']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Twitter URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_twitter']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Youtube URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_youtube']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">GitHub URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_github']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')): ?>
                    <?php if($user_profile['show_medias'] == "Show" && $count_company_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Handles & Repostories</h5>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="e-mail" class="text-muted">Instagram URL</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['user_instagram']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Website URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_website']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Facebook URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_facebook']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Twitter URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_twitter']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Youtube URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_youtube']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">GitHub URL</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['user_github']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>







                <?php if($this->session->userdata('user_logged_in')): ?>
                    <?php if($user_profile['show_countries'] == "Show" && $count_user_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Country, Address & Language</h5>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="country" class="text-muted"></i>Home Country</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['home_country']; ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Current Country</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['current_country']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Your Location</label>
                                                    <textarea id="website" type="text" class="form-control resume" disabled><?php echo $user_profile['user_location']; ?></textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Your main language</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['main_language']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')): ?>
                    <?php if($user_profile['show_countries'] == "Show" && $count_company_subscriptions > 0): ?>
                        <div class="col-lg-4">
                            <div class="job-detail mt-2 p-4">
                                <div class="custom-form">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="box-title border-bottom p-3 text text-center">
                                                    <h5 class="m-0">Country, Address & Language</h5>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="country" class="text-muted"></i>Home Country</label>
                                                    <input id="e-mail" type="text" class="form-control resume" value="<?php echo $user_profile['home_country']; ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Current Country</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['current_country']; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Your Location</label>
                                                    <textarea id="website" type="text" class="form-control resume" disabled><?php echo $user_profile['user_location']; ?></textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group app-label">
                                                    <label for="website" class="text-muted">Your main language</label>
                                                    <input id="website" type="text" class="form-control resume" value="<?php echo $user_profile['main_language']; ?>" disabled>
                                                </div>
                                            </div>



                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>






            </div>
        </div>
    </section>
    <!-- CANDIDATES PROFILE END -->
