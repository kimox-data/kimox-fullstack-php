<!-- Update Job Modal -->
<div class="modal fade applicationJobModal<?php echo $job->job_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content bg-dark text-white">

         <form action="<?php echo base_url(); ?>jobs/apply_job" method="POST" enctype="multipart/form-data">
            <div class="box-body px-3 pt-3 pb-0">
               <div class="row">
                
                <!-- Job Title -->
                <div class="col-sm-12 mb-4 text text-center">
                     <img class="" src="<?php echo base_url();?>assets/img/jobs/<?php echo $job->job_image; ?>" width="300px" alt="">
                     <hr>
                  </div>

                  <!-- Job Title -->
                  <div class="col-sm-8 mb-4">
                     <h6 class="form-label text text-success">Job Title <span class="text-danger">*</span></h6>
                     <?php echo $job->job_title; ?>
                     <hr>
                     <input type="hidden" name="job_id" class="form-control border-light" value="<?php echo $job->job_id; ?>">
                     <input type="hidden" name="company_id" class="form-control border-light" value="<?php echo $job->company_id; ?>">
                  </div>

                  <!-- Attachment -->
                  <div class="col-sm-4 mb-4">
                     <label class="form-label"> Attach CV: only "PDF" is allowed <span class="text-danger">*</span></label>
                     <input type="file" name="userfile" class="form-control border-light" accept=".pdf" placeholder="Attach your file / CV">
                  </div>

                  <!-- Job Description -->
                  <div class="col-sm-12 mb-4">
                     <h6 class="form-label text text-success">Job Description <span class="text-danger">*</span></h6>
                     <!-- <textarea disabled name="job_description" id="summernote" class="form-control border-light" rows="5" placeholder="Enter job description..." required></textarea> -->
                     <?php echo $job->job_description; ?>
                     <hr>
                  </div>

                  <!-- Submit -->
                  <div class="col-sm-12 mb-4">
                     <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-success">Apply Now</button>
                  </div>

               </div>
            </div>
         </form>

      </div>
   </div>
</div>