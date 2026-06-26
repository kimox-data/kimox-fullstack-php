
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <!-- <h4 class="text-white candidates-profile-name mb-2"><?php // echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4> -->
                  <h4 class="text-white candidates-profile-name mb-2">Update Job: <?php echo $detail['job_title'];?></h4>
                    <!-- <div>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>main">Jobs / Oppotunities</a></li>
                            <li class="breadcrumb-item active"><?= $title; ?></li>
                        </ol>
                    </div> -->
               </div>
            </div>
      </div>
   </div>
</section>



    <!-- JOB DETAILS START -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h5 class="text-dark">Enter Job Details</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">

                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <h6 class="text-dark mt-4">Your future starts here. Tell the <b>Employer</b> why they’ll love working with you. </h6>
                        </div>
                    </div> -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="job-detail mt-2 p-4">







                                <form action="<?php echo base_url(); ?>jobs/update_job" method="POST" enctype="multipart/form-data">
                                    <div class="box-body px-3 pt-3 pb-0">
                                    <div class="row">

                                        <!-- Job Title -->
                                        <div class="col-sm-12 mb-4">
                                            <label class="form-label">Job Title <span class="text-danger">*</span></label>
                                            <input type="text" name="job_title" class="form-control border-dark" value="<?php echo $detail['job_title'];?>" placeholder="Job Title" required>
                                        </div>

                                        <!-- Job Description -->
                                        <div class="col-sm-12 mb-4">
                                            <label class="form-label">Job Description <span class="text-danger">*</span></label>
                                            <textarea name="job_description" id="job_description" class="form-control border-dark summernote" rows="5" placeholder="Enter job description..." required> <?php echo $detail['job_description'];?></textarea>
                                        </div>

                                        <!-- Location -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Job Location <span class="text-danger">*</span></label>
                                            <input type="text" name="job_location" class="form-control border-dark" value="<?php echo $detail['job_location'];?>" placeholder="e.g. US" required>
                                        </div>

                                        <!-- Job Type -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Job Type <span class="text-danger">*</span></label>
                                            <select name="job_type" class="form-control border-dark" required>
                                                <option selected value="<?php echo $detail['job_type'];?>"> <?php echo $detail['job_type'];?></option>
                                                <option value="Full-time">Full-time</option>
                                                <option value="Part-time">Part-time</option>
                                                <option value="Contract">Contract</option>
                                                <option value="Remote">Remote</option>
                                                <option value="Internship">Internship</option>
                                                <option value="Temporary">Temporary</option>
                                            </select>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label"> Job Category <span class="text-danger">*</span></label>
                                            <select name="job_category_id" class="form-control border-dark" required>
                                            <option selected value="<?php echo $detail['job_category_id'];?>"> <?php echo $detail['job_category_name'];?></option>
                                                <?php foreach($job_categories as $job_category): ?>
                                                <option value="<?php echo $job_category->job_category_id; ?>"><?php echo $job_category->job_category_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <!-- Company Name -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                            <select name="company_id" class="form-control border-dark">
                                                <option selected value="<?php echo $this->session->userdata('company_id');?>"><?php echo $this->session->userdata('company_name');?></option>
                                            </select>
                                        </div>

                                        <!-- Minimum Salary -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Minimum Salary (USD)</label>
                                            <input type="text" name="minimum_salary" class="form-control border-dark" value="<?php echo $detail['minimum_salary'];?>" placeholder="e.g. 2000 - 3000 USD " required>
                                        </div>

                                        <!-- Maximum Salary -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Maximum Salary (USD)</label>
                                            <input type="text" name="maximum_salary" class="form-control border-dark" value="<?php echo $detail['maximum_salary'];?>" placeholder="e.g. 2000 - 3000 USD" required>
                                        </div>

                                        <!-- Deadline -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Application Deadline</label>
                                            <input type="date" name="application_deadline" value="<?php echo $detail['application_deadline'];?>" class="form-control border-dark" required>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Job Status</label>
                                            <select name="job_status" class="form-control border-dark">
                                                <option selected value="<?php echo $detail['job_status'];?>"><?php echo $detail['job_status'];?></option>
                                                <option value="Active">Open</option>
                                                <option value="Closed">Closed</option>
                                            </select>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Experience Level</label>
                                            <select name="experience_level" class="form-control border-dark">
                                                <option selected value="<?php echo $detail['experience_level'];?>"> value="<?php echo $detail['experience_level'];?>"</option>
                                                <option value="1 - 2 Years">1 - 2 Years</option>
                                                <option value="3 - 5 Years">3 - 5 Years</option>
                                                <option value="6 - 8 Years">6 - 8 Years</option>
                                                <option value="9 - 10 Years">9 - 10 Years</option>
                                            </select>
                                        </div>

                                        <!-- Optional File Upload -->
                                        <div class="col-sm-6 mb-4">
                                            <label class="form-label">Attach Document (Optional)</label>
                                            <input type="file" name="userfile" class="form-control border-dark">
                                            <input type="hidden" name="job_id" class="form-control border-light" value="<?php echo $detail['job_id'];?>">
                                            <input type="hidden" name="img" class="form-control border-light" value="<?php echo $detail['job_image'];?>">
                                        </div>

                                        <!-- Job Responsibilities -->
                                        <div class="col-sm-12 mb-4">
                                            <label class="form-label">Job Responsibilities <span class="text-danger">*</span></label>
                                            <textarea name="job_responsibilities" id="job_resposib" class="form-control border-dark summernote" rows="5" placeholder="Enter job description..." required><?php echo $detail['job_responsibilities'];?></textarea>
                                        </div>

                                        <!-- Submit -->
                                        <div class="col-sm-12 mb-4">
                                            <button type="submit" class="btn btn-outline-primary btn-sm">Update Job</button>
                                        </div>

                                    </div>
                                    </div>
                                </form>


                                
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- JOB DETAILS END -->