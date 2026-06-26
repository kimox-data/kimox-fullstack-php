<!-- Update Job Modal -->
<div class="modal fade viewJobModal<?php echo $job->job_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg-dark text-white">

         <form action="<?php echo base_url(); ?>jobs/update_job" method="POST" enctype="multipart/form-data">
            <div class="box-body px-3 pt-3 pb-0">
               <div class="row">
                
                <!-- Job Title -->
                <div class="col-sm-12 mb-4 text text-center">
                     <label class="form-label">Current Job Image <span class="text-danger">*</span></label>
                     <img class="" src="<?php echo base_url();?>assets/img/jobs/<?php echo $job->job_image; ?>" alt="">
                  </div>

                  <!-- Job Title -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Title <span class="text-danger">*</span></label>
                     <input type="text" name="job_title" disabled class="form-control border-light" value="<?php echo $job->job_title; ?>" placeholder="Job Title" required>
                     <input type="hidden" name="job_id" class="form-control border-light" value="<?php echo $job->job_id; ?>">
                     <input type="hidden" name="img" class="form-control border-light" value="<?php echo $job->job_image; ?>">
                  </div>

                  <!-- Job Description -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Description <span class="text-danger">*</span></label>
                     <textarea disabled name="job_description" id="summernote" class="form-control border-light" rows="5" placeholder="Enter job description..." required><?php echo $job->job_description; ?></textarea>
                  </div>

                  <!-- Location -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Location <span class="text-danger">*</span></label>
                     <input disabled type="text" name="job_location" value="<?php echo $job->job_location; ?>" class="form-control border-light" placeholder="e.g. US" required>
                  </div>

                  <!-- Job Type -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Type <span class="text-danger">*</span></label>
                     <select name="job_type" disabled class="form-control border-light" required>
                     <option selected><?php echo $job->job_type; ?></option>
                        <!-- <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                        <option value="Remote">Remote</option>
                        <option value="Internship">Internship</option>
                        <option value="Temporary">Temporary</option> -->
                     </select>
                  </div>

                  <!-- Category -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label"> Job Category <span class="text-danger">*</span></label>
                     <select name="job_category_id" disabled class="form-control border-light" required>
                     <option selected value="<?php echo $job->job_category_id; ?>"><?php echo $job->job_category_name; ?></option>
                        <?php // foreach($job_categories as $job_category): ?>
                           <!-- <option value="<?php // echo $job_category->job_category_id; ?>"><?php // echo $job_category->job_category_name; ?></option> -->
                        <?php // endforeach; ?>
                     </select>
                  </div>

                  <!-- Company Name -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Company Name <span class="text-danger">*</span></label>
                     <select name="company_id" disabled class="form-control border-light">
                        <option selected value="<?php echo $this->session->userdata('company_id');?>"><?php echo $job->company_name;?></option>
                     </select>
                  </div>

                  <!-- Minimum Salary -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Minimum Salary</label>
                     <input type="text" disabled name="minimum_salary" value="<?php echo $job->minimum_salary; ?>" class="form-control border-light" placeholder="e.g. 2000 - 3000 USD " required>
                  </div>

                  <!-- Maximum Salary -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Maximum Salary</label>
                     <input type="text" disabled name="maximum_salary" value="<?php echo $job->maximum_salary; ?>" class="form-control border-light" placeholder="e.g. 2000 - 3000 USD" required>
                  </div>

                  <!-- Deadline -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Application Deadline</label>
                     <input type="date" disabled name="application_deadline" value="<?php echo $job->application_deadline; ?>" class="form-control border-light" required>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Status</label>
                     <select name="job_status" disabled class="form-control border-light">
                        <option value="<?php echo $job->job_status; ?>"><?php echo $job->job_status; ?></option>
                        <!-- <option value="Active">Open</option>
                        <option value="Closed">Closed</option> -->
                     </select>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Experience Level</label>
                     <select name="experience_level" disabled class="form-control border-light">
                        <option selected value="<?php echo $job->experience_level; ?>"><?php echo $job->experience_level; ?></option>
                        <!-- <option value="1 - 2 Years">1 - 2 Years</option>
                        <option value="3 - 5 Years">3 - 5 Years</option>
                        <option value="6 - 8 Years">6 - 8 Years</option>
                        <option value="9 - 10 Years">9 - 10 Years</option> -->
                     </select>
                  </div>

                  <!-- Optional File Upload -->
                  <!-- <div class="col-sm-6 mb-4">
                     <label class="form-label">Update File (Optional)</label>
                     <input disabled type="file" name="userfile" class="form-control border-light">
                  </div> -->

                  <!-- Job Responsibilities -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Responsibilities <span class="text-danger">*</span></label>
                     <textarea disabled name="job_responsibilities" id="summernote" class="form-control border-light" rows="5" placeholder="Enter job description..." required><?php echo $job->job_responsibilities; ?></textarea>
                  </div>

                  <!-- Submit -->
                  <!-- <div class="col-sm-12 mb-4">
                     <button type="submit" class="btn btn-outline-primary">Save Changes</button>
                  </div> -->

               </div>
            </div>
         </form>

      </div>
   </div>
</div>