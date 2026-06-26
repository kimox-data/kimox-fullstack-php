
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <!-- <h4 class="text-white candidates-profile-name mb-2"><?php // echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4> -->
                  <h4 class="text-white candidates-profile-name mb-2">Job / Details</h4>
                    <!-- <div>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>main">Jobs / Oppotunities</a></li>
                            <li class="breadcrumb-item active"><?= $title; ?></li>
                        </ol>
                    </div> -->
               </div>
            </div>
      </div>
   </div>
</section>



    <!-- JOB DETAILS START -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark">Job Details</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-9">
                    <div class="job-detail mt-2 p-4">
                        <div class="job-detail-content">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="job-detail-logo-img">
                                        <img src="<?php echo base_url();?>assets/public/images/featured-job/img-1.png" alt="" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>

                                <div class="col-md-10">
                                    <div class="job-detail-com-desc">
                                        <h4 class="mb-2"><a href="#" class="text-dark"><?php echo $detail['job_title'];?></a></h4>
                                        <p class="text-muted mb-0"><i class="mdi mdi-link-variant mr-2"></i><?php echo $detail['job_type'];?></p>
                                        <p class="text-muted mb-0"><i class="mdi mdi-map-marker mr-2"></i><?php echo $detail['job_location'];?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <h6 class="text-dark mt-4">Your future starts here. Tell the <b>Employer</b> why they’ll love working with you. </h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="job-detail mt-2 p-4">
                                <form action="<?php echo base_url(); ?>jobs/apply_job" method="POST" enctype="multipart/form-data">
                                    <div class="job-detail-desc">
                                        <input type="hidden" name="job_id" class="form-control border-light" value="<?php echo $detail['job_id']; ?>">
                                        <input type="hidden" name="company_id" class="form-control border-light" value="<?php echo $detail['company_id']; ?>">
                                        <div class="form-group blog-details-form">
                                            <?php $name = $this->session->userdata('first_name').' '.$this->session->userdata('last_name'); ?>
                                            <!-- <i class="mdi mdi-comment-processing text-muted f-17"></i> -->
                                            <textarea name="written_application" placeholder="Tell us about your passions, your wins, and why this role caught your eye..." id="post" rows="12" class="form-control blog-details summernote">
                                                Hi Team!&nbsp;<br><br>I’ve been following <b><?php echo $detail['company_name']; ?></b> for a while, and I was thrilled to see this opening for <b><?php echo $detail['job_title']; ?></b>.&nbsp;<br><br>In my previous roles, I’ve loved [mention one thing you're good at, e.g., solving complex problems / creating beautiful designs]. I’m particularly proud of [mention a quick win], and I’d love to bring that same energy to your team.<br><br>Beyond my skills, I’m a big believer in [mention a value, e.g., collaboration / constant learning], which is why your community stood out to me.<br><br>I’m looking forward to the possibility of chatting more!<br><br>Best Regards,<br><b><?php echo $name; ?></b>
                                            </textarea>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="position-relative icon-form-control mb-2">
                                                <label for="instagram" class="text-muted"><small>Please Attach your CV <b class="text text-success">Only PDF Format is allowed.</b></small><span class="text-success">*</span></label>
                                                <input name="userfile" type="file" accept=".pdf" placeholder="CV" class="form-control" required>
                                            </div>
                                        </div>
                                        <!-- <div class="job-detail mt-4 p-1"> -->
                                            <button type="submit" class="btn btn-custom btn-block btn-sm">Apply For Job</button>
                                        <!-- </div> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="job-detail mt-2 mt-40 p-2">
                        <h5 class="text-muted text-center mb-1 p-2"><i class="mdi mdi-bank text-muted mr-2"></i>Employer Details</h5>
                        <hr class="mt-0 mb-0">

                        <?php if($this->session->userdata('logged_in') && $count_user_subscriptions > 0): ?>
                        <div class="job-detail-location p-2">
                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-bank text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_name'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-link-variant f-14"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_role'];?></p>
                            </div>

                            <?php if($detail['show_company_contacts'] == 'Show') ?>
                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-email text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_email'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-web text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_website'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-cellphone-iphone text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_phone'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-cellphone-iphone text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['company_phone_2'];?></p>
                            </div>
                            <?php else: ?>
                                <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-email text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <span class="text text-success">Subscribe to Unlock</span></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-web text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <span class="text text-success"> Subscribe to Unlock </span></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-cellphone-iphone text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <span class="text text-success"> Subscribe to Unlock </span></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-cellphone-iphone text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <span class="text text-success"> Subscribe to Unlock </span></p>
                            </div>
                            <?php endif ?>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-currency-usd text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['minimum_salary']. ' - ' .$detail['maximum_salary'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-security text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo $detail['experience_level'];?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-clock-outline text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo date('d-M-Y', strtotime($detail['date_posted'])); ?></p>
                            </div>

                            <div class="job-details-desc-item">
                                <div class="float-left mr-2">
                                    <i class="mdi mdi-clock text-muted f-16"></i>
                                </div>
                                <p class="text-muted mb-2 f-14">: <?php echo date('d-M-Y', strtotime($detail['application_deadline'])); ?></p>
                            </div>


                            <h6 class="text-dark f-17 mt-3 mb-0">Share Job</h6>
                            <ul class="job-detail-icons list-inline mt-2 mb-0">
                                <!-- <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-facebook"></i></a></li>
                                <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-google-plus"></i></a></li> -->
                                <li class="list-inline-item"><a href="https://api.whatsapp.com/send?text=The Opportunity is closer than you think: join the community to have access to many Jobs and Employers <?php echo base_url().'jobs/details/'.$detail['job_id']; ?>" target="_blank" class=""><i class="mdi mdi-whatsapp"></i></a></li>
                                <!-- <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-linkedin"></i></a></li> -->
                            </ul>
                        </div>
                        <?php // if($this->session->userdata('logged_in')): ?>
                            <!-- <div class="job-detail mt-4 p-1">
                                <a href="<?php // echo base_url();?>jobs/apply/<?php // echo $detail['job_id'];?>" class="btn btn-custom btn-block btn-sm">Apply For Job</a>
                            </div> -->
                        <?php // else: ?>
                            <!-- <div class="job-detail mt-4 p-1">
                                <a href="#!" class="btn btn-custom btn-block btn-sm" data-toggle="modal" data-target="#loginModal">Apply For Job</a>
                            </div> -->
                        <?php // endif; ?>
                    </div>





                </div>
            </div>
        </div>
    </section>
    <!-- JOB DETAILS END -->