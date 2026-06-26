<!-- Add Job Modal -->
<div class="modal fade postJobModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg-dark text-white">

         <form action="<?php echo base_url(); ?>jobs/add_job" method="POST" enctype="multipart/form-data">
            <div class="box-body px-3 pt-3 pb-0">
               <div class="row">

                  <!-- Job Title -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Title <span class="text-danger">*</span></label>
                     <input type="text" name="job_title" class="form-control border-light" placeholder="Job Title" required>
                  </div>

                  <!-- Job Description -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Description <span class="text-danger">*</span></label>
                     <textarea name="job_description" id="job_description" class="form-control border-light" rows="5" placeholder="Enter job description..." required></textarea>
                  </div>

                  <!-- Location -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Location <span class="text-danger">*</span></label>
                     <input type="text" name="job_location" class="form-control border-light" placeholder="e.g. US" required>
                  </div>

                  <!-- Job Type -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Type <span class="text-danger">*</span></label>
                     <select name="job_type" class="form-control border-light" required>
                     <option disabled selected>-- Select --</option>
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
                     <select name="job_category_id" class="form-control border-light" required>
                     <option disabled>-- Select --</option>
                        <?php foreach($job_categories as $job_category): ?>
                           <option value="<?php echo $job_category->job_category_id; ?>"><?php echo $job_category->job_category_name; ?></option>
                        <?php endforeach; ?>
                     </select>
                  </div>

                  <!-- Company Name -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Company Name <span class="text-danger">*</span></label>
                     <select name="company_id" class="form-control border-light">
                        <option selected value="<?php echo $this->session->userdata('company_id');?>"><?php echo $this->session->userdata('company_name');?></option>
                     </select>
                  </div>

                  <!-- Minimum Salary -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Minimum Salary (USD)</label>
                     <input type="text" name="minimum_salary" class="form-control border-light" placeholder="e.g. 2000 - 3000 USD " required>
                  </div>

                  <!-- Maximum Salary -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Maximum Salary (USD)</label>
                     <input type="text" name="maximum_salary" class="form-control border-light" placeholder="e.g. 2000 - 3000 USD" required>
                  </div>

                  <!-- Deadline -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Application Deadline</label>
                     <input type="date" name="application_deadline" class="form-control border-light" required>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Job Status</label>
                     <select name="job_status" class="form-control border-light">
                        <option disabled selected>-- Select --</option>
                        <option value="Active">Open</option>
                        <option value="Closed">Closed</option>
                     </select>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Experience Level</label>
                     <select name="experience_level" class="form-control border-light">
                        <option disabled selected>-- Select --</option>
                        <option value="1 - 2 Years">1 - 2 Years</option>
                        <option value="3 - 5 Years">3 - 5 Years</option>
                        <option value="6 - 8 Years">6 - 8 Years</option>
                        <option value="9 - 10 Years">9 - 10 Years</option>
                     </select>
                  </div>

                  <!-- Optional File Upload -->
                  <div class="col-sm-6 mb-4">
                     <label class="form-label">Attach Document (Optional)</label>
                     <input type="file" name="userfile" class="form-control border-light">
                  </div>

                  <!-- Job Responsibilities -->
                  <div class="col-sm-12 mb-4">
                     <label class="form-label">Job Responsibilities <span class="text-danger">*</span></label>
                     <textarea name="job_responsibilities" id="job_resposib" class="form-control border-light" rows="5" placeholder="Enter job description..." required></textarea>
                  </div>

                  <!-- Submit -->
                  <div class="col-sm-12 mb-4">
                     <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-outline-primary">Post Job</button>
                  </div>

               </div>
            </div>
         </form>

      </div>
   </div>
</div>
