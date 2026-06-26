

<!-- 07 -->
    <div class="modal fade" id="addModalJob" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Add Job</h3>
                <form method="post" action="<?php echo base_url();?>master/jobs/add/tbl_master_jobs" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-6">
                                <center>
                                    <input type="file" name="userfile" id="jobAddPhotoChange" style="display: none;">
                                    <div class="col-lg-4 rounded">
                                        <center>
                                        <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                        <img id="jobAddPhotoChangeBlah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/job_avt.png" width="200px" onclick="$('#jobAddPhotoChange').click()">
                                        </center>
                                    
                                    </div>
                                </center>
                            </div>
                        </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">
                        <input type="hidden" name="hidden_job" value="jb">
                        <div class="col-lg-8">
                            <div class="form-group"><label>Job Title <span class="text system_color_text">*</span></label> <input type="text" name="job_title" class="form-control form-control-sm" placeholder="Job Title" required /></div>
                        </div> 

                        <div class="col-lg-4">
                            <label>Select Category</small> <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="job_category_id" style="width: 100%" required>
                                <option selected disabled>Select Category</option>
                                <?php foreach($job_categories as $category): ?>
                                <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- <body class=""> -->
                            <div class="col-lg-12">
                                <div class="form-group"><label>Job Description (Features, Duties, and Responsibilities) <span class="text system_color_text">*</span></label> <textarea name="job_description" class="form-control form-control-sm" placeholder="Description" id="addJob" ></textarea></div>
                            </div> 
                        <!-- </body> -->

                        <div class="col-lg-6">
                            <label>Country <small>Please add country to list if it's not listed bellow </small> <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="our_country_id" style="width: 100%" required>
                                <option selected disabled>Select Country</option>
                                <?php foreach($our_countries->result() as $country): ?>
                                <option value="<?php echo $country->our_country_id; ?>"><?php echo $country->our_country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <label>Company <small>Please add company to list if it's not listed bellow </small><span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="company_id" style="width: 100%" required>
                                <option selected disabled>Select Company</option>
                                <?php foreach($companies->result() as $company): ?>
                                    <?php if($company->category_access == 2){ ?>
                                        <option value="<?php echo $company->company_id; ?>"><?php echo $company->company_name; ?></option>
                                    <?php } ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>

                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Add Job</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        jobAddPhotoChange.onchange = evt => {
            const [file] = jobAddPhotoChange.files;
                if(file){
                    jobAddPhotoChangeBlah.src = URL.createObjectURL(file);
                }
        }
    </script>