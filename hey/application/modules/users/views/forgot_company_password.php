
<?php include('includes/header.php'); ?>

            <div class="row justify-content-center align-items-center d-flex vh-100">
               <div class="col-md-4 mx-auto">
                  <div class="osahan-login py-4">
                     <div class="text-center mb-4">
                        <a href="index.html"><img src="img/logo.svg" alt=""></a>
                        <h5 class="font-weight-bold mt-3"><?= $main_title; ?></h5>
                        <p class="text-muted"><?= $description; ?></p>
                     </div>

                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('incorrect_company_hey_key')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('incorrect_company_hey_key'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('incorrect_company_hey_key'); ?>
                     <?php endif ;?>

                     <form method="POST" action="<?php echo base_url();?>users/request_new_company_password">
                        <div class="form-group">
                           <label class="mb-1">Company HEY Key</label>
                           <div class="position-relative icon-form-control">
                                <!-- <i class="feather-unlock position-absolute"></i> -->
                                <input type="password" class="form-control" name="company_hey_key" id="heyKey" required>
                                <i class="feather-eye position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="toggleKey(this)"></i>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary btn-block text-uppercase" type="submit"> Reset Company Password </button>
                        <div class="py-3 d-flex align-item-center">
                           <span> New to HEY? <a class="font-weight-bold" href="<?php echo base_url();?>users/company_register">Create Account</a></span>
                           <span class="ml-auto">Already have Account?<a class="font-weight-bold" href="<?php echo base_url();?>users/company_login"> Login </a></span>
                        </div>
                     </form>
                  </div>
               </div>
            </div>





<script>
    function toggleKey(icon) {
        const input = document.getElementById('heyKey');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('feather-eye');
            icon.classList.add('feather-eye-off');
        } else {
            input.type = "password";
            icon.classList.remove('feather-eye-off');
            icon.classList.add('feather-eye');
        }
    }
</script>

<?php include('includes/footer.php'); ?>
