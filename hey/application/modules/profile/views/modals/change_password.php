
<?php if($this->session->userdata('user_logged_in')):?>
    <section class="form-bg">
    <div class="modal fade changePassword" id="ModalCenter1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Change Login Password</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Candidate Form -->
                    <div id="candidate-form">
                        <form action="<?php echo base_url();?>profile/update_password" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control mb-2" value="<?php echo $this->session->userdata('email');?>" disabled>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="old_password" class="form-control mb-2" placeholder="Your Old Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="confirm_new_password" class="form-control mb-2" placeholder="Confirm New Password" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Update Password</button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>














<?php if($this->session->userdata('user_logged_in')):?>
<!-- Add Experience Modal -->
<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg bg-dark">
         

                  <div class="border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Change Login Password
                        </h6>
                           <p class="mb-0 mt-0 small">Update your Login data naytime you want, to secure your account !
                        </p>
                     </div>
                     <form action="<?php echo base_url();?>profile/update_password" method="POST" enctype="multipart/form-data">
                     <div class="box-body px-3 pt-3 pb-0">
                        <div class="row">
                           <div class="col-sm-6 mb-4">
                              <label class="form-label">Your Old Password <span class="text-danger">*</span></label>
                              <!-- Input -->
                              <div class="form-group">
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-unlock position-absolute"></i>
                                    <input type="password" class="form-control" name="old_password" id="passwordInput" required>
                                 </div>
                              </div>
                              <!-- End Input -->
                           </div>
                           <div class="col-sm-6 mb-4">
                              <label class="form-label">Your New Password <span class="text-danger">*</span></label>
                              <!-- Input -->
                              <div class="form-group">
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-unlock position-absolute"></i>
                                    <input type="password" class="form-control" name="new_password" id="passwordInput" required>
                                 </div>
                              </div>
                              <!-- End Input -->
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-sm-6 mb-4">
                              <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                              <!-- Input -->
                              <div class="form-group">
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-unlock position-absolute"></i>
                                    <input type="password" class="form-control" name="confirm_new_password" id="passwordInput" required>
                                 </div>
                              </div>
                              <!-- End Input -->
                           </div>
                           <div class="col-sm-6 mb-4">
                              <label id="positionLabel" class="form-label">Your Current Email <span class="text-danger">*</span></label>
                              <!-- Input -->
                              <div class="form-group">
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-at-sign position-absolute"></i>
                                    <input type="text" disabled value="<?php echo $this->session->userdata('email');?>" class="form-control">
                                 </div>
                              </div>
                              <!-- End Input -->
                           </div>


                           <!-- Input -->
                           <div class="col-sm-4 col-md-12 mb-3 mb-sm-6">
                              <div class="js-form-message">
                                 <div class="form-group">
                                       <button type="button" class="btn btn-outline-success btn-sm btn-block" data-toggle="modal" data-target=".bd-example-modal-sm-pass"> Change Password </button>
                                 </div>
                              </div>
                           </div>
                           <!-- End Input -->
                           <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-sm">Small modal</button> -->
                           <div class="modal fade bd-example-modal-sm-pass" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-sm" role="document">
                                 <div class="modal-content">
                                    <small class="text text-danger text-center">Once you save changes, you're being logged out, login the system to know that it was you ! </small>
                                    <button type="submit" class="btn btn-outline-success btn-sm btn-block"> Change Password </button>
                                 </div>
                              </div>
                           </div>



                        </div>
                     </form>
                     </div>
                  </div>


      </div>
   </div>
</div>
<!-- Add Experience Modal here -->
<?php endif; ?>