

<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <!-- <h4 class="text-white candidates-profile-name mb-2"><?php // echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4> -->
                  <h4 class="text-white candidates-profile-name mb-2">My Applications</h4>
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



    <!-- JOB LIST START -->
    <section class="section pt-0">
        <div class="container">
            <!-- <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="title text-center mb-5">
                        <h4></h4>
                        <p class="text-muted mb-1">minima veniam quis nostrum exercitationem Quis autem vel eum iure</p>
                        <div class="title-icon position-relative">
                            <i class="mdi mdi-chevron-down position-relative h3 text-custom bg-white"></i>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="row">

                <div class="col-lg-12">
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <div class="show-results mt-4">
                                <div class="float-left">
                                    <h5 class="text-dark mb-0 pt-2 f-18"><?php echo $count_applications; ?> Applications </h5>
                                </div>
                                <!-- <div class="sort-button float-right">
                                    <select class="nice-select">
                                        <option data-display="Select">Nothing</option>
                                        <option value="1">Web Developer</option>
                                        <option value="2">PHP Developer</option>
                                        <option value="3">Web Designer</option>
                                    </select>
                                </div> -->
                            </div>
                        </div>
                    </div>


                    <?php foreach($all_applications as $app):?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="job-list-box mt-4">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-2">
                                            <div class="company-logo-img">
                                                <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id');?>">
                                                    <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="" class="img-fluid mx-auto d-block">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-5 col-md-9">
                                            <div class="job-list-desc">
                                                <h6 class="mb-2"><a href="<?php echo base_url();?>jobs/details/<?php echo $app->job_id;?>" class="text-dark"><?php echo $app->job_title; ?></a></h6>
                                                <p class="text-muted mb-0"><i class="mdi mdi-bank mr-2"></i><a href="<?php echo base_url();?>companies/company_profile/<?php echo $app->company_id; ?>" class="text-dark"><?php echo $app->company_name; ?></a></p>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item mr-3">
                                                        <p class="text-muted mb-0"><i class="mdi mdi-map-marker mr-2"></i><?php echo $app->job_location; ?></p>
                                                    </li>

                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><i class="mdi mdi-clock-outline mr-2"></i><?php echo date('d-M-Y / H:m', strtotime($app->date_created)); ?></p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-5 col-md-3">
                                            <div class="job-list-button-sm text-right">
                                                <span class="badge badge-warning"><b>App Status: </b><?php echo $app->application_status; ?></span>
                                                <span class="badge badge-success"><b>Job Type: </b><?php echo $app->job_type; ?></span>
                                                <span class="badge badge-success"><b>Job Status: </b><?php echo $app->job_status; ?></span>

                                                <div class="mt-3">
                                                    <a href="<?php echo base_url();?>assets/img/jobs/job_applications/cv/<?php echo $app->cv; ?>" target="_blank" class="apply-btn-sm btn-primary">Attachment</a>
                                                </div>
                                                <div class="mt-3">
                                                    <!-- <a onclick="return confirm('Are you sure you want to delete this Application ?');" href="<?php echo base_url();?>jobs/user_delete_job_application/<?php echo $app->job_application_id; ?>" class="apply-btn-sm btn-custom">Delete</a> -->
                                                    <form action="<?php echo base_url();?>jobs/user_delete_job_application/<?php echo $app->job_application_id; ?>" method="POST">
                                                        <input type="hidden" name="cv" value="<?php echo $app->cv;?>">
                                                        <button onclick="return confirm('Are you sure you want to delete this Application ?');" type="submit" class="apply-btn-sm btn-custom btn-sm"> Delete </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>


                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination job-pagination mt-5 justify-content-center">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                            <i class="mdi mdi-chevron-double-left f-15"></i>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">
                                            <i class="mdi mdi-chevron-double-right f-15"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div> -->

                </div>
            </div>
        </div>
    </section>
    <!-- JOB LIST START -->