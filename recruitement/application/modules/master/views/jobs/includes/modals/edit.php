<style>
    .scrollable-div {
        /* width: 300px; */
        height: 300px;
        overflow: auto; /* Add a scrollbar when the content overflows */
        border: 1px solid #000000; /* Optional: Add a border for visibility */
    }
</style>


    <div class="modal fade" id="editModalJob<?php echo $job->job_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Update Job Info</h3>
                <form method="post" action="<?php echo base_url();?>master/jobs/update/tbl_master_jobs" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-6">
                                <center>
                                    <input type="file" name="userfile" id="editPhotoJob<?php echo $job->job_id; ?>" style="display: none;">
                                    <div class="col-lg-4 rounded">
                                        <center>
                                        <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                        <img id="blah"  style="border-radius: 10%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $job->job_image; ?>" width="200px" onclick="$('#editPhotoJob<?php echo $job->job_id; ?>').click()">
                                        </center>
                                    
                                    </div>
                                </center>
                            </div>
                        </div>
                </div>
                <div class="modal-body scrollable-div">
                
                    <div class="row">
                        <input type="hidden" name="hidden_id" value="<?php echo $job->job_id; ?>">
                        <input type="hidden" name="hidden_job_image" value="<?php echo $job->job_image; ?>">
                        <div class="col-lg-8">
                            <div class="form-group"><label>Job Title <span class="text system_color_text">*</span></label> <input type="text" name="job_title" value="<?php echo $job->job_title; ?>" class="form-control form-control-sm" placeholder="Job Title" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label>Select Category</small> <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="job_category_id" style="width: 100%" required>
                                <option selected disabled>Select Country</option>
                                <?php foreach($job_categories as $category): ?>
                                <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Job Description <span class="text system_color_text">*</span></label> <textarea name="job_description" class="form-control form-control-sm" placeholder="Description" id="editJob<?php echo $job->job_id; ?>" required ><?php echo $job->job_description; ?></textarea></div>
                        </div> 

                        <div class="col-lg-6">
                            <label> Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="our_country_id" style="width: 100%" required />
                                <option value="<?php echo $job->our_country_id; ?>" selected="selected"><?php echo $job->our_country_name; ?></option>
                                <?php foreach($our_countries->result() as $country): ?>
                                <option value="<?php echo $country->our_country_id; ?>"><?php echo $country->our_country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <label>Company <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="company_id" style="width: 100%" required />
                                <option value="<?php echo $job->company_id; ?>" selected="selected"><?php echo $job->company_name; ?></option>
                                <?php foreach($companies->result() as $company): ?>
                                    <?php if($company->category_access == 2){ ?>
                                        <option value="<?php echo $company->company_id; ?>"><?php echo $company->company_name; ?></option>
                                    <?php } ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- <div class="col-lg-12"><hr></div>

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (1) <span class="text system_color_text">*</span></label> <textarea name="requirement_1" class="form-control form-control-sm" placeholder="Job Requirement (1)" ><?php echo $job->requirement_1; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (2) <span class="text system_color_text">*</span></label> <textarea name="requirement_2" class="form-control form-control-sm" placeholder="Job Requirement (2)" ><?php echo $job->requirement_2; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (3) <span class="text system_color_text">*</span></label> <textarea name="requirement_3" class="form-control form-control-sm" placeholder="Job Requirement (3)" ><?php echo $job->requirement_3; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (4) <span class="text system_color_text">*</span></label> <textarea name="requirement_4" class="form-control form-control-sm" placeholder="Job Requirement (4)" ><?php echo $job->requirement_4; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (5) <span class="text system_color_text">*</span></label> <textarea name="requirement_5" class="form-control form-control-sm" placeholder="Job Requirement (5)" ><?php echo $job->requirement_5; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (6) <span class="text system_color_text">*</span></label> <textarea name="requirement_6" class="form-control form-control-sm" placeholder="Job Requirement (6)" ><?php echo $job->requirement_6; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (7) <span class="text system_color_text">*</span></label> <textarea name="requirement_7" class="form-control form-control-sm" placeholder="Job Requirement (7)" ><?php echo $job->requirement_7; ?></textarea></div>
                        </div> 

                        <div class="col-lg-3">
                            <div class="form-group"><label>Job Requirement (8) <span class="text system_color_text">*</span></label> <textarea name="requirement_8" class="form-control form-control-sm" placeholder="Job Requirement (8)" ><?php echo $job->requirement_8; ?></textarea></div>
                        </div>  -->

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
    ClassicEditor
        .create(document.querySelector('#editJob<?php echo $job->job_id; ?>'))
        .catch(error => {
            console.error(error);
    });
</script>