<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <h4 class="text-white candidates-profile-name mb-2">LOGIN TO CAREER HQ ADMIN</h4>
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
    
    
    
    
    
    
    <!-- POST A JOB START -->
    <section class="section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="post-job bg-white p-4">
                        <div class="custom-form">
                            <div id="message3"></div>
                            <form method="post" action="<?php echo base_url();?>users/master_login" name="contact-form" id="contact-form3">
                                <h4 class="text-dark mb-4">LOGIN</h4>


                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group app-label mt-2">
                                            <label for="email" class="text-muted">Email</label>
                                            <input id="email" type="email" name="master_email" class="form-control resume" placeholder="Email">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group app-label mt-2">
                                            <label for="password" class="text-muted">Password</label>
                                            <input id="password" type="password" name="master_password" class="form-control resume" placeholder="Password">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group app-label mt-2">
                                            <button type="submit" class="btn btn-custom btn-sm btn-block">LOGIN</button>
                                        </div>
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- POST A JOB END -->