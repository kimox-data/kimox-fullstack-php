               
      <!-- <div class="bg-white shadow-sm border-bottom">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="d-flex align-items-center py-3">
                     <div class="profile-left">
                        <h5 class="font-weight-bold text-dark mb-1 mt-0">Google <span class="text-info"><i data-toggle="tooltip" data-placement="top" title="Verified" class="feather-check-circle"></i></span></h5>
                        <p class="mb-0 text-muted"> Internet | Mountain View, CA | 14,128,005 followers</p>
                     </div>
                     <div class="profile-right ml-auto">
                        <button type="button" class="btn btn-light mr-2"> <i class="feather-external-link"></i> Visit website </button>
                        <button type="button" class="btn btn-primary"> <i class="feather-plus"></i> Follow </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div> -->
               
               
               <!-- Main Content -->
               <aside class="col col-xl-3 order-xl-1 col-lg-12 order-lg-1 col-12">
                  <div class="box mb-3 shadow-sm border rounded bg-white profile-box text-center">
                     <div class="py-4 px-3 border-bottom">
                        <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image'); ?>" class="img-fluid mt-2 rounded-circle" alt="Responsive image">
                        <h5 class="font-weight-bold text-success mb-1 mt-4"><?php echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name'); ?></h5>
                        <p class="mb-0 text-muted"><?php echo $this->session->userdata('user_roll'); ?></p>
                        <p class="mb-0 text-muted"><strong>Recovery Key : </strong><span class="badge badge-info"><?php echo $this->session->userdata('hey_key'); ?></span></p>
                        <p class="mb-0 text-muted"><small class="text text-danger">Please Keep the 'Recovery Key' safe like a password !</small></p>
                     </div>
                     <div class="d-flex">
                        <div class="col-12 border-right p-3">
                           <h4 class="font-weight-bold text-success mb-1"><?php echo number_format($this->session->userdata('count_views'), 0, '.', ','); ?> <i class="feather-bar-chart-2"></i></h4>
                           <p class="mb-0 text-black-50 small">People viewed your profile</p>
                        </div>
                     </div>
                     <div class="overflow-hidden border-top">
                        <a class="font-weight-bold p-3 d-block" href="<?php echo base_url();?>users/logout"> Log Out </a>
                     </div>
                  </div>

                  <div class="border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3 text text-center">
                        <h6 class="m-0">Quick Contacts</h6>
                        <?php if($this->session->userdata('show_contacts') == "Show"): ?>
                           <p class="mb-0 mt-0 small"> Your Quick Contacts are now visible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="contacts">
                              <input type="hidden" name="content" value="Hide">
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hide contacts</button>
                           </form>
                        <?php else: ?>
                           <p class="mb-0 mt-0 small"> Your Quick Contacts are now Invisible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="contacts">
                              <input type="hidden" name="content" value="Show">
                              <button type="submit" class="btn btn-outline-success btn-sm">Show contacts</button>
                           </form>
                        <?php endif; ?>
                     </div>
                     <div class="box-body">
                        <div class="p-3 border-bottom">
                           <div class="position-relative icon-form-control mb-2">
                              <a href="mailto:<?php echo $this->session->userdata('email'); ?>" target="_blank"><i class="feather-mail position-absolute text-success"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('email'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-2">
                              <a href="tel:<?php echo $this->session->userdata('phone_number'); ?>" target="_blank"><i class="feather-phone position-absolute text-warning"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('phone_number'); ?>" type="text" class="form-control">
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3 text text-center">
                        <h6 class="m-0">Your Handles & Repostories</h6>
                        <?php if($this->session->userdata('show_medias') == "Show"): ?>
                           <p class="mb-0 mt-0 small"> Handles and Repostories are now visible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="medias">
                              <input type="hidden" name="content" value="Hide">
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hide handles</button>
                           </form>
                        <?php else: ?>
                           <p class="mb-0 mt-0 small"> Handles and Repostories are now Invisible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="medias">
                              <input type="hidden" name="content" value="Show">
                              <button type="submit" class="btn btn-outline-success btn-sm">Show handles</button>
                           </form>
                        <?php endif; ?>
                     </div>
                     <div class="box-body">
                        <div class="p-3 border-bottom">
                           <div class="position-relative icon-form-control mb-2">
                              <a href="<?php echo $this->session->userdata('user_website'); ?>" target="_blank"><i class="feather-link position-absolute text-success"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_website'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-2">
                              <a href="<?php echo $this->session->userdata('user_instagram'); ?>" target="_blank"><i class="feather-instagram position-absolute text-warning"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_instagram'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-2">
                              <a href="<?php echo $this->session->userdata('user_facebook'); ?>" target="_blank"><i class="feather-facebook position-absolute text-primary"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_facebook'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-2">
                              <a href="<?php echo $this->session->userdata('user_twitter'); ?>" target="_blank"><i class="feather-twitter position-absolute text-info"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_twitter'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-2">
                              <a href="<?php echo $this->session->userdata('user_youtube'); ?>" target="_blank"><i class="feather-youtube position-absolute text-danger"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_youtube'); ?>" type="text" class="form-control">
                           </div>
                           <div class="position-relative icon-form-control mb-0">
                              <a href="<?php echo $this->session->userdata('user_github'); ?>" target="_blank"><i class="feather-github position-absolute text-dark"></i></a>
                              <input disabled value="<?php echo $this->session->userdata('user_github'); ?>" type="text" class="form-control">
                           </div>
                        </div>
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
                        <h6 class="m-0">Your Bio : Description</h6>
                        <p class="mb-0 mt-0 small text text-center"> Your Bio will always be visible for the public </p>
                     </div>
                     <div class="box-body p-3">
                        <p><?php echo $this->session->userdata('user_bio'); ?></p>
                     </div>
                  </div>

                  <?php if($this->session->userdata('user_id')): ?>
                     <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    <form action="<?php echo base_url();?>home/upload_post/" method="POST" enctype="multipart/form-data">
                     <input type="hidden" name="current" value="profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                    <div class="box shadow-sm border rounded bg-white mb-3 osahan-share-post">
                        <ul class="nav nav-justified border-bottom osahan-line-tab" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#!" role="tab" aria-controls="home" aria-selected="true"><i class="feather-edit"></i> Publish a Post </a>
                            </li>
                            <!-- <li class="nav-item">
                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="index.html#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="feather-image"></i> Upload a photo</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" id="contact-tab" data-toggle="tab" href="index.html#contact" role="tab" aria-controls="contact" aria-selected="false"><i class="feather-clipboard"></i> Write an article</a>
                            </li> -->
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="p-3 d-flex align-items-center w-100" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div class="w-100">
                                    <textarea name="post_description" placeholder="What's on your mind?" class="form-control border-0 p-0 shadow-none" rows="3"></textarea>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="border-top p-3 d-flex align-items-center">
                            <div class="mr-auto">
                                <!-- Clickable Image -->
                                <img id="previewImage" src="<?php echo base_url();?>assets/img/posts/upload_image.jpg" 
                                    class="img-fluid mt-2" width="50px" alt="Post Image" style="cursor: pointer;">
                                <!-- Hidden File Input -->
                                <input type="file" name="userfile" id="postImageInput" class="d-none" accept="image/*">
                            </div>
                            <div class="flex-shrink-1">
                                <small class="badge badge-dark badg-sm">
                                    <select name="privacy" class="form-control form-control-sm">
                                        <option value="public">Public</option>
                                        <!-- <option value="friends">Only Friends</option> -->
                                        <option value="private">Private</option>
                                    </select>
                                </small>
                                <button type="submit" class="btn btn-outline-primary btn-sm">Publish Post</button>
                            </div>
                        </div>
                    </div>
                    </form>
                    <?php endif; ?>
                  
                  <!-- Countries and languages -->
                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Your Country, Address & Language</h6>
                        <?php if($this->session->userdata('show_countries') == "Show"): ?>
                           <p class="mb-0 mt-0 small"> Your Countries, Locations & Main Language are now visible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="countries">
                              <input type="hidden" name="content" value="Hide">
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hide this content</button>
                           </form>
                        <?php else: ?>
                           <p class="mb-0 mt-0 small"> Your Countries, Locations & Main Language are now Invisible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="countries">
                              <input type="hidden" name="content" value="Show">
                              <button type="submit" class="btn btn-outline-success btn-sm">Show this content</button>
                           </form>
                        <?php endif; ?>
                     </div>
                     <div class="box-body">
                        <table class="table table-borderless mb-0">
                           <tbody>
                              <tr class="border-bottom">
                                 <th class="p-3">Home Country :</th>
                                 <td class="p-3"><?php echo $this->session->userdata('home_country'); ?></td>
                              </tr>
                              <tr class="border-bottom">
                                 <th class="p-3">Current Country :</th>
                                 <td class="p-3"><?php echo $this->session->userdata('current_country'); ?></td>
                              </tr>
                              <tr class="border-bottom">
                                 <th class="p-3">Your Location :</th>
                                 <td class="p-3"><?php echo $this->session->userdata('user_location'); ?></td>
                              </tr>
                              <tr class="border-bottom">
                                 <th class="p-3">Your main Language :</th>
                                 <td class="p-3"><?php echo $this->session->userdata('main_language'); ?></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>



                  <?php foreach($my_posts as $post): ?>
                  <?php if($post->user_id == $this->session->userdata('user_id')): ?>
                  <div class="box shadow-sm border rounded bg-white mb-3 osahan-post">
                     
                     <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                        <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                        <div class="dropdown-list-image mr-3">
                           <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $user_profile['profile_image']; ?>" alt="">
                           <!-- <div class="status-indicator bg-success"></div> -->
                        </div>
                        </a>
                        <div class="font-weight-bold">
                           <div class="small text-gray-500">Posted By:</div>
                           <!-- <div class="text-truncate"><a href="<?php //echo base_url();?>profile/my_profile/<?php //echo $this->session->userdata('user_id'); ?>"><?php //echo $this->session->userdata('first_name')." ".$this->session->userdata('last_name');?></a></div> -->
                           <div class="text-truncate"><a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">You</a></div>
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
                                 <form action="<?php echo base_url();?>posts/delete_my_post/" method="POST">
                                    <input type="hidden" name="post_id" value="<?php echo $post->post_id; ?>">
                                    <input type="hidden" name="img" value="<?php echo $post->post_image; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm mr-1">Delete Post</button>
                                    <a href="<?php echo base_url();?>posts/view_post/<?php echo $post->post_id; ?>" class="btn btn-dark btn-sm mr-1">View Post</a>
                                 </form>
                            </div>
                  </div>
                  <?php endif; ?>
                  <?php endforeach; ?>


                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Your Experience</h6>
                        <?php if($this->session->userdata('show_experience') == "Show"): ?>
                           <p class="mb-0 mt-0 small"> Your Experiences are now visible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="experience">
                              <input type="hidden" name="content" value="Hide">
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hide experience</button>
                           </form>
                        <?php else: ?>
                           <p class="mb-0 mt-0 small"> Your Experiences are now Invisible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="experience">
                              <input type="hidden" name="content" value="Show">
                              <button type="submit" class="btn btn-outline-success btn-sm">Show experience</button>
                           </form>
                        <?php endif; ?>
                     </div>

                     <?php if(!empty($experience)): ?>
                     <?php foreach($experience as $exp): ?>
                        <div class="box-body p-3 border-bottom">
                           <div class="d-flex align-items-top job-item-header pb-2">
                              <div class="mr-2">
                                 <h6 class="font-weight-bold text-dark mb-0"><?php echo $exp->eperience_title; ?></h6>
                                 <div class="text-truncate text-primary"><?php echo $exp->eperience_company; ?></div>
                                 <div class="small text-gray-500"><?php echo $exp->eperience_start_date; ?> <span class="text text-muted"> to </span> <?php echo $exp->eperience_end_date; ?></div>
                              </div>
                              <img class="img-fluid ml-auto mb-auto" src="img/l3.png" alt="">
                           </div>
                           <p class="mb-0"><?php echo $exp->eperience_description; ?></p>
                        </div>
                     <?php endforeach; ?>
                     <?php endif; ?>

                  </div>


                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Your Education</h6>
                        <?php if($this->session->userdata('show_education') == "Show"): ?>
                           <p class="mb-0 mt-0 small"> Your Education history is now visible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="education">
                              <input type="hidden" name="content" value="Hide">
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hide education</button>
                           </form>
                        <?php else: ?>
                           <p class="mb-0 mt-0 small"> Your Education history is now Invisible for the Public </p>
                           <form action="<?php echo base_url();?>profile/show_or_hide_content/" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="colum" value="education">
                              <input type="hidden" name="content" value="Show">
                              <button type="submit" class="btn btn-outline-success btn-sm">Show education</button>
                           </form>
                        <?php endif; ?>
                     </div>

                     <?php if(!empty($education)): ?>
                     <?php foreach($education as $edu): ?>
                     <div class="box-body p-3 border-bottom">
                        <div class="d-flex align-items-top job-item-header pb-2">
                           <div class="mr-2">
                              <h6 class="font-weight-bold text-dark mb-0"><?php echo $edu->school_name; ?></h6>
                              <div class="text-truncate text-primary"><?php echo $edu->course; ?></div>
                              <div class="small text-gray-500"><?php echo $edu->school_start_date; ?> <span class="text text-muted"> to </span> <?php echo $edu->school_end_date; ?></div>
                           </div>
                           <img class="img-fluid ml-auto mb-auto" src="img/e1.png" alt="">
                        </div>
                        <p class="mb-0"><?php echo $edu->edu_description; ?></p>
                     </div>
                     <?php endforeach; ?>
                     <?php endif; ?>

                  </div>


               </main>



               
               <aside class="col col-xl-3 order-xl-3 col-lg-12 order-lg-3 col-12">

               <div class="box shadow-sm mb-3 rounded bg-white ads-box text-center overflow-hidden">
                     <!-- <img src="img/ads1.png" class="img-fluid" alt="Responsive image"> -->
                     <div class="p-3 border-bottom">
                        <h6 class="font-weight-bold text-gold">Other Info</h6>
                        <p class="mb-0 text-muted"><strong>Gender : </strong><span><?php echo $this->session->userdata('gender');?></span></p>
                        <p class="mb-0 text-muted"><strong>Date of Birth : </strong><span><?php echo $this->session->userdata('birth_date');?></span></p>
                     </div>
                     <!-- <div class="p-3">
                        <button type="button" class="btn btn-outline-gold pl-4 pr-4"> ACTIVATE </button>
                     </div> -->
                  </div>
                  
                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Other Users on Platform</h6>
                     </div>
                     <div class="box-body p-3">

                        <!-- Scrollable container -->
                        <div style="max-height: 900px; overflow-y: auto;">
                           <?php foreach($users as $other): ?>
                           <?php if($other->user_id != $this->session->userdata('user_id')): ?>
                           <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                              <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>">
                                 <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $other->profile_image; ?>" alt="">
                                 </div>
                              </a>
                              <div class="font-weight-bold mr-2">
                                 <div class="text-truncate">
                                    <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>">
                                       <?php echo $other->first_name.' '.$other->last_name; ?>
                                    </a>
                                 </div>
                                    <div class="small text-gray-500"><span class="text text-muted"><?php echo $other->user_roll; ?></span></div>
                                    </div>
                                       <!-- <span class="ml-auto">
                                          <form action="<?php echo base_url();?>friends/add_friend" method="POST">
                                             <input type="hidden" name="tag" value="/">
                                             <input type="hidden" name="friend_id" value="<?php echo $other->user_id; ?>">
                                             <input type="hidden" name="full_name" value="<?php echo $other->first_name.' '.$other->last_name; ?>">
                                             <input type="hidden" name="img" value="<?php echo $other->profile_image; ?>">
                                             <button type="submit" class="btn btn-outline-dark btn-sm">
                                                <i class="feather-user-plus"></i>
                                             </button>
                                          </form>
                                       </span> -->

                                    </div>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                 </div>
                                 


                     </div>
                  </div>






                  <!-- <a href="job-profile.html">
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
                  </a> -->
               </aside>