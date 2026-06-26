


    <div class="modal fade" id="updateModalCertificate<?php echo $certificate->certificate_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $certificate->first_name." ".$certificate->last_name; ?>
                </h5>
                <form method="post" action="<?php echo base_url();?>master/certificates/update_certificate" enctype="multipart/form-data">
                </div>

                    <div class="row">
                        <div class="col-lg-12"><br></div>
                        <div class="col-lg-12">
                            <center>
                                <input type="file" name="userfile" id="UpdateCertificafeFile<?php echo $certificate->certificate_id; ?>" style="display: none;" required>
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="blah"  style="border-radius: 14%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/certificates/recruite_cv/certificate_avt.png" width="140px" onclick="$('#UpdateCertificafeFile<?php echo $certificate->certificate_id; ?>').click()">
                                    </center>
                                
                                </div>
                                <small class="text text-center text-warning">Click to select file</small>
                            </center>
                        </div>
                    </div>
                <div class="modal-body">
                    <input type="hidden" name="column_name" value="certificate_id">
                    <input type="hidden" name="caller_value" value="<?php echo $certificate->certificate_id; ?>">
                    <p>
                        <small class="text text-primary">
                            Action will Update a CV for <strong class="text text-warning"> <?php echo $certificate->first_name." ".$certificate->last_name; ?></strong> are you sure you want to Update?
                        </small>
                    </p>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-primary btn-sm">Confirm Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>