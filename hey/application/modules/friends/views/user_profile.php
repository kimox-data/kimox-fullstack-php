


               <!-- Main Content -->
               <aside class="col col-xl-3 order-xl-1 col-lg-12 order-lg-1 col-12">
                  <div class="box mb-3 shadow-sm border rounded bg-white profile-box text-center">
                     <div class="py-4 px-3 border-bottom">
                        <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $user_profile['profile_image']; ?>" class="img-fluid mt-2 rounded-circle" alt="Responsive image">
                        <h5 class="font-weight-bold text-dark mb-1 mt-4"><?php echo $user_profile['first_name']." ".$user_profile['last_name'];?></h5>
                        <p class="mb-0 text-muted"><?php echo $user_profile['user_roll']; ?></p>
                     </div>
                     <div class="d-flex">
                        <div class="col-12 border-right py-4 px-2">
                            <h5 class="font-weight-bold text-info mb-1"><?php echo number_format($user_profile['count_friends'], 0, '.', ','); ?> <i class="feather-user"></i></h5>
                            <p class="mb-0 text-black-50 small">Friends</p>
                        </div>
                        <!-- <div class="col-6 py-4 px-2">
                            <h5 class="font-weight-bold text-success mb-1"> <?php //echo number_format($user_profile['count_followers'], 0, '.', ','); ?> <i class="feather-bar-chart"></i></h5>
                            <p class="mb-0 text-black-50 small">Followers</p>
                        </div> -->
                     </div>
                     <div class="overflow-hidden border-top">
                        <a class="btn btn-outline-primary p-3 d-block" href="#!"> Follow </a>
                     </div>
                  </div>



                  <!-- <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Skills & Endorsements</h6>
                     </div>
                     <div class="box-body">
                        <div class="d-flex align-items-center osahan-post-header p-3 border-bottom people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/l4.png" alt="">
                           </div>
                           <div class="font-weight-bold">
                              <div class="text-truncate">Character Concept <span class="badge badge-dark ml-1">1</span></div>
                              <div class="small text-muted"><span class="text-primary">You and 1 connection</span> have given endorsements for this skill
                              </div>
                           </div>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header p-3 border-bottom people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/l8.png" alt="">
                           </div>
                           <div class="font-weight-bold">
                              <div class="text-truncate">Digital Painting <span class="badge badge-danger ml-1">6</span></div>
                              <div class="small text-muted"><span class="text-primary">Ask</span> has given an endorsement for this skill
                              </div>
                           </div>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header p-3 people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/l5.png" alt="">
                           </div>
                           <div class="font-weight-bold">
                              <div class="text-truncate">Adobe Photoshop <span class="badge badge-info ml-1">3</span></div>
                              <div class="small text-muted"><span class="text-primary">Julia Cox</span> has given an endorsement for this skill
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->





                  <!-- <div class="box shadow-sm mb-3 rounded bg-white ads-box text-center overflow-hidden">
                     <img src="img/job1.png" class="img-fluid" alt="Responsive image">
                     <div class="p-3 border-bottom">
                        <h6 class="font-weight-bold text-dark">Osahan Solutions</h6>
                        <p class="mb-0 text-muted">Looking for talent?</p>
                     </div>
                     <div class="p-3">
                        <button type="button" class="btn btn-outline-primary pl-4 pr-4"> POST A JOB </button>
                     </div>
                  </div> -->



               </aside>
               <main class="col col-xl-6 order-xl-2 col-lg-12 order-lg-2 col-md-12 col-sm-12 col-12">
                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Bio</h6>
                     </div>
                     <div class="box-body p-3">
                        <p>
                           <?php echo $user_profile['user_bio']; ?>
                        </p>
                     </div>
                  </div>



                  <?php foreach($user_posts as $post): ?>
                  <div class="box shadow-sm border rounded bg-white mb-3 osahan-post">
                     <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                        <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>">
                        <div class="dropdown-list-image mr-3">
                           <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $user_profile['profile_image']; ?>" alt="">
                           <!-- <div class="status-indicator bg-success"></div> -->
                        </div>
                        </a>
                        <div class="font-weight-bold">
                           <div class="small text-gray-500">Posted By:</div>
                           <div class="text-truncate"><a href="<?php echo base_url();?>profile/user_profile/<?php echo $post->user_id; ?>"><?php echo $user_profile['first_name']." ".$user_profile['last_name'];?></a></div>
                        </div>
                        <!-- <span class="ml-auto small">3 hours</span> -->
                        <?php $data = explode(' ', $post->created_at); ?>
                        <span class="ml-auto small"><?php echo $data[0];?></span>
                     </div>
                     <div class="p-3 border-bottom osahan-post-body">
                        <?php if($post->post_image != 'no_image'): ?>
                           <div class="p-3 border-bottom osahan-post-body">
                              <img src="<?php echo base_url();?>assets/img/posts/<?php echo $post->post_image;?>" class="img-fluid" alt="Post image">
                           </div>
                        <?php endif; ?>
                        <p class="mb-0">
                           <?php echo $post->post_description; ?>
                        </p>
                     </div>
                     <?php //if($post->user_id == $this->session->userdata('user_id')): ?>
                            <form action="">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <div class="p-3 d-flex align-items-center w-100" href="#">
                                             <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                                            <div class="dropdown-list-image mr-3">
                                                <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="">
                                                <!-- <div class="status-indicator bg-success"></div> -->
                                            </div>
                                             </a>
                                            <div>
                                                <input type="hidden" name="user_id" value="<?php echo $this->session->userdata('user_id');?>">
                                            </div>
                                            <div class="w-100">
                                                <textarea name="post_comment" placeholder="Comment..." class="form-control border-0 p-0 shadow-none" rows="3"></textarea>
                                            </div>
                                            <div class="flex-shrink-1">
                                                <button type="submit" class="btn btn-outline-primary btn-sm">Comment</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="p-3 border-bottom osahan-post-footer">
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-heart text-danger"></i> <?php echo $post->likes_count; ?></a>
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-message-square"></i> <?php echo $post->comments_count; ?></a>
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-share-2"></i> <?php echo $post->shares_count; ?></a>
                            </div>
                           <div class="p-3">
                                 <button type="button" class="btn btn-outline-primary btn-sm mr-1">Follow Creator</button>
                                 <!-- <button type="button" class="btn btn-dark btn-sm mr-1" data-toggle="modal" data-target="bd-example-modal-lg<?php echo $post->post_id; ?>">View Post</button> -->
                                <!-- <button type="button" class="btn btn-light btn-sm mr-1">😍</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm mr-1">Whats it about?</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm mr-1">Oooo Great Wow</button> -->
                            </div>
                  </div>
                  <?php endforeach; ?>






                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Experience</h6>
                     </div>
                     <div class="box-body p-3 border-bottom">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0">Web designer</h6>
                              <div class="text-truncate text-primary">Spotify Inc.</div>
                              <div class="small text-gray-500">Oct 2020 - Present (4 year 7 month) </div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/l3.png" alt="">
                        </div>
                        <p class="mb-0">Find the most qualified people in the most unexpected places. Information for applicants to consider when applying for local positions. </p>
                     </div>
                     <div class="box-body p-3 border-bottom">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0">Cloud Software Engineer</h6>
                              <div class="text-truncate text-primary">Spotify Inc.</div>
                              <div class="small text-gray-500">Oct 2020 - Present (4 year 7 month) </div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/l6.png" alt="">
                        </div>
                        <p class="mb-0">Find the most qualified people in the most unexpected places. Information for.. </p>
                     </div>
                     <div class="box-body p-3">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0">UI/UX designer</h6>
                              <div class="text-truncate text-primary">Behance</div>
                              <div class="small text-gray-500">Oct 2020 - Present (4 year 7 month) </div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/l2.png" alt="">
                        </div>
                        <p class="mb-0">Wualified people in the most unexpected places. Information for applicants to consider when applying for local positions. The largest community on the web to find and list jobs that aren't restricted by commutes or a specific location.
                        </p>
                     </div>
                  </div>
                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Education</h6>
                     </div>
                     <div class="box-body p-3 border-bottom">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0">Stanford University</h6>
                              <div class="text-truncate text-primary">Master’s programmes</div>
                              <div class="small text-gray-500">Oct 2020 - Present (4 year 7 month) </div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/e1.png" alt="">
                        </div>
                        <p class="mb-0">Find the most qualified people in the most unexpected places. Information for applicants to consider when applying for local positions.</p>
                     </div>
                     <div class="box-body p-3">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0">Harvard University</h6>
                              <div class="text-truncate text-primary">Maths and science education</div>
                              <div class="small text-gray-500">Oct 2020 - Present (4 year 7 month) </div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/e2.png" alt="">
                        </div>
                        <p class="mb-0">Wualified people in the most unexpected places. Information for applicants to consider when applying for local positions.</p>
                     </div>
                  </div>
               </main>
               <aside class="col col-xl-3 order-xl-3 col-lg-12 order-lg-3 col-12">
                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Mutural Friends</h6>
                     </div>
                     <div class="box-body p-3">
                        <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/p4.png" alt="">
                              <div class="status-indicator bg-success"></div>
                           </div>
                           <div class="font-weight-bold mr-2">
                              <div class="text-truncate">Sophia Lee</div>
                              <div class="small text-gray-500">@Harvard
                              </div>
                           </div>
                           <span class="ml-auto"><button type="button" class="btn btn-light btn-sm">Connent</button>
                           </span>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/p9.png" alt="">
                              <div class="status-indicator bg-success"></div>
                           </div>
                           <div class="font-weight-bold mr-2">
                              <div class="text-truncate">John Doe</div>
                              <div class="small text-gray-500">Traveler
                              </div>
                           </div>
                           <span class="ml-auto"><button type="button" class="btn btn-light btn-sm">Connent</button>
                           </span>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/p10.png" alt="">
                              <div class="status-indicator bg-success"></div>
                           </div>
                           <div class="font-weight-bold mr-2">
                              <div class="text-truncate">Julia Cox</div>
                              <div class="small text-gray-500">Art Designer
                              </div>
                           </div>
                           <span class="ml-auto"><button type="button" class="btn btn-light btn-sm">Connent</button>
                           </span>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/p11.png" alt="">
                              <div class="status-indicator bg-success"></div>
                           </div>
                           <div class="font-weight-bold mr-2">
                              <div class="text-truncate">Robert Cook</div>
                              <div class="small text-gray-500">@Photography
                              </div>
                           </div>
                           <span class="ml-auto"><button type="button" class="btn btn-light btn-sm">Connent</button>
                           </span>
                        </div>
                        <div class="d-flex align-items-center osahan-post-header people-list">
                           <div class="dropdown-list-image mr-3">
                              <img class="rounded-circle" src="img/p12.png" alt="">
                              <div class="status-indicator bg-success"></div>
                           </div>
                           <div class="font-weight-bold mr-2">
                              <div class="text-truncate">Richard Bell</div>
                              <div class="small text-gray-500">@Envato
                              </div>
                           </div>
                           <span class="ml-auto"><button type="button" class="btn btn-light btn-sm">Connent</button>
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="box shadow-sm mb-3 rounded bg-white ads-box text-center overflow-hidden">
                     <img src="img/ads1.png" class="img-fluid" alt="Responsive image">
                     <div class="p-3 border-bottom">
                        <h6 class="font-weight-bold text-gold">Olink Premium</h6>
                        <p class="mb-0 text-muted">Grow &amp; nurture your network</p>
                     </div>
                     <div class="p-3">
                        <button type="button" class="btn btn-outline-gold pl-4 pr-4"> ACTIVATE </button>
                     </div>
                  </div>
                  <a href="job-profile.html">
                     <div class="shadow-sm border rounded bg-white job-item mb-3">
                        <div class="d-flex align-items-center p-3 job-item-header">
                           <div class="overflow-hidden mr-2">
                              <h6 class="font-weight-bold text-dark mb-0 text-truncate">Product Director</h6>
                              <div class="text-truncate text-primary">Spotify Inc.</div>
                              <div class="small text-gray-500"><i class="feather-map-pin"></i> India, Punjab</div>
                           </div>
                           <img class="img-fluid ml-auto" src="img/l3.png" alt="">
                        </div>
                        <div class="d-flex align-items-center p-3 border-top border-bottom job-item-body">
                           <div class="overlap-rounded-circle">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p9.png" alt="" data-original-title="Sophia Lee">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p10.png" alt="" data-original-title="John Doe">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p11.png" alt="" data-original-title="Julia Cox">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p10.png" alt="" data-original-title="John Doe">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p11.png" alt="" data-original-title="Julia Cox">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p12.png" alt="" data-original-title="Robert Cook">
                           </div>
                           <span class="font-weight-bold text-muted">18 connections</span>
                        </div>
                        <div class="p-3 job-item-footer">
                           <small class="text-gray-500"><i class="feather-clock"></i> Posted 3 Days ago</small>
                        </div>
                     </div>
                  </a>
                  <a href="job-profile.html">
                     <div class="shadow-sm border rounded bg-white job-item mb-3">
                        <div class="d-flex align-items-center p-3 job-item-header">
                           <div class="overflow-hidden mr-2">
                              <h6 class="font-weight-bold text-dark mb-0 text-truncate">.NET Developer</h6>
                              <div class="text-truncate text-primary">Invision</div>
                              <div class="small text-gray-500"><i class="feather-map-pin"></i> London, UK
                              </div>
                           </div>
                           <img class="img-fluid ml-auto" src="img/l4.png" alt="">
                        </div>
                        <div class="d-flex align-items-center p-3 border-top border-bottom job-item-body">
                           <div class="overlap-rounded-circle">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p13.png" alt="" data-original-title="Sophia Lee">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p1.png" alt="" data-original-title="John Doe">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p2.png" alt="" data-original-title="Julia Cox">
                              <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p3.png" alt="" data-original-title="Robert Cook">
                           </div>
                           <span class="font-weight-bold text-muted">18 connections</span>
                        </div>
                        <div class="p-3 job-item-footer">
                           <small class="text-gray-500"><i class="feather-clock"></i> Posted 3 Days ago</small>
                        </div>
                     </div>
                  </a>
               </aside>