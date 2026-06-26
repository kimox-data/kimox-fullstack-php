<?php include('includes/header.php'); ?>

            <div class="row justify-content-center align-items-center d-flex vh-100">
               <div class="col-md-4 mx-auto">
                  <div class="osahan-login py-4">
                     <div class="text-center mb-4">
                        <!-- <a href="<?php echo base_url();?>assets/index.html"><img src="<?php echo base_url();?>assets/img/logo.svg" alt=""></a> -->
                        <h5 class="font-weight-bold mt-3"><?= $main_title; ?></h5>
                        <p class="text-muted"><?= $description; ?></p>
                     </div>

                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('password_reset')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('password_reset'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('password_reset'); ?>
                    <?php endif ;?>

                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('password_changed')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('password_changed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('password_changed'); ?>
                    <?php endif ;?>

                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('user_registered')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('user_registered'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('user_registered'); ?>
                    <?php endif ;?>

                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('registration_failed')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('registration_failed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('registration_failed'); ?>
                    <?php endif ;?>
                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('login_failed')):?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('login_failed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('login_failed'); ?>
                    <?php endif ;?>
                     <!-- Set Flash message -->
                     <?php if($this->session->flashdata('logout')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('logout'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('logout'); ?>
                    <?php endif ;?>
                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('company_password_reset')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('company_password_reset'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('company_password_reset'); ?>
                    <?php endif ;?>
                    <!-- Set Flash message -->
                    <?php if($this->session->flashdata('company_password_changed')):?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('company_password_changed'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php $this->session->unset_userdata('company_password_changed'); ?>
                    <?php endif ;?>
                     <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                     <form method="POST" action="<?php echo base_url();?>users/company_login">
                        <div class="form-group">
                           <label class="mb-1">Email</label>
                           <div class="position-relative icon-form-control"> 
                                <i class="feather-at-sign position-absolute"></i>
                                <input type="text" name="company_email" class="form-control" required>
                           </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1">Password</label>
                            <div class="position-relative icon-form-control">
                                <i class="feather-unlock position-absolute"></i>
                                <input type="password" class="form-control" name="password" id="passwordInput" required>
                                <i class="feather-eye position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword(this)"></i>
                            </div>
                        </div>
                        <!-- <div class="custom-control custom-checkbox mb-3">
                           <input type="checkbox" class="custom-control-input" id="customCheck1">
                           <label class="custom-control-label" for="customCheck1">Remember password</label>
                        </div> -->
                        <button class="btn btn-outline-primary btn-block text-uppercase" type="submit"> Company Login </button>
                        <div class="py-3 d-flex align-item-center">
                           <span> New to HEY? <a class="font-weight-bold" href="<?php echo base_url();?>users/company_register">Create Company Account</a></span>
                           <a class="ml-auto" href="<?php echo base_url();?>users/forgot_company_password">Forgot password?</a>
                        </div>
                        <div class="text-center mt-3 border-bottom pb-3">
                           <!-- <p class="small text-muted">Or login with</p> -->
                           <div class="row">
                              <div class="col-6">
                                 <a href="<?php echo base_url();?>users/login" class="btn btn-sm btn-outline-instagram btn-block"> User Login </a>
                              </div>
                              <div class="col-6">
                                 <a href="<?php echo base_url();?>users/register" class="btn btn-sm btn-outline-instagram btn-block"> User Registration </a>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            

<script>
    function togglePassword(icon) {
        const input = document.getElementById('passwordInput');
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

