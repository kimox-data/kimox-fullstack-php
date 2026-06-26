<?php //if($this->session->userdata('user_logged_in')):?>
<!-- Add Experience Modal -->
<div class="modal fade jobApplicationsModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg bg-dark">
         

                  <div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Job Applications</h6>
                     </div>
                     <div class="box-body p-0">



                        <?php foreach($all_applications as $app): ?>
                        <?php if($app->company_id == $this->session->userdata('company_id') && $app->application_status != "Deleted"): ?>
                        <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                           <div class="dropdown-list-image mr-3">
                              <a href="<?php echo base_url();?>profile/user_profile/<?php echo $app->user_id; ?>"><img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $app->profile_image; ?>" alt=""></a>
                           </div>
                           <div class="font-weight-bold mr-3">
                              <div>
                                 <?php if($app->application_status == "Approved"): ?>
                                    <span class="font-weight-bold"><?php echo $app->job_title; ?></span> <i class="feather-briefcase"></i> <span class="badge badge-success text text-dark"> Application Already Approved</span>
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $app->user_id; ?>"><div class="small text-success"><i class="feather-user"></i> <i class="feather-check-circle"></i> <?php echo $app->first_name." ".$app->last_name;?></div></a>
                                 <?php else: ?>
                                    <span class="font-weight-bold"><?php echo $app->job_title; ?></span> <i class="feather-briefcase"></i>
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $app->user_id; ?>"><div class="small text-success"><i class="feather-user"></i> <i class="feather-check-circle"></i> <?php echo $app->first_name." ".$app->last_name;?></div></a>
                                 <?php endif; ?>
                              </div>
                           </div>
                           <span class="ml-auto mb-auto">
                              <div class="btn-group">
                                 <button type="button" class="btn btn-light btn-sm rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                 <i class="feather-more-vertical"></i>
                                 </button>
                                 <div class="dropdown-menu dropdown-menu-right">
                                    <?php if($app->application_status == "Approved"): ?>
                                       <a href="#!" class="dropdown-item"><i class="feather-check-circle text-success"></i>Application Already Approved </a>
                                    <?php else: ?>
                                       <a href="#!" class="dropdown-item" data-toggle="modal" data-target=".approveApplication"><i class="feather-check-circle text-success"></i> Approve Application </a>
                                    <?php endif; ?>
                                    <a href="#!" class="dropdown-item" data-toggle="modal" data-target=".deleteApplication"><i class="feather-trash text-danger"></i> Delete Application</a>
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $app->user_id; ?>" class="dropdown-item"><i class="feather-user text-warning"></i> Applicant Details </a>
                                    <a href="<?php echo base_url();?>assets/img/jobs/job_applications/cv/<?php echo $app->cv; ?>" class="dropdown-item" target="_blank"><i class="feather-file text-primary"></i> View Attached CV</a>
                                 </div>
                              </div>
                              <br>
                              <!-- <div class="text-right text-muted pt-1">4d</div> -->
                           </span>
                        </div>
                        <div class="modal fade approveApplication" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                           <form action="<?php echo base_url();?>jobs/approve_job_application/<?php echo $app->job_application_id; ?>">
                              <input type="hidden" name="user_id" value="<?php echo $app->user_id; ?>">
                              <div class="modal-dialog modal-sm" role="document">
                                 <div class="modal-content">
                                    <span class="text text-success text-center"> Approving Job Application </span><br>
                                    <button type="submit" class="btn btn-outline-success btn-sm btn-block"> Approve Now </button>
                                 </div>
                              </div>
                           </form>
                        </div>
                        <div class="modal fade deleteApplication" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                           <form action="<?php echo base_url();?>jobs/delete_job_application/<?php echo $app->job_application_id; ?>">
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