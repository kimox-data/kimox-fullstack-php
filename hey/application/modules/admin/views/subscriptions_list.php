    
    
    <!-- Header Part -->
   <section class="job-list-grid">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="page-header-title text-center text-white">
                        <h4 class="text-uppercase"><?= $title; ?></h4>
                        <!-- <div>
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Home</a></li>
                                <li class="breadcrumb-item active"><?= $title; ?></li>
                            </ol>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Header Part -->
     
     
     
     <!-- JOB LIST START -->
        <section class="section pt-0">
        <div class="container">

            <div class="row align-items-center">
               <div class="col-lg-12">
                     <div class="show-results mt-4">
                        <div class="float-left">
                           <h5 class="text-dark mb-0 pt-2 f-18">Subscription List</h5>
                        </div>
                     </div>
               </div>
            </div>

            <div class="row">




                  <div class="col-lg-4">
                     <?php foreach($freelancers_subscriptions as $freelancer): ?>
                     <div class="row">
                        <div class="col-lg-12">
                            <div class="job-list-box mt-4">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-12 col-md-9">
                                            <div class="job-list-desc">
                                                <h6 class="mb-2"><a href="#!" class="text-dark"><?php echo $freelancer->first_name.' '.$freelancer->last_name; ?></a></h6>
                                                <p class="text-muted mb-0"><i class="mdi mdi-email mr-2"></i><small><?php echo $freelancer->email; ?></small></p>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Amount: </b><?php echo number_format($freelancer->amount); ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Status: </b><?php echo $freelancer->status; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Network: </b><?php echo $freelancer->network; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>REF: </b><?php echo $freelancer->reference_number; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><i class="mdi mdi-clock-outline mr-2"></i><small><b>End Date: </b><?php echo date('d-M-Y', strtotime($freelancer->end_date)); ?></small></p>
                                                    </li>
                                                    <hr>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/approve_user_subscription/<?php echo $freelancer->user_subscription_id; ?>/<?php echo $freelancer->user_id; ?>" class="badge badge-success"> Approve </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/pending_user_subscription/<?php echo $freelancer->user_subscription_id; ?>/<?php echo $freelancer->user_id; ?>" class="badge badge-primary"> To Pending </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/reject_user_subscription/<?php echo $freelancer->user_subscription_id; ?>/<?php echo $freelancer->user_id; ?>" class="badge badge-warning"> Reject </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/delete_user_subscription/<?php echo $freelancer->user_subscription_id; ?>" class="badge badge-danger"> Delete </a></p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>



                  <div class="col-lg-4">
                     <?php foreach($employers_subscriptions as $company): ?>
                     <div class="row">
                        <div class="col-lg-12">
                            <div class="job-list-box mt-4">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-12 col-md-9">
                                            <div class="job-list-desc">
                                                <h6 class="mb-2"><a href="#!" class="text-dark"><?php echo $company->company_name; ?></a></h6>
                                                <p class="text-muted mb-0"><i class="mdi mdi-email mr-2"></i><small><?php echo $company->company_email; ?></small></p>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Amount: </b><?php echo number_format($company->amount); ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Status: </b><?php echo $company->status; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>Network: </b><?php echo $company->network; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><small><b>REF: </b><?php echo $company->reference_number; ?></small></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><i class="mdi mdi-clock-outline mr-2"></i><small><b>End Date: </b><?php echo date('d-M-Y', strtotime($company->end_date)); ?></small></p>
                                                    </li>
                                                    <hr>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/approve_company_subscription/<?php echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-success"> Approve </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/pending_company_subscription/<?php echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-primary"> To Pending </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/reject_company_subscription/<?php echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-warning"> Reject </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/delete_company_subscription/<?php echo $company->company_subscription_id; ?>" class="badge badge-danger"> Delete </a></p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
                  <div class="col-lg-4">
                     <?php foreach($public_subscriptions as $public): ?>
                     <div class="row">
                        <div class="col-lg-12">
                            <div class="job-list-box mt-4">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-12 col-md-9">
                                            <div class="job-list-desc">
                                                <h6 class="mb-2"><i class="mdi mdi-email mr-2"></i><a href="#!" class="text-dark"><?php echo $public->email; ?></a></h6>
                                                <!-- <p class="text-muted mb-0"><i class="mdi mdi-email mr-2"></i><small><?php // echo $company->company_email; ?></small></p> -->
                                                <ul class="list-inline mb-0">
                                                    <hr>
                                                    <!-- <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/approve_company_subscription/<?php // echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-success"> Approve </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/pending_company_subscription/<?php // echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-primary"> To Pending </a></p>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/reject_company_subscription/<?php // echo $company->company_subscription_id; ?>/<?php echo $company->company_id; ?>" class="badge badge-warning"> Reject </a></p>
                                                    </li> -->
                                                    <li class="list-inline-item">
                                                        <p class="text-muted mb-0"><a href="<?php echo base_url();?>admin/delete_public_subscription/<?php echo $public->public_sub_id; ?>" class="badge badge-danger"> Delete Subscription </a></p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>






            </div>
        </div>
    </section>
    <!-- JOB LIST START -->