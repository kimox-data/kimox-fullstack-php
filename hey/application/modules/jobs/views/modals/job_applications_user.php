<!-- LOG IN FORM START -->
<section class="form-bg">
    <div class="modal fade" id="myApplications" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">My Applications</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">





                        <div class="row pt-1">
                              <div class="col-lg-12">
                                 <div id="owl-testi" class="owl-carousel owl-theme">

                                 <?php foreach($all_applications as $app): ?>
                                    <?php if($app->user_id == $this->session->userdata('user_id') && $app->application_status != "Deleted"): ?>
                                    <div class="col-lg-12 col-md-12">
                                       <div class="list-grid-item mt-4">
                                          <div class="grid-item-content p-2">
                                                <ul class="list-inline mb-0">
                                                   <li class="list-inline-item f-15"><span class="badge badge-success"> Application was: <?php echo $app->application_status; ?></span></li>
                                                </ul>
                                                <div class="grid-list-img mt-3">
                                                   <img src="<?php echo base_url();?>assets/public/images/featured-job/img-1.png" alt="" class="img-fluid mx-auto d-block">
                                                </div>
                                                <div class="grid-list-desc text-center mt-3">
                                                   <h5 class="mb-1"><small><a href="#!" class="text-dark"><?php echo $app->job_title; ?></a></small></h5>
                                                   <p class="text-muted f-14 mb-1"><i class="fa fa-map h6 text-custom"></i> <?php echo $app->job_location; ?></p>
                                                </div>

                                                <div class="show-results mt-4">
                                                   <div class="sort-button float-right">
                                                      <select class="nice-select">
                                                         <option data-display="Select">Nothing</option>
                                                         <option value="1">Web Developer</option>
                                                         <option value="2">PHP Developer</option>
                                                         <option value="3">Web Designer</option>
                                                      </select>
                                                   </div>
                                                </div>
                                          </div>
                                          <hr class="mt-0 mb-0">
                                       </div>
                                    </div>
                                    <?php endif; ?>
                                 <?php endforeach; ?>
                                 

                                 </div>
                              </div>
                        </div>





                </div>
            </div>
        </div>
    </div>
</section>
<!-- LOG IN FORM END -->

































<?php //if($this->session->userdata('user_logged_in')):?>
<!-- Add Experience Modal -->
<div class="modal fade jobApplicationsModalUser" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg bg-dark">
         

                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">My Applications</h6>
                     </div>
                     <div class="box-body p-0">



                        <?php foreach($all_applications as $app): ?>
                        <?php if($app->user_id == $this->session->userdata('user_id') && $app->application_status != "Deleted"): ?>
                        <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                           <div class="dropdown-list-image mr-3">
                              <a href="<?php echo base_url();?>companies/company_profile/<?php echo $app->company_id; ?>"><img class="rounded-circle" src="<?php echo base_url();?>assets/img/companies/<?php echo $app->company_image; ?>" alt=""></a>
                           </div>
                           <div class="font-weight-bold mr-3">
                              <div>
                                 <?php if($app->application_status == "Approved"): ?>
                                    <span class="font-weight-bold"><?php echo $app->job_title; ?></span> <i class="feather-briefcase"></i> <span class="badge badge-success text text-dark"> Your Application was Approved</span>
                                    <a href="<?php echo base_url();?>companies/company_profile/<?php echo $app->company_id; ?>"><div class="small text-success"><i class="feather-home"></i> <i class="feather-check-circle"></i> <?php echo $app->first_name." ".$app->last_name;?></div></a>
                                 <?php elseif($app->application_status == "Deleted"): ?>
                                    <span class="font-weight-bold"><?php echo $app->job_title; ?></span> <i class="feather-briefcase"></i> <span class="badge badge-danger text text-dark"> Your Application was Ignored</span>
                                    <a href="<?php echo base_url();?>companies/company_profile/<?php echo $app->company_id; ?>"><div class="small text-success"><i class="feather-home"></i> <i class="feather-check-circle"></i> <?php echo $app->first_name." ".$app->last_name;?></div></a>
                                 <?php else: ?>
                                    <span class="font-weight-bold"><?php echo $app->job_title; ?></span> <i class="feather-briefcase"></i>
                                    <a href="<?php echo base_url();?>companies/company_profile/<?php echo $app->company_id; ?>"><div class="small text-success"><i class="feather-home"></i> <i class="feather-check-circle"></i> <?php echo $app->company_name;?></div></a>
                                 <?php endif; ?>
                              </div>
                           </div>
                           <span class="ml-auto mb-auto">
                              <div class="btn-group">
                                 <button type="button" class="btn btn-light btn-sm rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                 <i class="feather-more-vertical"></i>
                                 </button>
                                 <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#!" class="dropdown-item" data-toggle="modal" data-target=".deleteUserApplication"><i class="feather-trash text-danger"></i> Delete Application</a>
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $app->user_id; ?>" class="dropdown-item"><i class="feather-user text-warning"></i> Your Account Details </a>
                                    <a href="<?php echo base_url();?>assets/img/jobs/job_applications/cv/<?php echo $app->cv; ?>" class="dropdown-item" target="_blank"><i class="feather-file text-primary"></i> Your Attached CV</a>
                                 </div>
                              </div>
                              <br>
                              <!-- <div class="text-right text-muted pt-1">4d</div> -->
                           </span>
                        </div>
                        <div class="modal fade deleteUserApplication" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                           <form action="<?php echo base_url();?>jobs/user_delete_job_application/<?php echo $app->job_application_id; ?>">
                              <div class="modal-dialog modal-sm" role="document">
                                 <div class="modal-content">
                                    <span class="text text-danger text-center"> Delete Job Application </span><br>
                                    <button type="submit" class="btn btn-outline-danger btn-sm btn-block"> Confirm Delete </button>
                                 </div>
                              </div>
                           </form>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>




                     </div>
                  </div>


      </div>
   </div>
</div>
<!-- Add Experience Modal here -->
<?php //endif; ?>