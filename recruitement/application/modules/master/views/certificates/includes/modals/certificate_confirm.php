


    <div class="modal fade" id="certificateModalConfirm<?php echo $certificate->certificate_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $certificate->first_name." ".$certificate->last_name; ?>
                </h5>

                </div>
                <div class="modal-body">
                    <p>
                        <small> Action will determine wether you want to View, Update or Delete the CV for <strong class="text text-warning"> <?php echo $certificate->first_name." ".$certificate->last_name; ?></strong>, Press Choose </small>
                    </p>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <a href="<?php echo base_url(); ?>master_assets/assets/files/certificates/recruite_cv/<?php echo $certificate->certificate_title; ?>" target="_t" class="btn btn-outline-success btn-sm">View</a>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <a href="" data-toggle="modal" data-target="#updateModalCertificate<?php echo $certificate->certificate_id; ?>" class="btn btn-outline-primary btn-sm"  data-dismiss="modal">Update</a>
                                <a href="<?php echo base_url(); ?>certificates/delete_certificate/<?php echo $certificate->certificate_id; ?>" class="btn btn-outline-danger btn-sm">Delete</a>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <a href="" data-toggle="modal" data-target="#updateModalCertificate<?php echo $certificate->certificate_id; ?>" class="btn btn-outline-primary btn-sm"  data-dismiss="modal">Update</a>
                                <a href="<?php echo base_url(); ?>certificates/delete_certificate/<?php echo $certificate->certificate_id; ?>" class="btn btn-outline-danger btn-sm">Delete</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
            </div>
        </div>
    </div>