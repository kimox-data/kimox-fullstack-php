




<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
         <div class="row justify-content-center">
               <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                        <?php if($this->session->userdata('user_logged_in')):?>
                            <?php if($my_subscription > 0 && $company['show_company_contacts'] == 'Show'):?>
                                <img src="<?php echo base_url();?>assets/img/companies/<?php echo $company['company_image'];?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                                <h4 class="text-white candidates-profile-name mb-2"><?php echo $company['company_name'];?></h4>
                                <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                                <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Company : <strong class="text text-custom"><?php echo number_format($company['number_of_views'], 0, '.', ','); ?></strong></p>
                                <ul class="candidates-profile-icons list-inline mb-3">
                                    <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $company['company_role']; ?></li>
                                </ul>
                            <?php else: ?>
                                <img src="<?php echo base_url();?>assets/img/companies/<?php echo $company['company_image'];?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                                <h4 class="text-white candidates-profile-name mb-2"><?php echo 'This Company Name is Confidential for Now !';?></h4>
                                <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                                <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Company : <strong class="text text-custom"><?php echo number_format($company['number_of_views'], 0, '.', ','); ?></strong></p>
                                <ul class="candidates-profile-icons list-inline mb-3">
                                    <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $company['company_role']; ?></li>
                                </ul>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if($this->session->userdata('company_logged_in')):?>
                            <?php if($my_company_subscription > 0 && $company['show_company_contacts'] == 'Show'):?>
                                <img src="<?php echo base_url();?>assets/img/companies/<?php echo $company['company_image'];?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                                <h4 class="text-white candidates-profile-name mb-2"><?php echo $company['company_name'];?></h4>
                                <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                                <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Company : <strong class="text text-custom"><?php echo number_format($company['number_of_views'], 0, '.', ','); ?></strong></p>
                                <ul class="candidates-profile-icons list-inline mb-3">
                                    <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $company['company_role']; ?></li>
                                </ul>
                            <?php else: ?>
                                <img src="<?php echo base_url();?>assets/img/companies/<?php echo $company['company_image'];?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4">
                                <h4 class="text-white candidates-profile-name mb-2"><?php echo 'This Company Name is Confidential for Now !';?></h4>
                                <!-- <p class="text-white-50 mb-2"><i class="mdi mdi-bank mr-2"></i>Current Company</p> -->
                                <p class="text-white-50 mb-2"><i class="mdi mdi-eye mr-2"></i>People Viewed Your Company : <strong class="text text-custom"><?php echo number_format($company['number_of_views'], 0, '.', ','); ?></strong></p>
                                <ul class="candidates-profile-icons list-inline mb-3">
                                    <li class="list-inline-item text-white-50 pr-2 f-16"><?php echo $company['company_role']; ?></li>
                                </ul>
                            <?php endif; ?>
                        <?php endif; ?>

                     <?php if($count_company_subscriptions > 0 && $company['show_company_contacts' == 'Show']):?>
                     <ul class="candidates-profile-social-icons list-inline mb-0">
                           <li class="list-inline-item"><a href="tel:<?php echo $company['company_phone']; ?>" class=""><i class="mdi mdi-phone"></i></a></li>
                           <li class="list-inline-item"><a href="mailto:<?php echo $company['company_email']; ?>" class=""><i class="mdi mdi-email"></i></a></li>
                     </ul>
                     <?php endif; ?>
               </div>
               </div>
         </div>
   </div>
