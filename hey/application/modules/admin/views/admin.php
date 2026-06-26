

<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <h4 class="text-white candidates-profile-name mb-2">ADMIN - DASHBOARD</h4>
                    <!-- <div>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>main">Jobs / Oppotunities</a></li>
                            <li class="breadcrumb-item active"><?//= $title; ?></li>
                        </ol>
                    </div> -->
               </div>
            </div>
      </div>
   </div>
</section>  



      <?php if($this->session->userdata('master_login')): ?>
      <!-- COUNTER START -->
      <section class="section bg-light">
        <div class="container">
            <div class="blog-post-counter">



               <div class="row">
                  <div class="col-lg-12">
                        <div class="employers-details p-3">
                           <div class="row justify-content-center">
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Jobs</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_jobs; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Freelancers</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_freelancers; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Companies</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_companies; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Public Subscriptions</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_public_subscriptions; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Countries</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_coutries; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Freelancer Posts</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_freelancer_posts; ?></h4>
                                    </div>
                              </div>


                           </div>
                        </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                        <div class="employers-details p-3">
                           <div class="row justify-content-center">
                              <div class="col-lg-3 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Freelancers Subscriptions</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_freelancers_subscriptions; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-3 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Companies Subscriptions</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_companies_subscriptions; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-3 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Job Categories</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_job_categories; ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-3 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Campany Categories</h6>
                                       <h4 class="text-custom mb-0"><?php echo $count_companies_categories; ?></h4>
                                    </div>
                              </div>


                           </div>
                        </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                        <div class="employers-details p-3">
                           <div class="row justify-content-center">
                              <div class="col-lg-6 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Total Freelancers Subscriptions Amount</h6>
                                       <h4 class="text-custom mb-0"><?php echo number_format($users_sub_amount); ?></h4>
                                    </div>
                              </div>
                              <div class="col-lg-6 col-md-4">
                                    <div class="text-center m-14">
                                       <h6 class="font-weight-light text-dark mb-1">Total Companies Subscriptions Amount</h6>
                                       <h4 class="text-custom mb-0"><?php echo number_format($companies_sub_amount); ?></h4>
                                    </div>
                              </div>


                           </div>
                        </div>
                  </div>
               </div>




            </div>
        </div>
    </section>
    <!-- COUNTER END -->
    <?php endif; ?>
