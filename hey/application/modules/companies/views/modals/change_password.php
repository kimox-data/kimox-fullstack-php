
<?php if($this->session->userdata('company_logged_in')):?>
    <section class="form-bg">
    <div class="modal fade changeCompanyPassword" id="changeCompanyPassword" tabindex="-1" role="dialog" aria-hidden="true">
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
                        <form action="<?php echo base_url();?>companies/update_company_password" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control mb-2" value="<?php echo $company['company_email'];?>" disabled>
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