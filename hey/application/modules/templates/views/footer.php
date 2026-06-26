               
 
 
 <?php if($this->session->userdata('company_logged_in')): ?>
 <?php  include('modals/post_job.php'); ?>
 <?php endif; ?>
            
            </div>
         </div>
      </div>
      <!-- Bootstrap core JavaScript -->
      <script src="<?php echo base_url();?>assets/vendor/jquery/jquery.min.js" type="74adbed567f5d495b42855aa-text/javascript"></script>
      <script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js" type="74adbed567f5d495b42855aa-text/javascript"></script>
      <!-- slick Slider JS-->
      <script type="74adbed567f5d495b42855aa-text/javascript" src="<?php echo base_url();?>assets/vendor/slick/slick.min.js"></script>
      <!-- Custom scripts for all pages-->
      <script src="<?php echo base_url();?>assets/js/osahan.js" type="74adbed567f5d495b42855aa-text/javascript"></script>
      <script src="<?php echo base_url();?>assets/js/ckeditor.js"></script>
      <script src="<?php echo base_url();?>assets/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="74adbed567f5d495b42855aa-|49" defer></script><script defer src="<?php echo base_url();?>assets/https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"93820098ebb4f884","version":"2025.4.0-1-g37f21b1","r":1,"token":"dd471ab1978346bbb991feaa79e6ce5c","serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}}}' crossorigin="anonymous"></script>
      <script src="<?php echo base_url();?>assets/js/ckeditor1.js"></script>
      <script>
        CKEDITOR.replace('my_post');
        CKEDITOR.replace('user_bio');
        CKEDITOR.replace('company_bio');
        CKEDITOR.replace('job_description');
        // CKEDITOR.replace('job_description_edit');
        CKEDITOR.replace('job_resposib');
        // CKEDITOR.replace('job_resposib_edit');
        // CKEDITOR.replace('exp_description');
        // CKEDITOR.replace('edu_description');
      </script>
      <!-- jQuery (required) -->


      <!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script> -->
            <!-- <script src="//cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script> -->

<script>
//   $(document).ready(function() {
//     $('#summernote').summernote({
//       height: 250,   // Set editor height
//       minHeight: null,
//       maxHeight: null,
//       focus: true    // Set focus to editable area after initializing
//     });
//   });
</script>

</body>
</html>