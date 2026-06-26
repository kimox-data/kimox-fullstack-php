<!-- Update Job Modal -->
<div class="modal fade viewJobModal<?php echo $job->job_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg-dark text-white">

         <form action="<?php echo base_url(); ?>jobs/update_job" method="POST" enctype="multipart/form-data">
            <div class="box-body px-3 pt-3 pb-0">
               <div class="row">
                
                <!-- Job Title -->
                <div class="col-sm-12 mb-4 text text-center">
                     <h6 class="form-label text text-success">Current Job Image <span class="text-danger">*</span></h6>
                     <img class="" src="<?php echo base_url();?>assets/img/jobs/<?php echo $job->job_image; ?>" width="300px" alt="">
                     <hr>
                  </div>

                  <!-- Job Title -->
                  <div class="col-sm-12 mb-4">
                     <h6 class="form-label text text-success">Job Title <span class="text-danger">*</span></h6>
                     <?php echo $job->job_title; ?>
                     <hr>
                  </div>

                  <!-- Job Description -->
                  <div class="col-sm-12 mb-4">
                     <h6 class="form-label text text-success">Job Description <span class="text-danger">*</span></h6>
                     <!-- <textarea disabled name="job_description" id="summernote" class="form-control border-light" rows="5" placeholder="Enter job description..." required></textarea> -->
                     <?php echo $job->job_description; ?>
                     <hr>
                  </div>

                  <!-- Location -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Job Location <span class="text-danger">*</span></h6>
                     <?php echo $job->job_location; ?>
                     <!-- <input disabled type="text" name="job_location" value="<?php // echo $job->job_location; ?>" class="form-control border-light" placeholder="e.g. US" required> -->
                  </div>

                  <!-- Job Type -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Job Type <span class="text-danger">*</span></h6>
                     <?php echo $job->job_type; ?>
                     <!-- <select name="job_type" disabled class="form-control border-light" required> -->
                     <!-- <option selected><?php //echo $job->job_type; ?></option> -->
                        <!-- <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                        <option value="Remote">Remote</option>
                        <option value="Internship">Internship</option>
                        <option value="Temporary">Temporary</option> -->
                     <!-- </select> -->
                  </div>

                  <!-- Category -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success"> Job Category <span class="text-danger">*</span></h6>
                     <?php echo $job->job_category_name; ?>
                  </div>

                  <!-- Company Name -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Company Name <span class="text-danger">*</span></h6>
                     <?php echo $job->company_name;?>
                  </div>

                  <!-- Minimum Salary -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Minimum Salary (USD)</h6>
                     <span class="text text-success">$ </span><?php echo $job->minimum_salary; ?>
                  </div>

                  <!-- Maximum Salary -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Maximum Salary (USD)</h6>
                     <span class="text text-success">$ </span><?php echo $job->maximum_salary; ?>
                  </div>

                  <!-- Deadline -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Application Deadline</h6>
                     <?php echo $job->application_deadline; ?>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Job Status</h6>
                     <?php echo $job->job_status; ?>
                  </div>

                  <!-- Status -->
                  <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Experience Level</h6>
                     <?php echo $job->experience_level; ?>
                  </div>

                  <!-- Optional File Upload -->
                  <!-- <div class="col-sm-6 mb-4">
                     <h6 class="form-label text text-success">Update File (Optional)</h6>
                     <input disabled type="file" name="userfile" class="form-control border-light">
                  </div> -->

                  <!-- Job Responsibilities -->
                  <div class="col-sm-12 mb-4">
                     <hr>
                     <h6 class="form-label text text-success">Job Responsibilities <span class="text-danger">*</span></h6>
                     <?php echo $job->job_responsibilities; ?>
                     <hr>
                  </div>

                  <!-- Submit -->
                  <div class="col-sm-12 mb-4">
                     <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                     <a href="https://wa.me/?text=<?php echo base_url(); ?>jobs  Check%20out%20this%20job%20opportunity." target="_blank" class="btn btn-success">📲 Share on WhatsApp</a>
                  </div>

               </div>
            </div>
         </form>

      </div>
   </div>
</div>