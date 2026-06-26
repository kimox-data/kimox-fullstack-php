


    <div class="modal fade" id="editModalCompany<?php echo $company->company_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <form method="post" action="<?php echo base_url();?>master/companies/update" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <center>
                                <input type="file" name="userfile" id="companyLogoUpdate<?php echo $company->company_id; ?>" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="companyLogoUpdateblah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $company->company_logo; ?>" width="200px" onclick="$('#companyLogoUpdate<?php echo $company->company_id; ?>').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">

                        <div class="col-lg-4">
                            <input type="hidden" value="<?php echo $company->company_logo; ?>" name="hidden_logo">
                            <input type="hidden" value="<?php echo $company->company_id; ?>" name="hidden_id">
                            <input type="hidden" value="company_id" name="column_name">
                            <div class="form-group"><label> Company Name <span class="text system_color_text">*</span></label> <input type="text" name="company_name" value="<?php echo $company->company_name; ?>" class="form-control form-control-sm" placeholder="Company Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Company Phone <span class="text system_color_text">*</span></label> <input type="text" name="company_phone" value="<?php echo $company->company_phone; ?>" class="form-control form-control-sm" placeholder="Company Phone" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Other Phone <span class="text system_color_text">*</span></label> <input type="text" name="other_phone" value="<?php echo $company->other_phone; ?>" class="form-control form-control-sm" placeholder="Other Phone" /></div>
                        </div>

                        <div class="col-lg-8">
                            <div class="form-group"><label> Date of Agreement <small class="text system_color_text">between you and this Company !</small> <span class="text system_color_text">*</span></label> <input type="date" name="date_of_agreement" value="<?php echo $company->date_of_agreement; ?>" class="form-control form-control-sm" placeholder="Date of Agreement" /></div>
                        </div>

                        <div class="col-lg-4">
                            <label> Choose Category <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="category_access" style="width: 100%" required />
                                <?php if($company->category_access == 2){ ?>
                                <option class="text text-success" selected value="<?php echo $company->category_access; ?>"><?php echo "Employer"; ?></option>
                                <?php }else if($company->company_status == 1){?>
                                    <option class="text system_color_text" selected value="<?php echo $company->category_access; ?>"><?php echo "Coleague"; ?></option>
                                <?php }else{?>
                                    <option class="text text-danger" selected value="<?php echo $company->company_status; ?>"><?php echo "Category Undefined"; ?></option>
                                <?php } ?>
                                <?php foreach($categories->result() as $data): ?>
                                <option value="<?php echo $data->category_access; ?>"><?php echo $data->category_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Company Email <span class="text system_color_text">*</span></label> <input type="email" name="company_email" value="<?php echo $company->company_email; ?>" class="form-control form-control-sm" placeholder="Company Email" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label> Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                                <option selected value="<?php echo $company->our_country_id; ?>"><?php echo $company->our_country_name; ?></option>
                                <?php foreach($our_countries->result() as $country): ?>
                                <option value="<?php echo $country->our_country_id; ?>"><?php echo $country->our_country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label> Have an agreement ? <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="company_status" style="width: 100%" required />
                            <?php if($company->company_status == 1){ ?>
                                <option class="text text-success" selected value="<?php echo $company->company_status; ?>"><?php echo "Let's continue working together"; ?></option>
                            <?php }else if($company->company_status == 0){?>
                                <option class="text system_color_text" selected value="<?php echo $company->company_status; ?>"><?php echo "No we have not agreed yet"; ?></option>
                            <?php }else if($company->company_status == 2){?>
                                <option class="text text-danger" selected value="<?php echo $company->company_status; ?>"><?php echo "We are not working together anymore"; ?></option>
                            <?php } ?>
                                <option class="text text-success" value="1"> Let's continue working together </option>
                                <option class="text system_color_text" value="0"> No we have not agreed yet </option>
                                <option class="text text-danger" value="2"> We are not working together anymore </option>
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Company Address <span class="text system_color_text">*</span></label> <textarea type="text" name="company_address" class="form-control form-control-sm" placeholder=" Company Address" required ><?php echo $company->company_address; ?></textarea></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Company Description <span class="text system_color_text">*</span></label> <textarea type="text" name="company_description" class="form-control form-control-sm" placeholder=" Company Description" required ><?php echo $company->company_description; ?></textarea></div>
                        </div>

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        companyLogoUpdate<?php echo $company->company_id; ?>.onchange = evt => {
            const [file] = companyLogoUpdate<?php echo $company->company_id; ?>.files;
                if(file){
                    companyLogoUpdateblah.src = URL.createObjectURL(file);
                }
        }
    </script>