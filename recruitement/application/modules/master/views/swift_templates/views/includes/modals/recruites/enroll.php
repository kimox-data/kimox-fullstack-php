


    <div class="modal fade" id="enrollModal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <form method="post" action="<?php echo base_url();?>master/recruites/enroll" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <center>
                                <input type="file" name="userfile" id="photoRecruiteEnroll" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="recruiteEnrollBlah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/recruites_img/avt.png" width="200px" onclick="$('#photoRecruiteEnroll').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">

                        <div class="col-lg-4">
                            <div class="form-group"><label>First Name <span class="text system_color_text">*</span></label> <input type="text" name="first_name" class="form-control form-control-sm" placeholder="First Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Last Name <span class="text system_color_text">*</span></label> <input type="text" name="last_name" class="form-control form-control-sm" placeholder="Last Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Phone Number <span class="text system_color_text">*</span></label> <input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone Number" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label>Gender <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="gender" style="width: 100%" required />
                                <option selected disabled >Gender...</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Date of Birth <span class="text system_color_text">*</span></label> <input type="date" name="date_of_birth" class="form-control form-control-sm" max="<?php echo date('Y-m-d'); ?>" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Email <span class="text system_color_text">*</span></label> <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>National ID / NIN <span class="text system_color_text">*</span></label> <input type="text" name="nin" class="form-control form-control-sm" placeholder="National ID" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label>Education Level <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="education_id" style="width: 100%" required />
                                <option selected disabled >Education Level...</option>
                                <?php foreach($education->result() as $edu): ?>
                                <option value="<?php echo $edu->education_id; ?>"><?php echo $edu->education_level; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label>Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                                <option selected disabled >Country...</option>
                                <?php foreach($countries->result() as $country): ?>
                                <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-8">
                            <label> Select Job <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="job_id" style="width: 100%" required />
                                <option selected disabled>Job</option>
                                <?php foreach($jobs->result() as $job): ?>
                                <option value="<?php echo $job->job_id; ?>-<?php echo $job->our_country_id; ?>"><?php echo $job->job_title; ?> &nbsp | &nbsp <?php echo $job->our_country_name; ?> &nbsp | &nbsp <?php echo $job->company_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label> Passport Number <span class="text system_color_text">*</span></label> <input type="text" name="passport_number" class="form-control form-control-sm" placeholder="Passport Number" required /></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Address <span class="text system_color_text">*</span></label> <textarea type="text" name="address" class="form-control form-control-sm" placeholder="Address" required ></textarea></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Description <span class="text system_color_text">*</span></label> <textarea type="text" name="description" class="form-control form-control-sm" placeholder="Description" required ></textarea></div>
                            <input type="hidden" name="from_public" value="0">
                        </div> 

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Enroll</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        photoRecruiteEnroll.onchange = evt => {
            const [file] = photoRecruiteEnroll.files;
                if(file){
                    recruiteEnrollBlah.src = URL.createObjectURL(file);
                }
        }
    </script>