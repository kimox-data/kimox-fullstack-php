




    <div class="modal fade" id="importModalCertificate" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Import Certificate</h3>
                <form method="post" action="<?php echo base_url();?>master/certificates/import" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <center>
                        <p><small class="text system_color_text">Action will Attach a File to selected Person/Recuiete !</small></p>
                    </center>
                    <div class="row">
                        <div class="col-lg-12">
                            <center>
                                <input type="file" name="userfile" id="importCertificafeFile" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="blah"  style="border-radius: 14%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/certificates/recruite_cv/certificate_avt.png" width="140px" onclick="$('#importCertificafeFile').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                        <div class="col-lg-12">
                            <input type="hidden" name="hidden_country" value="count">
                            <label> Please Choose someone and attach CV to<span class="text system_color_text">*</span></label>
                            <select id="country_select" class="select2_demo_1 form-control form-control-sm" name="rec_id" style="width: 100%" required />
                                <option selected disabled > Choose Recruite </option>
                                <?php foreach($wide_recruites->result() as $rec): ?>
                                <option value="<?php echo $rec->rec_id; ?>"><?php echo $rec->first_name." ".$rec->last_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Import Certificate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>