</section>



















    <!-- EMPLOYERS DETAILS START -->
    <section class="section">
        <div class="container">
            <!-- <div class="row">
                <div class="col-lg-12">
                    <div class="text-center p-3">
                        <div class="employers-details-img mb-2">
                            <img src="images/featured-job/img-3.png" alt="" class="img-fluid mx-auto d-block">
                        </div>
                        <h3 class="font-weight-light"><a href="#" class="text-dark">Themes code Pvt.Ltd</a></h3>
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item mr-3">
                                <p class="text-muted mb-2"><i class="mdi mdi-map-marker mr-2"></i>4102 Aviation Way Los Angeles, CA 90017</p>
                            </li>

                            <li class="list-inline-item">
                                <p class="text-muted mb-2"><i class="mdi mdi-marker-check text-success mr-2"></i>Verified</p>
                            </li>
                        </ul>

                        <ul class="list-inline mb-2">
                            <li class="list-inline-item mr-3 ">
                                <p class="text-muted mb-2"><i class="mdi mdi-earth mr-2"></i>Themescodeltd.co.in</p>
                            </li>

                            <li class="list-inline-item mr-3">
                                <p class="text-muted mb-2"><i class="mdi mdi-email mr-2"></i>Themescodeltd2018@gmail.com</p>
                            </li>

                            <li class="list-inline-item">
                                <p class="text-muted mb-2"><i class="mdi mdi-cellphone-iphone mr-2"></i>123 456 7890</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div> -->

            <?php if($this->session->userdata('user_logged_in')):?>
                <?php if($my_subscription > 0 && $company['show_company_contacts'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="employers-details p-3">
                                <div class="row justify-content-center">
                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Employees</h5>
                                            <p class="text-muted mb-0"><?php echo $company['number_of_employees']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Departments</h5>
                                            <p class="text-muted mb-0"><?php echo $company['number_of_departments']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Main Phone</h5>
                                            <p class="text-muted mb-0"><?php echo $company['company_phone']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Email</h5>
                                            <p class="text-muted mb-0"><?php echo $company['company_email']; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if($this->session->userdata('company_logged_in')):?>
                <?php if($my_company_subscription > 0 && $company['show_company_contacts'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="employers-details p-3">
                                <div class="row justify-content-center">
                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Employees</h5>
                                            <p class="text-muted mb-0"><?php echo $company['number_of_employees']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Departments</h5>
                                            <p class="text-muted mb-0"><?php echo $company['number_of_departments']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Main Phone</h5>
                                            <p class="text-muted mb-0"><?php echo $company['company_phone']; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <div class="text-center m-14">
                                            <h5 class="font-weight-light text-dark mb-1">Email</h5>
                                            <p class="text-muted mb-0"><?php echo $company['company_email']; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark mt-5">General Information</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="job-detail mt-2 p-4">
                        <div class="job-detail-desc">
                            <?php echo $company['company_description']; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($this->session->userdata('user_logged_in')):?>
                <?php if($my_subscription > 0):?>
                <div class="row">
                    <div class="col-lg-12">
                        <h5 class="text-dark mt-4">Contacts and Addresses</h5>
                    </div>
                </div>
                <?php else: ?>
                <div class="row">
                    <div class="col-lg-12">
                        <h5 class="text-dark mt-4">Subscribe to see the following details of this company</h5>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if($this->session->userdata('company_logged_in')):?>
                <?php if($my_company_subscription > 0):?>
                <div class="row">
                    <div class="col-lg-12">
                        <h5 class="text-dark mt-4">Contacts and Addresses</h5>
                    </div>
                </div>
                <?php else: ?>
                <div class="row">
                    <div class="col-lg-12">
                        <h5 class="text-dark mt-4">Subscribe to see the following details of this company</h5>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            
            <div class="row">
            <?php if($this->session->userdata('user_logged_in')):?>
                <?php if($my_subscription > 0 && $company['show_company_contacts'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Recovery Key (<small class="text text-danger">This Will remain private</small>)</label>
                                        <p class="mb-0 mt-0 small"> Please treat the 'Recovery Key' as Password </p>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_hey_key']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Primary Phone</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_phone']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Secondary Phone</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_phone_2']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Email</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_email']; ?>" disabled>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')):?>
                    <?php if($my_company_subscription > 0 && $company['show_company_contacts'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Recovery Key (<small class="text text-danger">This Will remain private</small>)</label>
                                        <p class="mb-0 mt-0 small"> Please treat the 'Recovery Key' as Password </p>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_hey_key']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Primary Phone</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_phone']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Secondary Phone</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_phone_2']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">Email</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_email']; ?>" disabled>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if($this->session->userdata('user_logged_in')):?>
                    <?php if($my_subscription > 0 && $company['show_company_handles'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Facebook URL </label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_facebook_link']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>LinkedIn URL</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_linkedin_url']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">TikTok</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_tiktok_url']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Company Website</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_website']; ?>" disabled>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')):?>
                    <?php if($my_company_subscription > 0 && $company['show_company_handles'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Facebook URL </label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_facebook_link']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>LinkedIn URL</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_linkedin_url']; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="website" class="text-muted">TikTok</label>
                                        <input id="website" type="text" class="form-control resume" value="<?php echo $company['company_tiktok_url']; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Company Website</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_website']; ?>" disabled>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if($this->session->userdata('user_logged_in')):?>
                    <?php if($my_subscription > 0 && $company['show_company_address'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">

                            <!-- <div class="col-md-12">
                                <div class="box-title border-bottom p-3 text text-center">
                                    <h5 class="m-0"></h5>
                                    <?php if($company['show_company_handles'] == "Show"): ?>
                                    <p class="mb-0 mt-0 small"> Your Address is now visible for the Public </p>
                                    <form action="<?php echo base_url();?>companies/show_or_hide_content" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="colum" value="address">
                                        <input type="hidden" name="content" value="Hide">
                                        <button type="submit" class="btn btn-outline-success btn-sm">Hide Address</button>
                                    </form>
                                    <?php else: ?>
                                    <p class="mb-0 mt-0 small"> Your Address is now Invisible for the Public </p>
                                    <form action="<?php echo base_url();?>companies/show_or_hide_content" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="colum" value="address">
                                        <input type="hidden" name="content" value="Show">
                                        <button type="submit" class="btn btn-outline-success btn-sm">Show Address</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div> -->
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Company Address </label>
                                        <textarea id="e-mail" type="text" class="form-control resume" disabled><?php echo $company['company_address']; ?></textarea>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Country</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_country_name']; ?>" disabled>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($this->session->userdata('company_logged_in')):?>
                    <?php if($my_company_subscription > 0 && $company['show_company_address'] == 'Show' && $count_company_subscriptions > 0):?>
                    <div class="col-lg-4">
                        <div class="job-detail mt-2 p-4">
                            <div class="job-detail-desc">

                            <!-- <div class="col-md-12">
                                <div class="box-title border-bottom p-3 text text-center">
                                    <h5 class="m-0"></h5>
                                    <?php if($company['show_company_handles'] == "Show"): ?>
                                    <p class="mb-0 mt-0 small"> Your Address is now visible for the Public </p>
                                    <form action="<?php echo base_url();?>companies/show_or_hide_content" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="colum" value="address">
                                        <input type="hidden" name="content" value="Hide">
                                        <button type="submit" class="btn btn-outline-success btn-sm">Hide Address</button>
                                    </form>
                                    <?php else: ?>
                                    <p class="mb-0 mt-0 small"> Your Address is now Invisible for the Public </p>
                                    <form action="<?php echo base_url();?>companies/show_or_hide_content" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="colum" value="address">
                                        <input type="hidden" name="content" value="Show">
                                        <button type="submit" class="btn btn-outline-success btn-sm">Show Address</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div> -->
                                
                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="hey-key" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Company Address </label>
                                        <textarea id="e-mail" type="text" class="form-control resume" disabled><?php echo $company['company_address']; ?></textarea>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group app-label">
                                        <label for="e-mail" class="text-muted"><i class="feather-mail position-absolute text-success"></i>Country</label>
                                        <input id="e-mail" type="text" class="form-control resume" value="<?php echo $company['company_country_name']; ?>" disabled>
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
    <!-- EMPLOYERS DETAILS END -->
