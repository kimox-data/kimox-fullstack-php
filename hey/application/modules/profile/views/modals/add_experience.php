<?php if($this->session->userdata('user_logged_in')):?>
    <section class="form-bg">
    <div class="modal fade addExperience" id="ModalCenter1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add Experience Details</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Candidate Form -->
                    <div id="candidate-form">
                        <form action="<?php echo base_url();?>profile/add_experience" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" name="experience_title" class="form-control mb-2" placeholder="Exp Title" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                       <textarea name="experience_description" class="form-control mb-2" rows="5" placeholder="Exp Description" id="experience_description" required></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                       <input type="text" name="experience_company" class="form-control mb-2" placeholder="Exp Company Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                       <label class="form-label"> <small>From</small> <span class="text-success">*</span></label>
                                       <input type="date" class="form-control mb-2" name="experience_start_date" placeholder="From" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                       <label class="form-label"> <small>To</small> <span class="text-success">*</span></label>
                                       <input type="date" class="form-control mb-2" name="experience_end_date" placeholder="To" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                       <label class="form-label"> <small>Attach a file</small> <span class="text-success">*</span></label>
                                       <input type="file" class="form-control mb-2" name="userfile" placeholder="File" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">Add Details</button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>