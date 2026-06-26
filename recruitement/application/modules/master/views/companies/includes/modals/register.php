


    <div class="modal fade" id="addModalNewCompany" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <form method="post" action="<?php echo base_url();?>master/companies/register" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <center>
                                <input type="file" name="userfile" id="registerCompanyLogo" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="blah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>assets/files/img/company_logos/company_avt.png" width="200px" onclick="$('#registerCompanyLogo').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">

                        <div class="col-lg-4">
                            <div class="form-group"><label> Company Name <span class="text text-warning">*</span></label> <input type="text" name="company_name" class="form-control form-control-sm" placeholder="Company Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Company Phone <span class="text text-warning">*</span></label> <input type="text" name="company_phone" class="form-control form-control-sm" placeholder="Company Phone" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Other Phone <span class="text text-warning">*</span></label> <input type="text" name="other_phone" class="form-control form-control-sm" placeholder="Other Phone" /></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Company Email <span class="text text-warning">*</span></label> <input type="email" name="company_email" class="form-control form-control-sm" placeholder="Company Email" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Company Email <span class="text text-warning">*</span></label> <input type="email" name="company_email" class="form-control form-control-sm" placeholder="Company Email" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label> Country <span class="text text-warning">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                                <option selected disabled >Country...</option>
                                <?php foreach($countries->result() as $country): ?>
                                <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label> Select Company Activity <span class="text text-warning">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="company_status" style="width: 100%" required />
                                <option class="text text-success" selected value="1">Active</option>
                                <option class="text text-warning" value="0">Not yet active</option>
                                <option class="text text-danger" value="2">Burned from list</option>
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Company Address <span class="text text-warning">*</span></label> <textarea type="text" name="company_address" class="form-control form-control-sm" placeholder=" Company Address" required ></textarea></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Company Description <span class="text text-warning">*</span></label> <textarea type="text" name="company_description" class="form-control form-control-sm" placeholder=" Company Description" required ></textarea></div>
                        </div>

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm">Register Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
