<?php if($this->session->userdata('user_id')): ?>
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <h4 class="text-white candidates-profile-name mb-2"><?php echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4>
               </div>
            </div>
      </div>
   </div>
</section>
<!-- end home -->
<?php endif; ?>







    <!-- CREATE RESUME START -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark">General Information</h5>
                </div>
            </div>


            <form action="<?php echo base_url();?>profile/update_profile/<?php echo $this->session->userdata('user_id');?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-4">
                    <div class="job-detail mt-2 p-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="resume-user mb-5">
                                    <!-- <i class="mdi mdi-account text-white"></i> -->
                                    <!-- <img id="profilePreview" src="<?php echo base_url();?>assets/img/users/profile/<?php //echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                                    <img id="profilePreview"
                                       src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>"
                                       class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"
                                       style="cursor:pointer;">
                                    <input id="fileAttachmentBtn" name="userfile" type="file" class="d-none">
                                    <input name="img" type="hidden" value="<?php echo $this->session->userdata('profile_image');?>">
                                </div>
                            </div>
                        </div>

                        <div class="custom-form">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="first-name" class="text-muted"><small> (Recovery Key) please treat it as password </small><span class="text-success">*</span></label>
                                            <input id="recovery_key" type="text" class="form-control resume" value="<?php echo $this->session->userdata('hey_key');?>" disabled placeholder="Your Recovery Key">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="frist-name" class="text-muted"><small> Your Address (Location) </small><span class="text-success">*</span></label>
                                            <textarea id="frist-name" type="text" name="user_location" class="form-control resume" placeholder="Your Address"><?php echo $this->session->userdata('user_location');?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="first-name" class="text-muted"><small> First Name </small><span class="text-success">*</span></label>
                                            <input id="first-name" type="text" class="form-control resume" name="first_name" value="<?php echo $this->session->userdata('first_name');?>" placeholder="First Name">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="last-name" class="text-muted"><small> Last Name </small><span class="text-success">*</span></label>
                                            <input id="last-name" type="text" class="form-control resume" name="last_name" value="<?php echo $this->session->userdata('last_name');?>" placeholder="Last Name">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="date-of-birth" class="text-muted"><small>Date Of Birth</small><span class="text-success">*</span></label>
                                            <input id="date-of-birth" type="date" name="birth_date" class="form-control resume"value="<?php echo $this->session->userdata('birth_date');?>" placeholder="13-02-1999">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                          <div class="form-group app-label">
                                             <label for="marital-status" class="text-muted"><small>Gender</small><span class="text-success">*</span></label>
                                             <div class="form-button">
                                                <select class="nice-select" name="gender">
                                                   <option value="<?php echo $this->session->userdata('gender');?>"><?php echo $this->session->userdata('gender');?></option>
                                                   <option value="Male">Male</option>
                                                   <option value="Female">Female</option>
                                                </select>
                                             </div>
                                          </div>
                                    </div>

                                </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="job-detail mt-2 p-4">
                        <div class="custom-form">
                           <div class="row">
                              <div class="col-md-12">
                                    <div class="form-group app-label">
                                       <label for="bio" class="text-muted"><small> Your Bio </small><span class="text-success">*</span></label>
                                       <textarea id="bio" type="text" name="user_bio" class="form-control resume summernote" placeholder="Your Bio"><?php echo $this->session->userdata('user_bio');?></textarea>
                                    </div>
                              </div>

                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="last-name" class="text-muted"><small> Email </small><span class="text-success">*</span></label>
                                       <input id="email" type="text" class="form-control resume" name="email" value="<?php echo $this->session->userdata('email');?>" placeholder="Email">
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="last-name" class="text-muted"><small> Phone Number </small><span class="text-success">*</span></label>
                                       <input id="phone_number" type="text" class="form-control resume" name="phone_number" value="<?php echo $this->session->userdata('phone_number');?>" placeholder="Phone Number">
                                    </div>
                              </div>
                              <div class="col-md-12">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> Are you currently working somewhere? Write something down </small><span class="text-success">*</span></label>
                                       <input id="organization" type="text" class="form-control resume" name="user_organization" value="<?php echo $this->session->userdata('user_organization');?>" placeholder="Your Organization">
                                    </div>
                              </div>
                              <div class="col-md-12">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> What are you good at? (Your Role) </small><span class="text-success">*</span></label>
                                       <input id="role" type="text" class="form-control resume" name="user_roll" value="<?php echo $this->session->userdata('user_roll');?>" placeholder="Your Role">
                                    </div>
                              </div>
                              <div class="col-md-4">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> Main language </small><span class="text-success">*</span></label>
                                       <input id="language" type="text" class="form-control resume" name="main_language" value="<?php echo $this->session->userdata('main_language');?>" placeholder="Main language">
                                    </div>
                              </div>

                              <div class="col-md-4">
                                 <div class="form-group app-label">
                                    <label for="marital-status" class="text-muted"><small>Home country</small><span class="text-success">*</span></label>
                                    <div class="form-button">
                                       <select class="form-control" name="home_country">
                                             <option value="<?php echo $this->session->userdata('home_country'); ?>"><?php echo $this->session->userdata('home_country'); ?></option>
                                          <?php foreach($countries as $country): ?>
                                             <option value="<?php echo $country->country_name; ?>"><?php echo $country->country_name; ?></option>
                                          <?php endforeach; ?>
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-md-4">
                                 <div class="form-group app-label">
                                    <label for="marital-status" class="text-muted"><small>Current country</small><span class="text-success">*</span></label>
                                    <div class="form-button">
                                       <select class="form-control" name="current_country">
                                             <option value="<?php echo $this->session->userdata('current_country'); ?>"><?php echo $this->session->userdata('current_country'); ?></option>
                                          <?php foreach($countries as $country): ?>
                                             <option value="<?php echo $country->country_name; ?>"><?php echo $country->country_name; ?></option>
                                          <?php endforeach; ?>
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              <?php if($count_user_subscriptions == 0): ?>
                              <!-- <div class="col-lg-12"> -->
                                 <div class="col-sm-4 col-md-12 mb-3 mb-sm-6">
                                    <div class="js-form-message">
                                       <div class="form-group">
                                          <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target="#saveChanges"> Save Changes </button>
                                       </div>
                                    </div>
                                 </div>
                              <!-- </div> -->
                              <?php endif; ?>

                              
                           </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($count_user_subscriptions > 0): ?>
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-5">Control Information visibility</h5>
                </div>
            </div>
            <?php else: ?>
               <div class="row">
                  <div class="col-lg-12">
                     <h5 class="text-dark mt-5"><small class="text text-success"> Unlock the following Features and Offers such as (Controlling your visibity) to top Employers and more ! <a href="<?php echo base_url();?>subscriptions" target="_blank">Unlock...</a></small></h5>
                  </div>
               </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-4">
                    <div class="job-detail mt-2 p-4">
                        <div class="custom-form">






                     <!-- <div class="border rounded bg-white mb-3"> -->
                     <div class="box-title border-bottom p-3 text text-center">
                        <h6 class="m-0">Your Handles & Repostories</h6>
                     </div>
                     <?php if($count_user_subscriptions > 0): ?>
                     <!-- <div class="box-body">
                        <div class="p-3 border-bottom"> -->
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-2">
                                 <label for="website" class="text-muted"><small>Your website</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_website'); ?>" target="_blank"><i class="feather-link position-absolute text-success"></i></a> -->
                                 <input name="user_website" value="<?php echo $this->session->userdata('user_website'); ?>" type="url" placeholder="Your Website" class="form-control">
                              </div>
                           </div>

                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-2">
                                 <label for="instagram" class="text-muted"><small>Your instagram</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_instagram'); ?>" target="_blank"><i class="feather-instagram position-absolute text-warning"></i></a> -->
                                 <input name="user_instagram" value="<?php echo $this->session->userdata('user_instagram'); ?>" type="text" placeholder="Your Instagram" class="form-control">
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-2">
                                 <label for="facebook" class="text-muted"><small>Your facebook</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_facebook'); ?>" target="_blank"><i class="feather-facebook position-absolute text-success"></i></a> -->
                                 <input name="user_facebook" value="<?php echo $this->session->userdata('user_facebook'); ?>" type="text" placeholder="Your Facebook" class="form-control">
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-2">
                                 <label for="twitter" class="text-muted"><small>Your twitter (X)</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_twitter'); ?>" target="_blank"><i class="feather-twitter position-absolute text-info"></i></a> -->
                                 <input name="user_twitter" value="<?php echo $this->session->userdata('user_twitter'); ?>" type="text" placeholder="Your Twiiter/X" class="form-control">
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-2">
                                 <label for="youtube" class="text-muted"><small>Your youtube</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_youtube'); ?>" target="_blank"><i class="feather-youtube position-absolute text-success"></i></a> -->
                                 <input name="user_youtube" value="<?php echo $this->session->userdata('user_youtube'); ?>" type="text" placeholder="Your YouTube" class="form-control">
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="position-relative icon-form-control mb-0">
                                 <label for="git" class="text-muted"><small>Your github</small><span class="text-success">*</span></label>
                                 <!-- <a href="<?php echo $this->session->userdata('user_github'); ?>" target="_blank"><i class="feather-github position-absolute text-dark"></i></a> -->
                                 <input name="user_github" value="<?php echo $this->session->userdata('user_github'); ?>" type="text" placeholder="Your GitHub" class="form-control">
                              </div>
                           </div>
                        </div>
                        <!-- </div>
                     </div> -->
                     <?php endif; ?>
                  <!-- </div> -->




                        </div>
                    </div>
                </div>



                <div class="col-lg-8">
                    <div class="job-detail mt-2 p-4">
                        <div class="custom-form">
                     <!-- <div class="border rounded bg-white mb-3"> -->
                     <div class="box-title border-bottom p-3 text text-center">
                        <h6 class="m-0">Let top Employers find you easly</h6>
                     </div>



                           <?php if($count_user_subscriptions > 0): ?>
                                <!-- Input -->
                              <div class="row">
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Education Visibility</small>
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_education">
                                          <option value="<?php echo $this->session->userdata('show_education'); ?>"><?php echo $this->session->userdata('show_education'); ?></option>
                                            <option value="Hide">Hide Education Details</option>
                                            <option value="Show">Show Education Details</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Countries & Location Visibility</small>
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_countries">
                                          <option value="<?php echo $this->session->userdata('show_countries'); ?>"><?php echo $this->session->userdata('show_countries'); ?></option>
                                            <option value="Hide">Hide Countries and Location Details</option>
                                            <option value="Show">Show Countries and Location Details</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Quick Contacts Visibility</small>                                  
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_contacts">
                                          <option value="<?php echo $this->session->userdata('show_contacts'); ?>"><?php echo $this->session->userdata('show_contacts'); ?></option>
                                            <option value="Hide">Hide Quick Contacts</option>
                                            <option value="Show">Show Quick Contacts</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Your Experience Visibility</small>                                 
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_experience">
                                          <option value="<?php echo $this->session->userdata('show_experience'); ?>"><?php echo $this->session->userdata('show_experience'); ?></option>
                                            <option value="Hide">Hide Your Experience Details</option>
                                            <option value="Show">Show Your Experience Details</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Media Handles Visibility</small>                                 
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_medias">
                                          <option value="<?php echo $this->session->userdata('show_medias'); ?>"><?php echo $this->session->userdata('show_medias'); ?></option>
                                            <option value="Hide">Hide Your Media Handles</option>
                                            <option value="Show">Show Your Media Handles</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-4 col-md-4 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    <small>Your Posts Visibility</small>                                 
                                    <span class="text-success">*</span></label>
                                    <div class="form-group">
                                          <select class="form-control custom-select" name="show_posts">
                                          <option value="<?php echo $this->session->userdata('show_posts'); ?>"><?php echo $this->session->userdata('show_posts'); ?></option>
                                            <option value="Hide">Hide Your Posts </option>
                                            <option value="Show">Show Your Posts</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                           <?php endif; ?>
                              <?php if($count_user_subscriptions > 0): ?>
                                <!-- Input -->
                                <div class="col-sm-4 col-md-12 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target="#saveChanges"> Save Changes </button>
                                    </div>
                                 </div>
                                </div>
                                <?php endif; ?>

                                    <!-- FORGOTTEN PASSWORD -->
                                    <section class="form-bg">
                                       <div class="modal fade" id="saveChanges" tabindex="-1" role="dialog">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">

                                                   <div class="modal-header">
                                                      <h5 class="modal-title">Save Changes</h5>
                                                      <button type="button" class="close close-btn" data-dismiss="modal">
                                                            <span>&times;</span>
                                                      </button>
                                                   </div>
                                                   <div class="modal-body">
                                                      <small class="text text-success text-center">Once you save changes, you're being logged out, login again to know that it was you ! </small>
                                                      <!-- Candidate Recovery -->
                                                      <div >
                                                         <button type="submit" class="btn btn-success btn-block"> Save Changes </button>
                                                      </div>


                                                   </div>
                                                </div>
                                          </div>
                                       </div>
                                    </section>
                                 </form>

                           </div>




                        </div>
                    </div>
               </div>
               </div>






            <!-- </div> -->
            <?php if($count_user_subscriptions > 0): ?>
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-5">Education and Experience details <small class="text text-success">(Most Employers focus on this section !)</small></h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="job-detail mt-2 p-4">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label id="emailLabel" class="form-label"><small>Update / Change your logins anytime !</small><span class="text-success">*</span></label>
                                 <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target=".changePassword"> Update Login Details </button>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label id="emailLabel" class="form-label"><small>Grow your Education to target Employers !</small><span class="text-success">*</span></label>
                                 <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target=".addEducation"> Add Education Details </button>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label id="emailLabel" class="form-label"><small>Most Eomployers focus on this section ! </small><span class="text-success">*</span></label>
                                 <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target=".addExperience"> Add Experience Details </button>
                              </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>





        </div>
    </section>
    <!-- CREATE RESUME END -->


<?php include('modals/change_password.php'); ?>
<?php include('modals/add_experience.php'); ?>
<?php include('modals/add_education.php'); ?>






<script>
      document.getElementById("profilePreview").addEventListener("click", function() {
         document.getElementById("fileAttachmentBtn").click();
      });
</script>

<script>
      document.getElementById("fileAttachmentBtn").addEventListener("change", function(event) {
         const file = event.target.files[0];

         if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                  document.getElementById("profilePreview").src = e.target.result;
            };

            reader.readAsDataURL(file);
         }
      });
</script>
<script>
    CKEDITOR.replace('editor1');
</script>