



<?php if($this->session->userdata('company_id')): ?>
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $company['profile_image'];?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <h4 class="text-white candidates-profile-name mb-2"><?php echo $company['company_name'];?></h4>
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


            <form action="<?php echo base_url();?>companies/update_company/<?php echo $company['company_id'];?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-4">
                    <div class="job-detail mt-2 p-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="resume-user mb-5">
                                    <!-- <i class="mdi mdi-account text-white"></i> -->
                                    <!-- <img id="profilePreview" src="<?php echo base_url();?>assets/img/users/profile/<?php //echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                                    <img id="profilePreview"
                                       src="<?php echo base_url();?>assets/img/companies/<?php echo $company['company_image'];?>"
                                       class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"
                                       style="cursor:pointer;">
                                    <input id="fileAttachmentBtn" name="userfile" type="file" class="d-none">
                                    <input name="img" type="hidden" value="<?php echo $company['company_image'];?>">
                                </div>
                            </div>
                        </div>

                        <div class="custom-form">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="recovery-key" class="text-muted"><small> (Recovery Key) please treat it as password </small><span class="text-danger">*</span></label>
                                            <input id="recovery_key" type="text" class="form-control resume" value="<?php echo $company['company_hey_key'];?>" disabled placeholder="Your Recovery Key">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="form-group app-label">
                                          <label for="marital-status" class="text-muted"><small>Country</small><span class="text-danger">*</span></label>
                                          <div class="form-button">
                                             <select class="form-control" name="company_country_name">
                                                   <option value="<?php echo $company['company_country_name']; ?>"><?php echo $company['company_country_name']; ?></option>
                                                <?php foreach($countries as $country): ?>
                                                   <option value="<?php echo $country->country_name; ?>"><?php echo $country->country_name; ?></option>
                                                <?php endforeach; ?>
                                             </select>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="address" class="text-muted"><small> Company Address (Location) </small><span class="text-danger">*</span></label>
                                            <textarea id="address" type="text" name="company_address" class="form-control resume" placeholder="Your Address"><?php echo $company['company_address'];?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="phone" class="text-muted"><small> Primary Phone </small><span class="text-danger">*</span></label>
                                            <input id="phone" type="text" class="form-control resume" name="company_phone" value="<?php echo $company['company_phone'];?>" placeholder="Primary Phone">
                                            <input type="hidden" name="img" value="<?php echo $company['company_image'];?>">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="phone" class="text-muted"><small> Secondary Phone </small><span class="text-danger">*</span></label>
                                            <input id="phone" type="text" class="form-control resume" name="company_phone_2" value="<?php echo $company['company_phone_2'];?>" placeholder="Secondary Phone">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="number_of_employees" class="text-muted"><small>Number of Employees</small><span class="text-danger">*</span></label>
                                            <input id="number_of_employees" type="number" name="number_of_employees" class="form-control resume"value="<?php echo $company['number_of_employees'];?>" placeholder="Number of Employees">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group app-label">
                                            <label for="number_of_departments" class="text-muted"><small>Number of Departments</small><span class="text-danger">*</span></label>
                                            <input id="number_of_departments" type="number" name="number_of_departments" class="form-control resume"value="<?php echo $company['number_of_departments'];?>" placeholder="Number of Departments">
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
                                    <label for="name" class="text-muted"><small> Company Name </small><span class="text-danger">*</span></label>
                                    <input id="name" type="text" class="form-control resume" name="company_name" value="<?php echo $company['company_name'];?>" placeholder="Company Name">
                                 </div>
                              </div>
                              <div class="col-md-12">
                                    <div class="form-group app-label">
                                       <label for="description" class="text-muted"><small> Description </small><span class="text-danger">*</span></label>
                                       <textarea id="description" type="text" name="company_description" class="form-control resume summernote" placeholder="Company Description"><?php echo $company['company_description'];?></textarea>
                                    </div>
                              </div>

                              <div class="col-md-12">
                                    <div class="form-group app-label">
                                       <label for="role" class="text-muted"><small> Company Role </small><span class="text-danger">*</span></label>
                                       <textarea id="role" type="text" class="form-control resume" name="company_role" placeholder="Company Role"><?php echo $company['company_role'];?></textarea>
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="website" class="text-muted"><small> Email </small><span class="text-danger">*</span></label>
                                       <input id="website" type="email" class="form-control resume" name="company_email" value="<?php echo $company['company_email'];?>" placeholder="Email">
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="website" class="text-muted"><small> Company Website </small><span class="text-danger">*</span></label>
                                       <input id="website" type="url" class="form-control resume" name="company_website" value="<?php echo $company['company_website'];?>" placeholder="Company Website">
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> Facebook URL </small><span class="text-danger">*</span></label>
                                       <input id="facebook" type="url" class="form-control resume" name="company_facebook_link" value="<?php echo $company['company_facebook_link'];?>" placeholder="Facebook URL">
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> LinkedIn URL </small><span class="text-danger">*</span></label>
                                       <input id="linkedin" type="url" class="form-control resume" name="company_linkedin_url" value="<?php echo $company['company_linkedin_url'];?>" placeholder="LinkedIn URL">
                                    </div>
                              </div>
                              <div class="col-md-6">
                                    <div class="form-group app-label">
                                       <label for="first-name" class="text-muted"><small> TikTok URL </small><span class="text-danger">*</span></label>
                                       <input id="tiktok" type="url" class="form-control resume" name="company_tiktok_url" value="<?php echo $company['company_tiktok_url'];?>" placeholder="TikTok URL">
                                    </div>
                              </div>

                              <div class="col-md-6">
                                 <div class="form-group app-label">
                                    <label for="marital-status" class="text-muted"><small>Company Category</small><span class="text-danger">*</span></label>
                                    <div class="form-button">
                                       <select class="form-control" name="company_category_name">
                                             <option value="<?php echo $company['company_category_name']; ?>"><?php echo $company['company_category_name']; ?></option>
                                          <?php foreach($company_categories as $cat): ?>
                                             <option value="<?php echo $cat->company_category_name; ?>"><?php echo $cat->company_category_name; ?></option>
                                          <?php endforeach; ?>
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              <?php if($count_company_subscriptions == 0): ?>
                              <!-- <div class="col-lg-12"> -->
                                 <div class="col-sm-4 col-md-12 mb-3 mb-sm-6">
                                    <div class="js-form-message">
                                       <div class="form-group">
                                          <button type="submit" class="btn btn-outline-danger btn-sm btn-block" data-toggle="modal" data-target="#saveChanges"> Save Changes </button>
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

            <?php if($count_company_subscriptions > 0): ?>
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-5">Control Information visibility</h5>
                </div>
            </div>
            <?php else: ?>
               <div class="row">
                  <div class="col-lg-12">
                     <h5 class="text-dark mt-5"><small class="text text-danger"> Unlock the following Features such as (Controlling your visibity) and taeget the best Freelancers for your needs ! <a href="<?php echo base_url();?>subscriptions" target="_blank">Unlock...</a></small></h5>
                  </div>
               </div>
            <?php endif; ?>

            <div class="row">



                <div class="col-lg-12">
                    <div class="job-detail mt-2 p-4">
                        <div class="custom-form">
                     <!-- <div class="border rounded bg-white mb-3"> -->
                     <div class="box-title border-bottom p-3 text text-center">
                        <h6 class="m-0">Let Freelancers best find your company easly</h6>
                     </div>


                           <?php if($count_company_subscriptions > 0): ?>
                                <!-- Input -->
                              <div class="row">
                                <!-- Input -->
                                <div class="col-sm-3 col-md-3 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    Show / Hide Company contacts
                                    <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_company_contacts">
                                          <option value="<?php echo $company['show_company_contacts']; ?>"><?php echo $company['show_company_contacts']; ?></option>
                                            <option value="Hide">Hide Company Contacts</option>
                                            <option value="Show">Show Company Contacts</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-3 col-md-3 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    Show / Hide Company Handles
                                    <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_company_handles">
                                          <option value="<?php echo $company['show_company_handles']; ?>"><?php echo $company['show_company_handles']; ?></option>
                                            <option value="Hide">Hide Company Media Handles</option>
                                            <option value="Show">Show Company Media Handles</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-3 col-md-3 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    Show / Hide Company Posts
                                    <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_company_posts">
                                          <option value="<?php echo $company['show_company_posts']; ?>"><?php echo $company['show_company_posts']; ?></option>
                                            <option value="Hide">Hide Company Posts </option>
                                            <option value="Show">Show Company Posts</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>
                              <!-- End Input -->
                              <!-- Input -->
                              <div class="col-sm-3 col-md-3 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <label id="emailLabel" class="form-label">
                                    Show / Hide Company Addresses
                                    <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-group">
                                       <select class="form-control custom-select" name="show_company_address">
                                             <option value="<?php echo $company['show_company_address']; ?>"><?php echo $company['show_company_address']; ?></option>
                                             <option value="Hide">Hide Company Addresses </option>
                                             <option value="Show">Show Company Addresses</option>
                                       </select>
                                    </div>
                                 </div>
                                </div>

                                <?php if($count_company_subscriptions > 0): ?>
                                <!-- Input -->
                                <div class="col-sm-4 col-md-12 mb-3 mb-sm-6">
                                 <div class="js-form-message">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-outline-danger btn-sm btn-block" data-toggle="modal" data-target="#saveChanges"> Save Changes </button>
                                    </div>
                                 </div>
                                </div>
                                <?php endif; ?>
                              <!-- End Input -->
                           <?php endif; ?>


                              </form>
                           </div>




                        </div>
                    </div>
               </div>
               </div>





        </div>
    </section>
    <!-- CREATE RESUME END -->


<?php // include('modals/change_password.php'); ?>
<?php // include('modals/add_experience.php'); ?>
<?php // include('modals/add_education.php'); ?>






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