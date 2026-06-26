<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="description" content="">
      <meta name="author" content="">

      <?php if($this->session->userdata('master')): ?>
      <link rel="icon" type="image/png" href="<?php echo base_url();?>assets/img/page/page1.png">
      <title>| HEY | MASTER | USER</title>
      <?php endif; ?>
      <?php if($this->session->userdata('user_id')): ?>
      <link rel="icon" type="image/png" href="<?php echo base_url();?>assets/img/page/page0.png">
      <title>| HEY | <?php echo strtoupper($this->session->userdata('first_name').' '.$this->session->userdata('last_name'))?></title>
      <?php endif; ?>
      <?php if($this->session->userdata('company_logged_in')): ?>
      <link rel="icon" type="image/png" href="<?php echo base_url();?>assets/img/page/page1.png">
      <title>| HEY | <?php echo strtoupper($this->session->userdata('company_name')); ?></title>
      <?php endif; ?>

      <!-- Slick Slider -->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/vendor/slick/slick.min.css"/>
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/vendor/slick/slick-theme.min.css"/>
      <!-- Feather Icon-->
      <link href="<?php echo base_url();?>assets/vendor/icons/feather.css" rel="stylesheet" type="text/css">
      <!-- Bootstrap core CSS -->
      <link href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
      <!-- Custom styles for this template -->
      <?php if($this->session->userdata('master')): ?>
      <link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">
      <?php endif; ?>
      <?php if($this->session->userdata('company_logged_in')): ?>
      <link href="<?php echo base_url();?>assets/css/<?php echo $this->session->userdata('company_style');?>.css" rel="stylesheet">
      <?php endif; ?>
      <?php if($this->session->userdata('user_logged_in')): ?>
      <link href="<?php echo base_url();?>assets/css/<?php echo $this->session->userdata('user_style');?>.css" rel="stylesheet">
      <?php endif; ?>
      <!-- <link href="<?php echo base_url();?>assets/css/style_light.css" rel="stylesheet"> -->
      <link href="<?php echo base_url();?>assets/js/contents.css" rel="stylesheet">
      <!-- Bootstrap CSS (required) -->
      <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet"> -->
      <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
   </head>
   <body>
      <!-- Navigation -->
      <nav class="navbar navbar-expand navbar-dark bg-dark osahan-nav-top p-0">
         <div class="container">

            <?php if($this->session->userdata('master')): ?>
               <a class="navbar-brand mr-2" href="<?php echo base_url();?>home">
                  <img src="<?php echo base_url();?>assets/img/page/company_hobes.png" alt="">
               </a>
               <a href="<?php echo base_url();?>subscriptions" target="_blank" class="btn btn-outline-success btn-sm">Subscription</a>
               <a href="<?php echo base_url();?>profile/send_reminders" target="_blank" class="btn btn-warning btn-sm">Send Reminders</a>
            <?php endif; ?>
            <?php if($this->session->userdata('user_id')): ?>
               <a class="navbar-brand mr-2" href="<?php echo base_url();?>home">
                  <img src="<?php echo base_url();?>assets/img/page/page0.png" alt="">
               </a>
               <a href="<?php echo base_url();?>subscriptions" target="_blank" class="btn btn-outline-success btn-sm">Subscription</a>
            <?php endif; ?>
            <?php if($this->session->userdata('company_logged_in')): ?>
               <a class="navbar-brand mr-2" href="<?php echo base_url();?>home">
                  <img src="<?php echo base_url();?>assets/img/page/company_hobes.png" alt="">
               </a>
               <a href="<?php echo base_url();?>subscriptions" target="_blank" class="btn btn-outline-success btn-sm">Subscription</a>
            <?php endif; ?>
            <!-- <form class="d-none d-sm-inline-block form-inline mr-auto my-2 my-md-0 mw-100 navbar-search">
               <div class="input-group">
                  <input type="text" class="form-control shadow-none border-0" placeholder="Search people, jobs & more..." aria-label="Search" aria-describedby="basic-addon2">
                  <div class="input-group-append">
                     <button class="btn" type="button">
                     <i class="feather-search"></i>
                     </button>
                  </div>
               </div>
            </form> -->
            <?php //if($this->session->userdata('user_id')): ?>
               <span class="text text-success"> <?php //echo $this->session->userdata('first_name')." ".$this->session->userdata('last_name');?> </span>
            <?php //endif; ?>
            <?php //if($this->session->userdata('company_id')): ?>
               <span class="text text-success"> <?php //echo $this->session->userdata('company_name'); ?> </span>
            <?php //endif; ?>
            <ul class="navbar-nav ml-auto d-flex align-items-center">
               <!-- Nav Item - Search Dropdown (Visible Only XS) -->
               <!-- <li class="nav-item dropdown no-arrow d-sm-none">
                  <a class="nav-link dropdown-toggle" href="<?php echo base_url();?>assets/index.html#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="feather-search mr-2"></i>
                  </a>

                  <div class="dropdown-menu dropdown-menu-right p-3 shadow-sm animated--grow-in" aria-labelledby="searchDropdown">
                     <form class="form-inline mr-auto w-100 navbar-search">
                        <div class="input-group">
                           <input type="text" class="form-control border-0 shadow-none" placeholder="Search people, jobs and more..." aria-label="Search" aria-describedby="basic-addon2">
                           <div class="input-group-append">
                              <button class="btn" type="button">
                              <i class="feather-search"></i>
                              </button>
                           </div>
                        </div>
                     </form>
                  </div>
               </li> -->
               
               <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url();?>jobs"><i class="feather-briefcase mr-2 text-success"></i><span class="d-none d-lg-inline">Jobs</span></a>
               </li>

               <?php if($this->session->userdata('company_logged_in')): ?>
                  <li class="nav-item" data-toggle="modal" data-target=".postJobModal">
                     <a class="nav-link" href="#!"><i class="feather-briefcase mr-2"></i><span class="d-none d-lg-inline">Post a Job</span></a>
                  </li>
               <?php endif;  ?>
               <!-- <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url();?>assets/connection.html"><i class="feather-users mr-2"></i><span class="d-none d-lg-inline">Connection</span></a>
               </li> -->
               <!-- <li class="nav-item dropdown mr-2">
                  <a class="nav-link dropdown-toggle pr-0" href="<?php echo base_url();?>assets/index.html#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="feather-file-text mr-2"></i><span class="d-none d-lg-inline">Pages</span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow-sm">
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/jobs.html"><i class="feather-briefcase mr-1"></i> Jobs</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/profile.html"><i class="feather-user mr-1"></i> Profile</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/connection.html"><i class="feather-users mr-1"></i> Connection</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/company-profile.html"><i class="feather-user-plus mr-1"></i> Company Profile</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/job-profile.html"><i class="feather-globe mr-1"></i> Job Profile</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/messages.html"><i class="feather-message-circle mr-1"></i> Messages</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/notifications.html"><i class="feather-bell mr-1"></i> Notifications</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/not-found.html"><i class="feather-alert-triangle mr-1"></i> 404 Not Found</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/faq.html"><i class="feather-help-circle mr-1"></i> FAQ</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/terms.html"><i class="feather-book mr-1"></i> Terms</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/privacy.html"><i class="feather-list mr-1"></i> Privacy</a><a class="dropdown-item" href="<?php echo base_url();?>assets/blog.html"><i class="feather-book mr-1"></i> Blog</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/blog-single.html"><i class="feather-book-open mr-1"></i> Blog Single</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/contact.html"><i class="feather-mail mr-1"></i> Contact</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/pricing.html"><i class="feather-credit-card mr-1"></i> Pricing</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/maintence.html"><i class="feather-clock mr-1"></i> Maintence</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/coming-soon.html"><i class="feather-cloud mr-1"></i> Coming Soon</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/components.html"><i class="feather-list mr-1"></i> Components</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/sign-in.html"><i class="feather-log-in mr-1"></i> Sign In</a>
                     <a class="dropdown-item" href="<?php echo base_url();?>assets/sign-up.html"><i class="feather-lock mr-1"></i> Sign Up</a>
                  </div>
               </li> -->
               <!-- <li class="nav-item dropdown no-arrow mx-1 osahan-list-dropdown">
                  <a class="nav-link dropdown-toggle" href="<?php echo base_url();?>assets/index.html#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                     <i class="feather-message-square"></i>
                     <span class="badge badge-danger badge-counter">0</span>
                  </a>
                  <div class="dropdown-list dropdown-menu dropdown-menu-right shadow-sm">
                     <h6 class="dropdown-header">
                        Message Center
                     </h6>
                     <a class="dropdown-item text-center small text-gray-500" href="<?php echo base_url();?>assets/notifications.html">Show All Messages</a>
                  </div>
               </li> -->
               <!-- <li class="nav-item dropdown no-arrow mx-1 osahan-list-dropdown">
                  <a class="nav-link dropdown-toggle" href="<?php echo base_url();?>assets/index.html#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                     <i class="feather-bell"></i>
                     <span class="badge badge-info badge-counter">0</span>
                  </a>
                  <div class="dropdown-list dropdown-menu dropdown-menu-right shadow-sm">
                     <h6 class="dropdown-header">
                        Alerts Center
                     </h6>
                     <a class="dropdown-item text-center small text-gray-500" href="<?php echo base_url();?>assets/notifications.html">Show All Alerts</a>
                  </div>
               </li> -->
               <!-- Nav Item - User Information -->
               <?php if($this->session->userdata('master_id')): ?>
               <li class="nav-item dropdown no-arrow ml-1 osahan-profile-dropdown">
                  <a class="nav-link dropdown-toggle pr-0" href="#!" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <img class="img-profile rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>">
                  </a>

                  <!-- Dropdown - User Information -->
                  <div class="dropdown-menu dropdown-menu-right shadow-sm">
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>"><i class="feather-user mr-1"></i>Account</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>"><i class="feather-edit mr-1"></i> Edit Profile</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>admin/subscriptions_list"><i class="feather-check-circle mr-1"></i> Subscriptions List </a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>users/master_logout"><i class="feather-log-out mr-1"></i> Logout</a>
                  </div>
               </li>
               <?php endif; ?>

               <?php if($this->session->userdata('user_id')): ?>
               <li class="nav-item dropdown no-arrow ml-1 osahan-profile-dropdown">
                  <a class="nav-link dropdown-toggle pr-0" href="#!" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <img class="img-profile rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>">
                  </a>

                  <!-- Dropdown - User Information -->
                  <div class="dropdown-menu dropdown-menu-right shadow-sm">
                     <div class="p-3 d-flex align-items-center">
                        <div class="dropdown-list-image mr-3">
                           <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="">
                           <div class="status-indicator bg-success"></div>
                        </div>

                        <div class="font-weight-bold">
                           <div class="text-truncate"><?php echo $this->session->userdata('first_name')." ". $this->session->userdata('last_name');?></div>
                           <div class="small text-gray-500"><?php echo $this->session->userdata('user_roll');?></div>
                        </div>
                        
                     </div>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id');?>"><i class="feather-user mr-1"></i> My Account</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>profile/edit_profile/<?php echo $this->session->userdata('user_id');?>"><i class="feather-edit mr-1"></i> Edit Profile</a>
                     <div class="dropdown-divider"></div>
                     <?php if($this->session->userdata('user_style') == 'style'): ?>
                        <a class="dropdown-item" href="<?php echo base_url();?>profile/theme/light"><i class="feather-sun mr-1"></i> Light Mode </a>
                     <?php else:?>
                        <a class="dropdown-item" href="<?php echo base_url();?>profile/theme/dark"><i class="feather-moon mr-1"></i> Dark Mode </a>
                     <?php endif;?>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>jobs/my_jobs/<?php echo $this->session->userdata('user_id');?>"><i class="feather-briefcase mr-1"></i> My Jobs</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>users/logout"><i class="feather-log-out mr-1"></i> Logout</a>
                  </div>
               </li>
               <?php endif; ?>
               <?php if($this->session->userdata('company_id')): ?>
               <li class="nav-item dropdown no-arrow ml-1 osahan-profile-dropdown">
                  <a class="nav-link dropdown-toggle pr-0" href="#!" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <img class="img-profile rounded-circle" src="<?php echo base_url();?>assets/img/companies/<?php echo $this->session->userdata('company_logo');?>">
                  </a>

                  <!-- Dropdown - User Information -->
                  <div class="dropdown-menu dropdown-menu-right shadow-sm">
                     <div class="p-3 d-flex align-items-center">
                        <div class="dropdown-list-image mr-3">
                           <img class="rounded-circle" src="<?php echo base_url();?>assets/img/companies/<?php echo $this->session->userdata('company_logo');?>" alt="">
                           <div class="status-indicator bg-success"></div>
                        </div>

                        <div class="font-weight-bold">
                           <div class="text-truncate"><?php echo $this->session->userdata('company_name');?></div>
                           <div class="small text-gray-500"><?php echo $this->session->userdata('company_role');?></div>
                        </div>
                        
                     </div>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>companies/my_company/<?php echo $this->session->userdata('company_id');?>"><i class="feather-home mr-1"></i> Company Profile</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>companies/edit_company/<?php echo $this->session->userdata('company_id');?>"><i class="feather-edit mr-1"></i> Edit Company Profile</a>
                     <div class="dropdown-divider"></div>
                     <?php if($this->session->userdata('company_style') == 'style'): ?>
                        <a class="dropdown-item" href="<?php echo base_url();?>companies/theme/light"><i class="feather-sun mr-1"></i> Light Mode </a>
                     <?php else:?>
                        <a class="dropdown-item" href="<?php echo base_url();?>companies/theme/dark"><i class="feather-moon mr-1"></i> Dark Mode </a>
                     <?php endif;?>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?php echo base_url();?>users/company_logout"><i class="feather-log-out mr-1"></i> Logout </a>
                  </div>
               </li>
               <?php endif; ?>
            </ul>
         </div>
      </nav>


                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('old_password_error')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('old_password_error'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('old_password_error'); ?>
                    <?php endif ;?>

                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('passwords_dont_match')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('passwords_dont_match'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('passwords_dont_match'); ?>
                    <?php endif ;?>

                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('job_application_sent')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('job_application_sent'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('job_application_sent'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('attach_cv')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('attach_cv'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('attach_cv'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('dont_apply_twice')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('dont_apply_twice'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('dont_apply_twice'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('application_approved')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('application_approved'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('application_approved'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('application_not_approved')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('application_not_approved'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('application_not_approved'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('post_required')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('post_required'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('post_required'); ?>
                    <?php endif ;?>

                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('validation_error')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('validation_error'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('validation_error'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('no_file_selected')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('no_file_selected'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('no_file_selected'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('email_failed')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('email_failed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('email_failed'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('user_subscribed')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('user_subscribed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('user_subscribed'); ?>
                    <?php endif ;?>

                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('please_subscribe')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('please_subscribe'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('please_subscribe'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('not_company_subscription')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('not_company_subscription'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('not_company_subscription'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('not_user_subscription')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('not_user_subscription'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('not_user_subscription'); ?>
                    <?php endif ;?>
                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('posts_limit')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('posts_limit'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('posts_limit'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('only_master_approve_subscription')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('only_master_approve_subscription'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('only_master_approve_subscription'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('only_master_approve_subscription')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('only_master_approve_subscription'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('only_master_approve_subscription'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_approved')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_approved'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_approved'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_not_approved')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_not_approved'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_not_approved'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_pending')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_pending'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_pending'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_not_pending')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_not_pending'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_not_pending'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_rejected')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_rejected'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_rejected'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_not_rejected')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_not_rejected'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_not_rejected'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('subscription_deleted')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('subscription_deleted'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('subscription_deleted'); ?>
                    <?php endif ;?>

                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('no_users_reminded')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('no_users_reminded'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('no_users_reminded'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('users_reminded')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('users_reminded'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('users_reminded'); ?>
                    <?php endif ;?>


      <div class="py-4">
         <div class="container">
            <div class="row">
               